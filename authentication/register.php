<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Food Recipe</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <div class="decorative-line"></div>
            <h1>Register Your Account</h1>
            <p>Already have an account? <a href="login.php">Log in now</a></p>
        </div>
        
        <!-- FORM FIXED -->
        <form method="POST" action="process_register.php">
            <div class="form-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="form-group">
                <input type="email" name="email" placeholder="Email" required>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            
            <button type="submit" class="submit-btn">Sign Up</button>
        </form>
    </div>
</body>
</html>
