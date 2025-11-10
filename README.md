# HR Management System - Employee Onboarding

## 📝 Project Overview
A PHP-based employee onboarding system that streamlines the process of collecting and managing new employee information and documents.
![UnityOne HRMS]([[relative/path/in/repository/to/image.svg](https://www.canva.com/design/DAG4R9N7SN0/5jvVcI3njraflSM6KC67MA/edit?utm_content=DAG4R9N7SN0&utm_campaign=designshare&utm_medium=link2&utm_source=sharebutton)](https://www.canva.com/design/DAG4R9N7SN0/5jvVcI3njraflSM6KC67MA/edit?utm_content=DAG4R9N7SN0&utm_campaign=designshare&utm_medium=link2&utm_source=sharebutton))


## 🌟 Features

### Employee Information Collection
- **Personal Details**
  - Full Name
  - Email Address
  - Mobile Number
  - Date of Birth
  - Joining Location (Delhi/Haldwani)
  - Experience Level (Fresher/Experienced)

### Emergency Contact Management
- Family Contact Number
- Relationship Selection:
  - Father
  - Mother
  - Brother
  - Sister
  - Husband
  - Wife
  - Others

### Document Management System
- **Automated Document Organization**
  - Unique employee ID generation (`emp_[random_hex]`)
  - Individual folder creation per employee
  - Naming pattern: `[employee_id]_[employee_name]`

- **Required Documents**
  - Resume (.doc, .docx, .pdf)
  - ID Proof (images, .pdf, .doc, .docx)
  - Address Proof (images, .pdf, .doc, .docx)
  - Educational Documents (.zip, .7z)
  - Police Clearance Certificate (images, .pdf, .doc, .docx)

### Data Storage & Export
- MySQL database integration
- Automatic CSV generation for each submission
- Structured file storage system

## 🛠️ Technical Stack

- **Backend**
  - PHP 8.0+
  - MySQL/MariaDB

- **Frontend**
  - Bootstrap 5.3
  - JavaScript/jQuery

- **Server Requirements**
  - Apache/Nginx
  - PHP >= 8.0
  - MySQL Database

## 📦 Installation

1. **Clone Repository**
```bash
git clone https://github.com/yourusername/HR_Management.git
cd HR_Management
```

2. **Database Setup**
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

3. **Configuration**
- Update database credentials in init.php:
```php
$pdo = new PDO("mysql:host=localhost;dbname=hr_management", "username", "password");
```

4. **Directory Permissions**
```bash
chmod 777 uploads/
```

## 📂 Project Structure

```
HR_Management/
├── public/
│   └── index.php           # Main onboarding form
├── uploads/                # Document storage
├── init.php               # Database configuration
└── README.md
```

## 🔒 Security Features

- File type validation
- Secure file upload handling
- Form submission state management
- Sanitized database inputs
- Protected file storage

## 🚀 Usage

1. Access the onboarding form at `http://your-domain/HR_Management/public/`
2. Fill in all required fields
3. Upload necessary documents
4. Submit the form
5. System will:
   - Generate unique employee ID
   - Create employee folder
   - Store documents
   - Save data to database
   - Generate CSV record

## 💡 Future Enhancements

- [ ] Email notifications
- [ ] Admin dashboard
- [ ] Document verification system
- [ ] Status tracking interface
- [ ] Multi-language support

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🤝 Contributing

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📧 Support

For support, email your-email@domain.com or create an issue in the repository.
