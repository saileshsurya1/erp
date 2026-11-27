<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<?php 

//Fetching data for dynamic access.
$slid = $_SESSION['ERP_SESS_ID'];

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
              $hlevel = $afmstrdata->hierarchy_level;







//Rejection Update--------------------------------------------------------------------
if(isset($_POST['afaddrejection'])){
    

 $af_req_id = $_POST['af_req_id'];

 $remark = mysqli_real_escape_string($con, $_POST['remark']);
      
    
$superadminID = array("1","12","42","215"); // Setting Up the user id's for Super Admins.
  if (in_array($_SESSION['ERP_SESS_ID'], $superadminID)) //ID'S FOR SUPER ADMIN CHK
   {
$afrejectquery = mysqli_query($con, "UPDATE hr_assetfinance_request SET sa_appr = '5' , sa_remark = '$remark',status = '0' WHERE af_req_id='$af_req_id'");
   }
	
	
//-------------------------- Setting Up the user id's for F.
/*$fID = array("8","216","13"); 
  if (in_array($_SESSION['ERP_SESS_ID'], $fID))//------------------- Setting Up the user id's for Finance Head.*/
else if($dept_id == '2' && $hlevel == '1')
   {
	   $af_req_id = $_POST['af_req_id'];
	  //-------------------------------checking TL Approval(Finance) Exixt or Not
   $ftchtlapprf = mysqli_query($con, "SELECT dept_id,tl_appr FROM hr_assetfinance_request WHERE af_req_id='$af_req_id'");
    $ftchtlapprf_result =mysqli_fetch_object($ftchtlapprf);
	 
    if($ftchtlapprf_result->tl_appr =='0' && $ftchtlapprf_result->dept_id=='2')
	{
		$afrejectquery = mysqli_query($con, "UPDATE hr_assetfinance_request SET tl_appr = '5', tl_remark = '$remark', status='0' WHERE af_req_id='$af_req_id'");
	}
	  else{
       $afrejectquery = mysqli_query($con, "UPDATE hr_assetfinance_request SET f_appr = '5' , f_remark = '$remark', status='0' WHERE af_req_id='$af_req_id'");
		  if($afrejectquery){
			  $afrejectquery = mysqli_query($con, "UPDATE hr_assetfinance_cheque_details SET status='0' WHERE af_req_id='$af_req_id'");
		  }
   }
  }
	
	
 //--------------------- Setting Up the user id's for HR.   
/*
$hrID = array("24","329"); 
  if (in_array($_SESSION['ERP_SESS_ID'], $hrID)) */
  else if($dept_id == '11'){
    
	  $af_req_id = $_POST['af_req_id'];
	                             //-------------------checking TL Approval(HR) Exixt or Not
   $ftchtlappr = mysqli_query($con, "SELECT dept_id,tl_appr FROM hr_assetfinance_request WHERE af_req_id='$af_req_id'");
    $ftchtlappr_result =mysqli_fetch_object($ftchtlappr);
	 
    if($ftchtlappr_result->tl_appr =='0' && $ftchtlappr_result->dept_id=='11')
	{
		$afrejectquery = mysqli_query($con, "UPDATE hr_assetfinance_request SET tl_appr = '5', tl_remark = '$remark', status='0' WHERE af_req_id='$af_req_id'");
	}
	  else{                             //-------------------checking TL Approval(HR) Exixt or Not
$afrejectquery = mysqli_query($con, "UPDATE hr_assetfinance_request SET hr_appr = '5' , hr_remark = '$remark', status='0' WHERE af_req_id='$af_req_id'");
        
        }
	}

	
	
/*$tlsID = array("2","16","18","19","53","82","89","174","175","345","312","427","74"); // Setting Up the user id's for Team Leads.
   if (in_array($_SESSION['ERP_SESS_ID'], $tlsID)) //ID'S FOR TL CHK*/
else if($hlevel == '1')
   {
$afrejectquery = mysqli_query($con, "UPDATE hr_assetfinance_request SET tl_appr = '5' , tl_remark = '$remark', status = '0' WHERE af_req_id='$af_req_id'");
   }
	
	
	
	
	
	
if($afrejectquery){
/*echo "<script>
   window.opener.location.href='mngassetfinancerequest.php';window.close();</script>";*/
    if($_POST['flw_id'] == 'papp')
    {echo "<script>
   window.opener.location.href='../approvals/pendingapprovals.php';window.close();
  
   </script>";}
    else{
    echo "<script>
   window.opener.location.href='mngassetfinancerequest.php';window.close();
  
   </script>";
}
}
else{$msg="Sorry couldn't Added Successfully ";
	 //echo "<script>window.close();</script>";
}

}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Asset Finance: Suryam Group</title>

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

    </head>
    <body>

        <div id="wrapper">

	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

			   <?php //require_once('../header.php'); // include Header Portion ?>
			   <?php //require_once('../menu.php'); // include Menu Portion ?>         
		<center><h4 style="color:white;">SURYAM GROUP</h4></center>
            </nav>
            
				 <div id="page-wrapper" style="margin-left: 2px; margin-top: 15px;">

            	
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->   
               
                    <form name="form" method="post" class="forms-sample">
                        <legend><h4><b>Approval Reject:</b></h4></legend>
						<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
		<!--Hidden Input for edit request id.-->
			<input type="hidden" name="af_req_id" id="" value="<?php if(isset($_GET['id'])){ $id = $_GET['id'];echo $id;}?>"                                                                                             class="form-control" autocomplete="off" readonly> 
								    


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
                                  <input type="submit" name="afaddrejection" id="addrejection"  value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
                                 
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
