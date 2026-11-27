<?php require_once('../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Daily Report Planning: Suryam Group</title>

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
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<link href="../css/lightbox.css" rel="stylesheet">
		<script src="../js/lightbox.js"></script>
		<script>
		    lightbox.option({
		      'resizeDuration': 200,
		      'wrapAround': true
		    })
		</script>
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<style>
	body{
		background-color: white !important;
	}
</style>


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
                        <h5 class="page-header" style="color: brown;">DAILY REPORT PLANNING DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php	
        $id=$_GET['id'];
        $sql_fetch = mysqli_query($con,"SELECT x.*,y.pname,z.distname,a.blockname,b.gpname,c.villagename,g.site_name, m.`fullname` FROM `prj_dpr_plan` x , `prj_project` y, `prj_district` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c, `prj_order` f, `prj_site_assign` g, `mstr_emp` m WHERE x.id = $id AND x.project_name = f.project_name AND f.project_name = y.id AND x.district = z.id AND x.bid = a.id AND x.gid=b.id AND x.vid=c.id AND x.site_name = g.id AND x.`report_submit_by` = m.`id` AND x.status='1'");
        $fetch = mysqli_fetch_object($sql_fetch);
        ?>			   
                <!-- /.row -->

       <!--  VIEW ALL DETAILS STARTS FROM HERE... -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
		</span>	 	
				<fieldset>
                    <legend>
                      <h5>
                        <b>Work Details:-</b>
                      </h5>
                      
                    </legend>	
				        <div class="container">
                            <div class="col-lg-12">
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="project_name">Cost Center: </label>
                                           <?php if(isset($fetch->pname)) {echo $fetch->pname;} ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="project_name">Planning Date: </label>
                                           <?php if(isset($fetch->plng_date)) {echo $fetch->plng_date;} ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">  
                                    <div class="form-group">
                                        <label for="district">District: </label>
                                        <?php 
                                          if(isset($fetch->distname)){echo $fetch->distname;}
                                        ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">  
                                    <div class="form-group">
                                        <label for="block">Block: </label>
                                        <?php if(isset($fetch->blockname)) {echo $fetch->blockname;} ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="col-lg-3">
                                  <div class="form-group">
                                    <label for="grampanchayat">Gram Panchayat: </label>
                                    <?php
                                      if(isset($fetch->gpname)) {echo $fetch->gpname ;}  
                                    ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                    <label for="village">Village: </label>
                                    <?php
                                     if(isset($fetch->villagename)) {echo $fetch->villagename ;} 
                                    ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                    <label for="habitat">Habitat: </label>
                                    <?php
                                     if(isset($fetch->habitat)) {echo $fetch->habitat ;} 
                                    ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                    <label for="site_name">Site Name: </label>
                                    <?php if(isset($fetch->site_name)) {echo $fetch->site_name;} ?>
                                  </div>
                                </div>
                            </div>

                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                  <div class="form-group">
                                    <label for="pln_by" style="font-size: 14px;">Report Planned By: </label>
                                    <?php
                                      if(isset($fetch->fullname)) {echo $fetch->fullname ;}  
                                    ?>
                                  </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                    <label for="assign_to" style="font-size: 14px;">Assigned To: </label>
                                    <?php
                                      $nid = $_GET['id'];
                                      $nm = mysqli_query($con, "SELECT y.`fullname` FROM `prj_dpr_plan` x, `mstr_emp` y WHERE x.`assign_to` = y.`id` AND x.`id` = $nid AND x.`status` = '1' ");
                                      $fetnm = mysqli_fetch_object($nm);
                                      if(isset($fetnm->fullname)) {echo $fetnm->fullname ;}  
                                    ?>
                                  </div>
                                </div>
                            </div>           
                        
				</fieldset>

        <fieldset>
                      <legend><h5><b>Planning DPR Details:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>Sub Work</th>
                            <th>Vendor Name</th>
                            <th>Work Percent</th>
                            <th>Work Value</th>
                          </tr>
                        </thead>

                        <?php   
                          $ide = $_GET['id'];
                          $sql_fetchm = mysqli_query($con,"SELECT x.*, y.`type_of_work`,z.`vendor_name` FROM `prj_dpr_plan_add` x, `prj_manpower_tow` y, `prj_vendor` z, `prj_dpr_plan` a WHERE x.`sub_work` = y.`id` AND a.`id` = $ide AND x.`vendor_name` = z.`id` AND x.`unique_id` = a.`unique_id` AND x.status='1'");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { ?>
                              
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->type_of_work)){ 
                                        echo $fetchm->type_of_work; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->vendor_name)){ 
                                        echo $fetchm->vendor_name; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->work_percent)) { 
                                      echo $fetchm->work_percent; } 
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->work_value)) { 
                                      echo $fetchm->work_value; } 
                                    ?>
                                  </td>
                                </tr>
                              </tbody>
                          <?php
                            $i++; 
                            } ?>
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
