<form method="POST" action="recharge.php">
    <input type="text" name="number" placeholder="Mobile number"><br>
    <input type="text" name="amount" placeholder="Amount"><br>
    <button type="submit">Recharge</button>
</form>
<?php
include "db.php";

$number = $_POST['number'];
$amount = $_POST['amount'];

$balance = 100; // example

if($balance >= $amount){
    echo "Recharge Success";

    mysqli_query($conn, "INSERT INTO recharges(number, amount, status)
    VALUES('$number','$amount','Success')");
}else{
    echo "Insufficient Balance";
}
?>
