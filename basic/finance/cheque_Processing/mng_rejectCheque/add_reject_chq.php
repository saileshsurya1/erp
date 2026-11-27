<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');  // Workflow Notification
    include_once('../../../approvalmatrixfunction.php');
    require_once('../../../new_header.php');
    include_once("../../../erp_reports/all_activity/function.php");

    date_default_timezone_set("Asia/Calcutta"); //- for time zone
?> 
    <title><?php if(isset($_GET['id'])) { echo "Update Reject Cheque Details :"; } else { echo "Add Reject Cheque Details:" ;} ?> : Suryam Group</title>
<?php 
    $menulink_url = 'finance/cheque_Processing/mng_rejectCheque/reject_chq_Apvr_list.php';
    $menuid       = getMenuById($con,$menulink_url);// provide menu id
    $sessionid    = $_SESSION['ERP_SESS_ID'];

    $enteredbyNm  = $_SESSION['ERP_SESS_FULLNAME'];  //- session id  Name
    $current_date = date("Y-m-d H:i:s");
    $ip_address   = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid       = getdeptid($con,$sessionid); //- department id

    //---For 
    $module          = "Finance";
    $sub_module      = "Cheque Processing";
    $sub_sub_module  = "Reject Cheque Book";
    $sub_sub_module2 = "Add Reject Cheque Book";
   
    //--------- Add query ---------
    if(isset($_POST['rqstsbmt'])){
        $orgnm       = mysqli_real_escape_string($con, $_POST['orgnm']);  
        $issudt      = DateTime::createFromFormat('d/m/Y', $_POST['issudate']);
		$issudate    = $issudt->format('Y-m-d');
        $bankname    = mysqli_real_escape_string($con, $_POST['bankname']);
        $leaf_no     = mysqli_real_escape_string($con, $_POST['leaf_no']);
        $bank_acno   = mysqli_real_escape_string($con, $_POST['bank_acno']);
        $chqkno_1st  = mysqli_real_escape_string($con, $_POST['chqkno_1st']);
        $chqbk_no    = mysqli_real_escape_string($con, $_POST['chqbk_no']);
        $lstchqno    = mysqli_real_escape_string($con, $_POST['lstchqno']);
        $chq_no      = mysqli_real_escape_string($con, $_POST['chq_no']);
        $remark_msg  = mysqli_real_escape_string($con, $_POST['remark']);
        if($_FILES['atach_img']['name'] !='' && !empty($_FILES['atach_img']['name'])){

            $bnkfile = pathinfo($_FILES['atach_img']['name'], PATHINFO_FILENAME); // Returns Filename without extention
            $bnkext = pathinfo($_FILES['atach_img']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
            $atach_img = $bnkfile.'-'.time().'.'.$bnkext;
            move_uploaded_file($_FILES["atach_img"]["tmp_name"], 'cheq_reject_attachmt/'.$atach_img);
        }  else{
            $atach_img="";
        }

        $apvlstatus  = '0';
        $stage_no    = '0';
        $status      = '1';
        $aprovalby   = '0';

        $insertdt = mysqli_query($con,"INSERT INTO `chq_rejectdtls`(`orgnm`, `issudate`, `bankname`, `leaf_no`, `bank_acno`, `chqkno_1st`, `chqbk_no`, `lstchqno`, `chq_no`, `atach_img`, `rson_rejct`, `createdby`, `status`, `create_on`, `apvlstatus`, `stage_no`,`aprovalby`) VALUES ('$orgnm','$issudate','$bankname','$leaf_no','$bank_acno','$chqkno_1st','$chqbk_no','$lstchqno','$chq_no','$atach_img','$remark_msg','$sessionid','$status','$current_date','$apvlstatus','$stage_no','$aprovalby')");
        
        if ($insertdt) {
            $last_id   = mysqli_insert_id($con);
            //--update cheque book number list--
            $up_chqno = mysqli_query($con, "UPDATE `chq_bkno_list` SET `status`='5' WHERE `id`='$chq_no'");

            //--- history table insert----
            $remarks  = "Request Raised";

            $updthistory = mysqli_query($con,"INSERT INTO `chq_rejectdtls_history`(`chq_reject_id`, `approval_status`, `history_stage_no`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`,`group_id`) VALUES ('$last_id','$apvlstatus','$stage_no','$sessionid','$remark_msg','$current_date','$remarks','$ip_address','1')");

            //------ Notification -------
            $prj_id            = '';
            $subprj_id         = '';
            $req_amount        = '';
            $histrytable       = "chq_rejectdtls_history"; //- history table 
            $history_fornid    = "chq_reject_id";
            $histry_act_status = 'approval_status'; //= history table where aproval_status status store
            $stagenocol        = "history_stage_no"; //- history table stage no
            $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id

            $group_id_nm     = "group_id";  //- history table column name

            $where       = "$history_fornid = '$last_id' ORDER BY id DESC LIMIT 1";
            $group_id    = getDbResult($con, $group_id_nm, $histrytable, $where);
             
            //--Bank Name
            $getbnknmdtls = mysqli_query($con, "SELECT y.bankname FROM `fin_bank`x, `fin_bankname` y WHERE x.`orgname`='$orgnm' AND x.`nickname`=y.`id` AND x.`status`='1' AND x.`nickname`='$bankname' GROUP BY x.nickname ORDER BY x.nickname ASC");
            $rowbnknm = mysqli_fetch_object($getbnknmdtls);
            $bankName = $rowbnknm->bankname;
            //--Account Number
            $getaccnumb = mysqli_query($con,"SELECT id, `accnum` FROM `fin_bank` WHERE `orgname`='$orgnm' AND `nickname`='$bankname' AND `id`='$bank_acno'");
            $accNumber = $rowaccno->accnum;
            //--Bank Nmae
            $getchqno    = mysqli_query($con,"SELECT `id`,`no_ofchq` FROM `chq_bkno_list` WHERE `id`='$chq_no'");
            $rowgetchqno = mysqli_fetch_object($getchqno);
            $no_ofchq    = $rowgetchqno->no_ofchq;

            $employeeid = getapprover($con, $menuid, $stage_no, $apvlstatus, $prj_id, $subprj_id, $deptid, $req_amount,$sessionid,$histrytable,$history_fornid,$last_id,$histry_act_status,$stagenocol,$histry_apvlid,$orgnm,$group_id_nm,$group_id);
            $approver_ids = explode(',', $employeeid);

            $notificationmsg ="Cheque number ".$no_ofchq. " of ". $bankName. " A/C No. ". $accNumber ." Reject Cheque Request is  Raised By " . $_SESSION['ERP_SESS_FULLNAME'] ." pending for approval from Your Side";
                
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $last_id, "Reject Cheque Book", "", $menulink_url, $req_amount, $notificationmsg, $approver_id, $sessionid, $current_date);
            }

            $sts_dtls    = "Raised";
            $module_dtls = "finance/cheque_Processing/mng_rejectCheque/view_reject_chq.php?id=" . $last_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        }
        if($updthistory){
            echo "<script>alert('Reject Cheque Book Data Successfully Inserted.');window.location.replace('reject_chq_Req_list.php');</script>";
        }else{
            echo "Error: " . mysqli_error($con); // Output error for debugging
            echo "<script>alert('Reject Cheque Book Data Failed to Insert.');window.location.replace('add_reject_chq.php');</script>";
        }
    }
    //-----update query---------
    if(isset($_POST['updatasbmt'])) {
        /* echo "<pre>";
        print_r($_POST);
        die(); */ 
        $id          = $_GET['id'];
        $orgnm       = mysqli_real_escape_string($con, $_POST['orgnm']);  
        $issudt      = DateTime::createFromFormat('d/m/Y', $_POST['issudate']);
		$issudate    = $issudt->format('Y-m-d');
        $bankname    = mysqli_real_escape_string($con, $_POST['bankname']);
        $leaf_no     = mysqli_real_escape_string($con, $_POST['leaf_no']);
        $bank_acno   = mysqli_real_escape_string($con, $_POST['bank_acno']);
        $chqkno_1st  = mysqli_real_escape_string($con, $_POST['chqkno_1st']);
        $chqbk_no    = mysqli_real_escape_string($con, $_POST['chqbk_no']);
        $lstchqno    = mysqli_real_escape_string($con, $_POST['lstchqno']);
        $chq_no      = mysqli_real_escape_string($con, $_POST['chq_no']);
        $remark_msg  = mysqli_real_escape_string($con, $_POST['remark']);

        if($_POST['existing_img']!='' && $_FILES['atach_img']['name']== FALSE) {
            $atach_img = $_POST['existing_img']; // old value
        }
        else if($_FILES['atach_img']['name'] !='') {
            $bnkfile = pathinfo($_FILES['atach_img']['name'], PATHINFO_FILENAME); // Returns Filename without extention
            $bnkext = pathinfo($_FILES['atach_img']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
            $atach_img = $bnkfile.'-'.time().'.'.$bnkext;
            move_uploaded_file($_FILES["atach_img"]["tmp_name"], 'cheq_reject_attachmt/'.$atach_img);
        } else {
            $atach_img='';
        }

        $apvlstatus  = '0';
        $stage_no    = '0';
        $status      = '1';
        $aprovalby   = '0';
        
        //--Select cheque book number and update cheque book number list--
        $get_ChqN  = mysqli_query($con, "SELECT `chq_no` FROM `chq_rejectdtls` WHERE `id`='$id' ");
        $ftch_ChqN = mysqli_fetch_object($get_ChqN);

        $up_chqno_data = mysqli_query($con, "UPDATE `chq_bkno_list` SET `status`='1' WHERE `id`='$ftch_ChqN->chq_no'");

        $updatedt = mysqli_query($con, "UPDATE `chq_rejectdtls` SET `orgnm`='$orgnm', `issudate`='$issudate', `bankname`='$bankname', `leaf_no`='$leaf_no', `bank_acno`='$bank_acno', `chqkno_1st`='$chqkno_1st', `chqbk_no`='$chqbk_no', `lstchqno`='$lstchqno', `chq_no`='$chq_no', `atach_img`='$atach_img', `rson_rejct`='$remark_msg', `createdby`='$sessionid', `status`='$status', `create_on`='$current_date', `apvlstatus`='$apvlstatus', `stage_no`='$stage_no', `aprovalby`='$aprovalby' WHERE `id`='$id'");

        
        if ($updatedt) {
            //--update cheque book number list--
            $up_chqno = mysqli_query($con, "UPDATE `chq_bkno_list` SET `status`='5' WHERE `id`='$chq_no'");
            
            
            //--update history table after insert--
            $expnmsg_sql=  "UPDATE chq_rejectdtls_history SET approval_status ='94'  WHERE chq_reject_id = '".$id."'";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            
            $remarks  = "Request Updated";

            $updthistory = mysqli_query($con,"INSERT INTO `chq_rejectdtls_history`(`chq_reject_id`, `approval_status`, `history_stage_no`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`,`group_id`) VALUES ('$id','$apvlstatus','$stage_no','$sessionid','$remark_msg','$current_date','$remarks','$ip_address','1')");

            //------ Notification -------
            $prj_id            = '';
            $subprj_id         = '';
            $req_amount        = '';
            $histrytable       = "chq_rejectdtls_history"; //- history table 
            $history_fornid    = "chq_reject_id";
            $histry_act_status = 'approval_status'; //= history table where aproval_status status store
            $stagenocol        = "history_stage_no"; //- history table stage no
            $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id

            $group_id_nm     = "group_id";  //- history table column name

            $where       = "$history_fornid = '$id' ORDER BY id DESC LIMIT 1";
            $group_id    = getDbResult($con, $group_id_nm, $histrytable, $where);
             
            //--Bank Name
            $getbnknmdtls = mysqli_query($con, "SELECT y.bankname FROM `fin_bank`x, `fin_bankname` y WHERE x.`orgname`='$orgnm' AND x.`nickname`=y.`id` AND x.`status`='1' AND x.`nickname`='$bankname' GROUP BY x.nickname ORDER BY x.nickname ASC");
            $rowbnknm = mysqli_fetch_object($getbnknmdtls);
            $bankName = $rowbnknm->bankname;
            //--Account Number
            $getaccnumb = mysqli_query($con,"SELECT id, `accnum` FROM `fin_bank` WHERE `orgname`='$orgnm' AND `nickname`='$bankname' AND `id`='$bank_acno'");
            $accNumber = $rowaccno->accnum;
            //--Bank Nmae
            $getchqno    = mysqli_query($con,"SELECT `id`,`no_ofchq` FROM `chq_bkno_list` WHERE `id`='$chq_no'");
            $rowgetchqno = mysqli_fetch_object($getchqno);
            $no_ofchq    = $rowgetchqno->no_ofchq;

            $employeeid = getapprover($con, $menuid, $stage_no, $apvlstatus, $prj_id, $subprj_id, $deptid, $req_amount,$sessionid,$histrytable,$history_fornid,$id,$histry_act_status,$stagenocol,$histry_apvlid,$orgnm,$group_id_nm,$group_id);
            $approver_ids = explode(',', $employeeid);

            $notificationmsg ="Cheque number ".$no_ofchq. " of ". $bankName. " A/C No. ". $accNumber ." Reject Cheque Request is  Updated By " . $_SESSION['ERP_SESS_FULLNAME'] ." pending for approval from Your Side";
                
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $id, "Reject Cheque Book", "", $menulink_url, $req_amount, $notificationmsg, $approver_id, $sessionid, $current_date);
            }

            $sts_dtls    = "Update";
            $module_dtls = "finance/cheque_Processing/mng_rejectCheque/view_reject_chq.php?id=" . $id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        }
        if($updthistory){
            echo "<script>alert('Reject Cheque Book Data Successfully Updated.');window.location.replace('reject_chq_Req_list.php');</script>";
        }else{
            echo "Error: " . mysqli_error($con); // Output error for debugging
            echo "<script>alert('Reject Cheque Book Data Failed to Update.');window.location.replace('add_reject_chq.php?id=$id');</script>";
        }
    }
?>

<?php 
    //==============Retrieve All data===========
    $statusCondition = " AND `status`='1' ";
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $getdtls    = mysqli_query($con, "SELECT * FROM `chq_rejectdtls` WHERE id='$id'");
        $row        = mysqli_fetch_object($getdtls);
        $mainId     = $row->id;
        $orgId      = $row->orgnm;
        $banknmId   = $row->bankname;
        $bnkAcNo    = $row->bank_acno;
        $chqbk_no   = $row->chqbk_no;
        $chq_no     = $row->chq_no;
        $chqkno_1st = $row->chqkno_1st;
        $issudate   = ($row->issudate!='') ? date('d/m/Y', strtotime($row->issudate)) : '';
        $leaf_no    = $row->leaf_no;
        $lstchqno   = $row->lstchqno;

        $statusCondition = " AND (`status` = '1' OR (`status` = '5' AND `id` = '$chq_no')) ";
    } 

?>
    <style>
        /* Highlight the input fields that have errors */
        .error {
            border: 2px solid red;
        }
        .Asterisk{
            color: red;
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
                    <h4 class="alert-success p-3 text-center"><?php if(isset($_GET['id'])) { echo "Update Reject Cheque Details"; } else { echo "Add Reject Cheque Details " ;} ?>
                        <span class="float-right list_icon mt-1">
                            <a href="#" onclick="javascript:location.href = 'reject_chq_Req_list.php'"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                        </span>
                    </h4> 
                </div>    
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <?php if(isset($_GET['id'])) { $titleRefresh = "updating";}else{$titleRefresh = "entering";} ?>
                    <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while <?php echo $titleRefresh;?> Reject Cheque</span><br>
                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <form name="form" id="myForm" method="POST" class="forms-sample" enctype="multipart/form-data" onsubmit="return validateForm();" >
                                <fieldset>
                                    <legend><h5><b style="color:#04596f88;">Details:</b></h5></legend>
                                    <input type="hidden" name="hidnchqrjctid" id="hidnchqrjctid" value="<?php if(isset($_GET['id'])) { echo $mainId; } ?>">

                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="orgnm">Organisation<span class="Asterisk">*</span>:</label>
                                                <select name="orgnm" id="orgnm" class="form-control select2" onchange="load_bankdtls();">
                                                <?php 
                                                $sorg = mysqli_query($con,"SELECT `id`,`organisation` FROM `prj_organisation` WHERE `status`='1' AND id!='0' ORDER BY organisation ASC");
                                                $org_selected_id = isset($_GET['id']) ? $orgId : '';
                                                echo "<option value=''>-- Organisation --</option>";
                                                if($sorg->num_rows > 0){
                                                    while($ftchorg = $sorg->fetch_object()){
                                                        $idds   = $ftchorg->id;
                                                        $orgName = $ftchorg->organisation;
                                                        $selected = ($org_selected_id == $idds) ? "selected" : "";

                                                        echo "<option value='$idds' $selected>$orgName</option>";
                                                    }
                                                }else{
                                                    echo "<option value=''>No Record Found</option>";
                                                }
                                                ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="bankname">Bank Name<span class="Asterisk">*</span>:</label>
                                                <select id="bankname" name="bankname" class="form-control select2 banknm1" onchange="load_bankacno();">
                                                    <?php
                                                    $getbkId=mysqli_query($con, "SELECT x.`banknm` AS bnkId, y.bankname FROM `chq_bkentry`x LEFT JOIN `fin_bankname` y ON x.banknm=y.id WHERE `orgs`='$orgId' AND `apvl_status`='1' GROUP BY x.`banknm` ORDER BY y.`bankname` ASC");
                                                    $banknm_selected_id = isset($_GET['id']) ? $banknmId : '';

                                                    echo "<option value=''>--Select Bank--</option>";
                                                    if($getbkId->num_rows > 0){
                                                        while($row1=$getbkId->fetch_object()){
                                                            $bnkId     = $row1->bnkId;
                                                            $bankname  = $row1->bankname;
                                                            $selected  = ($banknm_selected_id == $bnkId) ? "selected" : "";
                                                            echo "<option value='$bnkId' $selected>$bankname</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div> 
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="bank_acno">Bank A/C Number<span class="Asterisk">*</span> :</label>
                                                <select id="bank_acno" name="bank_acno" class="form-control select2" onchange="load_chqbkno();">
                                                    <?php
                                                    $getbkAcN=mysqli_query($con, "SELECT x.bankacno, y.`accnum` FROM `chq_bkentry` x LEFT JOIN `fin_bank` y ON x.`bankacno`=y.`id` WHERE x.`orgs`='$orgId' AND x.`banknm`='$banknmId' AND x.`apvl_status`='1' GROUP BY x.`bankacno`");
                                                    $bankacno_selected_id = isset($_GET['id']) ? $bnkAcNo : '';

                                                    echo "<option value=''>--Select Bank A/C No.--</option>";
                                                    if($getbkAcN->num_rows > 0){
                                                        while($row1=$getbkAcN->fetch_object()){
                                                            $bnkacNoId = $row1->bankacno;
                                                            $accnum    = $row1->accnum;
                                                            $selected  = ($bankacno_selected_id == $bnkacNoId) ? "selected" : "";  
                                                            echo "<option value='$bnkacNoId' $selected>$accnum</option>";
                                                        }
                                                    }
                                                    ?>  
                                                </select>
                                            </div>
                                        </div>        
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="chqbk_no">Cheque Book Number<span class="Asterisk">*</span>:</label>
                                                <select id="chqbk_no" name="chqbk_no" class="form-control select2" onchange="chqbkno_acrdingdtls();">
                                                    <?php
                                                    $getchqbkN=mysqli_query($con, "SELECT `id`,`chkbk_no` FROM `chq_bkentry` WHERE `bankacno`='$bnkAcNo' AND `apvl_status`='1'");
                                                    $chqbkNo_selected_id = isset($_GET['id']) ? $chqbk_no : '';

                                                    echo "<option value=''>--Select Cheque Book Number--</option>";
                                                    if($getchqbkN->num_rows > 0){
                                                        while($row1=$getchqbkN->fetch_object()){
                                                            $ids       = $row1->id;
                                                            $chkbk_no  = $row1->chkbk_no;
                                                            $selected  = ($chqbkNo_selected_id == $ids) ? "selected" : "";  
                                                            echo "<option value='$ids' $selected>$chkbk_no</option>";
                                                        }
                                                    }
                                                    ?>  
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="chq_no">Cheque Number<span class="Asterisk">*</span>:</label>
                                                <select id="chq_no" name="chq_no" class="form-control select2" >
                                                    <?php
                                                    $getchqN=mysqli_query($con, "SELECT `id`,`no_ofchq` FROM `chq_bkno_list` WHERE `chqbkenty_id`='$chqbk_no' $statusCondition ");
                                                    $chqNo_selected_id = isset($_GET['id']) ? $chq_no : '';

                                                    echo "<option value=''>--Select Cheque Number--</option>";
                                                    if($getchqN->num_rows > 0){
                                                        while($row1=$getchqN->fetch_object()){
                                                            $ids       = $row1->id;
                                                            $no_ofchq  = $row1->no_ofchq;
                                                            $selected  = ($chqNo_selected_id == $ids) ? "selected" : "";  
                                                            echo "<option value='$ids' $selected>$no_ofchq</option>";
                                                        }
                                                    }
                                                    ?>  
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group mb-1">
                                                <label for="issudate">Date Of Issue<span class="Asterisk">*</span>:</label>
                                                <div class="input-group issudt1">
                                                    <input type="text" name="issudate" class="form-control" id="issudate" placeholder="Date Of Issue" value="<?php if(isset($_GET['id'])) { echo $issudate; } ?>" readonly>                    
                                                    <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="leaf_no">Number Of Leafs<span class="Asterisk">*</span>:</label>
                                                <input type="text" name="leaf_no" id="leaf_no" class="form-control key numbers" placeholder="Enter Number Of Leafs Here" autocomplete="off" maxlength="3" value="<?php if(isset($_GET['id'])) { echo $leaf_no;}?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="chqkno_1st">1st Cheque Number<span class="Asterisk">*</span> :</label>
                                                <input type="text" name="chqkno_1st" id="chqkno_1st" class="form-control key numbers" placeholder="Enter 1st Cheque Number Here" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $chqkno_1st;}?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="lstchqno">Last Cheque Number<span class="Asterisk">*</span>:</label>
                                                <input type="text" name="lstchqno" id="lstchqno" class="form-control" placeholder="Enter Last Cheque Number Here" autocomplete="off" readonly="readonly" value="<?php if(isset($_GET['id'])) { echo $lstchqno;}?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="img_attch">Attachment</label>
                                                <input type="file" name="atach_img" id="atach_img" class="form-control" autocomplete="off">
                                                <?php 
                                                if(isset($_GET['id'])){ 
                                                    $supported_img = array(
                                                        'gif','jpeg','jpg','png'
                                                    );
                                                    $img_file_name = $row->atach_img;
                                                    $ext = strtolower(pathinfo($img_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                                    if (in_array($ext, $supported_img)) {
                                                        echo '<div class="form-group mb-0"><a href="cheq_reject_attachmt/' . $row->atach_img . '" download>
                                                        <img src="cheq_reject_attachmt/' . $row->atach_img . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></a>
                                                        </div>';
                                                    }else {
                                                        echo '<div class="form-group mb-0"><a href="cheq_reject_attachmt/' . $row->atach_img . '" download>
                                                        <img src="pdf_or_excel.png" width="100" height="100" style="margin:0px"> </a>
                                                        </div>';
                                                    }
                                                    ?>
                                                    <input type="hidden" name="existing_img" value="<?php echo $row->atach_img; ?>">
                                                    <?php 
                                                } 
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="remark">Message<span class="Asterisk">*</span></label>
                                                <textarea name="remark" id="remark" class="form-control" rows="2" placeholder="Enter Message"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                                <div class="col-lg-12">
                                    <?php 
                                    if(isset($_GET['id'])) { 
                                        $buttonNm = "updatasbmt"; 
                                        $buttonVal = "UPDATE";
                                    } else {
                                        $buttonNm = "rqstsbmt"; 
                                        $buttonVal = "INSERT";
                                    } 
                                    ?>
                                    <input type="submit" name="<?php echo $buttonNm ;?>" id="rqstsbmt" value="<?php echo $buttonVal;?>" class="btn btn-success mr-2" style="float:right;">
                                </div> 
                            </form>
                        </div> 
                    </div> 
                </div> 
            </div>
            <!-- /.row -->
        </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../../new_footer.php'); ?>
    
    <script>
        //--Get Bank Details
        function load_bankdtls(){
            var orgnm = $('#orgnm').val();
            if(orgnm!=''){
                $.ajax({
                    url : 'Get_rejctbanknmdetails.php',
                    data : {orgnm:orgnm},
                    type : 'POST',
                    success:function(data){
                        $('#bankname').html(data).trigger('change');
                        $('#bank_acno').html('<option value="">--Select Bank A/C No.--</option>').trigger('change');
                        $('#chqbk_no').html('<option value="">--Select Cheque Book Number--</option>').trigger('change');
                        $('#chq_no').html('<option value="">--Select Cheque Number--</option>');
                        $('#issudate').val('');
                        $('#leaf_no').val('');
                        $('#chqkno_1st').val('');
                        $('#lstchqno').val('');
                    }
                });
            }else{
                $('#bankname').html('<option value="">--Select Bank--</option>').trigger('change');
                $('#bank_acno').html('<option value="">--Select Bank A/C No.--</option>').trigger('change');
                $('#chqbk_no').html('<option value="">--Select Cheque Book Number--</option>').trigger('change');
                $('#chq_no').html('<option value="">--Select Cheque Number--</option>');
                $('#issudate').val('');
                $('#leaf_no').val('');
                $('#chqkno_1st').val('');
                $('#lstchqno').val('');
            }
        }
        //---Get Account No.
        function load_bankacno(){
            var banknm_id = $('#bankname').val();
            var orgid = $('#orgnm').val();
            if(banknm_id!='' && orgid!=''){
                $.ajax({
                    url  : 'Get_rejctbankacdetails.php',
                    data : {banknm_id:banknm_id,orgid:orgid},
                    type : 'POST',
                    success:function(data){
                        $('#bank_acno').html(data).trigger('change');
                        $('#chqbk_no').html('<option value="">--Select Cheque Book Number--</option>').trigger('change');
                        $('#chq_no').html('<option value="">--Select Cheque Number--</option>');
                        $('#issudate').val('');
                        $('#leaf_no').val('');
                        $('#chqkno_1st').val('');
                        $('#lstchqno').val('');
                    }
                });
            } else{
                $('#bank_acno').html('<option value="">--Select Bank A/C No.--</option>').trigger('change');
                $('#chqbk_no').html('<option value="">--Select Cheque Book Number--</option>').trigger('change');
                $('#chq_no').html('<option value="">--Select Cheque Number--</option>');
                $('#issudate').val('');
                $('#leaf_no').val('');
                $('#chqkno_1st').val('');
                $('#lstchqno').val('');
            }
        }
        //---Get Cheque Book Number
        function load_chqbkno(){
            var bank_acno = $('#bank_acno').val();
            if(bank_acno!=''){
                $.ajax({
                    url : 'Get_rejctchqbk_nodetail.php',
                    data : {bank_acno:bank_acno},
                    type : 'POST',
                    success:function(data){
                        $('#chqbk_no').html(data).trigger('change');
                        $('#chq_no').html('<option value="">--Select Cheque Number--</option>');
                        $('#issudate').val('');
                        $('#leaf_no').val('');
                        $('#chqkno_1st').val('');
                        $('#lstchqno').val('');
                    }
                });
            }else{
                $('#chqbk_no').html('<option value="">--Select Cheque Book Number--</option>').trigger('change');
                $('#chq_no').html('<option value="">--Select Cheque Number--</option>');
                $('#issudate').val('');
                $('#leaf_no').val('');
                $('#chqkno_1st').val('');
                $('#lstchqno').val('');
            }
        }
        //---Get Cheque Number related all details
        function chqbkno_acrdingdtls(){
            var chqbk_no_id = $('#chqbk_no').val();
            if(chqbk_no_id!=''){
                $.ajax({
                    url  : 'Get_chqbkno_acrdingdtls.php',
                    data : {chqbk_no_id:chqbk_no_id},
                    type : 'POST',
                    dataType : 'JSON',
                    success:function(resp){
                        $('#issudate').val(resp.issudate);
                        $('#leaf_no').val(resp.leaf_no);
                        $('#chqkno_1st').val(resp.chqkno_1st);
                        $('#lstchqno').val(resp.lstchqno);
                        $('#chq_no').html(resp.chq_no);
                    
                    }
                });
            } else{
                $('#issudate').val('');
                $('#leaf_no').val('');
                $('#chqkno_1st').val('');
                $('#lstchqno').val('');
                $('#chq_no').html('<option value="">--Select Cheque Number--</option>');
            }
        }
      </script>
    <!-------Validattion start---->
    <script>

        $(document).ready(function(){
            $("#rqstsbmt").click(function(){
                validateForm();
            });
        });

        // Form Validation new
        function validateForm(){
            clearErrors();
            const orgnmD       = document.getElementById('orgnm').value;
            const banknameD    = document.getElementById('bankname').value;
            const bank_acnoD   = document.getElementById('bank_acno').value;
            const chqbk_noD    = document.getElementById('chqbk_no').value;
            const chq_noD      = document.getElementById('chq_no').value;
            const issudateD    = document.getElementById('issudate').value;
            const leaf_noD     = document.getElementById('leaf_no').value;
            const chqkno_1stD  = document.getElementById('chqkno_1st').value;
            const lstchqnoD    = document.getElementById('lstchqno').value;
            //const atach_imgD   = document.getElementById('atach_img').value;
            const remarkD      = document.getElementById('remark').value;
            
            const atachFileInput   = document.getElementById('atach_img');
            const hasExistingImage = document.querySelector('[name="existing_img"]') !== null;
	        	
            
            
            // Validation rules
            if (orgnmD === '') {
                setError('orgnm', 'Organisation Name is required');
                return false;
            }
            if (banknameD === '') {
                setError('bankname', 'Bank Name is required');
                return false;
            }
            if (bank_acnoD === '') {
                setError('bank_acno', 'Bank A/C Number is required');
                return false;
            }
            if (chqbk_noD === '') {
                setError('chqbk_no', 'Cheque Book Number is required');
                return false;
            }
            if (chq_noD === '') {
                setError('chq_no', 'Cheque Number is required');
                return false;
            }
            if (issudateD === '') {
                setError('issudate', 'Date Of Issue is required');
                return false;
            }
            if (leaf_noD === '') {
                setError('leaf_no', 'Number Of Leafs is required');
                return false;
            }
            if (chqkno_1stD === '') {
                setError('chqkno_1st', '1st Cheque Number is required');
                return false;
            }
            if (lstchqnoD === '') {
                setError('lstchqno', 'Last Cheque Number is required');
                return false;
            }
            /* if (atach_imgD === '') {
                setError('atach_img', 'Attachment is required');
                return false;
            } */
            /*if (atach_imgD === '' && !document.querySelector('[name="existing_img"]')) {
                return setError('atach_img', 'Attachment is required');
            }*/
            if (atachFileInput.files.length === 0 && !hasExistingImage) {
                setError('atach_img', 'Attachment is required');
                return false;
            }
            if (remarkD === '') {
                setError('remark', 'Message Field is required');
                return false;
            }
            return true;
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

        function setErrorDynamic(element, message) {
            //element.classList.add('error');

            // Create or update the error message element
            let errorElement = element.nextElementSibling;
            if (!errorElement || !errorElement.classList.contains('error-message')) {
                errorElement = document.createElement('span');
                errorElement.classList.add('error-message');
                element.parentNode.appendChild(errorElement, element.nextSibling);
                //element.parentNode.insertBefore(errorElement, element.nextSibling);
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
    </script>
    <!-------Validattion end---->   
    <script>
        $(document).ready(function(){
            $('.numbers').each(function(){
                $(this).keyup(function(){
                    this.value = this.value.replace(/[^0-9 ]/g,'');
                });
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            $(window).keydown(function(event){
                if(event.keyCode == 13) {
                    event.preventDefault(); // Disable the " Entry " key
                    return false;               
                }
            });
        });
    </script> 
    <script>
        $('.issudt1').datetimepicker({
            allowInputToggle: true,
            showClose: true,
            showClear: true,
            showTodayButton: true,
            format:'DD/MM/YYYY',
            icons: {
                time:'fa-sharp fa-solid fa-alarm-clock',
                date:'fa-duotone fa-trash-can',
                up:'fa fa-chevron-up',
                down:'fa fa-chevron-down',
                previous:'fa fa-chevron-left',
                next:'fa fa-chevron-right',
                today:'fa fa-chevron-up',
                clear:'fa fa-trash',
                close:'fa fa-close'
            },
        });
    </script>
   

  