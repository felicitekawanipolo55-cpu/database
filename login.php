
<?php
session_start();
include("connexion_db.php");

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $req = $pdo->prepare("SELECT * FROM utilisateur WHERE username=? AND password=?");
    $req->execute([$username, $password]);

    if($req->rowCount() > 0){
        $_SESSION['user'] = $username;
        header("Location: index.php");
    } else {
        $erreur = "Les identifiants inseres sont incorrects";
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>

    <!-- Bootstrap CSS local -->
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow-lg p-4" style="width: 400px;">
    
    <h3 class="text-center mb-4">Connexion</h3>

    <?php if(isset($erreur)) { ?>
        <div class="alert alert-danger text-center">
            <?php echo $erreur; ?>
        </div>
    <?php } ?>

    <form action="" method="POST">
        
        <div class="mb-3">
            <label class="form-label">Utilisateur</label>
            <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" name="login" class="btn btn-primary">
                Se connecter
            </button>
            <button type="reset" class="btn btn-outline-secondary">
                Réinitialiser
            </button>
        </div>

    </form>
</div>

<script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>