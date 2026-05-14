<?php
// Validation des comptes étudiants par la faculté
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Validation des Comptes Étudiants' ?> | UPay ULPGL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #0dcaf0;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f6fa;
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1a237e 0%, #0d47a1 100%);
            color: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-radius: 5px;
            margin: 5px 0;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
            font-weight: 600;
        }
        
        .main-content {
            padding: 20px;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        
        .card-header {
            background: white;
            border-bottom: 2px solid #f0f0f0;
            font-weight: 600;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0 !important;
        }
        
        .stat-card {
            border-left: 4px solid;
        }
        
        .stat-card.pending {
            border-color: var(--warning-color);
        }
        
        .stat-card.validated {
            border-color: var(--success-color);
        }
        
        .badge-pending {
            background-color: var(--warning-color);
            color: #000;
        }
        
        .badge-validated {
            background-color: var(--success-color);
        }
        
        .badge-rejected {
            background-color: var(--danger-color);
        }
        
        .table-action-btn {
            padding: 5px 10px;
            font-size: 14px;
        }
        
        .nav-tabs .nav-link {
            border: none;
            color: var(--secondary-color);
            font-weight: 500;
        }
        
        .nav-tabs .nav-link.active {
            border-bottom: 3px solid var(--primary-color);
            color: var(--primary-color);
        }
        
        .student-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            background: white;
            transition: all 0.3s;
        }
        
        .student-card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .student-card.pending {
            border-left: 4px solid var(--warning-color);
        }
        
        .student-card.validated {
            border-left: 4px solid var(--success-color);
        }
        
        .student-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <?php include 'app/views/layouts/header_new.php'; ?>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="mb-1"><?= $pageTitle ?? 'Validation des Comptes Étudiants' ?></h2>
                        <p class="text-muted mb-0">Gérez les demandes de création de compte</p>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-muted">
                            <i class="fas fa-university me-2"></i>
                            <?= htmlspecialchars($faculte['nom'] ?? '') ?>
                        </span>
                    </div>
                </div>
                
                <!-- Messages Flash -->
                <?php if (isset($_SESSION['flash'])): ?>
                    <div class="alert alert-<?= $_SESSION['flash']['type'] ?? 'info' ?> alert-dismissible fade show" role="alert">
                        <?= $_SESSION['flash']['message'] ?? '' ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['flash']); ?>
                <?php endif; ?>
                
                <!-- Statistiques -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card stat-card pending">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-muted mb-2">En attente de validation</h6>
                                        <h2 class="mb-0"><?= $nbEnAttente ?? 0 ?></h2>
                                    </div>
                                    <div class="fs-1 text-warning">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card stat-card validated">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-muted mb-2">Comptes validés</h6>
                                        <h2 class="mb-0"><?= count($etudiantsValides ?? []) ?></h2>
                                    </div>
                                    <div class="fs-1 text-success">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Onglets -->
                <ul class="nav nav-tabs mb-4" id="validationTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                            <i class="fas fa-clock me-2"></i>
                            En attente
                            <?php if (($nbEnAttente ?? 0) > 0): ?>
                                <span class="badge bg-warning text-dark ms-2"><?= $nbEnAttente ?></span>
                            <?php endif; ?>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="validated-tab" data-bs-toggle="tab" data-bs-target="#validated" type="button" role="tab">
                            <i class="fas fa-check-circle me-2"></i>
                            Validés
                        </button>
                    </li>
                </ul>
                
                <!-- Contenu des onglets -->
                <div class="tab-content" id="validationTabsContent">
                    <!-- Étudiants en attente -->
                    <div class="tab-pane fade show active" id="pending" role="tabpanel">
                        <?php if (empty($etudiantsEnAttente)): ?>
                            <div class="card">
                                <div class="card-body text-center py-5">
                                    <i class="fas fa-inbox text-muted fs-1 mb-3"></i>
                                    <h4 class="text-muted">Aucun étudiant en attente</h4>
                                    <p class="text-muted">Les nouvelles inscriptions apparaîtront ici</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($etudiantsEnAttente as $etudiant): ?>
                                <div class="student-card pending">
                                    <div class="row align-items-center">
                                        <div class="col-md-1">
                                            <div class="student-avatar">
                                                <?= strtoupper(substr($etudiant['nom_complet'] ?? 'E', 0, 1)) ?>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <h5 class="mb-1"><?= htmlspecialchars($etudiant['nom_complet'] ?? '') ?></h5>
                                            <p class="text-muted mb-0">
                                                <i class="fas fa-id-card me-1"></i>
                                                <?= htmlspecialchars($etudiant['matricule'] ?? '') ?>
                                            </p>
                                            <p class="text-muted mb-0">
                                                <i class="fas fa-envelope me-1"></i>
                                                <?= htmlspecialchars($etudiant['email'] ?? '') ?>
                                            </p>
                                        </div>
                                        <div class="col-md-3">
                                            <p class="mb-1">
                                                <i class="fas fa-book me-1 text-primary"></i>
                                                <?= htmlspecialchars($etudiant['filiere_nom'] ?? '') ?>
                                            </p>
                                            <p class="mb-0">
                                                <i class="fas fa-graduation-cap me-1 text-primary"></i>
                                                <?= htmlspecialchars($etudiant['promotion_nom'] ?? '') ?>
                                            </p>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                <?= htmlspecialchars($etudiant['annee_academique'] ?? '') ?>
                                            </small>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="badge badge-pending">
                                                <i class="fas fa-clock me-1"></i>
                                                En attente
                                            </span>
                                            <br>
                                            <small class="text-muted">
                                                Inscrit le <?= date('d/m/Y', strtotime($etudiant['created_at'] ?? date('Y-m-d'))) ?>
                                            </small>
                                        </div>
                                        <div class="col-md-2 text-end">
                                            <button type="button" class="btn btn-success btn-sm mb-2 w-100" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#validerModal<?= $etudiant['id'] ?>">
                                                <i class="fas fa-check me-1"></i> Valider
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm w-100" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#rejeterModal<?= $etudiant['id'] ?>">
                                                <i class="fas fa-times me-1"></i> Rejeter
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Modal de validation -->
                                <div class="modal fade" id="validerModal<?= $etudiant['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-check-circle me-2"></i>
                                                    Valider l'étudiant
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" action="index.php?controller=faculte&action=validerUnEtudiant">
                                                <div class="modal-body">
                                                    <p>Êtes-vous sûr de vouloir valider le compte de cet étudiant?</p>
                                                    
                                                    <div class="alert alert-info">
                                                        <strong><?= htmlspecialchars($etudiant['nom_complet'] ?? '') ?></strong><br>
                                                        <small><?= htmlspecialchars($etudiant['matricule'] ?? '') ?></small>
                                                    </div>
                                                    
                                                    <p class="text-muted">
                                                        Un email de confirmation sera envoyé à l'étudiant avec ses identifiants de connexion.
                                                    </p>
                                                    
                                                    <input type="hidden" name="etudiant_id" value="<?= $etudiant['id'] ?>">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="fas fa-check me-1"></i> Confirmer la validation
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Modal de rejet -->
                                <div class="modal fade" id="rejeterModal<?= $etudiant['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-times-circle me-2"></i>
                                                    Rejeter l'étudiant
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" action="index.php?controller=faculte&action=rejeterUnEtudiant">
                                                <div class="modal-body">
                                                    <p>Êtes-vous sûr de vouloir rejeter le compte de cet étudiant?</p>
                                                    
                                                    <div class="alert alert-warning">
                                                        <strong><?= htmlspecialchars($etudiant['nom_complet'] ?? '') ?></strong><br>
                                                        <small><?= htmlspecialchars($etudiant['matricule'] ?? '') ?></small>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <label for="motif<?= $etudiant['id'] ?>" class="form-label">
                                                            Motif du rejet <span class="text-danger">*</span>
                                                        </label>
                                                        <textarea class="form-control" id="motif<?= $etudiant['id'] ?>" 
                                                                  name="motif" rows="4" required
                                                                  placeholder="Veuillez fournir le motif du rejet..."></textarea>
                                                    </div>
                                                    
                                                    <input type="hidden" name="etudiant_id" value="<?= $etudiant['id'] ?>">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                    <button type="submit" class="btn btn-danger">
                                                        <i class="fas fa-times me-1"></i> Confirmer le rejet
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Étudiants validés -->
                    <div class="tab-pane fade" id="validated" role="tabpanel">
                        <?php if (empty($etudiantsValides)): ?>
                            <div class="card">
                                <div class="card-body text-center py-5">
                                    <i class="fas fa-user-check text-muted fs-1 mb-3"></i>
                                    <h4 class="text-muted">Aucun étudiant validé</h4>
                                    <p class="text-muted">Les comptes validés apparaîtront ici</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="card">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Étudiant</th>
                                                    <th>Matricule</th>
                                                    <th>Filière</th>
                                                    <th>Promotion</th>
                                                    <th>Année académique</th>
                                                    <th>Date validation</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($etudiantsValides as $etudiant): ?>
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="student-avatar me-2" style="width: 40px; height: 40px; font-size: 14px;">
                                                                    <?= strtoupper(substr($etudiant['nom_complet'] ?? 'E', 0, 1)) ?>
                                                                </div>
                                                                <div>
                                                                    <strong><?= htmlspecialchars($etudiant['nom_complet'] ?? '') ?></strong><br>
                                                                    <small class="text-muted"><?= htmlspecialchars($etudiant['email'] ?? '') ?></small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td><?= htmlspecialchars($etudiant['matricule'] ?? '') ?></td>
                                                        <td><?= htmlspecialchars($etudiant['filiere_nom'] ?? '') ?></td>
                                                        <td><?= htmlspecialchars($etudiant['promotion_nom'] ?? '') ?></td>
                                                        <td><?= htmlspecialchars($etudiant['annee_academique'] ?? '') ?></td>
                                                        <td>
                                                            <?= isset($etudiant['updated_at']) ? date('d/m/Y', strtotime($etudiant['updated_at'])) : '-' ?>
                                                        </td>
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
                
                <!-- Instructions -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Comment ça marche?</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            1
                                        </div>
                                    </div>
                                    <div>
                                        <h6>Inscription</h6>
                                        <p class="text-muted small mb-0">
                                            L'étudiant crée son propre compte sur la plateforme UPay
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <div class="bg-warning text-dark rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            2
                                        </div>
                                    </div>
                                    <div>
                                        <h6>Validation</h6>
                                        <p class="text-muted small mb-0">
                                            La faculté vérifie et valide le compte étudiant
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            3
                                        </div>
                                    </div>
                                    <div>
                                        <h6>Activation</h6>
                                        <p class="text-muted small mb-0">
                                            L'étudiant peut maintenant accéder au système
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
