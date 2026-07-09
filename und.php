<html>
<body>
<?php
// Definition der eingegebenen Daten aus dem Formular
$user = $_POST["bname"];
$password = $_POST["pw"];

// Prüfung: Entweder (Marten UND Hamburg) ODER (Schmitz UND Berlin)
if (($user == "Marten" && $password == "Hamburg") || ($user == "Schmitz" && $password == "Berlin")) {
    echo "Zugang gestattet";
} else {
    echo "Zugang verweigert";
}
?>
</body>
</html>
