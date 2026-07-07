<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<title> Supprimer Produit </title>
<body>
<?php require "inc/nav.php"; ?>

<div class='container mt-2'>
<h3>Supprimer Produit</h3>

<p> Voulez vous vraiment supprimer un produit ? </p>
<p> id produit : <?php echo $id ?> </p>
<a href="index.php" class="btn btn-warning btn-sm">Annuler la suppression</a>	
<a href="delete.php?id=<?php echo $id ?>" class="btn btn-danger btn-sm">Valider la suppression</a>
</div>
</body>
</html>
