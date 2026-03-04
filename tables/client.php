<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<?php include '../connexion_db.php'; ?>

<?php
if(isset($_POST['ajouter'])){
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $date = $_POST['date_naissance'];
    $adresse = $_POST['adresse'];
    $tel = $_POST['telephone'];
    $email = $_POST['email'];
    $datecrea = $_POST['creation'];

    $sql = "INSERT INTO client(nomcli, prenomcli, datenaisscli, adressecli, telcli, emailcli, datecreacli)
            VALUES('$nom','$prenom','$date','$adresse','$tel','$email','$datecrea')";
    
    $pdo->query($sql);
    // header("location:client.php?client=success ");
    echo "<script>alert('Client ajouté avec succès !');</script>";
    // echo "Client ajouté avec succès";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAGE D'ACCEUIL</title>
    <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>
<body>

    <div class="container mt-5">

    

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <div class="card shadow p-4 mb-5">
                <h4 class="mb-4 text-center">Ajouter un Client</h4>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date naissance</label>
                        <input type="date" name="date_naissance" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date création</label>
                        <input type="date" name="creation" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Adresse</label>
                        <input type="text" name="adresse" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="telephone" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="ajouter" class="btn btn-primary">
                            Ajouter
                        </button>
                        <button type="button" class="btn btn-warning">
                            Modifier
                        </button>
                        <button type="button" class="btn btn-danger">
                            Supprimer
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>


    <div class="card shadow p-4">
        <h4 class="mb-4">Liste des Clients</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Date Naissance</th>
                        <th>Adresse</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                        <th>Date Création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                $reponse = $pdo->query("SELECT * FROM client");
                while ($donnees = $reponse->fetch()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($donnees['id_cli']) . "</td>";
                    echo "<td>" . htmlspecialchars($donnees['nomcli']) . "</td>";
                    echo "<td>" . htmlspecialchars($donnees['prenomcli']) . "</td>";
                    echo "<td>" . htmlspecialchars($donnees['datenaisscli']) . "</td>";
                    echo "<td>" . htmlspecialchars($donnees['adressecli']) . "</td>";
                    echo "<td>" . htmlspecialchars($donnees['telcli']) . "</td>";
                    echo "<td>" . htmlspecialchars($donnees['emailcli']) . "</td>";
                    echo "<td>" . htmlspecialchars($donnees['datecreacli']) . "</td>";
                    echo "<td>
                            <button class='btn btn-sm btn-warning'>Modifier</button>
                            <button class='btn btn-sm btn-danger'>Supprimer</button>
                          </td>";
                    echo "</tr>";
                }
                $reponse->closeCursor();
                ?>

                </tbody>
            </table>
        </div>
    </div>

</div>

    <script src="../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>