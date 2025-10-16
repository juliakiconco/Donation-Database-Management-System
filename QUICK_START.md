# Quick Start Guide - Donation Management System

## 🚀 Get Started in 5 Minutes!

### Step 1: Install XAMPP (2 minutes)

1. Download XAMPP from: https://www.apachefriends.org/download.html
2. Run the installer
3. Install **Apache** and **MySQL** only
4. Click "Finish"

### Step 2: Start XAMPP (30 seconds)

1. Open **XAMPP Control Panel**
2. Click **Start** for **Apache**
3. Click **Start** for **MySQL**
4. Both should show green "Running"

### Step 3: Setup Project (1 minute)

1. Copy your project folder to: `C:\xampp\htdocs\`
2. Rename it to: `donation-system`

### Step 4: Create Database (1 minute)

1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click **"New"** in the left sidebar
3. Database name: `donation_system`
4. Click **"Create"**
5. Click **"Import"** tab
6. Choose file: `database/donation_system.sql`
7. Click **"Go"**

### Step 5: Access the System (30 seconds)

**Admin Dashboard:**
- URL: `http://localhost/donation-system/admin/login.html`
- Username: `admin`
- Password: `admin123`

**Public Pages:**
- Registration: `http://localhost/donation-system/public/register.html`
- Donation: `http://localhost/donation-system/public/donate.html`

## ✅ You're Done!

Your donation management system is now running!

## 📊 What You Can Do

### Admin Dashboard Features:
- ✅ View dashboard with statistics
- ✅ Manage donors
- ✅ Track donations (monetary & in-kind)
- ✅ Manage organizations
- ✅ View analytics and charts
- ✅ Generate reports

### Public Features:
- ✅ Donor registration
- ✅ Submit donations
- ✅ Choose donation type

## 🎨 System Features

### Charts & Analytics
- Monthly donation trends (Line Chart)
- Donation type breakdown (Pie Chart)
- Organization performance (Bar Chart)
- Status analysis (Doughnut Chart)
- Top donors list

### Database Tables
1. **DONOR** - Donor information
2. **ORGANIZATION** - Organization details
3. **ADMIN** - Admin users
4. **DONATION** - Main donation records
5. **MONETARY_DONATION** - Monetary details
6. **IN_KIND_DONATION** - In-kind details

## 🔧 Troubleshooting

**Problem:** Can't access the site
- **Solution:** Make sure Apache is running in XAMPP

**Problem:** Database error
- **Solution:** Make sure MySQL is running and database is imported

**Problem:** Charts not showing
- **Solution:** Check internet connection (uses CDN for Chart.js)

## 📱 Test the System

1. **Login as Admin**
   - Go to admin login page
   - Use credentials: admin / admin123
   - Explore the dashboard

2. **Register a Donor**
   - Go to public registration page
   - Fill in the form
   - Submit registration

3. **Make a Donation**
   - Go to donation form
   - Select donor and organization
   - Choose donation type
   - Submit donation

4. **View Analytics**
   - Login to admin dashboard
   - Go to Analytics page
   - View charts and reports

## 🎯 Next Steps

1. Customize the design
2. Add your organization details
3. Test all features
4. Add more sample data
5. Customize for your needs

## 📞 Need Help?

Check the main README.md file for detailed documentation!

---

**Happy Donating! 💙**

