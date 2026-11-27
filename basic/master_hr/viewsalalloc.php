<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
          $id=$_GET['id'];
          $query = mysqli_query($con,"SELECT x.*,y.`current_salary`,z.`fullname`,a.`dept_name`,b.`lname` FROM `hr_salary_allocation` x,`hr_assign_department` y,`mstr_emp` z,`hr_department` a,`hr_location` b WHERE   x.`emp_name_id`=y.`empname_id` AND x.`emp_name_id`=z.`id` AND y.`department_id`=a.`id` AND y.`costcenter_id`=b.`id` AND x.`status`='1' AND x.`id`=".$id);
          $fetch = mysqli_fetch_object($query);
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
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                       <h4 class="page-header">View Details</h4>
                        <span style="float:right;">
    <a href="mngsalalloc.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
    </span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                <fieldset>
                  <legend><h5><b>Basic info:-</b></h5></legend>
                  <div class="col-lg-12">
                        <div class="col-lg-6">                
                            <div class="form-group">
                                 <label for="personname">Name: </label>
                                    <?php echo $fetch->fullname; ?>
                             </div>
                           </div>
                        <div class="col-lg-6"> 
                          <div class="form-group">
                            <label for="totalex">Department: </label>
                            <?php echo $fetch->dept_name; ?>
                          </div>
                        </div>
             
                </div>
                <div class="col-lg-12">
                        <div class="col-lg-6">                
                            <div class="form-group">
                                 <label for="personname">Cost Center: </label>
                                    <?php echo $fetch->lname; ?>
                             </div>
                           </div>
                        <div class="col-lg-6"> 
                          <div class="form-group">
                            <label for="totalex">Salary(CTC): </label>
                           &#8377; <?php echo $fetch->current_salary; ?>
                          </div>
                        </div>
             
                </div>



                </fieldset>
					 <fieldset>
                  <legend><h5><b>Earning Structure:-</b></h5></legend>


                      <div class="panel-body">
                                 <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead> 
                                            <tr> 
                                                <th>#</th>
                                                <th>Earning Type</th>
                                                <th>Gross Salary</th>
                                                
                                                
                                            </tr> 
                                            
                                        </thead> 
                                         <tbody>
                                           <?php 
                      
                      $earnquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_salary_allocation` x , `hr_salary_earning` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");
                          $i=1;
                while($row = mysqli_fetch_object($earnquery)){
                     ?>                  
                     <tr> 
                                                <td><?php echo $i; ?></td> 
                                                <td><?php echo $row->earning_type;  ?></td>
                                                <td>&#8377; <?php echo $row->gross_earning;  ?></td>
                                                
                                                
                                                
                                        </tr> 





                                          <?php $i++;} ?> 
                                             </tbody>
                                            </table>
                                    </div>
                                  </div>





                 </fieldset>

                  <fieldset>
                  <legend><h5><b>Deduction Structure:-</b></h5></legend>


                      <div class="panel-body">
                                 <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead> 
                                            <tr> 
                                                <th>#</th>
                                                <th>Deduction Type</th>
                                                <th>Gross Salary</th>
                                                
                                                
                                            </tr> 
                                            
                                        </thead> 
                                         <tbody>
                                           <?php 
                      
                      $deductquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_salary_allocation` x , `hr_salary_deduction` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");
                          $i=1;
                while($row = mysqli_fetch_object($deductquery)){
                     ?>                  
                     <tr> 
                                                <td><?php echo $i; ?></td> 
                                                <td><?php echo $row->deduction_type;  ?></td>
                                                <td>&#8377; <?php echo $row->gross_deduction;  ?></td>
                                                
                                                
                                                
                                        </tr> 





                                          <?php $i++;} ?> 
                                             </tbody>
                                            </table>
                                    </div>
                                  </div>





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
