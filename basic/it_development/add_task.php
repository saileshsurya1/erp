<?php 
require_once('../auth.php');
require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Task : Suryam Group</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <link href="../css/timeline.css" rel="stylesheet">
    <link href="../css/startmin.css" rel="stylesheet">
    <link href="../css/custom-menu.css" rel="stylesheet" type="text/css">
    <link href="../css/responsive.css" rel="stylesheet" type="text/css">
    <link href="../css/morris.css" rel="stylesheet">
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link href="css/it_development.css" rel="stylesheet" type="text/css">
    <script src="../js/jquery.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../images/favicon.png" />
    <script src="../js/clock.js" type="text/javascript"></script>
    <!-- select2 -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- select2 -->
</head>
<?php
$query = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '".$_SESSION['ERP_SESS_ID']."'");
$session_name = mysqli_fetch_object($query);
?>
<body>
    <div id="wrapper">
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php 
        require_once('../header.php'); 
        require_once('../menu.php'); 
        ?>
        </nav>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 p-0">
                    <h4 class="page-header alert-success p-3 mb-2">Add Task</h4>
                </div>
            </div>
            <?php if (isset($_GET['msg'])) {
                $msg = $_GET['msg'];?>
                <p style="font-size:20px;color:red;"><?php echo $msg; ?></p>
            <?php } ?>
            <div class="row">
                <div class="col-lg-12"><a href="task_list.php" class="btn btn-warning float-right page-header">Back to List</a></div>
            </div>
            <div class="row">
                <form method="post" action="function.php" enctype="multipart/form-data">
                    <fieldset>
                        <legend>
                            <h5><b>&nbsp;</b></h5>
                        </legend>
                        <div class="input_fields_wrap">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="created_on">Date</label>
                                    <input type="text" class="form-control" name="created_on" value="<?php echo date("d-m-Y"); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="assigned_by">Created By</label>
                                    <input type="text" class="form-control" value="<?php echo $session_name->fullname; ?>" readonly>
                                    <input type="hidden" class="form-control" name="assigned_by" value="<?php echo $session_name->id; ?>" >
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="summary">Title</label>
                                    <input type="text" class="form-control" name="title" id="titleadd" value="">
                                    <div id="title-error-msg" class="text-danger"></div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="itemcode">Description:</label>
                                    <textarea name="description" id="descriptionadd" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="attachment">Attachment</label>
                                    <input type="file" class="form-control" name="attachment" id="attachmentadd" value="">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="url">URL</label>
                                    <input type="url" class="form-control" name="url" id="urladd" value="">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="assigned_to">Assignee</label>
                                    <select name="assigned_to" id="assigned_to_add" class="form-control select2">
                                        <option value="">Select</option>
                                        <?php
                                        $employee = mysqli_query($con, "SELECT b.id,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=1 AND b.status='1' ORDER BY b.fullname ASC");
                                        while($res_employee = mysqli_fetch_object($employee)) {
                                        ?>
                                        <option value="<?php echo $res_employee->id; ?>" <?php if($session_name->id == $res_employee->id) { echo "selected"; } ?>><?php echo $res_employee->fullname; ?></option>
                                        <?php } ?>
                                    </select>
                                    <div id="assignee-error-msg" class="text-danger"></div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="reporter">Reporter</label>
                                    <select name="reporter" id="reporteradd" class="form-control select2">
                                        <option value="">Select</option>
                                        <?php
                                        $employee = mysqli_query($con, "SELECT b.id,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=1 AND b.status='1' ORDER BY b.fullname ASC");
                                        while($result = mysqli_fetch_object($employee)) {
                                        ?>
                                        <option value="<?php echo $result->id; ?>"><?php echo $result->fullname; ?></option>
                                        <?php } ?>
                                    </select>
                                    <div id="reporter-error-msg" class="text-danger"></div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="task_type">Task Type</label>
                                    <select name="task_type" id="task_type_add" class="form-control">
                                        <option value="">Select</option>
                                        <option value="1">New</option>
                                        <option value="2">Modification</option>
                                        <option value="3">Rectification</option>
                                    </select>
                                    <div id="task-error-msg" class="text-danger"></div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="exp_start_date">Exp. Start Date</label>
                                    <input type="date" class="form-control" name="exp_start_date" id="exp_start_date_add" value="">
                                    <div id="exp-start-date-error-msg" class="text-danger"></div>
                                </div>
                            </div>
                            <?php
                            $check_admin_query = mysqli_query($con, "SELECT emp_id FROM it_dev_task_admin_master WHERE emp_id = '".$_SESSION['ERP_SESS_ID']."'");
                            $res_admin = mysqli_num_rows($check_admin_query);
                            if ($res_admin == '1') {
                            ?>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="exp_end_date">Exp. End Date</label>
                                    <input type="date" class="form-control" name="exp_end_date" id="exp_end_date_add" value="">
                                    <div id="task-error-msg" class="text-danger"></div>
                                </div>
                            </div>
                            <?php } ?>
                            <div class="col-lg-12">
                               <input type="submit" name="submit" id="submit" class="btn btn-success float-right" value="Submit">
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>
            <?php require_once('../footer.php'); ?>
        </div>
        <script>
            $(function(){    
                $('.select2').select2();
            });
        </script>
        <script src="js/it_development.js"></script>
        <script src="../js/metisMenu.min.js"></script>
        <script src="../js/startmin.js"></script>
</body>
</html>