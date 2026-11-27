<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>


<!DOCTYPE html>

<html lang="en">

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       
        <title>Attendance Report : Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">



        <!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">



        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->

		

		 <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

		

		<link rel="shortcut icon" href="../images/favicon.png" />
    
    
    <!-- LINK FOR SELECTIZE-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
		
		
<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>


</head>

<body>

   <div id="wrapper">

   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../../header.php'); // include Header Portion ?>

               

			   <?php require_once('../../menu.php'); // include Menu Portion ?>

              

            </nav>

        <div id="page-wrapper">

        	

            <div class="row">

                    <div class="col-lg-12">

                        <h4 class="page-header">Employee Attendance Report &nbsp;<?php if(isset($_GET['attdate']) && $_GET['attdate']==''){echo "<b>(Date: ".date("Y/m/d (l)").")</b>";}else if(isset($_GET['attdate'])){$date=$_GET['attdate'];$date2=date("Y/m/d (l)",strtotime($date)); echo "<b>(Date: ".$date2.")<b>";}else{echo "<b>(Date: ".date("Y/m/d (l)").")</b>"; } ?>
                        <span style="float:right; padding-right:10px;">
                                
                                 
                                
                         </span> </h4>
						
                          
                    </div>
                <div class="col-lg-12">
                   <form action="hr_employee_attreport_view_new.php" method="post">
                       <div class="col-lg-4">
                            <div class="form-group">
                      <label for="organisation">Employee Name</label>
                                <!-- Used For Auto Typing Search -->				
                                                       <script type="text/javascript">
                                                          $(document).ready(function () {
                                                          $('#emp_id').selectize({
                                                           sortField: 'text'
                                                          });
                                                           });
                                                      </script>	
                                                  <!-- //Used For Auto Typing Search -->	
                      <select name="emp_id" id="emp_id" class="form-control">
                        
                        <option value="">Select Employee Name</option>
                      <?php 
                          $sel =mysqli_query($con,"SELECT id,fullname FROM mstr_emp ORDER BY `id` ASC");
                   
                          while ($row = mysqli_fetch_object($sel)) { ?>
                          <option value="<?php echo $row->id;?>"><?php echo $row->fullname;?></option>
                     <?php } ?>
                    </select>
                                
                  </div>
                                                   
                           
                       </div>
                           <div class="col-lg-4">
                               
                               
                          <input type="submit" name="submit" class="btn btn-primary btn-xs" value="SUBMIT">             
                               
                       </div>
                       
                    </form>
                </div>

                    <!-- /.col-lg-12 -->

            </div>
			
<!-- /row ends here -->



        </div>

        <!-- /#page-wrapper -->

    

<?php require_once('../../footer.php'); ?>



   </div>

<!-- /#wrapper -->





<!-- Metis Menu Plugin JavaScript -->
           <script src="../../js/metisMenu.min.js"></script>

           <!-- Custom Theme JavaScript -->
           <script src="../../js/startmin.js"></script>

        <!-- Custom Theme JavaScript -->
    <!-- DataTables JavaScript -->
        <script src="../../js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../../js/dataTables/dataTables.bootstrap.min.js"></script>
	
<!-- All Request Tables - call -->
        <script>
            $(document).ready(function() {
				
				$('#att_report').DataTable();
				
            })
        </script>


     

</body>

</html>
<!-- 
            ::Page Nomenclature::

            # Module Name: HR
            # Page Name: hr_monthly_attendancereport.php
            # About Page: This page is used for view report of monthly attendance.
        
            # Creation By: Sradha Suman Behera
            # Creation Date: 2021-12-25 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: emp_mstr,hr_employee_service_register
        -->
