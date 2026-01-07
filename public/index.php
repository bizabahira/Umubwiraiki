<?php
session_start();

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/Book.php';
require_once __DIR__ . '/../app/models/News.php';
require_once __DIR__ . '/../app/models/Settings.php';
require_once __DIR__ . '/../app/helpers/Utils.php';

$settingsModel = new Settings();
$settings = $settingsModel->getAllSettings();

$bookModel = new Book();
$featuredBooks = $bookModel->getFeatured(6);

$newsModel = new News();
$latestNews = $newsModel->getLatest(3);

$pageTitle = $settings['site_name'] ?? 'BYUKUSENGE CLAUDINE';
$heroTitle = $settings['hero_title'] ?? 'Welcome to My Literary World';
$heroSubtitle = $settings['hero_subtitle'] ?? 'Discover stories that inspire and transform';

include __DIR__ . '/../app/views/layouts/header.php';
?>

<section class="hero">
    <div class="container">
        <h1><?php echo htmlspecialchars($heroTitle); ?></h1>
        <p><?php echo htmlspecialchars($heroSubtitle); ?></p>
        <a href="/books.php" class="btn btn-primary">Explore Books</a>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title">Featured Books</h2>
        
        <?php if (!empty($featuredBooks)): ?>
            <div class="books-grid">
                <?php foreach ($featuredBooks as $book): ?>
                    <div class="book-card">
                        <?php if ($book['cover_image']): ?>
                            <img src="/uploads/covers/<?php echo htmlspecialchars($book['cover_image']); ?>" 
                                 alt="<?php echo htmlspecialchars($book['title']); ?>" 
                                 class="book-image">
                        <?php else: ?>
                            <div class="book-image" style="background: #ddd; display: flex; align-items: center; justify-content: center;">
                                <span>No Image</span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="book-info">
                            <h3 class="book-title"><?php echo htmlspecialchars($book['title']); ?></h3>
                            
                            <?php if ($book['description']): ?>
                                <p class="book-description">
                                    <?php echo htmlspecialchars(Utils::truncate($book['description'], 120)); ?>
                                </p>
                            <?php endif; ?>
                            
                            <div class="book-formats">
                                <?php if ($book['price_pdf'] > 0): ?>
                                    <span class="format-badge">PDF: <?php echo Utils::formatCurrency($book['price_pdf']); ?></span>
                                <?php endif; ?>
                                <?php if ($book['price_physical'] > 0): ?>
                                    <span class="format-badge">Physical: <?php echo Utils::formatCurrency($book['price_physical']); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <p class="book-price">
                                From <?php echo Utils::formatCurrency(min($book['price_pdf'] ?: PHP_INT_MAX, $book['price_physical'] ?: PHP_INT_MAX)); ?>
                            </p>
                            
                            <a href="/book.php?slug=<?php echo urlencode($book['slug']); ?>" class="btn">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div style="text-align: center; margin-top: 3rem;">
                <a href="/books.php" class="btn btn-primary">View All Books</a>
            </div>
        <?php else: ?>
            <p style="text-align: center; color: #666;">No books available at the moment.</p>
        <?php endif; ?>
    </div>
</section>

<?php if (!empty($latestNews)): ?>
<section class="section" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="section-title">Latest News</h2>
        
        <div class="news-grid">
            <?php foreach ($latestNews as $news): ?>
                <div class="news-card">
                    <?php if ($news['featured_image']): ?>
                        <img src="/uploads/news/<?php echo htmlspecialchars($news['featured_image']); ?>" 
                             alt="<?php echo htmlspecialchars($news['title']); ?>" 
                             class="news-image">
                    <?php endif; ?>
                    
                    <div class="news-content">
                        <p class="news-date"><?php echo Utils::formatDate($news['published_date']); ?></p>
                        <h3 class="news-title"><?php echo htmlspecialchars($news['title']); ?></h3>
                        
                        <?php if ($news['excerpt']): ?>
                            <p class="news-excerpt">
                                <?php echo htmlspecialchars(Utils::truncate($news['excerpt'], 150)); ?>
                            </p>
                        <?php endif; ?>
                        
                        <a href="/news.php?slug=<?php echo urlencode($news['slug']); ?>" class="btn">Read More</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align: center; margin-top: 3rem;">
            <a href="/news.php" class="btn btn-primary">View All News</a>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <h2 class="section-title">About the Author</h2>
        
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <p style="font-size: 1.1rem; line-height: 1.8; color: #666; margin-bottom: 2rem;">
                <?php echo nl2br(htmlspecialchars(Utils::truncate($settings['about_text'] ?? 'BYUKUSENGE CLAUDINE is an accomplished author...', 300))); ?>
            </p>
            <a href="/about.php" class="btn btn-primary">Learn More About Me</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../app/views/layouts/footer.php'; ?>
