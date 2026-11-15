# 本地开发环境

使用 Docker Desktop 运行 PHP 7.0.33 + Apache、Composer 1.10 与独立 MySQL 5.7.44。Apple Silicon 使用 linux/amd64 仿真。仅监听本机 `127.0.0.1:8080`；数据库不映射宿主机端口。

原始源码以只读方式挂载，原有 vendor、数据库配置、云配置和 runtime 不被覆盖。容器使用独立 vendor/runtime/db 数据卷和本地配置覆盖。

## 启动

首次凭据保存在被 Git 忽略的 `.local/dev.env`。后台用户为 `admin`，密码读取其中的 `DEV_ADMIN_PASSWORD`。不要提交或公开该文件。

```bash
python3 docker/dev/prepare.py
docker compose -f compose.dev.yaml build web
docker compose -f compose.dev.yaml up -d db
docker compose -f compose.dev.yaml run --rm --no-deps web php /var/www/html/docker/dev/init-dev.php
docker compose -f compose.dev.yaml up -d web
```

初始化脚本仅对本 Compose 的空数据库导入安装 SQL。已有表时保留原库，不再次初始化；如果初次导入中途失败，应人工检查数据库状态，不能把再次运行的“保留”提示当作初始化成功。原有安装文件保留，Web 安装入口在本环境禁止访问。

- 首页：<http://127.0.0.1:8080/>
- 后台：<http://127.0.0.1:8080/admin>
- 商户登录：<http://127.0.0.1:8080/login>

## 日常操作

```bash
# 查看状态 / 日志
docker compose -f compose.dev.yaml ps
docker compose -f compose.dev.yaml logs --tail=80 web
# PHP 与 Composer
docker compose -f compose.dev.yaml exec web php -v
docker compose -f compose.dev.yaml exec -w /opt/project-deps web composer check-platform-reqs --no-dev
# 停止但保留容器、文件与数据
docker compose -f compose.dev.yaml stop
# 再次启动
docker compose -f compose.dev.yaml start
```

本地初始化禁用支付/代付通道和自动提现，不启动资金任务。真实支付、短信、邮件、跨平台功能需另行配置测试账号并联调。上传目录仍按原始只读源码处理，若需要测试上传，应再为确认后的上传目录配置独立可写卷。

Composer 仅在镜像中的发行副本执行 install，不运行插件或脚本。随包的 think-installer 仅支持 Composer 1 插件 API，因此运行使用与锁文件匹配的 Composer 1.10，并禁用插件与脚本；已随发行包提供的 19 个依赖在镜像中核对并生成自动加载，不升级依赖。为兼容 Composer 1.10，只将副本中的包名 vendor/ 规范为 local/jingfaka，将空 require-dev 保持为 JSON 对象，并将锁文件中的全部 19 个发行依赖加入副本 require 以恢复完整自动加载；仓库 composer.json 与锁文件不修改。数据库配置与云配置通过只读挂载覆盖；本地环境凭据应只由当前用户读取。

参考：[官方 PHP 镜像扩展安装说明](https://hub.docker.com/_/php)、[Composer PHP 支持说明](https://getcomposer.org/doc/00-intro.md)、[Debian 官方归档签名密钥](https://ftp-master.debian.org/keys.html)。这是旧版源码的本地开发环境，不直接用作公网生产部署。
