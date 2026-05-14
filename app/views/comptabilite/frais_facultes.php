<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- En-tête de la page -->
    <div class="page-header mb-4 animate__animated animate__fadeIn">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2><i class="bi bi-currency-dollar me-2"></i>Frais des Facultés</h2>
                <p class="mb-0 opacity-90">Visualisation des frais configurés par les facultés</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=dashboard" class="btn btn-light">
                    <i class="bi bi-arrow-left me-2"></i>Retour au Dashboard
                </a>
            </div>
        </div>
    </div>
    
    <!-- Statistiques globales -->
    <div class="row g-4 mb-4 stagger-animation">
        <div class="col-md-4">
            <div class="card stats-card primary h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-building"></i></div>
                    <div class="stats-value text-primary"><?= count($statsFacultes) ?></div>
                    <div class="stats-label">Facultés</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card info h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-collection"></i></div>
                    <div class="stats-value text-info">
                        <?php 
                        $totalTypesFrais = 0;
                        foreach ($statsFacultes as $sf) {
                            $totalTypesFrais += $sf['nb_types_frais'];
                        }
                        echo $totalTypesFrais;
                        ?>
                    </div>
                    <div class="stats-label">Types de Frais</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card success h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-cash-stack"></i></div>
                    <div class="stats-value text-success">
                        <?php 
                        $totalMontant = 0;
                        foreach ($statsFacultes as $sf) {
                            $totalMontant += $sf['total_frais'];
                        }
                        echo number_format($totalMontant, 2);
                        ?> $
                    </div>
                    <div class="stats-label">Total des Frais</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filtres -->
    <div class="card mb-4 animate__animated animate__fadeIn">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filtres</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="<?= APP_URL ?>/index.php" class="row g-3">
                <input type="hidden" name="controller" value="comptabilite">
                <input type="hidden" name="action" value="fraisFacultes">
                
                <div class="col-md-3">
                    <label for="annee_id" class="form-label">Année Académique</label>
                    <select class="form-select" id="annee_id" name="annee_id">
                        <option value="">Toutes les années</option>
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
                
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-2"></i>Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Liste des frais par faculté -->
    <div class="card animate__animated animate__fadeIn">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list me-2"></i>Frais Configurés</h5>
            <span class="badge bg-primary">
                <?= count($frais) ?> frais(s)
            </span>
        </div>
        
        <div class="card-body p-0">
            <?php if (empty($frais)): ?>
            <div class="alert alert-info mb-0 border-0 rounded-0">
                <div class="text-center py-4">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    <p class="mb-0">Aucun frais trouvé pour les critères sélectionnés.</p>
                </div>
            </div>
            <?php else: ?>
            <div class="accordion" id="fraisAccordion">
                <?php $i = 0; ?>
                <?php foreach ($fraisOrganises as $faculteNom => $faculteData): ?>
                <?php $i++; ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button <?= $i > 1 ? 'collapsed' : '' ?>" type="button" 
                                data-bs-toggle="collapse" data-bs-target="#collapse<?= $i ?>">
                            <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                <span>
                                    <i class="bi bi-building me-2"></i>
                                    <strong><?= htmlspecialchars($faculteNom) ?></strong>
                                    <span class="badge bg-secondary ms-2"><?= htmlspecialchars($faculteData['sigle']) ?></span>
                                </span>
                            </div>
                        </button>
                    </h2>
                    <div id="collapse<?= $i ?>" class="accordion-collapse collapse <?= $i == 1 ? 'show' : '' ?>" 
                         data-bs-parent="#fraisAccordion">
                        <div class="accordion-body p-0">
                            <?php foreach ($faculteData['filieres'] as $filiereNom => $filiereData): ?>
                            <div class="border-bottom">
                                <div class="p-3 bg-light">
                                    <h6 class="mb-0">
                                        <i class="bi bi-collection me-2"></i>
                                        <?= htmlspecialchars($filiereNom) ?>
                                    </h6>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Promotion</th>
                                                <th>Type de Frais</th>
                                                <th>Montant</th>
                                                <th>Tranches</th>
                                                <th>Date Limite</th>
                                                <th>Description</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($filiereData['promotions'] as $promotionNom => $promotionData): ?>
                                            <?php foreach ($promotionData['frais'] as $fraisItem): ?>
                                            <tr>
                                                <td>
                                                    <strong><?= htmlspecialchars($promotionNom) ?></strong>
                                                    <?php if (isset($promotionData['niveau'])): ?>
                                                    <span class="badge bg-info ms-1">L<?= $promotionData['niveau'] ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= htmlspecialchars($fraisItem['type_frais_nom']) ?></td>
                                                <td class="text-end">
                                                    <strong class="text-primary"><?= number_format($fraisItem['montant'], 2) ?> $</strong>
                                                </td>
                                                <td class="text-center">
                                                    <?= $fraisItem['nombre_tranches'] ?? 1 ?>
                                                </td>
                                                <td>
                                                    <?= $fraisItem['date_limite'] ? date('d/m/Y', strtotime($fraisItem['date_limite'])) : '-' ?>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <?= htmlspecialchars($fraisItem['description'] ?? '-') ?>
                                                    </small>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Script pour la mise à jour dynamique des filières -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const faculteSelect = document.getElementById('faculte_id');
    const filiereSelect = document.getElementById('filiere_id');
    
    faculteSelect.addEventListener('change', function() {
        const faculteId = this.value;
        
        // Réinitialiser les filières
        filiereSelect.innerHTML = '<option value="">Toutes les filières</option>';
        filiereSelect.disabled = true;
        
        if (faculteId) {
            // Récupérer les filières via AJAX
            fetch('<?= APP_URL ?>/index.php?controller=api&action=getFilieres&faculte_id=' + faculteId)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.filieres.length > 0) {
                        data.filieres.forEach(function(filiere) {
                            const option = document.createElement('option');
                            option.value = filiere.id;
                            option.textContent = filiere.nom;
                            filiereSelect.appendChild(option);
                        });
                        filiereSelect.disabled = false;
                    }
                })
                .catch(error => console.error('Erreur:', error));
        }
    });
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>
