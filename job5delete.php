<?php

$link = mysqli_connect("localhost", "root", "", "ujian_aulia") ;

$no = $_GET['no'] ;

$query = "DELETE FROM nama_kelas WHERE no= '$no'" ;

mysqli_query($link, $query) ;
header ("Location: job5select.php") ; 
exit; 
?>