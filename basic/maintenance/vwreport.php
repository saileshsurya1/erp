<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!-- Admin Review Insert Query Section -->
<?php

    if(isset($_POST['admsbmt'])) // Add query
    {
        $report_id = $_GET['id'];
        $attendance = $_POST['attendance'];
        $productivity = $_POST['productivity'];
        $admin_remarks = $_POST['admin_remarks'];
        $reviewed_admin = $_SESSION['ERP_SESS_FULLNAME'];
        $admin_reviewedon = date('Y-m-d H:i:s');

        $query="INSERT INTO `main_report_reviews_adm` (`report_id`, `attendance`, `productivity`, `admin_remarks`, `reviewed_admin`, `admin_reviewedon`, `status`) VALUES ('$report_id', '$attendance', '$productivity', '$admin_remarks', '$reviewed_admin', '$admin_reviewedon', '1')";

        $sql = mysqli_query($con , $query);
        if($sql) {
            $msg="Review Added Successfully by the Admin.";
        }
    }
?>
<!-- Admin Review Insert Query Section END -->

<!-- Super Admin Review Insert Query Section -->
<?php

    if(isset($_POST['sadmsbmt'])) // Add query
    {   
        $report_id = $_GET['id'];
        $superadmin_remarks = $_POST['superadmin_remarks'];
        $reviewed_sadmin = $_SESSION['ERP_SESS_FULLNAME'];
        $sadmin_reviewedon = date('Y-m-d H:i:s');

        $query="INSERT INTO `main_report_reviews_sadm` (`report_id`, `superadmin_remarks`, `reviewed_sadmin`, `sadmin_reviewedon`, `status`) VALUES ('$report_id', '$superadmin_remarks', '$reviewed_sadmin', '$sadmin_reviewedon', '1')";

        $query = mysqli_query($con , $query);
        if($query) {
            $msg="Review Added Successfully by the Super Admin.";
        }
    }
?>
<!-- Super Admin Review Insert Query Section END -->

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">       

        <title>View Site Report: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- Lightbox CSS -->
        <link href="../css/lightbox.min.css" rel="stylesheet" >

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

        <script type="text/javascript">
            jQuery(document).ready(function(){
                jQuery('#showreview').on('click', function(event) {
                     jQuery('#review').toggle('show');
                });
            });
        </script>

        <script type="text/javascript">
            jQuery(document).ready(function(){
                jQuery('#showsadminrev').on('click', function(event) {
                     jQuery('#sadmrev').toggle('show');
                });
            });
        </script>

        <script>
            $(document).ready(function(){
                $("#sadmsbmt").click(function(){
                    var superadmin_remarks = $("#superadmin_remarks").val();

                    if (superadmin_remarks == '') {
                        $('#superadmin_remarks').css("border","2px solid #ec1313");
                        alert ("Kindly provide your remarks for the above report");
                        return false;
                    }

                    else {
                        return true;
                    }
                });
            });
        </script>

        <script>
            $(document).ready(function(){
    
                $("#admsbmt").click(function(){
                    
                    var productivity = $("#productivity").val();
                    var admin_remarks = $("#admin_remarks").val();
                    var numbers = /^[0-9]+\.?[0-9]*$/;

                   if (( admrev.attendance[0].checked == false ) && ( admrev.attendance[1].checked == false )) {
                        alert("Please choose whether the supervisor was Present or Absent today");
                        return false;
                    }

                    if (!productivity.match(numbers)) {
                        $('#productivity').css("border","2px solid #ec1313");
                        alert("Provide the productivity percentage of the supervisor");
                        $('#productivity').focus();
                        return false;
                    }

                    else if (admin_remarks == '') {
                        $('#productivity').css("border","1px solid #D3D3D3");

                        $('#admin_remarks').css("border","2px solid #ec1313");
                        alert("Kindly mention your remarks briefly");
                        $('#admin_remarks').focus();
                        return false;
                    }

                    else {
                        return true;
                    }

                });
            });
        </script>

        <script>
            $(document).ready(function(){
              $("#showreview").click(function(event){
                event.preventDefault();
              });
            });
        </script>

        <script>
            $(document).ready(function(){
              $("#showsadminrev").click(function(event){
                event.preventDefault();
              });
            });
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
                $sql_fetch = mysqli_query($con,"SELECT a.*,b.`sname` as stnm,c.`pname`,a.`created_on` as created_dt,e.`distname`,f.`blockname`,g.`gpname`,h.`villagename` FROM `main_sitereports` a, `prj_state` b, `prj_project` c,`prj_district` e, `prj_block` f, `prj_gpanchayat` g, `prj_village` h WHERE a.`costcent`=c.`id` AND a.`sid`=b.`id` AND a.`did`=e.`id` AND a.`bid`=f.`id` AND a.`gpid`=g.`id` AND a.`vid`=h.`id` AND a.`status`='1' AND a.`id`=".$id);

                $fetch = mysqli_fetch_object($sql_fetch);
            ?>
            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <div class="col-lg-12">
                            <b>
                                <p class="page-header" style="font-size: 18px;">Site Report Of <span style="color: #1488a2;"><?php echo $fetch->empfname; ?> (<?php $dt = $fetch->created_dt; echo date("d.m.Y", strtotime("$dt")); ?>)</span> On Complaint Ticket No. <span style="color: #921212;">#<?php echo $fetch->ticket_number; ?></span></p>
                            </b>
                        </div>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
        		<span style="float:right;">
                    <a href="sitereports.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Reports List</button></a>
        		</span>
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
				<fieldset>
                    <legend><h5><b style="color: #900c09; margin-left: 20px;">Project Working Under:</b></h5></legend>	
    				<div class="col-lg-12">
                        <div class="col-lg-12">
        				    <div class="form-group" style="font-size: 14px;">
                                <label for="costcent">Cost Center: </label>
        				        <?php echo $fetch->pname; ?>
                            </div>
    					</div>
    				</div>
				</fieldset><hr>
				
                <div class="row">
                    <div class="col-lg-6">
                        <fieldset>
                            <legend><h5><b style="color: #900c09; margin-left: 20px;">Site Details:</b></h5></legend>
                            <div class="col-lg-12" style="margin-left: 20px;">
                                <div class="form-group">
                                  <label for="state">State: </label>
                                  <?php echo $fetch->stnm; ?>
                                </div>
                                <div class="form-group">
                                  <label for="district">District: </label>
                                  <?php echo $fetch->distname; ?>
                                </div>
                                <div class="form-group">
                                  <label for="block">Block: </label>
                                  <?php echo $fetch->blockname; ?>
                                </div>
                                <div class="form-group">
                                  <label for="costcent">Gram Panchayat: </label>
                                  <?php echo $fetch->gpname; ?>
                                </div>
                                <div class="form-group">
                                  <label for="village">Village: </label>
                                  <?php echo $fetch->villagename; ?>
                                </div>
                            </div>
                        </fieldset>
                    </div>
                    <div class="col-lg-6">
                        <fieldset>
                            <legend><h5><b style="color: #900c09; margin-left: 20px;">Work Details:</b></h5></legend>
                            <div class="col-lg-12" style="margin-left: 20px;">
                                <div class="form-group">
                                  <label for="startloc">Journey Started From: </label>
                                  <?php echo $fetch->geoloc; ?>
                                </div>
                                <div class="form-group">
                                    <label for="strttime">Journey Started At: </label>
                                    <?php $stime = $fetch->geotime; echo date("H:i", strtotime("$stime")); ?>
                                </div>
                                <div class="form-group">
                                    <label for="reachtime">Reached The Site At: </label>
                                    <?php $stime = $fetch->sitereachtime; echo date("H:i", strtotime("$stime")); ?>
                                </div>
                                <div class="form-group">
                                  <label for="endloc">Location Where Work Finished: </label>
                                  <?php echo $fetch->lstloc; ?>
                                </div>
                                <div class="form-group">
                                  <label for="endtime">Work Finished At: </label>
                                  <?php $etime = $fetch->comptime; echo date("H:i", strtotime("$etime")); ?>
                                </div>
                                <div class="form-group">
                                  <label for="discov">Total Distance Covereed: </label>
                                  <?php echo $fetch->discvr; ?> KMs
                                </div>
                                <div class="form-group">
                                    <label>Work Details In Brief: </label>
                                    <?php echo $fetch->wrkdtls; ?>
                                </div>
                            </div>
                        </fieldset>
                    </div>
                </div>

                <fieldset>
                    <legend><h5><b style="color: #900c09; margin-left: 20px;">Problems Faced During Work</b></h5></legend>
                    <div class="col-lg-12">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Problems</th>
                                    <th>Action Taken</th>
                                </tr>
                            </thead>
                            <?php
                                $slno = 1;
                                $que = mysqli_query($con, "SELECT * FROM `main_problems` WHERE `unique_id`='$fetch->unique_id'");

                                while ($res = mysqli_fetch_object($que)) {
                            ?>
                            <tbody>
                                <tr>
                                    <td><?php echo $slno; ?></td>
                                    <td><?php echo $res->prblm; ?></td>
                                    <td><?php echo $res->actiontkn; ?></td>
                                </tr>
                            </tbody>
                            <?php
                                $slno++;
                                }
                            ?>
                        </table>
                    </div>
                </fieldset><hr>

                <fieldset>
                    <legend><h5><b style="color: #900c09; margin-left: 20px;">Material Replacement Status</b></h5></legend>
                    <div class="col-lg-12">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Material Replaced</th>
                                    <th>Material Serial No</th>
                                </tr>
                            </thead>
                            <?php
                                $slno = 1;
                                $que = mysqli_query($con, "SELECT * FROM `main_materials_replaced` WHERE `unique_id`='$fetch->unique_id'");

                                $total = mysqli_num_rows($que);

                                if ($total > 0) {
                                    while ($res = mysqli_fetch_object($que)) {                                
                            ?>
                            <tbody>
                                <tr>
                                    <td><?php echo $slno; ?></td>
                                    <td><?php echo $res->materials; ?></td>
                                    <td><?php echo $res->matslno; ?></td>
                                </tr>
                            </tbody>
                            <?php
                                $slno++;
                                }
                               }
                               
                               else {
                            ?>
                            <tbody>
                                <tr>
                                    <td colspan="3" align="center"><?php echo "No Materials Replaced"; ?></td>
                                </tr>
                            </tbody>
                            <?php } ?>
                        </table>
                    </div>
                </fieldset><hr>

                <fieldset>
                    <legend><h5><b style="color: #900c09; margin-left: 20px;">Material Warrenty</b></h5></legend>
                    <div class="col-lg-12">
                        <div class="col-lg-6">
                            <div class="form-group">
                              <label for="matwrnt">Material Warrenty Claimed Or Not: </label>
                              <?php echo $fetch->wrntclm; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                              <label for="nomatwrnt">If Not, Why?: </label>
                              <?php echo $fetch->nowrntclm; ?>
                            </div>
                        </div>
                    </div>
                </fieldset><hr>

                <fieldset>
                    <legend><h5><b style="color: #900c09; margin-left: 20px;">Damaged Material Status</b></h5></legend>
                    <div class="col-lg-12">
                        <div class="col-lg-12">
                            <div class="form-group">
                              <label for="dmgmatstr">Storage Location Of Damaged Material: </label>
                              <?php echo $fetch->dmgmatloc; ?>
                            </div>
                        </div>
                    </div>
                </fieldset><hr>

                <fieldset>
                    <legend><h5><b style="color: #900c09; margin-left: 20px;">Total Expenses Made</b></h5></legend>
                    <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                              <label for="lexp">Labour Expenses: </label>
                              <span>&#8377;<?php echo " ".$fetch->lbrexp; ?></span>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                              <label for="fexp">Fuel Expenses: </label>
                              <span>&#8377;<?php echo " ".$fetch->fuelexp; ?></span>                              
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                              <label for="oexp">Other Expenses: </label>
                              <span>&#8377;<?php echo " ".$fetch->otherexp; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">    
                        <div class="col-lg-12">
                            <div class="form-group">
                              <label for="brfexp">Mention Briefly About Other Expenses: </label>
                              <?php echo $fetch->otherexpdtls; ?>
                            </div>
                        </div>
                    </div>
                </fieldset><hr>

                <fieldset>
                    <legend><h5><b style="color: #900c09; margin-left: 20px;">Photos Gallery:</b></h5></legend>
                    <div class="col-lg-12">
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                              <label for="sitepic">Site Photo: </label><br>
                              <a href="<?php echo 'images/sites/'.$fetch->sitepic; ?>" data-lightbox="site1"><img style="width: 130px; height: 120px; border: none;" src="<?php echo 'images/sites/'.$fetch->sitepic; ?>"></a>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                              <label for="beforepic">Before Repair Photo: </label><br>
                              <a href="<?php echo 'images/beforewrk/'.$fetch->befrpic; ?>" data-lightbox="site2"><img style="width: 130px; height: 120px; border: none;" src="<?php echo 'images/beforewrk/'.$fetch->befrpic; ?>"></a>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label for="wrkphoto">Photo During Work: </label><br>
                                <a href="<?php echo 'images/works/'.$fetch->wrkpic; ?>" data-lightbox="wrk1"><img style="width: 130px; height: 120px; border: none;" src="<?php echo 'images/works/'.$fetch->wrkpic; ?>"></a>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label for="wrkphoto">After Repair Photo: </label><br>
                                <a href="<?php echo 'images/afterwrk/'.$fetch->aftrpic; ?>" data-lightbox="wrk2"><img style="width: 130px; height: 120px; border: none;" src="<?php echo 'images/afterwrk/'.$fetch->aftrpic; ?>"></a>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label for="wrkphoto">All Labours Photo: </label><br>
                                <a href="<?php echo 'images/labourpics/'.$fetch->lbrpic; ?>" data-lightbox="wrk3"><img style="width: 130px; height: 120px; border: none;" src="<?php echo 'images/labourpics/'.$fetch->lbrpic; ?>"></a>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label for="wrkphoto">Fuel Expenses Photo: </label><br>
                                <a href="<?php echo 'images/fuelpics/'.$fetch->fuelpic; ?>" data-lightbox="wrk4"><img style="width: 130px; height: 120px; border: none;" src="<?php echo 'images/fuelpics/'.$fetch->fuelpic; ?>"></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <label for="wrkphoto">Photo Proofs of Other Expenses: </label><br>
                        <?php
                            $ucode = $fetch->unique_id;
                            $othrpicqry = mysqli_query($con, "SELECT * FROM `main_sitereports_otherpics` WHERE `status`='1' AND `unique_id`=".$ucode);
							
                            while ($getpics = mysqli_fetch_object($othrpicqry)) {
                            
                        ?>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <a href="<?php echo 'images/otherpics/'.$getpics->othrpics; ?>" data-lightbox="wrk"><img style="width: 130px; height: 120px; border: none;" src="<?php echo 'images/otherpics/'.$getpics->othrpics; ?>"></a>
                            </div>
                        </div>
                        <?php } ?>                       
                    </div>
                </fieldset>

        <?php
            $rid = $_GET['id'];
            $q = "SELECT * FROM `main_report_reviews_adm` WHERE `status`='1' AND `report_id`=".$rid;
            $que = mysqli_query($con, $q);
            $result = mysqli_fetch_object($que);
        ?>
                
        <div class="reviews">
            <div class="row">
                <div class="col-lg-6">
                    <fieldset style="border: 2px solid #825607; margin-top: 30px;">
                        <center><legend><h4 style="color: green;"><b>Review From Admin <span style="color: #063d82;"><?php if (isset($result->reviewed_admin)) { echo "(".$result->reviewed_admin.")"; } ?></span></b></h4></legend></center>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <label for="attendanceval" style="color: #c10000;">Attendance: </label>
                                        <b>
                                            <?php 
                                                if (empty($result->attendance)) {
                                                    echo "Yet To Be Reviewed";
                                                }
                                                else {
                                                    
                                                    echo $result->attendance; 
                                                }
                                            ?>
                                        </b>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <label for="productivityval" style="color: #c10000;">Productivity: </label>
                                        <b>
                                            <?php 
                                                if (empty($result->productivity)) {
                                                    echo "Yet To Be Reviewed";
                                                }
                                                else {
                                                    
                                                    echo $result->productivity."%"; 
                                                }
                                            ?>
                                        </b>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="remarksval" style="color: #c10000;">Remarks: </label>
                                        <b>
                                            <?php 
                                                if (empty($result->admin_remarks)) {
                                                    echo "Yet To Be Reviewed";
                                                }
                                                else {
                                                    
                                                    echo $result->admin_remarks;
                                                }
                                            ?>
                                        </b>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </fieldset>    
                </div>

                <div class="col-lg-6">
                    <?php
                        $rec_id = $_GET['id'];
                        $sel = "SELECT * FROM `main_report_reviews_sadm` WHERE `status`='1' AND `report_id`=".$rec_id;
                        $query = mysqli_query($con, $sel);
                        $ftch = mysqli_fetch_object($query);
                    ?>
                    <fieldset style="border: 2px solid #825607; margin-top: 30px;">
                        <center><legend><h4 style="color: green;"><b>Review From Super Admin <span style="color: #063d82;"><?php if (isset($ftch->reviewed_sadmin)) { echo "(".$ftch->reviewed_sadmin.")"; } ?></span></b></h4></legend></center>
                        <div class="col-lg-12">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="sadmremark" style="color: #c10000;">Remarks: </label><br>
                                    <b>
                                        <?php 
                                            if (empty($ftch->superadmin_remarks)) {
                                                echo "Yet To Be Reviewed";
                                            }
                                            else {
                                                
                                                echo $ftch->superadmin_remarks; 
                                            }
                                        ?>                                    
                                    </b>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                </div>
            </div>
        </div>

                <?php
                    
                    if ($_SESSION['ERP_SESS_USERTYPE'] == 1 && $_SESSION['ERP_SESS_ID'] == 1) {
                        if (mysqli_num_rows($query) > 0) {
                            echo "<center>"."<a class='btn btn-danger' style='margin-top: 40px;' disabled>"."<b style='color: #000;'>"."REVIEW ALREADY ADDED BY THE SUPER ADMIN FOR THIS REPORT"."</b>"."</a>"."</center>"."<hr>";
                        }
                        else {
                            echo "<center>"."<a class='btn btn-success' id='showsadminrev' style='margin-top: 40px;'>"."<b>"."ADD REVIEW FOR THIS REPORT"."</b>"."</a>"."</center>"."<hr>";
                        }
                    }
                    else if ($_SESSION['ERP_SESS_USERTYPE'] == 1 && $fetch->empid != $_SESSION['ERP_SESS_ID']) {

                        if (mysqli_num_rows($que) > 0) {
                            echo "<center>"."<a class='btn btn-danger' style='margin-top: 40px;' disabled>"."<b style='color: #000;'>"."REVIEW ALREADY ADDED BY THE ADMIN FOR THIS REPORT"."</b>"."</a>"."</center>"."<hr>";
                        }

                        else {

                            echo "<center>"."<a class='btn btn-success' id='showreview' style='margin-top: 40px;'>"."<b>"."ADD A REVIEW FOR THIS REPORT"."</b>"."</a>"."</center>"."<hr>";
                        }
                    } 

                    else {
                        echo "<hr>";
                    }

                ?>

                <div id="review" style="border-top: 2px solid #000; display: none;">
                    <div row>
                        <div class="col-lg-12">
                            <center><h3 class="page-header" style="font-weight: bolder; color: #005279;">Admin Review Of The Above Report</h3></center>
                        </div>
                        <div class="col-lg-12">
                            <form class="forms-sample" name="admrev" method="POST">
                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="attendance">Attendance Of The Supervisor Today</label><br>
                                            <input type="radio" name="attendance" id="attendance" value="Present"> Present &nbsp; &nbsp;
                                            <input type="radio" name="attendance" id="attendance" value="Absent"> Absent
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="productivity">Productivity</label>
                                            <div class="input-group">
                                              <input type="text" name="productivity" id="productivity" class="form-control" placeholder="in percentage" autocomplete="off">
                                              <span class="input-group-addon"><b>%</b></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="admin_remarks">Review & Remarks</label>
                                            <textarea class="form-control" name="admin_remarks" id="admin_remarks" rows="4" placeholder="Briefly review the report and add your remarks" style="resize: none;"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="col-lg-12">
                                        <button class="btn pull-right btn-success" name="admsbmt" id="admsbmt"><b>SUBMIT REVIEW</b></button>
                                    </div>
                                </div>
                            </form>    
                        </div>
                    </div>
                </div>

                <div id="sadmrev" style="border-top: 2px solid #000; display: none;">
                    <div row>
                        <div class="col-lg-12">
                            <center><h3 class="page-header" style="font-weight: bolder; color: #005279;">Super Admin Review Of The Above Report</h3></center>
                        </div>
                        <div class="col-lg-12">
                            <form class="forms-sample" name="sadmrev" method="POST">
                                <div class="col-lg-12">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="superadmin_remarks">Review & Remarks</label>
                                            <textarea class="form-control" name="superadmin_remarks" id="superadmin_remarks" rows="4" placeholder="Kindly review the report and add your remarks Briefly" style="resize: none;"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="col-lg-12">
                                        <button class="btn pull-right btn-success" name="sadmsbmt" id="sadmsbmt"><b>SUBMIT REVIEW</b></button>
                                    </div>
                                </div>
                            </form>    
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

        <!-- Lightbox JavaScript -->
        <script src="../js/lightbox.min.js"></script>

    </body>
</html>
