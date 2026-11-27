<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_GET['id'])) // Delete query
  {
    $id = $_GET['id'];
    $del="UPDATE `mstr_emp` SET `status`='0' WHERE `id`=".$id;
    $delsql = mysqli_query($con , $del);
    if($delsql) { $delmsg="Notification Deleted Successfully."; }
  }
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Manage Notification : Suryam Group</title>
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
      <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
      <![endif]-->

      <link href="../css/custom-menu.css" rel="stylesheet" type="text/css">
      <link href="../css/responcive.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
      <!-- // -->
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <script>
        $(document).ready(function() {
        $('#vw_emp').DataTable({
        pagingType: "full_numbers",
        "pageLength": 50
        //stateSave: true
        });   
        });
      </script>		
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
        $(document).ready(function() { 
        startclock ();
        })
      </script>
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
              <h4 class="page-header">Manage Notification</h4>
            </div>
          <!-- /.col-lg-12 -->
          </div>
        <!-- /.row -->
          <div class="row">
          <!-- Body Starts Here -->    
          <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>		
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading">
                  <span><button onClick='javascript:location.href="add_notification.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD Notification</button>
                  </span>
                </div>
              <!-- /.panel-heading -->
                <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-striped" id="vw_emp">
                      <thead> 
                        <tr> 
                          <th>#</th>
                          <th>Module</th>
                          <th>Page</th>
                          <th>Notification Starts</th>
                          <th>Duration</th> 
                          <th>Operations</th> 
                        </tr> 
                      </thead> 
                      <tbody>
                        <?php	
                          $result = mysqli_query($con,"SELECT * FROM `dl_notification_mstr` where `status`='1' ORDER BY `id` desc"); 
                          $total_results = mysqli_num_rows($result);
                          $i=1;
                          while($fetch=mysqli_fetch_object($result))
                          {
                        ?>
                        <tr> 
                          <td><?php echo $i; ?></td>  
                          <td>
                            <?php
                            $fetchmn = mysqli_query($con,"SELECT `menu_nme` FROM `master_menu` WHERE `id`=".$fetch->module_nm);
                            $row = mysqli_fetch_array($fetchmn);
                            echo $row['menu_nme'];
                            ?>
                          </td> 
                          <td>
                            <?php
                            $fetchsm = mysqli_query($con,"SELECT `menu_nme` FROM `master_menu` WHERE `id`=".$fetch->page_nm);
                            $row = mysqli_fetch_array($fetchsm);
                            echo $row['menu_nme']; ?>
                            </td> 
                          <td><?php echo $fetch->notif_start_frm; ?></td> 
                          <td><?php echo $fetch->notif_duration; ?></td> 
                          <td>
                            <!-- <a href="add_notification.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary 	btn-xs"><b>View</b></a>
                            <a href="add_notification.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                            <a href="mng_notification.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a>
                          </td>
                        </tr> 
                        <?php  $i++; } ?>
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
      <?php require_once('../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <script src="../js/custom-menu.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
    </body>
  </html>
