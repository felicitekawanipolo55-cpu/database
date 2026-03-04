<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: ../login.php"); // ajuste si besoin
    exit();
}

include '../connexion_db.php';

$message = "";
$messageType = "success";

// Le traitement de la transaction
if(isset($_POST['valider'])){

    $typetrans = $_POST['typetrans'] ?? '';
    $montanttrans = $_POST['montanttrans'] ?? 0;
    $compte_source = $_POST['compte_source'] ?? '';
    $compte_dest = $_POST['compte_dest'] ?? '';

    $montanttrans = (float)$montanttrans;

    // Date auto
    $datetrans = date("Y-m-d H:i:s");

    // Validations de base
    if($typetrans === '' || $montanttrans <= 0){
        $messageType = "danger";
        $message = "Veuillez choisir un type et saisir un montant valide.";
    } else {

        try{
            // Transaction SQL (important pour banque)
            $pdo->beginTransaction();

            // DEPOT
            if($typetrans === "Depot"){

                if($compte_dest === ''){
                    throw new Exception("Veuillez sélectionner le compte destination.");
                }

                // 1) Insérer l'historique
                $sqlIns = "INSERT INTO `transaction`(typetrans, montanttrans, datetrans, compte_source, compte_dest)
                           VALUES(?, ?, ?, NULL, ?)";
                $stmt = $pdo->prepare($sqlIns);
                $stmt->execute([$typetrans, $montanttrans, $datetrans, $compte_dest]);

                // 2) Mettre à jour solde du compte destination
                $sqlUpd = "UPDATE compte SET soldecompte = soldecompte + ? WHERE id_compte = ?";
                $stmt2 = $pdo->prepare($sqlUpd);
                $stmt2->execute([$montanttrans, $compte_dest]);

                $message = "Dépôt effectué avec succès !";
            }

            // RETRAIT
            else if($typetrans === "Retrait"){

                if($compte_source === ''){
                    throw new Exception("Veuillez sélectionner le compte source.");
                }

                // Vérifier solde
                $sqlSolde = "SELECT soldecompte FROM compte WHERE id_compte = ?";
                $st = $pdo->prepare($sqlSolde);
                $st->execute([$compte_source]);
                $row = $st->fetch();

                if(!$row){
                    throw new Exception("Compte source introuvable.");
                }
                if((float)$row['soldecompte'] < $montanttrans){
                    throw new Exception("Solde insuffisant pour effectuer le retrait.");
                }

                // 1) Insérer l'historique
                $sqlIns = "INSERT INTO `transaction`(typetrans, montanttrans, datetrans, compte_source, compte_dest)
                           VALUES(?, ?, ?, ?, NULL)";
                $stmt = $pdo->prepare($sqlIns);
                $stmt->execute([$typetrans, $montanttrans, $datetrans, $compte_source]);

                // 2) Mettre à jour solde du compte source
                $sqlUpd = "UPDATE compte SET soldecompte = soldecompte - ? WHERE id_compte = ?";
                $stmt2 = $pdo->prepare($sqlUpd);
                $stmt2->execute([$montanttrans, $compte_source]);

                $message = "Retrait effectué avec succès !";
            }

            // VIREMENT
            else if($typetrans === "Virement"){

                if($compte_source === '' || $compte_dest === ''){
                    throw new Exception("Veuillez sélectionner le compte source ET destination.");
                }

                if($compte_source == $compte_dest){
                    throw new Exception("Le compte source et destination doivent être différents.");
                }

                // Vérifier solde source
                $sqlSolde = "SELECT soldecompte FROM compte WHERE id_compte = ?";
                $st = $pdo->prepare($sqlSolde);
                $st->execute([$compte_source]);
                $row = $st->fetch();

                if(!$row){
                    throw new Exception("Compte source introuvable.");
                }
                if((float)$row['soldecompte'] < $montanttrans){
                    throw new Exception("Solde insuffisant pour effectuer le virement.");
                }

                // 1) Insérer l'historique
                $sqlIns = "INSERT INTO `transaction`(typetrans, montanttrans, datetrans, compte_source, compte_dest)
                           VALUES(?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sqlIns);
                $stmt->execute([$typetrans, $montanttrans, $datetrans, $compte_source, $compte_dest]);

                // 2) Débiter source
                $sqlUpd1 = "UPDATE compte SET soldecompte = soldecompte - ? WHERE id_compte = ?";
                $stmt1 = $pdo->prepare($sqlUpd1);
                $stmt1->execute([$montanttrans, $compte_source]);

                // 3) Créditer destination
                $sqlUpd2 = "UPDATE compte SET soldecompte = soldecompte + ? WHERE id_compte = ?";
                $stmt2 = $pdo->prepare($sqlUpd2);
                $stmt2->execute([$montanttrans, $compte_dest]);

                $message = "Virement effectué avec succès !";
            }

            else{
                throw new Exception("Type de transaction invalide.");
            }

            $pdo->commit();

        }catch(Exception $e){
            $pdo->rollBack();
            $messageType = "danger";
            $message = $e->getMessage();
        }
    }
}

/* =========================
   LISTES POUR UI
========================= */

// Comptes (avec nom client si tu veux)
$comptes = $pdo->query("
    SELECT compte.id_compte, compte.numcompte, compte.soldecompte, compte.devise, client.nomcli, client.prenomcli
    FROM compte
    JOIN client ON compte.id_cli = client.id_cli
    ORDER BY compte.id_compte DESC
");

// Historique
$hist = $pdo->query("SELECT * FROM `transaction` ORDER BY id_trans DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Transactions</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="card shadow p-4 mb-4">
                <h4 class="text-center mb-3">Effectuer une transaction</h4>

                <?php if($message != "") { ?>
                    <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
                <?php } ?>

                <form method="POST" id="formTrans">

                    <div class="mb-3">
                        <label class="form-label">Type de transaction</label>
                        <select name="typetrans" id="typetrans" class="form-select" required>
                            <option value="">Choisir...</option>
                            <option value="Depot">Dépôt</option>
                            <option value="Retrait">Retrait</option>
                            <option value="Virement">Virement</option>
                        </select>
                    </div>

                    <div class="mb-3" id="blocSource">
                        <label class="form-label">Compte source</label>
                        <select name="compte_source" class="form-select">
                            <option value="">Choisir...</option>
                            <?php
                            // IMPORTANT: on doit réutiliser la liste, donc on refait une requête rapide
                            $comptes2 = $pdo->query("
                                SELECT compte.id_compte, compte.numcompte, compte.soldecompte, compte.devise, client.nomcli, client.prenomcli
                                FROM compte
                                JOIN client ON compte.id_cli = client.id_cli
                                ORDER BY compte.id_compte DESC
                            ");
                            while($c = $comptes2->fetch()){
                                $label = $c['numcompte']." | ".$c['nomcli']." ".$c['prenomcli']." | ".$c['soldecompte']." ".$c['devise'];
                                echo "<option value='".htmlspecialchars($c['id_compte'])."'>".htmlspecialchars($label)."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3" id="blocDest">
                        <label class="form-label">Compte destination</label>
                        <select name="compte_dest" class="form-select">
                            <option value="">Choisir...</option>
                            <?php
                            // Refaire la liste
                            $comptes3 = $pdo->query("
                                SELECT compte.id_compte, compte.numcompte, compte.soldecompte, compte.devise, client.nomcli, client.prenomcli
                                FROM compte
                                JOIN client ON compte.id_cli = client.id_cli
                                ORDER BY compte.id_compte DESC
                            ");
                            while($c = $comptes3->fetch()){
                                $label = $c['numcompte']." | ".$c['nomcli']." ".$c['prenomcli']." | ".$c['soldecompte']." ".$c['devise'];
                                echo "<option value='".htmlspecialchars($c['id_compte'])."'>".htmlspecialchars($label)."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Montant</label>
                        <input type="number" step="0.01" name="montanttrans" class="form-control" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="valider" class="btn btn-primary">Valider</button>
                    </div>
                </form>
            </div>

        </div>
    </div>


    <div class="card shadow p-4">
        <h4 class="mb-3">Historique des transactions</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Montant</th>
                        <th>Date</th>
                        <th>Source</th>
                        <th>Destination</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($t = $hist->fetch()){ ?>
                        <tr>
                            <td><?= htmlspecialchars($t['id_trans']) ?></td>
                            <td><?= htmlspecialchars($t['typetrans']) ?></td>
                            <td><?= htmlspecialchars($t['montanttrans']) ?></td>
                            <td><?= htmlspecialchars($t['datetrans']) ?></td>
                            <td><?= htmlspecialchars($t['compte_source']) ?></td>
                            <td><?= htmlspecialchars($t['compte_dest']) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="../bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>

<script>
// UI dynamique: afficher/masquer champs selon type
const typeSelect = document.getElementById('typetrans');
const blocSource = document.getElementById('blocSource');
const blocDest = document.getElementById('blocDest');

function updateUI(){
    const val = typeSelect.value;

    // Par défaut: montrer les deux
    blocSource.style.display = 'block';
    blocDest.style.display = 'block';

    if(val === 'Depot'){
        // dépôt: pas de source
        blocSource.style.display = 'none';
    } else if(val === 'Retrait'){
        // retrait: pas de destination
        blocDest.style.display = 'none';
    }
}
typeSelect.addEventListener('change', updateUI);
updateUI();
</script>

</body>
</html>