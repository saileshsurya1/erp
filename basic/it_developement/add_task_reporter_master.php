<?php 
require_once('../auth.php');
require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Reporter : Suryam Group</title>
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
                <div class="col-lg-6"><h4 class="page-header">Create Reporter</h4></div>
                <div class="col-lg-6"><a href="task_reporter_master_list.php" class="btn btn-info float-right page-header">Reporter List</a></div>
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
                                    <label for="emp_id">Reporter</label>
                                    <select name="emp_id" id="emp_id" class="form-control">
                                        <option value="">Select</option>
                                        <?php
                                        $employee = mysqli_query($con, "SELECT e.fullname,e.id as empId FROM hr_employee_service_register as h left join mstr_emp as e  on h.emp_name = e.id left join hr_department as d on h.department_id = d.id where d.id = '1' and e.id != '0'");
                                        while($result = mysqli_fetch_object($employee)) {
                                        ?>
                                        <option value="<?php echo $result->empId; ?>"><?php echo $result->fullname; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12">
                               <input type="submit" name="addReporterSubmit" id="reporterSubmit" class="btn btn-primary" value="Submit">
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