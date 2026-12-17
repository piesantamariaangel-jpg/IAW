<?php
require_once __DIR__ . '/dades.php'; // Exporto el contingut de dades.php a l'arxiu reserva.php

// Creo dos constants per establir els percentatges de descompte per estudiants i grups
const DESCOMPTE_ESTUDIANT = 20;
const DESCOMPTE_GRUP = 10;

$errors = [];

// Recullo les dades del formulari amb el metode post i les emmagatzemo en variables
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = $_POST["nom"] ?? "";
    $activitat = $_POST["activitat"] ?? "";
    $participants = $_POST["participants"] ?? "";
    $estudiant = $_POST["estudiant"] ?? "";
    $condicions = $_POST["condicions"] ?? "";

    // Valido les dades del formulari, si els camps son correctes o si hi han errors amb condicional if
    if (empty(trim($nom))) {
        $errors[] = "El nom no pot estar buit!";
    }

    if (!array_key_exists($activitat, $activitats)) {
        $errors[] = "El codi de l'activitat no existeix!";
    }

    $participantsValids = filter_var($participants, FILTER_VALIDATE_INT);

    if ($participantsValids === false || $participantsValids < 1 || $participantsValids > 5) {
        $errors[] = "El nombre de participants ha de ser un enter de l'1 al 5!";
    }

    if (!in_array($estudiant, ["Sí", "No"], true)) {
        $errors[] = "Has de seleccionar si ets estudiant del centre!";
    }

    if ($condicions != "Accepto") {
        $errors[] = "Has d'acceptar les condicions!";
    }

    // Si no hi han error, mostro el següent missatge
} else {
    $errors[] = "No s'han rebut dades del formulari.";
}

// Comprovem si hi ha algun error al formulari
if (count($errors) > 0) {

    // Mostrem un missatge indicant que s'han trobat errors
    echo "<h1>S'han trobat errors!</h1>";

    // Creem una llista HTML per mostrar els errors
    echo "<ul>";

    // Recorrem tots els errors que hi ha dins de l'array $errors
    foreach ($errors as $error) {

        // Mostrem cada error en un element de llista (<li>)
        // htmlspecialchars() evita que s'interpreti codi HTML introduït per l'usuari
        echo "<li style='color:red'>" . htmlspecialchars($error) . "</li>";
    }

    // Tanquem la llista HTML
    echo "</ul>";

    // Mostrem un enllaç per tornar al formulari
    echo '<a href="activitats.php">Tornar al formulari</a>';

} else {

    // Si no hi ha errors, comprovem si l'activitat està completa
    if ($activitats[$activitat]["places"] == 0) {

        // Mostrem un missatge indicant que no queden places
        echo "<h1>Aquesta activitat està completa!</h1>";

        // Enllaç per tornar al formulari
        echo '<a href="activitats.php">Tornar al formulari</a>';

    // Comprovem si el nombre de participants supera les places disponibles
    } elseif ($participantsValids > $activitats[$activitat]["places"]) {

        // Mostrem un missatge indicant que no hi ha prou places
        echo "<h1>No hi ha prou places per a aquesta reserva!</h1>";

        // Enllaç per tornar al formulari
        echo '<a href="activitats.php">Tornar al formulari</a>';

    } else {

        // Calculem el preu inicial multiplicant el preu de l'activitat
        // pel nombre de participants
        $preuInicial = $activitats[$activitat]["preu"] * $participantsValids;

        // Comprovem si el participant és estudiant
        if ($estudiant == "Sí") {

            // Apliquem el descompte per a estudiants
            $descompte = DESCOMPTE_ESTUDIANT;

        // Si no és estudiant, comprovem si és una reserva de 4 o 5 persones
        } elseif ($participantsValids >= 4 && $participantsValids <= 5) {

            // Apliquem el descompte per a grups
            $descompte = DESCOMPTE_GRUP;

        } else {

            // Si no compleix cap condició, no hi ha descompte
            $descompte = 0;

        }

        // Calculem l'import del descompte sobre el preu inicial
        $importDescompte = $preuInicial * $descompte / 100;

        // Restem el descompte al preu inicial per obtenir el preu final
        $preuFinal = $preuInicial - $importDescompte;

?>

<!-- Creo una taula HTML per mostrar un resum de l'activitat seleccionada -->
<!DOCTYPE html>
<html lang="ca"> <!-- Selecciono l'idioma català -->
<head>
    <meta charset="UTF-8"> <!-- Faig servir la codificació UTF-8 -->
    <title>Resum de la reserva</title> <!-- Assigno un titol a la pàgina -->
   <link rel="stylesheet" href="ESTIL/estil.css"> <!-- Enllaço amb l'estil css -->
</head>
<body>
    <main>
        <h1>Resum de la seva reserva</h1>
        <h2>Reserva possible</h2>
        <p>La reserva s'ha realitzat correctament!</p>
            <table border="1" cellpadding="8">
                <tr>
                    <th>Concepte</th>
                    <th>Resultat</th>
                </tr>
                <tr>
                    <td>Nom de la persona responsable</td> <!-- Mostro el nom de la persona responsable -->
                    <td><?= htmlspecialchars($nom) ?></td>
                </tr>
                <tr>
                    <td>Nom de l'activitat</td> <!-- Mostro el nom de l'activitat -->
                    <td><?= htmlspecialchars($activitats[$activitat]["nom"]) ?></td>
                </tr>
                <tr>
                    <td>Nombre de participants</td> <!-- Mostro el nombre de participants -->
                    <td><?= $participantsValids ?></td>
                </tr>
                <tr>
                    <td>Preu per persona</td> <!-- Mostro el preu personal -->
                    <td><?= number_format($activitats[$activitat]["preu"], 2, ',', '.') ?> €</td>
                </tr>
                <tr>
                    <td>Import inicial</td> <!-- Mostro l'import --> 
                    <td><?= number_format($preuInicial, 2, ',', '.') ?> €</td>
                </tr>
                <tr>
                    <td>Percentatge de descompte</td> <!-- Mostro el descompte -->
                    <td><?= $descompte ?> %</td>
                </tr>
                <tr>
                    <td>Import del descompte</td> <!-- Mostro el import del descompte -->
                    <td><?= number_format($importDescompte, 2, ',', '.') ?> €</td>
                </tr>
                <tr>
                    <th>Total final</th> <!-- Mostro el total final -->
                    <th><?= number_format($preuFinal, 2, ',', '.') ?> €</th>
                </tr>
            </table>
            <br>
            <a href="activitats.php">Retorna a la pàgina d'activitats</a> <!-- Creo un enllaç per tornar a la pàgina principal -->
        </main>
    </body>
</html>

<?php
    }
}
?>