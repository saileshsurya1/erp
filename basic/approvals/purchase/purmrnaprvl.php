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
                                                <th>Supplier Name</th>
                                                <th>Organisation</th>
                                                <th>Project</th>
                                               <th>Sub Project</th>
                                                <th>PO No</th>                                              
                                                <th>PR No</th>
                                                <th>Invoice No.</th>
												<th>Godown Name</th>
                                                <th>Arrival Date</th>                                                
                                                <th>Contact No.</th>
                                                <th>MRN No.</th>
                                                <th>MRN Date</th>
                                                <th>MRN Status</th>
                                                <th>Pending With</th>
                                                <th>Responsible Person</th>
                                                <th>Operations</th>  
                                          </tr>                                               
		</thead> 
    <tbody>
		<?php
			
             $todte = strtotime('2023-12-16 00:00:00'); 			
			
            $result = "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id`, d.`pname`, e.`spname`, b.`unique_id` as trnId, b.`invc_dte` FROM `prj_mrn` x LEFT JOIN `prj_inventory` y ON x.`godwn_id` = y.`id` LEFT JOIN `prj_supplier` z ON x.`suplr_name_id` = z.`id` LEFT JOIN `mstr_emp` a  ON a.`id` = x.`rspnb_prsn_id` LEFT JOIN `prj_dispatch` b ON b.`ordr_dte` = x.`ordr_dt` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` LEFT JOIN `prj_organisation` c ON b.`org_name_id` = c.`id` LEFT JOIN `prj_project` d ON d.`id` = b.`prj_id` LEFT JOIN `prj_subproject` e ON e.`id` = b.`sp_id` WHERE x.`mrn_status`='2' AND x.`status`='1' AND x.`final_approve` NOT IN ('3','1','6','4')"; 
            

            $res = mysqli_query($con,$result);

				if (mysqli_num_rows($res) > 0){
				    $url = "purchase/panel/mngmrn.php";
                    $menuid = getMenuById($con, $url);

                    $sessionid = $_SESSION['ERP_SESS_ID'];

                    $maintable = "prj_mrn_updates";


                    
					$i = 1;
					while ($fetchp = mysqli_fetch_object($res)) {
					$stage_no = $fetchp->apprval_flag;

                    $status = $fetchp->final_approve;

                    $project_id=$fetchp->prj_id;
                    $subproject_id=$fetchp->sp_id;
                    $dept_id=getdeptid($con,$fetchp->createdby_id);
                     $request_amount='';
                    $pendWith ='';
                    //$approver = checkbutton($con, $menuid,$stage_no,$status,$project_id,$subproject_id,$dept_id,$request_amount,$maintable,'unique_id',$fetchp->id,'updt_by_id','act_status',$fetchp->createdby_id);
                    if($status==4){
                
                $result4 = mysqli_query($con, "SELECT `prsn_id` FROM $maintable WHERE `quote_no` = ".$fetchp->id." ORDER BY `id` DESC LIMIT 1");
$fetch4 = mysqli_fetch_object($result4);
               $approvers_array = array($fetch4->prsn_id); 
            }else{
                     
                     
                    
                    $approver = checkbutton($con, $menuid,$stage_no,$status,$project_id,$subproject_id,$dept_id,$request_amount,$maintable,'quote_no',$fetchp->id,'prsn_id','act_status',$fetchp->maker_id,'mrn_status');

                    $approvers_array = explode(",", $approver);


            }

                    $approvers_array = explode(",", $approver);



    if(($fetchp->mrn_status == '2' || $fetchp->mrn_status == '3')  && ($fetchp->hold_flag == '0') && ($fetchp->final_approve == '0' || $fetchp->final_approve == '2')){


               // if (in_array($sessionid, $approvers_array)) { 
                                           
                                           
            $pr_no = array();
              $po_no = array();
              $po_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE y.`ref_inv_no` = '$fetchp->inv_no' AND x.`suplr_name_id` = '$fetchp->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$fetchp->unique_id' AND x.`status` = '1' AND y.`dispatched_qty_pr` <> '' GROUP BY y.`pr_no`");
                while ($ft_po = mysqli_fetch_object($po_qry)){
                    array_push($pr_no, $ft_po->pr_no);
                    array_push($po_no, $ft_po->ref_po_no);
                } 
                if($fetchp->mrn_status == '0' ){ $mrn_no = 'NA';} else { $mrn_no = $fetchp->mrn_no; } 
                if($fetchp->mrn_dte == '0000-00-00'){ $dt = 'NA';} else{ $dt = date("d/m/Y", strtotime($fetchp->mrn_dte));} 

         if(($fetchp->mrn_status == '2')  && ($fetchp->hold_flag == '0') && ($fetchp->final_approve == '0' || $fetchp->final_approve == '2')){
     
     //$pendWith = payliststatuswith($con,$menuid,$stage_no,$status,$project_id,$subproject_id,$dept_id,$request_amount,$fetchp->createdby_id, $maintable, "unique_id", "updt_by_id", "act_status", "", $fetchp->id);
     $pendWith = payliststatuswith($con, $menuid, $stage_no, $status, $project_id, $subproject_id, $dept_id, $request_amount, $fetchp->createdby_id, $maintable, 'unique_id', 'updt_by_id', 'act_status', $fetchp->id, $fetchp->id, 'mrn_status');
     
  } else{
      $pendWith = statuswithother($con,$maintable,'unique_id',$fetchp->id,$status,"updt_by_id");
      
  }
  
  
		?>

			<tr> 
    <td><?php echo $i; ?></td> 
    <td><?php echo $fetchp->supplier_name; ?></td>
    <td><?php echo $fetchp->organisation; ?></td>
    <td><?php echo $fetchp->pname; ?></td>
    <td><?php echo $fetchp->spname; ?></td>
    <td><?php echo implode("<br />", $po_no);?></td>
    <td><?php echo implode("<br />", $pr_no);?></td>
    <td><?php echo $fetchp->inv_no; ?></td>
	<td><?php echo $fetchp->inventory_name; ?></td>
    <td><?php echo date('d/m/Y', strtotime($fetchp->arrival_dte)); ?></td>
    
    <td><?php echo $fetchp->dispatch_cntact_no; ?></td>
    
    
    <td><?php echo $fetchp->mrn_no; ?></td>
    <td><?php echo $dt; ?></td>
     <td><?php if($fetchp->hold_flag != '0'){
                      echo '<span class="badgehold" style="--bg-clr: #ffc10766;--font-clr-white-rglr:#6f550a;">Hold</span>';
                    }
                else{ 
                     if($fetchp->remark == ''){
                      echo '<span class="badgepending" style="--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;">Submitted</span>';
                      }
                    else{

                      echo '<span class="badgeapproved" style="--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;">'. $fetchp->remark .'</span>';

                    }
    }
     
      
 ?></td> 

 <td><?php echo $pendWith;?></td>
 <td><?php echo $fetchp->fullname;?></td>

                                                
    <td nowrap class="text-center">

        <?php $openurl = "'".SITE_URL."/basic/purchase/panel/addmrn.php?id=". $fetchp->id ."&u_id=". $fetchp->unique_id ."&mrn_status=". $fetchp->mrn_status."','Update MRN','980','600'";?>

              
      <a onClick="PopupCenter(<?php echo $openurl;?>)" style="text-decoration:none;" class="btn btn-primary btn-xs">View</a>
                
    </td>
  </tr> 
		<?php $i++;} } } else { ?>
			<tr align='center'>
				<td colspan="14">No Records Found</td>
			</tr>
		<?php } ?>
		</tbody>
	</table>
</div>
<script type="text/javascript"> 
function PopupCenter(url, title, w, h) {
  var userAgent = navigator.userAgent,
      mobile = function() {
        return /\b(iPhone|iP[ao]d)/.test(userAgent) ||
          /\b(iP[ao]d)/.test(userAgent) ||
          /Android/i.test(userAgent) ||
          /Mobile/i.test(userAgent);
      },
      screenX = typeof window.screenX != 'undefined' ? window.screenX : window.screenLeft,
      screenY = typeof window.screenY != 'undefined' ? window.screenY : window.screenTop,
      outerWidth = typeof window.outerWidth != 'undefined' ? window.outerWidth : document.documentElement.clientWidth,
      outerHeight = typeof window.outerHeight != 'undefined' ? window.outerHeight : document.documentElement.clientHeight - 22,
      targetWidth = mobile() ? null : w,
      targetHeight = mobile() ? null : h,
      V = screenX < 0 ? window.screen.width + screenX : screenX,
      left = parseInt(V + (outerWidth - targetWidth) / 2, 10),
      right = parseInt(screenY + (outerHeight - targetHeight) / 2.5, 10),
      features = [];
  if (targetWidth !== null) {
    features.push('width=' + targetWidth);
  }
  if (targetHeight !== null) {
    features.push('height=' + targetHeight);
  }
  features.push('left=' + left);
  features.push('top=' + right);
  features.push('scrollbars=0');

  var newWindow = window.open(url, title, features.join(','));

  if (window.focus) {
    newWindow.focus();
  }

  return newWindow;
}
$(document).ready(function () {
            $('table#searchings').DataTable();
        });
</script>