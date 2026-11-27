<?php
    require_once('../../config.php');
    $filename = 'Expense_objection_List_All.csv';
    $file = fopen($filename, 'w');
    function getdateformat($con){ // get currency form dynamic table
      $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");
      $getdate = mysqli_fetch_assoc($getdateformatdetails);
      return $getdate['value'];
    }
    $column_headers = array("Sl.No.", "Reference No.","Expense date","Expense Sheet Number","Expense For","Total Amount","Project Name","Sub Project Name","Organization Name","Rechecked By","Created By","Created on","Approval Status Details");
    fputcsv($file, $column_headers);
    $query = $_GET['query'];
    $result= mysqli_query($con,$query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) 
    {
        $Error_message = "NO RECORDS FOUND.";
    }
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)){
        $empname=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
        $fetchempname=mysqli_fetch_object($empname);

        $qry = mysqli_query($con,"SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
        $res = mysqli_fetch_object($qry);
        if(mysqli_num_rows($qry) > 0){
            $prj_co = $res->fullname;
        }else{
            $qry = mysqli_query($con,"SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
            $res = mysqli_fetch_object($qry);
            $prj_co = $res->emp_name;
        }
        $expfordetail=mysqli_query($con,"SELECT * FROM mstr_emp_type WHERE emp_id='$fetch->employee_name'");
        $mstrdata=mysqli_fetch_object($expfordetail);
        $emp_type=$mstrdata->emp_type; 
        $prj_co=$mstrdata->prj_co; 
        $dept_head=$mstrdata->dept_head;

        $approvalStatus = '';
        if ($fetch->is_new=='1') {
            $sql=mysqli_query($con,"SELECT * FROM exp_journal_approval_new WHERE `jrnl_id`='$fetch->id' AND  `action`='Recheck' ORDER BY `id` DESC");
            $fetchqapprv=mysqli_fetch_object($sql);
            if($fetch->finl_aprvl=='3'){
                $approvalStatus = "Rechecked";
            }
            $rechekby = $fetchqapprv->aprvl_id;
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
            if($fetch->finl_aprvl=='3'){
                $approvalStatus = "Rechecked";
            }
            $rejsql=mysqli_query($con,"SELECT * FROM exp_journal_approval_rej WHERE journal_id='$fetch->id'");
            $fetchqrej=mysqli_fetch_object($rejsql);

            if($fetchqrej->pro_co_status=='3'){
                $rechekby = $fetchqrej->pro_co_id;
            }
            if($fetchqrej->depthd_status=='3'){
                $rechekby = $fetchqrej->depthd_id;
            }
            if($fetchqrej->comm_emp_status=='3'){
                $rechekby = $fetchqrej->comm_emp_id;
            }
            if($fetchqrej->comm_hd_status=='3'){
                $rechekby = $fetchqrej->comm_hd_id;
            }
            if($fetchqrej->fin_emp_status=='3'){
                $rechekby = $fetchqrej->fin_emp_id;
            }
            if($fetchqrej->fin_hd_status=='3'){
                $rechekby = $fetchqrej->fin_hd_id;
            }
        }
        $recksqlqwerty=mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE id='$rechekby'");
        $rekfetchqwerty=mysqli_fetch_object($recksqlqwerty);
        $rechekpers = $rekfetchqwerty->fullname;
        $datefomat = getdateformat($con); //D-M-Y
        $expdts = date($datefomat, strtotime($fetch->dt));
        $crtdts = date($datefomat, strtotime($fetch->created_on));
        $data = array($i, $fetch->ref_no,$expdts,$fetch->shtno,$fetch->fullname,$fetch->total_amount,$fetch->pname,$fetch->spname,$fetch->orgname,$rechekpers, $fetchempname->fullname, $crtdts,$approvalStatus);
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
