<?php
session_start();

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/Book.php';
require_once __DIR__ . '/../app/models/Settings.php';
require_once __DIR__ . '/../app/helpers/Utils.php';

$settingsModel = new Settings();
$settings = $settingsModel->getAllSettings();

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if (empty($slug)) {
    header('Location: /books.php');
    exit;
}

$bookModel = new Book();
$book = $bookModel->getBySlug($slug);

if (!$book) {
    header('Location: /books.php');
    exit;
}

$pageTitle = htmlspecialchars($book['title']) . ' - Books';

include __DIR__ . '/../app/views/layouts/header.php';
?>

<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: start;">
            <div>
                <?php if ($book['cover_image']): ?>
                    <img src="/uploads/covers/<?php echo htmlspecialchars($book['cover_image']); ?>" 
                         alt="<?php echo htmlspecialchars($book['title']); ?>" 
                         style="width: 100%; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.2);">
                <?php else: ?>
                    <div style="width: 100%; height: 600px; background: #ddd; display: flex; align-items: center; justify-content: center; border-radius: 10px;">
                        <span style="font-size: 1.5rem; color: #666;">No Image Available</span>
                    </div>
                <?php endif; ?>
            </div>
            
            <div>
                <h1 style="font-family: Georgia, serif; font-size: 2.5rem; margin-bottom: 1rem; color: #2c3e50;">
                    <?php echo htmlspecialchars($book['title']); ?>
                </h1>
                
                <p style="font-size: 1.2rem; color: #666; margin-bottom: 2rem;">
                    by <?php echo htmlspecialchars($book['author']); ?>
                </p>
                
                <?php if ($book['description']): ?>
                    <div style="margin-bottom: 2rem;">
                        <h3 style="margin-bottom: 0.5rem; color: #2c3e50;">Description</h3>
                        <p style="line-height: 1.8; color: #666;">
                            <?php echo nl2br(htmlspecialchars($book['description'])); ?>
                        </p>
                    </div>
                <?php endif; ?>
                
                <?php if ($book['full_description']): ?>
                    <div style="margin-bottom: 2rem;">
                        <h3 style="margin-bottom: 0.5rem; color: #2c3e50;">Full Description</h3>
                        <div style="line-height: 1.8; color: #666;">
                            <?php echo nl2br(htmlspecialchars($book['full_description'])); ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div style="margin-bottom: 2rem; padding: 1.5rem; background: #f8f9fa; border-radius: 10px;">
                    <h3 style="margin-bottom: 1rem; color: #2c3e50;">Available Formats</h3>
                    
                    <form method="POST" action="/checkout.php">
                        <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                        
                        <?php if ($book['price_pdf'] > 0): ?>
                            <div style="margin-bottom: 1rem; padding: 1rem; background: white; border-radius: 5px; cursor: pointer;">
                                <label style="display: flex; align-items: center; cursor: pointer;">
                                    <input type="radio" name="format" value="pdf" required style="margin-right: 1rem;">
                                    <div style="flex: 1;">
                                        <strong>PDF Version</strong>
                                        <p style="margin: 0; color: #666; font-size: 0.9rem;">Instant download after purchase</p>
                                    </div>
                                    <strong style="font-size: 1.3rem; color: #3498db;">
                                        <?php echo Utils::formatCurrency($book['price_pdf']); ?>
                                    </strong>
                                </label>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($book['price_physical'] > 0): ?>
                            <div style="margin-bottom: 1rem; padding: 1rem; background: white; border-radius: 5px; cursor: pointer;">
                                <label style="display: flex; align-items: center; cursor: pointer;">
                                    <input type="radio" name="format" value="physical" required style="margin-right: 1rem;">
                                    <div style="flex: 1;">
                                        <strong>Physical Copy</strong>
                                        <p style="margin: 0; color: #666; font-size: 0.9rem;">Delivery within 3-7 business days</p>
                                    </div>
                                    <strong style="font-size: 1.3rem; color: #3498db;">
                                        <?php echo Utils::formatCurrency($book['price_physical']); ?>
                                    </strong>
                                </label>
                            </div>
                        <?php endif; ?>
                        
                        <button type="submit" class="btn btn-success" style="width: 100%; padding: 15px; font-size: 1.1rem; margin-top: 1rem;">
                            Buy Now
                        </button>
                    </form>
                </div>
                
                <?php if ($book['published_date']): ?>
                    <p style="color: #666;">
                        <strong>Published:</strong> <?php echo Utils::formatDate($book['published_date']); ?>
                    </p>
                <?php endif; ?>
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
