<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php
    $history="-1";
?>

<!DOCTYPE html>
<html lang="en">
    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>View Complaint Details: Suryam Group</title>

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

        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

        <![endif]-->        

         <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>      

        <link rel="shortcut icon" href="../../images/favicon.png" />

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

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">    

               <?php require_once('../../header.php'); // include Header Portion ?>               

               <?php require_once('../../menu.php'); // include Menu Portion ?>             

            </nav>

            <?php   

                $id=$_GET['id'];

                $sql_fetch = mysqli_query($con,"SELECT a.*,b.pname,c.spname,d.sname as status,e.sname,f.distname,g.blockname,h.gpname,i.villagename ,a.created_on as created_dt,k.cname FROM `main_complaints` a,  `prj_project` b,`prj_subproject` c, `mstr_status` d ,`prj_state` e,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`main_complain_mstr` k WHERE a.`costcent`=b.`id` AND a.`sub_proj`=c.`id` AND a.`sid`=e.`id` AND a.`did`=f.`id` AND a.`bid`=g.`id` AND a.`gpid`=h.`id` AND a.`vid`=i.`id` AND a.`complaint_status`=d.`id` AND a.`status`='1' AND a.`cid`=k.`id` AND a.`id`=".$id."");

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

                <legend>
                    <h4><b style="color: #7c8788; margin-left: 20px;">Complaint Ticket Number: <?php echo $fetch->ticket_number ;?></b></h4>
                </legend>

                <fieldset>
                    <legend><h5><b style="color: #148c98; margin-left: 20px;">Complaint Under Project:</b></h5></legend>
                    <div class="col-lg-6">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="CostCenter">Project: </label>
                                <?php echo $fetch->pname; ?>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-6">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="CostCenter">Subproject: </label>
                                <?php echo $fetch->spname; ?>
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
                                        <?php echo $fetch->sname; ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="District">District: </label>
                                        <?php echo $fetch->distname; ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="Block">Block: </label>
                                        <?php echo $fetch->blockname; ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="GramPanchayat">Gram Panchayat: </label>
                                        <?php echo $fetch->gpname; ?>
                                    </div>
                                    <div class="form-group">
                                        <label for="Village">Village: </label>
                                        <?php echo $fetch->villagename; ?>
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
            
             <?php

                 $sql_fetch_dtl = mysqli_query($con,"SELECT *  FROM `main_sitereports_old` WHERE `ticket_number` = '$fetch->ticket_number'");
                
                    if(mysqli_num_rows($sql_fetch_dtl) > 0)
                    {
                $fetch_dtl = mysqli_fetch_object($sql_fetch_dtl);
           
                
            }
        
        else{

                 $technician_fetch_dtl = mysqli_query($con,"SELECT *  FROM `main_sitereports` WHERE `ticket_number` = '$fetch->ticket_number'");
                
                  $fetch_dtl = mysqli_fetch_object($technician_fetch_dtl);
                  
              }

            
             if(mysqli_num_rows($sql_fetch_dtl) > 0 || mysqli_num_rows($technician_fetch_dtl) > 0)
                    {
                        ?>
            <div class="col-lg-12">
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
                                $que = mysqli_query($con, "SELECT * FROM `main_problems` WHERE `unique_id`='$fetch_dtl->unique_id'");
                              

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
                </fieldset>


                <fieldset>
                    <legend><h5><b style="color: #900c09; margin-left: 20px;">Material Warrenty</b></h5></legend>
                    <div class="col-lg-12">
                        <div class="col-lg-6">
                            <div class="form-group">
                              <label for="matwrnt">Material Warrenty Claimed Or Not: </label>
                              <?php echo $fetch_dtl->wrntclm; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                              <label for="nomatwrnt">If Not, Why?: </label>
                              <?php echo $fetch_dtl->nowrntclm; ?>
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
                              <?php echo $fetch_dtl->dmgmatloc; ?>
                            </div>
                        </div>
                    </div>
                </fieldset>
                 <fieldset>
                    <legend><h5><b style="color: #900c09; margin-left: 20px;">Total Expenses Made</b></h5></legend>
                    <div class="col-lg-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                              <label for="lexp">Labour Expenses: </label>
                              <span>&#8377;<?php echo " ".$fetch_dtl->lbrexp; ?></span>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                              <label for="fexp">Fuel Expenses: </label>
                              <span>&#8377;<?php echo " ".$fetch_dtl->fuelexp; ?></span>                              
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                              <label for="oexp">Other Expenses: </label>
                              <span>&#8377;<?php echo " ".$fetch_dtl->otherexp; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">    
                        <div class="col-lg-12">
                            <div class="form-group">
                              <label for="brfexp">Mention Briefly About Other Expenses: </label>
                              <?php echo $fetch_dtl->otherexpdtls; ?>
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
                              <a href="<?php echo '../images/sites/'.$fetch_dtl->sitepic; ?>" data-lightbox="site1"><img style="width: 130px; height: 120px; border: none;" src="<?php echo '../images/sites/'.$fetch_dtl->sitepic; ?>"></a>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                              <label for="beforepic">Before Repair Photo: </label><br>
                              <a href="<?php echo '../images/beforewrk/'.$fetch_dtl->befrpic; ?>" data-lightbox="site2"><img style="width: 130px; height: 120px; border: none;" src="<?php echo '../images/beforewrk/'.$fetch_dtl->befrpic; ?>"></a>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label for="wrkphoto">Photo During Work: </label><br>
                                <a href="<?php echo '../images/works/'.$fetch_dtl->wrkpic; ?>" data-lightbox="wrk1"><img style="width: 130px; height: 120px; border: none;" src="<?php echo '../images/works/'.$fetch_dtl->wrkpic; ?>"></a>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label for="wrkphoto">After Repair Photo: </label><br>
                                <a href="<?php echo '../images/afterwrk/'.$fetch_dtl->aftrpic; ?>" data-lightbox="wrk2"><img style="width: 130px; height: 120px; border: none;" src="<?php echo '../images/afterwrk/'.$fetch_dtl->aftrpic; ?>"></a>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label for="wrkphoto">All Labours Photo: </label><br>
                                <a href="<?php echo '../images/labourpics/'.$fetch_dtl->lbrpic; ?>" data-lightbox="wrk3"><img style="width: 130px; height: 120px; border: none;" src="<?php echo '../images/labourpics/'.$fetch_dtl->lbrpic; ?>"></a>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label for="wrkphoto">Fuel Expenses Photo: </label><br>
                                <a href="<?php echo '../images/fuelpics/'.$fetch_dtl->fuelpic; ?>" data-lightbox="wrk4"><img style="width: 130px; height: 120px; border: none;" src="<?php echo '../images/fuelpics/'.$fetch_dtl->fuelpic; ?>"></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <label for="wrkphoto">Photo Proofs of Other Expenses: </label><br>
                        <?php
                            $ucode = $fetch_dtl->unique_id;
                            $othrpicqry = mysqli_query($con, "SELECT * FROM `main_sitereports_otherpics` WHERE `status`='1' AND `unique_id`=".$ucode);
                            
                            while ($getpics = mysqli_fetch_object($othrpicqry)) {
                            
                        ?>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <a href="<?php echo '../images/otherpics/'.$getpics->othrpics; ?>" data-lightbox="wrk"><img style="width: 130px; height: 120px; border: none;" src="<?php echo '../images/otherpics/'.$getpics->othrpics; ?>"></a>
                            </div>
                        </div>
                        <?php } ?>                       
                    </div>
                </fieldset>

        
                
            </div>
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
        }
        ?>
            
                    </div>
                </div>
                 <!-- //Body Ends Here -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
    </body>
</html>
