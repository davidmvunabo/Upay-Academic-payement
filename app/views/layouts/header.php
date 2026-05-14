<?php
// Charger les notifications non lues pour l'affichage dans la navbar
$unreadCount = 0;
if (isset($_SESSION['user_role']) && isset($_SESSION['user_id'])) {
    require_once 'app/models/Notification.php';
    $notificationModel = new Notification();
    $unreadCount = $notificationModel->countUnread($_SESSION['user_role'], $_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="UPay - Système de gestion des paiements académiques ULPGL Goma">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?>UPay ULPGL</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
    <link rel="shortcut icon" href="<?= APP_URL ?>/assets/logo/Ulpgl logo.jpg" type="image/x-icon">
    
    <!-- Animate.css -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="<?= isset($bodyClass) ? $bodyClass : '' ?>">
    
    <?php if (isset($showNavbar) && $showNavbar): ?>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="<?= APP_URL ?>">
                <i class="bi bi-wallet2 me-2 fs-4"></i>
                <span class="fw-bold">UPay</span>
                <span class="badge bg-light text-primary ms-2 small">ULPGL</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarMain">
                <?php if (isset($_SESSION['user_role'])): ?>
                    <?php if ($_SESSION['user_role'] === 'etudiant'): ?>
                    <!-- Menu Étudiant -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'etudiant' && ($action ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=etudiant&action=dashboard">
                                <i class="bi bi-speedometer2 me-1"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'etudiant' && ($action ?? '') === 'paiements' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=etudiant&action=paiements">
                                <i class="bi bi-credit-card me-1"></i> Mes Paiements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'etudiant' && ($action ?? '') === 'nouveauPaiement' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=etudiant&action=nouveauPaiement">
                                <i class="bi bi-plus-circle me-1"></i> Nouveau Paiement
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'etudiant' && ($action ?? '') === 'frais' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=etudiant&action=frais">
                                <i class="bi bi-list-check me-1"></i> Frais à Payer
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'etudiant' && ($action ?? '') === 'changerInformations' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=etudiant&action=changerInformations">
                                <i class="bi bi-arrow-repeat me-1"></i> Changer Année/Promo/Filière
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'etudiant' && ($action ?? '') === 'historique_paiements' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=etudiant&action=historique_paiements">
                                <i class="bi bi-arrow-repeat me-1"></i> historique
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'notification' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=notification&action=index">
                                <i class="bi bi-bell me-1"></i> Notifications
                            </a>
                        </li>
                    </ul>
                    
                    <?php elseif ($_SESSION['user_role'] === 'faculte'): ?>
                    <!-- Menu Faculté -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'faculte' && ($action ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=faculte&action=dashboard">
                                <i class="bi bi-speedometer2 me-1"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-gear me-1"></i> Configuration
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/index.php?controller=faculte&action=filieres"><i class="bi bi-diagram-3 me-2"></i>Filières</a></li>
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/index.php?controller=faculte&action=promotions"><i class="bi bi-layers me-2"></i>Promotions</a></li>
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/index.php?controller=faculte&action=frais"><i class="bi bi-currency-dollar me-2"></i>Frais</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'faculte' && ($action ?? '') === 'paiements' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=faculte&action=paiements">
                                <i class="bi bi-credit-card me-1"></i> Paiements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'faculte' && ($action ?? '') === 'etudiants' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=faculte&action=etudiants">
                                <i class="bi bi-people me-1"></i> Étudiants
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'faculte' && ($action ?? '') === 'rechercherEtudiant' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=faculte&action=rechercherEtudiant">
                                <i class="bi bi-search me-1"></i> Rechercher
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'faculte' && ($action ?? '') === 'validerEtudiants' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=faculte&action=validerEtudiants">
                                <i class="bi bi-person-check me-1"></i> Valider Comptes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'faculte' && ($action ?? '') === 'rapports' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=faculte&action=rapports">
                                <i class="bi bi-file-earmark-bar-graph me-1"></i> Rapports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'faculte' && ($action ?? '') === 'reconciliation' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=faculte&action=reconciliation">
                                <i class="bi bi-arrow-left-right me-1"></i> Réconciliation
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'notification' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=notification&action=index">
                                <i class="bi bi-bell me-1"></i> Notifications
                            </a>
                        </li>
                    </ul>
                    
                     <?php elseif ($_SESSION['user_role'] === 'comptabilite'): ?>
                    <!-- Menu Comptabilité -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'comptabilite' && ($action ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=comptabilite&action=dashboard">
                                <i class="bi bi-speedometer2 me-1"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'comptabilite' && ($action ?? '') === 'paiements' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=comptabilite&action=paiements">
                                <i class="bi bi-credit-card me-1"></i> Paiements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'comptabilite' && ($action ?? '') === 'reconciliation' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=comptabilite&action=reconciliation">
                                <i class="bi bi-arrow-left-right me-1"></i> Réconciliation
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'comptabilite' && ($action ?? '') === 'fraisFacultes' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=comptabilite&action=fraisFacultes">
                                <i class="bi bi-building me-1"></i> Frais des Facultés
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'comptabilite' && ($action ?? '') === 'configurerFrais' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=comptabilite&action=configurerFrais">
                                <i class="bi bi-gear me-1"></i> Configurer Frais
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'comptabilite' && ($action ?? '') === 'recherche' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=comptabilite&action=recherche">
                                <i class="bi bi-search me-1"></i> Recherche
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'comptabilite' && ($action ?? '') === 'statistiques' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=comptabilite&action=statistiques">
                                <i class="bi bi-graph-up me-1"></i> Statistiques
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'comptabilite' && ($action ?? '') === 'transactionsValidees' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=comptabilite&action=transactionsValidees">
                                <i class="bi bi-graph-up me-1"></i> transactions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'comptabilite' && ($action ?? '') === 'rapports' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=comptabilite&action=rapports">
                                <i class="bi bi-file-earmark-bar-graph me-1"></i> Rapports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'notification' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=notification&action=index">
                                <i class="bi bi-bell me-1"></i> Notifications
                            </a>
                        </li>
                    </ul>
                    
                    <?php elseif ($_SESSION['user_role'] === 'admin'): ?>
                    <!-- Menu Admin -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'admin' && ($action ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=admin&action=dashboard">
                                <i class="bi bi-speedometer2 me-1"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'admin' && ($action ?? '') === 'etudiants' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=admin&action=etudiants">
                                <i class="bi bi-mortarboard me-1"></i> Étudiants
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'admin' && ($action ?? '') === 'comptes' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=admin&action=comptes">
                                <i class="bi bi-person-check me-1"></i> Validation Comptes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'admin' && ($action ?? '') === 'annees' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=admin&action=annees">
                                <i class="bi bi-calendar3 me-1"></i> Années Académiques
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'admin' && ($action ?? '') === 'statistiques' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=admin&action=statistiques">
                                <i class="bi bi-graph-up me-1"></i> Statistiques
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($controller ?? '') === 'notification' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?controller=notification&action=index">
                                <i class="bi bi-bell me-1"></i> Notifications
                            </a>
                        </li>
                    </ul>
                    <?php endif; ?>
                    
                    <!-- Menu utilisateur connecté -->
                    <ul class="navbar-nav">
                        <!-- Notifications -->
                        <li class="nav-item dropdown">
                            <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-bell fs-5"></i>
                                <?php if ($unreadCount > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notification-badge">
                                    <?= $unreadCount ?>
                                    <span class="visually-hidden">nouvelles notifications</span>
                                </span>
                                <?php endif; ?>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end notification-dropdown" style="width: 320px;">
                                <h6 class="dropdown-header">Notifications</h6>
                                <div id="notificationList" class="notification-list">
                                    <?php if ($unreadCount > 0): ?>
                                        <div class="text-center py-2">
                                            <i class="bi bi-bell text-primary fs-3"></i>
                                            <p class="mb-0 small text-muted"><?= $unreadCount ?> notification(s) non lue(s)</p>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center py-3 text-muted">
                                            <i class="bi bi-bell-slash fs-4"></i>
                                            <p class="mb-0 small">Aucune notification</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-center small" href="<?= APP_URL ?>/index.php?controller=notification&action=index">
                                    Voir toutes les notifications
                                </a>
                            </div>
                        </li>
                        
                        <!-- Profil -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                                <div class="avatar-sm bg-white text-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <span class="d-none d-md-inline"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Utilisateur') ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="<?= APP_URL ?>/index.php?controller=<?= $_SESSION['user_role'] ?>&action=profil">
                                        <i class="bi bi-person me-2"></i> Mon Profil
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="<?= APP_URL ?>/index.php?controller=auth&action=logout">
                                        <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    
    <!-- Messages Flash -->
    <?php if (isset($_SESSION['flash'])): ?>
    <div class="container-fluid <?= isset($showNavbar) && $showNavbar ? 'mt-5 pt-4' : '' ?>">
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
            <?php if ($_SESSION['flash']['type'] === 'success'): ?>
                <i class="bi bi-check-circle me-2"></i>
            <?php elseif ($_SESSION['flash']['type'] === 'danger'): ?>
                <i class="bi bi-exclamation-triangle me-2"></i>
            <?php elseif ($_SESSION['flash']['type'] === 'warning'): ?>
                <i class="bi bi-exclamation-circle me-2"></i>
            <?php else: ?>
                <i class="bi bi-info-circle me-2"></i>
            <?php endif; ?>
            <?= $_SESSION['flash']['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php unset($_SESSION['flash']); endif; ?>
