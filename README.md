# Containerized PHP + MySQL Stack & CI Pipeline

Demonstrates multi-service local orchestration with `docker-compose.yml`, MySQL health checks, persistent storage volumes, and automated CI validation.

## Quick Start
```bash
docker compose up -d --build
curl -i http://localhost:8080/
```

To stop and clean up containers:
```bash
docker compose down
```

## Interview Talking Points & Troubleshooting
- **Startup Ordering**: Using `depends_on` with `condition: service_healthy` ensures the application does not attempt database connections before `mysqld` is accepting pings.
- **Data Persistence**: Attaching `mysql_data` prevents database loss when containers are recreated.
