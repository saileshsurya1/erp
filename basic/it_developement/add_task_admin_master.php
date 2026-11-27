<?php 
require_once('../auth.php');
require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Admin : Suryam Group</title>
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
                <div class="col-lg-6">
                    <h4 class="page-header">Add Task Admin Master</h4>
                </div>
                <div class="col-lg-6">
                    <a href="task_admin_master_list.php" class="btn btn-info float-right page-header">Task Admin Master List</a>
                </div>
            </div>
            <div class="row">
                <form method="post" action="function.php" enctype="multipart/form-data">
                    <fieldset>
                        <legend>
                            <h5><b>&nbsp;</b></h5>
                        </legend>
                        <div class="input_fields_wrap">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="emp_id">Admin</label>
                                    <select name="emp_id" id="emp_id" class="form-control select2">
                                        <option value="">Select</option>
                                        <?php
                                        $employee = mysqli_query($con, "SELECT b.id,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=1 AND b.status='1' ORDER BY b.fullname ASC");
                                        while($result = mysqli_fetch_object($employee)) {
                                        ?>
                                        <option value="<?php echo $result->id; ?>"><?php echo $result->fullname; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12">
                               <input type="submit" name="addAdminSubmit" id="adminSubmit" class="btn btn-primary" value="Submit">
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
        <?php require_once('../footer.php'); ?>
        <script src="js/it_development.js"></script>
        <script src="../js/metisMenu.min.js"></script>
        <script src="../js/startmin.js"></script>
</body>
</html>