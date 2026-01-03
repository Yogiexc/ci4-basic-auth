<div align="center">

# 🔐 CI4 Basic Auth

[![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-blue.svg)](https://www.php.net/)
[![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.x-orange.svg)](https://codeigniter.com/)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](https://github.com/yourusername/ci4-basic-auth/pulls)

**Simple & Clean Authentication System using CodeIgniter 4**

[Features](#-features) • [Demo](#-demo) • [Installation](#-installation) • [Usage](#-usage) • [Tech Stack](#-tech-stack)

</div>

---

## 📖 About

Project pembelajaran untuk memahami fundamental autentikasi di CodeIgniter 4. Dibuat tanpa library pihak ketiga, fokus pada konsep dasar:

- 🔑 **Password Hashing** menggunakan `password_hash()`
- 🍪 **Session Management** bawaan CI4
- 🛡️ **CSRF Protection** built-in
- 📊 **Query Builder** untuk keamanan database
- 🎨 **Clean Architecture** (MVC Pattern)

---

## ✨ Features

- ✅ **User Registration** dengan validasi form
- ✅ **User Login** dengan password verification
- ✅ **Session-based Authentication**
- ✅ **Protected Dashboard** (hanya user login)
- ✅ **Secure Logout** dengan session destroy
- ✅ **Password Hashing** (bcrypt)
- ✅ **CSRF Protection**
- ✅ **Database Migration**
- ✅ **Responsive UI** (mobile-friendly)

---

## 🎬 Demo

### 🏠 Home Page
Landing page dengan tombol Login & Register

### 📝 Register Page
Form registrasi dengan validasi:
- Username (min 3 karakter, alphanumeric)
- Email (valid email format)
- Password (min 6 karakter)
- Confirm Password (harus sama)

### 🔑 Login Page
Form login dengan email & password

### 🎯 Dashboard
Halaman protected yang menampilkan:
- Username user
- Email user
- Status authenticated
- Tombol logout

---

## 🚀 Installation

### Prerequisites

- PHP 8.0 atau lebih tinggi
- MySQL/MariaDB
- Composer
- Laragon/XAMPP/WAMP (opsional)

### Step-by-Step

1️⃣ **Clone Repository**

```bash
git clone https://github.com/yourusername/ci4-basic-auth.git
cd ci4-basic-auth
```

2️⃣ **Install Dependencies**

```bash
composer install
```

3️⃣ **Setup Environment**

Copy file `env` menjadi `.env`:

```bash
cp env .env
```

Untuk Windows:
```bash
copy env .env
```

Edit file `.env`:

```env
CI_ENVIRONMENT = development

database.default.hostname = localhost
database.default.database = ci4_auth
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

4️⃣ **Create Database**

```sql
CREATE DATABASE ci4_auth;
```

5️⃣ **Run Migration**

```bash
php spark migrate
```

6️⃣ **Start Development Server**

```bash
php spark serve
```

7️⃣ **Open Browser**

```
http://localhost:8080
```

---

## 📱 Usage

### Register New User

1. Akses `/register`
2. Isi form registrasi
3. Klik tombol **Register**
4. Redirect ke halaman login

### Login

1. Akses `/login`
2. Masukkan email & password
3. Klik tombol **Login**
4. Redirect ke dashboard

### Access Dashboard

1. Login terlebih dahulu
2. Akses `/dashboard`
3. Lihat informasi user
4. Klik **Logout** untuk keluar

---

## 🛠️ Tech Stack

| Technology | Purpose |
|------------|---------|
| **PHP 8+** | Backend Language |
| **CodeIgniter 4** | PHP Framework |
| **MySQL** | Database |
| **HTML/CSS** | Frontend |
| **Composer** | Dependency Manager |

---

## 📂 Project Structure

```
ci4-basic-auth/
│
├── app/
│   ├── Config/
│   │   └── Routes.php              # Routing configuration
│   │
│   ├── Controllers/
│   │   ├── AuthController.php      # Handle auth logic
│   │   ├── DashboardController.php # Protected page
│   │   └── Home.php                # Landing page
│   │
│   ├── Models/
│   │   └── UserModel.php           # User database operations
│   │
│   ├── Views/
│   │   ├── auth/
│   │   │   ├── register.php        # Register form
│   │   │   └── login.php           # Login form
│   │   ├── dashboard.php           # Protected dashboard
│   │   └── home.php                # Landing page
│   │
│   └── Database/
│       └── Migrations/
│           └── CreateUsersTable.php # Database schema
│
├── public/
│   └── index.php                   # Entry point
│
├── writable/                       # Logs, cache, sessions
├── .env                            # Environment config
├── composer.json                   # Dependencies
└── README.md                       # This file
```

---

## 🔐 Security Features

### Password Hashing

```php
// Hash password saat register
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Verify password saat login
if (password_verify($inputPassword, $hashedPassword)) {
    // Login success
}
```

### Session Management

```php
// Set session setelah login
$session->set([
    'user_id' => $user['id'],
    'username' => $user['username'],
    'isLoggedIn' => true
]);

// Cek session di halaman protected
if (!$session->get('isLoggedIn')) {
    return redirect()->to('/login');
}
```

### CSRF Protection

CI4 otomatis protect semua form dengan CSRF token:

```php
<?= csrf_field() ?>
```

---

## 📚 What I Learned

Melalui project ini, saya belajar:

- ✅ Cara kerja autentikasi dasar (register, login, logout)
- ✅ Password hashing menggunakan bcrypt
- ✅ Session management di CodeIgniter 4
- ✅ MVC pattern dan separation of concerns
- ✅ Query Builder untuk keamanan database
- ✅ Form validation di server-side
- ✅ CSRF protection
- ✅ Database migration

---

## 🎯 Roadmap

- [ ] Email verification
- [ ] Forgot password feature
- [ ] Remember me functionality
- [ ] Role-based access control (RBAC)
- [ ] OAuth integration (Google, GitHub)
- [ ] Two-factor authentication (2FA)
- [ ] Rate limiting untuk login
- [ ] User profile management

---

## 🤝 Contributing

Contributions are welcome! Feel free to:

1. Fork this repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 👨‍💻 Author

**Your Name**

- GitHub: [@Yogiexc](https://github.com/Yogiexc)
- Email: yogiexsaputra@gmail.com

---

## 🙏 Acknowledgments

- [CodeIgniter 4 Documentation](https://codeigniter.com/user_guide/)
- [PHP Password Hashing](https://www.php.net/manual/en/function.password-hash.php)
- Inspired by modern authentication systems

---

## 📸 Screenshots

> **Note:** Tambahkan screenshot setelah project selesai

### Home Page
![Home Page](screenshots/home.png)

### Register Page
![Register](screenshots/register.png)

### Login Page
![Login](screenshots/login.png)

### Dashboard
![Dashboard](screenshots/dashboard.png)

---

## 🐛 Known Issues

Tidak ada issue yang diketahui saat ini. Jika menemukan bug, silakan [buat issue baru](https://github.com/yourusername/ci4-basic-auth/issues).

---

## 📞 Support

Jika ada pertanyaan atau butuh bantuan:

- Open an [Issue](https://github.com/yourusername/ci4-basic-auth/issues)
- Email: yogiexsaputra@gmail.com

---

<div align="center">

### ⭐ Don't forget to star this repo if you find it helpful!

**Made with ❤️ for learning purposes**

[⬆ Back to Top](#-ci4-basic-auth)

</div>