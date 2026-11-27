<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');  // Workflow Notification
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
    require_once('../../../new_header.php');
    require_once('comn_function.php');
    date_default_timezone_set("Asia/Calcutta"); //- for time zone 

    //======================================================================================
    # Module Name: Finance Module
    # Page Name  : cheque_pending_For_Issue_List.php
    # About Page : This page is used for Pending for issue Cheque Details.
    # Creation By: Puja Verma
    # Creation Date: 20-03-2024
    # Modification By: puja Verma
    # Modification Date: 
    # Linked Page(s): view_chequeEntry_excel.php,view_chequeEntry_pdf.php
    # Database Tables: chqissueentry, fin_payment_entry_chq, fin_payment_entry, chq_rqentry, fin_bankname, hr_department, mstr_emp, chq_bkno_list, prj_organisation,prj_supplier,chq_issueentry_acpt_history etc
    //======================================================================================

?>
    <title> View Cheque Acceptance Details : Suryam Group</title>
<?php
    $menulink_url = 'finance/cheque_Processing/mng_chqAcceptance/cheque_pending_for_Acpt_List.php';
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
    //$query = mysqli_query($con, "SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,d.accnum,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno LEFT JOIN fin_payment_entry p ON p.id=q.payent_id INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`=b.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` INNER JOIN `fin_bank` d ON x.`bnkacountno`=d.`id` WHERE x.`status`='1' AND x.id= '$id' ");
    $query = mysqli_query($con, "SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, m.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno,o.organisation, CASE WHEN x.prps_typ = 0 THEN x.party_other_nm WHEN x.prps_typ = '1' THEN s.supplier_name WHEN x.prps_typ = '8' THEN v.vendor_name ELSE '' END AS party_name, d.accnum, CASE WHEN x.prj_id != 0 THEN prj.pname ELSE ''  END AS project_name, CASE WHEN x.subprj_id != 0 THEN sp.spname ELSE ''  END AS subproject_name FROM `chqissueentry` x 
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
<?php
    //--Add  Cheque Receiver
    if(isset($_POST['revcadd'])){
        $recvdby       = mysqli_real_escape_string($con, $_POST['recvdby']);
        $messageall    = mysqli_real_escape_string($con, $_POST['messageall']);
        $chq_acpt_type = mysqli_real_escape_string($con, $_POST['chq_acpt_type']);

        $qry           = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id` = '$recvdby'");
        $fetch         = mysqli_fetch_object($qry);
        $issuebyNme    = $fetch->fullname;
        if ($chq_acpt_type =='1'){
            $remark = " Cheque Issue To " . $issuebyNme;
        }
        if ($chq_acpt_type =='3'){
            $getqry   = mysqli_query($con, "SELECT `rcvdby` FROM `chqissueentry` WHERE `id`='$id' ");
            $ftch_qry = mysqli_fetch_object($getqry);

            if($ftch_qry->rcvdby == $recvdby){
                $remark   = " Cheque Re-issue To " . $issuebyNme;
            }else{
                //$changeIssueEmp  = getEmpByName($con, $ftch_qry->rcvdby);
                $qry1           = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id` = '$ftch_qry->rcvdby'");
                $fetch1         = mysqli_fetch_object($qry1);
                $changeIssueEmp = $fetch1->fullname;
                $remark         =  $changeIssueEmp . " Cheque Re-issue To " . $issuebyNme ;
            }
             
        }
        $updatesql=mysqli_query($con,"UPDATE `chqissueentry`  SET `rcvdby` = '$recvdby', `chq_issueById`='$sessionid', `recvdstatus`='1',`recvd_Date`='$current_date' WHERE `id`='$id'");
        
        if($_FILES['atach_img']['name'] !='' && !empty($_FILES['atach_img']['name'])){

            $bnkfile = pathinfo($_FILES['atach_img']['name'], PATHINFO_FILENAME); // Returns Filename without extention
            $bnkext = pathinfo($_FILES['atach_img']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
            $atach_img = $bnkfile.'-'.time().'.'.$bnkext;
            move_uploaded_file($_FILES["atach_img"]["tmp_name"], 'cheque_acpt_attachmt/'.$atach_img);
        }  else{
            $atach_img="";
        }
        $sqlAdd = mysqli_query($con, "INSERT INTO `chq_issueentry_acpt_history`(`chq_issueEntyID`, `chq_acpt_type`, `chq_recvdby`, `messageall`, `atach_img`, `remark`, `created_by`, `created_on`, `ip_address`) VALUES ('$id','$chq_acpt_type','$recvdby','$messageall','$atach_img','$remark', '$sessionid', '$current_date','$ip_address')");

        //--notification---
        $notificationmsg = "Cheque no. ". $no_ofchq. " having bank account no.". $accnum. "(". $bankname .") of Rs.". $amount ." Assigned By".$_SESSION['ERP_SESS_FULLNAME'];

        saveNotice($con, $id, "Cheque Acceptance", $no_ofchq, $menulink_url, $amount, $notificationmsg, $recvdby, $sessionid, $current_date);
        if($updatesql){
            echo "<script>alert('Update Cheque Receiver Status Successfully.');window.location.replace('cheque_pending_For_Issue_List.php?tab_list=live_tab');</script>";

        }else{
            $msg="Failed to Insert;";
            echo "Error: " . mysqli_error($con); // Output error for debugging
            echo "<script>alert('Data Failed to Update.');window.location.replace('view_cheque_pending_For_Issue.php?id=$id&view=addata');</script>";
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
                    <h4 class="alert-success p-3 text-center"><b>View Cheque Acceptance Details</b>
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
                            <h5 class="fw-bolder border-bottom" style="color:rgb(52, 211, 232);">Basic:</h5>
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
                                    <label>Attachment: </label>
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
                        <!---- Add Receiver Person Start----->
                        <?php
                        if($view =='addata'){
                            /* if ($approvestatus == '1' && in_array($chequ_cncl_retrnType, ['0', '']) && ($chqtyp == '1' || (!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate))) && $sessionid == $created_by){ */
                            //-------------------demo--------------------
                            if ($approvestatus == '1' && in_array($chequ_cncl_retrnType, ['0', '']) && $sessionid == $created_by){
                            //-----------------------------------------
                                ?>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <h5 class="fw-bolder border-bottom" style="color:rgb(52, 211, 232);"><?php if($rcvdbyID!=0){ echo "Update"; }else{ echo "Add"; } ?> Cheque Receiver Status:</h5> 
                                    
                                </div>
                                <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data" onsubmit="return validateForm();">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="ltr_ctg_nm">Received By :</label>  
                                                <select id="recvdby" name="recvdby" class="form-control select2">
                                                    <?php
                                                        $chq_acpt_type = ($rcvdbyID != 0) ? '3' : '1';
                                                        echo getEmployeeselectOption_All_Details($con, $rcvdbyID);
                                                        /*$reqnoqry=mysqli_query($con,"SELECT id, fullname FROM `mstr_emp` WHERE `status`='1'");
                                                        if(mysqli_num_rows($reqnoqry) > 0){
                                                            echo "<option value=''>--Select Received By--</option>";
                                                            while($data=mysqli_fetch_object($reqnoqry)){
                                                                $selected = ($rcvdbyID != 0 && $rcvdbyID == $data->id) ? 'selected' : '';
                                                       
                                                                echo "<option value='".$data->id."' $selected>".$data->fullname."</option>";  
                                                            }  
                                                        }else{
                                                            echo "<option value=''>No Records Found</option>";
                                                        }*/ 
                                                    ?>
                                                </select>
                                                <input type="hidden" name="chq_acpt_type" id="chq_acpt_type" value="<?php echo $chq_acpt_type;?>">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="img_attch">Attachment</label>
                                                <input type="file" name="atach_img" id="atach_img" class="form-control" autocomplete="off" >
                                                <!--<input type="file" name="atach_img" id="atach_img" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png">
                                                <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>-->
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="messageall">Message</label>
                                                <textarea name="messageall" id="messageall" class="form-control" rows="2" placeholder="Mention Details Here..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <input type="submit" name="revcadd" id="revcadd" value="<?php echo ($rcvdbyID != 0) ? 'UPDATE' : 'ADD';?>" class="btn btn-success mr-2" style="float: right; margin-right: 20px;" >
                                    </div> 
                                </form>
                                <?php
                            }
                        }
                        ?>
                        <!---- Add Receiver Person End------->
                        <!---- Trail Start------->
                        <?php
                        $resultapp = mysqli_query($con,"SELECT x.*,y.`fullname` FROM chq_issueentry_acpt_history x LEFT JOIN mstr_emp y ON y.`id`=x.`created_by` WHERE x.`chq_issueEntyID`='$id' ORDER BY x.id DESC");
                        if($resultapp->num_rows > 0){
                            ?>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2">
                                <div class="panel panel-default">
                                    <div class="panel-heading bg-dark">
                                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i>Acceptance Trail:</h5>
                                    </div>
                                    <!-- /.panel-heading -->
                                    <div class="panel-body">
                                        <div class="table-responsive" style="max-height:230px">
                                            <table class="table table-striped table-bordered table-hover" style="overflow-x:auto;">
                                                <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                                    <tr class="bg-success">
                                                        <th style="width: 73px;">Sl.NO</th>
                                                        <th>Status</th>
                                                        <th>Action By</th>
                                                        <th>Created Date</th>
                                                        <th>Remark</th>
                                                        <th>Message</th>
                                                        <th>Attachment</th>
                                                        <th>IP Address</th>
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
                                                            <td><?php echo $remark; ?></td>
                                                            <td><?php echo $message_all; ?></td>
                                                            <td><a href="cheque_acpt_attachmt/<?php echo $atach_img; ?>" download><?php echo $atach_img; ?></a></td>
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
                window.location.replace("view_cheque_pending_For_Issue_pdf.php?action=" + viewAll + "&id=" + id );
            }if(option ==2){
                var viewAll = 'viewAll';
                window.location.replace("view_cheque_pending_For_Issue_excel.php?action=" + viewAll + "&id=" + id );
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
            const recvdbyD     = document.getElementById('recvdby').value;
            const atach_imgD   = document.getElementById('atach_img').value;
            const messageallD  = document.getElementById('messageall').value;

            // Validation rules
            if (recvdbyD === '') {
                setError('recvdby', 'Received By is required');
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