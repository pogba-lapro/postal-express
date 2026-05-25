<?php

include("config.php");

$shipment = null;

if(isset($_POST['track'])){

    $tracking = $_POST['tracking'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM shipments WHERE tracking_number='$tracking'"
    );

    $shipment = mysqli_fetch_assoc($query);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Track Shipment</title>

<style>

body{
    background:#111;
    color:#fff;
    font-family:Arial;
    padding:40px;
}

.container{
    max-width:700px;
    margin:auto;
}

h1{
    text-align:center;
    margin-bottom:30px;
}

form{
    display:flex;
    gap:10px;
    margin-bottom:30px;
}

input{
    flex:1;
    padding:15px;
    border:none;
    background:#222;
    color:#fff;
}

button{
    padding:15px 25px;
    border:none;
    background:red;
    color:#fff;
    cursor:pointer;
}

.result{
    background:#1a1a1a;
    padding:30px;
    border-radius:10px;
}

.result p{
    margin-bottom:15px;
}

.error{
    background:red;
    padding:20px;
    border-radius:10px;
}

</style>

</head>
<body>

<div class="container">

<h1>Track Your Shipment</h1>

<form method="POST">

<input 
type="text" 
name="tracking" 
placeholder="Enter Tracking Number"
required
>

<button name="track">
Track
</button>

</form>

<?php if($shipment){ ?>

<div class="result">

<p>
<strong>Tracking Number:</strong>
<?php echo $shipment['tracking_number']; ?>
</p>

<p>
<strong>Receiver:</strong>
<?php echo $shipment['receiver_name']; ?>
</p>

<p>
<strong>Origin:</strong>
<?php echo $shipment['origin_country']; ?>
</p>

<p>
<strong>Destination:</strong>
<?php echo $shipment['destination_country']; ?>
</p>

<p>
<strong>Weight:</strong>
<?php echo $shipment['shipment_weight']; ?>
</p>

<p>
<strong>Status:</strong>
<?php echo $shipment['shipment_status']; ?>
</p>

<p>
<strong>Shipping Date:</strong>
<?php echo $shipment['shipping_date']; ?>
</p>

</div>

<?php } ?>

<?php

if(isset($_POST['track']) && !$shipment){

    echo "<div class='error'>
    Tracking number not found.
    </div>";

}

?>

</div>

</body>
</html>