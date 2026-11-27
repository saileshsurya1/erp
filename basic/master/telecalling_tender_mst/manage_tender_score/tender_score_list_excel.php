<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename = " Tender Scoring Master" . ".xls";
    header("Content-Disposition: attachment; filename=$filename");
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');
?>
<table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
    <thead class="bg-dark">
        <tr>
            <th>Sl.NO</th>   
            <th>Tender Score</th>
            <th>Created By</th>
            <th>Creation On</th>
        </tr>
    </thead>
    <?php
        $action = $_REQUEST['action'];
        if ($action == "tender_score") {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $tender = $_REQUEST['tender'];
            $createby = $_REQUEST['created_id'];
            $from_dt = $_REQUEST['from_dt'];
            $to_dt = $_REQUEST['to_dt'];
            $searchall = trim($_REQUEST['searchall']);

            // Construct WHERE clause
            $wherecon = "";
            $wherecon1 = "";

            if ($tender != "") {
                $wherecon .= "AND x.id = '$tender' ";
            }
            if ($createby != "") {
                $wherecon .= "AND x.created_by='$createby' ";
            }

            if ($from_dt != '' && $to_dt != '') {
                $fdt = date('Y-m-d', strtotime($from_dt));
                $tdt = date('Y-m-d', strtotime($to_dt));
                $wherecon .= " AND date(x.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
            }
            //- for all search
            if ($searchall != '') {
                $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
                $is_date = false;
                foreach ($possible_formats as $format) {
                    $date = DateTime::createFromFormat($format, $searchall);
                    if ($date !== false) {
                        // Successfully parsed the date
                        $searchall1 = $date->format('Y-m-d');
                        $wherecon .= " AND ( date(x.created_on) = '" . $searchall1 . "' )";
                        $is_date = true;
                        break;
                    }
                }
                if (!$is_date) {
                    $wherecon .= " AND (
                            x.tender_score LIKE '%$searchall%' OR
                            m.fullname LIKE '%$searchall%'  
                                
                        )";
                }
            }
        }

        $test = "SELECT x.id,x.tender_score,x.created_by,x.created_on,m.fullname FROM mstr_tender_scoring x LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE x.status = '1' $wherecon ORDER BY x.id DESC"; 

        $result = mysqli_query($con,$test);
        if (!$result) {
            die('SQL Error: ' . mysqli_error($con));
        }
        $i = 1;
        if (mysqli_num_rows($result) > 0) {
            while ($fetch = mysqli_fetch_object($result)) {
                $main_id = $fetch->id;
                $tend_score = $fetch->tender_score;
                $structure_score = $fetch->structure_score;
                $bos_score = $fetch->bos_score;
                $created_by = $fetch->created_by;
                $created_bynm = getAllemployeedetails($con, $created_by);
                $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
                

                ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $tend_score; ?></td>
                        <td><?php echo $created_bynm; ?></td>
                        <td><?php echo $created_on; ?></td>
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