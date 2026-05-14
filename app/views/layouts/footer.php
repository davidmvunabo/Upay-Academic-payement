    <!-- Footer -->
    <footer class="footer mt-auto py-4 bg-light border-top">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <span class="text-muted">
                        &copy; <?= date('Y') ?> <strong>UPay</strong> - ULPGL Goma, RDC
                    </span>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <span class="text-muted small">
                        Système de Gestion des Paiements Académiques v<?= APP_VERSION ?>
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Custom JS -->
    <script src="<?= APP_URL ?>/assets/js/app.js"></script>
    
    <script>
        // Configuration DataTables par défaut
        $.extend(true, $.fn.dataTable.defaults, {
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
            },
            responsive: true,
            pageLength: 10,
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip'
        });
        
        // Initialisation des tooltips Bootstrap
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Chargement des notifications
        function loadNotifications() {
            $.ajax({
                url: '<?= APP_URL ?>/index.php?controller=notification&action=getUnread',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.count > 0) {
                        $('#notificationCount').text(response.count).show();
                        let html = '';
                        response.notifications.forEach(function(notif) {
                            html += `
                                <a href="${notif.lien || '#'}" class="dropdown-item notification-item ${notif.est_lu ? '' : 'unread'}">
                                    <div class="d-flex align-items-start">
                                        <div class="notification-icon bg-${notif.type} text-white rounded-circle me-2">
                                            <i class="bi bi-${getNotificationIcon(notif.type)}"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0 fw-semibold small">${notif.titre}</p>
                                            <p class="mb-0 text-muted small text-truncate">${notif.message}</p>
                                            <small class="text-muted">${notif.created_at}</small>
                                        </div>
                                    </div>
                                </a>
                            `;
                        });
                        $('#notificationList').html(html);
                    } else {
                        $('#notificationCount').hide();
                    }
                }
            });
        }
        
        function getNotificationIcon(type) {
            switch(type) {
                case 'success': return 'check-circle';
                case 'danger': return 'exclamation-triangle';
                case 'warning': return 'exclamation-circle';
                default: return 'info-circle';
            }
        }
        
        // Charger les notifications au démarrage
        <?php if (isset($_SESSION['user_id'])): ?>
        $(document).ready(function() {
            loadNotifications();
            // Rafraîchir toutes les 30 secondes
            setInterval(loadNotifications, 30000);
        });
        <?php endif; ?>
        
        // Confirmation de suppression
        function confirmDelete(message, callback) {
            Swal.fire({
                title: 'Êtes-vous sûr?',
                text: message || "Cette action est irréversible!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, supprimer!',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed && callback) {
                    callback();
                }
            });
        }
        
        // Toast notification
        function showToast(type, message) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
            
            Toast.fire({
                icon: type,
                title: message
            });
        }
    </script>
    
    <?php if (isset($extraScripts)): ?>
        <?= $extraScripts ?>
    <?php endif; ?>
</body>
</html>
