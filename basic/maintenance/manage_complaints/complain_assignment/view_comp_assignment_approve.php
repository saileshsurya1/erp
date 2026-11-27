<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
include_once('../../../erp_reports/all_activity/function.php');
?>
<title>CMC Complaint Assignment Approve : Suryam Group</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Add libraries for Excel and PDF export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

<?php
$id = $_GET['id'];

$menulink_url = 'maintenance/manage_complaints/complain_assignment/approval_assignment.php';
$menuid = getMenuById($con, $menulink_url);
$sessionid = $_SESSION['ERP_SESS_ID'];

// Fetch main complaint assignment details
$query = mysqli_query($con, "SELECT 
                                x.*,
                                p.pname,
                                sp.spname,
                                e.fullname as assigned_emp,
                                c.fullname as created_by_name
                              FROM main_comp_assignment x
                              LEFT JOIN prj_project p ON x.prj_id = p.id
                              LEFT JOIN prj_subproject sp ON x.subprj_id = sp.id
                              LEFT JOIN mstr_emp e ON x.assign_to = e.id
                              LEFT JOIN mstr_emp c ON x.created_by = c.id
                              WHERE x.id = '$id'");

$fetchp = mysqli_fetch_object($query);

$prj_id = $fetchp->prj_id;
$subprj_id = $fetchp->subprj_id;
$pname = $fetchp->pname;
$spname = $fetchp->spname;
$assigned_emp = $fetchp->assigned_emp;
$created_by_name = $fetchp->created_by_name;
$created_on = date('d-m-Y H:i:s', strtotime($fetchp->created_on));
$approve_status = $fetchp->status;
$stage_no = $fetchp->apprv_stage;
$created_by = $fetchp->created_by;
$assign_to = $fetchp->assign_to;
$orgn_id = $fetchp->orgnist;
$ip_address = $_SERVER['REMOTE_ADDR'];
$message = $fetchp->message;
$deptid = getdeptid($con, $created_by);
?>

<div id="page-wrapper">
    <section class="top-sec">
       <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center" style="position: relative;">
                    CMC Complaint Assignment Approval View
                    <span class="float-right list_icon" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); display: flex; gap: 5px;">
                        <!-- Excel Button -->
                        <button onclick="downloadExcel()" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="bottom" title="Download Excel">
                            <i class="fa fa-file-excel fa-lg"></i>
                        </button>
                        <!-- PDF Button -->
                        <button onclick="downloadPDF()" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="bottom" title="Download PDF">
                            <i class="fa fa-file-pdf fa-lg"></i>
                        </button>
                        <!-- Back Button -->
                        <a href="#" onclick="javascript:location.href = document.referrer; return false;" class="btn btn-light btn-sm" data-toggle="tooltip" data-placement="bottom" title="Go Back">
                            <i class="fa-duotone fa-square-left fa-2xl"></i>
                        </a>
                    </span>
                </h4>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <fieldset>
                    <legend style="color: #5bc0de;">
                        <h5><b>Assignment Details:</b></h5>
                    </legend>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Unique Id:</strong></label>
                                <?php echo $id; ?>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Created On:</strong></label>
                                <?php echo $created_on; ?>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Report Submitted By:</strong></label>
                                <?php echo $created_by_name; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Project Name:</strong></label>
                                <?php echo $pname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Sub Project Name:</strong></label>
                                <?php echo $spname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Assigned To:</strong></label>
                                <?php echo $assigned_emp; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="serial"><strong>Remarks:</strong></label>
                                <?php echo $message; ?>
                            </div>
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>

        <!-- Approval Section Start -->
        <?php
        $histrytable = "main_comp_assignment_history";
        $history_fornid = "assign_id";
        $maintbl_id = $_GET['id'];
        $histry_apvlid = "approve_by";
        $histry_act_status = 'status';
        $histry_remrk = "remark";
        $stagenocol = "apvl_stage";
        $request_amount = '';
        $group_id_nm = "group_id";
        
        // Get group_id from history table
        $where = "$history_fornid = '$maintbl_id' ORDER BY `id` DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $histrytable, $where);

        $approver_dtls = checkbutton($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol, $orgn_id, $group_id_nm, $group_id);

        $approver = explode(',', $approver_dtls);
        $cntapprvrs = count($approver);

        if ($approve_status == 1) {
            $appr_code = "post";
        } else {
            $appr_code = "during";
        }

        $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

        $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
        
        $approver_query = mysqli_query($con, "SELECT `approve_by` FROM main_comp_assignment_history WHERE assign_id = '$id' AND status = '4' ORDER BY `approve_date` DESC LIMIT 1");
        $comp_approver = mysqli_fetch_object($approver_query);
        $approved_by = $comp_approver->approve_by;
        ?>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                <div class="panel panel-default">
                    <?php if (in_array($sessionid, $approver) && ($approve_status == 0 || $approve_status == 2 || $approve_status == 4)) { ?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <?php
                                    while ($fetch = mysqli_fetch_array($qry)) {
                                        if ($approve_status != 4 && $fetch['name'] != "Release") {
                                    ?>
                                            <a class="btn" href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                        <?php } else if ($fetch['name'] == "Release" && $approve_status == 4 && $approved_by == $sessionid) { ?>
                                            <a class="btn" href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-1">
                            <div class="tab-content p-0">
                                <?php
                                $qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");
                                $act_rels = "";
                                while ($fetch1 = mysqli_fetch_array($qry2)) {
                                ?>
                                    <div class="tab-pane fade <?php if ($act_rels != '') {
                                                                    echo $act_rels;
                                                                } else {
                                                                    $act_rels == '';
                                                                } ?>"id="tab_<?php echo $fetch1['name']; ?>">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                        id="submit<?php echo $fetch1['name']; ?>Form">
                                        <div class="row">
                                            <?php if ($fetch1['name'] == "Hold") { ?>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label>Hold Days</label>
                                                        <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                        <div class="error-message" id="hold_days_error" style="color: red; display: none;">Please enter a valid number of days.</div>
                                                    </div>
                                                </div>
                                            <?php
                                            }
                                            if ($fetch1['name'] != "Release") {
                                                $act_rels = "";
                                            }
                                            ?>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?> Reason</h5>
                                                        </label>
                                                        <textarea class="form-control" name="<?php echo $fetch1['name']; ?>"
                                                            id="<?php echo $fetch1['name']; ?>" rows="3" style="resize: none;" required=""
                                                            placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                        <div class="error-message" id="<?php echo $fetch1['name']; ?>_error" style="color: red; display: none;">Please enter a message.</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $_GET['id']; ?>" name="main_id" id="main_id">
                                                <input type="hidden" name="menuid" value="<?= $menuid; ?>" id="menuid">
                                                <input type="hidden" name="apval_status" value="<?= $approve_status; ?>" id="apval_status">
                                                <input type="hidden" name="creator" value="<?= $created_by; ?>" id="creator">
                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                <input type="hidden" name="prj_name" value="<?= $pname; ?>" id="prj_name">
                                                <input type="hidden" name="subprj_name" value="<?= $spname; ?>" id="subprj_name">
                                                <input type="hidden" name="assign_to" value="<?= $assign_to; ?>" id="assign_to">
                                                <input type="hidden" name="group_id" value="<?= $group_id; ?>" id="group_id">
                                                <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                    $button_active = $fetch_button['name'];
                                                } ?>
                                                <input type="hidden" name="dynamic_button" value="<?= $button_active; ?>" id="dynamic_button">
                                                <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                    id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                    class="btn btn-success mr-2 mt-4"
                                                    onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
    <!-- Approval Section End -->

    <!-- Action History Start -->
    <?php
    $resultapp = mysqli_query($con, "SELECT x.*, m.`fullname` 
                                     FROM `main_comp_assignment_history` x 
                                     LEFT JOIN `mstr_emp` m ON x.`approve_by` = m.`id` 
                                     WHERE x.`assign_id` = '$id' 
                                     ORDER BY x.`id` DESC");
    if ($resultapp->num_rows > 0) {
    ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">
                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:
                        </h5>
                    </div>
                    <div class="panel-body scrollable-msg">
                        <div class="table-responsive">
                            <table id="approvalTable" class="table table-striped table-bordered table-hover">
                                <thead>
                                    <tr class="bg-success">
                                        <th style="width: 73px;">Sl.NO</th>
                                        <th>Status</th>
                                        <th>Action By</th>
                                        <th>IP Address</th>
                                        <th>Date Time</th>
                                        <th>Message</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php
                                        $a = 0;
                                        while ($ftchappv = $resultapp->fetch_object()) {
                                            $a++;
                                            $emp_name = $ftchappv->fullname;
                                            $stats = $ftchappv->status;
                                            $remark = $ftchappv->remark;
                                             $dtlmsg = $ftchappv->dtlmsg;
                                            $ip_address = $ftchappv->ip_address;
                                        
                                        if ($stats == '0') {
                                            $remark_stat = "<b style='color:orange;'>Raised</b>";
                                            $remark_stat_plain = "Raised";
                                        } elseif ($stats == '1') {
                                            $remark_stat = "<b style='color:blue;'>Passed</b>";
                                            $remark_stat_plain = "Passed";
                                        } elseif ($stats == '2') {
                                            $remark_stat = "<b style='color:green;'>Approved</b>";
                                            $remark_stat_plain = "Approved";
                                        } elseif ($stats == '3') {
                                            $remark_stat = "<b style='color:purple;'>Recheck</b>";
                                            $remark_stat_plain = "Recheck";
                                        } elseif ($stats == '4') {
                                            $remark_stat = "<b style='color:red;'>Hold</b>";
                                            $remark_stat_plain = "Hold";
                                        } elseif ($stats == '6') {
                                            $remark_stat = "<b style='color:red;'>Rejected</b>";
                                            $remark_stat_plain = "Rejected";
                                        } else {
                                            $remark_stat = "<b>Unknown</b>";
                                            $remark_stat_plain = "Unknown";
                                        }
                                        
                                        // Use remark if available, otherwise use status text
                                        $display_remark = !empty($remark) ? $remark : $remark_stat_plain;
                                            
                                            // Use remark if available, otherwise use status text
                                            //$display_remark = !empty($remark) ? $remark : $remark_stat_plain;
                                        ?>
                                            <tr>
                                                <td><?php echo $a; ?></td>
                                                <td><b><i><?php echo $display_remark; ?></i></b></td>
                                                <td><?php echo htmlspecialchars($emp_name); ?></td>
                                                <td><?php echo htmlspecialchars($ip_address); ?></td>
                                                <td><?php echo date('d-m-Y H:i:s', strtotime($ftchappv->approve_date)); ?></td>
                                                <td><?php echo htmlspecialchars($dtlmsg); ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }
    ?>
    <!-- Action History End -->

    <script>
      function tab_submit(tab_name) {
    var msg = $('#' + tab_name).val();
    var errorDiv = $('#' + tab_name + '_error');
    var rejform = $('#submit' + tab_name + 'Form');
    var assign_id = "<?php echo $id; ?>";
    var statusText = '';

    switch (tab_name) {
        case 'Approve':
            statusText = 'Approved';
            break;
        case 'Reject':
        case 'Rejected':
            statusText = 'Rejected';
            break;
        case 'Hold':
            statusText = 'Hold';
            break;
        case 'Recheck':
            statusText = 'Recheck';
            break;
        case 'Release':
            statusText = 'Released';
            break;
        default:
            statusText = tab_name;
            break;
    }

    if (tab_name == "Hold") {
        var holdDays = $('#hold_days').val();
        if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
            $('#hold_days').css("border", "2px solid #ec1313");
            $('#hold_days').focus();
            $('#hold_days_error').text("Please enter a valid number of days.").show();
            return false;
        }
    }

    if (msg == '') {
        $('#' + tab_name).css("border", "2px solid #ec1313");
        $('#' + tab_name).focus();
        errorDiv.text("Please enter a message.").show();
        return false;
    }

    $.ajax({
        url: "view_comp_assignment_apprv_ajax.php",
        data: rejform.serialize() + "&action=" + tab_name,
        type: 'POST',
        beforeSend: function() {
            $('#loading').html(
                '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
            );
        },
        success: function(data) {
            // IMPORTANT: Clear the loader first
            $('#loading').html('');
            
            // Trim any whitespace from response
            var response = String(data).trim();
            console.log('Server response:', response); // For debugging
            
            if (response == '1') {
                // SweetAlert2 syntax
                Swal.fire({
                    title: 'CMC Complaint Assignment ' + statusText,
                    text: 'Successfully ' + statusText + '!',
                    icon: 'success',
                    confirmButtonColor: '#5bc0de',
                    confirmButtonText: 'OK'
                }).then(function(result) {
                    if (result.isConfirmed) {
                        <?php
                        if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                            echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                        } else {
                            echo 'window.location.href="approval_assignment.php";';
                        }
                        ?>
                    }
                });
            } else {
                // SweetAlert2 syntax for error
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong! Response: ' + response,
                    confirmButtonText: 'OK'
                }).then(function() {
                    location.reload();
                });
            }
        },
        error: function(xhr, status, error) {
            // Clear the loader on error too
            $('#loading').html('');
            
            console.error('AJAX Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred: ' + error,
                confirmButtonText: 'OK'
            });
        }
    });
}
    </script>
    <script>
// Excel Download Function
function downloadExcel() {
    const table = document.getElementById('approvalTable');
    const wb = XLSX.utils.book_new();
    
    // Create header data
    const headerData = [
        ['CMC Complaint Assignment Approval'],
        ['Unique ID:', '<?php echo $id; ?>'],
        ['Project Name:', '<?php echo addslashes($pname); ?>'],
        ['Sub Project Name:', '<?php echo addslashes($spname); ?>'],
        ['Assigned To:', '<?php echo addslashes($assigned_emp); ?>'],
        ['Report Submitted By:', '<?php echo addslashes($created_by_name); ?>'],
        ['Created On:', '<?php echo $created_on; ?>'],
        [''],
        ['Approval Trail']
    ];
    
    // Extract table data
    const tableData = [];
    const headers = ['Sl.NO', 'Status', 'Action By', 'IP Address', 'Date Time', 'Message'];
    tableData.push(headers);
    
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const rowData = [];
        rowData.push(row.cells[0].innerText.trim()); // Sl.NO
        rowData.push(row.getAttribute('data-status') || row.cells[1].innerText.trim()); // Status
        rowData.push(row.cells[2].innerText.trim()); // Action By
        rowData.push(row.cells[3].innerText.trim()); // IP Address
        rowData.push(row.cells[4].innerText.trim()); // Date Time
        rowData.push(row.getAttribute('data-remark') || row.cells[5].innerText.trim()); // Message
        tableData.push(rowData);
    });
    
    // Combine header and table data
    const finalData = headerData.concat(tableData);
    
    const ws = XLSX.utils.aoa_to_sheet(finalData);
    
    // Set column widths
    ws['!cols'] = [
        {wch: 10}, // Sl.NO
        {wch: 15}, // Status/Field
        {wch: 25}, // Action By/Value
        {wch: 20}, // IP Address
        {wch: 20}, // Date Time
        {wch: 40}  // Message
    ];
    
    XLSX.utils.book_append_sheet(wb, ws, 'Approval Trail');
    XLSX.writeFile(wb, 'CMC_Assignment_Approve_<?php echo $id; ?>_' + new Date().getTime() + '.xlsx');
}

// PDF Download Function
function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    // Title
    doc.setFontSize(16);
    doc.setFont(undefined, 'bold');
    doc.text('CMC Complaint Assignment Approval View', 105, 15, { align: 'center' });
    
    // Assignment Details
    doc.setFontSize(10);
    doc.setFont(undefined, 'normal');
    let yPos = 25;
    
    doc.setFont(undefined, 'bold');
    doc.text('Assignment Details:', 14, yPos);
    yPos += 7;
    
    doc.setFont(undefined, 'normal');
    doc.text('Unique ID: <?php echo $id; ?>', 14, yPos);
    yPos += 6;
    doc.text('Project Name: <?php echo addslashes($pname); ?>', 14, yPos);
    yPos += 6;
    doc.text('Sub Project Name: <?php echo addslashes($spname); ?>', 14, yPos);
    yPos += 6;
    doc.text('Assigned To: <?php echo addslashes($assigned_emp); ?>', 14, yPos);
    yPos += 6;
    doc.text('Report Submitted By: <?php echo addslashes($created_by_name); ?>', 14, yPos);
    yPos += 6;
    doc.text('Created On: <?php echo $created_on; ?>', 14, yPos);
    yPos += 10;
    
    // Approval Trail Heading
    doc.setFont(undefined, 'bold');
    doc.text('Approval Trail:', 14, yPos);
    yPos += 5;
    
    // Table data
    const table = document.getElementById('approvalTable');
    const rows = table.querySelectorAll('tbody tr');
    const tableData = [];
    
    rows.forEach(row => {
        tableData.push([
            row.cells[0].innerText.trim(),
            row.getAttribute('data-status') || row.cells[1].innerText.trim(),
            row.cells[2].innerText.trim(),
            row.cells[3].innerText.trim(),
            row.cells[4].innerText.trim(),
            row.getAttribute('data-remark') || row.cells[5].innerText.trim()
        ]);
    });
    
    doc.autoTable({
        head: [['Sl.NO', 'Status', 'Action By', 'IP Address', 'Date Time', 'Message']],
        body: tableData,
        startY: yPos,
        theme: 'grid',
        styles: { 
            fontSize: 8,
            cellPadding: 2
        },
        headStyles: { 
            fillColor: [92, 184, 92],
            fontStyle: 'bold',
            halign: 'center'
        },
        columnStyles: {
            0: { halign: 'center', cellWidth: 15 }, // Sl.NO
            1: { cellWidth: 25 }, // Status
            2: { cellWidth: 30 }, // Action By
            3: { cellWidth: 30 }, // IP Address
            4: { cellWidth: 35 }, // Date Time
            5: { cellWidth: 'auto' } // Message
        }
    });
    
    doc.save('CMC_Assignment_Approve_<?php echo $id; ?>_' + new Date().getTime() + '.pdf');
}
</script>
</section>
</div>
<?php require_once('../../../new_footer.php'); ?>