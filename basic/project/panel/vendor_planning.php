<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php

if(isset($_POST['prjsbmt'])) // Add query
{
 $prj_id  = $_GET['plan_id'];
 $sp_id = $_GET['sub_id'];
 $cst_cntr = mysqli_real_escape_string($con,$_POST['cst_cntr']);
 $plan_mnth = mysqli_real_escape_string($con,$_POST['plan_mnth']);
 $bms = mysqli_real_escape_string($con,$_POST['bms']);
 $ven_id = $_POST['ven_id'];
 $site_allot = mysqli_real_escape_string($con,$_POST['site_allot']);
 $wrk_qty = mysqli_real_escape_string($con,$_POST['wrk_qty']);
 $uom = mysqli_real_escape_string($con,$_POST['uom']);
 $work_strt_dt = mysqli_real_escape_string($con,$_POST['work_strt_dt']);
 $week = mysqli_real_escape_string($con,$_POST['week']);
 $vendr_amnt = mysqli_real_escape_string($con,$_POST['vendr_amnt']);
 $created_on = date('Y-m-d H:i:s');
 $random = rand(100000,999999);

$query="INSERT INTO `prj_vendor_plan` (`prj_id`, `sp_id`, `cst_cntr`, `plan_mnth`, `bms`, `ven_id`, `site_allot`, `wrk_qty`, `uom`, `work_strt_dt`, `week`, `vendr_amnt`, `unique_id`, `created_on`, `status`)VALUES ('$prj_id', '$sp_id', '$cst_cntr', '$plan_mnth', '$bms', '$ven_id', '$site_allot', '$wrk_qty', '$uom', '$work_strt_dt', '$week', '$vendr_amnt', '$random', '$created_on', '1')";

$sql = mysqli_query($con , $query);


if($sql) { 
$msg="Vendor Plan Added Successfully."; 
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
$ven_id = $_POST['ven_id'];
$site_allot = mysqli_real_escape_string($con,$_POST['site_allot']);
$wrk_qty = mysqli_real_escape_string($con,$_POST['wrk_qty']);
$uom = mysqli_real_escape_string($con,$_POST['uom']);
$work_strt_dt = mysqli_real_escape_string($con,$_POST['work_strt_dt']);
$week = mysqli_real_escape_string($con,$_POST['week']);
$vendr_amnt = mysqli_real_escape_string($con,$_POST['vendr_amnt']);
$created_on = date('Y-m-d H:i:s');
$random = rand(100000,999999);

$up="UPDATE `prj_work_plan` SET `prj_id`='$pid', `sp_id`='$spid', `cst_cntr`='$cst_cntr', `plan_mnth`='$plan_mnth', `prj_inchrg`='$prj_inchrg', `site_inchrg`='$site_inchrg', `coordntr_nm`='$coordntr_nm', `bms`='$bms', `qty`='$qty', `uom`='$uom', `wrk_trgt`='$wrk_trgt', `strt_dt`='$strt_dt', `expct_dt`='$expct_dt', `actl_dt`='$actl_dt', `remarks`='$remarks', `ttl_value`='$ttl_value', `billing_value`='$billing_value', `billing_week`='$billing_week', `avbl_sts`='$avbl_sts', `hndovr_sts`='$hndovr_sts', `pndng_value`='$pndng_value', `lbr_value`='$lbr_value', `created_on`='$created_on', `unique_id`='$random' WHERE `unique_id`=".$random;

$upsql = mysqli_query($con , $up);
if($upsql) { 
$msg="Vendor Plan Updated Successfully."; 
}
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Vendor Plan :"; } else { echo "Add Vendor Plan :" ;} ?> : Suryam Group</title>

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
var bms = $("#bms").val();
var ven_id = $("#ven_id").val();
var site_allot = $("#site_allot").val();
var wrk_qty = $("#wrk_qty").val();
var uom = $("#uom").val();
var work_strt_dt = $("#work_strt_dt").val();
var week = $("#week").val();
var vendr_amnt = $("#vendr_amnt").val();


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
else if( bms ==''){
$('#cst_cntr,#plan_mnth').css("border","1px solid #D3D3D3");

$('#bms').css("border","2px solid #ec1313");
alert("Select Billing Milestone");
$('#bms').focus();
return false;
}
else if( week ==''){
$('#cst_cntr,#plan_mnth,#bms').css("border","1px solid #D3D3D3");

$('#week').css("border","2px solid #ec1313");
alert("Select Week");
$('#week').focus();
return false;
}
else if( mat_id ==''){
$('#cst_cntr,#plan_mnth,#bms,#week').css("border","1px solid #D3D3D3");

$('#mat_id').css("border","2px solid #ec1313");
alert("Select Material");
$('#mat_id').focus();
return false;
}
else if( qty ==''){
$('#cst_cntr,#plan_mnth,#bms,#week,#mat_id').css("border","1px solid #D3D3D3");

$('#qty').css("border","2px solid #ec1313");
alert("Enter Quantity");
$('#qty').focus();
return false;
}
else if( mtrl_value ==''){
$('#cst_cntr,#plan_mnth,#bms,#week,#mat_id,#qty').css("border","1px solid #D3D3D3");

$('#mtrl_value').css("border","2px solid #ec1313");
alert("Enter Material Value");
$('#mtrl_value').focus();
return false;
}
else if( prcrmnt_rqst_dt ==''){
$('#cst_cntr,#plan_mnth,#bms,#week,#mat_id,#qty,#mtrl_value').css("border","1px solid #D3D3D3");

$('#prcrmnt_rqst_dt').css("border","2px solid #ec1313");
alert("Select Procurement Request Date");
$('#prcrmnt_rqst_dt').focus();
return false;
}
else if( prcrmnt_apv_dt ==''){
$('#cst_cntr,#plan_mnth,#bms,#week,#mat_id,#qty,#mtrl_value,#prcrmnt_rqst_dt').css("border","1px solid #D3D3D3");

$('#prcrmnt_apv_dt').css("border","2px solid #ec1313");
alert("Select Procurement Approval Date");
$('#prcrmnt_apv_dt').focus();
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

<script>
    $(document).ready(function() {
      $("#bms").change(function() { 
        var bms_id = $(this).val();
        var pid = $("#pid").val();
        var spid = $("#spid").val();
        if(bms_id != "") {
          $.ajax({
            url:"get_mat_bom.php",
            data:{bms:bms_id,prj:pid,subprj:spid},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#mat_id").html(resp);
            }
          });
        }
      });
    });
</script>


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
                        <h4 class="page-header"><?php if(isset($_GET['unique'])) { echo "Update Vendor Plan :"; } else { echo "Add Vendor Plan :" ;} ?></h4>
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
                    <div class="col-lg-12">
                        <div class="col-lg-3">				
    				        <div class="form-group">
                                <label for="prj_id">Project Name</label>
    					        <input type="text" class="form-control" name="prj_id" id="prj_id" value="<?php if(isset($_GET['unique'])){ echo $ftchall->pname;}else{echo $getunit->pname;} ?>" placeholder="Project Name" autocomplete='off' disabled>

                                <input type="hidden" name="pid" id="pid" value="<?php if(isset($_GET['unique'])){ echo $ftchall->prj_id;}else{echo $_GET['plan_id'];} ?>">
                                <input type="hidden" name="spid" id="spid" value="<?php if(isset($_GET['unique'])){ echo $ftchall->sp_id;}else{echo $_GET['sub_id'];} ?>">
                            </div>
    					</div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="cst_cntr">Cost Centre</label>
                                <input type="text" name="cst_cntr" id="cst_cntr" placeholder="Enter Cost Centre" class="form-control" value="<?php if(isset($_GET['unique'])){ echo $ftchall->cst_cntr;}?>">
                            </div>
                        </div>
                        <div class="col-lg-3">              
                            <div class="form-group">
                                <label for="plan_mnth">Plan Month</label>
                                <div class='input-group date' id='datetimepicker4'>
                                    <input type="text" class="form-control" name="plan_mnth" id="plan_mnth" value="<?php if(isset($_GET['unique'])) { echo $ftchall->plan_mnth; } ?>" placeholder="Enter Plan Month">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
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
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="ven_name">Vendor Name</label>
                                <select name="ven_id" id="ven_id" class="form-control">
                                    <option value="">Select Vendor Name</option>
                                    <?php
                                        $sql_vend = mysqli_query($con,"SELECT * FROM `prj_vendor` WHERE status='1' ");
                                        while($ftchven = mysqli_fetch_object($sql_vend)){
                                            echo "<option value='" . $ftchven->id ."'>" . $ftchven->vendor_name."</option>";
                                        } 
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="cst_cntr">Site Alloted</label>
                                <input type="text" name="site_allot" id="site_allot" placeholder="Enter Site Alloted" class="form-control" value="<?php if(isset($_GET['unique'])){ echo $ftchall->cst_cntr;}?>">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="cst_cntr">Work Quantity</label>
                                <input type="text" name="wrk_qty" id="wrk_qty" placeholder="Enter Work Quantity" class="form-control" value="<?php if(isset($_GET['unique'])){ echo $ftchall->cst_cntr;}?>">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="uom">UOM</label>
                                <input type="text" name="uom" id="uom" placeholder="Enter UOM" class="form-control" value="<?php if(isset($_GET['unique'])){ echo $ftchall->cst_cntr;}?>">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="work_strt_dt">Work Start Date</label>
                                <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" class="form-control" name="work_strt_dt" id="work_strt_dt" value="<?php if(isset($_GET['unique'])) { echo $ftchall->strt_dt; } ?>" placeholder="Enter Start Date">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="form-group">
                                <label for="week">Week</label>
                                <select name="week" id="week" class="form-control">
                                    <option value="">Select Week</option>
                                    <option value="Week1">Week1</option>
                                    <option value="Week2">Week2</option>
                                    <option value="Week3">Week3</option>
                                    <option value="Week4">Week4</option>
                                    <option value="Week5">Week5</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="vendr_amnt">Vendor Amount</label>
                                <input type="text" name="vendr_amnt" id="vendr_amnt" placeholder="Enter Amount" class="form-control" value="<?php if(isset($_GET['unique'])){ echo $ftchall->cst_cntr;}?>">
                            </div>
                        </div>
                    </div><br><br><br><br><br><br>
 
                    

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
