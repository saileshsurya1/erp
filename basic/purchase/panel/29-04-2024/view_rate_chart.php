<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_GET['id'])){

$mtrl_id = $_GET['id'];
$yr = $_GET['yr'];

$ftqry = "SELECT a.`matid`,a.`rate`,z.`created_on`,z.`supl_name`,z.`prj_id` FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.`rfq_no`=y.`rfq_no` and y.`cs_status`='4' and z.`quote_no`=y.`quote_no` and z.`unique_id`=a.`unique_id` AND a.`matid`='$mtrl_id' and YEAR(z.`created_on`)='$yr' UNION ALL SELECT t.`material_id`,t.`rate`,s.`created_on`,s.`supplier`,s.`prj_id` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` AND t.`material_id`='$mtrl_id' and YEAR(s.`created_on`)='$yr' and s.`status`='1' ";



$result = mysqli_query($con,$ftqry);

$mtrl = mysqli_fetch_object($result);


}


 ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Rate Chart: Suryam Group</title>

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

<style>
  #disp th{
    text-align: center;
  }
</style>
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
                        <h5 class="page-header" style="color: brown;">View Rate Chart</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
       
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
    
    <a href="mng_rate_chart.php?yearpicker=<?php echo date("Y"); ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</a>
    </span>   
        <fieldset>
<div class="col-lg-12">
               <div class="col-lg-6">              
                                  <div class="form-group">
                                    <label for="trnsprt">Material Name : </label>
                                      <?php $mtr = mysqli_query($con,"SELECT DISTINCT `material_name` FROM `prj_material` WHERE `id`=".$mtrl->matid);
                                      $mtr_ft = mysqli_fetch_object($mtr);

                                      echo $mtr_ft->material_name; ?>
                                  </div>
                                </div>
                                     <div class="col-lg-6">              
                                  <div class="form-group">
                                    <label for="trnsprt">Year : </label>
                                      <?php 

                                      echo $yr; ?>
                                  </div>
                                </div>
                 
</div>
        </fieldset><br>
        
        <fieldset>
                    <legend><h5><b>Material Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                          <th>Sl. No</th>
                          <th>Date</th>
                          <th>Price</th>
                          <th>Supplier Name</th>
                           <th>Project</th>
                        

                        </tr>
                      </thead>

    
                            
                            <tbody>
                                                <?php 
                        
              $i = 1;
$result = mysqli_query($con,$ftqry);
                        while ($fetchs = mysqli_fetch_object($result)) { ?>
                              <tr>
                                <td><?php echo $i; ?></td>
                              
                                <td><?php echo $fetchs->created_on; ?></td>
                                <td><b>RS. : </b><?php echo $fetchs->rate; ?></td>
                                <td><?php echo $fetchs->supl_name; ?></td>
                                <td><?php $prjj = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`=".$fetchs->prj_id);
                                      $prj_ft = mysqli_fetch_object($prjj);

                                      echo $prj_ft->pname;?></td>
                              </tr>

                        <?php
                          $i++; 
                          } ?>
                    
                            </tbody>



                    </table>
                  </fieldset>
              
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
