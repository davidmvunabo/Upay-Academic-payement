<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #4B68FF; padding-bottom: 10px; }
        .section-title { background: #f8f9fa; padding: 8px; font-weight: bold; color: #4B68FF; margin-top: 20px; border-left: 4px solid #4B68FF; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .summary-box { margin-top: 15px; padding: 10px; border: 1px solid #eee; background-color: #fafafa; font-style: italic; }
        .text-success { color: #28a745; }
        .text-danger { color: #dc3545; }
    </style>
</head>
<body>
    <div class="header">
        <h2>RAPPORT FINANCIER DÉTAILLÉ</h2>
        <p>Généré le : <?= $dateRapport ?></p>
    </div>

    <div class="section-title">I. SYNTHÈSE DES FLUX FINANCIERS</div>
    <p>Le présent rapport expose la situation comptable des frais académiques. À ce jour, le système enregistre un total de <strong><?= $stats['paiements']['total'] ?></strong> transactions.</p>
    
    <table>
        <tr>
            <th>Indicateur</th>
            <th>Valeur</th>
            <th>Analyse</th>
        </tr>
        <tr>
            <td>Montant Total Validé</td>
            <td><strong><?= number_format($stats['paiements']['montant_total'] ?? 0, 2, ',', ' ') ?> $</strong></td>
            <td>Liquidités réelles encaissées.</td>
        </tr>
        <tr>
            <td>Taux de Validation</td>
            <td><?= $tauxValidation['taux_validation'] ?>%</td>
            <td class="<?= $tauxValidation['taux_validation'] > 80 ? 'text-success' : 'text-danger' ?>">
                <?= $tauxValidation['taux_validation'] > 80 ? 'Performance satisfaisante.' : 'Attention : volume élevé de litiges.' ?>
            </td>
        </tr>
    </table>

    <div class="summary-box">
        <strong>Commentaire :</strong> La période actuelle affiche une activité <?= $statsJour['nb_paiements'] > 0 ? 'soutenue' : 'calme' ?> avec <?= $statsJour['nb_paiements'] ?> paiements traités aujourd'hui pour un montant de <?= number_format($statsJour['montant_total'], 2) ?> $.
    </div>

    <div class="section-title">II. RÉPARTITION PAR ENTITÉ (FACULTÉS)</div>
    <p>Ce tableau détaille la performance de recouvrement par département académique :</p>
    <table>
        <thead>
            <tr>
                <th>Faculté</th>
                <th>Validés</th>
                <th>En Attente</th>
                <th>Rejetés</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($statsFacultes as $fac): ?>
            <tr>
                <td><?= $fac['nom'] ?> (<?= $fac['sigle'] ?>)</td>
                <td><?= $fac['valide'] ?></td>
                <td><?= $fac['en_attente'] ?></td>
                <td><?= $fac['rejete'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="section-title">III. ANALYSE PAR NATURE DE FRAIS</div>
    <table>
        <thead>
            <tr>
                <th>Type de Frais</th>
                <th>Volume</th>
                <th>Montant Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($statsTypesFrais as $type): ?>
            <tr>
                <td><?= $type['type_frais_nom'] ?></td>
                <td><?= $type['total_paiements'] ?></td>
                <td><?= number_format($type['montant_total'], 2) ?> $</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="margin-top: 50px; text-align: right;">
        <p>Le Responsable de la Comptabilité</p>
        <div style="margin-top: 40px;">_______________________</div>
    </div>
</body>
</html>