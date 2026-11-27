<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename="View_ChequeDue_Details".time().".xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');

    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $enteredbyNm  = $_SESSION['ERP_SESS_FULLNAME'];  //- session id  Name
    $current_date = date("Y-m-d H:i:s");

    $pdate        = date('Y-m-d');

    $id           = $_GET['id'];
    
    //------------Retrive all data------------
    $query = mysqli_query($con, "SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, m.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno,o.organisation, CASE WHEN x.prps_typ = 0 THEN x.party_other_nm ELSE s.supplier_name  END AS party_name,d.accnum, CASE WHEN x.prj_id != 0 THEN prj.pname ELSE ''  END AS project_name, CASE WHEN x.subprj_id != 0 THEN sp.spname ELSE ''  END AS subproject_name FROM `chqissueentry` x 
                LEFT JOIN `fin_payment_entry_chq` q ON x.id = q.chqno 
                LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id 
                INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                INNER JOIN `mstr_emp` m ON x.`created_by`=m.`id` 
                INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` 
                LEFT JOIN `prj_organisation` o ON x.`organisation`=o.`id` 
                LEFT JOIN `prj_supplier` s ON x.party_rl_nm = s.id AND s.status = '1' 
                LEFT JOIN `fin_bank` d ON x.`bnkacountno`=d.`id`
                LEFT JOIN `prj_project` prj ON x.`prj_id`=prj.`id` 
                LEFT JOIN `prj_subproject` sp ON x.`subprj_id`=sp.`id`
                LEFT JOIN `mstr_emp` emp_isuBy ON x.`chq_issueById`=emp_isuBy.`id`
                WHERE x.`status`='1'  AND x.id= '$id' " );

    $fetch = mysqli_fetch_object($query);
    $main_id       = $fetch->id;
    $chqRequniqnm  = $fetch->chquniqnm;
    $no_ofchq      = $fetch->no_ofchq;
    $amount        = $fetch->amount;
    $entrydate     = ($fetch->entrydate !='') ? date('d-m-Y',strtotime($fetch->entrydate)) :'';
    $issuedate     = ($fetch->issuedate !='') ? date('d-m-Y',strtotime($fetch->issuedate)) :'NA';
    //--valid From date
    $validfrom     = ($fetch->validfrom !='0000-00-00') ? date('d-m-Y',strtotime($fetch->validfrom)) :'NA'; 
    

    //--cheque type
    $chqtyp        = $fetch->chqtyp;
    if($chqtyp =='1'){
        $chqtypDetail = 'Security Deposit';
    }else if($chqtyp =='2'){
        $chqtypDetail = 'Current Cheque';
    }else if($chqtyp =='3'){
        $chqtypDetail = 'PDC Cheque';
    }else{
        $chqtypDetail = $chqtyp;
    }

    //--valid upto date
    $check_validupto = ($fetch->validupto !='0000-00-00') ? $fetch->validupto : ''; 
    $validupto       = ($fetch->validupto !='0000-00-00') ? date('d-m-Y',strtotime($fetch->validupto)) :''; 
    
   
    if(!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate)) {
        $validcolorDtls = "<span style='color:green' data-toggle='tooltip' data-placement='top' title='Cheque Live'>" . htmlspecialchars($validupto) . "</span>";
    } else {
        $validcolorDtls = "<span style='color:red' data-toggle='tooltip' data-placement='top' title='Cheque Date Expired'>" . htmlspecialchars($validupto) . "</span>";
    }
    
    
    $organisation   = $fetch->organisation;
    $project_name   = $fetch->project_name;
    $subproject_name= $fetch->subproject_name;
    $prj_id         = $fetch->prj_id;
    $subprj_id      = $fetch->subprj_id;
    $dept_name      = $fetch->dept_name;
    //-- purpose 
    $prps_rl_nm    = $fetch->prps_rl_nm;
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
    //--party or client Name-----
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
    
    $bankname      = $fetch->bankname; //-Issue Bank Name
    $accnum        = $fetch->accnum; //- Account No
    $createdNam1    = $fetch->fullname;
    $crdt          = $fetch->created_on;
    $created_on    = ($crdt != '') ? date('d-m-Y H:i:s', strtotime($crdt)) : '';
    $created_by    = $fetch->created_by;
    $createdNam    = getAllemployeedetails($con, $created_by);
    $approvestatus = $fetch->approvestatus;
    $stage_no      = $fetchp->stage_no;

    $recvdstatus   = $fetch->recvdstatus;
    $rcvdbyID      = $fetch->rcvdby;
    $chq_issueById = $fetch->chq_issueById;
    
    $recvd_Date    = ($fetch->recvd_Date != '') ? date('d-m-Y H:i:s', strtotime($fetch->recvd_Date)) : '';
    $pay_approval_stat        = $fetch->pay_approval_stat;
    
    //--cheque retuen or cancle approve
    $canclRetrn_aproval_stats = $fetch->canclRetrn_aproval_stats;  

    //-cheque return aur cancle type  1-Return Type Request, 2- Cancel Type Request
    $chequ_cncl_retrnType     = $fetch->chequ_cncl_retrnType;

    $deptid = getdeptid($con, $created_by); //- department id 
    
    $forLiv = " ";

    if($approvestatus=='1' && ($chqtyp=='1' && empty($check_validupto)) && (empty($chequ_cncl_retrnType) || $chequ_cncl_retrnType=='0')){
        $forLiv = "<b style='color:green'>Due</b> <br/>"; 
    }

    //--check cheque expired
    $chqStatusDtails ='';
    $expireddtls     = '';
    $dtls            ='';
    if ($approvestatus == '1' && !empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate) && $pay_approval_stat != '2' && $canclRetrn_aproval_stats!='1' ) { 
        $chqStatusDtails = "<b style='color:green'>Due</b>";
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
            $dtls = "<b style='color:green'>Due</b><br/>";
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
            $dtls = "<b style='color:green'>Due</b><br/>";
        }else{
            $dtls = "<b style='color:orange'>Cancel Initiated</b>";
        } 

        /*if(!empty($check_validupto) && strtotime($check_validupto) < strtotime($pdate) ){
            $expireddtls = "<b style='color:red'>Expired</b><br/>";
        }*/  
        $chqStatusDtails = $expireddtls . $dtls;
    }

    $chequeStatus = $forLiv . " " . $chqStatusDtails; 

    if($rcvdbyID!=0){
        $res = mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE status='1' and id='$rcvdbyID'");   //chquniqnm
        $data=mysqli_fetch_object($res);
        $rcvdby_name = $data->fullname;
    }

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
    
?>
    <h2><b><center>View Cheque Due Details</center></b></h2></td>
    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
            
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Date </span>: <?php echo $entrydate; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Entered By</span>: <?php echo $createdNam; ?></td>
            <td colspan="4" class="bordn"><span style=" font-weight: 600;">Cheque Number : </span><?php echo $no_ofchq; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Request Number</span> : <?php echo $chqRequniqnm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Department </span>: <?php echo $dept_name; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Cheque Type</span>: <?php echo $chqtypDetail; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Purpose</span>: <?php echo $purpose_dtls; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Other Purpose if any </span>: <?php if($fetch->prps_other_nm!='' ){ echo $fetch->prps_other_nm; } ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Party Name</span>: <?php echo $party_name; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Organisation</span>: <?php echo $organisation; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Project</span>: <?php echo $project_name; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Sub Project</span>: <?php echo $subproject_name; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Issuing Bank </span>: <?php echo $bankname; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Bank A/C No</span>: <?php echo $accnum; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Cheque Request Amount</span>: <?php echo $fetch->chqrqamnt; ?><b style="color:red;">(<?php echo AmountInWords($fetch->chqrqamnt);?> Only)</b></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Previous Cheque Amount </span>: <?php echo (round($fetch->prvchqisuamnt)); ?><b style="color:red;">(<?php echo AmountInWords(round($fetch->prvchqisuamnt));?> Only)</b></td>
            <td colspan="4"><span style=" font-weight: 600;">Amount</span>: <?php echo (round($amount)); ?><b style="color:red;">(<?php echo AmountInWords(round($amount));?> Only)</b></td>
            <td colspan="4"><span style=" font-weight: 600;">Issuing Date</span>: <?php echo $issuedate; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Valid From</span>: <?php echo $validfrom; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Valid Upto</span>: <?php echo $validcolorDtls; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Cheque status</span>: <?php echo $chequeStatus; ?></td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Issued By</span>: <?php echo $IssuedByNm; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Received Status</span>: <?php echo $receive; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">Issued / Received Date</span>:<?php echo $recvd_Date;?> </td>
        </tr>
        <tr>
            <td colspan="4"><span style=" font-weight: 600;">Acceptance Status</span>: <?php echo $acptanceStatus; ?></td>
            <td colspan="4"></td>
            <td colspan="4"></td>
        </tr>
        <tr>
            <td colspan="12">Cheque Entry Attachment: 
                <ul>
                    <?php
                    $img_data = mysqli_query($con,"SELECT id,attach_img FROM `chq_entry_imgdtls` WHERE `chqenty_id` = '$fetch->id'");
                    $i = 1;
                    if(mysqli_num_rows($img_data)>0){
                        while ($fetch_data = mysqli_fetch_object($img_data)){
                            if($fetch_data->attach_img!=''){ 
                                ?>
                                <li>
                                    <a href="<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqSigning/cheque_enty_attachmt/<?php echo $fetch_data->attach_img; ?>" target="_blank"><?php echo $fetch_data->attach_img; ?></a>
                                    
                                </li>
                                <?php 
                                $i++;
                    
                            }
                        } 
                    }
                    ?>
                </ul>
            </td>
        </tr>
        <?php
        $resultapp = mysqli_query($con,"SELECT x.*,y.`fullname` FROM chq_issue_cnclrtrn_history x LEFT JOIN mstr_emp y ON y.`id`=x.`aprvr_id` WHERE x.`chq_issue_id`='$id' ORDER BY x.id DESC");
        if($resultapp->num_rows > 0){
            ?>
            <tr>
                <td colspan="12">
                    <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr><th colspan="12">Cheque Return/Cancel Trail</th></tr>
                            <tr class="bg-dark">
                                <th style="width: 73px;">Sl.NO</th>
                                <th>Type Request</th> 
                                <th>Status</th>
                                <th colspan="2">Action By</th>
                                <th>Created Date</th>
                                <th colspan="2">Message</th>
                                <th colspan="2">Attachment</th>
                                <th colspan="2">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1; 
                            while ($row = mysqli_fetch_object($resultapp)) {
                                $action_by           = $row->fullname;
                                $chequ_cncl_retrnType= $row->chequ_cncl_retrnType;
                                $remarks             = $row->remarks;
                                $messageall          = $row->messageall;
                                $atach_img           = $row->atach_img;
                                $updated_on          = ($row->updated_on != '') ? date('d-m-Y H:i:s', strtotime($row->updated_on)) : '';
                                if ($chequ_cncl_retrnType == '1') {
                                    $status = "Cheque Return";
                                    $color = "blue";
                                }elseif ($chequ_cncl_retrnType == '2') { 
                                    $status = "Cheque Cancel";
                                    $color = "darkmagenta";
                                } else {
                                    $status = "";
                                    $color = "black";
                                }
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td style="color:<?= $color ?>"><b><i><?php echo $status; ?></i></b></td>
                                    <td><b><i><?php echo $remarks; ?></i></b></td>
                                    <td colspan="2"><?php echo $action_by;?></td>
                                    <td><?php echo $updated_on; ?></td>
                                    <td colspan="2"><?php echo $messageall; ?></td>
                                    <td colspan="2">
                                        <?php 
                                        if (!empty($atach_img)) {
                                            $images = explode(',', $atach_img);
                                            $count = 1;
                                            foreach ($images as $img) {
                                                $img = trim($img); 
                                                if ($img !== '') {
                                                    echo "{$count} - <a href='" . SITE_URL . "/basic/finance/cheque_Processing/mng_chqCncl_Rtrn/cheq_retrn_cancl_attach/{$img}' target='_blank'>{$img}</a><br>";
                                                    $count++;
                                                }
                                            }
                                        } else {
                                            echo "";
                                        }
                                        ?>
                                    </td>
                                    <td colspan="2"><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                </tr>
                                <?php
                                $i++;
                            }
                            ?>
                            
                        </tbody>
                    </table>
                </td>
            </tr>
            <?php
        }else{
            $resultapp = mysqli_query($con,"SELECT x.*,y.`fullname` FROM chq_issueentry_acpt_history x LEFT JOIN mstr_emp y ON y.`id`=x.`created_by` WHERE x.`chq_issueEntyID`='$id' ORDER BY x.id DESC");
            if($resultapp->num_rows > 0){
                ?>
                <tr>
                    <td colspan="12">
                        <table border="1" cellpadding="2" cellspacing="2" width="100%" style="border-collapse: collapse;font-family: Arial;">
                            <thead>
                                <tr><th colspan="12">Acceptance Trail</th></tr>
                                <tr class="bg-dark">
                                    <th style="width: 73px;">Sl.NO</th>
                                    <th>Status</th>
                                    <th>Action By</th>
                                    <th>Created Date</th>
                                    <th colspan="2">Remark</th>
                                    <th colspan="2">Message</th>
                                    <th colspan="2">Attachment</th>
                                    <th colspan="2">IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1; 
                                while ($row = mysqli_fetch_object($resultapp)) {
                                    $action_by    = $row->fullname;
                                    $chq_acpt_type= $row->chq_acpt_type;
                                    $remark       = $row->remark;
                                    $message_all  = $row->messageall;
                                    $atach_img    = $row->atach_img;
                                    $created_on   = ($row->created_on != '') ? date('d-m-Y H:i:s', strtotime($row->created_on)) : '';
                                    if ($chq_acpt_type == '1') {
                                        $status = "Issued";
                                        $color = "Green";
                                    }else if ($chq_acpt_type == '2') {
                                        $status = "Accepted";
                                        $color = "blue";
                                    }elseif ($chq_acpt_type == '3') { 
                                        $status = "Re-issued";
                                        $color = "darkmagenta";
                                    } else {
                                        $status = "";
                                        $color = "black";
                                    }

                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td style="color:<?= $color ?>"><b><i><?php echo $status; ?></i></b></td>
                                        <td><?php echo $action_by;?></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td colspan="2"><?php echo $remark; ?></td>
                                        <td colspan="2"><?php echo $message_all; ?></td>
                                        <td colspan="2">
                                            <a href="<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqAcceptance/cheque_acpt_attachmt/<?php echo $atach_img; ?>" target="_blank"><?php echo $atach_img; ?></a>
                                        </td>
                                        <td colspan="2"><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                    </tr>
                                    <?php
                                    $i++;
                                }
                                ?>
                                
                            </tbody>
                        </table>
                    </td>
                </tr>
                <?php
            }
        }
        ?>
    </table>
        
     <?php
    ///=========convert no. to words==========///

    function AmountInWords($amount){

        $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;

        // Check if there is any number after decimal

        $amt_hundred = null;

        $count_length = strlen($num);

        $x = 0;

        $string = array();

        $change_words = array(0 => '', 1 => 'One', 2 => 'Two',

         3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',

         7 => 'Seven', 8 => 'Eight', 9 => 'Nine',

         10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',

         13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',

         16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',

         19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',

         40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',

         70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');

        $here_digits = array('', 'Hundred','Thousand','Lakh', 'Crore');

        while( $x < $count_length ) 

        {

            $get_divider = ($x == 2) ? 10 : 100;

            $amount = floor($num % $get_divider);

            $num = floor($num / $get_divider);

            $x += $get_divider == 10 ? 1 : 2;

            if ($amount) 

            {

              $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;

              $amt_hundred = ($counter == 1 && $string[0]) ? '  ' : null;

              $string [] = ($amount < 21) ? $change_words[$amount].' '. $here_digits[$counter]. $add_plural.' 

               '.$amt_hundred:$change_words[floor($amount / 10) * 10].' '.$change_words[$amount % 10]. ' 

               '.$here_digits[$counter].$add_plural.' '.$amt_hundred;

            }

            else $string[] = null;

        }

        $implode_to_Rupees = implode('', array_reverse($string));

        $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 

           " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';

        return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;

    }
    ///=======convert no. to words=========///
    ?>


             