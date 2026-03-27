<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

$v = $_GET['vehicle_number'] ?? '';
$fine = $_GET['fine'] ?? 0;

if(isset($_POST['pay'])){
    $v = $_POST['vehicle_number'];
    $fine = $_POST['fine'];

    mysqli_query($conn,"INSERT INTO tickets(vehicle_number,fine_amount,payment_status)
    VALUES('$v','$fine','Paid')");

    header("Location: generate_pdf.php?vehicle_number=$v&fine=$fine");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h3>Payment Page</h3>

<form method="POST">

<input type="text" name="vehicle_number" value="<?php echo $v ?>" class="form-control mb-2">

<input type="text" name="fine" value="<?php echo $fine ?>" class="form-control mb-2" readonly>

<button name="pay" class="btn btn-success">Pay Now</button>

</form>

</div>

</body>
</html>