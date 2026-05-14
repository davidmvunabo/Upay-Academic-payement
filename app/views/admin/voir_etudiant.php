<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-person-circle me-2"></i>Profil Étudiant</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=admin&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=admin&action=etudiants">Étudiants</a></li>
                    <li class="breadcrumb-item active">Profil</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="<?= APP_URL ?>/index.php?controller=admin&action=etudiants" class="btn btn-outline-secondary me-2">
                <i class="bi bi-arrow-left me-1"></i>Retour
            </a>
            <button class="btn btn-warning btn-editer" data-bs-toggle="modal" data-bs-target="#editModal">
                <i class="bi bi-pencil me-1"></i>Modifier
            </button>
        </div>
    </div>

    <?php if (empty($etudiant)): ?>
    <div class="alert alert-danger animate__animated animate__shakeX">
        <i class="bi bi-exclamation-triangle me-2"></i>Étudiant introuvable.
    </div>
    <?php else: ?>
    
    <!-- Informations personnelles -->
    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="card h-100 animate__animated animate__fadeInLeft">
                <div class="card-body text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 120px; height: 120px;">
                        <i class="bi bi-person-circle text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h5 class="mb-1"><?= htmlspecialchars($etudiant['nom_complet']) ?></h5>
                    <p class="text-muted mb-3"><?= htmlspecialchars($etudiant['matricule']) ?></p>
                    
                    <div class="mb-3">
                        <?php if ($etudiant['est_actif'] === 1): ?>
                        <span class="badge bg-success fs-6 px-3 py-2">
                            <i class="bi bi-check-circle me-1"></i>Actif
                        </span>
                        <?php else: ?>
                        <span class="badge bg-danger fs-6 px-3 py-2">
                            <i class="bi bi-x-circle me-1"></i>Bloqué
                        </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <?php if ($etudiant['est_bloque'] === 1): ?>
                        <button type="button" class="btn btn-outline-success btn-debloquer" 
                                data-id="<?= $etudiant['id'] ?>" data-nom="<?= htmlspecialchars($etudiant['nom_complet']) ?>">
                            <i class="bi bi-unlock me-1"></i>Débloquer le compte
                        </button>
                        <?php else: ?>
                        <button type="button" class="btn btn-outline-warning btn-bloquer" 
                                data-id="<?= $etudiant['id'] ?>" data-nom="<?= htmlspecialchars($etudiant['nom_complet']) ?>">
                            <i class="bi bi-lock me-1"></i>Bloquer le compte
                        </button>
                        <?php endif; ?>
                        
                        <button type="button" class="btn btn-outline-danger btn-supprimer" 
                                data-id="<?= $etudiant['id'] ?>" data-nom="<?= htmlspecialchars($etudiant['nom_complet']) ?>">
                            <i class="bi bi-trash me-1"></i>Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card h-100 animate__animated animate__fadeInRight">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informations Personnelles</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted">Nom Complet</label>
                            <div class="fw-bold"><?= htmlspecialchars($etudiant['nom_complet']) ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Matricule</label>
                            <div class="fw-bold"><?= htmlspecialchars($etudiant['matricule']) ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Email</label>
                            <div class="fw-bold"><?= htmlspecialchars($etudiant['email']) ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Téléphone</label>
                            <div class="fw-bold"><?= htmlspecialchars($etudiant['telephone'] ?? 'Non renseigné') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date de Naissance</label>
                            <div class="fw-bold"><?= $etudiant['date_naissance'] ? date('d/m/Y', strtotime($etudiant['date_naissance'])) : 'Non renseigné' ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Sexe</label>
                            <div class="fw-bold"><?= htmlspecialchars($etudiant['sexe'] ?? 'Non renseigné') ?></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted">Adresse</label>
                            <div class="fw-bold"><?= htmlspecialchars($etudiant['adresse'] ?? 'Non renseignée') ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Date d'Inscription</label>
                            <div class="fw-bold"><?= date('d/m/Y H:i', strtotime($etudiant['created_at'])) ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Dernière Connexion</label>
                            <div class="fw-bold"><?= $etudiant['derniere_connexion'] ? date('d/m/Y H:i', strtotime($etudiant['derniere_connexion'])) : 'Jamais' ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations académiques -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card animate__animated animate__fadeInUp">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-mortarboard me-2"></i>Informations Académiques</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label text-muted">Faculté</label>
                            <div class="fw-bold">
                                <span class="badge bg-primary fs-6"><?= htmlspecialchars($etudiant['faculte_sigle']) ?></span>
                                <br><small class="text-muted"><?= htmlspecialchars($etudiant['faculte_nom']) ?></small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted">Filière</label>
                            <div class="fw-bold"><?= htmlspecialchars($etudiant['filiere_nom']) ?></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted">Promotion</label>
                            <div class="fw-bold"><?= htmlspecialchars($etudiant['promotion_nom']) ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Année Académique</label>
                            <div class="fw-bold"><?= htmlspecialchars($etudiant['annee_academique']) ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted">Niveau d'Études</label>
                            <div class="fw-bold"><?= htmlspecialchars($etudiant['promotion_nom']." ".$etudiant['filiere_nom'] ?? 'Non renseigné') ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Historique des paiements -->
    <div class="row g-4">
        <div class="col-12">
            <div class="card animate__animated animate__fadeInUp">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-credit-card me-2"></i>Historique des Paiements</h5>
                    <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=paiements" class="btn btn-sm btn-outline-primary">
                        Voir tout
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type de Frais</th>
                                    <th class="text-end">Montant</th>
                                    <th class="text-center">Statut</th>
                                    <th class="text-center">Preuve</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($paiements)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Aucun paiement enregistré
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($paiements as $paiement): ?>
                                <tr>
                                    <td><?= date('d/m/Y H:i', strtotime($paiement['created_at'])) ?></td>
                                    <td><?= htmlspecialchars($paiement['type_frais_nom']) ?></td>
                                    <td class="text-end"><?= number_format($paiement['montant'], 2) ?> $</td>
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
                                        <?php if ($paiement['fichier_bordereau']): ?>
                                        <a href="<?= APP_URL ?>/<?= $paiement['fichier_bordereau'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-file-earmark-image"></i>
                                        </a>
                                        <?php else: ?>
                                        <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-info btn-details" 
                                                    data-id="<?= $paiement['id'] ?>" title="Voir détails">
                                                <i class="bi bi-eye"></i>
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
    </div>
    
    <?php endif; ?>
</div>

<!-- Modal Modification -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Modifier l'Étudiant</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="<?= APP_URL ?>/index.php?controller=admin&action=modifierEtudiant&id=<?= $etudiant['id'] ?? '' ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nom Complet</label>
                            <input type="text" name="nom_complet" class="form-control" value="<?= htmlspecialchars($etudiant['nom_complet'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($etudiant['email'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Téléphone</label>
                            <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($etudiant['telephone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date de Naissance</label>
                            <input type="date" name="date_naissance" class="form-control" value="<?= $etudiant['date_naissance'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sexe</label>
                            <select name="sexe" class="form-select">
                                <option value="">Sélectionner</option>
                                <option value="M" <?= ($etudiant['sexe'] ?? '') === 'M' ? 'selected' : '' ?>>Masculin</option>
                                <option value="F" <?= ($etudiant['sexe'] ?? '') === 'F' ? 'selected' : '' ?>>Féminin</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Adresse</label>
                            <textarea name="adresse" class="form-control" rows="2"><?= htmlspecialchars($etudiant['adresse'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer mt-3">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check me-1"></i>Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Détails Paiement -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-receipt me-2"></i>Détails du Paiement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="paiementDetails">
                <!-- Les détails seront chargés ici via AJAX -->
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Bloquer étudiant
    document.querySelectorAll('.btn-bloquer').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Bloquer cet étudiant?',
                text: `Voulez-vous vraiment bloquer ${nom}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, bloquer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=bloquerEtudiant&id=' + id;
                }
            });
        });
    });
    
    // Débloquer étudiant
    document.querySelectorAll('.btn-debloquer').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Débloquer cet étudiant?',
                text: `Voulez-vous vraiment débloquer ${nom}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, débloquer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=debloquerEtudiant&id=' + id;
                }
            });
        });
    });
    
    // Supprimer étudiant
    document.querySelectorAll('.btn-supprimer').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Supprimer cet étudiant?',
                text: `Cette action est irréversible! ${nom} sera définitivement supprimé.`,
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=supprimerEtudiant&id=' + id;
                }
            });
        });
    });
    
    // Voir détails paiement
    document.querySelectorAll('.btn-details').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            
            // Charger les détails via AJAX
            fetch('<?= APP_URL ?>/index.php?controller=api&action=getPaiementDetails&id=' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const details = data.paiement;
                        let html = `
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <strong>Numéro Reçu:</strong><br>${details.numero_recu}
                                </div>
                                <div class="col-md-6">
                                    <strong>Montant:</strong><br>${parseFloat(details.montant).toFixed(2)} $
                                </div>
                                <div class="col-md-6">
                                    <strong>Type de Frais:</strong><br>${details.type_frais_nom}
                                </div>
                                <div class="col-md-6">
                                    <strong>Statut:</strong><br>
                                    <span class="badge bg-${details.statut === 'valide' ? 'success' : (details.statut === 'rejete' ? 'danger' : 'warning text-dark')}">
                                        ${details.statut.charAt(0).toUpperCase() + details.statut.slice(1)}
                                    </span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Date de Paiement:</strong><br>${new Date(details.created_at).toLocaleString('fr-FR')}
                                </div>
                                <div class="col-md-6">
                                    <strong>Numéro Transaction:</strong><br>${details.numero_transaction || 'Non renseigné'}
                                </div>
                                ${details.preuve_paiement ? `
                                <div class="col-12">
                                    <strong>Preuve de Paiement:</strong><br>
                                    <a href="<?= APP_URL ?>/${details.preuve_paiement}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-file-earmark-image me-1"></i>Voir la preuve
                                    </a>
                                </div>
                                ` : ''}
                            </div>
                        `;
                        document.getElementById('paiementDetails').innerHTML = html;
                        new bootstrap.Modal(document.getElementById('detailsModal')).show();
                    } else {
                        Swal.fire('Erreur', 'Impossible de charger les détails du paiement.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    Swal.fire('Erreur', 'Une erreur est survenue.', 'error');
                });
        });
    });
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>