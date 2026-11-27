<?php require_once('../auth.php'); ?>
<?php //require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['jccflowsbmt'])) // Add query
{
$cmcmatchid = date("YmdHis"); // Used only for map the data of jcc flow department.
$pid = $_POST['pid'];
$spid = $_POST['spid'];

$prjmngrid = $_POST['prjmngrid'];
$created_on = date('Y-m-d H:i:s');

$get_sid= mysqli_query($con,"SELECT `spid` FROM `coll_cmc_master` WHERE `spid`= '$spid'");
 $count = mysqli_num_rows($get_sid);
if($count>0)
{
  $msgs="Data Already Exist....";

}else{


  $query="INSERT INTO `coll_cmc_master`(`cmcflow_match_id`, `pid`, `spid`,`cmcmngrid`, `created_on`, `status`) VALUES ('$cmcmatchid', '$pid', '$spid','$prjmngrid', '$created_on', '1')";
$sql = mysqli_query($con, $query);


if($sql) {
$inser_id=mysqli_insert_id($con);
		
$num_results = count($_POST['jccflowdept']);
$jccmatchid = date("YmdHis"); 
for($i = 0; $i < $num_results;  $i++)
  {
   // Used only for map the data of jcc flow department.
  $jccflowdept = mysqli_real_escape_string($con,$_POST['jccflowdept'][$i]);
  //$arrvl_dt = $_POST['arrvl_dt'][$i]; 
  $trgt_days = mysqli_real_escape_string($con, $_POST['trgt_days'][$i]);
  //$actl_days = mysqli_real_escape_string($con, $_POST['actl_days'][$i]);
  //$clrnce_dt = $_POST['clrnce_dt'][$i];
  //$deviation = mysqli_real_escape_string($con, $_POST['deviation'][$i]);
  //$deviation_prcnt = mysqli_real_escape_string($con, $_POST['deviation_prcnt'][$i]);
  $rspnsble_prsn_id = $_POST['rspnsble_prsn_id'][$i];
  $remrks_gvn = mysqli_real_escape_string($con, $_POST['remrks_gvn'][$i]);
	
   	
 $sql2 = mysqli_query($con, "INSERT INTO `coll_cmcflowloc`(master_id,`cmcflow_match_id`, `cmcflowloc`,`trgt_days`,`rspnsble_prsn_id`,`remrks_gvn`,`status`) VALUES ('$inser_id','$jccmatchid', '$jccflowdept','$trgt_days','$rspnsble_prsn_id','$remrks_gvn','1')");



$default_flow_value[] = "0";   //* Hold the '0' value on array.
  }
  
$default_flow_value = implode(",", $default_flow_value);   //* Implode with comma value and insert into the column.
  
  if($sql2) { $msg="CMC Location  Flow  Successfully.";}
  
// !!! Query to add demo row for 'jcc billing status' which being updated on 'jccbillingstatus.php' file.
//* `jccflowdeptval` column should entry with comma value b'coz of implode/explode on 'jccbillingstatus.php page'.

$refno=$pid.$spid.$jccmatchid;
 
 $qry3 = "INSERT INTO `coll_cmcbillingstatus` (`refno`, `pid`, `spid`,`n_sites`,`c_sites`,`p_sites`, `cmcmngrid`,`cmcflowdeptval`,`clracc`, `created_on`, `status`) VALUES ('$refno', '$pid', '$spid','0','0','0', '$prjmngrid','$default_flow_value','0', '$created_on', '1')";



$sql3 = mysqli_query($con , $qry3);

}
else {
	$msgs="Network Error... Kindly Try Again.";
}

}
}
?>

<?php

if(isset($_POST['upjccflowsbmt'])){
$delete_qry = mysqli_query($con , "DELETE from `coll_cmcflowloc` where `cmcflow_match_id`='$_POST[unique_id]'");


$num_results = count($_POST['jccflowdept']);
for($i = 0; $i < $num_results;  $i++)
  {
    $jccmatchid = $_POST['unique_id']; // Used only for map the data of jcc flow department.
	$jccflowdept = mysqli_real_escape_string($con,$_POST['jccflowdept'][$i]);
  //$arrvl_dt = $_POST['arrvl_dt'][$i]; 
	$trgt_days = mysqli_real_escape_string($con, $_POST['trgt_days'][$i]);
	//$actl_days = mysqli_real_escape_string($con, $_POST['actl_days'][$i]);
  //$clrnce_dt = $_POST['clrnce_dt'][$i];
	//$deviation = mysqli_real_escape_string($con, $_POST['deviation'][$i]);
  //$deviation_prcnt = mysqli_real_escape_string($con, $_POST['deviation_prcnt'][$i]);
	$rspnsble_prsn_id = $_POST['rspnsble_prsn_id'][$i];
	$remrks_gvn = mysqli_real_escape_string($con, $_POST['remrks_gvn'][$i]);
	
   	
$sql2 = mysqli_query($con, "INSERT INTO `coll_cmcflowloc` (`cmcflow_match_id`,`cmcflowloc`,`trgt_days`,`rspnsble_prsn_id`,`remrks_gvn`,`status`) VALUES ('$jccmatchid', '$jccflowdept','$trgt_days','$rspnsble_prsn_id','$remrks_gvn','1')");
  }

  if($sql2){

  	$msg="CMC Flow Location Updated Successfully.";
  }

}

 ?>

<?php
if(isset($_GET['id'])){

$id = $_GET['id'];

$ftqry=mysqli_query($con, "SELECT x.*,y.`pname`,z.`spname`,c.`fullname` FROM `coll_cmc_master` x,`prj_project` y,`prj_subproject` z,`mstr_emp` c WHERE x.`pid`=y.`id` AND x.`spid`=z.`id` AND x.`cmcmngrid`=c.`id` AND x.`id`=".$id);

$result= mysqli_fetch_object($ftqry);


}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update CMC Location Flow :"; } else { echo "Add CMC Location Flow :" ;} ?> : Suryam Group</title>

           <!-- Bootstrap Core CSS -->
<link href="../css/bootstrap.min.css" rel="stylesheet">
<link href="../css/metisMenu.min.css" rel="stylesheet">
<link href="../css/timeline.css" rel="stylesheet">
<link href="../css/startmin.css" rel="stylesheet">
<link href="../css/morris.css" rel="stylesheet">
<link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
<script src="../js/jquery.min.js"></script>
<!-- Bootstrap Core JavaScript -->
<!-- <script src="js/bootstrap.min.js"></script> -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<!-- DATETIMEPICKER CDNs -->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
<link rel="shortcut icon" href="../images/favicon.png" />

<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>

   $(function () {

    $('#datetimepicker1,#datetimepicker2,#datetimepicker3,#datetimepicker4').datetimepicker({



      format:'YYYY-MM-DD',

    });

  });

</script>

 <script type="text/javascript">
$(document).ready(function() {
    var max_fields      = 20; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 15;
    var z = 60;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			
           $(wrapper).append('<div id="append" class="col-lg-12"><div class="col-lg-3"> <div class="form-group"> <label for="jccflowdept">CMC Flow Location</label> <select name="jccflowdept[]" id="jccflowdept" class="form-control" required><option value="">--Select--</option><?php 
					    	$master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE parent_name='master-jccflowlocation'");
					    	$mstr_type_dtls_num=mysqli_num_rows($master_type_dtls_sql);
					    	if($mstr_type_dtls_num>0){
					    		while($mstr_type_dtls_row=mysqli_fetch_object($master_type_dtls_sql)){
					    	?>
					    		<option value="<?php echo $mstr_type_dtls_row->id;?>"><?php echo $mstr_type_dtls_row->mstr_type_value;?></option><?php
					    		}
					    	}
					    	?></select> </div></div><div class="col-lg-2"> <div class="form-group"> <label for="trgt_days">Target Days</label> <input type="text" name="trgt_days[]" id="trgt_days" placeholder="Enter Target Days" class="form-control" required autocomplete="off" onkeyup="return getValues();"> </div></div><div class="col-lg-3"> <div class="form-group"> <label for="rspnsble_prsn_id">Responsible Person</label> <select name="rspnsble_prsn_id[]" id="rspnsble_prsn_id" class="form-control" required=""> <option value="">--Select--</option> <?php $prsnqry=mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1'"); while($rsp=mysqli_fetch_object($prsnqry)){echo '<option value="'.$rsp->id.'">'.$rsp->fullname.'</option>';}?> </select> </div></div><div class="col-lg-3"> <div class="form-group"> <label for="remrks_gvn">Remarks</label> <textarea name="remrks_gvn[]" id="remrks_gvn" placeholder="Remarks" class="form-control" autocomplete="off"></textarea> </div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;margin-bottom:5px;">X</button></div>'); //add input box
		  
		}
		$('#datetimepicker'+y).datetimepicker({ format:'YYYY-MM-DD',  });
		$('#datetimepicker'+z).datetimepicker({ format:'YYYY-MM-DD',  });



y++;
z++;


    });
   
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
		$(this).parent('#append').remove(); x--;
    })
});
</script>





 <script>
// Form Validation
$(document).ready(function(){
	
$("#jccflowsbmt").click(function(){
	
var pname = $("#pname").val();

// Checking for Blank Fields.

if(pname ==''){
$('#spname').css("border","2px solid #ec1313");
alert("Enter The Project Name");
$('#spname').focus();
return false;
}
else {
	return true;
}

});
});

</script>


<script>
// Getting Device Location w.r.t. Device ID/Name
    function change_status(spid) {
		var url = 'fdata.php?spid='+spid;
		//alert(url);
		$.post(url,get_value);
	}
	function get_value(response) {
		//alert(response);
		$("#spid").html('<option value="0">--Select Sub-Project--</option>');
		$("#spid").append(response);
		//$("#spid").html(response);
	}


</script>

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update CMC Location Flow :"; } else { echo "Add CMC Location Flow :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="mngcmcmaster.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>					
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } 
				if(isset($msgs)) { echo "<i style=color:#ff0000;>".$msgs."</i>"; } 
				?>
					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>&nbsp;</b></h5></legend>	 
				<div class="col-lg-12">
                    <div class="col-lg-6">	
					<div class="form-group">
                      <label for="pname">Project Name</label>
						<select name="pid" id="pid" class="form-control" onchange="change_status(this.value);"<?php if(isset($_GET['id'])){ echo 'readonly';} ?>>
							<?php
                             if(isset($_GET['id'])){
                              echo '<option value="'.$result->pid.'">'.$result->pname.'</option>';
                              }else{

							 ?>
					                  <option  value="">--Select Project--</option>

										<?php
										if(!isset($_GET['id'])){
                                             $pq = "SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `pname`"; 
												$pfq=mysqli_query($con,$pq); 
												while ($pgq = mysqli_fetch_object($pfq))
													{ 
													echo '<option value="'. $pgq->id . '">' . $pgq->pname .'</option>';
														}
													}
											?>



									<?php
										}
										?>
						</select>
                    </div>
					</div> 
					<div class="col-lg-6">	
								<div class="form-group"> 
								        <label for="spid">Sub Project Name</label>
								        
							            <select name="spid" id="spid" class="form-control" <?php if(isset($_GET['id'])){ echo 'readonly';} ?>>
							            	<?php
                             if(isset($_GET['id'])){
                              echo '<option value="'.$result->spid.'">'.$result->spname.'</option>';
                              }
                              else{
							   ?>
				           <option value="">--Select Sub-Project--</option>
								<?php } ?>
										</select> 
							    </div>
					</div>
				</div>
				
				<div class="col-lg-12">
					<!-- <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="state_id">State</label>
                                    <select name="state_id" id="state_id"  class="form-control" <?php if(isset($_GET['id'])){ echo 'readonly';} ?>>

                                        <?php
                             if(isset($_GET['id'])){
                              echo '<option value="'.$result->state_id.'">'.$result->sname.'</option>';
                              }

							 ?>
                                    <option value="">--Select--</option>
                                     <?php
                                    if(!isset($_GET['id'])){
                                                $qry = "SELECT * FROM crmwtp_state WHERE status='1' ";
                                                $res = mysqli_query($con,$qry );
                                                while ($restat = mysqli_fetch_object($res))
                                                {
                                                    echo '<option value="'. $restat->id .'">'. $restat->sname .'</option> ';
                                                }}
                                           ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="district_id">District</label>
                                    <select name="district_id" id="district_id"  class="form-control" <?php if(isset($_GET['id'])){ echo 'readonly';} ?>>
                                    	<?php
                             if(isset($_GET['id'])){
                              echo '<option value="'.$result->district_id.'">'.$result->distname.'</option>';
                              }

							 ?>
                                   
                                          <option value="">--Select--</option>
                                   
                                    </select>
                                </div>
                            </div>
				     -->
					<div class="col-lg-6">
						<div class="form-group"> 	
                      <label for="taskto">Project Manager</label>
						<select name="prjmngrid" id="prjmngrid" class="form-control" <?php if(isset($_GET['id'])){ echo 'readonly';} ?>>
							<?php
                             if(isset($_GET['id'])){
                              echo '<option value="'.$result->cmcmngrid.'">'.$result->fullname.'</option>';
                              }

							 ?>

							<option value="">--Select--</option>
											<?php
											if(!isset($_GET['id'])){
												$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
														}}
											?>
						</select>
						</div>
					</div>
				</div>
			<div class="input_fields_wrap" >
					
				<div class="col-lg-12" >
				  
				  <div class="col-lg-12">
				  
				  <div class="col-lg-3" >
					<div class="form-group"> 
					<?php if(!isset($_GET['id'])) {?>		
                      <label for="jccflowdept">CMC Flow Location</label>
					  
					    <select name="jccflowdept[]" id="jccflowdept" class="form-control" required> 
					    	<option value="">--Select---</option>
					    	<?php 
					    	$master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE parent_name='master-jccflowlocation'");
					    	$mstr_type_dtls_num=mysqli_num_rows($master_type_dtls_sql);
					    	if($mstr_type_dtls_num>0){
					    		while($mstr_type_dtls_row=mysqli_fetch_object($master_type_dtls_sql)){
					    	?>
					    		<option value="<?php echo $mstr_type_dtls_row->id;?>"><?php echo $mstr_type_dtls_row->mstr_type_value;?></option>
					    	<?php
					    		}
					    	}
					    	?>
					    </select>
						<?php } ?>
					</div>
					<input type="hidden" name="jccmatchid" id="jccmatchid" value="<?php echo rand(10,99).time().rand(100,999); ?>"> <!-- ID For Who given the Task to TaskToMatchId -->

				  </div>
				<!--   <div class="col-lg-3">
                    		<div class="form-group">
                    			<?php if(!isset($_GET['id'])) {?>
                    			<label for="arrvl_dt">Arrival Date</label>
                    			     
                    			     	<div class='input-group date' id='datetimepicker1'>
                    			     		<input type="text" name="arrvl_dt[]" id="arrvl_dt" class="form-control" placeholder="YYYY-MM-DD"  value= "" autocomplete="off">
                    			     <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                        </div>
                                     <?php } ?>
                            </div>
                         </div> -->

				  <div class="col-lg-2">
					<div class="form-group"> 
					<?php if(!isset($_GET['id'])) {?>	
                      <label for="trgt_days">Target Days</label>
					  
					    <input type="text" name="trgt_days[]" id="trgt_days" placeholder="Enter Target Days" class="form-control" required autocomplete="off" onkeyup="return getValues();"> 
						<?php } ?>
					</div>
				  </div>
				  <!-- <div class="col-lg-3">
					<div class="form-group"> 
					<?php if(!isset($_GET['id'])) {?>	
                      <label for="actl_days">Actual Days</label>
					  
					    <input type="text" name="actl_days[]" id="actl_days" placeholder="Enter Actual Days" class="form-control"  autocomplete="off" onkeyup="return getValues();"> 
						<?php } ?>
					</div>
				  </div> -->
                  <div class="col-lg-3">
                    <div class="form-group"> 
                    <?php if(!isset($_GET['id'])) {?>   
                      <label for="rspnsble_prsn_id">Responsible Person</label>
                      
                        <select name="rspnsble_prsn_id[]" id="rspnsble_prsn_id"  class="form-control" required=""> 
                            <option value="">--Select--</option>

                            <?php
                            $prsnqry = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1'");
                            while($rsp=mysqli_fetch_object($prsnqry)){
                             echo '<option value="'.$rsp->id.'">'.$rsp->fullname.'</option>';
                            }?>
                        </select>
                        <?php } ?>
                    </div>
                  </div>
                  <div class="col-lg-3">
          <div class="form-group">
          <?php if(!isset($_GET['id'])) {?>   
                      <label for="remrks_gvn">Remarks</label>
            
              <textarea name="remrks_gvn[]" id="remrks_gvn" placeholder="Remarks" class="form-control"  autocomplete="off" ></textarea> 

          <?php } ?>

            
          </div>
          </div>
             <div class="col-lg-1">
                    <div class="form-group">
                        <button class="btn btn-primary btn-xs add_field_button">+</button>
          </div>
          </div>
				</div>
	<!-- 			<div class="col-lg-12">
					<div class="col-lg-3">
                    		<div class="form-group">
                    			<?php if(!isset($_GET['id'])) {?>
                    			<label for="clrnce_dt">Clearance Date</label>
                    			     
                    			     	<div class='input-group date' id='datetimepicker2'>
                    			     		<input type="text" name="clrnce_dt[]" id="clrnce_dt" class="form-control" placeholder="YYYY-MM-DD"  value= "" autocomplete="off">
                    			     <span class="input-group-addon">

                                    <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                        </div>
                                     <?php } ?>
                            </div>
                         </div>
				  <div class="col-lg-3">
					<div class="form-group"> 
					<?php if(!isset($_GET['id'])) {?>	
                      <label for="deviation">Deviation (In Days)</label>
					  
					    <input type="text" name="deviation[]" id="deviation" placeholder="Deviation (In Days)" class="form-control" readonly autocomplete="off"> 
						<?php } ?>
					</div>
				  </div>
          <div class="col-lg-3">
          <div class="form-group"> 
          <?php if(!isset($_GET['id'])) {?> 
                      <label for="deviation_prcnt">Deviation (In Percent)</label>
            
              <input type="text" name="deviation_prcnt[]" id="deviation_prcnt" placeholder="Deviation (In Percent)" class="form-control" readonly autocomplete="off"> 
            <?php } ?>
          </div>
          </div>
				  
</div> -->
          
            
             
             
          
				  
				</div>
				<?php
				   if(isset($_GET['id'])){

				   	$jccfl = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `coll_cmcflowloc` x,`mstr_emp` y WHERE x.`rspnsble_prsn_id`=y.`id` AND x.`cmcflow_match_id`=".$result->cmcflow_match_id);
				   	$k=1;
				   	while($jccqry = mysqli_fetch_object($jccfl)){

				   		if($jccqry->cmcflowloc!=""){
						$master_type_dtls_sql=mysqli_query($con,"SELECT * FROM master_type_dtls WHERE id='$jccqry->cmcflowloc' AND parent_name='master-jccflowlocation'");
						if(mysqli_num_rows($master_type_dtls_sql)>0){
						$cmcflowloc_row=mysqli_fetch_object($master_type_dtls_sql);
						$mstr_type_value=$cmcflowloc_row->mstr_type_value;
						}
					}else{
						$mstr_type_value="";
					}
				?>
	<div id="append" class="col-lg-12">
    <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->cmcflow_match_id;?>">
    <div class="col-lg-12">
        <div class="col-lg-3">
            <div class="form-group">
                <label for="jccflowdept_name">CMC Flow Location</label>
                <input type="text" name="jccflowdept_name[]" id="jccflowdept_name" value="<?php echo $mstr_type_value; ?>" placeholder="Enter CMC Flow Location " class="form-control" required autocomplete="off" readonly> </div>
                <input type="hidden" name="jccflowdept[]" id="jccflowdept" value="<?php echo $jccqry->cmcflowloc; ?>" placeholder="Enter CMC Flow Location " class="form-control" required autocomplete="off" >
        </div>
        <!-- <div class="col-lg-3">
            <div class="form-group">
                <label for="arrvl_dt">Arrival Date</label>
                <div class="input-group date" id="datetimepicker3">
                    <input type="text" name="arrvl_dt[]" id="arrvl_dt" class="form-control" value="<?php echo $jccqry->arrvl_dt; ?>" placeholder="YYYY-MM-DD" value="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span>
                </div>
            </div>
        </div> -->
        <div class="col-lg-2">
            <div class="form-group">
                <label for="trgt_days">Target Days</label>
                <input type="text" name="trgt_days[]" id="trgt_days" value="<?php echo $jccqry->trgt_days; ?>" placeholder="Enter Target Days" class="form-control" required autocomplete="off" onkeyup="return getValues();"> </div>
        </div>
       <!--  <div class="col-lg-3">
            <div class="form-group">
                <label for="actl_days">Actual Days</label>
                <input type="text" name="actl_days[]" id="actl_days" value="<?php echo $jccqry->actl_days; ?>" placeholder="Enter Actual Days" class="form-control" autocomplete="off" onkeyup="return getValues();"> </div>
        </div> -->
          <div class="col-lg-3">
            <div class="form-group">
                <label for="rspnsble_prsn_id">Responsible Person</label>
                <select name="rspnsble_prsn_id[]" id="rspnsble_prsn_id" class="form-control" required="">
                  <?php echo '<option value="'.$jccqry->rspnsble_prsn_id.'">'.$jccqry->fullname .'</option>'; ?>
                    <option value="">--Select--</option>
                    <?php $prsnqry=mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1'"); while($rsp=mysqli_fetch_object($prsnqry)){echo '<option value="'.$rsp->id.'">'.$rsp->fullname.'</option>';}?>
                </select>
            </div>
        </div>
           <div class="col-lg-3">
            <div class="form-group">
                <label for="remrks_gvn">Remarks</label>
                <textarea name="remrks_gvn[]" id="remrks_gvn" placeholder="Remarks" class="form-control" autocomplete="off"><?php echo $jccqry->remrks_gvn; ?></textarea>
            </div>
        </div>
    </div>
<!--     <div class="col-lg-12">
        <div class="col-lg-3">
            <div class="form-group">
                <label for="clrnce_dt">Clearance Date</label>
                <div class="input-group date" id="datetimepicker4">
                    <input type="text" name="clrnce_dt[]" id="clrnce_dt" value="<?php echo $jccqry->clrnce_dt; ?>" class="form-control" placeholder="YYYY-MM-DD" value="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="form-group">
                <label for="deviation">Deviation (In Days)</label>
                <input type="text" name="deviation[]" id="deviation" value="<?php echo $jccqry->deviation; ?>" placeholder="Deviation (In Days)" class="form-control" readonly autocomplete="off"> </div>
        </div>
         <div class="col-lg-3">
          <div class="form-group"> 
          
                      <label for="deviation_prcnt">Deviation (In Percent)</label>
            
              <input type="text" name="deviation_prcnt[]" id="deviation_prcnt" value="<?php echo $jccqry->deviation_prcnt; ?>" placeholder="Deviation (In Percent)" class="form-control" readonly autocomplete="off"> 
            
          </div>
          </div>
      
       
    </div> -->

       
        

    <?php if($k > 1) {?>
  <!--  <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;margin-bottom:5px;">X</button>-->
<?php } ?> 
</div>
			<?php $k++;  }} ?>	
			</div>	
		
			<div class="col-lg-12">
				    <div class="form-group">
                    &nbsp; 
					</div>
			</div>
			
			<div class="col-lg-12">
				<div class="col-lg-6">	
                    <div class="form-group">
                    &nbsp; 
					</div>
				</div>
				<div class="col-lg-6">	
                    <div class="form-group">
                      <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upjccflowsbmt"; } else { echo "jccflowsbmt" ;} ?>" id="jccflowsbmt"
						value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
				    </div>
				</div>
			</div>
			
				</fieldset> 
					</form>
				
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

 <script >
 	
$("#state_id").change(function() { 
        var state = $("#state_id").val();
        if(state != "") {
          $.ajax({
            url:"check_sp.php",
            data:{s_id:state},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#district_id").html(resp);
            }
          });
        } 
    });
 </script>   
 <script>
          
          function getValues() {
            var trgt_days = 0;
            var actl_days = 0;
            var deviation_prcnt = 0;
            
            var obj = document.getElementsByTagName("input");

            for(var i=0; i<obj.length; i++) {

               if(obj[i].name == "trgt_days[]"){ 
                var trgt_days = obj[i].value;
                }
              if(obj[i].name == "actl_days[]"){
                var actl_days = obj[i].value;
               }
              
              if(obj[i].name == "deviation[]") {
                if(trgt_days > 0 && actl_days > 0){
                  obj[i].value = (actl_days-trgt_days);
                 var dev = obj[i].value;
                   }
                else{
                  obj[i].value = 0;
                }
              }
              if(obj[i].name == "deviation_prcnt[]") {

                if(trgt_days > 0 &&  actl_days > 0){

                  obj[i].value = ((dev/trgt_days)*100);
                }
                else{
                  obj[i].value = 0;
                }
              }
            
            }
          }
        </script>    

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
