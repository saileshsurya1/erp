<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php 

    $id= $_GET['id'];
    $afviewquery = mysqli_query($con, "SELECT x.*, y.fullname, z.organisation, k.dept_name, l.lname FROM `hr_assetfinance_request` x, `mstr_emp` y, `prj_organisation` z, `hr_department` k,`hr_location` l WHERE x.name_id=y.id AND x.org_id=z.id AND x.dept_id=k.id AND x.loc_id=l.id AND x.af_req_id = '$id'");
    $affetch =mysqli_fetch_object($afviewquery);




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
    <a href="mngassetfinancerequest.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
    </span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->   
                <fieldset>
               <legend><h5><b> Asset Finance Info:-</b></h5></legend>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="personname">Name: </label>
                            <?php echo $affetch->fullname; ?>
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Department">Department: </label>
                                <?php echo $affetch->dept_name; ?>
                                                    
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Location">Location: </label>
                                <?php echo $affetch->lname; ?>
                                                    
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="DOJ">DOJ: </label>
                                <?php echo $affetch->doj; ?>
                                                    
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Organisation">Organisation: </label>
                            <?php echo $affetch->organisation; ?> 
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Salary">Salary: </label>
                               &#8377; <?php echo $affetch->salary; ?> 
                                                    
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Asset Finance Request">Request Id: </label>
                             <?php echo $affetch->af_req_id; ?>
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Asset Finance Amount">Requested Amount: </label>
                             &#8377;<?php echo $affetch->afl_amount; ?>
                                                           
                        </div>
                    </div>
                   
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="TL Remark">TL Remark:</label>
                         <?php echo $affetch->tl_remark; ?>
                                                    
                        </div>
                    </div>
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="SA Remark">Super Admin Remark: </label>
                             <?php echo $affetch->sa_remark; ?>
                                                           
                        </div>
                    </div>
                    
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="HR Remark">HR Remark:</label>

                         <?php echo $affetch->hr_remark; ?>
                                                    
                        </div>
                    </div>
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Finance Remark">Finance Remark: </label>
                             <?php echo $affetch->f_remark; ?>
                                                           
                        </div>
                   
                </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Status">Status:</label>

                              
                              <?php if($affetch->tl_appr == '5' || $affetch->sa_appr == '5' || $affetch->hr_appr == '5' || $affetch->f_appr == '5' ){ echo 'Rejected';}elseif($affetch->status == '0'){echo 'Closed';}else{echo 'Active';} ?>
                                                    
                        </div>
                    </div>
                    </div>
                
               </fieldset>
					
					
					<?php 
					$af_req_id= $_GET['id'];
					$af_reqidexist = mysqli_query($con, "SELECT af_req_id FROM hr_assetfinance_cheque_details WHERE af_req_id = '$af_req_id' ");
					if(mysqli_num_rows($af_reqidexist)>0)
					{
					
                      $af_bankdetailqry = mysqli_query($con , "SELECT bank_name , cheque_no , emi , tenure, payble_amount , start_month , end_month, appr_amount, disc_amount  FROM `hr_assetfinance_cheque_details`  WHERE af_req_id = '$af_req_id'");

                      $i=1;
                          
                
                     while($affetchbankdetails = mysqli_fetch_object($af_bankdetailqry)){
					?>
					
					
					
					<fieldset><legend><h5><b>Bank Cheque Details:</b></h5></legend>
                
					
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Bank Name">Bank Name: </label>
                            <?php echo $affetchbankdetails->bank_name; ?>
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Cheque no">Cheque No: </label>
                                <?php echo $affetchbankdetails->cheque_no; ?>
                                                    
                        </div>
                    </div>
                </div>
						<div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Tenure">Tenure: </label>
                            <?php echo $affetchbankdetails->tenure; ?>
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="EMI">EMI: </label>
                                &#8377;<?php echo $affetchbankdetails->emi; ?>
                                                    
                        </div>
                    </div>
                </div>
				<div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="EMI Start Date">EMI Start Date : </label>
                            <?php echo $affetchbankdetails->start_month; ?>
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="EMI End Date">EMI End Date: </label>
                                <?php echo $affetchbankdetails->end_month; ?>
                                                    
                        </div>
							</div>
				</div>
				<div class="col-lg-12">
                    
                    <div class="col-lg-6">  
                        <div class="form-group">
                             <label for="Approved Amount">Approved Amount: </label>
                                &#8377;<?php echo $affetchbankdetails->appr_amount; ?>
                                                    
                        </div>
				   </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                             <label for="Discount Amount">Discount Amount: </label>
                                &#8377;<?php echo $affetchbankdetails->disc_amount; ?>
                                                    
                        </div>
                   </div>
				</div>
                <div class="col-lg-12">
                    
                    <div class="col-lg-6">  
                        <div class="form-group">
                             <label for="Payble Amount">Payble Amount: </label>
                                &#8377;<?php echo $affetchbankdetails->payble_amount; ?>
                                                    
                        </div>
                   </div>
                </div>
				
                    
                
                   <?php $i++;} }?>
                                            
                            <?php if(isset($_GET['page_id']))
                                            {
    
    
    
    
    
    
     //-----------------------------------------------------------//Fetching data for dynamic access.
$sidastfin = $_SESSION['ERP_SESS_ID'];

          $qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$sidastfin'");

          $res = mysqli_fetch_object($qry);
          $m_ref = $res->mstr_ref_id;
          if($m_ref == 0){
			
           $ftchmstrdata = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$sidastfin'");
                                                           
                       
           } else {
          
           $ftchmstrdata = mysqli_query($con,"SELECT y.department_id, y.location_id, y.hierarchy_level, y.access_type, y.reporting_person, k.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.mstr_ref_id=y.ref_id AND y.department_id= z.id AND y.location_id=k.id AND y.ref_id='$m_ref'");
                                                               
            }
           $afmstrdata =mysqli_fetch_object($ftchmstrdata);

              $loc_idf = $afmstrdata->location_id;
              $loc_typef = $afmstrdata->loc_type;
              $dept_idf = $afmstrdata->department_id;
              $hlevelf = $afmstrdata->hierarchy_level;
              $sadmnaf = array("1","12","42"); // Setting Up the user id's whos gonna not access this.(Super Admin)
    
    
 //------------------------------------------------------------------------------   
    
    
    
    
    /*
                                                     $adminID = array("1","2","8", "12","16","18","19","24","42","53","74","82","89","174","175","312","427","215","216","329"); // Setting Up the user id's who gonna access this.
                                                
		                                  if (in_array($_SESSION['ERP_SESS_ID'], $adminID) && $affetch->status !== '0')*/
                                          if(((in_array($_SESSION['ERP_SESS_ID'], $sadmnaf))||($dept_idf == '2' && $hlevelf == '1')||($dept_idf == '11')||($hlevelf == '1')) && $affetch->status !== '0'){ ?>
													
													<button class="btn btn-success btn-xs" ><strong>
														
														<a onclick="window.open('assetfinance_approval.php?id=<?php echo $affetch->af_req_id;?> && empservc_id=<?php echo $affetch->emp_srvc_reg_id;?>', '_blank', 'location=yes,top=100,left=400,<?php IF($_SESSION['ERP_SESS_ID'] == '24'){ echo 'height=475';} else{ echo 'height=270';} ?>,width=900,scrollbars=yes,status=yes');" style="text-decoration:none; color:white;" class=""><b>Approval</b></a>
														
														
														</strong></button>
                                                    
													<button class="btn btn-danger btn-xs" data-target="#reject"><strong>
														<a onclick="window.open('assetfinance_reject.php?id=<?php echo $affetch->af_req_id;?>', '_blank', 'location=yes,top=100,left=400,height=250,width=900,scrollbars=yes,status=yes');" style="text-decoration:none; color:white;" class=""><b>Reject</b></a>
														
														</strong></button>
                                                    <?php }}?>
       

               </fieldset>
							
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
