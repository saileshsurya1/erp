<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if( isset($_GET['fd']) && isset($_GET['td']) && isset($_GET['usrid']))
{
    $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$_GET['usrid']."' ");
    $fetch_dpr_by=mysqli_fetch_object($dpr_by);

    $output='';
    $header = ""."\t".""."\t".""."\t"."RESCO DPR DETAILS OF ".$fetch_dpr_by->fullname;

    $i=0;

    if ($_GET['fd']!=='' && $_GET['td']!=='' && $_GET['usrid']!=='') 
    {
        $result = mysqli_query($con, "SELECT * FROM `resco_dpr`  WHERE  DATE(created_date) BETWEEN '".$_GET['fd']."' AND '".$_GET['td']."' AND `adminId`=".$_GET['usrid']." GROUP BY rescoID ");
    }
    else
    {
        $result = mysqli_query($con, "SELECT * FROM `resco_dpr`  WHERE `adminId`=".$_GET['usrid']." ORDER BY created_date DESC");
    }

    if ($result->num_rows >0) 
    {
        $output.=
        '<table border=1>
            <thead>
                <tr>
                    <td>SL NO</td>
                    <td>PROJECT</td>
                    <td>SUB PROJECT</td>
                    <td>WORK TYPE</td>
                    <td>NO. OF UNIT</td>
                    <td>NOTES</td>
                    <td>STATUS</td>
                    <td>DATE</td>
                </tr>
            </thead>';
        while ( $resco_dpr_list = $result->fetch_object() ) 
        {
            $i++;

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
          
            $output.=
            '<tr>
                <td>'.$i.'</td>
                <td>'.$fetch_prj->pname.'</td>
                <td>'.$fetch_subprj->spname.'</td>
                <td>'.$worktype.'</td>
                <td>'.$fetch_countunit->cnt.'</td>
                <td>'.$resco_dpr_list->notes.'</td>
                <td>'.$status.'</td>
                <td>'.date('d.m.y',strtotime($resco_dpr_list->created_date)).'</td>
            </tr>';
        }
        $output.='</table>';
    }

	header("Content-type: application/octet-stream");
	header("Content-Disposition: attachment; filename=resco site engineer list.xls");
	header("Pragma: no-cache");
	header("Expires: 0"); 
	echo $header."\n".$output;
}
?>