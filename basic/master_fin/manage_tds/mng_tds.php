<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../approvalmatrixfunction.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Manage TDS : Suryam Group</title>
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
    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>
	<link rel="shortcut icon" href="../../images/favicon.png" />
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->

    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

    <script>
      $(document).ready(function() {
        $('#aprvls').DataTable({
          pagingType: "full_numbers",
          // stateSave: true
        }); 
      });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            <h4 class="alert-success fw-bolder p-3 text-center">Add TDS Record
                <span class="float-right list_icon">
                    <a href="mng_all_tds.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                </span>
            </h4>
        </div>
    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-default">

                                <!-- Heading -->
                                <div class="panel-heading clearfix">
                    <strong>Manage TDS Listing</strong>
                </div>

                <!-- Panel Body -->
                <div class="panel-body">

                    <!-- Form Start -->
                    <form method="post" action="" enctype="multipart/form-data">

                        <div class="row">

                            <!-- TDS Type -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tds_type">Sub Grouping Type <span style="color:red;">*</span> :</label>

                                    <select class="form-control select2"
                                            id="tds_type"
                                            name="tds_type">

                                        <option value="">
                                            -- Select Sub Grouping Type --
                                        </option>

                                        <?php
                                        $query = "SELECT id, subtypenm
                                                  FROM fin_grouping_subtype
                                                  WHERE lnkwith = 'Indivisual'";

                                        $result = mysqli_query($con, $query);

                                        if ($result && mysqli_num_rows($result) > 0) {

                                            while ($row = mysqli_fetch_assoc($result)) {
                                                ?>
                                                
                                                <option value="<?php echo $row['id']; ?>">
                                                    <?php echo htmlspecialchars($row['subtypenm']); ?>
                                                </option>

                                                <?php
                                            }

                                        } else {
                                            ?>

                                            <option value="">
                                                No TDS Types Found
                                            </option>

                                            <?php
                                        }
                                        ?>

                                    </select>
                                </div>
                            </div>

                            <!-- Attachment -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="attachment">Attachment <span style="color:red;">*</span> :</label>

                                    <input type="file"
                                           class="form-control"
                                           id="attachment"
                                           name="attachment"
                                           accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">

                                    <small class="text-primary">
                                        Allowed formats:
                                        PDF, DOC, DOCX,
                                        XLS, XLSX,
                                        JPG, JPEG, PNG
                                    </small>
                                </div>
                            </div>

                        </div>

                        <!-- Remarks -->
                        <div class="row">
                            <div class="col-md-12">

                                <div class="form-group">
                                    <label for="remarks">Remarks <span style="color:red;">*</span> :</label>

                                    <textarea class="form-control"
                                              id="remarks"
                                              name="remarks"
                                              rows="4"
                                              placeholder="Enter Remarks"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="row">
                            <div class="col-md-12 text-right">

                                <button type="reset"
                                        class="btn btn-warning">
                                    <i class="fa fa-refresh"></i> Reset
                                </button>

                                <button type="submit"
                                        name="submit_tds"
                                        class="btn btn-success">
                                    <i class="fa fa-save"></i> Submit
                                </button>
                            </div>
                        </div>
                    </form>
                    <!-- Form End -->
                </div>
            </div>
        </div>
    </div>
</div>
                <?php
// Handle form submission
if (isset($_POST['submit_tds'])) {

    $validation_errors = array();

    if (empty($_POST['tds_type'])) {
        $validation_errors[] = "Please Select Sub Grouping Type.";
    }

    if (!isset($_FILES['attachment']) || $_FILES['attachment']['error'] == 4) {
        $validation_errors[] = "Please attach an attachment.";
    }

    if (empty(trim($_POST['remarks'] ?? ''))) {
        $validation_errors[] = "Please fill the Remarks field.";
    }

    if (!empty($validation_errors)) {
        echo "
        <script>
            Swal.fire({
                title: 'Error!',
                html: '<span style=\"color:red;\">" . implode("<br>", $validation_errors) . "</span>',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>";
    } else {

    $selected_tds_id = intval($_POST['tds_type']);
// Check Duplicate Entry for the dropdown Subtype.

    $duplicate_query = mysqli_query($con, "SELECT id FROM master_tds WHERE fin_grouping_subtype_id = '$selected_tds_id' LIMIT 1");
    if ($duplicate_query && mysqli_num_rows($duplicate_query) > 0) {
        echo "
        <script>
            Swal.fire(
                'Error!',
                'This Subtype already exists.',
                'error'
            );
        </script>";
    } else {

    $selected_tds_query = "SELECT subtypenm 
                           FROM fin_grouping_subtype 
                           WHERE id = '$selected_tds_id'";

    $selected_result = mysqli_query($con, $selected_tds_query);
    $selected_row = mysqli_fetch_assoc($selected_result);

    // File Upload
    $attachment = '';

    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {

        $file_name = $_FILES['attachment']['name'];
        $file_tmp  = $_FILES['attachment']['tmp_name'];
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_extensions = array(
            'pdf', 'doc', 'docx',
            'xls', 'xlsx',
            'jpg', 'jpeg', 'png'
        );

        if (in_array($file_ext, $allowed_extensions)) {

            $new_file_name = 'tds_' . time() . '_' . rand(1000,9999) . '.' . $file_ext;

            $upload_path = '../../uploads/tds/';

            if (!file_exists($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            if (move_uploaded_file($file_tmp, $upload_path . $new_file_name)) {
                $attachment = $new_file_name;
            }
        }
    }

    // Remarks
    $remarks = trim($_POST['remarks']);

    // Main Insert
    $fin_grouping_subtype_id = $selected_tds_id;
    $subtypenm = $selected_row['subtypenm'];

    $created_by = $_SESSION['ERP_SESS_ID'] ?? 1;
    $created_at = date('Y-m-d H:i:s');
    $get_result_ops = getOrgPrjSubprj($con, $created_by);
    $project_id = $get_result_ops[1] ?? '';
    $subproj_id = $get_result_ops[2] ?? '';
    $orgn_id = $get_result_ops[0] ?? '';
    $insert_query = "INSERT INTO master_tds
    (
        fin_grouping_subtype_id,
        subtypenm,
        attachment,
        remarks,
        status,
        aprvl_status,
        stage,
        created_by,
        created_at,
        project_id,
        subproj_id,
        orgn_id
    )
    VALUES
    (
        ?, ?, ?, ?, 1,11, 11, ?, ?, ?, ?, ?
    )";

    $stmt = mysqli_prepare($con, $insert_query);

    mysqli_stmt_bind_param(
        $stmt,
        "isssissss",
        $fin_grouping_subtype_id,
        $subtypenm,
        $attachment,
        $remarks,
        $created_by,
        $created_at,
        $project_id,
        $subproj_id,
        $orgn_id
    );

    if (mysqli_stmt_execute($stmt)) {

        $inserted_id = mysqli_insert_id($con);

        // History Insert
        $history_query = "INSERT INTO master_tds_history
        (
            master_tds_id,
            aprvl_stage,
            aprvr_id,
            msg,
            ip_address,
            hold_days,
            created_at,
            hold_end_date,
            remark,
            aprvl_status,
            group_id
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
        )";

        $history_stmt = mysqli_prepare($con, $history_query);

        $aprvl_stage   = 11;
        $aprvr_id      = $_SESSION['ERP_SESS_ID'] ?? 1;
        $msg           = $remarks;
        $ip_address    = $_SERVER['REMOTE_ADDR'];
        $hold_days     = 0;
        $history_date  = date('Y-m-d H:i:s');
        $hold_end_date = '0000-00-00';
        $history_remarks = 'Created';
        $aprvl_status  = 1;
        $group_id      = 1;

        mysqli_stmt_bind_param(
            $history_stmt,
            "iiississsii",
            $inserted_id,
            $aprvl_stage,
            $aprvr_id,
            $msg,
            $ip_address,
            $hold_days,
            $history_date,
            $hold_end_date,
            $history_remarks,
            $aprvl_status,
            $group_id
        );

        if (mysqli_stmt_execute($history_stmt)) {
            ?>

            <script>
                Swal.fire({
                    title: 'Success!',
                    text: 'Record Inserted Successfully.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(function() {
                    window.location.href = 'mng_all_tds.php';
                });
            </script>

            <?php

        } else {

            echo "
            <script>
                Swal.fire(
                    'Error!',
                    'History Insert Failed',
                    'error'
                );
            </script>";
        }

        mysqli_stmt_close($history_stmt);

    } else {

        echo "
        <script>
            Swal.fire(
                'Error!',
                'Main Insert Failed',
                'error'
            );
        </script>";
    }

    mysqli_stmt_close($stmt);
    }
    }
}
?>
                </div>
            </div>
        </div>
        							
    <!-- //Body Ends Here -->    	
        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
    <?php require_once('../../footer.php'); ?>
    </div>
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../../js/startmin.js"></script>
    <!-- Search Select2  -->
    <script>
        $(document).ready(function() {
            $('#tds_type').select2({
                placeholder: "-- Select Sub Grouping Type --",
                allowClear: true,
                width: '100%'
            });
        });
    </script>
  </body>
</html>
 