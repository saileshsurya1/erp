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

        <title>View Old Complaint Details: Suryam Group</title>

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

                $sql_fetch = mysqli_query($con,"SELECT a.*,b.`sname` as stnm,c.`pname`,d.`sname` as status,a.`created_on` as created_dt,e.`dname`,f.`bname`,g.`gpname`,h.`vname` FROM `main_old_complaints` a, `main_state` b, `main_project` c, `mstr_status` d,`main_district` e, `main_block` f, `main_gp` g, `main_village` h WHERE a.`costcent`=c.`id` AND a.`sid`=b.`id` AND a.`did`=e.`id` AND a.`bid`=f.`id` AND a.`gpid`=g.`id` AND a.`vid`=h.`id` AND a.`complaint_status`=d.`id` AND a.`status`='1' AND a.`id`=".$id);


                $fetch = mysqli_fetch_object($sql_fetch);

            ?>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <div class="col-lg-12">
                            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Complaint Details</h3>
                        </div>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>

                <!-- /.row -->
                <div class="row">

                <!-- Body Starts Here -->
        		<span style="float:right;">
                    <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back To Complaints List</button>
        		</span>
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>

                <legend><h4><b style="color: #7c8788; margin-left: 20px;">Complaint Ticket Number: <?php echo $fetch->ticket_number ?></b></h4></legend>

                <fieldset>
                    <legend><h5><b style="color: #148c98; margin-left: 20px;">Complaint Under Project:</b></h5></legend>
                    <div class="col-lg-12">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="CostCenter">Cost Center: </label>
                                <?php echo $fetch->pname; ?>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <fieldset>
                            <legend><h5><b style="color: #148c98; margin-left: 20px;">Site Details Complaint Related To:</b></h5></legend>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="State">State: </label>
                                        <?php echo $fetch->stnm; ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="District">District: </label>
                                        <?php echo $fetch->dname; ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="Block">Block: </label>
                                        <?php echo $fetch->bname; ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="GramPanchayat">Gram Panchayat: </label>
                                        <?php echo $fetch->gpname; ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="Village">Village: </label>
                                        <?php echo $fetch->vname; ?>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <fieldset>
                            <legend><h5><b style="color: #148c98; margin-left: 20px;">Complaint Description:</b></h5></legend>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="ComplaintStatus">Customer's Contact Number: </label>
                                        <?php echo $fetch->cuscontact; ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="ComplaintIssue">Issue: </label>
                                        <?php echo $fetch->complaint; ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="ComplaintStatus">Complaint Status: </label>
                                        <span style="color: #ff0000; font-weight: bold;"><?php echo $fetch->status; ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="ComplaintIssue">Complaint Raised On: </label>
                                        <?php
                                            $dt = $fetch->created_dt;
                                            echo date("d.m.Y", strtotime("$dt"));
                                        ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="ComplaintStatus">Closing Duration of The Complaint: </label>
                                        <?php echo $fetch->clsdur." Days"; ?>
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
