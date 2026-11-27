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
    <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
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
    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8"
        src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript" charset="utf8"
        src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- select2 -->
    <script src="https://cdn.ckeditor.com/4.8.0/full-all/ckeditor.js"></script>

   
    <script>
    $(function() {
        var dtToday = new Date($("#exp_start_date").val());
        var month = dtToday.getMonth() + 1;
        var day = dtToday.getDate();
        var year = dtToday.getFullYear();
        if (month < 10)
            month = '0' + month.toString();
        if (day < 10)
            day = '0' + day.toString();

        var maxDate = year + '-' + month + '-' + day;
        $('#exp_end_date').attr('min', maxDate);
    });

    $(function() {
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
    <?php include("loader.php"); ?>
    <div id="wrapper">
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php 
        require_once('../header.php'); 
        require_once('../menu.php'); 
        ?>
        </nav>
        <div id="page-wrapper">
            <div class="row pt-2">
                <div class="col-lg-10">
                    <h4 class="float-left"><b>Task Details <span class="update_msg m-1"></span></b></h4>
                </div>
                <div class="col-lg-2">
                    <a class="btn btn-primary float-right" href="task_list.php">Task List</a>
                </div>
            </div>
            <div class="row">
                <?php
                $query  = mysqli_query($con, "SELECT i.*,i.created_on as createddate,m.fullname,e.fullname as report,me.fullname as assignedto,me.id as empid  FROM it_dev_task_create as i LEFT JOIN mstr_emp as m on i.assigned_by = m.id LEFT JOIN mstr_emp as me on i.assigned_to = me.id LEFT JOIN mstr_emp as e on i.reporter = e.id WHERE i.id = '".$_GET['id']."'");
                $res    = mysqli_fetch_object($query);

                $check_admin_query = mysqli_query($con, "SELECT emp_id FROM it_dev_task_admin_master WHERE emp_id = '".$_SESSION['ERP_SESS_ID']."'");
                $res_admin = mysqli_num_rows($check_admin_query);

                $check_reporter_query = mysqli_query($con, "SELECT reporter FROM it_dev_task_create WHERE id = '".$_GET['id']."'");
                $res_reporter = mysqli_fetch_object($check_reporter_query);

                $available_reporter = $res_reporter->reporter;
                $login_emp = $_SESSION['ERP_SESS_ID'];
                ?>
                <input type="hidden" name="taskId" id="taskId" value="<?php echo $_GET['id']; ?>">
                <div class="input_fields_wrap">
                    <div class="row">
                        <div class="col-lg-9">
                            <div class="col-lg-12">
                                <div class="alert alert-success p-2">
                                    <p>
                                    <strong style="font-size: medium;" id="updated-title"><?php echo $res->title; ?></strong>
                                    <?php if ($available_reporter == "$login_emp" || $res_admin == "1") { ?>
                                    <i class="fa fa-edit float-right edit-title" style="font-size: 15px;color: #307bb1;"></i>
                                    <?php } ?>
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-12" id="hide-title">
                                <div class="form-group">
                                    <input type="text" name="task_title" id="edit_task_title" class="form-control" value="<?php echo $res->title; ?>">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="itemcode">Description:</label>
                                    <textarea name="description" id="description" class="form-control"
                                        rows="2"><?php echo $res->description; ?></textarea>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="panel panel-default">
                                    <div class="panel-heading clearfix">
                                        <a data-toggle="collapse" href="#collapse1" style="text-decoration: none;" class="pull-left">
                                            <h4 class="panel-title">Activities</h4>
                                        </a>
                                        <a data-toggle="collapse" href="#collapse1" style="text-decoration: none;" class="pull-right">
                                            <i class="fa-regular fa-angle-down fa-lg"></i>
                                        </a>
                                    </div>
                                    <?php
                                    $act = mysqli_query($con, "SELECT * FROM it_dev_task_activities WHERE task_id = '".$_GET['id']."'"); 
                                    ?>
                                    <div id="collapse1" class="panel-collapse collapse <?php echo (mysqli_num_rows($act) == '0') ? '' : 'in' ; ?>">
                                        <div class="panel-body">
                                            <div class="table-responsive"
                                                style="overflow-y: auto;overflow-x: hidden;max-height: 200px;overscroll-behavior: contain;">
                                                <table id="activityTable"
                                                    class="table table-striped table-bordered table-hover">
                                                    <tbody class="activity_result_html">
                                                        <?php
                                                        $i = 1;
                                                        $activity_query = mysqli_query($con, "SELECT a.*, em.fullname as createdby, emp.fullname as updatedby FROM it_dev_task_activities as a LEFT JOIN mstr_emp AS em ON em.id = a.created_by LEFT JOIN mstr_emp AS emp ON emp.id = a.updated_by WHERE a.task_id = '".$_GET['id']."' ORDER BY a.id DESC");
                                                        while ($activity_res = mysqli_fetch_object($activity_query)) {
                                                           
                                                        ?>
                                                        <tr>
                                                            <td>
                                                                <div class="row">
                                                                    <div class="col-md-11">
                                                                        <p align="justify"><b
                                                                                style="color:<?php echo ($activity_res->createdby == $res->assignedto) ? '' : 'orange'; ?>"><?php echo $activity_res->createdby; ?></b>
                                                                            created on <strong
                                                                                style="color:blue;"><?php echo date('d-m-Y h:i A',strtotime($activity_res->date)); ?></strong>
                                                                        </p>
                                                                        <p><?php echo $activity_res->update_task; ?></p>
                                                                    </div>
                                                                    <!-- <div class="col-md-1" align="right"><input type="button" value="Edit" class="btn btn-default btn-xs taskEdit" data-id="<?php //echo $activity_res->id; ?>"></div> -->
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="panel panel-default">
                                    <div class="panel-heading clearfix">
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse2" style="text-decoration:none;" class="pull-left">
                                            <h4 class="panel-title">History</h4>
                                        </a>
                                        <a data-toggle="collapse" href="#collapse2" style="text-decoration: none;" class="pull-right">
                                            <i class="fa-regular fa-angle-down fa-lg"></i>
                                        </a>

                                    </div>
                                    <div id="collapse2" class="panel-collapse collapse">
                                        <div class="panel-body p-0">
                                            <div class="col-lg-12 col-md-12 col-sm-12">
                                                <div class="table-responsive">
                                                    <table id='historyTable' class='table table-bordered table-hover'
                                                        style="margin-top: 15px;">
                                                        <tbody class="result_html">
                                                            <?php
                                                        $i = 1;
                                                        $history_query = mysqli_query($con, "SELECT a.*,em.fullname as modifiedby
                                                        FROM it_dev_task_history_new AS a 
                                                        LEFT JOIN mstr_emp AS em ON em.id = a.modify_by 
                                                        WHERE a.task_id = '".$_GET['id']."' order by id desc");
                                                        while ($history_res = mysqli_fetch_object($history_query)) {
                                                    ?>
                                                            <tr>
                                                                <td>
                                                                    <div class="row" style="padding-top:5px;">
                                                                        <div class="col-md-12">
                                                                            <p>
                                                                                <strong><?php echo $history_res->modifiedby; ?></strong>
                                                                                Changed the
                                                                                <strong><?php echo $history_res->field; ?></strong>
                                                                                on
                                                                                <strong><?php echo date("d-m-Y h:i A", strtotime($history_res->date)); ?></strong>
                                                                                <?php if($history_res->field!="Description"){ ?>
                                                                                from
                                                                                <strong><?php if($history_res->previous_value!='' && $history_res->previous_value!='0000-00-00')echo $history_res->previous_value;else echo"None"; ?></strong>
                                                                                to <strong
                                                                                    style="color:blue;"><?php echo $history_res->current_value; ?></strong>
                                                                                <?php } ?>
                                                                            </p>
                                                                        </div>
                                                                    </div>

                                                                </td>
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
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="update_task">Comments</label>
                                    <input type="hidden" id="editTaskId">
                                    <textarea name="update_task" id="editor" class="form-control update_task"
                                        rows="2"></textarea>
                                    <div id="error-msg"></div>
                                </div>
                                <div class="col-lg-10">
                                    <div class="col-md-12" id="errordiv" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="errormsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <input type="submit" name="updateAdminTask" id="updateTask"
                                        class="btn btn-info float-right" value="Update Task">
                                </div>
                                <div id="commnt"></div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <input type="text" class="form-control" readonly
                                        value="<?php echo $res->task_id; ?>" style="font-weight: 600;">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="serial">Status:</label>
                                    <?php if ($available_reporter == "$login_emp" || $res_admin == "1") { ?>
                                    <select name="status" id="status" class="form-control">
                                        <?php
                                            if ($res_admin == "1") {
                                            $status_query = mysqli_query($con, "SELECT * FROM it_dev_task_status");
                                            while ($status_res = mysqli_fetch_object($status_query)) {
                                            ?>
                                        <option value="<?php echo $status_res->status_no; ?>"
                                            <?php if ($res->status == $status_res->status_no) { echo "selected"; } ?>>
                                            <?php echo $status_res->status; ?></option>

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
                                    <?php } else { 
                                    $fetch_status       = mysqli_query($con, "SELECT * FROM it_dev_task_status WHERE status_no = '".$res->status."'");
                                    $res_fetch_status   = mysqli_fetch_object($fetch_status);
                                    ?>
                                    <input type="text" class="form-control" readonly
                                        value="<?php echo $res_fetch_status->status; ?>"
                                        style="font-weight: 600;color: <?php echo $res_fetch_status->color; ?>;">
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="serial">Type:</label>
                                    <input type="text" class="form-control" readonly
                                        value="<?php echo ($res->task_type == '1') ? 'New':(($res->task_type == '2') ? 'Modification':(($res->task_type == '3') ? 'Rectification':'false')); ?>">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="serial">Assignee:</label>
                                    <?php if ($available_reporter == "$login_emp" || $res_admin == "1") { ?>
                                    <select name="assigned_to" id="assigned_to" class="form-control select2">
                                        <option value="">Select</option>
                                        <?php
                                            $employee = mysqli_query($con, "SELECT b.id,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=1 AND b.status='1'");
                                            while($res_employee = mysqli_fetch_object($employee)) {
                                            ?>
                                        <option value="<?php echo $res_employee->id; ?>"
                                            <?php if($res->empid == $res_employee->id) { echo "selected"; } ?>>
                                            <?php echo $res_employee->fullname; ?></option>
                                        <?php } ?>
                                    </select>
                                    <?php } else { ?>
                                    <input type="text" class="form-control" readonly value="<?php echo $res->assignedto; ?>">
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="serial">Reporter:</label>
                                    <?php if ($available_reporter == "$login_emp" || $res_admin == "1") { ?>
                                    <select name="assigned_to" id="assigned_to" class="form-control select2">
                                        <option value="">Select</option>
                                        <?php
                                            $reporter = mysqli_query($con, "SELECT b.id,b.fullname FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=1 AND b.status='1'");
                                            while($res_reporter = mysqli_fetch_object($reporter)) {
                                            ?>
                                        <option value="<?php echo $res_reporter->id; ?>"
                                            <?php if($res->report == $res_reporter->fullname) { echo "selected"; } ?>>
                                            <?php echo $res_reporter->fullname; ?></option>
                                        <?php } ?>
                                    </select>
                                    <?php } else { ?>
                                    <input type="text" class="form-control" readonly
                                        value="<?php echo $res->report; ?>">
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="exp_start_date">Exp Start Date</label>
                                    <input type="date" class="form-control" name="exp_start_date" id="exp_start_date"
                                        value="<?php echo $res->exp_start_date; ?>"
                                        <?php echo ($available_reporter == "$login_emp" || $res_admin == "1") ? '' : 'readonly'; ?>>
                                    <p class="exp_start_date_error_msg text-danger"></p>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="exp_end_date">Exp End Date</label>
                                    <input type="date" class="form-control" name="exp_end_date" id="exp_end_date"
                                        value="<?php echo $res->exp_end_date; ?>"
                                        <?php echo ($available_reporter == "$login_emp" || $res_admin == "1") ? '' : 'readonly'; ?>>
                                    <p class="exp_end_date_error_msg text-danger"></p>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="exp_end_date">Start Date</label>
                                    <input type="date" class="form-control" name="start_date" id="start_date" value="<?php echo $res->start_date; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="exp_end_date">End Date</label>
                                    <input type="date" class="form-control" name="end_date" id="end_date" value="<?php echo $res->end_date; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="attachment">Attachment<span>
                                            <?php
                                    if (empty($res->attachment)) {
                                    ?>
                                            <span class="text-danger"> No Attachment</span>
                                            <?php } else { ?>
                                            <span id="updated-attachment"><a
                                                    href="attachment/<?php echo $res->attachment; ?>"
                                                    target="_blank"><?php echo $res->attachment; ?></a></span>
                                            <?php } ?>
                                        </span></label>
                                    <input type="file" class="form-control" name="attachment" id="attachment" value="">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="url">URL</label>
                                    <input type="text" class="form-control" name="url" id="url"
                                        value="<?php echo $res->url; ?>">
                                    <a href="<?php echo $res->url; ?>">URL Link</a>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="serial">Created By:</label>
                                    <input type="text" class="form-control" readonly
                                        value="<?php echo $res->fullname; ?>">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="serial">Created On:</label>
                                    <input type="text" class="form-control" readonly
                                        value="<?php echo date("d-m-Y h:i A", strtotime($res->createddate)); ?>">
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