<?php 
require_once('../auth.php');
require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Admin : Suryam Group</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <link href="../css/timeline.css" rel="stylesheet">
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
    <link href='//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css' rel='stylesheet' type='text/css'>
    <!-- jQuery Library -->
    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> -->
    <!-- Datatable JS -->
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <link href="../css/startmin.css" rel="stylesheet">


   <!---link for csv and excel sheet download for this page------>
   <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
   <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
   <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
   <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
   <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
   <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
   <!---------------------------------------------------------------->
    
    <script>
        $(document).ready( function () {   
            $('#adminTable').DataTable({
            "aaSorting": []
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
            <div class="col-lg-12 col-md-12 col-sm-12">
                <h4 class="page-header alert-success p-3 mb-2">Task Admin Master List</h4>
            </div>
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 pull-right">
                <form method="post" class="form-inline" action="task_listreport.php"> 
                    <input type="submit" name="task_admin_mstr_list_report" value="Download Excel" class="btn btn-warning btn-xs" style="float:right;margin:5px;"> 
                </form> 
            </div>
        </div>
        <div class="row">
            <div class="col-lg-2"><a href="add_task_admin_master.php" class="btn btn-info float-right page-header">Add Task Admin Master</a></div>
        </div>
        <div class="row">
            <div class="col-12 table-responsive">
                <table id='adminTable' class='display dataTable'>
                    <thead>
                    <tr>
                        <th>Sl.No.</th>
                        <th>Admin</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        $query = mysqli_query($con, "SELECT i.*,e.fullname FROM it_dev_task_admin_master as i LEFT JOIN mstr_emp as e on e.id = i.emp_id");
                        while ($res = mysqli_fetch_object($query)) {
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $res->fullname; ?></td>
                            <td><input type="submit" class="btn btn-primary adminDelete" value="Delete" name="adminDelete" data-id="<?php echo $res->id; ?>"></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php require_once('../footer.php'); ?>
<script src="js/it_development.js"></script>
<script src="../js/metisMenu.min.js"></script>
<script src="../js/startmin.js"></script>
</body>
</html>