<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-person-check me-2"></i>Validation des Comptes</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=admin&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Comptes</li>
                </ol>
            </nav>
        </div>
    </div>

    </div>
    <!-- Tabs -->
    <ul class="nav nav-tabs mb-4 animate__animated animate__fadeInDown" id="comptesTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="facultes-tab" data-bs-toggle="tab" data-bs-target="#facultes" type="button">
                <i class="bi bi-building me-1"></i>Facultés
                <?php
                $facultes = $facultesPending;
                $facultesEnAttente = $facultes;
                if (count($facultesEnAttente) > 0): ?>
                <span class="badge bg-warning text-dark"><?= count($facultesEnAttente) ?></span>
                <?php endif; ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="comptabilites-tab" data-bs-toggle="tab" data-bs-target="#comptabilites" type="button">
                <i class="bi bi-calculator me-1"></i>Comptabilités
                <?php
                $comptabilites = $comptabilitesPending;
                $comptabilitesEnAttente = $comptabilites;
                if (count($comptabilitesEnAttente) > 0): ?>
                <span class="badge bg-warning text-dark"><?= count($comptabilitesEnAttente) ?></span>
                <?php endif; ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="etudiants-tab" data-bs-toggle="tab" data-bs-target="#etudiants" type="button">
                <i class="bi bi-people me-1"></i>Étudiants
                <?php
                $etudiants = $etudiantsPending;
                $etudiantsEnAttente = $etudiants;
                if (count($etudiantsEnAttente) > 0): ?>
                <span class="badge bg-warning text-dark"><?= count($etudiantsEnAttente) ?></span>
                <?php endif; ?>
            </button>
        </li>
    </ul>
    
    <div class="tab-content" id="comptesTabContent">
        <!-- Facultés -->
        <div class="tab-pane fade show active" id="facultes" role="tabpanel">
            <div class="card animate__animated animate__fadeInUp">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-building me-2"></i>Comptes Facultés</h5>
                    <span class="badge bg-primary"><?= count($facultes) ?> compte(s)</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="facultesTable">
                            <thead>
                                <tr>
                                    <th>Sigle</th>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Date Création</th>
                                    <th class="text-center">Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($facultes)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Aucun compte faculté
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($facultes as $f): ?>
                                <tr class="<?= $f['est_valide'] === 'en_attente' ? 'table-warning' : '' ?>">
                                    <td><strong><?= htmlspecialchars($f['sigle']) ?></strong></td>
                                    <td><?= htmlspecialchars($f['nom']) ?></td>
                                    <td><?= htmlspecialchars($f['email']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($f['created_at'])) ?></td>
                                    <td class="text-center">
                                        <?php if ($f['est_actif'] === 'actif'): ?>
                                        <span class="badge bg-success">Actif</span>
                                        <?php elseif ($f['est_actif'] === 'bloque'): ?>
                                        <span class="badge bg-danger">Bloqué</span>
                                        <?php else: ?>
                                        <span class="badge bg-warning text-dark">En attente</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <?php if ($f['est_valide'] === 'en_attente'): ?>
                                            <button type="button" class="btn btn-success btn-valider-faculte" 
                                                    data-id="<?= $f['id'] ?>" data-nom="<?= htmlspecialchars($f['nom']) ?>"
                                                    title="Valider">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-rejeter-faculte" 
                                                    data-id="<?= $f['id'] ?>" data-nom="<?= htmlspecialchars($f['nom']) ?>"
                                                    title="Rejeter">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                            <?php elseif ($f['est_actif'] === 'actif'): ?>
                                            <button type="button" class="btn btn-outline-warning btn-bloquer-faculte" 
                                                    data-id="<?= $f['id'] ?>" data-nom="<?= htmlspecialchars($f['nom']) ?>"
                                                    title="Bloquer">
                                                <i class="bi bi-lock"></i>
                                            </button>
                                            <?php else: ?>
                                            <button type="button" class="btn btn-outline-success btn-debloquer-faculte" 
                                                    data-id="<?= $f['id'] ?>" data-nom="<?= htmlspecialchars($f['nom']) ?>"
                                                    title="Débloquer">
                                                <i class="bi bi-unlock"></i>
                                            </button>
                                            <?php endif; ?>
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
        <!-- Étudiants -->
        <div class="tab-pane fade" id="etudiants" role="tabpanel">
            <div class="card animate__animated animate__fadeInUp">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-people me-2"></i>Comptes Étudiants</h5>
                    <span class="badge bg-primary"><?= count($etudiantsPending) ?> compte(s)</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="etudiantsTable">
                            <thead>
                                <tr>
                                    <th>Matricule</th>
                                    <th>Nom Complet</th>
                                    <th>Email</th>
                                    <th>Faculté</th>
                                    <th>Filière</th>
                                    <th>Promotion</th>
                                    <th>Date Création</th>
                                    <th class="text-center">Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($etudiantsPending)): ?>
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Aucun compte étudiant en attente
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($etudiantsPending as $e): ?>
                                <tr class="table-warning">
                                    <td><strong><?= htmlspecialchars($e['matricule']) ?></strong></td>
                                    <td><?= htmlspecialchars($e['nom_complet']) ?></td>
                                    <td><?= htmlspecialchars($e['email']) ?></td>
                                    <td><?= htmlspecialchars($e['faculte_sigle']) ?></td>
                                    <td><?= htmlspecialchars($e['filiere_code']) ?></td>
                                    <td><?= htmlspecialchars($e['promotion_nom']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($e['created_at'])) ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark">En attente</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-success btn-valider-etudiant" 
                                                    data-id="<?= $e['id'] ?>" data-nom="<?= htmlspecialchars($e['nom_complet']) ?>"
                                                    title="Valider">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-rejeter-etudiant" 
                                                    data-id="<?= $e['id'] ?>" data-nom="<?= htmlspecialchars($e['nom_complet']) ?>"
                                                    title="Rejeter">
                                                <i class="bi bi-x-lg"></i>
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
        <!-- Comptabilités -->
        <div class="tab-pane fade" id="comptabilites" role="tabpanel">
            <div class="card animate__animated animate__fadeInUp">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-calculator me-2"></i>Comptes Comptabilités</h5>
                    <span class="badge bg-primary"><?= count($comptabilites) ?> compte(s)</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="comptabilitesTable">
                            <thead>
                                <tr>
                                    <th>Sigle</th>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Date Création</th>
                                    <th class="text-center">Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($comptabilites)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Aucun compte comptabilité
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($comptabilites as $c): ?>
                                <tr class="<?= $c['est_valide'] === 'en_attente' ? 'table-warning' : '' ?>">
                                    <td><strong><?= htmlspecialchars($c['sigle']) ?></strong></td>
                                    <td><?= htmlspecialchars($c['nom']) ?></td>
                                    <td><?= htmlspecialchars($c['email']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></td>
                                    <td class="text-center">
                                        <?php if ($c['est_actif'] === 'actif'): ?>
                                        <span class="badge bg-success">Actif</span>
                                        <?php elseif ($c['est_actif'] === 'bloque'): ?>
                                        <span class="badge bg-danger">Bloqué</span>
                                        <?php else: ?>
                                        <span class="badge bg-warning text-dark">En attente</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <?php if ($c['est_valide'] === 'en_attente'): ?>
                                            <button type="button" class="btn btn-success btn-valider-comptabilite" 
                                                    data-id="<?= $c['id'] ?>" data-nom="<?= htmlspecialchars($c['nom']) ?>"
                                                    title="Valider">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-rejeter-comptabilite" 
                                                    data-id="<?= $c['id'] ?>" data-nom="<?= htmlspecialchars($c['nom']) ?>"
                                                    title="Rejeter">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                            <?php elseif ($c['est_actif'] === 'actif'): ?>
                                            <button type="button" class="btn btn-outline-warning btn-bloquer-comptabilite" 
                                                    data-id="<?= $c['id'] ?>" data-nom="<?= htmlspecialchars($c['nom']) ?>"
                                                    title="Bloquer">
                                                <i class="bi bi-lock"></i>
                                            </button>
                                            <?php else: ?>
                                            <button type="button" class="btn btn-outline-success btn-debloquer-comptabilite" 
                                                    data-id="<?= $c['id'] ?>" data-nom="<?= htmlspecialchars($c['nom']) ?>"
                                                    title="Débloquer">
                                                <i class="bi bi-unlock"></i>
                                            </button>
                                            <?php endif; ?>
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
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Valider faculté
    document.querySelectorAll('.btn-valider-faculte').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Valider ce compte?',
                text: `Voulez-vous valider le compte de ${nom}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, valider',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=validerFaculte&id=' + id;
                }
            });
        });
    });
    
    // Rejeter faculté
    document.querySelectorAll('.btn-rejeter-faculte').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Rejeter ce compte?',
                text: `Voulez-vous rejeter le compte de ${nom}? Le compte sera supprimé.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, rejeter',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=rejeterFaculte&id=' + id;
                }
            });
        });
    });
    
    // Bloquer faculté
    document.querySelectorAll('.btn-bloquer-faculte').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Bloquer ce compte?',
                text: `Voulez-vous bloquer le compte de ${nom}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, bloquer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=bloquerFaculte&id=' + id;
                }
            });
        });
    });
    
    // Débloquer faculté
    document.querySelectorAll('.btn-debloquer-faculte').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Débloquer ce compte?',
                text: `Voulez-vous débloquer le compte de ${nom}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, débloquer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=validerFaculte&id=' + id;
                }
            });
        });
    });
    
    // Valider comptabilité
    document.querySelectorAll('.btn-valider-comptabilite').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Valider ce compte?',
                text: `Voulez-vous valider le compte de ${nom}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, valider',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=validerComptabilite&id=' + id;
                }
            });
        });
    });
    
    // Rejeter comptabilité
    document.querySelectorAll('.btn-rejeter-comptabilite').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Rejeter ce compte?',
                text: `Voulez-vous rejeter le compte de ${nom}? Le compte sera supprimé.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, rejeter',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=rejeterComptabilite&id=' + id;
                }
            });
        });
    });
    
    // Bloquer comptabilité
    document.querySelectorAll('.btn-bloquer-comptabilite').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Bloquer ce compte?',
                text: `Voulez-vous bloquer le compte de ${nom}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, bloquer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=bloquerComptabilite&id=' + id;
                }
            });
        });
    });
    
    // Débloquer comptabilité
    document.querySelectorAll('.btn-debloquer-comptabilite').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Débloquer ce compte?',
                text: `Voulez-vous débloquer le compte de ${nom}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, débloquer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=validerComptabilite&id=' + id;
                }
            });
        });
    });

    // Valider étudiant
    document.querySelectorAll('.btn-valider-etudiant').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Valider ce compte?',
                text: `Voulez-vous valider le compte de ${nom}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, valider',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=validerEtudiant&id=' + id;
                }
            });
        });
    });

    // Rejeter étudiant
    document.querySelectorAll('.btn-rejeter-etudiant').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            
            Swal.fire({
                title: 'Rejeter ce compte?',
                text: `Voulez-vous rejeter le compte de ${nom}? Le compte sera supprimé.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, rejeter',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=rejeterEtudiant&id=' + id;
                }
            });
        });
    });
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>
