<?php

$server="localhost";
$user= "root";
$password= "";
$bdname= "cakestore";

$conn=new mysqli($server,$user,$password,$bdname);
if(!$conn){
    echo "ERROR! : {$conn->connect_error}" ;
}



?>