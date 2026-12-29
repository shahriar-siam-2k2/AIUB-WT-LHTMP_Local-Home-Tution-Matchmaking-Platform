# LHTMP - Local Home Tuition Matchmaking Platform

A web technologies project (CSC 3215) that connects students with home tutors. It uses plain PHP, PDO, MySQL and JavaScript with the MVC structure of the class reference project. It demonstrates:
- PHP form submission and server-side form validation
- PHP sessions and cookies
- PHP and MySQL with PDO prepared statements
- Asynchronous web communication with JSON (`fetch()` and `json_encode()`)
- File upload with a remove button beside every file chooser
- MVC separation (Model, View, Controller) with a single front controller (`public/index.php`)

## Requirements
- XAMPP (Apache + MySQL)
- PHP 8.0+
- MySQL / MariaDB
- A browser and VS Code

## Setup in XAMPP
1. Copy this folder into `C:\xampp\htdocs\`.
2. Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`.
4. Select the **SQL** tab, paste the contents of `database.sql`, and click **Go**.
5. If your MySQL username/password differs from XAMPP defaults, edit `config/database.php`.
6. Visit `http://localhost/AIUB-WT-LHTMP_Local-Home-Tution-Matchmaking-Platform/public/`.

The project also runs without Apache. Start MySQL, open a terminal in this folder, run the command below and visit `http://localhost:8000`.

```text
C:\xampp\php\php.exe -S localhost:8000 -t public
```

`database.sql` creates the database `tuition_matchmaking`. Importing it again does not delete or change existing rows. For a fresh start, drop the database first.

## Demo accounts

| Role | Email | Phone | Password |
|---|---|---|---|
| Admin | simba@gmail.com | 01629054073 | simba |
| Area Coordinator | tbn@gmail.com | 01849239584 | tbn |
| Tutor | jerin@gmail.com | 01957495765 | jerin |
| Student | jui@gmail.com | 01284039498 | jui |

## What every role can do
- **Student**: search tutors, book, reschedule and cancel sessions, see the weekly schedule, download study materials, write reviews, send messages.
- **Tutor**: manage subjects and time slots, answer booking requests, upload study materials, log student progress, answer and report reviews, request payouts, send messages.
- **Area Coordinator** (own division only): verify tutors, approve subjects, check tutor quality, handle disputes, suspend accounts, send alerts, see area reports.
- **Admin**: manage users, verify payments and payouts, moderate reported reviews, handle disputes, send alerts, see analytics.
- **Everyone**: register, log in, edit the profile, change or remove the profile picture.

A new student can log in at once. A new tutor waits for the coordinator of the division, and a new coordinator or admin waits for an admin.

## Important folder structure

```text
AIUB-WT-LHTMP_Local-Home-Tution-Matchmaking-Platform/
├── config/
│   ├── auth.php            (login, role and CSRF checks, JSON answer)
│   └── database.php        (PDO connection)
├── controllers/            (one controller for every feature)
│   ├── AuthController.php
│   ├── BookingController.php
│   └── ...
├── models/                 (one model for every table)
│   ├── User.php
│   ├── Booking.php
│   └── ...
├── views/
│   ├── partials/           (header, footer, messages, helpers)
│   ├── auth/               (login, registration)
│   ├── bookings/
│   │   ├── create.php
│   │   ├── edit.php
│   │   ├── form-fields.php
│   │   └── index.php
│   └── ...
├── public/
│   ├── assets/
│   │   ├── img/
│   │   ├── js/             (JSON requests with fetch)
│   │   └── style.css
│   ├── uploads/            (profile pictures and study materials)
│   └── index.php           (front controller)
├── database.sql
└── README.md
```

## Follow one request: book a session
1. The browser displays `views/bookings/create.php` (the **View**).
2. When the student picks a date, `public/assets/js/booking-form.js` asks `index.php?action=slots_json` for the open time slots and shows the JSON answer.
3. The form sends a POST request to `public/index.php?action=booking_create`.
4. `public/index.php` routes the request to `BookingController::create()`.
5. The **Controller** reads `$_POST` and validates the values. Errors go back to the View and the old values stay in the form.
6. If valid, the Controller calls `Booking::create()`.
7. The **Model** runs a prepared SQL INSERT using the PDO connection.
8. The Controller redirects to the session list.

## Where to find the class topics

| Topic | Files |
|---|---|
| Form submission and validation | `controllers/UserController.php`, `views/users/form-fields.php` |
| Session | `controllers/AuthController.php`, `config/auth.php`, `public/index.php` |
| Cookie (remember my email or phone number) | `controllers/AuthController.php`, `views/auth/login.php` |
| PHP and MySQL | `config/database.php`, `models/` |
| JSON answer from PHP | `sendJson()` in `config/auth.php`, every action that ends with `_json` |
| JSON request from JavaScript | `public/assets/js/users.js`, `tutors.js`, `materials.js`, `booking-form.js`, `messages.js` |
| File upload and remove button | `controllers/UserController.php`, `controllers/MaterialController.php`, `public/assets/js/picture.js`, `material-file.js` |

## Notes / limitations
This is a classroom project. Payments are recorded in the database only, no real payment gateway is connected. The remove button clears the picture from the account, the old image file stays in `public/uploads/pictures/`.
