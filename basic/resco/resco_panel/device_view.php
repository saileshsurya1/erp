<?php
  require_once('../../auth.php');
  require_once('../../config.php'); 
?>
<?php
if(isset($_GET['p_id']))
{
  $p_id = $_GET['p_id'];
  $sub_id = $_GET['sub_id'];
  $unit = $_GET['unit'];
  ?>


<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Device View : Suryam Group</title>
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
              <h4 class="page-header">Device Details</h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
            <span>
              <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
            </span>
            <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
            <div class="col-lg-12" style="margin-bottom: 20px;">
              <div class="col-lg-4">
                <label for="project">Project:</label> 
                <?php 
                $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'");
                $f_prj_name = mysqli_fetch_object($prj_name);
                echo $f_prj_name->pname;
                ?>
              </div>
              <div class="col-lg-4">
                <label for="sub_project">Sub Project:</label> 
                <?php 
                $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'");
                $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                echo $f_subprj_name->spname;
                 ?>
              </div>
              <div class="col-lg-4">
                <label for="sub_project">Billing Milestone:</label> 
                <?php echo $unit; ?>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="panel panel-default">
                <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped" id="maintain_table">
                    <thead> 
                      <tr> 
                        <th>SlNO</th>
                        <th>Device Name</th>
                        <th>Device Key</th>
                        <th>Category</th>
                      </tr> 
                    </thead> 
                    <tbody>
                      <?php
                      $result = mysqli_query($con, "SELECT *, TRIM(`device_key`) FROM `resco_device_details` WHERE `project`='$p_id' AND `sub_project` = '$sub_id' AND `unit` = '$unit' AND `status` = '1' AND apval_status='2' ORDER BY id DESC");
                      $i=1; 
                      if(mysqli_num_rows($result)>0)
                      {
                        while($fetch=mysqli_fetch_object($result))
                        {
                          // echo "<pre>";
                          // print_r($fetch);
                          ?>
                          <tr>
                            <td><?php echo $i;?></td>
                            <td><?php echo $fetch->device_name; ?></td>
                            <td><?php echo $fetch->device_key; ?></td>
                            <td>

                              <?php
                              if ($fetch->category == 'Inverter') 
                              {
                                $category="Inverter";
                                $class='label label-warning';
                              }
                              if ($fetch->category == 'WMS') 
                              {
                                $category="WMS";
                                $class='label label-primary';
                              }
                              if ($fetch->category == 'Meter') 
                              {
                                $category="Meter";
                                $class='label label-info';
                              }
                              ?>

                              <a href="device_view_detail.php?category=<?=$category?>&dev_det_id=<?=$fetch->id?>"><h4><span class="<?=$class?>" ><?=$category?></span></h4></a>
                            </td>
                          </tr>
                        <?php 
                          $i++; 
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
<?php
}
?>
<script type="text/javascript">
  function showCategoryDetail()
  {
    alert();
  }
</script>
