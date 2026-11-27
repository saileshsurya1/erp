<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/vendor/autoload.php");
include_once('../../approvalmatrixfunction.php');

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
                <h2 colspan="16" align="center" style="font-size: 14px;">Additional BMS Details</h2>
            </div>');
$mpdf->setFooter('{PAGENO}');
$id = $_GET['add_bms'];

$query = mysqli_query($con, "SELECT x.* FROM prj_manpower_tow_rate x  WHERE x.id = '$id'");

$fetch = mysqli_fetch_object($query);
$main_id = $fetch->id;
$uniq_id = $fetch->unique_id;
$created_by = $fetch->created_by;
$created_bynm = getAllemployeedetails($con, $created_by);
$created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));

?>

<table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;" width="100%">
    <tr>
        <td colspan="4"><span style=" font-weight: 600;">Unique Id</span>: <?php echo $uniq_id; ?></td>
        <td colspan="4"><span style=" font-weight: 600;">Created By </span>: <?php echo $created_bynm; ?></td>
        <td colspan="4"><span style=" font-weight: 600;">Created On</span>: <?php echo $created_on; ?></td>

    </tr>
</table>
<div class="row">
    <table class="table table-bordered custom-table w-100" style="border-collapse: collapse;" width="100%">
        <thead class="bg-secondary">
             <tr>
                <th colspan="12" style="text-align: center;">Supply</th>
            </tr>
            <tr>
                <th>Sl. No</th>
                <th>Billing Milestone</th>
                <th>Description</th>
                <th>Alias</th>
                <th>HSN Code</th>
                <th>UOM</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $sql = mysqli_query($con,"SELECT y.* FROM prj_manpower_tow_rate x LEFT JOIN prj_bms_supply_mstr_rate y ON y.unique_id = x.unique_id WHERE x.id = '$id'");

                $i = 1;
                while($row = mysqli_fetch_object($sql)){
                    ?>
                        <tr>
                            <td><?php echo $i++;?></td>
                            <td><?php echo $row->bms_supply; ?></td>
                            <td><?php echo $row->bms_supply_desc;?></td>
                            <td><?php echo $row->bms_supply_alias;?></td>
                            <td><?php echo $row->bms_supply_ssc;?></td>
                            <td><?php echo $row->bms_supply_uom;?></td>
                            <td class="status-rejected">
                                <?php 
                                    if( $row->sec_stage_approve == '1')
                                    {
                                        echo "<b style='color:green;'>Approved</b>";
                                    }
                                    if($row->sec_stage_approve == '3'){
                                        echo "<b style='color:orange;'>Recheck</b>";
                                    }
                                    if($row->sec_stage_approve == '0'){
                                        echo "<b style='color:orange;'>Pending</b>";
                                    }
                                    if( $row->sec_stage_approve == '2'){
                                        echo "<b style='color:orange;'>Pending</b>";
                                    }
                                    if($row->sec_stage_approve == '6'){
                                        echo "<b style='color:red;'>Rejected </b>";
                                    }
                                    if($row->sec_stage_approve == '4'){
                                        echo "<b style='color:blue;'>Hold </b>";
                                    }
                                ?>
                            </td>
                        </tr>
                    <?php
                }
            ?>  
        </tbody>
    </table>
</div>
<div class="row">
    <table class="table table-bordered custom-table w-100" style="border-collapse: collapse;" width="100%">
        <thead class="bg-secondary">
               <tr>
                <th colspan="12" style="text-align: center;">Work</th>
            </tr>
            <tr>
                <th>Sl. No</th>
                <th>Billing Milestone</th>
                <th>Description</th>
                <th>Alias</th>
                <th>HSN Code</th>
                <th>UOM</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $sql = mysqli_query($con,"SELECT w.* FROM prj_manpower_tow_rate x LEFT JOIN prj_bms_work_mstr_rate w ON w.unique_id = x.unique_id WHERE x.id = '$id'");

                $i = 1;
                while($row = mysqli_fetch_object($sql)){
                    ?>
                        <tr>
                            <td><?php echo $i++;?></td>
                            <td><?php echo $row->bms_work; ?></td>
                            <td><?php echo $row->bms_work_desc;?></td>
                            <td><?php echo $row->bms_work_alias;?></td>
                            <td><?php echo $row->bms_work_ssc;?></td>
                            <td><?php echo $row->bms_work_uom;?></td>
                            <td class="status-rejected">
                                <?php 
                                    if( $row->sec_stage_approve == '1')
                                    {
                                        echo "<b style='color:green;'>Approved</b>";
                                    }
                                    if($row->sec_stage_approve == '3'){
                                        echo "<b style='color:orange;'>Recheck</b>";
                                    }
                                    if($row->sec_stage_approve == '0'){
                                        echo "<b style='color:orange;'>Pending</b>";
                                    }
                                    if( $row->sec_stage_approve == '2'){
                                        echo "<b style='color:orange;'>Pending</b>";
                                    }
                                    if($row->sec_stage_approve == '6'){
                                        echo "<b style='color:red;'>Rejected </b>";
                                    }
                                    if($row->sec_stage_approve == '4'){
                                        echo "<b style='color:blue;'>Hold </b>";
                                    }
                                ?>
                            </td>
                        </tr>
                    <?php
                }
            ?>  
        </tbody>
    </table>
</div>

<?php
$resultapp = mysqli_query($con, "SELECT * FROM `prj_bms_aprrove_rate` WHERE prjm_id = '$id' ORDER BY id DESC ");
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

    $mpdf->Output('View additional bms details.pdf', 'D');
?>