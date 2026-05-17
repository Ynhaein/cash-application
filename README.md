# CASH APPLICATION 💸 
A simple web-based class cash management system built using PHP (Native), MySQL, and Vanilla JavaScript (Fetch API).
This project implements role-based authentication and modular page rendering to manage class financial data securely and efficiently. 

## 📌 About The Project
Cash Application is a web application designed to manage class cash transactions such as:
1. Interactive Dashboard
2. Cash inflow (Kas Masuk)
3. Cash outflow (Kas Keluar)
4. Student Data
5. Student payment status
6. Monthly reports
7. Role-based access control  

## 🛠 Tech Stack
- Backend: PHP (Native)
- Database: MySQL
- Frontend: HTML, TailwindCSS (CDN), Vanilla JS
- Chart: Chart.js
- Alert: SweetAlert2

## ⚙️ Installation & Setup
Follow these steps to run the project locally. 

### Clone Repo
```
git clone https://github.com/your-username/cash-application.git
```

### ![XAMPP Logo](https://www.apachefriends.org/images/xampp-logo.svg) XAMPP
#### Open XAMPP Control Panel and start:
1. Apache
2. MySQL

#### Open Command Prompt and go to MySQL bin directory
```
E:
cd E:\xampp\mysql\bin
(Adjust to your path)
```

### Import Database
```
mysql -u root < E:\xampp\htdocs\cash-application\database\schema.sql
mysql -u root db_uangkas < E:\xampp\htdocs\cash-application\database\seed.sql
```

### ![Laragon Logo](https://laragon.org/images/laragon-logo.png) Laragon
#### Start Laragon
1. Click Start All

#### Open Terminal
```
Menu → Terminal
```

#### Import Database 
```
mysql -u root < database/schema.sql
mysql -u root db_uangkas < database/seed.sql
```

## 🔐 Default Accounts

| Username    | Password       | Role       |
|-------------|----------------|------------|
| bendahara   | bendahara123   | bendahara  |
| walikelas   | walikelas123   | walikelas  |
| ketuakelas  | ketuakelas123  | ketuakelas |
