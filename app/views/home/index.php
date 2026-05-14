<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="UPay - Système de gestion des paiements académiques ULPGL Goma">
    <title>UPay - ULPGL Goma</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
    
    <style>
        .hero-section {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 50%, #084298 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 80%;
            height: 150%;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            transform: rotate(-15deg);
        }
        
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 50%;
            height: 80%;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
        }
        
        .hero-content {
            position: relative;
            z-index: 10;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 1rem;
            padding: 2rem;
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .btn-hero {
            padding: 1rem 2rem;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .btn-hero:hover {
            transform: scale(1.05);
        }
        
        .floating-shapes .shape {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-shapes .shape:nth-child(1) {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .floating-shapes .shape:nth-child(2) {
            top: 60%;
            right: 10%;
            animation-delay: 2s;
        }
        
        .floating-shapes .shape:nth-child(3) {
            bottom: 20%;
            left: 30%;
            animation-delay: 4s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
        }
        
        .stats-section {
            background: rgba(0, 0, 0, 0.2);
            padding: 2rem 0;
        }
        
        .stat-item {
            text-align: center;
            padding: 1rem;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="hero-section text-white">
        <!-- Floating shapes -->
        <div class="floating-shapes">
            <div class="shape"><i class="bi bi-wallet2" style="font-size: 100px;"></i></div>
            <div class="shape"><i class="bi bi-mortarboard" style="font-size: 80px;"></i></div>
            <div class="shape"><i class="bi bi-credit-card" style="font-size: 90px;"></i></div>
        </div>
        
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark position-absolute w-100" style="z-index: 100;">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="#">
                    <i class="bi bi-wallet2 me-2 fs-3"></i>
                    <span class="fw-bold fs-4">UPay</span>
                    <span class="badge bg-light text-primary ms-2">ULPGL</span>
                </a>
                
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#features">Fonctionnalités</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#about">À propos</a>
                        </li>
                        <li class="nav-item ms-lg-3">
                            <a class="btn btn-light btn-sm px-4" href="<?= APP_URL ?>/index.php?controller=auth&action=login">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Connexion
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        
        <!-- Hero Content -->
        <div class="container hero-content">
            <div class="row min-vh-100 align-items-center">
                <div class="col-lg-6 py-5">
                    <h1 class="display-3 fw-bold mb-4 animate__animated animate__fadeInUp">
                        Gérez vos paiements académiques en toute simplicité
                    </h1>
                    <p class="lead mb-4 opacity-90 animate__animated animate__fadeInUp animate__delay-1s">
                        UPay est la plateforme officielle de gestion des frais académiques de l'ULPGL Goma. 
                        Soumettez, suivez et validez vos paiements en quelques clics.
                    </p>
                    <div class="d-flex flex-wrap gap-3 animate__animated animate__fadeInUp animate__delay-2s">
                        <a href="<?= APP_URL ?>/index.php?controller=auth&action=registerEtudiant" class="btn btn-light btn-hero">
                            <i class="bi bi-person-plus me-2"></i> S'inscrire
                        </a>
                        <a href="<?= APP_URL ?>/index.php?controller=auth&action=login" class="btn btn-outline-light btn-hero">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Se connecter
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-6 py-5">
                    <div class="row g-4" id="features">
                        <div class="col-md-6 animate__animated animate__fadeInRight">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <h5>Sécurisé</h5>
                                <p class="mb-0 opacity-75 small">Vos données et paiements sont protégés par un système de sécurité avancé.</p>
                            </div>
                        </div>
                        <div class="col-md-6 animate__animated animate__fadeInRight animate__delay-1s">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="bi bi-lightning-charge"></i>
                                </div>
                                <h5>Rapide</h5>
                                <p class="mb-0 opacity-75 small">Soumettez vos paiements en quelques minutes et recevez une confirmation instantanée.</p>
                            </div>
                        </div>
                        <div class="col-md-6 animate__animated animate__fadeInRight animate__delay-2s">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="bi bi-graph-up"></i>
                                </div>
                                <h5>Suivi en temps réel</h5>
                                <p class="mb-0 opacity-75 small">Suivez l'état de vos paiements et recevez des notifications automatiques.</p>
                            </div>
                        </div>
                        <div class="col-md-6 animate__animated animate__fadeInRight animate__delay-3s">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </div>
                                <h5>Reçus PDF</h5>
                                <p class="mb-0 opacity-75 small">Téléchargez vos reçus de paiement au format PDF à tout moment.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Stats Section -->
        <div class="stats-section">
            <div class="container">
                <div class="row">
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">5+</div>
                            <div class="opacity-75">Facultés</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">1000+</div>
                            <div class="opacity-75">Étudiants</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">24/7</div>
                            <div class="opacity-75">Disponibilité</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">100%</div>
                            <div class="opacity-75">Sécurisé</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- About Section -->
    <section id="about" class="py-5 bg-light">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="display-5 fw-bold mb-4">À propos de UPay</h2>
                    <p class="lead text-muted">
                        UPay est le système officiel de gestion des paiements académiques de l'Université Libre des Pays des Grands Lacs (ULPGL) à Goma, en République Démocratique du Congo.
                    </p>
                    <p class="text-muted">
                        Notre plateforme permet aux étudiants de soumettre leurs paiements de frais académiques de manière simple et sécurisée, tout en offrant aux facultés et à la comptabilité des outils puissants pour la validation et le suivi des paiements.
                    </p>
                    <div class="d-flex flex-wrap gap-4 mt-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-primary fs-4 me-2"></i>
                            <span>Validation rapide</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-primary fs-4 me-2"></i>
                            <span>Notifications automatiques</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-primary fs-4 me-2"></i>
                            <span>Rapports détaillés</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-5">
                            <h4 class="mb-4">Types d'utilisateurs</h4>
                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                    <i class="bi bi-mortarboard text-primary fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Étudiants</h6>
                                    <p class="text-muted small mb-0">Soumettez vos paiements et suivez leur validation</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                    <i class="bi bi-building text-success fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Facultés</h6>
                                    <p class="text-muted small mb-0">Gérez les frais et validez les paiements</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-start">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-3 me-3">
                                    <i class="bi bi-calculator text-warning fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Comptabilité</h6>
                                    <p class="text-muted small mb-0">Contrôlez et générez des rapports financiers</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <div class="d-flex align-items-center justify-content-center justify-content-md-start">
                        <i class="bi bi-wallet2 me-2 fs-4"></i>
                        <span class="fw-bold">UPay</span>
                        <span class="badge bg-primary ms-2">ULPGL</span>
                    </div>
                    <p class="mb-0 mt-2 small opacity-75">
                        Système de Gestion des Paiements Académiques
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0 small opacity-75">
                        &copy; <?= date('Y') ?> ULPGL Goma - République Démocratique du Congo
                    </p>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
