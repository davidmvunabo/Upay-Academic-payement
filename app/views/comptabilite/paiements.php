<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-credit-card me-2"></i>Gestion des Paiements</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Paiements</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=rapports" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-excel me-1"></i>Exporter
            </a>
        </div>
    </div>
    
    <!-- Filtres -->
    <div class="card mb-4 animate__animated animate__fadeInDown">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <input type="hidden" name="controller" value="comptabilite">
                <input type="hidden" name="action" value="paiements">
                
                <div class="col-md-2">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous</option>
                        <option value="en_attente" <?= ($filters['statut'] ?? '') === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                        <option value="valide" <?= ($filters['statut'] ?? '') === 'valide' ? 'selected' : '' ?>>Validé</option>
                        <option value="rejete" <?= ($filters['statut'] ?? '') === 'rejete' ? 'selected' : '' ?>>Rejeté</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Faculté</label>
                    <select name="faculte_id" class="form-select" id="filterFaculte">
                        <option value="">Toutes</option>
                        <?php foreach ($facultes as $f): ?>
                        <option value="<?= $f['id'] ?>" <?= ($filters['faculte_id'] ?? '') == $f['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($f['sigle']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Type de Frais</label>
                    <select name="type_frais" class="form-select">
                        <option value="">Tous</option>
                        <?php foreach ($typesFrais as $tf): ?>
                        <option value="<?= $tf['id'] ?>" <?= ($filters['type_frais'] ?? '') == $tf['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($tf['nom']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Date Début</label>
                    <input type="date" name="date_debut" class="form-control" value="<?= $filters['date_debut'] ?? '' ?>">
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Date Fin</label>
                    <input type="date" name="date_fin" class="form-control" value="<?= $filters['date_fin'] ?? '' ?>">
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel me-1"></i>Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Liste des paiements -->
    <div class="card animate__animated animate__fadeInUp">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Liste des Paiements</h5>
            <span class="badge bg-primary"><?= count($paiements) ?> paiement(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="paiementsTable">
                    <thead>
                        <tr>
                            <th>Réf.</th>
                            <th>Étudiant</th>
                            <th>Faculté</th>
                            <th>Type de Frais</th>
                            <th class="text-end">Montant</th>
                            <th>Date</th>
                            <th class="text-center">Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($paiements)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Aucun paiement trouvé
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($paiements as $p): ?>
                        <tr>
                            <td><code><?= htmlspecialchars($p['id']) ?></code></td>
                            <td>
                                <strong><?= htmlspecialchars($p['etudiant_nom']) ?></strong>
                                <br><small class="text-muted"><?= htmlspecialchars($p['matricule']) ?></small>
                            </td>
                            <td><span class="badge bg-primary"><?= htmlspecialchars($p['faculte_sigle']) ?></span></td>
                            <td><?= htmlspecialchars($p['type_frais_nom']) ?></td>
                            <td class="text-end"><strong><?= number_format($p['montant'], 2) ?> $</strong></td>
                            <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                            <td class="text-center">
                                <?php if ($p['statut'] === 'valide'): ?>
                                <span class="badge bg-success">Validé</span>
                                <?php elseif ($p['statut'] === 'rejete'): ?>
                                <span class="badge bg-danger">Rejeté</span>
                                <?php else: ?>
                                <span class="badge bg-warning text-dark">En attente</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=traiterPaiement&id=<?= $p['id'] ?>" 
                                   class="btn btn-sm btn-outline-primary" title="Voir détails">
                                    <i class="bi bi-eye"></i>
                                </a>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    // DataTable
    if (typeof $.fn.DataTable !== 'undefined') {
        $('#paiementsTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
            },
            pageLength: 25,
            order: [[5, 'desc']]
        });
    }
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>
