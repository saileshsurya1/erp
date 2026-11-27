<?php
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
?>
<?php
    $type     = $_POST['type'];
    if($type =="supplier"){
        
        $menulink_url = 'finance/cheque_Processing/mng_chqSigning/chequeEntry_apvr_List.php';
        $menuid = getMenuById($con,$menulink_url);// provide menu id
        $sessionid=$_SESSION['ERP_SESS_ID'];
    
        $supplier_id = $_POST['supplier_id'];
        
        $resultapp1 = mysqli_query($con," SELECT `supplier_name` FROM `prj_supplier` WHERE `id`='$supplier_id'");
        
        $resultapp = mysqli_query($con,"SELECT x.*,x.organisation AS orgId,y.`chquniqnm`,z.`bankname`, m.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno AS finPaymntEntyChq, CASE WHEN x.prps_typ = 0 THEN x.party_other_nm ELSE s.supplier_name  END AS party_name,CASE WHEN x.rcvdby = 0 THEN '' ELSE emp.fullname END AS rcvdby_name, d.accnum FROM `chqissueentry` x 
                                    LEFT JOIN `fin_payment_entry_chq` q ON x.id = q.chqno 
                                    LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id 
                                    INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                                    INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                                    INNER JOIN `mstr_emp` m ON x.`created_by`=m.`id` 
                                    INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id`  
                                    LEFT JOIN `prj_supplier` s ON x.party_rl_nm = s.id AND s.status = '1' 
                                    LEFT JOIN `mstr_emp` emp ON x.`rcvdby`=emp.`id`
                                    LEFT JOIN `fin_bank` d ON x.`bnkacountno`=d.`id`
                                    LEFT JOIN `mstr_emp` emp_isuBy ON x.`chq_issueById`=emp_isuBy.`id`
                                    WHERE x.`status`='1' AND x.`party_rl_nm`='$supplier_id'  ORDER BY x.`id` DESC");
            $ftch_data = mysqli_fetch_object($resultapp1);
            ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0">
                              <i class="fa-duotone fa-rectangle-list fa-beat"></i> Supplier ( <span style="color:red;"><?php echo $ftch_data->supplier_name; ?></span> ) Based Details:-
                            </h5>
                        </div>
                        <div class="panel-body">
                            <div class="table-container">
                                <table class="table table-striped table-bordered table-hover" style="width: 100%; border-collapse: collapse;">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Sl. No.</th>
                                            <th class="text-center">Cheque Request No.</th>
                                            <th class="text-center">Cheque No.</th>
                                            <th class="text-center">Amount</th>
                                            <th class="text-center">Issue Date</th>
                                            <th class="text-center">Cheque Valid Upto Date</th>
                                            <th class="text-center">Cheque Entry Status</th>
                                            <th class="text-center">Cheque Entry Approval Status</th>
                                            <th class="text-center">Cheque Status</th>
                                            <th class="text-center">Received Status</th>
                                            <th class="text-center">Received Date</th>
                                            <th class="text-center">Issued By</th>
                                            <th class="text-center">Acceptance Status</th>
                                            <th class="text-center">Bank Name</th>
                                            <th class="text-center">Account No </th>
                                            <!--<th class="text-center">Party/Client Name</th>-->
                                            <th class="text-center">Cheque Entry By</th>
                                            <th class="text-center">Cheque Entry Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        
                                        if($resultapp->num_rows > 0){
                                            $i = 1; 
                                            while ($fetch = mysqli_fetch_object($resultapp)) {
                                                $main_id       = $fetch->id;
                                                $chqRequniqnm  = $fetch->chquniqnm;
                                                $no_ofchq      = $fetch->no_ofchq;
                                                $amount        = $fetch->amount;
                                                $orgId         = $fetch->orgId;
                                                $entrydate     = ($fetch->entrydate !='') ? date('d-m-Y',strtotime($fetch->entrydate)) :'';
                                                $issuedate     = ($fetch->issuedate !='0000-00-00') ? date('d-m-Y',strtotime($fetch->issuedate)) :'';
                                                //--cheque type
                                                $chqtyp        = $fetch->chqtyp;
                                                
                                                //--valid upto date
                                                $check_validupto = ($fetch->validupto !='0000-00-00') ? $fetch->validupto : ''; 
                                                $validupto       = ($fetch->validupto !='0000-00-00') ? date('d-m-Y',strtotime($fetch->validupto)) :''; 
                                                
                                               
                                                if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate)) {
                                                    $validcolorDtls = "<span style='color:green' data-toggle='tooltip' data-placement='top' title='Cheque Live'>" . htmlspecialchars($validupto) . "</span>";
                                                } else {
                                                    $validcolorDtls = "<span style='color:red' data-toggle='tooltip' data-placement='top' title='Cheque Date Expired'>" . htmlspecialchars($validupto) . "</span>";
                                                }
                                                
                                                $prj_id        = $fetch->prj_id;
                                                $subprj_id     = $fetch->subprj_id;
                                                $bankname      = $fetch->bankname; //-Issue Bank Name
                                                $accnum        = $fetch->accnum; //- Account No
                                                //--party or client -----
                                                $party_name = $fetch->party_name;
                                                // if($fetch->prps_typ==0){
                                                //     echo $fetch->party_other_nm;
                                                // }else{
                                                //     $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                //     $res = mysqli_query($con, $sql);
                                                //     $fthsplr = mysqli_fetch_object($res);
                                                //     $suplrnm=$fthsplr->supplier_name;
                                                //     echo $suplrnm;
                                                // }
                                
                                                //--------------------
                                                $crdt              = $fetch->created_on;
                                                $created_on        = ($crdt != '') ? date('d-m-Y H:i:s', strtotime($crdt)) : '';
                                                $created_by        = $fetch->created_by;
                                                $createdNam        = getAllemployeedetails($con, $created_by);
                                                $approvestatus     = $fetch->approvestatus;
                                                $stage_no          = $fetchp->stage_no;
                                                $deptid            = getdeptid($con, $created_by); //- department id 
                                                
                                                //- status with
                                                $main_id_name      = "id";
                                                $histrytable       = "chq_issue_aprvl"; //- history table 
                                                $history_fornid    = "chq_issue_id";
                                                $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
                                                $histry_act_status = 'aprvr_stg'; //= history table where aproval_status status store
                                                $histry_remrk      = "remarks"; //history table 
                                                $stagenocol        = "history_stage_no"; //- history table stage no
                                                
                                                if($approvestatus == '0'){
                                                    $stat = 'Request Raised';
                                                }else{
                                                    $getdata = mysqli_query($con, "SELECT remarks,aprvr_stg FROM `chq_issue_aprvl` WHERE chq_issue_id='$main_id' ORDER BY id DESC LIMIT 1");
                                                    $ftch_histry = mysqli_fetch_object($getdata);
                                                    if($ftch_histry->remarks=='' && $ftch_histry->aprvr_stg=='1'){
                                                        $stat = 'Approved';
                                                        //$stat = $ftch_histry->aprvr_stg;
                                                    }else{
                                                        $stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                                                    }
                                                    
                                                }
                                
                                                if ($approvestatus == '0' || $approvestatus == '2') {
                                                    $data =  payliststatuswith($con, $menuid, $stage_no, $approvestatus,$prj_id,$subprj_id, $deptid,$amount,$created_by,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status, $main_id_name,$main_id,$stagenocol,$orgId); 
                                                } else {
                                                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approvestatus, $histry_apvlid);
                                                }
                                
                                                //for status color...  
                                                $st_style = '';
                                
                                                switch ($approvestatus) {
                                                    case '0':
                                                        $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                                                        break;
                                                    case '6':
                                                        $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                                                        break;
                                                    case '3':
                                                        $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                                                        break;
                                                    case '1':
                                                        $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                                                        break;
                                                    default:
                                                        $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                                                }
                                                //for stage color...  
                                
                                                $stg_cl = '';
                                                switch ($approvestatus) {
                                                    case '0':
                                                        $stg_cl .= 'color:#cf8e09';
                                                        break;
                                                    case '6':
                                                        $stg_cl .= 'color:#ed063ed6';
                                                        break;
                                                    case '3':
                                                        $stg_cl .= 'color:#a74402';
                                                        break;
                                                    case '1':
                                                        $stg_cl .= 'color:#419f0f';
                                                        break;
                                                    default:
                                                        $stg_cl .= 'color:#696cff';
                                                        break;
                                                }
                                                
                                                if($approvestatus =='1'){
                                                    $recvdstatus       = $fetch->recvdstatus;
                                                    $rcvdbyID          = $fetch->rcvdby;
                                                    $chq_issueById     = $fetch->chq_issueById;
                                                    $rcvdby_name       = $fetch->rcvdby_name;
                                                    $recvd_Date        = ($fetch->recvd_Date != '') ? date('d-m-Y H:i:s', strtotime($fetch->recvd_Date)) : '';
                                                    $pay_approval_stat = $fetch->pay_approval_stat;
                                    
                                                    //--cheque retuen or cancle approve
                                                    $canclRetrn_aproval_stats = $fetch->canclRetrn_aproval_stats;  
                                    
                                                    //-cheque return aur cancle type  1-Return Type Request, 2- Cancel Type Request
                                                    $chequ_cncl_retrnType     = $fetch->chequ_cncl_retrnType;
                                    
                                                    $forLiv = " "; 

                                                    if($approvestatus=='1' && ($chqtyp=='1' && empty($check_validupto)) && (empty($chequ_cncl_retrnType) || $chequ_cncl_retrnType=='0')){
                                                        $forLiv = "<b style='color:green'>Active</b> <br/>"; 
                                                    }
                                    
                                                    //--check cheque expired
                                                    $chqStatusDtails ='';
                                                    $expireddtls     = '';
                                                    $dtls            ='';
                                                    if ($approvestatus == '1' && !empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $pay_approval_stat != '2' && $canclRetrn_aproval_stats!='1' ) { 
                                                        $chqStatusDtails = "<b style='color:green'>Active</b>";
                                                    }
                                                    if ($approvestatus == '1' && !empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) && $pay_approval_stat != '2' && $canclRetrn_aproval_stats!='1' ) { 
                                                        $chqStatusDtails = "<b style='color:red'>Expired</b>";
                                                    }
                                                    if($approvestatus=='1' && $pay_approval_stat=='2' && $recvdstatus=='2' && $canclRetrn_aproval_stats!='1'){ 
                                                        $chqStatusDtails = "<b style='color:green'>Completed</b>"; 
                                                    }
                                                    if($approvestatus=='1' && $pay_approval_stat!='2' && $canclRetrn_aproval_stats=='1' && !empty($chequ_cncl_retrnType) && $chequ_cncl_retrnType=='1' ){
                                                        /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
                                                            $expireddtls = "<b style='color:red'>Expired</b><br/>";
                                                        }*/ 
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
                                                            $dtls = "<b style='color:green'>Active</b><br/>";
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
                                                        }*/  
                                                        $chqStatusDtails = $expireddtls . $dtls;
                                                    }
                                    
                                                    $chequeStatus = $forLiv . " " . $chqStatusDtails;  
                                    
                                                    //--Recevied or Issued by status
                                                    if($recvdstatus=='1'){
                                                        $IssuedByNm     = getAllemployeedetails($con, $chq_issueById);
                                                        $receive        = "<b style='color:green'> Issued </b>";
                                                        $acptanceStatus = "<i style='color:orange'>Pending With " . getAllemployeedetails($con, $rcvdbyID) . "</i>";
                                                    }else if($recvdstatus=='2'){
                                                        $receive        = "<b style='color:blue'> Accepted </b>";
                                                        $IssuedByNm     = getAllemployeedetails($con, $chq_issueById);
                                                        $acptanceStatus = "<i style='color:blue'>Accepted By " . getAllemployeedetails($con, $rcvdbyID) . "</i>";
                                                    }else{
                                                        $receive        = "";
                                                        $IssuedByNm     = "";
                                                        $acptanceStatus = "";
                                                    }
                                                    
                                                }else{
                                                    $recvdstatus       = '';
                                                    $rcvdbyID          = '';
                                                    $chq_issueById     = '';
                                                    $rcvdby_name       = '';
                                                    $chequeStatus      = '';
                                                    $receive           = '';
                                                    $recvd_Date        = '';
                                                    $IssuedByNm        = '';
                                                    $acptanceStatus    = '';
                                                    
                                                }
                                                
                                                echo '
                                                    <tr>
                                                        <td>'.$i.'</td>
                                                        <td>'.$chqRequniqnm.'</td>
                                                        <td>'.$no_ofchq.'</td>
                                                        <td>'.$amount.'</td>
                                                        <td>'.$issuedate.'</td>
                                                        <td>'.$validcolorDtls.'</td>
                                                        <td><span class="badgepending" style="'.$st_style.'" data-toggle="tooltip" data-placement="top" title="'.$stat.'">'.$stat.'</span></td>
                                                        <td><span style="'.$stg_cl .'"><b>' . $data . '</b></span></td>
                                                        <td>'.$chequeStatus.'</td>
                                                        <td>'. $receive.'</td>
                                                        <td>'.$recvd_Date.'</td>
                                                        <td>'.$IssuedByNm.'</td>
                                                        <td>'.$acptanceStatus.'</td>
                                                        <td>'.$bankname.'</td>
                                                        <td>'.$accnum.'</td>
                                                        <td>'.$createdNam.'</td>
                                                        <td>'.$created_on.'</td>
                                                        
                                                    </tr>';
                                                $i++;
                                            }
                                        }else{
                                            echo'<tr><td colspan="17" class="text_center" style="color:red; text:bold;"><center>No Record Found</center></td></tr>';
                                            /*<td>'.$party_name.'</td>*/
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        
        
    }
    ?>
