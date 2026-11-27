<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<?php
if (isset($_POST['empsalrejection']))
{
    $id = $_GET['id'];
    $createdby_id = $_SESSION['ERP_SESS_ID'];    
    $dte = date('Y-m-d');
   
    $up_msg = mysqli_real_escape_string($con, $_POST['remark']);
    
        $up_qry = mysqli_query($con, "UPDATE `hr_employee_salary_processing` SET `status`='0' WHERE `id`=" . $id);
        if ($up_qry)
        {
            
            $ins_up_qry = mysqli_query($con, "INSERT INTO `hr_approv_updates`(`up_msg`, `updt_by_id`, `updt_dt`, `unique_id`) VALUES ('$up_msg', '$createdby_id', '$dte', '$id')");
        }
    
    
    if ($up_qry)
    {
?>
<script>
   alert("Salary Processing is Rejected Successfully.");
   window.close();   
    window.opener.location.href = "mngempsalaryreport.php?tab=pending";   
</script>
<?php
       
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Employee Salary Approval Details: Suryam Group</title>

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

	
            
				 <div id="page-wrapper" style="margin-left: 2px; margin-top: 15px;">

            	
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->   
               
                    <form name="form" method="post" class="forms-sample">
                        <legend><h4><b>Approval Reject:</b></h4></legend>
						<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
		
								    


                        <fieldset>
                        <div class="col-lg-12">                                                              
                                   <div class="col-lg-6">
                                       <div class="form-group">
                                         <label for="message">Remark</label><br>

           <textarea name="remark" id="remark"  class="form-control" rows="3" autocomplete="off" required></textarea>
                                       </div> 
                                    </div>                  
                                   
                                 

                        </div>
                        </fieldset>

                            <div class="col-lg-12">
                                  
                                  <input type="submit" name="empsalrejection" id="addrejection"  value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
                                 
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
