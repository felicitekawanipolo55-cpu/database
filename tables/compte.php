<?php
/* =========================
   SESSION + SECURITE
========================= */
session_start();
if(!isset($_SESSION['user'])){
    header("Location: ../login.php"); // ajuste si login.php est ailleurs
    exit();
}

/* =========================
   CONNEXION DB
========================= */
include '../connexion_db.php';

/* =========================
   GENERER NUMERO COMPTE
   (COALESCE pour éviter NULL)
========================= */
$req = $pdo->query("SELECT COALESCE(MAX(id_compte), 0) AS dernier FROM compte");
$data = $req->fetch();
$nouveau = (int)$data['dernier'] + 1;
$numcompte = "CMP" . str_pad($nouveau, 4, "0", STR_PAD_LEFT);

/* =========================
   CREATION COMPTE
========================= */
if(isset($_POST['ajouter'])){

    $typecompte   = $_POST['typecompte'] ?? '';
    $soldecompte  = $_POST['soldecompte'] ?? 0;
    $devise       = $_POST['devise'] ?? 'USD';
    $dateouvcompte= $_POST['dateouvcompte'] ?? '';
    $id_cli       = $_POST['id_cli'] ?? '';

    // id_pret optionnel
    $id_pret = $_POST['id_pret'] ?? '';
    $id_pret = trim($id_pret);
    if($id_pret === ''){
        $id_pret = NULL;
    }

    // Contrôle minimum
    if($typecompte === '' || $dateouvcompte === '' || $id_cli === ''){
        echo "<script>alert('Veuillez remplir les champs obligatoires (Type, Date ouverture, Client).');</script>";
    } else {

        // INSERT (id_pret doit être NULL ou un id existant)
        if($id_pret === NULL){
            $sql = "INSERT INTO compte(numcompte,typecompte,soldecompte,devise,dateouvcompte,id_cli,id_pret)
                    VALUES('$numcompte','$typecompte','$soldecompte','$devise','$dateouvcompte','$id_cli', NULL)";
        } else {
            $sql = "INSERT INTO compte(numcompte,typecompte,soldecompte,devise,dateouvcompte,id_cli,id_pret)
                    VALUES('$numcompte','$typecompte','$soldecompte','$devise','$dateouvcompte','$id_cli','$id_pret')";
        }

        $pdo->query($sql);

        echo "<script>alert('Compte créé avec succès !');</script>";

        // Optionnel: recharger pour éviter la double insertion au refresh
        // header("Location: compte.php"); exit();
    }
}

/* =========================
   LISTE CLIENTS
========================= */
$clients = $pdo->query("SELECT id_cli, nomcli, prenomcli FROM client");

/* =========================
   LISTE COMPTES
========================= */
$comptes = $pdo->query("
    SELECT compte.*, client.nomcli, client.prenomcli
    FROM compte
    JOIN client ON compte.id_cli = client.id_cli
    ORDER BY compte.id_compte DESC
");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Comptes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- FORMULAIRE CREATION COMPTE -->
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow p-4 mb-5">
                <h4 class="text-center mb-4">Créer un compte</h4>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Numéro compte (auto)</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($numcompte) ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Type compte</label>
                        <select name="typecompte" class="form-select" required>
                            <option value="">Choisir...</option>
                            <option value="Courant">Courant</option>
                            <option value="Epargne">Epargne</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Solde initial</label>
                        <input type="number" step="0.01" name="soldecompte" class="form-control" value="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Devise</label>
                        <select name="devise" class="form-select" required>
                            <option value="USD">USD</option>
                            <option value="CDF">CDF</option>
                            <option value="EUR">EUR</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date ouverture</label>
                        <input type="date" name="dateouvcompte" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Client</label>
                        <select name="id_cli" class="form-select" required>
                            <option value="">Choisir client...</option>
                            <?php while($c = $clients->fetch()){ ?>
                                <option value="<?= htmlspecialchars($c['id_cli']) ?>">
                                    <?= htmlspecialchars($c['nomcli'].' '.$c['prenomcli']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ID prêt (optionnel)</label>
                        <input type="number" name="id_pret" class="form-control" placeholder="Laisser vide si aucun prêt">
                        <div class="form-text">
                            Si tu mets un ID, il doit exister dans la table <b>pret</b>.
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="ajouter" class="btn btn-primary">
                            Créer compte
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>

    <!-- TABLEAU DES COMPTES -->
    <div class="card shadow p-4">
        <h4 class="mb-4">Liste des comptes</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Numéro</th>
                        <th>Type</th>
                        <th>Solde</th>
                        <th>Devise</th>
                        <th>Date ouverture</th>
                        <th>Client</th>
                        <th>ID prêt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($compte = $comptes->fetch()){ ?>
                        <tr>
                            <td><?= htmlspecialchars($compte['id_compte']) ?></td>
                            <td><?= htmlspecialchars($compte['numcompte']) ?></td>
                            <td><?= htmlspecialchars($compte['typecompte']) ?></td>
                            <td><?= htmlspecialchars($compte['soldecompte']) ?></td>
                            <td><?= htmlspecialchars($compte['devise']) ?></td>
                            <td><?= htmlspecialchars($compte['dateouvcompte']) ?></td>
                            <td><?= htmlspecialchars($compte['nomcli'].' '.$compte['prenomcli']) ?></td>
                            <td><?= htmlspecialchars($compte['id_pret']) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

<script src="../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>