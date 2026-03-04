<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tableau de bord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">Gestion Banque</span>
        <span class="text-white">Bienvenue <?php echo $_SESSION['user']; ?></span>
        <a href="deconnexion.php" class="btn btn-danger btn-sm">Déconnexion</a>
    </div>
</nav>

<div class="container mt-5">

    <h3 class="mb-4">Menu Principal</h3>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">Clients</h5>
                    <p class="card-text">Gérer les clients</p>
                    <a href="tables/client.php" class="btn btn-primary">Accéder</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">Comptes</h5>
                    <p class="card-text">Gérer les comptes</p>
                    <a href="tables/compte.php" class="btn btn-success">Accéder</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">Transactions</h5>
                    <p class="card-text">Effectuer des opérations</p>
                    <a href="tables/transaction.php" class="btn btn-warning">Accéder</a>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>