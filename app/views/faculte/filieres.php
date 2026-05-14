<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-diagram-3 me-2"></i>Gestion des Filières</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=faculte&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Filières</li>
                </ol>
            </nav>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFiliereModal">
            <i class="bi bi-plus-lg me-1"></i>Nouvelle Filière
        </button>
    </div>
    
    <!-- Messages flash -->
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
            <?= $_SESSION['flash']['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
    
    <!-- Liste des filières -->
    <div class="row g-4">
        <?php if (empty($filieres)): ?>
        <div class="col-12">
            <div class="card animate__animated animate__fadeInUp">
                <div class="card-body text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                    <h5 class="text-muted">Aucune filière enregistrée</h5>
                    <p class="text-muted">Commencez par créer une filière pour votre faculté.</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFiliereModal">
                        <i class="bi bi-plus-lg me-1"></i>Créer une Filière
                    </button>
                </div>
            </div>
        </div>
        <?php else: ?>
        <?php foreach ($filieres as $f): ?>
        <div class="col-md-6 col-lg-4 animate__animated animate__fadeInUp">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><?= htmlspecialchars($f['nom']) ?></h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item btn-modifier" href="#" 
                                   data-id="<?= $f['id'] ?>" 
                                   data-nom="<?= htmlspecialchars($f['nom']) ?>"
                                   data-code="<?= htmlspecialchars($f['code'] ?? '') ?>">
                                    <i class="bi bi-pencil me-2"></i>Modifier
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item text-danger btn-supprimer" href="#" 
                                   data-id="<?= $f['id'] ?>" 
                                   data-nom="<?= htmlspecialchars($f['nom']) ?>">
                                    <i class="bi bi-trash me-2"></i>Supprimer
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Code:</span>
                        <span class="badge bg-secondary"><?= htmlspecialchars($f['code'] ?? 'N/A') ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Promotions:</span>
                        <span class="badge bg-primary"><?= $f['nb_promotions'] ?? 0 ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Étudiants:</span>
                        <span class="badge bg-success"><?= $f['nb_etudiants'] ?? 0 ?></span>
                    </div>
                    
                    <hr>
                    
                    <h6 class="mb-3">Promotions</h6>
                    <?php if (empty($f['promotions'])): ?>
                    <p class="text-muted small">Aucune promotion</p>
                    <?php else: ?>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($f['promotions'] as $p): ?>
                        <span class="badge bg-secondary"><?= htmlspecialchars($p['nom']) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <a href="<?= APP_URL ?>/index.php?controller=faculte&action=promotions&filiere_id=<?= $f['id'] ?>" 
                       class="btn btn-sm btn-outline-primary w-100">
                        <i class="bi bi-gear me-1"></i>Gérer les Promotions
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Ajouter Filière -->
<div class="modal fade" id="addFiliereModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-lg me-2"></i>Nouvelle Filière</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?controller=faculte&action=filieres">
                <div class="modal-body">
                    
                    <div class="mb-3">
                        <label class="form-label">Nom de la Filière <span class="text-danger">*</span></label>
                        <input type="text" name="nom" class="form-control" required
                               placeholder="Ex: Informatique de Gestion">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Code de la Filière <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" required
                               placeholder="Ex: IG" maxlength="10">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Modifier Filière -->
<div class="modal fade" id="editFiliereModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Modifier Filière</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?controller=faculte&action=modifierFiliere">
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    
                    <div class="mb-3">
                        <label class="form-label">Nom de la Filière <span class="text-danger">*</span></label>
                        <input type="text" name="nom" id="editNom" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Code de la Filière <span class="text-danger">*</span></label>
                        <input type="text" name="code" id="editCode" class="form-control" required 
                               placeholder="Ex: IG" maxlength="10">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modifier filière
    document.querySelectorAll('.btn-modifier').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('editId').value = this.dataset.id;
            document.getElementById('editNom').value = this.dataset.nom;
            document.getElementById('editCode').value = this.dataset.code;
            new bootstrap.Modal(document.getElementById('editFiliereModal')).show();
        });
    });
    
    // Supprimer filière
    document.querySelectorAll('.btn-supprimer').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Supprimer cette filière?',
                text: `Voulez-vous vraiment supprimer "${nom}"? Cette action supprimera également toutes les promotions associées.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=faculte&action=supprimerFiliere&id=' + id;
                }
            });
        });
    });
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>
