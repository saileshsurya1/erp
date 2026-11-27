<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Unit Wise Parameter View : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../../../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../../../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- jQuery -->
      <script src="../../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../../js/bootstrap.min.js"></script>

      <link rel="shortcut icon" href="../../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- // -->
      <!-- Custom CSS -->
      <link href="../../../css/startmin.css" rel="stylesheet">
      <!--Clock-->
      <script src="../../../js/clock.js" type="text/javascript"></script>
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
          <?php require_once('../../../header.php'); // include Header Portion ?>
          <?php require_once('../../../menu.php'); // include Menu Portion ?>
        </nav>
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header">Parameters Details</h4>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading" style="height: 40px;">
                  <button onClick='javascript:location.href="addunit_parm.php"' class="btn btn-success" style="font-weight: bold;">ADD</button>
                </div>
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
                        <th>Unit</th>
                        <th>Parameter</th>
                        <th>Abbreviation</th>
                        <th>Data Type</th>
                        <th>Unit of Measure</th>
                        <th>Description</th>
                        <th>Derived Expression</th>
                      </tr> 
                    </thead> 
                    <tbody>
                      <?php
                      $i =0;
                      $get_parm = mysqli_query($con, "SELECT x.*,y.unit_nm,z.name FROM `resco_parameters` x
                      LEFT JOIN resco_tracso_unit y ON y.unit_key=x.unitkey_id
                      LEFT JOIN resco_trckso_parm1 z ON z.id=x.parm_id WHERE x.status='1' ORDER BY x.id DESC");
                      while($fetch = mysqli_fetch_object($get_parm))
                      { 
                        $i++;
                        ?>
                        <tr>
                          <td><?php echo $i; ?></td>
                          <td><?php echo $fetch->unit_nm; ?></td>
                          <td><?php echo $fetch->name; ?></td>
                          <td></td>
                          <td><?php echo $fetch->data_type; ?></td>
                          <td><?php echo $fetch->unit_of_measure; ?></td>
                          <td><?php echo $fetch->description; ?></td>
                          <td>
                            <!-- <a href="addparameter.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                            <a href="parameter_dtls.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onclick="return confirm('Are You Sure To Delete?');"><b>Delete</b></a> -->
                          </td>
                        </tr>
                        <?php 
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
      <?php require_once('../../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../../js/startmin.js"></script>
    </body>
  </html>

