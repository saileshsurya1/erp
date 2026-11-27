<?php 
require_once('../auth.php');
require_once('../config.php');

//Fetching data for dynamic access.
$slid   = $_SESSION['ERP_SESS_ID'];
$qry    = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");
$res    = mysqli_fetch_object($qry);
$m_ref  = $res->mstr_ref_id;

if($m_ref == 0){
    $ftchmstrdata   = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$slid'");
} else {
    $ftchmstrdata   = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
}

$afmstrdata     = mysqli_fetch_object($ftchmstrdata);
$loc_id         = $afmstrdata->location_id;
$loc_type       = $afmstrdata->loc_type;
$dept_id        = $afmstrdata->department_id;
$hlevel         = $afmstrdata->hierarchy_level;
             

//Approval Update
if(isset($_POST['addapproval'])) {    
    $req_id             = $_POST['req_id'];
    $emp_srvc_reg_id1   = $_POST['emp_srvc_reg_id'];
    $remark             = mysqli_real_escape_string($con, $_POST['remark']);
        
    //SUPER ADMIN APPROVAL. 
    $superadminID = array("1","12","42"); //-------------- Setting Up the user id's for Super Admins.
    
    if (in_array($_SESSION['ERP_SESS_ID'], $superadminID)) {
        $sql = mysqli_query($con, "UPDATE hr_advanceloan_request SET sa_app = '2', sa_remark = '$remark' WHERE req_id='$req_id'");
    } else if($dept_id == '2' && $hlevel == '1') {
       $req_id = $_POST['req_id'];
       
        //-------------------------------checking TL Approval(Finance) Exist or Not
        $ftchtlappf = mysqli_query($con, "SELECT department_id,tl_app FROM hr_advanceloan_request WHERE req_id='$req_id'");
        $ftchtlappf_result =mysqli_fetch_object($ftchtlappf);
        
        if($ftchtlappf_result->tl_app=='0' && $ftchtlappf_result->department_id=='2') {                                 //-------------------------------Update TL Approval(Finance).
            $sql = mysqli_query($con, "UPDATE hr_advanceloan_request SET tl_app = '1', tl_remark = '$remark' WHERE req_id='$req_id'");
        } else {
            //----------------fINANCE APROVAL PART.
            //-------------------------------Loan ID and Loan date Calculation Part.
            $loan_date = date('Y-m-d H:i:s');
            $lid = mysqli_query($con,"SELECT MAX(loan_id) as id FROM hr_advanceloan_request WHERE f_app='4'");
            $count = mysqli_num_rows($lid);
            $get_last_id = mysqli_fetch_object($lid);
            if($get_last_id->id != NULL) {
                $lloanid = $get_last_id->id;
                $num=explode('PR', $lloanid);
                if (isset($num[1]) || !empty($num[1])) {
                    $nwno = $num[1]+1;
                    $loan_id = 'LA/PR'.$nwno;
                }
            } else {
                    $loan_id = 'LA/PR1';
            }
        	//-------------------------------Update Finance Approval Approval
            $sql = mysqli_query($con, "UPDATE hr_advanceloan_request SET f_app = '4' , f_remark = '$remark', loan_id='$loan_id', loan_date='$loan_date' WHERE req_id='$req_id'");
        
            if($sql) {//-------------------------------Fetching bank details.
            $fetchdateqry   = mysqli_query($con, "SELECT x.`emi`, x.`start_month`, x.`end_month`, y.`fullname_id` FROM `hr_advanceloan_cheque_details` x, `hr_advanceloan_request` y WHERE x.req_id='$req_id' AND x.`req_id`=y.req_id");
            $fetchdate      = mysqli_fetch_object($fetchdateqry);
            
            $emi            = $fetchdate->emi;
            $sdate          = $fetchdate->start_month;
            $edate          = $fetchdate->end_month;
    	  
            $pay_tatus      = '';
            $startDate      = new DateTime($sdate);
            $endDate        = new DateTime($edate);
    	    $endDate        = $endDate->modify( '+1 month' );
            $dateInterval   = new DateInterval('P1M');
            $datePeriod     = new DatePeriod($startDate, $dateInterval, $endDate);
             
            $monthCount     = 0;
                //-------------------------------	Loop for inserting Month.
            foreach ($datePeriod as $date) {
                $month      = $date->format('F');
                $my_details = $date->format('Y-m');
                $emp_id     = $fetchdate->fullname_id;
                $chkp       = mysqli_query($con,"SELECT * FROM hr_employee_salary_processing x ,hr_employee_salary_report y WHERE x.month='$my_details' AND x.id = y.unique_id AND y.emp_id='$emp_id' AND x.f_appr = '3'");
                $chkprw     = mysqli_num_rows($chkp);
                if($chkprw>0) {
                    $pay_status = '2';
                } else {
                    $pay_status = '0';
                }
                $created_on = date('Y-m-d H:i:s');
                $update_on = '';
    
                //-------------------------------Insert Emi Details.
                $insert_month_details = mysqli_query($con, "INSERT INTO `hr_advloan_emi_month_details` (`req_id`, `loan_id`,`my_details`, `months`, `emi_amount`,`amount_paid`, `pay_status`, `created_on`, `update_on`, `status`) VALUES ('$req_id','$loan_id','$my_details', '$month', '$emi','0','$pay_status', '$created_on', '$update_on', '1')");
                   $monthCount++;
            }
            //CHECKING NUMBER OF CANCELLED MONTHS.
            $chkcnclmnth = mysqli_query($con,"SELECT COUNT(my_details) AS num FROM `hr_advloan_emi_month_details` WHERE `req_id`='$req_id' AND `pay_status`='2'");
            $chkcnclmnthrs = mysqli_fetch_object($chkcnclmnth);
            if($chkcnclmnthrs->num>0) {
                $count = $chkcnclmnthrs->num;
                for($i=0;$i<=$count;$i++){
                   //fetching last month of loan id.
                   $ftchlstmnth = mysqli_query($con,"SELECT * FROM `hr_advloan_emi_month_details` where req_id= '$req_id'AND id IN ( SELECT max(id) FROM `hr_advloan_emi_month_details` group by loan_id)");
                    $ftchlstmnthdata    = mysqli_fetch_object($ftchlstmnth);
                    $req_id             = $ftchlstmnthdata->req_id;
                    $loan_id2           = $ftchlstmnthdata->loan_id;
                    $my_details1        = $ftchlstmnthdata->my_details;
                    $my_details         = date('Y-m', strtotime($my_details1. ' + 1 month')); // adding one more month to the cancellec month
                    $months             = date('F', strtotime($my_details));
                    $emi_amount         = $ftchlstmnthdata->emi_amount;
    	 
                    $pay_status         = '0';
                    $created_on         = date('Y-m-d H:i:s');
                    $status             = '1';
                    //------------insert new month for the cancelation of emi
    	            $addrowal=mysqli_query($con,"INSERT INTO `hr_advloan_emi_month_details` (req_id, loan_id, my_details, months, emi_amount, amount_paid, pay_status, created_on,update_on,status) VALUES('$req_id','$loan_id2','$my_details','$months','$emi_amount','0','$pay_status','$created_on','','$status')");
                           $i++;
                }
            }
        }
        }
    } else if($dept_id == '11') {
	    $req_id = $_POST['req_id'];
	    //-------------------checking TL Approval(HR) Exixt or Not
        $ftchtlapp = mysqli_query($con, "SELECT department_id,tl_app FROM hr_advanceloan_request WHERE req_id='$req_id'");
	  
        /*----------------Setting line for dept head.
        	   $ftchtlapp = mysqli_query($con, "SELECT dept_head,tl_app FROM hr_advanceloan_request WHERE req_id='$req_id'");*/
        $ftchtlapp_result =mysqli_fetch_object($ftchtlapp);
        	  
        /*--------Setting line for Dept head.
	    if($ftchtlapp_result->tl_app=='0' && $ftchtlapp_result->dept_head=='11')*/
        	 
        if($ftchtlapp_result->tl_app=='0' && $ftchtlapp_result->department_id=='11') {
            $sql = mysqli_query($con, "UPDATE hr_advanceloan_request SET tl_app = '1', tl_remark = '$remark' WHERE req_id='$req_id'");
        } else {                             //-------------------checking TL Approval(HR) Exist or Not
            $sql = mysqli_query($con, "UPDATE hr_advanceloan_request SET hr_app = '3' , hr_remark = '$remark' WHERE req_id='$req_id'");
            if($sql) {
                $bank_name          = mysqli_real_escape_string($con, $_POST['bank_name']);
                $cheque_no          = mysqli_real_escape_string($con, $_POST['cheque_no']);
                $approved_amount    = $_POST['approved_amount'];
                $emi                = $_POST['emi'];
                $tenure             = $_POST['month'];
                $start_month        = $_POST['start_month'];
                $end_month          = $_POST['end_month'];
                    //-------------------Insert Bank Cheque Details.
                $insertbankdetails  = mysqli_query($con, "INSERT INTO hr_advanceloan_cheque_details (req_id,emp_srvc_reg_id, bank_name,approved_amount, emi, tenure, cheque_no , start_month, end_month ,status) VALUES ('$req_id','$emp_srvc_reg_id1', '$bank_name', '$approved_amount', '$emi', '$tenure', '$cheque_no', '$start_month', '$end_month' , '1')");
            }
        }  
    } else if($hlevel == '1') {
        //TL ADMIN APPROVAL.
        $sql = mysqli_query($con, "UPDATE hr_advanceloan_request SET tl_app = '1', tl_remark = '$remark' WHERE req_id='$req_id'");
	}
           
    if($sql){
        if($_POST['flw_id'] == 'papp') { echo "<script>window.opener.location.href='../approvals/pendingapprovals.php';window.close();</script>";
        } else {
            echo "<script>window.opener.location.href='mngadvloanapply.php';window.close();</script>";
        }
    } else {
        $msg="Sorry couldn't Added Successfully ";
    } 
}
//--------------------------Approval Update End
?>  

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Advance Loan Details: Suryam Group</title>
        <link href="../css/bootstrap.min.css" rel="stylesheet">
        <link href="../css/metisMenu.min.css" rel="stylesheet">
        <link href="../css/timeline.css" rel="stylesheet">
        <link href="../css/startmin.css" rel="stylesheet">
        <link href="../css/morris.css" rel="stylesheet">
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <script src="../js/jquery.min.js"></script>
        <script src="../js/bootstrap.min.js"></script>
		<link rel="shortcut icon" href="../images/favicon.png" />
		<!-------------------------------------- DATETIMEPICKER CDNs ------------------------------------>
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-------------------------------------- DATETIMEPICKER CDNs End ----------------------------------------->
        <script>
           $(function () {
            $('#datetimepicker1,#datetimepicker2').datetimepicker({
              format:'YYYY-MM',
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
                d2 = new Date($( "#datepicker2").val());
                var months= monthDiff(d1, d2);
                var emi= ($( "#l_amount" ).val())/months;
            	if (isNaN(months)) months = 0;
            	$("#month").val(months);
            	if (isNaN(emi)) emi = 0;
                 $("#emi").val(emi.toFixed());
            }
        </script>
    </head>
    <body>

        <div id="wrapper">
<!--------------------- heading------------------------------------------------>
	         <!-- <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

			   <?php //require_once('../header.php'); // include Header Portion ?>
			   <?php //require_once('../menu.php'); // include Menu Portion ?>         
		         <center><h4 style="color:white;">SURYAM GROUP</h4></center>
               </nav>-->
            
		<div id="page-wrapper" style="margin-left: 2px;margin-top:15px;">

            	
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->   
               
                    <form name="form" method="post" class="forms-sample">
                     <fieldset>
						 <legend><h4><b>Approval Details:</b></h4></legend>
					<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
		<!--Hidden Input for edit request id.-->
		<input type="hidden" name="req_id" id="" value="<?php if(isset($_GET['id'])){ $id = $_GET['id'];echo $id;}?>"                                                                                             class="form-control" autocomplete="off" readonly> 
						 <input type="hidden" name="emp_srvc_reg_id" id="" value="<?php if(isset($_GET['empservc_id'])){ $id2 = $_GET['empservc_id'];echo $id2;}?>"                                                                                             class="form-control" autocomplete="off" readonly> 
						 
								    

        <?php /*$hrID3 = array("24","329"); // Setting Up the user id's for HR.
             if (in_array($_SESSION['ERP_SESS_ID'], $hrID3))*/
                         if($dept_id == '11'){
	               
		                   $id = $_GET['id'];//Getting req_id
				
	                  $ftchtlapp12 = mysqli_query($con, "SELECT x.sa_app, x.hr_app FROM hr_advanceloan_request x WHERE x.req_id='$id'");
                       $ftchtlapp_result12 =mysqli_fetch_object($ftchtlapp12);
                                if($ftchtlapp_result12->sa_app=='2' && $ftchtlapp_result12->hr_app=='0')
	                              {
							?>
                            <div class="col-lg-12">                                                              
                                   <div class="col-sm-4">
                                       <div class="form-group">
                                         <label for="bank_name">Bank Name</label>
										   
									
								  
                                          <input type="text" name="bank_name" id="bank_name" class="form-control" autocomplete="off" placeholder="Bank Name" required> 
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-sm-4">
                                     <div class="form-group">
                                        <label for="org_id">Cheque No</label>
                                        
                                        
                                          <input type="text" name="cheque_no" id="cheque_no" class="form-control" autocomplete="off" placeholder="Cheuqe No" required> 
                                  
                                     </div>
                                </div> 
								<div class="col-sm-4">
                                     <div class="form-group">
                                        <label for="approved_amount">Approved Amount</label>
                                        
                                        <div class="input-group">
                                           <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                          <input type="text" name="approved_amount" id="l_amount" class="form-control" oninput="cal()" autocomplete="off" placeholder="Approve Amount" required> 
										 </div>
                                     </div>
                                </div> 
                                                   

                        </div>
                         <div class="col-lg-12">      
							 <div class="col-sm-6">
                                       <div class="form-group">
                                         <label for="start_month">Start Month</label>
                                         <div class='input-group date' id='datetimepicker1'>
                      <input type="text" name="start_month" id="datepicker1" class="form-control xyz" placeholder="mm-yyyy" autocomplete="off" >
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                                       </div> 
                                    </div>                  
                                   
                                 <div class="col-sm-6">
                                     <div class="form-group">
                                        <label for="end_month">End Month</label>
										 <div class='input-group date' id='datetimepicker2'>
                      <input type="text" name="end_month" id="datepicker2" onblur="cal()" class="form-control abc" placeholder="mm-yyyy" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                               
                                  
                                     </div>
                                </div>
                                   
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

<?php }}?>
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
                                  <input type="submit" name="addapproval" id="addapproval"  value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
                                 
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
		<script>
jQuery(function($) {
$('.datepicker1').datepicker( {
    changeMonth: true,
    changeYear: true,
    showButtonPanel: true,
    dateFormat: 'MM yy',
    onClose: function(dateText, inst) { 
        var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
        var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
        $(this).datepicker('setDate', new Date(year, month, 1));
    }
});
});</script>
    </body>
</html>
