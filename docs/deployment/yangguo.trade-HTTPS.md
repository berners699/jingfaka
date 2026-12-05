# yangguo.trade 域名与 HTTPS 操作记录

2026-12-05（Asia/Dubai）将服务器 `177.2.18.123` 上的 Jingfaka Docker 站点切换到 [https://yangguo.trade/](https://yangguo.trade/) 和 [后台登录页](https://yangguo.trade/admin)。

## 实际操作

1. 核对公开 DNS。Cloudflare 托管的 `yangguo.trade` 已有 A 记录指向 `177.2.18.123`，无 AAAA 记录。复用该解析。
2. 在系统 Nginx 添加 `/etc/nginx/sites-available/yangguo.trade`，并从 `sites-enabled` 启用。将 `/.well-known/acme-challenge/` 指向 `/var/www/letsencrypt`，通过公网验证能够取到测试文件。
3. 使用 Certbot 2.9.0 的 webroot 模式签发 Let’s Encrypt 证书。注册 ACME 账户时采用无联系邮箱模式。证书路径为 `/etc/letsencrypt/live/yangguo.trade/fullchain.pem`，签发时到期日为 **2027-03-05**。
4. 在域名站点启用 Nginx TCP 443，反向代理到现有 Web 容器入口 `127.0.0.1:18081`。域名的 HTTP 请求和原 IP 站点均以 301 跳转到 HTTPS 域名，ACME 验证路径继续在 TCP 80 提供服务。
5. 将应用数据库的 `site_domain`、`site_shop_domain`、`site_domain_short` 更新为 `https://yangguo.trade`。在 `/srv/jingfaka-docker/.local/application.config.php` 和 `.local/php-server.ini` 中启用 Secure Cookie，验证 PHP 配置语法并重启 Web 容器以应用配置。
6. 启用 `certbot.timer`。部署钩子 `/etc/letsencrypt/renewal-hooks/deploy/yangguo-reload-nginx` 在续期成功后检查并重新加载 Nginx。

签发命令：

```bash
certbot certonly --webroot -w /var/www/letsencrypt \
  --cert-name yangguo.trade -d yangguo.trade \
  --agree-tos --register-unsafely-without-email --non-interactive
```

## 验收

| 检查 | 结果 |
| --- | --- |
| 源站 HTTPS 证书校验与首页 | HTTP 200 |
| 公网 HTTPS 首页、后台登录页、商户登录页及静态资源 | HTTP 200 |
| 域名及原 IP 的 HTTP 入口 | HTTP 301，跳转到 `https://yangguo.trade/` |
| 后台验证码与会话 | PNG 图片，Cookie 带 `Secure` 和 `HttpOnly` |
| `/install/index.php`、`/application/database.php` | HTTP 404 |
| 自动续期 | `certbot.timer` 已启用，测试续期成功，Nginx 重载钩子已执行 |

复核证书续期和重载钩子：

```bash
certbot renew --cert-name yangguo.trade --dry-run --run-deploy-hooks
systemctl list-timers certbot.timer
```

变更前的 IP 站点和应用 Cookie 配置备份在服务器 `/root/jingfaka-before-https.nkMYKiaZ`。需回滚时同步恢复原 IP 站点配置、两个应用配置及上述三个域名字段，再检查并重载 Nginx、重启 Web 容器。

现有站点的文件路径与 Docker 布局见 [Docker 部署记录](177.2.18.123-docker.md)。

## 店铺链接修复待发布

2026-12-05（Asia/Dubai），已用 `01d402c` 重新部署本地 Docker Web 容器。商户登录页返回 HTTP 200，短网址回归检查通过，登录后从「店铺管理」点击「店铺链接」可查看店铺地址和二维码。

线上 HTTPS 首页在发布前返回 HTTP 200。原 SSH 会话已到期，公钥登录被拒绝。线上代码发布、短网址配置核对和商户菜单验收待接通 SSH 后执行。`site_domain_short` 用于配置短网址服务，发现仍为本站 URL 时应清空该值；`site_domain` 和 `site_shop_domain` 使用实际站点域名。
