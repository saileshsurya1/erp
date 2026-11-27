<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('function.php'); ?>


<?php      

//Fetching data for dynamic access.
/*$slid = $_SESSION['ERP_SESS_ID'];

          $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");

          $res = mysqli_fetch_object($qry);
          $m_ref = $res->mstr_ref_id;
          if($m_ref == 0){
			
           $ftchmstrdata = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$slid'");
                                                           
                       
           } else {
          
           $ftchmstrdata = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
                                                               
            }
           $afmstrdata =mysqli_fetch_object($ftchmstrdata);

              $loc_id = $afmstrdata->location_id;
              $loc_type = $afmstrdata->loc_type;
              $dept_id = $afmstrdata->department_id;
              $hlevel = $afmstrdata->hierarchy_level;*/
             $result = dynamicAccess($con);
                  


//Approval Update
if(isset($_POST['earlysalapproval'])){    

 $esal_req_id = $_POST['early_sal_req_id'];
 $emp_srvc_reg_id1 = $_POST['emp_srvc_reg_id'];
 $remark = mysqli_real_escape_string($con, $_POST['remark']);
//------------------------------------------------------------ Setting Up the user id's for Super Admins.	 
$superadminID = array("1","12","42","215"); 
  if (in_array($_SESSION['ERP_SESS_ID'], $superadminID))  
   
   {
$sql = mysqli_query($con, "UPDATE hr_earlysalary_request SET sa_appr = '2', sa_msg = '$remark' WHERE early_sal_req_id='$esal_req_id'");
   }
    
    //-------------------------------------------------------------------- Setting Up the user id's for Finance Head.	
/*$fID = array("8","216","13"); 
  if (in_array($_SESSION['ERP_SESS_ID'], $fID))*/
    else if($result[8] == '2' && $result[9] == '1')
      {
	   $esal_req_idf = $_POST['early_sal_req_id'];
	                           //-------------------------------checking TL Approval(Finance) Exist or Not
            $ftchtlappr_f = mysqli_query($con, "SELECT dept_id,tl_appr FROM hr_earlysalary_request WHERE early_sal_req_id='$esal_req_idf'");
            $ftchtlappr_frs =mysqli_fetch_object($ftchtlappr_f);
	 
            if($ftchtlappr_frs->tl_appr =='0' && $ftchtlappr_frs->dept_id=='2')
	            {         
				//-------------------------------Update TL Approval(Finance).
		     $sql = mysqli_query($con, "UPDATE hr_earlysalary_request SET tl_appr = '1', tl_msg = '$remark' WHERE early_sal_req_id='$esal_req_idf'");
	           }
	        else{
		       //-------------------------------Loan ID and Loan date Calculation Part.
		           $esal_date = date('Y-m-d H:i:s');
	                //$esal_id = date("Ymdsih");          //-------------------------------Calculating Loan Id
	                $loanid = mysqli_query($con,"SELECT `id` FROM `hr_earlysalary_request` WHERE early_sal_req_id='$esal_req_idf'");
                     $count = mysqli_num_rows($loanid);
                     if($count == 1) {
                     $get_last_id = mysqli_fetch_object($loanid);
                    $esalc = $get_last_id->id;
                         
                    $esal_id = 'SA/PR'.$esalc;

                                     } 
		            else {
                         $esal_id = 'SA/PR1';
			             }   
                //echo $esal_id;
				//-------------------------------.
				
				//-------------------------------Update Finance Approval Approval
		      $sql = mysqli_query($con, "UPDATE hr_earlysalary_request SET f_appr = '4' , f_msg = '$remark', esadv_id='$esal_id', esadv_date='$esal_date' WHERE early_sal_req_id='$esal_req_idf'");
                 
	          if($sql){
		          $created_on2 = date('Y-m-d H:i:s');
                  
                  
                  $fetchmonth = mysqli_query($con,"SELECT x.*,y.`fullname_id` FROM `hr_earlysalary_emi_details` x, `hr_earlysalary_request` y WHERE x.`early_sal_req_id`='$esal_req_idf' AND x.`early_sal_req_id`=y.`early_sal_req_id`");
                  
                  $fetchmonthrs = mysqli_fetch_object($fetchmonth);
                  $month = $fetchmonthrs->month;
                  $empmstr_id = $fetchmonthrs->fullname_id;
                  $emp_srvc_reg_id = $fetchmonthrs->emp_srvc_reg_id;
                  $esadv_id = $fetchmonthrs->esadv_id;
                  $esalapproved_amount = $fetchmonthrs->esalapproved_amount;
                  $tenure = $fetchmonthrs->tenure;
                  $emi = $fetchmonthrs->emi;
                  $amount_paid = $fetchmonthrs->amount_paid;
                  $count = $month;
                   for($i=$count;$i<=$count;)
                       {
                        //Checking month exist or not.
                          $chkpa = mysqli_query($con,"SELECT * FROM hr_employee_salary_processing x ,hr_employee_salary_report y WHERE x.month='$count' AND x.id = y.unique_id AND y.emp_id='$empmstr_id' AND x.f_appr = '3'");
                          //echo "SELECT * FROM hr_employee_salary_processing x ,hr_employee_salary_report y WHERE x.month='$month' AND x.id = y.unique_id AND y.emp_id='$result[0]' AND x.f_appr = '3'";
                          $chkparw = mysqli_num_rows($chkpa); 
     
     
                             if($chkparw>0)
                                   {
                                 
                                     if($count == $month)
                                     {
                                     $updateemi = mysqli_query($con, "UPDATE hr_earlysalary_emi_details SET  month='$count', esadv_id='$esal_id', created_on='$created_on2', espay_status='2' WHERE early_sal_req_id='$esal_req_idf'");
                                         
                                         //echo 'exist month update';
                                     }
                                     else{
                                     
                                     $updateemi = mysqli_query($con, "INSERT INTO `hr_earlysalary_emi_details`(`early_sal_req_id`, `emp_srvc_reg_id`, `esadv_id`, `esalapproved_amount`, `month`, `tenure`, `emi`, `amount_paid`, `espay_status`, `created_on`, `update_on`, `status`) VALUES ('$esal_req_idf','$emp_srvc_reg_id','$esadv_id','$esalapproved_amount','$count','$tenure','$emi','$amount_paid','2','$created_on2','','1')");
                                         //echo 'new month with cancel';
                                     }
                                     
                                     $count = date("Y-m", strtotime ( '+1 month' , strtotime ( $count ) )) ;
         
                                     }
                               else{
                                  
                                     if($count == $month)
                                     {
                                         
                                        $updateemi = mysqli_query($con, "UPDATE hr_earlysalary_emi_details SET  month='$count', esadv_id='$esal_id', update_on='$created_on2', espay_status='0' WHERE early_sal_req_id='$esal_req_idf'");
                                         echo mysqli_error($con);
                                        // echo 'not exist month update';
                                     }
                                     else
                                     {
                                         
                                        $updateemi = mysqli_query($con, "INSERT INTO `hr_earlysalary_emi_details`(`early_sal_req_id`, `emp_srvc_reg_id`, `esadv_id`, `esalapproved_amount`, `month`, `tenure`, `emi`, `amount_paid`, `espay_status`, `created_on`, `update_on`, `status`) VALUES ('$esal_req_idf','$emp_srvc_reg_id','$esadv_id','$esalapproved_amount','$count','$tenure','$emi','$amount_paid','0','$created_on2','','1')"); 
                                         //echo 'not exist  month add';
                                     }
                                     break;
                                   }
     
     
                       }
	          
	                } 
               }
       }
	

//-------------------------------------------------------------- Setting Up the user id's for HR.  
/*$hrID = array("24","329"); 
  if (in_array($_SESSION['ERP_SESS_ID'], $hrID))*/ 
      else if($result[8] == '11'){
	                //-------------------checking TL Approval(HR) Exixt or Not
	  $esal_req_idhrf = $_POST['early_sal_req_id'];
    $ftchtlapp_esal = mysqli_query($con, "SELECT dept_id,tl_appr FROM hr_earlysalary_request WHERE early_sal_req_id='$esal_req_idhrf'");
	  
/*----------------Setting line for dept head.
	   $ftchtlapp = mysqli_query($con, "SELECT dept_head,tl_app FROM hr_advanceloan_request WHERE req_id='$req_id'");*/
	  
	  
    $ftchtlappr_rs =mysqli_fetch_object($ftchtlapp_esal);
	  
/*--------Setting line for Dept head.
	  if($ftchtlapp_result->tl_app=='0' && $ftchtlapp_result->dep_head=='11')*/
	 
         if($ftchtlappr_rs->tl_appr =='0' && $ftchtlappr_rs->dept_id =='11')
	          {
			 
		         $sql = mysqli_query($con, "UPDATE hr_earlysalary_request SET tl_appr = '1', tl_msg = '$remark' WHERE early_sal_req_id='$esal_req_id'");
	          }
	     else
		      {                             //-------------------checking TL Approval(HR) Exist or Not
            // echo 'hi';
                 $sql2 = mysqli_query($con, "UPDATE hr_earlysalary_request SET hr_appr = '3' , hr_msg = '$remark' WHERE early_sal_req_id='$esal_req_id'");
        
        if($sql2)
             {
		
    //$bank_name = mysqli_real_escape_string($con, $_POST['bank_name']);
    //$cheque_no = mysqli_real_escape_string($con, $_POST['cheque_no']);
    $approved_amount= $_POST['approved_amount'];
    $emi= $_POST['emi'];
    $tenure = $_POST['month'];
    $month = $_POST['start_month'];
	$esal_req_id2 = $_POST['early_sal_req_id'];
    $emp_srvc_reg_id2 = $_POST['emp_srvc_reg_id'];
			$esadv_id='';
			$amount_paid= 0;
			$espay_status='0';
			$created_on=date('Y-m-d H:i:s');
			$update_on='';
			
   
			                                //-------------------Insert Bank Cheque Details.
            $insertemi_details = mysqli_query($con, "INSERT INTO hr_earlysalary_emi_details (early_sal_req_id, emp_srvc_reg_id, esadv_id, esalapproved_amount, month, tenure, emi, amount_paid, espay_status, created_on, update_on, status) VALUES ('$esal_req_id2','$emp_srvc_reg_id2','$esadv_id','$approved_amount', '$month', '$tenure', '$emi','$amount_paid','$espay_status','$created_on','$update_on','1')");
            }}}


	
    
//-------------------------------------------------------------- Setting Up the user id's for Team Leads.	
/*$tlsID = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); 
  if (in_array($_SESSION['ERP_SESS_ID'], $tlsID)) */
    else if($result[9] == '1')

	{
$sql = mysqli_query($con, "UPDATE hr_earlysalary_request SET tl_appr = '1', tl_msg = '$remark' WHERE early_sal_req_id='$esal_req_id'");
	}

	
        /* echo "<script>
   window.opener.location.href='mngearlysalary.php';window.close();</script>";*/
    
    if($_POST['flw_id'] == 'papp')
    {
        echo "<script>window.opener.location.href='../approvals/pendingapprovals.php';window.close();</script>";
    }
    else{
       echo "<script>window.opener.location.href='mngearlysalary.php';window.close();</script>";
}

  }
//echo "<script>window.close();</script>";
                      //--------------------------Approval Update End
?>  
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Advance Loan Details: Suryam Group</title>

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

        
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
		<!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->
		

<!-- Script for DateTimepickers -->
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({
      format:'YYYY-MM',
    });
  });
</script>
<!-- End of Script for DateTimepickers -->

<!-- Script for validation-->
<script type="text/javascript">      
$(document).ready(function(){
$("#addapproval").click(function(){

 
  var salary =$("#salry").val();
  var esal_amount =$("#a_amount").val();
  var no = /^[0-9]+\.?[0-9]*$/;
if(esal_amount != ''){	
if (esal_amount == ''){
$('#a_amount').css("border","2px solid #ec1313");
alert("Enter Approved Amount.");
$('#a_amount').focus();
return false;
}


 else if (!esal_amount.match(no)){

$('#a_amount').css("border","2px solid #ec1313");
alert("Enter Digit.");
$('#a_amount').focus();
return false;
}
else if (parseInt(esal_amount) > parseInt(salary)){
$('#a_amount').css("border","1px solid #D3D3D3");

$('#a_amount').css("border","2px solid #ec1313");
alert("Advance amount should be equal or lessthan to salary amount.");
$('#a_amount').focus();
return false;
}


else{
    return true;
}
}

    });
    });



</script>
     
     
<!--------------------------Script for emi calculation-------------------------------------------------->	
<script>
            

function monthDiff(d1, d2) {
    var months;
    months = (d2.getFullYear() - d1.getFullYear()) * 12;
    months -= d1.getMonth();
    months += d2.getMonth()+1;
    return months <= 0 ? 0 : months;
}

function cal() {
d1 = new Date($( "#datepicker1" ).val());
	
d2 = new Date($( "#datepicker1").val());
    var months= monthDiff(d1, d2);
	
    var emi= ($( "#a_amount" ).val())/months;
	if (isNaN(months)) months = 0;
	$("#month").val(months);
	if (isNaN(emi)) emi = 0;
     $("#emi").val(emi.toFixed());
    
	
}
</script>

    </head>
    <body>

        <div id="wrapper">
<!-----------------------------------------heading------------------------------------------------>
	         <!-- <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

			   <?php //require_once('../header.php'); // include Header Portion ?>
			   <?php //require_once('../menu.php'); // include Menu Portion ?>         
		         <center><h4 style="color:white;">SURYAM GROUP</h4></center>
               </nav>-->
            
		<div id="page-wrapper" style="margin-left: 2px;margin-top:15px;">


                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->   
               
                    <form name="form" action="earlysalaryapproval.php" method="post" class="forms-sample">
                     <fieldset>
						 <legend><h4><b>Approval Details:</b></h4></legend>
					<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
						 
<!--------------------- heading ends------------------------------------------------>
<!--Hidden Input for edit request id.-->
		<input type="hidden" name="early_sal_req_id" id="" value="<?php if(isset($_GET['id'])){ $id = $_GET['id'];echo $id;}?>"                                                                                             class="form-control" autocomplete="off" readonly> 
		<input type="hidden" name="emp_srvc_reg_id" id="" value="<?php if(isset($_GET['empservc_id'])){ $id2 = $_GET['empservc_id'];echo $id2;}?>" class="form-control" autocomplete="off" readonly> 
<!-----------------------------------------------------------------------------------> 
        <?php // ---------------------------------------------------------Setting Up the user id's for HR.
			 /*$erlysalhr_id = array("24","329"); 
             if (in_array($_SESSION['ERP_SESS_ID'], $erlysalhr_id))*/
                         if($result[8] == '11'){
	               
		                   $id = $_GET['id'];//Getting req_id
				
	                  $fetchappr = mysqli_query($con, "SELECT x.sa_appr, x.hr_appr FROM hr_earlysalary_request x WHERE x.early_sal_req_id='$id'");
                             
                       $fetchappr_rs =mysqli_fetch_object($fetchappr);
				 // ---------------------------------------------------------Checking for previous approval.
                                if($fetchappr_rs->sa_appr =='2' && $fetchappr_rs->hr_appr =='0')
	                              {
							?>
                            <div class="col-lg-12">                                                              
                                                
                                   
                                 
								<div class="col-sm-4">
                                     <div class="form-group">
                                        <label for="approved_amount">Approved Amount</label>
                                        
                                        <div class="input-group">
                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                          <input type="text" name="approved_amount" id="a_amount"  class="form-control" oninput="cal()" autocomplete="off" placeholder="Approve Amount" required> 
                                            <?php 
                                    
                                    $ftchsal = mysqli_query($con,"SELECT salary FROM hr_earlysalary_request WHERE early_sal_req_id='$id'");
                                    //echo "SELECT salary FROM hr_earlysalary_request WHERE early_sal_req_id='$id'";
                                                  $ftchsalrw = mysqli_num_rows($ftchsal);
                                                   $ftchsalrs = mysqli_fetch_object($ftchsal);?>
                                            <input type="hidden" name="sal" id="salry"  class="form-control" value="<?php if($ftchsalrw>0){ echo $ftchsalrs->salary;} ?>"> 
										 </div>
                                     </div>
                                </div> 
                                                   

                        </div>
                         <div class="col-lg-12">      
							 <div class="col-sm-6">
                                       <div class="form-group">
                                         <label for="start_month">Month</label>
                                         <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="start_month" id="datepicker1" onblur="cal()" class="form-control " placeholder="mm-yyyy" autocomplete="off" >
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                                       </div> 
                                    </div>                  
                                   
                                 <!-- <div class="col-sm-6">
                                     <div class="form-group">
                                        <label for="end_month">End Month</label>
										 <div class='input-group date' id='datetimepicker2'>
                      <input type="text" name="end_month" id="datepicker2" onblur="cal()" class="form-control abc" placeholder="mm-yyyy" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                               
                                  
                                     </div>
                                </div>-->
                                   
                        </div>
                        <div class="col-lg-12">                                                              
                                   
                                 <div class="col-sm-6">
                                       <div class="form-group">
                                         <label for="tenure">Tenure</label>
                                        
                                          <input type="text" name="month" id="month"  class="form-control"  autocomplete="off" placeholder="Tenure" required readonly> 
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-sm-6">
                                     <div class="form-group">
                                        <label for="emi">EMI</label>
                                        <div class="input-group">
                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                      <input type="text" name="emi" id="emi"  class="form-control"  autocomplete="off" placeholder="EMI" required readonly>
                                          </div>
                                  
                                     </div>
                                 </div>

                        </div>

                            <?php }}
//-----------------------------------------Ending of HR Part(EMI Deails Entry)--------------------------------.
						 ?>
                        </fieldset>
                        
                        <fieldset>
                        <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="message">Remark</label><br>

           <textarea name="remark" id="remark"  class="form-control" rows="3" autocomplete="off" required></textarea>
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-lg-6">
                                     <div class="form-group">
                                        
                                          
                                  
                                     </div>
                                </div>

                        </div>
                        </fieldset>

                            <div class="col-lg-12">
                                <input type="hidden" name="flw_id" value="<?php if(isset($_GET['flw_id'])){ echo $_GET['flw_id'];}else{echo '';}?>">
                                  <input type="submit" name="earlysalapproval" id="addapproval" onclick="vali()" value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
                                 
                            </div>




                        </form>
                        <p style="padding-top:20px;">&nbsp;</p> 
					
					
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
  
		<script src="../js/startmin.js"></script>
		
    </body>
</html>
