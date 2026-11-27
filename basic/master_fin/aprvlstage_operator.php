<?php require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Manage Operator Approval Stage : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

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

    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

    <script>
      $(document).ready(function(){
        startclock ();
        $('#splrs').DataTable({
          pagingType: "full_numbers",
          // stateSave: true
        }); 
      });
    </script>
  </head>

  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header">Manage Operator Approval Stage</h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
       
        <!-- /.row -->
        <div class="row">
          <!-- Body Starts Here -->
          <div class="col-lg-12">
            <span>
              <!-- <a href="mngaprvstage.php" class="btn btn-danger" style="font-weight: bolder;">All</a> -->
              <a href="aprvlstage_supplier.php" class="btn btn-danger" style="font-weight: bolder;">Supplier</a>
              <a href="aprvlstage_vendor.php" class="btn btn-danger" style="font-weight: bolder;">Vendor</a>
              <a href="aprvlstage_transporter.php" class="btn btn-danger" style="font-weight: bolder;">Transporter</a>
              <a href="aprvlstage_gst.php" class="btn btn-danger" style="font-weight: bolder;">GST</a>
              <a href="aprvlstage_withdraw.php" class="btn btn-danger" style="font-weight: bolder;">Withdraw</a>
              <a href="aprvlstage_collection.php" class="btn btn-danger" style="font-weight: bolder;">Collection</a>
              <a href="aprvlstage_rent.php" class="btn btn-danger" style="font-weight: bolder;">Rent</a>
              <a href="aprvlstage_others.php" class="btn btn-danger" style="font-weight: bolder;">Others</a>

              <a href="" class="btn btn-default" disabled style="font-weight: bolder;">Operator</a>
            </span>

            <div class="panel panel-default">
              <div class="panel-heading">
                <span>
                  <button onClick='javascript:location.href="addoperators_aprvstg.php"' class="btn btn-success btn-xs" style="font-weight:bold;">ADD OPERATOR APPROVAL STAGE
                  </button>
                </span>
              </div>
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped table-bordered" id="splrs">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Approval Stage Name</th>
                        <th>Created By</th>
                        <th>Created On</th>
                        <th>Operations</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $result = mysqli_query($con,"SELECT x.*, y.fullname FROM `fin_payaprv_stage_operator` x, `mstr_emp` y WHERE x.`created_by`=y.`id` AND x.`status`='1' ORDER BY x.`stagename` ASC");
                      $i= 1;
                      while($fetch = mysqli_fetch_object($result))
                      {?>
                        <tr>
                          <td><?php echo $i; ?></td>
                          <td><?php echo $fetch->stagename; ?></td>
                          <td><?php echo $fetch->fullname; ?></td>
                          <td><?php echo $fetch->created_on; ?></td>
                          <td>
                            <a href="addoperators_aprvstg.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                          </td>
                        </tr>
                      <?php 
                      $i++; 
                      }?>
                    </tbody>
                  </table>

                </div>
                <!-- /.table-responsive -->
              </div>
              <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
          </div>                 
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
