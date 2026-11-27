<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename="Additional BMS Details".time().".xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');

    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $id = $_GET['add_bms'];  

    $query = mysqli_query($con,"SELECT x.* FROM prj_manpower_tow_rate x WHERE x.id = '$id'");
    $fetch = mysqli_fetch_object($query);

    $main_id = $fetch->id;
    $uniq_id = $fetch->unique_id;
    $created_by = $fetch->created_by;
    $created_bynm = getAllemployeedetails($con, $created_by);
    $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
    
?>
<h2><b><center>Additional BMS Details</center></b></h2></td>

    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Unique Id</span>: <?php echo $uniq_id; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Created By</span>: <?php echo $created_bynm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Created On</span>: <?php echo $created_on; ?></td>
        </tr> 
        <tr>
            <td colspan="12"><b>Supply :</b></td>
        </tr>

        <tr>
            <th colspan="1">Sl</th>
            <th colspan="2">Billing Milestone</th>
            <th colspan="2">Description</th>
            <th colspan="2">Alias</th>
            <th colspan="2">HSN Code</th>
            <th colspan="1">UOM</th>
            <th colspan="2">Status</th>
        </tr>

        <?php
        $sql = mysqli_query($con,"SELECT y.* FROM prj_manpower_tow_rate x LEFT JOIN prj_bms_supply_mstr_rate y ON y.unique_id = x.unique_id WHERE x.id = '$id'");

        $i = 1;
        while($row = mysqli_fetch_object($sql)){
            ?>

            <tr>
                <td colspan="1" class="text-center"><?php echo $i++; ?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_supply; ?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_supply_desc;?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_supply_alias;?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_supply_ssc;?></td>
                <td colspan="1" class="text-center"><?php echo $row->bms_supply_uom;?></td>
                <td colspan="2" class="text-center">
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

        <?php } ?>
        <tr>
            <td colspan="12"><b>Work :</b></td>
        </tr>

        <tr>
            <th colspan="1">Sl</th>
            <th colspan="2">Billing Milestone</th>
            <th colspan="2">Description</th>
            <th colspan="2">Alias</th>
            <th colspan="2">SAC Code</th>
            <th colspan="1">UOM</th>
            <th colspan="2">Status</th>
        </tr>

        <?php
       
        $sql = mysqli_query($con,"SELECT w.* FROM prj_manpower_tow_rate x LEFT JOIN prj_bms_work_mstr_rate w ON w.unique_id = x.unique_id WHERE x.id = '$id'");

        $i = 1;
        while($row = mysqli_fetch_object($sql)){
            ?>

            <tr>
                <td colspan="1" class="text-center"><?php echo $i++; ?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_work;?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_work_desc;?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_work_alias;?></td>
                <td colspan="2" class="text-center"><?php echo $row->bms_work_ssc;?></td>
                <td colspan="1" class="text-center"><?php echo $row->bms_work_uom;?></td>
                <td colspan="2" class="text-center">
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

        <?php } ?>
        <tr>
            <td colspan="12">
                <?php
                $resultapp = mysqli_query($con,"SELECT * FROM `prj_bms_aprrove_rate`  WHERE prjm_id = '$id' ORDER BY id DESC");
                if($resultapp->num_rows > 0){
                    ?>
                    <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr><th colspan="12" >Approved Trail</th></tr>
                            <tr class="bg-dark">
                                <th class="text-center" colspan="1">Sl.NO</th>
                                <th class="text-center" colspan="2">Status</th>
                                <th class="text-center" colspan="3">Approved By</th>
                                <th class="text-center" colspan="2">IP Address</th>
                                <th class="text-center" colspan="2">Action Date & Time</th>
                                <th class="text-center" colspan="2">Message</th>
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
                                    <td colspan="1"><?php echo $i; ?></td>
                                    <td colspan="2"><?php echo $remarks;?></td>
                                    <td colspan="3"><?php echo $emp_name;?></td>
                                    <td colspan="2"><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                    <td colspan="2"><?php echo $approve_date?></td>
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
            </td>
        </tr>
    </table>




             