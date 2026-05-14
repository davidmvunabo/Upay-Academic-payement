<?php
/**
 * Contrôleur Admin
 * UPay - ULPGL Goma
 */

require_once 'app/core/Controller.php';
require_once 'app/models/Etudiant.php';
require_once 'app/models/Faculte.php';
require_once 'app/models/Comptabilite.php';
require_once 'app/models/Paiement.php';
require_once 'app/models/Notification.php';
require_once 'app/models/AnneeAcademique.php';

class AdminController extends Controller {
    
    private $etudiantModel;
    private $faculteModel;
    private $comptabiliteModel;
    private $paiementModel;
    private $notificationModel;
    private $anneeModel;
    
    public function __construct() {
        parent::__construct();
        $this->checkRole(['admin']);
        
        $this->etudiantModel = new Etudiant();
        $this->faculteModel = new Faculte();
        $this->comptabiliteModel = new Comptabilite();
        $this->paiementModel = new Paiement();
        $this->notificationModel = new Notification();
        $this->anneeModel = new AnneeAcademique();
    }
    
    /**
     * Dashboard admin
     */
    public function dashboard() {
        // Statistiques globales
        $statsEtudiants = $this->etudiantModel->getStatistics();
        $statsPaiements = $this->paiementModel->countByStatut();
        
        // Comptes en attente
        $facultesPending = $this->faculteModel->getPending();
        $comptabilitesPending = $this->comptabiliteModel->getPending();
        
        // Facultés actives
        $facultes = $this->faculteModel->getActive();
        
        // Étudiants récents
        $etudiantsRecents = $this->etudiantModel->getRecentRegistrations(5);
        
        // Paiements récents
        $paiementsRecents = $this->paiementModel->getRecent(5);
        
        $this->view('admin/dashboard', [
            'pageTitle' => 'Tableau de bord Admin',
            'showNavbar' => true,
            'statsEtudiants' => $statsEtudiants,
            'statsPaiements' => $statsPaiements,
            'facultesPending' => count($facultesPending),
            'comptabilitesPending' => count($comptabilitesPending),
            'facultes' => $facultes,
            'etudiantsRecents' => $etudiantsRecents,
            'paiementsRecents' => $paiementsRecents,
            'controller' => 'admin',
            'action' => 'dashboard'
        ]);
    }
    
    /**
     * Gestion des étudiants
     */
    public function etudiants() {
        $facultes = $this->faculteModel->getActive();
        
        // Filtres
        $filters = [
            'faculte_id' => $_GET['faculte_id'] ?? '',
            'statut' => $_GET['statut'] ?? ''
        ];
        
        // Recherche par matricule
        $matricule = $this->sanitize($_GET['matricule'] ?? '');
        
        if (!empty($matricule)) {
            $etudiants = $this->etudiantModel->searchByMatricule($matricule);
        } else {
            // Obtenir tous les étudiants avec filtres
            $sql = "SELECT e.*, 
                           f.nom as faculte_nom, f.sigle as faculte_sigle,
                           fi.nom as filiere_nom,
                           p.nom as promotion_nom,
                           a.annee as annee_academique
                    FROM etudiants e
                    LEFT JOIN facultes f ON e.faculte_id = f.id
                    LEFT JOIN filieres fi ON e.filiere_id = fi.id
                    LEFT JOIN promotions p ON e.promotion_id = p.id
                    LEFT JOIN annees_academiques a ON e.annee_academique_id = a.id
                    WHERE 1=1";
            
            $params = [];
            
            if (!empty($filters['faculte_id'])) {
                $sql .= " AND e.faculte_id = :faculte_id";
                $params['faculte_id'] = $filters['faculte_id'];
            }
            
            if ($filters['statut'] === 'actif') {
                $sql .= " AND e.est_actif = 1 AND e.est_bloque = 0";
            } elseif ($filters['statut'] === 'bloque') {
                $sql .= " AND e.est_bloque = 1";
            }
            
            $sql .= " ORDER BY e.created_at DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            $etudiants = $stmt->fetchAll();
        }
        
        $this->view('admin/etudiants', [
            'pageTitle' => 'Gestion des Étudiants',
            'showNavbar' => true,
            'etudiants' => $etudiants,
            'facultes' => $facultes,
            'filters' => $filters,
            'matricule' => $matricule,
            'controller' => 'admin',
            'action' => 'etudiants'
        ]);
    }
    
    /**
     * Voir un étudiant
     */
    public function voirEtudiant($id) {
        $etudiant = $this->etudiantModel->getWithDetails($id);
        
        if (!$etudiant) {
            $this->setFlash('danger', 'Étudiant non trouvé.');
            $this->redirect('index.php?controller=admin&action=etudiants');
        }
        
        $paiements = $this->paiementModel->getByEtudiant($id);
        
        $this->view('admin/voir_etudiant', [
            'pageTitle' => 'Détails Étudiant',
            'showNavbar' => true,
            'etudiant' => $etudiant,
            'paiements' => $paiements,
            'controller' => 'admin',
            'action' => 'etudiants'
        ]);
    }
    
    /**
     * Rechercher un étudiant par matricule
     */
    public function rechercherEtudiant() {
        $matricule = $this->sanitize($_GET['matricule'] ?? '');
        
        if (empty($matricule)) {
            $this->setFlash('danger', 'Veuillez saisir un numéro matricule.');
            $this->redirect('index.php?controller=admin&action=etudiants');
        }
        
        $etudiants = $this->etudiantModel->searchByMatricule($matricule);
        
        if (empty($etudiants)) {
            $this->setFlash('warning', 'Aucun étudiant trouvé avec le matricule : ' . htmlspecialchars($matricule));
            $this->redirect('index.php?controller=admin&action=etudiants');
        }
        
        // Si un seul résultat, rediriger directement
        if (count($etudiants) === 1) {
            $this->redirect('index.php?controller=admin&action=voirEtudiant&id=' . $etudiants[0]['id']);
        }
        
        // Sinon, afficher les résultats
        $facultes = $this->faculteModel->getActive();
        
        $this->view('admin/etudiants', [
            'pageTitle' => 'Résultats de recherche',
            'showNavbar' => true,
            'etudiants' => $etudiants,
            'facultes' => $facultes,
            'filters' => [],
            'matricule' => $matricule,
            'controller' => 'admin',
            'action' => 'etudiants'
        ]);
    }
    
    /**
     * Bloquer/Débloquer un étudiant
     */
    public function toggleBlockEtudiant($id) {
        $etudiant = $this->etudiantModel->findById($id);
        
        if (!$etudiant) {
            $this->setFlash('danger', 'Étudiant non trouvé.');
            $this->redirect('index.php?controller=admin&action=etudiants');
        }
        
        if ($this->etudiantModel->toggleBlock($id)) {
            $action = $etudiant['est_bloque'] ? 'débloqué' : 'bloqué';
            $this->setFlash('success', "L'étudiant a été {$action} avec succès.");
        } else {
            $this->setFlash('danger', 'Erreur lors de l\'opération.');
        }
        
        $this->redirect('index.php?controller=admin&action=etudiants');
    }
    
    /**
     * Supprimer un étudiant
     */
    public function supprimerEtudiant($id) {
        if ($this->etudiantModel->delete($id)) {
            $this->setFlash('success', 'Étudiant supprimé avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la suppression.');
        }
        
        $this->redirect('index.php?controller=admin&action=etudiants');
    }
    
    /**
     * Validation des comptes
     */
    public function comptes() {
        $facultesPending = $this->faculteModel->getPending();
        $comptabilitesPending = $this->comptabiliteModel->getPending();
        $etudiantsPending = $this->etudiantModel->getPending();
        
        // Debug: Vérifier le nombre d'étudiants en attente dans le contrôleur
        error_log('Nombre d\'étudiants en attente (controller): ' . count($etudiantsPending));
        
        // Debug: Vérifier les détails des étudiants en attente
        foreach ($etudiantsPending as $etudiant) {
            error_log('Étudiant en attente (controller): ' . $etudiant['matricule'] . ' - ' . $etudiant['nom_complet']);
        }
        
        // Comptes validés
        $facultesValidees = $this->faculteModel->getActive();
        
        $sql = "SELECT * FROM comptabilite WHERE est_valide = 1 ORDER BY nom";
        $stmt = $this->db->query($sql);
        $comptabilitesValidees = $stmt->fetchAll();
        
        $this->view('admin/comptes', [
            'pageTitle' => 'Validation des Comptes',
            'showNavbar' => true,
            'facultesPending' => $facultesPending,
            'comptabilitesPending' => $comptabilitesPending,
            'etudiantsPending' => $etudiantsPending,
            'facultesValidees' => $facultesValidees,
            'comptabilitesValidees' => $comptabilitesValidees,
            'controller' => 'admin',
            'action' => 'comptes'
        ]);
    }

    /**
     * Valider un compte étudiant
     */
    public function validerEtudiant($id) {
        $etudiant = $this->etudiantModel->findById($id);
        
        if (!$etudiant) {
            $this->setFlash('danger', 'Étudiant non trouvé.');
            $this->redirect('index.php?controller=admin&action=comptes');
        }
        
        if ($this->etudiantModel->validate($id)) {
            // Notifier l'étudiant (avec email)
            $this->notificationModel->notifyAccountValidated('etudiant', $id, $etudiant['nom_complet']);
            
            $this->setFlash('success', 'Compte étudiant validé avec succès. Un email de notification a été envoyé.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la validation.');
        }
        
        $this->redirect('index.php?controller=admin&action=comptes');
    }

    /**
     * Rejeter un compte étudiant
     */
    public function rejeterEtudiant($id) {
        if ($this->etudiantModel->delete($id)) {
            $this->setFlash('success', 'Compte étudiant rejeté et supprimé.');
        } else {
            $this->setFlash('danger', 'Erreur lors du rejet.');
        }
        
        $this->redirect('index.php?controller=admin&action=comptes');
    }
    
    /**
     * Valider un compte faculté
     */
    public function validerFaculte($id) {
        $faculte = $this->faculteModel->findById($id);
        
        if (!$faculte) {
            $this->setFlash('danger', 'Faculté non trouvée.');
            $this->redirect('index.php?controller=admin&action=comptes');
        }
        
        if ($this->faculteModel->validate($id)) {
            // Notifier la faculté (avec email)
            $this->notificationModel->notifyAccountValidated('faculte', $id, $faculte['nom']);
            
            $this->setFlash('success', 'Compte faculté validé avec succès. Un email de notification a été envoyé.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la validation.');
        }
        
        $this->redirect('index.php?controller=admin&action=comptes');
    }
    
    /**
     * Rejeter un compte faculté
     */
    public function rejeterFaculte($id) {
        if ($this->faculteModel->reject($id)) {
            $this->setFlash('success', 'Compte faculté rejeté et supprimé.');
        } else {
            $this->setFlash('danger', 'Erreur lors du rejet.');
        }
        
        $this->redirect('index.php?controller=admin&action=comptes');
    }
    
    /**
     * Valider un compte comptabilité
     */
    public function validerComptabilite($id) {
        $comptable = $this->comptabiliteModel->findById($id);
        
        if (!$comptable) {
            $this->setFlash('danger', 'Compte non trouvé.');
            $this->redirect('index.php?controller=admin&action=comptes');
        }
        
        if ($this->comptabiliteModel->validate($id)) {
            // Notifier (avec email)
            $this->notificationModel->notifyAccountValidated('comptabilite', $id, $comptable['nom']);
            
            $this->setFlash('success', 'Compte comptabilité validé avec succès. Un email de notification a été envoyé.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la validation.');
        }
        
        $this->redirect('index.php?controller=admin&action=comptes');
    }
    
    /**
     * Rejeter un compte comptabilité
     */
    public function rejeterComptabilite($id) {
        if ($this->comptabiliteModel->reject($id)) {
            $this->setFlash('success', 'Compte comptabilité rejeté et supprimé.');
        } else {
            $this->setFlash('danger', 'Erreur lors du rejet.');
        }
        
        $this->redirect('index.php?controller=admin&action=comptes');
    }
    
    /**
     * Gestion des années académiques
     */
    public function annees() {
        $annees = $this->anneeModel->getAll();
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            if ($action === 'create') {
                $data = [
                    'annee' => $this->sanitize($_POST['annee'] ?? ''),
                    'date_debut' => $_POST['date_debut'] ?? '',
                    'date_fin' => $_POST['date_fin'] ?? '',
                    'est_active' => isset($_POST['active']) ? 1 : 0
                ];
                
                if (empty($data['annee']) || empty($data['date_debut']) || empty($data['date_fin'])) {
                    $error = "Tous les champs sont obligatoires.";
                } else {
                    if ($data['est_active']) {
                        // Désactiver les autres années
                        $this->db->query("UPDATE annees_academiques SET est_active = 0");
                    }
                    
                    if ($this->anneeModel->createAnnee($data)) {
                        $this->setFlash('success', 'Année académique créée avec succès.');
                        $this->redirect('index.php?controller=admin&action=annees');
                    } else {
                        $error = "Cette année académique existe déjà.";
                    }
                }
            } elseif ($action === 'update') {
                $id = intval($_POST['id'] ?? 0);
                $data = [
                    'annee' => $this->sanitize($_POST['annee'] ?? ''),
                    'date_debut' => $_POST['date_debut'] ?? '',
                    'date_fin' => $_POST['date_fin'] ?? ''
                ];
                
                if (empty($data['annee']) || empty($data['date_debut']) || empty($data['date_fin'])) {
                    $error = "Tous les champs sont obligatoires.";
                } else {
                    if ($this->anneeModel->updateAnnee($id, $data)) {
                        $this->setFlash('success', 'Année académique modifiée avec succès.');
                        $this->redirect('index.php?controller=admin&action=annees');
                    } else {
                        $error = "Erreur lors de la modification ou année académique déjà existante.";
                    }
                }
            }
            
            $annees = $this->anneeModel->getAll();
        }
        
        $this->view('admin/annees', [
            'pageTitle' => 'Années Académiques',
            'showNavbar' => true,
            'annees' => $annees,
            'error' => $error,
            'controller' => 'admin',
            'action' => 'annees'
        ]);
    }
    
    /**
     * Modifier une année académique
     */
    public function modifierAnnee() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=admin&action=annees');
        }
        
        $id = intval($_POST['id'] ?? 0);
        $data = [
            'annee' => $this->sanitize($_POST['annee'] ?? ''),
            'date_debut' => $_POST['date_debut'] ?? '',
            'date_fin' => $_POST['date_fin'] ?? ''
        ];
        
        if (empty($data['annee']) || empty($data['date_debut']) || empty($data['date_fin'])) {
            $this->setFlash('danger', 'Tous les champs sont obligatoires.');
            $this->redirect('index.php?controller=admin&action=annees');
        }
        
        if ($this->anneeModel->updateAnnee($id, $data)) {
            $this->setFlash('success', 'Année académique modifiée avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la modification ou année académique déjà existante.');
        }
        
        $this->redirect('index.php?controller=admin&action=annees');
    }
    
    /**
     * Activer une année académique
     */
    public function activerAnnee($id) {
        $id = intval($id);
        
        if ($this->anneeModel->setActive($id)) {
            $this->setFlash('success', 'Année académique activée avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors de l\'activation.');
        }
        
        $this->redirect('index.php?controller=admin&action=annees');
    }
    
    /**
     * Supprimer une année académique
     */
    public function supprimerAnnee($id) {
        $id = intval($id);
        
        if ($this->anneeModel->deleteAnnee($id)) {
            $this->setFlash('success', 'Année académique supprimée avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la suppression. Vérifiez que l\'année n\'est pas active ou qu\'aucun étudiant n\'y est associé.');
        }
        
        $this->redirect('index.php?controller=admin&action=annees');
    }
    
    /**
     * Statistiques
     */
    public function statistiques() {
        // Récupération de la période
        $periode = $_GET['periode'] ?? 'mois';
        
        // Statistiques globales pour les indicateurs clés
        $stats = $this->getGlobalStats($periode);
        
        // Top facultés par revenus
        $topFacultes = $this->getTopFacultes($periode);
        
        // Types de frais populaires
        $topFrais = $this->getTopFrais($periode);
        
        // Activité récente
        $activiteRecente = $this->getRecentActivity();
        
        // Données pour les graphiques
        $chartData = $this->getChartData($periode);
        
        $this->view('admin/statistiques', [
            'pageTitle' => 'Statistiques',
            'showNavbar' => true,
            'stats' => $stats,
            'topFacultes' => $topFacultes,
            'topFrais' => $topFrais,
            'activiteRecente' => $activiteRecente,
            'chartData' => $chartData,
            'periode' => $periode,
            'controller' => 'admin',
            'action' => 'statistiques'
        ]);
    }
    
    /**
     * Statistiques globales
     */
    private function getGlobalStats($periode = 'mois') {
        $whereClause = $this->getPeriodeWhereClause($periode);
        
        // Revenus totaux
        $sql = "SELECT 
                    COALESCE(SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END), 0) as total_revenus,
                    COUNT(CASE WHEN p.statut = 'valide' THEN 1 END) as paiements_valides,
                    COUNT(CASE WHEN p.statut = 'en_attente' THEN 1 END) as paiements_en_attente,
                    COUNT(DISTINCT e.id) as total_etudiants
                FROM paiements p
                LEFT JOIN etudiants e ON p.etudiant_id = e.id
                WHERE p.created_at {$whereClause['condition']}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($whereClause['params']);
        $baseStats = $stmt->fetch();
        
        // Calculer la croissance (comparaison avec la période précédente)
        $prevWhereClause = $this->getPeriodeWhereClause($periode, true);
        $sql = "SELECT 
                    COALESCE(SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END), 0) as prev_revenus,
                    COUNT(CASE WHEN p.statut = 'valide' THEN 1 END) as prev_paiements
                FROM paiements p
                WHERE p.created_at {$prevWhereClause['condition']}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($prevWhereClause['params']);
        $prevStats = $stmt->fetch();
        
        // Nouveaux étudiants cette période
        $sql = "SELECT COUNT(*) as nouveaux_etudiants 
                FROM etudiants 
                WHERE created_at {$whereClause['condition']}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($whereClause['params']);
        $nouveauxEtudiants = $stmt->fetchColumn();
        
        return [
            'total_revenus' => $baseStats['total_revenus'],
            'paiements_valides' => $baseStats['paiements_valides'],
            'paiements_en_attente' => $baseStats['paiements_en_attente'],
            'total_etudiants' => $baseStats['total_etudiants'],
            'nouveaux_etudiants' => $nouveauxEtudiants,
            'croissance_revenus' => $prevStats['prev_revenus'] > 0 ? 
                (($baseStats['total_revenus'] - $prevStats['prev_revenus']) / $prevStats['prev_revenus']) * 100 : 0,
            'croissance_paiements' => $prevStats['prev_paiements'] > 0 ? 
                (($baseStats['paiements_valides'] - $prevStats['prev_paiements']) / $prevStats['prev_paiements']) * 100 : 0,
            'evolution_attente' => $baseStats['paiements_en_attente'] > 0 ? 
                (($baseStats['paiements_en_attente'] - ($baseStats['paiements_valides'] * 0.1)) / ($baseStats['paiements_valides'] * 0.1)) * 100 : 0
        ];
    }
    
    /**
     * Top facultés par revenus
     */
    private function getTopFacultes($periode = 'mois', $limit = 10) {
        $whereClause = $this->getPeriodeWhereClause($periode);
        
        $sql = "SELECT f.sigle, f.nom,
                       COALESCE(SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END), 0) as revenus,
                       COUNT(DISTINCT e.id) as etudiants
                FROM facultes f
                LEFT JOIN etudiants e ON f.id = e.faculte_id
                LEFT JOIN paiements p ON e.id = p.etudiant_id AND p.created_at {$whereClause['condition']}
                WHERE f.est_valide = 1
                GROUP BY f.id
                ORDER BY revenus DESC
                LIMIT {$limit}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($whereClause['params']);
        return $stmt->fetchAll();
    }
    
    /**
     * Top types de frais populaires
     */
    private function getTopFrais($periode = 'mois', $limit = 10) {
        $whereClause = $this->getPeriodeWhereClause($periode);
        
        $sql = "SELECT tf.nom,
                       COUNT(p.id) as paiements,
                       COALESCE(SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END), 0) as montant_total
                FROM types_frais tf
                LEFT JOIN frais_promotion fp ON tf.id = fp.type_frais_id
                LEFT JOIN paiements p ON fp.id = p.frais_promotion_id AND p.created_at {$whereClause['condition']}
                GROUP BY tf.id
                ORDER BY montant_total DESC
                LIMIT {$limit}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($whereClause['params']);
        return $stmt->fetchAll();
    }
    
    /**
     * Activité récente
     */
    private function getRecentActivity($limit = 20) {
        $activities = [];
        
        // Derniers paiements
        $sql = "SELECT 'paiement' as type,
                       CONCAT('Paiement de ', e.nom_complet, ' - ', p.montant, '$') as description,
                       p.created_at
                FROM paiements p
                LEFT JOIN etudiants e ON p.etudiant_id = e.id
                ORDER BY p.created_at DESC
                LIMIT " . ($limit / 2);
        $stmt = $this->db->query($sql);
        $paiements = $stmt->fetchAll();
        
        // Nouvelles inscriptions
        $sql = "SELECT 'inscription' as type,
                       CONCAT('Nouvel étudiant: ', e.nom_complet, ' - ', f.sigle) as description,
                       e.created_at
                FROM etudiants e
                LEFT JOIN facultes f ON e.faculte_id = f.id
                ORDER BY e.created_at DESC
                LIMIT " . ($limit / 2);
        $stmt = $this->db->query($sql);
        $inscriptions = $stmt->fetchAll();
        
        // Fusionner et trier par date
        $activities = array_merge($paiements, $inscriptions);
        usort($activities, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        
        return array_slice($activities, 0, $limit);
    }
    
    /**
     * Données pour les graphiques
     */
    private function getChartData($periode = 'mois') {
        $chartData = [
            'mois' => [],
            'revenus' => [],
            'facultes' => [],
            'revenus_facultes' => []
        ];
        
        // Graphique d'évolution des revenus (12 derniers mois)
        $sql = "SELECT DATE_FORMAT(p.created_at, '%Y-%m') as mois,
                       SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END) as revenus
                FROM paiements p
                WHERE p.created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                GROUP BY DATE_FORMAT(p.created_at, '%Y-%m')
                ORDER BY mois ASC";
        $stmt = $this->db->query($sql);
        $evolution = $stmt->fetchAll();
        
        foreach ($evolution as $row) {
            $chartData['mois'][] = date('M Y', strtotime($row['mois'] . '-01'));
            $chartData['revenus'][] = floatval($row['revenus']);
        }
        
        // Graphique des facultés (top 6)
        $topFacultes = $this->getTopFacultes('tous', 6);
        foreach ($topFacultes as $faculte) {
            $chartData['facultes'][] = $faculte['sigle'];
            $chartData['revenus_facultes'][] = floatval($faculte['revenus']);
        }
        
        return $chartData;
    }
    
    /**
     * Générer la clause WHERE selon la période
     */
    private function getPeriodeWhereClause($periode, $isPrevious = false) {
        $condition = "BETWEEN :date_debut AND :date_fin";
        $dateFormat = "Y-m-d H:i:s";
        
        switch ($periode) {
            case 'mois':
                if ($isPrevious) {
                    $dateDebut = date($dateFormat, strtotime('-2 months first day of this month'));
                    $dateFin = date($dateFormat, strtotime('-1 months last day of this month 23:59:59'));
                } else {
                    $dateDebut = date($dateFormat, strtotime('first day of this month'));
                    $dateFin = date($dateFormat, strtotime('last day of this month 23:59:59'));
                }
                break;
            case 'trimestre':
                if ($isPrevious) {
                    $dateDebut = date($dateFormat, strtotime('-6 months first day of this month'));
                    $dateFin = date($dateFormat, strtotime('-3 months last day of this month 23:59:59'));
                } else {
                    $dateDebut = date($dateFormat, strtotime('-3 months first day of this month'));
                    $dateFin = date($dateFormat, strtotime('last day of this month 23:59:59'));
                }
                break;
            case 'annee':
                if ($isPrevious) {
                    $dateDebut = date($dateFormat, strtotime('-2 years january 1st'));
                    $dateFin = date($dateFormat, strtotime('-1 years december 31st 23:59:59'));
                } else {
                    $dateDebut = date($dateFormat, strtotime('january 1st this year'));
                    $dateFin = date($dateFormat, strtotime('december 31st this year 23:59:59'));
                }
                break;
            default: // tous
                $dateDebut = '1970-01-01 00:00:00';
                $dateFin = date($dateFormat);
                break;
        }
        
        return [
            'condition' => $condition,
            'params' => [
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin
            ]
        ];
    }
    
    /**
     * Bloquer un étudiant
     */
    public function bloquerEtudiant($id) {
        if ($this->etudiantModel->update($id, ['est_bloque' => 1])) {
            $this->setFlash('success', 'Étudiant bloqué avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors du blocage.');
        }
        
        $this->redirect('index.php?controller=admin&action=voirEtudiant&id=' . $id);
    }
    
    /**
     * Débloquer un étudiant
     */
    public function debloquerEtudiant($id) {
        if ($this->etudiantModel->update($id, ['est_bloque' => 0])) {
            $this->setFlash('success', 'Étudiant débloqué avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors du déblocage.');
        }
        
        $this->redirect('index.php?controller=admin&action=voirEtudiant&id=' . $id);
    }
    
    /**
     * Modifier un étudiant
     */
    public function modifierEtudiant($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=admin&action=voirEtudiant&id=' . $id);
        }
        
        $data = [
            'nom_complet' => $this->sanitize($_POST['nom_complet'] ?? ''),
            'email' => $this->sanitize($_POST['email'] ?? ''),
            'telephone' => $this->sanitize($_POST['telephone'] ?? ''),
            'date_naissance' => $_POST['date_naissance'] ?? null,
            'adresse' => $this->sanitize($_POST['adresse'] ?? '')
        ];
        
        if (empty($data['nom_complet']) || empty($data['email'])) {
            $this->setFlash('danger', 'Le nom et l\'email sont obligatoires.');
            $this->redirect('index.php?controller=admin&action=voirEtudiant&id=' . $id);
        }
        
        if ($this->etudiantModel->update($id, $data)) {
            $this->setFlash('success', 'Étudiant modifié avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la modification.');
        }
        
        $this->redirect('index.php?controller=admin&action=voirEtudiant&id=' . $id);
    }
    
    /**
     * Profil admin
     */
    public function profil() {
        $sql = "SELECT * FROM administrateurs WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $_SESSION['user_id']]);
        $admin = $stmt->fetch();
        
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom' => $this->sanitize($_POST['nom'] ?? ''),
                'email' => $this->sanitize($_POST['email'] ?? '')
            ];
            
            if (!empty($_POST['mot_de_passe'])) {
                if ($_POST['mot_de_passe'] !== $_POST['confirm_password']) {
                    $error = "Les mots de passe ne correspondent pas.";
                } else {
                    $data['mot_de_passe'] = password_hash($_POST['mot_de_passe'], PASSWORD_BCRYPT, ['cost' => HASH_COST]);
                }
            }
            
            if (!$error) {
                $setParts = [];
                foreach (array_keys($data) as $key) {
                    $setParts[] = "{$key} = :{$key}";
                }
                
                $sql = "UPDATE administrateurs SET " . implode(', ', $setParts) . " WHERE id = :id";
                $data['id'] = $_SESSION['user_id'];
                
                $stmt = $this->db->prepare($sql);
                if ($stmt->execute($data)) {
                    $_SESSION['user_name'] = $data['nom'];
                    $this->setFlash('success', 'Profil mis à jour avec succès.');
                    $this->redirect('index.php?controller=admin&action=profil');
                } else {
                    $error = "Erreur lors de la mise à jour.";
                }
            }
        }
        
        $this->view('admin/profil', [
            'pageTitle' => 'Mon Profil',
            'showNavbar' => true,
            'admin' => $admin,
            'error' => $error,
            'controller' => 'admin',
            'action' => 'profil'
        ]);
    }
}
