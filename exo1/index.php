<?php
// tableau associatif (slide 64)
// variables php (slide 60)
$etudiantsNote = array(
    'JOHN'   => 9, // entier 
    'BOB'    => 15.5, //réel
    'RAYANE' => 7, // entier
    'ROSIE'  => 13 // entier
);
// Declaration d'une fonction avec parametre et retour (slide 71)
function estAdmissible($note) {
    return $note >= 10; // operateur relationnel (slide 66)
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
    <!-- Melange HTML + PHP dans le meme fichier (slide 27) -->
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
        // Boucle foreach sur un tableau associatif (slide 69)
        foreach ($etudiantsNote as $nom => $note) {
            // Condition if / else (slide 67) 
            //appel de la fonction estAdmissible (slide 71)
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)";   // vert
            } else {
                $couleur = "rgb(251,173,173)";   // rouge
            }
            // echo + concatenation avec le point (slides 60-61)
            echo "<tr class=\"row\">";
            echo "<td class=\"etud\">" . $nom . "</td>";
            echo "<td class=\"note\" style=\"background-color: " . $couleur . ";\">" . $note . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
