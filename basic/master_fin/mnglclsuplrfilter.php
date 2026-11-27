<?php
include("../config.php");
$output = '';

if ($_POST['prmcontnm'] != '' || $_POST['suplrtyp'] != '' || $_POST['companynm'] != '' || $_POST['sname'] != '' || $_POST['fullname'] != '') {
    $prmcontnm = $_POST['prmcontnm'];
    $suplrtyp = $_POST['suplrtyp'];
    $companynm = $_POST['companynm'];
    $sname = $_POST['sname'];
    $fullname = $_POST['fullname'];
    $currentstatus = $_POST['currentstatus'];

    if ($currentstatus == '10') {
        $result = mysqli_query($con, "SELECT x.*, y.`sname`, z.`fullname` FROM `fin_local_supplier` x, `prj_state` y, `mstr_emp` z WHERE x.`supplyplace`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND `prmcontnm` LIKE '%" . $prmcontnm . "%' AND `suplrtyp` LIKE '%" . $suplrtyp . "%' AND `companynm` LIKE '%" . $companynm . "%' AND `sname` LIKE '%" . $sname . "%' AND `fullname` LIKE '%" . $fullname . "%' GROUP BY x.`id` ");
    } else {
        $result = mysqli_query($con, "SELECT x.*, y.`sname`, z.`fullname` FROM `fin_local_supplier` x, `prj_state` y, `mstr_emp` z WHERE x.`supplyplace`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`isapprove`='" . $currentstatus . "' AND `prmcontnm` LIKE '%" . $prmcontnm . "%' AND `suplrtyp` LIKE '%" . $suplrtyp . "%' AND `companynm` LIKE '%" . $companynm . "%' AND `sname` LIKE '%" . $sname . "%' AND `fullname` LIKE '%" . $fullname . "%' GROUP BY x.`id` ");
    }
    $total_results = mysqli_num_rows($result);
    if ($total_results) {
        $i = 1;
        $output .= '<table class="table table-striped table-bordered" id="data_Tbl"><thead><tr class="bg-dark"><th>Sl NO.</th><th>Supplier Name</th><th>Supplier Type</th><th>Company Name</th><th>Supply Place</th><th>Created By</th><th>Status</th><th>Operations</th></tr></thead><tbody>';
        while ($fetch = mysqli_fetch_object($result)) {
            $prmcontnm = $fetch->prmcontnm;
            $suplrtyp = $fetch->suplrtyp;
            $companynm = $fetch->companynm;
            $sname = $fetch->sname;
            $fullname = $fetch->fullname;
            $status = '';
            if ($currentstatus == 1) {
                $status = '<button href="#tab-info-1" data-toggle="tab" aria-expanded="true" class="btn btn-success">Approved</button>';
            } else if ($currentstatus == 0) {
                $status = '<button href="#tab-info-2" data-toggle="tab" aria-expanded="true" class="btn btn-warning">Pending</button>';
            } else if ($currentstatus == 2) {
                $status = '<button href="#tab-info-3" data-toggle="tab" aria-expanded="true" class="btn btn-danger">Reject</button>';
            } else {
                if ($fetch->isapprove == '1') {
                    $status ='<button href="#tab-info-1" data-toggle="tab" aria-expanded="true" class="btn btn-success">Approved</button>';
                } elseif ($fetch->isapprove == '0') {
                    $status = '<button href="#tab-info-2" data-toggle="tab" aria-expanded="true" class="btn btn-warning">Pending</button>';
                } elseif ($fetch->isapprove == '2') {
                    $status = '<button href="#tab-info-3" data-toggle="tab" aria-expanded="true" class="btn btn-danger">Reject</button>';
                } else {
                    $status = 'Status not available';
                }
            }

            $output .= '<tr><td>' . $i . '</td><td>' . $prmcontnm . '</td><td>' . $suplrtyp . '</td><td>' . $companynm . '</td><td>' . $sname . '</td><td>' . $fullname . '</td><td><span href="#tab-info-4" data-toggle="tab" aria-expanded="true">' . $status . '</span></td>
            <td><a href="vwcustomer.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a></td>';
            $output .= '</td></tr>';
            $i++;
        }
        $output .= '</tbody></table>';
    } else {
        $output .= '<table class="table table-striped table-bordered"><thead><tr class="bg-dark"><th>SL.NO</th><th>Primary Contact</th><th>Company Name</th><th>Sub Type</th><th>Work Phone</th><th>GST Treatment</th><th>Created By</th><th>Created On</tr></thead><tbody><tr><td colspan="8">No Record found</td></tr></tbody></table>';
    }
    echo $output;
} else {
    echo 5;
}
