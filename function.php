<?php
require_once 'config.php';

function getMenuItems($category = 'all') {
    global $conn;
    
    $sql = "SELECT r.id_recipe, r.name, r.description, r.image, r.prep_time, r.servings, r.views, 
                   c.category_name as category 
            FROM recipe r 
            JOIN category c ON r.id_category = c.id_category";
    
    if ($category && $category != 'all') {
        $sql .= " WHERE c.category_name = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $category);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    } else {
        $result = mysqli_query($conn, $sql);
    }
    
    $menu_items = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $menu_items[] = $row;
    }
    
    return $menu_items;
}

function getRecipeById($id) {
    global $conn;
    
    $sql = "SELECT r.*, c.category_name, rd.ingredients, rd.steps, rd.notes 
            FROM recipe r 
            JOIN category c ON r.id_category = c.id_category 
            JOIN recipe_detail rd ON r.id_recipe = rd.id_recipe 
            WHERE r.id_recipe = ?";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return false;
}

function getCategories() {
    global $conn;
    
    $sql = "SELECT category_name FROM category ORDER BY category_name";
    $result = mysqli_query($conn, $sql);
    
    $categories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row['category_name'];
    }
    
    return $categories;
}

function getCommentsByRecipe($recipe_id) {
    global $conn;
    
    $sql = "SELECT c.*, u.username 
            FROM comment c 
            JOIN user u ON c.id_user = u.id_user 
            WHERE c.id_recipe = ? 
            ORDER BY c.created_at DESC";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $recipe_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $comments = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $comments[] = $row;
    }
    
    return $comments;
}
?>