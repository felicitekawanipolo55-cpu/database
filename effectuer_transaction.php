<?php include 'config.php'; ?>

<?php
if(isset($_POST['valider'])){
    $type = $_POST['type'];
    $source = $_POST['source'];
    $dest = $_POST['dest'];
    $montant = $_POST['montant'];
    $date = $_POST['date'];

    $sql = "INSERT INTO transaction(type, compte_source, compte_dest, montant, date_transaction)
            VALUES('$type','$source','$dest','$montant','$date')";
    
    $conn->query($sql);
    echo "Transaction effectuée";
}
?>

<form method="POST">
    Type: <input type="text" name="type"><br>
    Compte source: <input type="number" name="source"><br>
    Compte destination: <input type="number" name="dest"><br>
    Montant: <input type="number" step="0.01" name="montant"><br>
    Date: <input type="date" name="date"><br>
    <button type="submit" name="valider">Valider</button>
</form>