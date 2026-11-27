<?php
    require_once('../../config.php');
    $filename = 'All_ExpPayment_Request.csv';
    function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
  {
    $sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
     while ($fetchs = mysqli_fetch_object($sqlqry)) 
     {
         $returnfld = $fetchs->$scrchfld;
     }
     return $returnfld;
  }
    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No.","Request For","Request Number","Request Date","Request Amount","Request By","Creditor Name","Project Name","Status Details");
    fputcsv($file, $column_headers);
     $query = $_GET['query'];
     $gettab = $_GET['gettab'];
    $statement= mysqli_query($con,$query);

    $total_results = mysqli_num_rows($statement);
    if ($total_results == 0) 
    {
        $Error_message = "NO RECORDS FOUND.";
    }
    $i = 1;
    while ($fetch = mysqli_fetch_object($statement)){

            $requestno=$fetch->req_no;
            $sqlqwerty=mysqli_query($con,"SELECT x.fullname from `mstr_emp` x ,`exp_payment_request` y where x.id=y.req_by and y.req_no='$requestno' and x.status='1'");
            $fetchqwerty=mysqli_fetch_object($sqlqwerty);
            $employee_names = array();    
            foreach ($employee_ids as $employee_id) {
                  $emp_query = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE  `id` = '$employee_id'");
                  if ($emp_row = mysqli_fetch_assoc($emp_query)) {
                  $employee_names[] = $emp_row['fullname'];
                  }
            } 
            $sql1=mysqli_query($con,"SELECT `first_approver`,`sec_approver` FROM`fin_payment_reqst_aprv` WHERE id='1'");
            $fetchqapprv1=mysqli_fetch_object($sql1);
            $fetchqapprv1->first_approver;
            $first = explode(",", $fetchqapprv1->first_approver);

            $fetchqapprv1->sec_approver;
            $second = explode(",", $fetchqapprv1->sec_approver);
            $apprvr = 
              $sessionid = $_GET['apprvr'];
            if (in_array($sessionid, $first)) {
               $apprvchk = mysqli_query($con,"SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($fetchqapprv1->first_approver)");
              $apprvdata=mysqli_fetch_object($apprvchk);
             $apprver = $apprvdata->frstemp;
            }
            if (in_array($sessionid, $second)) {
               $apprvchk = mysqli_query($con,"SELECT GROUP_CONCAT(fullname) AS frstemp from mstr_emp where id IN($fetchqapprv1->first_approver)");
              $apprvdata=mysqli_fetch_object($apprvchk);
              $apprver = $apprvdata->frstemp;
            }
            if ($gettab=="approve") {
                $apprversts = "Approved";
            }else{
              $apprversts = "Pending With ".$apprver;
            }
        $data = array($i,$fetch->fullname,$fetch->req_no,$fetch->created_on,$fetch->total_amount,$fetch->cr_full, "NA", $fetch->pname,$apprversts);
        fputcsv($file, $data);
        $i++;
    }
    fclose($file);

    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");
    header("Content-Type: text/html");

    readfile($filename);
    unlink($filename);
    exit();
?>
