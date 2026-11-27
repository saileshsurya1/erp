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

        <title>View Re-Assign Details: Suryam Group</title>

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
            $sql_fetch = mysqli_query($con,"SELECT x.* FROM `tend_searching` x  WHERE x.`status`='1' AND x.`is_bid_done`='0' AND x.`id`=".$id);
    
            $fetch = mysqli_fetch_object($sql_fetch);
          ?>

          <div id="page-wrapper">
				    <div class="row">
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Re-Assign Details</h3>
                </div>
              </div>
              <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

            <div class="row">
            <!-- Body Starts Here -->    

        		  <span style="float:right;">
             
                <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				</span>
			
               
              <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>

              <div class="row">
                <div class="col-lg-12">
                                  <div class="col-lg-12">
                                       <div class="form-group">
                                        <label style="text-decoration: underline;"></label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr style="color: #900c09;">
                                                    <th>#</th>
                                                        <th>Tender Number</th>
                                                        <th>Biding Eng.</th>
                                                        <th>Assign Date</th>
                                                        <th>Assign By</th>
                                                </tr>
                                            </thead>
                                            <?php
                                                    $sl = 1;
                            //$docname;
                                                 $tbidqr = mysqli_query($con, "SELECT * FROM `tend_techbid_re_assign` WHERE `tnd_numm`='$fetch->tndrnum'");

                                                    $count_bidd = mysqli_num_rows($tbidqr);

                                                    if ($count_bidd > 0) {
                                                       while ($getdtls = mysqli_fetch_object($tbidqr)) {
                                            ?>
                                            <tbody>
                                             
                                                <tr>
                                                      <td><?php echo $sl; ?></td>
                                                      <td><?php echo $getdtls->tnd_numm; ?></td>
                                                      <td><?php $bidengnm= $getdtls->assign_to;
                                                    $bideqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$bidengnm'");
                                                    $fthbidnm = mysqli_fetch_object($bideqr);
                                                    echo $fthbidnm->fullname;

                                                       ?></td>
                                                      <td><?php echo $getdtls->assign_date; ?></td>
                                                      <td><?php
                                                    $creatby= $getdtls->assign_by;
                                                    $cqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$creatby'");
                                                    $fthnm = mysqli_fetch_object($cqr);
                                                    echo $fthnm->fullname;
                                                       ?></td>
  
                                                </tr>
                                           
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="6" style="text-align: center;"><strong>No Records Found</strong></td>
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
						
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

