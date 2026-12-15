<?php
define('SITE_ROOT_PREFIX', '../');   // this page is one folder deeper
require_once __DIR__ . '/../includes/layout.php';
?>
<?php pageHead('Women'); siteHeader(); ?>

    <main class="category-page">
    <h1>Women's Sneakers</h1>
    <p class="category-intro">Find your next pair. Choose your style.</p>

    <div class="subcategory-grid">
        <a class="subcategory-card" href ="../category.php?category=women&amp;subcategory=running">
            <img src="../Images/RunningWomen.jpg" alt="Running Sneakers Women" width="250">
            <h2>Running</h2>
            <p>Comfort for every kilometre.</p>
            <span class="subcategory-action">View Sneakers</span>
        </a>

        <a class="subcategory-card" href="../category.php?category=women&amp;subcategory=casual">
                <img src="../Images/CasualWomen.jpg" alt="Casual Sneakers Women" width="250">
                <h2>Casual</h2>
                <p>Everyday style for every occasion.</p>
                <span class="subcategory-action">View Sneakers</span>
        </a>

    </div>
    </main>

<?php siteFooter(); ?>