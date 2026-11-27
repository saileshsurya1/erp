<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
    $history="-1";
    error_reporting(0);
?>

<!DOCTYPE html>
<html lang="en">
    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>View Complaint Details: Suryam Group</title>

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
                  $sub_proj=$_GET['sub_proj'];
           if(isset($_GET['sub_proj'])==$sub_proj) {

                $sql_fetch = mysqli_query($con,"SELECT a.*,b.pname,c.spname,d.sname as status,e.sname,f.distname,g.blockname,h.gpname,i.villagename ,a.created_on as created_dt,k.cname FROM `main_complaints` a,  `prj_project` b,`prj_subproject` c, `mstr_status` d ,`prj_state` e,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`main_complain_mstr` k WHERE a.`costcent`=b.`id` AND a.`sub_proj`=c.`id` AND a.`sid`=e.`id` AND a.`did`=f.`id` AND a.`bid`=g.`id` AND a.`gpid`=h.`id` AND a.`vid`=i.`id` AND a.`complaint_status`=d.`id` AND a.`status`='1' AND a.`cid`=k.`id` AND a.`id`=".$id."");
}else{
                    $sql_fetch = mysqli_query($con,"SELECT a.*,b.`sname`,c.`pname`,d.`sname` as status,a.`created_on` as created_dt,e.`distname`,f.`blockname`,g.`gpname`,h.`villagename` FROM `main_complaints` a, `prj_state` b, `prj_project` c, `mstr_status` d,`prj_district` e, `prj_block` f, `prj_gpanchayat` g, `prj_village` h WHERE a.`costcent`=c.`id` AND a.`sid`=b.`id` AND a.`did`=e.`id` AND a.`bid`=f.`id` AND a.`gpid`=g.`id` AND a.`vid`=h.`id` AND a.`complaint_status`=d.`id` AND a.`status`='1' AND a.`id`=".$id."");

}
                $fetch = mysqli_fetch_object($sql_fetch);
                $sqll_fetch = mysqli_query($con,"SELECT a.*,b.pname,c.spname,d.sname as status,e.sname,f.distname,g.blockname,h.gpname,i.villagename ,a.created_on as created_dt,j.habitatname ,k.cname FROM `main_complaints` a,  `prj_project` b,`prj_subproject` c, `mstr_status` d ,`prj_state` e,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`prj_order_add` j,`main_complain_mstr` k WHERE a.`costcent`=b.`id` AND a.`sub_proj`=c.`id` AND a.`sid`=e.`id` AND a.`did`=f.`id` AND a.`bid`=g.`id` AND a.`gpid`=h.`id` AND a.`vid`=i.`id` AND a.`complaint_status`=d.`id` AND a.`status`='1' AND a.`hid`=j.`id` AND a.`cid`=k.`id` AND a.`id`=".$id."");
                $fetch1 = mysqli_fetch_object($sqll_fetch);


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
                    <button id="track<?php echo $fetch->id; ?>" class="btn btn-primary btn-xs" style="margin-left: 3px;"><strong>Track WorkReport</strong></button>
                    <script>
            // This Script is Dynamic Hide/Show for "Tracking Report" Table
            $(document).ready(function(){
                $("#showtrack<?php echo $fetch->id; ?>").hide();           

                $("#track<?php echo $fetch->id; ?>").click(function(){
                    $("#showtrack<?php echo $fetch->id; ?>").show();
                });

                $("#ctrack<?php echo $fetch->id; ?>").click(function(){
                    $("#showtrack<?php echo $fetch->id; ?>").hide();
                });
            });
        </script>
                    <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back To Complaints List</button>
                </span>
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>

                <legend><h4><b style="color: #7c8788; margin-left: 20px;">Complaint Ticket Number: <?php echo $fetch->ticket_number ?></b></h4></legend>

                <fieldset>
                    <legend><h5><b style="color: #148c98; margin-left: 20px;">Complaint Under Project:</b></h5></legend>

                    <div class="col-lg-12">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="CostCenter">Project Name: </label>
                                <?php echo $fetch->pname; ?>
                            </div>
                        </div>
                         <div class="col-lg-6">
                            <div class="form-group">
                                <label for="CostCenter">SubProject Name: </label>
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
                                   <?php 
                                   // $sql1=mysqli_query($con,"SELECT x.hid,y.habitatname,y.id FROM `main_complaints` x, `prj_order_add` y WHERE x.`hid`= y.`id` OR x.`hid` = y.`habitatname` AND p.`id`=".$id."");
                                   //  $fetch1 = mysqli_fetch_object($sql1);

                                   ?>

                                    <div class="form-group">
                                        <label for="Village">Habitat: </label>
                                        <?php if(isset($fetch1->habitatname)){ echo $fetch1->habitatname; }else { echo $fetch->hid; } ?>
                                    </div>
                                         <div class="form-group">
                                    <label for="bfrwrkpic">Complain Image: </label>

                                <?php 

                                    if ($fetch->bfrwrkpic != '') {

                                 ?>

                                  <a href="images/beforewrk/<?php echo $fetch->bfrwrkpic; ?>" target="_blank">

                                  <img src="images/beforewrk/<?php echo $fetch->bfrwrkpic; ?>" width="100px" height="100px">

                                  </a>

                                <?php

                                    }

                                    else

                                    {

                                    echo "No Image";

                                    }

                                               

                                ?>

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
                                        <label for="ComplaintIssue">Complaint Type: </label>
                                        <?php echo $fetch->cname; ?>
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
                                    <div class="form-group">
                                        <label for="ComplaintStatus">Total Unit Assigned of The Complaint: </label>
                                        <?php echo $fetch->usdhbtt; ?>
                                    </div>
                               
                                </div>
                            </div>
                        </fieldset>
                    </div>
                        <tr> 
            <td colspan='12'>
                         <table class="table table-striped" id="showtrack<?php echo $fetch->id; ?>" border='5' bordercolor="<?php echo $color; ?>">
                    <tr>
                        <th>#</th> 
                        <th>Report By</th>
                        <th>Work Update</th>
                        <th>Status</th>
                        <th>Reported Date</th>  
                        <th><button id="ctrack<?php echo $fetch->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                    </tr>
                    <?php
                        $selqry = mysqli_query($con, "SELECT x.wrkdtls,x.created_on,x.empfname,y.sname,x.id FROM `main_sitereports` x, `mstr_status` y WHERE x.`complaint_status`= y.`id` AND x.`complaint_id` = ". $fetch->id." AND x.status='1'");
                        $k = 1;

                        while($fchqry = mysqli_fetch_object($selqry))
                        {
                    ?>

                    <tr>
                        <td><?php echo $k; ?></td>
                        <td><?php echo $fchqry->empfname; ?></td>
                        <td><?php echo $fchqry->wrkdtls; ?></td>
                        <td><?php echo $fchqry->sname; ?></td>
                        <td><?php echo $fchqry->created_on; ?></td>
                        <td>
                          <a href="vw_site_visit_complaint.php?id=<?php echo $fchqry->id; ?>&sub_proj=<?php echo $fetch->sub_proj; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View Details</b></a>
                      </td>
                        <td>&nbsp;</td>
                    </tr>
                    <?php $k++; }   ?>
                </table>
            </td>
        </tr>
                </div>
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
<style type="text/css">
  b{
    color: #000;
    letter-spacing: 1px;
    font-size: 13px;
  }
  .project_detail>div
  {
    margin: 5px auto;
  }
  .project_detail h5
  {
    margin: 0 5px;
  }
  .project_detail
  {
    background: #d7d5d682;
  }
  .heading_detail_unit
  {
    background: #800000;
  }
  .project_detail, .heading_detail_unit, .detail_unit
  {
    margin: 10px auto;
  }
  .detail_unit>div
  {
   margin: 10px auto; 
  }
  .heading_detail_unit h4
  {
    font-size: 16px;
    font-weight: 500;
    letter-spacing: 1px;
    color: #fff;
  }
  .modal-header button
  {
    background: red;
    opacity: 1;
    padding: 5px;
    border-radius: 3px;
  }
</style>