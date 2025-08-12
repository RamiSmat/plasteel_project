<?php
include_once('../includes/session.php');
include_once('../includes/functions.php');
check_login('SUPERADMIN');

$departments = get_departments();
?>

<form method="post" action="../superadmin/create_request.php" class="needs-validation" novalidate>
    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
    
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="project_name" class="form-label">Référence du Projet *</label>
                <input type="text" class="form-control" id="project_name" name="project_name" required>
                <div class="invalid-feedback">Veuillez saisir la référence du projet.</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="client_name" class="form-label">Désignation *</label>
                <input type="text" class="form-control" id="client_name" name="client_name" required>
                <div class="invalid-feedback">Veuillez saisir la désignation.</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="part_number" class="form-label">Numéro de Pièce</label>
                <input type="text" class="form-control" id="part_number" name="part_number">
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="annual_quantity" class="form-label">Volume Annuel</label>
                <input type="text" class="form-control" id="annual_quantity" name="annual_quantity" placeholder="ex: 10000 pièces">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="material_type" class="form-label">Matière Première</label>
                <input type="text" class="form-control" id="material_type" name="material_type" placeholder="ex: PP, PE, ABS">
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="mold_type" class="form-label">Type de Moule</label>
                <input type="text" class="form-control" id="mold_type" name="mold_type" placeholder="ex: 2 empreintes, 4 empreintes">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="machine_tonnage" class="form-label">Tonnage Machine</label>
                <input type="text" class="form-control" id="machine_tonnage" name="machine_tonnage" placeholder="ex: 150 tonnes">
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="admin_comments" class="form-label">Commentaires Administrateur</label>
                <textarea class="form-control" id="admin_comments" name="admin_comments" rows="3" placeholder="Commentaires ou instructions..."></textarea>
                <div class="form-text">Remarque: la demande sera envoyée automatiquement à tous les départements.</div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between">
        <button type="button" class="btn btn-secondary" onclick="clearForm()">Effacer le Formulaire</button>
        <div>
            <button type="submit" class="btn btn-primary">Créer la Demande</button>
        </div>
    </div>
</form>

<script>
// Form validation
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        Array.prototype.forEach.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

function clearForm() {
    if (typeof showConfirmation === 'function') {
        showConfirmation('Êtes-vous sûr de vouloir effacer tous les champs ?', function() {
            doClear();
        });
    } else if (confirm('Êtes-vous sûr de vouloir effacer tous les champs ?')) {
        doClear();
    }
}

function doClear() {
    document.getElementById('project_name').value = '';
    document.getElementById('client_name').value = '';
    document.getElementById('part_number').value = '';
    document.getElementById('annual_quantity').value = '';
    document.getElementById('material_type').value = '';
    document.getElementById('mold_type').value = '';
    document.getElementById('machine_tonnage').value = '';
    document.getElementById('admin_comments').value = '';
}
</script> 