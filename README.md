# Smart Support Ticket System (Laravel 11)

Minimal backend API for support tickets.  

---

## Requirements
- Docker
- Docker Compose

---

## Ports
This project uses these ports by default:
- App (Laravel): `8088` → `http://localhost:8088`
- MySQL: `3309` (host) → `3306` (container)

If you want to change ports — edit `docker-compose.yml`.

---

## Installation / Setup

### Build & start containers
```bash
docker compose up -d --build
```

### Install Laravel dependencies (Composer)
```bash
docker compose exec app composer install
```

### Create .env (if missing)
```bash
cp .env.example .env
```

### Generate APP_KEY (required)
```bash
docker compose exec app php artisan key:generate
```

### Run migrations
```bash
docker compose exec app php artisan migrate
```

### (Optional) run queue worker (separate terminal):
```bash
docker compose up -d queue
# or see logs:
docker compose logs -f queue
```

### Env configuration (OpenAI)

Add these variables to your .env file (each on its own line):
```bash
AI_DRIVER=openai
OPENAI_API_KEY=sk-...your-key-here...
OPENAI_MODEL=gpt-4o-mini
```

---

## API

Base URL: http://localhost:8088

### Create ticket — POST /api/tickets
```bash
curl -X POST "http://localhost:8088/api/tickets" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Payment failed",
    "description": "I tried to pay with my card but the transaction fails with an error. Please help."
  }'
```

### Get ticket — GET /api/tickets/{id}
```bash
curl "http://localhost:8088/api/tickets/1"
```

---

## Make commands

### Enter container shell
```bash
make bash
```

### Run tests
```bash
make test
```
