<?php
require_once('../../config.php');
require_once('../../auth.php');

$slt_sanctIDall = array();
$slt_sanctIDall["arr_sanctID_all"] = array();

if (isset($_POST['orgid'])) {
    $today_date = date("Y-m-d");
    $result = mysqli_query($con, "SELECT x.id, x.sanc_id, x.fin_inst_type,x.finaldd_status, x.do_exp, y.loan_sanc_id, y.loan_type, y.loan_limit, y.loan_interest 
                                    FROM fin_loan_sanction AS x
                                    LEFT JOIN fin_loan_type AS y ON x.id = y.loan_sanc_id 
                                    AND x.finaldd_status = '1' 
                                    AND x.do_exp >= '$today_date' AND y.loan_type='BG' 
                                    AND x.id IN (SELECT MAX(id) FROM fin_loan_sanction 
                                    WHERE finaldd_status = '1' GROUP BY sanc_id)
                                    ORDER BY x.sanc_id ASC");

    if ($result) {
        if ($result->num_rows > 0) {
            while ($sanctionID = mysqli_fetch_object($result)) {
                $staSanctID = array(
                    "sanctionID" => $sanctionID->id,
                    "sanc_id_name" => $sanctionID->sanc_id,
                    "institute_type" => $sanctionID->fin_inst_type,
                    "nody" => "1",
                );
                array_push($slt_sanctIDall["arr_sanctID_all"], $staSanctID);
            }
        } else {
            $staSanctID = array(
                "nody" => "0",
            );
            array_push($slt_sanctIDall["arr_sanctID_all"], $staSanctID);
        }
        echo json_encode($slt_sanctIDall);
    } else {
        echo json_encode(array("error" => mysqli_error($con)));
    }
}
?>
