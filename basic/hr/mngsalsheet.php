<?php require_once('../auth.php'); ?>

<?php require_once('authSadmin.php'); ?>

<?php require_once('../config.php'); ?>







<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>Manage Salary Sheet: Suryam Group</title>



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

   	<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

               

			   <?php require_once('../header.php'); // include Header Portion ?>

               

			   <?php require_once('../menu.php'); // include Menu Portion ?>

              

            </nav>

        <div id="page-wrapper">

        	<div class="row">

        			

                    <div class="col-lg-12">

                        <h4 class="page-header">Manage Salary Sheet</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                    <div class="row">

                    	<form method="get" action='viewsalsheet.php'>



                    		<div class="col-lg-12">

                                <div class="col-lg-4">              

                                    <div class="form-group">

                                        <label for="year">Year</label>

                                          <select name="year" id="year"  class="form-control" >

                                            <option value="<?php echo date('Y'); ?>"><?php echo date('Y'); ?></option>';

                                             <option value="<?php echo (date('Y')-1); ?>"><?php echo (date('Y')-1); ?></option>';


                                            </select> 

                                                            

                                         </div>

                                </div>

                                <div class="col-lg-4">              

                                    <div class="form-group">

                                        <label for="month">Month</label>

                                          <select name="month" id="month"  class="form-control" >



                                           

                                            <option value="">--Select--</option>

                                            <option value="Jan">Jan</option>

                                            <option value="Feb">Feb</option>

                                            <option value="Mar">Mar</option>

                                            <option value="Apr">Apr</option>

                                            <option value="May">May</option>

                                            <option value="Jun">Jun</option>

                                            <option value="Jul">Jul</option>

                                            <option value="Aug">Aug</option>

                                            <option value="Sep">Sep</option>

                                            <option value="Oct">Oct</option>

                                            <option value="Nov">Nov</option>

                                            <option value="Dec">Dec</option>

                                            



                                            </select> 

                                                            

                                         </div>

                                </div>



                                <div class="col-lg-4">              

                                    <div class="form-group">



                                       

                                        <input type="submit" value="View Sheet"  class="btn btn-success mr-2" style="float:right;">

                                                            

                                         </div>

                                </div>

                        </div>

                    		

                    	</form>

                    	



 



                     </div>



                </div>







                    </div>

            </div>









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