# 🎯 Lost & Found CMS

A comprehensive community-driven platform designed to help reunite lost items with their owners. Built with modern web technologies and a focus on user experience, this CMS provides an intuitive interface for reporting, searching, and managing lost or found items.

## 🚀 Project Overview

Lost & Found CMS is a web-based application that serves as a central hub for communities to report and locate lost or found items. The platform facilitates communication between users who have lost items and those who have found them, creating a collaborative environment for item recovery.

**Key Benefits:**
- **Community-driven**: Leverages the power of community to help reunite items
- **User-friendly**: Intuitive interface designed for users of all technical levels
- **Secure**: Built-in authentication and data validation systems
- **Responsive**: Works seamlessly across desktop, tablet, and mobile devices
- **Scalable**: Designed to handle growing communities and item databases

## 🛠️ Technologies Used

### Frontend
- **HTML5**: Semantic markup and modern web standards
- **CSS3**: Advanced styling with CSS Grid, Flexbox, and custom properties
- **Bootstrap 5.1.3**: Responsive framework for mobile-first design
- **Font Awesome 6.0.0**: Comprehensive icon library
- **JavaScript**: Interactive functionality and form validation

### Backend
- **PHP 7.4+**: Server-side scripting and application logic
- **MySQL 5.7+**: Relational database management
- **PDO**: Secure database connections and prepared statements
- **Session Management**: User authentication and state management

### Development & Deployment
- **XAMPP**: Local development environment
- **Git**: Version control and collaboration
- **Responsive Design**: Mobile-first approach with progressive enhancement

## ✨ Key Features

### 🔍 Item Management
- **Report Items**: Easy-to-use forms for reporting lost or found items
- **Image Upload**: Support for item photos with automatic resizing
- **Category System**: Organized item classification for better searchability
- **Location Tracking**: Geographic information for item discovery
- **Status Updates**: Real-time status tracking (Lost, Found, Claimed)

### 👥 User System
- **User Registration**: Secure account creation with validation
- **Authentication**: Secure login/logout system with session management
- **Profile Management**: User dashboard for managing personal information
- **Item History**: Track all reported items and their current status

### 🔎 Search & Discovery
- **Advanced Search**: Filter items by category, location, status, and date
- **Browse Interface**: Intuitive browsing with pagination and sorting
- **Real-time Updates**: Live status changes and notifications
- **Location-based**: Geographic proximity for better item matching

### 📱 User Experience
- **Responsive Design**: Optimized for all device sizes
- **Modern UI**: Clean, intuitive interface with smooth animations
- **Accessibility**: WCAG compliant design principles
- **Performance**: Optimized loading times and efficient database queries

## 👤 User Roles

### **Anonymous Users**
- Browse public items without registration
- View item details and contact information
- Access basic search functionality

### **Registered Users**
- Report lost or found items
- Upload item images
- Manage personal item listings
- Update item status and information
- Contact other users about items

### **Administrators** (Future Enhancement)
- Moderate reported items
- Manage user accounts
- System configuration and maintenance
- Analytics and reporting

## 📁 Project Structure

```
lost-found-cms/
├── 📁 assets/                    # Static assets
│   ├── 📁 css/
│   │   └── style.css            # Custom CSS styles
│   ├── 📁 js/                   # JavaScript files
│   └── 📁 images/               # Static images
├── 📁 includes/                  # Core PHP files
│   ├── config.php               # Database configuration
│   ├── auth.php                 # Authentication functions
│   └── item.php                 # Item management functions
├── 📁 sql/                      # Database files
│   ├── setup.sql                # Database schema
│   └── demo_data.sql            # Sample data
├── 📁 uploads/                  # User uploaded images
├── 📄 index.php                 # Homepage
├── 📄 login.php                 # User authentication
├── 📄 register.php              # User registration
├── 📄 logout.php                # Session termination
├── 📄 browse.php                # Item browsing interface
├── 📄 add_item.php              # Item reporting form
├── 📄 edit_item.php             # Item editing interface
├── 📄 view_item.php             # Item detail view
├── 📄 my_items.php              # User dashboard
├── 📄 README.md                 # Project documentation
└── 📄 INSTALL.md                # Installation guide
```

## 🚀 Setup Instructions

### Prerequisites
- **PHP 7.4+** with extensions: PDO MySQL, GD, Session support
- **MySQL 5.7+** or MariaDB 10.2+
- **Web Server**: Apache, Nginx, or XAMPP
- **Write permissions** for uploads directory

### Quick Installation

1. **Download & Extract**
   ```bash
   # Extract to your web server directory
   unzip lost-found-cms.zip
   cd lost-found-cms
   ```

2. **Database Setup**
   ```bash
   # Create database
   mysql -u root -p
   CREATE DATABASE lost_found_cms;
   USE lost_found_cms;
   SOURCE sql/setup.sql;
   ```

3. **Configuration**
   ```php
   // Edit includes/config.php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'lost_found_cms');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   
   // Optional: Set BASE_URL for absolute redirects (leave empty for relative URLs)
   // Example: 'http://localhost/lost-found-cms' or 'http://your-domain.com/lost-found-cms'
   define('BASE_URL', '');
   ```

4. **Permissions**
   ```bash
   chmod 755 uploads/
   chown www-data:www-data uploads/
   ```

5. **Access Application**
   - Navigate to `http://localhost/lost-found-cms/` (for local development)
   - Or `http://your-domain.com/lost-found-cms/` (for production)
   - Register a new account
   - Start reporting items!

### Detailed Setup
For comprehensive installation instructions, see [INSTALL.md](INSTALL.md).

## 📖 Usage

### For End Users

#### Getting Started
1. **Register Account**: Create a new user account with your information
2. **Browse Items**: Search through existing lost or found items
3. **Report Items**: Use the "Report Item" feature to add new listings
4. **Manage Items**: Update status and information for your reported items

#### Best Practices
- **Clear Descriptions**: Provide detailed item descriptions
- **Quality Photos**: Upload clear, well-lit images
- **Accurate Locations**: Specify exact locations when possible
- **Regular Updates**: Keep item status current and accurate

## 🎯 Intended Use

### **Community Organizations**
- **Schools & Universities**: Campus lost and found management
- **Businesses**: Office and workplace item recovery
- **Event Venues**: Concert halls, stadiums, and conference centers
- **Public Spaces**: Parks, libraries, and community centers

### **Business Applications**
- **Property Management**: Apartment complexes and office buildings
- **Retail Stores**: Shopping centers and malls
- **Transportation**: Airports, train stations, and bus terminals
- **Healthcare**: Hospitals and medical facilities

### **Personal Use**
- **Family Management**: Household item tracking
- **Neighborhood Networks**: Community-based item recovery
- **Social Groups**: Clubs, organizations, and interest groups

## 🔒 Security Features

- **SQL Injection Prevention**: Prepared statements and parameterized queries
- **XSS Protection**: Input sanitization and output encoding
- **CSRF Protection**: Token-based form validation
- **Session Security**: Secure session management and timeout
- **File Upload Security**: Type validation and size restrictions

## 📱 Mobile Optimization

- **Responsive Design**: Mobile-first approach
- **Touch-friendly Interface**: Optimized for touch devices
- **Progressive Web App**: Installable on mobile devices
- **Offline Capability**: Basic functionality without internet


# 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---

**Lost & Found CMS** - Empowering communities to reunite lost items with their owners through innovative technology.

*Developed by RiverTheme*
