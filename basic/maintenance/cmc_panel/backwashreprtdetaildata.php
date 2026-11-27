<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_GET['project']))
{
$p_id = $_GET['project'];
$s_id = $_GET['subproject'];
$block = $_GET['block'];
$dist = $_GET['dist'];
$unique = $_GET['unique'];
$village = $_GET['village'];
$habitat = $_GET['habitat'];
$gp = $_GET['gp'];
$unit = $_GET['unit'];
$passed_array = unserialize($_GET['time_comp']);


?>
    
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>CMC Backwash  : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        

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
    
    <link rel="shortcut icon" href="../../images/favicon.png" />
    
<!-- Calendar -->
<!-- <script type="text/javascript" src="../../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/> -->
<!-- //Calendar -->

<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->    
    
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
          <link href="../../css/startmin.css" rel="stylesheet">
        <!-- // -->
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
              <h4 class="page-header"> Backwash Detailed Data</h4>
                <span><button onClick='javascript:location.href="backwashreportdata.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $s_id;?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                  </span>
                  <?php if(isset($_GET['msg'])) { 
                   $msg = $_GET['msg'];
                  echo "<i style=color:#33D15B;>".$msg."</i>";
                   } ?>
                   <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
                         
              </div>
                    <!-- /.col-lg-12 -->
          </div>
         
         
          <div class="row">
           
         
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
           
           
         <div class="table-responsive">
          <table class="table table-striped" id="maintain_table">
              <thead> 
                  <tr> 
                      <th>Period No.</th>
                      <th>Scedule Date</th>
                      <th>Total Unit</th>
                      <th>Unit Completed</th>
                      <th>Unit Pending</th>
                      <th>Detailed View</th>
                      
                     
                      
                  </tr> 
              </thead> 
              <tbody>
                <?php
                $i=1;
                foreach($passed_array as $value) {
                
           
          $present_update = mysqli_query($con,"SELECT * FROM `main_backwash_update` WHERE `unique_id`='$unique'AND`status` ='1' GROUP BY unique_id ");
        
           
           
            ?>
            <tr>
            <td><?php echo $i;?></td>
            <td><?php echo $value;?></td>
            <td><?php
            echo $unit;
             ?></td>
            <td><?php

            $unit_complete = mysqli_query($con,"SELECT SUM(comp_unit) as comp_unit FROM main_backwash_update WHERE `scedule_date` = '$value' AND `unique_id`='$unique'");
           
      $total_comp =mysqli_fetch_object($unit_complete);
            if($total_comp->comp_unit != '')
            {
             
              echo $unit_comp = $total_comp->comp_unit;
            }
            else{
              echo $unit_comp=0;

            }
            
            ?></td>
            <td><?php echo $unit-$unit_comp;?></td>
            <td><a href="backwashupdationview.php?unique_id=<?php echo $unique; ?>&scedule_date=<?php echo $value;?>&project=<?php echo $p_id;?>&subproject=<?php echo $s_id;?>&dist=<?php echo $dist; ?>&block=<?php echo $block;?>&gp=<?php echo $gp; ?>&village=<?php echo $village;?>&habitat=<?php echo $habitat;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td>
          </tr>

             <?php
        
       $i++;
     }
         
         ?> 
        
          </table>
          </div>
        
        

      
    </div>
  </div>

      
  
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
      
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>
        <script src="../../js/startmin.js"></script>
    </body>
      
        </html>

        <?php
      }
      ?>
