<html>
<head><title>Kalkulationsschema</title></head>
<body>


<?php
//Werte setzen
$listeneinkaufspreis=149.00;
$prozent_liefererrabatt=0.07;
$prozent_liefererskonto=0.02;
$bezugskosten=7.00;
$prozent_handlungskosten=0.15;

//Berechnungen
$zieleinkaufspreis=$listeneinkaufspreis-$listeneinkaufspreis*$prozent_liefererrabatt;
$bareinkaufspreis=$zieleinkaufspreis-$zieleinkaufspreis*$prozent_liefererskonto;
$bezugspreis=$bareinkaufspreis+$bezugskosten;
$selbstkosten=$bezugspreis+$bezugspreis*$prozent_handlungskosten;

//Ausgabe der Ergebnisse im Browser
//Sie koennen die Funktion round() einsetzen, um zu runden!
echo "<b>Selbstkosten berechnen</b><br><br>";
echo "Listeneinkaufspreis: $listeneinkaufspreis EUR<br>";
echo "Zieleinkaufspreis: $zieleinkaufspreis EUR<br>";
echo "Bareinkaufspreis: $bareinkaufspreis EUR<br>";
echo "Bezugspreis: $bezugspreis EUR<br>";
echo "Selbstkosten: $selbstkosten EUR";
?>
</body>
</html>
