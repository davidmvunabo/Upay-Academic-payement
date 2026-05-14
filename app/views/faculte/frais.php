<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-cash-stack me-2"></i>Configuration des Frais</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=faculte&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Frais</li>
                </ol>
            </nav>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFraisModal">
            <i class="bi bi-plus-lg me-1"></i>Nouveau Frais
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
    
    <!-- Filtres -->
    <div class="card mb-4 animate__animated animate__fadeInDown">
        <div class="card-body">
            <form method="GET" action="" class="row g-3 align-items-end">
                <input type="hidden" name="controller" value="faculte">
                <input type="hidden" name="action" value="frais">
                
                <div class="col-md-3">
                    <label class="form-label">Année Académique</label>
                    <select name="annee_id" class="form-select">
                        <option value="">Toutes</option>
                        <?php foreach ($annees as $a): ?>
                        <option value="<?= $a['id'] ?>" <?= ($anneeId ?? '') == $a['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['annee']) ?> <?= $a['est_active'] ? '(Active)' : '' ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Filière</label>
                    <select name="filiere_id" class="form-select" id="filterFiliere">
                        <option value="">Toutes les filières</option>
                        <?php foreach ($filieres as $f): ?>
                        <option value="<?= $f['id'] ?>" <?= ($_GET['filiere_id'] ?? '') == $f['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($f['nom']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Promotion</label>
                    <select name="promotion_id" class="form-select" id="filterPromotion">
                        <option value="">Toutes les promotions</option>
                        <?php foreach ($promotions as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= ($_GET['promotion_id'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nom']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel me-1"></i>Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Liste des frais -->
    <div class="card animate__animated animate__fadeInUp">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Liste des Frais Configurés</h5>
            <span class="badge bg-primary"><?= count($fraisExistants) ?> frais</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Type de Frais</th>
                            <th>Filière</th>
                            <th>Promotion</th>
                            <th>Année</th>
                            <th class="text-end">Montant</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($fraisExistants)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Aucun frais configuré
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($fraisExistants as $f): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($f['type_frais_nom']) ?></strong>
                                <?php if ($f['description']): ?>
                                <br><small class="text-muted"><?= htmlspecialchars($f['description']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($f['filiere_nom']) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($f['promotion_nom']) ?></span></td>
                            <td><?= htmlspecialchars($f['annee_academique']) ?></td>
                            <td class="text-end"><strong><?= number_format($f['montant'], 2) ?> $</strong></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-primary btn-modifier" 
                                            data-id="<?= $f['id'] ?>"
                                            data-type="<?= $f['type_frais_id'] ?>"
                                            data-montant="<?= $f['montant'] ?>"
                                            data-description="<?= htmlspecialchars($f['description'] ?? '') ?>"
                                            title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-supprimer" 
                                            data-id="<?= $f['id'] ?>"
                                            data-type="<?= htmlspecialchars($f['type_frais_nom']) ?>"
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
</div>

<!-- Modal Ajouter Frais -->
<div class="modal fade" id="addFraisModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-lg me-2"></i>Nouveau Frais</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?controller=faculte&action=ajouterFrais">
                <div class="modal-body">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Type de Frais <span class="text-danger">*</span></label>
                                <select name="type_frais_id" class="form-select" required>
                                    <option value="">-- Choisir --</option>
                                    <?php foreach ($typesFrais as $tf): ?>
                                    <option value="<?= $tf['id'] ?>"><?= htmlspecialchars($tf['nom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Année Académique <span class="text-danger">*</span></label>
                                <select name="annee_academique_id" class="form-select" required>
                                    <option value="">-- Choisir --</option>
                                    <?php foreach ($annees as $a): ?>
                                    <option value="<?= $a['id'] ?>" <?= $a['est_active'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($a['annee']) ?> <?= $a['est_active'] ? '(Active)' : '' ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Filière <span class="text-danger">*</span></label>
                                <select name="filiere_id" class="form-select" id="addFiliere" required>
                                    <option value="">-- Choisir --</option>
                                    <?php foreach ($filieres as $f): ?>
                                    <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Promotion <span class="text-danger">*</span></label>
                                <select name="promotion_id" class="form-select" id="addPromotion" required>
                                    <option value="">-- Choisir une filière d'abord --</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Montant (USD) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="montant" class="form-control" step="0.01" min="0" required>
                            <span class="input-group-text">$</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2" 
                                  placeholder="Description optionnelle..."></textarea>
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

<!-- Modal Modifier Frais -->
<div class="modal fade" id="editFraisModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Modifier Frais</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?controller=faculte&action=modifierFrais">
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    
                    <div class="mb-3">
                        <label class="form-label">Type de Frais <span class="text-danger">*</span></label>
                        <select name="type_frais_id" id="editType" class="form-select" required>
                            <?php foreach ($typesFrais as $tf): ?>
                            <option value="<?= $tf['id'] ?>"><?= htmlspecialchars($tf['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Montant (USD) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="montant" id="editMontant" class="form-control" step="0.01" min="0" required>
                            <span class="input-group-text">$</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="editDescription" class="form-control" rows="2"></textarea>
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
    // Ajout - Filière change
    const addFiliere = document.getElementById('addFiliere');
    const addPromotion = document.getElementById('addPromotion');
    
    addFiliere.addEventListener('change', function() {
        const filiereId = this.value;
        addPromotion.innerHTML = '<option value="">-- Choisir --</option>';
        
        if (filiereId) {
            fetch('<?= APP_URL ?>/index.php?controller=api&action=promotions&filiere_id=' + filiereId)
                .then(response => response.json())
                .then(data => {
                    data.forEach(p => {
                        addPromotion.innerHTML += `<option value="${p.id}">${p.nom}</option>`;
                    });
                })
                .catch(error => {
                    console.error('Erreur:', error);
                });
        }
    });
    
    // Modifier frais
    document.querySelectorAll('.btn-modifier').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('editId').value = this.dataset.id;
            document.getElementById('editType').value = this.dataset.type;
            document.getElementById('editMontant').value = this.dataset.montant;
            document.getElementById('editDescription').value = this.dataset.description;
            new bootstrap.Modal(document.getElementById('editFraisModal')).show();
        });
    });
    
    // Supprimer frais
    document.querySelectorAll('.btn-supprimer').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const type = this.dataset.type;
            
            Swal.fire({
                title: 'Supprimer ce frais?',
                text: `Voulez-vous vraiment supprimer les frais de type "${type}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=faculte&action=supprimerFrais&id=' + id;
                }
            });
        });
    });
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>
