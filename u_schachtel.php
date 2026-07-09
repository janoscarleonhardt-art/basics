<html>
<body>
<?php

// Hier definierst du deine Farbpalette
$farben = array("blue", "red", "yellow");
$anzahl_farben = count($farben);

for ($i = 1; $i <= 10; $i++) {
    for ($j = 1; $j <= 10; $j++) {
        $ergebnis = $i * $j;
        
        // Bestimmt den Index für das Farb-Array (0, 1 oder 2)
        // -1 wird genutzt, damit die Zahl 1 bei Index 0 (blau) startet
        $farb_index = ($ergebnis - 1) % $anzahl_farben;
        $aktuelle_farbe = $farben[$farb_index];
        
        // Ausgabe der Zahl mit der berechneten Farbe
        echo "<span style='color: " . $aktuelle_farbe . ";'>" . $ergebnis . "</span> ";
    }
    echo "<br />";
}

?>
</body>
</html>
