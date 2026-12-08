# Containerized Laravel/PHP + MySQL Stack — Technical Lab

A multi-service Docker Compose demonstration for a PHP/Laravel application runtime with PHP-FPM, Nginx and MySQL. The repository focuses on service dependency handling, health checks, persistent database storage and automated CI validation.

> **Project classification:** Independent technical lab. The repository demonstrates containerized application composition. It should not be described as a complete production deployment pipeline unless additional pipeline stages are implemented and verified.

## Engineering objectives

- Package application runtime components as separate services.
- Use a database health check as a readiness signal for dependent services.
- Persist MySQL data outside the container lifecycle.
- Make local startup and teardown repeatable.
- Validate the Compose-based stack through the repository's CI checks.

## Service topology

| Component | Responsibility |
|---|---|
| Nginx | HTTP entry point for the application container network |
| PHP-FPM | Executes the PHP application runtime |
| MySQL | Relational database service |
| Compose network | Provides service-to-service connectivity |
| Named volume `mysql_data` | Persists database files across container recreation |

## Run locally

```bash
docker compose up -d --build
docker compose ps
curl -i http://localhost:8080/
docker compose logs --tail=100
```

Stop the stack:

```bash
docker compose down
```

The named database volume is intentionally separate from container lifecycle. Removing containers does not necessarily remove named volumes; inspect the volume before any destructive cleanup.

## Engineering decisions

### Health-aware dependency ordering
The Compose configuration uses a MySQL health check and `depends_on` with `condition: service_healthy`. This helps avoid starting the dependent application service before MySQL responds to its health check. It does not replace application-level retry logic: a database can become unavailable after startup.

### Persistent database state
The `mysql_data` named volume preserves database files when containers are recreated. Persistent storage is not a backup. A separate backup and restore process is still required for recoverability.

### Service separation
Keeping Nginx, PHP-FPM and MySQL as distinct services makes responsibilities and logs easier to inspect. Production deployment would require explicit resource limits, network exposure policy, secrets handling, image pinning and persistent storage appropriate to the target platform.

## Troubleshooting workflow

1. Check service state with `docker compose ps`.
2. Inspect startup and runtime logs with `docker compose logs`.
3. Confirm the MySQL health check is passing before diagnosing application connection errors.
4. Verify the application uses the Compose service name and expected internal port for database connectivity.
5. Inspect volume attachment before recreating or deleting database containers.
6. Check the HTTP endpoint from the host and distinguish Nginx errors from PHP application exceptions.

## Security and operational hardening opportunities

The current lab is a local stack demonstration. Before adapting it for shared or production use, add non-root runtime users, pinned image versions, secret injection outside source control, restricted network paths, resource limits, vulnerability scanning, backup/restore testing and explicit deployment/rollback procedures.

## CI scope

The repository describes automated CI validation. This README does not claim a complete build-test-scan-publish-deploy pipeline. Document each implemented job and artifact flow as the workflow evolves.

## Repository

https://github.com/ppsudipta/docker-laravel-mysql-cicd
