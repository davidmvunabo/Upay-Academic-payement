<?php require_once 'app/views/layouts/header.php'; ?>
<div class="mb-50"> bbbbb </div>
<div class="container-fluid mt-8 py-4">
    <div class="row mt-9">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>Statistiques des Paiements</h6>
                        <div class="btn-group" role="group">
                            <a href="index.php?controller=comptabilite&action=dashboard" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                            <a href="index.php?controller=comptabilite&action=genererrapportspdf" class="btn btn-danger btn-sm text-white">
                                <i class="fas fa-file-pdf"></i> Exporter en PDF
                            </a>
                            <a href="index.php?controller=comptabilite&action=rapports" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-file-alt"></i> Rapports
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Statistiques Globales -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Paiements</p>
                                                <h5 class="font-weight-bolder mb-0">
                                                    <?= $stats['paiements']['total'] ?? 0 ?>
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                                <i class="ni ni-credit-card text-lg opacity-10" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Montant Total</p>
                                                <h5 class="font-weight-bolder mb-0">
                                                    <?= number_format($stats['paiements']['montant_total'] ?? 0, 2, ',', ' ') ?> $
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                                                <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Taux de Validation</p>
                                                <h5 class="font-weight-bolder mb-0">
                                                    <?= $tauxValidation['taux_validation'] ?? 0 ?>%
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md">
                                                <i class="ni ni-check-bold text-lg opacity-10" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6">
                            <div class="card">
                                <div class="card-body p-3">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="numbers">
                                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Taux de Rejet</p>
                                                <h5 class="font-weight-bolder mb-0">
                                                    <?= $tauxValidation['taux_rejet'] ?? 0 ?>%
                                                </h5>
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <div class="icon icon-shape bg-gradient-danger shadow text-center border-radius-md">
                                                <i class="ni ni-fat-remove text-lg opacity-10" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques par Période -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-white border-0 pb-0">
                                    <h6 class="fw-bold text-uppercase text-muted small"><i class="bi bi-graph-up-arrow me-2"></i>Statistiques par Période</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <div class="card border-0 shadow-none bg-light-primary" style="background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); color: white;">
                                                <div class="card-body text-center">
                                                    <span class="small text-uppercase opacity-75">Aujourd'hui</span>
                                                    <h2 class="fw-bold mb-0"><?= $statsJour['nb_paiements'] ?? 0 ?></h2>
                                                    <p class="mb-0 fw-bold"><?= number_format($statsJour['montant_total'] ?? 0, 2, ',', ' ') ?> $</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="card border-0 shadow-none bg-warning text-white">
                                                <div class="card-body text-center">
                                                    <span class="small text-uppercase opacity-75">7 derniers jours</span>
                                                    <h2 class="fw-bold mb-0"><?= $statsSemaine['nb_paiements'] ?? 0 ?></h2>
                                                    <p class="mb-0 fw-bold"><?= number_format($statsSemaine['montant_total'] ?? 0, 2, ',', ' ') ?> $</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="card border-0 shadow-none bg-success text-white">
                                                <div class="card-body text-center">
                                                    <span class="small text-uppercase opacity-75">30 derniers jours</span>
                                                    <h2 class="fw-bold mb-0"><?= $statsMois['nb_paiements'] ?? 0 ?></h2>
                                                    <p class="mb-0 fw-bold"><?= number_format($statsMois['montant_total'] ?? 0, 2, ',', ' ') ?> $</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="card border-0 shadow-none bg-info text-white">
                                                <div class="card-body text-center">
                                                    <span class="small text-uppercase opacity-75">Année en cours</span>
                                                    <h2 class="fw-bold mb-0"><?= $statsAnnee['nb_paiements'] ?? 0 ?></h2>
                                                    <p class="mb-0 fw-bold"><?= number_format($statsAnnee['montant_total'] ?? 0, 2, ',', ' ') ?> $</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Évolution des Paiements -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h6>Évolution des Paiements (12 derniers mois)</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="evolutionChart" height="100"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques par Faculté -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h6>Statistiques par Faculté</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table align-items-center mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Faculté</th>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Validés</th>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">En Attente</th>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Rejetés</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($statsFacultes as $fac): ?>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex px-2 py-1">
                                                            <div class="d-flex flex-column justify-content-center">
                                                                <h6 class="mb-0 text-sm"><?= htmlspecialchars($fac['sigle']) ?></h6>
                                                                <p class="text-xs text-secondary mb-0"><?= htmlspecialchars($fac['nom']) ?></p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success"><?= $fac['valide'] ?></span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-warning"><?= $fac['en_attente'] ?></span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-danger"><?= $fac['rejete'] ?></span>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Statistiques par Type de Frais -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h6>Statistiques par Type de Frais</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table align-items-center mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Type de Frais</th>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Total</th>
                                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Montant</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($statsTypesFrais as $type): ?>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex px-2 py-1">
                                                            <div class="d-flex flex-column justify-content-center">
                                                                <h6 class="mb-0 text-sm"><?= htmlspecialchars($type['type_frais_nom']) ?></h6>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-sm bg-gradient-primary"><?= $type['total_paiements'] ?></span>
                                                    </td>
                                                    <td>
                                                        <span class="text-xs font-weight-bold"><?= number_format($type['montant_total'] ?? 0, 2, ',', ' ') ?> $</span>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Détails des Statistiques -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h6>Détails des Statistiques</h6>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group">
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            Total Général
                                            <span class="badge bg-primary rounded-pill"><?= $stats['paiements']['total'] ?? 0 ?></span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            Validés
                                            <span class="badge bg-success rounded-pill"><?= $tauxValidation['valides'] ?? 0 ?></span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            En Attente
                                            <span class="badge bg-warning rounded-pill"><?= $tauxValidation['en_attente'] ?? 0 ?></span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            Rejetés
                                            <span class="badge bg-danger rounded-pill"><?= $tauxValidation['rejetes'] ?? 0 ?></span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header pb-0">
                                    <h6>Répartition par Statut</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="statusChart" height="100"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts pour les graphiques -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Graphique d'évolution
    const evolutionCtx = document.getElementById('evolutionChart').getContext('2d');
    const evolutionData = {
        labels: <?= json_encode(array_column($evolutionPaiements, 'mois')) ?>,
        datasets: [{
            label: 'Montant des Paiements Validés',
            data: <?= json_encode(array_column($evolutionPaiements, 'total')) ?>,
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.4
        }]
    };
    
    new Chart(evolutionCtx, {
        type: 'line',
        data: evolutionData,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString() + ' $';
                        }
                    }
                }
            }
        }
    });

    // Graphique de répartition par statut
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const statusData = {
        labels: ['Validés', 'En Attente', 'Rejetés'],
        datasets: [{
            data: [
                <?= $tauxValidation['valides'] ?? 0 ?>,
                <?= $tauxValidation['en_attente'] ?? 0 ?>,
                <?= $tauxValidation['rejetes'] ?? 0 ?>
            ],
            backgroundColor: [
                'rgba(40, 167, 69, 0.8)',
                'rgba(255, 193, 7, 0.8)',
                'rgba(220, 53, 69, 0.8)'
            ],
            borderWidth: 1
        }]
    };
    
    new Chart(statusCtx, {
        type: 'doughnut',
        data: statusData,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>

<?php require_once 'app/views/layouts/footer.php'; ?>