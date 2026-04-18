<?php

session_start();

 if(!isset($_SESSION["Lunoline1997"]))
 {
     header("Location: ../login.php");
 }

 if(empty($_SESSION["Lunoline1997"]))
 {
     header("Location: ../login.php");
 }


require("../config/commandes.php");
$Produits=afficher();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
 crossorigin="anonymous">




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
 crossorigin="anonymous"></script>
    <title></title>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">lunoshop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link"  aria-current="page" href="../admin">Nouveau</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="supprimer.php" >Suppression</a>
        </li>  
        <li class="nav-item">
          <a class="nav-link active" href="afficher.php" style="font-weight: bold;">Produits</a>
        </li>  
</ul>  
<div style="display: flex; justify-content: flex-end;">
    <a href="deconnexion.php" class="btn btn-danger">Se déconnecter</a>
</div>
    </div>
  </div>
</nav>


<div class="album py-5 bg-body-tertiary">
        <div class="container"> 
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">

  <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Images</th>
      <th scope="col">Nom</th>
      <th scope="col">Prix</th>
      <th scope="col">Description</th>
      <th scope="col">Editer</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($Produits as $Produit): ?>

    <tr>
      <th scope="row"><?= $Produit->id ?></th>
      <td>
        <img src="<?= $Produit->image ?>" alt="<?= $Produit->nom ?>" width="50">
    </td>
      <td><?= $Produit->nom ?></td>
      <td style="font-weight: bold; color: green;"><?= $Produit->prix ?>Fcfa</td>
      <td><?= substr($Produit->description, 0, 100); ?>...</td>
      <td><a href="editer.php?id=<?= $Produit->id ?>" class="btn btn-primary">Editer</a></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

  
</div>
</div>
  
</body>
</html>

