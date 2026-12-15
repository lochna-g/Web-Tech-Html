<?php
define('SITE_ROOT_PREFIX', '../');   // this page is one folder deeper
require_once __DIR__ . '/../includes/layout.php';
?>
<?php pageHead('Men'); siteHeader(); ?>

    <main class="category-page">
    <h1>Men's Sneakers</h1>
    <p class="category-intro">Find your next pair. Choose your style.</p>

    <div class="subcategory-grid">
        <a class="subcategory-card" href="../category.php?category=men&amp;subcategory=running">
            <img src="../Images/RunningMen.jpg" alt="Running Sneakers" width="250">
            <h2>Running</h2>
            <p>Comfort for every kilometre.</p>
            <span class="subcategory-action">View Sneakers</span>
        </a>

        <a class="subcategory-card" href="../category.php?category=men&amp;subcategory=casual">
            <img src="../Images/Casual Men.jpg" alt="Casual Sneakers" width="250">
            <h2>Casual</h2>
            <p>Everyday style for every occasion.</p>
            <span class="subcategory-action">View Sneakers</span>
        </a>
    </div>
    </main>

<?php siteFooter(); ?>