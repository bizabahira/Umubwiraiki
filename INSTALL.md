# Installation Guide
## BYUKUSENGE CLAUDINE - Author Portfolio & Bookstore

### Quick Start

1. **Import Database**
   ```bash
   mysql -u root -p
   CREATE DATABASE byukusenge_bookstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   exit;
   
   mysql -u root -p byukusenge_bookstore < database/schema.sql
   ```

2. **Configure Application**
   - Edit `app/config/config.php`
   - Update database credentials
   - Add DGS-Pay API keys
   - Configure SMTP settings

3. **Set Permissions**
   ```bash
   chmod -R 755 public/uploads/
   ```

4. **Access the Site**
   - Frontend: `http://your-domain.com`
   - Admin: `http://your-domain.com/admin/`
   - Default Login: `admin@byukusenge.com` / `Admin@123`

### Configuration Details

**Database Settings:**
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'byukusenge_bookstore');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
```

**DGS-Pay Integration:**
- Get credentials from https://pay.digitalservicescenter.rw
- Add account number and client secrets
- Configure webhook URL: `https://yourdomain.com/webhook/payment-callback.php`

**Email (SMTP):**
- Already configured with provided credentials
- Host: `mail.smartinfo.rw`
- Port: 465 (SSL)

**BulkSMS:**
- API Key: Already configured
- Username: `claudineb`

### Important Notes

1. **Change default admin password immediately!**
2. **Enable HTTPS in production**
3. **Set up regular database backups**
4. **Test payments in sandbox mode first**
5. **Monitor payment logs in database**

### Testing

1. Create test books via Admin Dashboard
2. Test checkout process with DGS-Pay sandbox
3. Verify email notifications
4. Test mobile money and card payments

### Support

For issues or questions, refer to README.md or contact administrator.
