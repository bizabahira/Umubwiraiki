<?php
session_start();

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/News.php';
require_once __DIR__ . '/../app/models/Settings.php';
require_once __DIR__ . '/../app/helpers/Utils.php';

$settingsModel = new Settings();
$settings = $settingsModel->getAllSettings();

$newsModel = new News();

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;

if (isset($_GET['slug'])) {
    $slug = trim($_GET['slug']);
    $newsItem = $newsModel->getBySlug($slug);
    
    if (!$newsItem) {
        Utils::setFlashMessage('error', 'News article not found');
        header('Location: /news.php');
        exit;
    }
    
    $pageTitle = htmlspecialchars($newsItem['title']) . ' - News';
    
    include __DIR__ . '/../app/views/layouts/header.php';
    ?>
    
    <section class="section">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto;">
                <a href="/news.php" style="display: inline-block; margin-bottom: 2rem; color: #3498db; text-decoration: none;">
                    ← Back to News
                </a>
                
                <?php if ($newsItem['featured_image']): ?>
                    <img src="/uploads/news/<?php echo htmlspecialchars($newsItem['featured_image']); ?>" 
                         alt="<?php echo htmlspecialchars($newsItem['title']); ?>" 
                         style="width: 100%; border-radius: 10px; margin-bottom: 2rem; box-shadow: 0 5px 20px rgba(0,0,0,0.2);">
                <?php endif; ?>
                
                <p style="color: #666; margin-bottom: 0.5rem;">
                    <?php echo Utils::formatDate($newsItem['published_date']); ?>
                    <?php if ($newsItem['category']): ?>
                        <span style="margin-left: 1rem; padding: 5px 10px; background: #f8f9fa; border-radius: 5px; font-size: 0.9rem;">
                            <?php echo ucfirst(str_replace('_', ' ', $newsItem['category'])); ?>
                        </span>
                    <?php endif; ?>
                </p>
                
                <h1 style="font-family: Georgia, serif; font-size: 2.5rem; margin-bottom: 2rem; color: #2c3e50;">
                    <?php echo htmlspecialchars($newsItem['title']); ?>
                </h1>
                
                <div style="font-size: 1.1rem; line-height: 1.8; color: #666;">
                    <?php echo nl2br(htmlspecialchars($newsItem['content'])); ?>
                </div>
                
                <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid #ddd;">
                    <h3 style="margin-bottom: 1rem; color: #2c3e50;">Share this article</h3>
                    <div style="display: flex; gap: 1rem;">
                        <a href="https://facebook.com/sharer/sharer.php?u=<?php echo urlencode(APP_URL . '/news.php?slug=' . $newsItem['slug']); ?>" 
                           target="_blank" 
                           class="btn" 
                           style="background: #3b5998;">
                            Share on Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(APP_URL . '/news.php?slug=' . $newsItem['slug']); ?>&text=<?php echo urlencode($newsItem['title']); ?>" 
                           target="_blank" 
                           class="btn" 
                           style="background: #1da1f2;">
                            Share on Twitter
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <?php
    include __DIR__ . '/../app/views/layouts/footer.php';
    exit;
}

$newsList = $newsModel->getAllPublished($limit, $offset);
$totalNews = $newsModel->countPublished();
$pagination = Utils::paginate($totalNews, $page, $limit);

$pageTitle = 'News & Updates';

include __DIR__ . '/../app/views/layouts/header.php';
?>

<section class="hero" style="padding: 60px 0;">
    <div class="container">
        <h1>News & Updates</h1>
        <p>Stay informed about latest releases, events, and announcements</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (!empty($newsList)): ?>
            <div class="news-grid">
                <?php foreach ($newsList as $news): ?>
                    <div class="news-card">
                        <?php if ($news['featured_image']): ?>
                            <img src="/uploads/news/<?php echo htmlspecialchars($news['featured_image']); ?>" 
                                 alt="<?php echo htmlspecialchars($news['title']); ?>" 
                                 class="news-image">
                        <?php else: ?>
                            <div class="news-image" style="background: #ddd; display: flex; align-items: center; justify-content: center;">
                                <span>No Image</span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="news-content">
                            <p class="news-date">
                                <?php echo Utils::formatDate($news['published_date']); ?>
                                <?php if ($news['category']): ?>
                                    <span style="margin-left: 1rem; padding: 3px 8px; background: #f8f9fa; border-radius: 5px; font-size: 0.85rem;">
                                        <?php echo ucfirst(str_replace('_', ' ', $news['category'])); ?>
                                    </span>
                                <?php endif; ?>
                            </p>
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
            
            <?php if ($pagination['total_pages'] > 1): ?>
                <div style="display: flex; justify-content: center; align-items: center; gap: 1rem; margin-top: 3rem;">
                    <?php if ($pagination['has_previous']): ?>
                        <a href="?page=<?php echo $page - 1; ?>" class="btn">Previous</a>
                    <?php endif; ?>
                    
                    <span>Page <?php echo $pagination['current_page']; ?> of <?php echo $pagination['total_pages']; ?></span>
                    
                    <?php if ($pagination['has_next']): ?>
                        <a href="?page=<?php echo $page + 1; ?>" class="btn">Next</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <p style="text-align: center; color: #666; font-size: 1.2rem;">
                No news articles available at the moment.
            </p>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../app/views/layouts/footer.php'; ?>
