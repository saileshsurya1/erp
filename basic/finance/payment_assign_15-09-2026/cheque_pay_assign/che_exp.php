<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
if (isset($_GET['trans_to']) && isset($_GET['organisation_id'])) {
    $trans_to = $_GET['trans_to'];
    $orga_id = $_GET['organisation_id'];
    //$sql = "SELECT x.id AS pay_request_id,x.chquniqnm AS pr_num FROM chq_rqentry x LEFT JOIN chqissueentry y ON x.id=y.reqno WHERE x.`organisation`='$orga_id' AND x.`status`='1' AND x.`aprvl_status`='1' AND y.recvdstatus='2' AND (y.chq_cncl_rtrn_typeReq IS NULL OR y.chq_cncl_rtrn_typeReq != '1') AND y.approvestatus = '1'";
    
    //$sql = "SELECT x.chquniqnm AS pr_num FROM chq_rqentry x INNER JOIN chqissueentry y ON x.id=y.reqno WHERE x.`organisation`='$orga_id' AND x.`status`='1' AND x.`aprvl_status`='1' AND y.recvdstatus='2' AND (y.chq_cncl_rtrn_typeReq IS NULL OR y.chq_cncl_rtrn_typeReq != '1') AND y.approvestatus = '1' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` fpe WHERE fpe.preqnum = x.chquniqnm AND fpe.`pay_approval_stat` NOT IN ('3','6'))";
    $sql = "SELECT x.chquniqnm AS pr_num FROM chq_rqentry x INNER JOIN chqissueentry y ON x.id=y.reqno WHERE x.`organisation`='$orga_id' AND x.`status`='1' AND x.`aprvl_status`='1' AND y.recvdstatus='2' AND (y.chq_cncl_rtrn_typeReq IS NULL OR y.chq_cncl_rtrn_typeReq != '1') AND y.approvestatus = '1' AND NOT EXISTS (SELECT 1 FROM `fin_payment_entry` fpe WHERE fpe.preqnum = x.chquniqnm AND fpe.`pay_approval_stat` NOT IN ('3','6'))";
    $result = mysqli_query($con, $sql);
    $response = [];
    while ($row = mysqli_fetch_object($result)) {  
        $response[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>