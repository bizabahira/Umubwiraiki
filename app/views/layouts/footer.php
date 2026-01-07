    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>About</h3>
                    <p>BYUKUSENGE CLAUDINE is an accomplished author dedicated to creating stories that inspire and transform readers.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="/about.php">About</a></li>
                        <li><a href="/books.php">Books</a></li>
                        <li><a href="/news.php">News</a></li>
                        <li><a href="/contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <ul>
                        <li>Email: <?php echo htmlspecialchars($settings['contact_email'] ?? 'info@byukusenge.com'); ?></li>
                        <li>Phone: <?php echo htmlspecialchars($settings['contact_phone'] ?? '+250 XXX XXX XXX'); ?></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Follow Me</h3>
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
            
            <div class="footer-bottom">
                <p><?php echo htmlspecialchars($settings['footer_text'] ?? '© ' . date('Y') . ' BYUKUSENGE CLAUDINE. All rights reserved.'); ?></p>
            </div>
        </div>
    </footer>
    
    <script src="/assets/js/main.js"></script>
</body>
</html>
