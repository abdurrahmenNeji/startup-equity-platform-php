# Startup Equity Platform

A PHP and MySQL web application that connects startup founders with venture capital investors.  
Startup founders can register, submit projects, and manage their project listings, while investors can browse available startup projects, buy shares, and manage their investment portfolio.

## Repository Name Suggestion

```text
startup-equity-platform-php
```

## GitHub Description

```text
PHP/MySQL web platform connecting startup founders with venture capital investors through project listing, share purchasing, and portfolio management.
```

## Features

### Public Pages

- Home page introducing the platform
- About page
- How it works page
- FAQ page
- Contact page
- Role selection between startup founder and venture capital investor

### Startup Founder Features

- Register as a startup founder
- Login as a startup founder
- Submit a startup project
- View submitted projects
- Edit project details
- Delete projects
- Modify startup profile
- Logout system

### Investor / Capital Risque Features

- Register as a venture capital investor
- Login as an investor
- Search and view startup projects
- Buy available project shares
- View purchased shares
- Manage investment portfolio
- Edit investment quantity
- Logout system

### Validation and Security Basics

- JavaScript form validation for registration and login forms
- PHP session management
- MySQL database integration
- Prepared statements used in several database operations

> Note: This is an academic/student project. Before using it in production, password hashing, stronger validation, centralized database configuration, CSRF protection, and access control improvements should be added.

## Tech Stack

- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- PHP
- MySQL
- phpMyAdmin
- XAMPP / WAMP / Laragon

## Project Structure

```text
startupbd/
│
├── index.html
├── about.html
├── how-it-works.html
├── faq.html
├── contact.html
│
├── Register-startup.html
├── Register-investor.html
├── login-startup.html
├── login-investor.html
│
├── startupMenu.html
├── capitalRisqueMenu.html
│
├── startupSoumettre.html
├── startuperGererProjets.html
├── startupModifyProfile.html
│
├── viewProjects.php
├── managePortfolio.php
├── listProjects.php
├── editProject.php
├── deleteProject.php
├── updateProject.php
├── editInvestment.php
│
├── startuper.php
├── capital_risque.php
├── projet.php
├── login-startup.php
├── login-investor.php
├── log-out.php
│
├── register.js
├── login.js
├── startupSoumettre.js
│
└── images/
    └── abdou.png

startupbd.sql
```

## Database Overview

The project uses a MySQL database named:

```text
startupBD
```

Main tables:

| Table | Purpose |
|---|---|
| `startuper` | Stores startup founder accounts and company information |
| `capital_risque` | Stores investor / venture capitalist accounts |
| `projet` | Stores startup project listings and available shares |
| `capital_risque_projet` | Stores purchased shares and investor portfolio data |

## Installation and Setup

### 1. Install a Local Server

Install one of the following:

- XAMPP
- WAMP
- Laragon

Then start:

- Apache
- MySQL

### 2. Move the Project to the Server Folder

If you are using XAMPP, copy the project folder into:

```text
C:\xampp\htdocs\
```

Example:

```text
C:\xampp\htdocs\startup-equity-platform-php\
```

The structure should look like this:

```text
C:\xampp\htdocs\startup-equity-platform-php\startupbd\
C:\xampp\htdocs\startup-equity-platform-php\startupbd.sql
```

### 3. Create and Import the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Then:

1. Create a new database named `startupBD`.
2. Select the database.
3. Go to the **Import** tab.
4. Import the file `startupbd.sql`.
5. Click **Go**.

> If your MySQL server is case-sensitive, make sure the database name used in phpMyAdmin matches the PHP code: `startupBD`.

### 4. Check Database Credentials

Most PHP files use the following local database configuration:

```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "startupBD";
```

This matches the default XAMPP configuration.  
If your MySQL password is different, update the PHP files accordingly.

### 5. Run the Application

Open the project in your browser:

```text
http://localhost/startup-equity-platform-php/startupbd/index.html
```

From there, choose whether to register as:

- Startup Founder
- Venture Capital Investor

## Main User Flow

### Startup Founder Flow

```text
Home page
→ Register as Startup Founder
→ Login
→ Startup Dashboard
→ Submit Project
→ Manage Projects
```

### Investor Flow

```text
Home page
→ Register as Venture Capital Investor
→ Login
→ Investor Dashboard
→ View Projects
→ Buy Shares
→ Manage Portfolio
```

## Recommended GitHub Upload Method

Before uploading to GitHub, keep the repository clean.

### Recommended `.gitignore`

Create a `.gitignore` file and add:

```gitignore
# OS / editor files
.DS_Store
Thumbs.db
.vscode/
.idea/

# Local environment files
.env
*.log

# Temporary files
*.tmp
*.bak

# Database backups / exports with real data
*.sql.gz
*.dump
```

The project can include `startupbd.sql` because it is required to create the database, but remove any private or real user data before publishing it.

## Important Notes Before Publishing

Before making the repository public, it is recommended to:

- Remove real personal data from `startupbd.sql`.
- Avoid publishing real passwords or test accounts.
- Replace plain-text password storage with `password_hash()` and `password_verify()`.
- Create one shared database connection file instead of repeating credentials in many PHP files.
- Add stronger session and role checks for protected pages.
- Use prepared statements consistently in all database queries.

## Future Improvements

- Add a cleaner UI with a shared CSS file
- Add an admin dashboard
- Add project categories and filtering
- Add investor statistics and charts
- Add password hashing
- Add email verification
- Add profile image upload validation
- Add a centralized database configuration file
- Add better error handling and success messages

## Author

Developed by **Abdurrahmen Neji** as a web development academic project.
