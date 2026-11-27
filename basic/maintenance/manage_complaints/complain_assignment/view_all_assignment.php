<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');
include_once('../../../erp_reports/all_activity/function.php');
date_default_timezone_set('Asia/Kolkata');
?>
<title>CMC Complaint Assignment View : Suryam Group</title>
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
$approve_date = date('Y-m-d H:i:s');
$ip_address = $_SERVER['REMOTE_ADDR'];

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
$apprv_stage = $fetchp->apprv_stage;
$message=  $fetchp->message;
$deptid = getdeptid($con, $sessionid);
?>

<div id="page-wrapper">
    <section class="top-sec">
                <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center" style="position: relative;">
                    CMC Complaint Assignment View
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
                                <label for="serial"><strong>Created By:</strong></label>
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
                            <h5 class="fw-bolder m-0" style="display: inline-block;">
                                <i class="fa-duotone fa-rectangle-list fa-beat"></i> Approval Trail:
                            </h5>
                            <!-- Download Buttons -->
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
                                            <th>Remark</th>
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
                                        ?>
                                            <tr>
                                                <td><?php echo $a; ?></td>
                                                <td><b><i><?php echo $display_remark; ?></i></b></td>
                                                <td><?php echo $emp_name; ?></td>
                                                <td><?php echo $ip_address; ?></td>
                                                <td><?php echo date('d-m-Y H:i:s', strtotime($ftchappv->approve_date)); ?></td>
                                                <td><?php echo $dtlmsg; ?></td>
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

    </section>
</div>

<script>
// Excel Download Function
function downloadExcel() {
    const table = document.getElementById('approvalTable');
    const wb = XLSX.utils.book_new();
    
    // Create header data
    const headerData = [
        ['CMC Complaint Assignment'],
        ['Unique ID:', '<?php echo $id; ?>'],
        ['Project Name:', '<?php echo addslashes($pname); ?>'],
        ['Sub Project Name:', '<?php echo addslashes($spname); ?>'],
        ['Assigned To:', '<?php echo addslashes($assigned_emp); ?>'],
        ['Created By:', '<?php echo addslashes($created_by_name); ?>'],
        ['Created On:', '<?php echo $created_on; ?>'],
        [''],
        ['Approval Trail']
    ];
    
    // Extract table data
    const tableData = [];
    const headers = ['Sl.NO', 'Status', 'Action By', 'IP Address', 'Date Time', 'Remark'];
    tableData.push(headers);
    
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const rowData = [];
        rowData.push(row.cells[0].innerText.trim()); // Sl.NO
        rowData.push(row.getAttribute('data-status') || row.cells[1].innerText.trim()); // Status
        rowData.push(row.cells[2].innerText.trim()); // Action By
        rowData.push(row.cells[3].innerText.trim()); // IP Address
        rowData.push(row.cells[4].innerText.trim()); // Date Time
        rowData.push(row.cells[5].innerText.trim()); // Remark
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
        {wch: 30}  // Remark
    ];
    
    XLSX.utils.book_append_sheet(wb, ws, 'Approval Trail');
    XLSX.writeFile(wb, 'CMC_Assignment_<?php echo $id; ?>_' + new Date().getTime() + '.xlsx');
}

// PDF Download Function
function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    // Title
    doc.setFontSize(16);
    doc.setFont(undefined, 'bold');
    doc.text('CMC Complaint Assignment View', 105, 15, { align: 'center' });
    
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
    doc.text('Created By: <?php echo addslashes($created_by_name); ?>', 14, yPos);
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
            row.cells[5].innerText.trim()
        ]);
    });
    
    doc.autoTable({
        head: [['Sl.NO', 'Status', 'Action By', 'IP Address', 'Date Time', 'Remark']],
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
            5: { cellWidth: 'auto' } // Remark
        }
    });
    
    doc.save('CMC_Assignment_<?php echo $id; ?>_' + new Date().getTime() + '.pdf');
}
</script>

<?php require_once('../../../new_footer.php'); ?>