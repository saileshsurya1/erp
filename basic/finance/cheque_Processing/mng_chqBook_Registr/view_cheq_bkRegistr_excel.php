<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename="View_cheq_bkRegistr_Details".time().".xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');

    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $pdate        = date('Y-m-d');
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
    
    //--total used cheque   
    $usdchq = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlusdchq, y.chqno FROM `chq_bkno_list`x LEFT JOIN `chqissueentry` y ON x.id=y.chqno WHERE x.chqbkenty_id='$main_id' AND x.status='4' AND y.approvestatus!='6'");
    if(mysqli_num_rows($usdchq) > 0){
        $ftchchqusd = mysqli_fetch_object($usdchq);
        $totlusdchq = $ftchchqusd->totlusdchq;
    }else{
        $totlusdchq = "0";
    }
    
    //--total remaining cheque   
    $remanchq = mysqli_query($con, "SELECT COUNT(id) as totlrmainchq FROM `chq_bkno_list` WHERE `chq_bkno_list`.chqbkenty_id='$main_id' AND `chq_bkno_list`.status='1' AND NOT EXISTS (SELECT * FROM `chqissueentry` WHERE `chqissueentry`.chqno = `chq_bkno_list`.id AND chqissueentry.approvestatus!='6')");
    if(mysqli_num_rows($remanchq) > 0){
        $ftchreman_chq = mysqli_fetch_object($remanchq);
        $total_remainChq = $ftchreman_chq->totlrmainchq;
    }else{
        $total_remainChq = "0";
    }
    //--total reject cheque  
    $rejctchq = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlrjctchq FROM `chq_bkno_list`x WHERE x.chqbkenty_id='$main_id' AND x.status='2' ");
    if(mysqli_num_rows($rejctchq) > 0){
        $ftchrejctchq = mysqli_fetch_object($rejctchq);
        $total_rejctChq = $ftchrejctchq->totlrjctchq;
    }else{
        $total_rejctChq = "0";
    } 
    
    //--toal cheque reject pending
    $rejctchqP = mysqli_query($con, "SELECT COUNT(x.no_ofchq) as totlrjctchq_pending FROM `chq_bkno_list`x WHERE x.chqbkenty_id='$main_id' AND x.status='5' ");
    if(mysqli_num_rows($rejctchqP) > 0){
        $ftchrejctchqP = mysqli_fetch_object($rejctchqP);
        $totlrjctchq_pending = $ftchrejctchqP->totlrjctchq_pending;
    }else{
        $totlrjctchq_pending = "0";
    }
    
?>
    <h2><b><center>View Cheque Book Register Details</center></b></h2></td>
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
            <td colspan="4"><span style=" font-weight: 600;">No. Of Cheque Used</span>: <b style="color:blue;"><?php echo $totlusdchq; ?></b></td>
            <td colspan="4"><span style=" font-weight: 600;">No. Of Cheque Remaining</span>: <b style="color:green;"><?php echo $total_remainChq; ?></b></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">No. Of Cheque Reject (From Reject Cheque Book)</span>: <b style="color:red;"><?php echo $total_rejctChq; ?></b></td>
            <td colspan="4"><span style=" font-weight: 600;">No. Of Cheque Reject Pending (From Reject Cheque Book)</span>: <b style="color:orange;"><?php echo $totlrjctchq_pending; ?></b></td>
            <td colspan="4"></td>
        </tr>
        <tr>
            <td colspan="12">
                <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr><th colspan="12">Cheque Book Number Details</th></tr>
                        <tr>
                            <th class="text-center">Sl.No</th>
                            <th class="text-center">Cheque Number</th>
                            <th class="text-center">Cheque Request Number</th>
                            <th class="text-center">Cheque Issue Date</th>
                            <th class="text-center">Cheque Due Date	</th>
                            <th class="text-center" colspan="2">Party Name</th>
                            <th class="text-center" colspan="2">Amount</th>
                            <th class="text-center" colspan="2">Purpose</th>
                            <th class="text-center">Cheque Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $i=0;                   
                        $getchqno = mysqli_query($con,"SELECT x.*, y.issuedate, y.validupto, y.prps_typ, y.party_other_nm, y.party_rl_nm, y.amount, y.prps_rl_nm , y.approvestatus,y.chqtyp,y.recvdstatus,y.canclRetrn_aproval_stats,y.chequ_cncl_retrnType,chqR.chquniqnm,p.pay_approval_stat FROM `chq_bkno_list` x
                        LEFT JOIN `chqissueentry` y ON (y.chqno = x.id AND y.approvestatus!='6')
                        LEFT JOIN `chq_rqentry` chqR ON y.reqno = chqR.id 
                        LEFT JOIN `fin_payment_entry_chq` q ON y.id = q.chqno 
                        LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id WHERE `chqbkenty_id`='$id' ");
                        while ($ftchqno = mysqli_fetch_object($getchqno)){
                            $i++;
                            $main_status      = $ftchqno->status;
                            $chqnumberData    = $ftchqno->no_ofchq;
                            $prps_rl_nm       = $ftchqno->prps_rl_nm;
                            $approvestatus    = $ftchqno->approvestatus;
                            $pay_approval_stat= $ftchqno->pay_approval_stat;
                            $recvdstatus      = $ftchqno->recvdstatus;
                            $chqtyp           = $ftchqno->chqtyp;
                            
                            //--cheque retuen or cancle approve
                            $canclRetrn_aproval_stats= $ftchqno->canclRetrn_aproval_stats;  

                            //-cheque return aur cancle type  1-Return Type Request, 2- Cancel Type Request
                            $chequ_cncl_retrnType    = $ftchqno->chequ_cncl_retrnType;

                            //--valid upto date for checking
                            //$check_validupto = ($ftchqno->validupto !='0000-00-00') ? $ftchqno->validupto : ''; 
                            $forLiv          = " ";

                            if($main_status == '2'){
                                $issuedate       = "<span style='color:red'>Reject</span>";
                                $validcolorDtls  = "<span style='color:red'>Reject</span>";
                                $suplrnm         = "<span style='color:red'>Reject</span>";
                                $purpose_dtls    = "<span style='color:red'>Reject</span>";
                                $chequeStatus    = "<span style='color:red'>Reject</span>";
                                $chqRequniqnm    = "<span style='color:red'>Reject</span>";
                                $amount_data     = "<span style='color:red'>Reject</span>";
                            
                                
                            } else if($main_status == '5'){
                                $issuedate       = "<span>Not Used</span>";
                                $validcolorDtls  = "<span>Not Used</span>";
                                $suplrnm         = "<span>Not Used</span>";
                                $purpose_dtls    = "<span>Not Used</span>";
                                $chequeStatus    = "<span style='color:orange'><b>Cheque Reject Pending from Reject Cheque Book</b></span>";
                                $chqRequniqnm    = "<span>Not Used</span>";
                                $amount_data     = "<span>Not Used</span>";
                            
                                
                            }else{
                                
                                $chqRequniqnm    = $ftchqno->chquniqnm;
                                $issuedate       = ($ftchqno->issuedate !='') ? date('d-m-Y',strtotime($ftchqno->issuedate)) :'';
                                $validupto       = ($ftchqno->validupto !='0000-00-00' && $ftchqno->validupto !='') ? date('d-m-Y',strtotime($ftchqno->validupto)) :'';
                                
                                $check_validupto = ($ftchqno->validupto !='0000-00-00') ? $ftchqno->validupto : '';
                                
                                if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate)) {
                                    $validcolorDtls = "<span style='color:green' data-toggle='tooltip' data-placement='top' title='Cheque Active'>" . htmlspecialchars($validupto) . "</span>";
                                } else {
                                    $validcolorDtls = "<span style='color:red' data-toggle='tooltip' data-placement='top' title='Cheque Date Expired'>" . htmlspecialchars($validupto) . "</span>";
                                }
                                
                                //--party Name
                                if($ftchqno->prps_typ==0){
                                    $suplrnm     =   $ftchqno->party_other_nm;
                                }else{
                                    $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$ftchqno->party_rl_nm' ";
                                    $res = mysqli_query($con, $sql);
                                    $fthsplr = mysqli_fetch_object($res);
                                    $suplrnm = $fthsplr->supplier_name;
                                }

                                //--Amount 
                                $amount_data = $ftchqno->amount;

                                //-- purpose 
                                if($prps_rl_nm == ''){
                                    $purpose_dtls = '';
                                }else{
                                    if($prps_rl_nm==0) {
                                        $purpose_dtls = "OTHERS(SPECIFY DETAILS)";
                                    }else if($prps_rl_nm==2){  
                                        $purpose_dtls = "Insurance";
                                    }else if($prps_rl_nm==3){  
                                        $purpose_dtls = "Finance";          
                                    }else if($prps_rl_nm==4){  
                                        $purpose_dtls = "New account Opening";
                                    }else if($prps_rl_nm==5){
                                        $purpose_dtls = "For Unsecured Loan";
                                    }else if($prps_rl_nm==6){
                                        $purpose_dtls = "DD";
                                    }else if($prps_rl_nm==7){
                                        $purpose_dtls = "FD";
                                    }else if($prps_rl_nm==8){
                                        $purpose_dtls = "Vendor";
                                    }else if($prps_rl_nm==9){
                                        $purpose_dtls = "Transporter";
                                    }else if($prps_rl_nm==10){
                                        $purpose_dtls = "Employee";
                                    }else if($prps_rl_nm==1){
                                        $purpose_dtls = "SUPPLY";
                                    }
                                }

                                //for cheque status 
                                if($approvestatus=='1' && ($chqtyp=='1' && empty($check_validupto)) && (empty($chequ_cncl_retrnType) || $chequ_cncl_retrnType=='0')){
                                    $forLiv = "<b style='color:green'>Used</b> <br/>"; 
                                }

                                //--check cheque expired
                                $chqStatusDtails ='';
                                $expireddtls     = '';
                                $dtls            ='';
                                if (!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $pay_approval_stat != '2' && $canclRetrn_aproval_stats!='1' ) { 
                                    $chqStatusDtails = "<b style='color:green'>Used</b>";
                                }
                                if (!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) && $pay_approval_stat != '2' && $canclRetrn_aproval_stats!='1' ) { 
                                    $chqStatusDtails = "<b style='color:red'>Expired</b>";
                                }
                                if($approvestatus=='1' && $pay_approval_stat=='2' && $recvdstatus=='2' && $canclRetrn_aproval_stats!='1'){ 
                                    $chqStatusDtails = "<b style='color:green'>Completed</b>"; 
                                }
                                if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats=='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='1' ){
                                    /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                                        $expireddtls = "<b style='color:red'>Expired</b><br/>";
                                    } */
                                    $chqStatusDtails = $expireddtls . "<b style='color:red'>Returned</b>";
                                }
                                if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats=='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='2'){ 
                                    /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                                        $expireddtls = "<b style='color:red'>Expired</b><br/>";
                                    }*/ 
                                    $chqStatusDtails = $expireddtls . "<b style='color:red'>Cancelled</b>";
                                }
                                if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats!='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='1'){

                                    if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $canclRetrn_aproval_stats=='6'){
                                        $dtls = "<b style='color:green'>Used</b><br/>";
                                    }else{
                                        $dtls = "<b style='color:orange'>Return Initiated</b>";
                                    }
                                    /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                                        $expireddtls = "<b style='color:red'>Expired</b><br/>";
                                    }*/   
                                    $chqStatusDtails = $expireddtls . $dtls;
                                }
                                if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats!='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='2'){

                                    if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $canclRetrn_aproval_stats=='6'){
                                        $dtls = "<b style='color:green'>Active</b><br/>";
                                    }else{
                                        $dtls = "<b style='color:orange'>Cancel Initiated</b>";
                                    } 

                                    /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                                        $expireddtls = "<b style='color:red'>Expired</b><br/>";
                                    } */ 
                                    $chqStatusDtails = $expireddtls . $dtls;
                                }
                                
                                
                                $chequeStatus = $forLiv . " " . $chqStatusDtails;
                                
                                
                            }
                            ?>
                            <tr>
                                <td><?php echo $i;?></td>
                                <td><?php echo $chqnumberData; ?></td>
                                <td><?php echo $chqRequniqnm; ?></td>
                                <td><?php echo $issuedate; ?></td>
                                <td><?php echo $validupto; ?></td>
                                <td colspan="2"><?php echo $suplrnm; ?></td>
                                <td colspan="2"><?php echo $amount_data; ?></td>
                                <td colspan="2"><?php echo $purpose_dtls; ?></td>
                                <td>
                                    <?php 
                                    echo $chequeStatus;
                                    /* if($ftchqno->status=='0'){ echo "<span style='color:#bf7705'>Pending</span>"; }
                                    if($ftchqno->status=='1'){ echo "<span style='color:green'>Available</span>"; }
                                    if($ftchqno->status=='4'){ echo "<span style='color:blue'>Used</span>"; }
                                    if($ftchqno->status=='2'){ echo "<span style='color:red'>Rejected from Reject Cheque</span>"; } 
                                    if($ftchqno->status=='6'){ echo "<span style='color:red'>Rejected from Cheque Book Entry </span>"; } */
                                    ?>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>



             