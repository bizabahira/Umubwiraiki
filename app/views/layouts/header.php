<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $settings['site_tagline'] ?? 'Author Portfolio & Bookstore'; ?>">
    <meta name="author" content="BYUKUSENGE CLAUDINE">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'BYUKUSENGE CLAUDINE'; ?></title>
    
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1><a href="/">BYUKUSENGE CLAUDINE</a></h1>
                </div>
                
                <nav>
                    <button class="mobile-menu-toggle" aria-label="Toggle menu">☰</button>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="/about.php">About</a></li>
                        <li><a href="/books.php">Books</a></li>
                        <li><a href="/news.php">News</a></li>
                        <li><a href="/gallery.php">Gallery</a></li>
                        <li><a href="/contact.php">Contact</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    
    <?php
    $flashMessages = Utils::getFlashMessages();
    if (!empty($flashMessages)):
        foreach ($flashMessages as $flash):
    ?>
        <div class="alert alert-<?php echo $flash['type'] === 'success' ? 'success' : 'error'; ?>">
            <div class="container">
                <?php echo htmlspecialchars($flash['message']); ?>
            </div>
        </div>
    <?php
        endforeach;
    endif;
    ?>
