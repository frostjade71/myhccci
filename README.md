<div align="center">

# **myHCCCI**

[![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4.svg?logo=php)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1.svg?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![XAMPP](https://img.shields.io/badge/XAMPP-Compatible-FB7A24.svg?logo=xampp)](https://www.apachefriends.org/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

**First-ever Social Networking Platform for HCCCI College**

Was Created on March 2025 and my first CRUD System Project.

</div>

## Project Overview

**myHCCCI** is a social media platform made for students at Holy Cross College of Carigara, Inc. (HCCCI). I built it back in March 2025 as my first CRUD system project, to give students their own space to connect with each other, post updates, and interact with the community. The platform brings together students from all three major departments, the Science & Technology, Education, and Business Administration

> **Note**: This is a local XAMPP-based application. All data is stored in a MySQL database on your local server. No external hosting or cloud services are required.

## Key Features

### Social Features

- **Post Interactions** - Like posts with animated heart reactions
- **Comments** - Threaded comment system with delete functionality
- **Profile Customization** - Upload profile pictures and cover photos
- **User Discovery** - Browse students by department and course
- **Activity Tracking** - View post timestamps and user activity

## Quick Start

### <img src="https://skillicons.dev/icons?i=xampp" height="30" style="vertical-align: middle;"> XAMPP Setup (Required)

1. **Install XAMPP**

   - Download from [apachefriends.org](https://www.apachefriends.org/)
   - Install with Apache and MySQL modules

2. **Clone/Copy Project**

   ```bash
   # Navigate to XAMPP htdocs directory
   cd C:\xampp\htdocs

   # Clone or copy the project
   git clone https://github.com/frostjade71 myhccci
   # OR copy the myhccci folder directly to htdocs
   ```

3. **Start XAMPP Services**

   - Open XAMPP Control Panel
   - Start **Apache** and **MySQL** modules

4. **Setup Database**

   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Create new database named `myhccci`
   - Import the database schema:
     - Click on `myhccci` database
     - Go to "Import" tab
     - Select `database/init.sql` file
     - Click "Go"

5. **Access Application**
   - Open browser and navigate to: http://localhost/myhccci
   - Register a new account to get started!

## Technology Stack

<p align="center">
  <a href="https://skillicons.dev">
    <img src="https://skillicons.dev/icons?i=php,mysql,html,css,js,xampp" />
  </a>
</p>

### Built With

- **Backend**: PHP 7.4+ (Server-side logic and database operations)
- **Database**: MySQL 8.0+ (Data storage and management)
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Server**: Apache (via XAMPP)
- **Icons**: Font Awesome 5.15+
- **Fonts**: Google Fonts (Inter, Poppins)

## Configuration

### Database Connection

Edit `db.php` to configure your database connection:

```php
$host = "localhost";
$user = "root";        // Your MySQL username
$pass = "";            // Your MySQL password
$dbname = "myhccci";   // Database name
```

### File Uploads

The `uploads/` directory stores user-uploaded content. Ensure proper permissions:

- Windows: No special permissions needed
- Linux/Mac: `chmod 755 uploads/`

## Developer

**Jaderby Peñaranda**

[![Website](https://img.shields.io/badge/🌏-jaderbypenaranda.link-1e88e5)](https://gravatar.com/jaderbypenaranda) [![Email](https://img.shields.io/badge/📩-Contact-4caf50)](mailto:jaderbypenaranda@gmail.com)

---

**Version**: 1.0.0  
**Created**: March 2025  
**Last Updated**: December 31, 2025  

### **Status**: 🗂️Deprecated/Legacy

## Acknowledgments

- **HCCCI College** - For inspiring this campus-focused platform
- **Students** - The primary users and testers of this system
- **XAMPP** - For providing an easy local development environment

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

Feel free to use, modify, and distribute this project for educational purposes.

---
