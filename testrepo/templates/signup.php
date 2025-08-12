<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Define BASE_URL if not already defined
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/testrepo/');
}

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simple signup for demonstration - in production, this should be admin-only
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $security_question = $_POST['security_question'];
    $security_answer = $_POST['security_answer'];
    
    // Check if username or email already exists
    $existing_user = db_fetch_one("SELECT id FROM users WHERE username = ? OR email = ?", [$username, $email]);
    if ($existing_user) {
        $error_message = 'Ce nom d\'utilisateur ou email existe déjà.';
    } else {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new user with default values
        $result = db_query(
            "INSERT INTO users (username, password, email, phone, department_id, security_question, security_answer, role, is_active) 
             VALUES (?, ?, ?, '', 1, ?, ?, 'USER', 1)",
            [$username, $hashed_password, $email, $security_question, $security_answer]
        );
        
        if ($result) {
            $success_message = 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.';
        } else {
            $error_message = 'Erreur lors de la création du compte.';
        }
    }
}

// We don't need the full header here, just the basic HTML structure and CSS
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Plasteel Tunisie</title>
    <link href="<?php echo BASE_URL; ?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>css/style.css" rel="stylesheet">
</head>
<body>
    <div class="signup-container">
        <!-- Logo Section -->
        <div class="text-center mb-4">
            <img src="<?php echo BASE_URL; ?>images/logo.png" alt="Plasteel Tunisie Logo" style="max-width: 220px;">
        </div>

        <h2 class="text-center">Inscription</h2>
        
        <?php if (isset($success_message) && $success_message): ?>
            <div class="alert alert-success" role="alert">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error_message) && $error_message): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        
        <form method="post" action="<?php echo BASE_URL; ?>templates/signup.php">
            <div class="mb-3">
                <label for="username" class="form-label">Nom d'utilisateur</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="security_question" class="form-label">Question de sécurité</label>
                <input type="text" class="form-control" id="security_question" name="security_question" required>
            </div>
            <div class="mb-3">
                <label for="security_answer" class="form-label">Réponse de sécurité</label>
                <input type="text" class="form-control" id="security_answer" name="security_answer" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
             <div class="text-center mt-3">
                <a href="<?php echo BASE_URL; ?>templates/login.php">Vous avez déjà un compte ? Connectez-vous</a>
            </div>
        </form>
    </div>
<?php include_once('footer.php'); ?>