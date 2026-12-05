# 本机 Jingfaka MySQL 3306 访问问题

## 问题

执行 `docker compose -f compose.dev.yaml exec db` 进入 Jingfaka 的 MySQL 客户端后，为什么从 Mac 访问 `127.0.0.1:3306` 仍然连不上 Jingfaka 的数据库？

## 实际检查结果

2026-12-05 检查时，本机 Jingfaka 的数据库容器 `jingfaka-dev-db-1` 状态为 healthy。容器内查询确认数据库名为 `jingfaka_dev`，MySQL 监听端口为 `3306`。该容器的宿主机端口映射为空。

`docker compose exec db` 在数据库容器里执行命令，因此命令内的 `127.0.0.1` 指向该容器本身。Mac 上的 `127.0.0.1` 指向 Mac。进入容器内的 MySQL 客户端不会为宿主机发布端口。

检查时，Mac 上的 TCP `3306` 已由另一个名为 `mysql` 的容器发布。Mac 上的数据库客户端连到 `127.0.0.1:3306` 时，访问的是那个容器。MySQL 端口使用数据库协议，终端用 `mysql`，图形客户端则使用 MySQL 连接类型。

## 进入本机 Jingfaka 数据库

在项目目录执行整条命令，保留外层单引号。容器会用已配置的数据库账号和密码登录。

```bash
cd /Users/roysonbilliot/project/jingfaka
docker compose -f compose.dev.yaml exec db sh -ec \
  'MYSQL_PWD="$MYSQL_PASSWORD" exec mysql -h 127.0.0.1 -u"$MYSQL_USER" "$MYSQL_DATABASE"'
```

出现 `mysql>` 后，可以用 `SELECT DATABASE();` 确认当前库，或用 `SHOW TABLES;` 查看表。输入 `exit` 退出。

在 Mac 上核对 Jingfaka 是否发布了数据库端口：

```bash
db_container=$(docker compose -f compose.dev.yaml ps -q db)
docker inspect --format '{{json .HostConfig.PortBindings}}' "$db_container"
```

输出 `{}` 表示该容器没有宿主机端口映射。若后续需要用图形客户端访问 Jingfaka，应为其配置单独的、未占用的本机入口。
