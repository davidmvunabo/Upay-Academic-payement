<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">
                <i class="bi bi-graph-up me-2 text-primary"></i>Vue d'Ensemble des Paiements
            </h1>
            <p class="text-muted mb-0">Suivi complet et gestion des paiements étudiants.</p>
        </div>
        
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filtresModal">
                <i class="bi bi-funnel me-1"></i>Filtres Avancés
            </button>
            <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=rapportMensuel" class="btn btn-success">
                <i class="bi bi-calendar-month me-1"></i>Rapport Mensuel
            </a>
            <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=rapportAnnuel" class="btn btn-warning">
                <i class="bi bi-calendar-year me-1"></i>Rapport Annuel
            </a>
        </div>
    </div>
    
    <!-- Statistiques rapides -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-cash-stack fs-1 text-success mb-2"></i>
                    <h3 class="text-success"><?= number_format($stats['paiements']['montant_total'] ?? 0, 2) ?> $</h3>
                    <p class="text-muted mb-0">Montant Total Validé</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-check-circle fs-1 text-primary mb-2"></i>
                    <h3 class="text-primary"><?= number_format($stats['paiements']['valides'] ?? 0) ?></h3>
                    <p class="text-muted mb-0">Paiements Validés</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-hourglass-split fs-1 text-warning mb-2"></i>
                    <h3 class="text-warning"><?= number_format($stats['paiements']['en_attente'] ?? 0) ?></h3>
                    <p class="text-muted mb-0">En Attente</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-x-circle fs-1 text-danger mb-2"></i>
                    <h3 class="text-danger"><?= number_format($stats['paiements']['rejete'] ?? 0) ?></h3>
                    <p class="text-muted mb-0">Rejetés</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4">
        <!-- Paiements rejetés par les facultés -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning bg-opacity-10 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-exclamation-triangle me-2 text-warning"></i>Paiements à Réexaminer
                    </h5>
                    <span class="badge bg-warning"><?= count($paiementsRejetes) ?></span>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($paiementsRejetes)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-check-circle fs-1 text-success mb-2"></i>
                            <p class="text-muted">Aucun paiement à réexaminer</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach (array_slice($paiementsRejetes, 0, 5) as $paiement): ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><?= htmlspecialchars($paiement['etudiant_nom']) ?></h6>
                                            <p class="mb-1 text-muted small">
                                                <i class="bi bi-person-badge me-1"></i><?= htmlspecialchars($paiement['matricule']) ?>
                                                <span class="mx-2">•</span>
                                                <i class="bi bi-building me-1"></i><?= htmlspecialchars($paiement['faculte_sigle']) ?>
                                            </p>
                                            <p class="mb-1">
                                                <strong><?= htmlspecialchars($paiement['type_frais_nom']) ?></strong>
                                                - <?= number_format($paiement['montant'], 2) ?> $
                                            </p>
                                            <small class="text-muted">
                                                <i class="bi bi-clock me-1"></i>
                                                Rejeté le <?= date('d/m/Y', strtotime($paiement['date_validation_faculte'])) ?>
                                            </small>
                                            <?php if ($paiement['motif_rejet']): ?>
                                                <div class="alert alert-warning mt-2 py-2 mb-0">
                                                    <small><strong>Motif :</strong> <?= htmlspecialchars($paiement['motif_rejet']) ?></small>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-flex flex-column gap-2">
                                            <form method="POST" action="<?= APP_URL ?>/index.php?controller=comptabilite&action=traiterPaiementRejete" class="d-inline">
                                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                                <input type="hidden" name="id" value="<?= $paiement['id'] ?>">
                                                <input type="hidden" name="action" value="valider">
                                                <button type="submit" class="btn btn-sm btn-success" 
                                                        onclick="return confirm('Valider ce paiement ?')">
                                                    <i class="bi bi-check me-1"></i>Valider
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#rejeterModal<?= $paiement['id'] ?>">
                                                <i class="bi bi-x me-1"></i>Rejeter
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($paiementsRejetes) > 5): ?>
                            <div class="card-footer text-center">
                                <small class="text-muted">
                                    Affichage de 5 sur <?= count($paiementsRejetes) ?> paiements à réexaminer
                                </small>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Statistiques mensuelles -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-info bg-opacity-10">
                    <h5 class="mb-0">
                        <i class="bi bi-bar-chart me-2 text-info"></i>Évolution Mensuelle
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="evolutionChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tableau des paiements -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary bg-opacity-10 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-list-ul me-2 text-primary"></i>Historique des Paiements
                    </h5>
                    <div class="d-flex gap-2">
                        <input type="text" id="searchInput" class="form-control form-control-sm" 
                               placeholder="Rechercher par matricule ou nom..." style="width: 250px;">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="exporterTable()">
                            <i class="bi bi-download me-1"></i>Exporter
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="paiementsTable">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Étudiant</th>
                                    <th>Faculté</th>
                                    <th>Type de Frais</th>
                                    <th class="text-end">Montant</th>
                                    <th>Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($paiements)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Aucun paiement trouvé
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($paiements as $paiement): ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($paiement['created_at'])) ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($paiement['etudiant_nom']) ?></strong>
                                        <br><small class="text-muted"><?= htmlspecialchars($paiement['matricule']) ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark"><?= htmlspecialchars($paiement['faculte_sigle']) ?></span>
                                        <br><small class="text-muted"><?= htmlspecialchars($paiement['faculte_nom']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($paiement['type_frais_nom']) ?></td>
                                    <td class="text-end">
                                        <strong><?= number_format($paiement['montant'], 2) ?> $</strong>
                                    </td>
                                    <td>
                                        <?php
                                        $statusClass = [
                                            'en_attente' => 'bg-warning',
                                            'valide' => 'bg-success',
                                            'rejete' => 'bg-danger'
                                        ][$paiement['statut']] ?? 'bg-secondary';
                                        
                                        $statusLabel = [
                                            'en_attente' => 'En attente',
                                            'valide' => 'Validé',
                                            'rejete' => 'Rejeté'
                                        ][$paiement['statut']] ?? $paiement['statut'];
                                        ?>
                                        <span class="badge <?= $statusClass ?>"><?= $statusLabel ?></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=voirPaiement&id=<?= $paiement['id'] ?>" 
                                           class="btn btn-sm btn-outline-primary">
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
    </div>
</div>

<!-- Modal Filtres -->
<div class="modal fade" id="filtresModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-funnel me-2"></i>Filtres Avancés
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="GET" action="<?= APP_URL ?>/index.php?controller=comptabilite&action=vueGlobale">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Statut</label>
                            <select name="statut" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="en_attente" <?= ($filters['statut'] ?? '') === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                                <option value="valide" <?= ($filters['statut'] ?? '') === 'valide' ? 'selected' : '' ?>>Validé</option>
                                <option value="rejete" <?= ($filters['statut'] ?? '') === 'rejete' ? 'selected' : '' ?>>Rejeté</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Faculté</label>
                            <select name="faculte_id" class="form-select">
                                <option value="">Toutes les facultés</option>
                                <?php foreach ($facultes as $faculte): ?>
                                    <option value="<?= $faculte['id'] ?>" 
                                            <?= ($filters['faculte_id'] ?? '') == $faculte['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($faculte['nom']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Matricule</label>
                            <input type="text" name="matricule" class="form-control" 
                                   value="<?= htmlspecialchars($filters['matricule'] ?? '') ?>" 
                                   placeholder="Rechercher par matricule">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date début</label>
                            <input type="date" name="date_debut" class="form-control" 
                                   value="<?= htmlspecialchars($filters['date_debut'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date fin</label>
                            <input type="date" name="date_fin" class="form-control" 
                                   value="<?= htmlspecialchars($filters['date_fin'] ?? '') ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i>Appliquer les filtres
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modals pour rejeter les paiements -->
<?php foreach ($paiementsRejetes as $paiement): ?>
<div class="modal fade" id="rejeterModal<?= $paiement['id'] ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-x-circle me-2 text-danger"></i>Rejeter le Paiement
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?controller=comptabilite&action=traiterPaiementRejete">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <input type="hidden" name="id" value="<?= $paiement['id'] ?>">
                    <input type="hidden" name="action" value="rejeter">
                    
                    <div class="alert alert-info">
                        <h6>Détails du paiement :</h6>
                        <p class="mb-1"><strong>Étudiant :</strong> <?= htmlspecialchars($paiement['etudiant_nom']) ?></p>
                        <p class="mb-1"><strong>Type :</strong> <?= htmlspecialchars($paiement['type_frais_nom']) ?></p>
                        <p class="mb-0"><strong>Montant :</strong> <?= number_format($paiement['montant'], 2) ?> $</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Motif du rejet <span class="text-danger">*</span></label>
                        <textarea name="motif" class="form-control" rows="3" required
                                  placeholder="Expliquez pourquoi ce paiement est rejeté..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x me-1"></i>Rejeter définitivement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Graphique d'évolution mensuelle
    const evolutionCtx = document.getElementById('evolutionChart').getContext('2d');
    new Chart(evolutionCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode(array_column($statsMensuelles ?? [], 'mois_nom')) ?>,
            datasets: [{
                label: 'Montant validé ($)',
                data: <?= json_encode(array_column($statsMensuelles ?? [], 'montant_valide')) ?>,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value + ' $';
                        }
                    }
                }
            }
        }
    });
    
    // Recherche en temps réel
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('paiementsTable');
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
});

// Fonction d'export
function exporterTable() {
    const table = document.getElementById('paiementsTable');
    const rows = Array.from(table.querySelectorAll('tr'));
    
    let csv = [];
    rows.forEach(row => {
        const cols = Array.from(row.querySelectorAll('td, th'));
        const csvRow = cols.map(col => 
            '"' + col.textContent.replace(/"/g, '""') + '"'
        ).join(',');
        csv.push(csvRow);
    });
    
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'paiements_' + new Date().toISOString().split('T')[0] + '.csv';
    link.click();
}
</script>

<?php include 'app/views/layouts/footer.php'; ?>