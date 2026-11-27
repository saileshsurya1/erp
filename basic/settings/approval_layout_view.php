<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('../workflownotif.php'); ?>

<?php
error_reporting(0);
$sesuserid = $_SESSION['ERP_SESS_ID'];

include "siteSettingFun.php";
$objSiteSetting = new Settingfun($con);

if(isset($_GET['id']) && $_GET['id']!="")
{
  $row_id = $_GET['id'];
  $delrecord = mysqli_query($con, "DELETE FROM `approval_layout` WHERE id='$row_id'");
  $numrows = mysqli_affected_rows($delrecord);
  if($numrows > 1){
    $succmsg = "Record deleted successfully";
    echo "<script> window.location.href='approval_layout_view.php' </script>";
  }
  else{
    echo "<script> window.location.href='approval_layout_view.php' </script>";
  }
}?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>: : Suryam Group : :</title>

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
    <link href="../css/custom-menu.css" rel="stylesheet">
    <link href="../css/responsive.css" rel="stylesheet">

    <style type="text/css">
      .form-control {border-radius: 0px;}
      label{font-weight:100} 
      .bg-heading{
        background:#31708f; 
        color:#fff;
        padding:5px;
      }
    </style>
  </head>

  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <section class="top-sec">
          <div class="row">
            <div class="col-lg-11"><h4 class="page-header text-primary"> APPROVAL LAYOUT DETAILS </h4></div>
            <div class="col-lg-1"><h4 class="page-header"> <a href="approval_layout.php" class="btn btn-xs btn-info"> Add Types</a></h4></div>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <h6 class="bg-heading">All Approval Information</h6>
            </div>
          </div>

          <section class="well well-sm">
            <div class="table-responsive">
              <table class="table table-condensed table-striped ">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Colour</th>
                    <th>Approval Type</th>
                    <th>Created / Modified By</th>
                    <th>Created Date</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $fetchqry = mysqli_query($con, "SELECT * FROM `approval_layout` ORDER BY `sts_button`");
                  $numrows = mysqli_num_rows($fetchqry); 
                  if($numrows > 0){
                    $i = 1;
                    while($getData = mysqli_fetch_object($fetchqry))
                    {
                      $rowid = $getData->id;
                      $status = $getData->status;
                    ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $getData->name; ?></td>
                        <!-- <td><?php //echo $getData->color; ?></td> -->
                        <td> <button class="btn btn lg" style="background-color: <?php echo $getData->color; ?>"></button> </td>
                        <td><?php echo $getData->apprv_type; ?></td>
                        <td>
                          <?php 
                          $empid = $getData->created_by;
                          $getqry = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`=$empid");
                          $fetchData = mysqli_fetch_object($getqry);
                          echo $fetchData->fullname;
                          ?>
                        </td>
                        <td><?php echo $getData->created_date; ?></td>
                        <td>
                          <?php 
                          if($getData->status ==1){
                            echo "<span class='text-success'> <b>Active</b> </span>"; 
                          }
                          else{
                            echo "<span class='text-danger'> <b>Inactive</b> </span>";
                          }?> 
                        </td>
                        <td>
                          <a class="btn btn-xs btn-warning" href="approval_layout.php?id=<?=$rowid;?>"> <i class="fa fa-edit"></i> Update </a>
                          <!-- <a class="btn btn-xs btn-danger" href="approval_layout_view.php?id=<?=$rowid;?>" onclick="return confirm('Confirm to Delete?')"> <i class="fa fa-trash" aria-hidden="true"></i> Delete </a> -->
                        </td>
                      </tr>
                    <php>
                    <?php
                    $i++;
                    }
                  }?>
                </tbody>
              </table>
            </div>
          </section>

        </section>
      </div>
    </div>

    <!-- /#page-wrapper -->
    <?php require_once('../footer.php'); ?>
    <!-- /#wrapper -->
 
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

  </body>

  <script language="javascript">
    $(document).ready(function(){
      startclock();
      //$('.succmsg').delay(2500).fadeOut();
    });
  </script>
</html>