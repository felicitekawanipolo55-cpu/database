<?php include 'config.php'; ?>

<?php
if(isset($_POST['creer'])){
    $client = $_POST['client_id'];
    $type = $_POST['type'];
    $solde = $_POST['solde'];
    $date = $_POST['date_ouverture'];
    $statut = $_POST['statut'];

    $sql = "INSERT INTO compte(client_id, type, solde, date_ouverture, statut)
            VALUES('$client','$type','$solde','$date','$statut')";
    
    $conn->query($sql);
    echo "Compte créé avec succès";
}
?>

<form method="POST">
    Client ID: <input type="number" name="client_id"><br>
    Type: <input type="text" name="type"><br>
    Solde: <input type="number" step="0.01" name="solde"><br>
    Date ouverture: <input type="date" name="date_ouverture"><br>
    Statut: <input type="text" name="statut"><br>
    <button type="submit" name="creer">Créer</button>
</form>