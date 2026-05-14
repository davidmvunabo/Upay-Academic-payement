<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h1 class="h3 mb-1">
                <i class="bi bi-search me-2 text-primary"></i>Recherche Étudiant Avancée
            </h1>
            <p class="text-muted mb-0">Recherchez un étudiant et consultez son historique complet des paiements.</p>
        </div>
        
        <div class="d-flex gap-2">
            <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=dashboard" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Retour au Tableau de Bord
            </a>
        </div>
    </div>
    
    <!-- Formulaire de recherche -->
    <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeInDown">
        <div class="card-header bg-primary bg-opacity-10">
            <h5 class="mb-0">
                <i class="bi bi-search me-2 text-primary"></i>Rechercher un Étudiant
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="<?= APP_URL ?>/index.php" id="rechercheForm">
                <input type="hidden" name="controller" value="comptabilite">
                <input type="hidden" name="action" value="recherche">
                
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Matricule de l'étudiant</label>
                        <input type="text" name="matricule" class="form-control form-control-lg" 
                               value="<?= htmlspecialchars($matricule ?? '') ?>" 
                               placeholder="Entrez le matricule de l'étudiant..." required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-search me-2"></i>Rechercher
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <?php if (isset($error)): ?>
        <!-- Message d'erreur -->
        <div class="card border-0 shadow-sm animate__animated animate__fadeInUp">
            <div class="card-body text-center py-5">
                <i class="bi bi-exclamation-triangle fs-1 text-warning mb-3"></i>
                <h5 class="text-warning">Erreur de recherche</h5>
                <p class="text-muted"><?= htmlspecialchars($error) ?></p>
                <small class="text-muted">Veuillez vérifier le matricule et réessayer.</small>
            </div>
        </div>
    <?php elseif (!empty($etudiant)): ?>
        <!-- Informations de l'étudiant -->
        <div class="row g-4 mb-4 animate__animated animate__fadeInUp">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-info bg-opacity-10">
                        <h5 class="mb-0">
                            <i class="bi bi-person-circle me-2 text-info"></i>Informations Personnelles
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <div class="avatar-lg bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                <i class="bi bi-person fs-1 text-primary"></i>
                            </div>
                            <h5><?= htmlspecialchars($etudiant['nom_complet']) ?></h5>
                            <p class="text-muted"><?= htmlspecialchars($etudiant['matricule']) ?></p>
                        </div>
                        
                        <div class="row g-2">
                            <div class="col-12">
                                <small class="text-muted d-block">Email</small>
                                <span><?= htmlspecialchars($etudiant['email'] ?? 'Non renseigné') ?></span>
                            </div>
                            <div class="col-12">
                                <small class="text-muted d-block">Téléphone</small>
                                <span><?= htmlspecialchars($etudiant['telephone'] ?? 'Non renseigné') ?></span>
                            </div>
                            <div class="col-12">
                                <small class="text-muted d-block">Date d'inscription</small>
                                <span><?= date('d/m/Y', strtotime($etudiant['created_at'])) ?></span>
                            </div>
                            <div class="col-12">
                                <small class="text-muted d-block">Statut</small>
                                <span class="badge <?= ($etudiant['est_actif'] ?? 0) ? 'bg-success' : 'bg-danger' ?>">
                                    <?= ($etudiant['est_actif'] ?? 0) ? 'Actif' : 'Inactif' ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-success bg-opacity-10 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-timeline me-2 text-success"></i>Parcours Académique
                        </h5>
                        <div class="d-flex gap-2">
                            <?php if (!empty($historiqueComplet)): ?>
                            <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=exporterHistoriqueEtudiant&matricule=<?= urlencode($etudiant['matricule']) ?>" 
                               class="btn btn-sm btn-outline-success">
                                <i class="bi bi-download me-1"></i>Télécharger PDF
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#emailModal">
                                <i class="bi bi-envelope me-1"></i>Envoyer par Email
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (empty($historiqueComplet) || !is_array($historiqueComplet)): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-inbox fs-1 text-muted mb-2"></i>
                                <p class="text-muted">Aucun historique de paiement trouvé</p>
                                <small class="text-muted">L'étudiant n'a pas encore effectué de paiements ou son historique n'est pas encore configuré.</small>
                            </div>
                        <?php else: ?>
                            <!-- Timeline de l'historique -->
                            <div class="timeline">
                                <?php foreach ($historiqueComplet as $index => $historique): ?>
                                    <div class="timeline-item <?= $index === 0 ? 'active' : '' ?>">
                                        <div class="timeline-marker">
                                            <i class="bi bi-calendar-check"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <div class="card border-0 bg-light">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <h6 class="mb-0">
                                                            <i class="bi bi-building me-1 text-primary"></i>
                                                            <?= htmlspecialchars($historique['faculte_nom'] ?? 'N/A') ?>
                                                        </h6>
                                                        <span class="badge bg-primary"><?= htmlspecialchars($historique['annee_academique'] ?? 'N/A') ?></span>
                                                    </div>
                                                    
                                                    <div class="row g-3 mb-3">
                                                        <div class="col-md-4">
                                                            <small class="text-muted d-block">Filière</small>
                                                            <strong><?= htmlspecialchars($historique['filiere_nom'] ?? 'N/A') ?></strong>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <small class="text-muted d-block">Promotion</small>
                                                            <strong><?= htmlspecialchars($historique['promotion_nom'] ?? 'N/A') ?></strong>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <small class="text-muted d-block">Niveau</small>
                                                            <strong><?= htmlspecialchars($historique['promotion_niveau'] ?? 'N/A') ?></strong>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row g-3">
                                                        <div class="col-md-3">
                                                            <div class="text-center">
                                                                <h6 class="text-success mb-1"><?= intval($historique['nb_paiements_valides'] ?? 0) ?></h6>
                                                                <small class="text-muted">Paiements validés</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="text-center">
                                                                <h6 class="text-primary mb-1"><?= number_format(floatval($historique['montant_total_paye'] ?? 0), 2) ?> $</h6>
                                                                <small class="text-muted">Montant payé</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="text-center">
                                                                <h6 class="text-warning mb-1"><?= intval($historique['nb_paiements_en_attente'] ?? 0) ?></h6>
                                                                <small class="text-muted">En attente</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="text-center">
                                                                <h6 class="text-danger mb-1"><?= intval($historique['nb_paiements_rejetes'] ?? 0) ?></h6>
                                                                <small class="text-muted">Rejetés</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="mt-3">
                                                        <small class="text-muted">
                                                            <i class="bi bi-calendar me-1"></i>
                                                            Inscription : <?= date('d/m/Y', strtotime($historique['date_inscription'] ?? $historique['created_at'] ?? 'now')) ?>
                                                            <?php if (!empty($historique['date_fin'])): ?>
                                                                - <?= date('d/m/Y', strtotime($historique['date_fin'])) ?>
                                                            <?php else: ?>
                                                                (En cours)
                                                            <?php endif; ?>
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Détails des paiements par période -->
        <?php if (!empty($historiqueComplet) && is_array($historiqueComplet)): ?>
        <div class="row g-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-warning bg-opacity-10">
                        <h5 class="mb-0">
                            <i class="bi bi-receipt me-2 text-warning"></i>Détails des Paiements
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <?php foreach ($historiqueComplet as $historique): ?>
                            <div class="border-bottom">
                                <div class="p-3 bg-light">
                                    <h6 class="mb-0">
                                        <i class="bi bi-calendar3 me-2"></i>
                                        <?= htmlspecialchars($historique['annee_academique'] ?? 'N/A') ?> - 
                                        <?= htmlspecialchars($historique['faculte_nom'] ?? 'N/A') ?> - 
                                        <?= htmlspecialchars($historique['filiere_nom'] ?? 'N/A') ?> - 
                                        <?= htmlspecialchars($historique['promotion_nom'] ?? 'N/A') ?>
                                    </h6>
                                </div>
                                
                                <?php if (!empty($historique['paiements']) && is_array($historique['paiements'])): ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Type de Frais</th>
                                                    <th class="text-end">Montant</th>
                                                    <th>Statut</th>
                                                    <th>N° Reçu</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($historique['paiements'] as $paiement): ?>
                                                    <tr>
                                                        <td><?= date('d/m/Y', strtotime($paiement['created_at'] ?? 'now')) ?></td>
                                                        <td><?= htmlspecialchars($paiement['type_frais_nom'] ?? 'N/A') ?></td>
                                                        <td class="text-end">
                                                            <strong><?= number_format(floatval($paiement['montant'] ?? 0), 2) ?> $</strong>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $status = $paiement['statut'] ?? 'en_attente';
                                                            $statusClass = [
                                                                'en_attente' => 'bg-warning',
                                                                'valide' => 'bg-success',
                                                                'rejete' => 'bg-danger'
                                                            ][$status] ?? 'bg-secondary';
                                                            
                                                            $statusLabel = [
                                                                'en_attente' => 'En attente',
                                                                'valide' => 'Validé',
                                                                'rejete' => 'Rejeté'
                                                            ][$status] ?? ucfirst($status);
                                                            ?>
                                                            <span class="badge <?= $statusClass ?>"><?= $statusLabel ?></span>
                                                        </td>
                                                        <td>
                                                            <code class="small"><?= htmlspecialchars($paiement['numero_recu'] ?? 'N/A') ?></code>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="p-3 text-center text-muted">
                                        <i class="bi bi-inbox me-1"></i>Aucun paiement pour cette période
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
    <?php elseif (!empty($matricule) && empty($etudiant)): ?>
        <!-- Aucun étudiant trouvé -->
        <div class="card border-0 shadow-sm animate__animated animate__fadeInUp">
            <div class="card-body text-center py-5">
                <i class="bi bi-person-x fs-1 text-muted mb-3"></i>
                <h5 class="text-muted">Aucun étudiant trouvé</h5>
                <p class="text-muted">Vérifiez le matricule : <strong><?= htmlspecialchars($matricule) ?></strong></p>
                <small class="text-muted">Assurez-vous que le matricule est correct et que l'étudiant est bien enregistré dans le système.</small>
            </div>
        </div>
    <?php else: ?>
        <!-- État initial - aucune recherche effectuée -->
        <div class="card border-0 shadow-sm animate__animated animate__fadeInUp">
            <div class="card-body text-center py-5">
                <i class="bi bi-search fs-1 text-muted mb-3"></i>
                <h5 class="text-muted">Rechercher un Étudiant</h5>
                <p class="text-muted">Entrez un matricule pour consulter l'historique complet des paiements d'un étudiant.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Envoi par Email -->
<?php if (!empty($etudiant)): ?>
<div class="modal fade" id="emailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-envelope me-2"></i>Envoyer l'Historique par Email
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?controller=comptabilite&action=envoyerHistoriqueParEmail">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                <input type="hidden" name="matricule" value="<?= htmlspecialchars($etudiant['matricule']) ?>">
                
                <div class="modal-body">
                    <div class="alert alert-info">
                        <h6>Envoyer l'historique à :</h6>
                        <p class="mb-1"><strong>Étudiant :</strong> <?= htmlspecialchars($etudiant['nom_complet']) ?></p>
                        <p class="mb-0"><strong>Matricule :</strong> <?= htmlspecialchars($etudiant['matricule']) ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Adresse email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" 
                               value="<?= htmlspecialchars($etudiant['email'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-text">
                        Un fichier PDF contenant l'historique complet des paiements sera envoyé en pièce jointe.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-1"></i>Envoyer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
.timeline {
    position: relative;
    padding-left: 2rem;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 0.5rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 1.5rem;
}

.timeline-marker {
    position: absolute;
    left: -2rem;
    top: 0.5rem;
    width: 1rem;
    height: 1rem;
    border-radius: 50%;
    background: #fff;
    border: 2px solid #dee2e6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.5rem;
    color: #6c757d;
}

.timeline-item.active .timeline-marker {
    border-color: #0d6efd;
    background: #0d6efd;
    color: #fff;
}

.timeline-content {
    margin-left: 1rem;
}

.avatar-lg {
    width: 80px;
    height: 80px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus sur le champ de recherche au chargement
    const matriculeInput = document.querySelector('input[name="matricule"]');
    if (matriculeInput && !matriculeInput.value) {
        matriculeInput.focus();
    }
    
    // Validation du formulaire
    const form = document.getElementById('rechercheForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const matricule = matriculeInput.value.trim();
            if (!matricule) {
                e.preventDefault();
                matriculeInput.focus();
                matriculeInput.classList.add('is-invalid');
                return false;
            }
            matriculeInput.classList.remove('is-invalid');
        });
    }
    
    // Animation des éléments au scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observer tous les éléments avec animation
    document.querySelectorAll('.animate__animated').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>