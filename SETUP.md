# AstroVision - Quick Setup Guide

## Prerequisites

Your application requires:
- **PHP 8.0+** (the runtime environment)
- **MySQL 5.7+** (for database - optional for initial testing)
- **Web Server** (Apache/Nginx or use PHP's built-in server)

Currently, **PHP is not installed** on your system. Follow the steps below to set it up.

## Option 1: XAMPP (Recommended for Beginners)

**XAMPP** is the easiest solution as it includes Apache, PHP, MySQL, and phpMyAdmin all in one.

1. **Download XAMPP**
   - Visit: https://www.apachefriends.org/
   - Download the Windows installer for your system (32-bit or 64-bit)
   - Choose the version with PHP 8.0+

2. **Install XAMPP**
   - Run the installer and follow the setup wizard
   - Choose default installation directory (usually `C:\xampp`)
   - Install Apache and MySQL as services

3. **Start XAMPP**
   - Open XAMPP Control Panel
   - Click "Start" next to Apache
   - (Optional) Click "Start" next to MySQL if you want to use the database

4. **Copy Your Application**
   - Copy your entire `astrology-app` folder to `C:\xampp\htdocs\`
   - Access it at: `http://localhost/astrology-app/public/`

## Option 2: Windows PHP Download (Manual)

1. **Download PHP**
   - Visit: https://windows.php.net/download/
   - Download PHP 8.2 (or 8.1) - Choose "Thread Safe" version

2. **Extract PHP**
   - Extract the ZIP file to `C:\php\`

3. **Add PHP to PATH**
   - Press `Win + X` and select "System"
   - Click "Advanced system settings"
   - Click "Environment Variables"
   - Under "System variables", click "New"
   - Variable name: `PATH`
   - Variable value: `C:\php`
   - Click OK and restart your terminal

4. **Verify Installation**
   - Open PowerShell or Command Prompt
   - Run: `php -v`
   - You should see PHP version information

5. **Run the Application**
   - Open PowerShell
   - Navigate to your app folder: `cd "path\to\astrology-app"`
   - Run: `php -S localhost:8000 -t public/`
   - Access at: `http://localhost:8000`

## Option 3: Laragon (Modern Development)

1. **Download Laragon**
   - Visit: https://laragon.org/
   - Download and install

2. **Add Your Project**
   - Laragon auto-detects projects in the `C:\laragon\www\` directory
   - Move your `astrology-app` folder there

3. **Access the App**
   - Laragon will automatically list your project
   - Click the project link to access it

## Using the Startup Scripts

After installing PHP, you can use the provided startup scripts:

### For Command Prompt (Windows):
```batch
run-app.bat
```
This will start the PHP development server on `http://localhost:8000`

### For PowerShell:
```powershell
.\run-app.ps1
```

## Database Setup (Optional)

The application includes database features. To set up the database:

1. **Create Database**
   ```bash
   mysql -u root -p < database/schema.sql
   ```

2. **Update Configuration** in `.env`:
   ```
   DB_HOST=localhost
   DB_PORT=3306
   DB_USER=root
   DB_PASSWORD=your_password
   DB_NAME=astrovision_db
   ```

## Application Features

Once running, you'll have access to:

- **User Dashboard**: Register, login, view horoscopes
- **Kundli Generator**: Generate and match birth charts
- **Admin Panel**: Manage users, horoscopes, and payments
- **Consultation Booking**: Book appointments with astrologers
- **Payment Integration**: Razorpay, Stripe, PayPal support

## Troubleshooting

### "PHP command not found"
- PHP is not installed or not in PATH
- Follow Option 1 or 2 above to install PHP
- Restart your terminal after installation

### "Port 8000 already in use"
- Change the port in the startup script:
  ```bash
  php -S localhost:9000 -t public/
  ```
- Access at `http://localhost:9000`

### "Database connection error"
- Make sure MySQL is running (if using a database)
- Check database credentials in `.env`
- Run the database schema: `mysql -u root -p < database/schema.sql`

### "404 Error on pages"
- Make sure you're accessing `public/` directory
- Check that the `.env` file exists
- Ensure the router is properly configured in `public/index.php`

## Support

For more information:
- Check [README.md](README.md) for architecture overview
- See [IMPLEMENTATION_CHECKLIST.md](IMPLEMENTATION_CHECKLIST.md) for feature status
- Review controller files in `app/Controllers/` for implementation details

---

**Next Step**: Install PHP using one of the options above, then run the startup script to launch your application!
