<?php
session_start();

include("../config.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}

$query = mysqli_query($conn,"SELECT * FROM shipments");

?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>

body{
    background:#111;
    color:#fff;
    font-family:Arial;
    padding:40px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:15px;
    border:1px solid #333;
}

th{
    background:red;
}

a{
    color:red;
    text-decoration:none;
}

.btn{
    display:inline-block;
    padding:10px 20px;
    background:red;
    color:#fff;
    text-decoration:none;
    margin-bottom:20px;
}

</style>

</head>
<body>

<h1>Admin Dashboard</h1>

<a href="add-shipment.php" class="btn">
Add Shipment
</a>

<a href="logout.php" class="btn">
Logout
</a>

<table>

<tr>
<th>ID</th>
<th>Tracking</th>
<th>Receiver</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['tracking_number']; ?></td>

<td><?php echo $row['receiver_name']; ?></td>

<td><?php echo $row['shipment_status']; ?></td>

<td>

<a href="update-shipment.php?id=<?php echo $row['id']; ?>">
Edit
</a>

|

<a href="delete.php?id=<?php echo $row['id']; ?>">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>