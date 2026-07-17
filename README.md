# 🎓 AWS LAMP Stack Student Management System

A responsive **Student Management System** built using the **LAMP Stack (Linux, Apache, MySQL, PHP)** and deployed on **Amazon EC2**. The application allows users to manage student records with full CRUD functionality and includes a modern Bootstrap-based dashboard with search capabilities.

---

## 🚀 Project Overview

This project demonstrates how to deploy a complete LAMP stack application on AWS. It includes a responsive web interface, MySQL database integration, and deployment on an Ubuntu EC2 instance with Apache.

---

## 🏗️ Architecture

```
                User
                  │
                  ▼
          Amazon EC2 (Ubuntu)
                  │
            Apache Web Server
                  │
             PHP Application
                  │
            MySQL Database
```

---

# ☁️ AWS Services Used

- Amazon EC2
- Security Groups

---

# 💻 Technology Stack

- PHP
- MySQL
- Apache2
- Ubuntu Linux
- Bootstrap 5
- HTML5
- CSS3

---

# ✨ Features

- 📋 View Student Records
- ➕ Add Student
- ✏️ Edit Student Details
- 🗑️ Delete Student
- 🔍 Search Students by Name or Course
- 📊 Dashboard Cards
- 📱 Responsive Bootstrap UI
- ☁️ Hosted on Amazon EC2

---

# 📸 Project Screenshots

## EC2 Instance

![EC2 Instance](screenshots/ec2-instance.png)

---

## Dashboard

![Dashboard](screenshots/dashboard.png)

---

## Add Student

![Add Student](screenshots/add-student.png)

---

## Search Feature

![Search](screenshots/search-feature.png)

---

## MySQL Database

![MySQL](screenshots/mysql-database.png)

---

# 📂 Project Structure

```
student-management/

│── screenshots/
│   ├── dashboard.png
│   ├── add-student.png
│   ├── search-feature.png
│   ├── mysql-database.png
│   └── ec2-instance.png
│
│── index.php
│── add.php
│── edit.php
│── delete.php
│── db.php
│── style.css
│── database.sql
│── README.md
```

---

# ⚙️ Installation

## 1. Launch an Ubuntu EC2 Instance

- Amazon EC2
- Ubuntu 24.04 LTS
- Allow HTTP (80)
- Allow SSH (22)

---

## 2. Install Apache

```bash
sudo apt update
sudo apt install apache2 -y
```

---

## 3. Install MySQL

```bash
sudo apt install mysql-server -y
```

---

## 4. Install PHP

```bash
sudo apt install php libapache2-mod-php php-mysql -y
```

---

## 5. Create Database

```sql
CREATE DATABASE studentdb;
```

Import the `database.sql` file.

---

## 6. Copy Project Files

```bash
sudo cp -r student-management /var/www/html/
```

---

## 7. Open Browser

```
http://YOUR_PUBLIC_IP/student-management/
```

---

# 🔄 Project Workflow

```
User

↓

Amazon EC2

↓

Apache Web Server

↓

PHP Application

↓

MySQL Database

↓

Response to User
```

---

# 📊 Database Schema

| Column | Type |
|---------|------|
| id | INT (Primary Key) |
| name | VARCHAR(100) |
| email | VARCHAR(100) |
| course | VARCHAR(100) |
| phone | VARCHAR(20) |
| created_at | TIMESTAMP |

---

# 🎯 Learning Outcomes

- Deploy applications on Amazon EC2
- Configure Apache Web Server
- Install and configure PHP
- Create and manage MySQL databases
- Develop CRUD applications using PHP
- Build responsive user interfaces with Bootstrap
- Deploy production-ready web applications on AWS

---

## ⭐ If you like this project, don't forget to star the repository.