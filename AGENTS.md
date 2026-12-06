<!-- CODEGRAPH_START -->

## CodeGraph

In repositories indexed by CodeGraph (a `.codegraph/` directory exists at the repo root), reach for it BEFORE grep/find or reading files when you need to understand or locate code:

- **MCP tool** (when available): `codegraph_explore` answers most code questions in one call — the relevant symbols' verbatim source plus the call paths between them, including dynamic-dispatch hops grep can't follow. Name a file or symbol in the query to read its current line-numbered source. If it's listed but deferred, load it by name via tool search.
- **Shell** (always works): `codegraph explore "<symbol names or question>"` prints the same output.

If there is no `.codegraph/` directory, skip CodeGraph entirely — indexing is the user's decision.

<!-- CODEGRAPH_END -->

## 项目交付约定

- 用户已授权：本项目任务完成验证后，新增或修改内容自动提交并推送到远程当前任务分支，无需逐次询问是否推送。
- 只提交本次任务产生或用户明确授权的内容；不混入其他未授权工作。
- 推送前检查秘密泄露、差异和相应测试；密码、私钥、备份、会话及本地运行制品不得进入 Git。
- 保留现有项目文件；没有用户明确授权时不删除原文件，不强制覆盖远程历史。
- 部署仍有待验收项时，文档必须如实标记，新增验收结果也按此约定同步推送。
