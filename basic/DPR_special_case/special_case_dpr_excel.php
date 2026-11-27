<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
error_reporting(0);
if( isset($_GET['fd']) && isset($_GET['td']) )
{
    $output='';
    $header = ""."\t".""."\t".""."\t"."SPECIAL CASE DPR DETAILS";

    $i=0;

    if ($_GET['fd']!=='' && $_GET['td']!=='') 
    {
        $result = mysqli_query($con, "SELECT * FROM `special_case_dpr`  WHERE  DATE(pdate) BETWEEN '".$_GET['fd']."' AND '".$_GET['td']."' GROUP BY pdate,created_by ");
    }
    else
    {

 $result = mysqli_query($con,"SELECT * FROM `special_case_dpr` GROUP BY `pdate`,`created_by` ORDER BY `pdate` DESC"); 
    }

    if ($result->num_rows >0) 
    {
        $output.=
        '<table border=1>
            <thead>
                <tr>
                    <td>SL NO</td>
                    <td>DPR DATE</td>
                    <td>DPR BY</td>
                    <td>STATUS</td>
                    <th>User IP</th>
                    <th>Approver IP</th>
                    <td>DPR SUBMITTED ON</td>
                </tr>
            </thead>';
        while ( $resco_dpr_list = $result->fetch_object() ) 
        {
            $i++;

            $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$resco_dpr_list->created_by."' ");
            $fetch_dpr_by=mysqli_fetch_object($dpr_by);

            $status='';
            if ($resco_dpr_list->status==0) 
            {
                $status="Pending";
            }
            if ($resco_dpr_list->status==1) 
            {
                $status="Approved";
            }
             if ($resco_dpr_list->status==2) 
            {
                $status="Recheck";
            }
            if ($resco_dpr_list->status==3) 
            {
                $status="Cancelled";
            }
          $output .= 
            '<tr>
                <td>' . $i . '</td>
                <td>' . date('d.m.y', strtotime($resco_dpr_list->pdate)) . '</td>
                <td>' . $fetch_dpr_by->fullname . '</td>
                <td>' . $status . '</td>
                <td>' . $resco_dpr_list->user_ip_address . '</td>
                <td>' . ($resco_dpr_list->ip_address !== NULL ? $resco_dpr_list->ip_address : "Not Approved Yet") . '</td>
                <td>' . date('d.m.y', strtotime($resco_dpr_list->created_on)) . '</td>
            </tr>';

        // }
    }
        $output.='</table>';
    }

    header("Content-type: application/octet-stream");
    header("Content-Disposition: attachment; filename=Special case employee dpr list.xls");
    header("Pragma: no-cache");
    header("Expires: 0"); 
    echo $header."\n".$output;
}
?>