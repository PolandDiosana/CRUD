# Simple CRUD Application

A simple CRUD (Create, Read, Update, Delete) application built with HTML, CSS, and PHP.

## Features

- **CREATE**: Add new users with name, email, and phone
- **READ**: View all users in a table
- **UPDATE**: Edit existing user information
- **DELETE**: Remove users from the database

## Requirements

- PHP 7.0 or higher
- MySQL/MariaDB
- Web server (Apache/Nginx) or PHP built-in server

## Setup Instructions

1. **Configure Database**:
   - Open `config.php` and update the database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'crud_db');
     ```

2. **Start the Application**:
   - Using PHP built-in server:
     ```bash
     php -S localhost:8000
     ```
   - Or use XAMPP/WAMP/MAMP and place files in `htdocs` or `www` folder

3. **Access the Application**:
   - Open browser and go to:
     ```
     http://localhost:8000
     ```

## File Structure

- `config.php` - Database configuration
- `database.php` - Database connection and table creation
- `index.php` - Main page (list all users)
- `create.php` - Create new user form
- `update.php` - Update user form
- `style.css` - Styling for the application
- `README.md` - This file

## Usage

1. **View Users**: Go to `index.php` to see all users
2. **Create User**: Click "Add New User" button and fill in the form
3. **Update User**: Click "Edit" button next to any user
4. **Delete User**: Click "Delete" button next to any user (with confirmation)

## Notes

- The database and table will be created automatically on first run
- Make sure your MySQL server is running
- Adjust database credentials in `config.php` according to your setup

