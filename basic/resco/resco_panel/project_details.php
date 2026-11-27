<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>



<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
     

      <title>RESCO Maintenance : Suryam Group</title>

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
                <h4 class="page-header">Project Details</h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
            <div class="col-lg-12">
              <div class="panel panel-default">
                <!-- /.panel-heading -->
                <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-striped" id="maintain_table">
                      <thead> 
                        <tr> 
                          <th>SlNO</th>
                          <th>Project</th>
                          <th>Sub-Project</th>
                          <th>Unit Total</th>
                          <th>Handover</th>
                          <th>Pending</th>
                          <th>Accept Pending</th>
                          <th style="display:none;">ST Date</th>
                          <th style="display:none;">Comp Date</th>
                          <th>View</th>
                        </tr> 
                      </thead> 
                      <tbody>
                        <?php
                        $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='RESCO' AND x.status = '1' AND y.status = '1'");
                        //echo "SELECT x.*,x.id as xid,y.*,y.id as yid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='RESCO' AND x.status = '1' AND y.status = '1'";
                        $i=1; 
                        if(mysqli_num_rows($result)>0)
                        {
                          while($fetch=mysqli_fetch_object($result))
                          { ?>
                            <tr>  
                              <td><?php echo $i; ?></td> 
                              <td>
                                <?php 
                                $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$fetch->xid."'");
                                $f_prj_name = mysqli_fetch_object($prj_name);
                                echo $f_prj_name->pname;
                                ?>
                              </td>
                              <td>
                                <?php 
                                $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$fetch->yid."'");
                                 $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                                 echo $f_subprj_name->spname;
                                 ?>
                              </td>
                              <td>
                                <?php
                                $unit_total = mysqli_query($con,"SELECT COUNT(*) as `num`FROM`resco_prjdetails` WHERE `prj_id` = '$fetch->xid' AND `subprj_id` = '$fetch->yid' AND `status` ='1'");
                           
  						                  //echo "SELECT COUNT(*) as `num`FROM`resco_prjdetails` WHERE `prj_id` = '$fetch->xid' AND `subprj_id` = '$fetch->yid' AND `status` ='1'";
  						 
                                $total_unit = mysqli_fetch_object($unit_total);
                                echo $unit = $total_unit->num; ?>
                              </td>
                              <td>
                                <?php
                                $hand_total = mysqli_query($con,"SELECT COUNT(*) as num_t FROM resco_prjdetails a,resco_accept b WHERE  a.unique = b.unique_id AND a.prj_id = '$fetch->xid' AND a.subprj_id = '$fetch->yid' AND b.accept_status='1' ");
                            
                                $total_handover = mysqli_fetch_object($hand_total);
                                if($total_handover->num_t != '')
                                {
                                  echo $handover = $total_handover->num_t;
                                }
                                else{
                                  echo $hanover = 0;
                                }
                               ?>
                              </td>
                              <td><?php echo $unit-($handover+($unit-$handover)) ?></td>
                              <td><?php  echo $unit-$handover;?></td>
                              <td style="display:none;"></td>
                              <td style="display:none;"></td>
                              <td>
                                <a href="deetail_listing.php?p_id=<?php echo $fetch->xid; ?>&sub_id=<?php echo $fetch->yid;?>" style="text-decoration:none;" class="btn btn-success btn-xs" >VIEW</a>
                              </td>
                            </tr>
                          <?php $i++; 
                          }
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
