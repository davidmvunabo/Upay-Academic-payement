<?php include 'app/views/layouts/header.php'; ?>

<style>
    .card { transition: transform 0.2s; }
    .card:hover { transform: translateY(-5px); }
    
    /* Configuration de l'impression PDF */
    @media print {
        /* Masquer tout le reste de la page */
        body * { visibility: hidden; }
        /* Afficher uniquement le contenu du modal */
        #rapportModalBody, #rapportModalBody * { visibility: visible; }
        #rapportModalBody { 
            position: absolute; 
            left: 0; 
            top: 0; 
            width: 100%; 
            padding: 20px;
        }
        /* Masquer les boutons et éléments d'interface sur le PDF */
        .btn, .btn-close, .modal-footer, .no-print, .dataTables_filter { display: none !important; }
        /* Forcer l'affichage de l'en-tête d'impression */
        .print-header { display: block !important; margin-bottom: 30px; }
    }
    
    /* Masquer l'en-tête d'impression sur l'écran normal */
    .print-header { display: none; }
    
</style>

<div class="container-fluid mt-5 pt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">
                <i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>Rapports et Statistiques
            </h1>
            <p class="text-muted mb-0">Analysez vos finances et exportez vos rapports au format PDF ou Excel.</p>
        </div>
        <div class="no-print">
            <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=dashboard" class="btn btn-outline-secondary shadow-sm">
                <i class="bi bi-arrow-left me-1"></i>Retour au Dashboard
            </a>
        </div>
    </div>

    <div class="row g-4 mb-5 no-print">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0 small text-uppercase fw-bold">Rapport Périodique</h5>
                </div>
                <div class="card-body">
                    <form id="rapportForm">
                        <div class="mb-3">
                            <label class="form-label small">Date de début</label>
                            <input type="date" name="date_debut" class="form-control" value="<?= date('Y-m-01') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Date de fin</label>
                            <input type="date" name="date_fin" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>
                        <button type="button" onclick="visualiserRapport('Périodique')" class="btn btn-primary w-100" id="btnVisualiser">
                            <i class="bi bi-eye me-1"></i>Visualiser
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0 small text-uppercase fw-bold">Rapport Mensuel</h5>
                </div>
                <div class="card-body">
                    <form id="rapportMensuelForm">
                        <div class="mb-3">
                            <label class="form-label small">Choisir le mois</label>
                            <input type="month" name="mois" class="form-control" value="<?= date('Y-m') ?>">
                        </div>
                        <div class="mt-auto">
                            <button type="button" onclick="visualiserRapportMensuel('Mensuel')" class="btn btn-info text-white w-100" id="btnRapportMensuel">
                                <i class="bi bi-calendar-check me-1"></i>Générer le mois
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0 small text-uppercase fw-bold">Rapport Annuel</h5>
                </div>
                <div class="card-body">
                    <form id="rapportAnnuelForm">
                        <div class="mb-3">
                            <label class="form-label small">Choisir l'année</label>
                            <select name="annee" class="form-select">
                                <?php for($i=date('Y'); $i>=date('Y')-4; $i--): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <button type="button" onclick="visualiserRapportAnnuel('Annuel')" class="btn btn-success w-100" id="btnRapportAnnuel">
                            <i class="bi bi-graph-up me-1"></i>Générer l'année
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 no-print">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted mb-3">Évolution des recettes</h6>
                <canvas id="evolutionChart" height="250"></canvas>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted mb-3">Répartition par statut</h6>
                <canvas id="statutChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="rapportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header no-print">
                <h5 class="modal-title">Aperçu du Rapport</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="rapportModalBody">
                
                <div class="print-header text-center border-bottom pb-3">
                    <h1 style="color: #0d6efd; font-weight: bold; margin-bottom: 0;">UPAY</h1>
                    <p class="mb-2">Système de Gestion des Paiements Académiques</p>
                    <h4 id="titreRapportModal" class="text-uppercase fw-bold mt-3"></h4>
                    <p class="text-muted">Rapport généré à partir de <strong>Upay</strong> le système de gestion des paiements académique.</p>
                    <div class="d-flex justify-content-between mt-4 px-3">
                        <span>Date : <?= date('d/m/Y') ?></span>
                        <span>Heure : <?= date('H:i') ?></span>
                    </div>
                </div>

                <div id="tableContainer" class="mt-4">
                    </div>

            </div>
            <div class="modal-footer no-print">
                <button type="button" class="btn btn-outline-success" onclick="exporterExcel()">
                    <i class="bi bi-file-earmark-excel me-1"></i>Exporter vers Excel
                </button>
                <button type="button" class="btn btn-danger" onclick="window.print()">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Imprimer en PDF
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
/**
 * FONCTIONS DE RÉCUPÉRATION AJAX
 */

function visualiserRapport(label) { lancerAppel('rapportForm', 'btnVisualiser', 'getRapportData', label); }
function visualiserRapportMensuel(label) { lancerAppel('rapportMensuelForm', 'btnRapportMensuel', 'getRapportMensuelData', label); }
function visualiserRapportAnnuel(label) { lancerAppel('rapportAnnuelForm', 'btnRapportAnnuel', 'getRapportAnnuelData', label); }

function lancerAppel(formId, btnId, action, label) {
    const btn = document.getElementById(btnId);
    const originalText = btn.innerHTML;
    
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    const formData = new FormData(document.getElementById(formId));
    
    fetch(`index.php?controller=comptabilite&action=${action}`, {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('titreRapportModal').innerText = "Rapport " + label;
        genererTableauHTML(data);
        const monModal = new bootstrap.Modal(document.getElementById('rapportModal'));
        monModal.show();
    })
    .catch(err => alert("Erreur lors de la récupération des données."))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalText;
    });
}

function genererTableauHTML(data) {
    const container = document.getElementById('tableContainer');
    if(data.error) {
        container.innerHTML = `<div class="alert alert-warning">${data.error}</div>`;
        return;
    }

    let lignes = (data.paiements && data.paiements.length > 0) 
        ? data.paiements.map(p => `
            <tr>
                <td>${p.etudiant_nom}</td>
                <td class="text-center">${p.matricule}</td>
                <td>${p.type_frais_nom}</td>
                <td class="text-end fw-bold">${parseFloat(p.montant).toFixed(2)} $</td>
                <td class="text-center">${p.created_at}</td>
                <td class="text-center">${p.statut}</td>
            </tr>`).join('')
        : '<tr><td colspan="6" class="text-center">Aucune transaction trouvée.</td></tr>';

    container.innerHTML = `
        <table class="table table-bordered table-striped" id="tableExportable">
            <thead class="table-dark">
                <tr>
                    <th>Étudiant</th>
                    <th class="text-center">Matricule</th>
                    <th>Type de Frais</th>
                    <th class="text-end">Montant</th>
                    <th class="text-center">Date</th>
                    <th class="text-center">Statut</th>
                </tr>
            </thead>
            <tbody>${lignes}</tbody>
            <tfoot class="table-secondary">
                <tr>
                    <td colspan="3" class="text-end fw-bold">TOTAL GÉNÉRAL</td>
                    <td class="text-end fw-bold text-primary">${parseFloat(data.stats.montant_total || 0).toFixed(2)} $</td>
                    <td colspan="2" class="text-center">${data.stats.total || 0} transaction(s)</td>
                </tr>
            </tfoot>
        </table>`;
}

/**
 * EXPORT EXCEL (Format .xls)
 */
function exporterExcel() {
    const table = document.getElementById("tableExportable");
    if(!table) return;

    const titre = document.getElementById('titreRapportModal').innerText;
    const meta = `<table><tr><td colspan="6" style="font-size:20px; font-weight:bold; color:#0d6efd;">UPAY</td></tr>
                  <tr><td colspan="6">${titre}</td></tr>
                  <tr><td colspan="6">Rapport généré à partir de Upay le système de gestion des paiements académique.</td></tr></table>`;
    
    const uri = 'data:application/vnd.ms-excel;charset=utf-8,' + encodeURIComponent(meta + table.outerHTML);
    
    const lien = document.createElement("a");
    lien.href = uri;
    lien.download = titre.replace(/ /g, "_") + "_" + new Date().getTime() + ".xls";
    document.body.appendChild(lien);
    lien.click();
    document.body.removeChild(lien);
}

/**
 * INITIALISATION DES GRAPHIQUES (ÉCRAN SEULEMENT)
 */
document.addEventListener('DOMContentLoaded', function() {
    const ctxEv = document.getElementById('evolutionChart');
    if(ctxEv) {
        new Chart(ctxEv, {
            type: 'line',
            data: {
                labels: <?= json_encode($stats['evolution']['labels'] ?? []) ?>,
                datasets: [{
                    label: 'Recettes ($)',
                    data: <?= json_encode($stats['evolution']['data'] ?? []) ?>,
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    fill: true,
                    tension: 0.3
                }]
            }
        });
    }

    const ctxSt = document.getElementById('statutChart');
    if(ctxSt) {
        new Chart(ctxSt, {
            type: 'doughnut',
            data: {
                labels: ['Validés', 'En attente', 'Rejetés'],
                datasets: [{
                    data: [
                        <?= $stats['paiements']['valides'] ?? 0 ?>,
                        <?= $stats['paiements']['en_attente'] ?? 0 ?>,
                        <?= $stats['paiements']['rejetes'] ?? 0 ?>
                    ],
                    backgroundColor: ['#198754', '#ffc107', '#dc3545']
                }]
            }
        });
    }
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>