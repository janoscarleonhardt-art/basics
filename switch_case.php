<html>
<body>
<?php
// strtoupper sorgt dafür, dass aus einem kleinen "s" ein großes "S" wird.
// Wenn "p" eingegeben wird, bleibt es "P" und springt direkt zu "default".
$sorte = strtoupper($_POST["sorte"]);
$liter = floatval($_POST["liter"]);

switch ($sorte) {
    case "N":
        $zahlung = $liter * 1.35;
        echo $liter . " L Normal kosten " . number_format($zahlung, 2, ',', '.') . " &euro;";
        break;
                  
    case "S":
        $zahlung = $liter * 1.40;
        echo $liter . " L Super kosten " . number_format($zahlung, 2, ',', '.') . " &euro;";
        break;
            
    case "D":
        // Fehler behoben: $zahlung hier richtig mit einem 'l' geschrieben
        $zahlung = $liter * 1.10; 
        echo $liter . " L Diesel kosten " . number_format($zahlung, 2, ',', '.') . " &euro;";
        break;
        
    default:
        // Das wird angezeigt, wenn "P" oder "p" eingegeben wird
        echo "Als Sorte nur N, S oder D eingeben!";
        break;
}
?>
</body>
</html>
