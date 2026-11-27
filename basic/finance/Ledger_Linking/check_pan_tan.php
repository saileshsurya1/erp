<?php
require_once('../../config.php');

if (isset($_POST['pan'])) {
    $pan_tan = mysqli_real_escape_string($con, $_POST['pan']);
    if (!empty($_POST['id'])) {
        $id = mysqli_real_escape_string($con, $_POST['id']);
        $result = mysqli_query($con, "SELECT pan_tan_no FROM fin_ledger_linking WHERE pan_tan_no = '$pan_tan' AND status!=6 AND id != '$id'");
        if (mysqli_num_rows($result) > 0) {
            echo 1;
        } else {
            echo 0;
        }
    } else {
        $result = mysqli_query($con, "SELECT pan_tan_no FROM fin_ledger_linking WHERE pan_tan_no = '$pan_tan' AND status!=6");
        if (mysqli_num_rows($result) > 0) {
            echo 1;
        } else {
            echo 0;
        }
    }
}
if (isset($_POST['pan_tan_no']) && isset($_POST['pan_tan_type'])) {
    $panTan = trim($_POST['pan_tan_no']);
    $pan_tan_type = ($_POST['pan_tan_type'] == 0) ? 'PAN' : 'TAN';

    $tables = [
        'prj_supplier'  => ['company_name' => 'supplier_name', 'gst_no' => 'sup_tin_no', 'pan' => 'supplier_pan', 'tan' => 'supplier_tan', 'phone_num' => 'supplier_contact', 'apv_status' => 'sup_status'],
        'prj_vendor'    => ['company_name' => 'vendor_name', 'gst_no' => 'tin_no', 'pan' => 'vendor_pan', 'tan' => 'vendor_tan', 'phone_num' => 'vendor_contact', 'apv_status' => 'vendor_status'],
        'prj_transport' => ['company_name' => 'transport_name', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tsnprt_tan', 'phone_num' => 'transport_contact', 'apv_status' => 'tport_status'],
        'prj_creditor'  => ['company_name' => 'companynm', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tan', 'phone_num' => 'workph', 'apv_status' => 'cred_status'],
        'fin_customers' => ['company_name' => 'companynm', 'gst_no' => 'gstin', 'pan' => 'pan', 'tan' => 'tan', 'phone_num' => 'workph', 'apv_status' => 'cust_status'],
    ];

    $html = '<table class="table table-bordered table-sm">
                <thead class="bg-dark">
                    <tr>
                        <th>Sl No.</th>
                        <th>Group Type</th>
                        <th>Company Name</th>
                        <th>GSTIN / UIN</th>
                        <th>' . $pan_tan_type . '</th>                        
                        <th>State</th>
                        <th>Phone Number</th>
                    </tr>
                </thead>
            <tbody>';
    $i = 1;
    $count = false;
    foreach ($tables as $table => $value) {
        $query = mysqli_query($con, "SELECT f.subtypenm as subtypenm , x.{$value['company_name']} AS company , x.{$value['gst_no']} AS gst_no , x.{$value['phone_num']} AS phone , s.sname as state FROM $table x INNER JOIN fin_grouping_subtype f on f.id = x.group_subtype LEFT JOIN prj_state AS s ON s.id = x.bilstate WHERE {$value['pan']} = '$panTan' OR {$value['tan']} = '$panTan' AND x.{$value['apv_status']} = '1'");
        while ($row = mysqli_fetch_object($query)) {
            $count = true;
            $html .= "<tr>
                          <td>{$i}</td>
                          <td>" . (!empty($row->subtypenm) ? $row->subtypenm : 'Not Available') . "</td>
                          <td>" . (!empty($row->company) ? $row->company : 'Not Available') . "</td>
                          <td>" . (!empty($row->gst_no) ? $row->gst_no : 'Not Available') . "</td>
                          <td>" . (!empty($panTan) ? $panTan : 'Not Available') . "</td>
                          <td>" . (!empty($row->state) ? $row->state : 'Not Available') . "</td>
                          <td>" . (!empty($row->phone) ? $row->phone : 'Not Available') . "</td>
                      </tr>";
            $i++;
        }
    }
    if (!$count) {
        $html .= "<tr><td colspan='7' class='text-center text-danger'>No Record Found</td></tr>";
    }
    $html .= '</tbody></table>';
    echo $html;
}
if (isset($_POST['gstNo'])) {
    $gstNo = mysqli_real_escape_string($con, $_POST['gstNo']);
    if (!empty($_POST['id'])) {
        $id = mysqli_real_escape_string($con, $_POST['id']);
        $result = mysqli_query($con, "SELECT gst_no FROM fin_ledger_linking WHERE gst_no = '$gstNo' AND id != '$id' AND status!=6");
        if (mysqli_num_rows($result) > 0) {
            echo 1;
        } else {
            echo 0;
        }
    } else {
        $result = mysqli_query($con, "SELECT gst_no FROM fin_ledger_linking WHERE gst_no = '$gstNo' AND status!=6");
        if (mysqli_num_rows($result) > 0) {
            echo 1;
        } else {
            echo 0;
        }
    }
}
