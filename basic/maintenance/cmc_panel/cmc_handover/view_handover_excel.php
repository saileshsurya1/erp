<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename = "CMC Handover Details" . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');

    $prj_id    = $_GET['pid'];
    $subprj_id = $_GET['sub_id'];
    $habitat   = $_GET['habitat'];
?>

<table width="100%" border="1" cellspacing="0" cellpadding="6">
    <thead class="bg-dark">
        <tr>
            <th>SlNo</th>
            <th>Date</th>
            <th>Raised</th>
            <th>Accept</th>
            <th>Review</th>
            <th>Pending</th>
            <th>Attachment</th>
        </tr>
    </thead>
    <?php
        $action = $_REQUEST['action'];
        $action == "cmc_handover";


        $test = "SELECT x.*,y.* FROM main_prj_details x LEFT JOIN main_prj y ON y.id = x.p_id WHERE y.project = '$prj_id' AND y.sub_project = '$subprj_id' AND x.habitat = '$habitat' AND x.status='1' ORDER BY x.id DESC"; 

        $result = mysqli_query($con,$test);
        if (!$result) {
            die('SQL Error: ' . mysqli_error($con));
        }
        $i = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($fetch = mysqli_fetch_object($result)) {
                $unique_id = $fetch->unique_id;
                $created_on = date('d-m-Y ', strtotime($fetch->date));
                $raise = $fetch->raise_unit;
                
                $hand_over = mysqli_query($con,"SELECT sum(accept)as accept FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$habitat' AND `unique_id` = '$unique_id'AND status='1'" );
                if(mysqli_num_rows($hand_over)>0){
                    $fetch_handover = mysqli_fetch_object($hand_over);
                    $accept = $fetch_handover->accept;
                }else{
                    $accept = 0;
                }

                $review = mysqli_query($con,"SELECT sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND `habitat` = '$habitat' AND `unique_id` = '$fetch->unique_id' AND status='1'");
                if(mysqli_num_rows($review)>0){
                    $fetch_review = mysqli_fetch_object($review);
                    $review = $fetch_review->sum_review;
                }else{
                    $review = "0";
                }

                $pending = $raise-($accept + $review);

                $file_array = $fetch->comp_cert;
                $array = explode(",", $file_array);

                $file_html = "<ul>";

                foreach($array as $value){
                    if($value != ""){
                        $file_html .= '<li><a href="../att_doc/'.$value.'" target="_blank">'.$value.'</a></li>';
                    }
                }

                $file_html .= "</ul>";
                
                ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $created_on; ?></td>
                        <td><?php echo $raise; ?></td>
                        <td><?php echo $accept; ?></td>
                        <td><?php echo $review; ?></td>
                        <td><?php echo $pending; ?></td>
                        <td><?php echo $file_html; ?></td>

                    </tr>
                <?php
                $i++;
            }
        }else {
            echo '<tr><td colspan="16"><center>No Record Found</center></td></tr>';
        }
    ?>
    </tbody>
</table>