<?php
session_start();
include "../config.php";

// Redirect ke login jika belum login
if (!isset($_SESSION['user_id'])) {
    header("Location: detail_guest.php");
    exit;
}

$recipe_id = 1; // Ganti dengan ID recipe yang ada di database Anda

// Get comments for this recipe
$comments_query = "SELECT c.*, u.username FROM comment c 
                   LEFT JOIN user u ON c.id_user = u.id_user 
                   WHERE c.id_recipe = $recipe_id 
                   ORDER BY c.created_at DESC";
$comments_result = mysqli_query($conn, $comments_query);

// Handle comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    $user_id = $_SESSION['user_id'];
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    
    $insert_comment = "INSERT INTO comment (id_user, id_recipe, content, created_at) 
                       VALUES ('$user_id', '$recipe_id', '$content', NOW())";
    
    if (mysqli_query($conn, $insert_comment)) {
        header("Location: detail_menu.php#comments-section");
        exit;
    }
}

// Handle comment deletion
if (isset($_GET['delete_comment'])) {
    $comment_id = intval($_GET['delete_comment']);
    $user_id = $_SESSION['user_id'];
    
    // Check if user owns the comment or is admin
    $check_comment = "SELECT * FROM comment WHERE id_comment = $comment_id AND id_user = $user_id";
    $check_result = mysqli_query($conn, $check_comment);
    
    if (mysqli_num_rows($check_result) > 0 || (isset($_SESSION['role']) && $_SESSION['role'] === 'admin')) {
        $delete_comment = "DELETE FROM comment WHERE id_comment = $comment_id";
        mysqli_query($conn, $delete_comment);
        header("Location: detail_menu.php#comments-section");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Resep - User</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style/detail.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600;700&family=Montserrat:wght@300;400;500;600&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="container">
        <!-- Header Section -->
        <div class="recipe-header">
            <button class="favorite-btn" onclick="toggleFavorite(this)">
                <i class="far fa-heart"></i>
            </button>
            <h1 class="recipe-title">Coq au Vin</h1>
            <p class="recipe-description">
                Hidangan klasik Prancis yang elegan ini menggabungkan ayam yang dimasak perlahan dalam wine merah
                berkualitas,
                dengan aroma herbs yang harum dan jamur yang lembut. Sempurna untuk makan malam spesial bersama keluarga
                tercinta.
            </p>
        </div>

        <!-- Image Section -->
        <div class="recipe-image-container">
            <img src="https://images.unsplash.com/photo-1598103442097-8b74394b95c6?w=1200&h=500&fit=crop"
                alt="Coq au Vin" class="recipe-image">
        </div>

        <!-- Ingredients Section -->
        <div class="content-section">
            <h2 class="section-title">Bahan-Bahan</h2>
            <ul class="ingredients-list">
                <li>1 ekor ayam kampung (potong 8 bagian)</li>
                <li>200 ml red wine berkualitas baik</li>
                <li>150 gram bacon, potong dadu</li>
                <li>200 gram jamur button, iris</li>
                <li>2 buah wortel, potong bulat</li>
                <li>1 buah bawang bombay besar, cincang</li>
                <li>4 siung bawang putih, cincang halus</li>
                <li>2 sdm tepung terigu</li>
                <li>300 ml kaldu ayam</li>
                <li>2 lembar daun bay</li>
                <li>3 batang thyme segar</li>
                <li>2 sdm butter</li>
                <li>Garam dan lada hitam secukupnya</li>
                <li>Parsley segar untuk garnish</li>
            </ul>
        </div>

        <!-- Steps Section -->
        <div class="content-section">
            <h2 class="section-title">Cara Membuat</h2>
            <ol class="steps-list">
                <li>Marinasi potongan ayam dengan garam dan lada hitam, diamkan selama 30 menit di suhu ruang.</li>
                <li>Panaskan butter dalam panci besar, tumis bacon hingga crispy. Angkat dan sisihkan.</li>
                <li>Di panci yang sama, panggang ayam hingga berwarna golden brown di semua sisi. Angkat dan sisihkan.
                </li>
                <li>Tumis bawang bombay dan bawang putih hingga harum dan transparan, sekitar 5 menit.</li>
                <li>Taburkan tepung terigu, aduk hingga tercampur rata dengan bawang.</li>
                <li>Tuang red wine secara perlahan sambil terus diaduk, masak hingga alkohol menguap.</li>
                <li>Tambahkan kaldu ayam, daun bay, dan thyme. Aduk rata.</li>
                <li>Masukkan kembali ayam dan bacon ke dalam panci. Tutup dan masak dengan api kecil selama 45 menit.
                </li>
                <li>Tambahkan wortel dan jamur, masak lagi selama 20 menit hingga sayuran empuk.</li>
                <li>Koreksi rasa, angkat dan sajikan dengan taburan parsley segar.</li>
            </ol>
        </div>

        <!-- Notes Section -->
        <div class="content-section">
            <h2 class="section-title">Catatan Chef</h2>
            <div class="notes-box">
                <p><strong>Tips:</strong> Gunakan red wine berkualitas baik seperti Burgundy atau Pinot Noir untuk hasil
                    terbaik.
                    Jangan terburu-buru dalam proses memasak - ayam yang dimasak perlahan akan menghasilkan daging yang
                    lebih empuk dan juicy.</p>
                <p class="mt-3"><strong>Penyajian:</strong> Hidangan ini sangat sempurna disajikan dengan kentang tumbuk
                    atau roti baguette
                    yang hangat untuk menyerap saus yang lezat.</p>
                <p class="mt-3"><strong>Penyimpanan:</strong> Coq au Vin dapat disimpan di kulkas hingga 3 hari dan
                    rasanya akan semakin nikmat
                    karena bumbu meresap sempurna.</p>
            </div>
        </div>
        
        <!-- Comments Section - USER VERSION -->
        <div class="content-section" id="comments-section">
            <!-- Comment Form -->
            <div class="comment-form">
                <h5 class="mb-3" style="color: var(--dark-brown);">
                    <i class="fas fa-edit"></i> Tulis Komentar Anda
                </h5>
                <form method="POST" id="commentForm">
                    <div class="mb-3">
                        <textarea class="form-control" name="content" rows="4"
                            placeholder="Bagikan pendapat Anda tentang resep ini..." required></textarea>
                    </div>
                    <button type="submit" name="submit_comment" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> KIRIM KOMENTAR
                    </button>
                </form>
            </div>

            <h2 class="section-title">
                <i class="fas fa-comments"></i> Komentar
                <span class="badge bg-secondary"><?php echo mysqli_num_rows($comments_result); ?></span>
            </h2>

            <!-- Comments List -->
            <?php if(mysqli_num_rows($comments_result) > 0): ?>
            <div class="comments-container" style="display: flex; flex-direction: column; gap: 20px;">
                <?php while($comment = mysqli_fetch_assoc($comments_result)): ?>
                <?php $is_own_comment = ($_SESSION['user_id'] == $comment['id_user']); ?>
                <div class="comment-item <?php echo $is_own_comment ? 'user-comment' : 'other-comment'; ?>"
                    id="comment-<?php echo $comment['id_comment']; ?>"
                    style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); position: relative;">

                    <!-- Header dengan tombol delete di kanan -->
                    <div class="comment-header"
                        style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                        <div class="comment-author-info">
                            <div class="comment-author" style="font-weight: 600; color: #333; font-size: 1rem;">
                                <i class="fas fa-user"></i>
                                <?php echo htmlspecialchars($comment['username']); ?>
                                <?php if($is_own_comment): ?>
                                <span class="badge bg-primary" style="font-size: 0.7rem; margin-left: 8px;">Anda</span>
                                <?php endif; ?>
                            </div>
                            <div class="comment-date" style="color: #666; font-size: 0.85rem; margin-top: 4px;">
                                <i class="far fa-clock"></i>
                                <?php echo date('d F Y H:i', strtotime($comment['created_at'])); ?>
                            </div>
                        </div>

                        <!-- Delete Button - di kanan atas dengan background merah -->
                        <?php if($is_own_comment): ?>
                        <div class="comment-actions">
                            <a href="detail_menu.php?delete_comment=<?php echo $comment['id_comment']; ?>#comments-section"
                                class="delete-comment" onclick="return confirm('Yakin ingin menghapus komentar ini?')"
                                style="background: #dc3545; color: white; padding: 8px 12px; border-radius: 6px; text-decoration: none; display: flex; align-items: center; gap: 6px; font-size: 0.85rem; transition: all 0.3s;">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Comment Text -->
                    <div class="comment-text"
                        style="color: #444; line-height: 1.6; font-size: 0.95rem; padding-right: 20px;">
                        <?php echo nl2br(htmlspecialchars($comment['content'])); ?>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="no-comments text-center py-4">
                <i class="fas fa-comment-slash fa-2x mb-3" style="color: #6c757d;"></i>
                <h5>Belum ada komentar</h5>
                <p class="text-muted">Jadilah yang pertama berkomentar tentang resep ini!</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleFavorite(btn) {
            const icon = btn.querySelector('i');
            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                btn.classList.add('active');
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                btn.classList.remove('active');
            }
        }

        // Smooth scroll ke comment section
        document.addEventListener('DOMContentLoaded', function () {
            if (window.location.hash === '#comments-section') {
                document.getElementById('comments-section').scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    </script>
</body>

</html>