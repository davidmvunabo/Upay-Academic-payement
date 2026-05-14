<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- En-tête de la page -->
    <div class="page-header mb-4 animate__animated animate__fadeIn">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2><i class="bi bi-currency-dollar me-2"></i>Configuration des Frais</h2>
                <p class="mb-0 opacity-90">Configurer les frais pour chaque promotion, filière et année académique</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=fraisFacultes" class="btn btn-outline-secondary">
                    <i class="bi bi-eye me-2"></i>Voir les frais configurés
                </a>
                <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=dashboard" class="btn btn-light">
                    <i class="bi bi-arrow-left me-2"></i>Retour au Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Messages -->
    <?php if (isset($error) && $error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <?php if (isset($success) && $success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Filtres et Sélection -->
    <div class="card mb-4 animate__animated animate__fadeIn">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Sélection</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="<?= APP_URL ?>/index.php" class="row g-3">
                <input type="hidden" name="controller" value="comptabilite">
                <input type="hidden" name="action" value="configurerFrais">
                
                <div class="col-md-3">
                    <label for="annee_id" class="form-label">Année Académique <span class="text-danger">*</span></label>
                    <select class="form-select" id="annee_id" name="annee_id" required>
                        <option value="">Sélectionner une année</option>
                        <?php foreach ($annees as $annee): ?>
                        <option value="<?= $annee['id'] ?>" 
                                <?= $anneeAcademiqueId == $annee['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($annee['annee']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label for="faculte_id" class="form-label">Faculté</label>
                    <select class="form-select" id="faculte_id" name="faculte_id">
                        <option value="">Toutes les facultés</option>
                        <?php foreach ($facultes as $faculte): ?>
                        <option value="<?= $faculte['id'] ?>" 
                                <?= $faculteId == $faculte['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($faculte['nom']) ?> (<?= htmlspecialchars($faculte['sigle']) ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label for="filiere_id" class="form-label">Filière</label>
                    <select class="form-select" id="filiere_id" name="filiere_id" <?= empty($filieres) ? 'disabled' : '' ?>>
                        <option value="">Toutes les filières</option>
                        <?php foreach ($filieres as $filiere): ?>
                        <option value="<?= $filiere['id'] ?>" 
                                <?= $filiereId == $filiere['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($filiere['nom']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label for="promotion_id" class="form-label">Promotion</label>
                    <select class="form-select" id="promotion_id" name="promotion_id" <?= empty($promotions) ? 'disabled' : '' ?>>
                        <option value="">Toutes les promotions</option>
                        <?php foreach ($promotions as $promotion): ?>
                        <option value="<?= $promotion['id'] ?>" 
                                <?= $promotionId == $promotion['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($promotion['nom']) ?> (L<?= $promotion['niveau'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i>Charger
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Formulaire d'ajout de frais -->
    <?php if ($promotionId && $anneeAcademiqueId): ?>
    <div class="card mb-4 animate__animated animate__fadeIn">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Ajouter un nouveau frais</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="<?= APP_URL ?>/index.php?controller=comptabilite&action=configurerFrais&annee_id=<?= $anneeAcademiqueId ?>&faculte_id=<?= $faculteId ?>&filiere_id=<?= $filiereId ?>&promotion_id=<?= $promotionId ?>" class="row g-3">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="promotion_id" value="<?= $promotionId ?>">
                <input type="hidden" name="annee_academique_id" value="<?= $anneeAcademiqueId ?>">
                
                <div class="col-md-3">
                    <label for="type_frais_id" class="form-label">Type de Frais <span class="text-danger">*</span></label>
                    <select class="form-select" id="type_frais_id" name="type_frais_id" required>
                        <option value="">Sélectionner un type</option>
                        <?php foreach ($typesFrais as $type): ?>
                        <option value="<?= $type['id'] ?>">
                            <?= htmlspecialchars($type['nom']) ?> (<?= htmlspecialchars($type['code']) ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label for="montant" class="form-label">Montant ($) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="montant" name="montant" 
                           step="0.01" min="0" placeholder="0.00" required>
                </div>
                
                <div class="col-md-2">
                    <label for="nombre_tranches" class="form-label">Nombre de Tranches</label>
                    <input type="number" class="form-control" id="nombre_tranches" name="nombre_tranches" 
                           min="1" max="12" value="1">
                </div>
                
                <div class="col-md-3">
                    <label for="date_limite" class="form-label">Date Limite</label>
                    <input type="date" class="form-control" id="date_limite" name="date_limite">
                </div>
                
                <div class="col-md-12">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" 
                              rows="2" placeholder="Description optionnelle..."></textarea>
                </div>
                
                <div class="col-12">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-2"></i>Enregistrer le frais
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Liste des frais existants -->
    <?php if ($promotionId && $anneeAcademiqueId): ?>
    <div class="card animate__animated animate__fadeIn">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list me-2"></i>Frais existants pour cette promotion</h5>
            <span class="badge bg-primary">
                <?= count($fraisExistants) ?> frais(s)
            </span>
        </div>
        
        <div class="card-body p-0">
            <?php if (empty($fraisExistants)): ?>
            <div class="alert alert-info mb-0 border-0 rounded-0">
                <div class="text-center py-4">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    <p class="mb-0">Aucun frais configuré pour cette promotion.</p>
                    <p class="text-muted">Utilisez le formulaire ci-dessus pour ajouter des frais.</p>
                </div>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Type de Frais</th>
                            <th>Montant</th>
                            <th>Tranches</th>
                            <th>Date Limite</th>
                            <th>Description</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fraisExistants as $frais): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($frais['type_frais_nom']) ?></strong>
                                <br><small class="text-muted"><?= htmlspecialchars($frais['type_frais_code']) ?></small>
                            </td>
                            <td class="text-end">
                                <strong class="text-primary"><?= number_format($frais['montant'], 2) ?> $</strong>
                            </td>
                            <td class="text-center">
                                <?= $frais['nombre_tranches'] ?? 1 ?>
                            </td>
                            <td>
                                <?= $frais['date_limite'] ? date('d/m/Y', strtotime($frais['date_limite'])) : '-' ?>
                            </td>
                            <td>
                                <small class="text-muted">
                                    <?= htmlspecialchars($frais['description'] ?? '-') ?>
                                </small>
                            </td>
                            <td class="text-end">
                                <form method="POST" action="<?= APP_URL ?>/index.php?controller=comptabilite&action=configurerFrais&annee_id=<?= $anneeAcademiqueId ?>&faculte_id=<?= $faculteId ?>&filiere_id=<?= $filiereId ?>&promotion_id=<?= $promotionId ?>" 
                                      style="display: inline;" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce frais?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="frais_id" value="<?= $frais['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Script pour la mise à jour dynamique des filières et promotions -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const faculteSelect = document.getElementById('faculte_id');
    const filiereSelect = document.getElementById('filiere_id');
    const promotionSelect = document.getElementById('promotion_id');
    
    // Données des filières et promotions
    const allFilieres = <?= json_encode($allFilieres) ?>;
    const allPromotions = <?= json_encode($allPromotions) ?>;
    
    // Mettre à jour les filières lors du changement de faculté
    faculteSelect.addEventListener('change', function() {
        const faculteId = this.value;
        
        // Réinitialiser les filières
        filiereSelect.innerHTML = '<option value="">Toutes les filières</option>';
        filiereSelect.disabled = true;
        
        // Réinitialiser les promotions
        promotionSelect.innerHTML = '<option value="">Toutes les promotions</option>';
        promotionSelect.disabled = true;
        
        if (faculteId) {
            // Filtrer les filières par facultad
            const filteredFilieres = allFilieres.filter(function(filiere) {
                return filiere.faculte_id == faculteId;
            });
            
            filteredFilieres.forEach(function(filiere) {
                const option = document.createElement('option');
                option.value = filiere.id;
                option.textContent = filiere.nom;
                filiereSelect.appendChild(option);
            });
            
            if (filteredFilieres.length > 0) {
                filiereSelect.disabled = false;
            }
        }
    });
    
    // Mettre à jour les promotions lors du changement de filière
    filiereSelect.addEventListener('change', function() {
        const filiereId = this.value;
        
        // Réinitialiser les promotions
        promotionSelect.innerHTML = '<option value="">Toutes les promotions</option>';
        promotionSelect.disabled = true;
        
        if (filiereId) {
            // Filtrer les promotions par filière
            const filteredPromotions = allPromotions.filter(function(promotion) {
                return promotion.filiere_id == filiereId;
            });
            
            filteredPromotions.forEach(function(promotion) {
                const option = document.createElement('option');
                option.value = promotion.id;
                option.textContent = promotion.nom + ' (L' + promotion.niveau + ')';
                promotionSelect.appendChild(option);
            });
            
            if (filteredPromotions.length > 0) {
                promotionSelect.disabled = false;
            }
        }
    });
    
    // Soumettre automatiquement le formulaire lors de la sélection d'une promotion
    promotionSelect.addEventListener('change', function() {
        if (this.value) {
            this.closest('form').submit();
        }
    });
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>
