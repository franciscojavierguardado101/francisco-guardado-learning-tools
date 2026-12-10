# Francisco Guardado Learning Tools

An LTI 1.3 Tool Provider built with Laravel 12. This application implements the full IMS Global Learning Tools Interoperability (LTI) 1.3 specification, allowing any LMS platform (Canvas, Moodle, Blackboard, D2L Brightspace) to launch into it as an external learning tool.

The launch flow was verified end-to-end against the [IMS Global LTI Reference Implementation](https://lti-ri.imsglobal.org), receiving a signed JWT from the platform, validating it against the platform's published JWKS keys, and rendering the decoded user, course, and role context.

---

## What is LTI 1.3

LTI (Learning Tools Interoperability) is the IMS Global standard that allows a Learning Management System to embed and launch external tools inside a course. When a student or instructor clicks a tool link in Canvas or Moodle, the LMS does not simply navigate to a URL. It initiates an OpenID Connect (OIDC) third-party login flow, signs a JWT identity token with an RSA private key, and POSTs that token to the tool. The tool then validates the JWT signature against the LMS's published JWKS endpoint and reads the user identity, course context, and role claims from the token body.

LTI 1.3 replaces the older OAuth 1.0-based LTI 1.1 and is the current standard required by all major LMS vendors.

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 12 (PHP 8.2) |
| LTI 1.3 library | `packbackbooks/lti-1p3-tool` v6.4 |
| Database | SQLite (local dev) / MySQL or PostgreSQL (production) |
| Cache / Nonce store | Laravel Cache (file driver locally) |
| HTTP client | Guzzle (used by `LtiServiceConnector` to fetch JWKS) |
| Frontend | Blade + Tailwind CSS via CDN |

---

## Launch Flow

```
LMS Platform                        This Tool
    |                                    |
    |-- OIDC Login Request (POST) ------>|  /lti/login
    |                                    |  Validates issuer, generates state+nonce,
    |<-- 302 Redirect (state, nonce) ----|  redirects back to platform auth endpoint
    |                                    |
    |-- Signed JWT (POST) -------------->|  /lti/launch
    |                                    |  Verifies JWT signature against platform JWKS
    |                                    |  Validates nonce, deployment, and claims
    |                                    |  Renders tool with user/course/role data
```

The tool also exposes a `/lti/jwks` endpoint that publishes its own RSA public key so platforms can verify JWTs signed by this tool (used for Deep Linking and Assignment and Grade Services).

---

## Project Structure

```
app/
  Http/Controllers/Lti/
    LtiController.php          # login, launch, and jwks endpoints
    RegistrationController.php # admin UI for managing platform registrations
  Models/
    LtiRegistration.php        # one record per LMS platform (issuer + client_id)
    LtiDeployment.php          # one record per tool deployment within a registration
  Services/
    LtiDatabase.php            # IDatabase implementation - looks up registrations and deployments
    LtiCache.php               # ICache implementation - stores nonces, state, and access tokens
    LtiCookie.php              # ICookie implementation - wraps Laravel cookie
    LtiMessageFactory.php      # Extends MessageFactory to handle stateless OIDC launches

database/migrations/
  create_lti_registrations_table.php   # issuer, client_id, key_set_url, auth endpoints, private key
  create_lti_deployments_table.php     # deployment_id, foreign key to registration

resources/views/
  layouts/app.blade.php        # shared layout with nav and hero
  lti/tool.blade.php           # launch result view (user, roles, course context)
  lti/registrations/           # admin views for platform registration management

routes/web.php                 # all LTI and admin routes
```

---

## Database Schema

**`lti_registrations`** - one row per LMS platform registration

| Column | Description |
|---|---|
| `issuer` | The platform's issuer URL (e.g. `https://canvas.instructure.com`) |
| `client_id` | The client ID assigned by the platform when you register the tool |
| `key_set_url` | The platform's JWKS URL - used to fetch public keys to verify JWTs |
| `auth_token_url` | OAuth 2.0 token endpoint for server-to-server services |
| `auth_login_url` | OIDC initiation endpoint on the platform |
| `auth_server` | Optional auth server override |
| `tool_private_key` | RSA-2048 private key (PEM) generated per registration |

**`lti_deployments`** - one row per tool deployment within a registration

| Column | Description |
|---|---|
| `lti_registration_id` | Foreign key to `lti_registrations` |
| `deployment_id` | The deployment ID string provided by the platform |

---

## Key Implementation Details

### LtiMessageFactory

The `packbackbooks/lti-1p3-tool` v6.4 library changed the launch validation API from `LtiMessageLaunch::validate()` to `MessageFactory::create()`. This project uses a custom `LtiMessageFactory` subclass that overrides `validateNonce` to handle platforms (including the IMS RI free tier) that skip the OIDC initiation step and POST the JWT directly without a `state` parameter. In that case the nonce is accepted once and immediately consumed to prevent replay attacks.

### CSRF Exemption

The `/lti/login` and `/lti/launch` routes are exempted from Laravel's CSRF middleware. The platform POST originates from an external server and cannot carry a Laravel CSRF token. The JWT signature and nonce validation provide the equivalent security guarantee.

### RSA Key Pair Per Registration

Each platform registration stores its own RSA-2048 private key. The corresponding public key is published at `/lti/jwks` so platforms can verify messages signed by this tool. The platform's public key is never stored locally - it is fetched on demand from the platform's `key_set_url` and cached.

---

## Local Setup

```bash
git clone https://github.com/franciscojavierguardado101/francisco-guardado-learning-tools.git
cd francisco-guardado-learning-tools

composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve --port=8001
```

For testing against an external platform (such as the IMS RI), expose your local server with ngrok:

```bash
ngrok http --url=your-static-subdomain.ngrok-free.dev 8001
```

Then set `APP_URL` in `.env` to your ngrok URL so the OIDC redirect target is publicly reachable.

---

## Registering a Platform

Navigate to `/admin/registrations/create`. The form requires the following values from your LMS:

- **Issuer** - the platform's `iss` claim (e.g. `https://lti-ri.imsglobal.org`)
- **Client ID** - assigned when you register the tool in the LMS
- **Key Set URL** - the platform JWKS endpoint
- **Auth Token URL** - OAuth 2.0 token URL
- **Auth Login URL** - OIDC initiation URL

An RSA-2048 key pair is generated automatically on save. The registration detail page shows the values you need to paste back into the LMS:

| Field | Value |
|---|---|
| Tool Launch URL | `/lti/launch` |
| Login Initiation URL | `/lti/login` |
| JWKS URL | `/lti/jwks` |
| Public Key | Shown on the registration detail page |

After saving the registration, add one or more deployment IDs from the LMS under that registration.

---

## Endpoints

| Method | Path | Description |
|---|---|---|
| `POST` | `/lti/login` | OIDC initiation - receives login hint from platform, redirects back |
| `POST` | `/lti/launch` | JWT launch - validates signed token, renders tool |
| `GET` | `/lti/jwks` | Publishes RSA public keys for all registrations |
| `GET` | `/admin/registrations` | List all platform registrations |
| `GET` | `/admin/registrations/create` | Registration form |
| `GET` | `/admin/registrations/{id}` | Registration detail with LMS config values |

---

## Deploying to Railway (free, permanent URL)

Railway gives you a permanent `*.up.railway.app` URL with no cold starts on the free tier. No credit card required to start.

### 1. Create a Railway account

Go to [railway.app](https://railway.app) and sign up with your GitHub account.

### 2. Create a new project

In the Railway dashboard, click **New Project** > **Deploy from GitHub repo** and select this repository.

### 3. Add a MySQL database

Inside your project, click **New** > **Database** > **Add MySQL**. Railway provisions a MySQL instance and injects connection variables automatically.

### 4. Set environment variables

In your app service (not the MySQL service), go to **Variables** and add:

| Variable | Value |
|---|---|
| `APP_KEY` | `base64:LRULYdDbe6web1cqJn3tlwaKP0asYUM3f5HtWGf3ieQ=` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | your Railway public URL (e.g. `https://your-app.up.railway.app`) |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | `${{MySQL.MYSQLHOST}}` |
| `DB_PORT` | `${{MySQL.MYSQLPORT}}` |
| `DB_DATABASE` | `${{MySQL.MYSQLDATABASE}}` |
| `DB_USERNAME` | `${{MySQL.MYSQLUSER}}` |
| `DB_PASSWORD` | `${{MySQL.MYSQLPASSWORD}}` |
| `SESSION_DRIVER` | `file` |
| `CACHE_STORE` | `file` |

The `${{MySQL.VARIABLE}}` syntax is Railway's way of referencing variables from one service inside another.

### 5. Deploy

Railway triggers a deploy automatically when you push to GitHub. The `nixpacks.toml` in this repo tells Railway to run `composer install`, cache the config and routes, run `php artisan migrate --force`, then start the server.

Once the build is green, your public URL is live and permanent.

### 6. Re-register with the LMS

After deploy, go to `https://your-app.up.railway.app/admin/registrations/create` and create a new platform registration using your Railway URL as the base. Update the tool URLs in your LMS to point to the Railway domain instead of the ngrok URL.

---

## License

MIT
