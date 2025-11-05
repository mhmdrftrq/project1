<?php
require_once 'config.php';
require_once 'function.php';

if (!isset($_GET['id'])) {
    header('Location: menu.php');
    exit();
}

$id = intval($_GET['id']);
$recipe = getRecipeById($id);

if (!$recipe) {
    header('Location: menu.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($recipe['name']) ?> - FoodRecipe</title>
    <link rel="stylesheet" href="style/menu.css">
</head>
<body>
    <div class="container">
        <a href="menu.php" class="back-btn">← Back to Menu</a>
        
        <div class="header">
            <h1><?= htmlspecialchars($recipe['name']) ?></h1>
            <p><?= htmlspecialchars($recipe['description']) ?></p>
        </div>

        <img src="<?= htmlspecialchars($recipe['image']) ?>" alt="<?= htmlspecialchars($recipe['name']) ?>" class="recipe-image">

        <div class="content">
            <div class="recipe-info">
                <div class="info-item">
                    <div class="info-label">Prep Time</div>
                    <div class="info-value"><?= htmlspecialchars($recipe['prep_time']) ?> min</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Cook Time</div>
                    <div class="info-value"><?= htmlspecialchars($recipe['cook_time']) ?> min</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Servings</div>
                    <div class="info-value"><?= htmlspecialchars($recipe['servings']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Difficulty</div>
                    <div class="info-value"><?= htmlspecialchars($recipe['difficulty']) ?></div>
                </div>
            </div>

            <div class="section">
                <h2 class="section-title">Ingredients</h2>
                <ul class="ingredients-list">
                    <?php 
                    $ingredients = explode("\n", $recipe['ingredients']);
                    foreach ($ingredients as $ingredient): 
                        if (!empty(trim($ingredient))):
                    ?>
                        <li><?= htmlspecialchars(trim($ingredient)) ?></li>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </ul>
            </div>

            <div class="section">
                <h2 class="section-title">Preparation Steps</h2>
                <ol class="steps-list">
                    <?php 
                    $steps = explode("\n", $recipe['steps']);
                    foreach ($steps as $step): 
                        if (!empty(trim($step))):
                    ?>
                        <li><?= htmlspecialchars(trim($step)) ?></li>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </ol>
            </div>

            <?php if (!empty($recipe['notes'])): ?>
            <div class="section">
                <div class="notes-section">
                    <h3>Chef's Notes & Tips</h3>
                    <ul class="notes-list">
                        <?php 
                        $notes = explode("\n", $recipe['notes']);
                        foreach ($notes as $note): 
                            if (!empty(trim($note))):
                        ?>
                            <li><?= htmlspecialchars(trim($note)) ?></li>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </ul>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  >