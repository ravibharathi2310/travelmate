<?php
 $HOSTNAME = 'localhost';
 $USERNAME = 'root';
 $PASSWORD = '';
 $DATABASE= 'travel';
 $con=mysqli_connect($HOSTNAME,$USERNAME,$PASSWORD,$DATABASE);
if($con==false){
    die("ERROR: could not connect".mysqli_connect_error());
}
?>