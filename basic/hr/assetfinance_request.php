<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('function.php'); ?>
<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: assetfinance_request.php
            # About Page: This page is used for adding asset finance request details.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 

            # Modification By: Sradha Suman Behera
            # Modification Date:2022-02-11,2022-04-08 

            # Linked Page(s): mngassetfinancerequest.php
            # Database Tables: hr_assetfinance_request
        -->


<?php                           //Insert query for store data.

if (isset($_POST['assetfinancereq'])) { //insert query
    // $name_id = $_SESSION['ERP_SESS_ID'];$_SESSION['ERP_SESS_FULLNAME']
	$emp_srvc_reg_id = mysqli_real_escape_string($con, $_POST['emp_srvc_reg_id']);
     $name_id = mysqli_real_escape_string($con, $_POST['name_id']);
	$dept_id = mysqli_real_escape_string($con, $_POST['dept_id']);
	$loc_id = mysqli_real_escape_string($con, $_POST['loc_id']);
     $org_id = mysqli_real_escape_string($con, $_POST['org_id']);
     $doj = mysqli_real_escape_string($con, $_POST['doj']);
     $salary = mysqli_real_escape_string($con, $_POST['salary']);
     $afl_amount = $_POST['afl_amount'];
    $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
    $message= mysqli_real_escape_string($con, $_POST['message']);
     $created_on = date('Y-m-d H:i:s');
	
	$tl_remark = '';
	
	$sa_remark = '';
	
	$hr_remark = '';
	
	$f_remark = '';
	$astfin_id = '';
	$astfin_date = '';
     
    $ftchreq_id = mysqli_query($con,"SELECT `id` FROM `hr_assetfinance_request` order by `id` DESC limit 1;");
$count = mysqli_num_rows($ftchreq_id);
if($count >= 1) {
$get_lastreq_id = mysqli_fetch_object($ftchreq_id);
$astc = $get_lastreq_id->id+1;
$af_req_id = 'AFREQ/'.$astc;
} else {
$af_req_id = 'AFREQ/1';
}
$afinsqry = "INSERT INTO hr_assetfinance_request (emp_srvc_reg_id, af_req_id, name_id, org_id, dept_id, loc_id, doj, salary, afl_amount, purpose, message, tl_appr, tl_remark, sa_appr, sa_remark, hr_appr, hr_remark,f_appr, f_remark, created_on, status, astfinl_id, astfinl_date) VALUES('$emp_srvc_reg_id', '$af_req_id', '$name_id', '$org_id', '$dept_id', '$loc_id', '$doj', '$salary', '$afl_amount', '$purpose', '$message','0', '$tl_remark','0','$sa_remark','0','$hr_remak','0','$f_remark','$created_on','1','$astfin_id','$astfin_date')";
$afinsrs=mysqli_query($con, $afinsqry);
    


if ($afinsrs) {
    $afmsg="Asset Finance Request Added Successfully";
}

}
?>




<?php                                                      // query for update  edited data.
if(isset($_POST['upassetfinance'])){ //update query
    
	$af_req_id=$_POST['af_req_id'];
    
    
    $afl_amount = $_POST['afl_amount'];
     
     $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
     
     $message = mysqli_real_escape_string($con, $_POST['message']);


    $upafsql = mysqli_query($con, "UPDATE `hr_assetfinance_request` SET `afl_amount`='$afl_amount',`purpose`='$purpose',`message`='$message' WHERE af_req_id='$af_req_id'");


if($upafsql) { 
$afmsg=" Request Updated Successfully."; 

}



}

?>

<?php                         //fetch query for edit record.
if(isset($_GET['id'])){ 

    $af_req_id=$_GET['id'];

    $afftchqry = mysqli_query($con, "SELECT x.*,y.organisation FROM hr_assetfinance_request x, prj_organisation y  WHERE af_req_id='$af_req_id' AND x.org_id=y.id ");
    $afftchresult =mysqli_fetch_object($afftchqry);

}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Edit Details :"; } else { echo "Asset Finance Request :" ;} ?> : Suryam Group</title>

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


<!------------------------------------------------Validation Script-------------------------------------------------------------->
<script type="text/javascript">      
$(document).ready(function(){
$("#assetfinancereq").click(function(){

 
 var afl_amount = $("#afl_amount").val();
 var afpurpose = $("#afpurpose").val();
 var afmessage = $("#afmessage").val();
 var no = /^[0-9]+\.?[0-9]*$/;
	
if (afl_amount == ''){
$('#afl_amount').css("border","2px solid #ec1313");
alert("Enter Asset Finance Amount.");
$('#afl_amount').focus();
return false;
}


 else if (!afl_amount.match(no)){

$('#afl_amount').css("border","2px solid #ec1313");
alert("Enter Digit.");
$('#afl_amount').focus();
return false;
}
else if (afpurpose == ''){
$('#afl_amount').css("border","1px solid #D3D3D3");



$('#afpurpose').css("border","2px solid #ec1313");
alert("Enter Purpose.");
$('#afpurpose').focus();
return false;
}
else if (afmessage == ''){
$('#afl_amount, #afpurpose').css("border","1px solid #D3D3D3");


$('#afmessage').css("border","2px solid #ec1313");
alert("Enter Any Message");
$('#afmessage').focus();
return false;
}

else{
    return true;
}

    });
    });



</script>

    </head>
    <body>
                <?php $result = dynamicAccess($con);
                      ?>
        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			  <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                       <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Edit Details :"; } else { echo "Asset Finance Request :" ;} ?></h4>
               <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
                        
               <span style="float:right;">
                            <a href="mngassetfinancerequest.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->   
                <?php if(isset($afmsg)) { echo "<i style=color:#33D15B;>".$afmsg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                       
         <?php $result = dynamicAccess($con);
                      ?>
                      <fieldset>

                            <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="name_id">Name</label>
										   
									<!--Hidden Input for edit request id.-->
										   <input type="hidden" name="af_req_id" id="" value="<?php if(isset($_GET['id'])){echo $afftchresult ->af_req_id ;}?>" class="form-control" autocomplete="off" readonly> 
								     <!--Hidden Input for name_id id.-->
										   <input type="hidden" name="emp_srvc_reg_id" id="" value="<?php if(isset($_GET['id'])){echo $afftchresult ->emp_srvc_reg_id ;}else{ echo $result[1];} ?>" class="form-control" autocomplete="off" readonly> 
                                        
									<!--Hidden Input for name_id id.-->
										   <input type="hidden" name="name_id" id="" value="<?php if(isset($_GET['id'])){echo $afftchresult ->name_id ;}else{ echo $result[0];} ?>" class="form-control" autocomplete="off"  readonly> 
										   
								    <!--Hidden Input for department id.-->
										   <input type="hidden" name="dept_id" id="" value="<?php if(isset($_GET['id'])){echo $afftchresult ->dept_id ;}else{ echo $result[8]; } ?>" class="form-control" autocomplete="off"  readonly> 
								    <!--Hidden Input for location id.-->
										   <input type="hidden" name="loc_id" id="" value="<?php if(isset($_GET['id'])){echo $afftchresult ->loc_id ;}else{ echo $result[6];} ?>" class="form-control" autocomplete="off"  readonly> 
										   
										   
                                          <input type="text" name="fullname" id="name_id" value="<?php if(isset($_GET['id'])){echo $_SESSION['ERP_SESS_FULLNAME'];}else{ echo $result[2];} ?>" class="form-control" autocomplete="off" placeholder="Name" readonly> 
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-lg-6">
                                     <div class="form-group">
                                        <label for="org_id">Organisation</label>
                                        
                                        
                                          <select name="org_id" id="organisation" class="form-control" autocomplete="off" readonly >
											  <option value="<?php if(isset($_GET['id'])){echo $afftchresult ->org_id ;}else{ echo $result[5];} ?>">
											  <?php if(isset($_GET['id'])){echo $afftchresult ->organisation ;}else{ echo $result[14];}?></option></select>
                                  
                                     </div>
                                </div> 
                                                   

                        </div>
                         <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="doj">DOJ</label>
                                        
                                          <input type="text" name="doj" id="doj" value="<?php if(isset($_GET['id'])){ echo $afftchresult->doj;}else{ echo $result[3];} ?>" class="form-control"  autocomplete="off" placeholder="DOJ" readonly> 
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-lg-6">
                                     <div class="form-group">
                                        <label for="salary">Salary</label>
                                        <div class="input-group">
                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                      <input type="text" name="salary" id="salary"  class="form-control" value="<?php if(isset($_GET['id'])){ echo $afftchresult->salary;}else{ echo $result[4];} ?>" autocomplete="off" placeholder="Salary" readonly>
                                          </div>
                                  
                                     </div>
                                </div>

                        </div>
                        <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="afamount">Amount</label>
                                         <div class="input-group">
                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        
                                            <input type="text" name="afl_amount" id="afl_amount"  class="form-control" value="<?php if(isset($_GET['id'])){ echo $afftchresult->afl_amount;} ?>" autocomplete="off" placeholder="Loan Amount"> </div>
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-lg-6">
                                     <div class="form-group">
                                        <label for="purpose">Purpose</label>
                                <input type="text" name="purpose" id="afpurpose"  value="<?php if(isset($_GET['id'])){ echo $afftchresult->purpose;} ?>" class="form-control" autocomplete="off" placeholder="Purpose"> 
                                  
                                     </div>
                                </div>

                        </div>


                        </fieldset>
                        
                        <fieldset>
                        <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="message">Message</label><br>

           <textarea name="message" id="afmessage"  class="form-control" rows="3" autocomplete="off" ><?php if(isset($_GET['id'])){ echo $afftchresult->message;} ?></textarea>
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-lg-6">
                                     <div class="form-group">

										 
                                          
                                  
                                     </div>
                                </div>

                        </div>
                        </fieldset>

                            <div class="col-lg-12">
                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upassetfinance"; } else { echo "assetfinancereq" ;} ?>" id="assetfinancereq" value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                                 
                            </div>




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

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
