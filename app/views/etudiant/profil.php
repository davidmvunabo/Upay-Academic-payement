<?php include 'app/views/layouts/header.php'; ?>

<div class="container-fluid mt-5 pt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeIn">
        <div>
            <h2><i class="bi bi-person-circle me-2"></i>Mon Profil</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index.php?controller=etudiant&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Profil</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="row g-4">
        <!-- Carte Profil -->
        <div class="col-lg-4">
            <div class="card animate__animated animate__fadeInLeft">
                <div class="card-body text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 120px; height: 120px;">
                        <i class="bi bi-person-fill text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h4 class="mb-1"><?= htmlspecialchars($etudiant['nom_complet']) ?></h4>
                    <p class="text-muted mb-3"><?= htmlspecialchars($etudiant['matricule']) ?></p>
                    
                    <div class="d-flex justify-content-center gap-2 mb-3">
                        <span class="badge bg-primary"><?= htmlspecialchars($etudiant['faculte_sigle']) ?></span>
                        <span class="badge bg-secondary"><?= htmlspecialchars($etudiant['promotion_nom']) ?></span>
                    </div>
                    
                    <hr>
                    
                    <div class="text-start">
                        <p class="mb-2">
                            <i class="bi bi-envelope me-2 text-muted"></i>
                            <?= htmlspecialchars($etudiant['email']) ?>
                        </p>
                        <p class="mb-2">
                            <i class="bi bi-telephone me-2 text-muted"></i>
                            <?= htmlspecialchars($etudiant['telephone']) ?>
                        </p>
                        <p class="mb-2">
                            <i class="bi bi-geo-alt me-2 text-muted"></i>
                            <?= htmlspecialchars($etudiant['adresse']) ?>
                        </p>
                        <p class="mb-0">
                            <i class="bi bi-calendar3 me-2 text-muted"></i>
                            Inscrit le <?= date('d/m/Y', strtotime($etudiant['created_at'])) ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Informations académiques -->
            <div class="card mt-4 animate__animated animate__fadeInLeft" style="animation-delay: 0.2s;">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-mortarboard me-2"></i>Informations Académiques</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-5 text-muted">Faculté:</div>
                        <div class="col-7"><?= htmlspecialchars($etudiant['faculte_nom']) ?></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 text-muted">Filière:</div>
                        <div class="col-7"><?= htmlspecialchars($etudiant['filiere_nom']) ?></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-5 text-muted">Promotion:</div>
                        <div class="col-7"><?= htmlspecialchars($etudiant['promotion_nom']) ?></div>
                    </div>
                    <div class="row">
                        <div class="col-5 text-muted">Année:</div>
                        <div class="col-7"><?= htmlspecialchars($etudiant['annee_academique']) ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Formulaire de modification -->
        <div class="col-lg-8">
            <div class="card animate__animated animate__fadeInRight">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Modifier mes Informations</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= APP_URL ?>/index.php?controller=etudiant&action=updateProfil">
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Matricule</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($etudiant['matricule']) ?>" disabled>
                                <div class="form-text">Le matricule ne peut pas être modifié</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Nom Complet <span class="text-danger">*</span></label>
                                <input type="text" name="nom_complet" class="form-control" 
                                       value="<?= htmlspecialchars($etudiant['nom_complet']) ?>" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?= htmlspecialchars($etudiant['email']) ?>" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Téléphone <span class="text-danger">*</span></label>
                                <input type="tel" name="telephone" class="form-control" 
                                       value="<?= htmlspecialchars($etudiant['telephone']) ?>" required>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">Adresse <span class="text-danger">*</span></label>
                                <textarea name="adresse" class="form-control" rows="2" required><?= htmlspecialchars($etudiant['adresse']) ?></textarea>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Enregistrer les Modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Changer le mot de passe -->
            <div class="card mt-4 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-key me-2"></i>Changer le Mot de Passe</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= APP_URL ?>/index.php?controller=etudiant&action=updatePassword" id="passwordForm">
                        
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Mot de passe actuel <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="current_password" class="form-control" required>
                                    <button type="button" class="btn btn-outline-secondary toggle-password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">Nouveau mot de passe <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="new_password" class="form-control" 
                                           minlength="8" required id="newPassword">
                                    <button type="button" class="btn btn-outline-secondary toggle-password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text">Minimum 8 caractères</div>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">Confirmer <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="confirm_password" class="form-control" 
                                           minlength="8" required id="confirmPassword">
                                    <button type="button" class="btn btn-outline-secondary toggle-password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-key me-1"></i>Changer le Mot de Passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
    });
    
    // Validate password confirmation
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        const newPassword = document.getElementById('newPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        
        if (newPassword !== confirmPassword) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Erreur',
                text: 'Les mots de passe ne correspondent pas!'
            });
        }
    });
});
</script>

<?php include 'app/views/layouts/footer.php'; ?>
