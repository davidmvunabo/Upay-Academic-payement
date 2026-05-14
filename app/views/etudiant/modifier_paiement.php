<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Page Header -->
            <div class="page-header mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=etudiant&action=dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=etudiant&action=paiements">Mes Paiements</a></li>
                        <li class="breadcrumb-item active">Modifier Paiement</li>
                    </ol>
                </nav>
                <h1 class="page-title"><i class="bi bi-pencil me-2"></i>Modifier Paiement</h1>
                <p class="page-subtitle">Modifier les informations de votre paiement en attente</p>
            </div>
            
            <div class="card animate__animated animate__fadeIn">
                <div class="card-body p-4">
                    <?php if (isset($error) && $error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="<?= APP_URL ?>/index.php?controller=etudiant&action=modifierPaiement&id=<?= $paiement['id'] ?>" 
                          enctype="multipart/form-data" class="needs-validation" novalidate>
                        
                        <!-- Sélection du frais -->
                        <div class="mb-4">
                            <label for="frais_promotion_id" class="form-label">
                                <i class="bi bi-tag me-1"></i>Type de Frais <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-lg" id="frais_promotion_id" name="frais_promotion_id" required>
                                <option value="">Sélectionner le type de frais...</option>
                                <?php foreach ($fraisDisponibles as $f): ?>
                                <option value="<?= $f['id'] ?>" data-montant="<?= $f['montant'] ?>" data-reste="<?= $f['reste_a_payer'] ?>" <?= $f['id'] == $paiement['frais_promotion_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($f['type_frais_nom']) ?> - Reste: <?= number_format($f['reste_a_payer'], 2) ?> $
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Veuillez sélectionner un type de frais.</div>
                        </div>
                        
                        <!-- Info sur le frais sélectionné -->
                        <div id="fraisInfo" class="alert alert-info mb-4" style="display: block;">
                            <?php 
                            $fraisSelectionne = null;
                            foreach ($fraisDisponibles as $f) {
                                if ($f['id'] == $paiement['frais_promotion_id']) {
                                    $fraisSelectionne = $f;
                                    break;
                                }
                            }
                            ?>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Montant total:</strong>
                                    <span id="montantTotal"><?= number_format($fraisSelectionne['montant'], 2) ?></span> $
                                </div>
                                <div class="col-md-4">
                                    <strong>Déjà payé:</strong>
                                    <span id="montantPaye"><?= number_format($fraisSelectionne['montant'] - $fraisSelectionne['reste_a_payer'], 2) ?></span> $
                                </div>
                                <div class="col-md-4">
                                    <strong class="text-primary">Reste à payer:</strong>
                                    <span id="resteAPayer" class="text-primary fw-bold"><?= number_format($fraisSelectionne['reste_a_payer'], 2) ?></span> $
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="montant" class="form-label">
                                    <i class="bi bi-currency-dollar me-1"></i>Montant à payer (USD) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="montant" name="montant" 
                                           step="0.01" min="0.01" placeholder="0.00" required value="<?= number_format($paiement['montant'], 2) ?>">
                                </div>
                                <div class="invalid-feedback">Veuillez entrer un montant valide.</div>
                                <small class="text-muted">Le montant ne peut pas dépasser le reste à payer</small>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <label for="numero_transaction" class="form-label">
                                    <i class="bi bi-hash me-1"></i>Numéro de Transaction <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control form-control-lg" id="numero_transaction" 
                                       name="numero_transaction" placeholder="Ex: TXN123456789" required value="<?= htmlspecialchars($paiement['numero_transaction']) ?>">
                                <div class="invalid-feedback">Veuillez entrer le numéro de transaction.</div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="agent_paiement" class="form-label">
                                <i class="bi bi-person-badge me-1"></i>Agent Cash Express / Facultaire <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-lg" id="agent_paiement" 
                                   name="agent_paiement" placeholder="Nom de l'agent ou point de paiement" required value="<?= htmlspecialchars($paiement['agent_paiement']) ?>">
                            <div class="invalid-feedback">Veuillez entrer le nom de l'agent.</div>
                        </div>
                        
                        <!-- Upload du bordereau -->
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-file-earmark-image me-1"></i>Bordereau / Reçu de Paiement
                            </label>
                            <div class="file-upload" id="fileUploadArea">
                                <input type="file" name="bordereau" id="bordereau" accept=".jpg,.jpeg,.png,.pdf">
                                <div class="file-upload-icon">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                </div>
                                <div class="file-upload-text">
                                    <p class="mb-1"><strong>Cliquez ou glissez-déposez</strong> votre fichier ici</p>
                                    <p class="mb-0 small text-muted">Formats acceptés: JPG, PNG, PDF (Max: 5MB)</p>
                                </div>
                                <div class="file-preview" id="filePreview" style="display: none;"></div>
                            </div>
                            <small class="text-muted">Laisser vide si vous ne souhaitez pas modifier le bordereau</small>
                        </div>
                        
                        <!-- Avertissement -->
                        <div class="alert alert-warning mb-4">
                            <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Important</h6>
                            <ul class="mb-0 small">
                                <li>Assurez-vous que le bordereau est lisible et non modifié</li>
                                <li>Les informations doivent correspondre à celles du formulaire</li>
                                <li>Tout document falsifié entraînera le rejet du paiement</li>
                                <li>En cas de rejet, vous aurez 3 jours pour présenter vos justificatifs</li>
                            </ul>
                        </div>
                        
                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                                <i class="bi bi-save me-2"></i>Enregistrer les Modifications
                            </button>
                            <a href="<?= APP_URL ?>/index.php?controller=etudiant&action=paiements" class="btn btn-outline-secondary btn-lg">
                                <i class="bi bi-x-lg me-2"></i>Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$extraScripts = <<<SCRIPT
<script>
    // Update frais info when selection changes
    document.getElementById('frais_promotion_id').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const fraisInfo = document.getElementById('fraisInfo');
        const montantInput = document.getElementById('montant');
        
        if (this.value) {
            const montant = parseFloat(selected.dataset.montant);
            const reste = parseFloat(selected.dataset.reste);
            const paye = montant - reste;
            
            document.getElementById('montantTotal').textContent = montant.toFixed(2);
            document.getElementById('montantPaye').textContent = paye.toFixed(2);
            document.getElementById('resteAPayer').textContent = reste.toFixed(2);
            
            montantInput.max = reste;
            montantInput.placeholder = reste.toFixed(2);
            
            fraisInfo.style.display = 'block';
        } else {
            fraisInfo.style.display = 'none';
        }
    });
    
    // Validate montant
    document.getElementById('montant').addEventListener('input', function() {
        const fraisSelect = document.getElementById('frais_promotion_id');
        const selected = fraisSelect.options[fraisSelect.selectedIndex];
        
        if (selected && selected.dataset.reste) {
            const reste = parseFloat(selected.dataset.reste);
            const montant = parseFloat(this.value);
            
            if (montant > reste) {
                this.setCustomValidity('Le montant ne peut pas dépasser ' + reste.toFixed(2) + ' $');
            } else if (montant <= 0) {
                this.setCustomValidity('Le montant doit être supérieur à 0');
            } else {
                this.setCustomValidity('');
            }
        }
    });
    
    // File upload preview
    const fileInput = document.getElementById('bordereau');
    const filePreview = document.getElementById('filePreview');
    const uploadArea = document.getElementById('fileUploadArea');
    
    fileInput.addEventListener('change', function() {
        handleFile(this.files[0]);
    });
    
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('dragover');
    });
    
    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
    });
    
    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
        
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            handleFile(e.dataTransfer.files[0]);
        }
    });
    
    function handleFile(file) {
        if (!file) return;
        
        const maxSize = 5 * 1024 * 1024;
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
        
        if (file.size > maxSize) {
            showToast('error', 'Le fichier est trop volumineux. Taille maximale: 5MB');
            fileInput.value = '';
            return;
        }
        
        if (!allowedTypes.includes(file.type)) {
            showToast('error', 'Type de fichier non autorisé. Formats acceptés: JPG, PNG, PDF');
            fileInput.value = '';
            return;
        }
        
        filePreview.style.display = 'block';
        
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                filePreview.innerHTML = '<img src="' + e.target.result + '" class="img-fluid rounded" style="max-height: 200px;">';
            };
            reader.readAsDataURL(file);
        } else {
            filePreview.innerHTML = '<div class="text-center py-3"><i class="bi bi-file-earmark-pdf text-danger" style="font-size: 3rem;"></i><p class="mb-0 mt-2">' + file.name + '</p><small class="text-muted">' + formatFileSize(file.size) + '</small></div>';
        }
        
        uploadArea.querySelector('.file-upload-text').innerHTML = '<p class="mb-0 text-success"><i class="bi bi-check-circle me-1"></i>' + file.name + '</p>';
    }
    
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
</script>
SCRIPT;

include 'app/views/layouts/footer.php'; 
?>