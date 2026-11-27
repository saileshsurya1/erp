<?php
require_once('../auth.php');
require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../config.php');

// Your code goes here...
?>

<?php //Queries
// inset Query
if ((isset($_POST['prjsbmt']))) {
  $pname = $_POST['pname'];
  $spname = $_POST['spname'];
  $uname = $_POST['uname'];
  $zname = $_POST['zname'];
  $segname = $_POST['segname'];
  $assn_by = $_SESSION['ERP_SESS_ID']; // Created by
  $created_on = date('Y-m-d H:i:s'); // Created On
  $ip_address = $_SERVER['REMOTE_ADDR'];

  $dupcheck = mysqli_query($con, "SELECT * FROM module_prj_assignment WHERE prj_id LIKE '$pname' AND subprj_id LIKE '$spname' ");
  $dupcheck2 = mysqli_query($con, "SELECT * FROM module_prj_assignment WHERE prj_id LIKE '$pname' AND subprj_id LIKE '$spname' AND bsnsunit_id LIKE '$uname' AND zone_id LIKE '$zname'  AND segment_id LIKE '$segname'");
  if ((mysqli_num_rows($dupcheck)) > 0 || (mysqli_num_rows($dupcheck2)) > 0) {
    $existmsg = "Assigned_Project_Already_Exits.";
    echo "<script>";
    echo "document.location='add_project_assign.php?existmsg=" . $existmsg . "'";
    echo "</script>";
    exit;
  } else {
    $resulti = mysqli_query($con, "INSERT INTO module_prj_assignment(prj_id,subprj_id,bsnsunit_id,zone_id,segment_id,created_on,assign_by,status) VALUES('$pname','$spname','$uname','$zname','$segname',NOW(),'$assn_by','1')");
    if ($resulti) {
      $lastid = mysqli_insert_id($con);
      $update_history = mysqli_query($con, "INSERT INTO module_prj_assign_records(assign_id,updated_by,updated_on,status,ip_address) VALUES('$lastid','$assn_by',NOW(),'1','$ip_address')");
    }
    $existmsg = "Project_Assigned_Successfully";
    echo "<script>";
    echo "document.location='project_assignment.php?existmsg=" . $existmsg . "'";
    echo "</script>";
  }
}

// Get-Id
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $get_data = mysqli_query($con, "SELECT * FROM module_prj_assignment WHERE `id` = '$id'");
  $fetch = mysqli_fetch_object($get_data);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Assign Project: Suryam Group</title>
  <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
  <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
  <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
  <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
  <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
  <!-- script and css for search select box -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
  <!-- SELECT 2 link -->
  <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
  <!-- DATETIMEPICKER CDNs -->
  <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
  <!-- DATETIMEPICKER CDNs -->
  <!-- alert -->
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- Bootstrap Core JavaScript -->
  <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
  <link rel="shortcut icon" href="../images/favicon.png" />
  <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
  <!-- SELECT 2() -->
  <script>
    $(document).ready(function() {
      $('#pname').select2();
    });
    $(document).ready(function() {
      $('#spname').select2();
    });
    $(document).ready(function() {
      $('#uname').select2();
    });
    $(document).ready(function() {
      $('#zname').select2();
    });
    $(document).ready(function() {
      $('#facname').select2();
    });
    $(document).ready(function() {
      $('#segname').select2();
    });
  </script>
  <!-- JQuery Validation-->
  <script>
    $(document).ready(function() {
      //get bank details on change of project
      $("#pname").change(function() {
        var pname = $(this).val();
        if (pname != '') {
          $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_module_approval/ajax.php",
            data: {
              pname: pname
            },
            type: 'POST',
            success: function(data) {
              $('#spname').html(data);
            }
          })
        } else {
          $("#spname").html("<option value=''>---Select---</option>");
        }
      });
      //Input field validaton 
      $("#create").click(function() {
        var uname = $("#uname").val();
        var zname = $("#zname").val();
        var pname = $("#pname").val();
        var spname = $("#spname").val();
        var spname = $("#spname").val();
        if (pname == '') {
          $("#pnmsg").html("* Project name can not be Blank");
          $("#errorpn").show().delay(6000).fadeOut();
          $('#pname').css("border", "1px solid #ec1313");
          $('#pname').focus();
          return false;
        } else if (spname == '') {
          $("#spnmsg").html("* Sub-Project name can not be Blank");
          $("#errorspn").show().delay(6000).fadeOut();
          $('#spname').css("border", "1px solid #ec1313");
          $('#spname').focus();
          return false;
        } else if (uname == '') {
          $("#unmsg").html("* Business Unit name can not be Blank");
          $("#errorun").show().delay(6000).fadeOut();
          $('#uname').css("border", "1px solid #ec1313");
          $('#uname').focus();
          return false;
        } else if (segname == '') {
          $("#segmsg").html("* Segment name can not be Blank");
          $("#errorseg").show().delay(6000).fadeOut();
          $('#segname').css("border", "1px solid #ec1313");
          $('#segname').focus();
          return false;
        } else {
          return true;
        }
      });
    });
  </script>
  <!-- Datepicker -->
  <script>
    $(function() {
      $('#datepicker1, #datepicker2').datetimepicker({
        format: 'YYYY-MM-DD',
      });
    });
  </script>
</head>

<body>
  <div id="wrapper">
    <!-- Navigation -->
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../header.php'); // include Header Portion 
      ?>
      <?php require_once('../menu.php');  // include Menu Portion 
      ?>
    </nav>

    <div id="page-wrapper">
      <section class="top-sec">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder" style="color:#900c09;">ASSIGN PROJECT</h4>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
            <button onClick='javascript:location.href="project_assignment.php"' class="btn btn-warning mr-2">Back to List</button>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <center>
              <span>
                <?php if (isset($_GET['existmsg'])) { ?>
                  <script>
                    swal.fire({
                      title: "Already Exist...!",
                      text: "You clicked the button!",
                      icon: "error"
                    });
                  </script>
                <?php } ?>
              </span>
            </center>
            <form method="POST" class="forms-sample" enctype="multipart/form-data" name="form">
              <div class="form-row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="pname"><b>Project Name:</b></label>
                    <select name="pname" id="pname" class="form-control pname" onfocusout="checkName(this)">
                      <?php
                      if (isset($_GET['id'])) {
                        if ($fetch->prj_id != 0) {
                          $getpn = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status`='1' AND `id`='$fetch->prj_id'");
                          $ftchpn = mysqli_fetch_object($getpn);
                          echo '<option value="' . $ftchpn->id . '">' . $ftchpn->pname . '</option>';
                        }
                      }
                      ?>
                      <option class="w3-opacity" value="">--- Select Project ---</option>
                      <?php
                      $qry1 = "SELECT * FROM `prj_project` WHERE `status` = '1' ORDER BY id DESC";
                      $srch_pname = mysqli_query($con, $qry1);
                      while ($pname = mysqli_fetch_object($srch_pname)) {
                        $selected = ($pname->id == $_GET['pname'] ? ' selected' : '');
                        echo '<option value="' . $pname->id . '"' . $selected . '>' . $pname->pname . '</option>';
                      }
                      ?>
                    </select>
                    <div class="col-md-12" id="errorpn" style="display:none;" align="center">
                      <strong style="color:red;font-size: 11px;" id="pnmsg"></strong>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                
                        <label for="spname">
                            <b>Sub-Project :</b>
                        </label>
                
                        <select 
                            name="spname" 
                            id="spname" 
                            class="form-control spname"
                            onfocusout="checkName(this)"
                        >
                
                            <option value="">--- Select Sub-Project ---</option>
                
                            <?php
                            $selected_spid = '';
                
                            // Get selected sub-project ID while editing
                            if (isset($_GET['id']) && !empty($_GET['id'])) {
                                $selected_spid = isset($fetch->subprj_id) ? $fetch->subprj_id : '';
                            }
                
                            // If spname is passed through GET, use that
                            if (isset($_GET['spname']) && $_GET['spname'] != '') {
                                $selected_spid = $_GET['spname'];
                            }
                
                            $qry1 = "
                                SELECT 
                                    x.id AS xid,
                                    x.spname,
                                    x.pid
                                FROM prj_subproject AS x
                                INNER JOIN prj_project AS y 
                                    ON x.pid = y.id
                                WHERE x.status = '1'
                                ORDER BY x.id DESC
                            ";
                
                            $srch_spname = mysqli_query($con, $qry1);
                
                            if ($srch_spname) {
                
                                while ($spname = mysqli_fetch_object($srch_spname)) {
                
                                    $selected = '';
                
                                    if ((string)$spname->xid === (string)$selected_spid) {
                                        $selected = ' selected';
                                    }
                
                                    echo '<option value="' . htmlspecialchars($spname->xid) . '"' . $selected . '>'
                                        . htmlspecialchars($spname->spname)
                                        . '</option>';
                                }
                
                            }
                            ?>
                
                        </select>
                
                        <div 
                            class="col-md-12" 
                            id="errorspn" 
                            style="display:none;" 
                            align="center"
                        >
                            <strong 
                                style="color:red;font-size:11px;" 
                                id="spnmsg"
                            ></strong>
                        </div>
                
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="uname"><b>Business Unit :</b></label>
                    <select name="uname" id="uname" class="form-control uname" onfocusout="checkName(this)">
                      <?php
                      if (isset($_GET['id'])) {
                        if ($fetch->bsnsunit_id != 0) {
                          $getun = mysqli_query($con, "SELECT * FROM `module_bsns_unit` WHERE `status`='1' AND `id`='$fetch->bsnsunit_id'");
                          $ftchun = mysqli_fetch_object($getun);
                          echo '<option value="' . $ftchun->id . '">' . $ftchun->unit_name . '</option>';
                        }
                      }
                      ?>
                      <option value="">--- Select Business Unit ---</option>
                      <?php
                      $qry = "SELECT * FROM `module_bsns_unit` WHERE `status` = '1' ORDER BY id DESC";
                      $srch_uname = mysqli_query($con, $qry);
                      while ($uname = mysqli_fetch_object($srch_uname)) {
                        $selected = ($uname->id == $_GET['uname'] ? ' selected' : '');
                        echo '<option value="' . $uname->id . '" ' . $selected . '>' . $uname->unit_name . '</option>';
                      }
                      ?>
                    </select>
                    <div class="col-md-12" id="errorun" style="display:none;" align="center">
                      <strong style="color:red;font-size: 11px;" id="unmsg"></strong>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="zname"><b>Zone Name:</b></label>
                    <select name="zname" id="zname" class="form-control zname" onfocusout="checkName(this)">
                      <?php
                      if (isset($_GET['id'])) {
                        if ($fetch->zone_id != 0) {
                          $getzn = mysqli_query($con, "SELECT * FROM `module_zone` WHERE `status`='1' AND `id`='$fetch->zone_id'");
                          $ftchzn = mysqli_fetch_object($getzn);
                          echo '<option value="' . $ftchzn->id . '">' . $ftchzn->zone_name . '</option>';
                        }
                      }
                      ?>
                      <option value="">--- Select Zone ---</option>
                      <?php
                      $qry = "SELECT * FROM `module_zone` WHERE `status` = '1' ORDER BY id DESC";
                      $srch_zname = mysqli_query($con, $qry);
                      while ($zname = mysqli_fetch_object($srch_zname)) {
                        $selected = ($zname->id == $_GET['zname'] ? ' selected' : '');
                        echo '<option value="' . $zname->id . '" ' . $selected . '>' . $zname->zone_name . '</option>';
                      }
                      ?>
                    </select>
                    <div class="col-md-12" id="errorzn" style="display:none;" align="center">
                      <strong style="color:red;font-size: 11px;" id="znmsg"></strong>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="segname"><b>Segment Name:</b></label>
                    <select name="segname" id="segname" class="form-control segname" onfocusout="checkName(this)">
                      <?php
                      if (isset($_GET['id'])) {
                        if ($fetch->segment_id != 0) {
                          $getzn = mysqli_query($con, "SELECT * FROM `module_segment` WHERE `status`='1' AND `id`='$fetch->segment_id'");
                          $ftchzn = mysqli_fetch_object($getzn);
                          echo '<option value="' . $ftchzn->id . '">' . $ftchzn->segment_name . '</option>';
                        }
                      }
                      ?>
                      <option value="">--- Select Segment ---</option>
                      <?php
                      $qry = "SELECT * FROM `module_segment` WHERE `status` = '1' ORDER BY id DESC";
                      $srch_zname = mysqli_query($con, $qry);
                      while ($zname = mysqli_fetch_object($srch_zname)) {
                        $selected = ($zname->id == $_GET['segname'] ? ' selected' : '');
                        echo '<option value="' . $zname->id . '" ' . $selected . '>' . $zname->segment_name . '</option>';
                      }
                      ?>
                    </select>
                    <div class="col-md-12" id="errorseg" style="display:none;" align="center">
                      <strong style="color:red;font-size: 11px;" id="segmsg"></strong>
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="facname"><b>Factory Name:</b></label>
                    <select name="facname" id="facname" class="form-control facname" onfocusout="checkName(this)">
                      <?php
                      if (isset($_GET['id'])) {
                        if ($fetch->factory_id != 0) {
                          $getfac = mysqli_query($con, "SELECT id,factory_name FROM `crmwtp_factory` WHERE `status`='1' AND `id`='$fetch->factory_id'");
                          $ftchfac = mysqli_fetch_object($getfac);
                          echo '<option value="' . $ftchzn->id . '">' . $ftchfac->factory_name . '</option>';
                        }
                      }
                      ?>
                      <option value="">--- Select Factory ---</option>
                      <?php
                      $qry = "SELECT id,factory_name FROM `crmwtp_factory` WHERE `status` = '1' ORDER BY id DESC";
                      $srch_facame = mysqli_query($con, $qry);
                      while ($facame = mysqli_fetch_object($srch_facame)) {
                        $selected = ($facame->id == $_GET['facname'] ? ' selected' : '');
                        echo '<option value="' . $facame->id . '" ' . $selected . '>' . $facame->factory_name . '</option>';
                      }
                      ?>
                    </select>
                    <div class="col-md-12" id="errorfac" style="display:none;" align="center">
                      <strong style="color:red;font-size: 11px;" id=facmsg"></strong>
                    </div>
                  </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <!-- Submit -->
                  <input type="submit" name="prjsbmt" id="create" value="ASSIGN" /*onclick="return mess()" */ class="btn btn-success mr-2">
                  <!-- Refresh -->
                  <a href="add_project_assign.php" type="submit" class="btn btn-info">REFRESH <span class="fa fa-refresh"><span></a>
                </div>
              </div>

            </form>
          </div>
        </div>
      </section>
    </div>
    <?php require_once('../footer.php'); ?>
  </div> <!-- //.wrapper -->
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="../js/startmin.js"></script>
</body>

</html>