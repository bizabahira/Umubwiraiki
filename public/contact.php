<?php
session_start();

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/ContactMessage.php';
require_once __DIR__ . '/../app/models/Settings.php';
require_once __DIR__ . '/../app/helpers/Utils.php';
require_once __DIR__ . '/../app/helpers/EmailHelper.php';

$settingsModel = new Settings();
$settings = $settingsModel->getAllSettings();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    }
    
    if (empty($errors)) {
        try {
            $contactModel = new ContactMessage();
            $contactData = [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'subject' => $subject,
                'message' => $message,
                'status' => 'new',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $contactModel->createMessage($contactData);
            
            $emailHelper = new EmailHelper();
            $emailHelper->sendContactConfirmation($contactData);
            
            $adminMessage = "New contact message received:\n\n";
            $adminMessage .= "Name: {$name}\n";
            $adminMessage .= "Email: {$email}\n";
            $adminMessage .= "Phone: {$phone}\n";
            $adminMessage .= "Subject: {$subject}\n\n";
            $adminMessage .= "Message:\n{$message}";
            
            $emailHelper->sendAdminNotification('New Contact Message', $adminMessage);
            
            $success = true;
            Utils::setFlashMessage('success', 'Thank you for contacting us! We will get back to you soon.');
            
            header('Location: /contact.php');
            exit;
        } catch (Exception $e) {
            error_log('Contact form error: ' . $e->getMessage());
            $errors[] = 'An error occurred. Please try again.';
        }
    }
}

$pageTitle = 'Contact Us';

include __DIR__ . '/../app/views/layouts/header.php';
?>

<section class="hero" style="padding: 60px 0;">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Get in touch with BYUKUSENGE CLAUDINE</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
            <div>
                <h2 style="margin-bottom: 1.5rem; color: #2c3e50;">Send Us a Message</h2>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <ul style="margin: 0; padding-left: 20px;">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="contact-form" style="box-shadow: none; padding: 0;">
                    <div class="form-group">
                        <label>Name *</label>
                        <input type="text" name="name" required 
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" 
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" 
                               value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea name="message" rows="6" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" name="submit_contact" class="btn btn-primary" style="width: 100%; padding: 15px;">
                        Send Message
                    </button>
                </form>
            </div>
            
            <div>
                <h2 style="margin-bottom: 1.5rem; color: #2c3e50;">Contact Information</h2>
                
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                    <div style="margin-bottom: 1.5rem;">
                        <div style="font-size: 1.5rem; color: #3498db; margin-bottom: 0.5rem;">📧</div>
                        <h3 style="color: #2c3e50; margin-bottom: 0.5rem;">Email</h3>
                        <p style="color: #666;">
                            <a href="mailto:<?php echo htmlspecialchars($settings['contact_email'] ?? 'info@byukusenge.com'); ?>" style="color: #3498db; text-decoration: none;">
                                <?php echo htmlspecialchars($settings['contact_email'] ?? 'info@byukusenge.com'); ?>
                            </a>
                        </p>
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <div style="font-size: 1.5rem; color: #3498db; margin-bottom: 0.5rem;">📱</div>
                        <h3 style="color: #2c3e50; margin-bottom: 0.5rem;">Phone</h3>
                        <p style="color: #666;">
                            <?php echo htmlspecialchars($settings['contact_phone'] ?? '+250 XXX XXX XXX'); ?>
                        </p>
                    </div>
                    
                    <div>
                        <div style="font-size: 1.5rem; color: #3498db; margin-bottom: 0.5rem;">🌐</div>
                        <h3 style="color: #2c3e50; margin-bottom: 0.5rem;">Follow Me</h3>
                        <div class="social-links">
                            <?php if (!empty($settings['facebook_url']) && $settings['facebook_url'] !== '#'): ?>
                                <a href="<?php echo htmlspecialchars($settings['facebook_url']); ?>" target="_blank" aria-label="Facebook">f</a>
                            <?php endif; ?>
                            
                            <?php if (!empty($settings['twitter_url']) && $settings['twitter_url'] !== '#'): ?>
                                <a href="<?php echo htmlspecialchars($settings['twitter_url']); ?>" target="_blank" aria-label="Twitter">t</a>
                            <?php endif; ?>
                            
                            <?php if (!empty($settings['instagram_url']) && $settings['instagram_url'] !== '#'): ?>
                                <a href="<?php echo htmlspecialchars($settings['instagram_url']); ?>" target="_blank" aria-label="Instagram">i</a>
                            <?php endif; ?>
                            
                            <?php if (!empty($settings['linkedin_url']) && $settings['linkedin_url'] !== '#'): ?>
                                <a href="<?php echo htmlspecialchars($settings['linkedin_url']); ?>" target="_blank" aria-label="LinkedIn">in</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <h3 style="color: #2c3e50; margin-bottom: 1rem;">Business Hours</h3>
                    <p style="color: #666; margin-bottom: 0.5rem;">Monday - Friday: 9:00 AM - 5:00 PM</p>
                    <p style="color: #666; margin-bottom: 0.5rem;">Saturday: 10:00 AM - 2:00 PM</p>
                    <p style="color: #666;">Sunday: Closed</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
@media (max-width: 768px) {
    .container > div {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php include __DIR__ . '/../app/views/layouts/footer.php'; ?>
