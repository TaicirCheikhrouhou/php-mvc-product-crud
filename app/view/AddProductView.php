<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<title> Ajouter Produit </title>
</head>
<body>
<?php require "inc/nav.php"; ?>

<div class='container mt-2'>
<h3>Ajouter Produit</h3>

<form action="insert.php" method="POST">
	<p>	Nom Produit: <input type ="text" name= "nom"></p>
	<p> Prix unitaire:<input type ="text" name= "prix"> </p>
	<p> Quantité:<input type ="text" name= "stock"> </p>
	<input type="submit" name ="addProduct" value="Ajouter">
</form>

</div>
</body>
</html>
