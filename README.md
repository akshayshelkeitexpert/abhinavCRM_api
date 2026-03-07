# abhinavCRM_api

Abhinav MEP CRM – PHP REST API (login, signup, contacts, quotes) with Docker (MySQL + phpMyAdmin).

## Database: `abhinavmep_db`

- **users** – login / signup
- **contacts** – name, email, subject, message (from contact form)
- **quotes** – name, email, phone, type, timeline, budget, message (from quote form)

## Quick start (Docker)

```bash
cd docker
docker compose up -d
```

- **API:** http://localhost:8080/api/v1/
- **phpMyAdmin:** http://localhost:8081 (root / cms_secret, DB: abhinavmep_db)

All requests need header: `Commtext: TCDS_123!!`. Protected routes need `Authkey: <token_from_login>`.

## API endpoints

| Purpose        | Method | Path                 | Auth  | Body |
|----------------|--------|----------------------|-------|------|
| Login          | POST   | /common/login        | No    | username, password |
| Signup         | POST   | /common/register     | No    | user_name, user_email, user_phone, user_username, user_password, user_address, user_company_name, user_role |
| Contact create | POST   | /common/contact-create | No  | name, email, subject?, message? |
| Quote create   | POST   | /common/quote-create | No    | name, email, phone?, type?, timeline?, budget?, message? |
| Contact list   | GET    | /admin/contact-list | Yes   | - |
| Contact get    | POST   | /admin/contact-get  | Yes   | id |
| Contact update | PUT    | /admin/contact-update | Yes | id, name?, email?, subject?, message? |
| Contact delete | POST   | /admin/contact-delete | Yes | id |
| Quote list     | GET    | /admin/quote-list   | Yes   | - |
| Quote get      | POST   | /admin/quote-get    | Yes   | id |
| Quote update   | PUT    | /admin/quote-update | Yes   | id, name?, email?, phone?, type?, timeline?, budget?, message? |
| Quote delete   | POST   | /admin/quote-delete | Yes   | id |

## Repo layout

- `v1/` – PHP API code
- `docker/` – Docker Compose, Dockerfile, schema (abhinavmep_db), Apache config

This API folder lives inside **Abhinav_CMS** (Angular). No PHP config changes are required for the move: paths in `header.php` use `__DIR__` / env; Docker runs from `api/docker/` and mounts the `api/` folder, so container paths stay the same.

## API start (Docker)

```bash
cd api/docker
docker compose up -d
```

(From project root, or use the full path to `Abhinav_CMS/api/docker`.)

## API stop

```bash
docker compose down
```