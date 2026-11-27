<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../config.php'); ?>
 <!-- 
::Page Nomenclature::

# Module Name: RESCO Module 
# Page Name: Cleaning_module.php 
# About Page: cleaning report of a module
        
# Creation By: Manaswini Samantaray 
# Creation Date: 2021-11-26

# Modification By: Manaswini Samantaray
# Modification Date: 2021-12-13

# Linked Page(s): 
# Database Tables: resco_cleaning_followup,resco_prj_material

-->



<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Cleaning Module : Suryam Group</title>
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
              stateSave: true,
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
                <h4 class="page-header"> Cleaning Report</h4>
            </div>
            <!-- /.col-lg-12 -->
            </div>
          <!-- /.row -->
          <div class="row">
            <div class="col-lg-12">
              <div class="panel panel-default">
                <!-- /.panel-heading -->
                <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-striped" id="maintain_table">
                      <thead> 
                        <tr> 
                          <th>SLNO.</th>
                          <th>Project</th>
                          <th>Sub-Project</th>
                          <th>Habitat</th>
                          <!-- <th>Unit</th> -->
                          <th>Material</th>
                          <th>Assigned Person</th>
                          <!--  <th>No.Of Clean Done</th> -->
                          <!-- <th>No.Of Periods Comp</th>
                          <th>No.Of Clean Done</th>
                          <th>Next Due</th> -->
                          <th>Operation</th>
                        </tr> 
                      </thead> 
                      <tbody>
                      <?php
                      $emp_id = $_SESSION['ERP_SESS_ID']; 
                      $result = mysqli_query($con,"SELECT x.*, y.* FROM resco_prj_material x,resco_assignment y WHERE x.unique = y.unique_id AND x.module = 'YES' AND y.periodic_cleaning = 'yes' AND x.status = '1' AND y.status = '1' ORDER BY x.id ASC");
                      //echo "SELECT x.*, y.* FROM resco_prj_material x,resco_assignment y WHERE x.unique = y.unique_id AND x.module = 'YES' AND y.cleaning_person_assigned = '$emp_id' AND y.periodic_cleaning = 'yes' AND x.status = '1' AND y.status = '1' ORDER BY x.id ASC";
                                           
                                         
                      $a=1; 
                      while($fetch_prj=mysqli_fetch_object($result))
                      {
                        ?>
                         <tr>
                          <td><?php echo $a;?></td>
                          <td><?php 
                            $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '$fetch_prj->prj_id'");
                            $f_prj_name = mysqli_fetch_object($prj_name);
                            echo $f_prj_name->pname;
                          ?></td>
                          <td>
                            <?php 
                            $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$fetch_prj->subprj_id'");
                            $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                            echo $f_subprj_name->spname;
                            ?>
                          </td>
                          <td><?php echo $fetch_prj->bms; ?></td>
                          <!-- <td><?php //echo "1"; ?></td> -->
                          <td><?php echo $fetch_prj->material;?></td>
                          <td>
                            <?php 
                            $emp_name = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE `id`='$fetch_prj->cleaning_person_assigned'");
                            $fetch_name = mysqli_fetch_object($emp_name);
                            echo $fetch_name->fullname;?>
                          </td>
                          
                            
                          <td> 
                              
                            <a href="modul_materialwise_resprt.php?matril_id=<?php echo $fetch_prj->mat_unique;?>&unique=<?php echo $fetch_prj->unique; ?>&p_id=<?php echo $fetch_prj->prj_id;?>&sub_id=<?php echo $fetch_prj->subprj_id;?>&habitat=<?php echo $fetch_prj->bms; ?>&material=<?php echo $fetch_prj->material;?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>VIEW</b></a>
                            

                          </td>
                            
                       </tr>
                           <?php
                           $a++;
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

