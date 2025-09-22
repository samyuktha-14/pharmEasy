<?php
$HOSTNAME='wp.kongu.edu';
$USERNAME='24csee18';
$PASSWORD='24csee18';
$DATABASE='24csee18';
$con=mysqli_connect($HOSTNAME,$USERNAME,$PASSWORD,$DATABASE);
if($con){
    /*echo"Connection successful";*/
}
else{
    die(mysqli_error($con));
}
?>