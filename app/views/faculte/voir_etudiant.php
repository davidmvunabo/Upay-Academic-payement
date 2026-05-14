<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- En-tête de la page -->
    <div class="page-header mb-4 animate__animated animate__fadeIn">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2><i class="bi bi-person me-2"></i>Détails de l'Étudiant</h2>
                <p class="mb-0 opacity-90">Informations complètes sur l'étudiant</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="<?= APP_URL ?>/index.php?controller=faculte&action=etudiants" class="btn btn-light">
                    <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                </a>
            </div>
        </div>
    </div>
    
    <!-- Informations de l'étudiant -->
    <div class="card mb-4 animate__animated animate__fadeIn">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informations Personnelles</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 text-center">
                    <div class="student-avatar mb-3">
                        <i class="bi bi-person-circle fs-1 text-primary"></i>
                    </div>
                    <?php if ($etudiant['est_actif']): ?>
                    <span class="badge bg-success">Actif</span>
                    <?php else: ?>
                    <span class="badge bg-secondary">Inactif</span>
                    <?php endif; ?>
                    <?php if ($etudiant['est_bloque']): ?>
                    <span class="badge bg-danger ms-1">Bloqué</span>
                    <?php endif; ?>
                </div>
                <div class="col-md-9">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Matricule:</strong>
                            <p><?= htmlspecialchars($etudiant['matricule']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <strong>Nom Complet:</strong>
                            <p><?= htmlspecialchars($etudiant['nom_complet']) ?></p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Email:</strong>
                            <p><?= htmlspecialchars($etudiant['email']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <strong>Téléphone:</strong>
                            <p><?= htmlspecialchars($etudiant['telephone'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Filière:</strong>
                            <p><?= htmlspecialchars($etudiant['filiere_nom'] ?? 'N/A') ?></p>
                        </div>
                        <div class="col-md-6">
                            <strong>Promotion:</strong>
                            <p><?= htmlspecialchars($etudiant['promotion_nom'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Année Académique:</strong>
                            <p><?= htmlspecialchars($etudiant['annee_academique'] ?? 'N/A') ?></p>
                        </div>
                        <div class="col-md-6">
                            <strong>Date d'Inscription:</strong>
                            <p><?= date('d/m/Y', strtotime($etudiant['created_at'])) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Historique des paiements -->
    <div class="card animate__animated animate__fadeIn">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-currency-dollar me-2"></i>Historique des Paiements</h5>
            <span class="badge bg-primary">
                <?= count($paiements) ?> paiement(s)
            </span>
        </div>
        
        <div class="card-body p-0">
            <?php if (empty($paiements)): ?>
            <div class="alert alert-info mb-0 border-0 rounded-0">
                <div class="text-center py-4">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    <p class="mb-0">Aucun paiement trouvé pour cet étudiant.</p>
                </div>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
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
                                <strong><?= htmlspecialchars($paiement['type_frais_nom'] ?? 'N/A') ?></strong>
                                <br><small class="text-muted"><?= htmlspecialchars($paiement['type_frais_code'] ?? '') ?></small>
                            </td>
                            <td>
                                <?= htmlspecialchars($paiement['annee_academique'] ?? 'N/A') ?>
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