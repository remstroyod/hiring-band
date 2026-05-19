# WordPress Draft Creator

A Laravel artisan command that creates a draft post on any WordPress site via the WordPress REST API.

---

## Requirements

- PHP 8.1+
- Composer
- Docker + Docker Compose (for the containerised setup)

---

## Installation

### With Docker (recommended)

```bash
# 1. Clone the repository
git clone <repo-url>
cd hiring-band

# 2. Copy the environment file
cp .env.example .env

# 3. Build and start the containers
docker compose up -d --build

# 4. Install PHP dependencies
docker compose run --rm composer install

# 5. Generate the application key
docker compose run --rm artisan key:generate
```

### Without Docker (local PHP)

```bash
composer install
cp .env.example .env
php artisan key:generate
```

---

## Usage

### Command signature

```
php artisan wp:create-draft <site> <username> <password> [--title=] [--content=]
```

| Argument / Option | Required | Description |
|---|---|---|
| `site` | Yes | WordPress site base URL, e.g. `https://example.com` |
| `username` | Yes | WordPress username |
| `password` | Yes | WordPress password or [Application Password](https://make.wordpress.org/core/2020/11/05/application-passwords-integration-guide/) |
| `--title` | No | Post title (default: `Test Draft Post`) |
| `--content` | No | Post content (default: placeholder text) |

### Run locally

```bash
php artisan wp:create-draft https://example.com admin secret123
```

With custom title and content:

```bash
php artisan wp:create-draft https://example.com admin secret123 \
  --title="My Draft" \
  --content="Hello from the API."
```

### Run via Docker

```bash
docker compose run --rm artisan wp:create-draft https://example.com admin secret123
```

---

## Output examples

**Success:**
```
Draft created successfully. Post ID: 42
```

**Wrong credentials:**
```
Authentication failed: invalid username or password.
```

**Site unreachable or timeout:**
```
Cannot connect to 'https://example.com': cURL error 6: Could not resolve host
```

**Insufficient permissions:**
```
Permission denied: the user does not have permission to create posts.
```

**REST API disabled or wrong URL:**
```
WordPress REST API not found at 'https://example.com/wp-json/wp/v2/posts'. Ensure the REST API is enabled on the site.
```

---

## How it works

1. The command receives the site URL, username, and password as positional arguments.
2. It instantiates `WordPressService` and calls `createDraft()`.
3. `WordPressService` sends a `POST /wp-json/wp/v2/posts` request using the Laravel `Http` facade with HTTP Basic Auth and a 15-second timeout.
4. On success the WordPress API returns the created post object — the command prints its `id`.
5. On any failure a typed `WordPressApiException` is thrown with a clear, human-readable message.

### Application Password (recommended for WordPress 5.6+)

WordPress Application Passwords are safer than using your account password directly.
Generate one at: **WP Admin → Users → Profile → Application Passwords**.

```bash
php artisan wp:create-draft https://example.com admin "AbCd EfGh IjKl MnOp"
```

---

## HTTP API

The same functionality is available as a REST endpoint (server must be running).

### Create a draft

```
POST /api/wordpress/drafts
Content-Type: application/json
```

**Request body:**

| Field | Required | Description |
|---|---|---|
| `site` | Yes | WordPress site base URL |
| `username` | Yes | WordPress username |
| `password` | Yes | WordPress password or application password |
| `title` | No | Post title (default: `Test Draft Post`) |
| `content` | No | Post content (default: placeholder text) |

**Example with curl:**

```bash
curl -X POST http://localhost:8000/api/wordpress/drafts \
  -H "Content-Type: application/json" \
  -d '{
    "site": "https://example.com",
    "username": "admin",
    "password": "AbCd EfGh IjKl MnOp",
    "title": "My Draft",
    "content": "Hello from the API."
  }'
```

**Success response `201 Created`:**
```json
{
  "post_id": 42,
  "message": "Draft created successfully."
}
```

**Error response (e.g. `401 Unauthorized`):**
```json
{
  "message": "Authentication failed: invalid username or password."
}
```

**HTTP status codes returned:**

| Status | Scenario |
|---|---|
| `201 Created` | Draft created successfully |
| `400 Bad Request` | Validation error (missing / invalid fields) |
| `401 Unauthorized` | Wrong username or password |
| `403 Forbidden` | User lacks permission to create posts |
| `404 Not Found` | WordPress REST API not found at the given URL |
| `502 Bad Gateway` | Site unreachable or connection timed out |
| `422 Unprocessable Entity` | Other API-level error |

---

## Project structure

```
app/
├── Console/
│   └── Commands/
│       └── CreateWordPressDraft.php   # Artisan command — parses input, outputs result
├── Exceptions/
│   └── WordPressApiException.php      # Typed exception with named constructors per error case
└── Services/
    └── WordPressService.php           # WordPress REST API client using the Http facade
├── Http/
│   └── Controllers/
│       └── WordPressController.php
```
