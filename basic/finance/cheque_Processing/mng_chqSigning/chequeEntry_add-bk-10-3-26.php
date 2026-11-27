<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');  // Workflow Notification
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');

date_default_timezone_set("Asia/Calcutta"); //- for time zone
?>
<title><?php if (isset($_GET['id'])) {
            echo "Update Cheque Entry Details :";
        } else {
            echo "Add Cheque Entry Details:";
        } ?> : Suryam Group</title>
<?php
$menulink_url = 'finance/cheque_Processing/mng_chqSigning/chequeEntry_apvr_List.php';
$menuid       = getMenuById($con, $menulink_url); // provide menu id
$sessionid    = $_SESSION['ERP_SESS_ID'];

$enteredbyNm  = $_SESSION['ERP_SESS_FULLNAME'];  //- session id  Name
$current_date = date("Y-m-d H:i:s");
$ip_address   = $_SERVER['REMOTE_ADDR']; //-ip address
$deptid       = getdeptid($con, $sessionid); //- department id

//--------- Add query ---------
if (isset($_POST['rqstsbmt'])) {

    //print_r($_POST);exit;
    $enteredby      = mysqli_real_escape_string($con, $_POST['enteredby']);
    $dtt            = mysqli_real_escape_string($con, $_POST['dtt']);
    $chqno          = mysqli_real_escape_string($con, $_POST['chqnumber']); //--Cheque Number
    $reqno          = mysqli_real_escape_string($con, $_POST['reqnumber']); //--Request Number
    $issuebank      = mysqli_real_escape_string($con, $_POST['isuebnk']);
    $bnkacountno    = mysqli_real_escape_string($con, $_POST['bnkacountno']);
    $amount         = mysqli_real_escape_string($con, $_POST['amnt']);
    $issuedate      = mysqli_real_escape_string($con, $_POST['issudt']);
    $dprtmnt        = mysqli_real_escape_string($con, $_POST['dprtmnt']);
    $chqtyp         = mysqli_real_escape_string($con, $_POST['chqtyp']);
    $validfrom      = mysqli_real_escape_string($con, $_POST['validfromdte']);
    $validupto      = mysqli_real_escape_string($con, $_POST['validuptodat']);
    $organisation   = mysqli_real_escape_string($con, $_POST['orgid']);
    $prj_id         = mysqli_real_escape_string($con, $_POST['prj_id']);
    $subprj_id      = mysqli_real_escape_string($con, $_POST['subprj_id']);
    $chqrqamnt      = mysqli_real_escape_string($con, $_POST['chqrqamnt']); //--Cheque Request Amount
    $prvchqisuamnt  = mysqli_real_escape_string($con, $_POST['prvchqisuamnt']);
    $purpose        = mysqli_real_escape_string($con, $_POST['purpose']);
    $otherspurpose  = mysqli_real_escape_string($con, $_POST['otherspurpose']);
    $prpstype       = mysqli_real_escape_string($con, $_POST['prpstype']);
    $partyrlnm      = mysqli_real_escape_string($con, $_POST['partyrlnm']);
    $partyother     = mysqli_real_escape_string($con, $_POST['partyother']);
    $mesgRemark     = mysqli_real_escape_string($con, $_POST['remark']);
    $create_date    = date("Y-m-d");
    $approvestatus  = '0';
    $stage_no       = '0';
    $status         = '1';
    $cheq_entry_apvrId  = '0';

    //$datamove=mysqli_query($con,"INSERT INTO `chqissueentry`(`chqno`, `reqno`, `issuebank`, `bnkacountno`, `chqrqamnt`, `prvchqisuamnt`, `amount`, `issuedate`, `chqtyp`, `organisation`, `validfrom`, `validupto`, `dprtmnt`, `prps_typ`, `prps_rl_nm`, `prps_other_nm`, `party_rl_nm`, `party_other_nm`, `created_by`, `created_on`, `status`, `entrydate`) VALUES ('$chqnumber', '$reqnumber', '$issuebank', '$bnkacountno', '$chqrqamnt', '$prvchqisuamnt', '$amnt', '$issudate', '$chqtyp', '$orgid', '$validfrom', '$validuptodat', '$dprtmnt', '$prpstype', '$purpose', '$otherspurpose', '$partyrlnm', '$partyother', '$createdby', '$current_date', '1', '$current_date')");

    $datamove = mysqli_query($con, "INSERT INTO `chqissueentry`(`chqno`, `reqno`, `issuebank`, `bnkacountno`, `chqrqamnt`, `prvchqisuamnt`, `amount`, `issuedate`, `chqtyp`, `organisation`, `prj_id`, `subprj_id`, `validfrom`, `validupto`, `dprtmnt`, `prps_typ`, `prps_rl_nm`, `prps_other_nm`, `party_rl_nm`, `party_other_nm`, `approvestatus`, `stage_no`, `cheq_entry_apvrId`,`created_by`, `created_on`, `status`, `entrydate`) VALUES ('$chqno','$reqno','$issuebank','$bnkacountno','$chqrqamnt','$prvchqisuamnt','$amount','$issuedate','$chqtyp','$organisation','$prj_id','$subprj_id','$validfrom','$validupto','$dprtmnt','$prpstype','$purpose','$otherspurpose','$partyrlnm','$partyother','$approvestatus','$stage_no','$cheq_entry_apvrId','$sessionid','$current_date','$status','$create_date')");
    
    $last_id = mysqli_insert_id($con);
    if ($datamove) {
        //--- history table insert----
        //$histry_msg          = "Cheque Entry Added Successfully";
        $remarks             = "Request Raised";

        $updthistory = mysqli_query($con, "INSERT INTO `chq_issue_aprvl`(`chq_issue_id`,`aprvr_stg`, `aprvr_id`, `msg`, `updated_on`, `history_stage_no`, `remarks`, `ip_address`) VALUES ('$last_id','$approvestatus','$sessionid','$mesgRemark','$current_date','$stage_no','$remarks','$ip_address')");

        //-------for image--------/
        $totl = count($_FILES['attach_img']['name']);
        for ($x = 0; $x < $totl; $x++) {

            $shortnm = $_FILES['attach_img']['name'][$x];
            if ($shortnm != '') {
                $tmpFilePath = $_FILES['attach_img']['tmp_name'][$x];
                $shortname = date('dmYHis') . '-' . $_FILES['attach_img']['name'][$x];
                $filePath = "cheque_enty_attachmt/" . date('dmYHis') . '-' . $_FILES['attach_img']['name'][$x];
                move_uploaded_file($tmpFilePath, $filePath);
            } else {
                $shortname = '';
            }

            $v_type   = mysqli_real_escape_string($con, $_POST['type_data'][$x]);
            $v_apiMsg = mysqli_real_escape_string($con, $_POST['api_msg'][$x]);
            $v_reason = mysqli_real_escape_string($con, $_POST['reason'][$x]);

            
            $imgqry = mysqli_query($con, "INSERT INTO `chq_entry_imgdtls`(`chqenty_id`, `attach_img`, `type_data`, `api_msg`, `reason`, `status`, `creation_on`) VALUES ('$last_id','$shortname','$v_type', '$v_apiMsg', '$v_reason', '1','$current_date')");
        }
        //-------for image--------/ 

        //-- update cheque number
        $upchqno = mysqli_query($con, "UPDATE `chq_bkno_list` SET `status`='4',`create_date`='$create_date' WHERE `id`='$chqno'");

        //------ Notification -------
        $getaccno  = mysqli_query($con, "SELECT `accnum` FROM `fin_bank` WHERE `id`='$bnkacountno'");
        $ftchaccno = mysqli_fetch_object($getaccno);
        $acc_no    = $ftchaccno->accnum;

        $getisubnk  = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$issuebank'");
        $ftchisubnk = mysqli_fetch_object($getisubnk);
        $issue_bnk  = $ftchisubnk->bankname;

        $getchkno   = mysqli_query($con, "SELECT `no_ofchq` FROM `chq_bkno_list` WHERE `id`='$chqno'");
        $ftchchkno  = mysqli_fetch_object($getchkno);
        $chkno      = $ftchchkno->no_ofchq;

        //$notmsg = "Cheque no. ". $chkno. " having bank account no.". $acc_no. "(". $issue_bnk .") of Rs.". $amount ." Awaiting for approval";
        //sendWfnotification($con,$notmsg,$last_id,"Cheque Request Entry",$chkno,$amount,"43","finance/cheqissuelist.php",$createdby);


        //$req_amount      = $amount;
        $histrytable       = "chq_issue_aprvl"; //- history table 
        $history_fornid    = "chq_issue_id";
        //$main_id_val     = $last_id;
        $histry_act_status = 'aprvr_stg'; //= history table where aproval_status status store
        $stagenocol        = "history_stage_no"; //- history table stage no
        $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id

        $employeeid = getapprover($con, $menuid, $stage_no, $approvestatus, $prj_id, $subprj_id, $deptid, $amount, $sessionid, $histrytable, $history_fornid, $last_id, $histry_act_status, $stagenocol, $histry_apvlid, $organisation);
        $approver_ids = explode(',', $employeeid);

        $notificationmsg = "Cheque no. " . $chkno . "  having bank account no." . $acc_no . "(" . $issue_bnk . ") of Rs. " . $amount . " is  Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " pending for approval from Your Side";

        foreach ($approver_ids as $approver_id) {
            saveNotice($con, $last_id, "Cheque Entry", $chkno, $menulink_url, $amount, $notificationmsg, $approver_id, $sessionid, $current_date);
        }
    }

    if ($upchqno && $imgqry) {
        $msg = "Successfully Inserted";
        echo "<script>alert('Data Successfully Inserted.');window.location.replace('chequeEntry_List.php');</script>";
    } else {
        $msg = "Failed to Insert;";
        echo "Error: " . mysqli_error($con); // Output error for debugging
        echo "<script>alert('Data Failed to Insert.');window.location.replace('chequeEntry_add.php');</script>";
    }
}
//-----update query---------
if (isset($_POST['updatesbmt'])) {
    // echo "<pre>";
    // print_r($_POST);
    // die();
    // echo "<pre>";
    // print_r($_FILES['attach_img']);
    // echo "</pre>";
    // die();
    $id            = $_GET['id'];
    $hidnchqno     = mysqli_real_escape_string($con, $_POST['hidnchqno']);
    $chqno         = mysqli_real_escape_string($con, $_POST['chqnumber']);  //--Cheque Number    
    $reqno         = mysqli_real_escape_string($con, $_POST['reqnumber']);  //--Request Number
    $issuebank     = mysqli_real_escape_string($con, $_POST['isuebnk']);
    $bnkacountno   = mysqli_real_escape_string($con, $_POST['bnkacountno']);
    $amount        = mysqli_real_escape_string($con, $_POST['amnt']);
    $issuedate     = mysqli_real_escape_string($con, $_POST['issudt']);
    $dprtmnt       = mysqli_real_escape_string($con, $_POST['dprtmnt']);
    $chqtyp        = mysqli_real_escape_string($con, $_POST['chqtyp']);
    $validfrom     = mysqli_real_escape_string($con, $_POST['validfromdte']);
    $validupto     = mysqli_real_escape_string($con, $_POST['validuptodat']);
    $organisation  = mysqli_real_escape_string($con, $_POST['orgid']);
    $prj_id        = mysqli_real_escape_string($con, $_POST['prj_id']);
    $subprj_id     = mysqli_real_escape_string($con, $_POST['subprj_id']);
    $chqrqamnt     = mysqli_real_escape_string($con, $_POST['chqrqamnt']);
    $prvchqisuamnt = mysqli_real_escape_string($con, $_POST['prvchqisuamnt']);
    $purpose       = mysqli_real_escape_string($con, $_POST['purpose']);
    $otherspurpose = mysqli_real_escape_string($con, $_POST['otherspurpose']);
    $prpstype      = mysqli_real_escape_string($con, $_POST['prpstype']);
    $partyrlnm     = mysqli_real_escape_string($con, $_POST['partyrlnm']);
    $partyother    = mysqli_real_escape_string($con, $_POST['partyother']);
    $entrydate    = date("Y-m-d", strtotime($_POST['dtt']));
    $mesgRemark    = mysqli_real_escape_string($con, $_POST['remark']);
    $create_date   = date("Y-m-d");
    $rcvdby        = '0';
    $recvdstatus   = '0';
    $chqstatus     = '0';
    $approvestatus  = '0';
    $stage_no       = '0';
    $status         = '1';
    $cheq_entry_apvrId  = '0';

    //$datamove=mysqli_query($con,"UPDATE chqissueentry SET approvestatus='0', chqno='$chqno',reqno='$reqno',issuebank='$issuebank',bnkacountno='$bnkacountno',chqrqamnt='$chqrqamnt',prvchqisuamnt='$prvchqisuamnt',organisation='$organisation',amount='$amount',issuedate='$issuedate',chqtyp='$chqtyp',validfrom='$validfrom',validupto='$validupto    ',dprtmnt='$dprtmnt',prps_typ='$prpstype',prps_rl_nm='$purpose',prps_other_nm='$otherspurpose',party_rl_nm='$partyrlnm',party_other_nm='$partyother',recvdstatus='0',rcvdby='0' WHERE `id`='$id'");

    $datamove = "UPDATE `chqissueentry` SET `chqno`='$chqno',`reqno`='$reqno',`issuebank`='$issuebank',`bnkacountno`='$bnkacountno',`chqrqamnt`='$chqrqamnt',`prvchqisuamnt`='$prvchqisuamnt',`amount`='$amount',`issuedate`='$issuedate',`chqtyp`='$chqtyp',`organisation`='$organisation',`prj_id`='$prj_id',`subprj_id`='$subprj_id',`validfrom`='$validfrom',`validupto`='$validupto',`dprtmnt`='$dprtmnt',`prps_typ`='$prpstype',`prps_rl_nm`='$purpose',`prps_other_nm`='$otherspurpose',`party_rl_nm`='$partyrlnm',`party_other_nm`='$partyother',`rcvdby`='$rcvdby',`chqstatus`='$chqstatus',`approvestatus`='$approvestatus',`stage_no`='$stage_no',`cheq_entry_apvrId`='$cheq_entry_apvrId',`recvdstatus`='$recvdstatus',`created_by`='$sessionid',`created_on`='$current_date',`status`='$status',`entrydate`='$entrydate' WHERE `id`='$id' ";

    if (!mysqli_query($con, $datamove)) {
        die("Error updating cheque entry: " . mysqli_error($con));
    }

    $uploadDir = "cheque_enty_attachmt/"; // Folder path

    $oldImages = [];

    // Step 1: Get old images from the database
    $getFilesQuery = "SELECT `attach_img` FROM `chq_entry_imgdtls` WHERE `chqenty_id` = '$id'";
    $result = mysqli_query($con, $getFilesQuery);

    while ($row = mysqli_fetch_assoc($result)) {
        $oldImages[] = $row['attach_img']; // Store old image names
    }

    // Step 2: Delete old records from the database
    $deleteQuery = "DELETE FROM `chq_entry_imgdtls` WHERE `chqenty_id` = '$id'";
    mysqli_query($con, $deleteQuery);

    $newImages = []; // This will store all the new & retained image names

    /** STEP 3: PROCESS FILE UPLOADS **/
    $totl = count($_FILES['attach_img']['name']);

    for ($x = 0; $x < $totl; $x++) {
        $shortname = ""; // Reset shortname for each iteration
        
        $v_type   = mysqli_real_escape_string($con, $_POST['type_data'][$x]);
        $v_apiMsg = mysqli_real_escape_string($con, $_POST['api_msg'][$x]);
        $v_reason = mysqli_real_escape_string($con, $_POST['reason'][$x]);

        if (!empty($_FILES['attach_img']['name'][$x])) {
            // If a new file is uploaded, process it
            $tmpFilePath = $_FILES['attach_img']['tmp_name'][$x];
            $shortname = date('dmYHis') . '-' . basename($_FILES['attach_img']['name'][$x]);
            $filePath = $uploadDir . $shortname;

            if (move_uploaded_file($tmpFilePath, $filePath)) {
                // Successfully uploaded
                $newImages[] = $shortname; // Store new image name
            } else {
                echo "Error uploading file: " . $_FILES['attach_img']['name'][$x];
                continue; // Skip this iteration if upload fails
            }
        } else {
            // No new file uploaded, retain old image if available
            if (isset($oldImages[$x])) {
                $shortname = $oldImages[$x]; // Keep old image name
                $newImages[] = $shortname; // Store retained old image
            }
        }

        // Ensure valid filename before inserting into the database
        if (!empty($shortname)) {
            $query = "INSERT INTO `chq_entry_imgdtls`(`chqenty_id`, `attach_img`, `type_data`, `api_msg`, `reason`, `status`, `creation_on`) 
                        VALUES ('$id', '$shortname', '$v_type', '$v_apiMsg', '$v_reason', '1', NOW())";
            mysqli_query($con, $query); // Insert into DB
        } else {
            echo "Error: No valid filename found for index $x.";
        }
    }

    /** STEP 4: DELETE UNUSED OLD IMAGES FROM FOLDER **/
    // Any old image that is not in $newImages should be deleted
    foreach ($oldImages as $oldImage) {
        if (!in_array($oldImage, $newImages)) {
            $oldFilePath = $uploadDir . $oldImage;
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath); // Delete the old image file
            }
        }
    }

    //-- update cheque number
    $upchqno = mysqli_query($con, "UPDATE `chq_bkno_list` SET `status`='1',`create_date`='$create_date' WHERE `id`='$hidnchqno'");

    $upchqno1 = mysqli_query($con, "UPDATE `chq_bkno_list` SET `status`='4',`create_date`='$create_date' WHERE `id`='$chqno'");


    //---------------------------------------------------
    //$histry_msg          = "Cheque Entry Updated Successfully";
    $remarks             = "Updated";

    //--update history table after insert--
    $expnmsg_sql =  "UPDATE chq_issue_aprvl SET aprvr_stg ='94'  WHERE chq_issue_id = '" . $id . "'";
    $sql_query5 = mysqli_query($con, $expnmsg_sql);

    $updthistory = mysqli_query($con, "INSERT INTO `chq_issue_aprvl`(`chq_issue_id`,`aprvr_stg`, `aprvr_id`, `msg`, `updated_on`, `history_stage_no`, `remarks`, `ip_address`) VALUES ('$id','$approvestatus','$sessionid','$mesgRemark','$current_date','$stage_no','$remarks','$ip_address')");

    //---Notification -----

    $getaccno = mysqli_query($con, "SELECT `accnum` FROM `fin_bank` WHERE `id`='$bnkacountno'");
    $ftchaccno = mysqli_fetch_object($getaccno);
    $acc_no = $ftchaccno->accnum;

    $getisubnk = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$issuebank'");
    $ftchisubnk = mysqli_fetch_object($getisubnk);
    $issue_bnk = $ftchisubnk->bankname;

    $getchkno = mysqli_query($con, "SELECT `no_ofchq` FROM `chq_bkno_list` WHERE `id`='$chqno'");
    $ftchchkno = mysqli_fetch_object($getchkno);
    $chkno = $ftchchkno->no_ofchq;

    //$req_amount      = $amount;
    $histrytable       = "chq_issue_aprvl"; //- history table 
    $history_fornid    = "chq_issue_id";
    //$main_id_val     = $id;
    $histry_act_status = 'aprvr_stg'; //= history table where aproval_status status store
    $stagenocol        = "history_stage_no"; //- history table stage no
    $histry_apvlid     = "aprvr_id"; //= history table aproval_status by id

    $employeeid = getapprover($con, $menuid, $stage_no, $approvestatus, $prj_id, $subprj_id, $deptid, $amount, $sessionid, $histrytable, $history_fornid, $id, $histry_act_status, $stagenocol, $histry_apvlid, $organisation);
    $approver_ids = explode(',', $employeeid);

    $notificationmsg = "Cheque no. " . $chkno . "  having bank account no." . $acc_no . "(" . $issue_bnk . ") of Rs. " . $amount . " is  Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " pending for approval from Your Side";

    foreach ($approver_ids as $approver_id) {
        saveNotice($con, $id, "Cheque Entry", $chkno, $menulink_url, $amount, $notificationmsg, $approver_id, $sessionid, $current_date);
    }



    if ($upchqno1) {
        $msg = "Data Successfully Updated";
        echo "<script>alert('Data Successfully Updated.');window.location.replace('chequeEntry_List.php');</script>";
    } else {
        $msg = "Failed to Insert;";
        echo "Error: " . mysqli_error($con); // Output error for debugging
        echo "<script>alert('Data Failed to Insert.');window.location.replace('chequeEntry_add.php');</script>";
    }
}
?>

<?php
//==============Retrieve All data===========
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // $query = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bankname` z,`hr_department` a,`mstr_emp` b, `chq_bkno_list` c  WHERE x.`reqno`=y.`id` AND x.`issuebank`=z.`id` AND x.`dprtmnt`=a.`id` AND x.`status`='1' AND x.`id`='$id' AND x.`created_by`=b.`id` AND x.`chqno`=c.`id`");
    $query = mysqli_query($con, "SELECT x.*,y.`chquniqnm`,y.chqtyp AS chqtypNm,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x
                                        LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                                        LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id` 
                                        LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                                        LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                                        LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` WHERE x.`status`='1' AND x.`id`='$id' ");
    $fetch         = mysqli_fetch_object($query);
    $mainId        = $fetch->id;
    $createdNam    = $fetch->fullname;
    $entrydate     = $fetch->entrydate;
    $chqReqNoId    = $fetch->reqno;
    $chqtyp        = $fetch->chqtyp;
    $dept_name     = $fetch->dept_name;
    $dprtmnt       = $fetch->dprtmnt;
    $chqrqamnt     = $fetch->chqrqamnt;
    //--cheque type
    $chqtypDtls      = $fetch->chqtypNm;
    if ($chqtypDtls == '1') {
        $chqtypNm = 'Security Deposit';
    } else if ($chqtypDtls == '2') {
        $chqtypNm = 'Current Cheque';
    } else if ($chqtypDtls == '3') {
        $chqtypNm = 'PDC Cheque';
    } else {
        $chqtypNm = $chqtypDtls;
    }
    $getamnt = mysqli_query($con, "SELECT SUM(amount) AS totalAmnt FROM `chqissueentry`  WHERE `status`= '1' AND `reqno`='$chqReqNoId' AND `approvestatus`!='6' AND `id`!='$id'");
    $ftchamnt = mysqli_fetch_object($getamnt);
    $totalAmnt = ($ftchamnt->totalAmnt !== NULL) ? $ftchamnt->totalAmnt : 0;

    $remainChqamnt = round($chqrqamnt - $totalAmnt);
}

?>

<script>
    $(function() {
        $('#issudt, #validfromdte, #validuptodat').datetimepicker({
            format: 'YYYY-MM-DD',
            useCurrent: true,
        });

        /* var issueDate = "<?php echo isset($_GET['id']) ? $fetch->issuedate : ''; ?>";

        var minDateValue = issueDate ? moment(issueDate, 'YYYY-MM-DD') : moment().startOf('day');

        $('#issudt, #validfromdte, #validuptodat').datetimepicker({
            format: 'YYYY-MM-DD',
            useCurrent: false,
            minDate: minDateValue // Disable past dates dynamically
        });

        // Set the existing issue date if available
        if (issueDate) {
            $('#issudt').data("DateTimePicker").date(moment(issueDate, 'YYYY-MM-DD'));
        } */
    });
</script>
<!------Its Allow for Date start ------->

<script type="text/Javascript">
    function checkDec(el){ 
                var ex = /^[0-9]+\.?[0-9]*$/; 
                if(ex.test(el.value)==false){ 
                    el.value = el.value.substring(0,el.value.length - 1); 
                } 
            } 
        </script>
<style>
    /* Highlight the input fields that have errors */
    .error {
        border: 2px solid red;
    }

    .Asterisk {
        color: red;
    }

    /* Style the error message */
    .error-message {
        color: red;
        font-size: 12px;
        margin-top: 5px;
    }
</style>
<!-- Attachment modal Style sreedhar 25-02-2026 -->
<style>
    .verify-row {
        transition: all 0.4s ease;
    }

    .verify-row.removing {
        opacity: 0;
        transform: translateX(-20px);
    }

    .premium-modal {
        border-radius: 8px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    }

    #verifyList {
        margin-top: 10px;
    }

    .verify-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 10px;
        margin-bottom: 8px;
        border-radius: 6px;
        background: #f8f9fb;
        transition: all 0.3s ease;
    }

    .verify-row.success {
        background: #eafaf1;
    }

    .verify-row.error {
        background: #fdecea;
    }

    .file-name {
        font-weight: 500;
        color: #333;
    }

    .status-label {
        font-weight: 600;
    }

    .status-loading {
        color: #f0ad4e;
    }

    .status-success {
        color: #28a745;
    }

    .status-error {
        color: #dc3545;
    }

    #finalStatus {
        margin-top: 15px;
        font-size: 15px;
        font-weight: 600;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center"><?php if (isset($_GET['id'])) {
                                                                echo "Update Cheque Entry Details";
                                                            } else {
                                                                echo "Add Cheque Entry Details ";
                                                            } ?>
                    <span class="float-right list_icon mt-1">
                        <a href="#" onclick="javascript:location.href = 'chequeEntry_List.php'"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                        <!-- <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-2xl"></i></a> -->
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <?php if (isset($_GET['id'])) {
                    $titleRefresh = "updating";
                } else {
                    $titleRefresh = "entering";
                } ?>
                <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while <?php echo $titleRefresh; ?> Cheque Request.</span><br>
                <?php if (isset($msg)) {
                    echo "<i style=color:#33D15B;>" . $msg . "</i>";
                } ?>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" id="myForm" method="POST" class="forms-sample" enctype="multipart/form-data" onsubmit="return validateForm();">
                            <fieldset>
                                <legend>
                                    <h5><b style="color:#04596f88;">Cheque Entry Info:</b></h5>
                                </legend>

                                <input type="hidden" name="idpass" id="idpass" value="<?php if (isset($_GET['id'])) {echo $mainId;} ?>">

                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="enteredby">Entered By<span class="Asterisk">*</span> :</label>
                                            <input type="text" class="form-control" name="enteredbyNm" id="enteredbyNm" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $createdNam;
                                                                                                                                } else {
                                                                                                                                    echo $enteredbyNm;
                                                                                                                                } ?>" readonly>
                                            <input type="hidden" class="form-control" name="enteredby" id="enteredby" value="<?php echo $sessionid; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="dtt">Date<span class="Asterisk">*</span> :</label>
                                            <input type="text" class="form-control" name="dtt" id="dtt" value="<?php if (isset($_GET['id'])) {
                                                                                                                    echo $entrydate;
                                                                                                                } else {
                                                                                                                    echo date('Y-m-d');
                                                                                                                } ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">Request Number<span class="Asterisk">*</span> :</label>
                                            <select id="reqnumber" name="reqnumber" class="form-control select2">
                                                <?php
                                                $slected_chqReqNoId  = isset($_GET['id']) ? $chqReqNoId : '';
                                                //$editingEntryAmount = isset($_GET['id']) ? $fetch->amount : '0';
                                                //$reqnoqry=mysqli_query($con,"SELECT id,chquniqnm FROM chq_rqentry WHERE `status`='1' AND `aprvl_status`='1'");
                                                $reqnoqry = mysqli_query($con, "SELECT r.id, r.chquniqnm, r.amount, COALESCE(i.total_issued, 0) AS total_issued FROM chq_rqentry r LEFT JOIN (SELECT reqno, SUM(amount) AS total_issued FROM chqissueentry WHERE id != '$id' AND approvestatus!='6' GROUP BY reqno ) i ON r.id = i.reqno WHERE r.status = '1' AND r.aprvl_status = '1' AND (i.total_issued IS NULL OR i.total_issued < r.amount) ORDER BY r.id ASC ");
                                                if (mysqli_num_rows($reqnoqry) > 0) {
                                                    echo "<option value=''>--Select Request Number--</option>";
                                                    while ($data = mysqli_fetch_object($reqnoqry)) {
                                                        $selected = ($slected_chqReqNoId == $data->id) ? 'selected' : '';
                                                        echo "<option value='" . $data->id . "' $selected>" . $data->chquniqnm . "</option>";
                                                    }
                                                } else {
                                                    echo "<option value=''>No Records Found</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="dprtmnt">Department<span class="Asterisk">*</span> :</label>
                                            <input type="hidden" name="dprtmnt" id="dprtmnt" value="<?php if (isset($_GET['id'])) {
                                                                                                        echo $dprtmnt;
                                                                                                    } ?>" class="form-control" placeholder="Enter Department Here" readonly>
                                            <input type="text" name="dprtmntshow" id="dprtmntshow" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $dept_name;
                                                                                                                                } ?>" placeholder="Enter Department Here" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="chqtyp">Cheque Type<span class="Asterisk">*</span> :</label>
                                            <input type="text" name="chqtypNm" id="chqtypNm" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                                                                echo $chqtypNm;
                                                                                                                            } ?>" placeholder="Cheque Type Here" readonly>
                                            <input type="hidden" name="chqtyp" id="chqtyp" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                                                            echo $chqtyp;
                                                                                                                        } ?>" placeholder="Cheque Type Here" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="purposeshow">Purpose<span class="Asterisk">*</span> :</label>
                                            <input type="text" name="purposeshow" id="purposeshow" placeholder="Purpose Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                            if ($fetch->prps_rl_nm == 0) {
                                                                                                                                                echo "OTHERS(SPECIFY DETAILS)";
                                                                                                                                            } else if ($fetch->prps_rl_nm == 2) {
                                                                                                                                                echo "Insurance";
                                                                                                                                            } else if ($fetch->prps_rl_nm == 3) {
                                                                                                                                                echo "Finance";
                                                                                                                                            } else if ($fetch->prps_rl_nm == 4) {
                                                                                                                                                echo "New account Opening";
                                                                                                                                            } else if ($fetch->prps_rl_nm == 5) {
                                                                                                                                                echo "For Unsecured Loan";
                                                                                                                                            } else if ($fetch->prps_rl_nm == 6) {
                                                                                                                                                echo "DD";
                                                                                                                                            } else if ($fetch->prps_rl_nm == 7) {
                                                                                                                                                echo "FD";
                                                                                                                                            } else if ($fetch->prps_rl_nm == 8) {
                                                                                                                                                echo "Vendor";
                                                                                                                                            } else if ($fetch->prps_rl_nm == 9) {
                                                                                                                                                echo "Transporter";
                                                                                                                                            } else if ($fetch->prps_rl_nm == 10) {
                                                                                                                                                echo "Employee";
                                                                                                                                            } else if ($fetch->prps_rl_nm == 1) {
                                                                                                                                                echo "SUPPLY";
                                                                                                                                            }
                                                                                                                                        } ?>" class="form-control" readonly>

                                            <!-- hidden field insert start here-->
                                            <input type="hidden" placeholder="Other Purpose" name="otherspurpose" id="otherspurpose" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                echo $fetch->prps_other_nm;
                                                                                                                                            } ?>" class="form-control" readonly>

                                            <input type="hidden" placeholder="Purpose ID Here" name="purpose" id="purpose" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $fetch->prps_rl_nm;
                                                                                                                                    } ?>" class="form-control" readonly>
                                            <input type="hidden" placeholder="Purpose Type Here" name="prpstype" id="prpstype" value="<?php if (isset($_GET['id'])) {
                                                                                                                                            echo $fetch->prps_typ;
                                                                                                                                        } ?>" class="form-control" readonly>

                                            <input type="hidden" placeholder="Party Real Name Here" name="partyrlnm" id="partyrlnm" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                echo $fetch->party_rl_nm;
                                                                                                                                            } ?>" class="form-control" readonly>

                                            <input type="hidden" placeholder="Other Party Name Here" name="partyother" id="partyother" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                    echo $fetch->party_other_nm;
                                                                                                                                                } ?>" class="form-control" readonly>
                                            <!-- hidden field insert end here -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="others">Other Purpose If Any :</label>
                                            <input type="text" name="others" id="others" class="form-control" placeholder="Cheque Type Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $fetch->prps_other_nm;
                                                                                                                                                    } ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="partyshow">Party Name<span class="Asterisk">*</span> :</label>
                                            <?php
                                            if (isset($_GET['id']) && $fetch->prps_typ == '0') {
                                                $partynmshow = $fetch->party_other_nm;
                                            } else if (isset($_GET['id']) && $fetch->prps_typ == '1') {
                                                $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                $res = mysqli_query($con, $sql);
                                                $fthsplr = mysqli_fetch_object($res);
                                                $suplrnm = $fthsplr->supplier_name;

                                                $partynmshow = $suplrnm;
                                            }
                                            ?>
                                            <input type="text" name="partyshow" id="partyshow" placeholder="Party Name Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $partynmshow;
                                                                                                                                    } ?>" class="form-control" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="orgid">Organisation<span class="Asterisk">*</span> :</label>
                                            <?php
                                            if (isset($_GET['id'])) {
                                                $orgnm = mysqli_query($con, "SELECT organisation from prj_organisation where `status`='1' and id='$fetch->organisation'");
                                                $orgdetl = mysqli_fetch_object($orgnm);
                                                //echo $orgdetl->organisation;
                                            }
                                            ?>
                                            <input type="text" name="orgnm" id="orgnm" placeholder="Organisation Name Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $orgdetl->organisation;
                                                                                                                                    } ?>" class="form-control" readonly>
                                            <input type="hidden" name="orgid" id="orgid" placeholder="Organisation ID Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $fetch->organisation;
                                                                                                                                    } ?>" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="prj_id">Project<span class="Asterisk">*</span> :</label>
                                            <?php
                                            if (isset($_GET['id']) && $fetch->prj_id != '0') {
                                                $prjnm = mysqli_query($con, "SELECT pname from `prj_project` where `status`='1' and id='$fetch->prj_id'");
                                                $ftch_prj = mysqli_fetch_object($prjnm);
                                                $prj_name = $ftch_prj->pname;
                                            }
                                            ?>
                                            <input type="text" name="prj_name" id="prj_name" placeholder="Project Name Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $prj_name;
                                                                                                                                    } ?>" class="form-control" readonly>
                                            <input type="hidden" name="prj_id" id="prj_id" placeholder="Project ID Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $fetch->prj_id;
                                                                                                                                } ?>" class="form-control" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="subprj_id">Sub Project<span class="Asterisk">*</span> :</label>
                                            <?php
                                            if (isset($_GET['id']) && $fetch->subprj_id != '0') {
                                                $sprjnm = mysqli_query($con, "SELECT spname from `prj_subproject` where `status`='1' and id='$fetch->subprj_id'");
                                                $ftch_sprj = mysqli_fetch_object($sprjnm);
                                                $subprj_name = $ftch_sprj->spname;
                                            }
                                            ?>
                                            <input type="text" name="subprj_name" id="subprj_name" placeholder="Sub Project Name Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                    echo $subprj_name;
                                                                                                                                                } ?>" class="form-control" readonly>
                                            <input type="hidden" name="subprj_id" id="subprj_id" placeholder="Sub Project ID Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                echo $fetch->subprj_id;
                                                                                                                                            } ?>" class="form-control" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="chqrqamnt">Cheque Request Amount<span class="Asterisk">*</span> :</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="text" name="chqrqamnt" id="chqrqamnt" placeholder="Cheque Request Amount Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $chqrqamnt;
                                                                                                                                                    } ?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="prvchqisuamnt">Previous Cheque Amount Entered<span class="Asterisk">*</span> :</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="text" name="prvchqisuamnt" id="prvchqisuamnt" placeholder="Previous Cheque Amount Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                echo $totalAmnt;
                                                                                                                                                            } ?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="remainChqamnt">Remaining Cheque Amount<span class="Asterisk">*</span> :</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="text" name="remainChqamnt" id="remainChqamnt" placeholder="Remaining Cheque Amount Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                    echo $remainChqamnt;
                                                                                                                                                                } ?>" class="form-control" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="ltr_ctg_nm">Total Amount Entered Before on This Cheque Request :</label>
                                                    <div class="input-group">
                                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span> 
                                                        <input type="text" name="ttlrcdamnt" id="ttlrcdamnt" placeholder="Amount Here" value="<?php // if(isset($_GET['id']) ){ echo $partynmshow; } 
                                                                                                                                                ?>"  class="form-control" readonly>
                                                    </div>
                                                </div>
                                            </div> -->
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="isuebnk">Issuing Bank<span class="Asterisk">*</span> :</label>
                                            <select id="isuebnk" name="isuebnk" class="form-control select2" onchange="loadbnkacount();">
                                                <?php
                                                $get_isuBnk = mysqli_query($con, "SELECT x.nickname, y.bankname FROM `fin_bank` x, `fin_bankname` y WHERE x.nickname= y.id AND x.orgname='$fetch->organisation' AND x.status='1' GROUP BY x.nickname ORDER BY x.nickname");
                                                $deptcnt = mysqli_num_rows($get_isuBnk);
                                                $selected = "selected";
                                                echo "<option value=''>--Select Bank--</option>";
                                                while ($ftch_isuBnk = mysqli_fetch_object($get_isuBnk)) {
                                                    if (isset($_GET['id'])) {
                                                ?>
                                                        <option value="<?php echo $ftch_isuBnk->nickname; ?>" <?php if ($fetch->issuebank == $ftch_isuBnk->nickname) {
                                                                                                                    echo $selected;
                                                                                                                } ?>> <?php echo $ftch_isuBnk->bankname; ?></option>
                                                <?php
                                                    } else {
                                                        $isuebnk .= "<option value='" . $ftch_isuBnk->nickname . "'>" . $ftch_isuBnk->bankname . "</option>";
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
                                            <label for="bnkacountno">Bank A/C No.<span class="Asterisk">*</span>:</label>
                                            <select id="bnkacountno" name="bnkacountno" class="form-control select2" onchange="loadbkanknm();">
                                                <?php
                                                $getBnkN = mysqli_query($con, "SELECT `id`, `accnum` FROM `fin_bank` WHERE `orgname`='$fetch->organisation' AND `nickname`='$fetch->issuebank' AND `status`='1' ");
                                                $deptcnt = mysqli_num_rows($getBnkN);
                                                $selected = "selected";
                                                echo "<option value=''>--Select Bank A/C No--</option>";
                                                while ($ftch_BnkN = mysqli_fetch_object($getBnkN)) {
                                                    if (isset($_GET['id'])) {
                                                ?>
                                                        <option value="<?php echo $ftch_BnkN->id; ?>" <?php if ($fetch->bnkacountno == $ftch_BnkN->id) {
                                                                                                            echo $selected;
                                                                                                        } ?>> <?php echo $ftch_BnkN->accnum; ?></option>
                                                <?php
                                                    } else {
                                                        $isuebnk .= "<option value='" . $ftch_BnkN->id . "'>" . $ftch_BnkN->accnum . "</option>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="Cheque Number ">Cheque Number<span class="Asterisk">*</span> :</label>
                                            <select id="chqnumber" name="chqnumber" class="form-control select2">
                                                <?php
                                                if (isset($_GET['id'])) {
                                                    echo "<option value='" . $fetch->chqno . "'>" . $fetch->no_ofchq . "</option>";
                                                }
                                                //$getdtls = mysqli_query($con, "SELECT n.* FROM (SELECT x.no_ofchq,x.id,x.chqbkenty_id FROM chq_bkno_list x, chq_bkentry y WHERE x.chqbkenty_id = y.id AND x.status='1' GROUP BY x.no_ofchq) AS n JOIN (SELECT id,banknm,orgs FROM `chq_bkentry` WHERE `orgs`= '$fetch->organisation' AND `banknm`= '$fetch->issuebank' AND `apvl_status`='1') AS m ON n.chqbkenty_id=m.id ");
                                                $getdtls = mysqli_query($con, "SELECT n.* FROM (SELECT x.no_ofchq,x.id,x.chqbkenty_id FROM chq_bkno_list x, chq_bkentry y WHERE x.chqbkenty_id = y.id AND x.status='1') AS n JOIN (SELECT id,banknm,orgs,bankacno FROM `chq_bkentry` WHERE `orgs`= '$fetch->organisation' AND `banknm`= '$fetch->issuebank' AND `bankacno`='$fetch->bnkacountno' AND `apvl_status`='1') AS m ON n.chqbkenty_id=m.id ORDER BY n.no_ofchq ASC");
                                                echo "<option value=''>--Select Cheque Number--</option>";
                                                if (mysqli_num_rows($getdtls) > 0) {
                                                    while ($ftch_dtls = mysqli_fetch_object($getdtls)) {
                                                        // if(isset($_GET['id'])) {
                                                        //     $selected = ($fetch->chqno == $ftch_dtls->id) ? 'selected' : '';  
                                                        // }else{
                                                        //     $selected = '';
                                                        // }
                                                        echo "<option value='" . $ftch_dtls->id . "'>" . $ftch_dtls->no_ofchq . "</option>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                            <input type="hidden" name="hidnchqno" id="hidnchqno" value="<?php if (isset($_GET['id'])) {
                                                                                                            echo $fetch->chqno;
                                                                                                        } ?>" class="form-control" readonly>
                                        </div>
                                    </div>
                                    <!-- repeat here -->
                                    <div class="col-lg-4">
                                        <div class="form-group" id="amountAlReq">
                                            <label for="amnt">Amount<span class="Asterisk">*</span> :</label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="number" step="0.01" name="amnt" id="amnt" class="form-control" placeholder="9699.99" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                echo $fetch->amount;
                                                                                                                                                                            } ?>" onkeyup="checkDec(this);">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-4">
                                        <div class="form-group" id="issudtAlReq">
                                            <label for="issudt">Issuing Date<span class="Asterisk">*</span> :</label>
                                            <div class="input-group">
                                                <input type="text" name="issudt" placeholder="Select Issuing Date" id="issudt" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                echo $fetch->issuedate;
                                                                                                                                                            } ?>" autocomplete="off">
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- 3rd repeat here -->
                                    <div class="col-lg-4">
                                        <div class="form-group" id="validfromdteReq">
                                            <label for="validfromdte">Valid From :</label>
                                            <div class="input-group">
                                                <input type="text" value="<?php if (isset($_GET['id'])) {
                                                                                if ($fetch->validfrom != "0000-00-00") {
                                                                                    echo $fetch->validfrom;
                                                                                } else {
                                                                                    echo "";
                                                                                }
                                                                            } ?>" class="form-control" name="validfromdte" placeholder="Select Valid From Date" id="validfromdte" autocomplete="off" onblur="loaddate();">
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4" id="vldupto">
                                        <div class="form-group" id="validuptodatReq">
                                            <label for="validuptodat">Valid Upto :</label>
                                            <div class="input-group">
                                                <input type="text" name="validuptodat" id="validuptodat" value="<?php if (isset($_GET['id'])) {
                                                                                                                    if ($fetch->validupto != "0000-00-00") {
                                                                                                                        echo $fetch->validupto;
                                                                                                                    } else {
                                                                                                                        echo "";
                                                                                                                    }
                                                                                                                } ?>" class="form-control" placeholder="Select Valid Upto Date" autocomplete="off">
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="remark">Message<span class="Asterisk">*</span></label>
                                            <textarea name="remark" id="remark" class="form-control" rows="2" placeholder="Enter Message"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="input_fields_wrap">
                                    <?php
                                    if (isset($_GET['id'])) {
                                        $img_data = mysqli_query($con, "SELECT * FROM `chq_entry_imgdtls` WHERE `chqenty_id` = '$fetch->id'");
                                        $k = 1;
                                        $i = 550;
                                        if (mysqli_num_rows($img_data) > 0) {
                                            while ($fetch_data = mysqli_fetch_object($img_data)) {
                                                $reason_val = $fetch_data->reason;
                                                $api_val = $fetch_data->api_msg;
                                                ?>
                                                <div class="append_row col-lg-12" style="padding-left: 5px; margin-bottom:15px;">
                                                    <div class="col-lg-4">
                                                        <div class="form-group">
                                                            <?php if (!empty($fetch_data->attach_img)) : ?>
                                                                <input type="hidden" name="attach_imgold[]" value="<?php echo $fetch_data->attach_img; ?>">
                                                                <a data-toggle="modal" data-target="#modal<?php echo $fetch_data->id; ?>"> 
                                                                    <i class="fa fa-paperclip"></i> <?php echo $fetch_data->attach_img; ?>
                                                                </a>
                                                            <?php endif; ?>

                                                            <input type="file" name="attach_img[]" class="form-control attach_img">
                                                            
                                                            <div class="api_msg_container" style="display:none; margin-top:5px;">
                                                                <textarea name="api_msg[]" class="form-control api_msg_box" readonly style="background-color:#f0f0f0;"><?php echo $api_val; ?></textarea>
                                                            </div>
                                                            <input type="hidden" name="type_data[]" class="type_data_box" value="<?php echo $fetch_data->type_data; ?>">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-4 reason_container" style="<?php echo ($reason_val == '') ? 'display:none;' : ''; ?>">
                                                        <div class="form-group">
                                                            <label>Remark *</label>
                                                            <textarea name="reason[]" class="form-control reason_box" readonly><?php echo $reason_val; ?></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-2">
                                                        <div class="form-group">
                                                            <?php if ($k == 1) : ?>
                                                                <button class="btn btn-primary btn-xs add_field_button">+</button>
                                                            <?php else : ?>
                                                                <button class="btn btn-danger btn-xs remove_field">X</button>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php
                                                $i++; $k++;
                                            }
                                        }
                                    }else {
                                        ?>
                                        <div class="append_row col-lg-12" style="padding-left:5px;">
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="attach_img">Attachment <span class="Asterisk">*</span>:</label>
                                                    <input type="file" name="attach_img[]" id="attach_img" class="form-control attach_img" value="" placeholder="Select Attachment" accept=".png, .gif,.jpeg,.jpg,.pdf">
                                                    <textarea name="api_msg[]" class="form-control api_msg_box" readonly style="background-color:#f0f0f0; display:none;"></textarea>
                                                    <input type="hidden" name="type_data[]" id="type_data" class="form-control type_data_box">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 reason_container" style="display:none;">
                                                <div class="form-group">
                                                    <label>Message Remark *</label>
                                                    <textarea name="reason[]" class="form-control reason_box" readonly></textarea>                    
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <button class="btn btn-primary btn-xs add_field_button">+</button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                                <div class="col-md-4" id="errortbl" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="tblmsg"></strong>
                                </div>
                                <div id="orderdtls">
                                </div>
                                <!-- /.col-lg-12 --> <!-- <?php //if(isset($msg)) { echo $msg; } 
                                                            ?> -->
                            </fieldset>
                            <div class="col-lg-12">
                                <?php
                                if (isset($_GET['id'])) {
                                    $buttonNm = "updatesbmt";
                                    $buttonVal = "UPDATE";
                                } else {
                                    $buttonNm = "rqstsbmt";
                                    $buttonVal = "INSERT";
                                }
                                ?>
                                <input type="submit" name="<?php echo $buttonNm; ?>" id="rqstsbmt" value="<?php echo $buttonVal; ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- /.row -->
    </section>
    <!-- Modal for Verification Image -->
    <div class="modal fade" id="verifyModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Cheque Attachment Verification</h4>
                </div>

                <div class="modal-body">
                    <div class="progress">
                        <div id="verifyProgressBar" class="progress-bar progress-bar-danger" style="width:0%"></div>
                    </div>
                    <div id="verifyCounter"></div><br>
                    <div id="verifyList"></div><br>

                    <div id="invalidMessageBox" style="display:none;">
                        <label>Reason</label>
                        <textarea id="invalidMessage" class="form-control"></textarea>
                    </div>
                    <div id="finalStatus"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="ProceedBtn">Add</button>
                    <button type="button" class="btn btn-danger" id="CloseModal">Close</button>
                </div>

            </div>
        </div>
    </div>
    
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script>
    $("#reqnumber").change(function() {
        var reqnumber = $("#reqnumber").val();
        var idpass = $("#idpass").val();
        //$('#chqnumber').attr('disabled',true);
        if (reqnumber != '') {
            $.ajax({
                url: "Get_chequeReq_Alldetails.php",
                data: {
                    reqnumber: reqnumber,
                    idpass: idpass
                },
                type: 'POST',
                success: function(hulk) {
                    var sd = $.trim(hulk);
                    var str = sd;
                    var orderinfo = str.split("*");
                    document.getElementById("dprtmnt").value = orderinfo[0];
                    document.getElementById("dprtmntshow").value = orderinfo[1];
                    document.getElementById("chqtyp").value = orderinfo[2];
                    document.getElementById("chqtypNm").value = orderinfo[15];
                    var chqtyp = $.trim(orderinfo[2]); // Trim spaces to ensure clean comparison
                    if (chqtyp === '1' || chqtyp === '2' || chqtyp === '3') {
                        $("#validuptodat").prop('readonly', true);
                        $("#validuptodat").val('');
                    } else {
                        $("#validuptodat").prop('readonly', false);
                    }
                    document.getElementById("prpstype").value = orderinfo[3];
                    document.getElementById("purposeshow").value = orderinfo[4];
                    document.getElementById("purpose").value = orderinfo[5];
                    document.getElementById("otherspurpose").value = orderinfo[6];
                    document.getElementById("others").value = orderinfo[6];
                    document.getElementById("partyrlnm").value = orderinfo[7];
                    document.getElementById("partyshow").value = orderinfo[8];
                    document.getElementById("partyother").value = orderinfo[9];

                    document.getElementById("orgnm").value = orderinfo[10];
                    document.getElementById("orgid").value = orderinfo[11];
                    document.getElementById("chqrqamnt").value = orderinfo[12];
                    //document.getElementById("chqrqamnt").value = Math.round(orderinfo[12]);
                    $("#isuebnk").html(orderinfo[13]);
                    //document.getElementById("prvchqisuamnt").value = orderinfo[14];
                    document.getElementById("prvchqisuamnt").value = Math.round(orderinfo[14]);
                    let chqAmount = Number(orderinfo[12]) || 0;
                    let prevIssuedAmount = Number(orderinfo[14]) || 0;
                    let remainingAmount = Math.round(chqAmount - prevIssuedAmount);
                    document.getElementById("remainChqamnt").value = remainingAmount;
                    document.getElementById("prj_id").value = orderinfo[16];
                    document.getElementById("prj_name").value = orderinfo[17];
                    document.getElementById("subprj_id").value = orderinfo[18];
                    document.getElementById("subprj_name").value = orderinfo[19];
                }
            });
        } else {
            $('#chqnumber').attr('disabled', true); //.attr('disabled', true);

            document.getElementById("dprtmnt").value = '';
            document.getElementById("dprtmntshow").value = '';
            document.getElementById("chqtyp").value = '';
            document.getElementById("chqtypNm").value = '';
            document.getElementById("prpstype").value = '';
            document.getElementById("purposeshow").value = '';
            document.getElementById("purpose").value = '';
            document.getElementById("otherspurpose").value = '';
            document.getElementById("partyrlnm").value = '';
            document.getElementById("partyother").value = '';
            document.getElementById("partyshow").value = '';
            document.getElementById("others").value = '';
            document.getElementById("orgnm").value = '';
            document.getElementById("orgid").value = '';
            document.getElementById("chqrqamnt").value = '';
            $("#isuebnk").html('');
            document.getElementById("prvchqisuamnt").value = '';
            document.getElementById("remainChqamnt").value = '';
            document.getElementById("prj_id").value = '';
            document.getElementById("prj_name").value = '';
            document.getElementById("subprj_id").value = '';
            document.getElementById("subprj_name").value = '';

        }
    })
</script>
<script>
    function loadbkanknm() {
        var isuebnknm = $('#isuebnk').val();
        var orgid = $('#orgid').val();
        var bnkacountnoid = $('#bnkacountno').val();
        if (isuebnknm != '' && orgid != '') {
            $('#chqnumber').attr('disabled', false);
            $.ajax({
                url: 'Get_cheqisueentryChqNumbr.php',
                //url:'ajaxapi/get_cheqisueentry.php',
                data: {
                    isuebnknm: isuebnknm,
                    orgid: orgid,
                    bnkacountnoid: bnkacountnoid
                },
                type: 'POST',
                success: function(data) {
                    $('#chqnumber').html(data);
                }
            });
        } else {
            $('#chqnumber').html('');
            $('#chqnumber').attr('disabled', true);
        }
    }
</script>
<script>
    function loadbnkacount() {
        var isuebnknmid = $('#isuebnk').val();
        var orgid = $('#orgid').val();
        if (isuebnknmid != '' && orgid != '') {
            $.ajax({
                url: 'Get_cheqisueentryAcNo.php',
                data: {
                    isuebnknmid: isuebnknmid,
                    orgid: orgid
                },
                type: 'POST',
                success: function(res) {
                    $('#bnkacountno').html(res);
                }
            });
        } else {
            $('#bnkacountno').html('');
        }
    }
</script>
<script>
    $(document).ready(function() {
        var max_fields = 20; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap"); //Fields wrapper
        var add_button = $(".add_field_button"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment

                $(wrapper).append(
                    '<div class="append_row col-lg-12">'+
                    '<div class="col-lg-4">'+
                    '<div class="form-group">'+
                    '<input type="file" name="attach_img[]" id="attach_img' + x + '" class="form-control attach_img" accept=".png, .gif,.jpeg,.jpg,.pdf">'+
                    '<textarea name="api_msg[]" class="form-control api_msg_box" readonly style="background-color:#f0f0f0; display:none;"></textarea>'+
                    '<input type="hidden" name="type_data[]" id="type_data' + x + '" class="form-control type_data_box">'+
                    '</div></div>'+
                    '<div class="col-lg-4 reason_container" style="display:none;">'+
                    '<div class="form-group">'+
                    '<textarea name="reason[]" class="form-control reason_box" readonly></textarea>'+                    
                    '</div></div>'+
                    '<button class="btn btn-danger btn-xs remove_field">X</button>'+
                    '</div>'
                ); 
            }
        });
        $(wrapper).on("click", ".remove_field", function(e) {
            e.preventDefault();
            $(this).closest('.append_row').remove();
            x--;
        });
    });
</script>

<!-------Validattion---->
<script>
    $(document).ready(function() {
        $("#rqstsbmt").click(function() {
            validateForm();
        });
    });

    // Form Validation new
    function validateForm() {
        clearErrors();
        const reqnumberD = document.getElementById('reqnumber').value;
        const dprtmntD = document.getElementById('dprtmnt').value;
        const chqtypNmD = document.getElementById('chqtypNm').value;
        const chqtypD = document.getElementById('chqtyp').value;
        const purposeshowD = document.getElementById('purposeshow').value;
        const orgidD = document.getElementById('orgid').value;
        const prj_nameD = document.getElementById('prj_name').value;
        const subprj_nameD = document.getElementById('subprj_name').value;
        const chqrqamntD = document.getElementById('chqrqamnt').value;
        const isuebnkD = document.getElementById('isuebnk').value;
        const bnkacountnoD = document.getElementById('bnkacountno').value;
        const chqnumberD = document.getElementById('chqnumber').value;
        const amntD = document.getElementById('amnt').value;

        const amntAll = parseFloat(amntD);
        const chqrqamntAll = parseFloat(chqrqamntD);
        const prvchqisuamnt = document.getElementById('prvchqisuamnt').value;
        const prvchqisuamntAll = parseFloat(prvchqisuamnt);
        const rqrdamntTotal = Math.round(chqrqamntAll - prvchqisuamntAll);
        const issudtD = document.getElementById('issudt').value;
        const validfromdteD = document.getElementById('validfromdte').value;
        const validuptodatD = document.getElementById('validuptodat').value;
        const remarkD = document.getElementById('remark').value;

        // Validation rules
        if (reqnumberD === '') {
            setError('reqnumber', 'Request Number is required');
            return false;
        }
        if (dprtmntD === '') {
            setError('dprtmnt', 'Department is required');
            return false;
        }
        if (chqtypNmD === '') {
            setError('chqtypNm', 'Cheque Type is required');
            return false;
        }
        if (purposeshowD === '') {
            setError('purposeshow', 'Purpose Field is required');
            return false;
        }
        if (orgidD === '') {
            setError('orgid', 'Organisation is required');
            return false;
        }
        if (prj_nameD === '') {
            setError('prj_name', 'Project is required');
            return false;
        }
        if (subprj_nameD === '') {
            setError('subprj_name', 'Sub Project is required');
            return false;
        }
        if (chqrqamntD === '') {
            setError('chqrqamnt', 'Cheque Request Amount is required');
            return false;
        }
        if (isuebnkD === '') {
            setError('isuebnk', 'Issuing Bank is required');
            return false;
        }
        if (bnkacountnoD === '') {
            setError('bnkacountno', 'Bank A/C Number is required');
            return false;
        }
        if (chqnumberD === '') {
            setError('chqnumber', 'Cheque Number is required');
            return false;
        }

        if (amntD === '') {
            setError('amountAlReq', 'Amount is required');
            return false;
        }
        if (amntAll > rqrdamntTotal) {
            setError('amountAlReq', 'Enter Amount cannot be more than Cheque Request Amount , maximum amount can be entered = ' + rqrdamntTotal);
            return false;
        }
        if (issudtD === '') {
            setError('issudtAlReq', 'Issuing Date is required');
            return false;;
        }
        if (chqtypD != '1') {
            if (validfromdteD === '') {
                setError('validfromdteReq', 'Valid From is required');
                return false;;
            }
            if (validuptodatD === '') {
                setError('validuptodatReq', 'Valid Upto is required');
                return false;;
            }
        }
        if (remarkD === '') {
            setError('remark', 'Message is required');
            return false;;
        }
        //const attach_imgSelects = document.getElementsByName('attach_img[]');
        // for (let i = 0; i < attach_imgSelects.length; i++) {
        //     if (attach_imgSelects[i].value === '') {
        //         setErrorDynamic(attach_imgSelects[i], 'Attachment is required');
        //         return false;;
        //     }
        // }

        /*const attachImgInputs = document.querySelectorAll('.attach_img'); 
        for (let i = 0; i < attachImgInputs.length; i++) {
            let fileInput = attachImgInputs[i];
            let oldFileInput = fileInput.nextElementSibling; // Hidden input containing the old file name

            if (fileInput.value.trim() === '' && oldFileInput && oldFileInput.value.trim() !== '') {
                continue;
            }

            if (fileInput.value.trim() === '') { 
                setErrorDynamic(fileInput, 'Attachment is required');
                return false;
            }
        }*/

        const attachImgInputs = document.querySelectorAll('.attach_img');

        for (let i = 0; i < attachImgInputs.length; i++) {
            let fileInput = attachImgInputs[i];

            // Find the corresponding hidden input (attach_imgold) in the same parent node
            let oldFileInput = fileInput.closest('.form-group').querySelector('input[type="hidden"][name="attach_imgold[]"]');

            // If old file exists, skip validation
            if (oldFileInput && oldFileInput.value.trim() !== '') {
                continue;
            }

            // Otherwise, validate new input is filled
            if (fileInput.value.trim() === '') {
                setErrorDynamic(fileInput, 'Attachment is required');
                return false;
            }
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
<script>
    $(document).ready(function() {
        loaddate();
        $(window).keydown(function(event) {
            if (event.keyCode == 13) {
                event.preventDefault();
                return false;
            }
        });
    });
</script>
<!--For 2-Current Cheque and 3- PDC Cheque  --->
<script>
    function loaddate() {
        var validfromdte = $('#validfromdte').val();
        var chqtyp = $('#chqtyp').val();
        //alert(validfromdte)
        if (chqtyp === '1' || chqtyp === '2' || chqtyp === '3') {
            if (validfromdte) {
                var newDate = moment(validfromdte, 'YYYY-MM-DD').add(90, 'days').format('YYYY-MM-DD');
                $('#validuptodat').val(newDate);
                $("#validuptodat").prop('readonly', true);

            }
        } else {
            $("#validuptodat").prop('readonly', true);
        }
    }
</script>
<!-- API Image Verification -->
<script>
    $(document).on("change", ".attach_img", function() {
        let input = this;
        let row = $(this).closest(".append_row");

        //--- Reset logic when we select new image
        row.find(".api_msg_box").val("");
        row.find(".reason_box").val("");
        row.find(".type_data_box").val("");
        row.find(".api_msg_container").hide();
        row.find(".reason_container").hide();

        if (!input.files || input.files.length == 0) return;

        let files = Array.from(input.files);
        let ApiLink = "https://sieplindia.co.in/test_api/cheque_val_log/extract.php";
        let apiKey = "teamndisuryainternational019283";

        //--- Modal open
        $("#verifyModal").modal({ backdrop: 'static', keyboard: false });

        //--- UI Reset
        $("#verifyList").html("");
        $("#verifyProgressBar").css({"width": "0%", "background-color": "#17a2b8"}).removeClass("progress-bar-success progress-bar-danger");
        $("#invalidMessage").val(""); 
        $("#invalidMessageBox").hide();
        
        function toggleButtons(isProcessing) {
            $("#ProceedBtn").prop("disabled", isProcessing).html(isProcessing ? '<i class="fa fa-spinner fa-spin"></i> Wait...' : 'Add');
            $("#CloseModal").prop("disabled", isProcessing).text(isProcessing ? 'Wait...' : 'Close');
        }

        toggleButtons(true);

        let totalFiles = files.length;
        let completed = 0;
        let allVerified = true;
        let apiResults = []; 

        files.forEach((file, index) => {
            $("#verifyList").append('<div id="f_'+index+'" class="verify-row" style="padding:8px; border-bottom:1px solid #eee;"><span>'+file.name+'</span><span class="status text-info" style="float:right;">Verifying...</span></div>');
        });

        function verifyFile(index) {
            if (index >= totalFiles) return;
            let file = files[index];
            let formData = new FormData();
            formData.append("image", file);

            fetch(ApiLink, { method: "POST", headers: { "x-api-key": apiKey }, body: formData })
            .then(res => res.json())
            .then(data => {
                let apiMsg = data.message ? data.message : "";
                //apiResults.push(file.name + ": " + apiMsg);
                apiResults.push(apiMsg);

                if (data.status === "VALID") {
                    $("#f_" + index).css("background-color", "#d4edda").find(".status").html("Valid");
                } else {
                    allVerified = false;
                    $("#f_" + index).css("background-color", "#f8d7da").find(".status").html("Invalid");
                }

                completed++;
                let percent = Math.round((completed / totalFiles) * 100);
                $("#verifyProgressBar").css("width", percent + "%");
                
                if (completed == totalFiles) {
                    toggleButtons(false);
                    $("#verifyProgressBar").addClass(allVerified ? "progress-bar-success" : "progress-bar-danger");
                    if(!allVerified) $("#invalidMessageBox").fadeIn(); 
                }
                verifyFile(index + 1);
            })
            .catch(() => {
                allVerified = false;
                apiResults.push(file.name + ": Connection Error");
                completed++;
                if (completed == totalFiles) toggleButtons(false);
                verifyFile(index + 1);
            });
        }
        verifyFile(0);

        // --- Add Button Logic ---
        $("#ProceedBtn").off("click").on("click", function() {
            if (completed < totalFiles) return;

            // API Result hamesha dikhao
            //row.find(".api_msg_container").show();
            row.find(".api_msg_box").val(apiResults.join("\n"));

            if (allVerified) {
                row.find(".type_data_box").val("1");
                //row.find(".reason_container").show();
                //row.find(".reason_box").val("Verified Successfully");
            } else {
                row.find(".type_data_box").val("2");
                let userRemark = $("#invalidMessage").val().trim();
                if (userRemark == "") {
                    alert("Please enter a reason for the invalid document.");
                    return;
                }
                row.find(".reason_container").show();
                row.find(".reason_box").val(userRemark);
            }

            let dt = new DataTransfer();
            files.forEach(f => dt.items.add(f));
            input.files = dt.files;
            $("#verifyModal").modal("hide");
        });

        // --- Close Button  ---
        $("#CloseModal").off("click").on("click", function() {
            if (completed < totalFiles) return;
            
            //--- free input
            input.value = "";
            row.find(".api_msg_box, .reason_box, .type_data_box").val("");
            row.find(".api_msg_container, .reason_container").hide();
            
            $("#verifyModal").modal("hide");
        });
    });
</script>
<script>
    /* $(document).on("change", ".attach_img", function() {
        let input = this;
        let row = $(this).closest(".append_row");

        row.find(".api_msg_box").val("");
        row.find(".reason_box").val("");
        row.find(".type_data_box").val("");
        row.find(".api_msg_container").hide();
        row.find(".reason_container").hide();   
        
        if (!input.files || input.files.length == 0) {
            row.find(".reason_container, .api_msg_container").hide();
            return;
        }

        let files = Array.from(input.files);
        let ApiLink = "https://sieplindia.co.in/test_api/cheque_val_log/extract.php";
        let apiKey = "teamndisuryainternational019283";

        $("#verifyModal").modal({ backdrop: 'static', keyboard: false });

        //--- Reset Modal UI
        $("#verifyList").html("");
        $("#verifyProgressBar").css({"width": "0%", "background-color": "#17a2b8"});
        $("#invalidMessage").val(""); // User input area empty 
        $("#invalidMessageBox").hide();
        
        function toggleButtons(isProcessing) {
            if (isProcessing) {
                $("#ProceedBtn").prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> Please Wait...');
                $("#CloseModal").prop("disabled", true).text("Please Wait...");
            } else {
                $("#ProceedBtn").prop("disabled", false).text("Add");
                $("#CloseModal").prop("disabled", false).text("Close");
            }
        }

        toggleButtons(true);

        let totalFiles = files.length;
        let completed = 0;
        let allVerified = true;
        let apiFullResponse = []; 

        files.forEach((file, index) => {
            $("#verifyList").append('<div id="file_'+index+'" class="verify-row"><span>'+file.name+'</span><span class="status text-info">Verifying...</span></div>');
        });

        function verifyFile(index) {
            if (index >= totalFiles) return;
            let file = files[index];
            let formData = new FormData();
            formData.append("image", file);

            fetch(ApiLink, {
                method: "POST",
                headers: { "x-api-key": apiKey },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                let apiMsg = data.message ? data.message : "Verified";
                //--- apiFullResponse.push(file.name + ": " + apiMsg);
                apiFullResponse.push(apiMsg);

                if (data.status === "VALID") {
                    $("#file_" + index).css({"background-color": "#d4edda"}).find(".status").html("Valid");
                } else {
                    allVerified = false;
                    $("#file_" + index).css({"background-color": "#f8d7da"}).find(".status").html("Invalid");
                    $("#invalidMessageBox").show();
                }

                completed++;
                let percent = Math.round((completed / totalFiles) * 100);
                $("#verifyProgressBar").css("width", percent + "%");
                
                if (completed == totalFiles) {
                    toggleButtons(false);
                    $("#verifyProgressBar").css("background-color", allVerified ? "#28a745" : "#dc3545");
                }
                verifyFile(index + 1);
            })
            .catch(() => {
                allVerified = false;
                apiFullResponse.push(file.name + ": Connection Error");
                completed++;
                if (completed == totalFiles) toggleButtons(false);
                verifyFile(index + 1);
            });
        }

        verifyFile(0);

        //--- Proceed (Add) Button Logic
        $("#ProceedBtn").off("click").on("click", function() {
            if (completed < totalFiles) return;

            //--- API Message Box always shaow API response
            row.find(".api_msg_container").show();
            row.find(".api_msg_box").val(apiFullResponse.join("\n"));

            //--- Reason Box handle 
            if (allVerified) {
                row.find(".type_data_box").val("1"); // 1 for Valid

                row.find(".reason_container").hide();
                row.find(".reason_box").val("Verified Successfully");
            } else {
                row.find(".type_data_box").val("2"); // 2 for Invalid

                let userReason = $("#invalidMessage").val().trim();
                if (userReason == "") {
                    alert("Please enter a reason for invalid document.");
                    return;
                }
                row.find(".reason_container").show();
                row.find(".reason_box").val(userReason);
            }

            let dt = new DataTransfer();
            files.forEach(f => dt.items.add(f));
            input.files = dt.files;
            $("#verifyModal").modal("hide");
        });

        // Close Logic
        $("#CloseModal").off("click").on("click", function() {
            if (completed < totalFiles) return;
            input.value = "";
            row.find(".reason_container, .api_msg_container").hide();
             row.find(".type_data_box").val(""); // Clear on close
            $("#verifyModal").modal("hide");
        });
    }); */
</script>


