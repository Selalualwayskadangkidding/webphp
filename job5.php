<?php

$host = "localhost" ;
$user = "root" ;
$pass = "" ;
$database = "ujian_aulia" ;

?>

<head>
    <style>
        body { padding: 20px; }
        form { border: 2px solid #9c2d6e; padding: 15px; width: 450px; }
    </style>
</head>

<h2>FORM!</h2>
<br>
<form method="POST" action="job5insert.php" enctype="multipart/form-data">  
    Masukkan Kompetensi : 
    <select name="kompetensi" id="kompetensi">
        <option value="k01|sija">SIJA</option>
        <option value="k02|tkj">TKJ</option>
        <option value="k03|rpl">RPL</option>
        <option value="k04|dkv">DKV</option>
    </select>
    <br><br>

    Masukkan NIS : 
    <input type="text" name="nis" required>
    <br><br>

    Masukkan Nama : 
    <input type="text" name="nama" required>
    <br><br>

    Masukkan Tahun Angkatan : 
    <input type="text" name="tahun" required>
    <br><br>
    
    Upload File Foto : 
    <input type="file" name="file" id="file" required>
    <br><br>

    <input type="submit" name="submit" value="submit">
</form>
