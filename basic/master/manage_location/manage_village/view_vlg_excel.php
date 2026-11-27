<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename="View Village Details".time().".xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');

    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $id = $_GET['vlg'];  

    $query = mysqli_query($con,"SELECT x.*,y.sname,z.distname,b.blockname,g.gpname FROM prj_village x LEFT JOIN prj_gpanchayat g ON g.id = x.gid LEFT JOIN prj_block b ON b.id = x.bid LEFT JOIN prj_state y ON y.id = x.sid LEFT JOIN prj_district z ON z.id = x.did WHERE x.id = '$id'");

    $fetch = mysqli_fetch_object($query);
    $main_id = $fetch->id;
    $unq_id = $fetch->unique_id;
    $org_id = $fetch->org_id;
    $prj_id = $fetch->prj_id;
    $sprj_id = $fetch->sprj_id;
    $st_nm = $fetch->sname;
    $dist_nm = $fetch->distname;
    $blk_nm = $fetch->blockname;
    $gp_nm = $fetch->gpname;
    $vlg_nm = $fetch->villagename;
    $created_by = $fetch->created_by;
    $created_bynm = getAllemployeedetails($con, $created_by);
    $created_on = date('d-m-Y H:i:s ', strtotime($fetch->created_on));
    
?>
<h2><b><center>View Village Details</center></b></h2></td>

    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">State Name  </span>: <?php echo $st_nm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">District Name</span>: <?php echo $dist_nm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Block Name</span>: <?php echo $blk_nm; ?></td>
        </tr> 
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Gramapanchayat Name</span>: <?php echo $gp_nm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Village Name</span>: <?php echo $vlg_nm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Unique Id</span>: <?php echo $unq_id; ?></td>
            
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Created By</span>: <?php echo $created_bynm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Created On</span>: <?php echo $created_on; ?></td>
            <td colspan="4"></td>
        </tr>
        <tr>
            <td colspan="12">
                <?php
                $resultapp = mysqli_query($con,"SELECT * FROM `prj_village_history_details`  WHERE parent_id = '$id' ORDER BY id DESC");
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
                                <th class="text-center" colspan="2">Action Date</th>
                                <th class="text-center" colspan="2">Message</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 1; 
                            while ($row = mysqli_fetch_object($resultapp)) {
                                $approve_date = date('d-m-Y H:i:s', strtotime($row->created_at));
                                $emp_name =  getAllemployeedetails($con, $row->created_by);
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




             