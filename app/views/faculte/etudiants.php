<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- En-tête de la page -->
    <div class="page-header mb-4 animate__animated animate__fadeIn">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2><i class="bi bi-people me-2"></i>Liste des Étudiants</h2>
                <p class="mb-0 opacity-90">Gestion des étudiants inscrits dans votre faculté</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="<?= APP_URL ?>/index.php?controller=faculte&action=importerEtudiants" class="btn btn-success me-2">
                    <i class="bi bi-upload me-2"></i>Importer des Étudiants
                </a>
                <a href="<?= APP_URL ?>/index.php?controller=faculte&action=dashboard" class="btn btn-light">
                    <i class="bi bi-arrow-left me-2"></i>Retour au Dashboard
                </a>
            </div>
        </div>
    </div>
    
    <!-- Barre de recherche -->
    <div class="card mb-4 animate__animated animate__fadeIn">
        <div class="card-body">
            <form method="GET" action="<?= APP_URL ?>/index.php" class="row g-3">
                <input type="hidden" name="controller" value="faculte">
                <input type="hidden" name="action" value="etudiants">
                
                <div class="col-md-4">
                    <label for="matricule" class="form-label">Rechercher par matricule</label>
                    <input type="text" class="form-control" id="matricule" name="matricule" 
                           placeholder="Entrez le matricule..." value="<?= htmlspecialchars($_GET['matricule'] ?? '') ?>">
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
                
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-2"></i>Rechercher
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Liste des étudiants -->
    <div class="card animate__animated animate__fadeIn">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list me-2"></i>Étudiants Inscrits</h5>
            <span class="badge bg-primary">
                <?= count($etudiants) ?> étudiant(s)
            </span>
        </div>
        
        <div class="card-body p-0">
            <?php if (empty($etudiants)): ?>
            <div class="alert alert-info mb-0 border-0 rounded-0">
                <div class="text-center py-4">
                    <i class="bi bi-info-circle fs-1 d-block mb-2"></i>
                    <p class="mb-0">Aucun étudiant trouvé<?= !empty($_GET['matricule']) ? ' pour le matricule ' . htmlspecialchars($_GET['matricule']) : '' ?>.</p>
                </div>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Matricule</th>
                            <th>Nom Complet</th>
                            <th>Filière</th>
                            <th>Promotion</th>
                            <th>Année Académique</th>
                            <th class="text-center">Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($etudiants as $etudiant): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($etudiant['matricule']) ?></strong>
                            </td>
                            <td>
                                <?= htmlspecialchars($etudiant['nom_complet']) ?><br>
                                <small class="text-muted"><?= htmlspecialchars($etudiant['email']) ?></small>
                            </td>
                            <td>
                                <?= htmlspecialchars($etudiant['filiere_nom'] ?? 'N/A') ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($etudiant['promotion_nom'] ?? 'N/A') ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($etudiant['annee_academique'] ?? 'N/A') ?>
                            </td>
                            <td class="text-center">
                                <?php if ($etudiant['est_actif']): ?>
                                <span class="badge bg-success">Actif</span>
                                <?php else: ?>
                                <span class="badge bg-secondary">Inactif</span>
                                <?php endif; ?>
                                <?php if ($etudiant['est_bloque']): ?>
                                <span class="badge bg-danger ms-1">Bloqué</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= APP_URL ?>/index.php?controller=faculte&action=voirEtudiant&id=<?= $etudiant['id'] ?>" 
                                   class="btn btn-sm btn-outline-primary" title="Voir les détails">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= APP_URL ?>/index.php?controller=faculte&action=paiements&matricule=<?= $etudiant['matricule'] ?>" 
                                   class="btn btn-sm btn-outline-success" title="Voir les paiements">
                                    <i class="bi bi-currency-dollar"></i>
                                </a>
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