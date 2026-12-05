# 鲸发卡 Docker 部署与 HTTPS 手册

本方案用 Ubuntu 上的 Docker Compose 运行 PHP 7.0＋Apache 和数据库，由宿主机 Nginx 和 Certbot 管理域名、HTTPS 和证书续期。公网入口是 Nginx 的 `80/443`，Web 容器只发布到 `127.0.0.1:18081`，数据库仅通过 Compose 网络连接。

以 Ubuntu 24.04 LTS、amd64、单域名为例。把示例域名 `shop.example.com`、服务器地址 `203.0.113.10` 和 SSH 用户 `ubuntu` 替换成实际值。已有订单或商户数据时，从[更换服务器教程](更换服务器教程.md)开始。已有站点只加 HTTPS 时，沿用实际 Compose、数据库和镜像。按第 1 节确认端口，把 Web 容器上游限制在宿主机回环地址或受控内部网络，再执行第 6、7 节。

仓库 [PHP 入口](../../public/index.php)要求 PHP 7.0.x。空站示例沿用 [Docker 开发环境](../../docker/dev/README.md)已采用的 PHP 7.0.33＋Apache 和 MySQL 5.7.44 兼容组合。两条版本线均已结束常规维护。现有站点换机时先保留实际数据库引擎和版本，应用升级另行验证。 [PHP 支持状态](https://www.php.net/eol.php) · [MySQL 5.7.44](https://dev.mysql.com/doc/relnotes/mysql/5.7/en/news-5-7-44.html)

## 1. 处理已经执行过的原生部署步骤

更新 APT 索引、安装工具、添加 Sury 源和密钥包，都无需重装系统。Docker 内的 PHP 版本和容器构建时的 Debian 软件源由镜像决定。已安装的宿主机 Nginx、Certbot、curl 和 Python 3 可以复用。

先检查 Ubuntu 版本、当前容器和监听端口，确认哪些服务已经在使用。

```bash
cat /etc/os-release
uname -m
sudo docker compose ls
sudo docker ps --format 'table {{.Names}}\t{{.Image}}\t{{.Ports}}'
sudo ss -lntp
apt-cache policy php7.0-fpm php7.0-cli php-common
grep -H -nE '^(URIs:|Suites:|Signed-By:)' /etc/apt/sources.list.d/jingfaka-php.sources
```

上一套原生命令使用 Sury 的 Ubuntu 源、签名密钥和 `Suites: noble`，该套件对应 **Ubuntu 24.04**。如果 `VERSION_CODENAME` 不是 `noble`，应停用这份站点专用源，避免后续 APT 操作混用发行版。若是 24.04，也可以停用它，因为 Docker 方案用不到。密钥包可保留，其他软件可能仍引用它。如果曾运行原生部署仓库中的 `01-packages.sh`，也检查旧 PPA 的 `/etc/apt/sources.list.d/jingfaka-php.list` 是否还在。 [Sury 官方配置](https://packages.sury.org/php/README.txt)

确认下列两个文件是上一次按教程新增的，并且宿主机其他站点不依赖这些自定义设置后，可将它们移出 APT 目录，日后仍能移回：

```bash
sudo install -d -m 0700 /root/jingfaka-apt-disabled
for apt_file in /etc/apt/sources.list.d/jingfaka-php.sources /etc/apt/preferences.d/jingfaka-php; do
    if [ -f "$apt_file" ]; then sudo mv -n "$apt_file" /root/jingfaka-apt-disabled/; fi
done
sudo apt-get update
```

已装的 PHP/MariaDB 包可以先留着。若 `80/443` 已被 Docker 内的网关或其他 Web 服务使用，把第 6 节的反向代理和证书设置加到**该入口**，或者为切换入口单独安排窗口。当前服务在用哪个端口，以 `ss` 和 `docker ps` 为准。保留现有 Compose 文件、数据库卷和 `/var/lib/docker`。

## 2. 准备 Ubuntu 和 Docker Engine

已有 Docker 时，先运行 `sudo docker info` 和 `sudo docker compose version`。两条成功即可跳过安装 Docker 的命令。已有 Docker Engine 但缺少 Compose 插件时，按现有引擎的安装来源补装插件。以下命令用于**未安装 Docker 的 Ubuntu 主机**。若发现 `docker.io`、`containerd` 等冲突包，在替换前先确认它们没有承载其他服务。 [Docker Ubuntu 安装说明](https://docs.docker.com/engine/install/ubuntu/) · [Compose 插件安装说明](https://docs.docker.com/compose/install/linux/)

```bash
sudo apt-get update
sudo apt-get install -y ca-certificates curl python3 nginx certbot dnsutils

sudo install -m 0755 -d /etc/apt/keyrings
sudo curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
sudo chmod a+r /etc/apt/keyrings/docker.asc

(
    . /etc/os-release
    test "$ID" = ubuntu || exit 1
    sudo tee /etc/apt/sources.list.d/docker.sources >/dev/null <<DOCKER_SOURCE
Types: deb
URIs: https://download.docker.com/linux/ubuntu
Suites: ${UBUNTU_CODENAME:-$VERSION_CODENAME}
Components: stable
Architectures: $(dpkg --print-architecture)
Signed-By: /etc/apt/keyrings/docker.asc
DOCKER_SOURCE
)
sudo apt-get update
sudo apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
sudo docker info --format '{{.ServerVersion}}'
sudo docker compose version
```

若跳过 Docker 安装，按需补齐上面第一条 `apt-get install` 的宿主机工具。云防火墙允许 `80/tcp` 和 `443/tcp`，保留实际 SSH 端口的管理访问规则。已启用 UFW 时同步允许 `80/443`。Docker 容器端口按下文绑定回环地址，云防火墙无需开放 `18081/3306`。 [Docker 端口发布与防火墙](https://docs.docker.com/engine/network/port-publishing/)

## 3. 上传已提交的版本

在管理电脑的仓库根目录执行。换机时把 `HEAD` 替换成旧站实际使用的发行提交，或传输旧站实际部署的制品。发行包只包含 Git 中提交的内容，私有环境文件和数据另行传输。

```bash
staging=$(mktemp -d)
git archive --format=tar.gz --output="$staging/jingfaka-source.tar.gz" HEAD
git rev-parse HEAD > "$staging/jingfaka-commit.txt"
scp "$staging/jingfaka-source.tar.gz" "$staging/jingfaka-commit.txt" ubuntu@203.0.113.10:
```

在服务器上用上传时的 SSH 账号执行。以下目录用于新实例，若已存在发行文件，改用新的空目录。

```bash
sudo install -d -m 0755 /srv/jingfaka-docker
sudo tar -xzf "$HOME/jingfaka-source.tar.gz" -C /srv/jingfaka-docker
sudo install -m 0644 "$HOME/jingfaka-commit.txt" /srv/jingfaka-docker/.release-commit
sudo -i
cd /srv/jingfaka-docker
```

后续容器命令在服务器的这个项目目录下用 root shell 执行。开启新 SSH 会话后，需要重新进入该目录并定义下面的 `dc` 函数。

## 4. 保存 Compose 和私有配置

把下列内容保存为项目根目录的 `compose.server.yaml`。复用仓库已有的镜像构建配方，Web 服务的 PHP 配置及上传持久化单独声明。新实例默认使用 `18081`。该端口若已使用，可设置 `JINGFAKA_WEB_PORT`，同步改 Nginx 上游端口。在同一台机器并行演练时，用不同的目录和 Compose 项目名，避免连到现有数据卷。

```yaml
name: jingfaka
services:
  db:
    image: mysql:5.7.44
    platform: linux/amd64
    restart: unless-stopped
    env_file: .local/db.env
    command: ["--character-set-server=utf8", "--collation-server=utf8_general_ci"]
    volumes:
      - db-data:/var/lib/mysql
    healthcheck:
      test: ["CMD-SHELL", "MYSQL_PWD=$$MYSQL_PASSWORD mysql -h 127.0.0.1 -u$$MYSQL_USER $$MYSQL_DATABASE -e 'SELECT 1' >/dev/null 2>&1"]
      interval: 5s
      timeout: 5s
      retries: 30
  web:
    image: "${JINGFAKA_IMAGE:-jingfaka-web:local}"
    build:
      context: .
      dockerfile: docker/dev/Dockerfile
    platform: linux/amd64
    restart: unless-stopped
    env_file: .local/web.env
    ports:
      - "127.0.0.1:${JINGFAKA_WEB_PORT:-18081}:80"
    depends_on:
      db:
        condition: service_healthy
    volumes:
      - .:/var/www/html:ro
      - ./docker/dev/database.php:/var/www/html/application/database.php:ro
      - ./.local/application.config.php:/var/www/html/application/config.php:ro
      - ./.local/cloud.php:/var/www/html/application/extra/cloud.php:ro
      - ./.local/install:/var/www/html/public/install:ro
      - ./public/install/data/db.sql:/opt/bootstrap/db.sql:ro
      - ./.local/php-server.ini:/usr/local/etc/php/conf.d/zz-jingfaka-server.ini:ro
      - ./.local/uploads:/var/www/html/public/static/upload
      - runtime-data:/var/www/html/runtime
      - vendor-data:/var/www/html/vendor
    working_dir: /var/www/html/public
volumes:
  db-data:
  runtime-data:
  vendor-data:
```

仅在**全新空站**生成凭据。迁移场景按[更换服务器教程](更换服务器教程.md)放回对应环境文件和上传数据。保留 `.local` 的访问限制，避免把该目录纳入 Git 或发进聊天。

```bash
umask 077
python3 docker/dev/prepare.py
chmod 0755 .local/install
chmod 0644 .local/install/lock
install -d -m 0755 runtime
grep -E '^MYSQL_(DATABASE|USER|PASSWORD|ROOT_PASSWORD)=' .local/dev.env > .local/db.env
grep -E '^(MYSQL_DATABASE|MYSQL_USER|MYSQL_PASSWORD|DEV_CLOUD_KEY)=' .local/dev.env > .local/web.env

install -d -m 0750 .local/uploads
cp -a public/static/upload/. .local/uploads/
sed \
    -e "s/'default_timezone' => 'PRC'/'default_timezone' => 'Asia\/Shanghai'/" \
    -e "s/'show_error_msg' => true/'show_error_msg' => false/" \
    -e "s/'url_domain_deploy' => true/'url_domain_deploy' => false/" \
    -e "s/'secure' => false/'secure' => true/" \
    -e "s/'httponly' => ''/'httponly' => true/" \
    application/config.php > .local/application.config.php
chmod 0644 .local/application.config.php
cat > .local/php-server.ini <<'INI'
session.cookie_secure = 1
session.cookie_httponly = 1
INI

dc() { docker compose -f compose.server.yaml "$@"; }
dc config --quiet
```

如果现有站点使用泛域名店铺，保留其域名路由配置，并按实际需求配置泛解析和 DNS-01 证书。此手册关闭该功能，覆盖主站与店铺共用同一个 HTTPS 域名的情形。

## 5. 构建镜像并初始化空站

如果已有可重用的 Web 镜像，先 `docker image load`，并将 `JINGFAKA_IMAGE` 或 Compose 中的标签设为加载后的标签。下列构建命令可在新服务器或与目标架构匹配的 Docker 主机运行。仓库 Dockerfile 使用 Debian 归档源和旧版 Composer，构建完成后把镜像存档，方便后续换机。 [Docker 镜像导出](https://docs.docker.com/reference/cli/docker/image/save/)

```bash
dc build web
dc up -d --wait db
dc run --rm --no-deps --entrypoint sh web -ec '
    chown -R www-data:www-data /var/www/html/public/static/upload
    chmod u+rwx /var/www/html/public/static/upload
'
```

从新建空卷完成 Schema 初始化。下面的 CLI 初始化器要求库名 `jingfaka_dev`，生成配置时已设置该值。确认输出为 `Initialized 89 tables`。迁移旧数据时，跳过本段和下一段的默认站点设置，按迁移教程执行。

```bash
(
    set -a
    . .local/dev.env
    set +a
    dc run --rm --no-deps -e DEV_ADMIN_PASSWORD web php /var/www/html/docker/dev/init-dev.php
)
```

写入实际 HTTPS 业务域名和本地静态资源路径。示例初始化器已关闭支付通道和自动提现。上线前用实际渠道配置替换初始化数据，先做测试交易。

短网址功能由 `site_domain_short` 配置。空值表示禁用，启用时填写已安装的短网址服务标识，例如 `Suo`。

```bash
dc exec -T db sh -ec 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" exec mysql -uroot "$MYSQL_DATABASE"' <<'SQL'
UPDATE system_config SET value='https://shop.example.com'
WHERE name IN ('site_domain', 'site_shop_domain');
UPDATE system_config SET value='/static' WHERE name='site_domain_res';
UPDATE system_config SET value='local' WHERE name='storage_type';
SQL

dc up -d --no-build web
dc ps
curl --fail --show-error --silent http://127.0.0.1:18081/ -o /dev/null
```

空站管理员是 `admin`，初始密码是服务器私有 `.local/dev.env` 里的 `DEV_ADMIN_PASSWORD`。使用 HTTPS 首次登录后改密，此文件中的初始值随后会失效。

## 6. 配置公网域名和 HTTPS

新域名在 DNS 添加 `A` 记录指向新服务器。只有新服务器有公网 IPv6 并且下方 Nginx 有对应 IPv6 监听时，再添加 `AAAA`。原域名仍在线时先保留原解析，可通过 DNS-01 在新服务器提前签发证书，再用 `curl --resolve` 验收。HTTP-01 需要公网 TCP 80，DNS-01 需要 DNS 服务商支持的 Certbot 插件。 [Let’s Encrypt 验证方式](https://letsencrypt.org/docs/challenge-types/) · [Certbot DNS 插件](https://eff-certbot.readthedocs.io/en/stable/using.html#dns-plugins)

把下面内容保存为 `/etc/nginx/sites-available/jingfaka`，替换域名。系统 Nginx 的 worker 可以保留 Ubuntu 默认账号。

```nginx
server {
    listen 80;
    server_name shop.example.com;

    location ^~ /.well-known/acme-challenge/ {
        root /var/www/letsencrypt;
        try_files $uri =404;
    }
    location / {
        return 404;
    }
}
```

```bash
install -d -m 0755 /var/www/letsencrypt/.well-known/acme-challenge
ln -s /etc/nginx/sites-available/jingfaka /etc/nginx/sites-enabled/jingfaka
nginx -t && systemctl enable --now nginx && systemctl reload nginx
```

如果已为这个域名启用站点，编辑现有配置并保留其已启用链接。域名已指向这台机器时签发 HTTP-01 证书：

```bash
dig +short A shop.example.com
certbot certonly --webroot -w /var/www/letsencrypt \
    --cert-name shop.example.com -d shop.example.com
certbot certificates
```

签发后，把 HTTP 块里的 `return 404;` 改成 `return 301 https://shop.example.com$request_uri;`，保留 ACME 验证路径。追加下面的 HTTPS 块，证书路径以 `certbot certificates` 为准。Nginx 覆写传给应用的协议和客户端 IP，应用据此识别 HTTPS，并生成可用的登录和回调地址。若已有可信 CDN 或负载均衡，先核对真实 IP 解析，再打开代理。 [Nginx 代理头](https://nginx.org/en/docs/http/ngx_http_proxy_module.html#proxy_set_header)

```nginx
server {
    listen 443 ssl;
    server_name shop.example.com;

    ssl_certificate     /etc/letsencrypt/live/shop.example.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/shop.example.com/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    client_max_body_size 40m;

    proxy_set_header Host $server_name;
    proxy_set_header X-Forwarded-Proto https;
    proxy_set_header X-Forwarded-For $remote_addr;
    proxy_set_header X-Real-IP $remote_addr;

    location = /install { return 404; }
    location ^~ /install/ { return 404; }
    location ~ /\. { return 404; }
    location ~* \.(?:sql|bak|ini|log|env|url)$ { return 404; }
    location = /index.php { proxy_pass http://127.0.0.1:18081; }
    location = /submit.php { proxy_pass http://127.0.0.1:18081; }
    location ~* \.(?:php[0-9]*|phtml|phar)(?:[./]|$) { return 404; }

    location / {
        proxy_pass http://127.0.0.1:18081;
    }
}
```

```bash
nginx -t && systemctl reload nginx
install -d -m 0755 /etc/letsencrypt/renewal-hooks/deploy
cat >/etc/letsencrypt/renewal-hooks/deploy/jingfaka-reload-nginx <<'SH'
#!/bin/sh
set -e
/usr/sbin/nginx -t
/usr/bin/systemctl reload nginx
SH
chmod 0755 /etc/letsencrypt/renewal-hooks/deploy/jingfaka-reload-nginx
systemctl enable --now certbot.timer
certbot renew --dry-run
```

使用 Ubuntu APT 版 Certbot 时，`certbot.timer` 负责定期续期。已有 Snap 版时，沿用其已有的续期定时器和实际 Certbot 命令路径。HTTP-01 保持 80 端口和 ACME 路径可访。 [Certbot 续期说明](https://eff-certbot.readthedocs.io/en/stable/using.html#renewing-certificates)

## 7. 验收及日常操作

从外部网络执行以下命令。切 DNS 之前用 `--resolve` 直连新机并校验证书，切换后用普通域名再测。

```bash
curl -fsS --resolve shop.example.com:443:203.0.113.10 https://shop.example.com/ -o /dev/null
curl -I http://shop.example.com/
curl -I https://shop.example.com/static/plugs/jquery/jquery.min.js
curl -I https://shop.example.com/install/index.php
curl -I https://shop.example.com/application/database.php
```

- HTTP 应跳转到正确的 HTTPS 域名。安装入口和非公开 PHP 配置路径应返回 404。
- 浏览器验收首页、后台真实登录和验证码、商户登录、样式图片与上传。确认会话 Cookie 使用 `Secure` 和 `HttpOnly`，生成的店铺和支付链接使用 HTTPS。
- 上真实交易前，用测试账号核验 `/submit.php`、渠道回调、验签、订单发卡及对账。自动提现及清理任务先保持关闭。
- 服务排查用 `dc ps`、`dc logs --tail=100 web db` 和 `journalctl -u nginx -n 100`。502 时先查 Nginx 上游端口与 `dc port web 80` 是否一致。
- 日常备份并演练恢复按[更换服务器教程](更换服务器教程.md)执行。普通停站用 `dc stop`，保留卷。

本地 Docker 已验证空库初始化、Nginx HTTPS 反代、首页、登录页、验证码和安装入口拦截。目标 Ubuntu 主机上的正式证书签发、外网访问、定时续期和真实支付需要逐项验收。
