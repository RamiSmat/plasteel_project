<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Define BASE_URL if not already defined
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/testrepo/');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = login_user($_POST['username'], $_POST['password']);
    if (!$result) {
        $error_message = 'Nom d\'utilisateur ou mot de passe incorrect.';
    }
}

// We don't need the full header here, just the basic HTML structure and CSS
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Plasteel Tunisie</title>
    <link href="<?php echo BASE_URL; ?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>css/style.css" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <!-- Logo Section -->
        <div class="text-center mb-4">
            <img src="<?php echo BASE_URL; ?>images/logo.png" alt="Plasteel Tunisie Logo" style="max-width: 220px;">
        </div>
        
        <h2 class="text-center">Connexion</h2>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        
        <form method="post" action="<?php echo BASE_URL; ?>templates/login.php">
            <div class="mb-3">
                <label for="username" class="form-label">Nom d'utilisateur</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Se connecter</button>
            <div class="text-center mt-3">
                <a href="<?php echo BASE_URL; ?>templates/signup.php">Vous n'avez pas de compte ? Contactez l'administrateur</a>
            </div>
        </form>
        
        <div class="mt-4">
            <h6 class="text-center text-muted">Comptes de démonstration :</h6>
            <div class="row text-center">
                <div class="col-md-4">
                    <small class="text-muted">
                        <strong>Super Admin</strong><br>
                        superadmin / admin123
                    </small>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">
                        <strong>Admin</strong><br>
                        admin / admin123
                    </small>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">
                        <strong>Utilisateur</strong><br>
                        user_production / user123
                    </small>
                </div>
            </div>
        </div>
    </div>
<?php include_once('footer.php'); ?>