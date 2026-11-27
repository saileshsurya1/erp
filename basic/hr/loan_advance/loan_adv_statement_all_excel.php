<?php 
$filename = "Loan_adv_statement.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php'); 
include_once('../../approvalmatrixfunction.php'); 
?>
<?php 
error_reporting(E_ALL);
$file = fopen($filename,"w");
$lineData = array("SL.NO","REQUEST ID","LOAN ID","LOAN DATE","NAME","ORGANISATION","DEPARTMENT","LOCATION","APPROVED AMOUNT","LOAN TAKEN","LOAN COLLECTED", "LOAN DUE", "REQUEST AMOUNT", "EMI AMOUNT", "TENURE", "EMI PAID", "REMAINING EMI","STATUS");
 fputcsv($file,$lineData);

if(isset($_GET['lo_type'])) {
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $created_by = $_SESSION['ERP_SESS_ID'];
  $fromDate = $_GET["fromDate"];
  $toDate = $_GET["toDate"];
  $lname = $_GET["lname"]; 
  $Processed_by = $_GET["Processed_by"];
  $loc_type = $_GET["loc_type"];
  $status = $_GET["status"];
  $query =$_GET["query"];
  $search_input_all=$_GET["search_input_all"];
  $d_name =$_GET["d_name"];
  $o_name =$_GET["o_name"];
  $lo_type =$_GET["lo_type"];
  $loan_id =$_GET["loan_id"];
    // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
    // exit();

  if ($fromDate != '' && $toDate != '') {
      $query .="  AND DATE(x.loan_date) BETWEEN '$fromDate' AND '$toDate' "; 
  }
 if ($Processed_by != '') {
      $query .="  AND x.fullname_id ='$Processed_by' ";  
  }
  if ($lname != '') {
      $query .="  AND x.location_id ='$lname' ";
  }
  if ($loc_type != '') {
      $query .="  AND x.req_id ='$loc_type' ";
  }
  if ($loan_id != '') {
      $query .= "AND x.`loan_id` ='$loan_id'";
  }
  if ($d_name != '') {
      $query .= " AND x.department_id ='$d_name' ";
  }
  if ($o_name != '') {
      $query .= " AND x.org_id ='$o_name' ";
  }

  if ($search_input_all != '') {
      $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
      $is_date = false;

      foreach ($possible_formats as $format) {
          $date = DateTime::createFromFormat($format, $search_input_all);
          if ($date !== false) {
              $search_input_all1 = $date->format('Y-m-d');
              $query .= " AND DATE(x.loan_date) = '" . $search_input_all1 . "'";
              $is_date = true;
              break;
          }
      }

      if (!$is_date) {
          $query .= " AND (x.req_id LIKE '%" . $search_input_all . "%' || l.lname LIKE '%" . $search_input_all . "%' || x.id LIKE '%" . $search_input_all . "%'|| y.`fullname` LIKE '%" . $search_input_all . "%' || dept_name LIKE '%" . $search_input_all . "%' || organisation LIKE '%" . $search_input_all . "%')";
      }
  }

    $short_by =" ORDER BY x.id DESC";
    $query .= $short_by;
    $result = mysqli_query($con, $query);
        $i=1;    
        while ($fetch = mysqli_fetch_object($result)) {

          $slno=$i++;
           //for data fetching...
        $req_id=$fetch->req_id;
        $loan_id=$fetch->loan_id;
        $loan_date=date('d-m-Y H:i:s', strtotime($fetch->loan_date));
        $created_by = $fetch->fullname;
        $loc_name = $fetch->lname;
        $dept = $fetch->dept_name;
        $org = $fetch->organisation;
        $app_amount = $fetch->approved_amount;

        $disbursamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as disburseamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.`id` AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Debit' AND y.`pay_approval_stat`='2'");
                                          
         $disbursamtrw = mysqli_num_rows($disbursamt);
         $disbursamtrs = mysqli_fetch_object($disbursamt);
         $disbursamount = $disbursamtrs->disburseamount;
         if($disbursamtrw>0 && $disbursamount !== NULL){
            $loan_taken = $disbursamount;
         }else{
            $loan_taken = 0;
         }



         $req_id1=$fetch->req_id;
         $loan_id1=$fetch->loan_id;
           //-----------------------------Checking loan id present in table or not
          // Fetching sum of total credit amount.
           $creditamt = mysqli_query($con,"SELECT SUM(x.`l_amount`) as creditamount FROM `fin_payment_entry_loan_adv` x, `fin_payment_entry` y WHERE x.`payent_id`=y.id AND x.`loan_id`='$fetch->loan_id' AND y.`trnsc_type`='Credit' AND y.`pay_approval_stat`='2'");
           $creditamtrw = mysqli_num_rows($creditamt);
           $creditamtrs = mysqli_fetch_object($creditamt);
           $creditamount = $creditamtrs->creditamount;

          // Fetching sum of total paid amount from monthly EMI payment.
           $emipaidamt = mysqli_query($con,"SELECT SUM(`amount_paid`) as emipaidamount FROM `hr_advloan_emi_month_details` WHERE `loan_id`='$fetch->loan_id' AND `pay_status`='3'");
           $emipaidamtrw = mysqli_num_rows($emipaidamt);
           $emipaidamtrs = mysqli_fetch_object($emipaidamt);
           $emipaidamount = $emipaidamtrs->emipaidamount;

          if($creditamtrw>0){
              $creditamount = $creditamount;
          }else{
               $creditamount =0;
          }

          if($emipaidamtrw>0){
              $emipaidamount = $emipaidamount;
          }else{
              $emipaidamount =0;
          }

          $paidamount = $creditamount + $emipaidamount;                 
          $balance = $disbursamount-$paidamount;

          $req_amount=$fetch->l_amount;
          $emi_amount=$fetch->z_emi;
          $tenure=$fetch->tenure;

             $ftchpemi = mysqli_query($con,"SELECT SUM(`amount_paid`) AS emipaid FROM `hr_advloan_emi_month_details` WHERE pay_status='3' AND req_id='$id'");
             $ftchpemirw = mysqli_num_rows($ftchpemi);
             $ftchpemirs = mysqli_fetch_object($ftchpemi);
                if($ftchpemirw>0 && $ftchpemirs->emipaid != ''){
                    $emipaid = $ftchpemirs->emipaid;
                }else{
                    $emipaid = '0';
                }
              if($balance>0){ 
                $rmngemi = round($balance/$fetch->z_emi);
                }else{
                  $rmngemi= '0';
                }

            if($fetch->app_status == '6'){ $status='Rejected';}elseif($fetch->status == '0'){$status= 'Closed';}else{$status= 'Active';}

            $lineData = array($slno,$req_id,$loan_id,$loan_date,$created_by,$org,$dept,$loc_name,$app_amount,$loan_taken,$paidamount,$balance,$req_amount,$emi_amount,$tenure,$emipaid,$rmngemi,$status);
              fputcsv($file,$lineData);
           }
}
fclose($file); 
 readfile($filename);
 // deleting file
 unlink($filename);
 exit();
?>