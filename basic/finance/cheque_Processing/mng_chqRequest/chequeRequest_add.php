<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');  // Workflow Notification 
include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
require_once('../../../new_header.php'); //-  for header
include_once('../../payment/supplierPayment/modelsForDetailsViewPage.php');
date_default_timezone_set("Asia/Calcutta"); //- for time zone
?>
<title><?php if (isset($_GET['id'])) {
            echo "Update Cheque Request ";
        } else {
            echo "Add Cheque Request ";
        } ?>: Suryam Group</title>
<?php
$menulink_url = 'finance/cheque_Processing/mng_chqRequest/chequeRequest_apvr_List.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
$sessionid = $_SESSION['ERP_SESS_ID']; //- session id 
$enteredbyNm = $_SESSION['ERP_SESS_FULLNAME'];  //- session id  Name
$current_date = date("Y-m-d H:i:s");
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
$deptid = getdeptid($con, $sessionid); //- department id


//--For Add 
if (isset($_POST['rqstsbmt'])) {

    $deparment_id        = mysqli_real_escape_string($con, $_POST['deparment_id']);
    $deparment_hed       = mysqli_real_escape_string($con, $_POST['deparment_hed']);
    $enteredby           = mysqli_real_escape_string($con, $_POST['enteredby']);
    $entrydate           = mysqli_real_escape_string($con, $_POST['entrydate']);
    $organisation        = mysqli_real_escape_string($con, $_POST['org']);
    $purpose             = mysqli_real_escape_string($con, $_POST['purpose']);  //purpose column
    $amount              = mysqli_real_escape_string($con, $_POST['amnt']);

    $chqtyp              = mysqli_real_escape_string($con, $_POST['chqtyp']);
    $descrip             = mysqli_real_escape_string($con, $_POST['dscrptn']);
    $noofchq             = mysqli_real_escape_string($con, $_POST['noofchq']);
    $dprtmnt             = mysqli_real_escape_string($con, $_POST['dprtmnt']); //dprtmnt
    $approved_by         = '0';
    $status              = '1';
    $holdstatus          = '0';
    $aprvl_status        = '0';
    $stage_no            = '0';

    // ---- Generate unique cheque number ----
    $prrecd = mysqli_query($con, "SELECT chquniqnm FROM `chq_rqentry` WHERE  status='1' ORDER BY `id` DESC limit 1");
    $cntrd  = mysqli_num_rows($prrecd);
    if ($cntrd > 0) {
        $rqnodata = mysqli_fetch_object($prrecd);
        $pr_reqno    = $rqnodata->chquniqnm;
        $get         = explode("-", $pr_reqno);
        $incr        = $get[1] + 1;
        $str         = 'CHQREQ-';
        $str .= $incr;
        $chquniqnm  = $str;
    } else {
        $chquniqnm  = 'CHQREQ-1';
    }

    // ---- Purpose wise fields Purpose=1 (supplier)----
    if ($purpose == 1 || $purpose == 8) {
        if ($purpose == 1) {
            $propstyp         = '1';
        } else if ($purpose == 8) {
            $propstyp         = '8';
        }
        $prpsothrnm       = '';
        $prtyothrnm       = '';
        $prtynm           = mysqli_real_escape_string($con, $_POST['party']);
        //$subprjct         = '';
        //$prjct            = '';
        // ---- get first row prjnm and subprjId for main table ----
        $prjct    = isset($_POST['prjnm'][0])    ? mysqli_real_escape_string($con, $_POST['prjnm'][0])    : '';
        $subprjct = isset($_POST['subprjId'][0]) ? mysqli_real_escape_string($con, $_POST['subprjId'][0]) : '';
    } else {
        $propstyp         = '0';
        $prpsothrnm       = mysqli_real_escape_string($con, $_POST['others']);
        $prtyothrnm       = mysqli_real_escape_string($con, $_POST['partyone']);
        $prjct            = mysqli_real_escape_string($con, $_POST['prjct']);
        $subprjct         = mysqli_real_escape_string($con, $_POST['subprjct']);
        $prtynm           = '';

        /*//---Project Credit limit
            $subprj_value = '';
            $SprjCrL      = '';
            $SprjCrLId    = '';
            $sprjDRCRbalance = '';
            $totInprcesAmntSubprjwise = '';
            $subprj_Incvalue_SW = '';
            $balance_amount     = '';*/
    }

    if ($_FILES['atach_img']['name'] != '' && !empty($_FILES['atach_img']['name'])) {

        $bnkfile = pathinfo($_FILES['atach_img']['name'], PATHINFO_FILENAME); // Returns Filename without extention
        $bnkext = pathinfo($_FILES['atach_img']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
        $atach_img = $bnkfile . '-' . time() . '.' . $bnkext;
        move_uploaded_file($_FILES["atach_img"]["tmp_name"], 'cheque_requst_attachmt/' . $atach_img);
    } else {
        $atach_img = "";
    }

    //---Project Credit limit
    $subprj_value = mysqli_real_escape_string($con, $_POST['subprj_value']);
    $SprjCrL      = mysqli_real_escape_string($con, $_POST['SprjCrL']);
    $SprjCrLId    = mysqli_real_escape_string($con, $_POST['SprjCrLId']);
    $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']);
    $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
    $subprj_Incvalue_SW = str_replace(',', '', $_POST['subprj_Incvalue']);
    $balance_amount     = str_replace(',', '', $_POST['balnceAmntSuplr']);
    $H_PendingChequeEntry        = str_replace(',', '', $_POST['H_PendingChequeEntry']);
    $I_ApprovedChequeEntryNotIssued = str_replace(',', '', $_POST['I_ApprovedChequeEntryNotIssued']);

    $dcbal           = mysqli_real_escape_string($con, $_POST['dcbal'] ?? '0');
    $crlim           = mysqli_real_escape_string($con, $_POST['crlim'] ?? '0');
    $inprcsAmntS     = mysqli_real_escape_string($con, $_POST['inprocessAmntS'] ?? '0');
    $blncAmntSuplr   = mysqli_real_escape_string($con, $_POST['balnceAmntSuplr'] ?? '0');
    // ================================================================
    //  TRANSACTION START
    // ================================================================
    mysqli_begin_transaction($con);

    try {
        // ---- Insert main entry ----
        $sql_main = "INSERT INTO `chq_rqentry`(`enteredby`, `deparment_id`, `deparment_hed`, `entrydate`, `propstyp`, `prpsnm`, `prpsother`, `prtynm`, `prjct`, `subprjct`, `prtyother`, `noofchq`, `amount`, `organisation`,`chqtyp`, `descrip`, `dprtmnt`, `chquniqnm`, `prj_value_amnt`, `prj_credit_lmt_amnt`, `prj_drCr_blnc_amnt`, `prj_inprcs_amnt`, `prj_blnc_amnt`, `totsprjChqReqPendingAmount`, `totchequeReqAprved_but_NotSignChq`, `SprjCrLId`, `aprvl_status`, `stage_no`,`holdstatus`, `created_by`, `created_on`, `atach_img`, `status`, `approved_by`,`dcbal`,`crlim`,`inprcsAmntS`,`blncAmntSuplr`) VALUES ('$enteredby','$deparment_id','$deparment_hed','$entrydate','$propstyp','$purpose','$prpsothrnm','$prtynm','$prjct','$subprjct','$prtyothrnm','$noofchq','$amount','$organisation','$chqtyp','$descrip','$dprtmnt','$chquniqnm','$subprj_value','$SprjCrL','$sprjDRCRbalance','$totInprcesAmntSubprjwise','$subprj_Incvalue_SW', '$H_PendingChequeEntry', '$I_ApprovedChequeEntryNotIssued', '$SprjCrLId','$aprvl_status','$stage_no','$holdstatus','$sessionid','$current_date','$atach_img','$status','$approved_by','$dcbal','$crlim','$inprcsAmntS','$blncAmntSuplr')";

        $datamove = mysqli_query($con, $sql_main);
        if (!$datamove) throw new Exception("Main entry failed: " . mysqli_error($con));

        $last_id = mysqli_insert_id($con);

        // ---- Insert append rows (Supply only) ----
        if ($purpose == 1 || $purpose == 8) {
            $entity = count($_POST['prjnm']);
            $totalsum = 0;
            for ($i = 0; $i < $entity; $i++) {
                if ($_POST['po'][$i] != '' || $_POST['prjnm'][$i] != '') {

                    $po1                = mysqli_real_escape_string($con, $_POST['po'][$i]);   ///   $entity1  
                    $prj1               = mysqli_real_escape_string($con, $_POST['prjnm'][$i]);
                    $subprjId           = mysqli_real_escape_string($con, $_POST['subprjId'][$i]);
                    $totl_po_amnt       = mysqli_real_escape_string($con, $_POST['totl_po_amnt'][$i]);
                    $prj_po_order_pounid = mysqli_real_escape_string($con, $_POST['prj_po_order_pounid'][$i]);

                    $sql_apnd = "INSERT into `chq_rqentry_apnd`(chq_rqentryid,pono,project,subprjId,totl_po_amnt,total,prj_po_order_pounid) VALUES('$last_id','$po1','$prj1','$subprjId','$totl_po_amnt','$amount','$prj_po_order_pounid')";

                    $apnddatamove = mysqli_query($con, $sql_apnd);

                    if (!$apnddatamove) throw new Exception("Append row $i failed: " . mysqli_error($con));
                }
            }
        }

        // ---- Insert history table data ----

        $histry_msg          = "Cheque No.: $chquniqnm Has Been Added Successfully";
        $remarks             = "Request Raised";

        $sql_history =  "INSERT INTO `chq_rqentry_aprvl`(`chq_rqentry_id`, `aprvr_stg`, `history_stage_no`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$last_id','$aprvl_status','$stage_no', '$holdstatus', '$sessionid', '$descrip', '$current_date', '$remarks', '$ip_address')";

        $updthistory = mysqli_query($con, $sql_history);
        if (!$updthistory) throw new Exception("History insert failed: " . mysqli_error($con));

        mysqli_commit($con);

        // ---- Notification  ----
        if ($purpose == 1) {
            $project_id    = isset($_POST['prjnm'][0])    ? mysqli_real_escape_string($con, $_POST['prjnm'][0])    : '';
            $subprj_id = isset($_POST['subprjId'][0]) ? mysqli_real_escape_string($con, $_POST['subprjId'][0]) : '';
        } else {
            $project_id = $_POST['prjct'];
            $subprj_id  = $_POST['subprjct'];
        }

        $req_amount = $amount;
        $employeeid = getapprover($con, $menuid, $stage_no, $aprvl_status, $project_id, $subprj_id, $deptid, $req_amount, $sessionid);
        $approver_ids = explode(',', $employeeid);

        $notificationmsg = " Cheque Number - " . $chquniqnm .  " is  Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " pending for approval from Your Side";

        foreach ($approver_ids as $approver_id) {
            saveNotice($con, $last_id, "Cheque Request", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $current_date);
        }
        // ---- notification ----
        echo "<script>alert('Data Successfully inserted.');window.location.replace('chequeRequest_List.php');</script>";
    } catch (Exception $e) {

        mysqli_rollback($con);

        echo "<script>alert('Failed: " . addslashes($e->getMessage()) . "');window.location.replace('chequeRequest_add.php');</script>";
    }
}
//--- For Update
if (isset($_POST['updatesbmt'])) {
    //print_r($_POST);exit;
    $id                  = $_GET['id'];
    $ckhag               = mysqli_query($con, "SELECT chquniqnm FROM chq_rqentry WHERE id='$id'");
    $ftch_chqNo          = mysqli_fetch_object($ckhag);
    $chquniqnm           = $ftch_chqNo->chquniqnm;

    $deparment_id        = mysqli_real_escape_string($con, $_POST['deparment_id']);
    $deparment_hed       = mysqli_real_escape_string($con, $_POST['deparment_hed']);
    $enteredby           = mysqli_real_escape_string($con, $_POST['enteredby']);
    $entrydate           = mysqli_real_escape_string($con, $_POST['entrydate']);
    $organisation        = mysqli_real_escape_string($con, $_POST['org']);
    $purpose             = mysqli_real_escape_string($con, $_POST['purpose']);  //purpose column
    $amount              = mysqli_real_escape_string($con, $_POST['amnt']);

    $chqtyp              = mysqli_real_escape_string($con, $_POST['chqtyp']);
    $descrip             = mysqli_real_escape_string($con, $_POST['dscrptn']);
    $noofchq             = mysqli_real_escape_string($con, $_POST['noofchq']);
    $dprtmnt             = mysqli_real_escape_string($con, $_POST['dprtmnt']); //dprtmnt
    $approved_by         = '0';
    $status              = '1';
    $holdstatus          = '0';
    $aprvl_status        = '0';
    $stage_no            = '0';

    if ($purpose == 1 || $purpose == 8) {
        if ($purpose == 1) {
            $propstyp         = '1';
        } else if ($purpose == 8) {
            $propstyp         = '8';
        }
        $prpsothrnm       = '';
        $prtyothrnm       = '';
        $prtynm           = mysqli_real_escape_string($con, $_POST['party']);
        //$prjct            = '';
        //$subprjct         = '';
        //$ttl            = mysqli_real_escape_string($con,$_POST['ttl']);
        $prjct    = isset($_POST['prjnm'][0])    ? mysqli_real_escape_string($con, $_POST['prjnm'][0])    : '';
        $subprjct = isset($_POST['subprjId'][0]) ? mysqli_real_escape_string($con, $_POST['subprjId'][0]) : '';
    } else {
        $propstyp         = '0';
        $prpsothrnm       = mysqli_real_escape_string($con, $_POST['others']);
        $prtyothrnm       = mysqli_real_escape_string($con, $_POST['partyone']);
        $prjct            = mysqli_real_escape_string($con, $_POST['prjct']);
        $subprjct         = mysqli_real_escape_string($con, $_POST['subprjct']);
        $prtynm           = '';
        //$ttl            = '';

    }


    if ($_POST['existing_img'] != '' && $_FILES['atach_img']['name'] == FALSE) {
        $atach_img = $_POST['existing_img']; // old value
    } else if ($_FILES['atach_img']['name'] != '') {
        $bnkfile = pathinfo($_FILES['atach_img']['name'], PATHINFO_FILENAME); // Returns Filename without extention
        $bnkext = pathinfo($_FILES['atach_img']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
        $atach_img = $bnkfile . '-' . time() . '.' . $bnkext;
        move_uploaded_file($_FILES["atach_img"]["tmp_name"], 'cheque_requst_attachmt/' . $atach_img);
    } else {
        $atach_img = '';
    }

    //---Project Credit limit
    $subprj_value = mysqli_real_escape_string($con, $_POST['subprj_value']);
    $SprjCrL      = mysqli_real_escape_string($con, $_POST['SprjCrL']);
    $SprjCrLId    = mysqli_real_escape_string($con, $_POST['SprjCrLId']);
    $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']);
    $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
    $subprj_Incvalue_SW = str_replace(',', '', $_POST['subprj_Incvalue']);
    $balance_amount     = str_replace(',', '', $_POST['balnceAmntSuplr']);
    $H_PendingChequeEntry        = str_replace(',', '', $_POST['H_PendingChequeEntry']);
    $I_ApprovedChequeEntryNotIssued = str_replace(',', '', $_POST['I_ApprovedChequeEntryNotIssued']);

    $dcbal           = mysqli_real_escape_string($con, $_POST['dcbal'] ?? '0');
    $crlim           = mysqli_real_escape_string($con, $_POST['crlim'] ?? '0');
    $inprcsAmntS     = mysqli_real_escape_string($con, $_POST['inprocessAmntS'] ?? '0');
    $blncAmntSuplr   = mysqli_real_escape_string($con, $_POST['balnceAmntSuplr'] ?? '0');
    //-- old  
    //$datamove=mysqli_query($con,"UPDATE chq_rqentry SET organisation='$org' , dprtmnt = '$dprtmnt' , propstyp = '$prpstype',prpsnm='$purpose',prpsother='$prpsothrnm',prtynm='$prtynm',prjct='$prjct', prtyother='$prtyothrnm',amount='$amnt',chqtyp='$chqtyp',descrip='$dscrptn',atach_img='$atach_img',noofchq='$noofchq', deparment_id='$deparment_id', deparment_hed='$deparment_hed',`aprvl_status`='0',`holdstatus`='0',`created_by`='$createdby',`created_on`='$current_date',`status`='1',`approved_by`='$approved_by' WHERE `id`='$id'");
    //--New
    $datamove = mysqli_query($con, "UPDATE `chq_rqentry` SET `enteredby`='$enteredby',`deparment_id`='$deparment_id',`deparment_hed`='$deparment_hed',`entrydate`='$entrydate',`propstyp`='$propstyp',`prpsnm`='$purpose',`prpsother`='$prpsothrnm',`prtynm`='$prtynm',`prjct`='$prjct',`subprjct`='$subprjct',`prtyother`='$prtyothrnm',`noofchq`='$noofchq',`amount`='$amount',`organisation`='$organisation',`chqtyp`='$chqtyp',`descrip`='$descrip',`dprtmnt`='$dprtmnt', `prj_value_amnt`='$subprj_value', `prj_credit_lmt_amnt`='$SprjCrL', `prj_drCr_blnc_amnt`='$sprjDRCRbalance', `prj_inprcs_amnt`='$totInprcesAmntSubprjwise', `prj_blnc_amnt`= '$subprj_Incvalue_SW', `totsprjChqReqPendingAmount`='$H_PendingChequeEntry',`totchequeReqAprved_but_NotSignChq`='$I_ApprovedChequeEntryNotIssued', `SprjCrLId`='$SprjCrLId',`aprvl_status`='$aprvl_status',`holdstatus`='$holdstatus',`created_by`='$sessionid',`created_on`='$current_date',`atach_img`='$atach_img',`status`='$status',`approved_by`='$approved_by',`dcbal` = '$dcbal',`crlim` = '$crlim' ,`inprcsAmntS` = '$inprcsAmntS' ,`blncAmntSuplr` = '$blncAmntSuplr' WHERE `id`='$id' ");

    if ($datamove) {
        $datamove = mysqli_query($con, "DELETE FROM chq_rqentry_apnd WHERE `chq_rqentryid`='$id'");
        if ($purpose == 1 || $purpose == 8) {
            $entity = count($_POST['prjnm']);
            //echo $entity."<br><br><br><br>";
            $totalsum = 0;
            for ($i = 0; $i < $entity; $i++) {
                if ($_POST['po'][$i] != '' || $_POST['prjnm'][$i] != '') {
                    $po1                = mysqli_real_escape_string($con, $_POST['po'][$i]);   ///   $entity1
                    $prj1               = mysqli_real_escape_string($con, $_POST['prjnm'][$i]);
                    $subprjId           = mysqli_real_escape_string($con, $_POST['subprjId'][$i]);
                    $totl_po_amnt       = mysqli_real_escape_string($con, $_POST['totl_po_amnt'][$i]);
                    $prj_po_order_pounid = mysqli_real_escape_string($con, $_POST['prj_po_order_pounid'][$i]);

                    $apnddatamove = mysqli_query($con, "INSERT into `chq_rqentry_apnd`(chq_rqentryid,pono,project,subprjId,totl_po_amnt,total,prj_po_order_pounid) VALUES('$id','$po1','$prj1','$subprjId','$totl_po_amnt','$amount','$prj_po_order_pounid')");
                }
            }
            //$msg="Data Successfully Updated";
        } else {
            //$msg="Data Successfully Updated";
        }
        $histry_msg          = "Cheque No.: $chquniqnm Has Been Updated Successfully";
        $remarks             = "Updated";
        //--update history table after insert--
        $expnmsg_sql =  "UPDATE chq_rqentry_aprvl SET aprvr_stg ='94'  WHERE chq_rqentry_id = '" . $id . "'";
        $sql_query5 = mysqli_query($con, $expnmsg_sql);

        $updthistory = mysqli_query($con, "INSERT INTO `chq_rqentry_aprvl`(`chq_rqentry_id`, `aprvr_stg`, `history_stage_no`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$id','$aprvl_status','$stage_no', '$holdstatus', '$sessionid', '$descrip', '$current_date', '$remarks', '$ip_address')");

        //- notification --//
        if ($purpose == 1) {
            $project_id = isset($_POST['prjnm'][0])    ? mysqli_real_escape_string($con, $_POST['prjnm'][0])    : '';
            $subprj_id = isset($_POST['subprjId'][0]) ? mysqli_real_escape_string($con, $_POST['subprjId'][0]) : '';
        } else {
            $project_id = $_POST['prjct'];
            $subprj_id  = $_POST['subprjct'];
        }
        $req_amount = $amount;
        $employeeid = getapprover($con, $menuid, $stage_no, $aprvl_status, $project_id, $subprj_id, $deptid, $req_amount, $sessionid);
        $approver_ids = explode(',', $employeeid);

        $notificationmsg = " Cheque Number - " . $chquniqnm .  " is  Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " pending for approval from Your Side";

        foreach ($approver_ids as $approver_id) {
            saveNotice($con, $id, "Cheque Request", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $current_date);
        }
        //-- notification --/
        echo "<script>alert('Data Successfully Updated.');window.location.replace('chequeRequest_List.php');</script>";
    } else {
        $msg = "Failed to Insert;";
        echo "Error: " . mysqli_error($con); // Output error for debugging
        echo "<script>
                    alert('Data Failed to Update.');
                    window.location.replace('chequeRequest_add.php?id=" . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . "');
                </script>";
    }
}
?>
<?php
//---Get Current department head 
$dptsql = mysqli_query($con, "SELECT y.head_name FROM hr_department x, module_set_position y  WHERE x.id = y.position AND y.abbreviation = 'DH'  AND y.position = '" . $deptid . "'");
$ftch_dpt = mysqli_fetch_object($dptsql);
$dept_headapvl = $ftch_dpt->head_name;

//////////////////Retrive all data /////////////////
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = mysqli_query($con, "SELECT x.*,m.`fullname` AS `createdNam`FROM `chq_rqentry` x
            LEFT JOIN `mstr_emp` m ON x.created_by=m.id WHERE x.`status` = '1' AND x.`id`='$id' ");
    $fetch = mysqli_fetch_object($data);
    $mainId          = $fetch->id;
    $createdNam      = $fetch->createdNam;
    $entrydate       = $fetch->entrydate;
    $organisationId  = $fetch->organisation;
}
?>

<!-- <script>
        $(function(){    
            $('#org,#purpose,#chqtyp,#dprtmnt,#party,#prjct').select2();
        });
    </script> -->
<style>
    .field_mandatory {
        color: red;
    }
</style>
<script>
    function getcname() {
        var org = $("#org").val();
        var party = $("#party").val();
        var suplr_id = $("#party").val()
        var purpose = $("#purpose").val();
        // alert("org = "+org);
        //alert("party = " + party);
        if (party != '' && purpose == "1" && org != '') {
            //('dolrexpfrcoltn.php?eid='+idpass+'&ordrno='+ordrno)
            if (purpose == "1") {
                $('#orderdtls').load('projectpodata.php?suplr_pty=' + party + '&orgnsn=' + org).fadeIn('fast');
                $.ajax({
                    url: '<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/get_splrcrlmt_prj.php',
                    data: {
                        sup_id: party
                    },
                    dataType: 'json',
                    type: 'POST',
                    success: function(response) {

                        var rawCrLimit = response.suplramntcrltm;
                        var supplierCrLimit = parseFloat(rawCrLimit) || 0; // STORE IN CLOSURE VARIABLE

                        $("#Suplrcrlim").val(rawCrLimit);
                        $("#crlim").val(rawCrLimit + ' Cr');
                        $("#suplr_ovralid").val(response.suplr_ovralid);

                        $.ajax({
                            url: '<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php',
                            data: {
                                action: "suplrAmountdtls",
                                suplr_id: suplr_id
                            },
                            dataType: 'json',
                            type: 'POST',
                            success: function(response) {

                                var ReqPendingAmountAdj = parseFloat(response.ReqPendingAmountAdj) || 0;
                                var ReqPendingAmountJrnlExp = parseFloat(response.ReqPendingAmountJrnlExp) || 0;
                                var DirectDebitPendingPay = parseFloat(response.DirectDebitPendingPay) || 0;

                                $('#dcbal').val(response.debitCrdit);
                                $('#suplr_dcbal').val(response.suplr_dr_crVal2);
                                $('#inprocessAmntS').val(response.TotInprocss4Supplier);
                                $('#inpamS').val(response.TotInprocss4Supplier);
                                $('#pendingtoAsign').val(response.TotPendingPayAssign);
                                $('#bankimport').val(response.TotPending4BankImport);
                                $('#pendingtoApprove').val(response.TotPendingPayReq);
                                $('#chqReqapvednotcncl').val(response.chqReqapvednotcncl);
                                $("#adjPen").val(ReqPendingAmountAdj);
                                $("#jrnlExpPen").val(ReqPendingAmountJrnlExp);
                                $("#DirDbPen").val(DirectDebitPendingPay);

                                // USE CLOSURE VARIABLE — not DOM read
                                var drCrBalance = parseFloat(response.debitCrdit) || 0;
                                var inprocAmount = parseFloat(response.TotInprocss4Supplier) || 0;
                                var partyBalance = (supplierCrLimit + drCrBalance) - inprocAmount;

                                var balFormatted;
                                if (partyBalance === 0) {
                                    balFormatted = '0.00';
                                } else if (partyBalance < 0) {
                                    balFormatted = Math.abs(partyBalance).toFixed(2) + ' Dr';
                                } else {
                                    balFormatted = partyBalance.toFixed(2) + ' Cr';
                                }
                                $("#balnceAmntSuplr").val(balFormatted);
                            },
                            error: function(xhr, status, error) {
                                console.error('Supplier AJAX 2 Error:', error);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Supplier AJAX 1 Error:', error);
                    }
                });
            }

            $('#party_splr_one').show();
            $('#party_splr_two').show();
            $('#party_splr_three').show();
            $('#party_splr_four').show();
            $('#party_splr_five').show();

        } else if (party != '' && purpose == "8" && org != '') {
            if (purpose == "8") {
                $('#orderdtls').load('vndprojectpodata.php?suplr_pty=' + party + '&orgnsn=' + org).fadeIn('fast');
                $.ajax({
                    url: '<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php',
                    data: {
                        action: 'getProject&value',
                        vendornm: suplr_id,
                    },
                    type: 'POST',
                    success: function(response) {
                        var resp = JSON.parse(response);

                        var rawCrLimit = resp.crdtlmt;
                        var vendorCrLimit = parseFloat(rawCrLimit) || 0;

                        $("#Suplrcrlim").val(rawCrLimit);
                        $("#crlim").val(rawCrLimit + ' Cr');
                        $("#suplr_ovralid").val(resp.crdtlmtid);

                        $.ajax({
                            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                            data: {
                                action: 'totalamtreqVendorBasis',
                                vnd_id: suplr_id,
                            },
                            beforeSend: function() {
                                $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div></div>');
                            },
                            type: 'POST',
                            success: function(response) {
                                $("#Loader").html('');
                                var p = JSON.parse(response);

                                var DirectDebitPendingPay = p.DirectDebitPendingPay;
                                var ReqPendingAmountAdj = p.ReqPendingAmountAdj;
                                var ReqPendingAmountJrnlExp = p.ReqPendingAmountJrnlExp;
                                var TotPendingPayReq = p.TotPendingPayReq;
                                var TotPendingPayAssign = p.TotPendingPayAssign;
                                var TotPending4BankImport = p.TotPending4BankImport;
                                var debitCrdit = p.debitCrdit;
                                var TotInprocss4Vendor = p.TotInprocss4Vendor;

                                var dcNum = parseFloat(debitCrdit) || 0;
                                var debitCreditFrmted;
                                if (dcNum === 0) {
                                    debitCreditFrmted = '0.00';
                                } else if (dcNum > 0) {
                                    debitCreditFrmted = dcNum.toFixed(2) + ' Cr';
                                } else {
                                    debitCreditFrmted = Math.abs(dcNum).toFixed(2) + ' Dr';
                                }

                                var inpNum = parseFloat(TotInprocss4Vendor) || 0;
                                var inprocFrmted = inpNum === 0 ? '0.00' : inpNum.toFixed(2) + ' Dr';

                                $("#suplr_dcbal").val(debitCreditFrmted);
                                $("#dcbal").val(dcNum.toFixed(2));
                                $("#inprocessAmntS").val(inprocFrmted);
                                $("#pendingtoApprove").val(TotPendingPayReq);
                                $("#pendingtoAsign").val(TotPendingPayAssign);
                                $("#bankimport").val(TotPending4BankImport);
                                $("#adjPen").val(ReqPendingAmountAdj);
                                $("#jrnlExpPen").val(ReqPendingAmountJrnlExp);
                                $("#DirDbPen").val(DirectDebitPendingPay);

                                var drCrBalance = parseFloat(p.debitCrdit) || 0;
                                var inprocAmount = parseFloat(p.TotInprocss4Vendor) || 0;
                                var vend_balance = (vendorCrLimit + drCrBalance) - inprocAmount;

                                var balFrmted;
                                if (vend_balance === 0) {
                                    balFrmted = '0.00';
                                } else if (vend_balance < 0) {
                                    balFrmted = Math.abs(vend_balance).toFixed(2) + ' Dr';
                                } else {
                                    balFrmted = vend_balance.toFixed(2) + ' Cr';
                                }
                                $("#balnceAmntSuplr").val(balFrmted);
                            },
                            error: function(xhr, status, error) {
                                console.error('Vendor AJAX 2 Error:', error);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Vendor AJAX 1 Error:', error);
                    }
                });
            }
            $('#party_splr_one').show();
            $('#party_splr_two').show();
            $('#party_splr_three').show();
            $('#party_splr_four').show();
            $('#party_splr_five').show();
        } else {
            $('#orderdtls').hide();
            $('#party_splr_one').hide();
            $('#party_splr_two').hide();
            $('#party_splr_three').hide();
            $('#party_splr_four').hide();
            $('#party_splr_five').hide();
        }
    }
</script>
<script>
    $(document).ready(function() {
        $("#rqstsbmt").click(function() {
            var org = $("#org").val();
            var purpose = $("#purpose").val();
            var amnt = parseFloat($("#amnt").val()) || 0;
            var chqtyp = $("#chqtyp").val();
            var others = $("#others").val();
            var partyone = $("#partyone").val();
            var dscrptn = $("#dscrptn").val();
            var party = $("#party").val();
            var prjct = $("#prjct").val();
            var subprjct = $("#subprjct").val();
            var atach_img = $("#atach_img").val();
            var noofchq = $("#noofchq").val();
            var dprtmnt = $("#dprtmnt").val();

            var totl_chqe_amnt = parseFloat($("#totl_chqe_amnt").val()) || 0;
            var totl_used_amt = parseFloat($("#totl_used_amt").val()) || 0;
            var remain_amt = totl_chqe_amnt - totl_used_amt;
            var suplrBlnc = $("#balnceAmntSuplr").val();

            // Project balance
            var subprj_Incvalue = ($("#subprj_Incvalue").val() || "").trim();
            var total_prjBalance = parseFloat(subprj_Incvalue) || 0;
            
            var remen_chqe_amt = parseFloat($("#remen_chqe_amt").val());

            //--- show error
            function showError(inputSelector, errorDivId, msgId, message) {
                $(inputSelector).css("border", "2px solid #ec1313");
                $("#" + msgId).html(message);
                $("#" + errorDivId).show().delay(6000).fadeOut();
                $(inputSelector).focus();
            }

            //--- clear border
            function clearBorder(selector) {
                $(selector).css("border", "1px solid #D3D3D3");
            }

            //--- Organisation
            if (org == '') {
                showError('#org', 'errororg', 'orgmsg', '! Please Select The Organisation');
                return false;
            }
            //---  Purpose
            clearBorder('#org');
            if (purpose == '') {
                showError('#purpose', 'errorpurps', 'purpsmsg', '! Please Select The Purpose');
                return false;
            }

            //--- Party (Supply only)
            clearBorder('#purpose');
            if (purpose == '1' && party == '') {
                showError('#party', 'errorprty', 'prtymsg', '! Please Select The Party Name');
                return false;
            }

            //--- Table row validation- prjnm, po, totl_po_amnt (Supply only)
            var isValid = true;
            var supplyPrjId = '';
            $(".prjnm").each(function() {
                var $row = $(this).closest('tr');
                var po = $row.find('.po').val();
                var subprjId = $row.find('.subprjId').val();
                var totl_po_amnt = $row.find('.totl_po_amnt').val();
                var prjnm = $(this).val();
                supplyPrjId = $(this).val();

                if ((purpose == '1' || purpose == '8') && party != '' && prjnm == '') {
                    $("#tblmsg").html("! Please Select Project");
                    $("#errortbl").show().delay(6000).fadeOut();
                    $(this).focus();
                    isValid = false;
                    return false; // break .each()
                } else if ((purpose == '1' || purpose == '8') && party != '' && subprjId == '') {
                    $("#tblmsg").html("! Please Select Sub Project");
                    $("#errortbl").show().delay(6000).fadeOut();
                    $(this).focus();
                    isValid = false;
                    return false; // break .each()
                } else if ((purpose == '1' || purpose == '8') && party != '' && po == '') {
                    $("#tblmsg").html("! Please Select PO / JO No");
                    $("#errortbl").show().delay(6000).fadeOut();
                    $row.find('.po').focus();
                    isValid = false;
                    return false;
                } else if ((purpose == '1' || purpose == '8') && party != '' && (totl_po_amnt == '' || totl_po_amnt == '0.00' || totl_po_amnt == '0')) {
                    $("#tblmsg").html("! Amount 0 Not Allowed / Please Provide PO / JO Amount");
                    $("#errortbl").show().delay(6000).fadeOut();
                    $row.find('.totl_po_amnt').focus();
                    isValid = false;
                    return false;
                }
            });

            if (!isValid) return false; // stops form submit

            //--- Others Purpose (non-Supply)
            if (purpose != '1' && purpose != '8' && others == '') {
                showError('#others', 'errorothr', 'othrmsg', '! Please Enter Other Purpose Name');
                return false;
            }

            //--- Party Name (non-Supply)
            clearBorder('#others');
            if (purpose != '1' && purpose != '8' && partyone == '') {
                clearBorder('#purpose');
                showError('#partyone', 'errorptyone', 'ptyonemsg', '! Please Enter Other Party Name');
                return false;
            }

            //--- Project (non-Supply)
            clearBorder('#partyone');
            if (purpose != '1' && purpose != '8' && prjct == '') {
                clearBorder('#purpose,#others,#partyone');
                showError('#prjct', 'errorprjct', 'prjctmsg', '! Please Select Project Name');
                return false;
            }

            //--- Sub Project (non-Supply)
            clearBorder('#prjct');
            if (purpose != '1' && purpose != '8' && subprjct == '') {
                clearBorder('#purpose,#others,#partyone,#prjct');
                showError('#subprjct', 'errorsubprjct', 'subprjctmsg', '! Please Select Sub Project Name');
                return false;
            }

            //--- Amount empty or zero
            clearBorder('#subprjct');
            if (amnt == '' || amnt == 0) {
                clearBorder('#purpose,#partyone,#po');
                showError('#amnt', 'erroramnt', 'amntmsg', '! Please Enter Amount Zero Not Allow');
                return false;
            }

            //--- Amount vs remain_amt (Only For Supply)
            if ((purpose == '1' || purpose == '8') && amnt > remain_amt) {
                $("#amnt").val("");
                alert("You are requesting above amount Rs." + totl_chqe_amnt + ". Please request less or equal to Rs." + remain_amt);
                $("#amnt").css("border", "2px solid #ec1313");
                $("#amnt").focus();
                return false;
            }

            if ((purpose == '1' || purpose == '8') && amnt > suplrBlnc) {
                $("#amnt").val("");
                alert("You are requesting above Balance amount. Please request less or equal to Rs." + suplrBlnc);
                $("#amnt").css("border", "2px solid #ec1313");
                $("#amnt").focus();
                return false;
            }

            //--- Amount vs Project Balance 
            /*if(total_prjBalance <= 0){
                    // Dr balance or zero — no funds at all
                    alert("Insufficient Project Balance. Current Balance: " + subprj_Incvalue);
                    $("#subprj_Incvalue_SW").css("border", "2px solid #ec1313");
                    $("#amnt").focus();
                    return false;
                }
            
                if(amnt > total_prjBalance){
                    // Amount exceeds available Cr balance
                    alert("Amount Rs." + amnt + " exceeds Project Balance Rs." + total_prjBalance + ". Please enter amount less or equal to Project Balance.");
                    $("#amnt").css("border", "2px solid #ec1313");
                    $("#amnt").focus();
                    return false;
                }*/

            // Get correct project ID based on purpose type
            var prjid_data = (purpose == '1' || purpose == '8') ? supplyPrjId : prjct;

            var skipBalanceCheck = (prjid_data == '130' || prjid_data == '223' || prjid_data == '6' || prjid_data == '263');

            if (!skipBalanceCheck) {
                if (total_prjBalance <= 0) {
                    alert("Insufficient Project Balance. Current Balance: " + subprj_Incvalue);
                    $("#subprj_Incvalue_SW").css("border", "2px solid #ec1313");
                    $("#amnt").focus();
                    return false;
                }

                if (amnt > total_prjBalance) {
                    alert("Amount Rs." + amnt + " exceeds Project Balance Rs." + total_prjBalance + ". Please enter amount less or equal to Project Balance.");
                    $("#amnt").css("border", "2px solid #ec1313");
                    $("#amnt").focus();
                    return false;
                }
                
                if (amnt > remen_chqe_amt) {
                    alert("Amount Rs." + amnt + " exceeds Cheque Amount Balance Rs." + remen_chqe_amt + ". Please enter amount less or equal to Remaining Cheque Amount.");
                    $("#amnt").css("border", "2px solid #ec1313");
                    $("#amnt").focus();
                    return false;
                }
            }

            //--- Number of Cheques
            clearBorder('#amnt');
            if (noofchq == '') {
                clearBorder('#purpose,#amnt');
                showError('#noofchq', 'errornochq', 'nochqmsg', '! Please Enter Number of Cheques');
                return false;
            }

            //--- Cheque Type
            clearBorder('#noofchq');
            if (chqtyp == '') {
                clearBorder('#purpose,#amnt,#noofchq');
                showError('#chqtyp', 'errorchqtyp', 'chqtypmsg', '! Please Select The Cheque Type');
                return false;
            }

            //--- Department
            clearBorder('#chqtyp');
            if (dprtmnt == '') {
                clearBorder('#purpose,#amnt,#chqtyp');
                showError('#dprtmnt', 'errordptmt', 'dptmtmsg', '! Please Select The Department');
                return false;
            }

            //--- Description
            clearBorder('#dprtmnt');
            if (dscrptn == '') {
                clearBorder('#purpose,#dprtmnt,#chqtyp');
                showError('#dscrptn', 'errordscrptn', 'dscrptnmsg', '! Please Enter The Description');
                return false;
            }

            //--- Attachment
            clearBorder('#dscrptn');
            if (atach_img == '') {
                clearBorder('#purpose,#dprtmnt,#chqtyp');
                showError('#atach_img', 'erroratach_img', 'atach_imgmsg', '! Please Provide Attachment');
                return false;
            }

            // all passed
            return true;
        });
    });
</script>
<script type="text/javascript">
    function resetProjectDependentFields() {
        $("#prjct").val("").trigger("change");
        $("#subprjct").val("").trigger("change");

        $("#orderdtls").find(".prjnm, .subprjId, .po, .totl_po_amnt").val("");
        $("#orderdtls").find(".prjnm").trigger("change");

        $("#subprj_value").val("");
        $("#SprjCrL").val("");
        $("#SprjCrLId").val("");
        $("#sprjDRCRbalance_sw").val("");
        $("#sprjDRCRbalance").val("");
        $("#sprjOveralCollection").val("");
        $("#sprjOveralPaidAmount").val("");
        $("#totInprcesAmntSubprjwise").val("");
        $("#totPenPayreqSubprjWise").val("");
        $("#totPenPayAsignSubprjWise").val("");
        $("#totPenBankImpSubprjWise").val("");
        $("#H_PendingChequeEntry").val("");
        $("#I_ApprovedChequeEntryNotIssued").val("");
        $("#subprj_Incvalue_SW").val("");
        $("#subprj_Incvalue").val("");

        $("#dcbal").val("");
        $("#suplr_dcbal").val("");
        $("#inprocessAmntS").val("");
        $("#inpamS").val("");
        $("#pendingtoAsign").val("");
        $("#bankimport").val("");
        $("#pendingtoApprove").val("");
        $("#chqReqapvednotcncl").val("");
        $("#adjPen").val("");
        $("#jrnlExpPen").val("");
        $("#DirDbPen").val("");
        $("#balnceAmntSuplr").val("");
        $("#crlim").val("");
        $("#Suplrcrlim").val("");
        $("#suplr_ovralid").val("");

        $("#orderdtls").empty().hide();
    }
    $(function() {
        //---New 
        $("#purpose").change(function () {

            $("#party").val("").trigger("change");
        
            var purpose = $(this).val();
            
            if (purpose == '1' || purpose == '8') {
        
                // Show
                $("#prtybox").show();
                $("#prtwo").show();
        
                $('#party_splr_one').show();
                $('#party_splr_two').show();
                $('#party_splr_three').show();
                $('#party_splr_four').show();
                $('#party_splr_five').show();
        
                // Hide
                $("#otr").hide();
                $("#prone").hide();
                $("#prthree").hide();
                $("#prtfour").hide();
        
                // Load project PO data
                $('#orderdtls').load('projectpodata.php').show();
        
            } else {
                $("#prone").show();
                $("#prthree").show();
                $("#prtfour").show();
                $("#otr").show();
        
                // Hide everything
                $("#prtwo").hide();
                $("#prtybox").hide();
                $('#party_splr_one').hide();
                $('#party_splr_two').hide();
                $('#party_splr_three').hide();
                $('#party_splr_four').hide();
                $('#party_splr_five').hide();
        
                $('#orderdtls').hide();
            }
        });

        $("#org").change(function() {
            $("#purpose").val("").trigger("change");
            if ($(this).val() == '') {
                $("#prtwo").hide();
                $("#prone").hide(); //prone
                $("#otr").hide();
                $("#prtybox").hide();
                $('#orderdtls').hide();
                $('#party_splr_one').hide();
                $('#party_splr_two').hide();
                $('#party_splr_three').hide();
                $('#party_splr_four').hide();
                $('#party_splr_five').hide();
                //$('#orderdtls').load('projectpodata.php').fadeOut('fast');
            }
        });

        $("#party").on('change', function() {
            Callreset('P1');
            //getcname();      
        });
    });
</script>
<script>
    // function getrequestvalue(){
    //     var purpose = $("#purpose").val();
    //     var ttleamnt = $("#ttleamnt").val();
    //     var amnt = $("#amnt").val();
    //     if(purpose =='1' && Number(amnt) > Number(ttleamnt)) {otr
    //         $("#amnt").val("");
    //         alert("Amount Should be less or equal to Amount This =" +ttleamnt);
    //         $("#amnt").css("border","1px solid #ec1313");
    //         $("#amnt").focus();
    //     }
    // }
    function Callreset(Stype) {
        if (Stype == 'P1') {
            //$("#subPrj").html('<option value=""> --- Select Sub-Project --- </option>');
            $("#subprj_value").val('');
            $("#SprjCrL").val('');
            $("#sprjDRCRbalance_sw").val('');
            $("#sprjDRCRbalance").val('');
            $("#sprjOveralCollection").val('');
            $("#sprjOveralPaidAmount").val('');
            $("#totInprcesAmntSubprjwise").val('');
            $("#totPenPayreqSubprjWise").val('');
            $("#totPenPayAsignSubprjWise").val('');
            $("#totPenBankImpSubprjWise").val('');
            $("#subprj_Incvalue_SW").val('');
            $("#subprj_Incvalue").val('');
            $("#totsprjChqReqPendingAmount").val(''); //--Cheque pending
            $("#totchequeReqAprved_but_NotSignChq").val(''); //--Cheque approved but not assign
        }
    }
</script>

<?php
// Check if 'id' exists in the URL parameters
if (isset($_GET['id'])) {
?>
    <script type="text/javascript">
        // Execute the function as soon as the page is fully loaded
        window.onload = function() {
            getcname2();
        };

        function getcname2() {
            // 1. Define your variables FIRST before using them
            var party = document.getElementById("party").value;
            var org = document.getElementById("org") ? document.getElementById("org").value : '';
            var purpose = document.getElementById("purpose").value;

            // 3. First AJAX Call
            if(purpose == "1" && party != '' && org != '') {
                //$('#orderdtls').load('projectpodata.php?suplr_pty=' + party + '&orgnsn=' + org).fadeIn('fast');
                $.ajax({
                    url: '<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/get_splrcrlmt_prj.php',
                    data: {
                        sup_id: party
                    },
                    dataType: 'json',
                    type: 'POST',
                    success: function(response) {
                        var rawCrLimit = response.suplramntcrltm;
                        var supplierCrLimit = parseFloat(rawCrLimit) || 0;

                        $("#Suplrcrlim").val(rawCrLimit);
                        $("#crlim").val(rawCrLimit + ' Cr');
                        $("#suplr_ovralid").val(response.suplr_ovralid);

                        // 4. Second AJAX Call (Fixed: changed undefined suplr_id to party)
                        $.ajax({
                            url: '<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php',
                            data: {
                                action: "suplrAmountdtls",
                                suplr_id: party
                            },
                            dataType: 'json',
                            type: 'POST',
                            success: function(response) {
                                var ReqPendingAmountAdj = parseFloat(response.ReqPendingAmountAdj) || 0;
                                var ReqPendingAmountJrnlExp = parseFloat(response.ReqPendingAmountJrnlExp) || 0;
                                var DirectDebitPendingPay = parseFloat(response.DirectDebitPendingPay) || 0;

                                $('#dcbal').val(response.debitCrdit);
                                $('#suplr_dcbal').val(response.suplr_dr_crVal2);
                                $('#inprocessAmntS').val(response.TotInprocss4Supplier);
                                $('#inpamS').val(response.TotInprocss4Supplier);
                                $('#pendingtoAsign').val(response.TotPendingPayAssign);
                                $('#bankimport').val(response.TotPending4BankImport);
                                $('#pendingtoApprove').val(response.TotPendingPayReq);
                                $('#chqReqapvednotcncl').val(response.chqReqapvednotcncl);
                                $("#adjPen").val(ReqPendingAmountAdj);
                                $("#jrnlExpPen").val(ReqPendingAmountJrnlExp);
                                $("#DirDbPen").val(DirectDebitPendingPay);

                                var drCrBalance = parseFloat(response.debitCrdit) || 0;
                                var inprocAmount = parseFloat(response.TotInprocss4Supplier) || 0;
                                var partyBalance = (supplierCrLimit + drCrBalance) - inprocAmount;
                                var balFormatted;

                                if (partyBalance === 0) {
                                    balFormatted = '0.00';
                                } else if (partyBalance < 0) {
                                    balFormatted = Math.abs(partyBalance).toFixed(2) + ' Dr';
                                } else {
                                    balFormatted = partyBalance.toFixed(2) + ' Cr';
                                }

                                $("#balnceAmntSuplr").val(balFormatted);
                            },
                            error: function(xhr, status, error) {
                                console.error('Supplier AJAX 2 Error:', error);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Supplier AJAX 1 Error:', error);
                    }
                });
                
            } else if(purpose == "8" && party != '' && org != '') {
                //$('#orderdtls').load('vndprojectpodata.php?suplr_pty=' + party + '&orgnsn=' + org).fadeIn('fast');
                $.ajax({
                    url: '<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php',
                    data: {
                        action: 'getProject&value',
                        vendornm: party
                    },
                    type: 'POST',
                    success: function(response) {
                        var resp = JSON.parse(response);

                        var rawCrLimit = resp.crdtlmt;
                        var vendorCrLimit = parseFloat(rawCrLimit) || 0;

                        $("#Suplrcrlim").val(rawCrLimit);
                        $("#crlim").val(rawCrLimit + ' Cr');
                        $("#suplr_ovralid").val(resp.crdtlmtid);

                        $.ajax({
                            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                            data: {
                                action: 'totalamtreqVendorBasis',
                                vnd_id: party,
                            },
                            beforeSend: function() {
                                $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div></div>');
                            },
                            type: 'POST',
                            success: function(response) {
                                $("#Loader").html('');
                                var p = JSON.parse(response);

                                var DirectDebitPendingPay = p.DirectDebitPendingPay;
                                var ReqPendingAmountAdj = p.ReqPendingAmountAdj;
                                var ReqPendingAmountJrnlExp = p.ReqPendingAmountJrnlExp;
                                var TotPendingPayReq = p.TotPendingPayReq;
                                var TotPendingPayAssign = p.TotPendingPayAssign;
                                var TotPending4BankImport = p.TotPending4BankImport;
                                var debitCrdit = p.debitCrdit;
                                var TotInprocss4Vendor = p.TotInprocss4Vendor;

                                var dcNum = parseFloat(debitCrdit) || 0;
                                var debitCreditFrmted;
                                if (dcNum === 0) {
                                    debitCreditFrmted = '0.00';
                                } else if (dcNum > 0) {
                                    debitCreditFrmted = dcNum.toFixed(2) + ' Cr';
                                } else {
                                    debitCreditFrmted = Math.abs(dcNum).toFixed(2) + ' Dr';
                                }

                                var inpNum = parseFloat(TotInprocss4Vendor) || 0;
                                var inprocFrmted = inpNum === 0 ? '0.00' : inpNum.toFixed(2) + ' Dr';

                                $("#suplr_dcbal").val(debitCreditFrmted);
                                $("#dcbal").val(dcNum.toFixed(2));
                                $("#inprocessAmntS").val(inprocFrmted);
                                $("#pendingtoApprove").val(TotPendingPayReq);
                                $("#pendingtoAsign").val(TotPendingPayAssign);
                                $("#bankimport").val(TotPending4BankImport);
                                $("#adjPen").val(ReqPendingAmountAdj);
                                $("#jrnlExpPen").val(ReqPendingAmountJrnlExp);
                                $("#DirDbPen").val(DirectDebitPendingPay);

                                var drCrBalance = parseFloat(p.debitCrdit) || 0;
                                var inprocAmount = parseFloat(p.TotInprocss4Vendor) || 0;
                                var vend_balance = (vendorCrLimit + drCrBalance) - inprocAmount;

                                var balFrmted;
                                if (vend_balance === 0) {
                                    balFrmted = '0.00';
                                } else if (vend_balance < 0) {
                                    balFrmted = Math.abs(vend_balance).toFixed(2) + ' Dr';
                                } else {
                                    balFrmted = vend_balance.toFixed(2) + ' Cr';
                                }
                                $("#balnceAmntSuplr").val(balFrmted);
                            },
                            error: function(xhr, status, error) {
                                console.error('Vendor AJAX 2 Error:', error);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Vendor AJAX 1 Error:', error);
                    }
                });
                
            }
            $('#party_splr_one').show();
            $('#party_splr_two').show();
            $('#party_splr_three').show();
            $('#party_splr_four').show();
            $('#party_splr_five').show();

        }
    </script>


<?php
} // End of PHP if condition
?>

<script type="text/javascript">
    $(document).ready(function() {
        window.modalXhr = null;
        window.modalXhr3 = null;

        getPartyDtls = function() {
            var purpse = $("#purpose").val();
            var suplr_id = $("#party").val();
            if ($.trim(purpse) === "1") {

                $.ajax({
                    url: '<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/get_splrcrlmt_prj.php',
                    data: {
                        sup_id: suplr_id
                    },
                    dataType: 'json',
                    type: 'POST',
                    success: function(response) {

                        var rawCrLimit = response.suplramntcrltm;
                        var supplierCrLimit = parseFloat(rawCrLimit) || 0;

                        $("#Suplrcrlim").val(rawCrLimit);
                        $("#crlim").val(rawCrLimit + ' Cr');
                        $("#suplr_ovralid").val(response.suplr_ovralid);

                        $.ajax({
                            url: '<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php',
                            data: {
                                action: "suplrAmountdtls",
                                suplr_id: suplr_id
                            },
                            dataType: 'json',
                            type: 'POST',
                            success: function(response) {

                                var ReqPendingAmountAdj = parseFloat(response.ReqPendingAmountAdj) || 0;
                                var ReqPendingAmountJrnlExp = parseFloat(response.ReqPendingAmountJrnlExp) || 0;
                                var DirectDebitPendingPay = parseFloat(response.DirectDebitPendingPay) || 0;

                                $('#dcbal').val(response.debitCrdit);
                                $('#suplr_dcbal').val(response.suplr_dr_crVal2);
                                $('#inprocessAmntS').val(response.TotInprocss4Supplier);
                                $('#inpamS').val(response.TotInprocss4Supplier);
                                $('#pendingtoAsign').val(response.TotPendingPayAssign);
                                $('#bankimport').val(response.TotPending4BankImport);
                                $('#pendingtoApprove').val(response.TotPendingPayReq);
                                $('#chqReqapvednotcncl').val(response.chqReqapvednotcncl);
                                $("#adjPen").val(ReqPendingAmountAdj);
                                $("#jrnlExpPen").val(ReqPendingAmountJrnlExp);
                                $("#DirDbPen").val(DirectDebitPendingPay);

                                var drCrBalance = parseFloat(response.debitCrdit) || 0;
                                var inprocAmount = parseFloat(response.TotInprocss4Supplier) || 0;
                                var partyBalance = (supplierCrLimit + drCrBalance) - inprocAmount;

                                var balFormatted;
                                if (partyBalance === 0) {
                                    balFormatted = '0.00';
                                } else if (partyBalance < 0) {
                                    balFormatted = Math.abs(partyBalance).toFixed(2) + ' Dr';
                                } else {
                                    balFormatted = partyBalance.toFixed(2) + ' Cr';
                                }
                                $("#balnceAmntSuplr").val(balFormatted);
                            },
                            error: function(xhr, status, error) {
                                console.error('Supplier AJAX 2 Error:', error);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Supplier AJAX 1 Error:', error);
                    }
                });

            } else if ($.trim(purpse) === "8") {
                $.ajax({
                    url: '<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php',
                    data: {
                        action: 'getProject&value',
                        vendornm: suplr_id
                    },
                    type: 'POST',
                    success: function(response) {
                        var resp = JSON.parse(response);

                        var rawCrLimit = resp.crdtlmt;
                        var vendorCrLimit = parseFloat(rawCrLimit) || 0;

                        $("#Suplrcrlim").val(rawCrLimit);
                        $("#crlim").val(rawCrLimit + ' Cr');
                        $("#suplr_ovralid").val(resp.crdtlmtid);

                        $.ajax({
                            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                            data: {
                                action: 'totalamtreqVendorBasis',
                                vnd_id: suplr_id,
                            },
                            beforeSend: function() {
                                $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div></div>');
                            },
                            type: 'POST',
                            success: function(response) {
                                $("#Loader").html('');
                                var p = JSON.parse(response);

                                var DirectDebitPendingPay = p.DirectDebitPendingPay;
                                var ReqPendingAmountAdj = p.ReqPendingAmountAdj;
                                var ReqPendingAmountJrnlExp = p.ReqPendingAmountJrnlExp;
                                var TotPendingPayReq = p.TotPendingPayReq;
                                var TotPendingPayAssign = p.TotPendingPayAssign;
                                var TotPending4BankImport = p.TotPending4BankImport;
                                var debitCrdit = p.debitCrdit;
                                var TotInprocss4Vendor = p.TotInprocss4Vendor;

                                var dcNum = parseFloat(debitCrdit) || 0;
                                var debitCreditFrmted;
                                if (dcNum === 0) {
                                    debitCreditFrmted = '0.00';
                                } else if (dcNum > 0) {
                                    debitCreditFrmted = dcNum.toFixed(2) + ' Cr';
                                } else {
                                    debitCreditFrmted = Math.abs(dcNum).toFixed(2) + ' Dr';
                                }

                                var inpNum = parseFloat(TotInprocss4Vendor) || 0;
                                var inprocFrmted = inpNum === 0 ? '0.00' : inpNum.toFixed(2) + ' Dr';

                                $("#suplr_dcbal").val(debitCreditFrmted);
                                $("#dcbal").val(dcNum.toFixed(2));
                                $("#inprocessAmntS").val(inprocFrmted);
                                $("#pendingtoApprove").val(TotPendingPayReq);
                                $("#pendingtoAsign").val(TotPendingPayAssign);
                                $("#bankimport").val(TotPending4BankImport);
                                $("#adjPen").val(ReqPendingAmountAdj);
                                $("#jrnlExpPen").val(ReqPendingAmountJrnlExp);
                                $("#DirDbPen").val(DirectDebitPendingPay);

                                var drCrBalance = parseFloat(p.debitCrdit) || 0;
                                var inprocAmount = parseFloat(p.TotInprocss4Vendor) || 0;
                                var vend_balance = (vendorCrLimit + drCrBalance) - inprocAmount;

                                var balFrmted;
                                if (vend_balance === 0) {
                                    balFrmted = '0.00';
                                } else if (vend_balance < 0) {
                                    balFrmted = Math.abs(vend_balance).toFixed(2) + ' Dr';
                                } else {
                                    balFrmted = vend_balance.toFixed(2) + ' Cr';
                                }
                                $("#balnceAmntSuplr").val(balFrmted);
                            },
                            error: function(xhr, status, error) {
                                console.error('Vendor AJAX 2 Error:', error);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Vendor AJAX 1 Error:', error);
                    }
                });
            }
        };

        // ---------------- Supplier-only helpers: always defined ----------------

        detialmodels = function(usrtype, clickedInputField) {
            if (window.modalXhr) {
                window.modalXhr.abort();
            }
            $("#invdtlmodbdy").html("");
            $("#invdtlmodhead").html("Supplier Invoice Details");
            var action = "";
            var variable1 = '';
            var variable2 = '';
            var variable3 = '';
            var suplirid = '';
            var totl_inpamntS = '';
            var pendingtoAsign = '';
            var pendingtoApprove = '';
            var penToBankingImport = '';
            var chqReqapvednotcncl = '';
            var adjPen = '';
            var jrnlExpPen = '';
            var DirDbPen = '';
            var splrnm = $('#party').val();
            if (clickedInputField == 'detailsView') {
                action = "detailsView";
                suplirid = splrnm;
                totl_inpamntS = $('#inpamS').val();
                pendingtoAsign = $('#pendingtoAsign').val();
                pendingtoApprove = $('#pendingtoApprove').val();
                penToBankingImport = $('#bankimport').val();
                chqReqapvednotcncl = $('#chqReqapvednotcncl').val();
                adjPen = $("#adjPen").val();
                jrnlExpPen = $("#jrnlExpPen").val();
                DirDbPen = $("#DirDbPen").val();
                $("#invdtlmodhead").html('Tottal Inprocess Amount Details');
            } else if (clickedInputField == 'suplrCreditLimit_dtls') {
                action = "suplrCreditLimit_dtls";
                suplirid = $('#suplr_ovralid').val();
                $("#invdtlmodhead").html('Supplier Credit Limit Details');
            }
            window.modalXhr = $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php",
                type: "POST",
                data: {
                    action: action,
                    suplirid: suplirid,
                    totl_inpamntS: totl_inpamntS,
                    usrtype: usrtype,
                    pendingtoAsign: pendingtoAsign,
                    pendingtoApprove: pendingtoApprove,
                    penToBankingImport: penToBankingImport,
                    chqReqapvednotcncl: chqReqapvednotcncl,
                    variable1: adjPen,
                    variable2: jrnlExpPen,
                    variable3: DirDbPen,
                },
                success: function(res) {
                    $("#invdtlmodbdy").html(res);
                }
            });
        };

        showSupplierledger = function() {
            var splrnm_id = $('#party').val();
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php",
                type: "POST",
                data: {
                    action: "showsupplierledgerstmt",
                    cust_id: splrnm_id,
                },
                success: function(res) {
                    $(".modal-title").html("Supplier Ledger Statement");
                    $(".modal-body").html(res);
                }
            });
        };

        extractDetailsFor_InprocesAmntdtls = function(usrtype, action, suplir_id) {
            var amnt = '';
            $("#invdtlmodhead_dtls").html('Supplier Payment Inprocess Amount Details');
            if (action == "inprcesAmntAlldetails" && usrtype == "inprocessAmntPending") {
                amnt = $('#pendingtoApprove').val();
            }
            if (action == "inprcesAmntAllBnkImptdetails" && usrtype == "inprocessAmntBnkImpt") {
                amnt = $('#bankimport').val();
            }
            if (action == "inprcesAmntAllFinlAsigndetails" && usrtype == "inprocessAmntFinlAsign") {
                amnt = $('#pendingtoAsign').val();
            }
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php",
                type: "POST",
                data: {
                    action: action,
                    suplir_id: suplir_id,
                    usrtype: usrtype,
                    amnt: amnt
                },
                success: function(res) {
                    $("#invdtlmodbdy_dtls").html(res);
                }
            });
        };

        extractDetails = function(usrtype, clickedInputField) {
            if (clickedInputField != 'getSubdetails') {
                if (window.modalXhr) {
                    window.modalXhr.abort();
                }
            } else {
                if (window.modalXhr3) {
                    window.modalXhr3.abort();
                }
            }
            var VendorcrlimitID = $("#suplr_ovralid").val();
            var jocrlimid = $("#jocrlimid").val();
            var vnd_id = $('#party').val();
            var j_o_no = $('#jobodrnum').val();
            var p_no = $('#prjnm').val() || $('#prjct').val() || '';
            var action = "";
            var variable1 = '';
            var variable2 = '';
            var variable3 = '';
            var variable4 = '';
            var variable5 = '';
            var variable6 = '';
            var variable7 = '';
            if (clickedInputField != 'getSubdetails') {
                $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
                $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
            } else {
                $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
                $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
            }
            if (clickedInputField === 'Vcrlimit') {
                action = "crlDtlsSri";
                variable1 = VendorcrlimitID;
            } else if (clickedInputField === 'invcval') {
                action = "vendinvoices";
                variable1 = vnd_id;
                variable2 = j_o_no;
                variable3 = p_no;
            } else if (clickedInputField == 'jobCrlimit') {
                action = "crlDtlsSri";
                variable1 = jocrlimid;
            } else if (clickedInputField == 'jobodervalue') {
                action = "jobodervalue";
                variable1 = vnd_id;
                variable2 = j_o_no;
            } else if (clickedInputField == 'SubPrjCrlView') {
                action = "SubPrjCrlView";
                variable1 = $('#SprjCrLId').val();
                variable2 = p_no;
                variable3 = $('#subprjId1').val();
            } else if (clickedInputField == 'sprjDtlsview') {
                action = "sprjDtlsview";
                variable1 = p_no;
                variable3 = $("#totInprcesAmntSubprjwise").val();
                variable4 = $("#totPenPayreqSubprjWise").val();
                variable5 = $("#totPenPayAsignSubprjWise").val();
                variable6 = $("#totPenBankImpSubprjWise").val();
                variable2 = $('#H_PendingChequeEntry').val();
                variable7 = $('#I_ApprovedChequeEntryNotIssued').val();
            } else if (clickedInputField == 'sprjDRCRDtlsview') {
                action = "sprjDRCRDtlsview";
                variable1 = p_no;
                variable2 = $('#subprjId1').val();
                variable3 = $('#sprjOveralCollection').val();
                variable4 = $('#sprjDRCRbalance').val();
                variable5 = $('#sprjOveralPaidAmount').val();
            } else if (clickedInputField == 'getSubdetails') {
                action = "getSubdetails";
                variable1 = p_no;
                variable2 = $('#subprjId1').val();
                variable3 = usrtype;
            }
            var xhr = $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                type: "POST",
                data: {
                    action: action,
                    variable1: variable1,
                    variable2: variable2,
                    variable3: variable3,
                    variable4: variable4,
                    variable5: variable5,
                    variable6: variable6,
                    variable7: variable7,
                },
                success: function(res) {
                    if (clickedInputField == 'getSubdetails') {
                        $("#invdtlmodhead3").html("Details view ");
                        $("#invdtlmodbdy3").empty().html(res);
                    } else {
                        $("#invdtlmodbdy").empty().html(res);
                        if (clickedInputField == "Vcrlimit") {
                            $("#invdtlmodhead").html('Vendor Credit Limit Details');
                        } else if (clickedInputField == "jobCrlimit") {
                            $("#invdtlmodhead").html('Job Order Credit Limit Details');
                        } else if (clickedInputField == "SubPrjCrlView") {
                            $("#invdtlmodhead").html('Project Credit Limit Details');
                        } else if (clickedInputField == "sprjDtlsview") {
                            $("#invdtlmodhead").html("Details view of Project's  Inprocess Amount ");
                        } else if (clickedInputField == 'jobodervalue') {
                            $("#invdtlmodhead").html('Job Oder Details View ');
                        } else if (clickedInputField == 'sprjDRCRDtlsview') {
                            $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
                        } else if (clickedInputField == 'invcval') {
                            $("#invdtlmodhead").html('Approved Vendor Invoice Details ');
                        }
                    }
                }
            });
            if (clickedInputField != 'getSubdetails') {
                window.modalXhr = xhr;
            } else {
                window.modalXhr3 = xhr;
            }
        };

        extractDetails2 = function(button) {
            if (window.modalXhr3) {
                window.modalXhr3.abort();
            }
            var invid = $(button).siblings('.inv_id').val();
            $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
            window.modalXhr3 = $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                type: "POST",
                data: {
                    action: 'vendInvDtls',
                    invid: invid,
                },
                success: function(res) {
                    $("#invdtlmodbdy3").empty().html(res);
                }
            });
        };

        ImpsDetailsModal = function(usrtype, clickedInputField) {
            if (window.modalXhr) {
                window.modalXhr.abort();
            }
            $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
            var j_o_no = $('#jobodrnum').val();
            var vnd_id = $('#party').val();
            var resButNotApprv = '';
            var penToAssign = '';
            var totInprocessAmount = '';
            var penToBankingImport = '';
            var adjEntry = $("#adjPen").val();
            var JournalExp = $("#jrnlExpPen").val();
            var variable1 = '';
            var variable2 = '';
            var variable3 = '';
            if (clickedInputField == 'vendorWiseDetails') {
                action = "vendorWiseDetails";
                resButNotApprv = $("#pendingtoApprove").val();
                penToAssign = $("#pendingtoAsign").val();
                totInprocessAmount = $("#inprocessAmntS").val();
                penToBankingImport = $("#bankimport").val();
                variable1 = adjEntry;
                variable2 = JournalExp;
                variable3 = $("#DirDbPen").val();
                $("#invdtlmodhead").html('Total Inprocess Amount Details');
            } else if (clickedInputField == 'JoWiseDetailsView') {
                action = "JoWiseDetailsView";
                resButNotApprv = $("#JoWisPayrqPen").val();
                penToAssign = $("#JoWisPayAssignPen").val();
                penToBankingImport = $("#bnkingImpPending").val();
                totInprocessAmount = $("#prosAmnt").val();
                variable2 = $("#directDbitJo").val();
                $("#invdtlmodhead").html('Job Order Wise:Total In-process Amount');
            } else if (clickedInputField == 'bmsWiseDetails') {
                action = "bmsWiseDetails";
                resButNotApprv = $("#totalPendingAmount").val();
                penToBankingImport = $("#bankingImportPending").val();
                penToAssign = $("#AssignPendingAmount").val();
                totInprocessAmount = $("#inprocess_amount").val();
                variable1 = $("#work_desc").val();
                variable2 = $("#subprjid").val();
                $("#invdtlmodhead").html('BMS Wise: Total Inprocess Amount Details');
            }
            window.modalXhr = $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                type: "POST",
                data: {
                    action: action,
                    vnd_id: vnd_id,
                    j_o_no: j_o_no,
                    resButNotApprv: resButNotApprv,
                    penToAssign: penToAssign,
                    penToBankingImport: penToBankingImport,
                    totInprocessAmount: totInprocessAmount,
                    variable1: variable1,
                    variable2: variable2,
                    variable3: variable3,
                },
                success: function(res) {
                    $("#invdtlmodbdy").html(res);
                }
            });
        };

        DetailsViewofThis = function(Types, category) {
            if (window.modalXhr3) {
                window.modalXhr3.abort();
            }
            $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
            var vnd_id = $('#party').val();
            var JoId = $('#jobodrnum').val();
            var p_no = $('#prjnm').val() || $('#prjct').val() || '';
            var sp_no = $('#subprjId1').val();
            var bmsid = '';
            if ($('#bmsid').length) {
                bmsid = $('#bmsid').val();
            }
            var purpose = $('#purpose').val();
            $("#invdtlmodhead3").html(Types);
            if ($.trim(purpose) === "8") {
                window.modalXhr3 = $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                    type: "POST",
                    data: {
                        action: 'DetailsViewofThis',
                        subAction: category,
                        p_no: p_no,
                        sp_no: sp_no,
                        vnd_id: vnd_id,
                        JoId: JoId,
                        bmsid: bmsid,
                    },
                    success: function(res) {
                        $("#invdtlmodbdy3").html(res);
                    }
                });
            } else {
                if (category == 'PR0243-SP' || category == 'CR0999-SP' || category == 'CR01-SP' || category == 'PBNK-SP' || category == 'PA01-SP') {
                    var URL = "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php";
                } else {
                    var URL = "<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/suplr_relateAll_data.php";
                }
                window.modalXhr3 = $.ajax({
                    url: URL,
                    type: "POST",
                    data: {
                        action: 'DetailsViewofThis',
                        subAction: category,
                        suplir_id: vnd_id,
                        p_no: p_no,
                        sp_no: sp_no
                    },
                    success: function(res) {
                        $("#invdtlmodbdy3").html(res);
                    }
                });
            }

        };

        showvendorledger = function() {
            var vnd_id = $('#party').val();
            $("#invdtlmodhead").html("Please Wait for a While...");
            $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                type: "POST",
                data: {
                    action: "showvendorledgerstmt",
                    cust_id: vnd_id,
                },
                success: function(res) {
                    $(".modal-title").html("Vendor Ledger Statement");
                    $(".modal-body").html(res);
                }
            });
        };

        window.getProjectDtls = function() {
            var prj_id = $("#prjnm").val() || $("#prjct").val() || '';

            if (prj_id !== '') {
                $.ajax({
                    url: '<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php',
                    data: {
                        action: "getProjectReportValueNew",
                        p_id: prj_id
                    },
                    type: 'POST',
                    success: function(response) {
                        $("#Loader").html('');

                        var parsedResponse = JSON.parse(response);

                        $("#subprj_value").val(parsedResponse.ProjectDtls.project_value || '0');
                        $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount || '0');
                        $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID || '');
                        $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt || '0');

                        $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending || '0');
                        $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests || '0');
                        $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport || '0');
                        $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment || '0');
                        $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry || '0');
                        $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued || '0');

                        $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance || '0');
                        $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW || '0');

                        $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance || '0');
                        $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw || '0');

                        $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment || '0');

                        if (parsedResponse.debug_ledger) {
                            sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX 3 Error:', error);
                    }
                });
            }
        };

        smartCreditLimit = function(usrtype, clickedInputField) {
            var purpose = $('#purpose').val();
            if (purpose === '1') {
                detialmodels(usrtype, clickedInputField);
            } else {
                extractDetails(usrtype, 'Vcrlimit');
            }
        };

        smartLedger = function() {
            var purpose = $('#purpose').val();
            if (purpose === '1') {
                showSupplierledger();
            } else {
                showvendorledger();
            }
        };

        smartInprocess = function(usrtype, clickedInputField) {
            var purpose = $('#purpose').val();
            if (purpose === '1') {
                detialmodels(usrtype, clickedInputField);
            } else {
                ImpsDetailsModal('', 'vendorWiseDetails');
            }
        };


    });

    function loadSubProjectFinancials() {
        Callreset('P1');

        var purpose = $('#purpose').val();;
        if (purpose == '1' || purpose == '8') {
            var prjid = $('#prjnm').val();
            if (prjid) {
                getProjectDtls();
            }
        } else {
            Callreset('P1');
            var prjid = $('#prjct').val();
            if (prjid) {
                getProjectDtls();
            }
        }
    }
</script>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center"><?php if (isset($_GET['id'])) {
                                                                echo "Update Cheque Request ";
                                                            } else {
                                                                echo "Add Cheque Request ";
                                                            } ?>
                    <span class="float-right list_icon mt-1">
                        <a href="#" onclick="javascript:location.href = 'chequeRequest_List.php'"><i class="fa-solid fa-square-left fa-2xl"></i></a>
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
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <legend>
                                <h5><b>Cheque Info:</b></h5>
                            </legend>
                        </div>
                        <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
                            <input type="hidden" name="idpass" id="idpass" value="<?php if (isset($_GET['id'])) {
                                                                                        echo $mainId;
                                                                                    } ?>">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <!----------GET department head and department Id open------------->
                                <input type="hidden" name="deparment_id" id="deparment_id" value="<?php echo $deptid; ?>">
                                <input type="hidden" name="deparment_hed" id="deparment_hed" value="<?php echo $dept_headapvl; ?>">
                                <!----------GET department head and department Id CLOSE------------->
                                <!---- Only For Project Credit limit Start ---->
                                <?php
                                if (isset($_GET['id'])) {
                                    if ($fetch->propstyp == '1') { ?>
                                        <input type="hidden" class="form-control" name="splrnm" id="splrnm" value="<?php echo $fetch->prtynm; ?>">
                                    <?php } ?>
                                    <!--<input type="hidden" name="allreq_suplr_id" id="allreq_suplr_id" value="<?php echo $mainId; ?>" class="form-control">-->
                                    <input type="hidden" name="editMainId_ChqReq" id="editMainId_ChqReq" value="<?php echo $mainId; ?>" class="form-control">
                                    <input type="hidden" id="pageType" name="pageType" value="<?php if (isset($_GET['id'])) {
                                                                                                    echo $mainId;
                                                                                                } ?>">
                                    <input type="hidden" id="payreqfor" name="payreqfor" value="Cheque">
                                <?php
                                }
                                ?>

                                <!---- Only For Project Credit limit End ---->
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="enteredby">Entered By <span class="field_mandatory">*</span></label>
                                        <input type="text" class="form-control" name="enteredbyName" id="enteredbyName" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo $createdNam;
                                                                                                                                } else {
                                                                                                                                    echo $enteredbyNm;
                                                                                                                                } ?>" readonly>
                                        <input type="hidden" class="form-control" name="enteredby" id="enteredby" value="<?php echo $sessionid; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="entrydate"> Date <span class="field_mandatory">*</span></label>
                                        <input type="text" class="form-control" name="entrydate" id="entrydate" value="<?php if (isset($_GET['id'])) {
                                                                                                                            echo $entrydate;
                                                                                                                        } else {
                                                                                                                            echo date('Y-m-d');
                                                                                                                        } ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="org">Organisation <span class="field_mandatory">*</span></label>
                                        <select name="org" id="org" class="form-control select2" onchange="getcname()">
                                            <?php
                                            $sqs = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE status='1' AND id!='0' ORDER BY organisation ASC");
                                            $org_selected_id = isset($_GET['id']) ? $organisationId : '';
                                            if (mysqli_num_rows($sqs) > 0) {
                                                echo "<option value=''>-- Organisation --</option>";
                                                while ($rsm = mysqli_fetch_object($sqs)) {
                                                    $idds = $rsm->id;
                                                    $organisationName = $rsm->organisation;
                                                    $selected = ($org_selected_id == $idds) ? "selected" : "";

                                                    echo "<option value='$idds' $selected>$organisationName</option>";
                                                }
                                            } else {
                                                echo "<option value=''>No Record Found</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errororg" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="orgmsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="ltr_ctg_nm">Purpose <span class="field_mandatory">*</span></label>
                                        <select id="purpose" name="purpose" class="form-control select2" onchange="getPartydata();">
                                            <?php
                                            if ($sessionid == '520' || $sessionid == '74' || $sessionid == '1' || $sessionid == '2' || $sessionid == '42' || $sessionid == '541' || $sessionid == '84') {
                                                $purposes = [
                                                    "1" => "SUPPLY",
                                                    "2" => "Insurance",
                                                    "3" => "Finance",
                                                    "4" => "New account Opening",
                                                    "5" => "For Unsecured Loan",
                                                    "6" => "DD",
                                                    "7" => "FD",
                                                    "8" => "Vendor",
                                                    "9" => "Transporter",
                                                    "10" => "Employee",
                                                    "0" => "OTHERS(SPECIFY DETAILS)"
                                                ];
                                            } else {
                                                $purposes = ["1" => "SUPPLY"];
                                            }
                                            echo '<option value="">--Select Purpose--</option>';
                                            foreach ($purposes as $value => $label) {
                                                if (isset($_GET['id'])) {
                                                    if ($fetch->propstyp == '1') {
                                                        $selectedPurpose = "1";
                                                    } else {
                                                        $selectedPurpose = $fetch->prpsnm ?? "";
                                                    }

                                                    $selected = ($value == $selectedPurpose) ? 'selected' : '';
                                                }
                                                echo "<option value='$value' $selected>$label</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorpurps" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="purpsmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                <?php
                                //===========Supply not Hear start=============  
                                //--Other Purpose text box
                                if (isset($_GET['id'])) {
                                    if ($fetch->propstyp == '0') {
                                ?>
                                        <div class="col-lg-3" id="otr">
                                        <?php } else { ?>
                                            <div class="col-lg-3" id="otr" style="display:none;">
                                            <?php }
                                    } else {  ?>
                                            <div class="col-lg-3" id="otr" style="display:none;">
                                            <?php } ?>
                                            <div class="form-group">
                                                <label for="ltr_ctg_nm">Other Purpose :</label>
                                                <input type="text" class="form-control" name="others" id="others" value="<?php if (isset($_GET['id']) && $fetch->propstyp == '0') {
                                                                                                                                echo $fetch->prpsother;
                                                                                                                            } ?>" placeholder="Mention Other Purpose Details Here" autocomplete="off" onkeydown="return /[a-z ]/i.test(event.key)">
                                            </div>
                                            <div class="col-md-12" id="errorothr" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 10px;" id="othrmsg"></strong>
                                            </div>
                                            </div>
                                            <?php
                                            //---Party Name text box
                                            if (isset($_GET['id'])) {
                                                if ($fetch->propstyp == '0') {
                                            ?>
                                                    <div class="col-lg-3" id="prone">
                                                    <?php } else { ?>
                                                        <div class="col-lg-3" id="prone" style="display:none;">
                                                        <?php }
                                                } else {  ?>
                                                        <div class="col-lg-3" id="prone" style="display:none;">
                                                        <?php } ?>
                                                        <div class="form-group">
                                                            <label for="ltr_ctg_nm">Party Name :</label>
                                                            <?php // if(isset($_GET['id']) && $fetch->propstyp=='0' ) {  
                                                            ?>
                                                            <input type="text" name="partyone" id="partyone" placeholder="Mention Other Party Name Details Here" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                            echo $fetch->prtyother;
                                                                                                                                                                        } ?>" class="form-control" autocomplete="off" onkeydown="return /[a-z ]/i.test(event.key)">
                                                        </div>
                                                        <div class="col-md-12" id="errorptyone" style="display:none;" align="center">
                                                            <strong style="color:red;font-size: 10px;" id="ptyonemsg"></strong>
                                                        </div>
                                                        </div>

                                                        <?php
                                                        //--project when supply not comes
                                                        if (isset($_GET['id'])) {
                                                            if ($fetch->propstyp == '0') {
                                                        ?>
                                                                <div class="col-lg-3" id="prthree">
                                                                <?php } else { ?>
                                                                    <div class="col-lg-3" id="prthree" style="display:none;">
                                                                    <?php }
                                                            } else {  ?>
                                                                    <div class="col-lg-3" id="prthree" style="display:none;">
                                                                    <?php } ?>
                                                                    <div class="form-group">
                                                                        <label for="ltr_ctg_nm">Project :</label>
                                                                        <select class="form-control select2" name="prjct" id="prjct" onchange="getSubProjct(); loadSubProjectFinancials();">
                                                                            <?php
                                                                            $prjct = $fetch->prjct;

                                                                            $getprj = mysqli_query($con, "SELECT `id`, `pname` FROM `prj_project` WHERE `status`='1' ");
                                                                            if (mysqli_fetch_object($getprj) > 0) {
                                                                                echo '<option value="">---Select Project---</option>';
                                                                                while ($ftch_prj = mysqli_fetch_object($getprj)) {
                                                                                    $selected = '';
                                                                                    if (isset($_GET['id']) && $prjct !== '' && $prjct != 0) {
                                                                                        $selected = ($ftch_prj->id == $prjct) ? "selected" : '';
                                                                                    }

                                                                                    echo "<option value='$ftch_prj->id' $selected>" . htmlspecialchars($ftch_prj->pname, ENT_QUOTES, 'UTF-8') . "</option>";
                                                                                }
                                                                            } else {
                                                                                echo '<option value=""> No Record Found </option>';
                                                                            }

                                                                            ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-12" id="errorprjct" style="display:none;" align="center">
                                                                        <strong style="color:red;font-size: 10px;" id="prjctmsg"></strong>
                                                                    </div>
                                                                    </div>
                                                                    <?php
                                                                    //--sub project when supply not comes
                                                                    if (isset($_GET['id'])) {
                                                                        if ($fetch->propstyp == '0') {
                                                                    ?>
                                                                            <div class="col-lg-3" id="prtfour">
                                                                            <?php } else { ?>
                                                                                <div class="col-lg-3" id="prtfour" style="display:none;">
                                                                                <?php }
                                                                        } else {  ?>
                                                                                <div class="col-lg-3" id="prtfour" style="display:none;">
                                                                                <?php } ?>
                                                                                <div class="form-group">
                                                                                    <label for="ltr_ctg_nm">Sub Project :</label>
                                                                                    <select class="form-control select2" name="subprjct" id="subprjct">
                                                                                        <option value="">---Select Sub Project---</option>
                                                                                        <?php
                                                                                        $subprjct = $fetch->subprjct;

                                                                                        $getsprj = mysqli_query($con, "SELECT `id`, `spname` FROM `prj_subproject` WHERE `status`='1'  AND pid='$prjct'");

                                                                                        while ($ftch_sprj = mysqli_fetch_object($getsprj)) {
                                                                                            $selected = '';
                                                                                            if (isset($_GET['id']) && $subprjct !== '' && $subprjct != 0) {
                                                                                                $selected = ($ftch_sprj->id == $subprjct) ? "selected" : '';
                                                                                            }

                                                                                            echo "<option value='$ftch_sprj->id' $selected>" . htmlspecialchars($ftch_sprj->spname, ENT_QUOTES, 'UTF-8') . "</option>";
                                                                                        }

                                                                                        ?>
                                                                                    </select>
                                                                                </div>
                                                                                <div class="col-md-12" id="errorsubprjct" style="display:none;" align="center">
                                                                                    <strong style="color:red;font-size: 10px;" id="subprjctmsg"></strong>
                                                                                </div>
                                                                                </div>
                                                                                <?php
                                                                                //===========Only for Supply Hear start=============   
                                                                                if (isset($_GET['id'])) {
                                                                                    if ($fetch->propstyp == '0') {
                                                                                ?>
                                                                                        <div class="col-lg-3" id="prtwo" style="display:none;">
                                                                                        <?php } else { ?>
                                                                                            <div class="col-lg-3" id="prtwo">
                                                                                            <?php }
                                                                                    } else {  ?>
                                                                                            <div class="col-lg-3" id="prtwo" style="display:none;">
                                                                                            <?php } ?>
                                                                                            <div class="form-group">
                                                                                                <label for="ltr_ctg_nm">Party Name :</label>
                                                                                                <?php // if(isset($_GET['id']) && $fetch->propstyp=='0' ) {  
                                                                                                ?>
                                                                                                <select id="party" name="party" class="form-control select2" onchange="getcname() ">
                                                                                                    <?php
                                                                                                    if (isset($_GET['id'])) {
                                                                                                        if ($fetch->propstyp == '1') {
                                                                                                            $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                                                                                                            $fthsplr = mysqli_fetch_object($splrqr);
                                                                                                            echo "<option value='" . $fetch->prtynm . "'>" . $fthsplr->supplier_name . "</option>";
                                                                                                        } else if ($fetch->propstyp == '8') {
                                                                                                            $splrqr = mysqli_query($con, "SELECT * FROM `prj_vendor` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                                                                                                            $fthsplr = mysqli_fetch_object($splrqr);
                                                                                                            echo "<option value='" . $fetch->prtynm . "'>" . $fthsplr->vendor_name . "</option>";
                                                                                                        } else {
                                                                                                            $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                                                                                                            $fthsplr = mysqli_fetch_object($splrqr);
                                                                                                            echo "<option value='" . $fetch->prtynm . "'>" . $fthsplr->supplier_name . "</option>";
                                                                                                        }
                                                                                                    }
                                                                                                    ?>
                                                                                                    <option value="">--- Party Name ---</option>

                                                                                                </select>
                                                                                            </div>
                                                                                            <div class="col-md-12" id="errorprty" style="display:none;" align="center">
                                                                                                <strong style="color:red;font-size: 10px;" id="prtymsg"></strong>
                                                                                            </div>
                                                                                            </div>

                                                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="party_splr_one" style="display:none;">
                                                                                                <div class="form-group">
                                                                                                    <label for="crlim">Party Credit Limit</label>
                                                                                                    <div class="input-group">
                                                                                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                                                                        <input type="text"
                                                                                                            class="form-control"
                                                                                                            name="crlim"
                                                                                                            id="crlim"
                                                                                                            value="<?php if (isset($_GET['id'])) {
                                                                                                                        echo $fetch->crlim;
                                                                                                                    } ?>"
                                                                                                            placeholder="0.00"
                                                                                                            autocomplete="off"
                                                                                                            readonly
                                                                                                            data-toggle="modal"
                                                                                                            data-target="#myModal2"
                                                                                                            onclick="smartCreditLimit(1, 'suplrCreditLimit_dtls')">
                                                                                                        <input type="hidden"
                                                                                                            class="form-control"
                                                                                                            name="Suplrcrlim"
                                                                                                            id="Suplrcrlim"
                                                                                                            value="<?php if (isset($_GET['id'])) {
                                                                                                                        echo $fetch->crlim;
                                                                                                                    } ?>"
                                                                                                            placeholder="0.00"
                                                                                                            autocomplete="off"
                                                                                                            readonly>
                                                                                                        <input type="hidden"
                                                                                                            class="form-control"
                                                                                                            name="suplr_ovralid"
                                                                                                            id="suplr_ovralid"
                                                                                                            readonly>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="party_splr_two" style="display:none;">
                                                                                                <div class="form-group">
                                                                                                    <label for="dcbal">Party Debit/Credit Balance</label>
                                                                                                    <div class="input-group">
                                                                                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                                                                        <input type="text" class="form-control" name="dcbal" id="dcbal" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                    echo $fetch->dcbal;
                                                                                                                                                                                } ?>" data-toggle="modal" data-target="#myModal" placeholder="0.00" autocomplete="off" readonly onclick="smartLedger()">
                                                                                                        <input type="hidden" class="form-control" name="suplr_dcbal" id="suplr_dcbal" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                                    echo $fetch->dcbal;
                                                                                                                                                                                                } ?>" placeholder="0.00" autocomplete="off" readonly>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="party_splr_three" style="display:none;">
                                                                                                <div class="form-group">
                                                                                                    <label for="inprocessAmntS">Party Inprocess Amount</label>
                                                                                                    <div class="input-group">
                                                                                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                                                                        <input type="text" class="form-control" name="inprocessAmntS" id="inprocessAmntS" onclick="smartInprocess(3, 'detailsView')" data-toggle="modal" data-target="#myModal2" placeholder="0.00" autocomplete="off" readonly>
                                                                                                        <input type="hidden" class="form-control" name="pendingtoAsign" id="pendingtoAsign" placeholder="approved but not paied" readonly>
                                                                                                        <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
                                                                                                        <input type="hidden" name="bankimport" id="bankimport" value="" class="form-control">
                                                                                                        <input type="hidden" name="inpamS" id="inpamS" value="" class="form-control">
                                                                                                        <input type="hidden" name="adjPen" id="adjPen" value="" class="form-control">
                                                                                                        <input type="hidden" name="jrnlExpPen" id="jrnlExpPen" value="" class="form-control">
                                                                                                        <input type="hidden" name="DirDbPen" id="DirDbPen" value="" class="form-control">
                                                                                                        <input type="hidden" name="chqReqapvednotcncl" id="chqReqapvednotcncl" value="" class="form-control">
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="party_splr_four" style="display:none;">
                                                                                                <div class="form-group">
                                                                                                    <label for="balnceAmntSuplr">Party Balance</label>
                                                                                                    <div class="input-group">
                                                                                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                                                                        <input type="text" class="form-control" name="balnceAmntSuplr" id="balnceAmntSuplr" value="<?php //if(isset($_GET['prid'])) { echo $srow->dcbal; } 
                                                                                                                                                                                                    ?>" placeholder="0.00" autocomplete="off" readonly>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 27px; display:none;" id="party_splr_five">
                                                                                                <label for="note" style="color:red"> ** Note :</label>
                                                                                                <label for=""> Party Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Party_Credit_Limit <label style="color:red"> + </label> Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Party_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
                                                                                            </div>
                                                                                            <div class="col-lg-12" id="errortbl" style="display:none;">
                                                                                                <center><strong style="color:red;font-size: 14px;" id="tblmsg"></strong></center>
                                                                                            </div>
                                                                                            </div>

                                                                                            <div class="col-lg-12 col-md-12 col-sm-12" id="orderdtls">
                                                                                            </div>


                                                                                            <div class="col-lg-12" id="Supply_otherpurpose" style="margin-left: -18px;">
                                                                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                                                        <div class="form-group">
                                                                                                            <label for="totvendorpaid">Project Value </label>
                                                                                                            <div class="input-group">
                                                                                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                                                                                <input type="text" class="form-control" name="subprj_value" id="subprj_value" placeholder="0.00" readonly>
                                                                                                            </div>
                                                                                                            <div class="col-md-12" id="errorsubprjVal" style="display:none;" align="center">
                                                                                                                <strong style="color:red;font-size: 10px;" id="subprjValmmsg"></strong>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                                                        <label for="prjnm">Project Credit Limit <span class="field_mandatory">*</span></label>
                                                                                                        <div class="input-group">
                                                                                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                                                                            <input type="text" class="form-control pointer-cursor" name="SprjCrL" id="SprjCrL" onclick="extractDetails('creditLimitview', 'SubPrjCrlView')" data-toggle="modal" data-target="#myModal2" readonly>
                                                                                                            <input type="hidden" class="form-control" name="SprjCrLId" id="SprjCrLId" readonly>
                                                                                                            <div class="col-md-12" id="errorprjcrl" style="display:none;" align="center">
                                                                                                                <strong style="color:red;font-size: 10px;" id="prjcrlmsg"></strong>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                                                        <div class="form-group">
                                                                                                            <label for="totvendorpaid">Project Debit/Credit Balance </label>
                                                                                                            <div class="input-group">
                                                                                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                                                                                <input type="text" class="form-control pointer-cursor" name="sprjDRCRbalance_sw" id="sprjDRCRbalance_sw" onclick="extractDetails('', 'sprjDRCRDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                                                                                                <input type="hidden" class="form-control" name="sprjDRCRbalance" id="sprjDRCRbalance" readonly>
                                                                                                                <input type="hidden" class="form-control" name="sprjOveralCollection" id="sprjOveralCollection" readonly>
                                                                                                                <input type="hidden" class="form-control" name="sprjOveralPaidAmount" id="sprjOveralPaidAmount" readonly>
                                                                                                            </div>
                                                                                                            <div class="col-md-12" id="errorsubprjValInc" style="display:none;" align="center">
                                                                                                                <strong style="color:red;font-size: 10px;" id="subprjIncValmmsg"></strong>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                                                        <label for="prjnm">Project Inprocess Amount<span class="field_mandatory">*</span></label>
                                                                                                        <div class="input-group">
                                                                                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                                                                            <input type="text" class="form-control pointer-cursor" name="totInprcesAmntSubprjwise" id="totInprcesAmntSubprjwise" onclick="extractDetails('', 'sprjDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                                                                                            <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly>
                                                                                                            <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly>
                                                                                                            <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly>
                                                                                                            <input type="hidden" class="form-control" name="H_PendingChequeEntry" id="H_PendingChequeEntry" readonly>
                                                                                                            <input type="hidden" class="form-control" name="I_ApprovedChequeEntryNotIssued" id="I_ApprovedChequeEntryNotIssued" readonly>
                                                                                                            <div class="col-md-12" id="errorprjInpAmnt" style="display:none;" align="center">
                                                                                                                <strong style="color:red;font-size: 10px;" id="prjInpAmntmsg"></strong>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                                                                                        <label for="sprjnmb">Project Balance <span class="field_mandatory">*</span></label>
                                                                                                        <div class="input-group">
                                                                                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                                                                            <input type="hidden" class="form-control" name="subprj_Incvalue" id="subprj_Incvalue" placeholder="0.00" readonly>
                                                                                                            <input type="text" class="form-control" name="subprj_Incvalue_SW" id="subprj_Incvalue_SW" placeholder="0.00" readonly>
                                                                                                            <div class="col-md-12" id="errorsprjBamount" style="display:none;" align="center">
                                                                                                                <strong style="color:red;font-size: 10px;" id="sprjBamountmsg"></strong>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-top: 27px;">
                                                                                                        <label for="note" style="color:red"> ** Note :</label>
                                                                                                        <label for=""> Project Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Project_Credit_Limit <label style="color:red"> + </label> Project Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Project_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                                                                <div class="col-lg-3">
                                                                                                    <div class="form-group">
                                                                                                        <label for="prfee">Amount <span class="field_mandatory">*</span></label>
                                                                                                        <div class="input-group">
                                                                                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                                                                            <input type="number" step="0.01" name="amnt" id="amnt" class="form-control amntnum" placeholder="9699.99" autocomplete="off" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                                                                                    echo $fetch->amount;
                                                                                                                                                                                                                                                } ?>">
                                                                                                        </div>
                                                                                                        <div class="col-md-12" id="erroramnt" style="display:none;" align="center">
                                                                                                            <strong style="color:red;font-size: 10px;" id="amntmsg"></strong>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-lg-3">
                                                                                                    <div class="form-group">
                                                                                                        <label for="prfee">Number of Cheques <span class="field_mandatory">*</span></label>
                                                                                                        <input type="text" name="noofchq" id="noofchq" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                                        echo $fetch->noofchq;
                                                                                                                                                                                    } ?>" onkeypress="return event.charCode >= 48 && event.charCode <= 57" placeholder="Mention Number of Cheques Here" maxlength='3' autocomplete="off">
                                                                                                    </div>
                                                                                                    <div class="col-md-12" id="errornochq" style="display:none;" align="center">
                                                                                                        <strong style="color:red;font-size: 10px;" id="nochqmsg"></strong>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-lg-3">
                                                                                                    <div class="form-group">
                                                                                                        <label for="ltr_ctg_nm">Cheque Type <span class="field_mandatory">*</span></label>
                                                                                                        <select class="form-control select2" name="chqtyp" id="chqtyp">
                                                                                                            <?php
                                                                                                            $selectedType = isset($_GET['id']) ? $fetch->chqtyp : '';
                                                                                                            $options = [
                                                                                                                "1" => "Security Deposit",
                                                                                                                "2" => "Current Cheque",
                                                                                                                "3" => "PDC Cheque"
                                                                                                            ];
                                                                                                            ?>

                                                                                                            <option value="">--Choose Type of Cheques--</option>
                                                                                                            <?php foreach ($options as $value => $data) : ?>
                                                                                                                <option value="<?= $value; ?>" <?= ($selectedType == $value) ? 'selected' : ''; ?>><?= $data; ?></option>
                                                                                                            <?php endforeach; ?>
                                                                                                        </select>
                                                                                                    </div>
                                                                                                    <div class="col-md-12" id="errorchqtyp" style="display:none;" align="center">
                                                                                                        <strong style="color:red;font-size: 10px;" id="chqtypmsg"></strong>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                                                                <div class="col-lg-3">
                                                                                                    <div class="form-group">
                                                                                                        <label for="ltr_ctg_nm">DEPARTMENT <span class="field_mandatory">*</span></label>
                                                                                                        <select id="dprtmnt" name="dprtmnt" class="form-control select2">
                                                                                                            <?php
                                                                                                            $deptmntqry = mysqli_query($con, "SELECT id,dept_name FROM `hr_department` WHERE status='1' AND `app_status`='1' ");
                                                                                                            $deptcnt = mysqli_num_rows($deptmntqry);
                                                                                                            $dpartmntId_selected_id = isset($_GET['id']) ? $fetch->dprtmnt : '';
                                                                                                            if ($deptcnt > 1) {
                                                                                                                echo "<option value=''>--Select Department--</option>";
                                                                                                                while ($datadpt = mysqli_fetch_object($deptmntqry)) {
                                                                                                                    $selected = ($dpartmntId_selected_id == $datadpt->id) ? 'selected' : '';

                                                                                                                    echo "<option value='{$datadpt->id}' $selected>{$datadpt->dept_name}</option>";
                                                                                                                }
                                                                                                            } else {
                                                                                                                echo "<option>No Records Found</option>";
                                                                                                            }
                                                                                                            ?>
                                                                                                        </select>
                                                                                                    </div>
                                                                                                    <div class="col-md-12" id="errordptmt" style="display:none;" align="center">
                                                                                                        <strong style="color:red;font-size: 10px;" id="dptmtmsg"></strong>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-lg-3">
                                                                                                    <div class="form-group">
                                                                                                        <label for="leaversn">Description<span class="field_mandatory">*</span></label>
                                                                                                        <textarea name="dscrptn" id="dscrptn" class="form-control" rows="4" placeholder="Mention Details Here..." style="resize: none;"><?php //if(isset($_GET['id'])){ echo $fetch->descrip; } 
                                                                                                                                                                                                                                        ?></textarea>
                                                                                                    </div>
                                                                                                    <div class="col-md-12" id="errordscrptn" style="display:none;" align="center">
                                                                                                        <strong style="color:red;font-size: 10px;" id="dscrptnmsg"></strong>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-lg-3">
                                                                                                    <div class="form-group">
                                                                                                        <label for="img_attch">Attachment<span class="field_mandatory">*</span></label>
                                                                                                        <input type="file" name="atach_img" id="<?php if (isset($_GET['id'])) {
                                                                                                                                                    echo "existing_img";
                                                                                                                                                } else {
                                                                                                                                                    echo "atach_img";
                                                                                                                                                } ?>" class="form-control" autocomplete="off">
                                                                                                        <!--<input type="file" name="atach_img" id="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo "existing_img";
                                                                                                                                                    } else {
                                                                                                                                                        echo "atach_img";
                                                                                                                                                    } ?>" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png">
                                            <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>-->
                                                                                                        <?php
                                                                                                        if (isset($_GET['id'])) {
                                                                                                            $supported_img = array(
                                                                                                                'gif',
                                                                                                                'jpeg',
                                                                                                                'jpg',
                                                                                                                'png'
                                                                                                            );
                                                                                                            $img_file_name = $fetch->atach_img;
                                                                                                            $ext = strtolower(pathinfo($img_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                                                                                            if (in_array($ext, $supported_img)) {
                                                                                                                echo '<div class="form-group mb-0"><a href="cheque_requst_attachmt/' . $fetch->atach_img . '" download>
                                                    <img src="cheque_requst_attachmt/' . $fetch->atach_img . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></a>
                                                    </div>';
                                                                                                            } else {
                                                                                                                echo '<div class="form-group mb-0"><a href="cheque_requst_attachmt/' . $fetch->atach_img . '" download>
                                                    <img src="pdf_or_excel.png" width="100" height="100" style="margin:0px"> </a>
                                                    </div>';
                                                                                                            }
                                                                                                        ?>
                                                                                                            <!--<div>
                                                    <a href="cheque_requst_attachmt/<?php echo $fetch->atach_img; ?>" download>
                                                        <?php //echo $fetch->atach_img; 
                                                        ?>
                                                    </a>
                                                </div>-->
                                                                                                            <input type="hidden" name="existing_img" value="<?php echo $fetch->atach_img; ?>">
                                                                                                        <?php
                                                                                                        }
                                                                                                        ?>
                                                                                                    </div>
                                                                                                    <div class="col-md-12" id="erroratach_img" style="display:none;" align="center">
                                                                                                        <strong style="color:red;font-size: 10px;" id="atach_imgmsg"></strong>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                                                                <!-- <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                                                                                    echo "updatesbmt";
                                                                                                                                } else {
                                                                                                                                    echo "rqstsbmt";
                                                                                                                                } ?>" id="rqstsbmt" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                echo  "UPDATE";
                                                                                                                                                            } else {
                                                                                                                                                                echo "INSERT";
                                                                                                                                                            } ?>" class="btn btn-success mr-2 mb-2" style="float:right;"> -->
                                                                                                <input type="submit" name="<?php echo isset($_GET['id']) ? 'updatesbmt' : 'rqstsbmt'; ?>" id="rqstsbmt" value="<?php echo isset($_GET['id']) ? 'UPDATE' : 'SUBMIT'; ?>" class="btn btn-success mr-2" style="float: right; margin-right: 20px;">
                                                                                            </div>
                        </form>



                        <p style="padding-top:20px;">&nbsp;</p>
                        <div class="modal fade" id="myModal" role="dialog">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        <h4 class="modal-title">Party Details</h4>
                                    </div>
                                    <div class="modal-body" style="padding-top:0px;">
                                        <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
                                            <div class="panel-body" id="showledgerstmtdiv">
                                                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                                                    <thead>
                                                        <tr class="warning">
                                                            <td colspan="4">
                                                                <strong>Supplier Name : </strong><span id="requester_name"><span><br>
                                                                        <strong>Organisation : </strong>ALL
                                                            </td>
                                                            <td colspan="3">
                                                                <strong>Opening Balance : </strong>₹<span id="opening_balance"><span>
                                                            </td>
                                                        </tr>
                                                        <tr class="info">
                                                            <th style="text-align: left;">S/N</th>
                                                            <th style="text-align: left;">Created Date</th>
                                                            <th style="text-align:left;">Invoice No</th>
                                                            <th style="text-align: left;">Organisation</th>
                                                            <th style="text-align: left;">Dr.</th>
                                                            <th style="text-align: left;">Cr.</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="tabledetails">
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- First Modal -->
                        <div class="modal fade" id="myModal2" role="dialog">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content" style="background-color: #fafafa;">
                                    <div class="modal-header">
                                        <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
                                        <h4 class="modal-title" id="invdtlmodhead">Invoice Note Details</h4>
                                    </div>
                                    <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy"></div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Second Modal -->
                        <div class="modal fade" id="myModal69" role="dialog">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
                                        <h4 class="modal-title" id="invdtlmodhead3">Vendor Invoice Note Details</h4>
                                    </div>
                                    <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy3"></div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <script>
                            $(document).ready(function() {
                                // Clear contents when close button is clicked
                                $(".modal").on('hidden.bs.modal', function() {
                                    $(this).find(".modal-title").empty();
                                    $(this).find(".modal-body").empty();
                                });
                            });
                        </script>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php
require_once('../../../new_footer.php');



?>

<script>
    $(document).ready(function() {
        loadmypage();
    });

    function loadmypage() {
        var org = $("#org").val();
        var idpass = $("#idpass").val();
        var party = $("#party").val();
        var purpose = $("#purpose").val();

        if (idpass != '' && party != '' && party != "0" && party != '' && purpose == "1" && org != '') {
            $('#orderdtls').load('projectpodata.php?edit_suplr_pty=' + party + '&edit_id=' + idpass + '&orgnsn=' + org,
                function() {
                    // #orderdtls fully loaded when #prjnm  value get
                    loadSubProjectFinancials();
                }
            ).fadeIn('fast');
        } else if (idpass != '' && party != '' && party != "0" && party != '' && purpose == "8" && org != '') {
            $('#orderdtls').load('vndprojectpodata.php?edit_suplr_pty=' + party + '&edit_id=' + idpass + '&orgnsn=' + org,
                function() {
                    // #orderdtls fully loaded when #prjnm  value get
                    loadSubProjectFinancials();
                }
            ).fadeIn('fast');
        } else if (idpass != '' && purpose != '1' && purpose != '8' && purpose != '') {
            // Purpose != 1 (Others)  #prjct 
            loadSubProjectFinancials();
        }
    }
</script>

<script>
    $('.amntnum').keypress(function(event) {
        if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
            event.preventDefault();
        }
    });
</script>
<script>
    function getSubProjct() {
        var prjct = $('#prjct').val();
        if (prjct != '') {
            $.ajax({
                url: 'Get_subProject_with_Other.php',
                data: {
                    action: "getsprjDtls",
                    prjct: prjct
                },
                type: 'POST',
                success: function(data) {
                    $('#subprjct').html(data);
                }
            })
        }
    }

    function getPartydata() {
        var purpose = $('#purpose').val();
        if (purpose != '') {
            $.ajax({
                url: 'Get_Party_Details.php',
                data: {
                    purpose: purpose
                },
                type: 'POST',
                success: function(data) {
                    $('#party').html(data);
                }
            })
        }
    }
</script>