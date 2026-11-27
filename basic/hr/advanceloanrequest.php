<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<?php                           //Insert query for store data.

if (isset($_POST['advloanreq'])) { //insert query
    // $name_id = $_SESSION['ERP_SESS_ID'];$_SESSION['ERP_SESS_FULLNAME']
	$emp_srvc_reg_id = mysqli_real_escape_string($con, $_POST['emp_srvc_reg_id']);
     $name_id = mysqli_real_escape_string($con, $_POST['fullname_id']);
	$department_id = mysqli_real_escape_string($con, $_POST['department_id']);
	$location_id = mysqli_real_escape_string($con, $_POST['location_id']);
     $org_id = mysqli_real_escape_string($con, $_POST['org_id']);
     $doj = mysqli_real_escape_string($con, $_POST['doj']);
     $salary = mysqli_real_escape_string($con, $_POST['salary']);
     $l_amount = $_POST['l_amount'];
    $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
    $message= mysqli_real_escape_string($con, $_POST['message']);
     $created_on = date('Y-m-d H:i:s');
	$tl_remark = '';
	
	$sa_remark = '';
	
	$hr_remark = '';
	
	$f_remark = '';
	$loan_id = '';
	$loan_date = '';
     
    $req = mysqli_query($con,"SELECT `id` FROM `hr_advanceloan_request` order by `id` DESC limit 1;");
    $count = mysqli_num_rows($req);
    if($count >= 1) {
    $get_last_id = mysqli_fetch_object($req);
        //echo $get_last_id->id;
        $digitc = $get_last_id->id+1;
        //echo $digitc.'<br>';
    $req_id = 'LAREQ/'.$digitc;
        //echo $req_id;
    } else {
    $req_id = 'LAREQ/1';
    }
    $insqry = "INSERT INTO hr_advanceloan_request (emp_srvc_reg_id, req_id,  fullname_id, org_id, department_id, location_id, doj, salary, l_amount, purpose, message,tl_app,tl_remark,sa_app,sa_remark,hr_app,hr_remark,f_app,f_remark, created_on, status,loan_id,loan_date) VALUES('$emp_srvc_reg_id', '$req_id', '$name_id', '$org_id', '$department_id', '$location_id', '$doj', '$salary', '$l_amount', '$purpose', '$message','0', '$tl_remark','0','$sa_remark','0','$hr_remark','0','$f_remark','$created_on','1','$loan_id','$loan_date')";
    $sql=mysqli_query($con, $insqry);
        
    
    
    if ($sql) {
        $msg="Loan Application Added Successfully";
    }
    
}
?>
<?php                                                      // query for update  edited data.
if(isset($_POST['upadvloan'])){ //update query
    
	$req_id=$_POST['req_id'];
    
    
    $l_amount = $_POST['l_amount'];
     
     $purpose = mysqli_real_escape_string($con, $_POST['purpose']);
     
     $message = mysqli_real_escape_string($con, $_POST['message']);


    $upsql = mysqli_query($con, "UPDATE `hr_advanceloan_request` SET `l_amount`='$l_amount',`purpose`='$purpose',`message`='$message' WHERE req_id='$req_id'");


if($upsql) { 
$msg="Advance Loan Request Updated Successfully."; 

}



}

?>
<?php                         //fetch query for edit record.
if(isset($_GET['id'])){ 

    $req_id=$_GET['id'];

    $ftqry = mysqli_query($con, "SELECT x.*,y.organisation FROM hr_advanceloan_request x, prj_organisation y  WHERE req_id='$req_id' AND x.org_id=y.id ");
    $result =mysqli_fetch_object($ftqry);

}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Edit Details :"; } else { echo "Advance Loan Request :" ;} ?> : Suryam Group</title>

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
$("#advloanreq").click(function(){
 var l_amount = $("#l_amount").val();
 var purpose = $("#purpose").val();
var message = $("#message").val();
 var no = /^[0-9]+\.?[0-9]*$/;

 // alert(loan_amt);
if (l_amount == ''){

$('#l_amount').css("border","2px solid #ec1313");
alert("Enter Loan Amount.");
$('#l_amount').focus();
return false;
}
    else if (!l_amount.match(no)){

$('#l_amount').css("border","2px solid #ec1313");
alert("Enter Digit.");
$('#l_amount').focus();
return false;
}
else if (purpose == ''){
$('#l_amount').css("border","1px solid #D3D3D3");

$('#purpose').css("border","2px solid #ec1313");
alert("Enter Purpose.");
$('#purpose').focus();
return false;
}
else if (message == ''){
$('#l_amount, #purpose').css("border","1px solid #D3D3D3");


$('#message').css("border","2px solid #ec1313");
alert("Enter Any Message");
$('#message').focus();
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

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			  <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                       <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Edit Details :"; } else { echo "Advance Loan Request :" ;} ?></h4>
               <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
                        
               <span style="float:right;">
                            <a href="mngadvloanapply.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->   
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                        <fieldset><legend><h5><b>Loan Details:</b></h5></legend>
		<?php

        if(isset($_SESSION['ERP_SESS_ID'])){
        $session_id = $_SESSION['ERP_SESS_ID'];
       
        $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
        $res = mysqli_fetch_object($qry);
        $a = $res->mstr_ref_id;
        if($a == 0){
			
    $ftchfrmdata = mysqli_query($con, "SELECT x.id, x.fullname,y.id,y.date_of_joining, y.total_ctc, y.org_nm, y.department_id, y.location_id, z.organisation FROM mstr_emp x, hr_employee_service_register y, prj_organisation z WHERE x.id=y.emp_name AND y.org_nm= z.id AND x.id='$session_id'");
  $mstrdata =mysqli_fetch_object($ftchfrmdata);
          
        } else {
          
    $ftchfrmdata = mysqli_query($con, "SELECT x.id, x.mstr_ref_id, x.fullname, y.id,y.emp_name,y.date_of_joining, y.org_nm, y.total_ctc,y.department_id,y.location_id, z.organisation FROM mstr_emp x, hr_employee_service_register y, prj_organisation z WHERE x.mstr_ref_id=y.ref_id AND y.org_nm= z.id AND y.ref_id='$a'");
  $mstrdata =mysqli_fetch_object($ftchfrmdata);
	
   
        }
        }
        //query to fetch master data
        ?>


                            <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="name_id">Name</label>
										   
									<!--Hidden Input for edit request id.-->
										   <input type="hidden" name="req_id" id="" value="<?php if(isset($_GET['id'])){echo $result ->req_id ;}?>" class="form-control" autocomplete="off" readonly> 
								     <!--Hidden Input for name_id id.-->
										   <input type="hidden" name="emp_srvc_reg_id" id="" value="<?php if(isset($_GET['id'])){echo $result ->emp_srvc_reg_id ;}else{ echo $mstrdata->id;} ?>" class="form-control" autocomplete="off" readonly> 
                                        
									<!--Hidden Input for name_id id.-->
										   <input type="hidden" name="fullname_id" id="" value="<?php if(isset($_GET['id'])){echo $result ->fullname_id ;}else{ echo $_SESSION['ERP_SESS_ID'];} ?>" class="form-control" autocomplete="off"  readonly> 
										   
								    <!--Hidden Input for department id.-->
										   <input type="hidden" name="department_id" id="" value="<?php if(isset($_GET['id'])){echo $result ->department_id ;}else{ echo $mstrdata->department_id;} ?>" class="form-control" autocomplete="off"  readonly> 
								    <!--Hidden Input for location id.-->
										   <input type="hidden" name="location_id" id="" value="<?php if(isset($_GET['id'])){echo $result ->location_id ;}else{ echo $mstrdata->location_id;} ?>" class="form-control" autocomplete="off"  readonly> 
										   
										   
                                          <input type="text" name="fullname" id="name_id" value="<?php if(isset($_GET['id'])){echo $_SESSION['ERP_SESS_FULLNAME'];}else{ echo $mstrdata->fullname;} ?>" class="form-control" autocomplete="off" placeholder="Name" readonly> 
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-lg-6">
                                     <div class="form-group">
                                        <label for="org_id">Organisation</label>
                                        
                                        
                                          <select name="org_id" id="organisation" class="form-control" autocomplete="off" readonly >
											  <option value="<?php if(isset($_GET['id'])){echo $result ->org_id ;}else{ echo $mstrdata->org_nm;} ?>">
											  <?php if(isset($_GET['id'])){echo $result ->organisation ;}else{ echo $mstrdata->organisation;}?></option></select>
                                  
                                     </div>
                                </div> 
                                                   

                        </div>
                         <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="doj">DOJ</label>
                                        
                                          <input type="text" name="doj" id="doj" value="<?php if(isset($_GET['id'])){ echo $result->doj;}else{ echo $mstrdata->date_of_joining;} ?>" class="form-control"  autocomplete="off" placeholder="DOJ" readonly> 
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-lg-6">
                                     <div class="form-group">
                                        <label for="salary">Salary</label>
                                        <div class="input-group">
                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                      <input type="text" name="salary" id="salary"  class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->salary;}else{ echo $mstrdata->total_ctc;} ?>" autocomplete="off" placeholder="Salary" readonly>
                                          </div>
                                  
                                     </div>
                                </div>

                        </div>
                        <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="need">Need(Amount)</label>
                                         <div class="input-group">
                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        
                                            <input type="text" name="l_amount" id="l_amount"  class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->l_amount;} ?>" autocomplete="off" placeholder="Loan Amount"> </div>
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-lg-6">
                                     <div class="form-group">
                                        <label for="purpose">Purpose</label>
                                <input type="text" name="purpose" id="purpose"  value="<?php if(isset($_GET['id'])){ echo $result->purpose;} ?>" class="form-control" autocomplete="off" placeholder="Purpose"> 
                                  
                                     </div>
                                </div>

                        </div>


                        </fieldset>
                        
                        <fieldset>
                        <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="message">Message</label><br>

           <textarea name="message" id="message"  class="form-control" rows="3" autocomplete="off" ><?php if(isset($_GET['id'])){ echo $result->message;} ?></textarea>
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-lg-6">
                                     <div class="form-group">
                                        
                                          
                                  
                                     </div>
                                </div>

                        </div>
                        </fieldset>

                            <div class="col-lg-12">
                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upadvloan"; } else { echo "advloanreq" ;} ?>" id="advloanreq" value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                                 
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
