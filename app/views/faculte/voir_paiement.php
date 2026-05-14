<?php 
// Charger le détecteur de fraude
require_once 'app/helpers/FraudDetector.php';
require_once 'app/models/Paiement.php';

$paiementModel = new Paiement();
$detector = new FraudDetector();

// Vérifier si une analyse existe déjà
$existingAnalysis = null;
if (!empty($paiement['analyse_fraude'])) {
    $existingAnalysis = json_decode($paiement['analyse_fraude'], true);
}

// Analyser le bordereau si demandé
$newAnalysis = null;
if (isset($_GET['analyser']) && $_GET['analyser'] === '1') {
    $newAnalysis = $detector->analyze($paiement['fichier_bordereau']);
    // Sauvegarder les résultats
    $paiementModel->saveAnalysisResult($paiement['id'], $newAnalysis);
    $existingAnalysis = $newAnalysis;
}

include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=faculte&action=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=faculte&action=paiements">Paiements</a></li>
                <li class="breadcrumb-item active">Détails</li>
            </ol>
        </nav>
        <h1 class="page-title"><i class="bi bi-receipt me-2"></i>Détails du Paiement</h1>
    </div>
    
    <div class="row g-4">
        <!-- Informations du paiement -->
        <div class="col-lg-6">
            <div class="card h-100 animate__animated animate__fadeInLeft">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informations</h5>
                    <?php if ($paiement['statut'] === 'valide'): ?>
                    <span class="badge bg-success fs-6">Validé</span>
                    <?php elseif ($paiement['statut'] === 'rejete'): ?>
                    <span class="badge bg-danger fs-6">Rejeté</span>
                    <?php else: ?>
                    <span class="badge bg-warning text-dark fs-6">En attente</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-6">
                            <p class="text-muted mb-1">N° Reçu</p>
                            <h5><?= htmlspecialchars($paiement['numero_recu'] ?? '-') ?></h5>
                        </div>
                        <div class="col-6">
                            <p class="text-muted mb-1">Date de soumission</p>
                            <h5><?= date('d/m/Y H:i', strtotime($paiement['created_at'])) ?></h5>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h6 class="text-muted mb-3">Étudiant</h6>
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <h6 class="mb-0"><?= htmlspecialchars($paiement['etudiant_nom']) ?></h6>
                            <small class="text-muted"><?= htmlspecialchars($paiement['matricule']) ?></small>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <p class="text-muted mb-1">Email</p>
                            <p class="mb-0"><?= htmlspecialchars($paiement['etudiant_email']) ?></p>
                        </div>
                        <div class="col-6">
                            <p class="text-muted mb-1">Téléphone</p>
                            <p class="mb-0"><?= htmlspecialchars($paiement['etudiant_telephone'] ?? '-') ?></p>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <p class="text-muted mb-1">Filière</p>
                            <p class="mb-0"><?= htmlspecialchars($paiement['filiere_nom']) ?></p>
                        </div>
                        <div class="col-6">
                            <p class="text-muted mb-1">Promotion</p>
                            <p class="mb-0"><?= htmlspecialchars($paiement['promotion_nom']) ?></p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h6 class="text-muted mb-3">Détails du Paiement</h6>
                    <table class="table table-sm">
                        <tr>
                            <td class="text-muted">Type de Frais:</td>
                            <td><strong><?= htmlspecialchars($paiement['type_frais_nom']) ?></strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Montant payé:</td>
                            <td><strong class="text-primary fs-5"><?= number_format($paiement['montant'], 2) ?> $</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">N° Transaction:</td>
                            <td><?= htmlspecialchars($paiement['numero_transaction']) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Agent:</td>
                            <td><?= htmlspecialchars($paiement['agent_paiement']) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Année académique:</td>
                            <td><?= htmlspecialchars($paiement['annee_academique']) ?></td>
                        </tr>
                    </table>
                    
                    <?php if ($paiement['statut'] === 'rejete' && $paiement['motif_rejet']): ?>
                    <div class="alert alert-danger mt-3">
                        <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Motif du rejet</h6>
                        <p class="mb-0"><?= htmlspecialchars($paiement['motif_rejet']) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Bordereau et Actions -->
        <div class="col-lg-6">
            <div class="card mb-4 animate__animated animate__fadeInRight">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-image me-2"></i>Bordereau</h5>
                    <a href="<?= $_SERVER['REQUEST_URI'] ?>&analyser=1" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-search me-1"></i>Analyser
                    </a>
                </div>
                <div class="card-body">
                    <div class="document-preview text-center">
                        <?php 
                        $ext = pathinfo($paiement['fichier_bordereau'], PATHINFO_EXTENSION);
                        if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])): 
                        ?>
                        <img src="<?= APP_URL ?>/<?= htmlspecialchars($paiement['fichier_bordereau']) ?>" 
                             alt="Bordereau" class="img-fluid rounded" style="max-height: 400px;">
                        <?php elseif (strtolower($ext) === 'pdf'): ?>
                        <div class="pdf-preview-container">
                            <iframe src="https://docs.google.com/viewer?url=<?= urlencode(APP_URL . '/' . htmlspecialchars($paiement['fichier_bordereau'])) ?>&embedded=true" 
                                    class="pdf-viewer" 
                                    style="width: 100%; height: 400px; border: 1px solid #dee2e6; border-radius: 8px;">
                            </iframe>
                            <div class="mt-2">
                                <a href="<?= APP_URL ?>/<?= htmlspecialchars($paiement['fichier_bordereau']) ?>" 
                                   target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Ouvrir dans un nouvel onglet
                                </a>
                                <a href="<?= APP_URL ?>/<?= htmlspecialchars($paiement['fichier_bordereau']) ?>" 
                                   download="bordereau_<?= $paiement['id'] ?>.pdf" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-download me-1"></i>Télécharger
                                </a>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="py-5">
                            <i class="bi bi-file-earmark text-secondary" style="font-size: 5rem;"></i>
                            <p class="mt-3 mb-0">Document (<?= strtoupper($ext) ?>)</p>
                            <a href="<?= APP_URL ?>/<?= htmlspecialchars($paiement['fichier_bordereau']) ?>" 
                               target="_blank" class="btn btn-outline-primary mt-3">
                                <i class="bi bi-eye me-2"></i>Voir le document
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($existingAnalysis): ?>
                    <!-- Résultat de l'analyse -->
                    <div class="mt-3">
                        <?php 
                        $statusClass = 'success';
                        $statusIcon = 'check-circle';
                        $statusText = 'Document authentique';
                        
                        if ($existingAnalysis['risk_level'] === 'high') {
                            $statusClass = 'danger';
                            $statusIcon = 'exclamation-triangle';
                            $statusText = 'Document suspect - Risque élevé';
                        } elseif ($existingAnalysis['risk_level'] === 'medium') {
                            $statusClass = 'warning';
                            $statusIcon = 'exclamation-circle';
                            $statusText = 'Anomalies détectées';
                        } elseif ($existingAnalysis['risk_level'] === 'unknown') {
                            $statusClass = 'secondary';
                            $statusIcon = 'question-circle';
                            $statusText = 'Analyse impossible';
                        }
                        ?>
                        
                        <div class="alert alert-<?= $statusClass ?>">
                            <div class="text-center mb-3">
                                <i class="bi bi-<?= $statusIcon ?>" style="font-size: 2rem;"></i>
                                <h6 class="mt-2 mb-0"><?= $statusText ?></h6>
                                <?php if (isset($existingAnalysis['risk_score'])): ?>
                                <small class="text-muted">Score de risque: <?= $existingAnalysis['risk_score'] ?></small>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (!empty($existingAnalysis['details'])): ?>
                            <div class="mt-3">
                                <h6 class="mb-2">Détails de l'analyse:</h6>
                                <?php foreach ($existingAnalysis['details'] as $detail): ?>
                                <div class="d-flex align-items-center py-1">
                                    <i class="bi bi-<?= $detail['passed'] ? 'check-circle text-success' : 'x-circle text-danger' ?> me-2"></i>
                                    <div>
                                        <strong><?= htmlspecialchars($detail['title']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($detail['message']) ?></small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="mt-3">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Information:</strong> Aucune analyse de fraude n'a encore été effectuée sur ce bordereau.
                            Cliquez sur "Analyser" pour lancer une vérification automatique.
                            <hr class="my-2">
                            <small class="text-muted">
                                <i class="bi bi-shield-check me-1"></i>L'analyse prend en charge les fichiers images (JPG, PNG) et les documents PDF.
                            </small>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if ($paiement['statut'] === 'en_attente'): ?>
            <?php if (isset($paiement['type_frais_code']) && $paiement['type_frais_code'] === 'ACAD'): ?>
            <!-- Message pour les frais académiques - réservé à la comptabilité -->
            <div class="card animate__animated animate__fadeInRight animate__delay-1s">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Action Réservée à la Comptabilité</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning mb-3">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Ce paiement est de type "Frais Académiques".</strong><br>
                        Les paiements de ce type ne peuvent être traités que par la Comptabilité.<br>
                        Veuillez diriger l'étudiant vers le service de la comptabilité pour le traitement de ce paiement.
                    </div>
                    <div class="d-grid">
                        <a href="<?= APP_URL ?>/index.php?controller=faculte&action=paiements" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Retour à la liste des paiements
                        </a>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <!-- Actions de validation -->
            <div class="card animate__animated animate__fadeInRight animate__delay-1s">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-check2-square me-2"></i>Actions</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= APP_URL ?>/index.php?controller=faculte&action=validerPaiement" id="validationForm">
                        <input type="hidden" name="id" value="<?= $paiement['id'] ?>">
                        
                        <div class="d-grid gap-3">
                            <button type="button" class="btn btn-success btn-lg" onclick="confirmValidation()">
                                <i class="bi bi-check-circle me-2"></i>Valider le Paiement
                            </button>
                            
                            <button type="button" class="btn btn-danger btn-lg" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                <i class="bi bi-x-circle me-2"></i>Rejeter le Paiement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>
            <?php elseif ($paiement['statut'] === 'rejete'): ?>
            <?php if (isset($paiement['type_frais_code']) && $paiement['type_frais_code'] === 'ACAD'): ?>
            <!-- Message pour les frais académiques revalidés - réservé à la comptabilité -->
            <div class="card animate__animated animate__fadeInRight animate__delay-1s">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Action Réservée à la Comptabilité</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning mb-3">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Ce paiement est de type "Frais Académiques".</strong><br>
                        Les paiements de ce type, même rejetés, ne peuvent être traités que par la Comptabilité.<br>
                        Veuillez diriger l'étudiant vers le service de la comptabilité pour toute revalidation.
                    </div>
                    <div class="d-grid">
                        <a href="<?= APP_URL ?>/index.php?controller=faculte&action=paiements" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Retour à la liste des paiements
                        </a>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <!-- Actions de revalidation -->
            <div class="card animate__animated animate__fadeInRight animate__delay-1s">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-arrow-repeat me-2"></i>Revalidation</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-3">
                        <i class="bi bi-info-circle me-2"></i>
                        Ce paiement a été rejeté. Vous pouvez le revalider après que l'étudiant ait présenté la preuve de paiement physiquement.
                    </div>
                    
                    <form method="POST" action="<?= APP_URL ?>/index.php?controller=faculte&action=revaliderPaiement" id="revalidationForm">
                        <input type="hidden" name="id" value="<?= $paiement['id'] ?>">
                        
                        <div class="mb-3">
                            <label for="commentaire" class="form-label">Commentaire (optionnel)</label>
                            <textarea class="form-control" id="commentaire" name="commentaire" rows="3" 
                                      placeholder="Notez les détails de la vérification physique..."></textarea>
                        </div>
                        
                        <div class="d-grid">
                            <button type="button" class="btn btn-success btn-lg" onclick="confirmRevalidation()">
                                <i class="bi bi-check-circle me-2"></i>Revalider le Paiement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal de rejet (masqué pour les frais académiques) -->
<?php if (!isset($paiement['type_frais_code']) || $paiement['type_frais_code'] !== 'ACAD'): ?>
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-x-circle me-2"></i>Rejeter le Paiement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?controller=faculte&action=validerPaiement">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $paiement['id'] ?>">
                    <input type="hidden" name="validation_action" value="rejeter">
                    
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        L'étudiant sera notifié et aura 3 jours pour présenter ses justificatifs à la comptabilité.
                    </div>
                    
                    <div class="mb-3">
                        <label for="motif" class="form-label">Motif du rejet <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="motif" name="motif" rows="4" required 
                                  placeholder="Expliquez la raison du rejet..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-2"></i>Confirmer le Rejet
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php 
$extraScripts = <<<SCRIPT
<script>
function confirmValidation() {
    Swal.fire({
        title: 'Valider ce paiement?',
        text: "Cette action confirmera le paiement de l'étudiant.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Oui, valider!',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('validationForm');
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'validation_action';
            input.value = 'valider';
            form.appendChild(input);
            form.submit();
        }
    });
}

function confirmRevalidation() {
    Swal.fire({
        title: 'Revalider ce paiement?',
        text: "Cette action validera le paiement après présentation de la preuve physique. L'étudiant sera notifié.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Oui, revalider!',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('revalidationForm');
            form.submit();
        }
    });
}
</script>
SCRIPT;

include 'app/views/layouts/footer.php'; 
?>
