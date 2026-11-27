<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All Journal Expense List : Suryam Group</title>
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
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <link href="../../css/custom-menu.css" rel="stylesheet" type="text/css">
    <link href="../../css/responcive.css" rel="stylesheet" type="text/css">
    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!-- Data tables-->
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
        $(document).ready(function() {
            startclock();
        })
    </script>
    <script>
        $(document).ready(function() {
            //Pagination numbers
            $('#dlrtbl').DataTable({
                "pagingType": "simple_numbers"
            });
        });
    </script>
</head>

<body>
    <div id="wrapper">
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../../header.php'); // include Header Portion 
            ?>
            <?php require_once('../../menu.php'); // include Menu Portion 
            ?>
        </nav>
        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header">All Journal Expense List</h4>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading" style="height: 40px;">
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                                    <thead>
                                        <tr>
                                            <th>Slno</th>
                                            <th>Ref No.</th>
                                            <th>Expense date</th>
                                            <th>Expense Sheet Number</th>
                                            <th>Expense For</th>
                                            <th>Total Amount</th>
                                            <th>Created By</th>
                                            <th>Created On</th>
                                            <th>Operations</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $enteredid = $_SESSION['ERP_SESS_ID'];
                                        $result = mysqli_query($con, "SELECT * FROM `exp_journal_entry` WHERE `finl_aprvl`='2' AND `status`='1' ORDER BY `id` DESC");
                                        $total_results = mysqli_num_rows($result);
                                        $st = 1;
                                        while ($fetch = mysqli_fetch_object($result)) { ?>
                                            <tr>
                                                <td><?php echo $st; ?></td>
                                                <?php
                                                $empname = mysqli_query($con, "SELECT fullname from `mstr_emp` where id = '$fetch->entered_by' and status='1'");
                                                $fetchempname = mysqli_fetch_object($empname);  ?>
                                                <td><?php echo $fetch->ref_no; ?></td>
                                                <td><?php $dt = $fetch->dt;
                                                    echo $dt; ?></td>
                                                <td><?php echo $fetch->shtno; ?></td>
                                                <?php
                                                $qry = mysqli_query($con, "SELECT mstr_ref_id,fullname FROM mstr_emp WHERE id='$fetch->employee_name'");
                                                $res = mysqli_fetch_object($qry);
                                                if (mysqli_num_rows($qry) > 0) {
                                                    //$prj_co = "mstr_emp";  
                                                    $prj_co = $res->fullname;
                                                } else {
                                                    $qry = mysqli_query($con, "SELECT ref_id,emp_name FROM hr_employee_service_register WHERE id='$fetch->employee_name'");
                                                    $res = mysqli_fetch_object($qry);
                                                    $prj_co = $res->emp_name;
                                                }
                                                ?>
                                                <td><?php echo $prj_co; ?></td>
                                                <td>&#x20B9;<?php echo $fetch->total_amount; ?></td>
                                                <td><?php echo  $fetchempname->fullname;  ?></td>
                                                <td><?php $crtd = $fetch->created_on;
                                                    echo date('Y-m-d', strtotime($crtd)); ?></td>
                                                <th><a href="../JournalExpense/vwJournalExpenseEntry.php?id=<?php echo $fetch->id; ?>&prv=lst4" style="text-decoration:none;" class="btn btn-primary btn-xs" onclick="storeCurrentPageURL()"><b>View</b>
                                                </th>
                                            </tr>
                                        <?php $st++;
                                        }
                                        // Error Message For Record Not Found.
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.table-responsive -->
                        </div>
                        <!-- panel body ends-->
                    </div>
                </div>
            </div>
            <!-- /row ends here -->
        </div>
        <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
    </div>
    <!-- /#wrapper -->
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>
    <script src="../../js/custom-menu.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../../js/startmin.js"></script>
</body>
<script>
    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLJrnlPay', window.location.href);
    }
</script>

</html>