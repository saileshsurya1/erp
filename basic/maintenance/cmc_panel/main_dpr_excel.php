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
        $result = mysqli_query($con, "SELECT * FROM `main_dpr`  WHERE  DATE(pdate) BETWEEN '".$_GET['fd']."' AND '".$_GET['td']."' GROUP BY id ");
    }
    else
    {
 $result = mysqli_query($con,"SELECT a.*,b.sname,c.distname,d.blockname,e.gpname,f.villagename,g.fullname FROM `main_dpr` a, `prj_state` b, `prj_district` c, `prj_block` d, `prj_gpanchayat` e, `prj_village` f, `mstr_emp` g WHERE a.`sid`= b.`id` AND a.`did`= c.`id` AND a.`bid`= d.`id` AND a.`gid`= e.`id` AND a.`vid`= f.`id` AND a.`created_by`= g.`id` ORDER BY a.`id` "); 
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
                    <td>STATE</td>
                    <td>DISTRICT</td>
                    <td>BLOCK</td>
                    <td>GRAMPANCHAYAT</td>
                    <td>VILLAGE</td>
                    <td>WORK DETAILS</td>
                    <td>STATUS</td>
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
              $state_by = mysqli_query($con, "SELECT sname FROM `prj_state`  WHERE id='".$resco_dpr_list->sid."' ");
               $fetch_dpr_state=mysqli_fetch_object($state_by);
               $dist_by = mysqli_query($con, "SELECT distname FROM `prj_district`  WHERE id='".$resco_dpr_list->did."' ");
             $fetch_dpr_dist=mysqli_fetch_object($dist_by);
             $block_by = mysqli_query($con, "SELECT blockname FROM `prj_block`  WHERE id='".$resco_dpr_list->bid."' ");
             $fetch_dpr_block=mysqli_fetch_object($block_by);
            $gp_by = mysqli_query($con, "SELECT gpname FROM `prj_gpanchayat`  WHERE id='".$resco_dpr_list->gid."' ");
            $fetch_dpr_gp=mysqli_fetch_object($gp_by);
         $v_by = mysqli_query($con, "SELECT villagename FROM `prj_village`  WHERE id='".$resco_dpr_list->vid."' ");
        $fetch_dpr_v=mysqli_fetch_object($v_by);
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
               <td>'.$fetch_dpr_state->sname.'</td>             
               <td>'.$fetch_dpr_dist->distname.'</td>             
               <td>'.$fetch_dpr_block->blockname.'</td>             
               <td>'.$fetch_dpr_gp->gpname.'</td>             
               <td>'.$fetch_dpr_v->villagename.'</td>            

                        <td>'.$resco_dpr_list->workdtls.'</td>             
                          <td>'.$status.'</td>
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