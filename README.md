# UAServer site operations

This repository is the deployment and operations control plane for https://uaserver.pp.ua/.
It is intentionally separate from the Windows UAServer application repository.

## Protected deployment

Only files placed under `deploy/` are copied to the hosting account. The workflow never mirrors the repository root and never uses rsync `--delete`, so WordPress core, uploads, plugins, themes, wp-config.php and unrelated site files are not removed.

GitHub Actions repository secrets required:
- `SSH_KEY` — private deployment key
- `SSH_HOST` — HyperHost SSH hostname
- `SSH_USERNAME` — hosting SSH username

Target: `/home/h75294c/uaserver.pp.ua/`

## WordPress / UA Cloud Agent

The primary control plane is the existing UA Project Manager installation and its built-in UA Cloud Agent MCP API:

- Health: `/wp-json/uapm-cloud-agent/v1/health`
- MCP: `/wp-json/uapm-cloud-agent/v1/mcp`
- OAuth discovery: `/.well-known/oauth-authorization-server`

Do not install a second copy of the UA Cloud Agent Bridge on the main site: UA Project Manager already registers the bridge routes. Duplicate registration could conflict.

## Safety rules

- Never change the plugin updater implementation as part of unrelated tasks.
- Never deploy repository root over WordPress.
- Never use destructive sync flags.
- Keep secrets in GitHub Actions secrets, never in repository files.
- Database writes and content publishing must use the existing UA Cloud Agent approval queue.
- Back up before migrations or bulk content changes.
