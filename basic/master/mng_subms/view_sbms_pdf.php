<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/vendor/autoload.php");
include_once('../../approvalmatrixfunction.php');

// $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'c', 
    'format' => 'A4', // Note: Make sure your layout targeting '7' uses a valid string format like 'A4'
    'default_font_size' => 15, 
    'default_font' => 'Arial',
    'margin_left' => 15, 
    'margin_right' => 15, 
    'margin_top' => 16, 
    'margin_bottom' => 16, 
    'margin_header' => 9, 
    'margin_footer' => 9, 
    'orientation' => 'P'
]);
$mpdf->SetHTMLHeader('
            <div style="text-align: center; ">
                <h2 colspan="16" align="center" style="font-size: 14px;">Sub Billing Milestone Details</h2>
            </div>');
$mpdf->setFooter('{PAGENO}');
$id = $_GET['sbms'];

$query = mysqli_query($con, "SELECT x.*,p.pname,p.id as pride,o.organisation,sp.spname FROM prj_manpower_tow x LEFT JOIN prj_project p ON p.id = x. project_id LEFT JOIN prj_organisation o ON o.id = x.org_id LEFT JOIN prj_subproject sp ON sp.id = x.sproject_id  WHERE x.id = '$id'");

$fetch = mysqli_fetch_object($query);
$main_id = $fetch->id;
$req_no = $fetch->req_no;
$org_nm = $fetch->organisation;
$prj_nm = $fetch->pname;
$sprj_nm = $fetch->spname;
$pride = $fetch->pride;
$prj_id = $fetch ->project_id;
$sprj_id = $fetch ->sproject_id;
$created_by = $fetch->created_by;
$created_bynm = getAllemployeedetails($con, $created_by);
$created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));

?>


<div class="row">
    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;" width="100%">
    <tr>
        <td colspan="3"><span style=" font-weight: 600;">Organisation Name </span>: <?php echo $org_nm; ?></td>
        <td colspan="3"><span style=" font-weight: 600;">Project Name </span>: <?php echo $prj_nm; ?></td>
        <td colspan="3"><span style=" font-weight: 600;">Subproject Name</span>: <?php echo $sprj_nm; ?></td>
        <td colspan="3"><span style=" font-weight: 600;">Request No</span>: <?php echo $req_no; ?></td>

    </tr>
</table>
    <table class="table table-bordered custom-table" width="100%">
        <thead class="bg-secondary">
            <tr>
                <th colspan="12" style="text-align: center;">Supply</th>
            </tr>
            <tr>
                <th colspan="1">Sl. No</th>
                <th colspan="1">Billing Milestone</th>
                <th colspan="2">Description</th>
                <th colspan="2">Alias</th>
                <th colspan="2">HSN Code</th>
                <th colspan="2">UOM</th>
                <th colspan="2">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
                
                $sql = mysqli_query($con,"SELECT y.* FROM prj_manpower_tow x LEFT JOIN prj_bms_supply_mstr y ON y.unique_id = x.unique_id WHERE  x.`status`='1' AND x.`id` = $id");

                $i = 1;
                while($row = mysqli_fetch_object($sql)){
                    ?>
                        <tr>
                            <td colspan="1"><?php echo $i++;?></td>
                            <td colspan="1"><?php echo $row->bms_supply;?></td>
                            <td colspan="2"><?php echo $row->bms_supply_desc;?></td>
                            <td colspan="2"><?php echo $row->bms_supply_alias;?></td>
                            <td colspan="2"><?php echo $row->bms_supply_ssc;?></td>
                            <td colspan="2"><?php echo $row->bms_supply_uom;?></td>
                            <td colspan="2">
                                <?php 
                                    $sub_bms = mysqli_query($con,"SELECT * FROM `prj_sub_bms` WHERE main_bms_id = $row->id AND bms_type = 'Supply' ORDER BY id DESC limit 1");
                                    $qys = mysqli_fetch_object($sub_bms);
                                    $count = mysqli_num_rows($sub_bms);
                                    
                                    if($count>0){
                                        

                                        if( $qys->sec_stage_approve == '1')
                                        {
                                        echo "<b style='color:green;'>Approved</b>";
                                        }
                                        if($qys->sec_stage_approve == '3'){
                                        echo "<b style='color:orange;'>Recheck</b>";
                                        }
                                        if($qys->sec_stage_approve == '0'){
                                        echo "<b style='color:orange;'>Pending</b>";
                                        }
                                        if( $qys->sec_stage_approve == '2'){
                                        echo "<b style='color:orange;'>Pending</b>";
                                        }
                                        if($qys->sec_stage_approve == '6'){
                                        echo "<b style='color:red;'>Rejected </b>";
                                        }
                                        if($qys->sec_stage_approve == '4'){
                                        echo "<b style='color:blue;'>Hold </b>";
                                        }
                                    }else{
                                        if(isset($_GET['page'])){
                                        //     echo "<b style='color:orange;'>Pending</b>";
                                        // }else{
                                            echo "<b style='color:blue;'>Not Initiated</b>"; 
                                        } 
                                    }
                                ?>
                            </td>
                        
                        </tr>
                        <tr class="sub-row">
                            <td colspan="2" class="sub-label">
                                Sub BMS:
                            </td>

                            <td colspan="2" class="sub-label">
                                Alias:
                            </td>

                            <td colspan="2" class="sub-label">
                                Material:
                            </td>

                            <td colspan="2" class="sub-label">
                                HSN Code:
                            </td>

                            <td colspan="2" class="sub-label">
                                UOM:
                            </td>

                            <td colspan="4" class="sub-label">
                                Status:
                            </td>
                        </tr>
                        <?php
                            $sub_bms = mysqli_query($con,"SELECT sb.*, pm.material_name
                                FROM `prj_sub_bms` sb
                                LEFT JOIN `prj_material` pm ON pm.id = sb.material_id
                                WHERE sb.main_bms_id = $row->id AND sb.bms_type = 'Supply'");
                            while($ftch_bms = mysqli_fetch_object($sub_bms)){
                                $count = mysqli_num_rows($sub_bms);

                                if($count>0){
                                ?>
                                    <tr>
                                        <td  colspan="2"><?php echo $ftch_bms->sub_bms; ?></td>
                                        <td  colspan="2"><?php echo $ftch_bms->alias_name; ?></td>
                                        <td  colspan="2"><?php echo !empty($ftch_bms->material_name) ? htmlspecialchars($ftch_bms->material_name, ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                                        <td  colspan="2"><?php echo $ftch_bms->code; ?></td>
                                        <td  colspan="2"><?php echo $ftch_bms->uom; ?></td>
                                        <td  colspan="4"> 
                                            <?php 
                                                if($ftch_bms->sec_stage_approve == '1'){
                                                    echo "<b style='color:green;'>Approved</b>";
                                                }
                                                if($ftch_bms->sec_stage_approve == '3'){
                                                    echo "<b style='color:orange;'>Recheck</b>";
                                                }
                                                if($ftch_bms->sec_stage_approve == '0'){
                                                    echo "<b style='color:orange;'>Pending</b>";
                                                }
                                                if( $ftch_bms->sec_stage_approve == '2'){
                                                    echo "<b style='color:orange;'>Pending</b>";
                                                }
                                                if($ftch_bms->sec_stage_approve == '4'){
                                                    echo "<b style='color:blue;'>Hold </b>";
                                                }
                                                if( $ftch_bms->sec_stage_approve == '6'){
                                                    echo "<b style='color:red;'>Rejected </b>";
                                                }
                                                }else{
                                                    if(isset($_GET['page'])){
                                                        echo "<b style='color:orange;'>Pending</b>";
                                                    }else{
                                                        echo "<b style='color:blue;'>Not Initiated</b>"; 
                                                    }   
                                                } 
                                            ?>
                                        </td>
                                    </tr>
                                <?php 
                            }
                        ?>
                        
                    <?php
                }
            ?>  
        </tbody>
    </table>

    <table class="table table-bordered custom-table" width="100%">
        <thead class="bg-secondary">
               <tr>
                <th colspan="12" style="text-align: center;">Work</th>
            </tr>
            <tr>
                <th colspan="1">Sl. No</th>
                <th colspan="1">Billing Milestone</th>
                <th colspan="2">Description</th>
                <th colspan="2">Alias</th>
                <th colspan="2">HSN Code</th>
                <th colspan="2">UOM</th>
                <th colspan="2">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $sql = mysqli_query($con,"SELECT y.* FROM prj_manpower_tow x LEFT JOIN prj_bms_work_mstr y ON y.unique_id = x.unique_id WHERE x.`status`='1' AND x.`id` = $id");
                $sqlsuppl = mysqli_query($con,"SELECT y.* FROM prj_manpower_tow x LEFT JOIN prj_bms_supply_mstr y ON y.unique_id = x.unique_id WHERE x.`status`='1' AND x.`id` = $id");

                $i = 1;
                while($row = mysqli_fetch_object($sql)){
                    $get_datasupply = mysqli_fetch_object($sqlsuppl);
                    ?>
                        <tr>
                            <td colspan="1"><?php echo $i++;?></td>
                            <td colspan="1"><?php echo $row->bms_work; ?></td>
                            <td colspan="2"><?php echo $row->bms_work_desc;?></td>
                            <td colspan="2"><?php echo $row->bms_work_alias;?></td>
                            <td colspan="2"><?php echo $row->bms_work_ssc;?></td>
                            <td colspan="2"><?php echo $row->bms_work_uom;?></td>
                            <td colspan="2">
                                <?php 
                                    $sub_bms = mysqli_query($con, "SELECT * FROM `prj_sub_bms` WHERE main_bms_id = $row->id AND bms_type = 'Work' ORDER BY id DESC limit 1");
                                    $qys = mysqli_fetch_object($sub_bms);
                                    $count = mysqli_num_rows($sub_bms);

                                    if ($count > 0) {
                                        if( $qys->sec_stage_approve == '1')
                                        {
                                        echo "<b style='color:green;'>Approved</b>";
                                        }
                                        if($qys->sec_stage_approve == '3'){
                                        echo "<b style='color:orange;'>Recheck</b>";
                                        }
                                        if($qys->sec_stage_approve == '0'){
                                        echo "<b style='color:orange;'>Pending</b>";
                                        }
                                        if( $qys->sec_stage_approve == '2'){
                                        echo "<b style='color:orange;'>Pending</b>";
                                        }
                                        if($qys->sec_stage_approve == '6'){
                                        echo "<b style='color:red;'>Rejected </b>";
                                        }
                                        if($qys->sec_stage_approve == '4'){
                                        echo "<b style='color:blue;'>Hold </b>";
                                        }
                                    } else {
                                        if(isset($_GET['page'])){
                                        //     echo "<b style='color:orange;'>Pending</b>";
                                        // }else{
                                            echo "<b style='color:blue;'>Not Initiated</b>"; 
                                        } 
                                    }
                                ?>
                            </td>
                           
                        </tr>
                        <tr class="sub-row">
                            <td colspan="2" class="sub-label">
                                Sub BMS:
                            </td>

                            <td colspan="2" class="sub-label">
                                Alias:
                            </td>

                            <td colspan="2" class="sub-label">
                                Material:
                            </td>

                            <td colspan="2" class="sub-label">
                                HSN Code:
                            </td>

                            <td colspan="2" class="sub-label">
                                UOM:
                            </td>

                            <td colspan="4" class="sub-label">
                                Status:
                            </td>
                        </tr>
                        <?php
                            $sub_bms = mysqli_query($con, "SELECT sb.*, pm.material_name
                                FROM `prj_sub_bms` sb
                                LEFT JOIN `prj_material` pm ON pm.id = sb.material_id
                                WHERE sb.main_bms_id = $row->id AND sb.bms_type = 'Work' AND sb.project_id='$pride'");
                                                            
                            while ($ftch_bms = mysqli_fetch_object($sub_bms)) {
                                $count = mysqli_num_rows($sub_bms);
                                if ($count > 0) {
                                    ?>
                                        <tr>
                                            <td colspan="2"><?php echo $ftch_bms->sub_bms; ?></td>
                                            <td colspan="2"><?php echo $ftch_bms->alias_name; ?></td>
                                            <td colspan="2"><?php echo !empty($ftch_bms->material_name) ? htmlspecialchars($ftch_bms->material_name, ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                                            <td colspan="2"><?php echo $ftch_bms->code; ?></td>
                                            <td colspan="2"><?php echo $ftch_bms->uom; ?></td>
                                            <td colspan="4">
                                                <?php
                                                    if($ftch_bms->sec_stage_approve == '1'){
                                                        echo "<b style='color:green;'>Approved</b>";
                                                    }
                                                    if($ftch_bms->sec_stage_approve == '3'){
                                                        echo "<b style='color:orange;'>Recheck</b>";
                                                    }
                                                    if($ftch_bms->sec_stage_approve == '0'){
                                                        echo "<b style='color:orange;'>Pending</b>";
                                                    }
                                                    if( $ftch_bms->sec_stage_approve == '2'){
                                                        echo "<b style='color:orange;'>Pending</b>";
                                                    }
                                                    if($ftch_bms->sec_stage_approve == '4'){
                                                        echo "<b style='color:blue;'>Hold </b>";
                                                    }
                                                    if( $ftch_bms->sec_stage_approve == '6'){
                                                        echo "<b style='color:red;'>Rejected </b>";
                                                    }
                                                ?>
                                            </td>
                                        </tr>
                                    <?php
                                } else {
                                    if(isset($_GET['page'])){
                                        echo "<b style='color:orange;'>Pending</b>";
                                    }else{
                                        echo "<b style='color:blue;'>Not Initiated</b>"; 
                                    } 
                                }
                            }
                        ?>
                    <?php
                }
            ?>  
        </tbody>
    </table>
</div>

<?php

$resultapp = mysqli_query($con, "SELECT * FROM `prj_subbms_aprrove` WHERE prjmp_id = '$main_id' ORDER BY id DESC");
if ($resultapp->num_rows > 0) {
?>
    <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
                <th colspan="12" style="text-align: center;">Approved Trail</th>
            </tr>
            <tr class="bg-dark">
                <th colspan="2">Sl.NO</th>
                <th colspan="2">Status</th>
                <th colspan="2">Approved By</th>
                <th colspan="2">IP Address</th>
                <th colspan="2">Action Date & Time</th>
                <th colspan="2">Message</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            while ($row = mysqli_fetch_object($resultapp)) {
                $approve_date = date('d-m-Y H:i:s', strtotime($row->approve_date));
                $emp_name =  getAllemployeedetails($con, $row->approve_by);
                $remarks      = $row->remark;
                $message_all  = $row->dtlmsg;
            ?>
                <tr>
                    <td colspan="2"><?php echo $i; ?></td>
                    <td colspan="2"><?php echo $remarks; ?></td>
                    <td colspan="2"><?php echo $emp_name; ?></td>
                    <td colspan="2"><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                    <td colspan="2"><?php echo $approve_date ?></td>
                    <td colspan="2"><?php echo $message_all; ?></td>

                </tr>
            <?php
                $i++;
            }
            ?>
        </tbody>
    </table>
<?php
}
?>
</div>



<?php
    $content = ob_get_contents();
    ob_end_clean();
    $customCss = '
            table {
                border-collapse: collapse;
                font-family: Arial;
            }
            table, th, td {
                border: 1px solid black;
            }
            table td, table th {
                font-size: 11px;
                padding: 4px;
            }
        ';

    $mpdf->WriteHTML($customCss, 1);
    $mpdf->WriteHTML($content, 2);

    $mpdf->Output('View Sub bms details.pdf', 'D');
?>