<?php
session_start();

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/Settings.php';
require_once __DIR__ . '/../app/helpers/Utils.php';

$settingsModel = new Settings();
$settings = $settingsModel->getAllSettings();

$pageTitle = 'About - BYUKUSENGE CLAUDINE';
$aboutText = $settings['about_text'] ?? 'BYUKUSENGE CLAUDINE is an accomplished author dedicated to creating stories that inspire and transform readers.';

include __DIR__ . '/../app/views/layouts/header.php';
?>

<section class="hero" style="padding: 60px 0;">
    <div class="container">
        <h1>About the Author</h1>
        <p>Get to know BYUKUSENGE CLAUDINE</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="max-width: 900px; margin: 0 auto;">
            <div style="text-align: center; margin-bottom: 3rem;">
                <img src="/assets/images/author.jpg" 
                     alt="BYUKUSENGE CLAUDINE" 
                     style="width: 250px; height: 250px; border-radius: 50%; object-fit: cover; box-shadow: 0 5px 20px rgba(0,0,0,0.2);"
                     onerror="this.style.display='none'">
            </div>
            
            <div style="background: white; padding: 3rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 3rem;">
                <h2 style="font-family: Georgia, serif; color: #2c3e50; margin-bottom: 1.5rem; text-align: center;">
                    Biography
                </h2>
                
                <div style="font-size: 1.1rem; line-height: 1.8; color: #666;">
                    <?php echo nl2br(htmlspecialchars($aboutText)); ?>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                    <div style="font-size: 3rem; color: #3498db; margin-bottom: 1rem;">📚</div>
                    <h3 style="color: #2c3e50; margin-bottom: 0.5rem;">Published Works</h3>
                    <p style="color: #666;">Multiple acclaimed books</p>
                </div>
                
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                    <div style="font-size: 3rem; color: #3498db; margin-bottom: 1rem;">🏆</div>
                    <h3 style="color: #2c3e50; margin-bottom: 0.5rem;">Achievements</h3>
                    <p style="color: #666;">Award-winning author</p>
                </div>
                
                <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                    <div style="font-size: 3rem; color: #3498db; margin-bottom: 1rem;">💡</div>
                    <h3 style="color: #2c3e50; margin-bottom: 0.5rem;">Mission</h3>
                    <p style="color: #666;">Inspiring through storytelling</p>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 3rem;">
                <h2 style="font-family: Georgia, serif; color: #2c3e50; margin-bottom: 1.5rem;">
                    Get My Books
                </h2>
                <p style="font-size: 1.1rem; color: #666; margin-bottom: 2rem;">
                    Explore my collection of inspiring stories and transformative narratives.
                </p>
                <a href="/books.php" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">
                    Browse Books
                </a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../app/views/layouts/footer.php'; ?>
