<a href="#main-content" class="skip-link">Skip to main content</a>
<header class="main-header">
    <div class="container header-grid">
        <a href="index.php" class="logo">
            <span class="plus-icon" aria-hidden="true">✚</span> EMERGENCY<span class="hub-text">HUB</span>
        </a>

        <?php
        $current_page = basename($_SERVER['PHP_SELF']);
        if ($current_page == 'index.php'):
        ?>
        <form action="index.php" method="GET" class="header-search" role="search" aria-label="Site search">
            <label for="search-input" class="visually-hidden">Search contacts or first aid</label>
            <input type="text" id="search-input" name="query" placeholder="Search contacts or first aid..." aria-label="Search query">
            <button type="submit" aria-label="Submit search">🔍</button>
        </form>
        <?php endif; ?>

        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="training.php">Training</a>
            <a href="donate.php" class="donate-btn">❤️ Donate</a>
        </nav>
    </div>
</header>