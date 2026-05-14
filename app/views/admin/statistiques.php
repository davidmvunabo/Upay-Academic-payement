<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-graph-up me-2"></i>Statistiques</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=admin&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Statistiques</li>
                </ol>
            </nav>
        </div>
        <div>
            <div class="btn-group" role="group">
                <input type="radio" class="btn-check" name="periode" id="periode_mois" value="mois" checked>
                <label class="btn btn-outline-primary" for="periode_mois">Ce mois</label>
                
                <input type="radio" class="btn-check" name="periode" id="periode_trimestre" value="trimestre">
                <label class="btn btn-outline-primary" for="periode_trimestre">Ce trimestre</label>
                
                <input type="radio" class="btn-check" name="periode" id="periode_annee" value="annee">
                <label class="btn btn-outline-primary" for="periode_annee">Cette année</label>
                
                <input type="radio" class="btn-check" name="periode" id="periode_tous" value="tous">
                <label class="btn btn-outline-primary" for="periode_tous">Tous</label>
            </div>
        </div>
    </div>
    
    <!-- Indicateurs clés -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card primary h-100 animate__animated animate__fadeInUp">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-currency-dollar"></i></div>
                    <div class="stats-value"><?= number_format($stats['total_revenus'] ?? 0, 2) ?> $</div>
                    <div class="stats-label">Revenus Totaux</div>
                    <div class="stats-change">
                        <i class="bi bi-arrow-up"></i> +<?= number_format($stats['croissance_revenus'] ?? 0, 1) ?>%
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card success h-100 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-check-circle"></i></div>
                    <div class="stats-value text-success"><?= number_format($stats['paiements_valides'] ?? 0) ?></div>
                    <div class="stats-label">Paiements Validés</div>
                    <div class="stats-change text-success">
                        <i class="bi bi-arrow-up"></i> +<?= number_format($stats['croissance_paiements'] ?? 0, 1) ?>%
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card warning h-100 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-hourglass-split"></i></div>
                    <div class="stats-value text-warning"><?= number_format($stats['paiements_en_attente'] ?? 0) ?></div>
                    <div class="stats-label">En Attente</div>
                    <div class="stats-change text-warning">
                        <i class="bi bi-dash"></i> <?= number_format($stats['evolution_attente'] ?? 0, 1) ?>%
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="card stats-card info h-100 animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                <div class="card-body">
                    <div class="stats-icon"><i class="bi bi-mortarboard"></i></div>
                    <div class="stats-value text-info"><?= number_format($stats['total_etudiants'] ?? 0) ?></div>
                    <div class="stats-label">Étudiants Actifs</div>
                    <div class="stats-change text-info">
                        <i class="bi bi-arrow-up"></i> +<?= number_format($stats['nouveaux_etudiants'] ?? 0) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Graphiques -->
    <div class="row g-4 mb-4">
        <!-- Graphique des revenus par mois -->
        <div class="col-lg-8">
            <div class="card h-100 animate__animated animate__fadeInLeft">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Évolution des Revenus</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 300px;">
                        <canvas id="revenusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Répartition par faculty -->
        <div class="col-lg-4">
            <div class="card h-100 animate__animated animate__fadeInRight">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Répartition par Faculté</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 300px;">
                        <canvas id="facultesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tableaux détaillés -->
    <div class="row g-4">
        <!-- Top Facultés -->
        <div class="col-lg-6">
            <div class="card animate__animated animate__fadeInUp">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-trophy me-2"></i>Top Facultés par Revenus</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Faculté</th>
                                    <th class="text-end">Revenus</th>
                                    <th class="text-center">Étudiants</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($topFacultes)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        Aucune donnée disponible
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($topFacultes as $index => $faculte): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-<?= $index === 0 ? 'warning' : ($index === 1 ? 'secondary' : ($index === 2 ? 'dark' : 'primary')) ?> me-2">
                                                <?= $index + 1 ?>
                                            </span>
                                            <strong><?= htmlspecialchars($faculte['sigle']) ?></strong>
                                        </div>
                                    </td>
                                    <td class="text-end fw-bold"><?= number_format($faculte['revenus'], 2) ?> $</td>
                                    <td class="text-center"><?= number_format($faculte['etudiants']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Types de frais les plus payes -->
        <div class="col-lg-6">
            <div class="card animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Types de Frais Populaires</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Type de Frais</th>
                                    <th class="text-center">Paiements</th>
                                    <th class="text-end">Montant Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($topFrais)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        Aucune donnée disponible
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($topFrais as $frais): ?>
                                <tr>
                                    <td><?= htmlspecialchars($frais['nom']) ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-primary"><?= number_format($frais['paiements']) ?></span>
                                    </td>
                                    <td class="text-end fw-bold"><?= number_format($frais['montant_total'], 2) ?> $</td>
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
    
    <!-- Activité récente -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="card animate__animated animate__fadeInUp">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Activité Récente</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <?php if (empty($activiteRecente)): ?>
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Aucune activité récente
                        </div>
                        <?php else: ?>
                        <?php foreach ($activiteRecente as $activite): ?>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-<?= $activite['type'] === 'paiement' ? 'success' : ($activite['type'] === 'inscription' ? 'primary' : 'info') ?>"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">
                                    <?php if ($activite['type'] === 'paiement'): ?>
                                        <i class="bi bi-credit-card me-1"></i>Nouveau paiement
                                    <?php elseif ($activite['type'] === 'inscription'): ?>
                                        <i class="bi bi-person-plus me-1"></i>Nouvel étudiant
                                    <?php else: ?>
                                        <i class="bi bi-gear me-1"></i>Action administrative
                                    <?php endif; ?>
                                </h6>
                                <p class="timeline-description"><?= htmlspecialchars($activite['description']) ?></p>
                                <small class="text-muted"><?= date('d/m/Y H:i', strtotime($activite['created_at'])) ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 2rem;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 0.75rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: var(--bs-border-color);
}

.timeline-item {
    position: relative;
    margin-bottom: 1.5rem;
}

.timeline-marker {
    position: absolute;
    left: -2rem;
    top: 0.25rem;
    width: 1rem;
    height: 1rem;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px var(--bs-border-color);
}

.timeline-content {
    background: var(--bs-body-bg);
    border: 1px solid var(--bs-border-color);
    border-radius: 0.5rem;
    padding: 1rem;
    margin-left: 0.5rem;
}

.timeline-title {
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

.timeline-description {
    margin-bottom: 0.25rem;
    color: var(--bs-secondary-color);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configuration des graphiques
    const chartColors = {
        primary: 'rgba(54, 162, 235, 0.8)',
        secondary: 'rgba(255, 99, 132, 0.8)',
        success: 'rgba(75, 192, 192, 0.8)',
        warning: 'rgba(255, 206, 86, 0.8)',
        danger: 'rgba(255, 99, 132, 0.8)',
        info: 'rgba(54, 162, 235, 0.8)'
    };
    
    // Graphique des revenus
    const revenusCtx = document.getElementById('revenusChart').getContext('2d');
    const revenusChart = new Chart(revenusCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chartData['mois'] ?? []) ?>,
            datasets: [{
                label: 'Revenus ($)',
                data: <?= json_encode($chartData['revenus'] ?? []) ?>,
                borderColor: chartColors.primary,
                backgroundColor: chartColors.primary + '20',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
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
    
    // Graphique des facultés
    const facultesCtx = document.getElementById('facultesChart').getContext('2d');
    const facultesChart = new Chart(facultesCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($chartData['facultes'] ?? []) ?>,
            datasets: [{
                data: <?= json_encode($chartData['revenus_facultes'] ?? []) ?>,
                backgroundColor: [
                    chartColors.primary,
                    chartColors.secondary,
                    chartColors.success,
                    chartColors.warning,
                    chartColors.danger,
                    chartColors.info
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    
    // Gestion des périodes
    document.querySelectorAll('input[name="periode"]').forEach(radio => {
        radio.addEventListener('change', function() {
            // Recharger les statistiques selon la période
            window.location.href = '<?= APP_URL ?>/index.php?controller=admin&action=statistiques&periode=' + this.value;
        });
    });
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>