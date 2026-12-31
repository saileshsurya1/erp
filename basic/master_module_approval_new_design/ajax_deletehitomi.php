<?php require_once('../auth.php');
require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../config.php'); 
?>

<?php
if(isset($_GET['id'])){
  $id = $_GET['id'];
  $get_data = mysqli_query($con,"SELECT * FROM module_set_position WHERE id = '$id'");
  if ($get_data->num_rows > 0) {
    while($fetch = mysqli_fetch_assoc($get_data)) {
      if ($fetch['abbreviation'] == "BH") {
        $table = 'module_bsns_unit';
      }else if ($fetch['abbreviation'] == "ZH") {
        $table = 'module_zone';
      }else if ($fetch['abbreviation'] == "DH") {
        $table = 'hr_department';
      }else if ($fetch['abbreviation'] == "VH") {
        $table = 'hr_department';
      }else if ($fetch['abbreviation'] == "PM") {
        $table = 'prj_project';
      }else if ($fetch['abbreviation'] == "PI") {
        $table = 'prj_project';
      }
      // Unit //Zone // Dept. // Project
        $pos_table = mysqli_query($con,"SELECT * FROM ".$table." WHERE id ='".$fetch['position']."'");
        $fetch_pos = mysqli_fetch_object($pos_table);
      // Sub-Project
        $sbpos_table = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id ='".$fetch['sub_prj']."'");
        $fetch_sbpos = mysqli_fetch_object($sbpos_table);
      // Mstr_Emp
        $emp_table = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id ='".$fetch['head_name']."'");
        $fetch_name = mysqli_fetch_object($emp_table);
        $created_by = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id ='".$fetch['created_by']."'");
        $fetch_cby = mysqli_fetch_object($created_by);
      // Main Table (Position-Set)
        $con_date = mysqli_query($con,"SELECT * FROM module_set_position WHERE id = '$id'");
        $fetch_now = mysqli_fetch_object($con_date);
    }
  } else {
    echo "No data found in the table";
  }
}
?>



<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>View Position : Suryam Group</title>
    <!-- Bootstrap Core CSS -->          <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->              <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->              <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->               <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
    <!-- Morris Charts CSS -->       <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
    <!-- Custom menu responcive --> <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
    <!-- Custom menu toggle -->    <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css?v=<?php echo time(); ?>" rel="stylesheet" />
    <!-- Custom Fonts -->         <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">

      <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

    <!--Clock-->              <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
    <!-- Bootstrap Core -->  <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>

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


    <!-- Datepicker -->
      <script>
        $(function() {
          $('#datepicker1, #datepicker2').datetimepicker({
            format:'YYYY-MM-DD',
          });
        });
      </script>

    <!-- style -->
      <style type="text/css">
        .mt-4 { margin-top: 22px !important; }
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
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header" style="font-weight: bolder; color: #900c09; text-align: center;">View Postition</h4>
              <span>
                <button onClick='javascript:location.href="set_position.php"' class="btn btn-warning mr-2" style="font-weight:bold;color:black;float:right;"><i class="fa fa-backward" aria-hidden="true"> . </i> Back to List</button><br>
             </span><br>
          </div><br>
          <!-- /.col-lg-12 -->
        </div>
        <div class="row">
          <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
          <fieldset>
            <legend style="color: #5bc0de;">Position Details</legend>
            <div class="row">
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="project">Head of:</label>
                  <?php 
                    if ($table == 'module_bsns_unit') {
                      echo $fetch_pos->unit_name . " ( Unit )";
                    }
                    else if($table == 'module_zone') {
                      echo $fetch_pos->zone_name . " ( Zone )";
                    }
                    else if($table == 'hr_department') {
                      echo $fetch_pos->dept_name . " ( Dept. )";
                    }
                    else if($table == 'prj_project') {
                      echo $fetch_pos->pname . " ( Project )";
                      ?>
                      <br><label for="sub-project">Sub-Project:</label>
                      <?php
                      echo $fetch_sbpos->spname;
                    }
                  ?>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="subproject">Name:</label>
                  <?php 
                    echo $fetch_name->fullname;
                  ?>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="subproject">Assigned By:</label>
                  <?php 
                    echo $fetch_cby->fullname;
                  ?>
                </div>
              </div>
              <div class="col-lg-1">
                <span>
                  <a href="set_position_edit.php?id=<?php echo $fetch_now->id;?>" class="btn btn-danger btn-md" style="font-weight:bold;color:black;float:right;margin-right:30px">Edit .<i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                </span>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="subproject">Assigned On:</label>
                  <?php 
                    echo $fetch_now->created_on;
                  ?>
                </div>
              </div>
            </div>
          </fieldset><br><br><br><br><br><br>
          <?php if($fetch_now->updated_by != '0') {?>
          <fieldset>
            <legend><h5><b style="color: #5bc0de;">History:</b></h5></legend>
            <div class="col-lg-12">
              <table class="table table-striped">
                <thead> 
                  <tr> 
                    <th>Slno</th>
                    <th>Updated By</th>
                    <th>Updated On</th>
                  </tr> 
                </thead>
                <tbody>
                  <?php
                  $edited = mysqli_query($con,"SELECT * FROM `module_set_position_records` WHERE  set_posn_id ='$id'");
                    $k=0;
                    while($fetch_edited_info = mysqli_fetch_object($edited))
                    { $k++;
                    ?>
                      <tr>
                        <td><?php echo $k;?></td>
                        <td>
                          <?php
                            $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch_edited_info->updated_by'");
                            $fetch_name = mysqli_fetch_object($name);
                            echo $fetch_name->fullname;
                          ?>
                        </td>
                        <td><?php echo $fetch_edited_info->updated_on ; ?></td>
                      </tr>
                    <?php } 
                  ?>
                </tbody>
              </table>
            </div>
          </fieldset>
          <?php } ?>
        </div>
      </div>
      <?php require_once('../footer.php'); ?>
    </div>              <!-- //.wrapper -->
    <!-- Metis Menu Plugin JavaScript -->  <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->      <script src="../js/startmin.js"></script>
  </body>
</html>
                    
                    