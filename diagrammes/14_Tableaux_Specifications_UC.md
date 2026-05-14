# Tableaux de Spécifications des Cas d'Usage - Système UPay

## UC001: S'authentifier

| **Élément** | **Description** |
|-------------|-----------------|
| **ID** | UC001 |
| **Titre** | S'authentifier |
| **Acteur Principal** | Utilisateur (Étudiant, Facultad, Comptabilité, Admin) |
| **Acteurs Secondaires** | Système de gestion des sessions |
| **Préconditions** | 1. Utilisateur possède un compte valide<br>2. Page de connexion accessible<br>3. Type d'utilisateur sélectionné |
| **Postconditions** | 1. Session utilisateur créée avec succès<br>2. Dernière connexion mise à jour<br>3. Redirection vers dashboard approprié<br>4. Log d'authentification enregistré |
| **Scénario Principal** | 1. L'utilisateur accède à la page de connexion<br>2. Le système affiche le formulaire de connexion<br>3. L'utilisateur sélectionne son type (Étudiant/Faculté/Comptabilité/Admin)<br>4. L'utilisateur saisit ses identifiants (matricule/email/username + mot de passe)<br>5. Le système vérifie les identifiants<br>6. En cas de succès, le système crée la session et redirige<br>7. En cas d'échec, le système affiche un message d'erreur |
| **Scénarios Alternatifs** | **A1: Session existante**<br>1. Si l'utilisateur est déjà connecté, redirection directe vers le dashboard<br><br>**A2: Compte bloqué/désactivé**<br>1. Le système détecte un compte bloqué ou désactivé<br>2. Message d'erreur approprié affiché<br>3. Connexion refusée<br><br>**A3: Tentatives échouées multiples**<br>1. Après 5 tentatives échouées<br>2. Compte temporairement bloqué<br>3. Notification de sécurité envoyée |
| **Exceptions** | **E1: Base de données inaccessible**<br>1. Erreur de connexion à la base<br>2. Message "Service temporairement indisponible"<br><br>**E2: Format d'identifiant invalide**<br>1. Validation échoue<br>2. Message de format requis affiché |
| **Fréquence d'utilisation** | Très élevée (à chaque connexion) |
| **Contraintes** | - Sécurité: Chiffrement bcrypt pour mots de passe<br>- Performance: Temps de réponse < 2 secondes<br>- Session: Régénération ID pour sécurité |

---

## UC015: Valider paiements étudiants (Faculté)

| **Élément** | **Description** |
|-------------|-----------------|
| **ID** | UC015 |
| **Titre** | Valider paiements étudiants |
| **Acteur Principal** | Facultad |
| **Acteurs Secondaires** | Étudiant, Système de notifications |
| **Préconditions** | 1. Facultad authentifiée et validée<br>2. Paiement en attente de validation facultad<br>3. Bordereau de paiement présent et accessible<br>4. Droits de validation pour la facultad |
| **Postconditions** | 1. Paiement validé ou rejeté par la facultad<br>2. Statut mis à jour dans la base<br>3. Notifications envoyées (étudiant, comptabilité)<br>4. Log de l'action enregistré |
| **Scénario Principal** | 1. La facultad accède à la liste des paiements en attente<br>2. Le système affiche les paiements à valider<br>3. La facultad sélectionne un paiement<br>4. Le système affiche les détails complets<br>5. La facultad examine le bordereau<br>6. La facultad valide ou rejette avec commentaires<br>7. Le système met à jour le statut<br>8. Les notifications sont envoyées automatiquement |
| **Scénarios Alternatifs** | **A1: Bordereau illisible**<br>1. La facultad détecte un bordereau de mauvaise qualité<br>2. Rejet du paiement avec motif "document illisible"<br>3. Étudiant notifié pour resoumission<br><br>**A2: Montant incorrect**<br>1. La faculté détecte une discordance de montant<br>2. Rejet avec motif spécifique<br>3. Notification avec détails de l'erreur<br><br>**A3: Paiement en double**<br>1. Détection d'un paiement similaire récent<br>2. Vérification des transactions<br>3. Décision: validation ou rejet avec investigation |
| **Exceptions** | **E1: Paiement déjà traité**<br>1. Détection d'un paiement déjà validé/rejeté<br>2. Message "Paiement déjà traité"<br>3. Retour à la liste<br><br>**E2: Perte de session**<br>1. Session expirée pendant le processus<br>2. Redirection vers page de connexion<br>3. Perte des données saisies |
| **Fréquence d'utilisation** | Élevée (quotidien) |
| **Contraintes** | - Délai: Validation dans les 24h<br>- Traçabilité: Tous les détails conservés<br>- Sécurité: Droits d'accès stricts |

---

## UC021: Valider paiements par comptabilité

| **Élément** | **Description** |
|-------------|-----------------|
| **ID** | UC021 |
| **Titre** | Valider paiements par comptabilité |
| **Acteur Principal** | Comptabilité |
| **Acteurs Secondaires** | Étudiant, Facultad, Système de génération de reçus |
| **Préconditions** | 1. Comptabilité authentifiée et validée<br>2. Paiement déjà validé par la facultad<br>3. Bordereau disponible et vérifié<br>4. Droits de validation comptable |
| **Postconditions** | 1. Paiement définitivement validé ou rejeté<br>2. Reçu généré (si validation)<br>3. Paiement archivé<br>4. Notifications envoyées<br>5. Statistiques mises à jour |
| **Scénario Principal** | 1. La comptabilité accède aux paiements validés par facultad<br>2. Le système affiche la liste filtrée<br>3. La comptabilité sélectionne un paiement<br>4. Vérification complète du bordereau<br>5. Analyse de fraude automatique<br>6. Validation finale avec génération de reçu<br>7. Archivage automatique<br>8. Notifications de confirmation |
| **Scénarios Alternatifs** | **A1: Fraude détectée**<br>1. L'analyse automatique détecte des anomalies<br>2. Paiement rejeté pour fraude<br>3. Investigation déclenchée<br>4. Notification administrateur<br><br>**A2: Validation partielle**<br>1. Erreur mineure détectée<br>2. Paiement validé avec réserve<br>3. Commentaires ajoutés<br>4. Suivi requis<br><br>**A3: Documents complémentaires**<br>1. Informations insuffisantes<br>2. Demande de documents supplémentaires<br>3. Paiement en attente de compléments |
| **Exceptions** | **E1: Erreur de génération de reçu**<br>1. Problème technique lors de la génération<br>2. Paiement validé mais reçu en attente<br>3. Génération manuelle requise<br><br>**E2: Conflit de validation**<br>1. Détection d'incohérence avec validation facultad<br>2. Escalade vers administrateur<br>3. Investigation approfondie |
| **Fréquence d'utilisation** | Élevée (plusieurs fois par jour) |
| **Contraintes** | - Délai: Validation dans les 48h max<br>- Intégrité: Hash SHA256 des documents<br>- Audit: Traçabilité complète requise |

---

## UC031: Valider comptes facultés

| **Élément** | **Description** |
|-------------|-----------------|
| **ID** | UC031 |
| **Titre** | Valider comptes facultés |
| **Acteur Principal** | Administrateur |
| **Acteurs Secondaires** | Facultad, Système de notifications |
| **Préconditions** | 1. Administrateur authentifié<br>2. Demande de cuenta facultad en attente<br>3. Documents de la facultad vérifiés<br>4. Droits d'administration complets |
| **Postconditions** | 1. Cuenta facultad validée ou rejetée<br>2. Statut mis à jour<br>3. Notifications envoyées à la facultad<br>4. Log d'administration enregistré |
| **Scénario Principal** | 1. L'administrateur accède à la liste des demandes en attente<br>2. Le système affiche les demandes de facultades<br>3. L'admin sélectionne une demande<br>4. Vérification des informations (email unique, sigle unique)<br>5. Validation ou rejet avec motif<br>6. Mise à jour du statut<br>7. Notification automatique à la facultad |
| **Scénarios Alternatifs** | **A1: Informations incomplètes**<br>1. Détection d'informations manquantes<br>2. Demande de compléments<br>3. Remise en attente<br><br>**A2: Conflit d'unicité**<br>1. Email ou sigle déjà utilisé<br>2. Vérification des doublons<br>3. Rejet avec motif spécifique<br><br>**A3: Validation conditionnelle**<br>1. Acceptation avec conditions<br>2. Mise à jour d'informations requises<br>3. Compte actif sous conditions |
| **Exceptions** | **E1: Erreur de mise à jour**<br>1. Problème lors de la validation<br>2. Tentative de retry<br>3. Escalade technique si nécessaire<br><br>**E2: Perte de session admin**<br>1. Session expirée<br>2. Retour à l'authentification<br>3. Perte du contexte |
| **Fréquence d'utilisation** | Moyenne (selon les inscriptions) |
| **Contraintes** | - Sécurité: Vérification identité facultad<br>- Documentation: Preuves requises<br>- Délai: Réponse sous 5 jours ouvrés |

---

## UC009: Changer année académique/promotion/filière

| **Élément** | **Description** |
|-------------|-----------------|
| **ID** | UC009 |
| **Titre** | Changer année académique/promotion/filière |
| **Acteur Principal** | Étudiant |
| **Acteurs Secondaires** | Système de gestion académique, Système de notifications |
| **Préconditions** | 1. Étudiant authentifié et actif<br>2. Tous les frais payés pour l'année actuelle<br>3. Nouvelle filière/promotion/année disponible<br>4. Vérification de compatibilité |
| **Postconditions** | 1. Informations étudiant mises à jour<br>2. Historique de changement créé<br>3. Nouvelle inscription enregistrée<br>4. Ancienne inscription fermée<br>5. Notifications envoyées |
| **Scénario Principal** | 1. L'étudiant accède à la gestion de son profil<br>2. Le système vérifie que tous les frais sont payés<br>3. L'étudiant sélectionne nouvelle année/promotion/filière<br>4. Le système vérifie la compatibilité<br>5. Confirmation du changement<br>6. Transaction atomique: création historique + mise à jour<br>7. Notifications automatiques |
| **Scénarios Alternatifs** | **A1: Frais impayés**<br>1. Détection de frais non payés<br>2. Message d'erreur explicite<br>3. Redirection vers page de paiement<br><br>**A2: Incompatibilité filière/promotion**<br>1. La filière sélectionnée n'appartient pas à la facultad<br>2. Vérification des prérequis<br>3. Rejet avec explication<br><br>**A3: Année non disponible**<br>1. Année académique non ouverte<br>2. Redirection vers années disponibles<br>3. Information sur les prochaines ouvertures |
| **Exceptions** | **E1: Erreur de transaction**<br>1. Problème lors de la mise à jour<br>2. Rollback automatique<br>3. Message d'erreur et retry<br><br>**E2: Conflit de données**<br>1. Détection d'incohérence<br>2. Suspension du processus<br>3. Intervention manuelle requise |
| **Fréquence d'utilisation** | Faible à moyenne (annuelle) |
| **Contraintes** | - Académique: Respect des prérequis<br>- Financière: Tous frais réglés obligatoires<br>- Traçabilité: Historique complet requis |

---

## UC026: Générer rapports par période

| **Élément** | **Description** |
|-------------|-----------------|
| **ID** | UC026 |
| **Titre** | Générer rapports par période |
| **Acteur Principal** | Comptabilité, Facultad |
| **Acteurs Secondaires** | Système de génération de rapports |
| **Préconditions** | 1. Utilisateur authentifié (Comptabilité ou Facultad)<br>2. Période définie (date début, date fin)<br>3. Droits de consultation appropriés<br>4. Données disponibles pour la période |
| **Postconditions** | 1. Rapport généré dans le format demandé<br>2. Fichier de rapport créé et accessible<br>3. Statistiques calculées et incluses<br>4. Log de génération enregistré |
| **Scénario Principal** | 1. L'utilisateur accède à la section rapports<br>2. Sélection du type de rapport par période<br>3. Définition de la période (dates)<br>4. Application de filtres optionnels (facultad, type frais)<br>5. Génération du rapport<br>6. Téléchargement du fichier généré<br>7. Confirmation d'envoi par email (optionnel) |
| **Scénarios Alternatifs** | **A1: Période sans données**<br>1. Aucune donnée pour la période<br>2. Rapport vide généré<br>3. Message informatif<br><br>**A2: Période trop large**<br>1. Plus de 1000 résultats potentiels<br>2. Pagination automatique<br>3. Suggestion de périodes plus courtes<br><br>**A3: Erreur de génération**<br>1. Problème technique<br>2. Retry automatique<br>3. Escalade si persistance |
| **Exceptions** | **E1: Format de date invalide**<br>1. Dates saisies incorrectes<br>2. Validation côté client et serveur<br>3. Correction suggérée<br><br>**E2: Limite de mémoire**<br>1. Rapport trop volumineux<br>2. Génération par chunks<br>3. Compression du fichier |
| **Fréquence d'utilisation** | Moyenne (hebdomadaire à mensuelle) |
| **Contraintes** | - Performance: Génération < 30 secondes<br>- Format: PDF, Excel, CSV supportés<br>- Taille: Limite 10MB par rapport |

---

## UC033: Bloquer/débloquer étudiants

| **Élément** | **Description** |
|-------------|-----------------|
| **ID** | UC033 |
| **Titre** | Bloquer/débloquer étudiants |
| **Acteur Principal** | Administrateur |
| **Acteurs Secondaires** | Étudiant, Système de notifications |
| **Préconditions** | 1. Administrateur authentifié avec droits appropriés<br>2. Étudiant existant dans le système<br>3. Justification de blocage fournie<br>4. Étudiant non déjà dans l'état souhaité |
| **Postconditions** | 1. Statut de l'étudiant mis à jour (bloqué/débloqué)<br>2. Accès au système restreint/restauré<br>3. Notifications envoyées à l'étudiant<br>4. Log d'action administrative enregistré |
| **Scénario Principal** | 1. L'administrateur accède à la gestion des étudiants<br>2. Recherche et sélection de l'étudiant<br>3. Affichage des informations actuelles<br>4. Saisie de la justification (pour blocage)<br>5. Confirmation de l'action<br>6. Mise à jour du statut<br>7. Notification automatique à l'étudiant<br>8. Log de l'action |
| **Scénarios Alternatifs** | **A1: Blocage préventif**<br>1. Activité suspecte détectée<br>2. Blocage immédiat pour investigation<br>3. Notification à l'étudiant<br>4. Débloque après clarification<br><br>**A2: Débloque conditionnel**<br>1. Résolution du problème initial<br>2. Conditions de débloque définies<br>3. Débloque après vérification<br><br>**A3: Blocage en masse**<br>1. Plusieurs étudiants concernés<br>2. Traitement par lot<br>3. Rapport de blocage généré |
| **Exceptions** | **E1: Étudiant avec paiements en cours**<br>1. Paiements en attente détectés<br>2. Confirmation avant blocage<br>3. Traitement spécial des paiements<br><br>**E2: Conflit de permissions**<br>1. Droits insuffisants<br>2. Escalade vers super-admin<br>3. Audit de sécurité déclenché |
| **Fréquence d'utilisation** | Faible (cas exceptionnels) |
| **Contraintes** | - Sécurité: Justification obligatoire<br>- Audit: Traçabilité complète<br>- Notification: Étudiant toujours informé |

---

## UC036: Gérer types de frais

| **Élément** | **Description** |
|-------------|-----------------|
| **ID** | UC036 |
| **Titre** | Gérer types de frais |
| **Acteur Principal** | Administrateur |
| **Acteurs Secondaires** | Système de gestion académique |
| **Préconditions** | 1. Administrateur authentifié<br>2. Droits de configuration système<br>3. Aucun frais existant utilisant le type à supprimer |
| **Postconditions** | 1. Type de frais créé/modifié/supprimé<br>2. Code unique maintenu<br>3. Historique des modifications enregistré<br>4. Impact sur frais existants documenté |
| **Scénario Principal** | 1. L'administrateur accède à la configuration des frais<br>2. Sélection de l'action (créer/modifier/supprimer)<br>3. Saisie des informations (nom, code, description)<br>4. Validation des données<br>5. Sauvegarde avec vérification d'unicité<br>6. Confirmation de l'opération |
| **Scénarios Alternatifs** | **A1: Code déjà utilisé**<br>1. Détection de doublon<br>2. Suggestion de codes alternatifs<br>3. Choix d'un nouveau code<br><br>**A2: Type en utilisation**<br>1. Tentative de suppression d'un type utilisé<br>2. Vérification des frais associés<br>3. Rejet de la suppression<br>4. Suggestion de désactivation<br><br>**A3: Modification avec impact**<br>1. Changement du nom/code<br>2. Impact sur frais existants<br>3. Confirmation de l'impact<br>4. Migration des données |
| **Exceptions** | **E1: Erreur de validation**<br>1. Données saisies invalides<br>2. Messages d'erreur spécifiques<br>3. Correction guidée<br><br>**E2: Conflit de concurrence**<br>1. Modification simultanée détectée<br>2. Verrouillage optimiste<br>3. Résolution du conflit |
| **Fréquence d'utilisation** | Faible (configuration initiale et occasionnelle) |
| **Contraintes** | - Unicité: Code doit être unique<br>- Intégrité: Pas de suppression si en usage<br>- Traçabilité: Historique des modifications |

---

## Résumé des Fréquences d'Utilisation

| **Fréquence** | **Cas d'Usage** |
|---------------|-----------------|
| **Très Élevée** | UC001 (Authentification) |
| **Élevée** | UC015 (Validation Facultad), UC021 (Validation Comptabilité) |
| **Moyenne** | UC031 (Validation Cuentas), UC026 (Rapports) |
| **Faible** | UC009 (Changement Academic), UC033 (Blocage Étudiants), UC036 (Gestion Frais) |

## Contraintes Transversales

1. **Sécurité**: Tous les cas d'usage respectent les principes d'authentification et d'autorisation
2. **Performance**: Temps de réponse garantis selon la complexité
3. **Audit**: Traçabilité complète de toutes les actions critiques
4. **Notifications**: Communication proactive avec les utilisateurs concernés
5. **Validation**: Contrôles de données côté client et serveur