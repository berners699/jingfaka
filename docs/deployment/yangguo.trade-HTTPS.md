# yangguo.trade 域名与 HTTPS 操作记录

2026-12-05 核对公开 DNS，`yangguo.trade` 的 A 记录为 `177.2.18.123`，未查到 AAAA 记录。权威 DNS 由 Cloudflare 托管。

目标应用是服务器 `/srv/jingfaka-docker` 下的 Jingfaka Docker 站点，Nginx 上游为 `127.0.0.1:18081`。服务器连接需要重新完成 SSH 认证。

| 项目 | 状态 |
| --- | --- |
| 域名 A 记录 | 已核对 |
| Nginx 域名站点与 HTTPS 证书 | 待取得 SSH 会话后配置 |
| HTTP 跳转、应用域名、外网访问和续期演练 | 待验收 |

现有站点部署见 [Docker 部署记录](177.2.18.123-docker.md)。
