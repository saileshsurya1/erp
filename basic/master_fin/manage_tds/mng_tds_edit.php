<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Super Admin Accessible ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit TDS : Suryam Group</title>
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
                <h4 class="alert-success fw-bolder p-3 text-center">Edit TDS Record
                    <span class="float-right list_icon">
                        <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading clearfix">
                <strong>Manage TDS Listing</strong>
            </div>
                <div class="panel-body">
                    <?php
                    // Check if ID is provided
                    if (!isset($_GET['id']) || empty($_GET['id'])) {
                        echo '<div class="alert alert-danger">No TDS record ID provided.</div>';
                        echo '<a href="mng_tds_listing.php" class="btn btn-primary">Back to Listing</a>';
                    } else {
                        $tds_id = $_GET['id'];
                        
                        // Handle form submission
                        if (isset($_POST['update_tds'])) {
                            $fin_grouping_subtype_id = $_POST['fin_grouping_subtype_id'];
                            $remarks = isset($_POST['remarks']) ? trim($_POST['remarks']) : '';
                            $stage = $_POST['stage'];
                            
                            // Handle file upload if new file is provided
                            $attachment = '';
                            if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
                                $file_name = $_FILES['attachment']['name'];
                                $file_tmp = $_FILES['attachment']['tmp_name'];
                                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                                
                                // Allowed extensions
                                $allowed_extensions = array('pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png');
                                
                                if (in_array($file_ext, $allowed_extensions)) {
                                    // Generate unique filename
                                    $new_file_name = 'tds_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                                    $upload_path = '../../uploads/tds/';
                                    
                                    // Create directory if it doesn't exist
                                    if (!file_exists($upload_path)) {
                                        mkdir($upload_path, 0777, true);
                                    }
                                    
                                    // Get old attachment to delete
                                    $old_file_query = "SELECT attachment FROM master_tds WHERE id = $tds_id";
                                    $old_file_result = mysqli_query($con, $old_file_query);
                                    $old_file_row = mysqli_fetch_assoc($old_file_result);
                                    
                                    if (move_uploaded_file($file_tmp, $upload_path . $new_file_name)) {
                                        $attachment = $new_file_name;
                                        
                                        // Delete old attachment file
                                        if (!empty($old_file_row['attachment'])) {
                                            $old_file_path = $upload_path . $old_file_row['attachment'];
                                            if (file_exists($old_file_path)) {
                                                unlink($old_file_path);
                                            }
                                        }
                                    }
                                }
                            }
                            
                            // Get subtypenm from fin_grouping_subtype
                            $subtype_query = "SELECT subtypenm FROM fin_grouping_subtype WHERE id = $fin_grouping_subtype_id";
                            $subtype_result = mysqli_query($con, $subtype_query);
                            $subtype_row = mysqli_fetch_assoc($subtype_result);
                            $subtypenm = $subtype_row['subtypenm'];
                            
                            // Update query
                            if (!empty($attachment)) {
                                // Update with new attachment
                                $update_query = "UPDATE master_tds SET fin_grouping_subtype_id = ?, subtypenm = ?, attachment = ?, remarks = ? WHERE id = ?";
                                $stmt = mysqli_prepare($con, $update_query);
                                mysqli_stmt_bind_param($stmt, "isssii", $fin_grouping_subtype_id, $subtypenm, $attachment, $remarks, $tds_id);
                            } else {
                                // Update without changing attachment
                                $update_query = "UPDATE master_tds SET fin_grouping_subtype_id = ?, subtypenm = ?, remarks = ? WHERE id = ?";
                                $stmt = mysqli_prepare($con, $update_query);
                                mysqli_stmt_bind_param($stmt, "issi", $fin_grouping_subtype_id, $subtypenm, $remarks, $tds_id);
                            }
                            
                            if (mysqli_stmt_execute($stmt)) {
                                echo '<script>
                                    Swal.fire({
                                        title: "Success",
                                        text: "TDS record has been updated successfully.",
                                        icon: "success",
                                        confirmButtonText: "OK"
                                    }).then(() => {
                                        window.location.href = "mng_all_tds.php";
                                    });
                                </script>';
                            } else {
                                echo '<script>
                                    Swal.fire({
                                        title: "Error",
                                        text: "Failed to update TDS record.",
                                        icon: "error",
                                        confirmButtonText: "OK"
                                    });
                                </script>';
                            }
                            mysqli_stmt_close($stmt);
                        }
                        
                        // Fetch current TDS record
                        $query = "SELECT mt.*, fgs.subtypenm as grouping_subtype_name
                                 FROM master_tds mt
                                 LEFT JOIN fin_grouping_subtype fgs ON mt.fin_grouping_subtype_id = fgs.id
                                 WHERE mt.id = $tds_id";
                        $result = mysqli_query($con, $query);
                        
                        if ($result && mysqli_num_rows($result) > 0) {
                            $row = mysqli_fetch_assoc($result);
                            ?>
                            <form method="post" action="" enctype="multipart/form-data">

    <!-- Row 1 -->
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="fin_grouping_subtype_id">Sub Grouping Type:</label>
                <select class="form-control select2" id="fin_grouping_subtype_id" name="fin_grouping_subtype_id" required>
                    <option value="">-- Select Sub Grouping Type --</option>

                    <?php
                    $subtype_query = "SELECT id, subtypenm FROM fin_grouping_subtype WHERE lnkwith = 'Indivisual'";
                    $subtype_result = mysqli_query($con, $subtype_query);

                    if ($subtype_result && mysqli_num_rows($subtype_result) > 0) {
                        while ($subtype_row = mysqli_fetch_assoc($subtype_result)) {
                            $selected = ($subtype_row['id'] == $row['fin_grouping_subtype_id']) ? 'selected' : '';

                            echo '<option value="' . $subtype_row['id'] . '" ' . $selected . '>'
                                . htmlspecialchars($subtype_row['subtypenm']) .
                                '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="attachment">Attachment:</label>
                <input type="file" class="form-control" id="attachment" name="attachment"
                    accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">

                <small class="text-muted" style="color: orange;">
                    Allowed formats: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG
                </small>

                <?php if (!empty($row['attachment'])): ?>
                    <br>
                    <small class="text-info">
                        Current:
                        <a href="../../uploads/tds/<?php echo $row['attachment']; ?>" target="_blank">
                            <i class="fa fa-file"></i> View Current File
                        </a>
                    </small>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Row 2 -->
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label for="remarks">Remarks:</label>
                <textarea class="form-control" id="remarks" name="remarks" rows="3"
                    placeholder="Enter any additional remarks..."><?php echo htmlspecialchars($row['remarks'] ?? ''); ?></textarea>
            </div>
        </div>
    </div>

    <!-- Buttons -->
    <div class="row">
        <div class="col-md-12 text-right">
            <button type="reset" class="btn btn-warning">
                <i class="fa fa-refresh"></i> Reset
            </button>

            <button type="submit" name="update_tds" class="btn btn-success">
                <i class="fa fa-save"></i> Update TDS Record
            </button>
        </div>
    </div>

</form>
                            <?php
                            
                        } else {
                            echo '<div class="alert alert-danger">TDS record not found.</div>';
                            echo '<a href="mng_tds_listing.php" class="btn btn-primary">Back to Listing</a>';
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
            $('#fin_grouping_subtype_id').select2({
                placeholder: "-- Select Sub Grouping Type --",
                allowClear: true,
                width: '100%'
            });
        });
    </script>

  </body>
</html>
