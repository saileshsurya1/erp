<?php 
require_once('../auth.php'); 
require_once('../config.php');
require_once('function.php'); 
error_reporting(E_ERROR | E_PARSE);

   $vl = '';
   $orgns = $_REQUEST['vl'];

   $orgid=$_POST['orgid'];
   //echo $orgid;exit;
   $to_dt = $_POST['to_dt']; 
   $from_dt = $_POST['from_dt'];


   $empids = $_SESSION['ERP_SESS_ID'];
   $edt = date('Y-m-d');

    if($orgid ==""){
        $orgstmt1="";
        $orgstmt2="";
    }else{
        $orgstmt1="AND org=$orgid";
        $orgstmt2="AND a.org=$orgid";
    }
   
	$date1 = date("Y-m-d", strtotime($_POST['from_dt']));
	$date2 = date("Y-m-d", strtotime($_POST['to_dt']));  
	$edt = date('Y-m-d');
	$bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));

	if(isset($_POST['from_dt']) && $_POST['from_dt'] !='' && isset($_POST['to_dt']) && $_POST['to_dt'] !=''){
		$date1=$_POST['from_dt'];
		$date2=$_POST['to_dt'];
		$dtstmt="AND DATE(a.userdt) BETWEEN '$date1' AND '$date2'";
	}
	else{
		$date1=$bf1year;
		$date2=$edt;	
		$dtstmt="AND 1=1";
	}


if(isset($_POST['updt'])) // Add query
{  

	//print_r($_POST);exit;
	$venidd = $_POST['venidd'];
	$empid = $_POST['empid'];
    $descp_finance = $_POST['descp_finance'];
	
	
	$query = mysqli_query($con,"UPDATE `fin_voucher` SET descp_finance='$descp_finance', modify_dt_financ='$edt', modify_by_finance='$empids', status='3' WHERE id='$venidd'") or die(mysqli_error($con));
	



	if ($query) {
		$msg="Assign Successfully.";
		//header( "refresh:3;url=view_orders.php" );
		header( "Location:mngvndrinvproc.php" );
	}

}
?>
<script>
    $(document).ready(function() {
    $('#pro_idq').DataTable({
        pagingType: "full_numbers",
        stateSave: true
    }); 

    $('#pro_idm').DataTable({
        pagingType: "full_numbers",
        stateSave: true
    });   
    });  
</script>
<script>
$(document).ready(function() {
$('#pro_ids').DataTable({
    pagingType: "full_numbers",
    stateSave: true
}); 
$('#pro_idp').DataTable({
    pagingType: "full_numbers",
    stateSave: true
});
});
</script>



<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>




<div class="col-lg-12" style="margin-top: 10px;">
                  <div class="panel panel-default">
                    <div class="panel-body">
                      <!-- Nav tabs -->
                      <ul class="nav nav-tabs">
                        <li class="active"><a href="#pndng" data-toggle="tab">Pending</a></li>
                        <li><a href="#cmpltd" data-toggle="tab">Completed</a></li>
                      </ul>

                      <!-- Tab panes -->
                      <div class="tab-content">
                        <div class="tab-pane fade in active" id="pndng">
                        <form method="post" class="form-inline" action="Vendor_Invoice_Processing_pdfdownload.php?orgid=<?php echo $orgid ?>&date1=<?php echo $_POST['from_dt'];?>&date2=<?php echo $_POST['to_dt'];?>&type=<?php echo "Pending"?>"> 
                        <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                        </form>
                        <form method="post" class="form-inline" action="Vendor_Invoice_Processing_excelexport.php?orgid=<?php echo $orgid ?>&date1=<?php echo $_POST['from_dt'];?>&date2=<?php echo $_POST['to_dt'];?>&type=<?php echo "Pending"?>"> 
                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                        </form>
						
						<div class="othrcontent" style="margin-top: 10px;">
						<div class="row">
						<div class="form-group">
						<div class="col-lg-12">
                        <?php 
                        if($empids == '74' || $empids == '72' || $empids == '536'|| $empids == '611'){ ?>
                            <table class="table table-striped" id='pro_idq' style="width:100%;" border=''>
                                <thead> 
                                    <tr style="background-color:#E5E7E9;"> 
                                        <th style="width:5px;">Sl.</th>
                                        <th style="width:10px;">Vendor</th>
                                        <th style="width:10px;">Invoice No</th>
                                        <th style="width:10px;">Invoice Date</th>
                                        <th style="width:10px;">Organisation</th>
                                        <th style="width:10px;">Initial</th>
                                        <th style="width:10px;">Commercial</th>
                                        <th style="width:10px;">Finance</th>
                                        <th style="width:5px;">Status</th>
                                        <th style="width:5px;">Action</th>
                                    </tr> 
                                </thead> 
                                <tbody>
                                    <?php
                                    $inn = "";
                                    $i=1;
                                    //$result = mysqli_query($con,"SELECT * FROM fin_voucher WHERE status='1' $orgstmt1 AND is_cancel=0");
                                    $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='1' $dtstmt $orgstmt1 AND is_cancel=0 ORDER BY a.id DESC"); 
                                    while($fet=mysqli_fetch_object($result)){
                                        /*  `id`, `refno`, `enterby`, `cdt`, `empcode`, `invtype`, `invno`, `userdt`, `vendornm`, `projnm`, `joborder`, `org`, `uniqid`, `status`  */
                                        $idm = $fet->id;
                                        $refno = $fet->refno;
                                        $enterby = $fet->enterby;
                                        $cdt = $fet->cdt;
                                        $empcode = $fet->empcode;
                                        $invtype = $fet->invtype;
                                        $invno = $fet->invno;
                                        $cinvno = $fet->cinvno;
                                        $is_cancel = $fet->is_cancel;
                                        if($is_cancel==1)$invno=$cinvno;
                                        $userdt = $fet->userdt;
                                        $vendornm = $fet->vendornm;
                                        $projnm = $fet->projnm;
                                        $joborder = $fet->joborder;
                                        $organisation = $fet->organisation;
                                        $org = $fet->org;
                                        $uniqid = $fet->uniqid;
                                        $status = $fet->status;
                                        $chkstat = $fet->chkstat;

                                        if($chkstat =="1")$stmsg="<strong style='color:orange;'>Pending</strong>";
                                        else if($chkstat == "2")$stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                                        else if($chkstat == "3")$stmsg="<strong style='color:green;'>Approved</strong>";
                                        else if($chkstat == "4")$stmsg="<strong style='color:red;'>Recheck Request</strong>";

                                        $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);

                                        ?>

                                        <tr style="background-color:#f5f0f4;"> 
                                        <td><?php echo $i; ?></td>
                                        <td><?=ucwords(strtolower($vndr))?></td>
                                        <td><?php echo $invno; ?></td>
                                        <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                                        <td><?=ucwords(strtolower($organisation))?></td>
                                        <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                                        <td></td>
                                        <td></td>
                                        <td><?php echo $stmsg; ?></td>
                                        <td align="center">
                                        <a href="vendoredit.php?id=<?php echo $idm; ?>" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Assign</b></a>
                                        </td>
                                        </tr> 

                                        <?php
                                        $i++;
                                    } 
                                    ?>
                                </tbody>
                            </table>
                            <?php
                        }else if($empids == '18' || $empids == '13'){ ?>
                            <table class="table table-striped" id='pro_idm' style="width:100%;" border=''>
                                <thead> 
                                    <tr style="background-color:#E5E7E9;"> 
                                        <th style="width:5px;">Sl.</th>
                                        <th style="width:10px;">Vendor</th>
                                        <th style="width:10px;">Invoice No</th>
                                        <th style="width:10px;">Invoice Date</th>
                                        <th style="width:10px;">Organisation</th>
                                        <th style="width:10px;">Initial</th>
                                        <th style="width:10px;">Commercial</th>
                                        <th style="width:10px;">Finance</th>
                                        <th style="width:5px;">Status</th>
                                        <th style="width:5px;">Action</th>
                                    </tr> 
                                </thead> 
                                <tbody>
                                    <?php
                                    $inn = "";
                                    $i=1;
                                    //$result = mysqli_query($con,"SELECT * FROM fin_voucher WHERE status='2' $orgstmt1 AND is_cancel=0");
                                    $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='2' $dtstmt $orgstmt1 AND is_cancel=0 ORDER BY a.id DESC");   
                                    while($fet=mysqli_fetch_object($result))
                                    {
                                    $idr = $fet->id;
                                    $refno = $fet->refno;
                                    $enterby = $fet->enterby;
                                    $cdt = $fet->cdt;
                                    $empcode = $fet->empcode;
                                    $invtype = $fet->invtype;
                                    $invno = $fet->invno;
                                    $userdt = $fet->userdt;
                                    $vendornm = $fet->vendornm;
                                    $projnm = $fet->projnm;
                                    $joborder = $fet->joborder;
                                    $org = $fet->org;
                                    $uniqid = $fet->uniqid;
                                    $status = $fet->status;
                                    $descp_commer = $fet->descp_commer;
                                    $modify_dt_commer = $fet->modify_dt_commer;
                                    $chkstat = $fet->chkstat;

                                    if($chkstat =="1")$stmsg="<strong style='color:orange;'>Pending</strong>";
                                    else if($chkstat == "2")$stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                                    else if($chkstat == "3")$stmsg="<strong style='color:green;'>Approved</strong>";
                                    else if($chkstat == "4")$stmsg="<strong style='color:red;'>Recheck Request</strong>";
                                    $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);				
                                    ?>

                                    <tr style="background-color:#f5f0f4;"> 
                                    <td><?php echo $i; ?></td>
                                    <td><?=ucwords(strtolower($vndr))?></td>
                                    <td><?php echo $invno; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                                    <td><?=ucwords(strtolower($organisation))?></td>
                                    <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($modify_dt_commer)); ?></td>
                                    <td></td>
                                    <td><?php echo $stmsg; ?></td>
                                    <td align="center">
                                    <a href="vendoredits.php?id=<?php echo $idr; ?>" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Assign</b></a>
                                    </td>
                                    </tr> 

                                    <?php
                                    $i++;
                                    } 
                                    ?>

                                </tbody>
                            </table>
                        <?php } ?>							


                              </div>
                              </div>
                            </div>

            
                          </div>
                        </div>
						
						
						
                                            
                        <div class="modal fade" id="empModal" role="dialog">
                        <div class="modal-dialog  modal-sm" >							
                                                <!-- Modal content-->
                        <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Finance Description - </h4>
                        </div>
                        <div class="modal-body">
                    
                        </div>
                        <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                        </div>		
                        </div>		
                        </div>		
                    <div class="tab-pane fade" id="cmpltd"> 
                    <form method="post" class="form-inline" action="Vendor_Invoice_Processing_pdfdownload.php?orgid=<?php echo $orgid ?>&date1=<?php echo $_POST['from_dt'];?>&date2=<?php echo $_POST['to_dt'];?>&type=<?php echo "Complete"?>"> 
                    <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    <form method="post" class="form-inline" action="Vendor_Invoice_Processing_excelexport.php?orgid=<?php echo $orgid ?>&date1=<?php echo $_POST['from_dt'];?>&date2=<?php echo $_POST['to_dt'];?>&type=<?php echo "Complete"?>"> 
                    <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                    </form>                            
                    <div class="adrs" style="margin-top: 10px;">
                    <div class="row">
                    <div class="form-group">
                    <div class="col-lg-12">
                                                    
                                                    
                    <?php 
                    if($empids == '74' || $empids == '72' || $empids == '536'|| $empids == '611'){
                        ?>
                        <table class="table table-striped" id='pro_ids' style="width:100%;" border=''>
                        <thead> 
                        <tr style="background-color:#E5E7E9;"> 
                        <th style="width:5px;">Sl.</th>
                        <th style="width:10px;">Vendor</th>
                        <th style="width:10px;">Invoice No</th>
                        <th style="width:10px;">Invoice Date</th>
                        <th style="width:10px;">Organisation</th>
                        <th style="width:10px;">Initial</th>
                        <th style="width:10px;">Commercial</th>
                        <th style="width:10px;">Finance</th>
                        <th style="width:5px;">Status</th>
                        <th style="width:5px;">Action</th>
                        </tr> 
                        </thead> 
                        <tbody>
                        <?php
                        $inn = "";
                        $i=1;
                        $result = mysqli_query($con,"SELECT a.*, b.organisation FROM fin_voucher a LEFT JOIN prj_organisation b ON a.org=b.id WHERE (a.status='2' OR a.status='3' OR a.is_cancel=1) $dtstmt $orgstmt2 ORDER BY a.id DESC");
                        while($fet=mysqli_fetch_object($result))
                        {
                            $idg = $fet->id;
                            $refno = $fet->refno;
                            $enterby = $fet->enterby;
                            $cdt = $fet->cdt;
                            $empcode = $fet->empcode;
                            $invtype = $fet->invtype;
                            $invno = $fet->invno;
                            $cinvno = $fet->cinvno;
                            $userdt = $fet->userdt;
                            $vendornm = $fet->vendornm;
                            $projnm = $fet->projnm;
                            $joborder = $fet->joborder;
                            $org = $fet->org;
                            $uniqid = $fet->uniqid;
                            $status = $fet->status;
                            $descp_commer = $fet->descp_commer;
                            $modify_dt_commer = $fet->modify_dt_commer;
                            $modify_dt_financ = $fet->modify_dt_financ;
                            $chkstat = $fet->chkstat;
                            $is_cancel = $fet->is_cancel;
                            $organisation = $fet->organisation;

                            if($is_cancel ==1){
                                $invno=$cinvno;
                                $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
                                $stmsg="<strong style='color:red;'>Cancelled</strong>";
                            }else if($chkstat =="1")$stmsg="<strong style='color:orange;'>Pending</strong>";
                            else if($chkstat == "2")$stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                            else if($chkstat == "3")$stmsg="<strong style='color:green;'>Approved</strong>";
                            else if($chkstat == "4")$stmsg="<strong style='color:red;'>Recheck Request</strong>";

                            //=====updated======================
                            if ($modify_dt_financ!=NULL && $modify_dt_financ!='' && $modify_dt_financ!='0000-00-00') {
                                $mydate = date('d-m-Y', strtotime($modify_dt_financ));
                            } else {
                                $mydate = '';
                            }
                            if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
                                $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
                            } else {
                                $modify_dt_commer = '';
                            }
                            //=====updated======================

                            $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);	
                            ?>

                            <tr style="background-color:#f5f0f4;"> 
                            <td><?=$i?></td>
                            <td><?=ucwords(strtolower($vndr))?></td>
                            <td><?=$invno?></td>
                            <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                            <td><?=ucwords(strtolower($organisation))?></td>
                            <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                            <td><?=$modify_dt_commer?></td>
                            <td><?=$mydate?></td>
                            <td><?=$stmsg?></td>
                            <td align="center">
                            <a href="vw_vendor.php?id=<?php echo $idg; ?>&stat=2" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Details</b></a>
                            </td>
                            </tr> 

                            <?php
                            $i++;
                        } 
                        ?>

                        </tbody>
                        </table>

                        <?php
                    }
                    else if($empids == '18' || $empids == '13'){
                        ?>
                        <table class="table table-striped" id='pro_idp' style="width:100%;" border=''>
                            <thead> 
                            <tr style="background-color:#E5E7E9;"> 
                            <th style="width:5px;">Sl.</th>
                            <th style="width:10px;">Vendor</th>
                            <th style="width:10px;">Invoice No</th>
                            <th style="width:10px;">Invoice Type</th>
                            <th style="width:10px;">Invoice Date</th>
                            <th style="width:10px;">Initial</th>
                            <th style="width:10px;">Commercial</th>
                            <th style="width:10px;">Finance</th>
                            <th style="width:5px;">Status</th>
                            <th style="width:5px;">Action</th>
                            </tr> 
                            </thead> 
                            <tbody>
                            <?php
                            $inn = "";
                            $i=1;
                            $result = mysqli_query($con,"SELECT * FROM fin_voucher WHERE (status='3' OR is_cancel=1) $dtstmt $orgstmt1 ORDER BY id DESC");  
                            while($fet=mysqli_fetch_object($result))
                            {
                            $idp = $fet->id;
                            $refno = $fet->refno;
                            $enterby = $fet->enterby;
                            $cdt = $fet->cdt;
                            $empcode = $fet->empcode;
                            $invtype = $fet->invtype;
                            $invno = $fet->invno;
                            $cinvno = $fet->cinvno;
                            $userdt = $fet->userdt;
                            $vendornm = $fet->vendornm;
                            $projnm = $fet->projnm;
                            $joborder = $fet->joborder;
                            $org = $fet->org;
                            $uniqid = $fet->uniqid;
                            $status = $fet->status;
                            $descp_commer = $fet->descp_commer;
                            $modify_dt_commer = $fet->modify_dt_commer;
                            $modify_dt_financ = $fet->modify_dt_financ;
                            $chkstat = $fet->chkstat;
                            $is_cancel = $fet->is_cancel;

                            if($is_cancel ==1){
                                $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
                                $invno=$cinvno;
                                $stmsg="<strong style='color:red;'>Cancelled</strong>";
                            }else if($chkstat =="1")$stmsg="<strong style='color:orange;'>Pending</strong>";
                            else if($chkstat == "2")$stmsg="<strong style='color:orange;'>Commerce Approved</strong>";
                            else if($chkstat == "3")$stmsg="<strong style='color:green;'>Approved</strong>";
                            else if($chkstat == "4")$stmsg="<strong style='color:red;'>Recheck Request</strong>";
                            $vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);

                            //=====updated======================
                            if ($modify_dt_financ!=NULL && $modify_dt_financ!='' && $modify_dt_financ!='0000-00-00') {
                                $modify_dt_financ = date('d-m-Y', strtotime($modify_dt_financ));
                            } else {
                                $modify_dt_financ = '';
                            }
                            if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
                                $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
                            } else {
                                $modify_dt_commer = '';
                            }
                            //=====updated======================

                            ?>

                            <tr style="background-color:#f5f0f4;"> 
                            <td><?php echo $i; ?></td>
                            <td><?php echo $vndr; ?></td>
                            <td><?php echo $invno; ?></td>
                            <td><?php echo $invtype; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
                            <td><?php echo $modify_dt_commer; ?></td>
                            <td><?php echo $modify_dt_financ; ?></td>
                            <td><?php echo $stmsg; ?></td>
                            <td align="center">
                            <a href="vw_vendor.php?id=<?php echo $idp; ?>&stat=3" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Details</b></a>
                            </td>
                            </tr> 

                            <?php
                            $i++;
                            } 
                            ?>

                            </tbody>
                        </table>
                    <?php }else{
                        ?><div align="center"><strong style="color:red;">! Only for Authorised Users</strong></div><?php
                    } ?>	

                                                
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                        </div>
                                        <!-- /.panel-body -->
                                    </div>
                  </div>
				  
<script>
$(document).ready(function() {  
  
  $('#detls').click(function(){
   
   var userid = $(this).data('id');

   // AJAX request
   $.ajax({
    url: 'fin_assign.php',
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