<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_GET['unique_id']))
{
    $unique = $_GET['unique_id'];
    $scedule_date = $_GET['scedule_date'];
    $p_id = $_GET['project'];
$s_id = $_GET['subproject'];
$block = $_GET['block'];
$dist = $_GET['dist'];
//$unique = $_GET['unique'];
$village = $_GET['village'];
$habitat = $_GET['habitat'];
$gp = $_GET['gp'];
    ?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Backwash : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
        <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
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
    $('#maintain_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        
        "bDestroy": true
    });
  });
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
               <?php require_once('../../header.php'); // include Header Portion ?>
               
               <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">CMC Backwash Update Details</h4>
                          <span><button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;">Back to List</button>
                  </span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                  <div class="col-lg-12">
                       <fieldset>
                    <legend>Information:</legend>
                    
                    
                   <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">Project:</label>
                         <?php 
                           $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$p_id'AND status='1'");
                         $fetch_prj = mysqli_fetch_object($project);
                         echo $fetch_prj->pname;
                          ?>
                      </div>
                  </div>
                   <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">Sub Project:</label>
                         <?php
                          $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$s_id'AND status='1'");
                           $fetch_subprj = mysqli_fetch_object($sub_project);
                           echo $fetch_subprj->spname;
                         ?>
                      </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">Gram Panchachayat:</label>
                         <?php  
  $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '$gp'AND status='1'");
  $f_gp_name = mysqli_fetch_object($gname);
  echo $f_gp_name->gpname;?>
                      </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">Dist:</label>
                         <?php  
  $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '$dist' AND status='1'");
    $f_dist_name = mysqli_fetch_object($dist_name);
    echo $f_dist_name->distname;?>
                      </div>
                  </div>
                 <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">Village:</label>
                         <?php  
   $vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '$village'AND status='1'");
  $f_v_name = mysqli_fetch_object($vname);
  echo $f_v_name->villagename;?>
                      </div>
                  </div>
                 <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serial">Block:</label>
                         <?php  
   $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '$block' AND status='1'");
  $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;?>
                      </div>
                  </div>
                  
                </fieldset>
                  </div>
                    <div class="col-lg-12">
                        
                            
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table">
              <thead> 
                  <tr> 
                      <th>SlNO</th>
                      <th>Date</th>
                      <th>Remarks</th>
                      <th>Photo</th>
                      <th>Unit Completed</th>
                      <th>Unit pending</th>
                     
                      
                  </tr> 
              </thead> 
              <tbody>
                <?php
                $present_update = mysqli_query($con,"SELECT * FROM `main_backwash_update` WHERE `unique_id`='$unique'AND`status` ='1' AND `scedule_date` = '$scedule_date'");
                $i=1;
                 while($fetch_data = mysqli_fetch_object($present_update))
            {
              ?>
                <tr>
                  <td><?php echo $i;?></td>
                  <td><?php echo $fetch_data->date; ?></td>
                  
                  <td><?php echo $fetch_data->remark; ?></td>
                  <td><?php $file_array = $fetch_data->photo;
    $array = explode(",",$file_array);
// print_r ($array);

 ?>
    <ul> 
    <?php
    foreach ($array as $value)
    {
    ?>
    <li><a href="backwash_update/<?php echo $value; ?>" target="_blank"><?php echo $value; ?></a></li> 
        <?php
    }
    ?>
    </ul> </td>
                  <td><?php echo $fetch_data->comp_unit; ?></td>
                  <td><?php echo $fetch_data->pend_unit; ?></td>
                </tr>
                <?php
                $i++;
              }

              ?>
           </tbody>
          </table>

                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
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
<?php
}
?>
