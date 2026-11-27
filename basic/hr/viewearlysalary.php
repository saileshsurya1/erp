<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php 

    $id= $_GET['id'];
    $viewquery = mysqli_query($con, "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_earlysalary_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.fullname_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.l_id=l.id AND x.early_sal_req_id = '$id'");
    $fetchview =mysqli_fetch_object($viewquery);




?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Details: Suryam Group</title>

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
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

/<script>
    
var join = '<?php echo $fetch->date_join;?>'; 
var today = '<?php echo date("Y-m-d"); ?>'; 

let inTime = moment(join, 'YYYY-MM-DD');
let outTime = moment(today, 'YYYY-MM-DD');
let duration = moment.duration(outTime.diff(inTime));
 
let diff = duration.format("y [years] M [month] d [days]");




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
                       <h4 class="page-header">View Details</h4>
                        <span style="float:right;">
    <a onClick="javascript:history.go(-1)" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
    </span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->   
                <fieldset>
               <legend><h5><b> Early Salary Info:-</b></h5></legend>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Name">Name: </label>
                            <?php echo $fetchview->fullname; ?>
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Department">Department: </label>
                                <?php echo $fetchview->dept_name; ?>
                                                    
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Location">Location: </label>
                                <?php echo $fetchview->lname; ?>
                                                    
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="DOJ">DOJ: </label>
                                <?php echo $fetchview->doj; ?>
                                                    
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Organisation">Organisation: </label>
                            <?php echo $fetchview->organisation; ?> 
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Salary">Salary: </label>
                               &#8377; <?php echo $fetchview->salary; ?> 
                                                    
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Requested ID">Request ID: </label>
                             <?php echo $fetchview->early_sal_req_id; ?>
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Requested Amount">Requested Amount: </label>
                             <?php echo $fetchview->esal_amount; ?>
                                                           
                        </div>
                    </div>
                    
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Requested Amount">Approved Amount: </label>
                             <?php $ftchapp_amt = mysqli_query($con,"SELECT esalapproved_amount from hr_earlysalary_emi_details WHERE early_sal_req_id='$fetchview->early_sal_req_id' ");
                             $ftchrw = mysqli_num_rows($ftchapp_amt);
                            $ftchamt = mysqli_fetch_object($ftchapp_amt);
                            if($ftchrw>0)
                            {
                                echo $ftchamt->esalapproved_amount;
                            }
                            else{
                                echo '0';
                            }
                            ?>
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="TLMSG">TL Remark:</label>
                         <?php echo $fetchview->tl_msg; ?>
                                                    
                        </div>
                    </div>
                    
                    
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="samsg">Super Admin Remark: </label>
                             <?php echo $fetchview->sa_msg; ?>
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Hrmsg">HR Remark:</label>

                         <?php echo $fetchview->hr_msg; ?>
                                                    
                        </div>
                    </div>
                    
                   
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Fmsg">Finance Remark: </label>
                             <?php echo $fetchview->f_msg; ?>
                                                           
                        </div>
                    </div>
                     <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Status">Status:</label>

                              
                              <?php if($fetchview->tl_appr == '5' || $fetchview->sa_appr == '5' || $fetchview->hr_appr == '5' || $fetchview->f_appr == '5' ){ echo 'Rejected';}elseif($fetchview->f_appr == '4'){echo 'Released';}elseif($fetchview->status == '0'){echo 'Closed';}else{echo 'Pending';} ?>
                                                    
                        </div>
                    </div>
                </div>
                
               </fieldset>
					
				<?php if(isset($_GET['page_id']))
{
    
    
    
    
    
     //-----------------------------------------------------------//Fetching data for dynamic access.
 //Fetching data for dynamic access.
$sidesl = $_SESSION['ERP_SESS_ID'];

          $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$sidesl'");

          $res = mysqli_fetch_object($qry);
          $m_ref = $res->mstr_ref_id;
          if($m_ref == 0){
			
           $ftchmstrdata = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$sidesl'");
                                                           
                       
           } else {
          
           $ftchmstrdata = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
                                                               
            }
           $afmstrdata =mysqli_fetch_object($ftchmstrdata);

              $loc_ides = $afmstrdata->location_id;
              $loc_typees = $afmstrdata->loc_type;
              $dept_ides = $afmstrdata->department_id;
              $hleveles = $afmstrdata->hierarchy_level;
              $sadmnes = array("1","12","42"); // Setting Up the user id's whos gonna not access this.(Super Admin)
     
    
 //------------------------------------------------------------------------------   
    
    
    /*
                                                     $adminID = array("1","2","8", "12","16","18","19","24","42","53","74","82","89","174","175","312","427","215","216","329"); // Setting Up the user id's who gonna access this.
                                                
		                                  if (in_array($_SESSION['ERP_SESS_ID'], $adminID) && $fetchview->status !== '0')*/
                                          if(((in_array($_SESSION['ERP_SESS_ID'], $sadmnes))||($dept_ides == '2' && $hleveles == '1')||($dept_ides == '11')||($hleveles == '1')) && $fetchview->status !== '0'){ ?>
													
													<button class="btn btn-success btn-xs" ><strong>
														
														<a onclick="window.open('earlysalaryapproval.php?id=<?php echo $fetchview->early_sal_req_id;?> && empservc_id=<?php echo $fetchview->emp_srvc_reg_id;?>', '_blank', 'location=yes,top=100,left=400,<?php IF($_SESSION['ERP_SESS_ID'] == '24'){ echo 'height=475';} else{ echo 'height=270';} ?>,width=900,scrollbars=yes,status=yes');" style="text-decoration:none; color:white;float:right;" class=""><b>Approval</b></a>
														
														
														</strong></button>
                                                    
													<button class="btn btn-danger btn-xs" data-target="#reject"><strong>
														<a onclick="window.open('earlysalaryreject.php?id=<?php echo $fetchview->early_sal_req_id;?>', '_blank', 'location=yes,top=100,left=400,height=250,width=900,scrollbars=yes,status=yes');" style="text-decoration:none; color:white;float:right;" class=""><b>Reject</b></a>
														
														</strong></button>
                                                    <?php }}?>

							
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
