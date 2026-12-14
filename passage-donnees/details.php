<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>details</title>
</head>
<body>
<h1>Details du produit : <?=$_GET['libelle']?> </h1>
<h2>Prix : <?=$_GET['prix']?></h2>
<h2>Id : <?=$_GET['id']?></h2>
<img src="../images/<?=$_GET['id']?>.jpg" alt="">
</body>
</html>