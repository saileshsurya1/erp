<?php 
    ob_start();
    $action = $_REQUEST['action'];
    $filename = "Bank_Statement_List.csv";
    
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$filename");
    header("Content-Type: application/csv");
    header("Pragma: no-cache");
    header("Expires: 0");

    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include_once('../../../approvalmatrixfunction.php');
    
    ob_clean();

    // error_reporting(E_ALL);
    $output = fopen('php://output', 'w');
    $lineData = [ "#","Transaction Date","Account No.","Amount Type","Amount","Payee Name","Description","Reference", "Closing Balance"];

    fputcsv($output, $lineData);
    if ($action == "bank_statment_dtls"){
        //print_r($_REQUEST); exit();
        $sessionid = $_SESSION['ERP_SESS_ID'];

        $wherecon = "";
        $wherecon1 = "";

        $id        = $_REQUEST['id'];
        
        $test = "SELECT * FROM `fin_singdup_statement_details` WHERE `singledup_id`='$id'";

        $result = mysqli_query($con, $test);
        if (!$result) {
            die('SQL Error: ' . mysqli_error($con));
        }
        $i = 0;
        $total_data = mysqli_num_rows($result);
        if($total_data > 0){
            while ($fetch = mysqli_fetch_object($result)) {
                $transac_dt   = $fetch->transac_dt;
                $account_num  = $fetch->to_account_number;
                $transac_type = $fetch->amount_type;
                $transac_amt  = $fetch->amount;   
                $payee_name   = $fetch->payee_name;
                $dscrptn      = $fetch->description;
                $reference    = $fetch->utr_number;
                $closing_balance = $fetch->closing_balance;// rani
                
                $slno = $i++;
                $lineData = [$i, $transac_dt, $account_num, $transac_type,$transac_amt, $payee_name, $dscrptn, $reference, $closing_balance ];

                fputcsv($output,$lineData);
            }
        }
    }
    fclose($output);
    ob_end_flush();
    exit();
?>