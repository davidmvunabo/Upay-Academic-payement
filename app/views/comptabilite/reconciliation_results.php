<?php $this->view('layouts/header', $data); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title">Résultats de Réconciliation</h5>
                    <p class="card-text">Réconciliation effectuée le <?= date('d/m/Y H:i:s') ?></p>
                </div>
                
                <div class="card-body">
                    <?php if (isset($_SESSION['flash'])): ?>
                        <?php foreach ($_SESSION['flash'] as $type => $message): ?>
                            <div class="alert alert-<?= $type ?> alert-dismissible fade show" role="alert">
                                <?= $message ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php endforeach; ?>
                        <?php unset($_SESSION['flash']); ?>
                    <?php endif; ?>
                    
                    <!-- Statistiques de réconciliation -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card text-center bg-primary text-white">
                                <div class="card-body">
                                    <h3 class="card-title"><?= $stats['total_transactions'] ?></h3>
                                    <p class="card-text">Total transactions</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-center bg-success text-white">
                                <div class="card-body">
                                    <h3 class="card-title"><?= $stats['correspondances'] ?></h3>
                                    <p class="card-text">Correspondances</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-center bg-warning text-white">
                                <div class="card-body">
                                    <h3 class="card-title"><?= $stats['non_correspondants'] ?></h3>
                                    <p class="card-text">Non correspondants</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-center bg-danger text-white">
                                <div class="card-body">
                                    <h3 class="card-title"><?= $stats['fraudes_suspectes'] ?></h3>
                                    <p class="card-text">Fraudes suspectes</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Montant total des transactions:</label>
                                                <p class="font-weight-bold"><?= number_format($stats['montant_total'], 2) ?> USD</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Montant correspondant:</label>
                                                <p class="font-weight-bold text-success"><?= number_format($stats['montant_correspondant'], 2) ?> USD</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Taux de correspondance (transactions):</label>
                                                <p class="font-weight-bold"><?= $stats['taux_correspondance'] ?>%</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Taux de correspondance (montant):</label>
                                                <p class="font-weight-bold"><?= $stats['montant_correspondance'] ?>%</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between">
                                <form method="POST" action="index.php?controller=comptabilite&action=validateCorrespondances">
                                    <button type="submit" class="btn btn-success" 
                                            onclick="return confirm('Êtes-vous sûr de vouloir valider <?= count($results['correspondances']) ?> paiements?');">
                                        <i class="fas fa-check"></i> Valider les correspondances
                                    </button>
                                </form>
                                <a href="index.php?controller=comptabilite&action=exportReconciliation" 
                                   class="btn btn-info">
                                    <i class="fas fa-download"></i> Exporter les résultats
                                </a>
                                <a href="index.php?controller=comptabilite&action=reconciliation" 
                                   class="btn btn-secondary">
                                    <i class="fas fa-redo"></i> Nouvelle réconciliation
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Correspondances trouvées -->
                    <?php if (!empty($results['correspondances'])): ?>
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h6><i class="fas fa-check-circle"></i> Correspondances exactes (<?= count($results['correspondances']) ?>)</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Montant</th>
                                                <th>Nom déposant</th>
                                                <th>Numéro transaction</th>
                                                <th>Matricule étudiant</th>
                                                <th>Nom étudiant</th>
                                                <th>Faculté</th>
                                                <th>Type frais</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($results['correspondances'] as $item): ?>
                                                <tr>
                                                    <td><?= number_format($item['transaction']['montant'], 2) ?></td>
                                                    <td><?= $item['transaction']['nom_deposant'] ?></td>
                                                    <td><?= $item['transaction']['numero_transaction'] ?></td>
                                                    <td><?= $item['paiement']['matricule'] ?></td>
                                                    <td><?= $item['paiement']['etudiant_nom'] ?></td>
                                                    <td><?= $item['paiement']['faculte_sigle'] ?></td>
                                                    <td><?= $item['paiement']['type_frais_nom'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Doublons -->
                    <?php if (!empty($results['doublons'])): ?>
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-white">
                                <h6><i class="fas fa-exclamation-triangle"></i> Doublons (<?= count($results['doublons']) ?>)</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Montant</th>
                                                <th>Nom déposant</th>
                                                <th>Numéro transaction</th>
                                                <th>Nb correspondances</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($results['doublons'] as $item): ?>
                                                <tr>
                                                    <td><?= number_format($item['transaction']['montant'], 2) ?></td>
                                                    <td><?= $item['transaction']['nom_deposant'] ?></td>
                                                    <td><?= $item['transaction']['numero_transaction'] ?></td>
                                                    <td><?= count($item['paiements']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Non correspondants -->
                    <?php if (!empty($results['non_correspondants'])): ?>
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-white">
                                <h6><i class="fas fa-question-circle"></i> Non correspondants (<?= count($results['non_correspondants']) ?>)</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Montant</th>
                                                <th>Nom déposant</th>
                                                <th>Numéro transaction</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($results['non_correspondants'] as $transaction): ?>
                                                <tr>
                                                    <td><?= number_format($transaction['montant'], 2) ?></td>
                                                    <td><?= $transaction['nom_deposant'] ?></td>
                                                    <td><?= $transaction['numero_transaction'] ?></td>
                                                    <td><?= $transaction['date_transaction'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Fraudes suspectes -->
                    <?php if (!empty($results['fraudes_suspectes'])): ?>
                        <div class="card mb-4">
                            <div class="card-header bg-danger text-white">
                                <h6><i class="fas fa-shield-alt"></i> Fraudes suspectes (<?= count($results['fraudes_suspectes']) ?>)</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Montant</th>
                                                <th>Nom déposant</th>
                                                <th>Numéro transaction</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($results['fraudes_suspectes'] as $transaction): ?>
                                                <tr>
                                                    <td><?= number_format($transaction['montant'], 2) ?></td>
                                                    <td><?= $transaction['nom_deposant'] ?></td>
                                                    <td><?= $transaction['numero_transaction'] ?></td>
                                                    <td><?= $transaction['date_transaction'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->view('layouts/footer'); ?>
