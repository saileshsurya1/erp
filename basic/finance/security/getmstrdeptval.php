<?php include("../../config.php"); ?>
<?php
$tdatel = date('Y-m-d');
$slt_issued_all = array();
$slt_issued_all["issuedto_all"] = array();

$issuedto = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `orgnstion`='" . $_POST['orgnstion'] . "' AND sanction_name='" . $_POST['sanction_name'] . "' AND ((`firstg_apv`='1' AND `scndstg_apv`='2') AND (`firstg_cancl`='0' AND `scndstg_cancl`='0')) ORDER BY id DESC LIMIT 1");

if ($issuedto->num_rows > 0) {
    while ($res_issuedto = mysqli_fetch_object($issuedto)) {

        $sta_issuedto = array(
            "ID" => $res_issuedto->id,
            "institute_type" => $institutename,
            "sanc_name" => $res_issuedto->sanction_name,
            "sanc_date" => date("d-m-Y", strtotime($res_issuedto->bgclaim_dt)),
            "nody" => "1"
        );
        array_push($slt_issued_all["issuedto_all"], $sta_issuedto);
    }
} else {
    $sta_issuedto = array(
        "nody" => "0"
    );
    array_push($slt_issued_all["issuedto_all"], $sta_issuedto);
}
echo json_encode($slt_issued_all);
?>

