# Secure Portfolio Management System

A secure Laravel-based portfolio management web application with advanced cryptographic protection using RSA and ECC encryption techniques. The system allows users to manage portfolios, projects, blogs, and secure communications while ensuring confidentiality, integrity, and authentication of sensitive data.

---

## 🔐 Security Features

- RSA Encryption for sensitive user data
- Automatic RSA Key Rotation every 24 hours
- Version-based key management for backward decryption compatibility
- ECC Digital Signature verification
- Encrypted storage of user profiles, projects, blogs, and comments
- Master-key protected private keys
- Message integrity verification using MAC/signatures

---

## 👤 User Features

- User Registration & Login
- Secure Profile Management
- Upload and Manage Projects
- Create and Manage Blogs
- Public Portfolio Viewing
- Secure Comment & Messaging System
- Portfolio Download as PDF
- Search Encrypted User Profiles

---

## 🛠️ Admin Features

- Admin Dashboard
- Manage Users
- Manage Projects
- Manage Blogs
- Edit/Delete User Content
- Search User Profiles
- Download User Portfolio Reports
- Secure Admin Profile Management

---

## ⚙️ Technologies Used

- Laravel
- PHP
- MySQL
- Blade Template Engine
- Bootstrap / CSS
- RSA Cryptography
- ECC Cryptography

---

## 🔄 RSA Key Rotation System

The system implements automated RSA key rotation:

- New RSA keys generated every 24 hours
- Previous encrypted data remains decryptable
- Key versioning system maintains compatibility
- Active and expired keys stored securely

---

## 📄 Project Purpose

This project was developed as a secure portfolio platform focusing on practical implementation of cryptography concepts in real-world web applications, including encryption, digital signatures, key management, and secure communication.

---

## 🚀 Installation

```bash
git clone https://github.com/Ramisa-21/Secure-Portfolio-Management-System.git
cd Secure-Portfolio-Management-System
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve