<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename="View Group Details".time().".xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php');

    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $id = $_GET['grp'];  

    $query = mysqli_query($con,"SELECT x.*,s.name AS scname FROM prj_group x LEFT JOIN prj_subcategory s ON s.id = x.subcategory_id WHERE x.id = '$id'");

    $fetch = mysqli_fetch_object($query);
    $main_id = $fetch->id;
    $gp_nm = $fetch->name;
    $sct_nm = $fetch->scname;
    $code = $fetch->code;
    $created_by = $fetch->created_by;
    $created_bynm = getAllemployeedetails($con, $created_by);
    $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
    
?>
<h2><b><center>Group Details</center></b></h2></td>

    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
        <tr>
            <td colspan="2"><span style=" font-weight: 600;">Group Name   </span>: <?php echo $gp_nm; ?></td>
            <td colspan="2"><span style=" font-weight: 600;">Under SubCategory</span>: <?php echo $sct_nm; ?></td>
            <td colspan="2"><span style=" font-weight: 600;">Code</span>: <?php echo $code; ?></td>
            <td colspan="2"><span style=" font-weight: 600;">Created By</span>: <?php echo $created_bynm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Created On</span>: <?php echo $created_on; ?></td>
        </tr> 
        <tr>
            <td colspan="12">
                <?php
                $resultapp = mysqli_query($con,"SELECT * FROM `prj_group_message_history`  WHERE parent_id = '$id' ORDER BY id DESC");
                if($resultapp->num_rows > 0){
                    ?>
                    <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr><th colspan="13" >Approved Trail</th></tr>
                            <tr class="bg-dark">
                                <th class="text-center">Sl.NO</th>
                                <th class="text-center" colspan="2">Status</th>
                                <th class="text-center" colspan="4">Approved By</th>
                                <th class="text-center" colspan="2">IP Address</th>
                                <th class="text-center" colspan="2">Action Date & Time</th>
                                <th class="text-center" colspan="2">Message</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 1; 
                            while ($row = mysqli_fetch_object($resultapp)) {
                                $approve_date = date('d-m-Y H:i:s', strtotime($row->created_on));
                                $emp_name =  getAllemployeedetails($con, $row->message_by);
                                $remarks      = $row->remark;
                                $message_all  = $row->message;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td colspan="2"><?php echo $remarks;?></td>
                                    <td colspan="4"><?php echo $emp_name;?></td>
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




             