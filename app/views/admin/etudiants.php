<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-mortarboard me-2"></i>Gestion des Étudiants</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=admin&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Étudiants</li>
                </ol>
            </nav>
            <?php if (!empty($matricule)): ?>
            <div class="alert alert-info alert-sm mt-2">
                <i class="bi bi-info-circle me-1"></i>
                Résultats de recherche pour le matricule : <strong><?= htmlspecialchars($matricule) ?></strong>
                <a href="<?= APP_URL ?>/index.php?controller=admin&action=etudiants" class="btn btn-sm btn-outline-primary ms-2">
                    <i class="bi bi-x-circle me-1"></i>Effacer la recherche
                </a>
            </div>
            <?php endif; ?>
        </div>
        <div>
            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#searchModal">
                <i class="bi bi-search me-1"></i>Rechercher
            </button>
        </div>
    </div>
    
    <!-- Filtres -->
    <div class="card mb-4 animate__animated animate__fadeInDown">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <input type="hidden" name="controller" value="admin">
                <input type="hidden" name="action" value="etudiants">
                
                <div class="col-md-3">
                    <label class="form-label">Faculté</label>
                    <select name="faculte_id" class="form-select" id="filterFaculte">
                        <option value="">Toutes les facultés</option>
                        <?php foreach ($facultes as $f): ?>
                        <option value="<?= $f['id'] ?>" <?= ($filters['faculte_id'] ?? '') == $f['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($f['sigle']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Filière</label>
                    <select name="filiere_id" class="form-select" id="filterFiliere">
                        <option value="">Toutes les filières</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Promotion</label>
                    <select name="promotion_id" class="form-select" id="filterPromotion">
                        <option value="">Toutes</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous</option>
                        <option value="actif" <?= ($filters['est_actif'] ?? '') === 'actif' ? 'selected' : '' ?>>Actif</option>
                        <option value="bloque" <?= ($filters['est_bloque'] ?? '') === 'bloque' ? 'selected' : '' ?>>Bloqué</option>
                    </select>
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel me-1"></i>Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Liste des étudiants -->
    <div class="card animate__animated animate__fadeInUp">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Liste des Étudiants</h5>
            <span class="badge bg-primary"><?= count($etudiants) ?> étudiant(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="etudiantsTable">
                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Nom Complet</th>
                            <th>Faculté</th>
                            <th>Filière</th>
                            <th>Promotion</th>
                            <th class="text-center">Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($etudiants)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Aucun étudiant trouvé
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($etudiants as $e): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($e['matricule']) ?></strong></td>
                            <td><?= htmlspecialchars($e['nom_complet']) ?></td>
                            <td><span class="badge bg-primary"><?= htmlspecialchars($e['faculte_sigle']) ?></span></td>
                            <td><?= htmlspecialchars($e['filiere_nom']) ?></td>
                            <td><?= htmlspecialchars($e['promotion_nom']) ?></td>
                            <td class="text-center">
                                <?php if ($e['est_actif'] === 1): ?>
                                <span class="badge bg-success">Actif</span>
                                <?php else: ?>
                                <span class="badge bg-danger">Bloqué</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= APP_URL ?>/index.php?controller=admin&action=voirEtudiant&id=<?= $e['id'] ?>" 
                                       class="btn btn-outline-primary" title="Voir détails">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <?php if ($e['est_bloque'] === 1): ?>
                                    <button type="button" class="btn btn-outline-warning btn-bloquer" 
                                            data-id="<?= $e['id'] ?>" data-nom="<?= htmlspecialchars($e['nom_complet']) ?>"
                                            title="Bloquer">
                                        <i class="bi bi-lock"></i>
                                    </button>
                                    <?php else: ?>
                                    <button type="button" class="btn btn-outline-success btn-debloquer" 
                                            data-id="<?= $e['id'] ?>" data-nom="<?= htmlspecialchars($e['nom_complet']) ?>"
                                            title="Débloquer">
                                        <i class="bi bi-unlock"></i>
                                    </button>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-outline-danger btn-supprimer" 
                                            data-id="<?= $e['id'] ?>" data-nom="<?= htmlspecialchars($e['nom_complet']) ?>"
                                            title="Supprimer">
                                        <i class="bi bi-trash"></i>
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

<!-- Modal Recherche -->
<div class="modal fade" id="searchModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-search me-2"></i>Rechercher un Étudiant</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="GET" action="<?= APP_URL ?>/index.php">
                    <input type="hidden" name="controller" value="admin">
                    <input type="hidden" name="action" value="rechercherEtudiant">
                    
                    <div class="mb-3">
                        <label class="form-label">Numéro Matricule</label>
                        <input type="text" name="matricule" class="form-control" 
                               placeholder="Ex: ULPGL2024001" 
                               value="<?= htmlspecialchars($matricule ?? '') ?>"
                               required>
                        <div class="form-text">Entrez le numéro matricule complet de l'étudiant</div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>Rechercher
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filtres dynamiques
    const filterFaculte = document.getElementById('filterFaculte');
    const filterFiliere = document.getElementById('filterFiliere');
    const filterPromotion = document.getElementById('filterPromotion');
    
    filterFaculte.addEventListener('change', function() {
        const faculteId = this.value;
        filterFiliere.innerHTML = '<option value="">Toutes les filières</option>';
        filterPromotion.innerHTML = '<option value="">Toutes</option>';
        
        if (faculteId) {
            fetch('<?= APP_URL ?>/index.php?controller=api&action=filieres&faculte_id=' + faculteId)
                .then(response => response.json())
                .then(data => {
                    data.forEach(f => {
                        filterFiliere.innerHTML += `<option value="${f.id}">${f.nom}</option>`;
                    });
                });
        }
    });
    
    filterFiliere.addEventListener('change', function() {
        const filiereId = this.value;
        filterPromotion.innerHTML = '<option value="">Toutes</option>';
        
        if (filiereId) {
            fetch('<?= APP_URL ?>/index.php?controller=api&action=promotions&filiere_id=' + filiereId)
                .then(response => response.json())
                .then(data => {
                    data.forEach(p => {
                        filterPromotion.innerHTML += `<option value="${p.id}">${p.nom}</option>`;
                    });
                });
        }
    });
    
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
    
    // DataTable
    if (typeof $.fn.DataTable !== 'undefined') {
        $('#etudiantsTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
            },
            pageLength: 25,
            order: [[0, 'asc']]
        });
    }
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>
