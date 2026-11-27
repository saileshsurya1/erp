<?php 
   require_once('../auth.php'); 
   require_once('../config.php');
   error_reporting(E_ERROR | E_PARSE);
   
   $vl = '';
   $orgns = $_REQUEST['vl'];

   $orgid=$_POST['orgid'];
   $to_dt = $_POST['to_dt']; 
   $from_dt = $_POST['from_dt'];


   $empids = $_SESSION['ERP_SESS_ID'];
   $edt = date('Y-m-d');
   
	if($orgid==""){
		$orgstmt1="";
		$orgstmt2="";
		$orgstmt3="";
	}else{
		$orgstmt1="AND org_id=$orgid";
		$orgstmt2="AND a.org_id=$orgid";
		$orgstmt3="AND b.org_id=$orgid";
	}
	$date1 = date("Y-m-d", strtotime($_POST['from_dt']));
	$date2 = date("Y-m-d", strtotime($_POST['to_dt']));  
	$edt = date('Y-m-d');
	$bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));

if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611') {

      if(isset($_POST['from_dt']) && $_POST['from_dt'] !='' && isset($_POST['to_dt']) && $_POST['to_dt'] !=''){
         $date1=$_POST['from_dt'];
         $date2=$_POST['to_dt'];
         $dtstmt="AND DATE(a.invc_dte) BETWEEN '$date1' AND '$date2'";
      }
      else{
         $date1=$bf1year;
         $date2=$edt;	
         $dtstmt="AND 1=1";
      }
    }else{
      if(isset($_POST['from_dt']) && $_POST['from_dt'] !='' && isset($_POST['to_dt']) && $_POST['to_dt'] !=''){
         $date1=$_POST['from_dt'];
         $date2=$_POST['to_dt'];
         $dtstmt="AND DATE(a.challan_dt) BETWEEN '$date1' AND '$date2'";
      }
      else{
         $date1=$bf1year;
         $date2=$edt;	
         $dtstmt="AND 1=1";
      }
    }

   
   if(isset($_POST['updt'])) // Add query
   {  
   	$venidd = $_POST['venidd'];
   	$empid = $_POST['empid'];
   	$descp_finance = $_POST['descp_finance'];
   	$query = mysqli_query($con,"UPDATE `fin_inv_proc_supplier` SET `descp_for_finance`='$descp_finance', `descp_finance_dt`='$edt', `modify_by_finance`='$empids', `status`='3' WHERE id='$venidd'") or die(mysqli_error($con));
   
   	if ($query) {
   		$msg="Assign Successfully.";
   		header( "Location:mngsplrinvproc.php" );
   	}
   }
   ?>
<script>
   $(document).ready(function() {
     $('#pro_id').DataTable({
   		pagingType: "full_numbers",
   		stateSave: true
    	});
   });
			
</script>
<div class="tab-content">


   <div class="tab-pane fade in active" id="pndng">
   
   <form method="post" class="form-inline" action="Supplier_Invoice_Processing_pdfdownload.php?orgid=<?php echo $orgid ?>&date1=<?php echo $_POST['from_dt'];?>&date2=<?php echo $_POST['to_dt'];?>&type=<?php echo "Pending"?>"> 
	<input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right mb-2">
	</form>
	<form method="post" class="form-inline" action="Supplier_Invoice_Processing_excelexport.php?srch_org_id=<?php echo $orgid ?>&date1=<?php echo $_POST['from_dt'];?>&date2=<?php echo $_POST['to_dt'];?>&type=<?php echo "Pending"?>"> 
	<input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right mb-2" >
	</form>

      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12">
            <?php
               //74:sushantm, 72:srimanta, 287:pabitraks, 536:Sasmita Pradhan, 611:Chitta Ranjan Samal //comm exec 
               if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611') { ?>
            <table class="table table-striped" id='pro_id' border=''>
               <thead>
                  <tr class="bg-dark">
                     <th>Sl. No.</th>
                     <th>Supplier</th>
                     <th>Invoice No</th>
                     <th>Invoice Date</th>
                     <th>Organisation</th>
                     <th>Initial</th>
                     <th>Commercial</th>
                     <th>Finance</th>
                     <th>Status</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                     $i=1;
                     $myip=$_SERVER['REMOTE_ADDR'];
                     $result = mysqli_query($con,"SELECT x.*,y.inventory_name,z.supplier_name,a.invc_dte,a.dispatch_date, b.org_id as orgnstn, b.bill_addrss_id as billaddr, c.organisation FROM prj_mrn x,prj_inventory y,prj_supplier z,prj_dispatch a, prj_po_order b, prj_organisation c WHERE x.suplr_name_id = z.id AND x.godwn_id = y.id AND x.inv_no = a.inv_no AND a.ref_unq_id= b.unique_id $dtstmt $orgstmt3 AND b.org_id=c.id AND x.is_supplier_assign='0' AND x.is_cancel=0 AND x.mrn_status='3' AND x.status = '1' GROUP BY x.id ORDER BY x.id DESC");
                     while($fet=mysqli_fetch_object($result)){
                     	$idm = $fet->id;
                     	$supplier_name = $fet->supplier_name;
                     	$challan_no = $fet->inv_no;
                     	$challan_dt = $fet->invc_dte;
                     	$dispatch_dt = $fet->dispatch_date;
                     	$unique_id = $fet->unique_id;
                     	$mrn_dte = $fet->mrn_dte;
                     	$organisation = $fet->organisation;
                     	$stmsg="<strong style='color:orange;'>Pending</strong>";
                     	?>
                  <tr style="background-color:#f5f0f4;">
                     <td><?=$i?></td>
                     <td><?=ucwords(strtolower($supplier_name))?></td>
                     <td><?=$challan_no?></td>
                     <td><?php echo date('d-m-Y', strtotime($challan_dt)); ?></td>
                     <td><?=ucwords(strtolower($organisation))?></td>
                     <td><?php echo date('d-m-Y', strtotime($mrn_dte)); ?></td>
                     <td></td>
                     <td></td>
                     <td><?=$stmsg?></td>
                     <td align="center">
                        <a href="supenvedt.php?mrnid=<?php echo $idm; ?>" class="text-decoration-none">
                        <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa fa-check-square-o" ></i> Assign</button>
                        </a>
                     </td>
                  </tr>
                  <?php $i++; 
                     } ?>
               </tbody>
            </table>
            <?php }else if($empids == '18'){ //18:sisirkumar ?>
            <table class="table table-striped" id='pro_id' border=''>
               <thead>
                  <tr class="bg-dark">
                     <th>Sl. No.</th>
                     <th>Supplier</th>
                     <th>Invoice No</th>
                     <th>Invoice Date</th>
                     <th>Invoice AMOUNT</th>
                     <th>Organisation</th>
                     <th>Initial</th>
                     <th>Commercial</th>
                     <th>Finance</th>
                     <th>Status</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                     $i=1;
                     //$result = mysqli_query($con,"SELECT * FROM fin_inv_proc_supplier WHERE status='2' $orgstmt1 ORDER BY id DESC");
                     $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id WHERE a.status='2' $dtstmt $orgstmt2 ORDER BY a.id DESC"); 
                     while($fet=mysqli_fetch_object($result)){	
                        $totalamt= "SELECT SUM(a.totl) as `total_amount` FROM fin_inv_proc_meterial a 
                        WHERE a.inv_supplier_id=$fet->id
                        ORDER BY a.id DESC";
                        $totalamtqry=mysqli_query($con,$totalamt); 
                        $totalamtsql=mysqli_fetch_object($totalamtqry);
                        $ttlamount = $totalamtsql->total_amount;

                     	$ide = $fet->id;
                     	$suplr_id = $fet->suplr_id;
                     	$challan_no = $fet->challan_no;
                     	$challan_dt = $fet->challan_dt;
                     	//$transit_ref_no = $fet->transit_ref_no;
                     	$dispatch_dt = $fet->dispatch_dt;
                     	$descp_commer_dt = $fet->descp_commer_dt;
                     	$descp_finance_dt = $fet->descp_finance_dt;
                     	$status = $fet->status;
                     	$organisation = $fet->organisation;
                     	$supplier_name = "";
                     	$stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                     	$results = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'"); 
                     	while($fets=mysqli_fetch_object($results)){ $supplier_name = $fets->supplier_name; } ?>
                  <tr style="background-color:#f5f0f4;">
                     <td><?=$i?></td>
                     <td><?=ucwords(strtolower($supplier_name))?></td>
                     <td><?=$challan_no?></td>
                     <td><?php echo date('d-m-Y', strtotime($challan_dt)); ?></td>
                     <td><?php echo $ttlamount; ?></td>
                     <td><?=ucwords(strtolower($organisation))?></td>
                     <td><?php echo date('d-m-Y', strtotime($dispatch_dt)); ?></td>
                     <td><?php echo date('d-m-Y', strtotime($descp_commer_dt)); ?></td>
                     <td></td>
                     <td><?=$stmsg?></td>
                     <td align="center">
                        <a href="supenvedt_fin.php?id=<?php echo $ide; ?>" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Assign</b></a>
                     </td>
                  </tr>
                  <?php $i++; 
                     } ?>
               </tbody>
            </table>
            <?php }
               else{
               	?>
            <div align="center"><strong style="color:red;">! Only for Authorised Users</strong></div>
            <?php
               } ?>
         </div>
      </div>
      <!-- /row-->
   </div>
   <script>
      $(document).ready(function() {
      	$('#pro_ids').DataTable({
      		//pagingType: "full_numbers",
      		//stateSave: true
      	});
      });
   </script>
   <div class="tab-pane fade"  id="cmpltd">
   <form method="post" class="form-inline" action="Supplier_Invoice_Processing_pdfdownload.php?orgid=<?php echo $orgid ?>&date1=<?php echo $_POST['from_dt'];?>&date2=<?php echo $_POST['to_dt'];?>&type=<?php echo "Complete"?>"> 
	<input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
	</form>
	<form method="post" class="form-inline" action="Supplier_Invoice_Processing_excelexport.php?srch_org_id=<?php echo $orgid ?>&date1=<?php echo $_POST['from_dt'];?>&date2=<?php echo $_POST['to_dt'];?>&type=<?php echo "Complete"?>"> 
	<input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
	</form>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12">
            <?php if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611') { ?>
            <table class="table table-bordered" id='pro_ids' border=''>
               <thead>
                  <tr class="bg-dark">
                     <th>Sl. No.</th>
                     <th>Supplier Name</th>
                     <th>Invoice No</th>
                     <th>Invoice Date</th>
                     <th>Organisation</th>
                     <th>Initial</th>
                     <th>Commerce</th>
                     <th>Finance</th>
                     <th>Status</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                     $supplier_name = "";
                     $i=1;
                     $result = mysqli_query($con,"SELECT a.*, b.organisation, c.supplier_name FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id LEFT JOIN prj_supplier c ON a.suplr_id=c.id WHERE (a.status='2' OR a.status='3') $dtstmt $orgstmt2 ORDER BY a.id DESC");  
                     while($fet=mysqli_fetch_object($result)) {
                     	$idq = $fet->id;
                     	$suplr_id = $fet->suplr_id;
                     	$challan_no = $fet->challan_no;
                     	$challan_dt = $fet->challan_dt;
                     	//$transit_ref_no = $fet->transit_ref_no;
                     	$dispatch_dt = $fet->dispatch_dt;
                     	$descp_commer_dt = $fet->descp_commer_dt;
                     	$descp_finance_dt = $fet->descp_finance_dt;
                     	$status = $fet->status;
                     	$organisation = $fet->organisation;
                     	$supplier_name = $fet->supplier_name;
                     	if($status==2)$stsname="<strong style='color:orange;'>Commerce Approved</strong>";
                     	if($status==3)$stsname="<strong style='color:green;'>Approved</strong>";
                     
                     	/*$results = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'"); 
                     	while($fets=mysqli_fetch_object($results)) {
                     		$supplier_name = $fets->supplier_name;
                     	}*/
                     	?>
                  <tr style="background-color:#f5f0f4;">
                     <td><?=$i?></td>
                     <td><?=ucwords(strtolower($supplier_name))?></td>
                     <td><?=$challan_no?></td>
                     <td><?php echo date('d-m-Y', strtotime($challan_dt)); ?></td>
                     <td><?=ucwords(strtolower($organisation))?></td>
                     <td><?php echo date('d-m-Y', strtotime($dispatch_dt)); ?></td>
                     <td><?php echo date('d-m-Y', strtotime($descp_commer_dt)); ?></td>
                     <td>
                        <?php if ($descp_finance_dt != '0000-00-00' && $descp_finance_dt!=NULL && $descp_finance_dt!='') {
                           echo date('d-m-Y', strtotime($descp_finance_dt));
                           }else echo ""; ?>
                     </td>
                     <td align="center"><?=$stsname?></td>
                     <td align="center">
                        <a href="vw_supplier.php?id=<?php echo $idq; ?>&stat=2" class="text-decoration-none">
                        <button type="button" class="btn btn-success btn-xs mb-1"><i class="fa fa-file-text-o" ></i> Details</button>
                        </a>
                     </td>
                  </tr>
                  <?php $i++; } ?>
               </tbody>
            </table>
            <?php } else if($empids == '18') { ?>	
            <table class="table table-striped" id='pro_ids'border=''>
               <thead>
                  <tr class="bg-dark">
                     <th>Sl. No.</th>
                     <th>Supplier</th>
                     <th>Invoice No</th>
                     <th>Invoice Date</th>
                     <th>Invoice AMOUNT</th>
                     <th>Organisation</th>
                     <th>Initial</th>
                     <th>Commercial</th>
                     <th>Finance</th>
                     <th>Status</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                     $i=1;
                     
                     //$result = mysqli_query($con,"SELECT * FROM fin_inv_proc_supplier WHERE status='3' $orgstmt1 ORDER BY descp_finance_dt DESC");
                     $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_inv_proc_supplier a LEFT JOIN prj_organisation b ON a.org_id=b.id WHERE a.status='3' $dtstmt $orgstmt2 ORDER BY a.descp_finance_dt DESC");
                     while($fet=mysqli_fetch_object($result)) {
                        $totalamt= "SELECT SUM(a.totl) as `total_amount` FROM fin_inv_proc_meterial a 
                                    WHERE a.inv_supplier_id=$fet->id
                                    ORDER BY a.id DESC";
                                    $totalamtqry=mysqli_query($con,$totalamt); 
                                    $totalamtsql=mysqli_fetch_object($totalamtqry);
                                    $ttlamount = $totalamtsql->total_amount;
                     $idt = $fet->id;
                     $suplr_id = $fet->suplr_id;
                     $challan_no = $fet->challan_no;
                     $challan_dt = $fet->challan_dt;
                     //$transit_ref_no = $fet->transit_ref_no;
                     $dispatch_dt = $fet->dispatch_dt;
                     $descp_commer_dt = $fet->descp_commer_dt;
                     $descp_finance_dt = $fet->descp_finance_dt;
                     $status = $fet->status;
                     $organisation = $fet->organisation;
                     $supplier_name = "";
                     $stmsg="<strong style='color:green;'>Approved</strong>";
                     
                     $results = mysqli_query($con,"SELECT * FROM prj_supplier WHERE id = '$suplr_id' AND status='1'"); 
                     while($fets=mysqli_fetch_object($results)) {
                     $supplier_name = $fets->supplier_name;
                     }
                     ?>
                  <tr style="background-color:#f5f0f4;">
                     <td><?=$i?></td>
                     <td><?=ucwords(strtolower($supplier_name))?></td>
                     <td><?=$challan_no?></td>
                     <td><?php echo date('d-m-Y', strtotime($challan_dt)); ?></td>
                     <td><?php echo $ttlamount; ?></td>
                     <td><?=ucwords(strtolower($organisation))?></td>
                     <td><?php echo date('d-m-Y', strtotime($dispatch_dt)); ?></td>
                     <td><?php echo date('d-m-Y', strtotime($descp_commer_dt)); ?></td>
                     <td><?php echo date('d-m-Y', strtotime($descp_finance_dt)); ?></td>
                     <td><?=$stmsg?></td>
                     <td align="center">
                        <a href="vw_supplier.php?id=<?php echo $idt; ?>&stat=3" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Details</b></a>
                     </td>
                  </tr>
                  <?php $i++; } ?>
               </tbody>
            </table>
            <?php } else{
               ?>
            <div align="center"><strong style="color:red;">! Only for Authorised Users</strong></div>
            <?php
               } ?>				 
         </div>
      </div>
   </div>
</div>
<script>
   $(document).ready(function() {
   	$('#detls').click(function(){
   		var userid = $(this).data('id');
   		// AJAX request
   		$.ajax({
   			url: 'fin_suppl.php',
   			type: 'post',
   			data: {userid: userid},
   			success: function(response){ 
   				// Add response in Modal body
   				$('.modal-body').html(response);
   				// Display Modal
   				$('#empModal').modal('show'); 
   			}
   		});
   	});
   });
</script>