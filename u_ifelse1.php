<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Daten aus dem Formular auslesen
        $liter = floatval($_POST["liter"]);
        $sorte = strtoupper($_POST["sorte"]); // Sicherstellen, dass es Großbuchstaben sind

        // Spritpreise pro Liter laut neuer Aufgabe definieren
        $preise = [
            "N" => 1.35, // Normal
            "S" => 1.40, // Super
            "D" => 1.10  // Diesel
        ];

        // Richtigen Literpreis ermitteln
        $literpreis = $preise[$sorte];
        
        // Endpreis berechnen (ohne Rabatt)
        $endpreis = $liter * $literpreis;

        // Schöne Namen für die Anzeige vergeben
        $sortenNamen = [
            "N" => "Normal",
            "S" => "Super",
            "D" => "Diesel"
        ];
        ?>

        <table class="result-table">
            <tr>
                <td>Kraftstoffart:</td>
                <td><?php echo $sortenNamen[$sorte]; ?></td>
            </tr>
            <tr>
                <td>Menge:</td>
                <td><?php echo number_format($liter, 2, ',', '.'); ?> Liter</td>
            </tr>
            <tr>
                <td>Preis pro Liter:</td>
                <td><?php echo number_format($literpreis, 2, ',', '.'); ?> €</td>
            </tr>

            <tr class="total">
                <td>Gesamtbetrag:</td>
                <td><?php echo number_format($endpreis, 2, ',', '.'); ?> €</td>
            </tr>
        </table>

    <?php
    } else {
        echo "<p>Keine Daten empfangen. Bitte nutzen Sie das Formular.</p>";
    }
    ?>
