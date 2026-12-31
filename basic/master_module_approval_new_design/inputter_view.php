<?php require_once('../auth.php');
require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../config.php');
?>

<?php
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $get_data = mysqli_query($con, "SELECT * FROM module_inputter_matrix  WHERE id = '$id'");
  $fetch = mysqli_fetch_object($get_data);
} else {
  echo "No data found";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>View Position : Suryam Group</title>
  <!-- Bootstrap Core CSS -->
  <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
  <!-- MetisMenu CSS -->
  <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
  <!-- Timeline CSS -->
  <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
  <!-- Morris Charts CSS -->
  <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
  <!-- Custom menu responcive -->
  <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
  <!-- Custom menu toggle -->
  <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css?v=<?php echo time(); ?>" rel="stylesheet" />
  <!-- Custom Fonts -->
  <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

  <!--Clock-->
  <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
  <!-- Bootstrap Core -->
  <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>

  <link rel="shortcut icon" href="/basic/images/favicon.png" />
  <script type="text/javascript" charset="utf8" src="//code.jquery.com/jquery-3.5.1.js"></script>
  <script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
  <!-- DATETIMEPICKER CDNs -->
  <script src="//cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
  <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
  <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
  <!-- DATETIMEPICKER CDNs -->

  <!-- Used For Auto Typing Search -->
  <script src="//cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
</head>

<body>
  <div id="wrapper">
    <!-- Navigation -->
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../header.php'); // include Header Portion 
      ?>
      <?php require_once('../menu.php'); // include Menu Portion 
      ?>
    </nav>
    <div id="page-wrapper">
      <div class="row">
        <div class="col-lg-12">
          <legend>
            <h3 class="page-header mark alert-success p-3"><strong>INPUTTER DETAILS</strong></h3>
          </legend>
          <span>
            <a href="inputter_pdf_view.php?id=<?php echo $id ?>" class="btn btn-default" target="_blank" title="Download PDF">Download PDF</a>
            <button onClick='javascript:location.href="javascript:history.go(-1)"' class="btn btn-warning mr-2" style="font-weight:bold;color:black;float:right;">Back</button><br>
          </span><br>
        </div><br>
        <!-- /.col-lg-12 -->
      </div>
      <div class="row">
        <fieldset>
          <legend style="color: #5bc0de;">Primary Details</legend>
          <div class="row">
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Module</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");
              $ftchmod = mysqli_fetch_object($getmod);
              echo $ftchmod->menu_nme;
              ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Sub-Module</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              $getsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");
              $ftchsubmod = mysqli_fetch_object($getsubmod);
              echo $ftchsubmod->menu_nme;
              ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Form Menu</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");
              $ftchsubsubmod = mysqli_fetch_object($getsubsubmod);
              echo $ftchsubsubmod->menu_nme;
              ?>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Category Type</b></h6>
              </label>
              <?php
              $getcattpe = mysqli_query($con, "SELECT category_type FROM module_inputter_matrix_details WHERE id = '$fetch->id'");
              $fetchdept = mysqli_fetch_assoc($getcattpe);
              $dept = $fetchdept['category_type'];
              if ($dept == 0) {
                $getdept = mysqli_query($con, "SELECT dept_name FROM hr_department WHERE id = '$fetch->id'");
                $ftchcattpe = mysqli_fetch_assoc($getdept);
                $cattpe = $ftchcattpe['dept_name'];
                echo $cattpe;
              } elseif ($dept == 1) {

                echo "OFFICE";
              } elseif ($dept == 2) {

                echo "SITE";
              } else {
                echo "Not Available";
              }
              ?>

            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Created On</b></h6>
              </label>
              <?php
              $getcreated = mysqli_query($con, "SELECT * FROM module_inputter_matrix_details WHERE id = '$fetch->id'");
              if (mysqli_num_rows($getcreated) > 0) {
                $fetch_created = mysqli_fetch_assoc($getcreated);
                $crted = $fetch_created['created_on'];
                echo $crted;
              } else {
                echo "Not Available";
              }
              ?>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
              <label for="">
                <h6><b>Created By</b></h6>
              </label>
              <?php
              echo '<b>: </b>';
              $getcreator = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '$fetch->created_by'");
              // echo "SELECT * FROM mstr_emp WHERE id = '$fetch->created_by'";
              if (mysqli_num_rows($getcreator) > 0) {
                $fetch_creator = mysqli_fetch_assoc($getcreator);
                $crtr = $fetch_creator['fullname'];
                echo $crtr;
              } else {
                echo "Not Available";
              }
              ?>
            </div>

          </div>
        </fieldset>
        <br>
        <hr>
        <br>
        <fieldset>
          <legend style="color: #5bc0de;">Employee Details</legend>
          <div class="col-lg-12">
            <table class="table table-hover table-bordered" id="appstage" style="margin-bottom: 0px;" width="100%">
              <thead>
                <tr class="bg-dark">
                  <th>Sl.No.</th>
                  <th>Label</th>
                  <th>Category</th>
                  <th>Name</th>
                  <th>No. Of Employees</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <?php

                  $inputterqry = "SELECT * FROM `module_inputter_matrix_details` where parent_id = '" . $id . "'";
                  $getinpt = mysqli_query($con, $inputterqry);
                  $i = 0;
                  while ($getinputter = mysqli_fetch_array($getinpt)) {
                    if ($getinputter['category'] == 'Department') {
                      $getdeptqry = "SELECT * FROM hr_department WHERE id = '" . $getinputter['category_type'] . "'";
                      $getdept = mysqli_query($con, $getdeptqry);
                      $departmentdtls = mysqli_fetch_array($getdept);
                      $categorytype = $departmentdtls['dept_name'];
                    } elseif ($getinputter['category'] == 'Employee') {
                      if ($getinputter['category_type'] == 1) {
                        $categorytype = 'Site Employee';
                      } else {
                        $categorytype = 'Office Employee';
                      }
                    }

                    $getlabelquery = "SELECT * FROM module_inputter_matrix_details WHERE id ='" . $getinputter['id'] . "'";
                    $getlabel = mysqli_query($con, $getlabelquery);
                    $getlabeldtls = mysqli_fetch_object($getlabel);
                    $getlbl = $getlabeldtls->label;

                    $empquey = "SELECT * FROM `module_inputter_employee_details` where parent_id = '" . $getinputter['id'] . "'";
                    $empqueyde = mysqli_query($con, $empquey);
                  ?>
                    <td><?php echo ++$i; ?></td>
                    <td><?php echo $getlbl; ?></td>
                    <td><?php echo $getinputter['category']; ?></td>
                    <td><?php echo $categorytype; ?></td>
                    <td>

                      <?php
                      while ($fetch_emp = mysqli_fetch_array($empqueyde)) {
                        $empdetail = "SELECT * FROM `mstr_emp` where id = '" . $fetch_emp['emp_id'] . "'";
                        $empdetailrr = mysqli_query($con, $empdetail);
                        $empdetailrrdd = mysqli_fetch_object($empdetailrr);
                        echo "<ul><li>$empdetailrrdd->fullname</li></ul>" . "<br>";
                      }
                      ?>
                    </td>
                </tr>
              <?php  } ?>
              </tbody>
            </table>
          </div>
        </fieldset>
      </div>
    </div>
    <?php require_once('../footer.php'); ?>
  </div> <!-- //.wrapper -->
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="../js/startmin.js"></script>
</body>

</html>