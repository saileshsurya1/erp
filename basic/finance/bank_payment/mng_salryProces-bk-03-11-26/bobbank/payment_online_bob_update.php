<?php
    require_once('../../../../config.php');
    
    include('../payfunction.php');
    function getDtlsTwo($con, $scrchfld2, $table2, $condition) {
        $query = mysqli_query($con,"SELECT $scrchfld2 FROM $table2 WHERE $condition") or die(mysqli_error($con));  
        while ($row = mysqli_fetch_object($query)) {
            $returnfld2 = $row->$scrchfld2;
        }
        return $returnfld2;
    }
    
    if (isset($_POST['action']) && $_POST['action'] == 'bob_action') {
        
        $date = date('Y-m-d');
        
        $data = json_decode($_POST['update_data'], true);

        $overallStatus   = $data['status'] ?? '';
        $success_records = $data['success_records'] ?? [];
        $failed_records  = $data['failed_records'] ?? [];
        $message         = $data['message'] ?? '';
        
        $successCount = 0;
        $success_updates = [];
        
        if(!empty($success_records)){
            foreach ($success_records as $row) {
                $recordid   = $row['recordid'] ?? '';
                $custRef    = $row['custRef'] ?? '';
                $cmsRef     = $row['cmsRef'] ?? '';
                $transaction_date= $row['dateTime'] ?? '';
                $statusDesc = $row['statusDesc'] ?? '';
                $errorCode  = $row['errorCode'] ?? '';
                $errorDesc  = $row['errorDesc'] ?? '';
                $clientCode = $row['clientCode'] ?? '';
                $amount     = $row['amount'] ?? '';
                
               $allpayupqr = "UPDATE `fin_online_payment_details` SET `IBLRefNo` = '".$cmsRef."', `pending_code` = '".$statusDesc."', `pending_status` = '".$errorDesc."', `last_updated` = '".$date."', `transaction_date` = '".$transaction_date."' WHERE `customer_refnum` = '".$custRef."' AND `request_num` = '".$recordid."' ";
    
                $result = mysqli_query($con, $allpayupqr);
                if ($result && mysqli_affected_rows($con) > 0) {
                    $successCount++;
                }
            
            } 
            if ($successCount > 0) {
                echo 1; // at least one record updated
            } else {
                echo 2; // no updates happened
            }
        }else {
            echo 2; // invalid request
        }
    }
  
?>