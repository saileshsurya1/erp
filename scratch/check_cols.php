<?php
$_SERVER['HTTP_HOST'] = 'localhost';
require_once __DIR__ . '/../basic/config.php';

$res = mysqli_query($con, "SHOW COLUMNS FROM prj_optr_rate");
while ($r = mysqli_fetch_assoc($res)) {
    echo $r['Field'] . "\n";
}
