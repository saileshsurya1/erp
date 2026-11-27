<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');  // Workflow Notification
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
    require_once('../../../new_header.php');
    date_default_timezone_set("Asia/Calcutta"); //- for time zone 

    //======================================================================================
    # Module Name: Finance Module
    # Page Name  : view_chqCncl_Retrn.php
    # About Page : This page is used for Cheque Active and Paid Details.
    # Creation By: Puja Verma
    # Creation Date: 12-05-2025
    # Modification By: puja Verma
    # Modification Date: 
    # Linked Page(s): view_chqCncl_Retrn_pdf.php,view_chqCncl_Retrn_excel.php
    # Database Tables: chqissueentry, fin_payment_entry_chq, fin_payment_entry, chq_rqentry, fin_bankname, hr_department, mstr_emp, chq_bkno_list, prj_organisation,prj_supplier,chq_issueentry_acpt_history etc
    //======================================================================================

?>
    <title> View Active and Paid Cheque Details : Suryam Group</title>
<?php
    $menulink_url = 'finance/cheque_Processing/mng_chqCncl_Rtrn/cheque_cnclRtrn_Apvr_List.php';
    $menuid       = getMenuById($con,$menulink_url);// provide menu id
    $sessionid    = $_SESSION['ERP_SESS_ID'];
    $enteredbyNm  = $_SESSION['ERP_SESS_FULLNAME'];  //- session id  Name
    $current_date = date("Y-m-d H:i:s");
    $ip_address   = $_SERVER['REMOTE_ADDR']; //-ip address

    $referrer     = basename($_SERVER['HTTP_REFERER']); 
    $pdate        = date('Y-m-d');

    $id           = $_GET['id'];
    $view         = $_GET['view'];
    
    //------------Retrive all data------------
    $query = mysqli_query($con, "SELECT x.*,x.organisation AS orgId,y.`chquniqnm`,z.`bankname`,a.`dept_name`, m.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno,o.organisation, CASE WHEN x.prps_typ = 0 THEN x.party_other_nm WHEN x.prps_typ = '1' THEN s.supplier_name WHEN x.prps_typ = '8' THEN v.vendor_name ELSE '' END AS party_name, d.accnum, CASE WHEN x.prj_id != 0 THEN prj.pname ELSE ''  END AS project_name, CASE WHEN x.subprj_id != 0 THEN sp.spname ELSE ''  END AS subproject_name, mstremp.fullname AS cncl_rtrn_raisedbyNm FROM `chqissueentry` x 
                LEFT JOIN `fin_payment_entry_chq` q ON x.id = q.chqno 
                LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id 
                INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                INNER JOIN `mstr_emp` m ON x.`created_by`=m.`id` 
                INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` 
                LEFT JOIN `prj_organisation` o ON x.`organisation`=o.`id` 
                LEFT JOIN `prj_supplier` s ON x.party_rl_nm = s.id AND s.status = '1' 
                LEFT JOIN prj_vendor v ON x.party_rl_nm = v.id
                LEFT JOIN `fin_bank` d ON x.`bnkacountno`=d.`id`
                LEFT JOIN `prj_project` prj ON x.`prj_id`=prj.`id` 
                LEFT JOIN `prj_subproject` sp ON x.`subprj_id`=sp.`id`
                LEFT JOIN `mstr_emp` mstremp ON (x.`cncl_rtrn_raisedby`=mstremp.`id` AND x.`cncl_rtrn_raisedby`!='0')
                WHERE x.`status`='1' AND x.id= '$id' " );

    $fetch = mysqli_fetch_object($query);
    $main_id       = $fetch->id;
    $chqRequniqnm  = $fetch->chquniqnm;
    $no_ofchq      = $fetch->no_ofchq;
    $amount        = $fetch->amount;
    $orgId         = $fetch->orgId;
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
    $createdNam1   = $fetch->fullname;
    $crdt          = $fetch->created_on;
    $created_on    = ($crdt != '') ? date('d-m-Y H:i:s', strtotime($crdt)) : '';
    $created_by    = $fetch->created_by;
    $createdNam    = getAllemployeedetails($con, $created_by);
    $approvestatus = $fetch->approvestatus;
    $stage_no      = $fetch->stage_no;

    $recvdstatus   = $fetch->recvdstatus;
    $rcvdbyID      = $fetch->rcvdby;
    $chq_issueById = $fetch->chq_issueById;
    $recvd_Date    = ($fetch->recvd_Date != '') ? date('d-m-Y H:i:s', strtotime($fetch->recvd_Date)) : '';

    $pay_approval_stat        = $fetch->pay_approval_stat;

    //--cheque retuen or cancle approve
    $canclRetrn_aproval_stats = $fetch->canclRetrn_aproval_stats;  
    $canclRetrn_stage_no      = $fetch->canclRetrn_stage_no;  //- stage no of return/cancel 
    $chq_cncl_rtrn_typeReq    = $fetch->chq_cncl_rtrn_typeReq;  //- 1-Return/Cancel Type Request, 0 or null- not requested

    //-cheque return aur cancle type  1-Return Type Request, 2- Cancel Type Request
    $chequ_cncl_retrnType     = $fetch->chequ_cncl_retrnType;
    $cncl_rtrn_raisedby       = $fetch->cncl_rtrn_raisedby; //-cancel return raised by id
    $cncl_rtrn_raisedbyNm     = $fetch->cncl_rtrn_raisedbyNm; //-cancel return raised by name 
    $cncl_rtrn_raisedDt       = ($fetch->cncl_rtrn_raisedDt != '') ? date('d-m-Y H:i:s', strtotime($fetch->cncl_rtrn_raisedDt)) : '';
    $deptid                   = getdeptid($con, $cncl_rtrn_raisedby); //- department id 
    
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
        $receive        = "Not Given";
        $IssuedByNm     = "Not Given";
        $acptanceStatus = "Not Given";
    }
    
?>
<?php
    //--Add  Cheque Receiver
    if(isset($_POST['revcadd'])){
        //--1-Return Type Request, 2- Cancel Type Request
        $chequ_cncl_retrnType     = mysqli_real_escape_string($con, $_POST['chequ_cncl_retrnType']);
        $messageall               = mysqli_real_escape_string($con, $_POST['messageall']);
        $chq_cncl_rtrn_typeReq    = '1'; // 1-Return/Cancel Type Request
        $canclRetrn_aproval_stats = '0';
        $canclRetrn_stage_no      = '0';
        $canclRetrn_aprovBy       = '0';
        $remarks                  = 'Request Raised';
        
        $updatesql=mysqli_query($con,"UPDATE `chqissueentry`  SET `cncl_rtrn_raisedby`='$sessionid',`cncl_rtrn_raisedDt`='$current_date',`chq_cncl_rtrn_typeReq`='$chq_cncl_rtrn_typeReq',`chequ_cncl_retrnType`='$chequ_cncl_retrnType',`canclRetrn_aproval_stats` = '$canclRetrn_aproval_stats', `canclRetrn_stage_no`='$canclRetrn_stage_no',`canclRetrn_aprovBy`='$canclRetrn_aprovBy' WHERE `id`='$id'");
        
        $uploaded_images = [];

        if (!empty($_FILES['atach_img']['name'][0])) {
            foreach ($_FILES['atach_img']['name'] as $key => $name) {
                $tmp_name = $_FILES['atach_img']['tmp_name'][$key];
                $bnkfile = pathinfo($name, PATHINFO_FILENAME);
                $bnkext  = pathinfo($name, PATHINFO_EXTENSION);
                $filename = $bnkfile . '-' . time() . '-' . $key . '.' . $bnkext;

                $upload_dir = 'cheq_retrn_cancl_attach/';
                $destination = $upload_dir . $filename;

                if (move_uploaded_file($tmp_name, $destination)) {
                    $uploaded_images[] = $filename;
                }
            }
        }
        $atach_img = implode(',', $uploaded_images);
        
        $sqlAdd = mysqli_query($con, "INSERT INTO `chq_issue_cnclrtrn_history`(`chq_issue_id`, `chequ_cncl_retrnType`, `aprvr_status`, `aprvr_id`, `messageall`, `updated_on`, `history_stage_no`, `remarks`, `ip_address`, `atach_img`) VALUES ('$id','$chequ_cncl_retrnType','$canclRetrn_aproval_stats','$sessionid','$messageall','$current_date','$canclRetrn_stage_no','$remarks','$ip_address','$atach_img')");

        //--notification---
        $deptid2            = getdeptid($con, $sessionid); //- department id 
        $histrytable       = "chq_issue_cnclrtrn_history"; //- history table 
        $history_fornid    = "chq_issue_id";
        $histry_act_status = 'aprvr_status'; //= history table where aproval_status status store
        $stagenocol        = "history_stage_no"; //- history table stage no
        $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id
        //echo $deptid2; exit;
        $employeeid = getapprover($con, $menuid, $canclRetrn_stage_no, $canclRetrn_aproval_stats, $prj_id, $subprj_id, $deptid2, $amount,$sessionid,$histrytable,$history_fornid,$id,$histry_act_status,$stagenocol,$histry_apvlid,$orgId);
        $approver_ids = explode(',', $employeeid);

        $notificationmsg ="Cheque no. ". $no_ofchq . "  having bank account no." . $accnum. "(" . $bankname . ") of Rs. " . $amount . " is  Raised By " . $_SESSION['ERP_SESS_FULLNAME'] ." pending for approval from Your Side";
            
        foreach ($approver_ids as $approver_id) {
            saveNotice($con, $id, "Cheque Active", $no_ofchq, $menulink_url, $amount, $notificationmsg, $approver_id, $sessionid, $current_date);
        }
        if($updatesql){
            echo "<script>alert('Cheque Status Update Successfully.');window.location.replace('active_chq_Req_List.php');</script>";

        }else{
            $msg="Failed to Insert;";
            echo "Error: " . mysqli_error($con); // Output error for debugging
            echo "<script>alert('Data Failed to Update.');window.location.replace('view_chqCncl_Retrn.php?id=$id&view=addata');</script>";
        }

    }
?>
    <style>
        /* Highlight the input fields that have errors */
        .error {
            border: 2px solid red;
        }

        /* Style the error message */
        .error-message {
            color: red;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 text-center"><b>View Cheque Details</b>
                        <span class="pull-right list_icon">
                            <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-2x fa-duotone fa-square-left"></i></a>
                        </span>
                    </h4>
                </div> 
            </div> 
            <div class="row">   
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="panel-body p-2">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="get_excelpdf(1)" id="datapdfformat" title="" data-original-title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="get_excelpdf(2)" title="" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </div>
                            </div>
                            <h5 class="fw-bolder border-bottom" style="color:rgb(185, 14, 98);">Basic:</h5>
                        </div>
                        
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Date : </label>
                                    <?php echo $entrydate; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Entered By :</label>
                                    <?php echo $createdNam; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Cheque Number : </label>
                                    <?php echo $no_ofchq; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Request Number :</label>
                                    <?php echo $chqRequniqnm; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Department :</label>
                                    <?php echo $dept_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Cheque Type : </label>
                                    <?php echo $chqtypDetail; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Purpose :</label>
                                    <?php echo $purpose_dtls;?>
                                </div>
                            </div>
                            
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Other Purpose if any :</label>
                                    <?php if($fetch->prps_other_nm!='' ){ echo $fetch->prps_other_nm; } ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Party Name :</label>
                                    <?php
                                    echo $party_name;
                                    // if($fetch->prps_typ==0){
                                    //     echo $fetch->party_other_nm;
                                    // }else{
                                    //     $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                    //     $res = mysqli_query($con, $sql);
                                    //     $fthsplr = mysqli_fetch_object($res);
                                    //     $suplrnm=$fthsplr->supplier_name;
                                    //     echo $suplrnm;
                                    // }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> Organisation : </label>
                                    <?php echo $organisation; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> Project : </label>
                                    <?php echo $project_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label> Sub Project : </label>
                                    <?php echo $subproject_name; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Issuing Bank :</label>
                                    <?php echo $bankname; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Bank A/C No:</label>
                                    <?php echo $accnum; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Cheque Request Amount :</label>
                                    <b><?php echo $fetch->chqrqamnt; ?></b>
                                    <b style="color:red;">(<?php echo AmountInWords($fetch->chqrqamnt);?> Only)</b>
                                </div>
                            </div>
                            
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Previous Cheque Amount :</label>
                                    <b><?php echo (round($fetch->prvchqisuamnt)); ?></b>
                                    <b style="color:red;">(<?php echo AmountInWords(round($fetch->prvchqisuamnt));?> Only)</b>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Amount :</label>
                                    <b><?php echo (round($amount)); ?></b>
                                    <b style="color:red;">(<?php echo AmountInWords(round($amount));?> Only)</b>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Issuing Date : </label>
                                    <?php echo $issuedate; ?>
                                </div>
                            </div>
                            
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Valid From : </label>
                                    <?php echo $validfrom; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Valid Upto :</label>
                                    <?php echo $validcolorDtls; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Cheque status: </label>
                                    <?php echo $chequeStatus;?>
                                        
                                </div>
                            </div>
                            
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Issued By: </label>
                                    <?php echo $IssuedByNm; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Received Status: </label>
                                    <?php echo $receive; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Issued / Received Date: </label>
                                    <?php echo $recvd_Date; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="form-group">
                                    <label>Acceptance Status: </label>
                                    <?php echo $acptanceStatus; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Cheque Entry Attachment: </label>
                                    <ul>
                                        <?php
                                        $img_data = mysqli_query($con,"SELECT id,attach_img FROM `chq_entry_imgdtls` WHERE `chqenty_id` = '$fetch->id'");
                                        $i = 1;
                                        if(mysqli_num_rows($img_data)>0){
                                            while ($fetch_data = mysqli_fetch_object($img_data)){
                                                if($fetch_data->attach_img!=''){ 
                                                    ?>
                                                    <li>
                                                        <a data-toggle="modal" data-target="#fstapvlExampleModal<?php echo $fetch_data->id;?>"> <?php echo $fetch_data->attach_img; ?></a>
                                                    </li>
                                                    <!-- Modal start-->
                                                    <div class="modal fade" id="fstapvlExampleModal<?php echo $fetch_data->id;?>" tabindex="-1" role="dialog">
                                                        <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                                </button>
                                                                <h5 class="modal-title"><b style="text-align: center;">Attachment</b></h5>
                                                            </div>
                                                            <div class="modal-body">
                                                                <embed src="<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqSigning/cheque_enty_attachmt/<?php echo $fetch_data->attach_img; ?>" style="width:500px; height:500px;">
                                                                <a href="<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/mng_chqSigning/cheque_enty_attachmt/<?php echo $fetch_data->attach_img; ?>" download>Download</a> 
                                                                <!--<a href="dwnload_filecheque.php?download_file=<?php echo $fetch_data->attach_img; ?>">Download</a> -->
                                                            </div>
                                                            <div class="modal-footer">
                                                                <input type="button" id="btnClosePopup" value="Close" class="btn btn-danger" data-dismiss="modal">
                                                            </div>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    <!-- Modal end-->
                                                    <?php 
                                                    $i++;
                                        
                                                }
                                            } 
                                        }
                                        ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!---- Add Cheque Return or cancel Start----->
                        <?php
                        if($view =='addata'){
                            if(in_array($recvdstatus, ['0', '1'])){
                                $chequ_cncl_retrnType     = '2'; //- cancel request
                                $chequ_cncl_retrnTypeNm   = 'Cheque Cancel';
                                $chequ_cncl_retrnType_hed = 'Cheque Cancel Request Status';
                                $btn                      = 'Cancel';
                                $btn_color                = 'danger';
                            }else if($recvdstatus=='2'){
                                $chequ_cncl_retrnType     = '1'; //- Return request
                                $chequ_cncl_retrnTypeNm   = 'Cheque Return';
                                $chequ_cncl_retrnType_hed = 'Cheque Return Request Status';
                                $btn                      = 'Return';
                                $btn_color                = 'info';
                            }else{
                                $chequ_cncl_retrnType     = ' '; 
                                $chequ_cncl_retrnType_hed = '';
                                $btn                      = '';
                                $btn_color                = 'dark';
                            }
                            ?>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <h5 class="fw-bolder border-bottom" style="color:rgb(185, 14, 98);"><?php echo $chequ_cncl_retrnType_hed; ?> :</h5> 
                                
                            </div>
                            <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data" onsubmit="return validateForm();">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">Request Type :</label>  
                                            <input type="text" class="form-control" name="chequ_cncl_retrnTypeNm" id="chequ_cncl_retrnTypeNm" value="<?php echo $chequ_cncl_retrnTypeNm;?>" readonly>
                                            <input type="hidden" name="chequ_cncl_retrnType" id="chequ_cncl_retrnType" value="<?php echo $chequ_cncl_retrnType;?>">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="img_attch">Attachment</label>
                                            <input type="file" name="atach_img[]" id="atach_img" class="form-control" multiple autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="form-group">
                                            <label for="messageall">Message</label>
                                            <textarea name="messageall" id="messageall" class="form-control" rows="2" placeholder="Mention Details Here..."></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <input type="submit" name="revcadd" id="revcadd" value="<?php echo $btn;?>" class="btn btn-<?php echo $btn_color;?> mr-2" style="float: right; margin-right: 20px;" >
                                </div> 
                            </form>
                            <?php
                            
                        }
                        ?>
                        <!---- Add Cheque Return or cancel End------->
                        <!---- Trail Start------->
                        <?php
                        $resultapp = mysqli_query($con,"SELECT x.*,y.`fullname` FROM chq_issue_cnclrtrn_history x LEFT JOIN mstr_emp y ON y.`id`=x.`aprvr_id` WHERE x.`chq_issue_id`='$id' ORDER BY x.id DESC");
                        if($resultapp->num_rows > 0){
                            ?>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2">
                                <div class="panel panel-default">
                                    <div class="panel-heading bg-dark">
                                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i>Cheque Return/Cancel Trail:</h5>
                                    </div>
                                    <!-- /.panel-heading -->
                                    <div class="panel-body">
                                        <div class="table-responsive" style="max-height:230px">
                                            <table class="table table-striped table-bordered table-hover" style="overflow-x:auto;">
                                                <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                                    <tr class="bg-success">
                                                        <th style="width: 73px;">Sl.NO</th>
                                                        <th>Type Request</th>
                                                        <th>Status</th>
                                                        <th>Action By</th>
                                                        <th>Created Date</th>
                                                        <th>Message</th>
                                                        <th>Attachment</th>
                                                        <th>IP Address</th>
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
                                                            <td><?php echo $action_by;?></td>
                                                            <td><?php echo $updated_on; ?></td>
                                                            <td><?php echo $messageall; ?></td>
                                                            <td>
                                                                <?php 
                                                                if (!empty($atach_img)) {
                                                                    $images = explode(',', $atach_img);
                                                                    $count = 1;
                                                                    foreach ($images as $img) {
                                                                        $img = trim($img); 
                                                                        if ($img !== '') {
                                                                            echo "{$count} - <a href='cheq_retrn_cancl_attach/{$img}' download>{$img}</a><br>";
                                                                            $count++;
                                                                        }
                                                                    }
                                                                } else {
                                                                    echo "";
                                                                }
                                                                ?>
                                                            </td>
                                                            <td><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
                                                        </tr>
                                                        <?php
                                                        $i++;
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        } 
                        ?>
                        <!-----Trail End--------->
                    </div>
                    <!-- /.panel -->
                </div>
                <!--// Body Ends Here -->
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../../new_footer.php'); ?>
    
    <script>
        function get_excelpdf(option){
            //alert(option);
            var id= "<?php echo $id;?>";
            if(option ==1){
                var viewAll = 'viewAll';
                window.location.replace("view_chqCncl_Retrn_pdf.php?action=" + viewAll + "&id=" + id );
            }if(option ==2){
                var viewAll = 'viewAll';
                window.location.replace("view_chqCncl_Retrn_excel.php?action=" + viewAll + "&id=" + id );
            }  
        }
    </script>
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
    <script>

        $(document).ready(function(){
            $("#revcadd").click(function(){
                validateForm();
            });
        });

        // Form Validation new
        function validateForm(){
            clearErrors();
            const chequ_cncl_retrnTypeNmD     = document.getElementById('chequ_cncl_retrnTypeNm').value;
            const atach_imgD                  = document.getElementById('atach_img').value;
            const messageallD                 = document.getElementById('messageall').value;

            // Validation rules
            if (chequ_cncl_retrnTypeNmD === '') {
                setError('chequ_cncl_retrnTypeNm', 'Request Type is required');
                return false;
            }
            if (atach_imgD === '') {
                setError('atach_img', 'Attachment is required');
                return false;
            }
           
            if (messageallD === '') {
                setError('messageall', 'Message is required');
                return false;;
            }
            
        }

        function setError(id, message) {
            const element = document.getElementById(id);
            //element.classList.add('error');

            // Create or update the error message element
            let errorElement = element.nextElementSibling;
            if (!errorElement || !errorElement.classList.contains('error-message')) {
                errorElement = document.createElement('span');
                errorElement.classList.add('error-message');
                //element.parentNode.insertBefore(errorElement, element.nextSibling);
                element.parentNode.appendChild(errorElement, element.nextSibling);
            }
            errorElement.innerHTML = message;

            // Hide error after 15 seconds
            setTimeout(function() {
                errorElement.innerHTML = '';
            }, 6000);
        }
        function clearErrors() {
            const elements = document.querySelectorAll('.error');
            elements.forEach(function(element) {
                element.classList.remove('error');
            });

            const errorMessages = document.querySelectorAll('.error-message');
            errorMessages.forEach(function(errorMessage) {
                errorMessage.remove();
            });
        }

        // Email validation function
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        // Phone validation function
        function validatePhone(phone) {
            const re = /^\d{10,15}$/; // Allow digits between 10 to 15
            return re.test(phone);
        }
        </script>