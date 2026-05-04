Quick test link: http://localhost/goalpost/index.html


# GoalPost - PHP MySQL Backend Setup Guide

## 📋 Prerequisites
- XAMPP installed with MySQL running on port 3307
- Apache web server running

## 🚀 Installation Steps

### 1. Database Setup

1. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Start Apache
   - Start MySQL (ensure it's running on port 3307)

2. **Create Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Click on "SQL" tab
   - Copy and paste the entire content from `database_setup.sql`
   - Click "Go" to execute

   **OR** use MySQL command line:
   ```bash
   mysql -u root -P 3307 -h localhost < database_setup.sql
   ```

### 2. File Setup

1. **Create Project Folder**
   - Navigate to your XAMPP htdocs folder (usually `C:\xampp\htdocs\`)
   - Create a new folder named `goalpost`

2. **Copy Files**
   Place these files in the `goalpost` folder:
   - `index.html` - Frontend interface
   - `config.php` - Database configuration
   - `auth.php` - User authentication API
   - `goals.php` - Goals management API

   Your folder structure should look like:
   ```
   C:\xampp\htdocs\goalpost\
   ├── index.html
   ├── config.php
   ├── auth.php
   └── goals.php
   ```

3. **Update API URL** (if needed)
   - Open `index.html`
   - Find the line: `const API_URL = 'http://localhost/goalpost/';`
   - Update the path if you used a different folder name

### 3. Configuration

**If your MySQL port is different:**
1. Open `config.php`
2. Change `define('DB_HOST', 'localhost:3307');` to your port number

**If you set a MySQL password:**
1. Open `config.php`
2. Change `define('DB_PASS', '');` to your password

## 🧪 Testing

1. **Access the Application**
   - Open browser
   - Go to: `http://localhost/goalpost/`

2. **Create an Account**
   - Enter email and password
   - Click "Create Account"
   - You should see success message

3. **Login**
   - Enter your credentials
   - Click "Login"
   - You should be redirected to the dashboard

4. **Test Goals**
   - Add a new goal
   - Update progress or check it off
   - Edit and delete goals

## 📊 Database Structure

### Users Table
| Column     | Type         | Description          |
|------------|--------------|----------------------|
| id         | INT          | Primary key          |
| email      | VARCHAR(255) | User email (unique)  |
| password   | VARCHAR(255) | Hashed password      |
| created_at | TIMESTAMP    | Account creation date|

### Goals Table
| Column     | Type                      | Description              |
|------------|---------------------------|--------------------------|
| id         | INT                       | Primary key              |
| user_id    | INT                       | Foreign key to users     |
| name       | VARCHAR(255)              | Goal name                |
| category   | VARCHAR(100)              | Goal category            |
| type       | ENUM('progress','checkbox')| Goal type               |
| progress   | INT                       | Progress percentage (0-100)|
| checked    | BOOLEAN                   | Checkbox completion status|
| created_at | TIMESTAMP                 | Goal creation date       |
| updated_at | TIMESTAMP                 | Last update date         |

## 🔒 Security Features

- **Password Hashing**: Uses PHP's `password_hash()` with bcrypt
- **SQL Injection Protection**: All queries use prepared statements
- **Input Validation**: Email validation and data sanitization
- **User Data Isolation**: Users can only access their own goals

## 🔧 API Endpoints

### Authentication (`auth.php`)
- **Register**: `POST` with `{action: 'register', email, password}`
- **Login**: `POST` with `{action: 'login', email, password}`

### Goals Management (`goals.php`)
- **Get Goals**: `POST` with `{action: 'get_goals', user_email}`
- **Add Goal**: `POST` with `{action: 'add_goal', user_email, name, category, type, progress, checked}`
- **Update Goal**: `POST` with `{action: 'update_goal', user_email, goal_id, ...fields}`
- **Delete Goal**: `POST` with `{action: 'delete_goal', user_email, goal_id}`

## ⚠️ Troubleshooting

### "Connection failed" error
- Check if MySQL is running on port 3307
- Verify database name is correct in `config.php`
- Check Apache is running

### "Database not found" error
- Make sure you ran the `database_setup.sql` script
- Check database name in phpMyAdmin

### API calls not working
- Check browser console for errors
- Verify the API_URL in `index.html` matches your folder path
- Ensure all PHP files are in the correct directory

### Session issues
- Clear browser cache and sessionStorage
- Check browser console for errors
- Verify PHP session support is enabled

## 📝 Notes

- Passwords are securely hashed using bcrypt
- The application uses sessionStorage for maintaining login state
- All API responses are in JSON format
- CORS headers are enabled for development

## 🎯 Features Implemented

✅ User registration and login
✅ Secure password hashing
✅ Create, read, update, delete goals
✅ Progress bar tracking (0-100%)
✅ Checkbox completion tracking
✅ Category organization
✅ User-specific goal isolation
✅ Real-time statistics
✅ Goal editing and deletion

## 📞 Support

If you encounter any issues:
1. Check the browser console for JavaScript errors
2. Check XAMPP Apache/MySQL error logs
3. Verify all files are in the correct location
4. Ensure database tables were created successfully
