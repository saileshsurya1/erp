<?php 
require_once('../auth.php');
require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task List : Suryam Group</title>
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
    <!-- Datatable CSS -->
    <link href="../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">
    <link href="../css/dataTables/dataTables.responsive.css" rel="stylesheet">
     <!-- DataTables JavaScript -->
    <script src="../js/dataTables/jquery.dataTables.min.js"></script>
    <script src="../js/dataTables/dataTables.bootstrap.min.js"></script>
    <script src="https://phpcoder.tech/multiselect/js/jquery.multiselect.js"></script>

    <script type="text/javascript" src="https://cdn.datatables.net/tabletools/2.2.2/swf/copy_csv_xls_pdf.swf"></script>

    <link rel="stylesheet" href="https://phpcoder.tech/multiselect/css/jquery.multiselect.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
    <script>
    $(document).ready( function () {
        $('.js-example-basic-multiple').select2();   
        $('.taskTable').DataTable({
        "aaSorting": [],
        fixedHeader: true,
        });
    });
    </script>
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
            <div class="col-lg-12 col-md-12 col-sm-12 p-0">
                <h4 class="page-header alert-success p-3 mb-2">All Task</h4>
            </div>
        </div>
        <?php
        if (isset($_GET['msg'])) {
        $msg = $_GET['msg'];?>
        <p style="font-size:20px;color:red;"><?php echo $msg; ?></p>
       <?php } ?>
        <div class="row">
            <div class="col-lg-2 p-0"><a href="add_task.php" class="page-header btn btn-md btn-success">Add Task</a></div>
        </div>
        <div class="row">
            <div class="panel tabbed-panel panel-info">
            <form action="" method="POST">
                <div class="panel-heading clearfix p-2 bg-info">
                    <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                    <ul class="nav nav-tabs">
                        <li class="active"><a data-toggle="tab" href="#tab12" onclick="myFunction('12')">ALL</a></li>
                        <li><a data-toggle="tab" href="#tab11" onclick="myFunction('11')">MY TO DO</a></li>
                        <li><a data-toggle="tab" href="#tab0" onclick="myFunction('0')">TO DO</a></li>
                        <li><a data-toggle="tab" href="#tab2" onclick="myFunction('2')">INPROGRESS</a></li>
                        <li><a data-toggle="tab" href="#tab3" onclick="myFunction('3')">HOLD</a></li>
                        <li><a data-toggle="tab" href="#tab4" onclick="myFunction('4')">CONFIRMATION PENDING</a></li>
                        <li><a data-toggle="tab" href="#tab1" onclick="myFunction('1')">DONE</a></li>
                    </ul>
                </div>
                <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                     <div class="list_icon text-right mr-1">
                        <input type="hidden" id="tabValue" value="">
                        <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel" id="excelbtn"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                     </div>
                </div>
            </div>
                    <div class="tab-content">
                        <div class="row">
                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                <label for="emp_id">From Date</label>
                                <input type="date" name="from_date" id="from_date" class="form-control">
                                <input type="hidden" name="tabid" id="tabid" value="">
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group" id="mytodosearch">
                                <label for="emp_id">To Date</label>
                                <input type="date" name="to_date" id="to_date" class="form-control" onchange="myFunction();">
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                <label for="assignee">Assignee</label>
                                <select class="js-example-basic-multiple form-control" id="assigned_to" multiple="multiple" required onchange="myFunction();">
                                    <option value="">Select</option>
                                    <?php
                                    $employee = mysqli_query($con, "SELECT b.id as empId,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=1 AND b.status='1'");
                                    while($result = mysqli_fetch_object($employee)) {
                                    ?>
                                    <option value="<?php echo $result->empId; ?>"><?php echo $result->fullname; ?></option>
                                    <?php } ?>
                                </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                <label for="reporter">Reporter</label>
                                <select class="js-example-basic-multiple form-control" id="reporter" multiple="multiple" required onchange="myFunction();">
                                    <option value="">Select</option>
                                    <?php
                                    $employee = mysqli_query($con, "SELECT b.id as empId,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=1 AND b.status='1'");
                                    while($result = mysqli_fetch_object($employee)) {
                                    ?>
                                    <option value="<?php echo $result->empId; ?>"><?php echo $result->fullname; ?></option>
                                    <?php } ?>
                                </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                <label for="task_type">Task Type</label>
                                    <select name="task_type" id="task_type" class="form-control" onchange="myFunction();">
                                        <option value="">Select</option>
                                        <option value="1">New</option>
                                        <option value="2">Modification</option>
                                        <option value="3">Rectification</option>
                                    </select>
                                </div>
                            </div>
                            <a href="task_list.php" type="button" class="btn btn-info mt-2"><span class = "glyphicon glyphicon-refresh"><span></a>
                        </div>
                        </form>
                        <!-- Start Fetch All Task -->
                        <div id="resultDetails"></div>
                        <!-- End Fetch All Task -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php require_once('../footer.php'); ?>
<script src="js/it_development.js"></script>
<script src="../js/metisMenu.min.js"></script>
<script src="../js/startmin.js"></script>
<script>
//     $(document).ready(function() {
//    $('#excelbtn').click(function(){
//       $("#taskTable").table2excel({
//          filename: "task_list_excel",
//          extend: 'csv'
//       });
//    });
// });
</script>
</body>
</html>