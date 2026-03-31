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
$api_key = "2255";

$url =https://play.google.com/store/apps/details?id=com.airtel.agilelabs.retailerapp 

$data = array(
    "number" => $number,
    "amount" => $amount,
    "operator" => $operator,
    "apikey" => $api_key
);

$options = array(
    "http" => array(
        "header" => "Content-type: application/x-www-form-urlencoded",
        "method" => "POST",
        "content" => http_build_query($data)
    )
);

$context = stream_context_create($options);
$result = file_get_contents($url, false, $context);

echo $result;
Retailer → Enter number → Enter amount → Click recharge  
        ↓
API call → Provider server  
        ↓
Response (Success / Fail)  
        ↓
Save in database
