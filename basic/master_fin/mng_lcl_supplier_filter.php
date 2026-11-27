<?php
include("../config.php");

$output = '';

if (isset($_POST['currentstatus'])) {
    $currentstatus = $_POST['currentstatus'];

    $query = "SELECT x.*, s.sname AS supply_place, e.fullname
              FROM fin_local_supplier x
              LEFT JOIN prj_state s ON x.supplyplace = s.id
              LEFT JOIN mstr_emp e ON x.created_by = e.id
              WHERE x.status = '1'";

    if ($_POST['supplier_name'] != '') {
        $supplier_name = $_POST['supplier_name'];
        $query .= " AND x.prmcontnm LIKE '%$supplier_name%'";
    }

    if ($_POST['suppliertype'] != '') {
        $suppliertype = $_POST['suppliertype'];
        $query .= " AND x.suplrtyp LIKE '%$suppliertype%'";
    }

    if ($_POST['company_name'] != '') {
        $company_name = $_POST['company_name'];
        $query .= " AND x.companynm LIKE '%$company_name%'";
    }

    if ($_POST['supply_place'] != '') {
        $supply_place = $_POST['supply_place'];
        $query .= " AND s.sname LIKE '%$supply_place%'";
    }

    if ($_POST['fullname'] != '') {
        $fullname = $_POST['fullname'];
        $query .= " AND e.fullname LIKE '%$fullname%'";
    }

    if ($currentstatus == '1') {
        $query .= " AND x.isapprove = '1'";
    } elseif ($currentstatus == '0') {
        $query .= " AND x.isapprove = '0'";
    } elseif ($currentstatus == '3') {
        $query .= " AND x.isapprove = '3'";
    } elseif ($currentstatus == 'all') {
        // No additional filter needed for "All" tab
    }

    $query .= " ORDER BY x.id ASC";

    $result = mysqli_query($con, $query);
    $total_results = mysqli_num_rows($result);

    if ($total_results > 0) {
        $i = 1;
        $output .= '<table class="table table-striped table-bordered">
                        <thead>
                            <tr class="bg-dark">
                                <th>SL.NO</th>
                                <th>Supplier Name</th>
                                <th>Supplier Type</th>
                                <th>Company Name</th>
                                <th>Supply Place</th>
                                <th>Created By</th>
                                <th>Approval Status</th>
                                <th>Operation</th>
                            </tr>
                        </thead>
                        <tbody>';

        while ($fetch = mysqli_fetch_object($result)) {
            $supplier_name = $fetch->prmcontnm;
            $suppliertype = $fetch->suplrtyp;
            $company_name = $fetch->companynm;
            $supply_place = $fetch->supply_place;
            $fullname = $fetch->fullname;

            if ($fetch->isapprove == '1') {
                $sts = "Approved";
            } elseif ($fetch->isapprove == '0') {
                $sts = "Pending";
            } elseif ($fetch->isapprove == '3') {
                $sts = "Rejected";
            } else {
                $sts = "Unknown";
            }

            $output .= '<tr>
                            <td>' . $i . '</td>
                            <td>' . $supplier_name . '</td>
                            <td>' . $suppliertype . '</td>
                            <td>' . $company_name . '</td>
                            <td>' . $supply_place . '</td>
                            <td>' . $fullname . '</td>
                            <td>' . $sts . '</td>
                            <td>
                                <a href="viewlocalsuplr.php?id=' . $fetch->id . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>VIEW</b></a>
                            </td>
                        </tr>';
            $i++;
        }

        $output .= '</tbody></table>';
    } else {
        $output .= '<table class="table table-striped table-bordered">
                        <thead>
                            <tr class="bg-dark">
                                <th>SL.NO</th>
                                <th>Supplier Name</th>
                                <th>Supplier Type</th>
                                <th>Company Name</th>
                                <th>Supply Place</th>
                                <th>Created By</th>
                                <th>Status</th>
                                <th>Operation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="10"><center>No Record found</center></td>
                            </tr>
                        </tbody>
                    </table>';
    }

    echo $output;
} else {
    echo 5; // Indicates that no filter criteria were provided.
}
?>
