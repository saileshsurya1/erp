<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_GET['p_id']))
{   
      $pid = $_GET['p_id'];
     $subid = $_GET['sub_id'];
     $habitat = $_GET['habitat'];
     $updator = $_GET['updator'];
     $mode = $_GET['mode'];
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Maintenance : Suryam Group</title>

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
                        <h4 class="page-header">Back Wash Report</h4>
                    </div>

                    <!-- /.col-lg-12 -->
                </div>
                <div class="row">
                      <div class="col-lg-4">
                        <label for='Operator'>Operator:</label>
                         <?php if(isset($_GET['updator'])){
                                    $id = $_GET['updator'];
                                    $prj_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id = '$id' AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->fullname;
                                } ?> 

                      </div>
                      <?php
                      if(isset($_GET['mode']))

                      {
                        $mode = $_GET['mode'];
                        if($mode=='Daily'){
                          ?>
                       <span><button onClick='javascript:location.href="backwash_report_daily.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                       <?php
                     }   

                       else if($mode == 'Weekly')
                        {
                      ?>
                       <span><button onClick='javascript:location.href="backwash_operator_report.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                       <?php
                     }
                          else if($mode == 'Monthly')
                        {
                      ?>
                       <span><button onClick='javascript:location.href="backwash_report_monthly.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                       <?php
                     }
                      else if($mode == 'Quaterly')
                        {
                      ?>
                       <span><button onClick='javascript:location.href="backwash_report_quaterly.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                       <?php
                     }
                      else if($mode == 'Half Yearly')
                        {
                      ?>
                       <span><button onClick='javascript:location.href="backwash_report_halfyearly.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                       <?php
                     }
                      else if($mode == 'Yearly')
                        {
                      ?>
                       <span><button onClick='javascript:location.href="backwash_report_yearly.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                       <?php
                     }
                     ?>
                    
                     <?php
                   }
                       ?>
                  </div>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                             <div class="panel-heading" style="height: 40px;">
                                
                                    
                                      
                                   
                            </div> 

                            
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table">
                                        <thead> 
                                            <tr> 
                                                <th>SlNO</th>
                                                <th>Project</th>
                                                <th>Sub-Project</th>
                                                
                                                <th>Distict</th>
                                                <th>Block</th>
                                                <th>Gram Panchayat</th>
                                                <th>Village</th>
                                                <th>Habitat</th>
                                                <th>Unit</th>
                                                <th>Unit Complete</th>
                                                <th>Unit Pending</th>
                                                <th>Status</th>
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php              
                 
                $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,z.id as zid,z.qty as zqty,w.*,v.*,v.project_id as pid,v.subp_id as sid,v.unique_id as vunique FROM prj_order x,prj_order_details y,prj_order_add z,main_backwash_update w,main_backwash v WHERE x.unique_id = y.unique_id AND x.unique_id = z.unique_id  AND x.project_name = v.project_id AND y.sp_name = v.subp_id AND z.habitatname = v.habitat AND w.unique_id = v.unique_id AND w.updated_by = '$updator' AND v.mode='$mode' GROUP BY v.habitat");

               
              
       
     
$i=1; 

    while($fetch=mysqli_fetch_object($result))
        {

?>
                                   
                                                <tr>  
                        <td><?php echo $i; ?></td> 
                        <td>
                            <?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->pid."' ");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
                                
                            </td>
                       <td>
                            <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->sid."' AND status='1'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
                                
                            </td>
                            <td>   <?php
                    $id = $fetch->did;
                    $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '$id' AND status='1'");
                    $f_dist_name = mysqli_fetch_object($dist_name);
                    echo $f_dist_name->distname;

                    ?></td>
                           <td><?php 
  $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->bid."' AND status='1'");
  $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;
   ?></td>
                           <td><?php
 
  $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gid."'AND status='1'");
  $f_gp_name = mysqli_fetch_object($gname);
  echo $f_gp_name->gpname;
  ?>
  </td>
                           <td><?php
 
  $vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch->vid."'AND status='1'");

  $f_v_name = mysqli_fetch_object($vname);
  echo $f_v_name->villagename;
  ?></td>
                           <td><?php echo $fetch->habitatname; ?></td>
                          <td><?php echo $unit_total = $fetch->zqty; ?></td>
                          <td>
                              <?php
                              if(isset($_GET['start_date']) && isset($_GET['enddate']))
                              {
                                $stat_date=$_GET['start_date'];
                                $end_date=$_GET['enddate'];
                                $comp_unit = mysqli_query($con,"SELECT sum(`comp_unit`) as complete_unit FROM `main_backwash_update` WHERE `unique_id`='$fetch->vunique' AND `updated_by`='$updator' AND `date`BETWEEN'$stat_date'AND'$end_date'");
                                 if(mysqli_num_rows($comp_unit)>0)
                              {
                                $comp = mysqli_fetch_object($comp_unit);
                               echo $unit_comp = $comp->complete_unit;
                              }
                              else{
                                echo $unit_comp = 0;

                              }
                              }
                              else{
                                $comp_unit = mysqli_query($con,"SELECT sum(`comp_unit`) as complete_unit FROM `main_backwash_update` WHERE `unique_id`='$fetch->vunique' AND `updated_by`='$updator' GROUP BY `scedule_date`");
                              if(mysqli_num_rows($comp_unit)>0)
                              {
                                $comp = mysqli_fetch_object($comp_unit);
                               echo $unit_comp = $comp->complete_unit;
                              }
                              else{
                                echo $unit_comp = 0;
                              }
                            }
                             
                              ?>
                          </td>
                          <td><?php
                          echo $unit_pend = $unit_total-$unit_comp;
                          ?></td>
                          <td>
                              <?php
                              if($unit_pend == '0')
                              {
                                echo "YES";
                              }
                              else{
                                echo "<p style='color:red;'>NO</p>";
                              }
                              ?>
                          </td>

                    </tr>
                    <?php $i++; } 




 $result1 = mysqli_query($con,"SELECT x.*,x.qty as zqty,v.*,v.project_id as pid,v.subp_id as sid,v.unique_id as vunique FROM main_prj_add x,main_backwash v WHERE x.project_id = v.project_id AND x.subprj_id = v.subp_id AND x.habitatname = v.habitat  AND v.assign_person='$updator' AND v.mode='$mode'");
 
  while($fetch=mysqli_fetch_object($result1))
        {

?>
                      <tr>  
                        <td><?php echo $i; ?></td> 
                        <td>
                            <?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->pid."' ");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                             ?>
                                
                            </td>
                       <td>
                            <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->sid."' AND status='1'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                             ?>
                                
                            </td>
                            <td>   <?php
                    $id = $fetch->did;
                    $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '$id' AND status='1'");
                    $f_dist_name = mysqli_fetch_object($dist_name);
                    echo $f_dist_name->distname;

                    ?></td>
                           <td><?php 
  $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->bid."' AND status='1'");
  $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;
   ?></td>
                           <td><?php
 
  $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gid."'AND status='1'");
  $f_gp_name = mysqli_fetch_object($gname);
  echo $f_gp_name->gpname;
  ?>
  </td>
                           <td><?php
 
  $vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch->vid."'AND status='1'");

  $f_v_name = mysqli_fetch_object($vname);
  echo $f_v_name->villagename;
  ?></td>
                           <td><?php echo $fetch->habitatname; ?></td>
                          <td><?php echo $unit_total = $fetch->zqty; ?></td>
                          <td>
                              <?php
                              if(isset($_GET['start_date']) && isset($_GET['enddate']))
                              {
                                $stat_date=$_GET['start_date'];
                                $end_date=$_GET['enddate'];
                                $comp_unit = mysqli_query($con,"SELECT sum(`comp_unit`) as complete_unit FROM `main_backwash_update` WHERE `unique_id`='$fetch->vunique' AND `updated_by`='$updator' AND `date`BETWEEN'$stat_date'AND'$end_date'");
                                 if(mysqli_num_rows($comp_unit)>0)
                              {
                                $comp = mysqli_fetch_object($comp_unit);
                               echo $unit_comp = $comp->complete_unit;
                              }
                              else{
                                echo $unit_comp = '0';

                              }
                              }
                              else{
                                $comp_unit = mysqli_query($con,"SELECT sum(`comp_unit`) as complete_unit FROM `main_backwash_update` WHERE `unique_id`='$fetch->vunique' AND `updated_by`='$updator' GROUP BY `scedule_date`");
                              if(mysqli_num_rows($comp_unit)>0)
                              {
                                $comp = mysqli_fetch_object($comp_unit);
                               echo $unit_comp = $comp->complete_unit;
                              }
                              else{
                                echo $unit_comp = 0;

                              }
                            }
                             
                              ?>
                          </td>
                          <td><?php
                          echo $unit_pend = $unit_total-$unit_comp;
                          ?></td>
                          <td>
                              <?php
                              if($unit_pend == '0')
                              {
                                echo "YES";
                              }
                              else{
                                echo "<p style='color:red;'>NO</p>";
                              }
                              ?>
                          </td>

                    </tr>
                    <?php $i++; } 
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