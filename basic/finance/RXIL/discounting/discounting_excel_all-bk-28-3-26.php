<?php
// File name for the CSV
$filename = "Discounting_all_details.csv";

// Set headers to trigger download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");

// Include necessary files
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
?>
<?php
function convert_number_to_words($number) {
    $hyphen      = '-';
    $conjunction = ' and ';
    $separator   = ', ';
    $negative    = 'negative ';
    $decimal     = ' point ';
    $dictionary = [
    0                   => 'Zero',
    1                   => 'One',
    2                   => 'Two',
    3                   => 'Three',
    4                   => 'Four',
    5                   => 'Five',
    6                   => 'Six',
    7                   => 'Seven',
    8                   => 'Eight',
    9                   => 'Nine',
    10                  => 'Ten',
    11                  => 'Eleven',
    12                  => 'Twelve',
    13                  => 'Thirteen',
    14                  => 'Fourteen',
    15                  => 'Fifteen',
    16                  => 'Sixteen',
    17                  => 'Seventeen',
    18                  => 'Eighteen',
    19                  => 'Nineteen',
    20                  => 'Twenty',
    30                  => 'Thirty',
    40                  => 'Forty',
    50                  => 'Fifty',
    60                  => 'Sixty',
    70                  => 'Seventy',
    80                  => 'Eighty',
    90                  => 'Ninety',
    100                 => 'Hundred',
    1000                => 'Thousand',
    1000000             => 'Million',
    1000000000          => 'Billion',
    1000000000000       => 'Trillion',
    1000000000000000    => 'Quadrillion',
    1000000000000000000 => 'Quintillion'
];


    if (!is_numeric($number)) {
        return false;
    }

    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
        // overflow
        trigger_error(
            'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
            E_USER_WARNING
        );
        return false;
    }

    if ($number < 0) {
        return $negative . convert_number_to_words(abs($number));
    }

    $string = $fraction = null;

    if (strpos($number, '.') !== false) {
        list($number, $fraction) = explode('.', $number);
    }

    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;
        case $number < 100:
            $tens   = ((int) ($number / 10)) * 10;
            $units  = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds  = $number / 100;
            $remainder = $number % 100;
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
            if ($remainder) {
                $string .= $conjunction . convert_number_to_words($remainder);
            }
            break;
        default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;
            $string = convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= convert_number_to_words($remainder);
            }
            break;
    }

    if (null !== $fraction && is_numeric($fraction)) {
        $string .= $decimal;
        $words = [];
        foreach (str_split((string) $fraction) as $number) {
            $words[] = $dictionary[$number];
        }
        $string .= implode(' ', $words);
    }

    return $string;
} 
?>
<?php
// Suppress error reporting
error_reporting(E_ALL);

// Open the file for writing
$file = fopen($filename, "w");

// Define column headers
$lineData = ["Sl no.","Request No.","Created By","Created On","Organisation","Financer","Request Amount", "Status","Status By","Limit","Limit Used","Limit In Process","Limit Available","Request Amount","Credit Days","Invoice Type","Invoice Name","Invoice No","Amount","Inprocess Amount","Paid Amount","Available Amount","Request Invoice Amount","Total Amount","Amount in words"];
fputcsv($file, $lineData);

// Check if so_type is set
if (isset($_GET['tabValue'])) {
    $tabId = $_GET["tabValue"];
    $query = base64_decode($_GET['query']);
    //$query = $_GET['query'];
    $search_input_all = $_GET['search_input_all'];
    $sortby =  " ORDER BY x.`id` DESC";
    $wherecon = "";
    if ($_GET["reqno"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.id = '".$_GET["reqno"]."' ";
    }
    if ($_GET["reqamount"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.id = '".$_GET["reqamount"]."' ";
    }
    if ($_GET["organisation"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.organ_id = '".$_GET["organisation"]."' ";
    }
    if ($_GET["financer"] == '') {
        $wherecon .="";
    }else{
        $wherecon .=" AND x.finacer_id = '".$_GET["financer"]."' ";
    }
    if ($_GET["creatby"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND x.created_by = '".$_GET["creatby"]."' ";
    }
    if ($_GET["status"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND x.status = '".$_GET["status"]."' ";
    }
    
    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="  AND DATE(x.created_on) BETWEEN '$date1' AND '$date2' ";
    }

    if ($search_input_all != '') {
            $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $search_input_all);
                if ($date !== false && !array_sum($date::getLastErrors())) {
                    $search_input_all1 = $date->format('Y-m-d');
                    $query .= " AND DATE(x.created_on) = '" . $search_input_all1 . "'";
                    $is_date = true;
                    // break;
                }
            }
            if (!$is_date) {
                $query .= " AND (x.discount_req_no LIKE '%" . $search_input_all . "%' OR y.organisation LIKE '%" . $search_input_all . "%' OR a.companynm LIKE '%" . $search_input_all . "%' OR b.fullname LIKE '%" . $search_input_all . "%' OR x.status LIKE '%" . $search_input_all . "%' OR x.request_amount LIKE '%" . $search_input_all . "%')";
            }
        }

    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
       $totalLimit = 0;
       $totalLimit1 = 0;
       $qry = mysqli_query($con, "SELECT request_amount FROM fin_rxil_discounting WHERE finacer_id=$fetch->finacer_id AND status IN(0,2)");
       if ($qry) {
              while ($row = mysqli_fetch_object($qry)) {
                  $totalLimit += $row->request_amount;
              }
              $limit_process = $totalLimit;
          } else {
              $limit_process = '0.00';
       }
       $qry1 = mysqli_query($con, "SELECT limit_used FROM fin_rxil_discounting WHERE finacer_id=$fetch->finacer_id AND status=1");
       if ($qry) {
           while ($row1 = mysqli_fetch_object($qry1)) {
               $totalLimit1 += $row1->limit_used;
           }
           $limit_used = $totalLimit1;
          } else {
              $limit_used = '0.00';
       }
       $limit = $fetch->limit;
       $limit_available = $limit - ($limit_used + $limit_process);

       $limit_1 =number_format($limit);
       $limit_used_1 = number_format($limit_used);
       $limit_process_1 = number_format($limit_process);
       $limit_available_1 = number_format($limit_available);

        $id = $fetch->xid;  
        $qry = mysqli_query($con, "SELECT * FROM fin_rxil_discounting_details WHERE discounting_id= $id");
        
        while ($ftch = mysqli_fetch_object($qry)) {
         switch ($ftch->invoice_type) {
           case '1':
             $Type = "Supplier";
             break;
           case '2':
             $Type = "Vendor";
             break;
           case '3':
             $Type = "Transporter";
             break;
           default:
             $Type = "";
         }

         if ($ftch->invoice_type == 1) {
            $inv_qry = "SELECT x.supplier_name AS name,y.challan_no,z.totl FROM prj_supplier x JOIN fin_inv_proc_supplier y JOIN fin_inv_proc_meterial z WHERE x.id = y.suplr_id AND y.id=z.inv_supplier_id AND y.suplr_id = '$ftch->invoice_name' AND y.id='$ftch->invoice_no' ORDER BY x.id";
        } elseif ($ftch->invoice_type == 2) {
            $inv_qry = "SELECT x.vendor_name AS name,y.invno,z.totl FROM prj_vendor x JOIN fin_voucher y JOIN fin_voucher_details z WHERE x.id = y.vendornm AND y.id=z.voucher_id AND y.vendornm = '$ftch->invoice_name' AND y.id='$ftch->invoice_no' ORDER BY x.id DESC";
         } elseif ($ftch->invoice_type == 3) {
            $inv_qry = "SELECT x.transport_name AS name,y.invno,z.totalamnt FROM prj_transport x JOIN transport_entry y JOIN fin_voucher y JOIN transport_details z WHERE x.id = y.transporter AND y.id=z.trans_inv_id AND y.transporter = '$ftch->invoice_name' AND y.id='$ftch->invoice_no' ORDER BY x.id DESC";
        } 

        $query_result = mysqli_query($con, $inv_qry);

        if ($query_result && $row = mysqli_fetch_assoc($query_result)) {
            $invoice_name = $row['name'];
            $invoice_no = isset($row['challan_no']) ? $row['challan_no'] : (isset($row['invno']) ? $row['invno'] : "Not Found");
            $invoice_amnt = isset($row['totl']) ? $row['totl'] : (isset($row['totalamnt']) ? $row['totalamnt'] : "Not Found");
        } else {
            $invoice_name = "Not Found";
            $invoice_no = "Not Found";
            $invoice_amnt = "Not Found";
        }

        $totalinprocess = 0;
        $qryInProcess = mysqli_query($con, "SELECT amount FROM fin_rxil_discounting_details WHERE invoice_no = '$ftch->invoice_no' AND invoice_type = '$ftch->invoice_type' AND status IN (0, 2)");
         if ($qryInProcess) {
                 while ($row = mysqli_fetch_object($qryInProcess)) {
                     $totalinprocess += $row->amount;
                 }
                 $amount_process =  number_format($totalinprocess, 2);
             } else {
                 $amount_process = '0.00';
          }
          $totalpaid = 0;
          $qryPaid = mysqli_query($con, "SELECT amount FROM fin_rxil_discounting_details WHERE invoice_no = '$ftch->invoice_no' AND invoice_type = '$ftch->invoice_type' AND status = '1' ");
         if ($qryPaid) {
                 while ($row = mysqli_fetch_object($qryPaid)) {
                     $totalpaid += $row->amount;
                 }
                 $amount_paid =  number_format($totalpaid, 2);
             } else {
                 $amount_paid = '0.00';
          }

         $availableamount = $invoice_amnt - (str_replace([',', '₹'], '', $amount_process) + str_replace([',', '₹'], '', $amount_paid));
         $amount = $ftch->amount;
         $total_amount =$ftch->total_amount;;
         $limit_words = convert_number_to_words($total_amount);
        if($tabId == '0') {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = 'finance/RXIL/discounting/pending_discounting.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->stage;
            $stat = $fetch->status;
            $createddate = $fetch->created_on;
            $created_by=$fetch->created_by;
            $requestamt = $fetch->request_amount;
            $prj_id = '';
            $subprj_id = '';
            $table = 'fin_rxil_discounting_history';
            $fieldname = 'discounting_id';
            $refid = $fetch->xid;
            $refcolmn = 'app_status';
            $stage_nm = 'stage_no';
            $getfield_id ='approved_by';
            $dept_id=getdeptid($con,$created_by);
            $approver_array = [];
            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by,$table,$fieldname,$refid,$refcolmn,$stage_nm,$getfield_id);
            $approver_array[] = $approvar;
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                $slno = $i;
                $reqno = $fetch->discount_req_no;
                $organ = $fetch->organisation; 
                $companynm = $fetch->companynm;
                $req_amount = number_format($fetch->request_amount, 2);
                $fullname = $fetch->fullname;

                $empid     = $fetch->created_by;
                $deptid    = getdeptid($con, $empid);
                $stage_no  = $fetch->stage;
                $stat      = $fetch->status;
                $project_id = '';
                $subproj_id = '';
                $request_amount = $fetch->request_amount;
                $getfield_id = "approved_by";
                $statuscol = "app_status";
                $tblid     = 'id';
                $url       = 'finance/RXIL/discounting/pending_discounting.php';
                $menuid    = getMenuById($con, $url); // provide menu id
                $table     = "fin_rxil_discounting_history"; // details table name
                $fieldname = "discounting_id"; // parent id column name in details table
                $refid     = $fetch->xid; // parent id of main table
                $refcolmn  = "app_status";
                $getfield  = "stage_remark"; // to fetch approved by id from details table
                $stageColumnHistory = "stage_no";

                if ($stat == '0') {
                    $status = 'Raised';
                } else {
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  
                }

                if ($stat == 0 || $stat == 2 ) {
                     $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid,$request_amount, $empid,$table,$fieldname,$getfield_id,$statuscol,$tblid,$refid,$stageColumnHistory);
                }else {
                    $data = statuswithother($con, 'fin_rxil_discounting_history', 'discounting_id', $refid, $stat, 'approved_by');
                } 

            //$lineData = array($slno,$reqno,$organ,$companynm,$req_amount,$fullname,$create,$status,$data,$inv_type,$inv_name,$inv_no,$amount);
            $lineData = [$slno,$reqno,$fullname,$create,$organ,$companynm,$req_amount,$status,$data,$limit_1,$limit_used_1,$limit_process_1,$limit_available_1,$req_amount,$credit_days,$Type,$invoice_name,$invoice_no,$invoice_amnt,$amount_process,$amount_paid,$availableamount,$amount,$total_amount,$limit_words];
                    fputcsv($file,$lineData);
                        
                    }
            }else{
                $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
                // $limit = number_format($fetch->limit,2);
                // $limit_used = $fetch->limit_used;
                // $limit_process = $fetch->limit_process;
                // $limit_available = $fetch->limit_available;
                $req_amount = number_format($fetch->request_amount,2);
                $credit_days = $fetch->credit_days;

                $slno = $i;
                $reqno = $fetch->discount_req_no;
                $organ = $fetch->organisation; 
                $companynm = $fetch->companynm;
                $req_amount = number_format($fetch->request_amount, 2);
                $fullname = $fetch->fullname;

                $stage_no  = $fetch->stage;
                $stat      = $fetch->status;
                $url       = 'finance/RXIL/discounting/pending_discounting.php';
                $menuid    = getMenuById($con,$url);// provide menu id
                $table     = "fin_rxil_discounting_history";//details table name
                $fieldname = "discounting_id";// parent id coulmn name in details table
                $refid     = $fetch->xid;//parent id of main table
                $refcolmn  = "app_status";
                $getfield  ="stage_remark";//to fetch approved by id from details table
                if ($stat == '0') {
                  $status = 'Request Raised';
                  $color = 'color:Orange';
                } else {
                  $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                  $color = 'color:green';
                }

                $empid = $fetch->created_by; 
                $url = "finance/RXIL/discounting/pending_discounting.php";
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $empid);
                $stage_no = $fetch->stage;
                $stat = $fetch->status; 

                if ($stat == 0 || $stat == 2) {
                     $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                     $color = 'color:Red';
                } else {
                     $data = statuswithother($con, 'fin_rxil_discounting_history', 'discounting_id', $fetch->xid, $stat, 'approved_by');
                     $color = 'color:Green';
                } 

            //$lineData = array($slno,$reqno,$organ,$companynm,$req_amount,$fullname,$create,$status,$data,$inv_type,$inv_name,$inv_no,$amount);
            $lineData = [$slno,$reqno,$fullname,$create,$organ,$companynm,$req_amount,$status,$data,$limit_1,$limit_used_1,$limit_process_1,$limit_available_1,$req_amount,$credit_days,$Type,$invoice_name,$invoice_no,$invoice_amnt,$amount_process,$amount_paid,$availableamount,$amount,$total_amount,$limit_words];
                    fputcsv($file,$lineData);
        
                }
        $i++;
    }
    }
}

// Close the file
fclose($file);

// Output the file to the browser
readfile($filename);

// Delete the file
unlink($filename);
exit();
?>
