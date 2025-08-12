<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');

// Check if user is logged in
check_login();

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    header('Location: ' . BASE_URL . 'templates/login.php');
    exit();
}

// Get user data with proper error handling
$user = db_fetch_one("SELECT u.*, d.name as department_name 
                      FROM users u 
                      LEFT JOIN departments d ON u.department_id = d.id 
                      WHERE u.id = ?", [$user_id]);

if (!$user) {
    // User not found in database
    session_destroy();
    header('Location: ' . BASE_URL . 'templates/login.php');
    exit();
}

// Ensure all user fields have default values to prevent undefined array key warnings
$user = array_merge([
    'username' => '',
    'email' => '',
    'phone' => '',
    'role' => '',
    'department_name' => '',
    'is_active' => 0,
    'created_at' => null,
    'updated_at' => null
], $user);

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_profile':
                $email = trim($_POST['email'] ?? '');
                $phone = trim($_POST['phone'] ?? '');
                
                if (empty($email)) {
                    $error_message = 'L\'email est requis';
                } else {
                    $result = db_query("UPDATE users SET email = ?, phone = ? WHERE id = ?", 
                                     [$email, $phone, $user_id]);
                    
                    if ($result) {
                        $success_message = 'Profil mis à jour avec succès';
                        $user['email'] = $email;
                        $user['phone'] = $phone;
                    } else {
                        $error_message = 'Erreur lors de la mise à jour du profil';
                    }
                }
                break;
                
            case 'change_password':
                $current_password = $_POST['current_password'] ?? '';
                $new_password = $_POST['new_password'] ?? '';
                $confirm_password = $_POST['confirm_password'] ?? '';
                
                if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                    $error_message = 'Tous les champs sont requis';
                } elseif (!password_verify($current_password, $user['password'])) {
                    $error_message = 'Mot de passe actuel incorrect';
                } elseif ($new_password !== $confirm_password) {
                    $error_message = 'Les nouveaux mots de passe ne correspondent pas';
                } elseif (strlen($new_password) < 6) {
                    $error_message = 'Le nouveau mot de passe doit contenir au moins 6 caractères';
                } else {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $result = db_query("UPDATE users SET password = ? WHERE id = ?", 
                                     [$hashed_password, $user_id]);
                    
                    if ($result) {
                        $success_message = 'Mot de passe modifié avec succès';
                    } else {
                        $error_message = 'Erreur lors de la modification du mot de passe';
                    }
                }
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Plasteel Tunisie</title>
    <link href="<?php echo BASE_URL; ?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>css/style.css" rel="stylesheet">
</head>
<body>
    <?php include_once('header.php'); ?>
    
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Mon Profil</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($success_message): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
                        <?php endif; ?>
                        
                        <?php if ($error_message): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                        <?php endif; ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Informations de base</h6>
                                <table class="table table-sm">
                                    <tr><td><strong>Nom d'utilisateur:</strong></td><td><?php echo htmlspecialchars($user['username']); ?></td></tr>
                                    <tr><td><strong>Rôle:</strong></td><td><span class="badge bg-primary"><?php echo htmlspecialchars($user['role']); ?></span></td></tr>
                                    <tr><td><strong>Département:</strong></td><td><?php echo htmlspecialchars($user['department_name'] ?: 'Non assigné'); ?></td></tr>
                                    <tr><td><strong>Statut:</strong></td><td><span class="badge <?php echo ($user['is_active'] ? 'bg-success' : 'bg-danger'); ?>"><?php echo ($user['is_active'] ? 'Actif' : 'Inactif'); ?></span></td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6>Informations de contact</h6>
                                <table class="table table-sm">
                                    <tr><td><strong>Email:</strong></td><td><?php echo htmlspecialchars($user['email'] ?: 'Non renseigné'); ?></td></tr>
                                    <tr><td><strong>Téléphone:</strong></td><td><?php echo htmlspecialchars($user['phone'] ?: 'Non renseigné'); ?></td></tr>
                                    <tr><td><strong>Date de création:</strong></td><td><?php echo $user['created_at'] ? format_date($user['created_at']) : 'Non renseigné'; ?></td></tr>
                                    <tr><td><strong>Dernière connexion:</strong></td><td><?php echo $user['updated_at'] ? format_date($user['updated_at']) : 'Non renseigné'; ?></td></tr>
                                </table>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <!-- Update Profile Form -->
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Modifier le profil</h6>
                                <form method="post">
                                    <input type="hidden" name="action" value="update_profile">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Téléphone</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" 
                                               value="<?php echo htmlspecialchars($user['phone']); ?>">
                                    </div>
                                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                                </form>
                            </div>
                            
                            <div class="col-md-6">
                                <h6>Changer le mot de passe</h6>
                                <form method="post">
                                    <input type="hidden" name="action" value="change_password">
                                    <div class="mb-3">
                                        <label for="current_password" class="form-label">Mot de passe actuel</label>
                                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="new_password" class="form-label">Nouveau mot de passe</label>
                                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="confirm_password" class="form-label">Confirmer le nouveau mot de passe</label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                    </div>
                                    <button type="submit" class="btn btn-warning">Changer le mot de passe</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include_once('footer.php'); ?>
</body>
</html>
