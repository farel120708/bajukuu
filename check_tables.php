<?php
require 'koneksi.php';
$result = mysqli_query($con, 'SHOW TABLES');
while ($row = mysqli_fetch_array($result)) {
    echo $row[0] . PHP_EOL;
