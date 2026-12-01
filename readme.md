<div align="center">

# 🌌 STAYHUB

### *Find Your Stay, Feel At Home.*

<img width="100%" alt="STAYHUB Preview" src="./images/Screenshots/homescreen.png"/>

<br>

![Status](https://img.shields.io/badge/STATUS-IN%20DEVELOPMENT-111827?style=for-the-badge&labelColor=0f172a&color=f4a261)
![Backend](https://img.shields.io/badge/BACKEND-PHP%20%7C%20MYSQL-111827?style=for-the-badge&labelColor=0f172a&color=f4a261)
![Frontend](https://img.shields.io/badge/FRONTEND-HTML%20%7C%20CSS%20%7C%20JS-111827?style=for-the-badge&labelColor=0f172a&color=f4a261)

<br>

### ✨ Luxury • Comfort • Trusted Stays

</div>

---

# 🌙 About STAYHUB

STAYHUB is a modern accommodation platform designed to help travelers, students, couples, families, and solo guests discover premium places to stay with ease.

The platform focuses heavily on:
- Modern luxury-inspired UI
- Glassmorphism aesthetics
- Smooth user experience
- Beautiful accommodation discovery
- Seamless booking flow
- Responsive design
- Real-world backend integration

The goal behind STAYHUB is to create a platform that feels cinematic, modern, premium, and comfortable while still remaining functional and user-friendly.

---

# 🛠️ Current Features

## ✔️ Completed
- Luxury-inspired landing page
- Responsive navigation bar
- Login & registration pages
- Accommodation display system
- Search functionality
- Dynamic accommodation cards
- MySQL database integration
- PHP backend structure
- Smooth glassmorphism UI
- Pop-up/modal interactions
- Booking flow foundation

---

# 🚧 Still In Development

- Full booking system
- Payment integration
- User dashboard
- Admin dashboard
- Landlord management system
- Reviews & ratings
- Favorites/wishlist
- Messaging system
- Advanced filtering
- Mobile responsiveness improvements
- Security improvements
- Email notifications

---

# 🎨 Design Philosophy

STAYHUB was designed around:
- Dark cinematic interfaces
- Soft blur/glass effects
- Warm premium accent colors
- Smooth rounded layouts
- Minimal clutter
- Luxury travel aesthetics

The interface aims to create a modern premium experience rather than a traditional booking website.

---

# ⚡ Technologies Used

## Frontend
- HTML5
- CSS3
- JavaScript

## Backend
- PHP
- MySQL

## Development Tools
- VS Code
- WAMP Server
- phpMyAdmin

---

# 📂 Project Structure

```bash
STAYHUB/
│
├── css/
├── js/
├── images/
├── php/
├── database/
│
├── homepage.html
├── homepage.php
├── login.php
├── register.php
└── README.md
```

---

# 🔍 Features Overview

### 🏠 Accommodation Discovery
Users can explore beautiful verified accommodations with modern card layouts and smooth interactions.

### 🔐 Authentication System
Secure login and registration system for users and landlords.

### 🌃 Modern UI/UX
Luxury glassmorphism styling with cinematic visuals and smooth spacing.

### 🧭 Search Functionality
Search accommodations and explore available stays easily.

---

# 📸 Preview

## Landing Page

<img width="70%" alt="STAYHUB Landing Page" src="./images/Screenshots/landing.png"/>

---

# 👨‍💻 Developer

## Damien Swarts

ICT Applications Development Student

Focused on:
- Software Development
- UI/UX Design
- Backend Systems
- Real-world Projects
- Modern Web Experiences

---

# ⚠️ Disclaimer

This project is still actively being developed and is not yet complete.

Some features are currently experimental or unfinished and will continue to improve over time.

---

<div align="center">

# 🌌 STAYHUB

### *Luxury Living Starts Here.*

</div>
## Run locally

1. Start MySQL and Apache in WAMP. Open `http://localhost/StayHub/` (HTML previews and `file://` do not execute PHP).
2. For a fresh installation, import `schema.sql` with phpMyAdmin. Do not reimport over an existing database. The existing `cput_stays` tables are supported without a migration.
3. Copy `config.example.php` to `config.local.php` and supply your MySQL credentials. The local config is ignored by Git. Alternatively set `STAYHUB_DB_HOST`, `STAYHUB_DB_PORT`, `STAYHUB_DB_NAME`, `STAYHUB_DB_USER`, and `STAYHUB_DB_PASSWORD`.
4. Register a host, add accommodation and room inventory, then register a student to request a stay. Hosts approve/reject requests in Bookings; students view or cancel eligible bookings in My Bookings.

PHP 8.1+ with mysqli/mysqlnd and MySQL with InnoDB are required. For development without Apache, run `php -S 127.0.0.1:8085` from this directory.

Room prices are charged per night. Pending and confirmed bookings reserve inventory until rejected or cancelled; inventory is conservative across date ranges. Future date-specific inventory and automatic checkout release are not implemented. Passwords require 8�72 bytes. Host access comes from the registered account role, regardless of email domain.

Online payments require a payment provider and verified webhook integration. The payment page currently provides information only; it never charges a card or records a fabricated successful payment. Bursary funding does not automatically imply payment approval.

Backend validation: PHP syntax checks plus HTTP integration checks cover student/host registration, ordinary-email host login, protected account pages, listing creation, booking totals, sold-out inventory, approval, cancellation, repeated cancellation, CSRF checks, and search. Test records were removed after verification.
