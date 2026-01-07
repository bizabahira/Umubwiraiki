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

$bookModel = new Book();

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;

$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($searchQuery) {
    $books = $bookModel->search($searchQuery, $limit, $offset);
    $totalBooks = $bookModel->countSearch($searchQuery);
    $pageTitle = 'Search Results: ' . htmlspecialchars($searchQuery);
} else {
    $books = $bookModel->getAllPublished($limit, $offset);
    $totalBooks = $bookModel->countPublished();
    $pageTitle = 'Books';
}

$pagination = Utils::paginate($totalBooks, $page, $limit);

include __DIR__ . '/../app/views/layouts/header.php';
?>

<section class="hero" style="padding: 60px 0;">
    <div class="container">
        <h1><?php echo $searchQuery ? 'Search Results' : 'Our Books'; ?></h1>
        <p><?php echo $searchQuery ? 'Results for: "' . htmlspecialchars($searchQuery) . '"' : 'Discover our collection of inspiring stories'; ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="margin-bottom: 2rem;">
            <form method="GET" action="/books.php" class="search-form" style="max-width: 500px; margin: 0 auto;">
                <div class="form-group">
                    <input type="text" 
                           name="q" 
                           placeholder="Search books..." 
                           value="<?php echo htmlspecialchars($searchQuery); ?>"
                           style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;">
                </div>
            </form>
        </div>
        
        <?php if (!empty($books)): ?>
            <div class="books-grid">
                <?php foreach ($books as $book): ?>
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
            
            <?php if ($pagination['total_pages'] > 1): ?>
                <div style="display: flex; justify-content: center; align-items: center; gap: 1rem; margin-top: 3rem;">
                    <?php if ($pagination['has_previous']): ?>
                        <a href="?page=<?php echo $page - 1; ?><?php echo $searchQuery ? '&q=' . urlencode($searchQuery) : ''; ?>" class="btn">Previous</a>
                    <?php endif; ?>
                    
                    <span>Page <?php echo $pagination['current_page']; ?> of <?php echo $pagination['total_pages']; ?></span>
                    
                    <?php if ($pagination['has_next']): ?>
                        <a href="?page=<?php echo $page + 1; ?><?php echo $searchQuery ? '&q=' . urlencode($searchQuery) : ''; ?>" class="btn">Next</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <p style="text-align: center; color: #666; font-size: 1.2rem;">
                <?php echo $searchQuery ? 'No books found matching your search.' : 'No books available at the moment.'; ?>
            </p>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../app/views/layouts/footer.php'; ?>
