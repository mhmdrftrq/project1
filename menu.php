<?php
require_once 'config.php';
require_once 'function.php';

$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$menu_items = getMenuItems($category);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Makanan</title>
    <link rel="stylesheet" href="style/menu.css">
</head>
<body>

    <!-- Banner -->
    <header class="hero-section">
        <div class="hero-content">
            <h2><span class="highlight">FoodRecipe</span></h2>
            <h1>Just a Moment<br> For a Bite of Perfection.</h1>
            <p>"Enjoy mouthwatering recipes crafted by top chefs, bringing delicious flavors straight to your kitchen with ease!" 🍽️🔥</p>
            <div class="menu-button">
                <a href="#filter" class="btn">Discover Menu</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1512058564366-18510be2db19?w=500&h=500&fit=crop" alt="Fried Rice">
        </div>
    </header>

    <!-- Filter Buttons -->
    <div id="filter" class="filter-container">
        <a href="menu.php?category=all" class="<?= $category == 'all' ? 'active' : '' ?>">All</a>
        <a href="menu.php?category=appetizer" class="<?= $category == 'appetizer' ? 'active' : '' ?>">
            <img src="https://png.pngtree.com/png-vector/20230412/ourmid/pngtree-appetizer-line-icon-vector-png-image_6702855.png" alt=""> 
            Appetizer
        </a>
        <a href="menu.php?category=main" class="<?= $category == 'main' ? 'active' : '' ?>">
            <img src="https://static.thenounproject.com/png/3735485-200.png" alt=""> 
            Main
        </a>
        <a href="menu.php?category=dessert" class="<?= $category == 'dessert' ? 'active' : '' ?>">
            <img src="https://cdn-icons-png.flaticon.com/512/3050/3050158.png" alt=""> 
            Dessert
        </a>
    </div>

    <!-- Menu Grid -->
    <section class="grid-container">
        <?php if (empty($menu_items)): ?>
            <div class="no-items">No recipes found for this category.</div>
        <?php else: ?>
            <?php foreach ($menu_items as $item): ?>
                <div class="menu-item">
                    <div class="badge">👁 <?= htmlspecialchars($item['views']) ?></div>
                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                    <div class="menu-info">
                        <span class="category"><?= htmlspecialchars($item['category']) ?></span>
                        <h3><?= htmlspecialchars($item['name']) ?></h3>
                        <p><?= htmlspecialchars($item['description']) ?></p>
                        <div class="recipe-info">
                            <span>🍽️ <?= htmlspecialchars($item['servings']) ?></span>
                            <span>⏱️ <?= htmlspecialchars($item['prep_time']) ?> min</span>
                        </div>
                        <a href="detail.php?id=<?= $item['id_recipe'] ?>" class="view-recipe">View Recipe</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

</body>
</html>