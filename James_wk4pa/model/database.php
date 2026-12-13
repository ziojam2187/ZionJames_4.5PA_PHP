<?php 
//Name: Zion James
//Assignment: 4.5 Performance Asessment
//Detail: Connecting to MySQL database
function getDBconnect() 
{ 
    return mysqli_connect("localhost", "ecpi_user", 
        "", "sdc310_wk4pa"); 
} 
// Retrieve all product records 
function getProd()
{ 
    $connect = getDBconnect(); 
    return mysqli_query($connect, "SELECT * FROM products"); 
} 
?> 