<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View PPR Details: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
    $(document).ready(function() {
      $("#site_name").change(function() { 
        var site_id = $(this).val();
        var p_id = '<?php echo $_GET['id'] ?>';
        if(site_id != "") {
          $.ajax({
            url:"view_material.php",
            data:{s_id:site_id, pid:p_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#vwmat").html(resp);
            }
          });
        } else {
          $("#vwmat").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>

<script>
    $(document).ready(function() {
      $("#site_id").change(function() { 
        var site_ide = $(this).val();
        var pr_id = '<?php echo $_GET['id'] ?>';
        if(site_ide != "") {
          $.ajax({
            url:"view_consumption.php",
            data:{s_id:site_ide, pid:pr_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#consume").html(resp);
            }
          });
        } else {
          $("#consume").html("<option value=''>------- Select --------</option>");
        }
      });
    });
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            

            <div id="page-wrapper">
				        <div class="row">
                    <div class="col-lg-12">
                        <h5 class="page-header" style="color: brown;text-align: center;"><b>PROJECT PLANNING REPORT</b></h5>
                    </div>
            <?php
                $nid = $_GET['id'];
                $slq = mysqli_query($con,"SELECT y.`pname`,z.`spname` FROM `prj_ppr_project` x, `prj_project` y, `prj_subproject` z WHERE x.`id` = $nid AND x.`project_name` = y.`id` AND x.`sub_id` = z.`id` AND x.`status` = '1' ");
                $ftcha = mysqli_fetch_object($slq); 
            ?>

            <div class="col-lg-12" style="margin-bottom: 30px;">
                <div class="col-lg-6">
                    <label for="pn">Project Name:</label>
                    <span><?php echo $ftcha->pname; ?></span>
                </div>
                <div class="col-lg-6">
                    <label for="pn">Sub Project Name:</label>
                    <span><?php echo $ftcha->spname; ?></span>
                </div>
            </div>
                    <span style="float:right;">
                      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button><br>
                    </span>
                    <!-- /.col-lg-12 -->
                </div><br>



        <?php	
        $id=$_GET['id'];
        $sql_fetch = mysqli_query($con,"SELECT x.*,y.* FROM `prj_order` x , `prj_project` y WHERE x.id = $id AND x.project_name = y.id AND x.status='1' ");
        $fetch = mysqli_fetch_object($sql_fetch);
        ?>			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 	 	

        <div class="accordion">
    <fieldset>

        <a data-toggle="collapse" data-parent="#accordion" href="#collapse1" style="color: brown; text-decoration: none;"><h5><b>SUB WORK PLANNING DETAILS</b>  <span><i class="fa fa-arrow-down"></i></span></h5></a>

        <?php
          $id = $_GET['id'];

          $newfetchs = mysqli_query($con,"SELECT `unique_id` FROM `prj_ppr_project` WHERE `id` = $id AND `status` = '1' ");

          $fetchnews = mysqli_fetch_object($newfetchs);
        ?>

        <?php if(isset($fetchnews->unique_id)){ ?>

        <span style="float: right;">
          <a href="project_planning.php?unique=<?php echo $fetchnews->unique_id; ?>" class="btn btn-warning btn-xs">EDIT SUB WORK PLAN</a>
        </span>
    <?php }else{ ?>
        <span style="float: right;">
          <a href="project_planning.php?unique=<?php echo $fetchnews->unique_id; ?>" class="btn btn-warning btn-xs" disabled>EDIT SUB WORK PLAN</a>
        </span>
    <?php } ?>

    </fieldset>

    <div id="collapse1" class="panel-collapse collapse">
        <!-- <div class="col-lg-12"> -->

            <fieldset>
                <legend>
                    <h5><b>Sub Work Planning:</b></h5></legend>

                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Sl. No</th>
                            <th>District</th>
                            <th>Block</th>
                            <th>Grama Panchayat</th>
                            <th>Village</th>
                            <th>Habitat</th>
                            <th>Sub Work</th>
                            <th>Sequence</th>
                            <th>Sub Work</th>
                            <th>Days</th>
                            <th>Quantity</th>
                            <th>Manpower Rate</th>
                            <th>Machine Rate</th>
                            <th>Material Rate</th>
                            <th>More Details</th>
                        </tr>
                    </thead>
                    <?php

                $sit = mysqli_query($con,"SELECT x.*,y.*,z.`sub_bms`,a.`distname`,b.`blockname`,c.`gpname`,d.`villagename`,y.`id` as testid FROM `prj_ppr_project` x, `prj_ppr_subwork` y, `prj_sub_bms` z, `prj_district` a, `prj_block` b, `prj_gpanchayat` c, `prj_village` d WHERE x.`unique_id` = y.`unique_id` AND x.`id` = $id AND x.`project_name` = y.`project_id` AND y.`sub_work` = z.`id` AND y.`dist_id` = a.`id` AND y.`blk_id` = b.`id` AND y.`gp_id` = c.`id` AND y.`vlg_id` = d.`id` AND x.`status` = '1'");

                $i = 1;

                while($fet = mysqli_fetch_object($sit)){
                  $sub = $fet->sub_work;
              ?>

                        <tbody>
                            <tr>
                                <td>
                                    <?php echo $i; ?>
                                </td>
                                <td><?php echo $fet->distname; ?></td>
                                <td><?php echo $fet->blockname; ?></td>
                                <td><?php echo $fet->gpname; ?></td>
                                <td><?php echo $fet->villagename; ?></td>
                                <td><?php echo $fet->hbt; ?></td>
                                <td>
                                    <?php $subw = $fet->sub_bms;  echo $fet->sub_bms;  ?>
                                </td>
                                <td>
                                    <?php if (isset($fet->work_sequence)) { echo $fet->work_sequence; } ?>
                                </td>

                <?php 

                      $new = $fet->sub_work_new;
                      //echo $new;

                      if($new == ''){
                        $tow = "";
                    }else{

                        $newfet = mysqli_query($con, "SELECT `sub_bms` FROM `prj_sub_bms` WHERE id = $new");
                        //echo "SELECT `type_of_work` FROM `prj_manpower_tow` WHERE id = $new";
                    
                        $sels = mysqli_fetch_object($newfet); 
                        $tow = $sels->sub_bms; 
                      }
                ?>

                                    <td>
                                        <?php echo $tow; ?>
                                    </td>
                                    <td>
                                        <?php if (isset($fet->days)) { echo $fet->days." Days"; } ?>
                                    </td>
                                    <td>
                                        <?php if (isset($fet->qty)) { echo $fet->qty." Nos"; } ?>
                                    </td>
                                    
                                    <td>
                                        <?php if (isset($fet->manpower_money)) { echo "Rs. " .$fet->manpower_money; } ?>
                                    </td>
                                    <td>
                                        <?php if (isset($fet->machine_money)) { echo "Rs. " .$fet->machine_money; } ?>
                                    </td>
                                    <td>
                                        <?php if (isset($fet->material_money)) { echo "Rs. " .$fet->material_money; } ?>
                                    </td>
                                    <td>
                                        <div class="accordion">
                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapse2-<?php echo $i;?>" style="text-decoration: none;">Click For More Details</a>
                                        </div>
                                    </td>
                            </tr>
                        </tbody>

                        <tr>
                            <td colspan='15'>
                                <div id="collapse2-<?php echo $i;?>" class="panel-collapse collapse">
                                    <br>

                    <?php

                        $pr_id = $_GET['id'];
                        $colv = "SELECT y.fullname,z.vendor_name,x.* FROM `prj_ppr_project` a, `prj_ppr_subwork` x, `mstr_emp` y, `prj_vendor` z   WHERE a.`id` = $pr_id AND x.`sub_work` = $sub AND a.`unique_id` = x.`unique_id` AND x.`site_engnr` = y.`id` AND x.`vndr_name` = z.`id` AND x.`status` = '1' AND x.id = $fet->testid ";

                        $newcolv = mysqli_query($con,$colv);
                        $fetchst = mysqli_fetch_object($newcolv);
                    ?>
                                    <div class="col-lg-4">
                                        <p>
                                            <b>Site Engineer:</b>
                                            <?php echo $fetchst->fullname;?>
                                        </p>
                                        <p>
                                            <b>Vendor Name:</b>
                                            <?php echo $fetchst->vendor_name;?>
                                        </p>
                                        <p>
                                            <b>Week No:</b>
                                            <?php echo $fetchst->week_no;?>
                                        </p>
                                        <p>
                                            <b>Plan Start Date:</b>
                                            <?php echo $fetchst->plan_stdate;?>
                                        </p>
                                        <p>
                                            <b>Plan End Date:</b>
                                            <?php echo $fetchst->plan_enddate;?>
                                        </p>
                                        <!-- <p>
                                            <b>Work Rate:</b>
                                            <?php //echo "Rs." .$fetchst->work_rate;?>
                                        </p> -->
                                        <p>
                                            <b>Department Bill Value:</b>
                                            <?php echo "Rs." .$fetchst->dpt_bill_value;?>
                                        </p>
                                        <p>
                                            <b>Bill Plan Date:</b>
                                            <?php echo $fetchst->bill_plan_date;?>
                                        </p>
                                    </div>
                                    <div class="col-lg-4">
                    <?php

                        $pid = $_GET['id'];
                        $col = "SELECT x.`qty`,y.`material_name`,y.`id` FROM `prj_ppr_project` a, `prj_material_info` x, `prj_material` y , `prj_order` m, `prj_order_details` b WHERE a.id = $pid AND a.project_name = m.project_name AND a.sub_id = b.sp_name AND m.unique_id = b.unique_id AND  m.id = x.project_id AND x.material_name = y.id AND (x.sub_work = $fet->sub_work OR x.sub_work_new = $fet->sub_work)";

                        $newcol = mysqli_query($con,$col);
                        while($fetchv = mysqli_fetch_object($newcol)){
                    ?>
                                
                        <p><b>Material Name: </b>
                            <?php echo $fetchv->material_name;?>
                        </p>
                        <p><b>Material Quantity: </b>
                            <?php echo $fetchv->qty. " Nos";?>
                        </p>

                    <?php } ?>
                                    </div>

                                    <div class="col-lg-4">
                    <?php

                        $pid = $_GET['id'];
                        $col = "SELECT x.`quantity`, a.* FROM `prj_ppr_project` b, `prj_manpower_work_assign` x, `prj_order` y, `prj_order_details` z, `prj_manpower` a WHERE b.`id` = $pid AND b.`project_name` = y.`project_name` AND b.sub_id = z.sp_name AND y.`unique_id` = z.`unique_id` AND y.`id` = x.`project_id` AND x.`type_of_work` = $fet->sub_work AND x.`list_of_work` = a.`id`";

                        $newcol = mysqli_query($con,$col);
                        while($fetchv = mysqli_fetch_object($newcol)){
                    ?>
                                            <p><b>Manpower Name: </b>
                                                <?php echo $fetchv->mname;?>
                                            </p>
                                            <p><b>Manpower Quantity: </b>
                                                <?php echo $fetchv->quantity. " Nos";?>
                                            </p>

                                            <?php } ?>
                                    </div>

                                    <div class="col-lg-4">
                    <?php

                        $pid = $_GET['id'];
                        $col = "SELECT x.*, z.`toolname` FROM `prj_machinary_tools` x, `prj_ppr_project` y, `prj_tool` z WHERE x.`usedbm`= $sub AND y.`id` = $pid AND x.`toolss` = z.`id` AND y.`status` = '1'";

                        $newcol = mysqli_query($con,$col);
                        while($fetchv = mysqli_fetch_object($newcol)){
                    ?>
                                            <p><b>Tool & Machine Name: </b>
                                                <?php echo $fetchv->toolname;?>
                                            </p>
                                            <p><b>Quantity: </b>
                                                <?php echo $fetchv->qty. " Nos";?>
                                            </p>

                                            <?php } ?>
                                    </div>
                                </div>
                            </td>
                        </tr>

                        <?php $i++; } ?>
                </table>
            </fieldset>
        <!-- </div> -->
    </div>
</div>
<br>





							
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
