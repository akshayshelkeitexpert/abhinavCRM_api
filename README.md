# abhinavCRM_api

Abhinav CRM PHP REST API (v1) with Docker (MySQL + phpMyAdmin).

## Quick start (Docker)

```bash
cd docker
docker compose up -d
```

- **API:** http://localhost:8080/api/v1/
- **phpMyAdmin:** http://localhost:8081 (root / cms_secret)

All requests need header: `Commtext: TCDS_123!!`

## Repo layout

- `v1/` – PHP API code
- `docker/` – Docker Compose, Dockerfile, schema, Apache config
