<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
 error_reporting(0);
 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Complaints To Me : Suryam Group</title>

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
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <center><h5 class="page-header" style="color: brown;font-weight: bolder;">VIEW COMPLAINT REPORT DETAILS</h5></center>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>	   
                <!-- /.row -->

       <!--  VIEW ALL DETAILS STARTS FROM HERE... -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
		</span><br>	

      <?php
                $id=$_GET['id'];
                                  $sub_proj=$_GET['sub_proj'];

                $sql_fetch = mysqli_query($con,"SELECT a.*,b.pname,c.spname,d.sname as status,e.sname,f.distname,g.blockname,h.gpname,i.villagename ,a.created_on as created_dt,k.cname,l.inventory_name FROM `main_sitereports` a,  `prj_project` b,`prj_subproject` c, `mstr_status` d ,`prj_state` e,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`main_complain_mstr` k,`prj_inventory` l WHERE a.`costcent`=b.`id` AND a.`sub_proj`=c.`id` AND a.`sid`=e.`id` AND a.`did`=f.`id` AND a.`bid`=g.`id` AND a.`gpid`=h.`id` AND a.`vid`=i.`id` AND a.`complaint_status`=d.`id` AND a.`dmgmatloc`=l.`id` AND a.`status`='1'  AND  a.`id`=".$id."");
                $fetch_detail = mysqli_fetch_object($sql_fetch);
                $sql_fetch1 = mysqli_query($con,"SELECT a.*,b.pname,c.spname,d.sname as status,e.sname,f.distname,g.blockname,h.gpname,i.villagename ,a.created_on as created_dt,j.habitatname ,k.cname FROM `main_sitereports` a,  `prj_project` b,`prj_subproject` c, `mstr_status` d ,`prj_state` e,`prj_district` f,`prj_block` g,`prj_gpanchayat` h,`prj_village` i,`prj_order_add` j,`main_complain_mstr` k WHERE a.`costcent`=b.`id` AND a.`sub_proj`=c.`id` AND a.`sid`=e.`id` AND a.`did`=f.`id` AND a.`bid`=g.`id` AND a.`gpid`=h.`id` AND a.`vid`=i.`id` AND a.`complaint_status`=d.`id` AND a.`status`='1' AND a.`hid`=j.`id` AND  a.`id`=".$id."");
                $fetch_detail1 = mysqli_fetch_object($sql_fetch1);
        ?>
        <fieldset>
          <legend><h5><b>Reported By: <?php echo $fetch_detail->empfname; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Reported Date:<?php $dt = $fetch_detail->created_dt; echo date("d.m.Y", strtotime("$dt")); ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ticket Number: <?php echo $fetch_detail->ticket_number; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Status: <span class='label label-info'><?php echo $fetch_detail->status ; ?></span></b></h5></legend>
          <div class="col-lg-12">
            <div class="col-lg-3">
              <h5><b>Project Name:</b> <?php echo $fetch_detail->pname; ?></h5>
            </div>
            <div class="col-lg-3">
              <h5><b>Sub Project Name:</b> <?php echo $fetch_detail->spname; ?></h5>
            </div>
            <div class="col-lg-3">
              <h5><b>State Name:</b> <?php echo $fetch_detail->sname; ?></h5>
            </div>
            
            <div class="col-lg-3">
              <h5><b>District:</b> <?php echo $fetch_detail->distname; ?></h5>
            </div>
            <div class="col-lg-3">
              <h5><b>Block:</b> <?php echo $fetch_detail->blockname; ?></h5>
            </div>
            <div class="col-lg-3">
              <h5><b>Grampanchayat Name:</b> <?php echo $fetch_detail->gpname; ?></h5>
            </div>
            <div class="col-lg-3">
              <h5><b>Village Name:</b> <?php echo $fetch_detail->villagename; ?></h5>
            </div>
            <div class="col-lg-3">
              <h5><b>Habbitat Name:</b>  <?php if(isset($fetch_detail1->habitatname)){ echo $fetch_detail1->habitatname; }else { echo $fetch_detail->hid; } ?></h5>
            </div>
          </div>

          <div class="col-lg-12">
            <div class="col-lg-4">
              <h5><b>Store Pic</b></h5>
              <?php
                if($fetch_detail->sitepic != NULL){ 
              ?>
              <div class="form-group">
                <a href="<?php echo 'images/sites/'.$fetch_detail->sitepic;?>" data-lightbox="sitework"><img src="<?php echo 'images/sites/'.$fetch_detail->sitepic;?>" width="225" class="thumbnail" height="150"></a>    
              </div>
            <?php }else{ ?>
              <img src="images/image1.jpg" width="225" class="thumbnail" height="150">
            <?php } ?>

            </div>
            <div class="col-lg-4">
              <h5><b>Before Pic</b></h5>
              <?php
                if($fetch_detail->befrpic != NULL){ 
              ?>
              <div class="form-group">
                <a href="<?php echo 'images/beforewrk/'.$fetch_detail->befrpic;?>" data-lightbox="sitework"><img src="<?php echo 'images/beforewrk/'.$fetch_detail->befrpic;?>" width="225" class="thumbnail" height="150"></a>    
              </div>
            <?php }else{ ?>
              <img src="images/image1.jpg" width="225" class="thumbnail" height="150">
            <?php } ?>
            </div>
            <div class="col-lg-4">
              <h5><b>After Pic</b></h5>
              <?php
                if($fetch_detail->aftrpic != NULL){ 
              ?>
              <div class="form-group">
                <a href="<?php echo 'images/afterwrk/'.$fetch_detail->aftrpic ;?>" data-lightbox="sitework"><img src="<?php echo 'images/afterwrk/'.$fetch_detail->aftrpic ;?>" width="225" class="thumbnail" height="150"></a>    
              </div>
            <?php }else{ ?>
              <img src="images/image1.jpg" width="225" class="thumbnail" height="150">
            <?php } ?>
            </div>
            <div class="col-lg-4">
              <h5><b>Work Pic</b></h5>
              <?php
                if($fetch_detail->wrkpic  != NULL){ 
              ?>
              <div class="form-group">
                <a href="<?php echo 'images/works/'.$fetch_detail->wrkpic;?>" data-lightbox="sitework"><img src="<?php echo 'images/works/'.$fetch_detail->wrkpic  ;?>" width="225" class="thumbnail" height="150"></a>    
              </div>
            <?php }else{ ?>
              <img src="images/image1.jpg" width="225" class="thumbnail" height="150">
            <?php } ?>
            </div>
            <div class="col-lg-4">
              <h5><b>Labour Pic</b></h5>
              <?php
                if($fetch_detail->lbrpic   != NULL){ 
              ?>
              <div class="form-group">
                <a href="<?php echo 'images/labourpics/'.$fetch_detail->lbrpic ;?>" data-lightbox="sitework"><img src="<?php echo 'images/labourpics/'.$fetch_detail->lbrpic   ;?>" width="225" class="thumbnail" height="150"></a> 
 
              </div>
            <?php }else{ ?>
              <img src="images/image1.jpg" width="225" class="thumbnail" height="150">

            <?php } ?>
            </div>
            <div class="col-lg-4">
              <h5><b>Fuel Pic</b></h5>
              <?php
                if($fetch_detail->fuelpic   != NULL){ 
              ?>
              <div class="form-group">
                <a href="<?php echo 'images/fuelpics/'.$fetch_detail->fuelpic ;?>" data-lightbox="sitework"><img src="<?php echo 'images/fuelpics/'.$fetch_detail->fuelpic   ;?>" width="225" class="thumbnail" height="150"></a>  
              </div>
            <?php }else{ ?>
              <img src="images/image1.jpg" width="225" class="thumbnail" height="150">
            <?php } ?>
            </div>

          </div>
        </fieldset><br>
        <fieldset>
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
                                $que = mysqli_query($con, "SELECT * FROM `main_problems` WHERE `unique_id`='$fetch_detail->unique_id'");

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
                        </fieldset>
                        <fieldset>
                    <legend><h5><b style="color: #900c09; margin-left: 20px;">Material Replacement Status</b></h5></legend>
                    <div class="col-lg-12">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Organisation Name</th>
                                    <th>Godown Name</th>

                                    <th>Material Name</th>

                                    <th>Material Quantity</th>
                                </tr>
                            </thead>
                            <?php

                                $slno = 1;
                                $que = mysqli_query($con, "SELECT a.*,b.organisation,c.inventory_name,d.material_name FROM `main_materials_replaced` a,  `prj_organisation` b,`prj_inventory` c, `prj_material` d WHERE a.`organisation`=b.`id` AND a.`godown`=c.`id` AND a.`materials`=d.`id`  AND a.`status`='1' AND a.`unique_id`='$fetch_detail->unique_id'");
// SELECT * FROM `main_materials_replaced` WHERE `unique_id`='$fetch_detail->unique_id'
                                $total = mysqli_num_rows($que);

                                if ($total > 0) {
                                    while ($res = mysqli_fetch_object($que)) {                                
                            ?>
                            <tbody>
                                <tr>
                                    <td><?php echo $slno; ?></td>
                                    <td><?php echo $res->organisation; ?></td>
                                    <td><?php echo $res->inventory_name; ?></td>
                                    <td><?php echo $res->material_name; ?></td>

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
                </fieldset>
                
        <fieldset>
          <legend><h5><b>Work Details:-</b></h5></legend>
          <div class="col-lg-12">
            <b>
              <span><?php echo $fetch_detail->wrkdtls ; ?></span>
            </b>
           </div>
        </fieldset>
         <fieldset>
          <legend><h5><b>Storage Location:-</b></h5></legend>
          <div class="col-lg-12">
            <b>
              <span><?php echo $fetch_detail->inventory_name ; ?></span>
            </b>
           </div>
        </fieldset>
        <fieldset>
                    <legend><h5><b>Expenses:-</b></h5></legend> 
                    
                    <table class="table table-bordered table-hover">
                      <tr><b>Other Expence Details</b></tr>
                      <td>Other Expence Details: <?php echo $fetch_detail->otherexpdtls;?></td>
                      <td>Amount: <?php echo "Rs. ".$fetch_detail->otherexp; ?></td>
                      <!-- <td>From: <?php echo $fetchexp->distance_from; ?></td>
                      <td>To: <?php echo $fetchexp->distance_to; ?></td> -->
                    </table>

                    <table class="table table-bordered table-hover">
                      <tr><b>Fuel</b></tr>
                      <td>From: <?php echo $fetch_detail->geoloc ; ?></td>
                      <td>To: <?php echo $fetch_detail->lstloc ; ?></td>
                      
                      <td>Distance Covered: <?php echo $fetch_detail->discvr." Kms";?></td>
                      <td>Amount: <?php echo "Rs. " .$fetch_detail->fuelexp; ?></td>
                    </table>

                    <table class="table table-bordered table-hover">
                      <tr><b>Labour</b></tr>
                      <td>Amount: <?php echo "Rs. " .$fetch_detail->lbrexp; ?></td>
                    </table>
                    <table class="table table-bordered table-hover">
                      <tr><b>Other Details</b></tr>
                      <td>Details : <?php echo $fetch_detail->otherexpdtls;?></td>
                      <td>Amount: <?php echo "Rs. " .$fetch_detail->otherexp; ?></td>
                      
                    </table>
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

