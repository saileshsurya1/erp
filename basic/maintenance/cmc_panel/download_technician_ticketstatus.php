<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$filename = "sim_technician_ticketstatusdetails_report_sheet.csv";

$file = fopen($filename,"w");

// Updated header to include OB columns - First row with month names
$lineData = array("TKT Name","State",
    "January","","","",
    "February","","","",
    "March","","","",
    "April","","","",
    "May","","","",
    "June","","","",
    "July","","","",
    "August","","","",
    "September","","","",
    "October","","","",
    "November","","","",
    "December","","","",
    "Total","","","");
fputcsv($file,$lineData);

// Updated sub-header with OB - Second row with column labels
$lineData = array("","",
    "OB","TKT Raised","TKT Solved","% Solved",
    "OB","TKT Raised","TKT Solved","% Solved",
    "OB","TKT Raised","TKT Solved","% Solved",
    "OB","TKT Raised","TKT Solved","% Solved",
    "OB","TKT Raised","TKT Solved","% Solved",
    "OB","TKT Raised","TKT Solved","% Solved",
    "OB","TKT Raised","TKT Solved","% Solved",
    "OB","TKT Raised","TKT Solved","% Solved",
    "OB","TKT Raised","TKT Solved","% Solved",
    "OB","TKT Raised","TKT Solved","% Solved",
    "OB","TKT Raised","TKT Solved","% Solved",
    "OB","TKT Raised","TKT Solved","% Solved",
    "OB","TKT Raised","TKT Solved","% Solved");
fputcsv($file,$lineData);

if(isset($_GET['date'])) {
    $to_day = $_GET['date'];
    if(isset($_GET['spname'])) {
        $spname = mysqli_real_escape_string($con, $_GET['spname']);
        $result = mysqli_query($con,"SELECT x.*,y.*,z.fullname FROM main_complaints_assigned_to x,main_complaints y,mstr_emp z WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = z.id AND x.status ='1' AND z.fullname LIKE '%$spname%' GROUP BY x.cmplnt_assignedto"); 
    } else {
        $result = mysqli_query($con,"SELECT x.*,y.* FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.status ='1' GROUP BY x.cmplnt_assignedto ORDER BY x.id"); 
    } 
}

$i = 1;     
while($fetch = mysqli_fetch_object($result)) {
    // Get technician name
    $emp = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->cmplnt_assignedto'");
    $fetch_name = mysqli_fetch_object($emp);
    $tech_name = $fetch_name->fullname;
    
    // Calculate Opening Balance from previous year
    $prev_year = $to_day - 1;
    $prev_dec_end = $prev_year."/12/31";
    
    $ob_query = mysqli_query($con,"SELECT 
        (SELECT COUNT(*) FROM main_complaints_assigned_to x 
         INNER JOIN main_complaints y ON x.ticket_number = y.ticket_number 
         WHERE x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' 
         AND x.status = '1' 
         AND DATE(y.created_on) <= '$prev_dec_end') -
        (SELECT COUNT(*) FROM main_complaints_assigned_to x 
         INNER JOIN main_complaints y ON x.ticket_number = y.ticket_number 
         WHERE x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' 
         AND x.status = '1' 
         AND DATE(y.created_on) <= '$prev_dec_end' 
         AND y.complaint_status='5') as opening_balance");
    
    $ob_data = mysqli_fetch_object($ob_query);
    $opening_balance = $ob_data->opening_balance;
    
    // Arrays to store monthly data
    $monthly_ob = array();
    $monthly_raised = array();
    $monthly_solved = array();
    $monthly_percent = array();
    
    $monthly_ob[1] = $opening_balance; // January OB
    
    // Loop through 12 months
    for($month = 1; $month <= 12; $month++) {
        $month_str = str_pad($month, 2, '0', STR_PAD_LEFT);
        
        // Calculate days in month
        if($month == 2) {
            $leap = (date('L', strtotime("$to_day-02-01")) ? 'Yes' : 'No');
            $days = ($leap == 'Yes') ? 29 : 28;
        } elseif(in_array($month, [4, 6, 9, 11])) {
            $days = 30;
        } else {
            $days = 31;
        }
        
        $start_date = $to_day."/".$month_str."/01";
        $end_date = $to_day."/".$month_str."/".$days;
        
        // Get raised tickets
        $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");
        $fetch_data = mysqli_fetch_object($data);
        $rcv = $fetch_data->num;
        $monthly_raised[$month] = $rcv;
        
        // Get solved tickets
        $data_slv = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");
        $fetch_data_slv = mysqli_fetch_object($data_slv);
        $slv = $fetch_data_slv->num_slv;
        $monthly_solved[$month] = $slv;
        
        // Calculate percentage
        if($rcv != 0) {
            $percent = round(($slv * 100) / $rcv, 2);
        } else {
            $percent = 0;
        }
        $monthly_percent[$month] = $percent;
        
        // Calculate pending for next month's OB
        $monthly_pending = $monthly_ob[$month] + $rcv - $slv;
        
        // Set next month OB
        if($month < 12) {
            $monthly_ob[$month + 1] = $monthly_pending;
        }
    }
    
    // Calculate totals
    $total_raised = array_sum($monthly_raised);
    $total_solved = array_sum($monthly_solved);
    
    if($total_raised != 0) {
        $total_percent = round(($total_solved * 100) / $total_raised, 2);
    } else {
        $total_percent = 0;
    }
    
    // Build CSV line with OB columns
    $lineData = array(
        $tech_name,
        "",
        // January
        $monthly_ob[1], $monthly_raised[1], $monthly_solved[1], $monthly_percent[1],
        // February
        $monthly_ob[2], $monthly_raised[2], $monthly_solved[2], $monthly_percent[2],
        // March
        $monthly_ob[3], $monthly_raised[3], $monthly_solved[3], $monthly_percent[3],
        // April
        $monthly_ob[4], $monthly_raised[4], $monthly_solved[4], $monthly_percent[4],
        // May
        $monthly_ob[5], $monthly_raised[5], $monthly_solved[5], $monthly_percent[5],
        // June
        $monthly_ob[6], $monthly_raised[6], $monthly_solved[6], $monthly_percent[6],
        // July
        $monthly_ob[7], $monthly_raised[7], $monthly_solved[7], $monthly_percent[7],
        // August
        $monthly_ob[8], $monthly_raised[8], $monthly_solved[8], $monthly_percent[8],
        // September
        $monthly_ob[9], $monthly_raised[9], $monthly_solved[9], $monthly_percent[9],
        // October
        $monthly_ob[10], $monthly_raised[10], $monthly_solved[10], $monthly_percent[10],
        // November
        $monthly_ob[11], $monthly_raised[11], $monthly_solved[11], $monthly_percent[11],
        // December
        $monthly_ob[12], $monthly_raised[12], $monthly_solved[12], $monthly_percent[12],
        // Total
        $opening_balance, $total_raised, $total_solved, $total_percent
    );
    
    fputcsv($file, $lineData);
    $i++;
}

fclose($file); 

// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// Delete file
unlink($filename);
exit();
?>