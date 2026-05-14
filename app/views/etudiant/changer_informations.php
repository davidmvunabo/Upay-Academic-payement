<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-arrow-repeat me-2"></i>Changer d'Année/Promotion/Filière</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=etudiant&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Changer Informations</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="row g-4">
        <!-- Informations actuelles -->
        <div class="col-lg-4">
            <div class="card animate__animated animate__fadeInLeft">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informations Actuelles</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Année Académique</label>
                        <p class="text-muted"><?= htmlspecialchars($etudiant['annee_academique']) ?></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Faculté</label>
                        <p class="text-muted"><?= htmlspecialchars($etudiant['faculte_nom']) ?></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Filière</label>
                        <p class="text-muted"><?= htmlspecialchars($etudiant['filiere_nom']) ?></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Promotion</label>
                        <p class="text-muted"><?= htmlspecialchars($etudiant['promotion_nom']) ?></p>
                    </div>
                    
                    <!-- Statut de paiement -->
                    <div class="alert <?= $peutChanger ? 'alert-success' : 'alert-warning' ?>">
                        <h6 class="mb-2">
                            <i class="bi bi-<?= $peutChanger ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
                            Statut des Paiements
                        </h6>
                        <?php if ($peutChanger): ?>
                            <p class="mb-0 small">
                                <strong>Félicitations !</strong> Vous avez payé tous vos frais. 
                                Vous pouvez maintenant changer d'année académique, de promotion ou de filière.
                            </p>
                        <?php else: ?>
                            <p class="mb-0 small">
                                <strong>Attention !</strong> Vous devez payer tous vos frais avant de pouvoir 
                                changer d'année académique, de promotion ou de filière.
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Détail des frais actuels -->
            <?php if (!empty($fraisActuels)): ?>
            <div class="card mt-4 animate__animated animate__fadeInLeft" style="animation-delay: 0.2s;">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>État des Frais Actuels</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($fraisActuels as $frais): ?>
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="small"><?= htmlspecialchars($frais['type_frais_nom']) ?></strong>
                                <span class="badge bg-<?= $frais['reste_a_payer'] > 0 ? 'danger' : 'success' ?>">
                                    <?= $frais['reste_a_payer'] > 0 ? number_format($frais['reste_a_payer'], 2) . ' USD' : 'Payé' ?>
                                </span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-<?= $frais['reste_a_payer'] > 0 ? 'danger' : 'success' ?>" 
                                     style="width: <?= $frais['montant'] > 0 ? (($frais['montant_paye'] / $frais['montant']) * 100) : 0 ?>%">
                                </div>
                            </div>
                            <small class="text-muted">
                                <?= number_format($frais['montant_paye'], 2) ?> / <?= number_format($frais['montant'], 2) ?> USD
                            </small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Formulaire de changement -->
        <div class="col-lg-8">
            <div class="card animate__animated animate__fadeInRight">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-arrow-repeat me-2"></i>
                        Sélectionner les Nouvelles Informations
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!$peutChanger): ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Changement non autorisé :</strong> Vous devez d'abord payer tous vos frais 
                            avant de pouvoir effectuer un changement.
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="<?= APP_URL ?>/index.php?controller=etudiant&action=changerInformations" 
                          <?= !$peutChanger ? 'style="pointer-events: none; opacity: 0.6;"' : '' ?>>
                        
                        <div class="row g-3">
                            <!-- Nouvelle année académique -->
                            <div class="col-md-12">
                                <label class="form-label">Nouvelle Année Académique <span class="text-danger">*</span></label>
                                <select name="annee_academique_id" class="form-select" required>
                                    <option value="">Sélectionner une année académique</option>
                                    <?php foreach ($anneesAcademiques as $annee): ?>
                                        <option value="<?= $annee['id'] ?>" 
                                                <?= $annee['id'] == $etudiant['annee_academique_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($annee['annee']) ?>
                                            <?php if ($annee['est_active']): ?>
                                                <span class="badge bg-success ms-2">Actuelle</span>
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <!-- Nouvelle filière -->
                            <div class="col-md-6">
                                <label class="form-label">Nouvelle Filière <span class="text-danger">*</span></label>
                                <select name="filiere_id" class="form-select" required id="filiereSelect">
                                    <option value="">Sélectionner une filière</option>
                                    <?php foreach ($filieresDisponibles as $filiere): ?>
                                        <option value="<?= $filiere['id'] ?>" 
                                                <?= $filiere['id'] == $etudiant['filiere_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($filiere['nom']) ?> (<?= htmlspecialchars($filiere['code']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <!-- Nouvelle promotion -->
                            <div class="col-md-6">
                                <label class="form-label">Nouvelle Promotion <span class="text-danger">*</span></label>
                                <select name="promotion_id" class="form-select" required id="promotionSelect">
                                    <option value="">Sélectionner une promotion</option>
                                    <?php foreach ($promotionsDisponibles as $promotion): ?>
                                        <option value="<?= $promotion['id'] ?>" 
                                                <?= $promotion['id'] == $etudiant['promotion_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($promotion['nom']) ?> (Niveau <?= $promotion['niveau'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div id="promotionLoading" class="text-muted small mt-1" style="display: none;">
                                    <i class="bi bi-arrow-clockwise spinner-border spinner-border-sm me-1"></i>
                                    Chargement des promotions...
                                </div>
                            </div>
                        </div>
                        
                        <!-- Avertissement important -->
                        <div class="alert alert-info mt-4">
                            <h6 class="alert-heading">
                                <i class="bi bi-info-circle me-2"></i>
                                Information Importante
                            </h6>
                            <p class="mb-0">
                                En changeant d'année académique, de promotion ou de filière, vos frais actuels 
                                seront définitivement clos. Les nouveaux frais de la promotion/année sélectionnée 
                                seront applicables immédiatement.
                            </p>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex justify-content-between">
                            <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=profil" 
                               class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Retour au Profil
                            </a>
                            
                            <button type="submit" class="btn btn-primary" <?= !$peutChanger ? 'disabled' : '' ?>>
                                <i class="bi bi-check-lg me-1"></i>
                                Confirmer le Changement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filiereSelect = document.getElementById('filiereSelect');
    const promotionSelect = document.getElementById('promotionSelect');
    const promotionLoading = document.getElementById('promotionLoading');
    
    // Charger les promotions quand la filière change
    filiereSelect.addEventListener('change', function() {
        const filiereId = this.value;
        
        if (!filiereId) {
            promotionSelect.innerHTML = '<option value="">Sélectionner une promotion</option>';
            return;
        }
        
        // Afficher le chargement
        promotionLoading.style.display = 'block';
        promotionSelect.disabled = true;
        
        // Requête AJAX pour obtenir les promotions
        fetch(`<?= APP_URL ?>/index.php?controller=etudiant&action=getPromotions&filiere_id=${filiereId}`)
            .then(response => response.json())
            .then(data => {
                promotionLoading.style.display = 'none';
                promotionSelect.disabled = false;
                
                if (data.error) {
                    console.error('Erreur:', data.error);
                    return;
                }
                
                // Vider le select des promotions
                promotionSelect.innerHTML = '<option value="">Sélectionner une promotion</option>';
                
                // Ajouter les nouvelles promotions
                data.promotions.forEach(promotion => {
                    const option = document.createElement('option');
                    option.value = promotion.id;
                    option.textContent = `${promotion.nom} (Niveau ${promotion.niveau})`;
                    promotionSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Erreur lors du chargement des promotions:', error);
                promotionLoading.style.display = 'none';
                promotionSelect.disabled = false;
            });
    });
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>