<?php 
include_once('../includes/session.php'); 
include_once('../includes/functions.php'); 
check_login('SUPERADMIN'); 
include_once('header.php'); 
?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2>Tableau de Bord - Super Administrateur</h2>
            <p class="text-muted">Gestion complète du système d'études de faisabilité</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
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
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">En Attente</h5>
                    <h3 class="card-text">
                        <?php 
                        $pending_requests = db_fetch_one("SELECT COUNT(*) as count FROM requests WHERE status IN ('DRAFT', 'ASSIGNED', 'IN_REVIEW')");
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
                        $approved_requests = db_fetch_one("SELECT COUNT(*) as count FROM requests WHERE status = 'APPROVED'");
                        echo $approved_requests ? $approved_requests['count'] : 0;
                        ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Utilisateurs</h5>
                    <h3 class="card-text">
                        <?php 
                        $total_users = db_fetch_one("SELECT COUNT(*) as count FROM users WHERE is_active = 1");
                        echo $total_users ? $total_users['count'] : 0;
                        ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation Tabs -->
    <ul class="nav nav-tabs" id="superadminTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="requests-tab" data-bs-toggle="tab" href="#requests" role="tab" aria-controls="requests" aria-selected="true">
                Gérer les Demandes
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="users-tab" data-bs-toggle="tab" href="#users" role="tab" aria-controls="users" aria-selected="false">
                Gérer les Utilisateurs
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="departments-tab" data-bs-toggle="tab" href="#departments" role="tab" aria-controls="departments" aria-selected="false">
                Gérer les Départements
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="create-request-tab" data-bs-toggle="tab" href="#create-request" role="tab" aria-controls="create-request" aria-selected="false">
                Créer une Demande
            </a>
        </li>
    </ul>

    <div class="tab-content" id="superadminTabContent">
        <!-- Requests Management Tab -->
        <div class="tab-pane fade show active" id="requests" role="tabpanel" aria-labelledby="requests-tab">
            <div class="mt-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h4>Gestion des Demandes</h4>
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
                            <?php include_once('../superadmin/load_requests.php'); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Users Management Tab -->
        <div class="tab-pane fade" id="users" role="tabpanel" aria-labelledby="users-tab">
            <div class="mt-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h4>Gestion des Utilisateurs</h4>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">
                            <i class="bi bi-person-plus"></i> Ajouter Utilisateur
                        </button>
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
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            <?php include_once('../superadmin/load_users.php'); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Departments Management Tab -->
        <div class="tab-pane fade" id="departments" role="tabpanel" aria-labelledby="departments-tab">
            <div class="mt-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h4>Gestion des Départements</h4>
                    </div>
                    <div class="col-md-6 text-end">
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addDepartmentModal">
                            <i class="bi bi-building-add"></i> Ajouter Département
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Nom</th>
                                <th>Description</th>
                                <th>Utilisateurs</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="departmentsTableBody">
                            <?php include_once('../superadmin/load_departments.php'); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Create Request Tab -->
        <div class="tab-pane fade" id="create-request" role="tabpanel" aria-labelledby="create-request-tab">
            <div class="mt-4">
                <h4>Créer une Nouvelle Demande d'Étude de Faisabilité</h4>
                <?php include_once('../superadmin/create_request_form.php'); ?>
            </div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Ajouter un Utilisateur</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addUserForm" method="post" action="../superadmin/add_user.php">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="username" class="form-label">Nom d'utilisateur *</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Téléphone</label>
                                <input type="tel" class="form-control" id="phone" name="phone">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="department_id" class="form-label">Département</label>
                                <select class="form-select" id="department_id" name="department_id">
                                    <option value="">Sélectionner un département</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?php echo $dept['id']; ?>"><?php echo $dept['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe *</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="role" class="form-label">Rôle *</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="USER">Utilisateur</option>
                                    <option value="ADMIN">Administrateur</option>
                                    <option value="SUPERADMIN">Super Administrateur</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="security_question" class="form-label">Question de sécurité</label>
                        <input type="text" class="form-control" id="security_question" name="security_question">
                    </div>

                    <div class="mb-3">
                        <label for="security_answer" class="form-label">Réponse de sécurité</label>
                        <input type="text" class="form-control" id="security_answer" name="security_answer">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter Utilisateur</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Department Modal -->
<div class="modal fade" id="addDepartmentModal" tabindex="-1" aria-labelledby="addDepartmentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addDepartmentModalLabel">Ajouter un Département</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addDepartmentForm" method="post" action="../superadmin/add_department.php">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    
                    <div class="mb-3">
                        <label for="dept_name" class="form-label">Nom du département *</label>
                        <input type="text" class="form-control" id="dept_name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="dept_description" class="form-label">Description</label>
                        <textarea class="form-control" id="dept_description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter Département</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Department Details Modal -->
<div class="modal fade" id="departmentDetailsModal" tabindex="-1" aria-labelledby="departmentDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="departmentDetailsModalLabel">Détails du Département</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="departmentDetailsContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<!-- Assign Request Modal -->
<div class="modal fade" id="assignRequestModal" tabindex="-1" aria-labelledby="assignRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignRequestModalLabel">Assigner une Demande</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="assignRequestForm" method="post" action="../superadmin/assign_request.php">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <input type="hidden" name="request_id" id="assignRequestId">
                    
                    <div class="mb-3">
                        <label for="assign_user_id" class="form-label">Utilisateur à assigner *</label>
                        <select class="form-select" id="assign_user_id" name="user_id" required>
                            <option value="">Sélectionner un utilisateur</option>
                            <?php
                            $users = get_all_users(); // Get all users for assignment
                            foreach ($users as $user) {
                                echo "<option value='{$user['id']}'>{$user['username']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Assigner</button>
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
    
    // AJAX call to filter requests
    fetch('../superadmin/filter_requests.php', {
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

function deleteRequest(requestId) {
    showConfirmation('Êtes-vous sûr de vouloir supprimer cette demande ?', () => {
        fetch('../superadmin/delete_request.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `request_id=${requestId}`
        })
        .then(response => response.text())
        .then(data => {
            if (data === 'success') {
                filterRequests();
            } else {
                showError('Erreur lors de la suppression');
            }
        });
    });
}

function viewRequest(requestId) {
    currentRequestId = requestId;
    // Load request details via AJAX
    fetch('../superadmin/get_request_details.php', {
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

function assignRequest(requestId) {
    // Set the request ID for the modal
    document.getElementById('assignRequestId').value = requestId;
    // Show the assignment modal
    new bootstrap.Modal(document.getElementById('assignRequestModal')).show();
}

// Department management functions
function viewDepartment(deptId) {
    fetch('../superadmin/get_department.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `department_id=${deptId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const dept = data.department;
            const userCount = data.user_count;
            
            let content = `
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informations du département</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Nom:</strong></td><td>${dept.name}</td></tr>
                            <tr><td><strong>Description:</strong></td><td>${dept.description || 'Aucune description'}</td></tr>
                            <tr><td><strong>Créé le:</strong></td><td>${dept.created_at}</td></tr>
                            <tr><td><strong>Utilisateurs:</strong></td><td><span class="badge bg-info">${userCount} utilisateur(s)</span></td></tr>
                        </table>
                    </div>
                </div>
            `;
            
            document.getElementById('departmentDetailsContent').innerHTML = content;
            new bootstrap.Modal(document.getElementById('departmentDetailsModal')).show();
        } else {
            showError('Erreur lors du chargement des détails du département');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Erreur lors du chargement des détails du département');
    });
}

function editDepartment(deptId) {
    window.location.href = `../superadmin/edit_department.php?id=${deptId}`;
}

function deleteDepartment(deptId) {
    showConfirmation('Êtes-vous sûr de vouloir supprimer ce département ? Cette action est irréversible.', () => {
        fetch('../superadmin/delete_department.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `department_id=${deptId}`
        })
        .then(response => response.text())
        .then(data => {
            if (data === 'success') {
                showSuccess('Département supprimé avec succès');
                setTimeout(() => location.reload(), 1500);
            } else {
                showError('Erreur lors de la suppression du département');
            }
        });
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

// User management functions
let currentUserId = null;

function viewUser(userId) {
    currentUserId = userId;
    // Load user details via AJAX
    fetch('../superadmin/get_user.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `user_id=${userId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const user = data.user;
            // Display user details in modal
            const content = `
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informations de base</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Nom d'utilisateur:</strong></td><td>${user.username}</td></tr>
                            <tr><td><strong>Email:</strong></td><td>${user.email}</td></tr>
                            <tr><td><strong>Téléphone:</strong></td><td>${user.phone || 'Non renseigné'}</td></tr>
                            <tr><td><strong>Rôle:</strong></td><td><span class="badge bg-primary">${user.role}</span></td></tr>
                            <tr><td><strong>Statut:</strong></td><td><span class="badge ${user.is_active ? 'bg-success' : 'bg-danger'}">${user.is_active ? 'Actif' : 'Inactif'}</span></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Informations supplémentaires</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Département:</strong></td><td>${user.department_name || 'Non assigné'}</td></tr>
                            <tr><td><strong>Date de création:</strong></td><td>${user.created_at}</td></tr>
                            <tr><td><strong>Dernière modification:</strong></td><td>${user.updated_at}</td></tr>
                        </table>
                    </div>
                </div>
            `;
            document.getElementById('userDetailsContent').innerHTML = content;
            new bootstrap.Modal(document.getElementById('userDetailsModal')).show();
        } else {
            showError('Erreur lors du chargement des détails utilisateur');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Erreur lors du chargement des détails utilisateur');
    });
}

function editUser(userId) {
    // Redirect to edit user page or open modal
    window.location.href = `../superadmin/edit_user.php?id=${userId}`;
}

function toggleUserStatus(userId, currentStatus) {
    const action = currentStatus === '1' ? 'désactiver' : 'activer';
    showConfirmation(`Êtes-vous sûr de vouloir ${action} cet utilisateur ?`, () => {
        fetch('../superadmin/toggle_user_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `user_id=${userId}&status=${currentStatus === '1' ? '0' : '1'}`
        })
        .then(response => response.text())
        .then(data => {
            if (data === 'success') {
                showSuccess(`Utilisateur ${action} avec succès`);
                // Reload the page or refresh user list
                setTimeout(() => location.reload(), 1500);
            } else {
                showError('Erreur lors de la modification du statut');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Erreur lors de la modification du statut');
        });
    });
}

function deleteUser(userId) {
    showConfirmation('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.', () => {
        fetch('../superadmin/delete_user.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `user_id=${userId}`
        })
        .then(response => response.text())
        .then(data => {
            if (data === 'success') {
                showSuccess('Utilisateur supprimé avec succès');
                // Reload the page or refresh user list
                setTimeout(() => location.reload(), 1500);
            } else {
                showError('Erreur lors de la suppression de l\'utilisateur');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Erreur lors de la suppression de l\'utilisateur');
        });
    });
}

// Print function
let currentRequestId = null;

function printRequest(requestId) {
    if (requestId) {
        currentRequestId = requestId;
        window.open(`print_request_details.php?id=${requestId}`, '_blank');
    } else {
        showError('ID de demande manquant');
    }
}

// Handle assign request form submission
document.addEventListener('DOMContentLoaded', function() {
    const assignRequestForm = document.getElementById('assignRequestForm');
    if (assignRequestForm) {
        assignRequestForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            fetch('../superadmin/assign_request.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                if (data === 'success') {
                    showSuccess('Demande assignée avec succès');
                    bootstrap.Modal.getInstance(document.getElementById('assignRequestModal')).hide();
                    filterRequests();
                } else {
                    showError('Erreur lors de l\'assignation');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Erreur lors de l\'assignation');
            });
        });
    }
});

function finalValidation(requestId) {
    showConfirmation('Êtes-vous sûr de vouloir valider définitivement cette demande ? Tous les départements l\'ont approuvée.', () => {
        fetch('../superadmin/final_validation.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `request_id=${requestId}`
        })
        .then(response => response.text())
        .then(data => {
            if (data === 'success') {
                showSuccess('Demande validée définitivement avec succès');
                filterRequests();
            } else {
                showError('Erreur lors de la validation finale');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Erreur lors de la validation finale');
        });
    });
}
</script>

<?php include_once('request_details_modal.php'); ?>
<?php include_once('notification_system.php'); ?>
<?php include_once('footer.php'); ?>