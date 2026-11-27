<?php 
require_once('../auth.php');
require_once('../config.php');
date_default_timezone_set("Asia/Calcutta");
$taskiid = $_GET['id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>View Task : Suryam Group</title>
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
    <!-- select2 -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- select2 -->
    <script src="https://cdn.ckeditor.com/4.8.0/full-all/ckeditor.js"></script>
    <script>
    $(document).ready( function () {
        $('#activityTable').DataTable({
            "searching": false,
            "aoColumns": [
                { "sWidth": "100%" }, // 1st column width 
                { "sWidth": "100%" }, // 2nd column width 
                { "sWidth": "100%" }, // 3rd column width
                { "sWidth": "null" }, // 4rd column width
                { "sWidth": "null" }, // 5rd column width
            ]
        });
        $('#historyTable').DataTable({
            "searching": false,
            "aaSorting": [],
            "aoColumns": [
                { "sWidth": "50%" }, // 1st column width 
                { "sWidth": "100%" }, // 2nd column width 
                { "sWidth": "null" }, // 3rd column width
                { "sWidth": "null" }, // 4th column width
                { "sWidth": "null" }, // 5th column width
                { "sWidth": "100%" }, // 6th column width
            ]
        });
    });
    $(function(){
        var dtToday = new Date($("#exp_start_date").val());
        var month   = dtToday.getMonth() + 1;
        var day     = dtToday.getDate();
        var year    = dtToday.getFullYear();
        if(month < 10)
            month = '0' + month.toString();
        if(day < 10)
            day = '0' + day.toString();

        var maxDate = year + '-' + month + '-' + day;
        $('#exp_end_date').attr('min', maxDate);
    });

    $(function(){    
        $('.select2').select2();
    });
    </script>
    <style>
        table thead tr th.tr_slw {
        max-width: 30px !important;
    }
    </style>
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
                    <h4 class="page-header alert-success p-3 mb-2">View Task</h4>
                </div>
            </div>
            <div class="row update_msg"></div>
            <div class="row">
                <div class="col-lg-12"><a href="task_list.php" class="btn btn-warning float-right page-header">Back to List</a></div>
            </div>
            <div class="row">
                <fieldset>
                <?php
                    $query  = mysqli_query($con, "SELECT i.*,m.fullname,e.fullname as report,me.fullname as assignedto,me.id as empid  FROM it_dev_task_create as i LEFT JOIN mstr_emp as m on i.assigned_by = m.id LEFT JOIN mstr_emp as me on i.assigned_to = me.id LEFT JOIN mstr_emp as e on i.reporter = e.id WHERE i.id = '".$_GET['id']."'");
                    $res    = mysqli_fetch_object($query);
                    ?>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="serial">Task ID:</label>
                            <?php echo $res->task_id; ?>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="serial">Assigned By:</label>
                            <?php echo $res->fullname; ?>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="serial">Assigned On:</label>
                            <?php echo date('d-m-Y h:i A',time($res->created_on)); ?>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="serial">Assignee:</label>
                            <?php echo $res->assignedto; ?>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="serial">Reporter:</label>
                            <?php echo $res->report; ?>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="serial">Exp. Start Date:</label>
                            <?php 
                             if ($res->exp_start_date == '0000-00-00') {
                                echo '';
                             } else {
                                echo date("d-m-Y", strtotime($res->exp_start_date));
                             }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="serial">Exp. End Date:</label>
                            <?php 
                             if ($res->exp_end_date == '0000-00-00' || $res->exp_end_date == '') {
                                echo '';
                             } else {
                                echo date("d-m-Y", strtotime($res->exp_end_date));
                             }
                            ?>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="serial">Status:</label>
                            <?php 
                            $fetch_status       = mysqli_query($con, "SELECT * FROM it_dev_task_status WHERE status_no = '".$res->status."'");
                            $res_fetch_status   = mysqli_fetch_object($fetch_status);
                            ?>
                            <span style="color:<?php echo $res_fetch_status->color; ?>"><b><?php echo $res_fetch_status->status; ?></b></span>
                        </div>
                    </div>
                </fieldset>

                <!-- <form method="post" action="function.php" enctype="multipart/form-data"> -->
                    <input type="hidden" name="taskId" id="taskId" value="<?php echo $_GET['id']; ?>">
                    <fieldset>
                        <legend>
                            <h5><b>&nbsp;</b></h5>
                        </legend>
                        <div class="input_fields_wrap">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="title">Title</label>
                                        <input type="text" class="form-control" name="title" value="<?php echo $res->title; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="attachment">Attachment<span>
                                        <?php
                                        if (empty($res->attachment)) {
                                        ?>
                                       <span class="text-danger">  No Attachment</span>
                                        <?php } else { ?>
                                        <span id="updated-attachment"><a href="attachment/<?php echo $res->attachment; ?>" target="_blank"><?php echo $res->attachment; ?></a></span>
                                        <?php } ?>
                                        </span></label>
                                        <input type="file" class="form-control" name="attachment" id="attachment" value="">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="itemcode">Description:</label>
                                        <textarea name="description" id="description" class="form-control" rows="2"><?php echo $res->description; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="url">URL</label>
                                        <input type="text" class="form-control" name="url" id="url" value="<?php echo $res->url; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="update_task">Update Task</label>
                                        <input type="hidden" id="editTaskId">
                                        <textarea name="update_task" id="editor" class="form-control update_task" rows="2"></textarea>
                                        
                                        <!-- <textarea name="update_task" id="editor" cols="30" rows="10" class="update_task"></textarea> -->
                                        <p id="error-msg"></p>
                                    </div>
                                    <center><img src="loader.gif" height="100" id="img" width="100" style="display:none;"></center>
                                <input type="submit" name="updateAdminTask" id="updateTask" class="btn btn-info float-right" value="Update Task">
                                </div>
                                
                                <?php
                                $check_admin_query = mysqli_query($con, "SELECT emp_id FROM it_dev_task_admin_master WHERE emp_id = '".$_SESSION['ERP_SESS_ID']."'");
                                $res_admin = mysqli_num_rows($check_admin_query);

                                $check_reporter_query = mysqli_query($con, "SELECT reporter FROM it_dev_task_create WHERE id = '".$_GET['id']."'");
                                $res_reporter = mysqli_fetch_object($check_reporter_query);
                                $available_reporter = $res_reporter->reporter;
                                $login_emp = $_SESSION['ERP_SESS_ID'];
                                if ($available_reporter == "$login_emp" || $res_admin == "1") {
                                ?>
                                <div class="col-md-6 p-0">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="assigned_to">Assignee</label>
                                            <select name="assigned_to" id="assigned_to" class="form-control select2">
                                                <option value="">Select</option>
                                                <?php
                                                $employee = mysqli_query($con, "SELECT b.id,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=1 AND b.status='1'");
                                                while($res_employee = mysqli_fetch_object($employee)) {
                                                ?>
                                                <option value="<?php echo $res_employee->id; ?>" <?php if($res->empid == $res_employee->id) { echo "selected"; } ?>><?php echo $res_employee->fullname; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="reporter">Reporter</label>
                                            <select name="reporter" id="reporter" class="form-control select2">
                                                <?php
                                                $reporter = mysqli_query($con, "SELECT b.id,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=1 AND b.status='1'");
                                                while($res_reporter = mysqli_fetch_object($reporter)) {
                                                ?>
                                                <option value="<?php echo $res_reporter->id; ?>" <?php if($res->report == $res_reporter->fullname) { echo "selected"; } ?>><?php echo $res_reporter->fullname; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="exp_start_date">Exp Start Date</label>
                                            <input type="date" class="form-control" name="exp_start_date" id="exp_start_date" value="<?php echo $res->exp_start_date; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="exp_end_date">Exp End Date</label>
                                            <input type="date" class="form-control" name="exp_end_date" id="exp_end_date" value="<?php echo $res->exp_end_date; ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select name="status" id="status" class="form-control">
                                                <?php
                                                if ($res_admin == "1") {
                                                $status_query = mysqli_query($con, "SELECT * FROM it_dev_task_status");
                                                while ($status_res = mysqli_fetch_object($status_query)) {
                                                ?>
                                                    <option value="<?php echo $status_res->status_no; ?>" <?php if ($res->status == $status_res->status_no) { echo "selected"; } ?>><?php echo $status_res->status; ?></option>

                                                <?php } } else if ($available_reporter == "$login_emp") { ?>
                                                    <?php if ($res->status == '0') { ?>
                                                        <option value="0">TODO</option>
                                                        <option value="2">INPROGRESS</option>
                                                    <?php } elseif ($res->status == '2') { ?>
                                                        <option value="2">INPROGRESS</option>
                                                        <option value="3">HOLD</option>
                                                        <option value="4">DONE(Not Verified)</option>
                                                    <?php } elseif ($res->status == '3') { ?>
                                                        <option value="3">HOLD</option>
                                                        <option value="2">INPROGRESS</option>
                                                    <?php } } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <?php } ?>
                                </div>
                            </div>
                    </fieldset>
                <!-- </form> -->
            </div>
            <div class="row" style="margin-top: 5%;" id="scrolling">
                <div class="panel-group">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                            <a data-toggle="collapse" href="#collapse1">Activities</a>
                            </h4>
                        </div>
                        <div id="collapse1" class="panel-collapse collapse">
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table id="activityTable" class="table table-striped table-bordered table-hover">
                                        <thead class="bg-dark">
                                        <tr>
                                            <th class="tr_slw">Sl No</th>
                                            <th>Created</th>
                                            <th>Updated</th>
                                            <th>Message</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody class="activity_result_html">
                                            <?php
                                            $i = 1;

                                            $activity_query = mysqli_query($con, "SELECT a.*, em.fullname as createdby, emp.fullname as updatedby FROM it_dev_task_activities as a LEFT JOIN mstr_emp AS em ON em.id = a.created_by LEFT JOIN mstr_emp AS emp ON emp.id = a.updated_by WHERE a.task_id = '".$_GET['id']."' ORDER BY a.id DESC");
                                            while ($activity_res = mysqli_fetch_object($activity_query)) {
                                                if(empty($activity_res->updated_on) || $activity_res->updated_on == '0000-00-00 00:00:00') {
                                                    $updated_on = '';
                                                } else {
                                                    $updated_on   = date('d-m-Y h:i A',strtotime($activity_res->updated_on));
                                                }

                                                if(empty($activity_res->updatedby) || $activity_res->updatedby == '0') {
                                                    $updatedBy = '';
                                                } else {
                                                    $updatedBy   = $activity_res->updatedby;
                                                }
                                            ?>
                                            
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td><?php echo date('d-m-Y h:i A',strtotime($activity_res->date)); ?><br> <strong><?php echo $activity_res->createdby; ?></strong></td>
                                                <td><?php echo $updated_on; ?><br> <strong><?php echo $updatedBy; ?></strong></td>
                                                <td><?php echo $activity_res->update_task; ?></td>
                                                <td><i class="fa fa-edit taskEdit" style="font-size:14px;color:#c72121" data-id="<?php echo $activity_res->id; ?>"></i></td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                            <a data-toggle="collapse" data-parent="#accordion" href="#collapse2">History</a>
                            </h4>
                        </div>
                        <div id="collapse2" class="panel-collapse collapse">
                            <div class="panel-body p-0">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="table-responsive">
                                    <table id='historyTable' class='table table-striped table-bordered table-hover'>
                                        <thead class="bg-dark">
                                        <tr>
                                            <td>Sl No</td>
                                            <th>Date</th>
                                            <th>Field</th>
                                            <th>Previous</th>
                                            <th>Current</th>
                                            <th>Modified By</th>
                                        </tr>
                                        </thead>
                                        <tbody class="result_html">
                                        <?php
                                            $i = 1;
                                            $history_query = mysqli_query($con, "SELECT a.*,em.fullname as modifiedby
                                            FROM it_dev_task_history_new AS a 
                                            LEFT JOIN mstr_emp AS em ON em.id = a.modify_by 
                                            WHERE a.task_id = '".$_GET['id']."'");
                                            while ($history_res = mysqli_fetch_object($history_query)) {
                                        ?>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td><?php echo date("d-m-Y h:i A", strtotime($history_res->date)); ?></td>
                                                <td><?php echo $history_res->field; ?></td>
                                                <td><?php echo $history_res->previous_value; ?></td>
                                                <td><?php echo $history_res->current_value; ?></td>
                                                <td><?php echo $history_res->modifiedby; ?></td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div> 
            </div> 
        </div> 
    </div>
    <?php require_once('../footer.php'); ?>
    <script src="js/it_development.js"></script>
    <script src="../js/metisMenu.min.js"></script>
    <script src="../js/startmin.js"></script>
</body>
</html>