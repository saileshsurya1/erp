<?php 
require_once('../auth.php'); 
require_once('../config.php');
require_once('function.php'); 
error_reporting(E_ERROR | E_PARSE);
   $vl = '';
   $orgns = $_REQUEST['vl'];

   $orgid=$_POST['orgid'];
   // echo $orgid;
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
		$dtstmt="AND DATE(a.userdate) BETWEEN '$date1' AND '$date2'";
	}
	else{
		$date1=$bf1year;
		$date2=$edt;	
		$dtstmt="AND 1=1";
	}

if(isset($_POST['updt'])){
    //print_r($_POST);exit;
	$tranidd = $_POST['tranidd'];
	$empid = $_POST['empid'];
    $descp_finance = $_POST['descp_finance'];	
    $query = mysqli_query($con,"UPDATE `transport_entry` SET descp_fin='$descp_finance', descp_fin_dt='$edt', descp_fin_emp='$empid', status='3' WHERE id='$tranidd'") or die(mysqli_error($con));
	if ($query) {
		$msg="Assign Successfully.";
		//header( "refresh:3;url=view_orders.php" );
		header( "Location:mngtransinvproc.php" );
	}
}
?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>




<div class="col-lg-12" style="margin-top: 10px;">
                  <div class="panel panel-default">
                    <div class="panel-body">
                      <!-- Nav tabs -->
                      <ul class="nav nav-tabs">
					  
        <li class="active"><a href="#pndng" data-toggle="tab">Pending  &nbsp; <?php /*if($empids == '74' || $empids == '72' || $empids == '287'){ echo '<b><font color="red" size="2">'.$firstcounta.'</font></b>'; }else{  echo '<b><font color="red" size="2">'.$secondcounta.'</font></b>'; }*/ ?></a></li>
		
		
        <li><a href="#cmpltd" data-toggle="tab">Completed &nbsp; <?php /*if($empids == '74' || $empids == '72' || $empids == '287'){ echo '<b><font color="green" size="2">'.$firstcountp.'</font></b>'; }else{ echo '<b><font color="green" size="2">'.$secondcountp.'</font></b>'; }*/ ?></a></li>
		
                      </ul>

                      <!-- Tab panes -->
                      <div class="tab-content">
                        <div class="tab-pane fade in active" id="pndng">
                       
                       <?php  if($_POST['orgid'] != ""){ ?>
                        <form method="post" class="form-inline" action="Transport_Invoice_Processing_pdfdownload.php?orgid=<?php echo $orgid ?>&date1=<?php echo $_POST['from_dt'];?>&date2=<?php echo $_POST['to_dt'];?>&type=<?php echo "Pending"?>"> 
                        <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                        </form>
                        <form method="post" class="form-inline" action="Transport_Invoice_Processing_excelexport.php?orgid=<?php echo $orgid ?>&date1=<?php echo $_POST['from_dt'];?>&date2=<?php echo $_POST['to_dt'];?>&type=<?php echo "Pending"?>"> 
                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                        </form>
                        <?php } ?>

                     

<div class="othrcontent" style="margin-top: 10px;">
<div class="row">
<div class="form-group">
<div class="col-lg-12">




  <script>
  $(document).ready(function() {
    $('#pro_idq').DataTable({
          dom: 'lBfrtip',
              scrollY: 300,
              scrollX: true,
              buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
              {extend: 'print',
                  customize: function(win) {
                      $(win.document.body).addClass('white-bg');
                      $(win.document.body).css('font-size', '10px');
                      $(win.document.body).find('table')
                              .addClass('compact')
                              .css('font-size', 'inherit');
          }
            }
        ]
        });

   $('#pro_idm').DataTable({
    pagingType: "full_numbers",
    stateSave: true
   });   
 });  
   </script>
<?php 
if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611')
{
    ?>
    <table class="table table-striped w-100" id='pro_idq' style="width:100%;" border=''>
        <thead> 
            <tr style="background-color:#E5E7E9;"> 
                <th style="width:5px;">Sl.</th>
                <th style="width:10px;">Transporter</th>
                <th style="width:10px;">Invoice No</th>
                <th style="width:10px;">Invoice Date</th>
                <th style="width:10px;">Organisation</th>
                <th style="width:10px;">Initial</th>
                <th style="width:10px;">Commercial</th>
                <th style="width:10px;">Finance</th>
                <th style="width:10px;">Status</th>
                <th style="width:10px;">Action</th>
            </tr> 
        </thead> 
        <tbody>
            <?php
            $inn = "";
            $i=1;

            //$result = mysqli_query($con,"SELECT * FROM transport_entry WHERE status='1' $orgstmt1 AND is_cancel=0");
           $result = mysqli_query($con,"SELECT a.*, b.organisation FROM transport_entry a LEFT JOIN prj_organisation b ON a.org=b.id WHERE a.status='1' $dtstmt $orgstmt1 AND a.is_cancel=0 ORDER BY a.id DESC"); 
            while($fet=mysqli_fetch_object($result))
            {
            	
            /*  `id`, `refno`, `cdat`, `enterby`, `empcode`, `invtype`, `invno`, `userdate`, `transporter`, `project`, `subproj`, `is_rcm_applicable`, `billstate`, `org`, `uniqids`, `updt`, `edt`, `eby`, `status`  */	
            	
            	
            $idm = $fet->id;
            $refno = $fet->refno;
            $cdt = $fet->cdat;
            $enterby = $fet->enterby;
            $status = $fet->status;

            $empcode = $fet->empcode;
            $invtype = $fet->invtype;
            $invno = $fet->invno;
            $userdt = $fet->userdate;
            $transporter = $fet->transporter;
            $doc_path = $fet->doc_path;
            $organisation = $fet->organisation;

            $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);
            	
            ?>

            <tr style="background-color:#f5f0f4;"> 
            <td><?php echo $i; ?></td>
            <td><?=ucwords(strtolower($trns))?></td>
            <td><?php echo $invno; ?></td>
            <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
            <td><?=ucwords(strtolower($organisation))?></td>
            <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
            <td></td>
            <td></td>
            <td><?php if($status==1){ ?><strong style="color:orange;">Pending</strong><?php } ?></td>
            <td align="center">
              <a href="transport_edit.php?id=<?php echo $idm; ?>" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Assign</b></a>
              <?php
              if(!file_exists($doc_path))
              {
              	?>
              	<label style="text-decoration:none;margin-top:4px;"><b>Attachment Not Found</b></label>
              	<?php
              }
              else
              {
              	?>
              	<a href="<?php echo $doc_path; ?>" class="btn btn-info btn-xs" download style="text-decoration:none;margin-top:4px;"><b>Download Attachment</b></a>
              	<?php
              }
              ?>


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
else if($empids == '18' || $empids == '13')
{
    ?>
    <table class="table table-striped" id='pro_idm' style="width:100%;" border=''>
    <thead> 
    <tr style="background-color:#E5E7E9;"> 
    <th style="width:5px;">Sl.</th>
    <th style="width:10px;">Transporter Name</th>
    <th style="width:10px;">Challan No</th>
    <th style="width:10px;">Invoice Type</th>
    <th style="width:10px;">Invoice Date</th>
    <th style="width:10px;">Initial</th>
    <th style="width:10px;">Commercial</th>
    <th style="width:10px;">Finance</th>
    <th style="width:10px;">Status</th>
    <th style="width:10px;">Action</th>
    </tr> 
    </thead> 
    <tbody>
    <?php
    $inn = "";
    $i=1; 
    $result = mysqli_query($con,"SELECT * FROM transport_entry WHERE status='2' $dtstmt $orgstmt1 AND is_cancel=0");  
    while($fet=mysqli_fetch_object($result))
    {
    $idr = $fet->id;
    $refno = $fet->refno;
    $cdt = $fet->cdat;
    $enterby = $fet->enterby;
    $status = $fet->status;

    $empcode = $fet->empcode;
    $invtype = $fet->invtype;
    $invno = $fet->invno;
    $userdt = $fet->userdate;

    $transporter = $fet->transporter;
    $doc_paths = $fet->doc_path;

    $descp_commer = $fet->descp_commr;
    $modify_dt_commer = $fet->descp_commr_dt;

    $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);

    ?>

    <tr style="background-color:#f5f0f4;"> 
    <td><?php echo $i; ?></td>
    <td><?php echo $trns; ?></td>
    <td><?php echo $invno; ?></td>
    <td><?php echo $invtype; ?></td>
    <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
    <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
    <td><?php echo date('d-m-Y', strtotime($modify_dt_commer)); ?></td>
    <td></td>
    <td><?php if($status==2){ ?><strong style="color:orange;">Commerce Approved</strong><?php } ?></td>
    <td align="center">
    <!--<button data-id='<?php echo $idr; ?>' id='detls' class="btn btn-success btn-xs" style="text-decoration:none;"><b>Assign</b></button>-->
    <a href="transport_edit_finance.php?id=<?php echo $idr; ?>" class="btn btn-success btn-xs" style="text-decoration:none;"><b>Assign</b></a>
    <br>
    <?php
    if(!file_exists($doc_paths))
    {
    ?>
    <label style="text-decoration:none;margin-top:4px;"><b>Attachment Not Found</b></label>
    <?php
    }
    else
    {
    ?>
    <a href="<?php echo $doc_path; ?>" class="btn btn-info btn-xs" download style="text-decoration:none;margin-top:4px;"><b>Download Attachment</b></a>
    <?php
    }
    ?>
    </td>
    </tr> 

    <?php
    $i++;
    } 
    ?>

    </tbody>
    </table>
    <?php
} ?>							


                              </div>
                              </div>
                            </div>

            
                          </div>
                        </div>
						
						
						
						
		  <div class="modal fade" id="empModal" role="dialog">
    <div class="modal-dialog  modal-lg" >							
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
 <?php  if($_POST['orgid'] != ""){ ?>
 <form method="post" class="form-inline" action="Transport_Invoice_Processing_pdfdownload.php?orgid=<?php echo $orgid ?>&date1=<?php echo $_POST['from_dt'];?>&date2=<?php echo $_POST['to_dt'];?>&type=<?php echo "Complete"?>"> 
<input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
</form>
<form method="post" class="form-inline" action="Transport_Invoice_Processing_excelexport.php?orgid=<?php echo $orgid ?>&date1=<?php echo $_POST['from_dt'];?>&date2=<?php echo $_POST['to_dt'];?>&type=<?php echo "Complete"?>"> 
<input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
</form> 
<?php } ?>      
   

								
<div class="adrs" style="margin-top: 10px;">
<div class="row">
<div class="form-group">
<div class="col-lg-12">
                                  
                                   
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
<?php 
if($empids == '74' || $empids == '72' || $empids == '287' || $empids == '536' || $empids == '611')
{
  ?>
  <table class="table table-striped" id='pro_ids' style="width:100%;" border=''>
  <thead> 
    <tr style="background-color:#E5E7E9;"> 
      <th style="width:5px;">Sl.</th>
      <th style="width:10px;">Transporter</th>
      <th style="width:10px;">Invoice No</th>
      <th style="width:10px;">Invoice Date</th>
      <th style="width:10px;">Organisation</th>
      <th style="width:10px;">Initial</th>
      <th style="width:10px;">Commercial</th>
      <th style="width:10px;">Finance</th>
      <th style="width:10px;">Status</th>
      <th style="width:10px;">Action</th>
    </tr> 
  </thead> 
  <tbody>
  <?php
  $inn = "";
  $i=1;
  $result = mysqli_query($con,"SELECT a.*, b.organisation FROM transport_entry a LEFT JOIN prj_organisation b ON a.org=b.id WHERE (a.status='2' OR a.status='3' OR a.is_cancel=1) $dtstmt $orgstmt2 ORDER BY a.id DESC");
  while($fet=mysqli_fetch_object($result)){
  $idg = $fet->id;
  $refno = $fet->refno;
  $cdt = $fet->cdat;
  $enterby = $fet->enterby;
  $empcode = $fet->empcode;
  $invtype = $fet->invtype;
  $invno = $fet->invno;
  $userdt = $fet->userdate;
  $status = $fet->status;
  $transporter = $fet->transporter;
  $organisation = $fet->organisation;
  $descp_commer = $fet->descp_commr;
  $modify_dt_commer = $fet->descp_commr_dt;
  $descp_fin_dt = $fet->descp_fin_dt;

  $is_cancel = $fet->is_cancel;
  if($is_cancel==1){
    $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
    $btncls="danger";
    $btncls2="danger";
  }else {
    $btncls="default";
    $btncls2="success";
  }

  //=====updated======================
  if ($descp_fin_dt!=NULL && $descp_fin_dt!='' && $descp_fin_dt!='0000-00-00') {
      $mydate = date('d-m-Y', strtotime($descp_fin_dt));
  } else {
      $mydate = '';
  }
  if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
      $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
  } else {
      $modify_dt_commer = '';
  }
  //=====updated======================

  $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);  	
  ?>

  <tr class="<?=$btncls?>"> 
  <td><?=$i?></td>
  <td><?=ucwords(strtolower($trns))?></td>
  <td><?=$invno?></td>
  <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
  <td><?=ucwords(strtolower($organisation))?></td>
  <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
  <td><?=$modify_dt_commer?></td>
  <td><?=$mydate?></td>
  <td>
    <?php 
    if($is_cancel==1){ ?><strong style="color:red;">Cancelled</strong>
    <?php } 
    else if($status==3){ ?><strong style="color:green;">Approved</strong>
    <?php } 
    else if($status==2){ ?><strong style="color:orange;">Commerce Approved</strong>
    <?php }
    ?>
  </td>
  <td align="center">
    <a href="view_transport.php?id=<?php echo $idg; ?>&stat=2" class="btn btn-<?=$btncls2?> btn-xs" style="text-decoration:none;"><b>Details</b></a>
    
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
else if($empids == '18' || $empids == '13')
{
	?>
	<table class="table table-striped" id='pro_idp' style="width:100%;" border=''>
<thead> 
<tr style="background-color:#E5E7E9;"> 
<th style="width:5px;">Sl.</th>
<th style="width:10px;">Transporter Name</th>
<th style="width:10px;">Challan No</th>
<th style="width:10px;">Invoice Type</th>
<th style="width:10px;">Invoice Date</th>
<th style="width:10px;">Initial</th>
<th style="width:10px;">Commercial</th>
<th style="width:10px;">Finance</th>
    <th style="width:10px;">Status</th>
    <th style="width:10px;">Action</th>
</tr> 
</thead> 
<tbody>
<?php
$inn = "";
$i=1;
$result = mysqli_query($con,"SELECT * FROM transport_entry WHERE status='3' $dtstmt $orgstmt1 OR is_cancel=1");  
while($fet=mysqli_fetch_object($result))
{
  $idp = $fet->id;
  $cdt = $fet->cdat;
  $invtype = $fet->invtype;
  $invno = $fet->invno;
  $userdt = $fet->userdate;
  $transporter = $fet->transporter;
  $modify_dt_commer = $fet->descp_commr_dt;
  $descp_fin_dt = $fet->descp_fin_dt;
  $is_cancel = $fet->is_cancel;
  $status = $fet->status;

  if($is_cancel==1){
    $cancel_date=date("d-m-Y",strtotime($fet->cancel_date));
    $btncls="danger";
    $btncls2="danger";
  }else {
    $btncls="default";
    $btncls2="success";
  }

  $trns = getDtls($con,'transport_name','prj_transport','id',$transporter);

  //=====updated======================
  if ($descp_fin_dt!=NULL && $descp_fin_dt!='' && $descp_fin_dt!='0000-00-00') {
      $descp_fin_dt = date('d-m-Y', strtotime($descp_fin_dt));
  } else {
      $descp_fin_dt = '';
  }
  if ($modify_dt_commer!=NULL && $modify_dt_commer!='' && $modify_dt_commer!='0000-00-00') {
      $modify_dt_commer = date('d-m-Y', strtotime($modify_dt_commer));
  } else {
      $modify_dt_commer = '';
  }
  //=====updated======================

  ?>

  <tr class="<?=$btncls?>"> 
  <td><?php echo $i; ?></td>
  <td><?php echo $trns; ?></td>
  <td><?php echo $invno; ?></td>
  <td><?php echo $invtype; ?></td>
  <td><?php echo date('d-m-Y', strtotime($userdt)); ?></td>
  <td><?php echo date('d-m-Y', strtotime($cdt)); ?></td>
  <td><?php echo $modify_dt_commer; ?></td>
  <td><?php echo $descp_fin_dt; ?></td>
  <td>
    <?php if($is_cancel==1){ ?><strong style="color:red;">Cancelled</strong><?php }
    else if($status==3){ ?><strong style="color:green;">Approved</strong>
    <?php }  ?>
  </td>
  <td align="center">
    <a href="view_transport.php?id=<?php echo $idp; ?>&stat=3" class="btn btn-<?=$btncls2?> btn-xs" style="text-decoration:none;"><b>Details</b></a>
    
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
else
{
	?>
	
	<?php
}
?>	

                              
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
    url: 'fin_assign_transport.php',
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