<?php 
include_once('../includes/session.php'); 
include_once('../includes/functions.php'); 
check_login('USER'); 
include_once('header.php'); 
?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2>Tableau de Bord - Utilisateur</h2>
            <p class="text-muted">Gestion des demandes d'études de faisabilité assignées à votre département</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Demandes Assignées</h5>
                    <h3 class="card-text">
                        <?php 
                        $assigned_requests = db_fetch_one("SELECT COUNT(*) as count FROM request_assignees WHERE user_id = ?", [$_SESSION['user_id']]);
                        echo $assigned_requests ? $assigned_requests['count'] : 0;
                        ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">En Attente</h5>
                    <h3 class="card-text">
                        <?php 
                        $pending_requests = db_fetch_one("SELECT COUNT(*) as count FROM requests r 
                        INNER JOIN request_assignees ra ON r.id = ra.request_id 
                        WHERE ra.user_id = ? AND r.status IN ('ASSIGNED', 'IN_REVIEW')", [$_SESSION['user_id']]);
                        echo $pending_requests ? $pending_requests['count'] : 0;
                        ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Approuvées</h5>
                    <h3 class="card-text">
                        <?php 
                        $approved_requests = db_fetch_one("SELECT COUNT(*) as count FROM requests r 
                        INNER JOIN request_assignees ra ON r.id = ra.request_id 
                        WHERE ra.user_id = ? AND r.status IN ('APPROVED', 'PENDING_SUPERADMIN')", [$_SESSION['user_id']]);
                        echo $approved_requests ? $approved_requests['count'] : 0;
                        ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Notifications</h5>
                    <h3 class="card-text">
                        <?php echo get_unread_notification_count($_SESSION['user_id']); ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation Tabs -->
    <ul class="nav nav-tabs" id="userTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="requests-tab" data-bs-toggle="tab" href="#requests" role="tab" aria-controls="requests" aria-selected="true">
                Mes Demandes Assignées
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="notifications-tab" data-bs-toggle="tab" href="#notifications" role="tab" aria-controls="notifications" aria-selected="false">
                Notifications
                <span class="badge bg-danger ms-1" id="notificationBadge">
                    <?php echo get_unread_notification_count($_SESSION['user_id']); ?>
                </span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">
                Mon Profil
            </a>
        </li>
    </ul>

    <div class="tab-content" id="userTabContent">
        <!-- Requests Tab -->
        <div class="tab-pane fade show active" id="requests" role="tabpanel" aria-labelledby="requests-tab">
            <div class="mt-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h4>Mes Demandes Assignées</h4>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-primary" onclick="refreshRequests()">
                            <i class="bi bi-arrow-clockwise"></i> Actualiser
                        </button>
                    </div>
                </div>

                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <select id="statusFilter" class="form-select" onchange="filterRequests()">
                            <option value="">Tous les statuts</option>
                            <option value="ASSIGNED">Assigné</option>
                            <option value="IN_REVIEW">En cours de révision</option>
                            <option value="APPROVED">Approuvé</option>
                            <option value="DECLINED">Refusé</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="text" id="searchInput" class="form-control" placeholder="Rechercher par projet ou client..." onkeyup="filterRequests()">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-outline-secondary w-100" onclick="clearFilters()">Effacer</button>
                    </div>
                </div>

                <!-- Requests Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Projet</th>
                                <th>Client</th>
                                <th>Statut</th>
                                <th>Assigné le</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="requestsTableBody">
                            <?php include_once('../user/load_requests.php'); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Notifications Tab -->
        <div class="tab-pane fade" id="notifications" role="tabpanel" aria-labelledby="notifications-tab">
            <div class="mt-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h4>Mes Notifications</h4>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-outline-secondary" onclick="markAllAsRead()">
                            Marquer tout comme lu
                        </button>
                    </div>
                </div>

                <div id="notificationsList">
                    <?php include_once('../user/load_notifications.php'); ?>
                </div>
            </div>
        </div>

        <!-- Profile Tab -->
        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
            <div class="mt-4">
                <h4>Mon Profil</h4>
                <?php include_once('../templates/profile.php'); ?>
            </div>
        </div>
    </div>
</div>

<!-- Sign Request Modal -->
<div class="modal fade" id="signRequestModal" tabindex="-1" aria-labelledby="signRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="signRequestModalLabel">Signer et Valider la Demande</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="signRequestForm" method="post" action="../user/sign_request.php">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <input type="hidden" name="request_id" id="signRequestId">
                    
                    <div class="mb-3">
                        <label class="form-label">Décision *</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="decision" id="decisionApprove" value="APPROVED" required>
                            <label class="form-check-label" for="decisionApprove">
                                Approuver la demande
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="decision" id="decisionDecline" value="DECLINED" required>
                            <label class="form-check-label" for="decisionDecline">
                                Refuser la demande
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="decisionComment" class="form-label">Commentaire (optionnel)</label>
                        <textarea class="form-control" id="decisionComment" name="decision_comment" rows="3" placeholder="Ajoutez un commentaire sur votre décision..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="signature-pad" class="form-label">Signature *</label>
                        <div class="border rounded p-3">
                            <canvas id="signature-pad" class="signature-pad" style="border: 1px solid #ccc; width: 100%; height: 200px;"></canvas>
                            <div class="mt-2">
                                <button type="button" id="clear-signature" class="btn btn-secondary btn-sm">Effacer la signature</button>
                            </div>
                        </div>
                        <input type="hidden" name="signature" id="signature">
                        <div class="form-text">Veuillez signer dans la zone ci-dessus pour valider votre décision.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Soumettre la Décision</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Comment Modal -->
<div class="modal fade" id="addCommentModal" tabindex="-1" aria-labelledby="addCommentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCommentModalLabel">Ajouter un Commentaire</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addCommentForm" method="post" action="../user/add_comment.php">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <input type="hidden" name="request_id" id="commentRequestId">
                    
                    <div class="mb-3">
                        <label for="comment" class="form-label">Commentaire</label>
                        <textarea class="form-control" id="comment" name="comment" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter Commentaire</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Signature pad functionality
let signaturePad;

function initSignaturePad() {
    const canvas = document.getElementById('signature-pad');
    if (canvas) {
        signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)'
        });
        
        document.getElementById('clear-signature').addEventListener('click', function() {
            signaturePad.clear();
        });
    }
}

function filterRequests() {
    const status = document.getElementById('statusFilter').value;
    const search = document.getElementById('searchInput').value;
    
    fetch('../user/filter_requests.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `status=${status}&search=${search}`
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('requestsTableBody').innerHTML = data;
    });
}

function clearFilters() {
    document.getElementById('statusFilter').value = '';
    document.getElementById('searchInput').value = '';
    filterRequests();
}

function refreshRequests() {
    filterRequests();
}

function viewRequest(requestId) {
    // Load request details via AJAX
    fetch('../user/get_request_details.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `request_id=${requestId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const request = data.request;
            const comments = data.comments;
            const signatures = data.signatures;
            
            // Display request details in modal
            let content = `
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informations de base</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Référence:</strong></td><td>${request.project_name}</td></tr>
                            <tr><td><strong>Désignation:</strong></td><td>${request.client_name}</td></tr>
                            <tr><td><strong>Numéro de pièce:</strong></td><td>${request.part_number || 'Non renseigné'}</td></tr>
                            <tr><td><strong>Volume annuel:</strong></td><td>${request.annual_quantity || 'Non renseigné'}</td></tr>
                            <tr><td><strong>Statut:</strong></td><td><span class="badge bg-${getStatusBadgeClass(request.status)}">${getStatusLabel(request.status)}</span></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Informations techniques</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Matière première:</strong></td><td>${request.material_type || 'Non renseigné'}</td></tr>
                            <tr><td><strong>Type de moule:</strong></td><td>${request.mold_type || 'Non renseigné'}</td></tr>
                            <tr><td><strong>Tonnage machine:</strong></td><td>${request.machine_tonnage || 'Non renseigné'}</td></tr>
                            <tr><td><strong>Créé par:</strong></td><td>${request.created_by_name}</td></tr>
                            <tr><td><strong>Assigné à:</strong></td><td>Votre département</td></tr>
                        </table>
                    </div>
                </div>
                
                <!-- Approval Progress Section -->
                <div class="mt-4">
                    <h6>Progression des Approbations</h6>
                    <div class="border rounded p-3">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Statut:</strong> <span class="badge bg-${getStatusBadgeClass(request.status)}">${getStatusLabel(request.status)}</span>
                            </div>
                            <div class="col-md-6">
                                <strong>Progression:</strong> ${signatures ? signatures.length : 0} / ${request.total_assigned || '?'} départements
                            </div>
                        </div>
                        ${request.status === 'PENDING_SUPERADMIN' ? '<div class="mt-2 alert alert-info">Tous les départements ont approuvé. En attente de validation finale par le superadmin.</div>' : ''}
                        ${request.status === 'VALIDATED' ? '<div class="mt-2 alert alert-success">Demande validée définitivement par le superadmin.</div>' : ''}
                    </div>
                </div>
            `;
            
            // Add comments section
            if (comments && comments.length > 0) {
                content += `
                    <div class="mt-4">
                        <h6>Commentaires</h6>
                        <div class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                `;
                comments.forEach(comment => {
                    content += `
                        <div class="mb-2 p-2 bg-light rounded">
                            <small class="text-muted">${comment.username} - ${comment.created_at}</small>
                            <div>${comment.comment}</div>
                        </div>
                    `;
                });
                content += `</div></div>`;
            }
            
            // Add signatures section
            if (signatures && signatures.length > 0) {
                content += `
                    <div class="mt-4">
                        <h6>Signatures</h6>
                        <div class="border rounded p-3">
                `;
                signatures.forEach(signature => {
                    content += `
                        <div class="mb-2 p-2 bg-light rounded">
                            <div class="row">
                                <div class="col-md-8">
                                    <strong>${signature.username}</strong> (${signature.department_name || 'Département non assigné'})
                                    <br><small class="text-muted">${signature.signed_at}</small>
                                    <br><span class="badge bg-${signature.decision === 'APPROVED' ? 'success' : 'danger'}">${signature.decision === 'APPROVED' ? 'Approuvé' : 'Refusé'}</span>
                                </div>
                                <div class="col-md-4">
                                    <img src="<?php echo BASE_URL; ?>${signature.signature_image}" alt="Signature" style="max-width: 150px; max-height: 75px; border: 1px solid #ccc;">
                                </div>
                            </div>
                            ${signature.decision_comment ? `<div class="mt-1"><em>${signature.decision_comment}</em></div>` : ''}
                        </div>
                    `;
                });
                content += `</div></div>`;
            }
            
            document.getElementById('requestDetailsContent').innerHTML = content;
            new bootstrap.Modal(document.getElementById('requestDetailsModal')).show();
        } else {
            showError('Erreur lors du chargement des détails de la demande');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Erreur lors du chargement des détails de la demande');
    });
}

// Helper functions for status display
function getStatusBadgeClass(status) {
    const classes = {
        'DRAFT': 'secondary',
        'ASSIGNED': 'info',
        'IN_REVIEW': 'warning',
        'PENDING_SUPERADMIN': 'warning',
        'APPROVED': 'success',
        'DECLINED': 'danger',
        'VALIDATED': 'primary',
        'PRINTED': 'dark'
    };
    return classes[status] || 'secondary';
}

function getStatusLabel(status) {
    const labels = {
        'DRAFT': 'Brouillon',
        'ASSIGNED': 'Assigné',
        'IN_REVIEW': 'En cours de révision',
        'PENDING_SUPERADMIN': 'En attente validation finale',
        'APPROVED': 'Approuvé par tous',
        'DECLINED': 'Refusé',
        'VALIDATED': 'Validé finalement',
        'PRINTED': 'Imprimé'
    };
    return labels[status] || status;
}

function signRequest(requestId) {
    document.getElementById('signRequestId').value = requestId;
    new bootstrap.Modal(document.getElementById('signRequestModal')).show();
    initSignaturePad();
}

function addComment(requestId) {
    document.getElementById('commentRequestId').value = requestId;
    new bootstrap.Modal(document.getElementById('addCommentModal')).show();
}

function printRequest() {
    // Implementation for printing
    window.print();
}

function markAllAsRead() {
    fetch('../user/mark_all_notifications_read.php', {
        method: 'POST'
    })
    .then(response => response.text())
    .then(data => {
        if (data === 'success') {
            document.getElementById('notificationBadge').style.display = 'none';
            loadNotifications();
        }
    });
}

function loadNotifications() {
    fetch('../user/load_notifications.php')
    .then(response => response.text())
    .then(data => {
        document.getElementById('notificationsList').innerHTML = data;
    });
}

// Handle signature form submission
document.getElementById('signRequestForm').addEventListener('submit', function(e) {
    if (signaturePad && !signaturePad.isEmpty()) {
        const signatureData = signaturePad.toDataURL();
        document.getElementById('signature').value = signatureData;
    } else {
        e.preventDefault();
        showError('Veuillez signer dans la zone de signature.');
    }
});

// Auto-refresh notifications every 30 seconds
setInterval(loadNotifications, 30000);

// Initialize signature pad when modal is shown
document.getElementById('signRequestModal').addEventListener('shown.bs.modal', function() {
    initSignaturePad();
});
</script>

<?php include_once('request_details_modal.php'); ?>
<?php include_once('notification_system.php'); ?>
<?php include_once('footer.php'); ?>