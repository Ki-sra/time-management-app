# Time Management Web App (Local - PHP + SQLite)

This is a complete **time management web app** designed for local hosting (XAMPP, WAMP, or any PHP server).
Data is stored **locally** in a SQLite database file (`data/app.db`).

## Features
- User registration / login (PHP, password hashed)
- Tasks: add, edit, delete, mark complete
- Dashboard with today's tasks
- Calendar-like list and filters
- Statistics page with Chart.js (hours per day, completed vs pending)
- All backend endpoints use PDO + SQLite

## How to run locally
1. Copy the project folder to your PHP server webroot (e.g., `C:/xampp/htdocs/time_management_app`).
2. Ensure PHP has SQLite enabled (default in most installs).
3. Open `http://localhost/time_management_app/init_db.php` in your browser once to create the database and a test user.
4. Then go to `http://localhost/time_management_app/login.php` to log in.
   - Test user: `test@example.com` / `password123`

## 🔗 Live Demo

Check the app online here: [http://kisra.byethost3.com](http://kisra.byethost3.com)


## Notes
- The app uses **SQLite** so data is saved locally in `data/app.db`.
- Comments inside each PHP/JS file explain major steps.
- This is a starter project: you can extend features (drag & drop calendar, PWA, notifications).
