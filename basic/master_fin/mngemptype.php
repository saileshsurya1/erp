<?php
require_once('../auth.php');
require_once('../config.php');
require_once('../approvalmatrixfunction.php');

// Sreedhar Added New 15-09-2026
require_once('../finance/dbFunctions.php');
$db = new Dbfunctions($con);
$subgroupid = getSubtypeIds($con, 'mstr_emp');
$subgrpindiId = explode(',', $subgroupid);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Employee Type: Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <link href="../css/timeline.css" rel="stylesheet">
    <link href="../css/morris.css" rel="stylesheet">
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link rel="shortcut icon" href="../images/favicon.png" />

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <link href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css">

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js" type="text/javascript"></script>

    <!-- Excel -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js" type="text/javascript"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js" type="text/javascript"></script>

    <!-- PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js" type="text/javascript"></script>

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">

    <!-- Clock -->
    <script src="../js/clock.js" type="text/javascript"></script>

    <script>
        $(document).ready(function() {
            startclock();

            $('#dlrtbl').DataTable({
                "pagingType": "simple_numbers",
                "dom": 'Bfrtip',
                "buttons": [
                    {
                        extend: 'excelHtml5',
                        text: '<i class="fa fa-file-excel-o"></i> Excel',
                        title: 'Manage Employee Type',
                        filename: 'Manage_Employee_Type',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5]
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fa fa-file-pdf-o"></i> PDF',
                        title: 'Manage Employee Type',
                        filename: 'Manage_Employee_Type',
                        orientation: 'landscape',
                        pageSize: 'A4',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5]
                        },
                        customize: function(doc) {
                            doc.defaultStyle.fontSize = 8;
                            doc.styles.tableHeader.fontSize = 9;
                            doc.styles.tableHeader.bold = true;
                            doc.styles.title.fontSize = 14;
                            doc.styles.title.bold = true;
                            doc.styles.title.alignment = 'center';

                            if (doc.content[1] && doc.content[1].table) {
                                doc.content[1].table.widths = ['7%', '20%', '16%', '20%', '20%', '17%'];
                            }
                        }
                    }
                ]
            });
        });
    </script>
</head>

<body>
    <div id="wrapper">

        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); ?>
            <?php require_once('../menu.php'); ?>
        </nav>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header">Manage Employee Type</h4>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">

                        <div class="panel-heading" style="height: 40px;">
                            <div class="col-lg-12">
                                <button onClick='javascript:location.href="empcatgry.php"' class="btn btn-success btn-xs" style="font-weight: bold;">Add Employee Type</button>
                            </div>
                        </div>

                        <div class="panel-body">
                            <div class="table-responsive">
                                <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                                    <thead>
                                        <tr>
                                            <th>Slno</th>
                                            <th>Employee Name</th>
                                            <th>Type of Employee</th>
                                            <th>Project Co-ordinator</th>
                                            <th>Department Head</th>
                                            <th>Created By</th>
                                            <th>Operations</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $result = mysqli_query($con, "SELECT * FROM `mstr_emp_type` WHERE `status`='1' ORDER BY `id` DESC");
                                        $total_results = mysqli_num_rows($result);
                                        $st = 1;

                                        while ($fetch = mysqli_fetch_object($result)) {
                                        ?>
                                            <tr>
                                                <td align="center"><?php echo $st; ?></td>

                                                <?php
                                                $empname = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->emp_id'");
                                                $fetchempname = mysqli_fetch_object($empname);

                                                // Sreedhar Added New 15-09-2026
                                                $Fullname = $db->getGroupingSubtypeName($subgrpindiId['0'], $fetch->emp_id);
                                                if ($Fullname == '') $Fullname = $fetchempname->fullname;
                                                ?>

                                                <td align="center"><?php echo $Fullname; ?></td>

                                                <td align="center">
                                                    <?php
                                                    if ($fetch->emp_type == '0') {
                                                        $emp_type = "Site Employee";
                                                    } else {
                                                        $emp_type = "Office Employee";
                                                    }
                                                    echo $emp_type;
                                                    ?>
                                                </td>

                                                <?php
                                                if ($fetch->prj_co != 0) {
                                                    $prj_co = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->prj_co'");
                                                    $fetchprj_co = mysqli_fetch_object($prj_co);
                                                    $Fullname = $db->getGroupingSubtypeName($subgrpindiId['0'], $fetch->prj_co);
                                                    if ($Fullname == '') $Fullname = $fetchprj_co->fullname;
                                                } else {
                                                    $Fullname = 'NA';
                                                }
                                                ?>

                                                <td align="center"><?php echo $Fullname; ?></td>

                                                <?php
                                                $dept_head = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->dept_head'");
                                                $fetchdept_head = mysqli_fetch_object($dept_head);

                                                // Sreedhar Added New 15-09-2026
                                                $Fullname = $db->getGroupingSubtypeName($subgrpindiId['0'], $fetch->dept_head);
                                                if ($Fullname == '') $Fullname = $fetchdept_head->fullname;
                                                ?>

                                                <td align="center"><?php echo $Fullname; ?></td>

                                                <?php
                                                $created_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->created_by'");
                                                $fetchcreated_by = mysqli_fetch_object($created_by);

                                                // Sreedhar Added New 15-09-2026
                                                $Fullname = $db->getGroupingSubtypeName($subgrpindiId['0'], $fetch->created_by);
                                                if ($Fullname == '') $Fullname = $fetchcreated_by->fullname;
                                                ?>

                                                <td align="center"><?php echo $Fullname; ?></td>

                                                <th class="text-center">
                                                    <a href="empcatgry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                </th>
                                            </tr>
                                        <?php
                                            $st++;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <?php require_once('../footer.php'); ?>

    </div>

    <script src="../js/metisMenu.min.js"></script>
    <script src="../js/startmin.js"></script>
</body>

</html>