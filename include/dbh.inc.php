<?php

$dbServername = 'localhost';
$dbname = 'musicstreaming';
$dbusername = 'root';
$dbpwd = 'Iwbi8!2)/$9';

$conn = mysqli_connect($dbServername, $dbusername,  $dbpwd, $dbname);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}