<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-upload me-2"></i>Importer des Étudiants</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=faculte&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=faculte&action=etudiants">Étudiants</a></li>
                    <li class="breadcrumb-item active">Importer</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <!-- Messages flash -->
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
            <?= $_SESSION['flash']['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
    
    <div class="row">
        <!-- Instructions -->
        <div class="col-lg-4 mb-4">
            <div class="card animate__animated animate__fadeInLeft">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Instructions</h5>
                </div>
                <div class="card-body">
                    <h6 class="card-title">Comment importer des étudiants?</h6>
                    <ol class="mt-3">
                        <li class="mb-2">Téléchargez le modèle de fichier ci-dessous</li>
                        <li class="mb-2">Remplissez le fichier avec les informations des étudiants</li>
                        <li class="mb-2">Sélectionnez le fichier et cliquez sur "Importer"</li>
                        <li class="mb-2">Vérifiez le résultat de l'importation</li>
                    </ol>
                    
                    <hr>
                    
                    <h6 class="card-title">Format du fichier</h6>
                    <ul class="mt-2 small">
                        <li><strong>Matricule</strong> : Numéro matricule de l'étudiant (obligatoire)</li>
                        <li><strong>Nom complet</strong> : Nom et prénom de l'étudiant (obligatoire)</li>
                        <li><strong>Email</strong> : Adresse email de l'étudiant (obligatoire)</li>
                        <li><strong>Filière</strong> : Nom de la filière (obligatoire)</li>
                        <li><strong>Promotion</strong> : Niveau (ex: L1, L2, M1) (obligatoire)</li>
                    </ul>
                    
                    <hr>
                    
                    <div class="d-grid gap-2">
                        <a href="<?= APP_URL ?>/index.php?controller=faculte&action=telechargerModele&format=csv" 
                           class="btn btn-success btn-sm">
                            <i class="bi bi-file-earmark-spreadsheet me-1"></i>Télécharger le modèle (CSV)
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Informations supplémentaires -->
            <div class="card mt-3 animate__animated animate__fadeInLeft">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-question-circle me-2"></i>Informations</h5>
                </div>
                <div class="card-body">
                    <ul class="small mb-0">
                        <li class="mb-2">Les filières et promotions doivent exister déjà dans le système</li>
                        <li class="mb-2">Un mot de passe temporaire sera généré automatiquement pour chaque étudiant</li>
                        <li class="mb-2">Chaque étudiant recevra un email avec ses identifiants de connexion</li>
                        <li class="mb-2">Les étudiants en double (même matricule) seront ignorés</li>
                        <li>Formats acceptés: .xlsx, .xls, .csv</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Formulaire d'importation -->
        <div class="col-lg-8">
            <div class="card animate__animated animate__fadeInRight">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-cloud-upload me-2"></i>Importer un fichier</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= APP_URL ?>/index.php?controller=faculte&action=traiterImportation" 
                          enctype="multipart/form-data" id="importForm">
                        
                        <div class="mb-4">
                            <label class="form-label">Sélectionner le fichier <span class="text-danger">*</span></label>
                            <div class="drop-zone" id="dropZone">
                                <div class="drop-zone__prompt">
                                    <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>
                                    <p class="mt-2">Glissez-déposez un fichier ici<br>ou cliquez pour sélectionner</p>
                                    <span class="text-muted small">Formats: XLSX, XLS, CSV (max 5MB)</span>
                                </div>
                                <input type="file" name="fichier_excel" class="drop-zone__input" 
                                       id="fichierExcel" accept=".xlsx,.xls,.csv" required>
                            </div>
                            <div class="form-text">Le fichier doit contenir les colonnes: Matricule, Nom complet, Email, Filière, Promotion</div>
                        </div>
                        
                        <!-- Aperçu du fichier -->
                        <div id="fileInfo" class="alert alert-info d-none">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-file-earmark-check fs-4 me-2"></i>
                                <div>
                                    <strong id="fileName"></strong>
                                    <br>
                                    <small id="fileSize"></small>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-danger ms-auto" id="removeFile">
                                    <i class="bi bi-x-lg"></i> Supprimer
                                </button>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg" id="submitBtn" disabled>
                                <i class="bi bi-upload me-2"></i>Importer les étudiants
                            </button>
                            <a href="<?= APP_URL ?>/index.php?controller=faculte&action=etudiants" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Retour à la liste
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Liste des filières et promotions disponibles -->
            <div class="card mt-4 animate__animated animate__fadeInUp">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-collection me-2"></i>Filières et Promotions disponibles</h5>
                </div>
                <div class="card-body">
                    <div class="accordion" id="accordionFilieres">
                        <?php foreach ($filieres as $index => $filiere): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button <?= $index > 0 ? 'collapsed' : '' ?>" type="button" 
                                        data-bs-toggle="collapse" data-bs-target="#collapse<?= $filiere['id'] ?>">
                                    <strong><?= htmlspecialchars($filiere['nom']) ?></strong>
                                    <span class="badge bg-secondary ms-2"><?= count($promotionsParFiliere[$filiere['id']]) ?> promotions</span>
                                </button>
                            </h2>
                            <div id="collapse<?= $filiere['id'] ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" 
                                 data-bs-parent="#accordionFilieres">
                                <div class="accordion-body">
                                    <?php if (!empty($promotionsParFiliere[$filiere['id']])): ?>
                                    <ul class="mb-0">
                                        <?php foreach ($promotionsParFiliere[$filiere['id']] as $promo): ?>
                                        <li><?= htmlspecialchars($promo['nom']) ?> (Niveau <?= $promo['niveau'] ?>)</li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php else: ?>
                                    <p class="text-muted mb-0">Aucune promotion pour cette filière</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.drop-zone {
    max-width: 100%;
    padding: 2rem;
    border: 2px dashed #0d6efd;
    border-radius: 0.5rem;
    background-color: #f8f9fa;
    cursor: pointer;
    transition: all 0.3s ease;
}

.drop-zone:hover {
    background-color: #e9ecef;
    border-color: #0b5ed7;
}

.drop-zone--over {
    border-color: #0b5ed7;
    background-color: #e7f1ff;
}

.drop-zone__input {
    display: none;
}

.drop-zone__prompt {
    text-align: center;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fichierExcel');
    const fileInfo = document.getElementById('fileInfo');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const submitBtn = document.getElementById('submitBtn');
    const removeFileBtn = document.getElementById('removeFile');
    
    // Gérer le clic sur la zone de drop
    dropZone.addEventListener('click', () => {
        fileInput.click();
    });
    
    // Gérer le changement de fichier
    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFile(e.target.files[0]);
        }
    });
    
    // Gérer le drag & drop
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => {
            dropZone.classList.add('drop-zone--over');
        });
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => {
            dropZone.classList.remove('drop-zone--over');
        });
    });
    
    dropZone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length > 0) {
            fileInput.files = files;
            handleFile(files[0]);
        }
    });
    
    // Afficher les informations du fichier
    function handleFile(file) {
        const validExtensions = ['.xlsx', '.xls', '.csv'];
        const extension = file.name.substring(file.name.lastIndexOf('.')).toLowerCase();
        
        if (!validExtensions.includes(extension)) {
            alert('Format de fichier non valide. Veuillez sélectionner un fichier XLSX, XLS ou CSV.');
            return;
        }
        
        if (file.size > 5 * 1024 * 1024) {
            alert('Le fichier est trop volumineux. Taille maximale: 5MB');
            return;
        }
        
        fileName.textContent = file.name;
        fileSize.textContent = formatFileSize(file.size);
        fileInfo.classList.remove('d-none');
        submitBtn.disabled = false;
        dropZone.classList.add('d-none');
    }
    
    // Supprimer le fichier
    removeFileBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        fileInput.value = '';
        fileInfo.classList.add('d-none');
        submitBtn.disabled = true;
        dropZone.classList.remove('d-none');
    });
    
    // Formater la taille du fichier
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    // Soumission du formulaire
    const form = document.getElementById('importForm');
    form.addEventListener('submit', (e) => {
        if (fileInput.files.length === 0) {
            e.preventDefault();
            alert('Veuillez sélectionner un fichier');
        } else {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Importation en cours...';
        }
    });
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>
