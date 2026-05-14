<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-layers me-2"></i>Gestion des Promotions</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=faculte&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=faculte&action=filieres">Filières</a></li>
                    <li class="breadcrumb-item active">Promotions</li>
                </ol>
            </nav>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPromotionModal">
            <i class="bi bi-plus-lg me-1"></i>Nouvelle Promotion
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
    
    <!-- Sélection de filière -->
    <div class="card mb-4 animate__animated animate__fadeInDown">
        <div class="card-body">
            <form method="GET" action="" class="row g-3 align-items-end">
                <input type="hidden" name="controller" value="faculte">
                <input type="hidden" name="action" value="promotions">
                
                <div class="col-md-6">
                    <label class="form-label">Sélectionner une Filière</label>
                    <select name="filiere_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Choisir une filière --</option>
                        <?php foreach ($filieres as $f): ?>
                        <option value="<?= $f['id'] ?>" <?= ($filiereId ?? '') == $f['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($f['nom']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
        </div>
    </div>
    
    <?php if ($filiereId): ?>
    <!-- Liste des promotions -->
    <div class="card animate__animated animate__fadeInUp">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-list-ul me-2"></i>
                Promotions - <?= htmlspecialchars($filiereNom) ?>
            </h5>
            <span class="badge bg-primary"><?= count($promotions) ?> promotion(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th class="text-center">Niveau</th>
                            <th class="text-center">Création</th>
                            <th class="text-center">update</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($promotions)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Aucune promotion pour cette filière
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($promotions as $p): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($p['nom']) ?></strong></td>
                            <td class="text-center">
                                <span class="badge bg-info">Niveau <?= $p['niveau'] ?? 1 ?></span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success"><?= $p['created_at'] ?? 0 ?></span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning"><?= $p['updated_at'] ?? 0 ?></span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= APP_URL ?>/index.php?controller=faculte&action=frais&promotion_id=<?= $p['id'] ?>" 
                                       class="btn btn-outline-info" title="Configurer les frais">
                                        <i class="bi bi-cash-stack"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-primary btn-modifier" 
                                            data-id="<?= $p['id'] ?>" 
                                            data-nom="<?= htmlspecialchars($p['nom']) ?>"
                                            data-niveau="<?= $p['niveau'] ?? 1 ?>"
                                            title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-supprimer" 
                                            data-id="<?= $p['id'] ?>" 
                                            data-nom="<?= htmlspecialchars($p['nom']) ?>"
                                            title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="card animate__animated animate__fadeInUp">
        <div class="card-body text-center py-5">
            <i class="bi bi-arrow-up-circle fs-1 text-muted d-block mb-3"></i>
            <h5 class="text-muted">Sélectionnez une filière</h5>
            <p class="text-muted">Choisissez une filière ci-dessus pour voir et gérer ses promotions.</p>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Ajouter Promotion -->
<div class="modal fade" id="addPromotionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-lg me-2"></i>Nouvelle Promotion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?controller=faculte&action=ajouterPromotion">
                <div class="modal-body">
                    
                    <div class="mb-3">
                        <label class="form-label">Filière <span class="text-danger">*</span></label>
                        <select name="filiere_id" class="form-select" required>
                            <option value="">-- Choisir --</option>
                            <?php foreach ($filieres as $f): ?>
                            <option value="<?= $f['id'] ?>" <?= ($filiereId ?? '') == $f['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($f['nom']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nom de la Promotion <span class="text-danger">*</span></label>
                        <input type="text" name="nom" class="form-control" required
                               placeholder="Ex: L1, L2, L3, M1, M2">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Niveau <span class="text-danger">*</span></label>
                        <select name="niveau" class="form-select" required>
                            <option value="1">Niveau 1 (L1)</option>
                            <option value="2">Niveau 2 (L2)</option>
                            <option value="3">Niveau 3 (L3)</option>
                            <option value="4">Niveau 4 (M1)</option>
                            <option value="5">Niveau 5 (M2)</option>
                        </select>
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

<!-- Modal Modifier Promotion -->
<div class="modal fade" id="editPromotionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Modifier Promotion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?controller=faculte&action=modifierPromotion">
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    <input type="hidden" name="filiere_id" value="<?= $filiereId ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Nom de la Promotion <span class="text-danger">*</span></label>
                        <input type="text" name="nom" id="editNom" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Niveau <span class="text-danger">*</span></label>
                        <select name="niveau" id="editNiveau" class="form-select" required>
                            <option value="1">Niveau 1 (L1)</option>
                            <option value="2">Niveau 2 (L2)</option>
                            <option value="3">Niveau 3 (L3)</option>
                            <option value="4">Niveau 4 (M1)</option>
                            <option value="5">Niveau 5 (M2)</option>
                        </select>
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
    // Modifier promotion
    document.querySelectorAll('.btn-modifier').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('editId').value = this.dataset.id;
            document.getElementById('editNom').value = this.dataset.nom;
            document.getElementById('editNiveau').value = this.dataset.niveau;
            new bootstrap.Modal(document.getElementById('editPromotionModal')).show();
        });
    });
    
    // Supprimer promotion
    document.querySelectorAll('.btn-supprimer').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Supprimer cette promotion?',
                text: `Voulez-vous vraiment supprimer "${nom}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=faculte&action=supprimerPromotion&id=' + id + '&filiere_id=<?= $filiereId ?>';
                }
            });
        });
    });
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>
