<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename="View_reject_Cheque_Details".time().".xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');

    $sessionid    = $_SESSION['ERP_SESS_ID'];

    $id           = $_GET['id'];

    $query = mysqli_query($con, "SELECT x.*,a.`bankname`,m.`fullname` AS createdbyNm, o.`organisation` AS orgName, b.accnum, cbk.`chkbk_no`,cbkN.no_ofchq AS cheque_Number FROM `chq_rejectdtls` x
        LEFT JOIN `fin_bankname` a ON x.`bankname`=a.`id`
        LEFT JOIN `mstr_emp` m ON x.`createdby`=m.`id`
        LEFT JOIN `prj_organisation` o ON x.`orgnm`=o.`id`
        LEFT JOIN `chq_bkentry` cbk ON x.`chqbk_no`=cbk.`id`
        LEFT JOIN `chq_bkno_list` cbkN ON x.`chq_no`=cbkN.`id`
        LEFT JOIN `fin_bank` b ON x.`bank_acno`=b.`id` WHERE x.`status`='1' AND x.id= '$id'" );

    $fetch = mysqli_fetch_object($query);
    $main_id       = $fetch->id;
    $orgId         = $fetch->orgnm;
    $orgName       = $fetch->orgName;
    $bankname      = $fetch->bankname;
    $accNum        = $fetch->accnum;
    $chqbk_no      = $fetch->chkbk_no;
    $cheque_Number = $fetch->cheque_Number;
    $totl_chqNo    = $fetch->leaf_no;
    $chqkno_1st    = $fetch->chqkno_1st;
    $lstchqno      = $fetch->lstchqno;
    $issudate      = ($fetch->issudate !='') ? date('d-m-Y',strtotime($fetch->issudate)) :'';
    
    $create_on     = ($fetch->create_on != '') ? date('d-m-Y H:i:s', strtotime($fetch->create_on)) : '';
    $createdbyNm1  = $fetch->createdbyNm;
    $createdby     = $fetch->createdby;
    $apvlstatus    = $fetch->apvlstatus;
    $stage_no      = $fetch->stage_no;
    $atach_img     = $fetch->atach_img;
    
    $prj_id        = '';
    $subprj_id     = '';
    $reqamount     = '';
    $deptid        = getdeptid($con, $createdby); //- department id 
    
    $createdbyNm   = getAllemployeedetails($con, $createdby); 
    //- status with
    $main_id_name      = "id";
    $histrytable       = "chq_rejectdtls_history"; //- history table 
    $history_fornid    = "chq_reject_id";
    $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
    $histry_act_status = 'approval_status'; //= history table where aproval_status status store
    $histry_remrk      = "remarks"; //history table 
    $stagenocol        = "history_stage_no"; //- history table stage no
    
?>
    <h2><b><center>View Reject Cheque Details</center></b></h2></td>
    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Organization </span>: <?php echo $orgName; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Bank Name</span>: <?php echo $bankname; ?></td>
            <td colspan="4" class="bordn"><span style=" font-weight: 600;">Bank A/C Number : </span><?php echo $accNum; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Cheque Book Number</span> : <?php echo $chqbk_no; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Cheque Number</span> : <?php echo $cheque_Number; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Date Of Issue </span>: <?php echo $issudate; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Number Of Leafs</span>: <?php echo $totl_chqNo; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">1st Cheque Number</span> : <?php echo $chqkno_1st; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Last Cheque Number</span>: <?php echo $lstchqno; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Raise By</span>: <?php echo $createdbyNm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Raise Date</span>: <?php echo $create_on; ?></td>
            <td colspan="4"></td>
        </tr>
        <tr>
            <td colspan="4"><span style="font-weight: 600;">Attachment</span>:</td>
            <td colspan="4">
                <?php if (!empty($atach_img)): ?>
                    <a href="<?php echo htmlspecialchars(SITE_URL . '/basic/finance/cheque_Processing/mng_rejectCheque/cheq_reject_attachmt/' . $atach_img); ?>" 
                    target="_blank">
                        <?php echo htmlspecialchars(basename($atach_img)); ?>
                    </a>
                <?php else: ?>
                    <span style="color: red;">No attachment available</span>
                <?php endif; ?>
            </td>
            <td colspan="4"></td>
        </tr>
        <tr>
            <td colspan="12">
                <?php
                $resultapp = mysqli_query($con,"SELECT x.*,y.`fullname` FROM chq_rejectdtls_history x LEFT JOIN mstr_emp y ON y.`id`= x.`aprvr_id` WHERE x.`chq_reject_id`='$id' ORDER BY x.id DESC");
                if($resultapp->num_rows == 0){
                    
                    ?>
                    <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr><th colspan="12">Approved Trail</th></tr>
                            <tr class="bg-dark">
                                <th class="text-center">Sl.NO</th>
                                <th class="text-center" colspan="2">Status</th>
                                <th class="text-center" colspan="2">Action By</th>
                                <th class="text-center" colspan="2">Created Date</th>
                                <th class="text-center" colspan="4">Message</th>
                                <th class="text-center" colspan="2">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if($fetch->aprovl_by!=''){
                                /* $result = mysqli_query($con,"SELECT `fullname` FROM  mstr_emp WHERE `id`='$fetch->aprovalby");
                                $ftch_d = mysqli_fetch_object($result);
                                $action_by = $ftch_d->fullname; */
                                $action_by = getAllemployeedetails($con, $fetch->aprovalby);
                            
                                if ($apvlstatus == '1') {
                                    $status     = "Approved";
                                    $color      = "green";
                                    $messageall = $fetch->reason_for;
                                }elseif ($apvlstatus == '6') { 
                                    $status     = "Reject";
                                    $color      = "red";
                                    $messageall = $fetch->reason_for;
                                } else {
                                    $status     = "";
                                    $color      = "black";
                                    $messageall = '';
                                }
                                $updated_on = ($fetch->apvl_date !='0000-00-00') ? date('d-m-Y',strtotime($fetch->apvl_date)) :'';
                                ?>
                                <tr> 
                                    <td><?php echo '1'; ?></td>
                                    <td style="color:<?= $color ?>" colspan="2"><b><i><?php echo $status; ?></i></b></td>
                                    <td colspan="2"><?php echo $action_by;?></td>
                                    <td colspan="2"><?php echo $updated_on; ?></td>
                                    <td colspan="4"><?php echo $messageall; ?></td>
                                    <td colspan="2"><?php echo 'Not Available'; ?></td>
                                </tr>
                                <?php
                            }else{
                                echo '<tr><td colspan="12" style="color:red;"><center>Record Not Found</center></td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                    <?php
                }else {
                    ?>
                    <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr><th colspan="12">Approved Trail</th></tr>
                            <tr class="bg-dark">
                                <th class="text-center">Sl.NO</th>
                                <th class="text-center" colspan="2">Status</th>
                                <th class="text-center" colspan="2">Action By</th>
                                <th class="text-center" colspan="2">Created Date</th>
                                <th class="text-center" colspan="4">Message</th>
                                <th class="text-center" colspan="2">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 1; 
                            while ($row = mysqli_fetch_object($resultapp)) {
                                $stats        = $row->approval_status;
                                $remarks      = $row->remarks;
                                $message_all  = $row->msg;
                                $updated_on   = ($row->updated_on != '') ? date('d-m-Y H:i:s', strtotime($row->updated_on)) : '';
                                $remark_stat  = $remarks;
                                $action_by    = getAllemployeedetails($con, $row->aprvr_id);
                                ?>
                                <tr>
                                    <td><?php echo "$i"; ?></td>
                                    <td colspan="2"><?php echo $remark_stat;?></td>
                                    <td colspan="2"><?php echo $action_by;?></td>
                                    <td colspan="2"><?php echo $updated_on; ?></td>
                                    <td colspan="4"><?php echo $message_all; ?></td>
                                    <td colspan="2"><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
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



             