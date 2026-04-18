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
          <a class="nav-link active" href="supprimer.php" style="font-weight: bold;">Suppression</a>
        </li>  
        <li class="nav-item">
          <a class="nav-link" href="afficher.php">Produits</a>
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

  <form method="post">
  <div class="mb-3">

  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Indentifiant du produit</label>
    <input type="number" class="form-control" name="idproduit" required>
  </div>


  
  <button type="submit" name="valider" class="btn btn-warning">Supprimer le produit</button>
</form>

</div>

 <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">

<?php  foreach($Produits as $produit): ?>
     <div class="col"> 
        <div class="card shadow-sm">  
             <img src=" <?= $produit->image ?>">

          <h3><?= $produit->id ?></h3>
         
                       
  <div class="card-body">
  </div> 
 </div>                                                                    
 </div> 
<?php endforeach; ?>

</div>
</div>
</div>
   
</body>
</html>

<?php

if(isset($_POST["valider"]))
{
   if( isset($_POST["idproduit"]))
{
    if(!empty($_POST["idproduit"]) AND is_numeric($_POST["idproduit"]))
         
    {
    $idproduit = htmlspecialchars(strip_tags($_POST["idproduit"]));
    
try
    {
        supprimer($idproduit); 
    }
        catch(Exception $e)
    {
         $e->getMessage(); 
    }
    }
}
}
?>