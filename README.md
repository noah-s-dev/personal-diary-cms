# 📖 Personal Diary CMS

A secure, private, and user-friendly digital diary application built with modern web technologies. Perfect for personal reflection, journaling, and memory keeping.

## 🚀 Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework**: Bootstrap 5.1.3
- **Icons**: Bootstrap Icons 1.7.2
- **Web Server**: Apache/Nginx
- **Security**: CSRF protection, password hashing, input sanitization

## 📋 Project Overview

Personal Diary CMS is a comprehensive digital diary management system that allows users to create, edit, and manage personal journal entries in a secure and private environment. The application features a modern, responsive design with intuitive navigation and robust security measures.

## ✨ Key Features

- **Secure Authentication**: User registration and login with password hashing
- **Private Journaling**: Personal diary entries with rich text support
- **Search & Filter**: Find entries by date range and keywords
- **Responsive Design**: Works seamlessly on desktop, tablet, and mobile devices
- **User Profiles**: Manage personal information and account settings
- **Entry Management**: Create, edit, view, and delete diary entries
- **Modern UI/UX**: Clean, intuitive interface with smooth animations
- **Data Privacy**: Secure storage with user isolation

## 👥 User Roles

### Regular User
- Create and manage personal diary entries
- Search and filter through entries
- Update profile information
- Secure login/logout functionality

### Administrator
- All regular user capabilities
- System management and monitoring
- User account oversight

## 🏗️ Project Structure

```
personal-diary-cms/
├── config/                 # Configuration files
│   ├── config.php         # Application settings
│   └── database.php       # Database connection
├── includes/              # Core PHP classes
│   ├── DiaryEntry.php     # Diary entry management
│   ├── Security.php       # Security utilities
│   └── User.php          # User authentication
├── public/                # Web-accessible files
│   ├── css/              # Stylesheets
│   ├── index.php         # Landing page
│   ├── login.php         # User authentication
│   ├── register.php      # User registration
│   ├── dashboard.php     # Main application
│   └── ...              # Other application pages
├── sql/                  # Database setup files
│   ├── setup.sql         # Database schema
│   └── demo_data.sql     # Sample data
└── README.md             # This file
```

## 🛠️ Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Composer (optional, for dependency management)

### Installation Steps

1. **Clone or Download the Project**
   ```bash
   git clone https://github.com/noah-s-dev/personal-diary-cms.git
   cd personal-diary-cms
   ```

2. **Configure Web Server**
   - Point your web server to the `public/` directory
   - Ensure `.htaccess` is enabled for URL rewriting

3. **Database Setup**
   ```sql
   -- Create database
   CREATE DATABASE personal_diary_cms;
   
   -- Import schema
   mysql -u root -p personal_diary_cms < sql/setup.sql
   
   -- Import demo data (optional)
   mysql -u root -p personal_diary_cms < sql/demo_data.sql
   ```

4. **Configuration**
   - Copy `config/config.example.php` to `config/config.php`
   - Update database credentials in `config/database.php`
   - Modify application settings in `config/config.php`

5. **Set Permissions**
   ```bash
   chmod 755 public/
   chmod 644 config/*.php
   ```

6. **Access the Application**
   - Navigate to `http://localhost/personal-diary-cms/public` (or your configured domain)
   - Register a new account or use demo credentials
   - Start creating your personal diary entries

### Demo Credentials
- **Username**: admin
- **Password**: admin123

## 📱 Usage

### Getting Started
1. **Registration**: Create a new account with your details
2. **Login**: Sign in with your credentials
3. **Dashboard**: View your diary entries and statistics
4. **New Entry**: Click "New Entry" to create your first diary entry
5. **Manage Entries**: Edit, view, or delete existing entries
6. **Search**: Use the search bar to find specific entries
7. **Profile**: Update your personal information

### Features Walkthrough
- **Creating Entries**: Write rich text content with automatic date stamping
- **Editing**: Modify existing entries with full editing capabilities
- **Search**: Find entries by date range or keyword search
- **Organization**: Entries are automatically organized by date
- **Privacy**: All entries are private and secure

## 🎯 Intended Use

Personal Diary CMS is designed for:

- **Personal Journaling**: Daily reflections and thoughts
- **Memory Keeping**: Recording important life events
- **Self-Reflection**: Personal growth and development tracking
- **Creative Writing**: Personal creative expression
- **Goal Tracking**: Monitoring personal goals and achievements
- **Emotional Wellness**: Mental health and emotional processing

### Use Cases
- **Students**: Academic and personal development tracking
- **Professionals**: Career and personal growth documentation
- **Writers**: Creative writing and idea development
- **Therapists**: Client progress and session notes
- **Individuals**: Personal life documentation and reflection

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with RiverTheme.

## 📞 Support

For support, questions, or feature requests:
- **Website**: [RiverTheme.com](https://RiverTheme.com)
- **Documentation**: Check the INSTALL.md file for detailed setup instructions
- **Issues**: Report bugs or request features through the project repository

---
