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
                            <th>CS No</th>
                            <th>RFQ No.</th>
                            <th>CS Date</th>
                            <th>Project Type</th>
                            <th>Project</th>
                            <th>Sub Project</th>
                            <th>Organisation</th>
                            <th>No. Of Quote</th>
							             
                            
                           
                            
                            <th>Rechecked By</th>
                            <th>CS Type</th>
                             <th>Last Approval Date</th>
                              <th>Operations</th>
                                                 
                                                

                                            </tr> 

		</thead> 
    <tbody>
		<?php
			
            $prsn_id = $_SESSION['ERP_SESS_ID'];   			
				
          
          
          $result = "SELECT * FROM (SELECT x.`id`, x.`rfq_no`, x.`created_on`, x.`prj_id`,x.`sp_id`, x.`rfq_status`,y.`pname`, a.`prj_type` as ptype, c.`act_status`,c.`remark`,d.`spname`, e.`fullname`, o.`id` as o_id, o.`organisation`, b.`apprval_flag`, b.`canceled_flag`, b.`apprvl_flag_dt` FROM `prj_rfq` x, `prj_cs_approval` b, `prj_project` y,`mstr_rate_rqst_type` a, (SELECT `act_status`,`remark`, `rfq_no` FROM `prj_cs_approval_msg` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_cs_approval_msg` GROUP BY `rfq_no`)) c,`mstr_emp` e, `prj_subproject` d, `prj_organisation` o WHERE b.`prjct_id`=y.`id`  AND b.`rechecked_flag`='1' AND b.`canceled_flag` = '0' AND x.`rfq_no`=b.`rfq_no` AND x.`prj_type`= a.`id` AND c.`rfq_no` = x.`rfq_no`  AND x.`sp_id`=d.`id` AND x.`maker_id`= e.`id` AND y.`ptype_org`=o.`id` AND b.`raised_by_id` = '$prsn_id') as nt ORDER BY nt.`id` DESC";

				$res = mysqli_query($con, $result);

				if (mysqli_num_rows($res) > 0) {

					$m = 1;

					while ($fetch = mysqli_fetch_object($res)) {

          


          $pendWith = statuswithother($con, 'prj_cs_approval_msg','rfq_no', $fetch->rfq_no, $fetch->act_status ,'prsn_id');

                         
                   
                    
		?>

			<tr>
				<td><?php echo $m; ?></td>
                  <td><?php echo $fetch->id; ?></td>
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
				  
                  
                 
                 <td><?php echo $pendWith;?></td>
   
    <td><?php echo $fetch->rfq_status; ?></td>
                  <td><?php if($fetch->canceled_flag != 1){ echo date('d/m/Y', strtotime($fetch->apprvl_flag_dt));}else{ echo date('d/m/Y', strtotime($fetch->canceled_dt));} ?></td>
                  <td><a href="../purchase/panel/cs_rqst_viewcs.php?rfq_no=<?php echo $fetch->rfq_no; ?>&prj_id=<?php echo $fetch->prj_id;?>&pg=pend_aprvl" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a></td>

                </tr>
		<?php  $m++;} }  else { ?>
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