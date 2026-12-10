# Ringerike Friidrettsklubb | Sports Club Management System

A PHP-based web application developed as a team project for the administration of a sports club. The project combines a public website, role-oriented administration interfaces and a relational PostgreSQL database hosted through Supabase.

## Project overview

The application was designed to simplify the management of club members, coaches, training groups, events, sports results, payments and news.

### Intended user roles

- **Members:** registration, login and access to their own club information.
- **Coaches:** administration of training groups, events and sports results.
- **Administrators:** management of members, coaches, events, payments, news and membership requests.

These describe the original project requirements. The current source snapshot does not contain every member-facing page, and role-based permissions require further validation before production use.

## Technology stack

| Layer | Technology |
| --- | --- |
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP, PDO |
| Database | PostgreSQL (Supabase) |
| Authentication | PHP sessions and password verification, with Supabase Auth integration for selected workflows |
| Deployment | Docker, Apache; original hosting documented as Render |

## Repository structure

```text
Backend/          PHP login and database integration
  Admin/          Administration pages and request handlers
  Trener/         Coach interfaces
Frontend/         Public-facing pages, shared layout and assets
index.php         Website entry point
Dockerfile        PHP/Apache container definition
db_script.txt     Historical SQL schema
.env.example      Environment variable reference
```

## Running locally

### Prerequisites

- Docker, or a PHP environment with PDO PostgreSQL support and the extensions required by the application (including cURL for Supabase API calls).
- A separate PostgreSQL/Supabase test database with the schema expected by the application.
- Appropriate Supabase API configuration for features that use authentication or storage.

### Environment configuration

Copy the example file to a local `.env` file (PowerShell):

```powershell
Copy-Item .env.example .env
```

Fill in the values using the credentials of an authorized test environment. Never commit the resulting file.

| Variable | Purpose |
| --- | --- |
| `DB_HOST` | PostgreSQL server hostname |
| `DB_PORT` | PostgreSQL port (defaults to 5432) |
| `DB_NAME` | Database name |
| `DB_USER` | Database username |
| `DB_PASSWORD` | Database password |
| `SUPABASE_ANON_KEY` | Existing Supabase Auth API key setting |
| `SUPABASE_SERVICE_ROLE_KEY` | Existing privileged server-side API key setting |

The PHP application reads process environment variables, not the local .env file automatically. Docker can inject these using the commands below. For Render or another hosting platform, configure the variables in the service's environment settings before deploying this version. Keep the existing Supabase API key settings and database connection mode unchanged unless intentionally migrating them.

```bash
docker build -t ringerike-club .
docker run --rm --env-file .env -p 127.0.0.1:8080:80 ringerike-club
```

Open http://localhost:8080 after the container starts. The original Dockerfile has not been changed; verify extension availability and all required workflows in a test environment before deploying.

**Database setup limitation:** `db_script.txt` is a historical, incomplete schema and is not a complete migration for the current application. Do not run it against an existing production database. Obtain or reconstruct an authorized, sanitized schema for a fresh test environment.

## Individual contributions

Selected commits associated with Younes El Hankouri's GitHub account document contributions to:

- Member management, parameterized SQL operations and Supabase integration ([commit 5c705b52](https://github.com/younesahanko1109/ringerike-friidrettsklubb/commit/5c705b5216c9a3b75b33637959a9433d4cecccd8)).
- Password-reset functionality ([commit f87f03e5](https://github.com/younesahanko1109/ringerike-friidrettsklubb/commit/f87f03e5355db028f381161e5b8caa46efde5a7a)).
- Coach and event administration ([coach commit](https://github.com/younesahanko1109/ringerike-friidrettsklubb/commit/7bada528b53689665ac04f940a7d17742715d193), [event commit](https://github.com/younesahanko1109/ringerike-friidrettsklubb/commit/56b26463ef787609f75741121a418dfe08932d45)).

This is a collaborative project; the list does not imply sole authorship of the application.

## Security and development status

- Database credentials are supplied through server-side environment variables in this version.
- Password hashing and parameterized queries are used in several existing workflows.
- The three existing database include paths are retained and use a shared PDO configuration.
- Real member data must not be used in public demonstrations or test environments.

This is an educational project, not a production-security certification. Full integration testing, authorization review, complete database migrations and automated tests remain necessary. Do not deploy against a live database before validating the configuration and application behavior.

## Verification checklist

Before a deployment, verify the database connection from the public, administrator and coach interfaces using a test database; check login/logout, password reset, and authorized member, event and payment operations. Confirm that configuration errors return a generic error response and that no credentials appear in logs or source control.

### Access-control regression tests

Run `php tests/access_control.php` using PHP 8.1 or newer with CLI process execution enabled. These tests simulate administrator and coach sessions and check authorization and administrator CSRF validation. They do not use network services or a database. Run `php tests/coach_validation.php` for additional input-validation cases. GitHub Actions runs both suites and PHP syntax checks.

### Remaining integration work

The coach pages now require a coach session and limit reads to the coach's assigned groups, members and events using the existing database relationships. These relationships and the filtering queries must be verified against a sanitized test database before deployment. The coach area now includes separate POST handlers with session-bound CSRF protection and ownership predicates in each database write. Coaches can manage their own events and assigned members' results and event registrations; group editing is scoped to assigned groups, while deleting groups and changing coach assignments remain administrator-only. These are intended restrictions based on the existing group relationships, not a verified production policy. Run the write workflows against a sanitized test database before deploying. Password recovery no longer copies the access token into the query string. The branch validates POST requests, password requirements and the Supabase user identity, then updates only the uniquely mapped member's local password hash. The browser expects the original Supabase recovery fragment. Administrator and coach recovery are intentionally not enabled through this route because their Auth ID mappings are not documented. The local password and Supabase Auth password remain separate in the original architecture; migration to a single credential source and verification of recovery-link behavior, expiry, replay and revocation require access to a test Supabase project. The browser's recovery type marker is not server-side proof of a recovery-only token. The existing production environment has not been changed.

## License and data

No open-source license has been granted in this repository. Obtain the necessary permissions from project contributors and other rights holders before reusing or redistributing code, images, or data.
