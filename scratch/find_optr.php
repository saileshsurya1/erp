<?php
require_once __DIR__ . '/../basic/config.php';

$res = mysqli_query($con, "SELECT operatorid, COUNT(*) as cnt FROM prj_optr_payrqst GROUP BY operatorid ORDER BY cnt DESC LIMIT 5");
while ($r = mysqli_fetch_assoc($res)) {
    echo "Operator: " . $r['operatorid'] . " (Count: " . $r['cnt'] . ")\n";
}
