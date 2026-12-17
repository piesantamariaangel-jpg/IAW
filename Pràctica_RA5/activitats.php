<!DOCTYPE html>

<?php
require_once __DIR__ . '/dades.php'; 
?>

<html lang="ca"> <!-- Selecciono l'idioma català -->
    <head>
        <meta charset="UTF-8"> <!-- Faig servir la codificació UTF-8 -->
        <title>Formulari d'Extraescolar</title> <!-- Li assigno un titol al portal web -->
        <link rel="stylesheet" href="ESTIL/estil.css"> <!-- Enllaço la pàgina amb l'estil css -->
    </head>
    <body>
        <main>
            <h1>Activitats</h1>
            <section>  
                <table border="1" cellpadding="8"> 
                    <tr> <!-- Creo una taula on mostro les activitats -->
                        <th>Activitat</th>
                        <th>Preu per persona</th>
                        <th>Places disponibles</th>
                        <th>Estat</th>
                    </tr>
                    

                    <?php foreach ($activitats as $activitat): ?> <!-- Creo un bucle foreach per recorrer tots els elements de l'array creat a dades.php -->
                    <tr>
                        <td><?= $activitat["nom"]  ?></td> 
                        <td><?= $activitat["preu"] ?></td>
                        <td><?= $activitat["places"] ?></td>
                        
                        
                        <td>
                            <!-- Utilitzo una estructura de condicionals per mostrar si l'activitat està disponible o completa -->
                            <?php 
                                if ($activitat["places"] > 0){
                                    echo "Disponible";
                                } else {
                                    echo "Completa";
                                }
                            ?>
                        </td>
                    <?php endforeach;  ?> <!-- Final del bucle foreach -->
                    </tr>
                </table> 
            <!-- Mostro el total d'activitats amb la funció count() -->
            <p>Total d'activitats: <?= count($activitats) ?></p>
            </section>
            <br><br>
            <section>
                <h2>Formulari de reserva</h2> <!-- Creo el formulari de reserva -->
                <form  action="reserva.php" method="POST"> <!-- Envio les dades al fitxer reserva.php -->
                    <!-- Creo un camp per introduir el nom de la persona responsable -->
                    <label for="nom">Nom de la persona responsable</label>
                    <input type="text" id="nom" name="nom" required>
                    <br><br>
                    
                    <!-- Creo un camp per triar l'activitat i utilitzo foreach per recorrer l'array d'activitats -->
                    <label for="activitat">Tria una activitat</label><br>
                    <select id="activitat" name="activitat" required>
                        <?php foreach ($activitats as $codi => $activitat): ?>
                            <option value="<?= $codi ?>">
                                <?= $codi  ?>
                        </option>
                        <?php endforeach; ?>
                    </select>


                    <!-- Creo un camp per introduir el nombre de participants -->
                    <br><br>
                    <label for="participants">Nombre de participants</label>
                    <input type="number" id="participants" name="participants" min="1" max="5">
                    <br><br>

                    <!-- Creo un camp per seleccionar si els participants són estudiants del centre -->
                    <label for="estudiant">Estudiants del centre?</label>
                    <select id="estudiant" name="estudiant" required>
                        <option value="Sí">Sí</option>
                        <option value="No">No</option>
                    </select>
                    <br><br>

                    <!-- Creo un camp per acceptar les condicions -->
                    <fieldset>
                        <legend>Acceptació de les condicions</legend>
                        <label><input type="radio" name="condicions" value="Accepto">Accepto</label>
                        <label><input type="radio" name="condicions" value="Denego">Denego</label>
                    </fieldset>
                    <br><br>
                    <button type="submit">Enviar</button> <!-- Creo el botó d'enviament del formulari -->
                </form>
            </section>
        </main>
    </body>
</html>
