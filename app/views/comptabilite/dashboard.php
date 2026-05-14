<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Welcome Banner -->
    <div class="welcome-banner mb-4 animate__animated animate__fadeIn">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2><i class="bi bi-calculator me-2"></i>Bienvenue, <?= htmlspecialchars($comptable['nom']) ?></h2>
                <p class="mb-0 opacity-90">Tableau de bord Comptabilité - ULPGL Goma</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <span class="badge bg-light text-primary fs-6">
                    <i class="bi bi-calendar3 me-1"></i><?= date('d/m/Y') ?>
                </span>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row g-4 mb-4 stagger-animation">
        <div class="col-md-6 col-lg-3">
            <div class="card stats-card warning h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-hourglass-split"></i></div>
                    <div class="stats-value text-warning"><?= number_format($stats['paiements']['en_attente'] ?? 0) ?></div>
                    <div class="stats-label">En Attente</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stats-card success h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-check-circle"></i></div>
                    <div class="stats-value text-success"><?= number_format($stats['paiements']['valide'] ) ?></div>
                    <div class="stats-label">Validés</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="card stats-card danger h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-x-circle"></i></div>
                    <div class="stats-value text-danger"><?= number_format($stats['paiements']['rejete'] ?? 0) ?></div>
                    <div class="stats-label">Rejetés</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stats-card primary h-100">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-cash-stack"></i></div>
                    <div class="stats-value"><?= number_format($totalMontant ?? 0, 2) ?> $</div>
                    <div class="stats-label">Total Validé</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4">
        <!-- Paiements en attente -->
        <div class="col-lg-8">
            <div class="card h-100 animate__animated animate__fadeInLeft">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-hourglass-split me-2"></i>Paiements en Attente</h5>
                    <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=paiements" class="btn btn-sm btn-outline-primary">
                        Voir tout
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Étudiant</th>
                                    <th>Type de Frais</th>
                                    <th class="text-end">Montant</th>
                                    <th>Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($paiementsEnAttente)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="bi bi-check-circle fs-1 d-block mb-2 text-success"></i>
                                        Aucun paiement en attente
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach (array_slice($paiementsEnAttente, 0, 10) as $p): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($p['etudiant_nom']) ?></strong>
                                        <br><small class="text-muted"><?= htmlspecialchars($p['matricule']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($p['type_frais_nom']) ?></td>
                                    <td class="text-end"><?= number_format($p['montant'], 2) ?> $</td>
                                    <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                                    <td class="text-center">
                                        <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=traiterPaiement&id=<?= $p['id'] ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye me-1"></i>Traiter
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
        
        <!-- Actions rapides -->
        <div class="col-lg-4">
            <div class="card h-100 animate__animated animate__fadeInRight">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-lightning-charge me-2"></i>Actions Rapides</h5>
                </div>
                <div class="card-body">
                     <div class="d-grid gap-3">
                        <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=paiements" class="btn btn-outline-primary text-start">
                            <i class="bi bi-list-check me-2"></i>Tous les Paiements
                        </a>
                        <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=reconciliation" class="btn btn-outline-info text-start">
                            <i class="bi bi-arrow-left-right me-2"></i>Réconciliation Comptable
                        </a>
                        <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=recherche" class="btn btn-outline-info text-start">
                            <i class="bi bi-search me-2"></i>Rechercher Étudiant
                        </a>
                        <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=rapports" class="btn btn-outline-success text-start">
                            <i class="bi bi-file-earmark-bar-graph me-2"></i>Générer Rapports
                        </a>
                        <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=statistiques" class="btn btn-outline-warning text-start">
                            <i class="bi bi-graph-up me-2"></i>Statistiques
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Statistiques par faculté -->
            <div class="card mt-4 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-building me-2"></i>Par Faculté</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <?php foreach ($statsFacultes as $sf): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><?= htmlspecialchars($sf['sigle']) ?></span>
                            <div>
                                <span class="badge bg-warning me-1"><?= $sf['en_attente'] ?></span>
                                <span class="badge bg-success"><?= $sf['valide'] ?></span>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Graphique -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card animate__animated animate__fadeInUp">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Évolution des Paiements</h5>
                </div>
                <div class="card-body">
                    <canvas id="paiementsChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('paiementsChart').getContext('2d');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode(array_column($evolutionPaiements ?? [], 'mois')) ?>,
            datasets: [{
                label: 'Paiements Validés',
                data: <?= json_encode(array_column($evolutionPaiements ?? [], 'total')) ?>,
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
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>
