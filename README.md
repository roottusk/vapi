# vAPI [![Tweet](https://img.shields.io/twitter/url/http/shields.io.svg?style=social)](https://twitter.com/intent/tweet?text=Check%20out%20vAPI%20on%20Github!&url=https://github.com/roottusk/vapi&via=vk_tushar&hashtags=apisecurity,apitop10,owasp)

[![Docker](https://img.shields.io/badge/docker-support-%2300D1D1)](https://github.com/roottusk/vapi#installation-docker) 
[![Build Status](https://app.travis-ci.com/roottusk/vapi.svg?branch=master)](https://app.travis-ci.com/roottusk/vapi)
[![License: GPL v3](https://img.shields.io/badge/License-GPLv3-blueviolet.svg)](https://www.gnu.org/licenses/gpl-3.0)
[![Version](https://img.shields.io/badge/version-v1.3-blue)](https://github.com/roottusk/vapi) 
[![PHP](https://img.shields.io/badge/php-7.3^-yellow)](https://github.com/roottusk/vapi)
[![Laravel](https://img.shields.io/badge/Laravel-8-orange)](https://github.com/roottusk/vapi)
[![Issues](https://img.shields.io/github/issues-closed/roottusk/vapi?color=%23eb3434)](https://github.com/roottusk/vapi/issues)

<p align="center">
<img src="vapi_logo.png" >
</p>

vAPI is Vulnerable Adversely Programmed Interface which is Self-Hostable API that mimics OWASP API Top 10 scenarios in the means of Exercises. 

# Requirements

* PHP
* MySQL
* PostMan
* MITM Proxy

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

## Starting MySQL service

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

## Authorization

The `Authorization-Token` is a base64 encoded result of the username and password combined in the following format: `username:password`

**Example:**
- Username: `foo`
- Password: `foo`
- Combined: `foo:foo`
- Base64 Encoded: `Zm9vOmZvbw==`
- Authorization-Token Header: `Zm9vOmZvbw==`

Use this token in the `Authorization-Token` header when making API requests.

# Deployment

- Username: `foo`
- Password: `foo`
- Combined: `foo:foo`
- Base64 encoded: `Zm9vOmZvbw==`
- Authorization-Token header: `Zm9vOmZvbw==`

Send that value as the `Authorization-Token` header on API requests that use basic lab auth (`lab.basic`). Other challenges use the tokens or keys listed in the lab auth table above.

## Releases

Push a version tag to publish a GitHub Release and container image:

The MYSQL_ROOT_PASSWORD on line 232 in the `values.yaml` must match that on line 184 in order to work. 

# Presented At

[OWASP 20th Anniversary](https://owasp20thanniversaryevent20.sched.com/event/ll1k)

[Blackhat Europe 2021 Arsenal](https://www.youtube.com/watch?v=7_Q5Rlm7Too)

[HITB Cyberweek 2021, Abu Dhabi, UAE](https://cyberweek.ae/2021/hitb-armory/)

[@Hack, Riyadh, KSA](https://athack.com/speakers?keys=Tushar)

# Upcoming

[APISecure.co](https://apisecure.co/)

# Mentions and References

[1] https://apisecurity.io/issue-132-experian-api-leak-breaches-digitalocean-geico-burp-plugins-vapi-lab/

[2] https://dsopas.github.io/MindAPI/references/

[3] https://dzone.com/articles/api-security-weekly-issue-132

[4] https://owasp.org/www-project-vulnerable-web-applications-directory/

[5] https://github.com/arainho/awesome-api-security

[6] https://portswigger.net/daily-swig/introducing-vapi-an-open-source-lab-environment-to-learn-about-api-security

[7] https://apisecurity.io/issue-169-insecure-api-wordpress-plugin-tesla-3rd-party-vulnerability-introducing-vapi/

Or run **Actions → Release → Run workflow** for an existing `v*` tag. Images publish to `ghcr.io/roottusk/vapi`.

## Helm

Chart: `vapi-chart/`. Requires secret `vapi` with `DB_USERNAME` / `DB_PASSWORD`. See chart `values.yaml` notes for MySQL root password consistency.

## Contributing

See `CONTRIBUTING.md` for adding Arena challenges.

* The icon and banner uses image from [Flaticon](https://www.flaticon.com/free-icon/bug_190835)
