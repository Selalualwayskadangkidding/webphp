<?php

$link = mysqli_connect("localhost", "root", "", "ujian_aulia") ;  

$sql = "SELECT * FROM nama_kelas" ;

if ($result = mysqli_query($link, $sql)) {

    if (mysqli_num_rows($result) > 0) {
        echo "<table border = '1'>" ;
        echo "<tr>" ;
        echo "<th>No</th>" ;
        echo "<th>Kode</th>" ;
        echo "<th>Kompetensi</th>" ;
        echo "<th>NIS</th>" ;
        echo "<th>Nama</th>" ;
        echo "<th>Tahun Angkatan</th>" ;
        echo "<th>File Foto</th>" ;
        echo "</tr>" ;

        while ($row = mysqli_fetch_array($result)) {
            echo "<tr>";
            echo "<td>" . $row['no'] . "</td>" ;
            echo "<td>" . $row['kode'] . "</td>" ;
            echo "<td>" . $row['kompetensi'] . "</td>" ;
            echo "<td>" . $row['nis'] . "</td>" ;
            echo "<td>" . $row['nama'] . "</td>" ;
            echo "<td>" . $row['tahun_angkatan'] . "</td>" ;
            echo "<td><img src='uploads/" . $row['file_foto'] . "'width='100'></td>" ;
            echo "<td><a href='job5delete.php?no=" . $row['no'] . "'>Delete</a></td>" ; 
            echo "</tr>" ;
        }   

        echo "</table>" ;
    } else {
        echo "Data eopso" ;
    }

} else {
    echo "error : " . mysqli_error($link) ;
}

?>

<table border="1">
    <th colspan=2>BANNER GAMBAR</th>

    <tr>
        <td><?php include "job2.php" ?></td>
        <td><?php include "job3.php" ?></td>
    </tr>
</table>