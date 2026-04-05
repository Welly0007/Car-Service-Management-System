# Car Service Management System

A role-based PHP/MySQL web application for managing car service requests between clients and mechanics, with admin management features.

## Overview

This project follows a lightweight MVC-style structure:

- **Models**: simple data classes (`User`, `Client`, `Mechanic`, `Order`, `Feedback`)
- **Controllers**: database/business logic
- **Views**: page rendering + request handling for each role

### User Roles

- **Admin**
  - View dashboard statistics/lists
  - Manage mechanics (add, block/unblock, delete)
  - Update profile

- **Client**
  - Browse mechanics
  - Submit service orders
  - View and delete orders
  - Give ratings/feedback after completion
  - Update profile

- **Mechanic**
  - View assigned orders
  - Submit solutions to complete orders
  - View received feedback and overall rating
  - Update profile

---

## Tech Stack

- **Backend**: PHP (procedural + OOP style)
- **Database**: MySQL / MariaDB
- **Frontend**: HTML, CSS, JavaScript (template assets included)
- **Session Auth**: PHP sessions

---

## Project Structure

```text
<project-folder>/
├── Controllers/
│   ├── AdminController.php
│   ├── AuthController.php
│   ├── ClientController.php
│   ├── DBController.php
│   ├── FeedbackController.php
│   ├── MechanicController.php
│   └── OrderController.php
├── Models/
│   ├── client.php
│   ├── feedback.php
│   ├── mechanic.php
│   ├── order.php
│   └── user.php
├── Views/
│   ├── Admin/
│   ├── Auth/
│   ├── Client/
│   ├── Mechanic/
│   └── assets/
└── sweng.sql
```

---

## Database

The full schema and sample data are in:

- `sweng.sql`

Main tables:

- `users` (authentication + role)
- `admins`
- `clients`
- `mechanics`
- `orders`
- `feedback`

Role mapping in `users.roleId`:

- `1` = admin
- `2` = client
- `3` = mechanic

---

## Setup Instructions (Windows + XAMPP/WAMP)

### 1) Clone or copy project
Place the project inside your web server root, for example:

- `C:\xampp\htdocs\<project-folder>`

### 2) Create database
1. Open phpMyAdmin
2. Create a database named **`sweng`**
3. Import the file **`sweng.sql`**

### 3) Configure DB connection
Open:

- `Controllers/DBController.php`

Update credentials if needed:

- `DBHost` (default: `localhost`)
- `DBUser` (default: `root`)
- `DBPassword` (default: empty)
- `DBName` (default: `sweng`)

### 4) Run app
Start Apache + MySQL, then open:

- `http://localhost/<project-folder>/Views/Auth/login.php`

---

## Default Sample Accounts

Based on seed data in `sweng.sql`:

- **Admin**: `youssef.in6@gmail.com` / `1234`
- **Client**: `youssef@gmail.com` / `1234`
- **Mechanic**: `ali@gmail.com` / `1234`

> If sample data changes, check `INSERT` statements in `sweng.sql`.

---

## Main Flow

1. User logs in from `Views/Auth/login.php`
2. `AuthController` validates credentials against `users`
3. Session is created with `userRole`, `userId`, `userName`
4. User is redirected to role dashboard:
   - Admin → `Views/Admin/index.php`
   - Client → `Views/Client/index.php`
   - Mechanic → `Views/Mechanic/index.php`
5. Orders and feedback are managed through `OrderController` and `FeedbackController`

---

## Notes / Known Limitations

Current implementation is functional, but includes areas for improvement:

- Passwords are stored in plain text (should use `password_hash`/`password_verify`)
- SQL queries are string-concatenated (should use prepared statements)
- Some request/session checks can be tightened
- Logic is partly mixed inside view files

---

## Suggested Improvements

- Add secure authentication and password hashing
- Replace raw SQL with prepared statements
- Add CSRF protection for forms
- Add centralized input validation/sanitization
- Move more logic from Views into Controllers/Services
- Add error logging and user-friendly error pages

---

## License

This project currently has no explicit license file.
If you plan to publish or reuse it, add a `LICENSE` file.
