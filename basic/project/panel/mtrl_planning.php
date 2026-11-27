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
 $week = mysqli_real_escape_string($con,$_POST['week']);
 $created_on = date('Y-m-d H:i:s');
 $random = rand(100000,999999);

$query="INSERT INTO `prj_material_plan` (`prj_id`, `sp_id`, `cst_cntr`, `plan_mnth`, `bms`, `week`, `unique_id`, `created_on`, `status`)VALUES ('$prj_id', '$sp_id', '$cst_cntr', '$plan_mnth', '$bms', '$week', '$random', '$created_on', '1')";

$sql = mysqli_query($con , $query);

if($sql){

    $mtrl = count($_POST['mat_id']);
    //echo $mtrl;
    for($i=0;$i<$mtrl;$i++){

        $mat_id = $_POST['mat_id'][$i];
        $qty = $_POST['qty'][$i];
        $mtrl_value = $_POST['mtrl_value'][$i];
        $prcrmnt_rqst_dt = $_POST['prcrmnt_rqst_dt'][$i];
        $prcrmnt_apv_dt = $_POST['prcrmnt_apv_dt'][$i];
        $remarks = $_POST['remarks'][$i];

        $query = "INSERT INTO `prj_mtrl_plan_detail` (`mat_id`, `qty`, `mtrl_value`, `prcrmnt_rqst_dt`, `prcrmnt_apv_dt`, `remarks`, `created_on`, `status`, `unique_id`) VALUES ('$mat_id', '$qty', '$mtrl_value', '$prcrmnt_rqst_dt', '$prcrmnt_apv_dt', '$remarks', '$created_on', '1', '$random')";

        $sql = mysqli_query($con , $query);
    }
}
 

if($sql) { 
$msg="Material Plan Added Successfully."; 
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
$msg="Material Plan Updated Successfully."; 
}
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Material Plan :"; } else { echo "Add Material Plan :" ;} ?> : Suryam Group</title>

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
var week = $("#week").val();
var mat_id = $("#mat_id").val();
var qty = $("#qty").val();
var mtrl_value = $("#mtrl_value").val();
var prcrmnt_rqst_dt = $("#prcrmnt_rqst_dt").val();
var prcrmnt_apv_dt = $("#prcrmnt_apv_dt").val();
var remarks = $("#remarks").val();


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


<script>
    $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".mat_bom"); //Fields wrapper
    var add_button      = $(".addp"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
    
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            
           $(wrapper).append('<div class="col-lg-12 append" style="border: 2px dotted black;padding: 30px;margin-top:20px;" id="mat_bom"><div class="col-lg-4"><div class="form-group"> <label for="mtl_id">Material</label> <select name="mat_id[]" id="mat_id'+y+'" class="form-control" required><option value="">Select Material Name</option> </select></div></div><div class="col-lg-2"><div class="form-group"> <label for="Qty">Qty</label> <input type="text" name="qty[]" id="qty" class="form-control" placeholder="Enter Quantity" required></div></div><div class="col-lg-2"><div class="form-group"> <label for="wrk_trgt">Material Value</label> <input type="text" name="mtrl_value[]" id="mtrl_value" placeholder="Enter Value" class="form-control" required></div></div><div class="col-lg-4"><div class="form-group"> <label for="prcrmnt_rqst_dt">Procurement Requested Date</label><div class="input-group date" id="datetimepicker1'+y+'"> <input type="text" class="form-control" name="prcrmnt_rqst_dt[]" id="prcrmnt_rqst_dt" required> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span></div></div></div><div class="col-lg-4"><div class="form-group"> <label for="prcrmnt_rqst_dt">Procurement Approved Date</label><div class="input-group date" id="datetimepicker2'+y+'"> <input type="text" class="form-control" name="prcrmnt_apv_dt[]" id="prcrmnt_apv_dt" required> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span></div></div></div><div class="col-lg-4"><div class="form-group"> <label for="prcrmnt_rqst_dt">Remarks</label><textarea name="remarks[]" id="remarks" class="form-control" placeholder="Enter Remarks"></textarea></div></div><button id="remove_field" class="btn btn-danger btn-xs remove_field" style="margin-top:25px;">X</button></div>'); //add input box
          
        }else{
            alert('Maximum '+max_fields+' groups are allowed.');
        }

        $("#addp").click(function() { 
            var z = y-1;
            var bms_id = $("#bms").val();
            var pid = $("#pid").val();
            var spid = $("#spid").val();
            if(bms_id != "") {
              $.ajax({
                url:"get_mat_bom.php",
                data:{bms:bms_id,prj:pid,subprj:spid},
                type:'POST',
                success:function(response) {
                  var resp = $.trim(response);
                  $("#mat_id"+z).html(resp);
                }
              });
            }

            $(function () {

                $('#datetimepicker1'+z).datetimepicker({format:'YYYY-MM-DD'});
                $('#datetimepicker2'+z).datetimepicker({format:'YYYY-MM-DD'});

            });
        });
        y++;
    });
   
    $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('.append').remove(); x--;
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
                        <h4 class="page-header"><?php if(isset($_GET['unique'])) { echo "Update Material Plan :"; } else { echo "Add Material Plan :" ;} ?></h4>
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
                        <div class="col-lg-2">              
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
                        <div class="col-lg-2">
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
                    </div><br><br><br><br><br><br>
 

                    <?php
                        if(!isset($_GET['unique'])){
                    ?>

                    <div class="mat_bom">
                        <div class="col-lg-12" style="border: 2px dotted black;padding: 30px;">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="mtl_id">Material</label>
                                <select name="mat_id[]" id="mat_id" class="form-control">
                                    <option value="">Select Material Name</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="form-group">
                                <label for="Qty">Qty</label>
                                <input type="text" name="qty[]" id="qty" class="form-control" placeholder="Enter Quantity" value="<?php if(isset($_GET['unique'])){ echo $ftchall->uom;}?>">
                            </div>
                        </div>
                    
                        <div class="col-lg-2">
                            <div class="form-group">
                                <label for="wrk_trgt">Material Value</label>
                                <input type="text" name="mtrl_value[]" id="mtrl_value" placeholder="Enter Value" class="form-control" value="<?php if(isset($_GET['unique'])){ echo $ftchall->wrk_trgt;}?>">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="prcrmnt_rqst_dt">Procurement Requested Date</label>
                                <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" class="form-control" name="prcrmnt_rqst_dt[]" id="prcrmnt_rqst_dt" value="<?php if(isset($_GET['unique'])) { echo $ftchall->strt_dt; } ?>">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="prcrmnt_rqst_dt">Procurement Approved Date</label>
                                <div class='input-group date' id='datetimepicker2'>
                                    <input type="text" class="form-control" name="prcrmnt_apv_dt[]" id="prcrmnt_apv_dt" value="<?php if(isset($_GET['unique'])) { echo $ftchall->strt_dt; } ?>">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="prcrmnt_rqst_dt">Remarks</label>
                                <textarea name="remarks[]" id="remarks" class="form-control" placeholder="Enter Remarks"></textarea>
                            </div>
                        </div>
                        <div class="col-lg-2" style="margin-top: 8px;">
                            <div class="form-group" id="addp"><br>
                                <button id="addrem addp" class="btn btn-primary btn-xs addp">+</button>
                            </div><br>
                        </div>
                    </div>
                    </div>

                <?php } ?>

                <?php if(isset($_GET['unique'])){ ?>
                    <div class="col-lg-2" style="margin-top: 25px;">
                        <div class="form-group" id="add">
                            <button id="addrem" class="btn btn-xs btn-primary addp">+</button>
                        </div>
                    </div>

                    <?php
                        $unid = $_GET['unique'];
                        $disp_add = mysqli_query($con, "SELECT x.* , y.`material_name`, y.`id` as mid FROM `prj_dispatch_item` x , `prj_material` y , `prj_dispatch` a  WHERE x.`unique_id` = $disp_id AND a.`unique_id` = x.`unique_id` AND x.`item` = y.`id` AND x.`status`='1' ");
                        $m = 1;
                        $cntplan = mysqli_num_rows($disp_add); 
                     }
                        if (isset($_GET['id'])){for ($i=0; $i<$cntplan; $i++) {

                            $fetchdisp = mysqli_fetch_object($disp_add); 
                     ?>
                    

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
