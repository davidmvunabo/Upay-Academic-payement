<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-clipboard-check me-2"></i>Traitement du Paiement</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=paiements">Paiements</a></li>
                    <li class="breadcrumb-item active">Traitement</li>
                </ol>
            </nav>
        </div>
        <a href="<?= APP_URL ?>/index.php?controller=comptabilite&action=paiements" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Retour
        </a>
    </div>
    
    <div class="row g-4">
        <!-- Informations du paiement -->
        <div class="col-lg-6">
            <div class="card h-100 animate__animated animate__fadeInLeft">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informations du Paiement</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Référence:</div>
                        <div class="col-sm-8"><code class="fs-5"><?= htmlspecialchars($paiement['numero_recu']) ?></code></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Montant:</div>
                        <div class="col-sm-8"><strong class="fs-4 text-primary"><?= number_format($paiement['montant'], 2) ?> $</strong></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Type de Frais:</div>
                        <div class="col-sm-8"><?= htmlspecialchars($paiement['type_frais_nom']) ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">N° Transaction:</div>
                        <div class="col-sm-8"><code><?= htmlspecialchars($paiement['numero_transaction']) ?></code></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Agent:</div>
                        <div class="col-sm-8"><?= htmlspecialchars($paiement['agent_paiement']) ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Date Soumission:</div>
                        <div class="col-sm-8"><?= date('d/m/Y à H:i', strtotime($paiement['created_at'])) ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Statut:</div>
                        <div class="col-sm-8">
                            <?php if ($paiement['statut'] === 'valide'): ?>
                            <span class="badge bg-success fs-6">Validé</span>
                            <?php elseif ($paiement['statut'] === 'rejete'): ?>
                            <span class="badge bg-danger fs-6">Rejeté</span>
                            <?php else: ?>
                            <span class="badge bg-warning text-dark fs-6">En attente</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if ($paiement['statut'] !== 'en_attente'): ?>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Traité par:</div>
                        <div class="col-sm-8"><?= htmlspecialchars($paiement['faculte_validateur_id'] ?? 'N/A'), $paiement['faculte_nom'] ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Date Traitement:</div>
                        <div class="col-sm-8"><?= $paiement['date_validation_faculte'] ? date('d/m/Y à H:i', strtotime($paiement['date_validation_faculte'])) : 'N/A' ?></div>
                    </div>
                    <?php if ($paiement['motif_rejet']): ?>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Motif Rejet:</div>
                        <div class="col-sm-8 text-danger"><?= htmlspecialchars($paiement['motif_rejet']) ?></div>
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Informations de l'étudiant -->
        <div class="col-lg-6">
            <div class="card h-100 animate__animated animate__fadeInRight">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person me-2"></i>Informations de l'Étudiant</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="bi bi-person-fill text-primary fs-1"></i>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Matricule:</div>
                        <div class="col-sm-8"><strong><?= htmlspecialchars($etudiant['matricule']) ?></strong></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Nom Complet:</div>
                        <div class="col-sm-8"><?= htmlspecialchars($etudiant['nom_complet']) ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Email:</div>
                        <div class="col-sm-8"><?= htmlspecialchars($etudiant['email']) ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Téléphone:</div>
                        <div class="col-sm-8"><?= htmlspecialchars($etudiant['telephone']) ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Faculté:</div>
                        <div class="col-sm-8"><span class="badge bg-primary"><?= htmlspecialchars($etudiant['faculte_sigle']) ?></span></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Filière:</div>
                        <div class="col-sm-8"><?= htmlspecialchars($etudiant['filiere_nom']) ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Promotion:</div>
                        <div class="col-sm-8"><?= htmlspecialchars($etudiant['promotion_nom']) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bordereau -->
    <div class="row g-4 mt-2">
        <div class="col-lg-8">
            <div class="card animate__animated animate__fadeInUp">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-image me-2"></i>Bordereau / Reçu</h5>
                    <button type="button" class="btn btn-sm btn-outline-info" id="btnAnalyser">
                        <i class="bi bi-shield-check me-1"></i>Analyser
                    </button>
                </div>
                <div class="card-body text-center">
                    <?php 
                    $ext = strtolower(pathinfo($paiement['fichier_bordereau'], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): 
                    ?>
                    <img src="<?= APP_URL ?>/<?= $paiement['fichier_bordereau'] ?>" 
                         alt="Bordereau" class="img-fluid rounded shadow" style="max-height: 500px;">
                    <?php elseif ($ext === 'pdf'): ?>
                    <div class="pdf-preview-container">
                        <iframe src="https://docs.google.com/viewer?url=<?= urlencode(APP_URL . '/' . $paiement['fichier_bordereau']) ?>&embedded=true" 
                                class="pdf-viewer" 
                                style="width: 100%; height: 500px; border: 1px solid #dee2e6; border-radius: 8px;">
                        </iframe>
                        <div class="mt-2">
                            <a href="<?= APP_URL ?>/<?= $paiement['fichier_bordereau'] ?>" 
                               target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Ouvrir dans un nouvel onglet
                            </a>
                            <a href="<?= APP_URL ?>/<?= $paiement['fichier_bordereau'] ?>" 
                               download="bordereau_<?= $paiement['id'] ?>.pdf" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-download me-1"></i>Télécharger
                            </a>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="py-5 text-muted">
                        <i class="bi bi-file-earmark fs-1 d-block mb-2"></i>
                        <p>Fichier: <?= htmlspecialchars(basename($paiement['fichier_bordereau'])) ?></p>
                        <a href="<?= APP_URL ?>/<?= $paiement['fichier_bordereau'] ?>" 
                           class="btn btn-primary" download>
                            <i class="bi bi-download me-1"></i>Télécharger
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Analyse et Actions -->
        <div class="col-lg-4">
            <!-- Résultat de l'analyse -->
            <div class="card mb-4 animate__animated animate__fadeInRight" id="analyseCard" style="display: none;">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-shield-check me-2"></i>Résultat de l'Analyse</h5>
                </div>
                <div class="card-body" id="analyseResult">
                    <!-- Résultat dynamique -->
                </div>
            </div>
            
            <!-- Actions -->
            <?php if ($paiement['statut'] === 'en_attente'): ?>
            <div class="card animate__animated animate__fadeInRight">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-check2-square me-2"></i>Actions</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= APP_URL ?>/index.php?controller=comptabilite&action=validerPaiement" id="formValidation">
                        <!-- <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>"> -->
                        <input type="hidden" name="paiement_id" value="<?= $paiement['id'] ?>">
                        
                        <div class="d-grid gap-3">
                            <button type="submit" name="validation_action" value="valider" class="btn btn-success btn-lg">
                                <i class="bi bi-check-lg me-2"></i>Valider le Paiement
                            </button>
                            
                            <button type="button" class="btn btn-danger btn-lg" data-bs-toggle="modal" data-bs-target="#rejetModal">
                                <i class="bi bi-x-lg me-2"></i>Rejeter le Paiement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <?php else: ?>
            <div class="card animate__animated animate__fadeInRight">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Statut</h5>
                </div>
                <div class="card-body text-center">
                    <?php if ($paiement['statut'] === 'valide'): ?>
                    <div class="text-success">
                        <i class="bi bi-check-circle fs-1 d-block mb-2"></i>
                        <h5>Paiement Validé</h5>
                        <p class="text-muted">Ce paiement a été validé le <?= date('d/m/Y', strtotime($paiement['date_validation_faculte'])) ?></p>
                    </div>
                    <?php else: ?>
                    <div class="text-danger">
                        <i class="bi bi-x-circle fs-1 d-block mb-2"></i>
                        <h5>Paiement Rejeté</h5>
                        <p class="text-muted">Ce paiement a été rejeté le <?= date('d/m/Y', strtotime($paiement['date_validation_faculte'])) ?></p>
                        
                        <!-- Bouton de revalidation pour les paiements rejetés -->
                        <div class="mt-3">
                            <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#revalidationModal">
                                <i class="bi bi-arrow-clockwise me-1"></i>Revalider après vérification physique
                            </button>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Rejet -->
<div class="modal fade" id="rejetModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-x-circle me-2"></i>Rejeter le Paiement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?controller=comptabilite&action=rejeterPaiement">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <input type="hidden" name="paiement_id" value="<?= $paiement['id'] ?>">
                    
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        L'étudiant sera notifié et devra se présenter à la comptabilité dans un délai de 3 jours avec les justificatifs.
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Motif du Rejet <span class="text-danger">*</span></label>
                        <textarea name="motif" class="form-control" rows="4" required
                                  placeholder="Expliquez la raison du rejet..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-lg me-1"></i>Confirmer le Rejet
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Revalidation -->
<div class="modal fade" id="revalidationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-arrow-clockwise me-2"></i>Revalider le Paiement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/index.php?controller=comptabilite&action=revaliderPaiement">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <input type="hidden" name="paiement_id" value="<?= $paiement['id'] ?>">
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Revalidation après vérification physique</strong><br>
                        Cette action sera effectuée uniquement après que l'étudiant ait présenté les justificatifs physiques à la comptabilité.
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Motif du Rejet Initial</label>
                        <div class="bg-light p-3 rounded">
                            <small class="text-muted"><?= htmlspecialchars($paiement['motif_rejet'] ?? 'Aucun motif spécifié') ?></small>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Justificatifs Vérifiés <span class="text-danger">*</span></label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="bordereauOriginal" name="justificatifs[]" value="bordereau_original" required>
                            <label class="form-check-label" for="bordereauOriginal">
                                <i class="bi bi-file-earmark-check me-1"></i>Bordereau original vérifié
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="pieceIdentite" name="justificatifs[]" value="piece_identite" required>
                            <label class="form-check-label" for="pieceIdentite">
                                <i class="bi bi-person-badge me-1"></i>Pièce d'identité vérifiée
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="revenusProuver" name="justificatifs[]" value="revenus_prouver" required>
                            <label class="form-check-label" for="revenusProuver">
                                <i class="bi bi-bank me-1"></i>Revenus/provenance des fonds prouvés
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Commentaires de Revalidation</label>
                        <textarea name="commentaire_revalidation" class="form-control" rows="3"
                                  placeholder="Décrivez les vérifications effectuées et les raisons de la revalidation..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-arrow-clockwise me-1"></i>Confirmer la Revalidation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Analyser le bordereau
    document.getElementById('btnAnalyser').addEventListener('click', function() {
        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Analyse...';
        
        fetch('<?= APP_URL ?>/index.php?controller=api&action=analyzeBordereau&id=<?= $paiement['id'] ?>')
            .then(response => response.json())
            .then(data => {
                const card = document.getElementById('analyseCard');
                const result = document.getElementById('analyseResult');
                
                card.style.display = 'block';
                
                if (data.success) {
                    const analysis = data.analysis;
                    let html = '';
                    
                    // Score global
                    const scoreClass = analysis.risk_score < 30 ? 'success' : (analysis.risk_score < 70 ? 'warning' : 'danger');
                    html += `
                        <div class="text-center mb-3">
                            <div class="display-4 text-${scoreClass}">${analysis.risk_score}%</div>
                            <small class="text-muted">Score de Risque</small>
                        </div>
                        <div class="progress mb-3" style="height: 10px;">
                            <div class="progress-bar bg-${scoreClass}" style="width: ${analysis.risk_score}%"></div>
                        </div>
                    `;
                    
                    // Niveau de risque
                    const riskLevelText = {
                        'low': 'Faible',
                        'medium': 'Moyen',
                        'high': 'Élevé'
                    };
                    const riskLevelClass = {
                        'low': 'success',
                        'medium': 'warning',
                        'high': 'danger'
                    };
                    html += `
                        <div class="mb-3">
                            <small class="text-muted">Niveau de Risque</small>
                            <div class="d-inline-block ms-2">
                                <span class="badge bg-${riskLevelClass[analysis.risk_level]}">${riskLevelText[analysis.risk_level]}</span>
                            </div>
                        </div>
                    `;
                    
                    // Détails complets de l'analyse
                    if (analysis.details && analysis.details.length > 0) {
                        html += `
                            <div class="mb-3">
                                <small class="text-muted">Détails des Vérifications</small>
                                <div class="mt-2">
                                    <div class="accordion" id="analyseDetails">
                                        <div class="accordion-item">
                                            <h6 class="accordion-header" id="headingDetails">
                                                <button class="accordion-button btn-sm collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDetails" aria-expanded="false" aria-controls="collapseDetails">
                                                    Voir les détails complets de l'analyse (${analysis.details.length} vérifications)
                                                </button>
                                            </h6>
                                            <div id="collapseDetails" class="accordion-collapse collapse" aria-labelledby="headingDetails" data-bs-parent="#analyseDetails">
                                                <div class="accordion-body p-3">
                                                    <ul class="list-group list-group-flush">
                        `;
                        
                        analysis.details.forEach(check => {
                            const checkClass = check.passed ? 'success' : 'danger';
                            const checkIcon = check.passed ? 'bi-check-circle' : 'bi-x-circle';
                            html += `
                                <li class="list-group-item d-flex align-items-start">
                                    <i class="bi ${checkIcon} text-${checkClass} me-3 mt-1"></i>
                                    <div>
                                        <strong>${check.title}</strong>
                                        <p class="mb-0 small text-muted">${check.message}</p>
                                    </div>
                                </li>
                            `;
                        });
                        
                        html += `
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                    
                    // Recommandation
                    if (analysis.risk_score < 30) {
                        html += '<div class="alert alert-success mt-3 mb-0"><i class="bi bi-check-circle me-2"></i>Document authentique - Validation recommandée</div>';
                    } else if (analysis.risk_score < 70) {
                        html += '<div class="alert alert-warning mt-3 mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Vérification manuelle recommandée</div>';
                    } else {
                        html += '<div class="alert alert-danger mt-3 mb-0"><i class="bi bi-x-circle me-2"></i>Document suspect - Rejet recommandé</div>';
                    }
                    
                    result.innerHTML = html;
                } else {
                    result.innerHTML = '<div class="alert alert-danger mb-0"><i class="bi bi-x-circle me-2"></i>' + data.message + '</div>';
                }
                
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-shield-check me-1"></i>Analyser';
            })
            .catch(error => {
                console.error('Erreur:', error);
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-shield-check me-1"></i>Analyser';
            });
    });
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>
