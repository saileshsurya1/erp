<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
error_reporting(0);
if( isset($_GET['fd']) && isset($_GET['td']) )
{
    $output='';
    $header = ""."\t".""."\t".""."\t"."MAINTENANCE DPR DETAILS";

    $i=0;

    if ($_GET['fd']!=='' && $_GET['td']!=='') 
    {
        $result = mysqli_query($con, "SELECT * FROM `main_dpr`  WHERE  DATE(pdate) BETWEEN '".$_GET['fd']."' AND '".$_GET['td']."' GROUP BY pdate,created_by ");
    }
    else
    {
 $result = mysqli_query($con,"SELECT a.*,b.sname,c.distname,d.blockname,e.gpname,f.villagename,g.fullname FROM `main_dpr` a, `prj_state` b, `prj_district` c, `prj_block` d, `prj_gpanchayat` e, `prj_village` f, `mstr_emp` g WHERE a.`sid`= b.`id` AND a.`did`= c.`id` AND a.`bid`= d.`id` AND a.`gid`= e.`id` AND a.`vid`= f.`id` AND a.`created_by`= g.`id` GROUP BY a.`pdate`,a.`created_by` ORDER BY a.`pdate` DESC "); 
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
                    <td>PROJECT</td>
                    <td>SUB PROJECT</td>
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

            $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$resco_dpr_list->projectID'");
            $fetch_prj = mysqli_fetch_object($project);

            $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$resco_dpr_list->subprojectID'");
             $fetch_subprj = mysqli_fetch_object($sub_project);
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
            $output.=
            '<tr>
                <td>'.$i.'</td>
                <td>'.date('d.m.y',strtotime($resco_dpr_list->pdate)).'</td>

                <td>'.$fetch_dpr_by->fullname.'</td>
                <td>'.$fetch_prj->pname.'</td>
                <td>'.$fetch_subprj->spname.'</td>             
                <td>'.$status.'</td>
                 <td>'.$resco_dpr_list->user_ip_address.'</td>
               <td>'.$resco_dpr_list->ip_address.'</td> 
                <td>'.date('d.m.y',strtotime($resco_dpr_list->created_on)).'</td>
            </tr>';
        // }
    }
        $output.='</table>';
    }

    header("Content-type: application/octet-stream");
    header("Content-Disposition: attachment; filename=maintenance dpr list.xls");
    header("Pragma: no-cache");
    header("Expires: 0"); 
    echo $header."\n".$output;
}
?>