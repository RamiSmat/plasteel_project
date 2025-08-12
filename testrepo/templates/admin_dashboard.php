<?php 
include_once('../includes/session.php'); 
include_once('../includes/functions.php'); 
check_login('ADMIN'); 
include_once('header.php'); 
?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2>Tableau de Bord - Administrateur</h2>
            <p class="text-muted">Consultation et commentaires sur les demandes d'études de faisabilité</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Demandes Total</h5>
                    <h3 class="card-text">
                        <?php 
                        $total_requests = db_fetch_one("SELECT COUNT(*) as count FROM requests");
                        echo $total_requests ? $total_requests['count'] : 0;
                        ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">En Cours</h5>
                    <h3 class="card-text">
                        <?php 
                        $pending_requests = db_fetch_one("SELECT COUNT(*) as count FROM requests WHERE status IN ('ASSIGNED', 'IN_REVIEW')");
                        echo $pending_requests ? $pending_requests['count'] : 0;
                        ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Utilisateurs Actifs</h5>
                    <h3 class="card-text">
                        <?php 
                        $active_users = db_fetch_one("SELECT COUNT(*) as count FROM users WHERE is_active = 1");
                        echo $active_users ? $active_users['count'] : 0;
                        ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation Tabs -->
    <ul class="nav nav-tabs" id="adminTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="requests-tab" data-bs-toggle="tab" href="#requests" role="tab" aria-controls="requests" aria-selected="true">
                Consulter les Demandes
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="users-tab" data-bs-toggle="tab" href="#users" role="tab" aria-controls="users" aria-selected="false">
                Consulter les Utilisateurs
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
    </ul>

    <div class="tab-content" id="adminTabContent">
        <!-- Requests View Tab -->
        <div class="tab-pane fade show active" id="requests" role="tabpanel" aria-labelledby="requests-tab">
            <div class="mt-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h4>Consultation des Demandes</h4>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-primary" onclick="refreshRequests()">
                            <i class="bi bi-arrow-clockwise"></i> Actualiser
                        </button>
                    </div>
                </div>

                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <select id="statusFilter" class="form-select" onchange="filterRequests()">
                            <option value="">Tous les statuts</option>
                            <option value="DRAFT">Brouillon</option>
                            <option value="ASSIGNED">Assigné</option>
                            <option value="IN_REVIEW">En cours de révision</option>
                            <option value="APPROVED">Approuvé</option>
                            <option value="DECLINED">Refusé</option>
                            <option value="VALIDATED">Validé</option>
                            <option value="PRINTED">Imprimé</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="departmentFilter" class="form-select" onchange="filterRequests()">
                            <option value="">Tous les départements</option>
                            <?php
                            $departments = get_departments();
                            foreach ($departments as $dept) {
                                echo "<option value='{$dept['id']}'>{$dept['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4">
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
                                <th>Département</th>
                                <th>Statut</th>
                                <th>Créé le</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="requestsTableBody">
                            <?php include_once('../admin/load_requests.php'); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Users View Tab -->
        <div class="tab-pane fade" id="users" role="tabpanel" aria-labelledby="users-tab">
            <div class="mt-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h4>Consultation des Utilisateurs</h4>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Nom d'utilisateur</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Département</th>
                                <th>Rôle</th>
                                <th>Statut</th>
                                <th>Date de création</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            <?php include_once('../admin/load_users.php'); ?>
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
                    <?php include_once('../admin/load_notifications.php'); ?>
                </div>
            </div>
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
            <form id="addCommentForm" method="post" action="../admin/add_comment.php">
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
function filterRequests() {
    const status = document.getElementById('statusFilter').value;
    const department = document.getElementById('departmentFilter').value;
    const search = document.getElementById('searchInput').value;
    
    fetch('../admin/filter_requests.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `status=${status}&department=${department}&search=${search}`
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('requestsTableBody').innerHTML = data;
    });
}

function clearFilters() {
    document.getElementById('statusFilter').value = '';
    document.getElementById('departmentFilter').value = '';
    document.getElementById('searchInput').value = '';
    filterRequests();
}

function refreshRequests() {
    filterRequests();
}

function viewRequest(requestId) {
    // Load request details via AJAX
    fetch('../admin/get_request_details.php', {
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
                            <tr><td><strong>Assigné à:</strong></td><td>${request.assigned_to_name || 'Non assigné'}</td></tr>
                        </table>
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
        'APPROVED': 'Approuvé',
        'DECLINED': 'Refusé',
        'VALIDATED': 'Validé',
        'PRINTED': 'Imprimé'
    };
    return labels[status] || status;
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
    fetch('../admin/mark_all_notifications_read.php', {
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
    fetch('../admin/load_notifications.php')
    .then(response => response.text())
    .then(data => {
        document.getElementById('notificationsList').innerHTML = data;
    });
}

// Auto-refresh notifications every 30 seconds
setInterval(loadNotifications, 30000);
</script>

<?php include_once('request_details_modal.php'); ?>
<?php include_once('notification_system.php'); ?>
<?php include_once('footer.php'); ?>