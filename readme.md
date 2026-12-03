<div align="center">

# STAYHUB

### Find your stay, feel at home.

A full-stack accommodation booking demo connecting students and guests with accommodation providers.

[**Explore the live demo**](https://stayhub.infinityfreeapp.com/) · [**Developer portfolio**](https://damien-swarts.pages.dev/)

![Status](https://img.shields.io/badge/STATUS-LIVE%20DEMO-111827?style=for-the-badge&labelColor=0f172a&color=f4a261)
![Backend](https://img.shields.io/badge/BACKEND-PHP%20%7C%20MYSQL-111827?style=for-the-badge&labelColor=0f172a&color=f4a261)
![Frontend](https://img.shields.io/badge/FRONTEND-HTML%20%7C%20CSS%20%7C%20JS-111827?style=for-the-badge&labelColor=0f172a&color=f4a261)

[![Deployment](https://github.com/damienswarts23/StayHub/actions/workflows/deploy.yml/badge.svg)](https://github.com/damienswarts23/StayHub/actions/workflows/deploy.yml)

<img width="100%" alt="StayHub landing page" src="./images/Screenshots/landing.png"/>

</div>

## About

StayHub started as a student accommodation platform and explores the complete interaction between accommodation seekers and landlords: from discovering a stay and creating an account to managing room inventory and responding to booking requests.

The project combines a cinematic, luxury-inspired interface with a PHP backend, relational database and automated deployment pipeline.

## Features

| Student / guest | Landlord / host |
| --- | --- |
| Register and sign in | Register and sign in |
| Browse and search accommodation | Create accommodation listings |
| View room types, prices and availability | Manage room types and inventory |
| Request a booking | Review, approve or reject booking requests |
| View and cancel eligible bookings | View confirmed occupants |
| View profile and payment history | View host dashboard and profile |

### Backend

- Password hashing, session authentication and role-based access checks.
- Prepared SQL statements and server-side input validation.
- CSRF protection on protected state-changing forms.
- Transactional booking and room inventory updates.
- Relational MySQL schema with six core tables: admin, student, accommodation, rooms, booking and payment.

## Preview

<img width="100%" alt="StayHub accommodation browsing interface" src="./images/Screenshots/homescreen.png"/>

## Tech stack

| Layer | Technology |
| --- | --- |
| Frontend | HTML5, CSS3, JavaScript |
| Backend | PHP 8.1+, MySQLi |
| Database | MySQL, InnoDB |
| Hosting | InfinityFree |
| Deployment | GitHub Actions, FTPS |
| Local development | VS Code, WAMP, phpMyAdmin |

## Project structure

```text
StayHub/
├── .github/workflows/deploy.yml
├── images/
├── index.html
├── homepage.html
├── homepage.php
├── login.php
├── logout.php
├── register.php
├── register_student.html
├── register_host.html
├── profile.php
├── admin-panel.php
├── add_accommodation.php
├── booking.php
├── booking-action.php
├── booking-summary.php
├── payment.php
├── payment-summary.php
├── search-api.php
├── bootstrap.php
├── database.php
├── config.example.php
├── schema.sql
└── readme.md
```

Selected files shown; additional views, handlers and image assets are included in the repository.

## Run locally

**Requirements:** PHP 8.1+ with MySQLi and mysqlnd, and a MySQL database using InnoDB.

1. Clone the repository:

   ```bash
   git clone https://github.com/damienswarts23/StayHub.git
   ```

2. For WAMP, place the project in the web root and start Apache and MySQL.
3. For a fresh database, import `schema.sql` using phpMyAdmin. Ensure InnoDB is the default storage engine so the foreign keys and transactions are supported. Do not reimport the schema over an existing installation.
4. Copy `config.example.php` to `config.local.php` and supply your local database credentials. This private configuration file is ignored by Git.
5. Open `http://localhost/StayHub/` if the project is in WAMP's StayHub directory.

Alternatively, start PHP's development server from the project directory while MySQL is running:

```bash
php -S 127.0.0.1:8085
```

Then visit `http://127.0.0.1:8085/`.

To try the booking flow, register a host, create a listing with rooms, then register a student and request a stay.

## Live deployment

The public demo is hosted on InfinityFree with an online MySQL database. GitHub Actions automatically deploys application files when changes are pushed to `main`.

```text
VS Code → GitHub → GitHub Actions → InfinityFree
```

The deployment workflow generates the server database configuration using encrypted repository secrets. Local credentials and SQL scripts are not included in the deployment package.

WAMP is only needed for local development, not for accessing the live website.

## Project status

StayHub is a live portfolio demo under active development, not a production booking service. Use fictional details when testing registration.

- Online payment processing is not connected to a payment provider. The payment page provides information only and does not charge cards.
- Room prices are calculated per night. Pending and confirmed bookings reserve inventory; date-specific inventory and automatic checkout release are not yet implemented.
- Reviews, messaging, notifications and further security and usability improvements remain future work.

The backend development work includes reported PHP syntax and HTTP integration checks for authentication, listing creation, search, booking and booking actions. These checks do not constitute a production security audit.

## Developer

**Damien Swarts** · Software developer

[Developer portfolio](https://damien-swarts.pages.dev/) · [GitHub profile](https://github.com/damienswarts23)

<div align="center">

*Luxury living starts here.*

</div>
