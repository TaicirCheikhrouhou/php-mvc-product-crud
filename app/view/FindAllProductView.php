<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<title> Liste des Produits </title>
</head>
<body>
<?php require "inc/nav.php"; ?>

<div class='container mt-2'>
<h3>Liste des Produits</h3>
<table class= 'table table-striped'>
    <tr>
        <th>Identifiant</th>
        <th>Nom produit</th>
        <th>Prix</th>
        <th>Quantité</th>
        <th>Action</th>  
    </tr>
<?php foreach($produits as $p){ ?>
    <tr>
        <td> <?php echo $p->id?></td>
        <td> <?php echo $p->nom?></td>
        <td> <?php echo $p->prix?></td>
        <td> <?php echo $p->stock?></td>
        <td> 
			<a href="edit.php?id=<?php echo $p->id?>" class="btn btn-warning btn-sm">Modifier</a>	
			<a href="destroy.php?id=<?php echo $p->id?>" class="btn btn-danger btn-sm">Supprimer</a>
		</td>
    </tr>
<?php } ?>
</table>
</div>
<a href="add.php" class="btn btn-primary btn-sm">Ajouter</a>
</body>
</html>

<?php require "inc/footer.php"; ?>