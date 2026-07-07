<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<title> Modifier Produit </title>
</head>
<body>
<?php require "inc/nav.php"; ?>

<div class='container mt-2'>
<h3>Modifier Produit</h3>

<form action="update.php" method="POST">
	<p>	Nom Produit: <input type ="text" name= "nom" value="<?php echo $produit->nom ?>"></p>
	<p> Prix unitaire:<input type ="text" name= "prix" value="<?php echo $produit->prix ?>" > </p>
	<p> Quantité:<input type ="text" name= "stock" value="<?php echo $produit->stock ?>"> </p>
	<input type = "hidden" name = "id" value= "<?php echo $id ?>">
    <input type="submit" class="btn btn-primary btn-sm" name ="updateProduit" value="Modifier">
</form>

</div>
</body>
</html>
