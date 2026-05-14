<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- En-tête de la page -->
    <div class="page-header mb-4 animate__animated animate__fadeIn">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2><i class="bi bi-search me-2"></i>Rechercher un Étudiant</h2>
                <p class="mb-0 opacity-90">Recherchez un étudiant par son matricule</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="<?= APP_URL ?>/index.php?controller=faculte&action=etudiants" class="btn btn-light">
                    <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                </a>
            </div>
        </div>
    </div>
    
    <!-- Barre de recherche -->
    <div class="card mb-4 animate__animated animate__fadeIn">
        <div class="card-body">
            <form method="GET" action="<?= APP_URL ?>/index.php" class="row g-3">
                <input type="hidden" name="controller" value="faculte">
                <input type="hidden" name="action" value="rechercherEtudiant">
                
                <div class="col-md-8">
                    <label for="matricule" class="form-label">Matricule de l'Étudiant</label>
                    <input type="text" class="form-control" id="matricule" name="matricule" 
                           placeholder="Entrez le matricule de l'étudiant..." 
                           value="<?= htmlspecialchars($matricule ?? '') ?>" required>
                </div>
                
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-2"></i>Rechercher
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Résultats de la recherche -->
    <?php if (!empty($matricule)): ?>
    <div class="card animate__animated animate__fadeIn">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list me-2"></i>Résultats de la Recherche</h5>
            <span class="badge bg-primary">
                <?= count($etudiants) ?> résultat(s) trouvé(s)
            </span>
        </div>
        
        <div class="card-body p-0">
            <?php if (empty($etudiants)): ?>
            <div class="alert alert-warning mb-0 border-0 rounded-0">
                <div class="text-center py-4">
                    <i class="bi bi-exclamation-triangle fs-1 d-block mb-2"></i>
                    <p class="mb-0">Aucun étudiant trouvé avec le matricule <strong><?= htmlspecialchars($matricule) ?></strong>.</p>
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
    <?php endif; ?>
</div>

<?php include 'app/views/layouts/footer.php'; ?>