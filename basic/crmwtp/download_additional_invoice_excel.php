<?php require_once('../auth.php');
require_once('../config.php');

$filename = 'additional_invoice.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "INVOICE DATE", "INVOICE NO", "RAISED BY", "CUSTOMER", "AMOUNT", "TRANSPORTER", "VEHICLE", "DRIVER", "DRIVER NO", "STATUS");
fputcsv($file, $column_headers);
$tabid = $_GET["intValue"];

// CONDITION
$tabId = $_GET["intValue"];
        $wherecon="";
        if ($_GET["customerId"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .=" AND a.customer = '".$_GET["customerId"]."' ";
        }

        if ($_GET["invoiceno"] == '') {
            $wherecon .= "";
        } else {
            $wherecon .=" AND a.invoice_no = '".$_GET["invoiceno"]."' ";
        }

        if ($_GET["fromDate"] && $_GET["toDate"]) {
            $fdate = str_replace('/', '-', $_GET["fromDate"]);
            $tdate = str_replace('/', '-', $_GET["toDate"]);  
            $date1 = date("Y-m-d", strtotime($fdate));
            $date2 = date("Y-m-d", strtotime($tdate));
            $wherecon .="  AND DATE(a.invoice_date) BETWEEN '$date1' AND '$date2' ";
        }


        if($tabId == '11') {
            if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["customerId"] != '') || ($_GET["invoiceno"] != '')) {
                $sql = mysqli_query($con, "SELECT a.*,SUM(p.total_amt) as totalAmnt,e.companynm,emp.fullname as createdBy 
                FROM crmwtp_dispatch_details as a 
                LEFT JOIN crmwtp_po_items as p on a.direct_invoice_id = p.direct_invoice_id 
                LEFT JOIN fin_customers as e on a.customer = e.id 
                LEFT JOIN mstr_emp as emp on emp.id = a.created_by 
                WHERE a.status = '1' AND a.direct_invoice_id != '0' $wherecon
                GROUP BY a.direct_invoice_id 
                ORDER BY a.direct_invoice_id DESC");
            } else {
                $sql = mysqli_query($con, "SELECT a.*,SUM(p.total_amt) as totalAmnt,e.companynm,emp.fullname as createdBy 
                FROM crmwtp_dispatch_details as a 
                LEFT JOIN crmwtp_po_items as p on a.direct_invoice_id = p.direct_invoice_id 
                LEFT JOIN fin_customers as e on a.customer = e.id 
                LEFT JOIN mstr_emp as emp on emp.id = a.created_by 
                WHERE a.status = '1' AND a.direct_invoice_id != '0' 
                GROUP BY a.direct_invoice_id 
                ORDER BY a.direct_invoice_id DESC");
            }
        } else {
            if ($_POST["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["customerId"] != '') || ($_GET["invoiceno"] != '')) {
                $sql = mysqli_query($con, "SELECT a.*,SUM(p.total_amt) as totalAmnt,e.companynm,emp.fullname as createdBy 
                FROM crmwtp_dispatch_details as a 
                LEFT JOIN crmwtp_po_items as p on a.direct_invoice_id = p.direct_invoice_id 
                LEFT JOIN fin_customers as e on a.customer = e.id 
                LEFT JOIN mstr_emp as emp on emp.id = a.created_by 
                WHERE a.dispatch_status = '$tabId' AND a.direct_invoice_id != '0' $wherecon
                GROUP BY a.direct_invoice_id ORDER BY a.direct_invoice_id DESC");
            } else {
                $sql = mysqli_query($con, "SELECT a.*,SUM(p.total_amt) as totalAmnt,e.companynm,emp.fullname as createdBy 
                FROM crmwtp_dispatch_details as a 
                LEFT JOIN crmwtp_po_items as p on a.direct_invoice_id = p.direct_invoice_id 
                LEFT JOIN fin_customers as e on a.customer = e.id 
                LEFT JOIN mstr_emp as emp on emp.id = a.created_by 
                WHERE a.dispatch_status = '$tabId' AND a.direct_invoice_id != '0' 
                GROUP BY a.direct_invoice_id 
                ORDER BY a.direct_invoice_id DESC");
            }
        }
        $i = 1;
        while($result = mysqli_fetch_object($sql)) {

            if($result->dispatch_status == '0') {
               $stat = "Pending";
            } elseif($result->dispatch_status == '1') {
                $stat =  "Approved";
            } else {
                $stat =  "Rejected";
            }

    $data = array($i, $result->invoice_date, $result->invoice_no, $result->createdBy, $result->companynm, $result->totalAmnt, $result->transporter, $result->vehicle_no, $result->driver_name, $result->driver_contno, $stat);
    fputcsv($file, $data);
    $i++;
}

fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

// deleting file
unlink($filename);
exit();

//}






