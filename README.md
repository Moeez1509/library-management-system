# Library Management System

A PHP and MySQL Library Management System built for WAMP/LAMP.

## Features

- Public book catalog with search
- Student registration and login
- Student book request portal
- Admin dashboard
- Book, category, author, and student management
- Book cover image upload
- Issue and return circulation workflow
- Automatic late fine calculation
- Fine payment tracking

## Setup

1. Copy this folder into your WAMP `www` directory.
2. Create/import the database from `database/schema.sql`.
3. Confirm database settings in `includes/config.php`.
4. Open the app:

```text
http://localhost/LibarySystem/index.php
```

## Default Admin

```text
Username: admin
Password: admin123
```

## Database

The app is configured to use:

```text
librarydb
```

