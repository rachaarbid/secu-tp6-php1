<?php
// Tableau associatif (slide 64)
// cle = nom du serveur, valeur = tableau avec cpu, ram, status ("1" = online, "0" = offline)
$serveurs = array(
    'api-01'   => array('cpu' => 45, 'ram' => 60, 'status' => "1"),
    'api-02'   => array('cpu' => 92, 'ram' => 78, 'status' => "1"),
    'db-prod'  => array('cpu' => 70, 'ram' => 95, 'status' => "1"),
    'web-01'   => array('cpu' => 30, 'ram' => 40, 'status' => "1"),
    'web-02'   => array('cpu' => 55, 'ram' => 65, 'status' => "0"),
    'cache-01' => array('cpu' => 88, 'ram' => 92, 'status' => "1")
);
// Fonction avec parametres et retour (slide 71)
// score = 100 - (cpu + ram) / 2  (operateurs arithmetiques, slide 66)
function calculerScore($cpu, $ram) {
    return 100 - ($cpu + $ram) / 2;
}
// Fonction : critique si cpu > 85 OU ram > 90 (operateurs logique et relationnels, slide 66)
function estCritique($cpu, $ram) {
    return ($cpu > 85 || $ram > 90);
}
// Variables pour le resume (slide 60)
$totalOnline   = 0;      // compteur de serveurs online
$sommeScores   = 0;      // pour calculer la moyenne
$meilleurScore = null;   // meilleur score
$meilleurNom   = "";     // nom du meilleur serveur
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>
    <!-- Melange HTML + PHP (slides 27) -->
    <table id="table1" border="1">
        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>État</th>
        </tr>
        <?php
        // Boucle foreach sur tableau associatif (slide 69)
        foreach ($serveurs as $nom => $infos) {
            // Acces aux cases d'un tableau associatif (slide 64)
            $cpu    = $infos['cpu'];
            $ram    = $infos['ram'];
            $status = $infos['status'];
            // Appel de fonctions (slide 71)
            $score    = calculerScore($cpu, $ram);
            $critique = estCritique($cpu, $ram);
            // Conditions if / else (slide 67)
            if ($status == "1") {
                $texteStatus = "online";
                $totalOnline++;              // incrementation (slide 66)
            } else {
                $texteStatus = "offline";
            }
            //Condition if / elseif / else (slide 67)
            if ($critique) {
                $etat = "CRITIQUE";
            } elseif ($score >= 50) {
                $etat = "OK";
            } else {
                $etat = "ATTENTION";
            }
            // Ordre de priorite : offline > critique > score >= 50 > sinon
            if ($status == "0") {
                $couleur = "rgb(200,200,200)";   // gris
            } elseif ($critique) {
                $couleur = "rgb(255,180,180)";   // rouge
            } elseif ($score >= 50) {
                $couleur = "rgb(180,255,180)";   // vert
            } else {
                $couleur = "rgb(255,220,150)";   // orange
            }
            // Cumul pour le resume
            $sommeScores += $score;
            if ($meilleurScore === null || $score > $meilleurScore) {
                $meilleurScore = $score;
                $meilleurNom   = $nom;
            }
            // Affichage de la ligne : echo + concatenation (slides 60-61), CSS inline
            echo "<tr class=\"row\" style=\"background-color: " . $couleur . ";\">";
            echo "    <td class=\"serveur\">" . $nom . "</td>";
            echo "    <td class=\"cpu\">" . $cpu . "</td>";
            echo "    <td class=\"ram\">" . $ram . "</td>";
            echo "    <td class=\"status\">" . $texteStatus . "</td>";
            echo "    <td class=\"score\">" . $score . "</td>";
            echo "    <td class=\"etat\">" . $etat . "</td>";
            echo "</tr>";
        }
        // count()fonction native sur tableau (slide 65)
        $moyenneScores = $sommeScores / count($serveurs);
        ?>
    </table>
    <h3>Résumé</h3>
    <!-- Les valeurs sont inserees avec echo (slides 60) -->
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $moyenneScores; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurNom . " (" . $meilleurScore . ")"; ?></span></p>
</body>
</html>
