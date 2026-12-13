<?php 
//Name: Zion James
//Assignment: 4.5 Performance Asessment
//Details: Connecting the view and model by gathering info to showcase 
require_once(__DIR__ . '/../model/database.php'); 
// Returning products from the model 
function showProd() 
{ 
    return getProd(); 
} 
?> 