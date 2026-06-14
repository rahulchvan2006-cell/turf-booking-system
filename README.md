# 🏟️ Multi-Sport Turf Booking System

A full-stack web application for booking sports turfs online, built with **PHP**, **MySQL**, **HTML5**, **CSS3**, and **JavaScript**.

> **IV Semester — Open Ended Experiment / Activity Based Assessment**
> Department of CSE (AI & ML), Vidyavardhaka College of Engineering, Mysuru

---

## 📸 Features

- **User Authentication** — Register, login, and session management
- **Turf Browsing** — View all available turfs with details and pricing
- **Online Booking** — Select turf, date, and time slot with duplicate prevention
- **Payment Processing** — UPI, Card, and Cash payment options
- **Booking Management** — View, track, and cancel bookings
- **Dark/Light Mode** — Theme switching with localStorage persistence
- **Responsive Design** — Works on desktop, tablet, and mobile
- **Glassmorphism UI** — Modern, premium design aesthetics

---

## 🛠️ Tech Stack

| Technology | Purpose |
|---|---|
| PHP | Server-side scripting |
| MySQL | Database management |
| HTML5 | Page structure |
| CSS3 | Styling & layouts |
| JavaScript | Interactivity |
| XAMPP | Local development server |
| Apache | Web server |

---

## 🗄️ Database Schema

The system uses a MySQL database (`turf_booking_system`) with **6 tables**:

| Table | Description |
|---|---|
| `admin` | Administrator credentials |
| `users` | Registered user information |
| `turf` | Turf details and pricing |
| `booking` | Booking records |
| `payment` | Payment transactions |
| `reviews` | Customer feedback and ratings |

### Entity Relationships
- **Users ↔ Booking** → 1 : M
- **Turf ↔ Booking** → 1 : M
- **Booking ↔ Payment** → 1 : 1
- **Users ↔ Reviews** → 1 : M
- **Turf ↔ Reviews** → 1 : M

---

## 🚀 Setup & Installation

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) installed and running

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/rahulchvan2006-cell/turf-booking-system.git
   ```

2. **Move to XAMPP htdocs**
   ```bash
   cp -r turf-booking-system C:/xampp/htdocs/
   ```

3. **Start Apache and MySQL** in XAMPP Control Panel

4. **Import the database**
   - Open [phpMyAdmin](http://localhost/phpmyadmin)
   - Create a new database named `turf_booking_system`
   - Import `database/turf_booking_system.sql`

5. **Open the application**
   ```
   http://localhost/turf-booking-system/
   ```

### Demo Login
| Email | Password |
|---|---|
| abhishek@example.com | pass123 |
| chirag@example.com | pass123 |

---

## 📁 Project Structure

```
turf-booking-system/
├── config/
│   └── db_connect.php        # Database connection
├── css/
│   └── style.css              # Complete design system
├── database/
│   └── turf_booking_system.sql # Database schema + sample data
├── includes/
│   ├── header.php             # Reusable navigation header
│   └── footer.php             # Reusable footer
├── js/
│   └── script.js              # Theme, validation, interactions
├── index.php                  # Login page
├── register.php               # Registration page
├── dashboard.php              # User dashboard
├── turfs.php                  # Turf listing
├── book.php                   # Booking form
├── payment.php                # Payment processing
├── payment_success.php        # Booking confirmation
├── my_bookings.php            # Booking history
├── logout.php                 # Session logout
└── README.md
```

---

## 👥 Team

| Name | USN |
|---|---|
| Abhishek S | 4VV24CI007 |
| Appu Deekshith D | 4VV24CI020 |
| Chirag N | 4VV24CI031 |
| Harsha M | 4VV24CI053 |

**Guide:** Mrs. Nidhishree G, Assistant Professor, Dept. of CSE (AI & ML)

---

## 📄 License

This project is developed for academic purposes as part of the IV Semester curriculum at VTU.
