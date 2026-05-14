<?php include 'app/views/layouts/header.php'; ?>

<style>
    :root {
        --upay-primary: #4e73df;
        --upay-success: #1cc88a;
        --upay-info: #36b9cc;
        --upay-warning: #f6c23e;
        --glass-bg: rgba(255, 255, 255, 0.95);
    }

    body { background-color: #f8f9fc; color: #5a5c69; }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        transition: transform 0.2s ease-in-out;
    }

    .card-header {
        background-color: #fff;
        border-bottom: 1px solid #e3e6f0;
        padding: 1rem 1.25rem;
        font-weight: bold;
        color: var(--upay-primary);
        border-radius: 12px 12px 0 0 !important;
    }

    .stats-card {
        overflow: hidden;
        position: relative;
    }

    .stats-card::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 4px;
    }
    .stats-card.primary::after { background: var(--upay-primary); }
    .stats-card.success::after { background: var(--upay-success); }
    .stats-card.warning::after { background: var(--upay-warning); }
    .stats-card.info::after { background: var(--upay-info); }

    .form-select, .form-control {
        border-radius: 8px;
        padding: 0.6rem 1rem;
        border: 1px solid #d1d3e2;
    }

    .form-select:focus, .form-control:focus {
        border-color: var(--upay-primary);
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
    }

    .btn-group .btn-check + .btn {
        border-radius: 8px;
        margin: 0 5px;
        border: 2px solid #eaecf4;
    }
    .mt-4{
        margin-top:4rem !important;
    }

    .btn-primary {
        background-color: var(--upay-primary);
        border: none;
        padding: 0.7rem;
        font-weight: 600;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(78, 115, 223, 0.2);
    }

    .btn-primary:hover {
        background-color: #2e59d9;
        transform: translateY(-1px);
    }

    .breadcrumb-item a { color: var(--upay-primary); text-decoration: none; }
</style>

<div class="container-fluid mt-4 pb-5">
    <div class="row mb-4 animate__animated animate__fadeIn">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold text-dark mb-1">
                    <i class="bi bi-file-earmark-bar-graph-fill text-primary me-2"></i>Rapports et Analytics
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 mb-0">
                        <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=faculte&action=dashboard">Accueil</a></li>
                        <li class="breadcrumb-item active">Centre de Rapports</li>
                    </ol>
                </nav>
            </div>
            <div class="text-muted small">
                <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y') ?>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card stats-card primary animate__animated animate__fadeInUp">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Étudiants</div>
                            <h3 class="fw-bold mb-0"><?= number_format($stats['etudiants'] ?? 0) ?></h3>
                        </div>
                        <i class="bi bi-people-fill fs-1 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card success animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Validés</div>
                            <h3 class="fw-bold mb-0"><?= number_format($stats['paiements']['valides'] ?? 0) ?></h3>
                        </div>
                        <i class="bi bi-check-circle-fill fs-1 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card warning animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">En Attente</div>
                            <h3 class="fw-bold mb-0"><?= $paiementsEnAttente ?></h3>
                        </div>
                        <i class="bi bi-clock-history fs-1 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card info animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Perçu</div>
                            <h3 class="fw-bold mb-0"><?= number_format($stats['paiements']['montant_total'] ?? 0, 2) ?> $</h3>
                        </div>
                        <i class="bi bi-cash-stack fs-1 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card h-100 animate__animated animate__fadeInLeft">
                <div class="card-header">
                    <i class="bi bi-person-lines-fill me-2"></i>Exportation Étudiants
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="<?= APP_URL ?>/index.php?controller=faculte&action=exporterEtudiants">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Filière</label>
                                <select name="filiere_id" class="form-select" id="etudFiliere">
                                    <option value="">Toutes</option>
                                    <?php foreach ($filieres as $f): ?>
                                    <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Promotion</label>
                                <select name="promotion_id" class="form-select" id="etudPromotion">
                                    <option value="">Toutes</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Statut Financier</label>
                            <select name="statut_frais" class="form-select">
                                <option value="">Tous les étudiants</option>
                                <option value="complet">Paiement Soldé</option>
                                <option value="partiel">Paiement Partiel</option>
                                <option value="aucun">En Dette Totale</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase">Seuil de paiement (%)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">Min</span>
                                <input type="number" name="seuil_min" class="form-control" placeholder="0">
                                <span class="input-group-text bg-light">Max</span>
                                <input type="number" name="seuil_max" class="form-control" placeholder="100">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase d-block">Format de sortie</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="format" value="pdf" id="etudPdf" checked>
                                <label class="btn btn-outline-danger border-2" for="etudPdf"><i class="bi bi-filetype-pdf me-2"></i>PDF</label>
                                <input type="radio" class="btn-check" name="format" value="excel" id="etudExcel">
                                <label class="btn btn-outline-success border-2" for="etudExcel"><i class="bi bi-filetype-xls me-2"></i>EXCEL</label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-3 mt-2">
                            <i class="bi bi-cloud-download-fill me-2"></i>Générer le listing
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card h-100 animate__animated animate__fadeInRight">
                <div class="card-header">
                    <i class="bi bi-currency-dollar me-2"></i>Flux de Trésorerie
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="<?= APP_URL ?>/index.php?controller=faculte&action=exporterPaiements">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Type de Frais</label>
                            <select name="type_frais_id" class="form-select">
                                <option value="">Toutes les rubriques</option>
                                <?php foreach ($typesFrais as $tf): ?>
                                <option value="<?= $tf['id'] ?>"><?= htmlspecialchars($tf['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Filière</label>
                                <select name="filiere_id" class="form-select" id="paiFiliere">
                                    <option value="">Toutes</option>
                                    <?php foreach ($filieres as $f): ?>
                                    <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nom']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Promotion</label>
                                <select name="promotion_id" class="form-select" id="paiPromotion">
                                    <option value="">Toutes</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Période du rapport</label>
                            <div class="input-group">
                                <input type="date" name="date_debut" class="form-control">
                                <span class="input-group-text"><i class="bi bi-arrow-right"></i></span>
                                <input type="date" name="date_fin" class="form-control">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase d-block">État de validation</label>
                            <select name="statut" class="form-select">
                                <option value="valide">✅ Uniquement validés</option>
                                <option value="en_attente">⏳ En attente</option>
                                <option value="rejete">❌ Rejetés</option>
                                <option value="">🔍 Tous les flux</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase d-block">Format de sortie</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="format" value="pdf" id="paiPdf" checked>
                                <label class="btn btn-outline-danger border-2" for="paiPdf"><i class="bi bi-filetype-pdf me-2"></i>PDF</label>
                                <input type="radio" class="btn-check" name="format" value="excel" id="paiExcel">
                                <label class="btn btn-outline-success border-2" for="paiExcel"><i class="bi bi-filetype-xls me-2"></i>EXCEL</label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-3 mt-2">
                            <i class="bi bi-file-earmark-spreadsheet-fill me-2"></i>Générer l'état financier
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row animate__animated animate__fadeInUp">
        <div class="col-12">
            <div class="card border-primary border-start border-4">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-lg-4">
                            <h5 class="fw-bold mb-1 text-dark"><i class="bi bi-search me-2"></i>Recherche rapide</h5>
                            <p class="text-muted small mb-lg-0">Accédez instantanément au dossier financier d'un étudiant via son matricule.</p>
                        </div>
                        <div class="col-lg-8">
                            <form method="GET" action="<?= APP_URL ?>/index.php" class="row g-2">
                                <input type="hidden" name="controller" value="faculte">
                                <input type="hidden" name="action" value="rechercherEtudiant">
                                <div class="col-sm-9">
                                    <input type="text" name="matricule" class="form-control form-control-lg bg-light" 
                                           placeholder="Ex: 19898" required>
                                </div>
                                <div class="col-sm-3">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        Vérifier <i class="bi bi-arrow-right-short"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Le code JavaScript reste structurellement le même mais sera plus réactif
document.addEventListener('DOMContentLoaded', function() {
    const loadPromotions = (filiereId, targetId) => {
        const promotion = document.getElementById(targetId);
        promotion.innerHTML = '<option value="">Chargement...</option>';
        
        if (filiereId) {
            fetch('<?= APP_URL ?>/index.php?controller=api&action=promotions&filiere_id=' + filiereId)
                .then(response => response.json())
                .then(data => {
                    promotion.innerHTML = '<option value="">Toutes les promotions</option>';
                    data.forEach(p => {
                        promotion.innerHTML += `<option value="${p.id}">${p.nom}</option>`;
                    });
                })
                .catch(() => {
                    promotion.innerHTML = '<option value="">Erreur de chargement</option>';
                });
        } else {
            promotion.innerHTML = '<option value="">Toutes les promotions</option>';
        }
    };

    document.getElementById('etudFiliere').addEventListener('change', e => loadPromotions(e.target.value, 'etudPromotion'));
    document.getElementById('paiFiliere').addEventListener('change', e => loadPromotions(e.target.value, 'paiPromotion'));
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>