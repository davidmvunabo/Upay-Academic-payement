/**
 * UPay - JavaScript principal
 * Système de gestion des paiements académiques ULPGL Goma
 */

// Configuration globale
const APP = {
    url: window.location.origin + '/UlpglPayement',
    currency: 'USD',
    currencySymbol: '$'
};

// Document Ready
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

/**
 * Initialisation de l'application
 */
function initializeApp() {
    // Initialiser les composants
    initDataTables();
    initFileUpload();
    initFormValidation();
    initAnimations();
    initSidebar();
    
    // Auto-dismiss alerts après 5 secondes
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
}

/**
 * Initialisation des DataTables
 */
function initDataTables() {
    const tables = document.querySelectorAll('.datatable');
    tables.forEach(function(table) {
        if (!$.fn.DataTable.isDataTable(table)) {
            $(table).DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json'
                },
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
                pageLength: 10,
                order: [[0, 'desc']]
            });
        }
    });
}

/**
 * Initialisation du téléchargement de fichiers
 */
function initFileUpload() {
    const fileUploads = document.querySelectorAll('.file-upload');
    
    fileUploads.forEach(function(upload) {
        const input = upload.querySelector('input[type="file"]');
        const preview = upload.querySelector('.file-preview');
        const text = upload.querySelector('.file-upload-text');
        
        // Drag and drop
        upload.addEventListener('dragover', function(e) {
            e.preventDefault();
            upload.classList.add('dragover');
        });
        
        upload.addEventListener('dragleave', function(e) {
            e.preventDefault();
            upload.classList.remove('dragover');
        });
        
        upload.addEventListener('drop', function(e) {
            e.preventDefault();
            upload.classList.remove('dragover');
            
            if (e.dataTransfer.files.length) {
                input.files = e.dataTransfer.files;
                handleFileSelect(input, preview, text);
            }
        });
        
        // File input change
        if (input) {
            input.addEventListener('change', function() {
                handleFileSelect(input, preview, text);
            });
        }
    });
}

/**
 * Gestion de la sélection de fichier
 */
function handleFileSelect(input, preview, text) {
    const file = input.files[0];
    
    if (!file) return;
    
    // Vérifier la taille (5MB max)
    const maxSize = 5 * 1024 * 1024;
    if (file.size > maxSize) {
        showToast('error', 'Le fichier est trop volumineux. Taille maximale: 5MB');
        input.value = '';
        return;
    }
    
    // Vérifier le type
    const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
    if (!allowedTypes.includes(file.type)) {
        showToast('error', 'Type de fichier non autorisé. Formats acceptés: JPG, PNG, PDF');
        input.value = '';
        return;
    }
    
    // Mettre à jour le texte
    if (text) {
        text.innerHTML = `<i class="bi bi-check-circle text-success me-2"></i>${file.name}`;
    }
    
    // Afficher l'aperçu
    if (preview) {
        preview.innerHTML = '';
        preview.style.display = 'block';
        
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-fluid rounded';
                img.style.maxHeight = '200px';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        } else if (file.type === 'application/pdf') {
            preview.innerHTML = `
                <div class="text-center py-3">
                    <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 3rem;"></i>
                    <p class="mb-0 mt-2">${file.name}</p>
                    <small class="text-muted">${formatFileSize(file.size)}</small>
                </div>
            `;
        }
    }
}

/**
 * Formater la taille du fichier
 */
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

/**
 * Initialisation de la validation des formulaires
 */
function initFormValidation() {
    const forms = document.querySelectorAll('.needs-validation');
    
    forms.forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
}

/**
 * Initialisation des animations
 */
function initAnimations() {
    // Observer pour les animations au scroll
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    
    document.querySelectorAll('.animate-on-scroll').forEach(function(el) {
        observer.observe(el);
    });
}

/**
 * Initialisation de la sidebar
 */
function initSidebar() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            sidebar.classList.toggle('show');
            if (mainContent) {
                mainContent.classList.toggle('expanded');
            }
        });
    }
    
    // Fermer la sidebar sur mobile quand on clique ailleurs
    document.addEventListener('click', function(e) {
        if (window.innerWidth < 992) {
            if (sidebar && !sidebar.contains(e.target) && !sidebarToggle?.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        }
    });
}

/**
 * Afficher un toast
 */
function showToast(type, message) {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });
    
    Toast.fire({
        icon: type,
        title: message
    });
}

/**
 * Confirmation de suppression
 */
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

/**
 * Confirmation d'action
 */
function confirmAction(title, message, confirmText, callback) {
    Swal.fire({
        title: title,
        text: message,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0d6efd',
        cancelButtonColor: '#6c757d',
        confirmButtonText: confirmText || 'Confirmer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed && callback) {
            callback();
        }
    });
}

/**
 * Formater un montant en devise
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('fr-CD', {
        style: 'currency',
        currency: APP.currency
    }).format(amount);
}

/**
 * Formater une date
 */
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('fr-FR', options);
}

/**
 * Charger du contenu via AJAX
 */
function loadContent(url, targetId, callback) {
    const target = document.getElementById(targetId);
    if (!target) return;
    
    target.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement...</span></div></div>';
    
    fetch(url)
        .then(response => response.text())
        .then(html => {
            target.innerHTML = html;
            if (callback) callback();
        })
        .catch(error => {
            target.innerHTML = '<div class="alert alert-danger">Erreur lors du chargement</div>';
            console.error('Error:', error);
        });
}

/**
 * Soumettre un formulaire via AJAX
 */
function submitFormAjax(formId, callback) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    const formData = new FormData(form);
    const submitBtn = form.querySelector('[type="submit"]');
    const originalText = submitBtn?.innerHTML;
    
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Traitement...';
    }
    
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
        
        if (data.success) {
            showToast('success', data.message);
            if (callback) callback(data);
        } else {
            showToast('error', data.message || 'Une erreur est survenue');
        }
    })
    .catch(error => {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
        showToast('error', 'Erreur de connexion');
        console.error('Error:', error);
    });
}

/**
 * Recherche dynamique
 */
function initDynamicSearch(inputId, targetId, url) {
    const input = document.getElementById(inputId);
    const target = document.getElementById(targetId);
    let timeout = null;
    
    if (!input || !target) return;
    
    input.addEventListener('input', function() {
        clearTimeout(timeout);
        const query = this.value.trim();
        
        if (query.length < 2) {
            target.innerHTML = '';
            return;
        }
        
        timeout = setTimeout(function() {
            fetch(`${url}?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.results && data.results.length > 0) {
                        let html = '<div class="list-group">';
                        data.results.forEach(function(item) {
                            html += `<a href="${item.url}" class="list-group-item list-group-item-action">${item.text}</a>`;
                        });
                        html += '</div>';
                        target.innerHTML = html;
                    } else {
                        target.innerHTML = '<p class="text-muted">Aucun résultat trouvé</p>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }, 300);
    });
}

/**
 * Exporter en PDF (utilise la bibliothèque côté serveur)
 */
function exportToPDF(url) {
    window.open(url, '_blank');
}

/**
 * Exporter en Excel (utilise la bibliothèque côté serveur)
 */
function exportToExcel(url) {
    window.location.href = url;
}

/**
 * Imprimer un élément
 */
function printElement(elementId) {
    const element = document.getElementById(elementId);
    if (!element) return;
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Impression - UPay ULPGL</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body { padding: 20px; }
                @media print {
                    .no-print { display: none !important; }
                }
            </style>
        </head>
        <body>
            ${element.innerHTML}
            <script>
                window.onload = function() {
                    window.print();
                    window.close();
                };
            </script>
        </body>
        </html>
    `);
    printWindow.document.close();
}

/**
 * Copier dans le presse-papiers
 */
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        showToast('success', 'Copié dans le presse-papiers');
    }).catch(function() {
        showToast('error', 'Erreur lors de la copie');
    });
}

/**
 * Charger les filières selon la faculté
 */
function loadFilieres(faculteId, targetSelectId, selectedValue = null) {
    const select = document.getElementById(targetSelectId);
    if (!select) return;
    
    select.innerHTML = '<option value="">Chargement...</option>';
    select.disabled = true;
    
    fetch(`${APP.url}/index.php?controller=api&action=filieres&faculte_id=${faculteId}`)
        .then(response => response.json())
        .then(data => {
            select.innerHTML = '<option value="">Sélectionner une filière</option>';
            data.forEach(function(filiere) {
                const option = document.createElement('option');
                option.value = filiere.id;
                option.textContent = filiere.nom;
                if (selectedValue && filiere.id == selectedValue) {
                    option.selected = true;
                }
                select.appendChild(option);
            });
            select.disabled = false;
        })
        .catch(error => {
            select.innerHTML = '<option value="">Erreur de chargement</option>';
            console.error('Error:', error);
        });
}

/**
 * Charger les promotions selon la filière
 */
function loadPromotions(filiereId, targetSelectId, selectedValue = null) {
    const select = document.getElementById(targetSelectId);
    if (!select) return;
    
    select.innerHTML = '<option value="">Chargement...</option>';
    select.disabled = true;
    
    fetch(`${APP.url}/index.php?controller=api&action=promotions&filiere_id=${filiereId}`)
        .then(response => response.json())
        .then(data => {
            select.innerHTML = '<option value="">Sélectionner une promotion</option>';
            data.forEach(function(promotion) {
                const option = document.createElement('option');
                option.value = promotion.id;
                option.textContent = promotion.nom;
                if (selectedValue && promotion.id == selectedValue) {
                    option.selected = true;
                }
                select.appendChild(option);
            });
            select.disabled = false;
        })
        .catch(error => {
            select.innerHTML = '<option value="">Erreur de chargement</option>';
            console.error('Error:', error);
        });
}

/**
 * Analyser un bordereau (détection de fraude)
 */
function analyzeBordereau(paiementId, callback) {
    Swal.fire({
        title: 'Analyse en cours...',
        html: 'Vérification du document pour détecter d\'éventuelles modifications',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch(`${APP.url}/index.php?controller=api&action=analyzeBordereau&id=${paiementId}`)
        .then(response => response.json())
        .then(data => {
            Swal.close();
            
            if (data.success) {
                displayAnalysisResult(data.analysis);
                if (callback) callback(data);
            } else {
                showToast('error', data.message || 'Erreur lors de l\'analyse');
            }
        })
        .catch(error => {
            Swal.close();
            showToast('error', 'Erreur de connexion');
            console.error('Error:', error);
        });
}

/**
 * Afficher le résultat de l'analyse
 */
function displayAnalysisResult(analysis) {
    let statusClass = 'safe';
    let statusIcon = 'check-circle';
    let statusText = 'Document authentique';
    
    if (analysis.risk_level === 'high') {
        statusClass = 'danger';
        statusIcon = 'exclamation-triangle';
        statusText = 'Document suspect - Risque élevé de modification';
    } else if (analysis.risk_level === 'medium') {
        statusClass = 'warning';
        statusIcon = 'exclamation-circle';
        statusText = 'Document à vérifier - Anomalies détectées';
    }
    
    let detailsHtml = '';
    if (analysis.details) {
        analysis.details.forEach(function(detail) {
            const icon = detail.passed ? 'check-circle text-success' : 'x-circle text-danger';
            detailsHtml += `
                <div class="analysis-item">
                    <i class="bi bi-${icon}"></i>
                    <span>${detail.message}</span>
                </div>
            `;
        });
    }
    
    Swal.fire({
        title: 'Résultat de l\'analyse',
        html: `
            <div class="analysis-result ${statusClass}">
                <div class="text-center mb-3">
                    <i class="bi bi-${statusIcon}" style="font-size: 3rem;"></i>
                    <h5 class="mt-2">${statusText}</h5>
                </div>
                <div class="analysis-details">
                    ${detailsHtml}
                </div>
            </div>
        `,
        icon: analysis.risk_level === 'low' ? 'success' : (analysis.risk_level === 'high' ? 'error' : 'warning'),
        confirmButtonText: 'Fermer'
    });
}
