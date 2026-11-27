<?php
require_once('../auth.php');
require_once('../authadmin.php');
require_once('../config.php');
require_once('../approvalmatrixfunction.php');

// Sreedhar Added New 15-09-2026
require_once('../finance/dbFunctions.php');
$db = new Dbfunctions($con);
$subgroupid = getSubtypeIds($con,'mstr_emp');
$subgrpindiId = explode(',', $subgroupid);

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);


if (isset($_POST['add'])) // Add query
{
    $empname = mysqli_real_escape_string($con, $_POST['empname'] ?? '');
    $emptyp = mysqli_real_escape_string($con, $_POST['emptyp'] ?? '');
    $loginid = $_SESSION['ERP_SESS_ID'];
    $depthed = mysqli_real_escape_string($con, $_POST['depthed'] ?? '');

    if ($emptyp == 0) {
        $procodintr = mysqli_real_escape_string($con, $_POST['procodintr'] ?? '');
    } else {
        $procodintr = 0;
    }

    $checkEmp = mysqli_query($con, "SELECT id FROM `mstr_emp_type` WHERE `emp_id` = '$empname' LIMIT 1");

    if ($checkEmp && mysqli_num_rows($checkEmp) > 0) {
        $msg = "Failed !!! This Employee Type Already Added!!!";
    } else {
        $sql = mysqli_query($con, "INSERT INTO `mstr_emp_type` (`emp_id`, `emp_type`, `prj_co`, `dept_head`, `created_by`, `created_on`) VALUES ('$empname', '$emptyp', '$procodintr', '$depthed', '$loginid', NOW())");

        if ($sql) {
            $msg = "Employee type Added Successfully.";
        } else {
            $msg = "Failed !!! This Employee Type Already Added!!! Error !!!";
        }
    }
}

if (isset($_POST['update'])) // Update query
{
    $id = $_GET['id'] ?? '';
    $emptyp = mysqli_real_escape_string($con, $_POST['emptyp'] ?? '');
    $loginid = $_SESSION['ERP_SESS_ID'];
    $depthed = mysqli_real_escape_string($con, $_POST['depthed'] ?? '');

    if ($emptyp == 0) {
        $procodintr = mysqli_real_escape_string($con, $_POST['procodintr'] ?? '');
    } else {
        $procodintr = 0;
    }

    $sql = mysqli_query($con, "UPDATE `mstr_emp_type` SET `emp_type` = '$emptyp', `prj_co` = '$procodintr', `dept_head` = '$depthed' WHERE `id` = '$id'");

    if ($sql) {
        $msg = "Employee type Updated Successfully.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo isset($_GET['id']) ? "Update Sub-Project :" : "Add Sub-Project :"; ?> : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>

    <link rel="shortcut icon" href="../images/favicon.png" />

    <!-- Used For Auto Typing Search -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous">

    <!-- Clock -->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!-- //Clock -->

    <script>
        $(document).ready(function() {
            startclock();
        });
    </script>

    <script type="text/javascript">
        $(function() {
            $("#emptyp").change(function() {
                if ($(this).val() == '0') {
                    $("#prco").show();
                } else {
                    $("#prco").hide();
                }
            });
        });
    </script>

    <script>
        // Form Validation
        $(document).ready(function() {
            $("#subprjsbmt").click(function() {
                var empname = $("#empname").val();
                var emptyp = $("#emptyp").val();
                var procodintr = $("#procodintr").val();
                var depthed = $("#depthed").val();
                var purpose = $("#purpose").val();

                if (empname == -1) {
                    $('#emptyp,#procodintr,#depthed').css("border", "1px solid #D3D3D3");
                    $('#empname').css("border", "2px solid #ec1313");
                    alert("Please Choose Employee Name");
                    $('#empname').focus();
                    return false;
                } else if (emptyp == -1) {
                    $('#empname').css("border", "1px solid #D3D3D3");
                    $('#emptyp').css("border", "2px solid #ec1313");
                    alert("Please Choose Employee Type");
                    $('#emptyp').focus();
                    return false;
                } else if (emptyp == 0) {
                    if (procodintr == -1) {
                        $('#empname,#emptyp').css("border", "1px solid #D3D3D3");
                        $('#procodintr').css("border", "2px solid #ec1313");
                        alert("Please Choose Project Co-ordinator");
                        $('#procodintr').focus();
                        return false;
                    }
                }

                if (depthed == -1) {
                    $('#empname,#emptyp,#procodintr').css("border", "1px solid #D3D3D3");
                    $('#depthed').css("border", "2px solid #ec1313");
                    alert("Please Choose Department Head");
                    $('#depthed').focus();
                    return false;
                } else {
                    return true;
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#empname,#depthed,#procodintr').selectize({
                sortField: 'text'
            });
        });
    </script>
</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background: #2e5f77;">
            <?php
            require_once('../header.php');
            require_once('../menu.php');
            ?>
        </nav>

        <div id="page-wrapper">

            <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header">Add Employee Type</h4>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->

            <div class="row">
                <!-- Body Starts Here -->

                <span style="float:right;">
                    <?php if (isset($msg)) { ?>
                        <button onClick="javascript:history.go(-2)" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                    <?php } else { ?>
                        <button onClick="javascript:history.go(-1)" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                    <?php } ?>
                </span>

                <?php if (isset($msg)) {
                    echo "<i style=color:#33D15B;>" . $msg . "</i>";
                } ?>

                <form name="form" method="post" class="forms-sample">
                    <fieldset>
                        <legend>
                            <h5><b>&nbsp;</b></h5>
                        </legend>

                        <?php
                        if (isset($_GET['id'])) {
                            $id = $_GET['id'];
                            $emptype = mysqli_query($con, "SELECT * FROM `mstr_emp_type` WHERE id='$id'");
                            $emptypedata = mysqli_fetch_object($emptype);
                        }

                        $emp = "SELECT * FROM `mstr_emp` WHERE status='1'";
                        ?>

                        <div class="col-lg-12">

                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="empname">Employee Name</label>

                                    <select id="empname" name="empname" class="form-control">
                                        <?php if (isset($_GET['id'])) {
                                            $emp_id = $emptypedata->emp_id;
                                            $empid = mysqli_query($con, "SELECT fullname,id FROM `mstr_emp` WHERE id='$emp_id'");
                                            $emp_iddata = mysqli_fetch_object($empid);

                                            if ($emp_iddata) {
                                                // Sreedhar Added New 15-09-2026
                                                $Fullname = $db->getGroupingSubtypeName($subgrpindiId['0'], $emp_iddata->id);
                                                if ($Fullname == '') {
                                                    $Fullname = $emp_iddata->fullname;
                                                }
                                        ?>
                                                <option value="<?php echo $emp_iddata->id; ?>"><?php echo $Fullname; ?></option>
                                            <?php
                                            }
                                        } else {
                                            ?>
                                            <option value="-1">--Choose Employee Name--</option>

                                            <?php
                                            $empdata = mysqli_query($con, $emp);

                                            while ($empdatashow = mysqli_fetch_object($empdata)) {
                                                // Sreedhar Added New 15-09-2026
                                                $Fullname = $db->getGroupingSubtypeName($subgrpindiId['0'], $empdatashow->id);
                                                if ($Fullname == '') {
                                                    $Fullname = $empdatashow->fullname;
                                                }
                                            ?>
                                                <option value="<?php echo $empdatashow->id; ?>"><?php echo $Fullname; ?></option>
                                            <?php } ?>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>


                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="emptyp">Type of Employee</label>

                                    <select id="emptyp" name="emptyp" class="form-control">
                                        <?php if (isset($_GET['id'])) {
                                            $emp_type = $emptypedata->emp_type;

                                            if ($emp_type == "0") {
                                        ?>
                                                <option value="0">Site / Project Employee</option>
                                            <?php } else { ?>
                                                <option value="1">Office Employee</option>
                                        <?php }
                                        } ?>

                                        <option value="-1">--Choose Employee Type--</option>
                                        <option value="0">Site / Project Employee</option>
                                        <option value="1">Office Employee</option>
                                    </select>
                                </div>
                            </div>


                            <?php if (isset($_GET['id']) && $emp_type == "0") { ?>
                                <div class="col-lg-3" id="prco">
                                <?php } else { ?>
                                    <div class="col-lg-3" id="prco" style="display:none;">
                                    <?php } ?>

                                    <div class="form-group">
                                        <label for="procodintr">Project Co-ordinator</label>

                                        <select id="procodintr" name="procodintr" class="form-control">

                                            <?php if (isset($_GET['id'])) {
                                                $prj_co = $emptypedata->prj_co;

                                                if ($prj_co != 0) {
                                                    $prj_co = mysqli_query($con, "SELECT fullname,id FROM `mstr_emp` WHERE id='$prj_co'");
                                                    $prj_codata = mysqli_fetch_object($prj_co);

                                                    if ($prj_codata) {
                                                        // Sreedhar Added New 15-09-2026
                                                        $Fullname = $db->getGroupingSubtypeName($subgrpindiId['0'], $prj_codata->id);
                                                        if ($Fullname == '') {
                                                            $Fullname = $prj_codata->fullname;
                                                        }
                                            ?>
                                                        <option value="<?php echo $prj_codata->id; ?>"><?php echo $Fullname; ?></option>
                                                    <?php
                                                    }
                                                } else {
                                                    ?>
                                                    <option value="-1">NA</option>
                                            <?php
                                                }
                                            } ?>

                                            <option value="-1">--Choose Project Co-ordinator--</option>

                                            <?php
                                            $empdata = mysqli_query($con, $emp);

                                            while ($empdatashow = mysqli_fetch_object($empdata)) {
                                                // Sreedhar Added New 15-09-2026
                                                $Fullname = $db->getGroupingSubtypeName($subgrpindiId['0'], $empdatashow->id);
                                                if ($Fullname == '') {
                                                    $Fullname = $empdatashow->fullname;
                                                }
                                            ?>
                                                <option value="<?php echo $empdatashow->id; ?>"><?php echo $Fullname; ?></option>
                                            <?php } ?>

                                        </select>
                                    </div>

                                    </div>


                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="depthed">Department Head</label>

                                            <select id="depthed" name="depthed" class="form-control">

                                                <?php if (isset($_GET['id'])) {
                                                    $dept_head = $emptypedata->dept_head;
                                                    $dept_head = mysqli_query($con, "SELECT fullname,id FROM `mstr_emp` WHERE id='$dept_head'");
                                                    $dept_headdata = mysqli_fetch_object($dept_head);

                                                    if ($dept_headdata) {
                                                        // Sreedhar Added New 15-09-2026
                                                        $Fullname = $db->getGroupingSubtypeName($subgrpindiId['0'], $dept_headdata->id);
                                                        if ($Fullname == '') {
                                                            $Fullname = $dept_headdata->fullname;
                                                        }
                                                ?>
                                                        <option value="<?php echo $dept_headdata->id; ?>"><?php echo $Fullname; ?></option>
                                                <?php
                                                    }
                                                } ?>

                                                <option value="-1">--Choose Department Head--</option>

                                                <?php
                                                $empdata = mysqli_query($con, $emp);

                                                while ($empdatashow = mysqli_fetch_object($empdata)) {
                                                    // Sreedhar Added New 15-09-2026
                                                    $Fullname = $db->getGroupingSubtypeName($subgrpindiId['0'], $empdatashow->id);
                                                    if ($Fullname == '') {
                                                        $Fullname = $empdatashow->fullname;
                                                    }
                                                ?>
                                                    <option value="<?php echo $empdatashow->id; ?>"><?php echo $Fullname; ?></option>
                                                <?php } ?>

                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            &nbsp;
                                        </div>
                                    </div>


                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input
                                                type="submit"
                                                name="<?php echo isset($_GET['id']) ? 'update' : 'add'; ?>"
                                                id="subprjsbmt"
                                                value="<?php echo isset($_GET['id']) ? 'UPDATE' : 'ADD'; ?>"
                                                class="btn btn-success mr-2"
                                                style="float:right;">
                                        </div>
                                    </div>

                                </div>
                    </fieldset>
                </form>

                <p style="padding-top:20px;">&nbsp;</p>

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

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

</body>

</html>