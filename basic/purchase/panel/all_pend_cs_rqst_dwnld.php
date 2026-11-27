<?php
$filename = 'all_pend_cs_rqst_dwnld.csv';
header("Content-Description: File Transfer");
 header("Content-Disposition: attachment; filename=" . $filename);
 header("Content-Type: application/csv");
 header("Content-Type: text/html");
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');

  

    $url = "purchase/panel/comparison_statement_rqst.php";   
    $menuid = getMenuById($con, $url);
    
    $sessionid = $_SESSION['ERP_SESS_ID'];
    
    $maintable = "prj_cs_approval_msg"; 
    
    $file = fopen($filename, 'w');
    
    
    $column_headers = array("Sl.No", "RFQ No.","Requested Date", "Project Type", "Project","Sub Project","Organisation", "No of Quotations","Requested By", "Status","Pending With","RFQ Status","Date");
    
    
    fputcsv($file, $column_headers);
    $rf_qry = mysqli_query($con,"SELECT * FROM `prj_cs_approval`");                                       
        while($mtrl=mysqli_fetch_object($rf_qry)){ 

                $rfq_no_ref[] = $mtrl->rfq_no;
                $rfrn = implode(",",$rfq_no_ref);
            } 

    if($_GET['tab_pane']=="1"){
    //$query = "SELECT x.*,y.`pname`,d.`spname`, a.`prj_type` as ptype,e.`fullname`, o.`id` as o_id, o.`organisation` FROM `prj_rfq` x, `prj_project` y, `mstr_rate_rqst_type` a,`mstr_emp` e, `prj_subproject` d, `prj_organisation` o WHERE x.`prj_id`=y.`id`  AND y.`id`=d.`pid` AND x.`prj_type`= a.`id` AND x.`maker_id`= e.`id`AND y.`ptype_org`=o.`id` GROUP BY x.`id`";
    $query = "SELECT * FROM (SELECT x.`id`, x.`rfq_no`, x.`created_on`, x.`prj_id`, x.`rfq_status`, y.`pname`, a.`prj_type` as ptype, b.`rechecked_flag`, b.`hold_flag`, b.`canceled_flag`, b.`apprval_flag`, b.`canceled_dt`, b.`canceled_by`, b.`apprvl_flag_dt`, b.`raised_by_id`, b.`status` as csStatus, c.`remark`, c.`act_status`,d.`spname`, e.`fullname`, o.`id` as o_id, o.`organisation` FROM `prj_cs_approval` b, `prj_project` y, `prj_rfq` x, `mstr_rate_rqst_type` a, (SELECT `act_status`,`remark`, `rfq_no` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c,`mstr_emp` e, `prj_subproject` d, `prj_organisation` o WHERE b.`prjct_id`=y.`id` AND x.`rfq_no`=b.`rfq_no` AND x.`prj_type`= a.`id` AND x.`sp_id`=d.`id` AND x.`maker_id`= e.`id` AND c.`rfq_no` = x.`rfq_no` AND y.`ptype_org`=o.`id` AND b.`canceled_flag` = '0' AND b.`rechecked_flag` = '0') as pt WHERE 1 GROUP BY pt.`id`";

} 




  



    
               
               
    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {       
        $Error_message = "NO RECORDS FOUND.";
    }else{       
        $i = 1;
        while ($fetch = mysqli_fetch_object($result)) {

            $cntqry = mysqli_query($con, "SELECT `id` FROM prj_cs_quotation WHERE `rfq_no` = " . $fetch->rfq_no);
            $cntftch = mysqli_num_rows($cntqry);
            $cntqry1 = mysqli_query($con, "SELECT `id` FROM prj_cs_approval WHERE `rfq_no` = " . $fetch->rfq_no);
            $cntftch1 = mysqli_num_rows($cntqry1);
            
            $stage_no = $fetch->apprval_flag;
            $status = $fetch->csStatus;
            
          
            
            $approver = checkbutton($con, $menuid, $stage_no, $status,'','','','',$maintable,'rfq_no',$fetch->rfq_no,'prsn_id','act_status');                            
            $approvers_array = explode(",", $approver);   


          
          if (in_array($sessionid, $approvers_array) ) {

            
            if(isset($fetch->apprval_flag)){
                if($fetch->canceled_flag == '1'){



                    $stus = 'Canceled';

                  }
                  else if($fetch->rechecked_flag == '1'){



                    $stus = 'Rechecked';

                  }
                  else if($fetch->hold_flag == '1'){

                      $stus = 'Hold';

                    }

                else{

                    if($fetch->apprval_flag == '0'){



                      $stus = 'Initiated';



                    }

                    else if($fetch->remark==''){

                    if($fetch->apprval_flag == '1'){

                      $stus = 'Checked';

                    }

                    else if($fetch->apprval_flag == '2'){

                      $stus = 'Passed';

                    }
                    else{
                          $stus = 'Final Approved';
                        }
                      }

                    else{

                      $stus =  $fetch->remark;

                    } 

            
  if($fetch->created_on=='0000-00-00 00:00:00'){$created_dt='';}else{$created_dt=date('d/m/Y', strtotime($fetch->created_on));}
  
    

    }

    if(isset($fetch->rechecked_flag)){

      if($fetch->canceled_flag == '0' && $fetch->rechecked_flag == '0'){
     $pendWith = payliststatuswith($con,$menuid,$fetch->apprval_flag,$fetch->csStatus,'','','','',$fetch->raised_by_id);
  } else{
    if($fetch->canceled_flag == '1'){
      $canceler = array();
      array_push($canceler, $fetch->canceled_by);
      $cancelBy = getEmpByName($con, $canceler);
      $pendWith = "Canceled by ".$cancelBy[0];
    }else{
    $pendWith = statuswithother($con, 'prj_cs_approval_msg','rfq_no', $fetch->rfq_no, $fetch->act_status ,'prsn_id');
}
  }

    }
              
            

            if($fetch->canceled_flag == '0'){ $cs_dt = $fetch->apprvl_flag_dt;}else{ $cs_dt = $fetch->canceled_dt;}

           if(($cntftch == 0 || $cntftch1 == 0) && !isset($fetch->reopen)){
          $stus ='Not Initiated Yet';
        }

          }

        
        $data = array(
            $i,
            $fetch->rfq_no,
            $fetch->created_on,
            $fetch->ptype,
            $fetch->pname,
            $fetch->spname,
            $fetch->organisation,
            $cntftch,
            $fetch->fullname,
            $fetch->rfq_status,
            $pendWith,
            $stus,
            $cs_dt
            

        );
    
    
        fputcsv($file, $data);  
        $i++;
          }
       
        }
    }

    fclose($file);
   
    readfile($filename);
    unlink($filename);
    exit();
?>
