<?php $this->view('layouts/header', $data); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title">Réconciliation Comptable</h5>
                    <p class="card-text">Importez un fichier contenant les transactions bancaires pour valider automatiquement les paiements en attente.</p>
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
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle"></i> Instructions</h6>
                                <ul>
                                    <li>Téléchargez le modèle de fichier CSV fourni</li>
                                    <li>Remplissez le fichier avec les transactions bancaires</li>
                                    <li>Importez le fichier pour effectuer la réconciliation</li>
                                    <li>Vérifiez les correspondances trouvées et validez les paiements</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <h6><i class="fas fa-download"></i> Télécharger le modèle</h6>
                                </div>
                                <div class="card-body text-center">
                                    <p>Format de fichier attendu:</p>
                                    <ul class="list-unstyled">
                                        <li><code>Montant</code> - Montant de la transaction</li>
                                        <li><code>Nom du deposant</code> - Nom complet du déposant</li>
                                        <li><code>Numero de transaction</code> - Numéro unique de transaction</li>
                                        <li><code>Date de transaction</code> - Date de la transaction</li>
                                        <li><code>Reference</code> - Référence de la transaction</li>
                                        <li><code>Banque</code> - Nom de la banque</li>
                                        <li><code>Agence</code> - Agence bancaire</li>
                                    </ul>
                                    <a href="index.php?controller=comptabilite&action=downloadReconciliationTemplate" 
                                       class="btn btn-success btn-block">
                                        <i class="fas fa-file-csv"></i> Télécharger le modèle CSV
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h6><i class="fas fa-upload"></i> Importer un fichier</h6>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="index.php?controller=comptabilite&action=processReconciliation" 
                                          enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label for="fichier_comptable">Sélectionner le fichier</label>
                                            <input type="file" class="form-control-file" id="fichier_comptable" 
                                                   name="fichier_comptable" accept=".csv,.xlsx,.xls" required>
                                            <small class="form-text text-muted">
                                                Formats acceptés: CSV, Excel (XLS, XLSX) - Taille max: 10MB
                                            </small>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fas fa-sync-alt"></i> Effectuer la réconciliation
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="alert alert-secondary">
                                <h6><i class="fas fa-info-circle"></i> Types de paiement gérés</h6>
                                <ul class="mb-0">
                                    <li><strong>Comptabilité:</strong> Réconciliation des paiements de type "Frais Académiques" (ACAD) pour tous les étudiants</li>
                                    <li><strong>Facultés:</strong> Réconciliation des paiements autres que les frais académiques pour leurs propres étudiants</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card bg-warning text-white">
                                <div class="card-header">
                                    <h6><i class="fas fa-shield-alt"></i> Sécurité et Validation</h6>
                                </div>
                                <div class="card-body">
                                    <p>Le système vérifie automatiquement:</p>
                                    <ul>
                                        <li>La correspondance entre le montant du paiement et la transaction</li>
                                        <li>La similitude du nom du déposant et du nom de l'étudiant</li>
                                        <li>L'exactitude du numéro de transaction</li>
                                        <li>Les transactions suspects (montant trop élevé, données incohérentes)</li>
                                    </ul>
                                    <p class="mb-0">Toutes les correspondances sont vérifiables avant validation definitive.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->view('layouts/footer'); ?>
