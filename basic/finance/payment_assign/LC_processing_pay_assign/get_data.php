<?php 
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../fetch_payee_fun.php');

if (isset($_GET['trans_to']) && isset($_GET['organisation_id'])) {
    $trans_to = $_GET['trans_to'];
    $orga_id = $_GET['organisation_id'];
    
    
    //$query = "SELECT id as pay_request_id,lcd_uniqueId as pr_num FROM fin_lc_discunt  WHERE aproval_status = '1' AND org_id = '$orga_id'";
    $query = "SELECT a.id AS pay_request_id, a.lcd_uniqueId AS pr_num ,a.partyType,a.suplr_id, lc_amnt AS total_amount
            FROM fin_lc_discunt a WHERE a.aproval_status = '1' AND a.org_id = '$orga_id' AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry_lc b WHERE a.id = b.pay_rqst_id );";

    $result = mysqli_query($con, $query);
    $response = [];
    while ($row = mysqli_fetch_object($result)) {  
        
        //  employee details -- add by rani 20-11-2026
        $reqForName = getpartynmFromotherhead($con,$row->partyType, $row->suplr_id);
        if (empty($reqForName)) {
            $reqForName = "Not Available";
        }

        $row->req_for_name = $reqForName;
        
        
        $response[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}


if(isset($_POST['prj'])) {
$prj_id = $_POST['prj'];
$sql = "SELECT * from `prj_subproject` where status='1' AND `pid`=".$prj_id."";
$res = mysqli_query($con, $sql);
 echo '<option value="">--Select Sub Project--</option>';
    while($row = mysqli_fetch_object($res)) {
        if(mysqli_num_rows($res) > 0) {
           echo '<option value="'. $row->id . '">'.$row->spname.'</option>';
        }
    }
}
?>