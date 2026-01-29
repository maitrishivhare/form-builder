# Form Builder Lite (Dynamic Form System)

## Project Overview
Form Builder Lite is a simplified Google Forms–like web application where an admin can create dynamic forms and users can submit responses. Forms are generated dynamically from the database, and submissions are stored with basic analytics.

---

## Features Implemented

### Admin Panel
- Create dynamic forms
- Add multiple fields (text, number, dropdown)
- Edit existing forms
- Preview form before publishing
- View all forms dashboard
- View submissions per form
- Basic analytics (dropdown counts + most selected)
- Export submissions as CSV
- Unique public form link

### Public Form
- Dynamic form rendering from database
- Client-side required validation
- Server-side validation
- Submission storage

### Bonus Features
- CSV export
- Preview mode
- Analytics
- Clean admin UI
- Shareable form link

---

## Tech Stack Used
- PHP
- MySQL
- HTML / CSS
- JavaScript
- XAMPP (Local Server)

---

## Database Setup

1. Open phpMyAdmin
2. Create database named:

form_builder

3. Import file:

database.sql

---

## Steps to Run Project Locally

1. Install XAMPP
2. Copy project to:

C:\xampp\htdocs\form-builder

3. Start Apache & MySQL
4. Import database.sql into phpMyAdmin
5. Open browser:

Admin:
http://localhost/form-builder/admin/forms-list.php

Public Form:
http://localhost/form-builder/public/form.php?id=1

---

## Folder Structure

/form-builder  
/admin  
/public  
/config  
/assets  
database.sql  
README.md  

---

## Analytics Included

- Total submissions
- Dropdown option counts
- Most selected option

---

## Author
Built by Maitri