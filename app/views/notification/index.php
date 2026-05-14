<?php
/**
 * Vue des Notifications
 * UPay - ULPGL Goma
 */
 include 'app/views/layouts/header.php'; 
// Variables disponibles:
// $notifications - Liste des notifications
// $unreadCount - Nombre de notifications non lues
// $currentPage - Page actuelle
// $hasMore - S'il y a plus de notifications
?>

<div class="container-fluid mt-5 pt-4">
    <div class="row">
        <div class="col-12">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">
                        <i class="bi bi-bell me-2 text-primary"></i>Mes Notifications
                        <?php if ($unreadCount > 0): ?>
                            <span class="badge bg-danger ms-2"><?= $unreadCount ?></span>
                        <?php endif; ?>
                    </h1>
                    <p class="text-muted mb-0">Gérez vos notifications et restez informé de l'état de vos paiements.</p>
                </div>
                
                <div class="d-flex gap-2">
                    <?php if ($unreadCount > 0): ?>
                    <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#markAllReadModal">
                        <i class="bi bi-check-all me-1"></i>Tout Marquer Lu
                    </button>
                    <?php endif; ?>
                    
                    <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#cleanModal">
                        <i class="bi bi-trash me-1"></i>Nettoyer
                    </button>
                </div>
            </div>
            
            <!-- Statistiques rapides -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-bell fs-1 text-primary mb-2"></i>
                            <h3 class="text-primary"><?= count($notifications) ?></h3>
                            <p class="text-muted mb-0">Notifications Affichées</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-bell-slash fs-1 text-warning mb-2"></i>
                            <h3 class="text-warning"><?= $unreadCount ?></h3>
                            <p class="text-muted mb-0">Non Lues</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-check-circle fs-1 text-success mb-2"></i>
                            <h3 class="text-success"><?= count($notifications) - $unreadCount ?></h3>
                            <p class="text-muted mb-0">Lues</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Liste des notifications -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-list-ul me-2"></i>Historique des Notifications
                    </h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($notifications)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-bell-slash fs-1 text-muted mb-3"></i>
                            <h5 class="text-muted">Aucune notification</h5>
                            <p class="text-muted">Vous n'avez pas encore de notifications.</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($notifications as $notification): ?>
                                <div class="list-group-item notification-item <?= $notification['est_lu'] ? 'bg-white' : 'bg-light border-start border-4 border-primary' ?>">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <!-- Icône selon le type -->
                                                <?php
                                                $iconClass = 'bi-info-circle text-info';
                                                $bgClass = 'bg-info';
                                                switch($notification['type']) {
                                                    case 'success':
                                                        $iconClass = 'bi-check-circle text-success';
                                                        $bgClass = 'bg-success';
                                                        break;
                                                    case 'danger':
                                                        $iconClass = 'bi-exclamation-triangle text-danger';
                                                        $bgClass = 'bg-danger';
                                                        break;
                                                    case 'warning':
                                                        $iconClass = 'bi-exclamation-circle text-warning';
                                                        $bgClass = 'bg-warning';
                                                        break;
                                                    case 'info':
                                                    default:
                                                        $iconClass = 'bi-info-circle text-info';
                                                        $bgClass = 'bg-info';
                                                        break;
                                                }
                                                ?>
                                                
                                                <div class="<?= $bgClass ?> rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <i class="bi <?= $iconClass ?> text-white"></i>
                                                </div>
                                                
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1 notification-title <?= $notification['est_lu'] ? 'text-muted fw-normal' : 'fw-bold' ?>">
                                                        <?= htmlspecialchars($notification['titre']) ?>
                                                        <?php if (!$notification['est_lu']): ?>
                                                            <span class="badge bg-primary ms-2">Nouveau</span>
                                                        <?php endif; ?>
                                                    </h6>
                                                    <p class="mb-1 <?= $notification['est_lu'] ? 'text-muted' : '' ?>">
                                                        <?= htmlspecialchars($notification['message']) ?>
                                                    </p>
                                                    <small class="<?= $notification['est_lu'] ? 'text-muted' : '' ?>">
                                                        <i class="bi bi-clock me-1"></i>
                                                        <?= date('d/m/Y à H:i', strtotime($notification['created_at'])) ?>
                                                    </small>
                                                </div>
                                            </div>
                                            
                                            <!-- Actions -->
                                            <div class="d-flex gap-2 mt-3">
                                                <?php if (!$notification['est_lu']): ?>
                                                    <form method="POST" action="<?= APP_URL ?>/index.php?controller=notification&action=markAsRead" class="d-inline">
                                                            <!-- <input type="hidden" style='display:none;' name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>"> -->
                                                            <input type="hidden" name="id" value="<?= $notification['id'] ?>">
                                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                                <i class="bi bi-check me-1"></i>Marquer Lu
                                                            </button>
                                                        </form>
                                                <?php endif; ?>
                                                
                                                <?php if ($notification['lien']): ?>
                                                    <a href="<?= APP_URL ?>/<?= $notification['lien'] ?>" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-arrow-right me-1"></i>Voir
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <form method="POST" action="<?= APP_URL ?>/index.php?controller=notification&action=delete" class="d-inline">
                                                    <!-- <input type="hidden" style='display:none;' name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>"> -->
                                                    <input type="hidden" name="id" value="<?= $notification['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            onclick="return confirm('Voulez-vous vraiment supprimer cette notification ?')">
                                                        <i class="bi bi-trash me-1"></i>Supprimer
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Pagination -->
                        <?php 
                        // Calculer le nombre total de notifications si pas fourni
                        if (!isset($totalNotifications)) {
                            $totalNotifications = count($notifications) + ($currentPage - 1) * 20;
                        }
                        
                        if ($hasMore || $currentPage > 1): ?>
                            <div class="card-footer bg-white">
                                <nav aria-label="Navigation des notifications">
                                    <ul class="pagination justify-content-center mb-0">
                                        <?php if ($currentPage > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="<?= APP_URL ?>/index.php?controller=notification&action=index&page=<?= $currentPage - 1 ?>">
                                                    <i class="bi bi-chevron-left"></i> Précédent
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                        
                                        <!-- Afficher les numéros de page -->
                                        <?php
                                        $totalPages = ceil($totalNotifications / 20); // 20 notifications par page
                                        $startPage = max(1, $currentPage - 2);
                                        $endPage = min($totalPages, $currentPage + 2);
                                        
                                        for ($i = $startPage; $i <= $endPage; $i++): ?>
                                            <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                                <a class="page-link" href="<?= APP_URL ?>/index.php?controller=notification&action=index&page=<?= $i ?>">
                                                    <?= $i ?>
                                                </a>
                                            </li>
                                        <?php endfor; ?>
                                        
                                        <?php if ($hasMore): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="<?= APP_URL ?>/index.php?controller=notification&action=index&page=<?= $currentPage + 1 ?>">
                                                    Suivant <i class="bi bi-chevron-right"></i>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Marquer tout comme lu -->
<div class="modal fade" id="markAllReadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-check-all me-2"></i>Marquer tout comme lu
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Voulez-vous vraiment marquer toutes vos notifications comme lues ?</p>
                <p class="text-muted small">
                    Cette action peut être utile si vous avez beaucoup de notifications non lues.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form method="POST" action="<?= APP_URL ?>/index.php?controller=notification&action=markAllAsRead" class="d-inline">
<input type="hidden" style='display:none;' name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
<button type="submit" class="btn btn-success">
<i class="bi bi-check-all me-1"></i>Tout Marquer Lu
</button>
</form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nettoyer -->
<div class="modal fade" id="cleanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-trash me-2"></i>Nettoyer les anciennes notifications
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Attention :</strong> Cette action supprimera définitivement toutes les notifications lues de plus de 30 jours.
                </div>
                <p>Cette action est irréversible. Êtes-vous sûr de vouloir continuer ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form method="POST" action="<?= APP_URL ?>/index.php?controller=notification&action=clean" class="d-inline">
                    <input type="hidden" style='display:none;' name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-trash me-1"></i>Nettoyer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.list-group-item {
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

.list-group-item:hover {
    background-color: #f8f9fa;
}

.list-group-item.bg-light {
    border-left-color: #0d6efd !important;
}

.notification-badge {
    font-size: 0.7rem;
}

.notification-item {
    transition: all 0.3s ease;
}

.notification-item:hover {
    transform: translateX(5px);
}

.notification-title {
    transition: all 0.3s ease;
}

.notification-title:hover {
    color: #0d6efd !important;
}
</style>