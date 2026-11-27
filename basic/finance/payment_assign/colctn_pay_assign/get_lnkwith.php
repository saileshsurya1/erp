<?php include("../../../config.php"); ?>
<?php

    $dbtr_typ = $_POST['dbtr_typ'];

    $result = mysqli_query($con, "SELECT lnkwith FROM fin_grouping_subtype WHERE id = '$dbtr_typ'");

    $row = mysqli_fetch_assoc($result);

    echo json_encode(array(
        "lnkwith" => $row['lnkwith']
    ));
?>