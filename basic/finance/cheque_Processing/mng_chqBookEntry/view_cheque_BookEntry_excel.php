<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename="View_ChequeEntry_Details".time().".xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');

    $sessionid    = $_SESSION['ERP_SESS_ID'];

    $id           = $_GET['id'];

    $query = mysqli_query($con, "SELECT x.*,a.`bankname`,m.`fullname` AS createdbyNm, o.`organisation` AS orgNm, b.accnum FROM `chq_bkentry` x
        LEFT JOIN `fin_bankname` a ON x.`banknm`=a.`id`
        LEFT JOIN `mstr_emp` m ON x.`createdby`=m.`id`
        LEFT JOIN prj_organisation o ON x.`orgs`=o.`id`
        LEFT JOIN `fin_bank` b ON x.`bankacno`=b.`id` WHERE x.`status`='1' AND x.id= '$id'" );

    $fetch = mysqli_fetch_object($query);
    $main_id       = $fetch->id;
    $orgId         = $fetch->orgId;
    $orgNm         = $fetch->orgNm;
    $bankname      = $fetch->bankname;
    $accNum        = $fetch->accnum;
    $chqbk_no      = $fetch->chkbk_no;
    $totl_chqNo    = $fetch->no_of_leaf;
    $fst_chqkno    = $fetch->fst_chqkno;
    $lst_chkbkno   = $fetch->lst_chkbkno;
    $issudt        = ($fetch->issudt !='') ? date('d-m-Y',strtotime($fetch->issudt)) :'';
    
    $created_on    = ($fetch->created_on != '') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '';
    $createdbyNm   = $fetch->createdbyNm;
    $createdby     = $fetch->createdby;
    $apvl_status   = $fetch->apvl_status;
    $stage_no      = $fetch->stage_no;
    
    $prj_id        = '';
    $subprj_id     = '';
    $reqamount     = '';
    $deptid        = getdeptid($con, $createdby); //- department id 

    //- status with
    $main_id_name      = "id";
    $histrytable       = "chq_bkentry_history"; //- history table 
    $history_fornid    = "chq_bkentry_id";
    $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
    $histry_act_status = 'approval_status'; //= history table where aproval_status status store
    $histry_remrk      = "remarks"; //history table 
    $stagenocol        = "history_stage_no"; //- history table stage no
    
?>
    <h2><b><center>View Cheque Book Entry Details</center></b></h2></td>
    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
        
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Organization </span>: <?php echo $orgNm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Bank Name</span>: <?php echo $bankname; ?></td>
            <td colspan="4" class="bordn"><span style=" font-weight: 600;">Bank A/C Number : </span><?php echo $accNum; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Cheque Book Number</span> : <?php echo $chqbk_no; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Date Of Issue </span>: <?php echo $issudt; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Number Of Leafs</span>: <?php echo $totl_chqNo; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">1st Cheque Number</span> : <?php echo $fst_chqkno; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Last Cheque Number</span>: <?php echo $lst_chkbkno; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Raise By</span>: <?php echo $createdbyNm; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Raise Date</span>: <?php echo $created_on; ?></td>
            <td colspan="4"></td>
            <td colspan="4"></td>
        </tr>
        <tr>
            <td colspan="12">
                <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr><th colspan="12">Cheque Book Number Details</th></tr>
                        <tr>
                            <th class="text-center" colspan="2">Sl.No</th>
                            <th class="text-center" colspan="5">Cheque Number</th>
                            <th class="text-center" colspan="5">Cheque Status</th>
                            <!--<th class="text-center" colspan="2">Status</th>-->
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $d=0;                    
                        $getchqno = mysqli_query($con,"SELECT * FROM `chq_bkno_list` WHERE `chqbkenty_id`='$id'");
                        while ($ftchqno = mysqli_fetch_object($getchqno)){
                            $d++;
                            ?>
                            <tr>
                                <td colspan="2"><?php echo $d;?></td>
                                <td colspan="5"><?php echo $ftchqno->no_ofchq; ?></td>
                                <td colspan="5">
                                    <?php 
                                    if($ftchqno->status=='0'){ echo "<span style='color:#bf7705'>Pending</span>"; }
                                    if($ftchqno->status=='1'){ echo "<span style='color:green'>Available</span>"; }
                                    if($ftchqno->status=='4'){ echo "<span style='color:blue'>Used</span>"; }
                                    if($ftchqno->status=='2'){ echo "<span style='color:red'>Rejected from Reject Cheque</span>"; } 
                                    if($ftchqno->status=='5'){ echo "<span style='color:orange'>Cheque Reject Pending from Reject Cheque Book</span>"; } 
                                    if($ftchqno->status=='6'){ echo "<span style='color:red'>Rejected from Cheque Book Entry </span>"; }
                                    ?>
                                </td>
                                <!--<td colspan="2"> </td>-->
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="12">
                <?php
                $resultapp = mysqli_query($con,"SELECT x.*,y.`fullname` FROM chq_bkentry_history x LEFT JOIN mstr_emp y ON y.`id`= x.`aprvr_id` WHERE x.`chq_bkentry_id`='$id' ORDER BY x.id DESC");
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
                                $result = mysqli_query($con,"SELECT `fullname` FROM  mstr_emp WHERE `id`='$fetch->aprovl_by' ");
                                $ftch_d = mysqli_fetch_object($result);
                                $action_by = $ftch_d->fullname;
                            
                            
                                if ($apvl_status == '1') {
                                    $status     = "Approved";
                                    $color      = "green";
                                    $messageall = $fetch->apvl_reson;
                                }elseif ($apvl_status == '6') { 
                                    $status     = "Reject";
                                    $color      = "red";
                                    $messageall = $fetch->apvl_reson;
                                } else {
                                    $status     = "";
                                    $color      = "black";
                                    $messageall = '';
                                }
                                $updated_on = ($fetch->creat_date !='0000-00-00') ? date('d-m-Y',strtotime($fetch->creat_date)) :'';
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
                                ?>
                                <tr>
                                    <td><?php echo "$i"; ?></td>
                                    <td colspan="2"><?php echo $remark_stat;?></td>
                                    <td colspan="2"><?php echo $row->fullname;?></td>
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



             