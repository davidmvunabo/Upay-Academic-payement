<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- En-tête de la page -->
    <div class="page-header mb-4 animate__animated animate__fadeIn">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2><i class="bi bi-currency-dollar me-2"></i>Gestion des Paiements</h2>
                <p class="mb-0 opacity-90">Suivi des paiements des étudiants</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="<?= APP_URL ?>/index.php?controller=faculte&action=dashboard" class="btn btn-light">
                    <i class="bi bi-arrow-left me-2"></i>Retour au Dashboard
                </a>
            </div>
        </div>
    </div>
    
    <!-- Statistiques des paiements -->
    <div class="row g-4 mb-4 stagger-animation">
        <div class="col-md-4">
            <div class="card stats-card warning h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-clock"></i></div>
                    <div class="stats-value text-warning"><?= $stats['en_attente'] ?? 0 ?></div>
                    <div class="stats-label">Paiements en Attente</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card success h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-check-circle"></i></div>
                    <div class="stats-value text-success"><?= $stats['valide'] ?? 0 ?></div>
                    <div class="stats-label">Paiements Validés</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stats-card danger h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-x-circle"></i></div>
                    <div class="stats-value text-danger"><?= $stats['rejete'] ?? 0 ?></div>
                    <div class="stats-label">Paiements Rejetés</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Barre de recherche et filtres -->
    <div class="card mb-4 animate__animated animate__fadeIn">
        <div class="card-body">
            <form method="GET" action="<?= APP_URL ?>/index.php" class="row g-3">
                <input type="hidden" name="controller" value="faculte">
                <input type="hidden" name="action" value="paiements">
                
                <div class="col-md-3">
                    <label for="matricule" class="form-label">Matricule Étudiant</label>
                    <input type="text" class="form-control" id="matricule" name="matricule" 
                           placeholder="Entrez le matricule..." value="<?= htmlspecialchars($_GET['matricule'] ?? '') ?>">
                </div>
                
                <div class="col-md-3">
                    <label for="statut" class="form-label">Statut</label>
                    <select class="form-select" id="statut" name="statut">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente" <?= isset($_GET['statut']) && $_GET['statut'] === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                        <option value="valide" <?= isset($_GET['statut']) && $_GET['statut'] === 'valide' ? 'selected' : '' ?>>Validé</option>
                        <option value="rejete" <?= isset($_GET['statut']) && $_GET['statut'] === 'rejete' ? 'selected' : '' ?>>Rejeté</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label for="filiere_id" class="form-label">Filière</label>
                    <select class="form-select" id="filiere_id" name="filiere_id">
                        <option value="">Toutes les filières</option>
                        <?php foreach ($filieres as $filiere): ?>
                        <option value="<?= $filiere['id'] ?>" 
                                <?= isset($_GET['filiere_id']) && $_GET['filiere_id'] == $filiere['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($filiere['nom']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label for="promotion_id" class="form-label">Promotion</label>
                    <select class="form-select" id="promotion_id" name="promotion_id">
                        <option value="">Toutes les promotions</option>
                        <?php 
                        // Charger les promotions pour la filière sélectionnée
                        $promotionModel = new FraisPromotion();
                        $promotions = [];
                        if (!empty($_GET['filiere_id'])) {
                            $promotions = $this->faculteModel->getPromotions($_GET['filiere_id']);
                        }
                        foreach ($promotions as $promotion): ?>
                        <option value="<?= $promotion['id'] ?>" 
                                <?= isset($_GET['promotion_id']) && $_GET['promotion_id'] == $promotion['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($promotion['nom']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label for="date_debut" class="form-label">Date Début</label>
                    <input type="date" class="form-control" id="date_debut" name="date_debut" 
                           value="<?= htmlspecialchars($_GET['date_debut'] ?? '') ?>">
                </div>
                
                <div class="col-md-4">
                    <label for="date_fin" class="form-label">Date Fin</label>
                    <input type="date" class="form-control" id="date_fin" name="date_fin" 
                           value="<?= htmlspecialchars($_GET['date_fin'] ?? '') ?>">
                </div>
                
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-2"></i>Rechercher
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Liste des paiements -->
    <div class="card animate__animated animate__fadeIn">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list me-2"></i>Liste des Paiements</h5>
            <span class="badge bg-primary">
                <?= count($paiements) ?> paiement(s)
            </span>
        </div>
        
        <div class="card-body p-0">
            <?php if (empty($paiements)): ?>
            <div class="alert alert-info mb-0 border-0 rounded-0">
                <div class="text-center py-4">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    <p class="mb-0">Aucun paiement trouvé<?= !empty($_GET['matricule']) ? ' pour le matricule ' . htmlspecialchars($_GET['matricule']) : '' ?>.</p>
                </div>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Étudiant</th>
                            <th>Type de Frais</th>
                            <th>Année Académique</th>
                            <th class="text-end">Montant</th>
                            <th class="text-center">Statut</th>
                            <th class="text-center">Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($paiements as $paiement): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($paiement['etudiant_nom']) ?></strong>
                                <br><small class="text-muted"><?= htmlspecialchars($paiement['matricule']) ?></small>
                            </td>
                            <td>
                                <?= htmlspecialchars($paiement['type_frais_nom']) ?>
                                <?php if (isset($paiement['type_frais_code']) && $paiement['type_frais_code'] === 'ACAD'): ?>
                                <span class="badge bg-warning text-dark ms-1" title="Réservé à la Comptabilité">
                                    <i class="bi bi-building"></i> Comptabilité
                                </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($paiement['annee_academique']) ?>
                            </td>
                            <td class="text-end">
                                <?= number_format($paiement['montant'], 2) ?> $
                            </td>
                            <td class="text-center">
                                <?php if ($paiement['statut'] === 'valide'): ?>
                                <span class="badge bg-success">Validé</span>
                                <?php elseif ($paiement['statut'] === 'rejete'): ?>
                                <span class="badge bg-danger">Rejeté</span>
                                <?php else: ?>
                                <span class="badge bg-warning text-dark">En attente</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?= date('d/m/Y', strtotime($paiement['created_at'])) ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= APP_URL ?>/index.php?controller=faculte&action=voirPaiement&id=<?= $paiement['id'] ?>" 
                                   class="btn btn-sm btn-outline-primary" title="Voir les détails">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if ($paiement['statut'] === 'en_attente'): ?>
                                <a href="<?= APP_URL ?>/index.php?controller=faculte&action=voirPaiement&id=<?= $paiement['id'] ?>&validation=true" 
                                   class="btn btn-sm btn-outline-success" title="Valider">
                                    <i class="bi bi-check"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'app/views/layouts/footer.php'; ?>