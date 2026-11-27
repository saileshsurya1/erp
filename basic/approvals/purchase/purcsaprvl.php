<?php require_once('../../config.php'); ?>
<?php include_once('../../approvalmatrixfunction.php');?>
<?php session_start(); ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet">



<div class="table-responsive">
  <table class="table table-striped table-bordered" id="searchings">
    <thead>
			<tr class="bg-dark"> 

                                             <th>Sl. No</th>
                           
                            <th>RFQ No.</th>
                            <th>CS Date</th>
                            <th>Project Type</th>
                            <th>Project</th>
                            <th>Sub Project</th>
                            <th>Organisation</th>
                            <th>No. Of Quote</th>
							             
                            
                           
                            
                            <th>Pending With</th>
                            <th>Remark</th>
                            <th>CS Type</th>
                             <th>Last Approval Date</th>
                              <th>Operations</th>
                                                 
                                                

                                            </tr> 

		</thead> 
    <tbody>
		<?php
			
            $prsn_id = $_SESSION['ERP_SESS_ID'];   			
				
          $result = "SELECT x.*,y.`pname`, z.`rfq_status`, o.`organisation`,d.`spname` FROM `prj_cs_approval` x, `prj_project` y, `prj_rfq` z,  `prj_organisation` o , `prj_subproject` d WHERE x.`prjct_id`=y.`id` AND z.`rfq_no`=x.`rfq_no` AND y.`ptype_org`=o.`id` AND z.`sp_id`=d.`id` ORDER BY x.`id` DESC";

				$res = mysqli_query($con, $result);

				if (mysqli_num_rows($res) > 0) {

					$m = 1;

					while ($fetch = mysqli_fetch_object($res)) {

          


 

                         
                   
                    if ($fetch->canceled_flag == 0  && $fetch->rechecked_flag == 0) { ?>
                                       <?php $url = "purchase/panel/comparison_statement_rqst.php";
                                       $menuid = getMenuById($con, $url);

                                       $sessionid = $_SESSION['ERP_SESS_ID'];

                                       $reid = $fetch->rfq_no;


                                       $newpp = mysqli_query($con, "SELECT * FROM `prj_cs_approval` WHERE `rfq_no`=" . $reid);



                                       $fets = mysqli_fetch_object($newpp);

                                       $maintable = "prj_cs_approval_msg";

                                    $dept_id=getdeptid($con,$fets->raised_by_id);
                                       $stage_no = $fets->apprval_flag;

                                       $status = $fets->status;

                                       //$approver = checkbutton($con, $menuid, $stage_no, $status, '', '', '', '', $maintable, 'rfq_no', $reid, 'prsn_id', 'act_status', $fets->raised_by_id);

                                       //$approvers_array = explode(",", $approver);
                                       
                                        if($fets->hold_flag==1){
                
                            $result4 = mysqli_query($con, "SELECT `prsn_id`, `act_status` FROM $maintable WHERE `rfq_no` = ".$fets->rfq_no." ORDER BY `id` DESC LIMIT 1");
            $fetch4 = mysqli_fetch_object($result4);
                           $approvers_array = array($fetch4->prsn_id); 
                        }else{
            
                        $approver = checkbutton($con, $menuid, $stage_no, $status, $fets->prj_id, $fets->sp_id, $dept_id, '', $maintable, 'rfq_no', $fets->rfq_no, 'prsn_id', 'act_status', $fets->raised_by_id,'cs_status');                             
                        $approvers_array = explode(",", $approver); 
                        
            
                        }





                                       if (in_array($sessionid, $approvers_array)) { 

						//if(($fetch->canceled_flag != 1 && $fetch->apprval_flag == 1 && ($prsn_id == 82 || $prsn_id==74) ) || ($fetch->canceled_flag != 1 && $fetch->apprval_flag == 2 && ($prsn_id == 16 || $prsn_id==456 || $prsn_id == 6 || $prsn_id == 74) ) || ($fetch->canceled_flag != 1 && $fetch->apprval_flag == 3 && ($prsn_id == 1 || $prsn_id == 12 || $prsn_id==74) ) )    {

  //if($fetch->canceled_flag == '0' && $fetch->rechecked_flag == '0'){
  if(($fetch->rechecked_flag == '0' && $fetch->hold_flag == '0') && ($status == '0' || $status == '2')){
     //$pendWith = payliststatuswith($con,$menuid,$fetch->apprval_flag,$fetch->status,'','','','',$fetch->raised_by_id,'prj_cs_approval_msg','rfq_no', 'prsn_id','act_status','',$fetch->rfq_no);
     $pendWith = payliststatuswith($con, $menuid, $fetch->apprval_flag, $status, $fetch->prj_id, $fetch->sp_id, $dept_id, '', $fetch->raised_by_id, 'prj_cs_approval_msg', 'rfq_no', 'prsn_id', 'act_status', $fetch->rfq_no, $fetch->rfq_no  );
  } else{
    
    $pendWith = statuswithother($con, 'prj_cs_approval_msg','rfq_no', $fetch->rfq_no, $fetch4->act_status ,'prsn_id');
  
  }
  
  $approval_remark = getapprovalremark($con,$menuid,'prj_cs_approval_msg',$fetch->rfq_no,$fetch->apprval_flag, 'rfq_no','act_status','cs_status');
		?>

			<tr>
				<td><?php echo $m; ?></td>
                  
                  <td><?php echo $fetch->rfq_no; ?></td>
                  
                  <td><?php  $date = $fetch->created_on;
                             $dt = new DateTime($date);
                               
                       echo $dt->format('d/m/Y');?></td>
                       <td><?php $rfqqry = mysqli_query($con,"SELECT * from `prj_rfq` where `rfq_no` =".$fetch->rfq_no);

                  $rfqftch = mysqli_fetch_object($rfqqry);
				  $ptypeqry = mysqli_query($con,"SELECT * from `mstr_rate_rqst_type` where `id` =".$rfqftch->prj_type);

                  $ptypeftch = mysqli_fetch_object($ptypeqry);
                  echo $ptypeftch->prj_type; ?></td>
                  <td><?php echo $fetch->pname; ?></td>
                  <td><?php echo $fetch->spname; ?></td>
                   <td><?php echo $fetch->organisation; ?></td>
                  <td><?php $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);

                  $cntftch = mysqli_fetch_object($cntqry);
                  echo $cntftch->num; ?></td>
				  
                  
                 
                 <!-- <td><?php   if($fetch->canceled_flag != '0'){

                    echo 'CANCELED';
                  }
                  else if($fetch->rechecked_flag != '0'){



                    echo 'RECHECKED';

                  }

                  else if($fetch->hold_flag != '0'){

                      echo 'HOLD';

                    }
else{
    if($fetch->apprval_flag == '0'){

      echo 'INITIATED';

    }
    else if($fetch->apprval_flag == '2'){
      echo 'CHECKED';
    }
    else if($fetch->apprval_flag == '3'){
      echo 'PASSED';
    }
    else{
      echo 'APPROVED';
    } }?></td>-->
    <td><?php echo $pendWith;?></td>
    <td><?php echo $approval_remark;?></td>
    <td><?php echo $fetch->rfq_status; ?></td>
                  <td><?php if($fetch->canceled_flag != 1){ echo date('d/m/Y', strtotime($fetch->apprvl_flag_dt));}else{ echo date('d/m/Y', strtotime($fetch->canceled_dt));} ?></td>
                  <td><a href="../purchase/panel/cs_rqst_viewcs.php?rfq_no=<?php echo $fetch->rfq_no; ?>&prj_id=<?php echo $fetch->prjct_id;?>&pg=pend_aprvl" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a></td>

                </tr>
		<?php  $m++;} } } } else { ?>
			<tr align='center'>
				<td colspan="14">No Records Found</td>
			</tr>
		<?php } ?>
		</tbody>
	</table>
</div>
<script>
$(document).ready(function () {
            $('table#searchings').DataTable();
        });
        </script>