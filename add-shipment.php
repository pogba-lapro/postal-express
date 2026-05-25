<?php

include("../config.php");

$tracking_number = "PX" . rand(10000000,99999999);

if(isset($_POST['add'])){


    $receiver = $_POST['mike'];
    $origin = $_POST['cameroon'];
    $destination = $_POST['brazil'];
    $weight = $_POST['12kg'];
    $status = $_POST['transit'];
    $date = $_POST['5/11/2026'];

    mysqli_query($conn,"
    
    INSERT INTO shipments(
    
    tracking_number,
    receiver_name,
    origin_country,
    destination_country,
    shipment_weight,
    shipment_status,
    shipping_date
    
    )

    VALUES(

    '$tracking_number',
    '$receiver',
    '$origin',
    '$destination',
    '$weight',
    '$status',
    '$date'

    )

    ");

    header("Location: dashboard.php");
}

?>

<form method="POST">

<input type="text" name="receiver">
<input type="text" name="origin">
<input type="text" name="destination">

<input 
type="text" 
value="<?php echo $tracking_number; ?>" 
readonly
>

<button name="add">Add Shipment</button>

</form>