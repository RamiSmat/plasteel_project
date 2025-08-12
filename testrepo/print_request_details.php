<?php
include_once('includes/session.php');
include_once('includes/functions.php');

// Check if user is logged in
check_login();

$request_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$request = null;

if ($request_id > 0) {
    $request = get_request_details($request_id);
    if (!$request) {
        die('Demande non trouvée');
    }
    
    // Get comments and signatures
    $comments = get_request_comments($request_id);
    $signatures = get_request_signatures($request_id);
} else {
    die('ID de demande manquant');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impression - Demande <?php echo $request_id; ?></title>
    <link href="<?php echo BASE_URL; ?>css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>css/print.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 20px; }
        }
        .signature-image { max-width: 150px; max-height: 75px; border: 1px solid #ccc; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <!-- Print Header -->
        <div class="row mb-4 no-print">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Demande d'Étude de Faisabilité</h2>
                    <div>
                        <button class="btn btn-primary" onclick="window.print()">
                            <i class="bi bi-printer"></i> Imprimer
                        </button>
                        <a href="javascript:history.back()" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Request Details -->
        <div class="card mb-4">
            <div class="card-header">
                <h4>Détails de la Demande #<?php echo $request_id; ?></h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informations de Base</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Référence:</strong></td><td><?php echo htmlspecialchars($request['project_name']); ?></td></tr>
                            <tr><td><strong>Désignation:</strong></td><td><?php echo htmlspecialchars($request['client_name']); ?></td></tr>
                            <tr><td><strong>Numéro de Pièce:</strong></td><td><?php echo htmlspecialchars($request['part_number'] ?? 'Non renseigné'); ?></td></tr>
                            <tr><td><strong>Volume Annuel:</strong></td><td><?php echo htmlspecialchars($request['annual_quantity'] ?? 'Non renseigné'); ?></td></tr>
                            <tr><td><strong>Statut:</strong></td><td><span class="badge <?php echo get_status_badge_class($request['status']); ?>"><?php echo get_status_label($request['status']); ?></span></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Informations Techniques</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Matière Première:</strong></td><td><?php echo htmlspecialchars($request['material_type'] ?? 'Non renseigné'); ?></td></tr>
                            <tr><td><strong>Type de Moule:</strong></td><td><?php echo htmlspecialchars($request['mold_type'] ?? 'Non renseigné'); ?></td></tr>
                            <tr><td><strong>Tonnage Machine:</strong></td><td><?php echo htmlspecialchars($request['machine_tonnage'] ?? 'Non renseigné'); ?></td></tr>
                            <tr><td><strong>Créé par:</strong></td><td><?php echo htmlspecialchars($request['created_by_name']); ?></td></tr>
                            <tr><td><strong>Assigné à:</strong></td><td><?php echo htmlspecialchars($request['assigned_to_name'] ?? 'Non assigné'); ?></td></tr>
                        </table>
                    </div>
                </div>
                
                <?php if (!empty($request['admin_comments'])): ?>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Commentaires Administrateur</h6>
                        <div class="border rounded p-3 bg-light">
                            <?php echo nl2br(htmlspecialchars($request['admin_comments'])); ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Comments Section -->
        <?php if ($comments && count($comments) > 0): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5>Commentaires</h5>
            </div>
            <div class="card-body">
                <?php foreach ($comments as $comment): ?>
                <div class="border-bottom pb-2 mb-2">
                    <div class="d-flex justify-content-between">
                        <strong><?php echo htmlspecialchars($comment['username']); ?></strong>
                        <small class="text-muted"><?php echo format_date($comment['created_at']); ?></small>
                    </div>
                    <div class="mt-1"><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Signatures Section -->
        <?php if ($signatures && count($signatures) > 0): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5>Signatures et Approbations</h5>
            </div>
            <div class="card-body">
                <?php foreach ($signatures as $signature): ?>
                <div class="border rounded p-3 mb-3">
                    <div class="row">
                        <div class="col-md-8">
                            <h6><?php echo htmlspecialchars($signature['username']); ?></h6>
                            <p class="mb-1">
                                <strong>Département:</strong> <?php echo htmlspecialchars($signature['department_name'] ?? 'Non assigné'); ?><br>
                                <strong>Date:</strong> <?php echo format_date($signature['signed_at']); ?><br>
                                <strong>Décision:</strong> 
                                <span class="badge <?php echo $signature['decision'] === 'APPROVED' ? 'bg-success' : 'bg-danger'; ?>">
                                    <?php echo $signature['decision'] === 'APPROVED' ? 'Approuvé' : 'Refusé'; ?>
                                </span>
                            </p>
                            <?php if (!empty($signature['decision_comment'])): ?>
                            <p class="mb-0"><strong>Commentaire:</strong> <?php echo htmlspecialchars($signature['decision_comment']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4 text-center">
                            <img src="<?php echo BASE_URL . htmlspecialchars($signature['signature_image']); ?>" 
                                 alt="Signature" class="signature-image">
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Footer -->
        <div class="text-center mt-4 no-print">
            <small class="text-muted">
                Document généré le <?php echo date('d/m/Y à H:i'); ?> par <?php echo htmlspecialchars($_SESSION['username']); ?>
            </small>
        </div>
    </div>

    <script src="<?php echo BASE_URL; ?>js/bootstrap.bundle.min.js"></script>
</body>
</html>
