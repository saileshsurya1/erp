<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
error_reporting(0);
if( isset($_GET['fd']) && isset($_GET['td']) )
{
    $output='';
    $header = ""."\t".""."\t".""."\t"."RESCO DPR DETAILS";

    $i=0;

    if ($_GET['fd']!=='' && $_GET['td']!=='') 
    {
      $result = mysqli_query($con, "SELECT * FROM `resco_dpr`  WHERE  DATE(rdate) BETWEEN '".$_GET['fd']."' AND '".$_GET['td']."' GROUP BY rdate,adminId ");
    }
    else
    {
 $result = mysqli_query($con,"SELECT * FROM `resco_dpr` GROUP BY rdate,adminId  ORDER BY created_date DESC"); 
    }

    if ($result->num_rows >0) 
    {
        $output.=
        '<table border=1>
            <thead>
                <tr>
                    <td>SL NO</td>
                    <td>DPR BY</td>
                     <td>DPR DATE</td>
                    <td>PROJECT</td>
                    <td>SUB PROJECT</td>
                    <td>STATUS</td>
                    <td>DATE</td>
                </tr>
            </thead>';
        while ( $resco_dpr_list = $result->fetch_object() ) 
        {
            $i++;

            $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$resco_dpr_list->adminId."' ");
            $fetch_dpr_by=mysqli_fetch_object($dpr_by);

            $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$resco_dpr_list->projectID'");
            $fetch_prj = mysqli_fetch_object($project);

            $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$resco_dpr_list->SubprojectID'");
             $fetch_subprj = mysqli_fetch_object($sub_project);
              $worktype='';
            if ($resco_dpr_list->worktype==1) 
            {
              $worktype="Field";
            }
            if ($resco_dpr_list->worktype==2) 
            {
              $worktype="Office";
            }

            $countunits = mysqli_query($con,"SELECT COUNT(rescoID) as cnt FROM resco_detail_dpr WHERE rescoID='".$resco_dpr_list->rescoID."' ");
            $fetch_countunit= mysqli_fetch_object($countunits);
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
                <td>'.$fetch_dpr_by->fullname.'</td>
                <td>'.date('d.m.y',strtotime($resco_dpr_list->rdate)).'</td>

                
                <td>'.$fetch_prj->pname.'</td>
                <td>'.$fetch_subprj->spname.'</td>
                            
                          <td>'.$status.'</td>
                <td>'.date('d.m.y',strtotime($resco_dpr_list->created_date)).'</td>
            </tr>';
        // }
    }
        $output.='</table>';
    }

    header("Content-type: application/octet-stream");
    header("Content-Disposition: attachment; filename=resco dpr list.xls");
    header("Pragma: no-cache");
    header("Expires: 0"); 
    echo $header."\n".$output;
}
?>