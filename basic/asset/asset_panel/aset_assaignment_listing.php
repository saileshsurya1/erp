<?php 
    require_once('../../auth.php');
    require_once('../../config.php');
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Manage Asset Stock Item : Suryam Group</title>
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <link href="../../css/metisMenu.min.css" rel="stylesheet">
        <link href="../../css/timeline.css" rel="stylesheet">
        <link href="../../css/startmin.css" rel="stylesheet">
        <link href="../../css/custom-menu.css" rel="stylesheet" type="text/css">
        <link href="../../css/responcive.css" rel="stylesheet" type="text/css">
        <link href="../../css/morris.css" rel="stylesheet">
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <script src="../../js/jquery.min.js"></script>
        <script src="../../js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="../../images/favicon.png" />
        <script src="../../js/clock.js" type="text/javascript"></script>
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- Datatable CSS -->
        <link href="../../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">
        <link href="../../css/dataTables/dataTables.responsive.css" rel="stylesheet">
        <!-- DataTables JavaScript -->
        <script src="../../js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../../js/dataTables/dataTables.bootstrap.min.js"></script>
        <script>
        $(document).ready(function() { 
            $('.listTable').DataTable({
                "aaSorting": [],
                "aLengthMenu": [[25, 50, 75, -1], [25, 50, 75, "All"]],
                "iDisplayLength": 25
            });
            startclock ();
            $('#sdate, #tdate').datetimepicker({
                format:'YYYY-MM-DD',
                widgetPositioning:{
                    horizontal: 'auto',
                    vertical: 'bottom'
                }
            });
            /////
            $("#submitnm").click(function() {
                var sname = $("#spname").val();
                var choose = $("#select_search").val();
                if( choose =='') {
                    $('#select_search').css("border","2px solid #ec1313");
                    alert("Please provide field for search");
                    $('#select_search').focus();
                    return false;
                }

                if( sname =='') {
                    $('#spname').css("border","2px solid #ec1313");
                    alert("Please provide name for search");
                    $('#spname').focus();
                    return false;
                } else {
                    return true;
                }
            });
        });
        ///////
        function getPic() {
            var select_search = document.getElementById('select_search').value;
            if (select_search == 4 || select_search == 7) {
                showDate();
            } else {
                $.ajax({
                    url:"get_aprv_sts.php",
                    method:"POST",
                    data:{select_search:select_search},
                    success:function(result) {
                        $('#ldt').html(result);
                    }
                });
            }
        }
        //////
        function showDate() {
            $('#spname').datetimepicker({
                format:'YYYY-MM-DD',
                widgetPositioning:{
                    horizontal: 'auto',
                    vertical: 'bottom'
                }
            });
        }
        //////
        function closeDate(){
            $('#spname').datepicker({
                format: "YYYY-MM-DD"
            }).on('change', function(){
                $('.datepicker').hide();
            });
        }
        </script>
        <style>
        .btn-design {
            text-decoration:none;
            border: 1px solid #13706c;
        }
        </style>
    </head>
    <body>
        <div id="wrapper">
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               <?php 
                require_once('../../header.php'); 
                require_once('../../menu.php');
               ?>
            </nav>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <h4 class="page-header alert-success p-3 mb-2">Asset Item Management</h4>
                    </div>
                </div>
                <form name='search' method='POST'> 
                    <div class="row pt-2">
                        <div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading bg-info">
                                    <span>
                                        <?php 
                                        $login_id = $_SESSION['ERP_SESS_ID'];

                                        $aprvr_dept_qry = mysqli_query($con,"SELECT department_id FROM hr_employee_service_register WHERE `emp_name`='$login_id'");
                                        $aprvr_dept_id = mysqli_fetch_object($aprvr_dept_qry);

                                        $pend_data_qry = "SELECT z.*,k.* FROM hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id  AND z.department_id='$aprvr_dept_id->department_id' AND z.hierarchy_level='1'  ";
                                        $pend_data_row = mysqli_query($con,$pend_data_qry);
                                        if ($_SESSION['ERP_SESS_ID'] == 55 ) {
                                        ?>

                                        <input type="hidden" class="form-control" name="emp_id" id="emp_id" value="<?php echo $_SESSION['ERP_SESS_ID'];?>">

                                        <button type="button" onClick='javascript:location.href="aset_assaignment_listing.php"' class="btn btn-design active btn-info">All</button>
                                        <button type="button" onClick='javascript:location.href="stock_assaignment_pend.php"' class="btn btn-design">PENDING STOCK</button>
                                        <button type="button" onClick='javascript:location.href="stock_assaignment.php"' class="btn btn-design">ASSIGN STOCK</button>

                                        <?php } elseif ($_SESSION['ERP_SESS_ID'] == 84 ) { ?>

                                        <input type="hidden" class="form-control" name="emp_id" id="emp_id" value="<?php echo $_SESSION['ERP_SESS_ID'];?>">

                                        <button type="button" onClick='javascript:location.href="aset_assaignment_listing.php"' class="btn btn-design active btn-info">All</button>
                                        <button type="button" onClick='javascript:location.href="stock_assaignment_pend.php"' class="btn btn-design">PENDING STOCK</button>

                                        <?php } ?>
                                    </span>
                                    <span style="float:right;">
                                        
                                    </span>
                                </div>

                                <div class="panel-body">
                                    <div class="tab-content">
                                        <div class="row">
                                            <form name="text_search" method="GET"> 
                                                <div class="col-lg-3">
                                                    <select  name="select_search"  id="select_search" class="form-control" onchange="getPic()">
                                                        <option value>--select by search--</option>
                                                        <option value="1">Asset no</option>
                                                        <option value = "2">Serial no</option>
                                                        <option value = "3">Name of Asset</option>
                                                        <option value = "4">Date of purchase</option>
                                                        <option value="5">Current Location</option>
                                                        <option value="6">Used By</option>
                                                        <option value="7">From Date</option>
                                                        <option value="8"> Status</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-3" >
                                                    <div id="ldt">
                                                        <input type='text' name='spname' class="form-control" placeholder='Search Asset-Name'  id="spname" autocomplete="off" required="required">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2" >
                                                    <input type='submit' name="submitnm" id="submitnm" value='Search' class="btn btn-success btn-xs" >
                                                </div>
                                                <div class="col-lg-2">
                                                <?php if (isset($_POST['submitnm'])) {?>
                                                    <a href="aset_assaignment_listing.php" type="button" class="btn btn-primary"><span class ="glyphicon glyphicon-refresh"><span></a>
                                                <?php } ?>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover width-100 listTable" id="pend-data">
                                            <thead class="bg-dark"> 
                                                <tr> 
                                                    <th>Slno</th>
                                                    <th> Asset No</th>
                                                    <th>Serial No</th>
                                                    <th>Name Of Asset</th>
                                                    <th>Date Of Purchase</th>
                                                    <th> Current Location</th>
                                                    <th> Used By</th>
                                                    <th> From Date</th>
                                                    <th>Status</th>
                                                    <th id='operations'>Operations</th>
                                                </tr> 
                                            </thead> 
                                            <tbody>
                                                <?php
                                                if(isset($_POST['submitnm'])) {
                                                    $search = $_POST['select_search'];
                                                    if($search == 1) {
                                                        $spname = mysqli_real_escape_string($con,$_POST['spname']);
                                                        $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no  AND auto_serial='$spname' AND y.status = '1' GROUP BY x.auto_serial");
                                                    } else if($search == 2) {
                                                        $spname = mysqli_real_escape_string($con,$_POST['spname']);
                                                        $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND serial_no LIKE '%$spname%' AND y.status = '1' GROUP BY x.auto_serial");
                                                    } else if($search == 3) {
                                                        $spname = mysqli_real_escape_string($con,$_POST['spname']);
                                                        $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no  AND description LIKE '%$spname%' AND y.status = '1' GROUP BY x.auto_serial ");
                                                    } else if($search == 4) {
                                                        $spname = mysqli_real_escape_string($con,$_POST['spname']);
                                                        $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no  AND date_purchase LIKE '%$spname%' AND y.status = '1' GROUP BY x.auto_serial");
                                                    } else if($search == 5) {
                                                        $spname = mysqli_real_escape_string($con,$_POST['spname']);
                                                        $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.project_site LIKE '%$spname%' AND y.status = '1' GROUP BY x.auto_serial");
                                                    } else if($search == 6) {
                                                        $spname = mysqli_real_escape_string($con,$_POST['spname']);
                                                        $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.fullname LIKE '%$spname%' AND y.status = '1' GROUP BY x.auto_serial ");
                                                    } else if($search == 7) {
                                                        $spname = mysqli_real_escape_string($con,$_POST['spname']);

                                                        $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.assaign_dt LIKE '%$spname%' AND y.status = '1' GROUP BY x.auto_serial");
                                                    } else if($search == 8) {
                                                        $spname = mysqli_real_escape_string($con,$_POST['spname']);
                                                        $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.status LIKE '%$spname%'  GROUP BY x.auto_serial");
                                                    } else {
                                                        $spname = mysqli_real_escape_string($con,$_POST['spname']);
                                                        $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.status = '1' GROUP BY x.auto_serial LIKE '%$spname%' ");

                                                    }

                                                } else {
                                                    $login_id = $_SESSION['ERP_SESS_ID'];
                                                    $aprvr_dept_qry = mysqli_query($con,"SELECT department_id FROM hr_employee_service_register WHERE `emp_name`='$login_id'");
                                                    $aprvr_dept_id = mysqli_fetch_object($aprvr_dept_qry);

                                                    $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no GROUP BY x.auto_serial ORDER BY x.id DESC"); 
                                                    // $result = mysqli_query($con, "SELECT e.*,a.*,e.id as eid,a.id as aid FROM aset_stock_entry as e LEFT JOIN vw_aset_stock_assaignment as a on e.auto_serial = a.asset_no GROUP BY e.auto_serial ORDER BY e.id DESC");
                                                }
                                                    $i = '1';
                                                    while($fetch=mysqli_fetch_object($result)) {
                                                ?>
                                                <tr>  
                                                    <td><?php echo $i++; ?></td>
                                                    <td><?php echo $fetch->auto_serial ?></td>
                                                    <td><?php echo $fetch->serial_no; ?></td>
                                                    <td><?php echo $fetch->description; ?></td>
                                                    <td><?php echo $fetch->date_purchase; ?></td>
                                                        <?php
                                                        $serial = $fetch->auto_serial;
                                                        $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;

                                                        if (mysqli_num_rows($ass_data) > 0) {
                                                            while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                                        ?>

                                                    <td><?php echo $fetch_ass_data->project_site; ?></td>
                                                    <td><?php echo $fetch_ass_data->fullname; ?></td>
                                                    <td><?php echo $fetch_ass_data->assaign_dt; ?></td>
                                                    <td>
                                                        <?php 
                                                        if ($fetch->status == 1) {
                                                            echo 'Approved';
                                                        } elseif ($fetch->status == 0) {
                                                            echo 'Rejected';
                                                        } else {
                                                            echo 'Pending';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <a href="aset_stock_assaign_detail.php?aset_no=<?php echo $fetch->asset_no; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                                                        <?php 
                                                            $login_id = $_SESSION['ERP_SESS_ID'];
                                                            $aprvr_dept_qry = mysqli_query($con,"SELECT department_id FROM hr_employee_service_register WHERE `emp_name`='$login_id'");
                                                            $aprvr_dept_id = mysqli_fetch_object($aprvr_dept_qry);

                                                            $pend_data_qry = "SELECT z.*,k.* FROM hr_employee_service_register z, mstr_emp k WHERE z.ref_id = 0 AND z.emp_name = k.id  AND z.department_id='$aprvr_dept_id->department_id' AND z.hierarchy_level='1'  ";
                                                            $pend_data_row = mysqli_query($con,$pend_data_qry);
                                                            $pend_data_res = mysqli_fetch_object($pend_data_row);

                                                            if ($_SESSION['ERP_SESS_ID'] == 55) {
                                                        ?>
                                                        <a href="manage_assaignment.php?aset_no=<?php echo $fetch->asset_no; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Manage</b></a>
                                                        <?php } ?>
                                                    </td>
                                                    <?php
                                                            }
                                                        } else  {

                                                    ?>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td><?php echo $fetch->status; ?></td>
                                                    <td>
                                                        <a href="aset_stock_assaign_detail.php?aset_no=<?php echo $fetch->asset_no; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>

                                                        <?php  if ($_SESSION['ERP_SESS_ID'] == 55) { ?>

                                                        <a href="manage_assaignment.php?aset_no=<?php echo $fetch->asset_no; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Manage Assignment</b></a>
                                                        <?php } ?>
                                                    </td>
                                                    <?php } ?>                              
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>   
                    </div>
                </form>
            </div>
            <?php require_once('../../footer.php'); ?>
        </div>

        <script src="../../js/metisMenu.min.js"></script>
        <script src="../../js/startmin.js"></script>
        <script>
            $(document).ready(function() {
                $('#stckbtn').on('click',function() {
                    var emp_id = $('#emp_id').val();
                    $.ajax({
                        type:"POST",
                        url:"pr_stock_assaignment.php",
                        data:{emp_id:emp_id},
                        dataType:"JSON",
                        success:function(result) {
                            $('#pend-data tbody').html('');
                            if (emp_id == '84') {
                                for (var i=0; i<result.length; i++) {
                                    var row = $('<tr><td>'+result[i].id+ '</td><td>'+ result[i].auto_serial+ '</td><td>'+result[i].serial_no+'</td><td>' + result[i].description + '</td><td>' + result[i].date_purchase + '</td><td>' + result[i].project_site+'</td><td>'+result[i].fullname+'</td><td>'+result[i].assaign_dt+'</td><td>Pending</td><td>'+'<a href="aset_stock_assaign_detail_view.php?aset_no='+result[i].auto_serial+'"  style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a></td>'+'</tr>');
                                    $('#pend-data').append(row);
                                }
                            } else if(emp_id == '55') {
                                $('#operations').hide();
                                for (var i=0; i<result.length; i++) {
                                    var row = $('<tr><td>'+result[i].id+ '</td><td>'+ result[i].auto_serial+ '</td><td>'+result[i].serial_no+'</td><td>' + result[i].description + '</td><td>' + result[i].date_purchase + '</td><td>' + result[i].project_site+'</td><td>'+result[i].fullname+'</td><td>'+result[i].assaign_dt+'</td>'+'<td>Pending</td>'+'</tr>');
                                    $('#pend-data').append(row);
                                }
                            }
                        }
                    });
                });
            });
        </script>
    </body>
</html>

