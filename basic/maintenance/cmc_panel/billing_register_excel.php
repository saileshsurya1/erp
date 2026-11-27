<?php
require_once('../../auth.php');
require_once('../../config.php');

error_reporting(0);

$output = '';
$header = "\t\t\t<b>CMC Billing Details</b>\n";
$i = 1;

$abc = mysqli_query($con, "SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id ");

if (mysqli_num_rows($abc) > 0) {
$result = mysqli_query($con, "
    SELECT 
        x.*, x.id as xid, 
        y.*, 
        z.*, z.id as zid, 
        x.project_name AS pid, 
        y.sp_name AS spid, 
        a.*, 
        b.* 
    FROM 
        prj_order x 
        JOIN prj_order_details y ON x.unique_id = y.unique_id 
        JOIN prj_order_add z ON x.unique_id = z.unique_id 
        JOIN main_valuation_add a ON x.project_name = a.project_id AND y.sp_name = a.subproject_id 
        JOIN main_accept b ON a.project_id = b.p_id AND a.subproject_id = b.s_id GROUP BY z.habitatname
");
} else {
$result = mysqli_query($con, "
    SELECT 
        x.*, 
        x.project_id AS pid, 
        x.subprj_id AS spid, 
        y.*, 
        b.* 
    FROM 
        `main_prj_add` x 
        JOIN main_valuation_add y ON x.subprj_id = y.subproject_id AND x.project_id = y.project_id 
        JOIN main_accept b ON y.project_id = b.p_id AND y.subproject_id = b.s_id 
    WHERE 
        x.status = '1' GROUP BY x.habitatname
");
}

if (mysqli_num_rows($result) > 0) {
    $output .= '<table border=1>
                    <thead>
                        <tr>
                            <th>SL NO</th>
                            <th>Project</th>
                            <th>Subproject</th>
                            <th>District</th>
                            <th>Block</th>
                            <th>Grampanchayat</th>
                            <th>Village</th>
                            <th>Habitat</th>
                            <th>Date</th>
                            <th>Quantity</th>
                            <th>CMC Period</th>
                            <th>Mode</th>
                            <th>Total Billing Period</th>
                            <th>Rate Per Period</th>
                            <th>Complete Billing</th>
                            <th>Amount</th>
                        </tr>
                    </thead>';

    $a = 1;

    while ($fetch = mysqli_fetch_object($result)) {
        $project = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`= '$fetch->pid'");
        $fetch_prj = mysqli_fetch_object($project);
        $fetch_prj->pname;

        $sub_project = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`= '$fetch->spid'");
        $fetch_subprj = mysqli_fetch_object($sub_project);
        $fetch_subprj->spname;

        $dist_name = mysqli_query($con, "SELECT * FROM `prj_district` WHERE id = '$fetch->did'AND status = '1'");
        $f_dist_name = mysqli_fetch_object($dist_name);
        $f_dist_name->distname;

        $block_name = mysqli_query($con, "SELECT * FROM `prj_block` WHERE id = '$fetch->bid'AND status = '1'");
        $f_block_name = mysqli_fetch_object($block_name);
        $f_block_name->blockname;

        $gname = mysqli_query($con, "SELECT * FROM `prj_gpanchayat` WHERE id = '$fetch->gid'AND status = '1'");
        $f_gp_name = mysqli_fetch_object($gname);
        $f_gp_name->gpname;

        $vname = mysqli_query($con, "SELECT * FROM `prj_village` WHERE id = '$fetch->vid'AND status = '1'");
        $v_name = mysqli_fetch_object($vname);
        $v_name->villagename;
      $last = mysqli_query($con, "SELECT x.*,y.*,z.omdate FROM main_prj x,main_prj_details y,main_accept z WHERE x.id = y.p_id AND x.project = '$fetch->pid' AND z.p_id=x.project AND z.s_id= x.sub_project AND x.sub_project = '$fetch->spid' AND z.habitat = '$fetch->habitatname' AND x.status = '1' AND z.omdate!='0000-00-00' ORDER BY y.id DESC LIMIT 1");

        if (mysqli_num_rows($last) > 0) {
            $fetch_last = mysqli_fetch_object($last);
            $last_date = $fetch_last->omdate;
            $last_dt = $fetch_last->omdate;
        } else {
            $last_i = mysqli_query($con, "SELECT x.*,y.omdate FROM main_prj_add x,main_accept y WHERE x.`project_id` ='$fetch->pid' AND x.`project_id`=y.p_id AND x.`subprj_id`=y.s_id AND x.`subprj_id`='$fetch->spid' AND y.`habitat`='$fetch->habitatname' AND y.omdate!='0000-00-00' ORDER BY id DESC LIMIT 1");

            if (mysqli_num_rows($last_i) > 0) {
                $fetch_last = mysqli_fetch_object($last_i);
                $last_date = $fetch_last->omdate;
                $last_dt = $fetch_last->omdate;
            } else {
                $last_dt = '0000-00-00';
            }
        }
        $fetch->habitatname;
        $fetch->qty;
        $fetch->mode;
        $fetch->cmc_per;
         if ($fetch->mode == 'Monthly') {
                 
                    $counts = ($fetch->cmc_per * 12 * $fetch->qty) / 1;
                } elseif ($fetch->mode == 'Quarterly') {
                    
                     $counts = ($fetch->cmc_per * 12 * $fetch->qty) / 3;
                } elseif ($fetch->mode == 'Half Yearly') {
                    
                     $counts = ($fetch->cmc_per * 12 * $fetch->qty) / 6;
                } elseif ($fetch->mode == 'Yearly') {
                    
                     $counts = ($fetch->cmc_per * 12 * $fetch->qty) / 12;
    }
    if ($fetch->mode == 'Monthly') {
                    $time_period = 1;
                } elseif ($fetch->mode == 'Quarterly') {
                    $time_period = 3;
                } elseif ($fetch->mode == 'Half Yearly') {
                    $time_period = 6;
                } elseif ($fetch->mode == 'Yearly') {
                    $time_period = 12;
                }
               $last_day = $last_date;

                $date = new DateTime($last_date);
                $date->modify('+' . $fetch->cmc_per . 'Year');
                $last_dur = $date->format('Y-m-d');
                $today_date = date('Y-m-d');
                if ($fetch->mode == 'Monthly') {
                     $count = ($fetch->cmc_per * 12) / 1;
                } elseif ($fetch->mode == 'Quarterly') {
                     $count = ($fetch->cmc_per * 12) / 3;
                } elseif ($fetch->mode == 'Half Yearly') {
                     $count = ($fetch->cmc_per * 12) / 6;
                } elseif ($fetch->mode == 'Yearly') {
                     $count = ($fetch->cmc_per * 12) / 12;
                  }
                  // $rate=$count/$fetch->qty;
                  for ($i = 0; $i < $count; $i++) {
    $date = new DateTime($last_date);
    $date->modify('+' . $time_period . 'month');
    $last_date = $date->format('Y-m-d');
    $arr[] = $last_date;
}

$count_all = count($arr);
$today_date = date('Y-m-d');

$newNumbers = array_filter(
    $arr,
    function ($value) use ($today_date) {
        return ($value <= $today_date);
    }
);

if (!empty($newNumbers)) {
    $count = count($newNumbers);
} else {
    $count = 0;
}
                  $UCBP = $fetch->qty * $count;
                  //$rate=$count/$fetch->qty;
   
        $converted = mysqli_query($con, "SELECT sum(`conversion`) as sum_convert FROM `main_bill_conversion` WHERE `project_id` = '$fetch->pid' AND `subprj_id`= '$fetch->spid' AND `habitatname` = '$fetch->habitatname'AND status = '1'");

        if (mysqli_num_rows($converted) > 0) {
            $total_convert = mysqli_fetch_object($converted);
            $UCP = $total_convert->sum_convert;
        } else {
            $UCP = 0;
        }
        $pend_count = $UCBP - $UCP ;
        $amount1 = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$fetch->pid' AND `subproject_id` = '$fetch->spid'");

                                  if(mysqli_num_rows($amount1)>0)

                            {

                                $fetch_amount = mysqli_fetch_object($amount1);

                                 $val =  $fetch_amount->unit_value;

                                $amount_per =$val/$count_all;

                                    $rate=$val/$counts;
                                    $amt=$rate*$UCP;

                                  $amount_total = $amount_per*$pend_count;

                                 $amount_total = number_format($amount_total, 2);

                            }

                          else{
                              $rate= 0;
                              $amount_total = 0;

                          }

        $output .= '<tr>
                        <td>' . $a . '</td>
                        <td>' . $fetch_prj->pname . '</td>
                        <td>' . $fetch_subprj->spname . '</td>
                        <td>' . $f_dist_name->distname . '</td>
                        <td>' . $f_block_name->blockname . '</td>
                        <td>' . $f_gp_name->gpname . '</td>
                        <td>' . $v_name->villagename . '</td>
                        <td>' . $fetch->habitatname . '</td>
                        <td>' . $last_dt . '</td>
                        <td>' . $fetch->qty . '</td>
                        <td>' . $fetch->cmc_per . '</td>
                        <td>' . $fetch->mode . '</td>
                        <td>' . $counts . '</td>
                        <td>' . $rate . '</td>
                        <td>' . $UCP . '</td>
                        <td>' . $amt . '</td>
                    </tr>';

        $a++;
    }

    $output .= '</table>';
}

header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=CMC_billing_register.xls");
header("Pragma: no-cache");
header("Expires: 0");
echo $header . $output;
?>
