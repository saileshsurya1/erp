<?php require_once('../auth.php'); ?>

<!--  <?php //require_once('../check.php'); ?> -->

<?php require_once('../config.php'); ?>







<?php 



if (isset($_POST['approveod'])) {

    $id=$_GET['id'];

    $approval = $_POST['approval'];



    $upqry=mysqli_query($con, "UPDATE hr_outstation_duty SET od_status='$approval' WHERE id=".$id);



if($upqry){



    $msg="OD Request is $approval";

    header("refresh:1;url=mngapproveod.php");

 }

}





?>





<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>OD Approval : Suryam Group</title>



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

           



            <div id="page-wrapper">

				 <div class="row">

                    <div class="col-lg-12">

                        <span style="float:right;"><button onClick='javascript:window.location.href="mngapproveod.php"; return false;' class="btn btn-primary btn-xs"><strong>Back</strong></button></span>

                        <h4 class="page-header">OD Approval</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>";  } ?>

                <form name="approve" method="post" onsubmit="return test()">

                     <div class="col-lg-12">

                    

                  <div class="col-lg-4">



                                <div class="form-group">

                                    <label for="approval">Approval</label>

                                    <select name="approval" id="approval" class="form-control">

                                        

                                    

                                    <option value="">--Select--</option>

                                    <option value="Approved">Approved</option>

                                    <option value="Cancelled">Cancelled</option>

                                   

                                    </select>



                                </div>

                            </div>

                          

                          



                        </div>

                        <div class="col-lg-12">

                    

                  <div class="col-lg-4">



                                <div class="form-group">

                                

                                <input type="submit" name="approveod" id="approveod"  value="SUBMIT" class="btn btn-success mr-2" style="margin-bottom:20px;">

                                </div>

                            </div>

                    

                </form>

					

					

							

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