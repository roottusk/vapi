# vAPI

[![License](https://img.shields.io/github/license/roottusk/vapi)](https://www.gnu.org/licenses/gpl-3.0)
[![Release](https://img.shields.io/github/v/release/roottusk/vapi)](https://github.com/roottusk/vapi/releases)
[![PHP](https://img.shields.io/badge/php-8.4-yellow)](https://github.com/roottusk/vapi)
[![Laravel](https://img.shields.io/badge/Laravel-11-orange)](https://github.com/roottusk/vapi)

<p align="center">
<img src="vapi_logo.png" alt="vAPI logo">
</p>

**vAPI** (Vulnerable Adversely Programmed Interface) is a self-hostable API lab that exercises **OWASP API Top 10** scenarios, plus Arena challenges (JWT, SSRF, XSS).

> Intentionally insecure. Do not expose to untrusted networks.

## Quick start (Docker)

Requirements: Docker + Docker Compose.

```bash
git clone https://github.com/roottusk/vapi.git
cd vapi
docker compose up -d --build
```

`vapi/vendor` is not committed. The image runs `composer install` from `vapi/composer.lock`. Because Compose bind-mounts `./vapi`, the entrypoint also installs dependencies on first start if `vendor/autoload.php` is missing or the lockfile is newer. The first boot needs network access to Packagist.

Or:

- Windows: `powershell -File .\scripts\up.ps1`
- Linux/macOS: `./scripts/up.sh`

| Service | URL |
|---------|-----|
| App / docs | http://localhost:8888/vapi |
| phpMyAdmin | http://localhost:8889 |
| MySQL | `localhost:3306` — db `vapi`, user/pass `vapi` / `vapi123456` |

> Default host ports are **8888** (app) and **8889** (phpMyAdmin). On some Windows setups, 8000/8080 sit in Hyper-V excluded ranges and fail to bind.

On first boot the entrypoint installs Composer packages if needed, waits for MySQL, creates `.env` from `.env.example` if needed, and generates `APP_KEY`.

## Postman

Import:

- `postman/vAPI.postman_collection.json`
- `postman/vAPI_ENV.postman_environment.json`

Set `host` to `localhost:8888` (or use the public workspace: https://www.postman.com/roottusk/workspace/vapi/).

## Manual (without Compose)

1. PHP 8.4+, Composer, MySQL  
2. Import `database/vapi.sql`  
3. `cd vapi && cp .env.example .env && composer install && php artisan key:generate`  
4. Point `DB_*` in `.env` at your MySQL  
5. `php artisan serve --port=8888`

## Lab auth (revamp)

Challenge auth is centralized under `lab.*` middleware aliases (see `vapi/bootstrap/app.php` and `vapi/app/Http/Middleware/Lab/`):

| Alias | Used by | Pattern |
|-------|---------|---------|
| `lab.basic` | API1, API5, API6, API7 login | `Authorization-Token: base64(user:pass)` |
| `lab.token` | API2 | Opaque DB token |
| `lab.apikey` | API4 | Static lab API key after OTP |
| `lab.session` | API7 key | PHP `$_SESSION` |
| `lab.authkey` | API8 | Auth key after injectable login |
| `lab.jwt` | Arena JWT | Weak JWT (accepts `alg=none`) |

Intentional weaknesses remain for teaching; structure is shared so each endpoint’s auth is explicit in `routes/api.php`.

## Authorization

The `Authorization-Token` header is the base64 encoding of `username:password`.

**Example:**

- Username: `foo`
- Password: `foo`
- Combined: `foo:foo`
- Base64 encoded: `Zm9vOmZvbw==`
- Authorization-Token header: `Zm9vOmZvbw==`

Send that value as the `Authorization-Token` header on API requests that use basic lab auth (`lab.basic`). Other challenges use the tokens or keys listed in the lab auth table above.

## Releases

Push a version tag to publish a GitHub Release and container image:

```bash
git tag v2.0.0
git push origin v2.0.0
```

Or run **Actions → Release → Run workflow** for an existing `v*` tag. Images publish to `ghcr.io/roottusk/vapi`.

## Helm

Chart: `vapi-chart/`. Requires secret `vapi` with `DB_USERNAME` / `DB_PASSWORD`. See chart `values.yaml` notes for MySQL root password consistency.

## Contributing

See `CONTRIBUTING.md` for adding Arena challenges.

## License

GPL v3 — see `LICENSE`.
