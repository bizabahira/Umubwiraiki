# BYUKUSENGE CLAUDINE - Author Portfolio & Book Selling Website

A professional, modern, and responsive author portfolio website focused on selling books online with integrated payment processing.

## 🚀 Features

### Frontend Features
- **Home Page**: Hero section, featured books, latest news
- **Books Store**: Browse and search books, detailed book pages
- **About Page**: Author biography and achievements
- **News/Blog**: Articles, book releases, events
- **Gallery**: Photos from book launches and events
- **Contact Page**: Contact form with email notifications

### Backend Features (Admin Dashboard)
- **Dashboard**: Overview of sales, orders, and users
- **Book Management**: Add/edit/delete books, upload covers and PDFs
- **Order Management**: View and manage orders, track payments
- **User Management**: View customers and purchase history
- **News Management**: Create and manage blog posts
- **Gallery Management**: Upload and organize images
- **Settings**: Configure site information and content

### Payment Integration
- **DGS-Pay Integration**: 
  - Mobile Money (MTN, Airtel Rwanda)
  - Card Payments (Visa, Mastercard)
  - Secure webhook handling
- **Email Notifications**: Order confirmations and payment updates
- **SMS Notifications**: Optional SMS updates via BulkSMS

## 📋 Technical Stack

- **Backend**: PHP (MVC Architecture)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Payment Gateway**: DGS-Pay API
- **Email**: SMTP (PHPMailer)
- **SMS**: BulkSMS DigitalServicesCenter API

## 🛠️ Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Composer (optional, for PHPMailer)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd byukusenge-portfolio-bookstore
   ```

2. **Create Database**
   ```bash
   mysql -u root -p
   ```
   ```sql
   CREATE DATABASE byukusenge_bookstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Import Database Schema**
   ```bash
   mysql -u root -p byukusenge_bookstore < database/schema.sql
   ```

4. **Configure Application**
   - Edit `app/config/config.php` with your settings
   - Update database credentials
   - Add DGS-Pay API credentials
   - Configure SMTP settings
   - Set up BulkSMS credentials

5. **Install PHPMailer** (if not already included)
   ```bash
   # Option 1: Using Composer
   composer require phpmailer/phpmailer
   
   # Option 2: Manual installation
   # Download PHPMailer from https://github.com/PHPMailer/PHPMailer
   # Extract to vendor/PHPMailer/
   ```

6. **Set Permissions**
   ```bash
   chmod -R 755 public/uploads/
   chmod -R 755 public/assets/
   ```

7. **Configure Web Server**
   
   **Apache (.htaccess)**
   ```apache
   RewriteEngine On
   RewriteCond %{REQUEST_FILENAME} !-f
   RewriteCond %{REQUEST_FILENAME} !-d
   RewriteRule ^(.*)$ index.php [L,QSA]
   ```

   **Nginx**
   ```nginx
   location / {
       try_files $uri $uri/ /index.php?$query_string;
   }
   ```

8. **Access the Website**
   - Frontend: `http://your-domain.com`
   - Admin: `http://your-domain.com/admin/`
   - Default Admin Login:
     - Email: `admin@byukusenge.com`
     - Password: `Admin@123` (Change immediately!)

## 📁 Project Structure

```
byukusenge-portfolio-bookstore/
├── app/
│   ├── config/              # Configuration files
│   │   └── config.php       # Main configuration
│   ├── core/                # Core classes
│   │   ├── Database.php     # Database connection
│   │   ├── Controller.php   # Base controller
│   │   └── Model.php        # Base model
│   ├── models/              # Data models
│   │   ├── Book.php
│   │   ├── Order.php
│   │   ├── User.php
│   │   ├── News.php
│   │   └── ...
│   ├── controllers/         # Application logic
│   ├── views/               # View templates
│   │   ├── frontend/        # Frontend views
│   │   ├── admin/           # Admin views
│   │   └── layouts/         # Shared layouts
│   └── helpers/             # Helper classes
│       ├── DGSPay.php       # Payment integration
│       ├── EmailHelper.php  # Email handling
│       ├── SMSHelper.php    # SMS handling
│       └── Utils.php        # Utility functions
├── database/
│   └── schema.sql           # Database structure
├── public/                  # Publicly accessible files
│   ├── assets/              # CSS, JS, Images
│   ├── uploads/             # Uploaded files
│   ├── index.php            # Home page
│   ├── books.php            # Books listing
│   ├── book.php             # Book details
│   ├── checkout.php         # Checkout page
│   ├── payment-status.php   # Payment result
│   └── ...
├── vendor/                  # Third-party libraries
├── .gitignore
└── README.md
```

## 🔧 Configuration

### DGS-Pay API Setup

1. **Obtain API Credentials**
   - Register at https://pay.digitalservicescenter.rw
   - Navigate to API Credentials page
   - Get your account number and client secrets

2. **Configure in `config.php`**
   ```php
   // Test Environment
   define('DGS_PAY_TEST_ACCOUNT', 'YOUR_TEST_ACCOUNT_NUMBER');
   define('DGS_PAY_TEST_SECRET', 'byuka@test@apikey');
   
   // Live Environment
   define('DGS_PAY_LIVE_ACCOUNT', 'YOUR_LIVE_ACCOUNT_NUMBER');
   define('DGS_PAY_LIVE_SECRET', 'byuka@real@apikey');
   
   // Set environment
   define('DGS_PAY_ENVIRONMENT', 'sandbox'); // or 'live'
   ```

3. **Set Webhook URL**
   - Create webhook endpoint: `https://yourdomain.com/webhook/payment-callback.php`
   - Configure in DGS-Pay dashboard

### Email Configuration

SMTP settings are already configured in `config.php`:
```php
define('SMTP_HOST', 'mail.smartinfo.rw');
define('SMTP_PORT', 465);
define('SMTP_USERNAME', 'info@smartinfo.rw');
define('SMTP_PASSWORD', 'Smart!nfo@11133x');
```

### SMS Configuration

BulkSMS credentials in `config.php`:
```php
define('BULKSMS_API_KEY', 'sSMjW7M6oSpTTdjRprmvMNRwSjTICqGx');
define('BULKSMS_USERNAME', 'claudineb');
define('BULKSMS_PASSWORD', 'YOUR_BULKSMS_PASSWORD');
```

## 📊 Database Schema

### Main Tables
- **users**: Admin and customer accounts
- **books**: Book catalog
- **orders**: Customer orders
- **order_items**: Order line items
- **news**: Blog posts and announcements
- **gallery**: Image gallery
- **settings**: Site configuration
- **contact_messages**: Contact form submissions
- **payment_logs**: Payment transaction logs

## 🔐 Security Features

- Password hashing with bcrypt
- CSRF token protection
- SQL injection prevention (prepared statements)
- XSS prevention (input sanitization)
- Secure session management
- File upload validation
- Environment-based error handling

## 📱 Payment Methods Supported

### Mobile Money
- MTN Rwanda
- Airtel Money Rwanda

### Card Payments
- Visa
- Mastercard
- Local and International cards

## 🎨 Customization

### Styling
- Edit `public/assets/css/style.css` for custom styles
- CSS variables for easy theme customization
- Responsive design for all devices

### Content
- Update site settings via Admin Dashboard
- Modify `app/views/layouts/header.php` and `footer.php` for layout changes

## 🚀 Deployment

### Production Checklist

1. **Update Configuration**
   ```php
   define('APP_ENV', 'production');
   define('DGS_PAY_ENVIRONMENT', 'live');
   ```

2. **Security**
   - Change default admin password
   - Set strong database passwords
   - Enable HTTPS
   - Configure secure session cookies

3. **Optimize**
   - Enable PHP OPcache
   - Minimize CSS/JS files
   - Optimize images
   - Set up caching

4. **Backup**
   - Regular database backups
   - File system backups
   - Test restore procedures

## 📖 API Documentation References

### DGS-Pay Documentation
- Base URL: `https://pay.digitalservicescenter.rw/api-v2`
- Mobile Money API: Rwanda (MTN, Airtel)
- Card Payments: Encrypted with AES-256-CBC
- Webhooks: Secure callback handling

### BulkSMS Documentation
- API URL: `https://bulksms.digitalservicescenter.rw/api/v2/sms/send`
- Rate: 75 RWF per SMS
- Testing Limit: 15 SMS/day
- DLR Support: Yes

## 🛟 Support & Troubleshooting

### Common Issues

**Database Connection Failed**
- Check database credentials in `config.php`
- Ensure MySQL service is running
- Verify database exists

**Payment Initialization Failed**
- Check DGS-Pay credentials
- Verify API environment (sandbox/live)
- Check error logs

**Email Not Sending**
- Verify SMTP credentials
- Check port and encryption settings
- Ensure PHPMailer is installed

### Logs
- PHP Errors: Check server error logs
- Payment Logs: `payment_logs` table in database
- Application Logs: `logs/` directory (if configured)

## 📝 Future Enhancements

**Placeholder Sections for Future Features:**

### Legal Pages
- Terms & Conditions page
- Privacy Policy page
- Refund Policy page

### Additional Features
- Customer account registration and login
- Order history for customers
- Book reviews and ratings
- Newsletter subscription
- Advanced search and filtering
- Multi-currency support
- Discount codes/coupons

### API Integration Placeholders
- Social media sharing
- Analytics integration (Google Analytics)
- SEO optimization tools

## 👨‍💻 Development

### Adding New Books (Admin)
1. Login to admin dashboard
2. Navigate to Books > Add New
3. Fill in book details
4. Upload cover image and PDF file
5. Set pricing for PDF and/or Physical copy
6. Publish

### Adding News/Blog Posts
1. Login to admin dashboard
2. Navigate to News > Add New
3. Write content with featured image
4. Set category and publish date
5. Publish

## 📄 License

© 2025 BYUKUSENGE CLAUDINE. All rights reserved.

## 🤝 Contributing

For bug reports or feature requests, please contact the administrator.

---

**Built with ❤️ for BYUKUSENGE CLAUDINE**
