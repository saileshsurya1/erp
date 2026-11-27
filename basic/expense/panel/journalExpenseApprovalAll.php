<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    $filename = 'journal_expense_approvalAll.csv';
    $file = fopen($filename, 'w');
    $column_headers = array("Sl.No.", "Ref No.", "Entered By Empcode", "Employee Type", "Project Coordinator",  "Organisation","Project Name","Message","Expense For Employee Code","Department Head","Bill Milestone","Expense Date", "Expense Sheet No.", "Expense For", "Total amount", "Created By", "Created On", "Status Details");
    fputcsv($file, $column_headers);
    $sessionid = $_GET['empid'];
    $srchqry="";
    
    if (($_GET['from_date'] != '' || $_GET['to_date'] != ''|| $_GET['rqst_fr'] != '' || $_GET['rqst_by'] != '' || $_GET['req_no'] != '' || $_GET['shtno'] != '' || $_GET['searchTamnt'] != '' || $_GET['altbsurch'] != ''))  {  
        $rqst_fr = mysqli_real_escape_string($con, $_GET['rqst_fr']);           
        $rqst_by = mysqli_real_escape_string($con, $_GET['rqst_by']); 
        $req_no = mysqli_real_escape_string($con, $_GET['req_no']);
        $shtno = mysqli_real_escape_string($con, $_GET['shtno']); 
        $total_amount = mysqli_real_escape_string($con, $_GET['searchTamnt']);  
        $altbsurch = mysqli_real_escape_string($con, $_GET['altbsurch']);

    if (isset($_GET['from_date']) && isset($_GET['to_date']) && $_GET['from_date'] != '' && $_GET['to_date'] != '') {
        $from_date = date("Y-m-d", strtotime($_GET['from_date']));
        $to_date = date("Y-m-d", strtotime($_GET['to_date']));
        $srchqry = " AND CAST(x.`created_on` AS DATE) BETWEEN '$from_date' AND '$to_date'";
    } 
     
    if (isset($_GET['rqst_fr']) && $_GET['rqst_fr'] != '') {        
        $rqst_fr = mysqli_real_escape_string($con, $_GET['rqst_fr']);
        $srchqry = " AND x.`employee_name` = '$rqst_fr'";
    }
    if (isset($_GET['rqst_by']) && $_GET['rqst_by'] != '') {
      echo  $rqst_by = mysqli_real_escape_string($con, $_GET['rqst_by']);
        $srchqry = " AND x.`entered_by` = '$rqst_by'";
    }
    if (isset($_GET['req_no']) && $_GET['req_no'] != '') {
        $req_no = mysqli_real_escape_string($con, $_GET['req_no']);
        $srchqry = " AND x.`ref_no` = '$req_no'";
    }
    if (isset($_GET['shtno']) && $_GET['shtno'] != '') {
        $shtno = mysqli_real_escape_string($con, $_GET['shtno']);        
        $srchqry = " AND x.`shtno` = '$shtno'";
    }
    if (isset($_GET['searchTamnt']) && $_GET['searchTamnt'] != '') {
        $total_amount = mysqli_real_escape_string($con, $_GET['searchTamnt']);      
        $srchqry = " AND x.`total_amount` = '$total_amount'";
    }

    $query = " AND (x.created_on LIKE '%" . $altbsurch . "%' OR x.created_on LIKE '%" . $altbsurch .
  "%' OR x.employee_name LIKE '%" . $altbsurch . "%' OR x.shtno LIKE '%" . $altbsurch . "%' OR x.total_amount LIKE '%" . $altbsurch . "%' OR x.entered_by LIKE '%" . $altbsurch . "%' OR x.ref_no LIKE '%" . $altbsurch ."%')";

    $query1 =  "SELECT x.* FROM `exp_journal_entry` x JOIN `exp_journal_approval` y ON x.`id` = y.`journal_id` JOIN `mstr_emp_type` z ON x.`employee_name` = z.`emp_id` WHERE x.`status` = '1' ".$srchqry." AND z.`status` = '1' AND ((y.`pro_co_status` = '0' AND $sessionid = z.`prj_co`) OR (y.`depthd_status` = '0' AND y.`pro_co_status` = '1' AND $sessionid = z.`dept_head`) ".$adtn.")  $query ORDER BY x.`id` DESC";
    $result = mysqli_query($con, $query1);

    }else{

    $query1 = "SELECT x.* FROM `exp_journal_entry` x JOIN `exp_journal_approval` y ON x.`id` = y.`journal_id` JOIN `mstr_emp_type` z ON x.`employee_name` = z.`emp_id` WHERE x.`status` = '1' ".$srchqry." AND z.`status` = '1' AND ((y.`pro_co_status` = '0' AND $sessionid = z.`prj_co`) OR (y.`depthd_status` = '0' AND y.`pro_co_status` = '1' AND $sessionid = z.`dept_head`) ".$adtn.")  $query ORDER BY x.`id` DESC";
    $result = mysqli_query($con, $query1);
}

    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {
            $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` where id='$sessionid' and status='1'");
            $fetchqwerty=mysqli_fetch_object($sqlqwerty);
        
        $statusDetails = '';
        $expfordetail=mysqli_query($con,"SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");        
                   $mstrdata=mysqli_fetch_object($expfordetail);
                   $emp_type=$mstrdata->emp_type; 
                   $prj_co=$mstrdata->prj_co; 
                   $dept_head=$mstrdata->dept_head;
                  if ($fetch->is_new=='1') {
                    $sql=mysqli_query($con,"SELECT * FROM exp_journal_approval_new WHERE jrnl_id='$fetch->id' ORDER BY `id` DESC");
                    $fetchqapprv=mysqli_fetch_object($sql);
                    if ($emp_type=="0") {
                      $sqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                      $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                      $frstapprvrid = $fetchqwerty->id;
                      $frstapprvr = $fetchqwerty->fullname;
                      $secsqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                      $secfetchqwerty=mysqli_fetch_object($secsqlqwerty);
                      $sectapprvrid = $secfetchqwerty->id;
                      $sectapprvr = $secfetchqwerty->fullname;
                    }else{
                      $secsqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                      $secfetchqwerty=mysqli_fetch_object($secsqlqwerty);
                      $sectapprvrid = $secfetchqwerty->id;
                      $sectapprvr = $secfetchqwerty->fullname;
                    }                   
                    if ($fetchqapprv->aprvl_stg=="0" && $emp_type=="0" && $fetch->finl_aprvl=='0') {
                        $statusDetails .= 'Pending with ' . $frstapprvr;
                    }
                    if ($fetchqapprv->aprvl_stg=="1" && $emp_type=="0" && $fetch->finl_aprvl=='0') {                      
                        $statusDetails .= 'Pending with'. $sectapprvr;                      
                    }
                    if ($fetchqapprv->aprvl_stg=="0" && $emp_type=="1" && $fetch->finl_aprvl=='0') {
                        $statusDetails .= 'Pending with'. $sectapprvr;   
                    }
                    if ($fetchqapprv->aprvl_stg=="1" && $emp_type=="1" && $fetch->finl_aprvl=='0') {
                        $statusDetails .= 'Pending with '. $sectapprvr; 
                    }
                    if ($fetchqapprv->aprvl_stg=="2" && $fetch->finl_aprvl=='0') {
                        $statusDetails .= 'Pending with Sasmita Pradhan';
                    }
                    if($fetch->finl_aprvl=='1'){
                        $statusDetails .= 'Approved';
                    }else if($fetch->finl_aprvl=='2'){
                        $statusDetails .= 'Cancelled';
                    }else if($fetch->finl_aprvl=='3'){
                        $statusDetails .= 'Rechecked';
                    }
                  }else{                    
                  $sql=mysqli_query($con,"SELECT * FROM exp_journal_approval WHERE journal_id='$fetch->id'");
                  $fetchqapprv=mysqli_fetch_object($sql);
                    if ($emp_type=="0") {
                      $sqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$prj_co'");
                      $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                      $frstapprvrid = $fetchqwerty->id;
                      $frstapprvr = $fetchqwerty->fullname;
                      $secsqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                      $secfetchqwerty=mysqli_fetch_object($secsqlqwerty);
                      $sectapprvrid = $secfetchqwerty->id;
                      $sectapprvr = $secfetchqwerty->fullname;

                    }else{
                      $secsqlqwerty=mysqli_query($con,"SELECT `id`,`fullname` FROM `mstr_emp` WHERE id='$dept_head'");
                      $secfetchqwerty=mysqli_fetch_object($secsqlqwerty);
                      $sectapprvrid = $secfetchqwerty->id;
                      $sectapprvr = $secfetchqwerty->fullname;
                    }

                    if($emp_type=="0" && $fetchqapprv->pro_co_status=="0" && $fetch->finl_aprvl=='0'){
                        $statusDetails .= 'Pending with '. $frstapprvr;                      
                    }
                    if($emp_type=="0" && $fetchqapprv->pro_co_status=="1" && $fetchqapprv->depthd_status=="0" && $fetch->finl_aprvl=='0'){
                        $statusDetails .= 'Pending with'. $sectapprvr;                      
                    }

                    if($emp_type=="1" && $fetchqapprv->depthd_status=="0" && $fetch->finl_aprvl=='0'){ 
                        $statusDetails .= 'Pending with'.$sectapprvr;                      
                    }
                    if($fetchqapprv->depthd_status=="1" && $fetchqapprv->comm_emp_status=="0" && $fetch->finl_aprvl=='0'){ 
                        $statusDetails .= 'Pending with Sasmita Pradhan';

                    }
                    if($fetch->finl_aprvl=='1'){
                        $statusDetails .= 'Approved';
                    }else if($fetch->finl_aprvl=='2'){
                    $statusDetails .= 'Cancelled';
                    }else if($fetch->finl_aprvl=='3'){
                    $statusDetails .= 'Rechecked';
                    }
                  }  
                $qry = mysqli_query($con,"SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
                $res = mysqli_fetch_object($qry);
                if(mysqli_num_rows($qry) > 0){
                $prj_cor = $res->fullname;
                }else{
                $qry = mysqli_query($con,"SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
                $res = mysqli_fetch_object($qry);
                $prj_cor = $res->emp_name;
                }
                $empname=mysqli_query($con,"select fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
                $fetchempname=mysqli_fetch_object($empname); 

                if(isset($_GET['empid'])){
                    $orgisatn=$fetch->organisation;
                    if($orgisatn!='' || $orgisatn!=0){
                      $orgnm=mysqli_query($con,"select * from prj_organisation where `status`='1' and id='$orgisatn'");
                      $orgdetl=mysqli_fetch_object($orgnm);
                      $orgname = $orgdetl->organisation;
                      
                    }else{
                        $orgname = "N/A";
                    }
                  }
                  
                  if(isset($_GET['empid'])) { 
                    $projectid=$fetch->project;
                    $sqlprojnm=mysqli_query($con,"select pname,id from `prj_project` where id='$projectid' and status='1'");
                    $fetchprojnm=mysqli_fetch_object($sqlprojnm); 
                    $pname = $fetchprojnm->pname;
                  } 

                  if(isset($_GET['empid'])) {
                    if($dept_head!=0)
                    {
                     $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$dept_head'");
                      $deptheadname=mysqli_fetch_object($sqlqwerty);
                      $dept_headnm = $deptheadname->fullname;
                    }else{
                      $dept_headnm="NA";
                    }
                }

                $qry = mysqli_query($con,"SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
                $res = mysqli_fetch_object($qry);
                if(mysqli_num_rows($qry) > 0){
                $prj_cor = $res->fullname;
                }else{
                $qry = mysqli_query($con,"SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
                $res = mysqli_fetch_object($qry);
                $prj_cor = $res->emp_name;
                }
                $empname=mysqli_query($con,"select fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
                $fetchempname=mysqli_fetch_object($empname); 

        $data = array(
            $i,
            $fetch->ref_no,
            $fetch->entered_by_empcode,
            $mstrdata->emp_type,
            $mstrdata->prj_co,
            $orgdetl->organisation,
            $fetchprojnm->pname,
            $fetch->msg,
            $fetch->enteredfor_empcode,
            $dept_headnm,
            $fetch->billing_milestone,
            $fetch->dt,
            $fetch->shtno,
            $prj_cor,
            $fetch->total_amount,
            $fetchempname->fullname,                    
            $fetch->created_on,
            $statusDetails
        );

        
        fputcsv($file, $data);  
        $i++;
    }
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
