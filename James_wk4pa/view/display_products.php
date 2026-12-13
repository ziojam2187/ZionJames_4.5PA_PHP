<?php 
//Name: Zion James
//Assignment: 4.5 Performance Asessment
//Details: Connecting the view and model by gathering info to showcase 
require_once(__DIR__ . '/../controller/prod_controller.php');
$products = showProd(); 
?> 
 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Week4 PA - Zion James</title> 
    <link rel="stylesheet" href="../style.css"> 
</head> 
<body> 
 
<h2>Current Products:</h2> 
 
<table> 
    <tr> 
        <th>Product #</th> 
        <th>Name</th> 
        <th>Type</th> 
    </tr> 
 
    <!-- Display each product record --> 
    <?php while ($record = mysqli_fetch_assoc($products)) { ?> 
        <tr> 
            <td><?= htmlspecialchars($record['ProductNo']) ?></td> 
            <td><?= htmlspecialchars($record['Name']) ?></td> 
            <td><?= htmlspecialchars($record['Type']) ?></td> 
        </tr> 
    <?php } ?> 
</table> 
 
</body> 
</html> 