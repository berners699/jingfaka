# CodeGraph 安装与使用

## 本次结果

- 检查发现全局 CLI 已安装：`codegraph --version` 返回 **1.6.1**，无需重复下载安装。
- 已运行 `codegraph init --yes .` 建立 `.codegraph/` 索引。
- 已运行 `codegraph install --target codex --location local --yes`，生成 `.codex/config.toml` 与根目录 AGENTS.md。
- 当前项目使用 CLI 已成功执行 explore、node、status；MCP 是否出现在新会话工具列表需要重启并信任项目后确认，本次不声称已完成 MCP 会话握手。
- 首次索引输出 5,606 个文件、147,940 个节点和 280,368 条边；随后 status 显示 5,608 个文件。配置文件/自动同步期间计数可变化，实时以 status 为准。数据库约 435 MB。

## Codex 配置

```toml
[mcp_servers.codegraph]
command = "codegraph"
args = ["serve", "--mcp"]
```

Codex 必须信任项目才启用项目配置；安装器提示需重启 agent。确保 agent 进程的 PATH 能找到 codegraph；如果交互 shell 可运行但 MCP 找不到命令，可在本机配置中使用 `command -v codegraph` 返回的绝对路径。不同机器路径不同，不在通用配置中硬编码用户目录。

## 常用命令

在仓库根目录执行：

```bash
codegraph --version
codegraph status
codegraph explore "OrderMaster PayService completeOrder"
codegraph node application/route.php --file application/route.php --limit 100
codegraph callers completeOrder
codegraph impact completeOrder
codegraph sync
```

需要重建时执行 `codegraph index .`。新环境有 CLI 后执行：

```bash
codegraph init --yes .
codegraph install --target codex --location local --yes
```

## 范围与限制

该仓库索引包含大量第三方 PHP/JavaScript 与混淆代码，节点多不代表语义完整。explore 使用字面符号和文件名更可靠；缺少符号的配置文件可用 node 的 file 模式读取。动态字符串、eval 和远端插件不能只依靠调用图解释。

`.codegraph/` 是本机可再生索引，已在 `.gitignore` 排除；不要上传到生产 Web 目录或版本库。索引可含源码与敏感信息，按源码权限管理。这里仅配置本项目，不修改用户全局 Codex 配置。
