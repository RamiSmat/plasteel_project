<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('SUPERADMIN');

$department_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$department = null;

if ($department_id > 0) {
    $department = db_fetch_one("SELECT * FROM departments WHERE id = ?", [$department_id]);
    if (!$department) {
        header('Location: ../templates/superadmin_dashboard.php');
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        die('Erreur de sécurité CSRF.');
    }
    
    $name = sanitize_input($_POST['name']);
    $description = sanitize_input($_POST['description'] ?? '');
    
    // Validate required fields
    if (empty($name)) {
        $error_message = 'Le nom du département est obligatoire.';
    } else {
        // Check if department name already exists (excluding current department)
        $existing_dept = db_fetch_one("SELECT id FROM departments WHERE name = ? AND id != ?", [$name, $department_id]);
        if ($existing_dept) {
            $error_message = 'Un département avec ce nom existe déjà.';
        } else {
            // Update the department
            $result = db_query("UPDATE departments SET name = ?, description = ? WHERE id = ?", [$name, $description, $department_id]);
            
            if ($result) {
                header('Location: ../templates/superadmin_dashboard.php?success=1');
                exit();
            } else {
                $error_message = 'Erreur lors de la mise à jour du département.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Département - Plasteel Tunisie</title>
    <link href="<?php echo BASE_URL; ?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>css/style.css" rel="stylesheet">
</head>
<body>
    <?php include_once('../templates/header.php'); ?>
    
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="bi bi-building"></i> Modifier Département
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error_message)): ?>
                            <div class="alert alert-danger"><?php echo $error_message; ?></div>
                        <?php endif; ?>
                        
                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Nom du département *</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?php echo htmlspecialchars($department['name']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($department['description'] ?? ''); ?></textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="../templates/superadmin_dashboard.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Retour
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check"></i> Mettre à jour
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include_once('../templates/footer.php'); ?>
</body>
</html>
