#  Sales Lead Management App

A full-stack web application to manage sales leads with role-based login for Admin and Salesman. Built using HTML, CSS, JavaScript, PHP, and PostgreSQL.

---

##  Features

###  Authentication
- Login system for **Admin** and **Salesman**
- Role-based redirects
- Secure password hashing (`password_hash`)
- Logout functionality

###  Salesman Panel
- Submit leads with:
  - Sales count
  - Priority (HOT/WARM/COLD)
  - Due date
- Real-time client-side form validation
- Input sanitization with `pg_escape_string()`

### Admin Dashboard
- View all leads in a sortable/searchable table (DataTables)
- Color-coded priority funnel: 🔥 HOT, 🌡️ WARM, ❄️ COLD
- Highlights leads due in next 3 days (yellow rows)
- Real-time updates every 5 seconds (AJAX)
- Export leads to CSV
- Responsive UI with Font Awesome icons

---

##  Tech Stack

| Layer | Technology |
|-------|------------|
| Frontend | HTML, CSS, JavaScript, jQuery, DataTables |
| Backend  | PHP |
| Database | PostgreSQL (pgAdmin) |

---

## 🔧 Setup Instructions

### 🔧 Environment Setup Instructions

To run this project locally, you need to install and configure:

-  PostgreSQL & pgAdmin (for the database)
-  PHP & Apache via XAMPP (for the backend)
-  A web browser (for the frontend)

---

###  Step-by-Step Setup (Windows)

####  1. Install XAMPP (PHP + Apache)

1. Download XAMPP: https://www.apachefriends.org/download.html
2. Install and open **XAMPP Control Panel**
3. Start the following:
   -  Apache (for running PHP backend)

> PostgreSQL is **not included in XAMPP**, so install it separately below.

---

####  2. Install PostgreSQL & pgAdmin

1. Download PostgreSQL: https://www.postgresql.org/download/windows/
2. During setup, ensure these are selected:
   - PostgreSQL Server
   - pgAdmin 4
3. Set a password (remember it — you'll need it for `db.php`)
4. After installation, open **pgAdmin** and log in

---

####  3. Create Database and Import Tables

1. In pgAdmin, right-click on **Databases** → `Create` → **Database**
   - Name it: `sales_leads_db`
2. Right-click `sales_leads_db` → `Restore`
3. In the dialog:
   - Select format as **Plain**
   - Choose file: `sales_leads_db.sql` from your project
   - Click **Restore**

 This will create the tables and insert sample data

---

####  4. Project Folder Setup (XAMPP)

1. Move your project folder to:
1. Move your project folder to:
C:\xampp\htdocs\

2. Example full path:
C:\xampp\htdocs\sales_lead_app\


---
 COPY-PASTE READY MARKDOWN:
markdown
Copy
Edit
####  5. Configure DB Connection in `db.php`

Open: `sales_lead_app/backend/db.php`  
Update the credentials as per your pgAdmin setup:

```php
<?php
$host = "localhost";
$port = "5432";
$dbname = "sales_leads_db";
$user = "your_pgadmin_username";
$password = "your_pgadmin_password";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
  die("Connection failed: " . pg_last_error());
}
?>
 6. Launch the Application
Start Apache from XAMPP

Open your browser and visit:

arduino
Copy
Edit
http://localhost/sales_lead_app/index.html
 Test Credentials
Role	Email	Password
Admin	admin@example.com	admin123
Salesman	salesman1@example.com	sales123

 Done! Your local development environment is now ready to use.

