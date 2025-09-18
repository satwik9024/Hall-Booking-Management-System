# Cutmap Gallery Hall Booking Project

This project is a web-based system for booking gallery halls. It includes features for users to book halls, and potentially an admin panel for managing bookings and sending notifications. The backend is built with PHP, and it uses PHPMailer for email notifications.

## Project Details

## Code Overview

Here's a brief overview of the key files in this project:

*   `index.html`: The main entry point of the application, likely serving as the landing page.
*   `login.php`: Handles user authentication and login functionality.
*   `connection.php`: Establishes the database connection for the application.
*   `bookingForm1.php`, `bookingForm2.php`, `bookingForm3.php`: These PHP files likely handle different stages or types of hall booking forms.
*   `sendMail.php`: Contains the `sendMail` function, which uses PHPMailer to send email notifications (e.g., for pending booking requests).
*   `requestPending.php`, `requestPending2.php`, `requestPending3.php`: These files probably display the status of pending booking requests to the user.
*   `user/dashboard.php`: The user's dashboard, where they can view their bookings and other relevant information.
*   `admin/admPHP/adminlogin/`: This directory likely contains the administrative panel for managing the system.
*   `hallbooking.sql`: The SQL dump file for setting up the project's database.
*   `assets/`: Contains images and other static assets used in the project.
*   `scripts/`: Contains JavaScript files for client-side interactivity.
*   `styles/`: Contains CSS and SCSS files for styling the application.

## Execution Details

To run this project, you will need a local web server environment with PHP and MySQL. XAMPP is highly recommended for this purpose.

### 1. Install XAMPP

1.  Download and install XAMPP from the official website: [https://www.apachefriends.org/index.html](https://www.apachefriends.org/index.html)
2.  During installation, ensure that Apache and MySQL are selected.

### 2. Configure PHP in System PATH (if not done automatically by XAMPP)

If you cannot run `php` commands from your terminal, you need to add the PHP directory from your XAMPP installation to your system's PATH environment variable:

1.  **Locate PHP executable:** Find the `php.exe` file within your XAMPP installation (e.g., `C:\xampp\php` or `C:\Users\admin\OneDrive\Desktop\xampp\php`).
2.  **Edit Environment Variables:** Search for "Environment Variables" in Windows and open "Edit the system environment variables."
3.  Click "Environment Variables..." -> Under "System variables," select `Path` -> Click "Edit...".
4.  Click "New" and add the full path to your XAMPP PHP directory (e.g., `C:\xampp\php`).
5.  Click "OK" on all windows to save changes.
6.  **Restart your terminal** for changes to take effect.

### 3. Database Setup

1.  Start Apache and MySQL modules from the XAMPP Control Panel.
2.  Open your web browser and go to `http://localhost/phpmyadmin`.
3.  Create a new database named `hallbooking`.
4.  Import the `hallbooking.sql` file located in the project root (`cutmap gallaryhall booking/hallbooking.sql`) into the newly created database.

### 4. Run the Project

1.  Copy the project folder `cutmap gallaryhall booking` into the `htdocs` directory of your XAMPP installation (e.g., `C:\xampp\htdocs\cutmap gallaryhall booking`).
2.  Open your web browser and navigate to `http://localhost/cutmap%20gallaryhall%20booking/cutmap%20gallaryhall%20booking/index.html` (or `http://localhost/cutmap%20gallaryhall%20booking/index.html` depending on your copied structure).

Alternatively, you can run a PHP development server from the project root directory:

1.  Navigate to the project root directory in your terminal: `cd C:\Users\admin\OneDrive\Desktop\cutmap gallaryhall booking\cutmap gallaryhall booking`
2.  Start the PHP development server: `php -S localhost:8000`
3.  Access the project in your browser at `http://localhost:8000/index.html`

### 5. Email Configuration

If email notifications are not working:

1.  Open `sendMail.php` located at `cutmap gallaryhall booking/cutmap gallaryhall booking/sendMail.php`.
2.  Ensure that `$mail->Username` and `$mail->Password` are correctly set for your email provider.
3.  If using Gmail with 2-Factor Authentication, you may need to generate and use an [App password](https://support.google.com/accounts/answer/185833?hl=en) instead of your regular password.
4.  The `$mail->SMTPDebug = SMTP::DEBUG_SERVER;` line in `sendMail.php` will output detailed debug information to help troubleshoot any email sending issues. After troubleshooting, set it back to `0` for production.
