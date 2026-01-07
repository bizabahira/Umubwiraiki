<?php
session_start();

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/Gallery.php';
require_once __DIR__ . '/../app/models/Settings.php';
require_once __DIR__ . '/../app/helpers/Utils.php';

$settingsModel = new Settings();
$settings = $settingsModel->getAllSettings();

$galleryModel = new Gallery();

$category = isset($_GET['category']) ? trim($_GET['category']) : '';

if ($category) {
    $images = $galleryModel->getByCategory($category);
} else {
    $images = $galleryModel->getAllActive();
}

$pageTitle = 'Gallery';

include __DIR__ . '/../app/views/layouts/header.php';
?>

<section class="hero" style="padding: 60px 0;">
    <div class="container">
        <h1>Gallery</h1>
        <p>Photos from book launches, events, and media appearances</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="margin-bottom: 2rem; text-align: center;">
            <div style="display: inline-flex; gap: 1rem; flex-wrap: wrap; justify-content: center;">
                <a href="/gallery.php" class="btn <?php echo !$category ? 'btn-primary' : ''; ?>">All</a>
                <a href="/gallery.php?category=book_launch" class="btn <?php echo $category === 'book_launch' ? 'btn-primary' : ''; ?>">Book Launches</a>
                <a href="/gallery.php?category=event" class="btn <?php echo $category === 'event' ? 'btn-primary' : ''; ?>">Events</a>
                <a href="/gallery.php?category=media" class="btn <?php echo $category === 'media' ? 'btn-primary' : ''; ?>">Media</a>
                <a href="/gallery.php?category=general" class="btn <?php echo $category === 'general' ? 'btn-primary' : ''; ?>">General</a>
            </div>
        </div>
        
        <?php if (!empty($images)): ?>
            <div class="gallery-grid">
                <?php foreach ($images as $image): ?>
                    <div class="gallery-item" onclick="openLightbox('<?php echo htmlspecialchars($image['image_path']); ?>', '<?php echo htmlspecialchars($image['title']); ?>')">
                        <img src="/uploads/gallery/<?php echo htmlspecialchars($image['image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($image['title']); ?>">
                        <div class="gallery-overlay">
                            <h3><?php echo htmlspecialchars($image['title']); ?></h3>
                            <?php if ($image['description']): ?>
                                <p><?php echo htmlspecialchars($image['description']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="text-align: center; color: #666; font-size: 1.2rem;">
                No images available in this category.
            </p>
        <?php endif; ?>
    </div>
</section>

<div id="lightbox" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.9); z-index: 9999; justify-content: center; align-items: center; padding: 20px;">
    <div style="max-width: 90%; max-height: 90%; position: relative;">
        <button onclick="closeLightbox()" style="position: absolute; top: -40px; right: 0; background: none; border: none; color: white; font-size: 2rem; cursor: pointer;">&times;</button>
        <img id="lightbox-image" src="" alt="" style="max-width: 100%; max-height: 80vh; border-radius: 10px;">
        <p id="lightbox-caption" style="color: white; text-align: center; margin-top: 1rem; font-size: 1.2rem;"></p>
    </div>
</div>

<script>
function openLightbox(imagePath, title) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightbox-image');
    const lightboxCaption = document.getElementById('lightbox-caption');
    
    lightboxImage.src = '/uploads/gallery/' + imagePath;
    lightboxCaption.textContent = title;
    lightbox.style.display = 'flex';
    
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.style.display = 'none';
    document.body.style.overflow = 'auto';
}

document.getElementById('lightbox').addEventListener('click', function(e) {
    if (e.target === this) {
        closeLightbox();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});
</script>

<?php include __DIR__ . '/../app/views/layouts/footer.php'; ?>
