<<<<<<< HEAD
# Donation Management System

A complete donation management system built with PHP, MySQL, and modern web technologies. This system allows organizations to manage donors, track donations (both monetary and in-kind), and generate comprehensive analytics and reports.

## 🎯 Features

### Admin Dashboard
- **Dashboard Overview**: Real-time statistics and key metrics
- **Donor Management**: Add, edit, and manage donor information
- **Donation Tracking**: Track both monetary and in-kind donations
- **Organization Management**: Manage multiple organizations
- **Analytics & Reports**: 
  - Monthly donation trends
  - Donation type breakdowns
  - Top donors analysis
  - Organization performance metrics
- **Interactive Charts**: Beautiful visualizations using Chart.js

### Public Interface
- **Donor Registration**: Easy registration form for new donors
- **Donation Form**: Submit both monetary and in-kind donations
- **Responsive Design**: Works on all devices

## 📋 Database Schema

The system uses 6 main tables:

1. **DONOR**: Stores donor information
2. **ORGANIZATION**: Stores organization details
3. **ADMIN**: Admin user accounts
4. **DONATION**: Main donation records
5. **MONETARY_DONATION**: Details for monetary donations
6. **IN_KIND_DONATION**: Details for in-kind donations

## 🚀 Installation & Setup

### Prerequisites

You need to have the following installed:
- **XAMPP** (includes PHP, MySQL, Apache) - [Download here](https://www.apachefriends.org/download.html)
- **Web Browser** (Chrome, Firefox, Edge, etc.)
- **Code Editor** (VS Code, Sublime Text, etc.) - Optional but recommended

### Step-by-Step Installation

#### Step 1: Download and Install XAMPP

1. Go to [https://www.apachefriends.org/download.html](https://www.apachefriends.org/download.html)
2. Download XAMPP for Windows
3. Run the installer
4. Install Apache and MySQL (you can skip other components)
5. Click "Finish" when done

#### Step 2: Start XAMPP Services

1. Open **XAMPP Control Panel**
2. Click **Start** next to **Apache**
3. Click **Start** next to **MySQL**
4. Both should show green "Running" status

#### Step 3: Copy Project Files

1. Copy the entire project folder to: `C:\xampp\htdocs\`
2. Rename it to `donation-system` (or keep your current name)
3. Your project path should be: `C:\xampp\htdocs\donation-system\`

#### Step 4: Create the Database

1. Open your web browser
2. Go to: `http://localhost/phpmyadmin`
3. Click on **"New"** in the left sidebar
4. Enter database name: `donation_system`
5. Click **"Create"**
6. Click on the **"Import"** tab
7. Click **"Choose File"**
8. Navigate to your project folder and select: `database/donation_system.sql`
9. Click **"Go"** at the bottom
10. Wait for "Import has been successfully finished" message

#### Step 5: Configure Database Connection

1. Open: `config/database.php`
2. Update these lines if needed (default XAMPP settings should work):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Default XAMPP password is empty
   define('DB_NAME', 'donation_system');
   ```

#### Step 6: Access the Application

1. **Admin Dashboard**: 
   - URL: `http://localhost/donation-system/admin/`
   - Default Login:
     - Username: `admin`
     - Password: `admin123`

2. **Public Donor Registration**:
   - URL: `http://localhost/donation-system/public/register.html`

3. **Public Donation Form**:
   - URL: `http://localhost/donation-system/public/donate.html`

## 📁 Project Structure

```
donation-system/
├── admin/                  # Admin dashboard
│   ├── css/
│   │   └── style.css      # Admin styles
│   ├── js/
│   │   └── main.js        # Admin JavaScript
│   └── index.html         # Admin dashboard
├── api/                    # PHP API endpoints
│   ├── auth.php           # Authentication
│   ├── donors.php         # Donor CRUD operations
│   ├── donations.php      # Donation CRUD operations
│   ├── organizations.php  # Organization CRUD operations
│   ├── analytics.php      # Analytics data
│   └── logout.php         # Logout functionality
├── config/
│   └── database.php       # Database configuration
├── database/
│   └── donation_system.sql # Database schema
├── public/                 # Public-facing pages
│   ├── css/
│   │   └── style.css      # Public styles
│   ├── js/
│   │   ├── register.js    # Registration logic
│   │   └── donate.js      # Donation logic
│   ├── register.html      # Donor registration
│   └── donate.html        # Donation form
└── README.md              # This file
```

## 🎨 Features Breakdown

### Admin Dashboard Features

1. **Dashboard Page**
   - Total donations amount
   - Total donors count
   - Total transactions
   - Active campaigns
   - Monthly donation chart
   - Donation type pie chart
   - Recent donations table

2. **Donations Page**
   - View all donations
   - Filter by type (Monetary/In-Kind)
   - Edit donation details
   - Delete donations
   - Add new donations

3. **Donors Page**
   - View all donors
   - Add new donors
   - Edit donor information
   - Delete donors

4. **Organizations Page**
   - Manage organizations
   - Add/edit/delete organizations
   - View organization details

5. **Analytics Page**
   - Detailed charts and graphs
   - Payment method breakdown
   - Donation status analysis
   - Top donors list

### Public Forms

1. **Donor Registration**
   - Simple registration form
   - Password hashing for security
   - Email validation
   - Auto-redirect after registration

2. **Donation Form**
   - Select donor and organization
   - Choose donation type (Monetary/In-Kind)
   - Dynamic form fields based on type
   - Transaction ID for monetary donations
   - Item details for in-kind donations

## 🔒 Security Features

- Password hashing using PHP's `password_hash()`
- SQL injection prevention with PDO prepared statements
- Session-based authentication
- Admin-only API endpoints

## 📊 Charts and Visualizations

The system includes interactive charts using Chart.js:
- **Line Chart**: Monthly donation trends
- **Pie Chart**: Donation type distribution
- **Bar Chart**: Organization performance
- **Doughnut Chart**: Donation status breakdown

## 🛠️ Customization

### Adding New Fields

1. **Database**: Update the SQL schema in `database/donation_system.sql`
2. **API**: Update the corresponding PHP file in `api/`
3. **Frontend**: Update the HTML forms and JavaScript

### Changing Colors

Edit the CSS variables in `admin/css/style.css`:
```css
:root {
    --primary-color: #667eea;
    --secondary-color: #764ba2;
    /* ... */
}
```

## 🐛 Troubleshooting

### Common Issues

1. **"Access Denied" Error**
   - Check XAMPP MySQL is running
   - Verify database credentials in `config/database.php`

2. **Charts Not Displaying**
   - Check browser console for errors
   - Ensure Chart.js CDN is loading
   - Check internet connection

3. **Forms Not Submitting**
   - Check browser console for errors
   - Verify API endpoints are accessible
   - Check database connection

4. **"Page Not Found" Error**
   - Verify project is in `htdocs` folder
   - Check URL spelling
   - Ensure Apache is running

## 📝 Default Credentials

**Admin Login:**
- Username: `admin`
- Password: `admin123`

**Sample Donor:**
- Email: `john.smith@email.com`
- Password: `admin123`

## 🚀 Next Steps

1. **Customize the design** to match your brand
2. **Add email notifications** for new donations
3. **Implement payment gateway** integration
4. **Add export functionality** (PDF/Excel reports)
5. **Set up email receipts** for donors
6. **Add more analytics** and reporting features

## 📞 Support

If you encounter any issues:
1. Check the Troubleshooting section above
2. Review browser console for errors
3. Verify all XAMPP services are running
4. Check database connection settings

## 📄 License

This project is open-source and available for educational and commercial use.

## 🎓 Learning Resources

- **PHP Documentation**: https://www.php.net/docs.php
- **MySQL Documentation**: https://dev.mysql.com/doc/
- **Chart.js Documentation**: https://www.chartjs.org/docs/
- **PDO Tutorial**: https://www.php.net/manual/en/book.pdo.php

---

**Built with ❤️ for managing donations efficiently**

=======
# Donation-Database-Management-System
>>>>>>> a22936a0f6b6a20055d9845411b7457a7fde0fd0
