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
                                                <th>PO No</th>                                              
                                                <th>PR No</th>
                                                <th>Invoice No.</th>
												                        <th>Godown Name</th>
                                                <th>Arrival Date</th>                                                
                                                <th>Contact No.</th>
                                                <th>MRN No.</th>
                                                <th>MRN Date</th>                                                
                                                <th>Pending With</th>
                                                <th>Responsible Person</th>
                                                <th>Operations</th>  
                                          </tr>                                               
		</thead> 
    <tbody>
		<?php
			
             $todte = strtotime('2023-12-16 00:00:00'); 			
			
            $sessionid = $_SESSION['ERP_SESS_ID'];
            
            $result = "SELECT x.*, y.`inventory_name`, z.`supplier_name`, a.`fullname`, c.`organisation`, y.`godown_keeper`, y.`godown_mngr`, y.`godown_incharge`, b.`org_name_id`, b.`prj_id`, b.`sp_id` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z, `mstr_emp` a, `prj_dispatch` b, `prj_organisation` c WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`status`='1' AND x.`mrn_status` IN ('1') AND a.`id` = x.`rspnb_prsn_id` AND b.`ordr_dte` = x.`ordr_dt` AND b.`org_name_id` = c.`id` AND x.`suplr_name_id` = b.`suplr_name_id` AND b.`inv_no`= x.`inv_no` AND (((y.`godown_keeper` = '$sessionid' OR y.`godown_mngr` = '$sessionid' OR y.`godown_incharge` = '$sessionid') AND x.`created_on` < '2023-12-16') OR (x.`rspnb_prsn_id` = '$sessionid' AND x.`created_on` > '2023-12-16'))";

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
                    
                                           
                                           
            $pr_no = array();
              $po_no = array();
              $po_qry = mysqli_query($con, "SELECT y.`pr_no`, y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE y.`ref_inv_no` = '$fetchp->inv_no' AND x.`suplr_name_id` = '$fetchp->suplr_name_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$fetchp->unique_id' AND x.`status` = '1' AND y.`dispatched_qty_pr` <> '' GROUP BY y.`pr_no`");
                while ($ft_po = mysqli_fetch_object($po_qry)){
                    array_push($pr_no, $ft_po->pr_no);
                    array_push($po_no, $ft_po->ref_po_no);
                } 
                if($fetchp->mrn_status == '0' ){ $mrn_no = 'NA';} else { $mrn_no = $fetchp->mrn_no; } 
                if($fetchp->mrn_dte == '0000-00-00'){ $dt = 'NA';} else{ $dt = date("d/m/Y", strtotime($fetchp->mrn_dte));} 

         
  $pendWith = statuswithother($con,$maintable,'unique_id',$fetchp->id,$fetchp->final_approve,"updt_by_id");
  
		?>

			<tr> 
    <td><?php echo $i; ?></td> 
    <td><?php echo $fetchp->supplier_name; ?></td>
    <td><?php echo $fetchp->organisation; ?></td>
    <td><?php echo implode("<br />", $po_no);?></td>
    <td><?php echo implode("<br />", $pr_no);?></td>
    <td><?php echo $fetchp->inv_no; ?></td>
	<td><?php echo $fetchp->inventory_name; ?></td>
    <td><?php echo date('d/m/Y', strtotime($fetchp->arrival_dte)); ?></td>
    
    <td><?php echo $fetchp->dispatch_cntact_no; ?></td>
    
    
    <td><?php echo $fetchp->mrn_no; ?></td>
    <td><?php echo $dt; ?></td>
     

 <td><?php echo $pendWith;?></td>
 <td><?php echo $fetchp->fullname;?></td>

                                                
    <td nowrap class="text-center">

        <?php $openurl = "'".SITE_URL."/basic/purchase/panel/addmrn.php?id=". $fetchp->id ."&u_id=". $fetchp->unique_id ."&mrn_status=". $fetchp->mrn_status."','Update MRN','980','600'";?>

              
      <a onClick="PopupCenter(<?php echo $openurl;?>)" style="text-decoration:none;" class="btn btn-primary btn-xs">Edit</a>
                
    </td>
  </tr> 
		<?php $i++;} }  else { ?>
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