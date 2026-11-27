<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['s_id']))
{
    $to_day = $_POST['s_id'];
?>
    <script>
    /*Ajax Pagination*/
    $(document).ready(function(){
        $('.testj').click(function(pg) {
            pg.preventDefault();
            var get_value = $(this).attr('href').split('=');
            var gtv = get_value[1]; 
            var from_date = $("#from_date").val();
            
            $.ajax({
                type: 'POST',
                url: 'search_techticket.php',
                data: {page:gtv, s_id:from_date},
                success:function(results1){
                    $('#vn1').html(results1);
                }
            });
            
            return false;
        });
    });
    </script>

    <input type="hidden" name="from_date" id="from_date" value="<?php echo $to_day; ?>">

    <div class="table-responsive" id="vn1">
        <table class="table table-bordered" id="tab-1">
            <thead> 
                <tr class="stickone" style="background-color:#a2fc8b;"> 
                    <th>TKT name</th>
                    <th>State</th>
                    <th colspan="4">January</th>
                    <th colspan="4">February</th>
                    <th colspan="4">March</th>
                    <th colspan="4">April</th>
                    <th colspan="4">May</th>
                    <th colspan="4">June</th>
                    <th colspan="4">July</th>
                    <th colspan="4">August</th>
                    <th colspan="4">September</th>
                    <th colspan="4">October</th>
                    <th colspan="4">November</th>
                    <th colspan="4">December</th>
                    <th colspan="4">Total</th>
                    <th>Details</th>
                </tr>  
            </thead> 
            
            <tbody>
                <tr class="stickones">
                    <td class="fixcol"></td>
                    <td></td>
                    <?php
                    $colors = ['#FFF192', '#B7E9F7', '#aed581'];
                    for($i = 0; $i < 12; $i++) {
                        $color = $colors[$i % 3];
                        echo "<td class='ob-column'>OB</td>";
                        echo "<td style='background-color:$color;'>TKT Raised</td>";
                        echo "<td style='background-color:$color;'>TKT Solved</td>";
                        echo "<td style='background-color:$color;'>% Solved</td>";
                    }
                    ?>
                    <td class="ob-column">OB</td>
                    <td style="background-color:#FFF192;">TKT Raised</td>
                    <td style="background-color:#FFF192;">TKT Solved</td>
                    <td style="background-color:#FFF192;">% Solved</td>
                    <td class="poscol"></td>
                </tr>

<?php
// Pagination
$query = mysqli_query($con, "SELECT COUNT(*) as num_t FROM ( SELECT COUNT(*) as `num` FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.status ='1' GROUP BY x.cmplnt_assignedto) as X");
$total_pages = mysqli_fetch_array($query);
$total_pages = $total_pages['num_t'];

$limit = 15;

if(isset($_POST['page'])) { 
    $page = $_POST['page'];
} else {
    $page = 0;
}

if($page) 
    $start = ($page - 1) * $limit;
else
    $start = 0;

if ($page == 0) $page = 1;
$prev = $page - 1;
$first_number = $prev+1;
$showing_limit = $first_number+2;
$next = $showing_limit + 1;
$lastpage = ceil($total_pages/$limit);
$last_number = $lastpage-2;

$pagination = "";

if($lastpage > 1) {   
    $pagination .= "<div class=\"pagination\">";
    
    if ($page > 1) {
        $pagination.= "<a href=\"?page=1\" class=\"testj\" id=\"testj\">|« First</a> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<a href=\"?page=$prev\" class=\"testj\" id=\"testj\">« Previous</a> &nbsp;&nbsp;&nbsp;";
    } else {
        $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
        $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 
    }
    
    if ($page > $last_number) {
        for($i = $last_number; $i <= $last_number+2; $i++) {
            $pagination .= '<a href="?page='.$i.'"class="testj" id="testj">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
        }
    } else {
        for($i = $first_number; $i <= $showing_limit; $i++) {
            $pagination .= '<a href="?page='.$i.'"class="testj" id="testj">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
        }
    }
    
    if ($page < $last_number) {
        $pagination.= "<a href=\"?page=$next\" class=\"testj\" id=\"testj\">Next »</a> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<a href=\"?page=$lastpage\" class=\"testj\" id=\"testj\">Last »|</a>";
    } else {
        $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
        $pagination.= "<span class=\"disabled\">Last »|</span>";
    }
    
    $pagination.= "</div>\n";       
}

$result = mysqli_query($con,"SELECT x.*,y.* FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.status ='1' GROUP BY x.cmplnt_assignedto ORDER BY x.id limit $start,$limit");

$total_results = mysqli_num_rows($result);
if($total_results == 0) {
    $Error_message="NO RECORDS FOUND.";
}

$i=$start; 
while($fetch=mysqli_fetch_object($result)) {
    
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
    
    // Array to store monthly data
    $monthly_ob = array();
    $monthly_raised = array();
    $monthly_solved = array();
    $monthly_pending = array();
    
    $monthly_ob[1] = $opening_balance; // January OB
?>
    <tr>
        <td class="fixcol">
            <?php
            $emp = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->cmplnt_assignedto'");
            $fetch_name = mysqli_fetch_object($emp);
            echo "<b>".$fetch_name->fullname."</b>";
            ?>
        </td>
        <td></td>

<?php
// Loop through 12 months
$colors = ['#FFF192', '#B7E9F7', '#aed581'];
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
    $color = $colors[($month - 1) % 3];
    
    // Get raised tickets
    $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");
    $fetch_data = mysqli_fetch_object($data);
    $rcv = $fetch_data->num;
    $monthly_raised[$month] = $rcv;
    $total_raise[] = $rcv;
    
    // Get solved tickets
    $data_slv = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");
    $fetch_data_slv = mysqli_fetch_object($data_slv);
    $slv = $fetch_data_slv->num_slv;
    $monthly_solved[$month] = $slv;
    $total_slv[] = $slv;
    
    // Calculate pending
    $monthly_pending[$month] = $monthly_ob[$month] + $rcv - $slv;
    
    // Set next month OB
    if($month < 12) {
        $monthly_ob[$month + 1] = $monthly_pending[$month];
    }
    
    // Calculate percentage
    if($rcv != '0') {
        $percent = round(($slv*100)/($rcv), 2);
    } else {
        $percent = 0;
    }
    
    // Display data
    echo "<td class='ob-column'>{$monthly_ob[$month]}</td>";
    echo "<td style='background-color:$color;'>$rcv</td>";
    echo "<td style='background-color:$color;'>$slv</td>";
    echo "<td style='background-color:$color;'>$percent%</td>";
}

// Total columns
$total_raised_sum = array_sum($total_raise);
$total_solved_sum = array_sum($total_slv);
$total_pending_sum = $monthly_pending[12];
$total_percent = ($total_raised_sum > 0) ? round(($total_solved_sum*100)/$total_raised_sum, 2) : 0;
?>
        <td class="ob-column"><?php echo $opening_balance; ?></td>
        <td style="background-color:#FFF192;"><strong><?php echo $total_raised_sum; ?></strong></td>
        <td style="background-color:#FFF192;"><strong><?php echo $total_solved_sum; ?></strong></td>
        <td style="background-color:#FFF192;"><strong><?php echo $total_percent; ?>%</strong></td>
        <td><a href="tech_details.php?tech_id=<?php echo $fetch->cmplnt_assignedto;?>&date=<?php echo $to_day;?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Details</b></a></td>
    </tr>
<?php 
    $i++;
    unset($total_raise);
    unset($total_slv);
} 
?>
<?php
if(isset($Error_message)) {
    echo "<tr align='center'><td colspan='63'> $Error_message </td></tr>";
}
?>
            </tbody>
        </table>
        <?php 
        echo $pagination;
        ?>
    </div>
<?php
}
?>