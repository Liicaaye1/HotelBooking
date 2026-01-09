
# Hotel Booking System (PHP & MySQL)

## Project Overview
This is a **Hotel Booking System** developed as a final PHP coursework project.
The system allows users to view rooms and make bookings, while admins manage rooms, users, and bookings.

## Features

### User
- User registration & login
- View available rooms
- Book rooms (booking status = Pending)
- View booking history
- Profile management
- Logout

### Admin
- Admin login (secure session)
- Add / update / delete rooms
- Confirm or cancel bookings
- Manage users (activate / deactivate / delete)
- View all bookings

## Technologies Used
- PHP (Core PHP)
- MySQL (phpMyAdmin)
- HTML
- Tailwind CSS
- JavaScript
- Apache (XAMPP)

## Database
- Database name: **hotel_booking**
- Exported SQL file: **hotel_booking.sql**

### Main Tables
- users
- rooms
- bookings
- feedback
- admin_tokens
- user_tokens

## Booking Logic
- When a user books a room, the booking status is **pending**
- Admin can **confirm** or **cancel** the booking
- Only confirmed bookings are considered final

## Installation Steps
1. Install XAMPP
2. Copy project folder to:
   ```
   C:/xampp/htdocs/hotelbooking
   ```
3. Start Apache & MySQL
4. Open phpMyAdmin
5. Import `hotel_booking.sql`
6. Update database credentials in `db.php`
7. Open browser and visit:
   ```
   http://localhost/hotelbooking
   ```

## Admin Account
- Username: moha
- Role: admin




## group name
1- mohamed abdullahi mohamed  C1220663
2- mohamed abdullahi mohamed  C1220647
3- omar yusuf mohamed  C1220772
4- hussien osman abdi C1220657


---
✔ This project is ready for submission.
