
# 🌟 HR Management System - Employee Onboarding

[![View Canva Design](https://github.com/user-attachments/assets/example-thumbnail-id)](https://www.canva.com/design/DAG4R9N7SN0/2hWscUUy6QewW4kaxQOsTQ/view?utm_content=DAG4R9N7SN0&utm_campaign=designshare&utm_medium=link2&utm_source=uniquelinks&utlId=h68df8d43b1)

> 🧑‍💼 A PHP-based Employee Onboarding System that simplifies collecting, organizing, and managing new employee information and documents — ensuring a seamless onboarding experience.

---

## 📝 Overview

This system helps HR departments streamline the employee onboarding process.  
It automates document collection, organizes submissions, and exports structured data — all through an intuitive web interface.

---

## ✨ Features

### 👤 Employee Information Management
- Collect essential details:
  - Full Name  
  - Email Address  
  - Mobile Number  
  - Date of Birth  
  - Joining Location (Delhi / Haldwani)  
  - Experience Level (Fresher / Experienced)

### 🚨 Emergency Contact Management
- Capture Family Contact Numbers  
- Choose Relationship:
  - Father | Mother | Brother | Sister | Husband | Wife | Others  

### 📁 Document Management System
- **Automatic Employee Folder Creation**
  - Unique Employee ID generation: `emp_[random_hex]`  
  - Organized structure: `[employee_id]_[employee_name]`
- **Supported Documents**
  - Resume (`.doc`, `.docx`, `.pdf`)  
  - ID Proof (`.pdf`, `.doc`, `.jpg`, `.png`)  
  - Address Proof (`.pdf`, `.doc`, `.jpg`, `.png`)  
  - Educational Certificates (`.zip`, `.7z`)  
  - Police Clearance Certificate  

### 💾 Data Storage & Export
- Integrated with **MySQL** for data management  
- Generates **CSV reports** automatically per submission  

---

## 🧠 Technical Stack

| Category | Technology |
|-----------|-------------|
| **Backend** | PHP 8.0+, MySQL/MariaDB |
| **Frontend** | Bootstrap 5.3, JavaScript/jQuery |
| **Server** | Apache / Nginx |
| **Database** | MySQL |

---

## ⚙️ Installation Guide

### 1️⃣ Clone Repository
```bash
git clone https://github.com/yourusername/HR_Management.git
cd HR_Management
````

### 2️⃣ Database Setup

```sql
CREATE DATABASE hr_management;
USE hr_management;

CREATE TABLE employee_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uid VARCHAR(50),
    name VARCHAR(100),
    email VARCHAR(100),
    mobile VARCHAR(20),
    dob DATE,
    joining_location VARCHAR(50),
    experience VARCHAR(20),
    family_contact VARCHAR(20),
    family_relation VARCHAR(20),
    resume VARCHAR(255),
    id_proof VARCHAR(255),
    address_proof VARCHAR(255),
    education_docs VARCHAR(255),
    pcc VARCHAR(255),
    folder_path VARCHAR(255),
    status VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 3️⃣ Configuration

Edit your `init.php` file:

```php
$pdo = new PDO("mysql:host=localhost;dbname=hr_management", "username", "password");
```

### 4️⃣ Permissions

```bash
chmod 777 uploads/
```

---

## 📂 Project Structure

```
HR_Management/
├── public/
│   └── index.php          # Main onboarding form
├── uploads/               # Document storage
├── init.php               # Database configuration
└── README.md
```

---

## 🔒 Security Highlights

* File type validation
* Secure upload handling
* Form submission state tracking
* Sanitized database inputs
* Restricted file access

---

## 🚀 How to Use

1. Access the app at `http://your-domain/HR_Management/public/`
2. Fill out the onboarding form
3. Upload required documents
4. Submit
5. The system will:

   * Generate a unique Employee ID
   * Create a folder for the employee
   * Store all uploaded files
   * Save data in the database
   * Export data as CSV

---

## 💡 Future Roadmap

* [ ] Email notifications
* [ ] Admin dashboard
* [ ] Document verification workflow
* [ ] Status tracking module
* [ ] Multi-language support

---

## 📜 License

Licensed under the **MIT License**. See the [LICENSE](./LICENSE) file for details.

---

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch:

   ```bash
   git checkout -b feature/AmazingFeature
   ```
3. Commit changes:

   ```bash
   git commit -m 'Add some AmazingFeature'
   ```
4. Push branch:

   ```bash
   git push origin feature/AmazingFeature
   ```
5. Create a Pull Request 🎉

---

## 📧 Contact

📩 **Email:** [your-email@domain.com](mailto:your-email@domain.com)
🐙 **GitHub Issues:** Submit bugs or feature requests via the Issues tab.

---

> 💡 *Click the banner at the top to view the full Canva design.*

```

---

### 🪄 Instructions for You:
1. Replace  
```

[https://github.com/user-attachments/assets/example-thumbnail-id](https://github.com/user-attachments/assets/example-thumbnail-id)

```
with the actual **image URL** of your Canva thumbnail.  
(You can upload it in a GitHub issue or directly drag it into the README editor — GitHub will give you the markdown image link.)

2. The Canva link is already properly embedded so it opens your design in Canva.

---

Would you like me to create a **custom Canva banner preview** (with text like “HR Management System”) for your README header? It’ll make your README look professional and branded.
```
