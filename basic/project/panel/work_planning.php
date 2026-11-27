<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['prjsbmt'])) // Add query
{
 $prj_id  = $_GET['plan_id'];
 $sp_id = $_GET['sub_id'];
 $cst_cntr = mysqli_real_escape_string($con,$_POST['cst_cntr']);
 $plan_mnth = mysqli_real_escape_string($con,$_POST['plan_mnth']);
 $prj_inchrg = mysqli_real_escape_string($con,$_POST['prj_inchrg']);
 $site_inchrg = mysqli_real_escape_string($con,$_POST['site_inchrg']);
 $coordntr_nm = mysqli_real_escape_string($con,$_POST['coordntr_nm']);
 $bms = mysqli_real_escape_string($con,$_POST['bms']);
 $qty = mysqli_real_escape_string($con,$_POST['qty']);
 $uom = mysqli_real_escape_string($con,$_POST['uom']);
 $wrk_trgt = mysqli_real_escape_string($con,$_POST['wrk_trgt']);
 $strt_dt = mysqli_real_escape_string($con,$_POST['strt_dt']);
 $expct_dt = mysqli_real_escape_string($con,$_POST['expct_dt']);
 $actl_dt = mysqli_real_escape_string($con,$_POST['actl_dt']);
 $remarks = mysqli_real_escape_string($con,$_POST['remarks']);
 $ttl_value = mysqli_real_escape_string($con,$_POST['ttl_value']);
 $billing_value = mysqli_real_escape_string($con,$_POST['billing_value']);
 $billing_week = mysqli_real_escape_string($con,$_POST['billing_week']);
 $avbl_sts = mysqli_real_escape_string($con,$_POST['avbl_sts']);
 $hndovr_sts = mysqli_real_escape_string($con,$_POST['hndovr_sts']);
 $pndng_value = mysqli_real_escape_string($con,$_POST['pndng_value']);
 $lbr_value = mysqli_real_escape_string($con,$_POST['lbr_value']);

 $created_on = date('Y-m-d H:i:s');
 $random = rand(100000,999999);


$query="INSERT INTO `prj_work_plan` (`prj_id`, `sp_id`, `cst_cntr`, `plan_mnth`, `prj_inchrg`, `site_inchrg`, `coordntr_nm`, `bms`, `qty`, `uom`, `wrk_trgt`, `strt_dt`, `expct_dt`, `actl_dt`, `remarks`, `ttl_value`, `billing_value`, `billing_week`, `avbl_sts`, `hndovr_sts`, `pndng_value`, `lbr_value`, `unique_id`, `created_on`, `status`)VALUES ('$prj_id', '$sp_id', '$cst_cntr', '$plan_mnth', '$prj_inchrg', '$site_inchrg','$coordntr_nm','$bms','$qty','$uom', '$wrk_trgt', '$strt_dt', '$expct_dt', '$actl_dt', '$remarks', '$ttl_value', '$billing_value', '$billing_week', '$avbl_sts', '$hndovr_sts', '$pndng_value', '$lbr_value', '$random', '$created_on', '1')";

$sql = mysqli_query($con , $query);
if($sql) { 
$msg="Work Plan Added Successfully."; 
}
}
?>

<?php 
if(isset($_POST['upprjsbmt'])) // Update query
{

$pid = $_POST['pid'];
$spid = $_POST['spid'];
$cst_cntr = mysqli_real_escape_string($con,$_POST['cst_cntr']);
$plan_mnth = mysqli_real_escape_string($con,$_POST['plan_mnth']);
$prj_inchrg = mysqli_real_escape_string($con,$_POST['prj_inchrg']);
$site_inchrg = mysqli_real_escape_string($con,$_POST['site_inchrg']);
$coordntr_nm = mysqli_real_escape_string($con,$_POST['coordntr_nm']);
$bms = mysqli_real_escape_string($con,$_POST['bms']);
$qty = mysqli_real_escape_string($con,$_POST['qty']);
$uom = mysqli_real_escape_string($con,$_POST['uom']);
$wrk_trgt = mysqli_real_escape_string($con,$_POST['wrk_trgt']);
$strt_dt = mysqli_real_escape_string($con,$_POST['strt_dt']);
$expct_dt = mysqli_real_escape_string($con,$_POST['expct_dt']);
$actl_dt = mysqli_real_escape_string($con,$_POST['actl_dt']);
$remarks = mysqli_real_escape_string($con,$_POST['remarks']);
$ttl_value = mysqli_real_escape_string($con,$_POST['ttl_value']);
$billing_value = mysqli_real_escape_string($con,$_POST['billing_value']);
$billing_week = mysqli_real_escape_string($con,$_POST['billing_week']);
$avbl_sts = mysqli_real_escape_string($con,$_POST['avbl_sts']);
$hndovr_sts = mysqli_real_escape_string($con,$_POST['hndovr_sts']);
$pndng_value = mysqli_real_escape_string($con,$_POST['pndng_value']);
$lbr_value = mysqli_real_escape_string($con,$_POST['lbr_value']);
$created_on = date('Y-m-d H:i:s');
$random = $_GET['unique'];

$up="UPDATE `prj_work_plan` SET `prj_id`='$pid', `sp_id`='$spid', `cst_cntr`='$cst_cntr', `plan_mnth`='$plan_mnth', `prj_inchrg`='$prj_inchrg', `site_inchrg`='$site_inchrg', `coordntr_nm`='$coordntr_nm', `bms`='$bms', `qty`='$qty', `uom`='$uom', `wrk_trgt`='$wrk_trgt', `strt_dt`='$strt_dt', `expct_dt`='$expct_dt', `actl_dt`='$actl_dt', `remarks`='$remarks', `ttl_value`='$ttl_value', `billing_value`='$billing_value', `billing_week`='$billing_week', `avbl_sts`='$avbl_sts', `hndovr_sts`='$hndovr_sts', `pndng_value`='$pndng_value', `lbr_value`='$lbr_value', `created_on`='$created_on', `unique_id`='$random' WHERE `unique_id`=".$random;

$upsql = mysqli_query($con , $up);
if($upsql) { 
$msg="Work Plan Updated Successfully."; 
}
}
?>


<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `prj_material` where `id`=".$id);
$row = mysqli_fetch_array($fetch);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Work Plan :"; } else { echo "Add Work Plan :" ;} ?> : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

<!-- DATETIMEPICKER CDNs -->
		
		<link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>

    $(function () {

        $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});

    });
    $(function () {

        $('#datetimepicker4').datetimepicker({format:'MMMM'});

    });



</script>


 <script>
// Form Validation
$(document).ready(function(){
	
$("#prjsbmt").click(function(){
	
var cst_cntr = $("#cst_cntr").val();
var plan_mnth = $("#plan_mnth").val();
var prj_inchrg = $("#prj_inchrg").val();
var site_inchrg = $("#site_inchrg").val();
var coordntr_nm = $("#coordntr_nm").val();
var bms = $("#bms").val();
var qty = $("#qty").val();
var uom = $("#uom").val();
var wrk_trgt = $("#wrk_trgt").val();
var strt_dt = $("#strt_dt").val();
var expct_dt = $("#expct_dt").val();
var actl_dt = $("#actl_dt").val();
var ttl_value = $("#ttl_value").val();
var billing_value = $("#billing_value").val();
var billing_week = $("#billing_week").val();
var avbl_sts = $("#avbl_sts").val();
var hndovr_sts = $("#hndovr_sts").val();
var pndng_value = $("#pndng_value").val();
var lbr_value = $("#lbr_value").val();

// Checking for Blank Fields.

if(cst_cntr ==''){
$('#cst_cntr').css("border","2px solid #ec1313");
alert("Enter Cost Centre");
$('#cst_cntr').focus();
return false;
}
else if( plan_mnth ==''){
$('#cst_cntr').css("border","1px solid #D3D3D3");

$('#plan_mnth').css("border","2px solid #ec1313");
alert("Enter Plan Month");
$('#plan_mnth').focus();
return false;
}
else if( prj_inchrg ==''){
$('#cst_cntr,#plan_mnth').css("border","1px solid #D3D3D3");

$('#prj_inchrg').css("border","2px solid #ec1313");
alert("Select Project Manager");
$('#prj_inchrg').focus();
return false;
}
else if( site_inchrg ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg').css("border","1px solid #D3D3D3");

$('#site_inchrg').css("border","2px solid #ec1313");
alert("Select Site Incharge");
$('#site_inchrg').focus();
return false;
}
else if( coordntr_nm ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg').css("border","1px solid #D3D3D3");

$('#coordntr_nm').css("border","2px solid #ec1313");
alert("Select Co-ordinator");
$('#coordntr_nm').focus();
return false;
}
else if( bms ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg,#coordntr_nm').css("border","1px solid #D3D3D3");

$('#bms').css("border","2px solid #ec1313");
alert("Select Billing Milestone");
$('#bms').focus();
return false;
}
else if( qty ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg,#coordntr_nm,#bms').css("border","1px solid #D3D3D3");

$('#qty').css("border","2px solid #ec1313");
alert("Enter Quantity");
$('#qty').focus();
return false;
}
else if( uom ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg,#coordntr_nm,#bms,#qty').css("border","1px solid #D3D3D3");

$('#uom').css("border","2px solid #ec1313");
alert("Enter UOM");
$('#uom').focus();
return false;
}
else if( wrk_trgt ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg,#coordntr_nm,#bms,#qty,#uom').css("border","1px solid #D3D3D3");

$('#wrk_trgt').css("border","2px solid #ec1313");
alert("Enter Work Target");
$('#wrk_trgt').focus();
return false;
}
else if( strt_dt ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg,#coordntr_nm,#bms,#qty,#uom,#wrk_trgt').css("border","1px solid #D3D3D3");

$('#strt_dt').css("border","2px solid #ec1313");
alert("Enter Start Date");
$('#strt_dt').focus();
return false;
}
else if( expct_dt ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg,#coordntr_nm,#bms,#qty,#uom,#wrk_trgt,#strt_dt').css("border","1px solid #D3D3D3");

$('#expct_dt').css("border","2px solid #ec1313");
alert("Enter Expected Complete Date");
$('#expct_dt').focus();
return false;
}
else if( actl_dt ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg,#coordntr_nm,#bms,#qty,#uom,#wrk_trgt,#strt_dt,#expct_dt').css("border","1px solid #D3D3D3");

$('#actl_dt').css("border","2px solid #ec1313");
alert("Enter Actual Date");
$('#actl_dt').focus();
return false;
}
else if( ttl_value ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg,#coordntr_nm,#bms,#qty,#uom,#wrk_trgt,#strt_dt,#expct_dt,#actl_dt').css("border","1px solid #D3D3D3");

$('#ttl_value').css("border","2px solid #ec1313");
alert("Enter Total Material Value");
$('#ttl_value').focus();
return false;
}
else if( billing_value ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg,#coordntr_nm,#bms,#qty,#uom,#wrk_trgt,#strt_dt,#expct_dt,#actl_dt,#ttl_value').css("border","1px solid #D3D3D3");

$('#billing_value').css("border","2px solid #ec1313");
alert("Enter Billing Value");
$('#billing_value').focus();
return false;
}
else if( billing_week ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg,#coordntr_nm,#bms,#qty,#uom,#wrk_trgt,#strt_dt,#expct_dt,#actl_dt,#ttl_value,#billing_value').css("border","1px solid #D3D3D3");

$('#billing_week').css("border","2px solid #ec1313");
alert("Enter Billing Week");
$('#billing_week').focus();
return false;
}
else if( avbl_sts ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg,#coordntr_nm,#bms,#qty,#uom,#wrk_trgt,#strt_dt,#expct_dt,#actl_dt,#ttl_value,#billing_value,#billing_week').css("border","1px solid #D3D3D3");

$('#avbl_sts').css("border","2px solid #ec1313");
alert("Enter Material Availability Status");
$('#avbl_sts').focus();
return false;
}
else if( hndovr_sts ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg,#coordntr_nm,#bms,#qty,#uom,#wrk_trgt,#strt_dt,#expct_dt,#actl_dt,#ttl_value,#billing_value,#billing_week,#avbl_sts').css("border","1px solid #D3D3D3");

$('#hndovr_sts').css("border","2px solid #ec1313");
alert("Enter Handover Status");
$('#hndovr_sts').focus();
return false;
}
else if( pndng_value ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg,#coordntr_nm,#bms,#qty,#uom,#wrk_trgt,#strt_dt,#expct_dt,#actl_dt,#ttl_value,#billing_value,#billing_week,#avbl_sts,#hndovr_sts').css("border","1px solid #D3D3D3");

$('#pndng_value').css("border","2px solid #ec1313");
alert("Enter Pending Value");
$('#pndng_value').focus();
return false;
}
else if( lbr_value ==''){
$('#cst_cntr,#plan_mnth,#prj_inchrg,#site_inchrg,#coordntr_nm,#bms,#qty,#uom,#wrk_trgt,#strt_dt,#expct_dt,#actl_dt,#ttl_value,#billing_value,#billing_week,#avbl_sts,#hndovr_sts,#pndng_value').css("border","1px solid #D3D3D3");

$('#lbr_value').css("border","2px solid #ec1313");
alert("Enter Labour Value");
$('#lbr_value').focus();
return false;
}
else {
	return true;
}

});
});

</script>

<style>
    .glyphicon{
            line-height: 0 !important;
          }
</style>


    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['unique'])) { echo "Update Work Plan :"; } else { echo "Add Work Plan :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>					
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>	 
    				<div class="col-lg-12">

<?php
if(isset($_GET['plan_id'])) {

$unit=mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id` = ".$_GET['plan_id']." and `status`='1'");
$getunit = mysqli_fetch_object($unit);

}
?>

<?php
    if(isset($_GET['unique'])){
        $nsql = mysqli_query($con,"SELECT x.*,y.`pname`,z.`type_of_work`,z.`id` as toid FROM `prj_work_plan` x, `prj_project` y, `prj_manpower_tow` z WHERE x.`unique_id` = ".$_GET['unique']." AND x.`prj_id` = y.`id` AND x.`bms` = z.`id` AND x.`status`='1'");
        $ftchall = mysqli_fetch_object($nsql);
    } 
?>
                        <div class="col-lg-4">				
    				        <div class="form-group">
                                <label for="prj_id">Project Name</label>
    					        <input type="text" class="form-control" name="prj_id" id="prj_id" value="<?php if(isset($_GET['unique'])){ echo $ftchall->pname;}else{echo $getunit->pname;} ?>" placeholder="Project Name" autocomplete='off' disabled>

                                <input type="hidden" name="pid" id="pid" value="<?php if(isset($_GET['unique'])){ echo $ftchall->prj_id;}else{echo $_GET['plan_id'];} ?>">
                                <input type="hidden" name="spid" id="spid" value="<?php if(isset($_GET['unique'])){ echo $ftchall->sp_id;}else{echo $_GET['sub_id'];} ?>">
                            </div>
    					</div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="cst_cntr">Cost Centre</label>
                                <input type="text" name="cst_cntr" id="cst_cntr" placeholder="Enter Cost Centre" class="form-control" value="<?php if(isset($_GET['unique'])){ echo $ftchall->cst_cntr;}?>">
                            </div>
                        </div>
                        <div class="col-lg-4">              
                            <div class="form-group">
                                <label for="plan_mnth">Plan Month</label>
                                <div class='input-group date' id='datetimepicker4'>
                                    <input type="text" class="form-control" name="plan_mnth" id="plan_mnth" value="<?php if(isset($_GET['unique'])) { echo $ftchall->plan_mnth; } ?>">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="prj_inchrg">Project Manager</label>
                                <select name="prj_inchrg" id="prj_inchrg" class="form-control">
                                    <?php
                                        $unid = $_GET['unique'];
                                        $prmn = mysqli_query($con,"SELECT y.* FROM `prj_work_plan` x, `mstr_emp` y WHERE x.`unique_id` = $unid AND x.`prj_inchrg` = y.`id` AND x.`status` = '1' ");
                                        $ftchp = mysqli_fetch_object($prmn); 
                                        echo "<option value='" . $ftchp->id ."'>" . $ftchp->fullname."</option>";
                                    ?>
                                    <option value="">Select Project Manager</option>
                                    
                                    <?php 
                                        $nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE status = '1' ");

                                        while ($row = mysqli_fetch_array($nm)) { 
                                         echo "<option value='" . $row['id'] ."'>" . $row['fullname']."</option>";
                                    } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="site_inchrg">Site Incharge</label>
                                <select name="site_inchrg" id="site_inchrg" class="form-control">
                                    <?php
                                        $unid = $_GET['unique'];
                                        $prmn = mysqli_query($con,"SELECT y.* FROM `prj_work_plan` x, `mstr_emp` y WHERE x.`unique_id` = $unid AND x.`site_inchrg` = y.`id` AND x.`status` = '1' ");
                                        $ftchp = mysqli_fetch_object($prmn); 
                                        echo "<option value='" . $ftchp->id ."'>" . $ftchp->fullname."</option>";
                                    ?>
                                    <option value="">Select Site Incharge</option>
                                    
                                    <?php 
                                        $nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE status = '1' ");

                                        while ($row = mysqli_fetch_array($nm)) { 
                                         echo "<option value='" . $row['id'] ."'>" . $row['fullname']."</option>";
                                    } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="co">Co-ordinator Name</label>
                                <select name="coordntr_nm" id="coordntr_nm" class="form-control">
                                    <?php
                                        $unid = $_GET['unique'];
                                        $prmn = mysqli_query($con,"SELECT y.* FROM `prj_work_plan` x, `mstr_emp` y WHERE x.`unique_id` = $unid AND x.`coordntr_nm` = y.`id` AND x.`status` = '1' ");
                                        $ftchp = mysqli_fetch_object($prmn); 
                                        echo "<option value='" . $ftchp->id ."'>" . $ftchp->fullname."</option>";
                                    ?>
                                    <option value="">Select CO-ordinator</option>
                                    
                                    <?php 
                                        $nm = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE status = '1' ");

                                        while ($row = mysqli_fetch_array($nm)) { 
                                         echo "<option value='" . $row['id'] ."'>" . $row['fullname']."</option>";
                                    } ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="prj_inchrg">Billing Milestone</label>
                                <select name="bms" id="bms" class="form-control">
                                    <?php
                                        if(isset($_GET['unique'])){
                                         echo "<option value='" . $ftchall->toid ."'>" . $ftchall->type_of_work."</option>";
                                        }
                                    ?>
                                <option value="">Select Billing Milestone</option>
                                <?php
                                    if(isset($_GET['unique'])){
                                        $unq = $_GET['unique'];
                                        $sql_bmse = mysqli_query($con,"SELECT y.* FROM `prj_work_plan` x, `prj_manpower_tow` y WHERE x.`unique_id` = $unq AND x.`prj_id` = y.`project_id` AND x.`status`='1' ");
                                        while($ftcb = mysqli_fetch_object($sql_bmse)){
                                            echo "<option value='" . $ftcb->id ."'>" . $ftcb->type_of_work."</option>";
                                        }
                                    }
                                ?>
                                <?php
                                    if(isset($_GET['plan_id'])){
                                        $prtid = $_GET['plan_id'];
                                        $sql_bms = mysqli_query($con,"SELECT * FROM `prj_manpower_tow` WHERE `project_id` = $prtid AND status='1' ");
                                        while($ftchbm = mysqli_fetch_object($sql_bms)){
                                            echo "<option value='" . $ftchbm->id ."'>" . $ftchbm->type_of_work."</option>";
                                        }
                                    }
                                ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="site_inchrg">Quantity</label>
                                <input type="text" name="qty" id="qty" class="form-control" placeholder="Enter Qty" value="<?php if(isset($_GET['unique'])){ echo $ftchall->qty;}?>">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="co">UOM</label>
                                <input type="text" name="uom" id="uom" class="form-control" placeholder="Enter UOM" value="<?php if(isset($_GET['unique'])){ echo $ftchall->uom;}?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="wrk_trgt">Work Target</label>
                                <input type="text" name="wrk_trgt" id="wrk_trgt" placeholder="Enter Target" class="form-control" value="<?php if(isset($_GET['unique'])){ echo $ftchall->wrk_trgt;}?>">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="site_inchrg">Start Date</label>
                                <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" class="form-control" name="strt_dt" id="strt_dt" value="<?php if(isset($_GET['unique'])) { echo $ftchall->strt_dt; } ?>">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="co">Expctd. Complete Date</label>
                                <div class='input-group date' id='datetimepicker2'>
                                    <input type="text" class="form-control" name="expct_dt" id="expct_dt" value="<?php if(isset($_GET['unique'])) { echo $ftchall->expct_dt; } ?>">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="wrk_trgt">Actual Complete Date</label>
                                <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" class="form-control" name="actl_dt" id="actl_dt" value="<?php if(isset($_GET['unique'])) { echo $ftchall->actl_dt; } ?>">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="site_inchrg">Remarks</label>
                                <textarea name="remarks" id="remarks" class="form-control" placeholder="Enter Remarks"><?php if(isset($_GET['unique'])) { echo $ftchall->remarks; } ?></textarea>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="co">Total Material Value</label>
                                <input type="text" name="ttl_value" id="ttl_value" placeholder="Enter Total Material Value" class="form-control" value="<?php if(isset($_GET['unique'])) { echo $ftchall->ttl_value; } ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="wrk_trgt">Billing Value</label>
                                <input type="text" name="billing_value" id="billing_value" placeholder="Enter Billing Value" class="form-control" value="<?php if(isset($_GET['unique'])) { echo $ftchall->billing_value; } ?>">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="site_inchrg">Billing Week</label>
                                <input type="text" name="billing_week" id="billing_week" placeholder="Enter Billing Week" class="form-control" value="<?php if(isset($_GET['unique'])) { echo $ftchall->billing_week; } ?>">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="co">Material Availability Status</label>
                                <select name="avbl_sts" id="avbl_sts" class="form-control">
                                    <?php
                                        if(isset($_GET['unique'])){
                                            if($ftchall->avbl_sts == 'complete'){
                                                $stts = 'Complete Available';
                                            }
                                            if($ftchall->avbl_sts == 'partial'){
                                                $stts = 'Partial Available';
                                            }
                                            if($ftchall->avbl_sts == 'not'){
                                                $stts = 'Not Available';
                                            }
                                         echo "<option value='" . $ftchall->avbl_sts ."'>" . $stts."</option>";
                                        }
                                    ?>
                                    <option value="">Select Status</option>
                                    <option value="complete">Complete Available</option>
                                    <option value="partial">Partial Available</option>
                                    <option value="not">Not Available</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="hndovr_sts">Handover Status</label>
                                <select name="hndovr_sts" id="hndovr_sts" class="form-control">
                                    <?php
                                        if(isset($_GET['unique'])){
                                            if($ftchall->hndovr_sts == 'completed'){
                                                $hsts = 'Completed';
                                            }
                                            if($ftchall->hndovr_sts == 'wip'){
                                                $hsts = 'WIP';
                                            }
                                            if($ftchall->hndovr_sts == 'yet_to_start'){
                                                $hsts = 'Yet to Start';
                                            }
                                         echo "<option value='" . $ftchall->hndovr_sts ."'>" . $hsts."</option>";
                                        }
                                    ?>
                                    <option value="">Select Status</option>
                                    <option value="completed">Completed</option>
                                    <option value="wip">WIP</option>
                                    <option value="yet_to_start">Yet to Start</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="pndng_value">Pending Material Value</label>
                                <input type="text" name="pndng_value" id="pndng_value" placeholder="Enter Pending Material Value" class="form-control" value="<?php if(isset($_GET['unique'])) { echo $ftchall->pndng_value; } ?>">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="co">Labour Value</label>
                                <input type="text" name="lbr_value" id="lbr_value" placeholder="Enter Labour Value" class="form-control" value="<?php if(isset($_GET['unique'])) { echo $ftchall->lbr_value; } ?>">
                            </div>
                        </div>
                    </div>

    				<div class="col-lg-12">
                        <!-- <div class="col-lg-6"> -->  
                            <div class="form-group">
                                <input type="submit" name="<?php if(isset($_GET['unique'])) { echo "upprjsbmt"; } else { echo "prjsbmt" ;} ?>" id="prjsbmt"
                                      value="<?php if(isset($_GET['unique'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px; float: right;">
                            </div>
                        <!-- </div> -->            
                    </div>
				</fieldset> 
					</form>
				
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
