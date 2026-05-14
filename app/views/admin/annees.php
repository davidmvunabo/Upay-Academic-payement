<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-calendar3 me-2"></i>Années Académiques</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=admin&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Années Académiques</li>
                </ol>
            </nav>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAnneeModal">
            <i class="bi bi-plus-lg me-1"></i>Nouvelle Année
        </button>
    </div>
    
    <!-- Liste des années -->
    <div class="card animate__animated animate__fadeInUp">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Liste des Années Académiques</h5>
            <span class="badge bg-primary"><?= count($annees) ?> année(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Année</th>
                            <th>Date Début</th>
                            <th>Date Fin</th>
                            <th class="text-center">Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($annees)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Aucune année académique enregistrée
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($annees as $a): ?>
                        <tr class="<?= $a['est_active'] ? 'table-success' : '' ?>">
                            <td>
                                <strong><?= htmlspecialchars($a['annee']) ?></strong>
                                <?php if ($a['est_active']): ?>
                                <span class="badge bg-success ms-2">Active</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d/m/Y', strtotime($a['date_debut'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($a['date_fin'])) ?></td>
                            <td class="text-center">
                                <?php if ($a['est_active']): ?>
                                <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <?php if (!$a['est_active']): ?>
                                    <button type="button" class="btn btn-outline-success btn-activer" 
                                            data-id="<?= $a['id'] ?>" data-annee="<?= htmlspecialchars($a['annee']) ?>"
                                            title="Activer">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-outline-primary btn-modifier" 
                                            data-id="<?= $a['id'] ?>" 
                                            data-annee="<?= htmlspecialchars($a['annee']) ?>"
                                            data-debut="<?= $a['date_debut'] ?>"
                                            data-fin="<?= $a['date_fin'] ?>"
                                            title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <?php if (!$a['est_active']): ?>
                                    <button type="button" class="btn btn-outline-danger btn-supprimer" 
                                            data-id="<?= $a['id'] ?>" data-annee="<?= htmlspecialchars($a['annee']) ?>"
                                            title="Supprimer">
                                        <i class="bi bi-trash"></i>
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

<!-- Modal Ajouter Année -->
<div class="modal fade" id="addAnneeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-lg me-2"></i>Nouvelle Année Académique</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?controller=admin&action=annees">
                <div class="modal-body">
                    <input type="hidden" name="action" value="create">
                    
                    <div class="mb-3">
                        <label class="form-label">Année Académique <span class="text-danger">*</span></label>
                        <input type="text" name="annee" class="form-control" placeholder="Ex: 2024-2025" required
                               pattern="\d{4}-\d{4}">
                        <div class="form-text">Format: AAAA-AAAA (ex: 2024-2025)</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date Début <span class="text-danger">*</span></label>
                            <input type="date" name="date_debut" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date Fin <span class="text-danger">*</span></label>
                            <input type="date" name="date_fin" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-check">
                        <input type="checkbox" name="active" class="form-check-input" id="activeCheck">
                        <label class="form-check-label" for="activeCheck">
                            Définir comme année active
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Modifier Année -->
<div class="modal fade" id="editAnneeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Modifier Année Académique</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?controller=admin&action=modifierAnnee">
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    
                    <div class="mb-3">
                        <label class="form-label">Année Académique <span class="text-danger">*</span></label>
                        <input type="text" name="annee" id="editAnnee" class="form-control" required
                               pattern="\d{4}-\d{4}">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date Début <span class="text-danger">*</span></label>
                            <input type="date" name="date_debut" id="editDebut" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date Fin <span class="text-danger">*</span></label>
                            <input type="date" name="date_fin" id="editFin" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modifier année
    document.querySelectorAll('.btn-modifier').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('editId').value = this.dataset.id;
            document.getElementById('editAnnee').value = this.dataset.annee;
            document.getElementById('editDebut').value = this.dataset.debut;
            document.getElementById('editFin').value = this.dataset.fin;
            
            new bootstrap.Modal(document.getElementById('editAnneeModal')).show();
        });
    });
    
    // Activer année
    document.querySelectorAll('.btn-activer').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const annee = this.dataset.annee;
            
            Swal.fire({
                title: 'Activer cette année?',
                text: `Voulez-vous définir ${annee} comme année académique active? L'année précédemment active sera désactivée.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, activer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=activerAnnee&id=' + id;
                }
            });
        });
    });
    
    // Supprimer année
    document.querySelectorAll('.btn-supprimer').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const annee = this.dataset.annee;
            
            Swal.fire({
                title: 'Supprimer cette année?',
                text: `Voulez-vous vraiment supprimer l'année ${annee}? Cette action est irréversible.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=supprimerAnnee&id=' + id;
                }
            });
        });
    });
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>
