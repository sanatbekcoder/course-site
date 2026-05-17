# 📚 Course-Site

Zamonaviy online kurs platformasi.  
Foydalanuvchilar kurslarni ko‘rishi, ularga obuna bo‘lishi va admin panel orqali kurslarni boshqarish imkoniyatiga ega.

---

# 🌐 Platforma haqida

Course-Site bu mini LMS (Learning Management System) platforma hisoblanadi.  
Platforma orqali foydalanuvchilar kurslarni ko‘rishlari, kurs haqida ma’lumot olishlari va o‘zlariga kerakli kurslarga obuna bo‘lishlari mumkin.

Admin panel orqali esa kurslarni boshqarish, foydalanuvchilarni nazorat qilish va platformani administratsiya qilish mumkin.

---

# 🚀 Texnologiyalar

Loyiha quyidagi texnologiyalar asosida yaratilgan:

- PHP 7.4
- MySQL
- HTML5
- CSS3
- JavaScript
- PDO (Prepared Statements)
- Session Authentication

---

# ✨ Asosiy imkoniyatlar

## 👤 Foydalanuvchi paneli

### 🔐 Autentifikatsiya

- Register
- Login
- Logout
- Session orqali autentifikatsiya
- Blocklangan foydalanuvchilarni cheklash

---

### 👤 Profil boshqaruvi

- Ismni o‘zgartirish
- Username ko‘rish
- Parolni o‘zgartirish
- Profil ma’lumotlarini saqlash

---

### 📚 Kurs tizimi

- Kurslarni ko‘rish
- Kurs haqida batafsil ma’lumot
- Kurs narxini ko‘rish
- Kurs davomiyligini ko‘rish
- O‘qituvchi ma’lumotlari
- Kurs tavsifi

---

### 🔎 Qidiruv tizimi

- Real-time qidiruv
- Kurs nomi bo‘yicha qidirish
- O‘qituvchi bo‘yicha qidirish

---

### ✅ Obuna tizimi

- Kursga obuna bo‘lish
- Obunani bekor qilish
- Mening obunalarim sahifasi
- Obuna bo‘lgan kurslarni saqlash

---

# 👑 Admin panel

Admin panel orqali platformani to‘liq boshqarish mumkin.

---

## 👥 Foydalanuvchilar boshqaruvi

- Userlarni ko‘rish
- Userni tahrirlash
- Role o‘zgartirish
- Active / Blocked qilish
- Admin qilish
- User ma’lumotlarini boshqarish

---

## 📘 Kurslarni boshqarish

- Kurs qo‘shish
- Kursni tahrirlash
- Kursni o‘chirish
- Kurs statusini o‘zgartirish
- Active / Inactive kurslar
- Kurs qidirish

---

## 📊 Dashboard

- Statistika
- Foydalanuvchilar soni
- Kurslar soni
- Obunalar soni

---

# 🎨 Dizayn

Platforma zamonaviy UI/UX asosida yaratilgan.

### Dizayn xususiyatlari:

- Oq-ko‘k rang sxemasi
- Responsive layout
- Mobile friendly
- Card design
- Hover animatsiyalar
- Modern admin panel
- Minimalistik interfeys

---

# 🛡️ Xavfsizlik

Platformada quyidagi xavfsizlik texnologiyalari ishlatilgan:

- PDO Prepared Statements
- XSS himoya (`htmlspecialchars`)
- Session Authentication
- Role checking
- Admin middleware
- User status protection

---

# 🗂️ Loyiha strukturasi

```plaintext
/project

---

# 🛢️ Database jadvallari

## 👤 users

Foydalanuvchilar ma’lumotlari saqlanadi.

| Field | Type |
|---|---|
| id | INT |
| fullname | VARCHAR |
| username | VARCHAR |
| password | VARCHAR |
| role | ENUM |
| status | ENUM |
| created_at | TIMESTAMP |

---

## 📚 subjects

Kurslar ma’lumotlari saqlanadi.

| Field | Type |
|---|---|
| id | INT |
| title | VARCHAR |
| teacher | VARCHAR |
| price | VARCHAR |
| duration | VARCHAR |
| description | TEXT |
| status | ENUM |
| created_at | TIMESTAMP |

---

## ✅ subscriptions

Kurs obunalari saqlanadi.

| Field | Type |
|---|---|
| id | INT |
| user_id | INT |
| subject_id | INT |
| created_at | TIMESTAMP |

---

# ⚙️ O‘rnatish

## 1. Loyihani yuklab olish

```bash
git clone https://github.com/username/course-site.git
```

---

## 2. Database yaratish

phpMyAdmin orqali:

```sql
CREATE DATABASE course_site;
```

---

## 3. SQL jadvallarni import qilish

SQL faylni import qiling.

---

## 4. Database ulanishini sozlash

`config/database.php`

```php
$host = "localhost";
$dbname = "course_site";
$username = "root";
$password = "";
```

---

## 5. Test ma’lumotlarni yaratish

Brauzerda:

```plaintext
/test.php
```

oching.

---

# 🔑 Test accountlar

## 👑 Admin

```plaintext
Login: admin
Parol: admin123
```

---

## 👤 Oddiy user

```plaintext
Login: user1
Parol: 123456
```

---

# 📸 Platforma imkoniyatlari

- Zamonaviy dashboard
- Responsive admin panel
- Kurs obuna tizimi
- Real-time qidiruv
- Dynamic statistika
- Active / Inactive system
- User role system

---

# 🎯 Loyiha maqsadi

Platforma online kurslarni boshqarish va foydalanuvchilarga kurslarni qulay tarzda taqdim etish uchun ishlab chiqilgan.

---

# 👨‍💻 Muallif

Sanatbek

---

# ⭐ Course-Site

Mini Learning Management System (LMS) platformasi.
