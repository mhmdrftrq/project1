<?php
session_start();
include "../config.php";

if (!isset($_SESSION['user_id'])) {
    die("Akses ditolak! Anda belum login.");
}

if ($_SESSION['role'] !== 'admin') {
    die("Akses ditolak! Halaman ini khusus untuk admin.");
}

// Handle success messages from other pages
if (isset($_GET['success'])) {
    echo "<script>alert('".$_GET['success']."');</script>";
}

// Get data for editing
$editRecipe = null;
$editRecipeDetail = null;
if (isset($_GET['edit_recipe'])) {
    $id = mysqli_real_escape_string($conn, $_GET['edit_recipe']);
    $query = "SELECT * FROM recipe WHERE id_recipe = '$id'";
    $result = mysqli_query($conn, $query);
    $editRecipe = mysqli_fetch_assoc($result);
}

if (isset($_GET['edit_recipe_detail'])) {
    $id = mysqli_real_escape_string($conn, $_GET['edit_recipe_detail']);
    $query = "SELECT * FROM recipe_detail WHERE id_detail = '$id'";
    $result = mysqli_query($conn, $query);
    $editRecipeDetail = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Recipe Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../style/dashboard.css">
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <div class="sidebar-brand">
                    <i class="bi bi-egg-fried"></i> Food Recipe Admin
                </div>

                <ul class="sidebar-menu">
                    <li><a href="#" onclick="switchTab(event, 'users')"><i class="bi bi-people"></i> Users</a></li>
                    <li><a href="#" onclick="switchTab(event, 'recipes')"><i class="bi bi-book"></i> Recipes</a></li>
                    <li><a href="#" onclick="switchTab(event, 'recipe-detail')"><i class="bi bi-file-text"></i> Recipe Detail</a></li>
                    <li><a href="#" onclick="switchTab(event, 'comments')"><i class="bi bi-chat-dots"></i> Comments</a></li>
                    <li><a href="#" onclick="switchTab(event, 'favorites')"><i class="bi bi-heart"></i> Favorites</a></li>
                </ul>

                <div class="btn btn-danger" style="padding: 20px; margin-top: 280px; text-decoration: none;">
                    <a class="text-white" href="../authentication/logout.php" style="text-decoration: none;">Logout</a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <div class="header-bg">
                    <nav class="breadcrumb-custom">
                        <a href="#">Pages</a> / <span class="active">Dashboard</span>
                    </nav>
                    <h2>Dashboard Management</h2>
                </div>

                <!-- Tabs Content -->
                <div class="tab-content scrollable-content" id="dashboardTabsContent">
                    
                    <!-- Recipes Table -->
                    <div class="tab-pane fade show active" id="recipes" role="tabpanel">
                        <div class="table-card">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0">Recipes Management</h5>
                                <button class="btn-add btn btn-primary mr-5" data-bs-toggle="modal" data-bs-target="#recipeModal">
                                    <i class="bi bi-plus-circle"></i> Add Recipe
                                </button>
                            </div>

                            <!-- Recipe Modal (Add & Edit) -->
                            <div class="modal fade" id="recipeModal" tabindex="-1" aria-labelledby="recipeModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content p-3">
                                        <div class="header">
                                            <div class="header-content">
                                                <div>
                                                    <h1><?php echo $editRecipe ? 'Edit' : 'Add'; ?> Food Recipe</h1>
                                                </div>
                                            </div>
                                            <button type="button" class="close-btn" data-bs-dismiss="modal">×</button>
                                        </div>
                                        <form class="form-content" method="POST" action="../root/recipe_<?php echo $editRecipe ? 'edit' : 'add'; ?>.php" enctype="multipart/form-data">
                                            <?php if($editRecipe): ?>
                                                <input type="hidden" name="id_recipe" value="<?php echo $editRecipe['id_recipe']; ?>">
                                            <?php endif; ?>
                                            <div class="mb-4">
                                                <label class="form-label">Food Image</label>
                                                <input type="file" name="image" class="form-control" accept="image/*" <?php echo !$editRecipe ? 'required' : ''; ?>>
                                                <?php if($editRecipe && $editRecipe['image']): ?>
                                                    <small class="text-muted">Current: <?php echo basename($editRecipe['image']); ?></small>
                                                <?php endif; ?>
                                            </div>
                                            <div class="form-group">
                                                <label>Title<span class="required">*</span></label>
                                                <input type="text" name="title" placeholder="Masukkan judul resep..." 
                                                       value="<?php echo $editRecipe ? $editRecipe['title'] : ''; ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Description<span class="required">*</span></label>
                                                <textarea name="description" placeholder="Tulis deskripsi resep di sini..." required><?php echo $editRecipe ? $editRecipe['description'] : ''; ?></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Category<span class="required">*</span></label>
                                                <select name="id_category" class="form-select" required>
                                                    <option value="" disabled selected>Select category</option>
                                                    <?php
                                                    $catQuery = "SELECT * FROM category";
                                                    $catResult = mysqli_query($conn, $catQuery);
                                                    while ($cat = mysqli_fetch_assoc($catResult)) {
                                                        $selected = ($editRecipe && $editRecipe['id_category'] == $cat['id_category']) ? 'selected' : '';
                                                        echo "<option value='{$cat['id_category']}' $selected>{$cat['category_name']}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="footer">
                                                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Batal</button>
                                                <button name="btn-submit" class="btn btn-submit"><?php echo $editRecipe ? 'Update' : 'Simpan'; ?></button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Category</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT r.*, c.category_name FROM recipe r 
                                            LEFT JOIN category c ON r.id_category = c.id_category
                                            ORDER BY r.created_at DESC";
                                    $result = mysqli_query($conn, $query);

                                    while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <tr>
                                        <td>
                                            <img src="<?php echo $row['image']; ?>" 
                                                 alt="<?php echo $row['title']; ?>"
                                                 style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                                        </td>
                                        <td><strong><?php echo $row['title']; ?></strong></td>
                                        <td><?php echo substr($row['description'], 0, 100) . '...'; ?></td>
                                        <td><?php echo $row['category_name']; ?></td>
                                        <td><?php echo date("d/m/Y", strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <a href="?edit_recipe=<?php echo $row['id_recipe']; ?>" class="btn-icon btn-edit-icon" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="../root/recipe_delete.php?id=<?php echo $row['id_recipe']; ?>" class="btn-icon btn-delete-icon" 
                                               onclick="return confirm('Yakin ingin hapus resep ini?')" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Recipe Detail Table -->
                    <!-- Recipe Detail Table -->
        <div class="tab-pane fade" id="recipe-detail" role="tabpanel">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">Recipe Details Management</h5>
                <button class="btn-add btn btn-primary mr-5" data-bs-toggle="modal" data-bs-target="#recipeDetailModal">
                    <i class="bi bi-plus-circle"></i> Add Recipe Detail
                </button>
            </div>

        <!-- Recipe Detail Modal (Add & Edit) -->
            <div class="modal fade" id="recipeDetailModal" tabindex="-1" aria-labelledby="recipeDetailModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content p-3">
                        <div class="header">
                            <div class="header-content">
                                <div>
                                    <h1><?php echo $editRecipeDetail ? 'Edit' : 'create'; ?> Recipe Detail</h1>
                                </div>
                            </div>
                            <button type="button" class="close-btn" data-bs-dismiss="modal">×</button>
                        </div>
                        <form class="form-content" method="POST" action="../root/recipe_detail_<?php echo $editRecipeDetail ? 'edit' : 'create'; ?>.php" id="recipeDetailForm">
                            <?php if($editRecipeDetail): ?>
                                <input type="hidden" name="id_detail" value="<?php echo $editRecipeDetail['id_detail']; ?>">
                            <?php endif; ?>
                            <div class="form-group">
                                <label>Recipe<span class="required">*</span></label>
                                <select name="recipe_id" class="form-select" required id="recipeSelect">
                                    <option value="" disabled selected>Select recipe</option>
                                    <?php
                                    $recipeQuery = "SELECT * FROM recipe";
                                    $recipeResult = mysqli_query($conn, $recipeQuery);
                                    while ($recipe = mysqli_fetch_assoc($recipeResult)) {
                                        $selected = ($editRecipeDetail && $editRecipeDetail['recipe_id'] == $recipe['id_recipe']) ? 'selected' : '';
                                        echo "<option value='{$recipe['id_recipe']}' $selected>{$recipe['title']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group items-section">
                                <label>Ingredients<span class="required">*</span></label>
                                <div class="add-item-container">
                                    <input type="text" id="newIngredientInput" class="add-item-input" placeholder="Tambah bahan baru...">
                                    <button type="button" class="add-btn" onclick="addIngredient()">+</button>
                                </div>
                                <p class="helper-text">Tekan Enter atau klik tombol + untuk menambah bahan</p>
                                <div class="items-list" id="ingredientsList"></div>
                                <input type="hidden" name="ingredients" id="ingredientsData">
                            </div>

                            <div class="form-group items-section">
                                <label>Steps<span class="required">*</span></label>
                                <div class="add-item-container">
                                    <input type="text" id="newStepInput" class="add-item-input" placeholder="Tambah langkah baru...">
                                    <button type="button" class="add-btn" onclick="addStep()">+</button>
                                </div>
                                <p class="helper-text">Tekan Enter atau klik tombol + untuk menambah langkah</p>
                                <div class="items-list" id="stepsList"></div>
                                <input type="hidden" name="steps" id="stepsData">
                            </div>

                            <div class="form-group">
                                <label>Notes</label>
                                <textarea name="notes" placeholder="Masukkan catatan..."><?php echo $editRecipeDetail ? $editRecipeDetail['notes'] : ''; ?></textarea>
                            </div>
                            <div class="footer">
                                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-submit"><?php echo $editRecipeDetail ? 'Update' : 'Simpan'; ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Recipe</th>
                        <th>Ingredients</th>
                        <th>Steps</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $detailQuery = "SELECT rd.*, r.title, r.image 
                                FROM recipe_detail rd 
                                LEFT JOIN recipe r ON rd.recipe_id = r.id_recipe";
                    $detailResult = mysqli_query($conn, $detailQuery);
                    while ($detail = mysqli_fetch_assoc($detailResult)) {
                        // Parse ingredients and steps as arrays
                        $ingredients = json_decode($detail['ingredients'], true) ?: [];
                        $steps = json_decode($detail['steps'], true) ?: [];
                    ?>
                    <tr>
                        <td>
                            <?php if($detail['image']): ?>
                                <img src="<?php echo $detail['image']; ?>" 
                                    alt="<?php echo $detail['title']; ?>"
                                    style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                            <?php else: ?>
                                <div style="width: 80px; height: 80px; background: #f8f9fa; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-image" style="font-size: 24px; color: #6c757d;"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo $detail['title']; ?></strong></td>
                        <td>
                            <span class="badge bg-primary"><?php echo count($ingredients); ?> items</span>
                            <div class="mt-1">
                                <?php 
                                foreach(array_slice($ingredients, 0, 3) as $ingredient) {
                                    echo "<small>• " . htmlspecialchars($ingredient) . "</small><br>";
                                }
                                if (count($ingredients) > 3) {
                                    echo "<small>• ...</small>";
                                }
                                ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary"><?php echo count($steps); ?> items</span>
                            <div class="mt-1">
                                <?php 
                                foreach(array_slice($steps, 0, 3) as $step) {
                                    echo "<small>• " . htmlspecialchars($step) . "</small><br>";
                                }
                                if (count($steps) > 3) {
                                    echo "<small>• ...</small>";
                                }
                                ?>
                            </div>
                        </td>
                        <td><?php echo substr($detail['notes'], 0, 50) . (strlen($detail['notes']) > 50 ? '...' : ''); ?></td>
                        <td>
                            <a href="?edit_recipe_detail=<?php echo $detail['id_detail']; ?>" class="btn-icon btn-edit-icon" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="../root/recipe_detail_delete.php?id=<?php echo $detail['id_detail']; ?>" class="btn-icon btn-delete-icon" 
                            onclick="return confirm('Yakin ingin hapus detail resep ini?')" title="Delete">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

                    <!-- Users Table -->
                    <div class="tab-pane fade" id="users" role="tabpanel">
                        <div class="table-card">
                            <h5>Users Management</h5>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>User Info</th>
                                        <th>Role</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $userQuery = "SELECT * FROM user ORDER BY created_at DESC";
                                    $userResult = mysqli_query($conn, $userQuery);
                                    while ($user = mysqli_fetch_assoc($userResult)) {
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="user-info">
                                                <div class="user-avatar">
                                                    <i class="bi bi-person-fill"></i>
                                                </div>
                                                <div class="user-details">
                                                    <h6><?php echo $user['username']; ?></h6>
                                                    <p><?php echo $user['email']; ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo $user['role']; ?></td>
                                        <td><?php echo date("d/m/Y", strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <a href="../root/user_delete.php?id=<?php echo $user['id_user']; ?>" class="btn-delete" 
                                               onclick="return confirm('Yakin ingin hapus user ini?')">Delete</a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Comments Table -->
                    <div class="tab-pane fade" id="comments" role="tabpanel">
                        <div class="table-card">
                            <h5>Comments Management</h5>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Recipe</th>
                                        <th>Content</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $commentQuery = "SELECT c.*, u.username, r.title 
                                                   FROM comment c 
                                                   LEFT JOIN user u ON c.id_user = u.id_user 
                                                   LEFT JOIN recipe r ON c.id_recipe = r.id_recipe 
                                                   ORDER BY c.created_at DESC";
                                    $commentResult = mysqli_query($conn, $commentQuery);
                                    while ($comment = mysqli_fetch_assoc($commentResult)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $comment['username']; ?></td>
                                        <td><?php echo $comment['title']; ?></td>
                                        <td><?php echo substr($comment['content'], 0, 100) . '...'; ?></td>
                                        <td><?php echo date("d/m/Y", strtotime($comment['created_at'])); ?></td>
                                        <td>
                                            <a href="../root/comment_delete.php?id=<?php echo $comment['id_comment']; ?>" class="btn-delete" 
                                               onclick="return confirm('Yakin ingin hapus komentar ini?')">Delete</a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Favorites Table -->
                    <div class="tab-pane fade" id="favorites" role="tabpanel">
                        <div class="table-card">
                            <h5>Favorites Management</h5>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Recipe</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $favoriteQuery = "SELECT f.*, u.username, r.title 
                                                    FROM favorite f 
                                                    LEFT JOIN user u ON f.id_user = u.id_user 
                                                    LEFT JOIN recipe r ON f.id_recipe = r.id_recipe";
                                    $favoriteResult = mysqli_query($conn, $favoriteQuery);
                                    while ($favorite = mysqli_fetch_assoc($favoriteResult)) {
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="user-info">
                                                <div class="user-avatar">
                                                    <i class="bi bi-person-fill"></i>
                                                </div>
                                                <div class="user-details">
                                                    <h6><?php echo $favorite['username']; ?></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo $favorite['title']; ?></td>
                                        <td>
                                            <a href="../root/favorite_delete.php?id=<?php echo $favorite['id_favorite']; ?>" class="btn-delete" 
                                               onclick="return confirm('Yakin ingin hapus favorite ini?')">Delete</a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Arrays untuk menyimpan ingredients dan steps
        let ingredientsList = <?php echo $editRecipeDetail ? $editRecipeDetail['ingredients'] : '[]'; ?>;
        let stepsList = <?php echo $editRecipeDetail ? $editRecipeDetail['steps'] : '[]'; ?>;

        // Tab Switching Function
        function switchTab(event, tabName) {
            event.preventDefault();
            
            document.querySelectorAll('.sidebar-menu a').forEach(link => {
                link.classList.remove('active');
            });
            
            event.currentTarget.classList.add('active');
            
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.remove('show', 'active');
            });
            
            const targetTab = document.getElementById(tabName);
            if (targetTab) {
                targetTab.classList.add('show', 'active');
            }
            
            localStorage.setItem('lastTab', tabName);
        }

        // Load Last Active Tab
        window.addEventListener('load', function () {
            const lastTab = localStorage.getItem('lastTab');
            if (lastTab && document.getElementById(lastTab)) {
                document.querySelectorAll('.tab-pane').forEach(pane => {
                    pane.classList.remove('show', 'active');
                });
                document.getElementById(lastTab).classList.add('show', 'active');
                
                document.querySelectorAll('.sidebar-menu a').forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('onclick') && link.getAttribute('onclick').includes(lastTab)) {
                        link.classList.add('active');
                    }
                });
            }

            // Load existing data for edit
            renderIngredients();
            renderSteps();
            updateIngredientsData();
            updateStepsData();

            // Auto show modal if editing
            <?php if($editRecipe): ?>
                var recipeModal = new bootstrap.Modal(document.getElementById('recipeModal'));
                recipeModal.show();
            <?php endif; ?>

            <?php if($editRecipeDetail): ?>
                var recipeDetailModal = new bootstrap.Modal(document.getElementById('recipeDetailModal'));
                recipeDetailModal.show();
            <?php endif; ?>
        });

        // Functions untuk menambah ingredients
        function addIngredient() {
            const input = document.getElementById('newIngredientInput');
            const value = input.value.trim();
            
            if (value !== '') {
                ingredientsList.push(value);
                renderIngredients();
                input.value = '';
                updateIngredientsData();
            }
        }

        function removeIngredient(index) {
            ingredientsList.splice(index, 1);
            renderIngredients();
            updateIngredientsData();
        }

        function renderIngredients() {
            const container = document.getElementById('ingredientsList');
            container.innerHTML = ingredientsList.map((item, index) => `
                <div class="item">
                    ${item} <button type="button" onclick="removeIngredient(${index})">✕</button>
                </div>
            `).join('');
        }

        function updateIngredientsData() {
            document.getElementById('ingredientsData').value = JSON.stringify(ingredientsList);
        }

        // Functions untuk menambah steps
        function addStep() {
            const input = document.getElementById('newStepInput');
            const value = input.value.trim();
            
            if (value !== '') {
                stepsList.push(value);
                renderSteps();
                input.value = '';
                updateStepsData();
            }
        }

        function removeStep(index) {
            stepsList.splice(index, 1);
            renderSteps();
            updateStepsData();
        }

        function renderSteps() {
            const container = document.getElementById('stepsList');
            container.innerHTML = stepsList.map((item, index) => `
                <div class="item">
                    ${item} <button type="button" onclick="removeStep(${index})">✕</button>
                </div>
            `).join('');
        }

        function updateStepsData() {
            document.getElementById('stepsData').value = JSON.stringify(stepsList);
        }

        // Event listeners untuk Enter key
        document.getElementById('newIngredientInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addIngredient();
            }
        });

        document.getElementById('newStepInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addStep();
            }
        });

        // Reset form ketika modal ditutup
        document.getElementById('recipeDetailModal').addEventListener('hidden.bs.modal', function () {
            // Only reset if not in edit mode
            <?php if(!$editRecipeDetail): ?>
                ingredientsList = [];
                stepsList = [];
                renderIngredients();
                renderSteps();
                updateIngredientsData();
                updateStepsData();
                document.getElementById('recipeDetailForm').reset();
            <?php endif; ?>
        });

        document.getElementById('recipeModal').addEventListener('hidden.bs.modal', function () {
            // Redirect to clear edit parameters
            <?php if($editRecipe || $editRecipeDetail): ?>
                window.location.href = 'dashboard.php';
            <?php endif; ?>
        });
    </script>
</body>
</html>