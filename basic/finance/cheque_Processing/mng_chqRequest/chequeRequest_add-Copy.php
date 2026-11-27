<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');  // Workflow Notification 
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
    require_once('../../../new_header.php'); //-  for header
    date_default_timezone_set("Asia/Calcutta"); //- for time zone
?>
    <title><?php if(isset($_GET['id'])) { echo "Update Cheque Request "; } else { echo "Add Cheque Request " ;} ?>: Suryam Group</title>
<?php 
    $menulink_url = 'finance/cheque_Processing/mng_chqRequest/chequeRequest_apvr_List.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID']; //- session id 
    $enteredbyNm=$_SESSION['ERP_SESS_FULLNAME'];  //- session id  Name
    $current_date = date("Y-m-d H:i:s");
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $deptid = getdeptid($con,$sessionid); //- department id


    //--For Add 
    if(isset($_POST['rqstsbmt'])){

        $deparment_id        = mysqli_real_escape_string($con , $_POST['deparment_id']);
        $deparment_hed       = mysqli_real_escape_string($con , $_POST['deparment_hed']);
        $enteredby           = mysqli_real_escape_string($con , $_POST['enteredby']);
        $entrydate           = mysqli_real_escape_string($con , $_POST['entrydate']);
        $organisation        = mysqli_real_escape_string($con , $_POST['org']);
        $purpose             = mysqli_real_escape_string($con , $_POST['purpose']);  //purpose column
        $amount              = mysqli_real_escape_string($con , $_POST['amnt']);
        
        $chqtyp              = mysqli_real_escape_string($con , $_POST['chqtyp']);
        $descrip             = mysqli_real_escape_string($con , $_POST['dscrptn']);
        $noofchq             = mysqli_real_escape_string($con , $_POST['noofchq']);  
        $dprtmnt             = mysqli_real_escape_string($con , $_POST['dprtmnt']);//dprtmnt
        $approved_by         = '0';
        $status              = '1';
        $holdstatus          = '0';
        $aprvl_status        = '0';
        $stage_no            = '0';
        
        // ---- Generate unique cheque number ----
        $prrecd = mysqli_query($con,"SELECT chquniqnm FROM `chq_rqentry` WHERE  status='1' ORDER BY `id` DESC limit 1");  
        $cntrd  = mysqli_num_rows($prrecd);
        if($cntrd>0){
            $rqnodata=mysqli_fetch_object($prrecd);
            $pr_reqno    = $rqnodata->chquniqnm;
            $get         = explode("-",$pr_reqno);
            $incr        = $get[1]+1;
            $str         = 'CHQREQ-';
            $str.=$incr;
            $chquniqnm  = $str;
        }else{
            $chquniqnm  = 'CHQREQ-1';
        }
        
        // ---- Purpose wise fields Purpose=1 (supplier)----
        if($purpose==1){
            $propstyp         = '1';
            $prpsothrnm       = '';
            $prtyothrnm       = '';
            $prtynm           = mysqli_real_escape_string($con , $_POST['party']);
            //$subprjct         = '';
            //$prjct            = '';
            // ---- get first row prjnm and subprjId for main table ----
            $prjct    = isset($_POST['prjnm'][0])    ? mysqli_real_escape_string($con, $_POST['prjnm'][0])    : '';
            $subprjct = isset($_POST['subprjId'][0]) ? mysqli_real_escape_string($con, $_POST['subprjId'][0]) : '';
            
        }else{
            $propstyp         = '0';
            $prpsothrnm       = mysqli_real_escape_string($con , $_POST['others']);
            $prtyothrnm       = mysqli_real_escape_string($con , $_POST['partyone']);
            $prjct            = mysqli_real_escape_string($con , $_POST['prjct']);
            $subprjct         = mysqli_real_escape_string($con , $_POST['subprjct']);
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
        
        if($_FILES['atach_img']['name'] !='' && !empty($_FILES['atach_img']['name'])){

            $bnkfile = pathinfo($_FILES['atach_img']['name'], PATHINFO_FILENAME); // Returns Filename without extention
            $bnkext = pathinfo($_FILES['atach_img']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
            $atach_img = $bnkfile.'-'.time().'.'.$bnkext;
            move_uploaded_file($_FILES["atach_img"]["tmp_name"], 'cheque_requst_attachmt/'.$atach_img);
        }  else{
            $atach_img="";
        }
        
        //---Project Credit limit
        $subprj_value = mysqli_real_escape_string($con, $_POST['subprj_value']);
        $SprjCrL      = mysqli_real_escape_string($con, $_POST['SprjCrL']);
        $SprjCrLId    = mysqli_real_escape_string($con, $_POST['SprjCrLId']);
        $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']);
        $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
        $subprj_Incvalue_SW = str_replace(',', '', $_POST['subprj_Incvalue']);
        $balance_amount     = str_replace(',', '', $_POST['balnceAmntSuplr']);
        $totsprjChqReqPendingAmount        = str_replace(',', '', $_POST['totsprjChqReqPendingAmount']);
        $totchequeReqAprved_but_NotSignChq = str_replace(',', '', $_POST['totchequeReqAprved_but_NotSignChq']);
        
        // ================================================================
        //  TRANSACTION START
        // ================================================================
        mysqli_begin_transaction($con);
    
        try {
            // ---- Insert main entry ----
            $sql_main = "INSERT INTO `chq_rqentry`(`enteredby`, `deparment_id`, `deparment_hed`, `entrydate`, `propstyp`, `prpsnm`, `prpsother`, `prtynm`, `prjct`, `subprjct`, `prtyother`, `noofchq`, `amount`, `organisation`,`chqtyp`, `descrip`, `dprtmnt`, `chquniqnm`, `prj_value_amnt`, `prj_credit_lmt_amnt`, `prj_drCr_blnc_amnt`, `prj_inprcs_amnt`, `prj_blnc_amnt`, `totsprjChqReqPendingAmount`, `totchequeReqAprved_but_NotSignChq`, `SprjCrLId`, `aprvl_status`, `stage_no`,`holdstatus`, `created_by`, `created_on`, `atach_img`, `status`, `approved_by`) VALUES ('$enteredby','$deparment_id','$deparment_hed','$entrydate','$propstyp','$purpose','$prpsothrnm','$prtynm','$prjct','$subprjct','$prtyothrnm','$noofchq','$amount','$organisation','$chqtyp','$descrip','$dprtmnt','$chquniqnm','$subprj_value','$SprjCrL','$sprjDRCRbalance','$totInprcesAmntSubprjwise','$subprj_Incvalue_SW', '$totsprjChqReqPendingAmount', '$totchequeReqAprved_but_NotSignChq', '$SprjCrLId','$aprvl_status','$stage_no','$holdstatus','$sessionid','$current_date','$atach_img','$status','$approved_by')";
           
            $datamove = mysqli_query($con, $sql_main);
            if(!$datamove) throw new Exception("Main entry failed: " . mysqli_error($con));
    
            $last_id = mysqli_insert_id($con);
            
            // ---- Insert append rows (Supply only) ----
            if($purpose==1){
                $entity = count($_POST['prjnm']);
                $totalsum=0;
                for($i = 0; $i < $entity; $i++){
                    if($_POST['po'][$i]!='' || $_POST['prjnm'][$i]!=''){

                        $po1                = mysqli_real_escape_string($con, $_POST['po'][$i]);   ///   $entity1  
                        $prj1               = mysqli_real_escape_string($con , $_POST['prjnm'][$i]);
                        $subprjId           = mysqli_real_escape_string($con , $_POST['subprjId'][$i]);
                        $totl_po_amnt       = mysqli_real_escape_string($con , $_POST['totl_po_amnt'][$i]);
                        $prj_po_order_pounid=mysqli_real_escape_string($con , $_POST['prj_po_order_pounid'][$i]);

                        $sql_apnd = "INSERT into `chq_rqentry_apnd`(chq_rqentryid,pono,project,subprjId,totl_po_amnt,total,prj_po_order_pounid) VALUES('$last_id','$po1','$prj1','$subprjId','$totl_po_amnt','$amount','$prj_po_order_pounid')";
                        
                        $apnddatamove = mysqli_query($con, $sql_apnd);
                        
                       if(!$apnddatamove) throw new Exception("Append row $i failed: " . mysqli_error($con));
                    }
                }
            }
            
            // ---- Insert history table data ----
            
            $histry_msg          = "Cheque No.: $chquniqnm Has Been Added Successfully";
            $remarks             = "Request Raised";
            
            $sql_history =  "INSERT INTO `chq_rqentry_aprvl`(`chq_rqentry_id`, `aprvr_stg`, `history_stage_no`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$last_id','$aprvl_status','$stage_no', '$holdstatus', '$sessionid', '$descrip', '$current_date', '$remarks', '$ip_address')";
             
            $updthistory = mysqli_query($con, $sql_history);
            if(!$updthistory) throw new Exception("History insert failed: " . mysqli_error($con));
            
            mysqli_commit($con);

            // ---- Notification  ----
            if($purpose == 1){
                $project_id    = isset($_POST['prjnm'][0])    ? mysqli_real_escape_string($con, $_POST['prjnm'][0])    : '';
                $subprj_id = isset($_POST['subprjId'][0]) ? mysqli_real_escape_string($con, $_POST['subprjId'][0]) : '';
            }else{
                $project_id = $_POST['prjct'];
                $subprj_id  = $_POST['subprjct'];
            }
            
            $req_amount = $amount;
            $employeeid = getapprover($con, $menuid, $stage_no, $aprvl_status, $project_id, $subprj_id, $deptid, $req_amount,$sessionid);
            $approver_ids = explode(',', $employeeid);

            $notificationmsg = " Cheque Number - " . $chquniqnm .  " is  Raised By ".$_SESSION['ERP_SESS_FULLNAME'] ." pending for approval from Your Side";
                
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $last_id, "Cheque Request", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $current_date);
            }
            // ---- notification ----
            echo "<script>alert('Data Successfully inserted.');window.location.replace('chequeRequest_List.php');</script>";

        }catch(Exception $e) {
            
            mysqli_rollback($con);
    
            echo "<script>alert('Failed: " . addslashes($e->getMessage()) . "');window.location.replace('chequeRequest_add.php');</script>";
        }
               
        
    }
    //--- For Update
    if(isset($_POST['updatesbmt'])) {
        //print_r($_POST);exit;
        $id                  = $_GET['id'];
        $ckhag               = mysqli_query($con,"SELECT chquniqnm FROM chq_rqentry WHERE id='$id'");
        $ftch_chqNo          = mysqli_fetch_object($ckhag);
        $chquniqnm           = $ftch_chqNo->chquniqnm;

        $deparment_id        = mysqli_real_escape_string($con , $_POST['deparment_id']);
        $deparment_hed       = mysqli_real_escape_string($con , $_POST['deparment_hed']);
        $enteredby           = mysqli_real_escape_string($con , $_POST['enteredby']);
        $entrydate           = mysqli_real_escape_string($con , $_POST['entrydate']);
        $organisation        = mysqli_real_escape_string($con , $_POST['org']);
        $purpose             = mysqli_real_escape_string($con , $_POST['purpose']);  //purpose column
        $amount              = mysqli_real_escape_string($con , $_POST['amnt']);
        
        $chqtyp              = mysqli_real_escape_string($con , $_POST['chqtyp']);
        $descrip             = mysqli_real_escape_string($con , $_POST['dscrptn']);
        $noofchq             = mysqli_real_escape_string($con , $_POST['noofchq']);  
        $dprtmnt             = mysqli_real_escape_string($con , $_POST['dprtmnt']);//dprtmnt
        $approved_by         = '0';
        $status              = '1';
        $holdstatus          = '0';
        $aprvl_status        = '0';
        $stage_no            = '0';
  
        if($purpose==1){
            $propstyp         = '1';
            $prpsothrnm       = '';
            $prtyothrnm       = '';
            $prtynm           = mysqli_real_escape_string($con , $_POST['party']);
            //$prjct            = '';
            //$subprjct         = '';
            //$ttl            = mysqli_real_escape_string($con,$_POST['ttl']);
            $prjct    = isset($_POST['prjnm'][0])    ? mysqli_real_escape_string($con, $_POST['prjnm'][0])    : '';
            $subprjct = isset($_POST['subprjId'][0]) ? mysqli_real_escape_string($con, $_POST['subprjId'][0]) : '';
            
            
            
        }else{
            $propstyp         = '0';
            $prpsothrnm       = mysqli_real_escape_string($con , $_POST['others']);
            $prtyothrnm       = mysqli_real_escape_string($con , $_POST['partyone']);
            $prjct            = mysqli_real_escape_string($con , $_POST['prjct']);
            $subprjct         = mysqli_real_escape_string($con , $_POST['subprjct']);
            $prtynm           = '';
            //$ttl            = '';
            
        }
  
      
        if($_POST['existing_img']!='' && $_FILES['atach_img']['name']== FALSE) {
            $atach_img = $_POST['existing_img']; // old value
        }
        else if($_FILES['atach_img']['name'] !='') {
            $bnkfile = pathinfo($_FILES['atach_img']['name'], PATHINFO_FILENAME); // Returns Filename without extention
            $bnkext = pathinfo($_FILES['atach_img']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
            $atach_img = $bnkfile.'-'.time().'.'.$bnkext;
            move_uploaded_file($_FILES["atach_img"]["tmp_name"], 'cheque_requst_attachmt/'.$atach_img);
        } else {
            $atach_img='';
        }
        
        //---Project Credit limit
        $subprj_value = mysqli_real_escape_string($con, $_POST['subprj_value']);
        $SprjCrL      = mysqli_real_escape_string($con, $_POST['SprjCrL']);
        $SprjCrLId    = mysqli_real_escape_string($con, $_POST['SprjCrLId']);
        $sprjDRCRbalance = mysqli_real_escape_string($con, $_POST['sprjDRCRbalance']);
        $totInprcesAmntSubprjwise = mysqli_real_escape_string($con, $_POST['totInprcesAmntSubprjwise']);
        $subprj_Incvalue_SW = str_replace(',', '', $_POST['subprj_Incvalue']);
        $balance_amount     = str_replace(',', '', $_POST['balnceAmntSuplr']);
        $totsprjChqReqPendingAmount        = str_replace(',', '', $_POST['totsprjChqReqPendingAmount']);
        $totchequeReqAprved_but_NotSignChq = str_replace(',', '', $_POST['totchequeReqAprved_but_NotSignChq']);
  
        //-- old  
        //$datamove=mysqli_query($con,"UPDATE chq_rqentry SET organisation='$org' , dprtmnt = '$dprtmnt' , propstyp = '$prpstype',prpsnm='$purpose',prpsother='$prpsothrnm',prtynm='$prtynm',prjct='$prjct', prtyother='$prtyothrnm',amount='$amnt',chqtyp='$chqtyp',descrip='$dscrptn',atach_img='$atach_img',noofchq='$noofchq', deparment_id='$deparment_id', deparment_hed='$deparment_hed',`aprvl_status`='0',`holdstatus`='0',`created_by`='$createdby',`created_on`='$current_date',`status`='1',`approved_by`='$approved_by' WHERE `id`='$id'");
        //--New
        $datamove=mysqli_query($con,"UPDATE `chq_rqentry` SET `enteredby`='$enteredby',`deparment_id`='$deparment_id',`deparment_hed`='$deparment_hed',`entrydate`='$entrydate',`propstyp`='$propstyp',`prpsnm`='$purpose',`prpsother`='$prpsothrnm',`prtynm`='$prtynm',`prjct`='$prjct',`subprjct`='$subprjct',`prtyother`='$prtyothrnm',`noofchq`='$noofchq',`amount`='$amount',`organisation`='$organisation',`chqtyp`='$chqtyp',`descrip`='$descrip',`dprtmnt`='$dprtmnt', `prj_value_amnt`='$subprj_value', `prj_credit_lmt_amnt`='$SprjCrL', `prj_drCr_blnc_amnt`='$sprjDRCRbalance', `prj_inprcs_amnt`='$totInprcesAmntSubprjwise', `prj_blnc_amnt`= '$subprj_Incvalue_SW', `totsprjChqReqPendingAmount`='$totsprjChqReqPendingAmount',`totchequeReqAprved_but_NotSignChq`='$totchequeReqAprved_but_NotSignChq', `SprjCrLId`='$SprjCrLId',`aprvl_status`='$aprvl_status',`holdstatus`='$holdstatus',`created_by`='$sessionid',`created_on`='$current_date',`atach_img`='$atach_img',`status`='$status',`approved_by`='$approved_by' WHERE `id`='$id' ");
  
        if($datamove){
            $datamove=mysqli_query($con,"DELETE FROM chq_rqentry_apnd WHERE `chq_rqentryid`='$id'");
            if($purpose==1){
                $entity = count($_POST['prjnm']);
                //echo $entity."<br><br><br><br>";
                $totalsum=0;
                for($i = 0; $i < $entity; $i++){
                    if($_POST['po'][$i]!='' || $_POST['prjnm'][$i]!=''){
                        $po1                = mysqli_real_escape_string($con, $_POST['po'][$i]);   ///   $entity1
                        $prj1               = mysqli_real_escape_string($con , $_POST['prjnm'][$i]);
                        $subprjId           = mysqli_real_escape_string($con , $_POST['subprjId'][$i]);
                        $totl_po_amnt       = mysqli_real_escape_string($con , $_POST['totl_po_amnt'][$i]);
                        $prj_po_order_pounid=mysqli_real_escape_string($con , $_POST['prj_po_order_pounid'][$i]);

                        $apnddatamove=mysqli_query($con,"INSERT into `chq_rqentry_apnd`(chq_rqentryid,pono,project,subprjId,totl_po_amnt,total,prj_po_order_pounid) VALUES('$id','$po1','$prj1','$subprjId','$totl_po_amnt','$amount','$prj_po_order_pounid')");
                    }
                }
                //$msg="Data Successfully Updated";
            }else{
                //$msg="Data Successfully Updated";
            }
            $histry_msg          = "Cheque No.: $chquniqnm Has Been Updated Successfully";
            $remarks             = "Updated";
            //--update history table after insert--
            $expnmsg_sql=  "UPDATE chq_rqentry_aprvl SET aprvr_stg ='94'  WHERE chq_rqentry_id = '".$id."'";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
      
            $updthistory = mysqli_query($con,"INSERT INTO `chq_rqentry_aprvl`(`chq_rqentry_id`, `aprvr_stg`, `history_stage_no`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$id','$aprvl_status','$stage_no', '$holdstatus', '$sessionid', '$descrip', '$current_date', '$remarks', '$ip_address')");

            //- notification --//
            if($purpose==1){
                $project_id = isset($_POST['prjnm'][0])    ? mysqli_real_escape_string($con, $_POST['prjnm'][0])    : '';
                $subprj_id = isset($_POST['subprjId'][0]) ? mysqli_real_escape_string($con, $_POST['subprjId'][0]) : '';
            }else{
                $project_id = $_POST['prjct'];
                $subprj_id  = $_POST['subprjct'];
            }
            $req_amount = $amount;
            $employeeid = getapprover($con, $menuid, $stage_no, $aprvl_status, $project_id, $subprj_id, $deptid, $req_amount,$sessionid);
            $approver_ids = explode(',', $employeeid);

            $notificationmsg = " Cheque Number - " . $chquniqnm .  " is  Updated By ".$_SESSION['ERP_SESS_FULLNAME'] ." pending for approval from Your Side";
                
            foreach ($approver_ids as $approver_id) {
                saveNotice($con, $id, "Cheque Request", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $current_date);
            }
            //-- notification --/
            echo "<script>alert('Data Successfully Updated.');window.location.replace('chequeRequest_List.php');</script>";
        }else{
            $msg="Failed to Insert;";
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
    $dptsql = mysqli_query($con, "SELECT y.head_name FROM hr_department x, module_set_position y  WHERE x.id = y.position AND y.abbreviation = 'DH'  AND y.position = '".$deptid."'");
    $ftch_dpt = mysqli_fetch_object($dptsql);
    $dept_headapvl = $ftch_dpt->head_name;

    //////////////////Retrive all data /////////////////
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $data = mysqli_query($con,"SELECT x.*,m.`fullname` AS `createdNam`FROM `chq_rqentry` x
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
        .field_mandatory{
            color:red;
        }
    </style>
    <script>
        function getcname() {
            var org = $("#org").val();
            var party = $("#party").val();
            var purpose = $("#purpose").val();
            // alert("org = "+org);
            if(party != '' && purpose=="1" && org!=''){ 
                //('dolrexpfrcoltn.php?eid='+idpass+'&ordrno='+ordrno)
                $('#orderdtls').load('projectpodata.php?suplr_pty='+party+'&orgnsn='+org).fadeIn('fast');
            }else{
                //$('#orderdtls').load('projectpodata.php').fadeOut('fast');
                $('#orderdtls').hide();
            }
        }
    </script>
    <script>
        $(document).ready(function(){
            $("#rqstsbmt").click(function(){ 
                var org          = $("#org").val();
                var purpose      = $("#purpose").val();
                var amnt         = parseFloat($("#amnt").val()) || 0;
                var chqtyp       = $("#chqtyp").val();
                var others       = $("#others").val();
                var partyone     = $("#partyone").val();
                var dscrptn      = $("#dscrptn").val();
                var party        = $("#party").val();
                var prjct        = $("#prjct").val();
                var subprjct     = $("#subprjct").val();
                var atach_img    = $("#atach_img").val();
                var noofchq      = $("#noofchq").val();
                var dprtmnt      = $("#dprtmnt").val();
        
                var totl_chqe_amnt = parseFloat($("#totl_chqe_amnt").val()) || 0;
                var totl_used_amt  = parseFloat($("#totl_used_amt").val()) || 0;
                var remain_amt     = totl_chqe_amnt - totl_used_amt;
        
                // Project balance
                var subprj_Incvalue = ($("#subprj_Incvalue").val() || "").trim();
                var total_prjBalance        = parseFloat(subprj_Incvalue) || 0;
        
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
                if(org == '') {
                    showError('#org', 'errororg', 'orgmsg', '! Please Select The Organisation');
                    return false;
                }
                //---  Purpose
                clearBorder('#org');
                if(purpose == '') {
                    showError('#purpose', 'errorpurps', 'purpsmsg', '! Please Select The Purpose');
                    return false;
                }
        
                //--- Party (Supply only)
                clearBorder('#purpose');
                if(purpose == '1' && party == '') {
                    showError('#party', 'errorprty', 'prtymsg', '! Please Select The Party Name');
                    return false;
                }
        
                //--- Table row validation- prjnm, po, totl_po_amnt (Supply only)
                var isValid = true;
                $(".prjnm").each(function () {
                    var $row         = $(this).closest('tr');
                    var po           = $row.find('.po').val();
                    var subprjId     = $row.find('.subprjId').val();
                    var totl_po_amnt = $row.find('.totl_po_amnt').val();
                    var prjnm        = $(this).val();
        
                    if(purpose == '1' && party != '' && prjnm == '') {
                        $("#tblmsg").html("! Please Select Project");
                        $("#errortbl").show().delay(6000).fadeOut();
                        $(this).focus();
                        isValid = false;
                        return false; // break .each()
                    }
                    else if(purpose == '1' && party != '' && subprjId == '') {
                        $("#tblmsg").html("! Please Select Sub Project");
                        $("#errortbl").show().delay(6000).fadeOut();
                        $(this).focus();
                        isValid = false;
                        return false; // break .each()
                    }
                    else if(purpose == '1' && party != '' && po == '') {
                        $("#tblmsg").html("! Please Select PO No");
                        $("#errortbl").show().delay(6000).fadeOut();
                        $row.find('.po').focus();
                        isValid = false;
                        return false;
                    }
                    else if(purpose == '1' && party != '' && (totl_po_amnt == '' || totl_po_amnt == '0.00' || totl_po_amnt == '0')) {
                        $("#tblmsg").html("! Amount 0 Not Allowed / Please Provide PO Amount");
                        $("#errortbl").show().delay(6000).fadeOut();
                        $row.find('.totl_po_amnt').focus();
                        isValid = false;
                        return false;
                    }
                });
        
                if(!isValid) return false; // stops form submit
        
                //--- Others Purpose (non-Supply)
                if(purpose != '1' && others == '') {
                    showError('#others', 'errorothr', 'othrmsg', '! Please Enter Other Purpose Name');
                    return false;
                }
        
                //--- Party Name (non-Supply)
                clearBorder('#others');
                if(purpose != '1' && partyone == '') {
                    clearBorder('#purpose');
                    showError('#partyone', 'errorptyone', 'ptyonemsg', '! Please Enter Other Party Name');
                    return false;
                }
        
                //--- Project (non-Supply)
                clearBorder('#partyone');
                if(purpose != '1' && prjct == '') {
                    clearBorder('#purpose,#others,#partyone');
                    showError('#prjct', 'errorprjct', 'prjctmsg', '! Please Select Project Name');
                    return false;
                }
        
                //--- Sub Project (non-Supply)
                clearBorder('#prjct');
                if(purpose != '1' && subprjct == '') {
                    clearBorder('#purpose,#others,#partyone,#prjct');
                    showError('#subprjct', 'errorsubprjct', 'subprjctmsg', '! Please Select Sub Project Name');
                    return false;
                }
        
                //--- Amount empty or zero
                clearBorder('#subprjct');
                if(amnt == '' || amnt == 0) {
                    clearBorder('#purpose,#partyone,#po');
                    showError('#amnt', 'erroramnt', 'amntmsg', '! Please Enter Amount Zero Not Allow');
                    return false;
                }
        
                //--- Amount vs remain_amt (Only For Supply)
                if(purpose == '1' && amnt > remain_amt) {
                    $("#amnt").val("");
                    alert("You are requesting above amount Rs." + totl_chqe_amnt + ". Please request less or equal to Rs." + remain_amt);
                    $("#amnt").css("border", "2px solid #ec1313");
                    $("#amnt").focus();
                    return false;
                }
        
                //--- Amount vs Project Balance 
                if(total_prjBalance <= 0){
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
                }
        
                //--- Number of Cheques
                clearBorder('#amnt');
                if(noofchq == '') {
                    clearBorder('#purpose,#amnt');
                    showError('#noofchq', 'errornochq', 'nochqmsg', '! Please Enter Number of Cheques');
                    return false;
                }
        
                //--- Cheque Type
                clearBorder('#noofchq');
                if(chqtyp == '') {
                    clearBorder('#purpose,#amnt,#noofchq');
                    showError('#chqtyp', 'errorchqtyp', 'chqtypmsg', '! Please Select The Cheque Type');
                    return false;
                }
        
                //--- Department
                clearBorder('#chqtyp');
                if(dprtmnt == '') {
                    clearBorder('#purpose,#amnt,#chqtyp');
                    showError('#dprtmnt', 'errordptmt', 'dptmtmsg', '! Please Select The Department');
                    return false;
                }
        
                //--- Description
                clearBorder('#dprtmnt');
                if(dscrptn == '') {
                    clearBorder('#purpose,#dprtmnt,#chqtyp');
                    showError('#dscrptn', 'errordscrptn', 'dscrptnmsg', '! Please Enter The Description');
                    return false;
                }
        
                //--- Attachment
                clearBorder('#dscrptn');
                if(atach_img == '') {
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
        $(function(){
            
            //---Old 
            /*$("#purpose").change(function(){
                //-- reset supplier dropdown
                $("#party").val("").trigger("change");
                if($(this).val() != 1){
                    $("#prtwo").hide();
                    $("#prone").show();//prone
                    $("#prthree").show();//prthree
                    $("#prtfour").show();
                    $("#otr").show();
                    $("#prtybox").show();
                    $('#orderdtls').load('projectpodata.php').fadeOut('fast');
                }else{
                    $("#otr").hide();
                    $("#prone").hide();
                    $("#prthree").hide();
                    $("#prtwo").show();   //prorgnl
                    $("#prtfour").hide();
                    $("#prtybox").show();

                }
            });*/
            
            //---New 
            $("#purpose").change(function(){
                $("#party").val("").trigger("change");
                if($(this).val() == ''){
                    // default/empty — hide everything
                    $("#prtwo").hide();
                    $("#prone").hide();
                    $("#prthree").hide();
                    $("#prtfour").hide();
                    $("#otr").hide();
                    $("#prtybox").hide();
                    $('#orderdtls').hide();
                } else if($(this).val() != 1){
                    $("#prtwo").hide();
                    $("#prone").show();
                    $("#prthree").show();
                    $("#prtfour").show();
                    $("#otr").show();
                    $("#prtybox").show();
                    $('#orderdtls').load('projectpodata.php').fadeOut('fast');
                } else {
                    $("#otr").hide();
                    $("#prone").hide();
                    $("#prthree").hide();
                    $("#prtwo").show();
                    $("#prtfour").hide();
                    $("#prtybox").show();
                }
            });

            $("#org").change(function(){
                $("#purpose").val("").trigger("change");
                if ($(this).val() == ''){
                    $("#prtwo").hide();
                    $("#prone").hide();//prone
                    $("#otr").hide();
                    $("#prtybox").hide();
                    $('#orderdtls').hide();
                    //$('#orderdtls').load('projectpodata.php').fadeOut('fast');
                }
            });
            
            $("#party").on('change', function(){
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
        //     if(purpose =='1' && Number(amnt) > Number(ttleamnt)) {
        //         $("#amnt").val("");
        //         alert("Amount Should be less or equal to Amount This =" +ttleamnt);
        //         $("#amnt").css("border","1px solid #ec1313");
        //         $("#amnt").focus();
        //     }
        // }
    </script>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 text-center"><?php if(isset($_GET['id'])) { echo "Update Cheque Request "; } else { echo "Add Cheque Request " ;} ?>
                        <span class="float-right list_icon mt-1">
                            <a href="#" onclick="javascript:location.href = 'chequeRequest_List.php'"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                            <!-- <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-2xl"></i></a> -->
                        </span>
                    </h4> 
                </div>    
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <?php if(isset($_GET['id'])) { $titleRefresh = "updating";}else{$titleRefresh = "entering";} ?>
                    <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while <?php echo $titleRefresh;?> Cheque Request.</span><br>
                    <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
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
                                <input type="hidden" name="idpass" id="idpass" value="<?php if(isset($_GET['id'])) { echo $mainId; } ?>" >
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <!----------GET department head and department Id open------------->
                                    <input type="hidden" name="deparment_id" id="deparment_id" value="<?php echo $deptid ; ?>" >
                                    <input type="hidden" name="deparment_hed" id="deparment_hed" value="<?php echo $dept_headapvl; ?>" >  
                                    <!----------GET department head and department Id CLOSE------------->
                                    <!---- Only For Project Credit limit Start ---->
                                	<?php
                                	if(isset($_GET['id'])){
                                	    if($fetch->propstyp=='1'){ ?>
                                	        <input type="hidden" class="form-control" name="splrnm" id="splrnm"  value="<?php echo $fetch->prtynm; ?>">
                                	    <?php } ?>
                                	    <!--<input type="hidden" name="allreq_suplr_id" id="allreq_suplr_id" value="<?php echo $mainId; ?>" class="form-control">-->
                                	    <input type="hidden" name="editMainId_ChqReq" id="editMainId_ChqReq" value="<?php echo $mainId; ?>" class="form-control">
                                	    <input type="hidden" id="EditpageId" name="EditpageId" value="<?php if(isset($_GET['id'])) { echo $mainId; } ?>">
                                	    <?php
                                	}
                                	?>
                                	
                                	<!---- Only For Project Credit limit End ---->
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="enteredby">Entered By <span class="field_mandatory">*</span></label>
                                            <input type="text" class="form-control" name="enteredbyName" id="enteredbyName" value="<?php if(isset($_GET['id'])){ echo $createdNam; }else{ echo $enteredbyNm; } ?>"  readonly>
                                            <input type="hidden" class="form-control" name="enteredby" id="enteredby" value="<?php echo $sessionid ; ?>"  readonly>             
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="entrydate"> Date <span class="field_mandatory">*</span></label>
                                            <input type="text" class="form-control" name="entrydate" id="entrydate" value="<?php if(isset($_GET['id'])){ echo $entrydate; }else{ echo date('Y-m-d'); } ?>"  readonly>                              
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="org">Organisation <span class="field_mandatory">*</span></label>
                                            <select name="org" id="org" class="form-control select2" onchange="getcname()">
                                                <?php
                                                $sqs = mysqli_query($con,"SELECT id,organisation FROM prj_organisation WHERE status='1' AND id!='0' ORDER BY organisation ASC");
                                                $org_selected_id = isset($_GET['id']) ? $organisationId : '';
                                                if(mysqli_num_rows($sqs) > 0){
                                                    echo "<option value=''>-- Organisation --</option>";
                                                    while($rsm = mysqli_fetch_object($sqs)){
                                                        $idds = $rsm->id;
                                                        $organisationName = $rsm->organisation;
                                                        $selected = ($org_selected_id == $idds) ? "selected" : "";

                                                        echo "<option value='$idds' $selected>$organisationName</option>";
                                                    }
                                                }else{
                                                    echo "<option value=''>No Record Found</option>";
                                                }
                                                ?> 
                                            </select>
                                        </div>
                                        <div class="col-md-12" id="errororg" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="orgmsg"></strong>  
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">Purpose <span class="field_mandatory">*</span></label>
                                            <select id="purpose" name="purpose" class="form-control select2">
                                                <?php
                                                if($sessionid == '520' || $sessionid == '74' || $sessionid == '1' || $sessionid == '2' || $sessionid == '42' || $sessionid == '907' || $sessionid == '84'){
                                                $purposes = ["1" => "SUPPLY", "2" => "Insurance", "3" => "Finance", "4" => "New account Opening", "5" => "For Unsecured Loan", "6" => "DD", "7" => "FD", "8" => "Vendor", "9" => "Transporter", "10" => "Employee", "0" => "OTHERS(SPECIFY DETAILS)"
                                                ];
                                                }else{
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
                                    <?php  
                                    //===========Supply not Hear start=============  
                                    //--Other Purpose text box
                                    if(isset($_GET['id'])) {
                                        if($fetch->propstyp=='0'){
                                        ?>
                                    <div class="col-lg-4"  id="otr">
                                    <?php }else{ ?>
                                    <div class="col-lg-4" id="otr" style="display:none;">
                                    <?php } }else{  ?>
                                    <div class="col-lg-4" id="otr" style="display:none;">
                                    <?php } ?>
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">Other Purpose :</label>
                                            <input type="text" class="form-control" name="others"  id="others" value="<?php if(isset($_GET['id']) && $fetch->propstyp=='0') { echo $fetch->prpsother; } ?>" placeholder="Mention Other Purpose Details Here" autocomplete="off" onkeydown="return /[a-z ]/i.test(event.key)">
                                        </div>
                                        <div class="col-md-12" id="errorothr" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="othrmsg"></strong> 
                                        </div>
                                    </div>
                                    <?php  
                                    //---Party Name text box
                                    if(isset($_GET['id'])) {
                                        if($fetch->propstyp=='0') {
                                        ?>
                                    <div class="col-lg-4" id="prone">
                                    <?php }else{ ?>
                                    <div class="col-lg-4" id="prone" style="display:none;">
                                    <?php } }else{  ?>
                                    <div class="col-lg-4" id="prone" style="display:none;">
                                    <?php } ?>
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">Party Name :</label>
                                            <?php // if(isset($_GET['id']) && $fetch->propstyp=='0' ) {  ?>
                                            <input type="text" name="partyone" id="partyone" placeholder="Mention Other Party Name Details Here" value="<?php if(isset($_GET['id']) ){ echo $fetch->prtyother; } ?>"  class="form-control" autocomplete="off" onkeydown="return /[a-z ]/i.test(event.key)">
                                        </div>
                                        <div class="col-md-12" id="errorptyone" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="ptyonemsg"></strong> 
                                        </div>
                                    </div>
                            
                                    <?php  
                                    //--project when supply not comes
                                    if(isset($_GET['id'])) {
                                        if($fetch->propstyp=='0') {
                                        ?>
                                    <div class="col-lg-4" id="prthree">
                                    <?php }else{ ?>
                                    <div class="col-lg-4" id="prthree" style="display:none;">
                                    <?php } }else{  ?>
                                    <div class="col-lg-4" id="prthree" style="display:none;">
                                    <?php } ?>
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">Project :</label>
                                            <select class="form-control select2" name="prjct" id="prjct" onchange="getSubProjct();loadSubProjectFinancials();">
                                            <!--<select class="form-control select2" name="prjct" id="prjct" onchange="getSubProjct();loadSubProjectFinancials();">-->
                                                <?php 
                                                $prjct = $fetch->prjct;
                                                
                                                $getprj=mysqli_query($con,"SELECT `id`, `pname` FROM `prj_project` WHERE `status`='1' ");
                                                if(mysqli_fetch_object($getprj) > 0){
                                                    echo '<option value="">---Select Project---</option>';
                                                    while($ftch_prj=mysqli_fetch_object($getprj)){
                                                        $selected = '';
                                                        if (isset($_GET['id']) && $prjct !== '' && $prjct != 0) { 
                                                            $selected = ($ftch_prj->id == $prjct) ? "selected" : ''; 
                                                        }
                                                            
                                                        echo "<option value='$ftch_prj->id' $selected>" . htmlspecialchars($ftch_prj->pname, ENT_QUOTES, 'UTF-8') . "</option>"; 
                                                    }
                                                }else{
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
                                    if(isset($_GET['id'])) {
                                        if($fetch->propstyp=='0') {
                                        ?>
                                    <div class="col-lg-4" id="prtfour">
                                    <?php }else{ ?>
                                    <div class="col-lg-4" id="prtfour" style="display:none;">
                                    <?php } }else{  ?>
                                    <div class="col-lg-4" id="prtfour" style="display:none;">
                                    <?php } ?>
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">Sub Project :</label>
                                            <select class="form-control select2" name="subprjct" id="subprjct">
                                                <option value="">---Select Sub Project---</option>
                                                <?php 
                                                $subprjct = $fetch->subprjct;
                                                
                                                $getsprj=mysqli_query($con,"SELECT `id`, `spname` FROM `prj_subproject` WHERE `status`='1'  AND pid='$prjct'");
                                                
                                                while($ftch_sprj=mysqli_fetch_object($getsprj)){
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
                                    if(isset($_GET['id'])) {
                                        if($fetch->propstyp=='0') {
                                        ?>
                                    <div class="col-lg-4" id="prtwo" style="display:none;">
                                    <?php }else{ ?>
                                    <div class="col-lg-4" id="prtwo">
                                    <?php } }else{  ?>
                                    <div class="col-lg-4" id="prtwo" style="display:none;">
                                        <?php } ?>
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">Party Name :</label>
                                            <?php // if(isset($_GET['id']) && $fetch->propstyp=='0' ) {  ?>
                                            <select id="party" name="party" class="form-control select2"  onchange="getcname()">
                                                <?php
                                                if(isset($_GET['id'])) {
                                                    if($fetch->propstyp!='0'){
                                                    $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                                                    $fthsplr = mysqli_fetch_object($splrqr);
                                                    echo "<option value='".$fetch->prtynm."'>".$fthsplr->supplier_name."</option>";
                                                    }
                                                } 
                                                ?>
                                                <option value="">--- Supplier Name ---</option>
                                                <?php
                                                $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' ORDER BY `supplier_name` ASC");
                                                while ($fthsplr = mysqli_fetch_object($splrqr)){
                                                    echo "<option value='".$fthsplr->id."'>".$fthsplr->supplier_name."</option>";
                                                } ?>
                                            </select>
                                        </div>
                                        <div class="col-md-12" id="errorprty" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="prtymsg"></strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12" id="orderdtls">
                                </div>
                                <div class="col-md-12" id="errortbl" style="display:none;">
                                    <center><strong style="color:red;font-size: 14px;" id="tblmsg"></strong></center>
                                </div>
                                <div class="col-md-12" id="Supply_otherpurpose">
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
                                                    <input type="hidden" class="form-control" name="sprjDRCRbalance" id="sprjDRCRbalance" readonly> <!----Subproject wise total Collection Amount--->
                                                    <input type="hidden" class="form-control" name="sprjOveralCollection" id="sprjOveralCollection" readonly> <!----Subproject wise total Collection Amount--->
                                                    <input type="hidden" class="form-control" name="sprjOveralPaidAmount" id="sprjOveralPaidAmount" readonly> <!---- Subproject Wise total paid Amount ='2' --->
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
                                                <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly> <!----Payment Request Pending Sub-project Wise--->
                                                <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                                                <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                                                <input type="hidden" class="form-control" name="totsprjChqReqPendingAmount" id="totsprjChqReqPendingAmount" readonly>
                                                <input type="hidden" class="form-control" name="totchequeReqAprved_but_NotSignChq" id="totchequeReqAprved_but_NotSignChq" readonly>
                                                <!--<input type="hidden" class="form-control" name="totchequeAssignImport" id="totchequeAssignImport" readonly>-->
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
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="prfee">Amount <span class="field_mandatory">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                <input type="number" step="0.01" name="amnt" id="amnt" class="form-control amntnum" placeholder="9699.99" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $fetch->amount; } ?>">
                                            </div>
                                            <div class="col-md-12" id="erroramnt" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 10px;" id="amntmsg"></strong> 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="prfee">Number of Cheques <span class="field_mandatory">*</span></label>
                                            <input type="text" name="noofchq" id="noofchq" class="form-control" value="<?php if(isset($_GET['id'])) { echo $fetch->noofchq; } ?>"  onkeypress="return event.charCode >= 48 && event.charCode <= 57" placeholder="Mention Number of Cheques Here" maxlength='3' autocomplete="off">
                                        </div>
                                        <div class="col-md-12" id="errornochq" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="nochqmsg"></strong> 
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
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
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="ltr_ctg_nm">DEPARTMENT <span class="field_mandatory">*</span></label>
                                            <select id="dprtmnt" name="dprtmnt" class="form-control select2">
                                                <?php
                                                $deptmntqry=mysqli_query($con,"SELECT id,dept_name FROM `hr_department` WHERE status='1' AND `app_status`='1' ");
                                                $deptcnt=mysqli_num_rows($deptmntqry);
                                                $dpartmntId_selected_id = isset($_GET['id']) ? $fetch->dprtmnt : '';
                                                if($deptcnt>1){
                                                    echo "<option value=''>--Select Department--</option>";
                                                    while($datadpt=mysqli_fetch_object($deptmntqry)){
                                                        $selected = ($dpartmntId_selected_id == $datadpt->id) ? 'selected' : '';
                                                        
                                                        echo "<option value='{$datadpt->id}' $selected>{$datadpt->dept_name}</option>";  
                                                    }
                                                }else{
                                                    echo "<option>No Records Found</option>";
                                                } 
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-12" id="errordptmt" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="dptmtmsg"></strong>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="leaversn">Description<span class="field_mandatory">*</span></label>
                                            <textarea name="dscrptn" id="dscrptn" class="form-control" rows="4" placeholder="Mention Details Here..." style="resize: none;"><?php //if(isset($_GET['id'])){ echo $fetch->descrip; } ?></textarea>
                                        </div>
                                        <div class="col-md-12" id="errordscrptn" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="dscrptnmsg"></strong> 
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="img_attch">Attachment<span class="field_mandatory">*</span></label>
                                            <input type="file" name="atach_img" id="<?php if(isset($_GET['id'])){ echo "existing_img"; } else { echo "atach_img";} ?>" class="form-control" autocomplete="off">
                                            <!--<input type="file" name="atach_img" id="<?php if(isset($_GET['id'])){ echo "existing_img"; } else { echo "atach_img";} ?>" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png">
                                            <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>-->
                                            <?php 
                                            if(isset($_GET['id'])){ 
                                                $supported_img = array(
                                                    'gif','jpeg','jpg','png'
                                                );
                                                $img_file_name = $fetch->atach_img;
                                                $ext = strtolower(pathinfo($img_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                                if (in_array($ext, $supported_img)) {
                                                    echo '<div class="form-group mb-0"><a href="cheque_requst_attachmt/' . $fetch->atach_img . '" download>
                                                    <img src="cheque_requst_attachmt/' . $fetch->atach_img . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></a>
                                                    </div>';
                                                }else {
                                                    echo '<div class="form-group mb-0"><a href="cheque_requst_attachmt/' . $fetch->atach_img . '" download>
                                                    <img src="pdf_or_excel.png" width="100" height="100" style="margin:0px"> </a>
                                                    </div>';
                                                }
                                                ?>
                                                <!--<div>
                                                    <a href="cheque_requst_attachmt/<?php echo $fetch->atach_img; ?>" download>
                                                        <?php //echo $fetch->atach_img; ?>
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
                                    <!-- <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "rqstsbmt"; } ?>" id="rqstsbmt" value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "INSERT"; } ?>" class="btn btn-success mr-2 mb-2" style="float:right;"> -->
                                    <input type="submit" name="<?php echo isset($_GET['id']) ? 'updatesbmt' : 'rqstsbmt'; ?>" id="rqstsbmt" value="<?php echo isset($_GET['id']) ? 'UPDATE' : 'SUBMIT';?>" class="btn btn-success mr-2" style="float: right; margin-right: 20px;" >
                                </div>          
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php 
    require_once('../../../new_footer.php'); 
    include("project_crdit_Limt/modelsForDetailsViewPage.php"); 
    /*if(isset($_GET['id'])) {
        //---Edit time Project Credit limit
    	require_once('project_crdit_Limt/payment_ajax_edit.php');
    }else{
        require_once('payment_function_ajax.php');
    }*/
    require_once('payment_function_ajax.php');
?>
     
    <script>
        $(document).ready(function () {
            loadmypage();
        });
        /*function loadmypage(){
            var org = $("#org").val();
            var idpass = $("#idpass").val();
            var party = $("#party").val();
            var purpose = $("#purpose").val(); 
            if(idpass != '' && party != '' && party!="0" && party!='' && purpose=="1" && org != ''){
                //$('#orderdtls').load('projectpodata_editAjax.php?edit_suplr_pty='+party+'&edit_id='+idpass+'&orgnsn='+org).fadeIn('fast');
                $('#orderdtls').load('projectpodata.php?edit_suplr_pty='+party+'&edit_id='+idpass+'&orgnsn='+org).fadeIn('fast');
            }
            // else{
            //     $('#orderdtls').load('projectpodata.php?edit_suplr_pty='+party+'&edit_id='+idpass+'&orgnsn='+org).fadeOut('fast');
            // }
        } */
        
        function loadmypage(){
            var org    = $("#org").val();
            var idpass = $("#idpass").val();
            var party  = $("#party").val();
            var purpose = $("#purpose").val(); 
            
            if(idpass != '' && party != '' && party != "0" && party != '' && purpose == "1" && org != ''){
                $('#orderdtls').load('projectpodata.php?edit_suplr_pty=' + party + '&edit_id=' + idpass + '&orgnsn=' + org,
                    function() {
                        // #orderdtls fully loaded when #prjnm  value get
                        loadSubProjectFinancials();
                    }
                ).fadeIn('fast');
            }else if(idpass != '' && purpose != '1' && purpose != ''){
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
        function getSubProjct(){
            var prjct = $('#prjct').val();
            if(prjct!=''){
                $.ajax({
                    url:'Get_subProject_with_Other.php',
                    data: {action:"getsprjDtls",prjct:prjct},
                    type:'POST',
                    success:function(data){
                        $('#subprjct').html(data);
                    }
                })
            }
        }
    </script>
