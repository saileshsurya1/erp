<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php 

    $id= $_GET['id'];
    $query = mysqli_query($con, "SELECT x.*,y.`reporting_id`,y.`date_join`,y.`current_salary`,z.`lname`,a.`fullname`,b.`dept_name` FROM `hr_loan_application` x, `hr_assign_department` y, `hr_location` z, `mstr_emp` a, `hr_department` b WHERE x.`id`=$id AND x.`name_id` = y.`empname_id` AND y.`costcenter_id` = z.`id` AND x.`name_id` = a.`id` AND  y.`department_id`= b.`id` AND   x.`status`= '1' ");
    $fetch =mysqli_fetch_object($query);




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

<script>
    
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
    <a href="mngapplyloan.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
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
                         <label for="Department">Department: </label>
                                <?php echo $fetch->dept_name; ?>
                                                    
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Head">Department Head: </label>
                            <?php
                                                $results = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE  `id` =".$fetch->reporting_id);
                                                $fetchs = mysqli_fetch_object($results);
                                                echo $fetchs->fullname; 
                                                    ?>
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Center">Cost Center: </label>
                                <?php echo $fetch->lname; ?>
                                                    
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Application">Date Of Application: </label>
                            <?php echo $fetch->created_on; ?> 
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Center">Loan Amount: </label>
                               &#8377; <?php echo $fetch->loan_amt; ?> 
                                                    
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Joining">Date Of Joining: </label>
                             <?php echo $fetch->date_join; ?>
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Company">Duration In the Company (Till Date): </label>

                             <script>document.writeln(diff)</script>
                                                    
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Current">Current Salary: </label>
                            &#8377; <?php echo $fetch->current_salary; ?> 
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Center">Reason: </label>
                                <?php echo $fetch->loan_resn; ?> 
                                                    
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Bank">Bank Name: </label>
                            <?php echo $fetch->bank_name; ?> 
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Cheque">Security Cheque Number: </label>
                                 <?php echo $fetch->check_no; ?>
                                                    
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-6">                
                        <div class="form-group">
                         <label for="Month">Repayment Month: </label>
                            <?php echo $fetch->repayment_month; ?> 
                                                           
                        </div>
                    </div>
                    <div class="col-lg-6">  
                        <div class="form-group">
                         <label for="Default">Any Default: </label>
                               <?php echo $fetch->any_default; ?>
                                                    
                        </div>
                    </div>
                </div>




               </fieldset> 
               
               <fieldset><legend><h5><b>Ongoing Loan Details / Credit Card Details:</b></h5></legend>
                <div class="panel-body">
                                 <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead> 
                                            <tr> 
                                                <th>#</th>
                                                <th>Lender</th>
                                                <th>Amount</th>
                                                <th>Tenure</th>
                                                <th>Reason</th>
                                                
                                            </tr> 
                                        </thead> 
                                         <tbody>
                 <?php 
                      
                      $expquery = mysqli_query($con , "SELECT x.unique_id,y.* FROM `hr_loan_application` x , `hr_ongoing_loan` y WHERE x.unique_id = y.unique_id AND x.id = $id AND y.status = '1'");

                      $i=1;
                          
                
                     while($fetchs = mysqli_fetch_object($expquery)){

                   ?>
                    <tr> 
                                                <td><?php echo $i; ?></td> 
                                                <td><?php echo $fetchs->lender;  ?></td>
                                                <td>&#8377; <?php echo $fetchs->amount_taken;  ?></td> 
                                                <td> <?php echo $fetchs->tenure;  ?></td>
                                                <td><?php echo $fetchs->reason;  ?></td>
                                                
                                                
                                        </tr> 
                
                
                   <?php $i++;} ?>
                                            </tbody>
                                            </table>
                                    </div>
                                <!-- /.table-responsive -->
                                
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
