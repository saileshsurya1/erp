<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');  // Workflow Notification
    include_once('../../../approvalmatrixfunction.php');
    require_once('../../../new_header.php');
    include_once("../../../erp_reports/all_activity/function.php");

    date_default_timezone_set("Asia/Calcutta"); //- for time zone
?> 
    <title><?php if(isset($_GET['id'])) { echo "Update Cheque Book Entry Details :"; } else { echo "Add Cheque Book Entry Details:" ;} ?> : Suryam Group</title>
<?php 
    $menulink_url = 'finance/cheque_Processing/mng_chqBookEntry/cheq_bkentry_apvr_list.php';
    $menuid       = getMenuById($con,$menulink_url);// provide menu id
    $sessionid    = $_SESSION['ERP_SESS_ID'];

    $enteredbyNm  = $_SESSION['ERP_SESS_FULLNAME'];  //- session id  Name
    $current_date = date("Y-m-d H:i:s");
    $ip_address   = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid       = getdeptid($con,$sessionid); //- department id

    //---For 
    $module          = "Finance";
    $sub_module      = "Cheque Processing";
    $sub_sub_module  = "Cheque Book";
    $sub_sub_module2 = "Add Cheque Book Entry";
   
    //--------- Add query ---------
    if(isset($_POST['rqstsbmt'])){
        $orgs        = mysqli_real_escape_string($con, $_POST['orgs']);  
        $issudate    = DateTime::createFromFormat('d/m/Y', $_POST['issudt']);
		$issudt      = $issudate->format('Y-m-d');
        $banknm      = mysqli_real_escape_string($con, $_POST['banknm']);
        $no_of_leaf  = mysqli_real_escape_string($con, $_POST['no_of_leaf']);
        $bankacno    = mysqli_real_escape_string($con, $_POST['bankacno']);
        $fst_chqkno  = mysqli_real_escape_string($con, $_POST['fst_chqkno']);
        $chkbk_no    = mysqli_real_escape_string($con, $_POST['chkbk_no']);
        $lst_chkbkno = mysqli_real_escape_string($con, $_POST['lst_chkbkno']);
        $remark_msg  = mysqli_real_escape_string($con, $_POST['remark']);
        $apvl_status = '0';
        $stage_no    = '0';
        $status      = '1';

        $insertdt = mysqli_query($con,"INSERT INTO `chq_bkentry`(`orgs`, `issudt`, `banknm`, `no_of_leaf`, `bankacno`, `fst_chqkno`, `chkbk_no`, `lst_chkbkno`, `status`, `createdby`, `created_on`,`apvl_status`,`stage_no`) VALUES ('$orgs', '$issudt', '$banknm', '$no_of_leaf', '$bankacno', '$fst_chqkno', '$chkbk_no', '$lst_chkbkno', '$status', '$sessionid', '$current_date','$apvl_status','$stage_no')");

        if ($insertdt) {
            $last_id   = mysqli_insert_id($con);

            for($j=$fst_chqkno; $j<=$lst_chkbkno; $j++){

                $insertdt1 = mysqli_query($con,"INSERT INTO `chq_bkno_list`(`chqbkenty_id`, `no_ofchq`, `status`, `create_date`) VALUES ('$last_id', '$j', '0', '$created_on')");
            }
        }
        if ($insertdt1) {
            //--- history table insert----
            $remarks  = "Request Raised";

            $updthistory = mysqli_query($con,"INSERT INTO `chq_bkentry_history`(`chq_bkentry_id`, `approval_status`, `history_stage_no`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`,`group_id`) VALUES ('$last_id','$apvl_status','$stage_no','$sessionid','$remark_msg','$current_date','$remarks','$ip_address','1')");

            //------ Notification -------
            $prj_id            = '';
            $subprj_id         = '';
            $req_amount        = '';
            $histrytable       = "chq_bkentry_history"; //- history table 
            $history_fornid    = "chq_bkentry_id";
            $histry_act_status = 'approval_status'; //= history table where aproval_status status store
            $stagenocol        = "history_stage_no"; //- history table stage no
            $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id

            $group_id_nm     = "group_id";  //- history table column name

            $where       = "$history_fornid = '$last_id' ORDER BY id DESC LIMIT 1";
            $group_id    = getDbResult($con, $group_id_nm, $histrytable, $where);
             
            //--Bank Name
            $getbnknmdtls = mysqli_query($con, "SELECT y.bankname FROM `fin_bank`x, `fin_bankname` y WHERE x.`orgname`='$orgs' AND x.`nickname`=y.`id` AND x.`status`='1' AND x.`nickname`='$banknm' GROUP BY x.nickname ORDER BY x.nickname ASC");
            $rowbnknm = mysqli_fetch_object($getbnknmdtls);
            $bankName = $rowbnknm->bankname;

            $getaccnumb = mysqli_query($con,"SELECT id, `accnum` FROM `fin_bank` WHERE `orgname`='$orgs' AND `nickname`='$banknm' AND `id`='$bankacno'");
            $rowaccno   = mysqli_fetch_object($getaccnumb);
            $accNumber  = $rowaccno->accnum;

            $employeeid = getapprover($con, $menuid, $stage_no, $apvl_status, $prj_id, $subprj_id, $deptid, $req_amount,$sessionid,$histrytable,$history_fornid,$last_id,$histry_act_status,$stagenocol,$histry_apvlid,$orgs,$group_id_nm,$group_id);
            $approver_ids = explode(',', $employeeid);

            $notificationmsg ="New cheque book of ". $bankName . "  having bank Account No." . $accNumber. " is  Raised By " . $_SESSION['ERP_SESS_FULLNAME'] ." pending for approval from Your Side";
                
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $last_id, "Cheque Book Entry", "", $menulink_url, $req_amount, $notificationmsg, $approver_id, $sessionid, $current_date);
            }

            $sts_dtls    = "Raised";
            $module_dtls = "finance/cheque_Processing/mng_chqBookEntry/view_cheque_BookEntry.php?id=" . $last_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        }
        if($updthistory){
            echo "<script>alert('Cheque Book Data Successfully Inserted.');window.location.replace('cheq_bkentry_list.php');</script>";
        }else{
            echo "Error: " . mysqli_error($con); // Output error for debugging
            echo "<script>alert('Cheque Book Data Failed to Insert.');window.location.replace('chq_bkentry_add.php');</script>";
        }
    }
    //-----update query---------
    if(isset($_POST['updatasbmt'])) {
        /* echo "<pre>";
        print_r($_POST);
        die(); */ 
        $id            = $_GET['id'];
        $orgs        = mysqli_real_escape_string($con, $_POST['orgs']);  
        $issudate    = DateTime::createFromFormat('d/m/Y', $_POST['issudt']);
		$issudt      = $issudate->format('Y-m-d');
        $banknm      = mysqli_real_escape_string($con, $_POST['banknm']);
        $no_of_leaf  = mysqli_real_escape_string($con, $_POST['no_of_leaf']);
        $bankacno    = mysqli_real_escape_string($con, $_POST['bankacno']);
        $fst_chqkno  = mysqli_real_escape_string($con, $_POST['fst_chqkno']);
        $chkbk_no    = mysqli_real_escape_string($con, $_POST['chkbk_no']);
        $lst_chkbkno = mysqli_real_escape_string($con, $_POST['lst_chkbkno']);
        $remark_msg  = mysqli_real_escape_string($con, $_POST['remark']);
        $apvl_status = '0';
        $stage_no    = '0';
        $status      = '1';
        $aprovl_by   = '0';
       
        //$insertdt = mysqli_query($con,"INSERT INTO `chq_bkentry`(`orgs`, `issudt`, `banknm`, `no_of_leaf`, `bankacno`, `fst_chqkno`, `chkbk_no`, `lst_chkbkno`, `status`, `createdby`, `created_on`,`apvl_status`,`stage_no`) VALUES ('$orgs', '$issudt', '$banknm', '$no_of_leaf', '$bankacno', '$fst_chqkno', '$chkbk_no', '$lst_chkbkno', '$status', '$sessionid', '$current_date','$apvl_status','$stage_no')");

        $insertdt = mysqli_query($con,"UPDATE `chq_bkentry` SET `orgs`='$orgs',`issudt`='$issudt',`banknm`='$banknm',`no_of_leaf`='$no_of_leaf',`bankacno`='$bankacno',`fst_chqkno`='$fst_chqkno',`chkbk_no`='$chkbk_no',`lst_chkbkno`='$lst_chkbkno',`status`='$status',`createdby`='$sessionid',`created_on`='$current_date',`apvl_status`='$apvl_status',`stage_no`='$stage_no',`aprovl_by`='$aprovl_by' WHERE `id`='$id' ");

        if ($insertdt) {
            $del = mysqli_query($con, "DELETE FROM `chq_bkno_list` WHERE `chqbkenty_id`='$id'");

            for($j=$fst_chqkno; $j<=$lst_chkbkno; $j++){

                $insertdt1 = mysqli_query($con,"INSERT INTO `chq_bkno_list`(`chqbkenty_id`, `no_ofchq`, `status`, `create_date`) VALUES ('$id', '$j', '0', '$created_on')");
            }
        }
        if ($insertdt1) {
            
            //--update history table after insert--
            $expnmsg_sql=  "UPDATE chq_bkentry_history SET approval_status ='94'  WHERE chq_bkentry_id = '".$id."'";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
            
            $remarks  = "Request Updated";

            $updthistory = mysqli_query($con,"INSERT INTO `chq_bkentry_history`(`chq_bkentry_id`, `approval_status`, `history_stage_no`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`,`group_id`) VALUES ('$id','$apvl_status','$stage_no','$sessionid','$remark_msg','$current_date','$remarks','$ip_address','1')");

            //------ Notification -------
            $prj_id            = '';
            $subprj_id         = '';
            $req_amount        = '';
            $histrytable       = "chq_bkentry_history"; //- history table 
            $history_fornid    = "chq_bkentry_id";
            $histry_act_status = 'approval_status'; //= history table where aproval_status status store
            $stagenocol        = "history_stage_no"; //- history table stage no
            $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id

            $group_id_nm     = "group_id";  //- history table column name

            $where       = "$history_fornid = '$id' ORDER BY id DESC LIMIT 1";
            $group_id    = getDbResult($con, $group_id_nm, $histrytable, $where);
             
            //--Bank Name
            $getbnknmdtls = mysqli_query($con, "SELECT y.bankname FROM `fin_bank`x, `fin_bankname` y WHERE x.`orgname`='$orgs' AND x.`nickname`=y.`id` AND x.`status`='1' AND x.`nickname`='$banknm' GROUP BY x.nickname ORDER BY x.nickname ASC");
            $rowbnknm = mysqli_fetch_object($getbnknmdtls);
            $bankName = $rowbnknm->bankname;

            $getaccnumb = mysqli_query($con,"SELECT id, `accnum` FROM `fin_bank` WHERE `orgname`='$orgs' AND `nickname`='$banknm' AND `id`='$bankacno'");
            $accNumber = $rowaccno->accnum;

            $employeeid = getapprover($con, $menuid, $stage_no, $apvl_status, $prj_id, $subprj_id, $deptid, $req_amount,$sessionid,$histrytable,$history_fornid,$last_id,$histry_act_status,$stagenocol,$histry_apvlid,$orgs,$group_id_nm,$group_id);
            $approver_ids = explode(',', $employeeid);

            $notificationmsg ="New cheque book of ". $bankName . "  having bank Account No." . $accNumber. " is  Updated By " . $_SESSION['ERP_SESS_FULLNAME'] ." pending for approval from Your Side";
                
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $id, "Cheque Book Entry", "", $menulink_url, $req_amount, $notificationmsg, $approver_id, $sessionid, $current_date);
            }

            $sts_dtls    = "Update";
            $module_dtls = "finance/cheque_Processing/mng_chqBookEntry/view_cheque_BookEntry.php?id=" . $id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);

        }
        if($updthistory){
            echo "<script>alert('Cheque Book Data Successfully Updated.');window.location.replace('cheq_bkentry_list.php');</script>";
        }else{
            echo "Error: " . mysqli_error($con); // Output error for debugging
            echo "<script>alert('Cheque Book Data Failed to Update.');window.location.replace('chq_bkentry_add.php?id=$id');</script>";
        }
    }
?>

<?php 
    //==============Retrieve All data===========
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $getdtls    = mysqli_query($con, "SELECT * FROM `chq_bkentry` WHERE id='$id'");
        $row        = mysqli_fetch_object($getdtls);
        $mainId     = $row->id;
        $orgId      = $row->orgs;
        $banknmId   = $row->banknm;
        $bankacno   = $row->bankacno;
        $fst_chqkno = $row->fst_chqkno;
        $chkbk_no   = $row->chkbk_no;
        $issudt     = ($row->issudt!='') ? date('d/m/Y', strtotime($row->issudt)) : '';
        $no_of_leaf = $row->no_of_leaf;
        $lst_chkbkno= $row->lst_chkbkno;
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
                    <h4 class="alert-success p-3 text-center"><?php if(isset($_GET['id'])) { echo "Update Cheque Book Entry Details"; } else { echo "Add Cheque Book Entry Details " ;} ?>
                        <span class="float-right list_icon mt-1">
                            <a href="#" onclick="javascript:location.href = 'cheq_bkentry_list.php'"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                            <!-- <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-2xl"></i></a> -->
                        </span>
                    </h4> 
                </div>    
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <?php if(isset($_GET['id'])) { $titleRefresh = "updating";}else{$titleRefresh = "entering";} ?>
                    <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while <?php echo $titleRefresh;?> Cheque Book Entry</span><br>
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
                                    <input type="hidden" name="hidnidchqbk" id="hidnidchqbk" value="<?php if(isset($_GET['id'])) { echo $mainId; } ?>">

                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="Organisation">Organisation<span class="Asterisk">*</span>:</label>
                                                <select name="orgs" id="orgs" class="form-control select2" onchange="load_bankdtls();">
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
                                                <label for="Bank Name">Bank Name<span class="Asterisk">*</span>:</label>
                                                <select id="banknm" name="banknm" class="form-control select2 banknm1" onchange="load_bankacno();">
                                                    <?php
                                                    $getbkId=mysqli_query($con, "SELECT x.nickname,y.id, y.bankname FROM `fin_bank`x LEFT JOIN `fin_bankname` y ON x.`nickname`=y.`id` WHERE x.`orgname`='$orgId' AND x.`status`='1' GROUP BY x.nickname ORDER BY x.nickname ASC");
                                                    $banknm_selected_id = isset($_GET['id']) ? $banknmId : '';

                                                    echo "<option value=''>--Select Bank--</option>";
                                                    if($getbkId->num_rows > 0){
                                                        while($row1=$getbkId->fetch_object()){
                                                            $nicknameId= $row1->nickname;
                                                            $bankname  = $row1->bankname;
                                                            $selected  = ($banknm_selected_id == $nicknameId) ? "selected" : "";
                                                            echo "<option value='$nicknameId' $selected>$bankname</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div> 
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="Bank A/C Number">Bank A/C Number<span class="Asterisk">*</span> :</label>
                                                <select id="bankacno" name="bankacno" class="form-control select2 bankacno1" onchange="load_chqbkno();">
                                                
                                                    <?php
                                                    $getbkAcN=mysqli_query($con, "SELECT id, `accnum` FROM `fin_bank` WHERE `orgname`='$orgId' AND `nickname`='$banknmId' AND `status`='1'");
                                                    $bankacno_selected_id = isset($_GET['id']) ? $bankacno : '';

                                                    echo "<option value=''>--Select Bank A/C No.--</option>";
                                                    if($getbkAcN->num_rows > 0){
                                                        while($row1=$getbkAcN->fetch_object()){
                                                            $ids       = $row1->id;
                                                            $accnum    = $row1->accnum;
                                                            $selected  = ($bankacno_selected_id == $ids) ? "selected" : "";  
                                                            echo "<option value='$ids' $selected>$accnum</option>";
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
                                                <label for="Cheque Book Number">Cheque Book Number<span class="Asterisk">*</span>:</label>
                                                <input type="text" name="chkbk_no" id="chkbk_no" class="form-control chkbk_no1" placeholder="Enter Cheque Book Number Here" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $chkbk_no;}?>" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <!-- <div class="form-group">
                                                <label for="Date Of Issue">Date Of Issue<span class="Asterisk">*</span>:</label>
                                                <div class="input-group issudt1">
                                                    <input type="text" name="issudt" placeholder="Date Of Issue" id="issudt" class="form-control" value="<?php if(isset($_GET['id'])) { echo $issudt;}?>">
                                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                </div>
                                            </div> -->
                                            <div class="form-group mb-1">
                                                <label for="Date Of Issue">Date Of Issue<span class="Asterisk">*</span>:</label>
                                                <div class="input-group issudt1">
                                                    <input type="text" name="issudt" class="form-control" id="issudt" placeholder="Date Of Issue" value="<?php if(isset($_GET['id'])) { echo $issudt; } ?>">                    
                                                    <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="No Of Leafs">Number Of Leafs<span class="Asterisk">*</span>:</label>
                                                <input type="text" name="no_of_leaf" id="no_of_leaf" class="form-control key numbers" placeholder="Enter Number Of Leafs Here" autocomplete="off" maxlength="3" value="<?php if(isset($_GET['id'])) { echo $no_of_leaf;}?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="1st Cheque Number">1st Cheque Number<span class="Asterisk">*</span> :</label>
                                                <input type="text" name="fst_chqkno" id="fst_chqkno" class="form-control key numbers" placeholder="Enter 1st Cheque Number Here" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $fst_chqkno;}?>">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="Last Cheque Number">Last Cheque Number<span class="Asterisk">*</span>:</label>
                                                <input type="text" name="lst_chkbkno" id="lst_chkbkno" class="form-control" placeholder="Enter Last Cheque Number Here" autocomplete="off" readonly="readonly" value="<?php if(isset($_GET['id'])) { echo $lst_chkbkno;}?>">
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
        //---Get Bank Name Details---
        function load_bankdtls() {
            var orgs = $('#orgs').val();

            if (orgs && orgs.trim() !== '') {
                $.ajax({
                    url: 'get_banknmdetails.php',
                    type: 'POST',
                    data: { orgs: orgs },
                    success: function(data) {
                        $('#banknm').html(data).trigger('change');
                        $('#bankacno').html('<option value="">--Select Bank A/C No.--</option>').trigger('change');
                        $('#chkbk_no').val('');
                    }
                });
            } else {
                $('#banknm').html('<option value="">--Select Bank--</option>').trigger('change');
                $('#bankacno').html('<option value="">--Select Bank A/C No.--</option>').trigger('change');
                $('#chkbk_no').val('');
            }
        }
        //---Get Bank Account Number 
        function load_bankacno(){
            var orgs = $('#orgs').val();
            var banknm = $('#banknm').val();
            if(orgs!='' && banknm!=''){
                $.ajax({
                    url : 'get_bankacdetails.php',
                    data : {banknm:banknm, orgs:orgs},
                    type : 'POST',
                    success:function(data){
                        $('#bankacno').html(data).trigger('change');
                        $('#chkbk_no').val('');
                    }
                });
            }else{
                $('#bankacno').html('<option value="">--Select Bank A/C No.--</option>').trigger('change');
                $('#chkbk_no').val('');
            }
        }

        function load_chqbkno(){
            var bankacno = $('#bankacno').val();
            if(bankacno!=''){
                $.ajax({
                    url : 'get_chkbk_nodetails.php',
                    data : {bankacno:bankacno},
                    type : 'POST',
                    success:function(data){
                        $('#chkbk_no').val(data);
                        /*if(data > 10){
                            alert('Cheque Book Number Greater than 10 Not Allow');
                            $('#issudt,#no_of_leaf,#fst_chqkno,#addsbmt').attr('disabled',true);
                        }else{
                            //alert('Allow');
                            $('#issudt,#no_of_leaf,#fst_chqkno,#addsbmt').attr('disabled',false);
                        }*/
                    }
                });
            }else{
                $('#chkbk_no').val('');
            }
        }

        $(document).ready(function(){
            function calc(){
                var result = (parseInt($('#no_of_leaf').val()) + parseInt($('#fst_chqkno').val()))-1;
                $('#lst_chkbkno').val(result);
            }
            $('.key').keyup(function(){
                calc();
            });
        });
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
            const orgsD        = document.getElementById('orgs').value;
            const banknmD      = document.getElementById('banknm').value;
            const bankacnoD    = document.getElementById('bankacno').value;
            const chkbk_noD    = document.getElementById('chkbk_no').value;
            const issudtD      = document.getElementById('issudt').value;
            const no_of_leafD  = document.getElementById('no_of_leaf').value;
            const fst_chqknoD  = document.getElementById('fst_chqkno').value;
            const lst_chkbknoD = document.getElementById('lst_chkbkno').value;
            const remarkD      = document.getElementById('remark').value;
            
            // Validation rules
            if (orgsD === '') {
                setError('orgs', 'Organisation Name is required');
                return false;
            }
            if (banknmD === '') {
                setError('banknm', 'Bank Name is required');
                return false;
            }
            if (bankacnoD === '') {
                setError('bankacno', 'Bank A/C Number is required');
                return false;
            }
            if (chkbk_noD === '') {
                setError('chkbk_no', 'Cheque Book Number is required');
                return false;
            }
            if (issudtD === '') {
                setError('issudt', 'Date Of Issue is required');
                return false;
            }
            if (no_of_leafD === '') {
                setError('no_of_leaf', 'Number Of Leafs is required');
                return false;
            }
            if (fst_chqknoD === '') {
                setError('fst_chqkno', '1st Cheque Number is required');
                return false;
            }
            if (lst_chkbknoD === '') {
                setError('lst_chkbkno', 'Last Cheque Number is required');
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
        /*$(document).ready(function(){
            $('.numbers').each(function(){
                $(this).keyup(function(){
                    this.value = this.value.replace(/[^0-9 ]/g,'');
                });
            });
        });*/
    </script>
    <script>
        $(document).ready(function(){
            $('.numbers').on('input', function(){
                // Remove any non-digit characters
                this.value = this.value.replace(/[^0-9]/g, '');
        
                // Prevent leading zero
                if (this.value.length > 0 && this.value.charAt(0) === '0') {
                    this.value = this.value.replace(/^0+/, '');
                }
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
   

  