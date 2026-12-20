# Containerized PHP Application Delivery | Nginx, PHP-FPM & MySQL

[![CI](https://github.com/ppsudipta/docker-laravel-mysql-cicd/actions/workflows/validate.yml/badge.svg?branch=main)](https://github.com/ppsudipta/docker-laravel-mysql-cicd/actions/workflows/validate.yml)

A production-oriented container delivery reference for a PHP runtime and relational database. The included service is a minimal PHP readiness API, not a full Laravel application.

## Architecture
- Nginx reverse proxy on a loopback-only host port; PHP-FPM behind it.
- Separate frontend and private internal database networks; no database port published.
- File-mounted database credentials, persistent storage, resource bounds, non-root app and proxy, read-only app/proxy filesystems.
- Liveness independent of database readiness. Database errors return a generic HTTP 503 rather than disclosing connection details.
- CI builds and runs the stack, checks both endpoints and verifies database outage behavior.

## Start
```sh
mkdir -p secrets
openssl rand -hex 24 > secrets/db_password
openssl rand -hex 24 > secrets/root_password
chmod 644 secrets/db_password secrets/root_password
chmod 700 secrets
docker compose up -d --build
curl -f http://127.0.0.1:8080/healthz
curl -f http://127.0.0.1:8080/
docker compose down
```
Secrets files are excluded from Git and the build context. Local Compose file mounts are not a centralized secrets manager. Use a protected secrets provider in shared infrastructure.

## Release operations
Inspect health, logs and application readiness before traffic promotion. Keep immutable scanned image digests; integrate TLS, centralized logs, a managed database or tested volume backup, and environment-specific secrets before real deployment. Roll back to the reviewed previous image and configuration; coordinate schema compatibility independently. Do not remove persistent volumes without a verified backup.

Integration tests run in disposable CI; the repository does not claim a deployed production service.

[Operations and release contract](docs/operations.md) · [Validation workflow](.github/workflows/validate.yml)
