# Ringerike Friidrettsklubb — Sports Club Management System

A full-stack web application developed for Ringerike Friidrettsklubb, a Norwegian athletics club, as part of a bachelor's degree project in IT and Information Systems at the University of South-Eastern Norway (USN), completed in 2025.

## Project overview

The project was designed to centralise the administration of club members, coaches, training groups, events, sporting results, payments and news in a single web application. It combines a public-facing website with role-specific management interfaces and a relational PostgreSQL database.

## Features

The application was designed around three user roles, with a shared login interface.

### Members

- Membership registration and login
- Personal overview of sporting results, training groups, event registrations and payments

### Coaches

- Coach dashboard and training group overview
- Interfaces for managing sporting results and events
- Interfaces for viewing and editing assigned training groups and participants

### Administrators

- Dedicated administration dashboard
- Member and coach management
- Training group management and coach assignments
- Event management and participant registration
- Management of athletics and bootcamp results
- Payment and club news administration
- Review of membership applications

The public website provides club information, news, events, coaching information and athletics-related content. These features describe the project's intended scope; some member and coach workflows are incomplete in the preserved source snapshot.

## Technologies

| Area | Technologies |
| --- | --- |
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP, PDO |
| Database | PostgreSQL, Supabase |
| Authentication | PHP sessions, password hashing, Supabase Auth integration |
| Deployment | Docker, Apache, Render (original hosting platform) |
| Version control | Git, GitHub |

## System architecture

The frontend presents the public website and role-specific interfaces. PHP handles application logic, database operations, login sessions and administrative workflows. PostgreSQL provides relational data storage through Supabase.

The database design includes relationships between members, coaches, administrators, training groups, events, registrations, sporting results, payments and news.

## Repository structure

| Path | Purpose |
| --- | --- |
| `index.php` | Public website entry point |
| `Frontend/` | Public-facing pages, styling and shared interface components |
| `Backend/` | Login, password recovery and database connectivity |
| `Backend/Admin/` | Administrative interfaces and processing logic |
| `Backend/Trener/` | Coach interfaces |
| `db_script.txt` | Historical SQL schema |
| `Dockerfile` | PHP and Apache container configuration |

## Individual contributions

This was a collaborative academic project. My contributions included work on:

- Member management, database operations and Supabase integration ([commit](https://github.com/younesahanko1109/ringerike-friidrettsklubb/commit/5c705b5216c9a3b75b33637959a9433d4cecccd8)).
- Event administration and server-side processing ([commit](https://github.com/younesahanko1109/ringerike-friidrettsklubb/commit/56b26463ef787609f75741121a418dfe08932d45)).
- Coach management and database updates ([commit](https://github.com/younesahanko1109/ringerike-friidrettsklubb/commit/7bada528b53689665ac04f940a7d17742715d193)).
- Password recovery functionality ([commit](https://github.com/younesahanko1109/ringerike-friidrettsklubb/commit/f87f03e5355db028f381161e5b8caa46efde5a7a)).

These selected commits document individual contributions without implying sole authorship of the system.

## Security and privacy

The project incorporates several security and privacy measures:

- Password hashing and verification using PHP's built-in password functions.
- Parameterised SQL queries through PDO in the main login and management workflows.
- Session-based role checks on protected administrative and coach pages.
- Session ID regeneration following successful login.
- Database password configuration through the server-side `DB_PASSWORD` environment variable rather than hardcoded credentials in the current source.
- Privacy information and a consent-oriented membership registration design.

These measures do not constitute a complete security audit or a guarantee of regulatory compliance.

## Running the project

The original Docker configuration provides a PHP/Apache environment with PostgreSQL PDO support. Running the application requires an appropriately configured test database, the expected database schema, and the necessary server-side configuration.

The current source expects `DB_PASSWORD` for database access. Supabase-dependent workflows also require their corresponding server-side API configuration. Never use real club member data or commit credentials when preparing a demonstration.

The historical `db_script.txt` does not represent a complete schema for the current application. The original hosted environment is not maintained as part of this portfolio project.

## Project status

Completed bachelor's degree project, preserved primarily as an academic portfolio example of full-stack web development, relational database design and collaborative software development.

The source reflects the original educational implementation with limited subsequent security maintenance. It is not presented as a production-ready application.

