# Enterprise Resource System

> **Note**: This project is built using PHP and MySQL.

## 📝 Description
This Enterprise Resource System is a web application designed for data management. It provides user authentication, data tracking, and reporting features.

## 🚀 Features
- **User Authentication**: Secure login and session management.
- **Data Management**: View, add, and organize sales/stock information.
- **Reporting**: Generate summaries based on database records.

## 🛠 Tech Stack
- **Backend**: PHP
- **Database**: MySQL (PDO)
- **Frontend**: HTML, CSS, JavaScript

## ⚙️ Installation & Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/saksitjds03/enterprise-resource-system.git
   ```

2. **Database Setup**
   - Import the database schema into MySQL using the provided file: `data/full_schema.sql`.
   - Ensure the database is named `kcl` (or change it in the connection files).

3. **Configure Connection**
   - Open `classes/class.connect.php` and `data/class.connect.php`
   - Update the variables (`$host`, `$user`, `$pass`, `$db`) to match your local database settings.
   ```php
   $host = 'localhost';
   $user = 'root';
   $pass = ''; // your database password
   $db = 'kcl';
   ```

4. **Run the Application**
   - Place the project folder inside your local server directory (e.g., `htdocs` for XAMPP).
   - Open your browser and navigate to `http://localhost/enterprise-resource-system` (or whatever the folder is named).

## 👤 Author
* Saksit J.
