# Madar Tech | مدار تك

An integrated educational and training platform designed to bridge the gap between knowledge and practical application. The platform features a modern user interface, along with an advanced Content Management System (Dashboard) powered by a real database and user role management.

## Main Features

### Main Website (Landing Page)
- **Responsive Design:** Compatible with all screen sizes, featuring a custom mobile navigation menu.
- **Visual Animations:** Smooth entrance animations (Fade-in-up) and interactive hover effects on buttons and cards.
- **Bilingual Support:** Toggle between Arabic (RTL) and English (LTR) with automatic font and direction changes.
- **Themes:** Support for Dark/Light mode.

### Admin Dashboard
- **Authentication:** Secure login page to protect the dashboard.
- **Role-Based Access Control:** The system supports different user roles, such as:
  - **Admin:** Has full privileges to control content, users, and settings.
  - **Editor:** Has specific privileges to edit texts and add/remove services and programs only.
- **Database:** Changes, users, and content are saved dynamically (instead of relying solely on local storage).

### Error Handling
- **Custom Error Pages:** Professional error page designs (e.g., 400 Bad Request, 404 Not Found, 500 Server Error) that match the website's visual identity, gently guiding the user back to the homepage or dashboard.

## Tech Stack
- **Frontend:** HTML5, CSS3, Vanilla JavaScript, Bootstrap 5.
- **Backend:** PHP.
- **Database:** MySQL.
- **Local Server:** XAMPP.
- **Tools:** GitHub, GitHub Copilot.

## How to Run Locally
1. Install **XAMPP** and start the **Apache** and **MySQL** services.
2. Copy the project folder and place it inside the `htdocs` folder in your XAMPP directory (e.g., `C:\xampp\htdocs\madar-tech`).
3. Open **phpMyAdmin** (via the link `http://localhost/phpmyadmin`).
4. Create a new database (e.g., named `madar_db`).
5. Import the database file (the `.sql` file attached in the project) to set up the tables and users.
6. Open your browser and go to: `http://localhost/madar-tech/`.
7. **To access the dashboard:** Go to `http://localhost/madar-tech/dashboard/login.php` and use the login credentials registered in the database.
