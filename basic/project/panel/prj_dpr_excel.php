<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
error_reporting(0);

if( isset($_GET['fd']) && isset($_GET['td']) && isset($_GET['empid']) && isset($_GET['prjid']))
{
    $output='';
    $header = ""."\t".""."\t".""."\t"."PROJECT DPR DETAILS";

    $i=0;


    if ($_GET['empid']!=='' && $_GET['fd']!=='' && $_GET['td']!=='') 
    {
        $result = mysqli_query($con, "SELECT * FROM `prj_dpr`  WHERE created_by='".$_GET['empid']."' AND DATE(dpr_date) BETWEEN '".$_GET['fd']."' AND '".$_GET['td']."' GROUP BY dpr_date,created_by ");
    }
    elseif ($_GET['prjid']!=='' && $_GET['fd']!=='' && $_GET['td']!=='') 
    {
        $result = mysqli_query($con, "SELECT * FROM `prj_dpr`  WHERE projectID='".$_GET['prjid']."' AND DATE(dpr_date) BETWEEN '".$_GET['fd']."' AND '".$_GET['td']."' GROUP BY dpr_date,created_by ");
    }
    elseif ($_GET['empid']!=='' && $_GET['prjid']!=='' && $_GET['fd']!=='' && $_GET['td']!=='') 
    {
        $result = mysqli_query($con, "SELECT * FROM `prj_dpr`  WHERE created_by='".$_GET['empid']."' AND projectID='".$_GET['prjid']."' AND DATE(dpr_date) BETWEEN '".$_GET['fd']."' AND '".$_GET['td']."' GROUP BY dpr_date,created_by ");
    }
    elseif ($_GET['empid']=='' && $_GET['prjid']=='' &&$_GET['fd']!=='' && $_GET['td']!=='') 
    {
        $result = mysqli_query($con, "SELECT * 
FROM prj_dpr
WHERE id IN (
    SELECT MAX(id) 
    FROM prj_dpr
    WHERE DATE(dpr_date) BETWEEN '".$_GET['fd']."' AND '".$_GET['td']."'
    GROUP BY dpr_date, created_by
)
ORDER BY dpr_date DESC");
    }
    else
    {
     // $result = mysqli_query($con, "SELECT * FROM prj_dpr WHERE id IN ( SELECT MAX(id) FROM prj_dpr GROUP BY dpr_date, created_by )ORDER BY dpr_date DESC limit $start,$limit");

 $result = mysqli_query($con,"SELECT *
FROM prj_dpr
WHERE id IN (
    SELECT MAX(id)
    FROM prj_dpr
    GROUP BY dpr_date, created_by
)
AND dpr_date BETWEEN DATE_SUB(CURDATE(), INTERVAL 6 MONTH) AND CURDATE()
ORDER BY dpr_date DESC"); 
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
                    <td>WORK TYPE</td>
                    <td>WORK DETAILS</td>
                    <th>User IP</th>
                    <th>Approver IP</th>
                    <td>STATUS</td>
                     <td>STATUS WITH</td>
                    <td>DPR SUBMITTED ON</td>
                </tr>
            </thead>';
        while ( $resco_dpr_list = $result->fetch_object() ) 
        {
            $i++;

            $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$resco_dpr_list->created_by."' ");
            $fetch_dpr_by=mysqli_fetch_object($dpr_by);

            $project = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE `id`= '$resco_dpr_list->projectID'");
            $fetch_prj = mysqli_fetch_object($project);

            $sub_project = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE `id`= '$resco_dpr_list->subprojectID'");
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
              
        // Fetch the fullname for the 1st stage approval
        $dpr_1stby = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='".$resco_dpr_list->by_Approve_ID_1ststg."'");
        $fetch_1stdpr_by = mysqli_fetch_object($dpr_1stby);
        // Fetch the fullname for the 2nd stage approval
        $dpr_2ndby = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id='".$resco_dpr_list->by_Approve_ID."'");
        $fetch_2nddpr_by = mysqli_fetch_object($dpr_2ndby);
        
        // Fetch project manager and fullname
        $get_pm_id = mysqli_query($con, " SELECT p.project_manager, d.fullname 
                                            FROM mstr_emp d
                                            JOIN prj_manpower p ON p.project_manager = d.id
                                            JOIN prj_order q ON p.prj_id = q.id
                                            JOIN prj_order_details s ON s.unique_id = q.unique_id
                                            JOIN prj_project a ON q.project_name = a.id
                                            JOIN prj_subproject c ON c.id = s.sp_name
                                            JOIN prj_dpr r ON a.id = r.projectID
                                            WHERE a.id = '$resco_dpr_list->projectID'
                                            AND c.id = '$resco_dpr_list->subprojectID'
                                            AND r.status = '0'
                                            GROUP BY r.created_by, r.dpr_date, p.project_manager, d.fullname
                                            ORDER BY r.id DESC
                                            LIMIT 1");
        $fetch_get_pm_id = mysqli_fetch_object($get_pm_id);

        // Display the status
        $status = '';
        if ($resco_dpr_list->status == 0) {
             $status = "<h5 class='m-0'><span class='badgepending' style='--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;'>Pending</span></h5>";
        } elseif ($resco_dpr_list->status == 1) {
             $status = "<h5 class='m-0'><span class='badgeapproved' style='--bg-clr: #4ee1043d;--font-clr-white-rglr:#419f0f;'>Approved</span></h5>";
        } elseif ($resco_dpr_list->status == 2) {
             $status = "<h5 class='m-0'><span class='badgereview' style='--bg-clr: #e7e7ff;--font-clr-white-rglr:#696cff;'>Review</span></h5>";
        } elseif ($resco_dpr_list->status == 3) {
             $status = "<h5 class='m-0'><span class='badgecancelled' style='--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;'>Rejected</span></h5>";
        } elseif ($resco_dpr_list->status == 4) {
             $status = "<h5 class='m-0'><span class='badgeapproved' style='--bg-clr: #b2715dad;--font-clr-white-rglr:#945436;'>1st Stage Approved</span></h5>";
        } elseif ($resco_dpr_list->status == 5) {
             $status = "<h5 class='m-0'><span class='badgecancelled' style='--bg-clr: #c71f5d3d;--font-clr-white-rglr:#992c62d1;'>Rejected</span></h5>";
        }
        
        $status1 = '';
        if ($resco_dpr_list->status == 0) {
             $status1 = "<p class='m-0'><span style='color:#cf8e09;'><b>Pending At " . $fetch_get_pm_id->fullname . "</b></span></p>";
        } elseif ($resco_dpr_list->status == 1) {
             $status1 = "<p class='m-0'><span style='color:#419f0f;'><b>Final Approved By " . $fetch_2nddpr_by->fullname . "</b></span></p>";
        } elseif ($resco_dpr_list->status == 2) {
             $status1 = "<p class='m-0'><span style='color:#696cff;'><b>Review</b></span></p>";
        } elseif ($resco_dpr_list->status == 3) {
             $status1 = "<p class='m-0'><span style='color:#ed063ed6;'><b>Rejected By " . $fetch_2nddpr_by->fullname . "</b></span></p>";
        } elseif ($resco_dpr_list->status == 4) {
             $status1 = "<p class='m-0'><span style='color:#945436;'><b>Pending At Project Team</b></span></p>";
        } elseif ($resco_dpr_list->status == 5) {
             $status1 = "<p class='m-0'><span style='color:#992c62d1;'><b>1st Stage Rejected By " . $fetch_1stdpr_by->fullname . "</b></span></p>";
        }
  
    
             if($resco_dpr_list->ip_address_2ndstg != '') {
                   $ip=$resco_dpr_list->ip_address_2ndstg;
                 } elseif($resco_dpr_list->ip_address_1ststg!='') {
                                        $ip= $resco_dpr_list->ip_address_1ststg;
                                } elseif($resco_dpr_list->status!=1 && $fetch->status!=4 ) {
                                   $ip='<span style="color: red;">Not Approved Yet</span>';
                                } 
           $dpr_yesno=mysqli_query($con,"SELECT y.having_wu FROM prj_dpr_work AS y JOIN prj_dpr AS a ON a.id = y.last_dpr_id WHERE a.id = '$resco_dpr_list->id'");
           $dpr_yesno_dtls=mysqli_fetch_object($dpr_yesno);
                                           $data= $resco_dpr_list->dpr_value;
                                        if ($resco_dpr_list->dpr_value == 'YES' && $dpr_yesno_dtls->having_wu == 'Yes') {
                                            $data= "YES(With Workupdate)";
                                        } elseif ($resco_dpr_list->dpr_value == 'YES' && $dpr_yesno_dtls->having_wu == 'No') {
                                            $data="YES(Without Workupdate)";
                                        }
            $output.=
            '<tr>
                <td>'.$i.'</td>
                <td>'.date('d/m/y',strtotime($resco_dpr_list->dpr_date)).'</td>
                <td>'.$fetch_dpr_by->fullname.'</td>
                <td>'.$fetch_prj->pname.'</td>
                <td>'.$fetch_subprj->spname.'</td>
                <td>'.$fetch_dpr_state->sname.'</td>             
                <td>'.$fetch_dpr_dist->distname.'</td>             
                <td>'.$fetch_dpr_block->blockname.'</td>             
                <td>'.$fetch_dpr_gp->gpname.'</td>             
                <td>'.$fetch_dpr_v->villagename.'</td>            
                <td>'.$data.'</td>  
                <td>'.$resco_dpr_list->workdtls.'</td> 
                <td>'.$resco_dpr_list->ip_address.'</td>
                 <td>'.$ip.'</td>
                 <td>'.$status.'</td>
                 <td>'.$status1.'</td>
                <td>'.date('d/m/y',strtotime($resco_dpr_list->created_on)).'</td>
            </tr>';
        // }
    }
        $output.='</table>';
    }

    header("Content-type: application/octet-stream");
    header("Content-Disposition: attachment; filename=project dpr list.xls");
    header("Pragma: no-cache");
    header("Expires: 0"); 
    echo $header."\n".$output;
}
?>