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
    # About Page : This page is used for Cheque Return and Cancel Details.
    # Creation By: Puja Verma
    # Creation Date: 14-05-2025
    # Modification By: puja Verma
    # Modification Date: 
    # Linked Page(s): view_chqCncl_Retrn_pdf.php,view_chqCncl_Retrn_excel.php
    # Database Tables: chqissueentry, fin_payment_entry_chq, fin_payment_entry, chq_rqentry, fin_bankname, hr_department, mstr_emp, chq_bkno_list, prj_organisation,prj_supplier,chq_issueentry_acpt_history etc
    //======================================================================================

?>
    <title> View Cheque Details : Suryam Group</title>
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
                        <!-------- Approval Section start ---------->
                        <?php
                        if(in_array($recvdstatus, ['0', '1'])){
                            $chequ_cncl_retrnType     = '2'; //- cancel request
                            $chequ_cncl_retrnType_hed = 'Cheque Cancel Request Status';
                        }else if($recvdstatus=='2'){
                            $chequ_cncl_retrnType     = '1'; //- Return request
                            $chequ_cncl_retrnType_hed = 'Cheque Return Request Status';
                        }else{
                            $chequ_cncl_retrnType     = ''; 
                            $chequ_cncl_retrnType_hed = '';
                        }
                        //- status with
                        $histrytable          = "chq_issue_cnclrtrn_history"; //- history table 
                        $history_fornid       = "chq_issue_id";
                        //$maintbl_id         = $_GET['id']; // - main table id
                        $histry_apvlid        = "aprvr_id"; //= history table approve_status by id
                        $histry_act_status    = 'aprvr_status'; //= history table where approve_status status store
                        $histry_remrk         = "remarks"; //history table 
                        $stageColumnHistory   = "history_stage_no"; //- history table stage no
                        
                        $request_amount       = $amount;
                        $approver_dtls = checkbutton($con, $menuid, $canclRetrn_stage_no, $canclRetrn_aproval_stats, $prj_id, $subprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $id, $histry_apvlid, $histry_act_status, $cncl_rtrn_raisedby, $stageColumnHistory,$orgId);

                        $approver = explode(",", $approver_dtls);
                        //print_r($approver);
                        $cntapprvrs = count($approver);
                        if ($canclRetrn_aproval_stats == 1) {
                            $appr_code = "post";
                        }else{
                            $appr_code = "during";
                        }

                        $approver_query = mysqli_query($con,"SELECT `aprvr_id` FROM chq_issue_cnclrtrn_history WHERE chq_issue_id = '$id' AND aprvr_status = '4' ORDER BY `updated_on` DESC LIMIT 1");
                        $cheqEnty_approver = mysqli_fetch_object($approver_query);
                        $approved_by = $cheqEnty_approver->aprvr_id;
                        
                        $qry = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name");

                        $tab_query = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
                        ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                            <div class="panel panel-default">
                                <?php if (in_array($sessionid, $approver) && ($canclRetrn_aproval_stats == 0 || $canclRetrn_aproval_stats == 2 || $canclRetrn_aproval_stats == 4 )) { ?>
                                <div class="panel-heading clearfix p-1 bg-dark">
                                    <div class="pull-left">

                                        <div class="nav nav-pills">
                                            <?php  while ($fetch = mysqli_fetch_array($qry)) { 
                                                if( $canclRetrn_aproval_stats != 4 && $fetch['name']!="Release" && $fetch['name']!="Recheck"){
                                                    
                                            ?>

                                            <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                            <?php }else if($fetch['name']=="Release" && $canclRetrn_aproval_stats == 4 && $approved_by == $sessionid){ ?>
                                            <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                            <?php
                                        }}?>

                                        </div>
                                    </div>
                                </div>
                                <div class="panel-body p-1">
                                    <div class="tab-content p-0">
                                        <?php
                                        $qry2 = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name");
                                        while ($fetch1 = mysqli_fetch_array($qry2)) { 
                                            
                                        ?>

                                        <div class="tab-pane fade <?php if($act_rels != '') {echo $act_rels;}else{$act_rels == '';}?>"
                                            id="tab_<?php echo $fetch1['name']; ?>">
                                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                                id="submit<?php echo $fetch1['name']; ?>Form">
                                                <div class="row">
                                                    <?php if ($fetch1['name'] == "Hold" ) { ?>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="form-group">
                                                            <label>Hold Days</label>
                                                            <input type="number" class="form-control" name="hold_days"
                                                                id="hold_days">
                                                            <div class="error-message" id="hold_days_error"
                                                                style="color: red; display: none;">Please enter a valid number
                                                                of days.</div>
                                                        </div>
                                                    </div>
                                                    <?php } 
                                                    if($fetch['name'] != "Release"){
                                                    
                                                    $act_rels="";   
                                                    } ?>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <div class="form-group">
                                                                <label for="cancel_rf">
                                                                    <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                                        Reason</h5>
                                                                </label>

                                                                <textarea class="form-control"
                                                                    name="<?php echo $fetch1['name']; ?>"
                                                                    id="<?php echo $fetch1['name']; ?>" rows="3"
                                                                    style="resize: none;" required=""
                                                                    placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                                <div class="error-message"
                                                                    id="<?php echo $fetch1['name']; ?>_error"
                                                                    style="color: red; display: none;">Please enter a message.
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                        <input type="hidden" value="<?php echo $id;?>" name="mainId"
                                                            id="mainId">
                                                        <input type="hidden" name="menuid" value="<?= $menuid; ?>"
                                                            id="menuid">
                                                        <input type="hidden" name="request_amount" value="<?= $request_amount; ?>"
                                                            id="request_amount">
                                                        <input type="hidden" name="aprvl_status" value="<?= $canclRetrn_aproval_stats; ?>"
                                                            id="aprvl_status">
                                                        <input type="hidden" name="created_id" value="<?= $cncl_rtrn_raisedby; ?>"
                                                            id="created_id">
                                                        <input type="hidden" name="stage_no" value="<?= $canclRetrn_stage_no; ?>"
                                                            id="stage_no">
                                                        <input type="hidden" name="prj_id" value="<?= $prj_id; ?>"
                                                            id="prj_id">
                                                        <input type="hidden" name="subprj_id" value="<?= $subprj_id; ?>"
                                                            id="subprj_id">
                                                        <input type="hidden" name="chequ_cncl_retrnType" id="chequ_cncl_retrnType" value="<?php echo $chequ_cncl_retrnType;?>">

                                                        <?php while ($fetch_button = mysqli_fetch_array($tab_query)){
                                                                $button_active = $fetch_button['name'];
                                                            } ?>
                                                        <input type="hidden" name="dynamic_button"
                                                            value="<?= $button_active; ?>" id="dynamic_button">
                                                        <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                            id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                            class="btn mr-2 mt-4"
                                                            onclick="tab_submit('<?php echo $fetch1['name']; ?>')" style="background-color: <?php echo $fetch1['color']; ?>;color:white">Submit
                                                        </button>

                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                        <?php }
                                            ?>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                        <!------------------- Approval Section end ----------->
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
        function tab_submit(tab_name) {
            var msg = $('#' + tab_name).val();
            var errorDiv = $('#' + tab_name + '_error');
            var rejform = $('#submit' + tab_name + 'Form');

            if (tab_name == "Hold") {
                var holdDays = $('#hold_days').val();

                if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <=
                    0) {
                    $('#hold_days').css("border", "2px solid #ec1313");
                    $('#hold_days').focus();
                    $('#hold_days_error').text(
                        "Please enter a valid number of days.").show();
                    return false;
                }
            }

            if (msg == '') {
                $('#' + tab_name).css("border",
                    "2px solid #ec1313");
                $('#' + tab_name).focus();
                errorDiv.text("Please enter a message.").show();
                return false;
            }

            $.ajax({
                url: "cheque_cnclRtrn_Approval_ajax.php",
                data: rejform.serialize() +
                    "&action=" + tab_name,
                type: 'POST',
                beforeSend: function() {
                    $('#loading').html(
                        '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                    );
                },
                success: function(data) {
                    if (data == 1) {
                        swal({
                            title: <?= json_encode($chequ_cncl_retrnType_hed) ?>  +  tab_name,
                            text: ' Successfully ' + tab_name  + ' ! ',
                            type: 'success',
                            confirmButtonColor: '#31b0d5'
                        }, function() {
                            //window.history.back();
                            <?php
                            if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                                echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                            } else {
                                echo 'window.location.href="cheque_cnclRtrn_Apvr_List.php";';
                            }
                            ?>
                        });
                    }else{
                        setTimeout(function() {
                            swal({
                                icon: "error",
                                title: "Oops...",
                                text: "Something went wrong in " + tab_name  + " Process ",
                            }, function() {
                                location.reload(); // this is your location reload.
                            });
                        }, 1000);

                    }
                }
            });


        }
    </script>