<?php
/**
 * Page de recherche des transactions validées - Correction Impression
 * UPay - ULPGL Goma
 */
?>

<?php require_once 'app/views/layouts/header.php'; ?>

<style>
    /* Zone d'en-tête pour l'impression uniquement */
    .print-only { display: none; }

    @media print {
        /* Masquer tout le site (Header, Sidebar, Footer, Formulaires) */
        body * { visibility: hidden; }
        header, footer, .no-print, nav, .btn, .form-control { display: none !important; }

        /* Afficher uniquement la zone de rapport */
        #sectionPrint, #sectionPrint * { 
            visibility: visible; 
        }

        /* Réinitialiser la position pour l'impression */
        #sectionPrint {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            display: block !important;
        }

        /* Afficher l'en-tête spécifique au rapport */
        .print-only { 
            display: block !important; 
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }

        /* Forcer les couleurs et le style de tableau */
        .table { width: 100% !important; border-collapse: collapse !important; }
        .table-dark { background-color: #343a40 !important; color: white !important; }
        .badge { border: 1px solid #ccc !important; color: #000 !important; }
    }
</style>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm" id="sectionPrint">
                
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center no-print">
                    <h4 class="mb-0">Recherche des Transactions Validées</h4>
                    <div>
                        <?php if (!empty($transactions)): ?>
                            <button onclick="exportTableToExcel('tableTransactions', 'Transactions_Validees')" class="btn btn-light btn-sm">
                                <i class="fas fa-file-excel text-success"></i> Excel
                            </button>
                            <button onclick="window.print()" class="btn btn-light btn-sm">
                                <i class="fas fa-file-pdf text-danger"></i> Imprimer / PDF
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card-body">
                    <div class="print-only">
                        <h1 style="color: #0d6efd; margin-bottom: 5px;">UPAY</h1>
                        <h3 style="text-transform: uppercase;">Rapport des Transactions Validées</h3>
                        <p>Rapport généré à partir de <strong>Upay</strong> le système de gestion des paiements académique.</p>
                        <div style="display: flex; justify-content: space-between; margin-top: 20px;">
                            <span>Date : <?php echo date('d/m/Y'); ?></span>
                            <span>ULPGL - GOMA</span>
                        </div>
                    </div>

                    <form method="GET" action="index.php" class="mb-4 no-print">
                        <input type="hidden" name="controller" value="comptabilite">
                        <input type="hidden" name="action" value="transactionsValidees">
                        
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">N° Transaction</label>
                                <input type="text" name="numero_transaction" class="form-control" value="<?php echo htmlspecialchars($_GET['numero_transaction'] ?? ''); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">N° Reçu</label>
                                <input type="text" name="numero_recu" class="form-control" value="<?php echo htmlspecialchars($_GET['numero_recu'] ?? ''); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Matricule</label>
                                <input type="text" name="matricule" class="form-control" value="<?php echo htmlspecialchars($_GET['matricule'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="mt-3 text-end">
                            <button type="submit" class="btn btn-primary">Rechercher</button>
                            <a href="index.php?controller=comptabilite&action=transactionsValidees" class="btn btn-secondary">Réinitialiser</a>
                        </div>
                    </form>

                    <?php if (!empty($transactions)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered" id="tableTransactions">
                                <thead class="table-dark">
                                    <tr>
                                        <th>N° Transaction</th>
                                        <th>N° Reçu</th>
                                        <th>Matricule</th>
                                        <th>Étudiant</th>
                                        <th>Frais</th>
                                        <th class="text-end">Montant</th>
                                        <th>Date</th>
                                        <th class="no-print text-center">Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $totalMontant = 0;
                                    foreach ($transactions as $transaction): 
                                        $totalMontant += $transaction['montant'];
                                    ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($transaction['numero_transaction']); ?></td>
                                            <td><?php echo htmlspecialchars($transaction['numero_recu']); ?></td>
                                            <td><?php echo htmlspecialchars($transaction['matricule']); ?></td>
                                            <td><?php echo htmlspecialchars($transaction['etudiant_nom']); ?></td>
                                            <td><?php echo htmlspecialchars($transaction['type_frais_nom']); ?></td>
                                            <td class="text-end fw-bold"><?php echo number_format($transaction['montant'], 2, ',', ' '); ?> $</td>
                                            <td><?php echo date('d/m/Y', strtotime($transaction['created_at'])); ?></td>
                                            <td class="no-print text-center">
                                                <span class="badge bg-success">Validé</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-info fw-bold">
                                        <td colspan="5" class="text-end">MONTANT TOTAL DES TRANSACTIONS</td>
                                        <td class="text-end text-primary"><?php echo number_format($totalMontant, 2, ',', ' '); ?> $</td>
                                        <td colspan="2" class="no-print"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning no-print">Aucune transaction trouvée.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
/**
 * Exportation Excel
 */
function exportTableToExcel(tableID, filename = ''){
    let tableSelect = document.getElementById(tableID);
    let tableHTML = `
        <table>
            <tr><td colspan="6" style="font-weight:bold; font-size:18px;">UPAY - ULPGL Goma</td></tr>
            <tr><td colspan="6">Rapport généré à partir de Upay le système de gestion des paiements académique.</td></tr>
            <tr><td></td></tr>
        </table>
    ` + tableSelect.outerHTML;

    let blob = new Blob(['\ufeff', tableHTML], { type: 'application/vnd.ms-excel' });
    let downloadLink = document.createElement("a");
    downloadLink.href = URL.createObjectURL(blob);
    downloadLink.download = filename + ".xls";
    downloadLink.click();
}
</script>

<?php require_once 'app/views/layouts/footer.php'; ?>