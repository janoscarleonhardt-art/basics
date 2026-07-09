<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
body {
margin: 0;
font-family: Arial, sans-serif;
}

.page {
position: relative;
width: 210mm;
height: 297mm;
margin: auto;
}

.address {
position: absolute;
top: 50mm;
left: 25mm;
width: 85mm;h
height: 40mm;
display: flex;
align-items: center;
justify-content: flex start;
}

.foldmark {
position: absolute;
left: 0;
width: 10mm;
border-top: 1px solid #ccc;
}

.fold1 { top: 105mm; }
.fold2 { top: 210mm; }

</style>
</head>
<body>

<div class="page">

<div class="foldmark fold1"></div>
<div class="foldmark fold2"></div>

<div class="address">
<?php
echo $_POST["vor"] . " " . $_POST["nach"] . "<br>";
echo $_POST["str"] . "<br><br/>";
echo $_POST["pos"] . " " . $_POST["ort"];
?>
</div>
</div>
</body>
</html> 
