<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');

if (session_id() == "") session_start();

$id = $_POST['id'];
$filename = 'view_party_Excel.xls';
$file = fopen($filename, 'w');

$column_headers = array(
    "Sl.No.",
    "Party Type",
    "Party Name",
    "Responsible Person",
    "Govt. Id No.",
    "Phone Number",
    "Email Id",
    "Address",
    "Party Description",
    "Created By",
    "Comments",
    "Created On",
    "Is he our existing party",
    "Creditor Type",
    "Creditor Name"
);
fputcsv($file, $column_headers);

$sql_fetch = "SELECT x.*,pt.party_type AS party_type_name,emp.fullname AS created_by_name,sub.subtypenm AS creditor_type_name,supp.supplier_name,vend.vendor_name,trans.transport_person,cred.prmcontact FROM leg_create_party x LEFT JOIN leg_party_type pt ON pt.id = x.prty_type LEFT JOIN mstr_emp emp ON emp.id = x.created_by LEFT JOIN fin_grouping_subtype sub ON sub.id = x.creditor_type LEFT JOIN prj_supplier supp ON supp.id = x.creditor_name LEFT JOIN prj_vendor vend ON vend.id = x.creditor_name LEFT JOIN prj_transport trans ON trans.id = x.creditor_name LEFT JOIN prj_creditor cred ON cred.id = x.creditor_name WHERE x.id = $id";

$result = mysqli_query($con, $sql_fetch);

if (mysqli_num_rows($result) > 0) {
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        // Determine creditor type & name
        if ($fetch->existing_prty == 'yes') {
            $crdtr_type = $fetch->creditor_type_name;
        } else {
            $crdtr_type = 'Not Available';
        }
        if ($crdtr_type == 'MATERIAL SUPPLIER') {
            if ($fetch && isset($fetch->supplier_name) && !empty($fetch->supplier_name)) {
                $crdtr_nm = $fetch->supplier_name;
            } else {
                $crdtr_nm = "Not Available";
            }
        } elseif ($type == 'WORK VENDOR') {
            if ($fetch && isset($fetch->vendor_name) && !empty($fetch->vendor_name)) {
                $crdtr_nm = $fetch->vendor_name;
            } else {
                $crdtr_nm = "Not Available";
            }
        } elseif ($type == 'TRANSPORTER') {
            if ($fetch && isset($fetch->transport_person) && !empty($fetch->transport_person)) {
                $crdtr_nm = $fetch->transport_person;
            } else {
                $crdtr_nm = "Not Available";
            }
        } else {
            if ($fetch && isset($fetch->prmcontact) && !empty($fetch->prmcontact)) {
                $crdtr_nm = $fetch->prmcontact;
            } else {
                $crdtr_nm = "Not Available";
            }
        }

        // Format date
        $dt1 = $fetch->created_on;
        $datefomat = getdateformat($con); // D-M-Y
        $dts = date($datefomat . " H:i:s", strtotime($dt1));

        $data = array(
            $i,
            $fetch->party_type_name,
            $fetch->party_name,
            $fetch->rspnsble_prsn,
            $fetch->gvtId_no,
            $fetch->phone_no,
            $fetch->prty_email_id,
            $fetch->prty_addrss,
            $fetch->prty_dscrption,
            getAllemployeedetails($con, $fetch->created_by, true),
            $fetch->comments,
            $dts,
            $fetch->existing_prty,
            $crdtr_type,
            $crdtr_nm
        );
        fputcsv($file, $data);
        $i++;
    }
}

fclose($file);

header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/vnd.ms-excel");
readfile($filename);
unlink($filename);
exit();
