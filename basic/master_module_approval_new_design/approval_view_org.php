<?php require_once('../auth.php');
require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../config.php');
?>
<?php
if(isset($_GET['id'])){
  $id = $_GET['id'];
  $get_data = mysqli_query($con,"SELECT * FROM module_approval_matrix  WHERE id = '$id'");
  $fetch = mysqli_fetch_object($get_data);
}else {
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
          <legend><h3 class="page-header mark alert-success p-3" ><strong>APPROVAL DETAILS</strong></h3></legend>
              <span>
                <a href="approval_view_pdf.php?id=<?php echo $id ?>" class="btn btn-default" target="_blank"  title="Download PDF">Download PDF</a>
                <!--<button onClick='javascript:location.href="javascript:history.go(-1)"' class="btn btn-warning mr-2" style="font-weight:bold;color:black;float:right;">Back</button><br>-->
             <a href="approval_matrix.php" class="btn btn-warning mr-2" style="font-weight:bold;color:black;float:right;">Back</a><br>
             </span><br>
          </div><br>
          <!-- /.col-lg-12 -->
        </div>
        <div class="row">
          <fieldset>
            <legend style="color: #5bc0de;">Primary Details</legend>
            <div class="row"><div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <label for=""><h6><b>Organisation</b></h6></label>
                <?php
                  echo '<b>: </b>';
                  if(!empty($fetch->organisation)){
                    if($fetch->organisation == 'ALL'){
                       echo 'All';
                    }else {
                  $getmod = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE status='1' AND id = '$fetch->organisation'");
                  $ftchmod = mysqli_fetch_object($getmod);
                  echo $ftchmod->organisation;
                    }
                  }else{
                    echo 'Not available';
                 }
                ?>
              </div>
              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <label for=""><h6><b>Module</b></h6></label>
                <?php
                  echo '<b>: </b>';
                  $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");
                  $ftchmod = mysqli_fetch_object($getmod);
                  echo $ftchmod->menu_nme;
                ?>
              </div>
              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <label for=""><h6><b>Sub-Module</b></h6></label>
                <?php
                  echo '<b>: </b>';
                  $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");
                  $ftchsubmod = mysqli_fetch_object($getsubsubmod);
                  echo $ftchsubmod->menu_nme;
                ?>
              </div>
              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <label for=""><h6><b>Form Menu</b></h6></label>
                <?php
                  echo '<b>: </b>';
                  $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");
                  $ftchsubmod = mysqli_fetch_object($getsubsubmod);
                  echo $ftchsubmod->menu_nme;
                ?>
              </div>
              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <label for=""><h6><b>Auditor Req</b></h6></label>
                <?php
                  echo '<b>: </b>';
                  if ($fetch->audit_req == '1'){
                    echo "Yes";
                  }else if ($fetch->audit_req == '0'){
                    echo "No";
                  }else{
                    echo "Not Required";
                  }
                ?>
              </div>
              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <label for=""><h6><b>Audit Priority</b></h6></label>
                <?php
                  echo '<b>: </b>';
                  if ($fetch->priority_req == '1'){
                    echo "High";
                  }else if($fetch->priority_req == '2'){
                    echo "Medium";
                  }else if($fetch->priority_req == '3'){
                    echo "Low";
                  }else{
                    echo "Not Required";
                  }
                ?>
              </div>
              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <label for=""><h6><b>Required One Stage After Final</b></h6></label>
                <?php
                  echo '<b>: </b>';
                  if ($fetch->final_stage_req == '1'){
                    echo "Yes";
                  }else if($fetch->final_stage_req == '0'){
                    echo "No";
                  }else{
                    echo "Not Required";
                  }
                ?>
              </div>
              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <label for=""><h6><b>Finance Status</b></h6></label>
                <?php
                  echo '<b>: </b>';
                  if ($fetch->financial_status == '1'){
                    echo "Yes";
                  }else if($fetch->financial_status == '0'){
                    echo "No";
                  }else{
                    echo "Not Required";
                  }
                ?>
              </div>
              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <label for=""><h6><b>Cash Range</b></h6></label>
                <?php
                  echo '<b>: </b>';
                  if ($fetch->cash_range_req == '1'){
                    echo "Yes";
                  }else if($fetch->cash_range_req == '0'){
                    echo "No";
                  }else if($fetch->cash_range_req == ''){
                    echo "Not Required";
                  }
                ?>
              </div>
              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <label for=""><h6><b>Created By</b></h6></label>
                <?php
                  echo '<b>: </b>';
                  $getcby = mysqli_query($con, "SELECT * FROM mstr_emp WHERE  id = ".$fetch->created_by."");
                  $ftchcby = mysqli_fetch_object($getcby);
                  echo $ftchcby->fullname;
                ?>
              </div>
              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                <label for=""><h6><b>Created On</b></h6></label>
                <?php
                  echo '<b>: </b>';
                  echo $fetch->created_on;
                ?>
              </div>
            </div>
          </fieldset>
          <br>
          <hr>
          <br>
          <fieldset>
            <legend style="color: #5bc0de;">Approval Details</legend>
            <div class="col-lg-12">
              <table class="table table-hover table-bordered" id="appstage" style="margin-bottom: 0px;" width="100%">
                <thead>
                  <tr class="bg-dark">
                    <th>Sl.No.</th>
                    <th>Stage Number</th>
                    <th>Stage Name</th>
                    <th>Position</th>
                    <th>Approver</th>
                    <th>Status</th>
                    <th>TAT</th>
                    <th>Is Parallel</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    if (($fetch->financial_status == '1') && ($fetch->cash_range_req == '1')) {
                    $sl = 0;
                    $approval_stage_qry = mysqli_query($con, "SELECT DISTINCT min_amt , max_amt  FROM module_approval_matrix_details WHERE parent_id = '" . $_GET['id'] . "' ");
                    while ($getapproval = mysqli_fetch_object($approval_stage_qry)) {
                    $sl++;
                  ?>
                  <tr style="background-color:#f1e4e8;">
                    <th colspan="2">Min Amount</th>
                    <th colspan="2"><?= $getapproval->min_amt; ?></th>
                    <th>Max Amount</th>
                    <th colspan="3"><?= $getapproval->max_amt; ?></th>
                  </tr>
                  <?php
                      $i = 0;
                      $appr_stages = mysqli_query($con, "SELECT *  FROM module_approval_matrix_details WHERE parent_id = '" . $_GET['id'] . "' AND min_amt = '" . $getapproval->min_amt . "' AND max_amt = '" . $getapproval->max_amt . "' ");
                      $stagecount = mysqli_num_rows($appr_stages);
                      while ($getstages = mysqli_fetch_array($appr_stages)) {
                      $i++;
                      $stg_name = $getstages['stage'];
                      $emp_type = $getstages['emp_type'];
                      $emparray = array();
                      if($emp_type == 'IN'){
                      $approval_emp_qry = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '".$getstages['id']."'");
                      while($getappremp = mysqli_fetch_array($approval_emp_qry)){
                        $empappid = $getappremp['emp_id'];
                        $empdtlsqry = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id = '".$empappid."'");
                        $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                        $emparray[] = $fetchempdtls->fullname;
                      }
                      $approver = implode(", ", $emparray);
                      }else{
                        $approver = '----';
                      }
                      $remarks = $getstages['remarks'];
                      $tat = $getstages['tat'];
                      if($getstages['is_parallel'] == 1){
                        $parallel = 'yes';
                      }else{
                        $parallel = 'NA';
                      }
                      if($getstages['stage_no'] == 0){ $stagenumber = 'Final Stage';}
                      if($getstages['stage_no'] == 1){ $stagenumber = '1st Stage';}
                      if($getstages['stage_no'] == 2){ $stagenumber = '2nd Stage';}
                      if($getstages['stage_no'] == 3){ $stagenumber = '3rd Stage';}
                      if($getstages['stage_no'] == 4){ $stagenumber = '4th Stage';}
                      if($getstages['stage_no'] == 5){ $stagenumber = '5th Stage';}
                      if($getstages['stage_no'] == 6){ $stagenumber = '6th Stage';}
                      if($getstages['stage_no'] == 7){ $stagenumber = '7th Stage';}
                      if($getstages['stage_no'] == 8){ $stagenumber = '8th Stage';}
                      if($getstages['stage_no'] == 9){ $stagenumber = '9th Stage';}
                      if($getstages['stage_no'] == 10){ $stagenumber = '10th Stage';}
                      ?>
                      <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $stagenumber; ?></td>
                      <td><?php echo $stg_name; ?></td>
                      <td><?php echo $emp_type; ?></td>
                      <td><?php echo $approver; ?></td>
                      <td><?php echo $remarks; ?></td>
                      <td><?php echo $tat; ?></td>
                      <td><?php echo $parallel; ?></td>
                    </tr>
                  <?php }}} else{
                    $approval_stage_qry = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '".$id."' ORDER BY stage_no ASC");
                    $n=1;
                    while($getapproval=mysqli_fetch_array($approval_stage_qry)){
                        if (($fetch->financial_status == '1') && ($fetch->cash_range_req == '1')) {
                        $min_amt = $getapproval['min_amt'];
                        $max_amt = $getapproval['max_amt'];
                      }else{
                        $min_amt = 'Not Avaialble';
                        $max_amt = 'Not Avaialble';
                      }
                      $stg_name = $getapproval['stage'];
                      $emp_type = $getapproval['emp_type'];$emparray = array();
                      if($emp_type == 'IN'){
                      $approval_emp_qry = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '".$getapproval['id']."'");
                      while($getappremp = mysqli_fetch_array($approval_emp_qry)){
                        $empappid = $getappremp['emp_id'];
                        $empdtlsqry = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id = '".$empappid."'");
                        $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                        $emparray[] = $fetchempdtls->fullname;
                      }
                      $approver = implode(", ", $emparray);
                      }else{
                        $approver = '----';
                      }
                      $remarks = $getapproval['remarks'];
                      $tat = $getapproval['tat'];
                      if($getapproval['is_parallel'] == 1){
                        $parallel = 'yes';
                      }else{
                        $parallel = 'NA';
                      }
                      if($getapproval['stage_no'] == 0){ $stagenumber = 'Final Stage';}
                      if($getapproval['stage_no'] == 1){ $stagenumber = '1st Stage';}
                      if($getapproval['stage_no'] == 2){ $stagenumber = '2nd Stage';}
                      if($getapproval['stage_no'] == 3){ $stagenumber = '3rd Stage';}
                      if($getapproval['stage_no'] == 4){ $stagenumber = '4th Stage';}
                      if($getapproval['stage_no'] == 5){ $stagenumber = '5th Stage';}
                      if($getapproval['stage_no'] == 6){ $stagenumber = '6th Stage';}
                      if($getapproval['stage_no'] == 7){ $stagenumber = '7th Stage';}
                      if($getapproval['stage_no'] == 8){ $stagenumber = '8th Stage';}
                      if($getapproval['stage_no'] == 9){ $stagenumber = '9th Stage';}
                      if($getapproval['stage_no'] == 10){ $stagenumber = '10th Stage';}
                  ?>
                    <tr>
                      <td><?php echo $n; ?></td>
                      <td><?php echo $stagenumber; ?></td>
                      <td><?php echo $stg_name; ?></td>
                      <td><?php echo $emp_type; ?></td>
                      <td><?php echo $approver; ?></td>
                      <td><?php echo $remarks; ?></td>
                      <td><?php echo $tat; ?></td>
                      <td><?php echo $parallel; ?></td>
                    </tr>
                  <?php $n++; }} ?>
                </tbody>
              </table>
            </div>
          </fieldset>
        </div>
      </div>
      <?php require_once('../footer.php'); ?>
    </div>              <!-- //.wrapper -->
    <!-- Metis Menu Plugin JavaScript -->  <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->      <script src="../js/startmin.js"></script>
  </body>
</html>
