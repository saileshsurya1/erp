<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php  // For Remarks Box Query
if(isset($_POST['remarkssbmt'])) // Add Query
{ 
$referno = $_POST['referno'];
$personid = $_POST['personid'];
$reportby = $_POST['reportby'];

$remarks = mysqli_real_escape_string($con,$_POST['remarks']);

$created_on = date('Y-m-d H:i:s');

$inqry="INSERT INTO `coll_jccbillingstatusremarks` (`refno`, `perid`, `remarks`, `created_on`,`reportby`, `status`) VALUES ('$referno', '$personid', '$remarks','$created_on','$reportby', '1')";


$sql = mysqli_query($con , $inqry);
	            
if($sql) { $msg = "Remarks is Recorded Successfully."; }
}
?>


<?php
if(isset($_POST['jccsbmt']) && isset($_GET['pid'])) // For Update The JCC Billing Status
		{
$pid = $_GET['pid'];
$spid = $_GET['spid'];
$state_id = $_GET['state_id'];
$district_id = $_GET['district_id'];
$jccmatchid = $_POST['jccflow_match_id'];

$n_sites = $_POST['n_sites'.$jccmatchid];
$c_sites = $_POST['c_sites'.$jccmatchid];
$p_sites = $_POST['p_sites'.$jccmatchid];
$clracc =  $_POST['clracc'.$jccmatchid];

$refno = $pid.$spid.$jccmatchid;

$num_results = count($_POST['jccdept_'.$jccmatchid]);
for($i = 0; $i < $num_results;  $i++)
  {
    $jccflowdept = $_POST['jccdept_'.$jccmatchid][$i];
	$jccflowdeptval[] = "$jccflowdept"; // Hold the datas on array.
  }

$values = implode(",", $jccflowdeptval); // Implode with comma value and insert into the column.
$values = mysqli_real_escape_string($con,$values);

$upqry = mysqli_query($con,"UPDATE `coll_jccbillingstatus` SET `n_sites` = '$n_sites' ,`c_sites` = '$c_sites', `p_sites` = '$p_sites', `jccflowdeptval` = '$values', `clracc` = '$clracc'  WHERE `refno` = '$refno'"); 
		
		if($upqry) { $msg = "JCC Billing Status Updated Successfully."; }
		}
?>

<?php
if(isset($_GET['pid'])) // Fetch query w.r.t `id` 
{
$pid = $_GET['pid'];
$spid = $_GET['spid'];
$state_id = $_GET['state_id'];
$district_id = $_GET['district_id'];

$jccquery = mysqli_query($con,"SELECT * FROM `coll_jccbillingstatus` WHERE `pid` = $pid AND `spid` = $spid AND `state_id` = $state_id AND `district_id` = $district_id ");
$getrows = mysqli_fetch_array($jccquery);
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>JCC Billing Status: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">JCC Billing Status</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
			<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>		
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span><!--<button onClick='javascript:location.href="addjccflow.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD JCC DOCUMENTS FLOW</button> -->&nbsp;
								</span>
							</div>
							
														
                            <!-- /.panel-heading -->
                            <div class="panel-body">
							
                                <div class="table-responsive">
				<!-- Block for Get Details  -->				
				<div class="col-lg-12">
					<form method="GET">
                    <div class="col-lg-3">	
					<div class="form-group">
                      <label for="pname">Project Name</label>
						<select name="pid" id="pid" class="form-control" onchange="change_status(this.value);" required>
											<option selected value="">--Select Project--</option>
											<?php
												$pq = "SELECT * FROM `coll_project` WHERE `status`='1' order by `pname` ASC"; 
												$pfq=mysqli_query($con,$pq); 

												while ($pgq = mysqli_fetch_object($pfq))
														{ 
													echo '<option value="'. $pgq->id . '">' . $pgq->pname .'</option>';
														}
											?>
						</select>
                    </div>
					</div> 
					<div class="col-lg-3">	
								<div class="form-group"> 
								        <label for="spid">Sub Project Name</label>
							            <select name="spid" id="spid" class="form-control">
											<option value="">--Select Sub-Project--</option>
										</select> 
							    </div>
					</div>
					

										<div class="col-lg-3">
                                <div class="form-group">
                                    <label for="state_id">State</label>
                                    <select name="state_id" id="state_id"  class="form-control" required>

                                        
                                    <option value="">--Select--</option>
                                     <?php
                                    
                                                $qry = "SELECT * FROM crmwtp_state WHERE status='1' ";
                                                $res = mysqli_query($con,$qry );
                                                while ($restat = mysqli_fetch_object($res))
                                                {
                                                    echo '<option value="'. $restat->id .'">'. $restat->sname .'</option> ';
                                                }
                                           ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="district_id">District</label>
                                    <select name="district_id" id="district_id"  class="form-control" required="">
                                   
                                          <option value="">--Select--</option>
                                   
                                    </select>
                                </div>
                            </div>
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
					<div class="col-lg-3">	
                    <div class="form-group">
					  <label for="getdetails">&nbsp;</label>
                      <input type="submit" value="Get Details" class="btn btn-success mr-2" style="margin-top: 25px;">
				    </div>
					</div>
					
				    </form>
				</div>
				
				<!-- // End block for Get Details.  -->
<?php
if(isset($_GET['pid'])) // For Getting the data w.r.t project id, sub-project id, location id.
		{

$pid = $_GET['pid'];
$spid = $_GET['spid'];
$state_id = $_GET['state_id'];
$district_id = $_GET['district_id'];

$qry = mysqli_query($con,"SELECT * FROM `vw_jccflow` WHERE `pid` =".$pid." AND `spid` =".$spid." AND `state_id` =".$state_id." AND `district_id` =".$district_id."  AND `status`='1' order by `id` DESC"); 

$count = mysqli_num_rows($qry); // If 0 then records not found.

$i=0;		
while($fetch = mysqli_fetch_object($qry))
{
$i++;

$jccmatchid = $fetch->jccflow_match_id;
$refno = $pid.$spid.$jccmatchid;

$jccquery = mysqli_query($con,"SELECT * FROM `coll_jccbillingstatus` WHERE `pid` = $pid AND `spid` = $spid AND `state_id` =$state_id AND `district_id`=$district_id AND `refno` = '$refno'");
$getrows = mysqli_fetch_array($jccquery);
?>

<script type="text/javascript">
    $(document).ready(function(){
        $("#n_sites<?php echo $fetch->jccflow_match_id; ?>, #c_sites<?php echo $fetch->jccflow_match_id; ?>").keyup(function(){
           // alert($(this).val());
			var n_sites = $('#n_sites<?php echo $fetch->jccflow_match_id; ?>').val(); // Get
			var c_sites = $('#c_sites<?php echo $fetch->jccflow_match_id; ?>').val(); // Get
			
			$('#p_sites<?php echo $fetch->jccflow_match_id; ?>').val(n_sites-c_sites); //Set
        });
    })
</script>

					
			                        <table class="table table-striped" border='0'>
                                        <thead> 
										
											<tr> <hr/>
												<th colspan='14'> 
												<p>Project Name: <span style="color: #0a20c5;"><?php if ( ! empty( $fetch ) ) { echo strtoupper($fetch->pname); } ?></span> </p> 
												<p>Sub-Project Name: <span style="color: #0a20c5;"><?php if ( ! empty( $fetch ) ) { echo strtoupper($fetch->spname); } ?></span> </p> 
												<p>Location: <span style="color: #0a20c5;"><?php if ( ! empty( $fetch ) ) { echo strtoupper($fetch->sname.' '.','.' '.$fetch->distname); } ?></span> </p>
												<p>Project Manager: <span style="color: #0a20c5;"><?php if ( ! empty( $fetch ) ) { echo strtoupper($fetch->fullname); } ?></span> </p>
												</th>
											</tr>
							<form name="form" method="post" class="forms-sample">				
											<tr> 
												<th colspan='4' style="color: #d1230e;">WORK DETAILS</th>
												<th colspan='10' style="color: #d1230e;">JCC STATUS</th>
											</tr>
		
											<tr> 
												<th>Slno</th>
												<th>No.of Sites</th>
												<th>Completed Sites</th>
												<th>Pending Sites</th>
												<th style="color: #d1230e;">|</th>
												<?php		
												$qry_jccflowdept = mysqli_query($con, "SELECT * FROM `coll_jccflowdept` WHERE `jccflow_match_id` = '$fetch->jccflow_match_id'");
													while($fch_jccflowdept = mysqli_fetch_object($qry_jccflowdept))
														{
															echo "<th>".strtoupper($fch_jccflowdept->jccflowdept)."</th>";		
														}
												?>												
												<th>Clear Account</th>
												<th colspan='2'>&nbsp;</th>												
											</tr> 
											
										</thead> 
                                        <tbody>

										<tr>  
												<td><?php echo $i; ?></td> 
												<td><input type='text' name='n_sites<?php echo $fetch->jccflow_match_id; ?>' id='n_sites<?php echo $fetch->jccflow_match_id; ?>' class='form-control' style='width: 50px;' value="<?php echo $getrows['n_sites']; ?>" required></td>
												<td><input type='text' name='c_sites<?php echo $fetch->jccflow_match_id; ?>' id='c_sites<?php echo $fetch->jccflow_match_id; ?>' class='form-control' style='width: 50px;' value="<?php echo $getrows['c_sites']; ?>" required></td>
												<td><input type='text' name='p_sites<?php echo $fetch->jccflow_match_id; ?>' id='p_sites<?php echo $fetch->jccflow_match_id; ?>' class='form-control' style='width: 50px;' value="<?php echo $getrows['p_sites']; ?>" readonly></td>
												<td style="color: #d1230e;">|</td>
<?php 
// explode() Used for string value to array separating values by comma.			
$jccval = $getrows['jccflowdeptval'];
$jccdeptval = explode(",", $jccval);
?>											
												<?php 
												$count = mysqli_num_rows($qry_jccflowdept);
												
												$x=0;
												$count = $count - 1; // $count is hold one decrease value bcoz explode() indexes starts with 0 value.
												while($x <= $count) 
															{
													echo "<td><input type='text' name='jccdept"."_$fetch->jccflow_match_id"."[]' id='jccdept"."_$fetch->jccflow_match_id' class='form-control' style='width: 50px;' value='$jccdeptval[$x]' required></td>";	
													
													$x++;
															} 
												?>
												<td><input type='text' name='clracc<?php echo $fetch->jccflow_match_id; ?>' id='c_accounts<?php echo $fetch->jccflow_match_id; ?>' class='form-control' style='width: 50px;' value="<?php echo $getrows['clracc']; ?>" required> </td>
												
												<td>
												<input type='hidden' name='jccflow_match_id' value='<?php echo $fetch->jccflow_match_id; ?>'>
												<input type="submit" name="jccsbmt" id="jccsbmt" value="SAVE" class="btn btn-success mr-2"> </td>
												
												<td>
												<input type="button" name="rmrks<?php echo $fetch->jccflow_match_id; ?>" id="rmrks<?php echo $fetch->jccflow_match_id; ?>" value="Give Remarks" class="btn btn-primary mr-2" style="float:right;">
												</td>
												
										</tr> 
										
									</form>
<script>
// This Script is Dynamic Hide/Show for "Remark Box" Table.
$(document).ready(function(){
	$("#showrmrks<?php echo $fetch->jccflow_match_id; ?>").hide();
	
    $("#rmrks<?php echo $fetch->jccflow_match_id; ?>").click(function(){
        $("#showrmrks<?php echo $fetch->jccflow_match_id; ?>").show();
    });
    $("#crmrks<?php echo $fetch->jccflow_match_id; ?>").click(function(){
        $("#showrmrks<?php echo $fetch->jccflow_match_id; ?>").hide();
    });
});
</script>
									<tr> 
										    <td colspan='14'>
												<table class="table table-striped" id="showrmrks<?php echo $fetch->jccflow_match_id; ?>" border='5'>
												
												<tr>
												<td colspan='2'>
												<form name="remarks" method="post">
												
												<select name="personid" id="personid" class="form-control" required>
													<option value="">---Responsible Person---</option>
											<?php
												$eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
												$efq=mysqli_query($con,$eq); 

												while ($egq = mysqli_fetch_object($efq))
														{ 
													echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
														}
											?>
												</select>
						
												<input type="hidden" name="referno" value="<?php echo $refno; ?>"> <!-- Reference Code For Matching Data(s) -->
												<input type="hidden" name="reportby" value="<?php echo $_SESSION['CRMWTP_SESS_FULLNAME']; ?>"> <!-- ID For Who give the Report -->
												<textarea name="remarks" id="remarks" class="form-control" rows="3" style="margin-top:5px;" required></textarea>
												<input type="submit" name="remarkssbmt" id="remarkssbmt" value="Put Remarks" class="btn btn-success mr-2" style="margin-top:5px; float:right;">
												
												</form>
												</td>
												</tr>
												
												<tr> 
												<th>#</th> 
												<th>Responsible Person</th>
												<th>Remarks</th> 
												<th>Report By</th>
												<th>Recorded Date</th>
												<th>
												<button id="crmrks<?php echo $fetch->jccflow_match_id; ?>" class="btn btn-danger mr-2"><strong>Close</strong></button>
												</th>
												</tr>
<?php		

$qry_rmks = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `coll_jccbillingstatusremarks` x, `mstr_emp` y WHERE x.`perid` = y.`id` AND x.`refno` = '$refno' AND x.`status` = '1' ORDER BY x.`id` ASC");
		 					
$p = 1;
	while($fch_rmks = mysqli_fetch_object($qry_rmks))
		{
			
				
?>	
												<tr> 
												<td><?php echo $p; ?></td> 
												<td><?php echo $fch_rmks->fullname; ?></td>
												<td><?php echo $fch_rmks->remarks; ?></td>
 												<td><?php echo $fch_rmks->reportby; ?></td> 
												<td><?php echo $fch_rmks->created_on; ?></td> 
												<td>&nbsp;</td>												
												</tr>
												
<?php $p++; } 	?>
												</table> 
											</td>			
									</tr>
									
                                        </tbody>
                                    </table>
								

		<?php  } ?>	
					<?php if ($count==0) { echo "<strong style='color: #ec0730;'>No Records Found! Try with Another Combination. </strong>"; } ?>
        
		<?php } ?>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
	       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
