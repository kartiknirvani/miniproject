
---

# QR Attendance Tracking & Management System
version 0.1 - v0.1

A robust, full-stack web application designed to automate attendance marking for educational institutions and corporate organizations. By leveraging **Dynamic QR Code Generation**, this system eliminates manual errors, prevents proxy attendance, and provides real-time analytics for students, faculty, and administrators.

## 🚀 Key Features

### 👥 User Roles & Dashboards

* **Admin:** Centralized control over the entire system. Manage user profiles (students/employees/teachers), configure timetables, and oversee system security.
* **Teacher/Manager:** Generate time-sensitive, subject-specific QR codes. Monitor real-time attendance logs and view class-wise analytics.
* **Student/Employee:** Mobile-friendly portal to scan QR codes for specific subjects based on their timetable and track personal attendance history.

### 🛠 Technical Highlights

* **Dynamic Timetable Integration:** QR codes are synchronized with the schedule; scanning is only valid for the specific subject during its allotted time.
* **Real-time Analytics:** Visual mapping of attendance trends and punctuality reports.
* **Responsive Design:** Fully optimized for mobile users to ensure a seamless "Scan & Go" experience.
* **Secure Backend:** Built with PHP and MySQL, featuring secure session management and SQL injection protection.

---

## 💻 Tech Stack

| Layer | Technology |
| --- | --- |
| **Frontend** | HTML5, CSS3, JavaScript (Vanilla/ES6) |
| **Backend** | PHP 7.x/8.x |
| **Database** | MySQL / SQL |
| **QR Engine** | PHP QR Code Library / JavaScript QR Wrapper |
| **Styling** | Flexbox/Grid (Custom CSS) |

---

## 📸 System Architecture

The system follows a **Model-View-Controller (MVC)** inspired architecture to ensure clean separation between the database logic and the user interface.

1. **Authentication:** Secure login for three distinct user levels.
2. **QR Logic:** Teacher selects a subject  System checks timetable  Unique QR is rendered.
3. **Verification:** Student scans  System validates Timestamp + User ID + Subject ID  Attendance recorded.

---

## 📥 Installation

1. **Clone the repository:**
```bash
git clone https://github.com/yourusername/qr-attendance-system.git

```


2. **Database Setup:**
* Import the `database.sql` file into your MySQL environment (via phpMyAdmin or CLI).
* Configure your database connection in `config.php`.


3. **Local Server:**
* Place the project folder in your `htdocs` (XAMPP) or `www` (WAMP) directory.
* Navigate to `http://localhost/qr-attendance-system`.



---

## 🔒 Security Features

* **Time-Bound Scanning:** QR codes expire or become invalid after the class duration.
* **Data Validation:** Server-side checks for every entry to maintain database integrity.
* **Secure Sessions:** Encrypted user sessions to prevent unauthorized dashboard access.

---

## 📜 License

This project is licensed under the MIT License - see the [LICENSE](https://www.google.com/search?q=LICENSE) file for details.

## 🤝 Contributing

Contributions are welcome! If you have suggestions for improvement, please fork the repo and create a pull request.

---
