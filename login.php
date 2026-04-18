<?php
session_start();

include("config/commandes.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Lunoshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    

</head>
<body>

<br>
<br>
<br>
<br>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3"></div>
                <div class="col-md-6">
   <form method="post">
     <div class="mb-3">
       <label for="motdepasse" class="form-label">Email</label>
        <input type="email" class="form-control" name="email">
      
    </div>

  <div class="mb-3">
     <label for="exampleInputPassword1" class="form-label">Mot depasse</label>
     <input type="password" class="form-control" name="motdepasse" >
  </div>
  
  <input type="submit" class="btn btn-danger" name="envoyer" value="Se connecter">
</form>     


</div>
                    <div class="col-md-3">    </div>           
        </div>
    </div>
</body>
</html>

<?php

if(isset($_POST["envoyer"])){
    if(!empty($_POST["email"]) AND !empty($_POST["motdepasse"])){
        $email = htmlspecialchars(strip_tags($_POST["email"]));
        $motdepasse = htmlspecialchars(strip_tags($_POST["motdepasse"]));

        $admin = getAdmin($email, $motdepasse);

        if($admin){


             $_SESSION["Lunoline1997"] = $admin; 

             header("Location: admin/");


        }else{
        echo "Il y'a un Problème !";
    }
         
}
}
?>
