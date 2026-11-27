<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php

    $history="-1";
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>View Approval Matrix Details: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
<!-- New added css by kalyani 1-9-22-->
<link href="../css/custom-menu.css" rel="stylesheet" type="text/css">
        <link href="../css/responcive.css" rel="stylesheet" type="text/css">
        <!-- New added css by kalyani 1-9-22-->
        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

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

    
          <?php   
            $id=$_GET['id'];
			
			$sql_fetch = mysqli_query($con,"SELECT x.*, y.fullname FROM `tend_approval_matrix` x, `mstr_emp` y WHERE x.id ='$id' AND `frstgemp`=y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");
            $ftch = mysqli_fetch_object($sql_fetch);
          ?>

               <div id="page-wrapper">
			    <div class="row">
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Approval Matrix Details</h3>
                </div>
              </div>
              <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
			
			
			 <div class="row">
            <!-- Body Starts Here --> 
              <span style="float:right;">
			  <a href ="mngaprvlmatrix.php" class="btn btn-warning btn-xs" style="font-weight:bold;">Back</a>
			  
                 </span>			  
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>

              
                <div class="row">
                    <div class="col-lg-12">
                        <fieldset>
                            <legend><h5><b style="color: #148c98; margin-left: 20px;">Tender Details</b></h5></legend>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="tname" style="text-decoration: underline;">Approval For: </label>
                                        <?php echo $ftch->aprv_form; ?>
                                    </div>
                                </div>
                            </div>
							<legend><h5><b style="color: #148c98; margin-left: 20px;">Approval Stages</b></h5></legend>
                            <div class="col-lg-12">    
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label>First Stage: </label>
                                        <?php echo $ftch->fullname; ?>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label>Second Stage: </label>
                                        <?php
														$scndid = $ftch->scstgemp;
														if($scndid== 0){
															echo "<span style='color: #e81717;'>NA</span>";
														}
														else
														{
														$eqr = mysqli_query($con,"select * FROM mstr_emp where id='$scndid'");
														$fthnm = mysqli_fetch_object($eqr);
														echo $fthnm->fullname;
														}
													?>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="form-group">
                                        <label>Third Stage: </label>
                                        <?php 
												$thrdid =$ftch->thstgemp;
												if($thrdid == 0){
													echo "<span style='color: #e81717;'>NA</span>";
												}else{
												$tqr= mysqli_query($con, "select * FROM mstr_emp where id='$thrdid'");
												$fthth = mysqli_fetch_object($tqr);
												echo $fthth->fullname;
												}
												?>
                                    </div>
                                </div>
                               
                            </div>
							 </div>
                        </fieldset>


                       
                    </div>
                </div>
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