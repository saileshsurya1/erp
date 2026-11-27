<?php
require_once('../../auth.php');
require_once('../../config.php');

error_reporting(0);

$output = '';
$header = "" . "\t" . "" . "\t" . "" . "\t" . "<b>CMC Procurement Details</b>";
$i = 1;

$vwb = mysqli_query($con, "SELECT x.*,y.* FROM `main_pr_req` x,`main_pr_req_detail` y WHERE x.`status` = '1' AND x.unique_id=y.unique_id ORDER BY x.`present_date` DESC");

if ($vwb->num_rows > 0) {
    $output .=
        '<table border=1>
            <thead>
                <tr>
                    <th>SL NO</th>
                    <th>REQ DATE</th>
                    <th>CMC Procurement No</th>
                    <th>Organisation</th>
                    <th>PROJECT</th>
                    <th>SUBPROJECT</th>
                    <th>PLACED BY</th>
                    <th>Materials</th>
                    <th>UOM</th>
                    <th>Quantity</th>
                    <th>LPP Amount</th>
                    <th>Total Amount</th>
                </tr>
            </thead>';

    while ($ftvw = mysqli_fetch_object($vwb)) {
                    $i++;
                    $organisation = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `id`= '$ftvw->org'");
                          $fetch_organisation = mysqli_fetch_object($organisation);
                          $fetch_organisation->organisation;
                          $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`= '$ftvw->project_id'");
                          $fetch_prj = mysqli_fetch_object($project);
                          $fetch_prj->pname;
                          $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `id`= '$ftvw->subprj_id'");
                           $fetch_subprj = mysqli_fetch_object($sub_project);
                           $fetch_subprj->spname;
                           $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$ftvw->placed_by'");
                           $fetch_name = mysqli_fetch_object($name);
                          $fetch_name->fullname;
                          $material = mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id` = '$ftvw->material'AND status='1'");
                          $fetch_mat = mysqli_fetch_object($material);
                          $fetch_mat->material_name;
                          $mtrl_fetch = mysqli_query($con,"SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$ftvw->material' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$ftvw->material' ) as L  ORDER BY L.created_on DESC ");  
                        if($rw = mysqli_num_rows($mtrl_fetch) > 0){
                           $fetchp2=mysqli_fetch_object($mtrl_fetch);
                           $rate_ft = mysqli_query($con,"SELECT a.`rate` FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$ftvw->material' UNION SELECT t.`rate` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$ftvw->material'");
                        if($rww = mysqli_num_rows($rate_ft) > 0){
                           $rt=mysqli_fetch_object($rate_ft);
                            $rat=$rt->rate; 
                        }else{
                            $rat=0;
                        }
                        }
                        $qty=$ftvw->qty;
                        $amt=$qty*$rat;

        $output .=
            '<tr>
                <td>' . $i . '</td>
                <td>' . $ftvw->present_date . '</td>
                <td>' . $ftvw->cmcpr_no . '</td>
                <td>' . $fetch_organisation->organisation . '</td>
                <td>' . $fetch_prj->pname . '</td>
                <td>' . $fetch_subprj->spname . '</td>             
                <td>' . $fetch_name->fullname . '</td>
                <td>' . $fetch_mat->material_name . '</td>
                <td>' . $ftvw->uom . '</td>
                <td>' . $ftvw->qty . '</td>
                <td>' . $rat . '</td>
                <td>' . $amt . '</td>
            </tr>';

        
    }

    $output .= '</table>';
}

header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=CMC_ProcurementReq.xls");
header("Pragma: no-cache");
header("Expires: 0");
echo $header . "\n" . $output;
?>
