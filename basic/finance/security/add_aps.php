<?php 
    require_once('../../auth.php'); 
    require_once('../../config.php');
    include "securityfunctions.php";
    $db = new securityfunctions($con);
    include('../../workflownotif.php');
    ?>
<!-- 
    ::Page Nomenclature::
    # Module Name: Finance Module <Add APS>
    # Page Name: add_aps.php <self page name>
    # About Page: This page For Add APS.
            
    # Creation By: Gayatri <who created the page>
    # Creation Date: 2022-02-15 <page creation date>
    
    # Linked Page(s): allaps.php,vwaps.php,add_aps.php<pages name that link with this page>
    # Database Tables: fin_apsapndtls,fin_apsdtls,fin_aps_enquiry_msgs,fin_aps_useddetail.
     <tables name that link with this page>
    -->
<?php
    $history="-1";
    ?>
<?php
    if(isset($_POST['apssbmt'])){ //Submit
        $field['orgnstion'] = $_POST['orgnstion'];//organisation
        $field['apspreprd_dt'] = $_POST['apspreprd_dt'];//cpbg prepare date
        $field['apsd_dt'] = $_POST['apsd_dt'];//APS end date
        $field['aps_amnt'] = $_POST['aps_amnt'];//APS amount
        $field['aps_tender_no'] = $_POST['aps_tender_no'];//APS  tender name
        $field['dept_aps'] = $_POST['dept_aps'];//APS  dept name
        $field['state_aps'] = $_POST['state_aps'];//APS  state name
        $field['totl_amnt'] = $_POST['totl_amnt'];//APS  total amount
        $field['return_dt'] = $_POST['return_dt'];//APS  total amount
        $field['created_by'] = $_SESSION['ERP_SESS_ID'];
        $field['created_on'] = date('Y-m-d H:i:s');
        $aps_insert_id=$db->addRecordtoDatabase($field,"fin_apsdtls");
        if($aps_insert_id){
            $cnt = count($_POST['secrytpe']);
            for($i = 0; $i < $cnt; $i++) {
                if($_POST['secrytpe'][$i]!="") {
                    $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]); 
                    $created_by= $_SESSION['ERP_SESS_ID'];
                    $created_on= date('Y-m-d H:i:s'); 
                    $apsid = "APS_".$aps_insert_id;
                    //fd section
                    if($_POST['secrytpe'][$i] == "FD"){
                       $field1['aps_id'] = $aps_insert_id;
                        $field1['docno_emd'] = $_POST['doc_no'][$i];
                        $field1['secrytpe'] = $secrytpe;
                        $field1['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                        $field1['avl_remnfd_amt'] = $_POST['fdremnamt'][$i];
                        $field1['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                        $field1['ramtfd_emd'] = $_POST['ramtfd_emd'][$i];
                        $field1['created_by'] = $created_by;
                        $field1['created_on'] = $created_on;
                        $aps_fdinsert_id=$db->addRecordtoDatabase($field1,"fin_apsapndtls");
                        if($aps_fdinsert_id > 0){
                            $fdid = $_POST['doc_no'][$i];//fd id
                            $fddetails = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdid'");
                            $fddetai = mysqli_fetch_object($fddetails);
                            $emdamount = $_POST['aps_amnt'];//aps amount
                            $orgnstion = $_POST['orgnstion'];
                            $state = $_POST['state_aps'];
                            $dept = $_POST['dept_aps'];
                            $fdamount = $_POST['amtfd_emd'][$i];
                            $fdamt_usdg = $_POST['fdamt_usdg'][$i];
                            $ramtfd_emd = $_POST['ramtfd_emd'][$i];//not in used
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_fd_useddetail`(`fd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($fdid,'FD','".$aps_fdinsert_id."','APS','".$apsid."','".$emdamount."','".$orgnstion."','".$state."','".$dept."','".$fdamount."','".$fdamt_usdg."','".$ramtfd_emd."','".$created_on."','0')");//insert to fd used table
                            if($ifdusd){
                               $slctqrmn = mysqli_query($con, "SELECT SUM(fd_usedamt) as fd_usedamt FROM `fin_fd_useddetail` WHERE `fd_id`='$fdid' and `status` != '2'");
                                $rmnvl = mysqli_fetch_object($slctqrmn);
                                $fdusdamt = $rmnvl->fd_usedamt;
                                $strrmn = $fddetai->fd_amt - $fdusdamt ;
                                $updtfde= mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='".$fdusdamt."',`remaingfd_amt`='$strrmn' WHERE `id`='$fdid'");
                                /* notification for fd*/
                                $last_id = $emd_insert_id;
                                $notificationmsg = "FD Number :". $fddetai->fd_no." Has Been Used Under APS Document : ".$apsid;
                                sendWfnotification($con,$notificationmsg,$last_id,"FD",'','',$fddetai->created_by,"finance/security/allaps.php",$created_by);
                                /* end */
                            }
                        }
                    }
                    //Bg section
                    elseif($_POST['secrytpe'][$i] == "BG"){
                        $bgid = $_POST['doc_no'][$i];//Bg id 
                        $bgdetails = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `bg_id`='$bgid'");
                        if(mysqli_num_rows($bgdetails) >0){
                            while ($bgdetai = mysqli_fetch_object($bgdetails)) {
                                $field2['aps_id'] = $aps_insert_id;
                                $field2['type_details_id'] = $bgdetai->id;//from which security id is converted
                                $field2['converted_from_type'] = 'BG';//from which security type is converted
                                $field2['secrytpe'] = "BG";
                                $field2['docno_emd'] = $_POST['doc_no'][$i];//Bg id 
                                $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                                $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                                $field2['created_by'] = $created_by;
                                $field2['created_on'] = $created_on;
                                $aps_bginsert_id = $db->addRecordtoDatabase($field2,"fin_apsapndtls");
                            }
                            if($aps_bginsert_id > 0){
                                $bgdetailstables= mysqli_query($con, "UPDATE `fin_bgapndtls` SET `status`='3' WHERE `bg_id`='$bgid'");
                                $bgtable= mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='3' WHERE `id`='$bgid'");
                                $bgdetails = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgid'");
                                $bgdetai = mysqli_fetch_object($bgdetails);
                                $secamount = $_POST['amtfd_emd'][$i];
                                $securityno = "SPBG_".$aps_insert_id;
                                $ifdusd = mysqli_query($con, "INSERT INTO `fin_bg_useddetail`(`bg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($bgid,'BG','".$aps_insert_id."','APS','".$securityno."','".$secamount."','','','','".$bgdetai->bg_amnt."','".$bgdetai->bg_amnt."','','".$created_on."','0')");//insert to fd used table
                            }

                        }
                         /* notification for fd*/
                        $last_id = $aps_insert_id;
                        $notificationmsg = "BG Number :". $bgdetai->bgdoc_no." Has Been Used Under APS Document : APS_".$aps_insert_id;
                        sendWfnotification($con,$notificationmsg,$last_id,"APS",'','',$bgdetai->created_by,"finance/security/allaps.php",$created_by);
                        /* end */
                    }
                     //Emd Section
                    elseif($_POST['secrytpe'][$i] == "EMD"){
                        $emd_id = $_POST['doc_no'][$i];//Bg id 
                        $emddetails = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE `emd_id`='$emd_id'");
                        if(mysqli_num_rows($emddetails) >0){
                            while ($emddetai = mysqli_fetch_object($emddetails)) {
                                $field2['aps_id'] = $aps_insert_id;
                                $field2['type_details_id'] = $emddetai->id;//from which security id is converted
                                $field2['converted_from_type'] = 'EMD';//from which security type is converted
                                $field2['secrytpe'] = "EMD";
                                $field2['docno_emd'] = $_POST['doc_no'][$i];//EMD id 
                                $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                                $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                                $field2['created_by'] = $created_by;
                                $field2['created_on'] = $created_on;
                                $aps_emdinsert_id = $db->addRecordtoDatabase($field2,"fin_apsapndtls");
                            }
                            if($aps_emdinsert_id > 0){
                                $emddetailstables= mysqli_query($con, "UPDATE `fin_emdapndtls` SET `status`='3' WHERE `emd_id`='$emd_id'");
                                $emdtable= mysqli_query($con, "UPDATE `fin_emddtls` SET `status`='3' WHERE `id`='$emd_id'");
                                $emddetails = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id`='$emd_id'");
                                $emddetai = mysqli_fetch_object($emddetails);
                                $secamount = $_POST['amtfd_emd'][$i];
                                $securityno = "SPBG_".$aps_insert_id;
                                $ifdusd = mysqli_query($con, "INSERT INTO `fin_emd_useddetail`(`emd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($emd_id,'EMD','".$aps_insert_id."','APS','".$securityno."','".$secamount."','','','','".$emddetai->emd_amnt."','".$emddetai->emd_amnt."','','".$created_on."','0')");//insert to fd used table
                            }

                        }
                         /* notification for fd*/
                        $last_id = $emd_insert_id;
                        $notificationmsg = "EMD Number : EMD_". $emddetai->id." Has Been Used Under APS Document : APS_".$aps_insert_id;
                        sendWfnotification($con,$notificationmsg,$last_id,"APS",'','',$emddetai->created_by,"finance/security/allaps.php",$created_by);
                        /* end */
                    }
                    //CPBG section
                    elseif($_POST['secrytpe'][$i] == "CPBG"){
                        $cpbg_id = $_POST['doc_no'][$i];//Bg id 
                        $cpbgdetails = mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$cpbg_id'");
                        if(mysqli_num_rows($cpbgdetails) >0){
                            while ($cpbgdetai = mysqli_fetch_object($cpbgdetails)) {
                                $field2['aps_id'] = $aps_insert_id;
                                $field2['type_details_id'] = $cpbgdetai->id;//from which security id is converted
                                $field2['converted_from_type'] = 'CPBG';//from which security type is converted
                                $field2['secrytpe'] = "CPBG";
                                $field2['docno_emd'] = $_POST['doc_no'][$i];//EMD id 
                                $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                                $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                                $field2['created_by'] = $created_by;
                                $field2['created_on'] = $created_on;
                                $aps_emdinsert_id = $db->addRecordtoDatabase($field2,"fin_apsapndtls");
                            }
                            if($aps_emdinsert_id > 0){
                                $emddetailstables= mysqli_query($con, "UPDATE `fin_cpbgapndtls` SET `status`='3' WHERE `cpbg_id`='$cpbg_id'");
                                $emdtable= mysqli_query($con, "UPDATE `fin_cpbgdtls` SET `status`='3' WHERE `id`='$cpbg_id'");
                                $cpbgdetailss = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `id`='$cpbg_id'");
                                $cpbgddetai = mysqli_fetch_object($cpbgdetailss);
                                $secamount = $_POST['amtfd_emd'][$i];
                                $securityno = "APS_".$aps_insert_id;
                                $ifdusd = mysqli_query($con, "INSERT INTO `fin_cpbg_useddetail`(`cpbg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($cpbg_id,'CPBG','".$aps_insert_id."','APS','".$securityno."','".$secamount."','','','','".$cpbgddetai->emd_amnt."','".$cpbgddetai->cpbg_amnt."','','".$created_on."','0')");//insert to fd used table
                            }

                        }
                         /* notification for fd*/
                        $last_id = $emd_insert_id;
                        $notificationmsg = "CPBG Number : CPBG_". $emddetai->id." Has Been Used Under APS Document : APS_".$aps_insert_id;
                        sendWfnotification($con,$notificationmsg,$last_id,"APS",'','',$emddetai->created_by,"finance/security/allaps.php",$created_by);
                        /* end */
                    }
                    //DD Section 
                    elseif($_POST['secrytpe'][$i] == "DD"){
                        $ddfield['aps_id'] = $aps_insert_id;
                        $ddfield['docno_emd'] = $_POST['doc_no'][$i];
                        $ddfield['secrytpe'] = $secrytpe;
                        $ddfield['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                        $ddfield['avl_remnfd_amt'] = $_POST['fdremnamt'][$i];
                        $ddfield['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                        $ddfield['ramtfd_emd'] = $_POST['ramtfd_emd'][$i];
                        $ddfield['created_by'] = $created_by;
                        $ddfield['created_on'] = $created_on;
                        $aps_ddinsert_id=$db->addRecordtoDatabase($ddfield,"fin_apsapndtls");
                        if($aps_ddinsert_id > 0){
                            $ddid = $_POST['doc_no'][$i];
                            $secamount = $_POST['amtfd_emd'][$i];
                            $securityno = "SPBG_".$aps_insert_id; 
                            $dddetails = mysqli_query($con, "SELECT * FROM `fin_dddtls` WHERE `id`='$ddid'");
                            $dddetai = mysqli_fetch_object($dddetails); 
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_dd_useddetail`(`dd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($ddid,'DD','".$aps_insert_id."','APS','".$securityno."','".$secamount."','','','','".$dddetai->dd_amt."','".$dddetai->dd_amt."','','".$created_on."','0')");//insert to fd used table
                            if($ifdusd){
                                $updtfde= mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='3' WHERE `id`='$ddid'");
                                $dddtetaisl = mysqli_fetch_object($updtfde);
                                /* notification for fd*/
                                $last_id = $aps_insert_id;
                                $notificationmsg = "DD Number :". $dddetai->dd_no." Has Been Used Under APS Document : ".$securityno;
                                sendWfnotification($con,$notificationmsg,$last_id,"DD",'','',$dddetai->created_by,"finance/security/allaps.php",$created_by);
                                /* end */
                            }
                        }                        
                    }
                    elseif($_POST['secrytpe'][$i] == "TC"){
                        $tc_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                        $tc_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                        if($_FILES['attach_file']['name'][$i] !='' || !empty($_FILES['attach_file']['name'][$i])){
                            $image = $_FILES['attach_file']['name'][$i]; 
                            $filename = $image;
                            $attach_file = "uploads/".$filename;
                            $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i],$attach_file);
                        }else{
                            $filename="";
                        }
                        $insroth = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$aps_insert_id','$secrytpe','$tc_no','$tc_amty','$created_by','$created_on','1','$filename')");
                    }elseif($_POST['secrytpe'][$i] == "TD"){
                        $td_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                        $td_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                        if($_FILES['attach_file']['name'][$i] !='' || !empty($_FILES['attach_file']['name'][$i])){
                            $image = $_FILES['attach_file']['name'][$i]; 
                            $filename = $image;
                            $attach_file = "uploads/".$filename;
                            $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i],$attach_file);
                        }else{
                            $filename="";
                        }
                        $insroth = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$aps_insert_id','$secrytpe','$td_no','$td_amty','$created_by','$created_on','1','$filename')");
    
                    }elseif($_POST['secrytpe'][$i] == "RTGS"){
                        $rtgs_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                        $rtgs_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                        if($_FILES['attach_file']['name'][$i] !='' || !empty($_FILES['attach_file']['name'][$i])){
                            $image = $_FILES['attach_file']['name'][$i]; 
                            $filename = $image;
                            $attach_file = "uploads/".$filename;
                            $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i],$attach_file);
                        }else{
                            $filename="";
                        }
                        $insroth = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$aps_insert_id','$secrytpe','$rtgs_no','$rtgs_amt','$created_by','$created_on','1','$filename')");
                    }elseif($_POST['secrytpe'][$i] == "Others"){
                        $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                        $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                        if($_FILES['attach_file']['name'][$i] !='' || !empty($_FILES['attach_file']['name'][$i])){
                            $image = $_FILES['attach_file']['name'][$i]; 
    
                            $filename = $image;
    
                            $attach_file = "uploads/".$filename;
    
                            $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i],$attach_file);
                        }else{
                            $filename="";
    
                        }
                        $insroth = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$aps_insert_id','$secrytpe','$othr_no','$othr_amt','$created_by','$created_on','1','$filename')");
                    }
                }
            }
        /* notification for fd*/
            $last_id = $aps_insert_id;
            $notificationmsg = "APS Number : APS_". $last_id." is pending for 1st approval";
            sendWfnotification($con,$notificationmsg,$last_id,"APS",'','',20,"finance/security/allaps.php",$created_by);
            /* end */
            $msg = "APS Data Has Been Added Successfully";
        }else{
            $msg = "APS Data Can't Be Added";
        }
        echo"<script>";
        echo"document.location='allaps.php?msg=".$msg."'";
        echo"</script>";
    }
    if(isset($_POST['apseditsbmt'])){ // Update
        $aps_id= $_GET['id'];
        $orgnstion = mysqli_real_escape_string($con, $_POST['orgnstion']);
        $apspreprd_dt = mysqli_real_escape_string($con, $_POST['apspreprd_dt']);
        $apsd_dt = mysqli_real_escape_string($con, $_POST['apsd_dt']);
        $aps_amnt = mysqli_real_escape_string($con, $_POST['aps_amnt']);
        $aps_tender_no = mysqli_real_escape_string($con, $_POST['aps_tender_no']);
        $dept_aps = mysqli_real_escape_string($con, $_POST['dept_aps']);
        $state_aps = mysqli_real_escape_string($con, $_POST['state_aps']);
        $totl_amnt = mysqli_real_escape_string($con, $_POST['totl_amnt']);
        $return_dt = mysqli_real_escape_string($con, $_POST['return_dt']);
        $created_by= $_SESSION['ERP_SESS_ID'];
        $created_on= date('Y-m-d H:i:s');
        $updtmn = mysqli_query($con, "UPDATE `fin_apsdtls` SET `orgnstion`='$orgnstion',`apspreprd_dt`='$apspreprd_dt',`apsd_dt`='$apsd_dt',`aps_amnt`='$aps_amnt',`aps_tender_no`='$aps_tender_no',`dept_aps`='$dept_aps',`state_aps`='$state_aps',`totl_amnt`='$totl_amnt',`status`='0' WHERE `id`='$aps_id'");
        if($updtmn && isset($_POST['secrytpe'])){
            $cnt = count($_POST['secrytpe']);
            for($i = 0; $i < $cnt; $i++) {
                if($_POST['secrytpe'][$i]!="") {
                    $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]); 
                    $created_by= $_SESSION['ERP_SESS_ID'];
                    $created_on= date('Y-m-d H:i:s'); 
                    $apsid = "APS_".$aps_insert_id;
                    //fd section
                    if($_POST['secrytpe'][$i] == "FD"){
                       $field1['aps_id'] = $aps_insert_id;
                        $field1['docno_emd'] = $_POST['doc_no'][$i];
                        $field1['secrytpe'] = $secrytpe;
                        $field1['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                        $field1['avl_remnfd_amt'] = $_POST['fdremnamt'][$i];
                        $field1['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                        $field1['ramtfd_emd'] = $_POST['ramtfd_emd'][$i];
                        $field1['created_by'] = $created_by;
                        $field1['created_on'] = $created_on;
                        $aps_fdinsert_id=$db->addRecordtoDatabase($field1,"fin_apsapndtls");
                        if($aps_fdinsert_id > 0){
                            $fdid = $_POST['doc_no'][$i];//fd id
                            $fddetails = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdid'");
                            $fddetai = mysqli_fetch_object($fddetails);
                            $emdamount = $_POST['aps_amnt'];//aps amount
                            $orgnstion = $_POST['orgnstion'];
                            $state = $_POST['state_aps'];
                            $dept = $_POST['dept_aps'];
                            $fdamount = $_POST['amtfd_emd'][$i];
                            $fdamt_usdg = $_POST['fdamt_usdg'][$i];
                            $ramtfd_emd = $_POST['ramtfd_emd'][$i];//not in used
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_fd_useddetail`(`fd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($fdid,'FD','".$aps_fdinsert_id."','APS','".$apsid."','".$emdamount."','".$orgnstion."','".$state."','".$dept."','".$fdamount."','".$fdamt_usdg."','".$ramtfd_emd."','".$created_on."','0')");//insert to fd used table
                            if($ifdusd){
                               $slctqrmn = mysqli_query($con, "SELECT SUM(fd_usedamt) as fd_usedamt FROM `fin_fd_useddetail` WHERE `fd_id`='$fdid' and `status` != '2'");
                                $rmnvl = mysqli_fetch_object($slctqrmn);
                                $fdusdamt = $rmnvl->fd_usedamt;
                                $strrmn = $fddetai->fd_amt - $fdusdamt ;
                                $updtfde= mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='".$fdusdamt."',`remaingfd_amt`='$strrmn' WHERE `id`='$fdid'");
                                /* notification for fd*/
                                $last_id = $emd_insert_id;
                                $notificationmsg = "FD Number :". $fddetai->fd_no." Has Been Used Under APS Document : ".$apsid;
                                sendWfnotification($con,$notificationmsg,$last_id,"FD",'','',$fddetai->created_by,"finance/security/allaps.php",$created_by);
                                /* end */
                            }
                        }
                    }
                    //Bg section
                    elseif($_POST['secrytpe'][$i] == "BG"){
                        $bgid = $_POST['doc_no'][$i];//Bg id 
                        $bgdetails = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE `bg_id`='$bgid'");
                        if(mysqli_num_rows($bgdetails) >0){
                            while ($bgdetai = mysqli_fetch_object($bgdetails)) {
                                $field2['aps_id'] = $aps_insert_id;
                                $field2['type_details_id'] = $bgdetai->id;//from which security id is converted
                                $field2['converted_from_type'] = 'BG';//from which security type is converted
                                $field2['secrytpe'] = "BG";
                                $field2['docno_emd'] = $_POST['doc_no'][$i];//Bg id 
                                $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                                $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                                $field2['created_by'] = $created_by;
                                $field2['created_on'] = $created_on;
                                $aps_bginsert_id = $db->addRecordtoDatabase($field2,"fin_apsapndtls");
                            }
                            if($aps_bginsert_id > 0){
                                $bgdetailstables= mysqli_query($con, "UPDATE `fin_bgapndtls` SET `status`='3' WHERE `bg_id`='$bgid'");
                                $bgtable= mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='3' WHERE `id`='$bgid'");
                                $bgdetails = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgid'");
                                $bgdetai = mysqli_fetch_object($bgdetails);
                                $secamount = $_POST['amtfd_emd'][$i];
                                $securityno = "SPBG_".$aps_insert_id;
                                $ifdusd = mysqli_query($con, "INSERT INTO `fin_bg_useddetail`(`bg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($bgid,'BG','".$aps_insert_id."','APS','".$securityno."','".$secamount."','','','','".$bgdetai->bg_amnt."','".$bgdetai->bg_amnt."','','".$created_on."','0')");//insert to fd used table
                            }

                        }
                         /* notification for fd*/
                        $last_id = $aps_insert_id;
                        $notificationmsg = "BG Number :". $bgdetai->bgdoc_no." Has Been Used Under APS Document : APS_".$aps_insert_id;
                        sendWfnotification($con,$notificationmsg,$last_id,"APS",'','',$bgdetai->created_by,"finance/security/allaps.php",$created_by);
                        /* end */
                    }
                     //Emd Section
                    elseif($_POST['secrytpe'][$i] == "EMD"){
                        $emd_id = $_POST['doc_no'][$i];//Bg id 
                        $emddetails = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE `emd_id`='$emd_id'");
                        if(mysqli_num_rows($emddetails) >0){
                            while ($emddetai = mysqli_fetch_object($emddetails)) {
                                $field2['aps_id'] = $aps_insert_id;
                                $field2['type_details_id'] = $emddetai->id;//from which security id is converted
                                $field2['converted_from_type'] = 'EMD';//from which security type is converted
                                $field2['secrytpe'] = "EMD";
                                $field2['docno_emd'] = $_POST['doc_no'][$i];//EMD id 
                                $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                                $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                                $field2['created_by'] = $created_by;
                                $field2['created_on'] = $created_on;
                                $aps_emdinsert_id = $db->addRecordtoDatabase($field2,"fin_apsapndtls");
                            }
                            if($aps_emdinsert_id > 0){
                                $emddetailstables= mysqli_query($con, "UPDATE `fin_emdapndtls` SET `status`='3' WHERE `emd_id`='$emd_id'");
                                $emdtable= mysqli_query($con, "UPDATE `fin_emddtls` SET `status`='3' WHERE `id`='$emd_id'");
                                $emddetails = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE `id`='$emd_id'");
                                $emddetai = mysqli_fetch_object($emddetails);
                                $secamount = $_POST['amtfd_emd'][$i];
                                $securityno = "SPBG_".$aps_insert_id;
                                $ifdusd = mysqli_query($con, "INSERT INTO `fin_emd_useddetail`(`emd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($emd_id,'EMD','".$aps_insert_id."','APS','".$securityno."','".$secamount."','','','','".$emddetai->emd_amnt."','".$emddetai->emd_amnt."','','".$created_on."','0')");//insert to fd used table
                            }

                        }
                         /* notification for fd*/
                        $last_id = $emd_insert_id;
                        $notificationmsg = "EMD Number : EMD_". $emddetai->id." Has Been Used Under APS Document : APS_".$aps_insert_id;
                        sendWfnotification($con,$notificationmsg,$last_id,"APS",'','',$emddetai->created_by,"finance/security/allaps.php",$created_by);
                        /* end */
                    }
                    //CPBG section
                    elseif($_POST['secrytpe'][$i] == "CPBG"){
                        $cpbg_id = $_POST['doc_no'][$i];//Bg id 
                        $cpbgdetails = mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE `cpbg_id`='$cpbg_id'");
                        if(mysqli_num_rows($cpbgdetails) >0){
                            while ($cpbgdetai = mysqli_fetch_object($cpbgdetails)) {
                                $field2['aps_id'] = $aps_insert_id;
                                $field2['type_details_id'] = $cpbgdetai->id;//from which security id is converted
                                $field2['converted_from_type'] = 'CPBG';//from which security type is converted
                                $field2['secrytpe'] = "CPBG";
                                $field2['docno_emd'] = $_POST['doc_no'][$i];//EMD id 
                                $field2['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                                $field2['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                                $field2['created_by'] = $created_by;
                                $field2['created_on'] = $created_on;
                                $aps_emdinsert_id = $db->addRecordtoDatabase($field2,"fin_apsapndtls");
                            }
                            if($aps_emdinsert_id > 0){
                                $emddetailstables= mysqli_query($con, "UPDATE `fin_cpbgapndtls` SET `status`='3' WHERE `cpbg_id`='$cpbg_id'");
                                $emdtable= mysqli_query($con, "UPDATE `fin_cpbgdtls` SET `status`='3' WHERE `id`='$cpbg_id'");
                                $cpbgdetailss = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE `id`='$cpbg_id'");
                                $cpbgddetai = mysqli_fetch_object($cpbgdetailss);
                                $secamount = $_POST['amtfd_emd'][$i];
                                $securityno = "APS_".$aps_insert_id;
                                $ifdusd = mysqli_query($con, "INSERT INTO `fin_cpbg_useddetail`(`cpbg_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`actual_amount`, `used_amount`, `remain_amount`,`created_on`, `status`) VALUES ($cpbg_id,'CPBG','".$aps_insert_id."','APS','".$securityno."','".$secamount."','','','','".$cpbgddetai->emd_amnt."','".$cpbgddetai->cpbg_amnt."','','".$created_on."','0')");//insert to fd used table
                            }

                        }
                         /* notification for fd*/
                        $last_id = $emd_insert_id;
                        $notificationmsg = "CPBG Number : CPBG_". $emddetai->id." Has Been Used Under APS Document : APS_".$aps_insert_id;
                        sendWfnotification($con,$notificationmsg,$last_id,"APS",'','',$emddetai->created_by,"finance/security/allaps.php",$created_by);
                        /* end */
                    }
                    //DD Section 
                    elseif($_POST['secrytpe'][$i] == "DD"){
                        $ddfield['aps_id'] = $aps_insert_id;
                        $ddfield['docno_emd'] = $_POST['doc_no'][$i];
                        $ddfield['secrytpe'] = $secrytpe;
                        $ddfield['amtfd_emd'] = $_POST['amtfd_emd'][$i];
                        $ddfield['avl_remnfd_amt'] = $_POST['fdremnamt'][$i];
                        $ddfield['fdamt_usdg'] = $_POST['fdamt_usdg'][$i];
                        $ddfield['ramtfd_emd'] = $_POST['ramtfd_emd'][$i];
                        $ddfield['created_by'] = $created_by;
                        $ddfield['created_on'] = $created_on;
                        $aps_ddinsert_id=$db->addRecordtoDatabase($ddfield,"fin_apsapndtls");
                        if($aps_ddinsert_id > 0){
                            $ddid = $_POST['doc_no'][$i];
                            $secamount = $_POST['amtfd_emd'][$i];
                            $securityno = "SPBG_".$aps_insert_id; 
                            $dddetails = mysqli_query($con, "SELECT * FROM `fin_dddtls` WHERE `id`='$ddid'");
                            $dddetai = mysqli_fetch_object($dddetails); 
                            $ifdusd = mysqli_query($con, "INSERT INTO `fin_dd_useddetail`(`dd_id`,`type`,`securityid`,`secrettype`,`security_no`, `security_amount`,`organisation`,`state`,`department`,`fd_amount`, `fd_usedamt`, `remaing_fdamt`,`created_on`, `status`) VALUES ($ddid,'DD','".$aps_insert_id."','APS','".$securityno."','".$secamount."','','','','".$dddetai->dd_amt."','".$dddetai->dd_amt."','','".$created_on."','0')");//insert to fd used table
                            if($ifdusd){
                                $updtfde= mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='3' WHERE `id`='$ddid'");
                                $dddtetaisl = mysqli_fetch_object($updtfde);
                                /* notification for fd*/
                                $last_id = $aps_insert_id;
                                $notificationmsg = "DD Number :". $dddetai->dd_no." Has Been Used Under APS Document : ".$securityno;
                                sendWfnotification($con,$notificationmsg,$last_id,"DD",'','',$dddetai->created_by,"finance/security/allaps.php",$created_by);
                                /* end */
                            }
                        }                        
                    }
                    elseif($_POST['secrytpe'][$i] == "TC"){
                        $tc_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                        $tc_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                        if($_FILES['attach_file']['name'][$i] !='' || !empty($_FILES['attach_file']['name'][$i])){
                            $image = $_FILES['attach_file']['name'][$i]; 
                            $filename = $image;
                            $attach_file = "uploads/".$filename;
                            $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i],$attach_file);
                        }else{
                            $filename="";
                        }
                        $insroth = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$aps_insert_id','$secrytpe','$tc_no','$tc_amty','$created_by','$created_on','1','$filename')");
                    }elseif($_POST['secrytpe'][$i] == "TD"){
                        $td_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                        $td_amty = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                        if($_FILES['attach_file']['name'][$i] !='' || !empty($_FILES['attach_file']['name'][$i])){
                            $image = $_FILES['attach_file']['name'][$i]; 
                            $filename = $image;
                            $attach_file = "uploads/".$filename;
                            $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i],$attach_file);
                        }else{
                            $filename="";
                        }
                        $insroth = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$aps_insert_id','$secrytpe','$td_no','$td_amty','$created_by','$created_on','1','$filename')");
    
                    }elseif($_POST['secrytpe'][$i] == "RTGS"){
                        $rtgs_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                        $rtgs_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                        if($_FILES['attach_file']['name'][$i] !='' || !empty($_FILES['attach_file']['name'][$i])){
                            $image = $_FILES['attach_file']['name'][$i]; 
                            $filename = $image;
                            $attach_file = "uploads/".$filename;
                            $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i],$attach_file);
                        }else{
                            $filename="";
                        }
                        $insroth = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$aps_insert_id','$secrytpe','$rtgs_no','$rtgs_amt','$created_by','$created_on','1','$filename')");
                    }elseif($_POST['secrytpe'][$i] == "Others"){
                        $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
                        $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
                        if($_FILES['attach_file']['name'][$i] !='' || !empty($_FILES['attach_file']['name'][$i])){
                            $image = $_FILES['attach_file']['name'][$i]; 
    
                            $filename = $image;
    
                            $attach_file = "uploads/".$filename;
    
                            $isUploaded = move_uploaded_file($_FILES["attach_file"]["tmp_name"][$i],$attach_file);
                        }else{
                            $filename="";
    
                        }
                        $insroth = mysqli_query($con, "INSERT INTO `fin_apsapndtls`(`aps_id`, `secrytpe`, `docno_emd`, `amtfd_emd`, `created_by`, `created_on`,`status`,`attach_file`) VALUES ('$aps_insert_id','$secrytpe','$othr_no','$othr_amt','$created_by','$created_on','1','$filename')");
                    }
                }
            }
            $msg = "APS Data Has Been Update Successfully";
        }else{
            $msg = "APS Data Can't Be Update";
        }
        echo"<script>";
        echo"document.location='allaps.php?msg=".$msg."'";
        echo"</script>";
    } 
    if(isset($_GET['id'])){
        $emd_id= $_GET['id'];
        $sqlctqu= mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `id`='$emd_id'");
        $row= mysqli_fetch_object($sqlctqu);
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['id'])) { echo "Update APS :"; } else { echo "APS Details :" ;} ?> : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!-- jQuery -->
        <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
        <!-- Bootstrap Core JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <!-- page validation related js -->
        <script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
        <script type="text/javascript">
           $(document).ready(function() {
                var max_fields      = 20; //Maximum input boxes allowed
                var wrapper         = $(".addDetails"); //Fields wrapper
                var add_button      = $(".Addfdtls"); //Add button ID
                var x = 1; //initlal text box count
                var a= 1;
                $(add_button).click(function(e){ //on add input button click
                    e.preventDefault();
                    var secrytpe = $("#secrytpe").val();
                    var tender = $("#spbg_tender_no").val();
                    var orgnstion = $("#orgnstion").val();
                    if(tender != '' && secrytpe !=''){
                        if(x < max_fields){ //max input box allowed
                            x++; //text box increment
                            a++;
                            $(wrapper).append('<div class="col-lg-12" id="append" style="padding:5px;"><div class="col-lg-4" id="hdslct"><div class="form-group"><label for="secrytpe" style="font-size: 10px; font-weight: 700;">Secury Type</label><select name="secrytpe[]" id="secrytpe'+x+'" data-id="'+x+'" class="form-control secrytpe"><option value="">---Select---</option><option value="FD">FD</option><option value="BG">BG</option><option value="EMD">EMD</option><option value="CPBG">CPBG</option><option value="DD">DD</option><option value="TC">TC</option><option value="TD">TD</option><option value="RTGS">RTGS</option><option value="Others">Others</option></select></div></div><button class="btn btn-danger remove_crdgn"  style="margin-top: 22px;" id="'+a+'" >X</button><div id="getdetails'+x+'" ></div></div>');
                            $(".secrytpe").change(function(){
                                var b= $(this).data('id');
                                var secrytpe = $("#secrytpe"+b).val();
                                if(secrytpe != "" && orgnstion != ""){
                                    $('#getdetails'+b).load('getsecurity_details.php?secrytpe='+secrytpe+'&id='+b+'&organisation='+orgnstion).fadeIn('fast');
                                }
                            });
                        }else{
                            alert('Maximum '+max_fields+' security are allowed.');
                        }
                    }else if(tender == ''){
                        $("#tendermsg").html("! Please Select Tender");
                        $("#errortender").show().delay(2000).fadeOut();
                        $('#spbg_tender_no').css("border","1px solid #ec1313");
                        $('#spbg_tender_no').focus();
                        $("#secrytpe").val('');
                    }else if(orgnstion == ''){
                        $("#orgnstionmsg").html("! Please Select Organization");
                        $("#errororgnstion").show().delay(6000).fadeOut();
                        $('#orgnstion').css("border","1px solid #ec1313");
                        $('#orgnstion').focus();
                        $("#secrytpe").val('');
                    }else if(secrytpe == '' || secrytpe == 'null'){
                        $("#secmsg").html("! Please Select Security Type");
                        $("#errorsec").show().delay(2000).fadeOut();
                        $('#secrytpe').css("border","1px solid #ec1313");
                        $('#secrytpe').focus();
                    }
                    var a= 1;
                    $(wrapper).on("click",".remove_crdgn", function(e){ 
                        e.preventDefault(); 
                        var id = parseInt($(this).attr('id'));
                            $(this).parent('#append').remove(); x--;
                            a--;
                    
                    }); 
                });
                $(".secrytpe").change(function(){
                    var secrytpe = $("#secrytpe").val();
                    var spbg_tender_no = $("#spbg_tender_no").val();
                    var orgnstion = $("#orgnstion").val();
                    if(secrytpe != "" && spbg_tender_no != ""){
                         $('.getdetails').load('getsecurity_details.php?secrytpe='+secrytpe+'&id='+1+'&organisation='+orgnstion).fadeIn('fast');
                    }else if(secrytpe == "" || orgnstion == ""){
                        $("#orgnstionmsg").html("! Please Select Organization");
                        $("#errororgnstion").show().delay(6000).fadeOut();
                        $('#orgnstion').css("border","1px solid #ec1313");
                        $('#orgnstion').focus();
                        $("#secrytpe").val('');
                    }
                });
                $("#orgnstion").change(function(){
                    var secrytpe = $("#secrytpe").val();
                    var spbg_tender_no = $("#spbg_tender_no").val();
                    var orgnstion = $("#orgnstion").val();
                    if(secrytpe != "" && spbg_tender_no != ""){
                         $('.getdetails').load('getsecurity_details.php?secrytpe='+secrytpe+'&id='+1+'&organisation='+orgnstion).fadeIn('fast');
                    }else if(secrytpe == "" || orgnstion == ""){
                        $("#orgnstionmsg").html("! Please Select Organization");
                        $("#errororgnstion").show().delay(6000).fadeOut();
                        $('#orgnstion').css("border","1px solid #ec1313");
                        $('#orgnstion').focus();
                        $("#secrytpe").val('');
                    }
                });
            });  
        </script>
        <?php include("securityvalidation.php"); ?>
    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
                <?php require_once('../../header.php'); // include Header Portion ?>
                <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>
            <div id="page-wrapper">
                <section class="top-sec">
             <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                   <h4 class="page-header alert-success p-3 text-center fw-bolder"><?php if(isset($_GET['id'])) { echo "Update APS"; } else { echo "Add APS" ;} ?></h4>
                </div><!-- /.col-lg-12 -->
             </div><!-- /.row -->
             
            <div class="row mb-2"><!-- D -->
              <div class="col-lg-12 col-md-12 col-sm-12"><!-- D -->
                  <a href="allaps.php" class="btn btn-warning float-right fw-bolder">Back</a>
              </div>
           </div><!-- /.row -->

            <div class="row"> 
                <?php 
                   if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
                   ?>
                <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                   <div class="col-lg-12">
                      <div class="col-lg-3">
                         <div class="form-group">
                            <label for="org">Tender</label>
                            <select name="aps_tender_no" id="aps_tender_no" class="form-control">
                               <?php
                                  if(isset($_GET['id'])){
                                      if($row->aps_tender_no !=0){
                                          $getbc = mysqli_query($con, "SELECT x.*, y.fullname, z.*, x.id as srch_id FROM `tend_searching` x, `mstr_emp` y, `tend_approval` z WHERE x.`bideng`=y.`id` AND x.`unique_code`=z.`unq_code` AND z.`is_approved`='1' AND z.`aprvl_form`='Searching' AND x.`status`='1' ORDER BY x.`created_on` DESC");
                                          $fthbc = mysqli_fetch_object($getbc);
                                          echo '<option value="'. $fthbc->srch_id . '">' . $fthbc->tndrnum .'</option>';
                                      }
                                  }
                                  ?>
                               <option value="">---Select---</option>
                               <?php
                                  $result = mysqli_query($con,"SELECT x.*, y.fullname, z.*, x.id as srch_id FROM `tend_searching` x, `mstr_emp` y, `tend_approval` z WHERE x.`bideng`=y.`id` AND x.`unique_code`=z.`unq_code` AND z.`is_approved`='1' AND z.`aprvl_form`='Searching' AND x.`status`='1' ORDER BY x.`created_on` DESC"); 
                                  while($fetch=mysqli_fetch_object($result)){
                                    echo "<option value='$fetch->srch_id'>".$fetch->tndrnum."</option>";
                                  }                        
                                  ?>
                            </select>
                            <div class="col-md-12" id="errortender" style="display:none;" align="center">
                               <strong style="color:red;font-size: 10px;" id="tendermsg"></strong>
                            </div>
                         </div>
                      </div>
                      <div class="col-lg-3">
                         <div class="form-group">
                            <label for="preprd_by">Prepared By</label>
                            <input type="text" name="preprd_by" id="preprd_by" class="form-control" value="<?php  if(isset($_GET['id'])) { 
                               $prdby= $row->created_by;
                               
                               $slctpby = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$prdby'");
                               
                               $fetflnm = mysqli_fetch_object($slctpby);
                               
                               echo $fetflnm->fullname;
                               
                               }else{ echo  $_SESSION['ERP_SESS_FULLNAME']; } ?>"  autocomplete="off" readonly>
                         </div>
                      </div>
                      <div class="col-lg-3">
                         <div class="form-group">
                            <label for="apspreprd_dt">Prepared Date</label>
                            <input type="text" name="apspreprd_dt" id="apspreprd_dt" class="form-control" placeholder="YYYY-MM-DD" value="<?php if(isset($_GET['id'])) { echo $row->apspreprd_dt; }else{ echo date('Y-m-d'); } ?>"  autocomplete="off" readonly>
                         </div>
                      </div>
                      <div class="col-lg-3">
                         <div class="form-group" id="oranisation_section">
                            <label for="aps_dt">Organisation</label>
                            <input type="hidden" name="orgnstion" id="orgnstion" value="<?php if(isset($_GET['id'])) { echo $row->orgnstion;}?>">
                            <input type="text" class="form-control" placeholder="Enter Organisation" autocomplete="off" readonly value="<?php if(isset($_GET['id'])) { 
                               $organisation = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$row->orgnstion'");
                               
                               $fetchdata = mysqli_fetch_object($organisation);
                               
                               echo $fetchdata->organisation; }?>">
                         </div>
                         <div class="col-md-12" id="errororgnstion" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="orgnstionmsg"></strong>
                         </div>
                      </div>
                   </div>
                   <div class="col-lg-12">
                      <div class="col-lg-3">
                         <div class="form-group">
                            <label for="dept_aps">Department</label>
                            <input type="hidden" name="dept_aps" id="dept_apss" value="<?php if(isset($_GET['id'])) { echo $row->dept_aps; }?>">
                            <input type="text" id="dept_aps" class="form-control" placeholder="Enter Department" value="<?php if(isset($_GET['id'])) { 
                               $departmentde = mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$row->dept_aps'");
                               
                               $deptdata = mysqli_fetch_object($departmentde);
                               
                               echo $deptdata->department; }?>"  autocomplete="off" readonly>
                            <div class="col-md-12" id="errordept" style="display:none;" align="center">
                               <strong style="color:red;font-size: 10px;" id="deptmsg"></strong>
                            </div>
                         </div>
                      </div>
                      <div class="col-lg-3">
                         <div class="form-group">
                            <label for="state_aps">State</label>
                            <input type="hidden" name="state_aps" id="state_aps" value="<?php if(isset($_GET['id'])) { echo $row->state_aps; }?>">
                            <input type="text" id="state_apsv" class="form-control" placeholder="Enter State" value="<?php if(isset($_GET['id'])) { 
                               $statedetails = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$row->state_aps'");
                               
                               $statedata = mysqli_fetch_object($statedetails);
                               
                               echo $statedata->sname; }?>"  autocomplete="off" readonly>
                            <div class="col-md-12" id="errorstate" style="display:none;" align="center">
                               <strong style="color:red;font-size: 10px;" id="statemsg"></strong>
                            </div>
                         </div>
                      </div>
                      <div class="col-lg-3">
                         <div class="form-group">
                            <label for="aps_amnt">Amount</label>
                            <div class="input-group">
                               <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                               <input type="text" name="aps_amnt" id="aps_amnt" class="form-control" placeholder="Enter Amount" value="<?php if(isset($_GET['id'])) { echo $row->aps_amnt; } ?>" autocomplete="off" onkeypress="return isNumber(event)">
                            </div>
                            <div class="col-md-12" id="erroramount" style="display:none;" align="center">
                               <strong style="color:red;font-size: 10px;" id="amountmsg"></strong>
                            </div>
                         </div>
                      </div>
                      <div class="col-lg-3">
                         <div class="form-group">
                            <label for="apsd_dt">Date</label>
                            <div class='input-group date' id='datetimepicker3'>
                               <input type="text" name="apsd_dt" id="apsd_dt" class="form-control" placeholder="YYYY-MM-DD" value="<?php if(isset($_GET['id'])) { echo $row->apsd_dt; } ?>" autocomplete="off">
                               <span class="input-group-addon">
                               <span class="glyphicon glyphicon-calendar"></span>
                               </span>
                            </div>
                            <div class="col-md-12" id="errordate" style="display:none;" align="center">
                               <strong style="color:red;font-size: 10px;" id="datemsg"></strong>
                            </div>
                         </div>
                      </div>
                       <div class="col-lg-3">
                         <div class="form-group">
                            <label for="return_dt">Returnable Date</label>
                            <div class='input-group date' id='datetimepicker3'>
                               <input type="text" name="return_dt" id="return_dt" class="form-control" placeholder="YYYY-MM-DD" value="<?php if(isset($_GET['id'])) { echo $row->return_dt; } ?>" autocomplete="off">
                               <span class="input-group-addon">
                               <span class="glyphicon glyphicon-calendar"></span>
                               </span>
                            </div>
                            <div class="col-md-12" id="errorrtdate" style="display:none;" align="center">
                               <strong style="color:red;font-size: 10px;" id="rtdatemsg"></strong>
                            </div>
                         </div>
                      </div>
                   </div>  
                   <!-- security section -->
                   <div class="col-lg-12">
                     <?php if(!isset($_GET['id'])){?>
                     <div class="col-lg-4" id="hdslct">
                        <div class="form-group">
                           <label for="secrytpe" style="font-size: 10px; font-weight: 700;">Security Type</label>
                           <select name="secrytpe[]" id="secrytpe" class="form-control secrytpe">
                              <option value="">---Select---</option>
                              <option value="FD">FD</option>
                              <option value="BG">BG</option>
                              <option value="DD">DD</option>
                              <option value="EMD">EMD</option>
                              <option value="CPBG">CPBG</option>
                              <option value="SPBG">SPBG</option>
                              <option value="TC">TC</option>
                              <option value="TD">TD</option>
                              <option value="RTGS">RTGS</option>
                              <option value="Others">Others</option>
                           </select>
                        </div>
                        <div class="col-md-12" id="errorsec" style="display:none;" align="center">
                           <strong style="color:red;font-size: 10px;" id="secmsg"></strong>
                        </div>
                     </div>
                     <div class="addDetails" id="addDetails">
                        <div>
                           <div class="form-group">
                              <label for="" style="font-size: 10px; font-weight: 700;">Add</label>
                              <div id="Addfdtls">
                                 <a href="javascript:void(0)" class="btn btn-primary Addfdtls" id="add">+</a>
                              </div>
                           </div>
                        </div>
                        <div id="getdetails" class="getdetails"></div>
                        <div class="col-md-12" id="errortype" style="display:none;" align="center">
                           <strong style="color:red;font-size: 10px;" id="typemsg"></strong>
                        </div>
                     </div>
                     <!-- edit section -->
                     <?php }else if(isset($_GET['id'])){ 
                        $aps_id= $_GET['id'];
                        $sqlapsapd= mysqli_query($con, "SELECT x.*, y.* FROM `fin_apsdtls` x, `fin_apsapndtls` y WHERE x.`id`= y.`aps_id` AND y.`aps_id` ='$aps_id'");
                        $count_aps = mysqli_num_rows($sqlapsapd);    
                        
                        if($count_aps > 0) {
                        
                            $x = 1;
                        
                            while($getbgapv=mysqli_fetch_array($sqlapsapd)) {
                        
                        ?>
                     <div class="col-lg-12 col-md-12">
                        <div class="table-responsive">
                           <?php if($getbgapv['secrytpe'] == 'FD'){
                              $organisation = $getbgapv['orgnstion'];
                              $fdno_emd = $getbgapv['docno'];
                              $sqs = mysqli_query($con,"SELECT * FROM `fin_fddtls` WHERE `id`='$fdno_emd'") or die(mysqli_error($con));
                              while($details = mysqli_fetch_array($sqs)){
                                  $name = $details['fd_no'];
                                  $amount = $getbgapv['amtfd'];
                                  $ramtfd_emd = $getbgapv['avl_remn_amt'];
                                  $usedamt = $getbgapv['amt_usdg'];
                              ?>
                           <table id="aptbl" class="table table-bordered w-100" border="1">
                              <tr>
                                 <th>FD Doc No</th>
                                 <th>Amount</th>
                                 <th>Actual Remaining Amt</th>
                                 <th>Used Amount</th>
                                 <th>Expiry Date</th>
                                 <th>Bank Name</th>
                                 <th>Bank Ifsc</th>
                                 <th>Status</th>
                                 <th>Action</th>
                              </tr>
                              <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                 <td>
                                    <div class="loadsub1">
                                       <input class="form-control" value="<?php echo $name; ?>" readonly>
                                    </div>
                                 </td>
                                 <td >
                                    <div>
                                       <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd<?php echo $getbgapv['id'];?>" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" readonly class="form-control" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd;?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" class="form-control tolval" placeholder="Amount Used"  value="<?php echo $usedamt; ?>" readonly>
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" name="expirybd_date[]" id="expirybd_date<?php echo $getbgapv['id'];?>" class="form-control"  placeholder="Expiry Date" readonly value="<?php echo $details['fdexpr_date']; ?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" name="bank_name[]" id="bank_name<?php echo $getbgapv['id'];?>" class="form-control"  placeholder="Bank Name" readonly value="<?php echo $details['fd_banknm']; ?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" name="bank_ifsc[]" id="bank_ifsc<?php echo $getbgapv['id'];?>" class="form-control"  placeholder="Bank IFSC" readonly value="<?php echo $details['bank_ifsc']; ?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" name="status[]" id="status<?php echo $getbgapv['id'];?>" class="form-control"  placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <button class="btn btn-danger" onclick="deletedata('<?php echo $_GET['id']; ?>','<?php echo $getbgapv['id'];?>','FD','<?php echo $getbgapv['docno'];?>','<?php echo $usedamt;?>');" style="margin-top: 22px;">X</button>
                                    </div>
                                 </td>
                              </tr>
                           </table>
                           <?php }}?>
                           <?php if($getbgapv['secrytpe'] == 'BG'){
                              $organisation = $getbgapv['orgnstion'];
                              
                              $bgno_emd = $getbgapv['docno'];
                              
                              $sqs = mysqli_query($con,"SELECT * FROM `fin_bgdtls` WHERE `id`='$bgno_emd'") or die(mysqli_error($con));
                              while($details = mysqli_fetch_array($sqs)){
                                  $name = $details['bgdoc_no'];
                                  $amount = $getbgapv['amtfd'];
                                  $ramtfd_emd = 0.00;
                                  $usedamt = $getbgapv['amt_usdg'];
                                  $id = $details['id'];
                              }
                              
                              ?>
                           <table id="aptbl" class="table table-bordered w-100" border="1">
                              <tr>
                                 <th width="11%">BG Doc No</th>
                                 <th width="11%">Amount</th>
                                 <th width="11%">Actual Remaining Amt</th>
                                 <th width="5%">Used Amount</th>
                                 <th width="8%">Expiry Date</th>
                                 <th width="8%">Bank Name</th>
                                 <th width="9%">Status</th>
                                 <th width="8%">Attach</th>
                                 <th width="8%">Action</th>
                              </tr>
                              <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                 <td>
                                    <div class="loadsub1">
                                       <input class="form-control" value="<?php echo $name; ?>" readonly>
                                    </div>
                                 </td>
                                 <td >
                                    <div>
                                       <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd<?php echo $getbgapv['id'];?>" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control tolval" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd;?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" class="form-control tolval" readonly placeholder="Amount Used" value="<?php echo $usedamt; ?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" name="expirybd_date[]" id="expirybd_date<?php echo $getbgapv['id'];?>" class="form-control"  placeholder="Expiry Date" readonly value="<?php echo $getbgapv['expiry_date']; ?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" name="bank_name[]" id="bank_name<?php echo $getbgapv['id'];?>" class="form-control"  placeholder="Bank Name" readonly value="<?php echo $getbgapv['bnknm']; ?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" name="status[]" id="status<?php echo $getbgapv['id'];?>" class="form-control"  placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" name="bg_attch[]" id="bg_attch" class="form-control"  placeholder="Attach File" readonly value="<?php echo $details['attach_file']; ?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <button class="btn btn-danger" onclick="deletedata('<?php echo $_GET['id']; ?>','<?php echo $getbgapv['id'];?>','BG','','<?php echo $amount;?>');" style="margin-top: 22px;">X</button>
                                    </div>
                                 </td>
                              </tr>
                           </table>
                           <?php }?>
                           <?php if($getbgapv['secrytpe'] == 'DD'){
                              $organisation = $getbgapv['orgnstion'];
                              
                              $ddno = $getbgapv['docno'];
                              
                              $sqs = mysqli_query($con,"SELECT * FROM `fin_ddtls` WHERE `id`='$ddno'") or die(mysqli_error($con));
                              
                              while($details = mysqli_fetch_array($sqs)){
                              
                                  $name = $details['orgns_dd'];
                                  $amount = $getbgapv['amtfd'];
                                  $ramtfd_emd = 0.00;
                                  $usedamt = $getbgapv['amt_usdg'];
                                  $id = $details['id'];
                              }
                              
                              ?>
                           <table id="aptbl" class="table table-bordered w-100" border="1">
                              <tr>
                                 <th width="11%">DD Doc No</th>
                                 <th width="11%">Amount</th>
                                 <th width="11%">Actual Remaining Amt</th>
                                 <th width="5%">Used Amount</th>
                                 <th width="8%">Remaining Amt</th>
                                 <th width="8%">Expiry Date</th>
                                 <th width="8%">Bank Name</th>
                                 <th width="8%">Bank Ifsc</th>
                                 <th width="9%">Status</th>
                                 <th width="8%">Attach</th>
                              </tr>
                              <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                 <td>
                                    <div class="loadsub1">
                                       <input  class="form-control" value="<?php echo $name; ?>">
                                    </div>
                                 </td>
                                 <td >
                                    <div>
                                       <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd<?php echo $getbgapv['id'];?>" class="form-control detailsamt" required placeholder="Amount" value="">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control tolval" required placeholder="Actual Remaining Amount" value="<?php echo $remaingfd_amt;?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text"  class="form-control tolval" readonly placeholder="Amount Used" autocomplete="off" required>
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" name="ramtfd_emd[]" id="ramtfd_emd"  readonly class="form-control"  placeholder="Remaining Amount" autocomplete="off" required>
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" name="expirybd_date[]" id="expirybd_date<?php echo $getbgapv['id'];?>" class="form-control"  placeholder="Expiry Date" autocomplete="off" required>
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" name="bank_name[]" id="bank_name<?php echo $getbgapv['id'];?>" class="form-control"  placeholder="Bank Name" autocomplete="off" required>
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" name="bank_ifsc[]" id="bank_ifsc<?php echo $getbgapv['id'];?>" class="form-control"  placeholder="Bank IFSC" autocomplete="off" required>
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" name="status[]" id="status<?php echo $getbgapv['id'];?>" class="form-control"  placeholder="Status" autocomplete="off" required>
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="text" name="attach_file[]" id="attach_file" class="form-control"  placeholder="Attach File" autocomplete="off" required>
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <button class="btn btn-danger" onclick="deletedata('<?php echo $_GET['id']; ?>','<?php echo $getbgapv['id'];?>','DD','','<?php echo 5;?>');" style="margin-top: 22px;">X</button>
                                    </div>
                                 </td>
                              </tr>
                           </table>
                           <?php }?>
                           <?php if($getbgapv['secrytpe'] == 'TD' || $getbgapv['secrytpe'] == 'TC' || $getbgapv['secrytpe'] == 'RTGS' || $getbgapv['secrytpe'] == 'Others'){
                              if($getbgapv['secrytpe'] == 'TD'){
                              
                                  $docname = 'TD';
                              
                              }elseif($getbgapv['secrytpe'] == 'TC'){
                              
                                  $docname = 'TC';
                              
                              }elseif($getbgapv['secrytpe'] == 'RTGS'){
                              
                                  $docname = 'RTGS';
                              
                              }elseif($getbgapv['secrytpe'] == 'Others'){
                              
                                  $docname = 'Others';
                              
                              } 
                              
                              ?>
                           <table id="aptbl" class="table table-bordered w-100" border="1">
                              <tr>
                                 <th width="21%"><?php echo $docname;?> Doc No</th>
                                 <th width="21%">Amount</th>
                                 <th width="28%">Attach</th>
                                 <th width="18%">Action</th>
                              </tr>
                              <tr id="loadalldeatils<?php echo $getbgapv['id'];?>">
                                 <td >
                                    <div>
                                       <input type="text"  class="form-control detailsamt" readonly placeholder="Document Numbert" value="<?php echo $getbgapv['docno'];?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div> 
                                       <input type="text" class="form-control tolval" readonly placeholder="Actual Amount" value="<?php echo $getbgapv['amt_usdg'];?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" value="<?php echo $details['attach_file']; ?>">
                                    </div>
                                 </td>
                                 <td>
                                    <div>
                                       <button class="btn btn-danger" onclick="deletedata('<?php echo $_GET['id']; ?>','<?php echo $getbgapv['id'];?>','APS','','<?php echo $getbgapv['td_amt'];?>');" style="margin-top: 22px;">X</button>
                                    </div>
                                 </td>
                              </tr>
                           </table>
                           <?php }?>
                        </div>
                     </div>
                     <?php }}?>
                     <div class="col-lg-4" id="hdslct">
                        <div class="form-group">
                           <label for="secrytpe" style="font-size: 10px; font-weight: 700;">Security Type</label>
                               <select name="secrytpe[]" id="secrytpe" class="form-control secrytpe">
                                  <option value="">---Select---</option>
                                  <option value="FD">FD</option>
                                  <option value="BG">BG</option>
                                  <option value="DD">DD</option>
                                  <option value="EMD">EMD</option>
                                  <option value="CPBG">CPBG</option>
                                  <option value="SPBG">SPBG</option>
                                  <option value="TC">TC</option>
                                  <option value="TD">TD</option>
                                  <option value="RTGS">RTGS</option>
                                  <option value="Others">Others</option>
                               </select>
                        </div>
                        <div class="col-md-12" id="errorsec" style="display:none;" align="center">
                           <strong style="color:red;font-size: 10px;" id="secmsg"></strong>
                        </div>
                     </div>
                     <div class="addDetails" id="addDetails">
                        <div>
                           <div class="form-group">
                              <label for="" style="font-size: 10px; font-weight: 700;">Add</label>
                              <div id="Addfdtls">
                                 <a href="javascript:void(0)" class="btn btn-primary Addfdtls" id="add">+</a>
                              </div>
                           </div>
                        </div>
                        <div id="getdetails" class="getdetails"></div>
                        <div class="col-md-12" id="errortype" style="display:none;" align="center">
                           <strong style="color:red;font-size: 10px;" id="typemsg"></strong>
                        </div>
                     </div>
                     <?php }?>
                     <!-- edit section end-->
                     <!-- security section end-->

                     <div class="col-lg-3 float-right">
                        <div  class="form-group ">
                           <label for="totl_amnt">Total Amount</label>
                           <input type="text" name="totl_amnt" id="totl_amnt" value="<?php if(isset($_GET['id'])) { echo $row->totl_amnt; } ?>" class="form-control totl_amnt" placeholder="Total Amount" readonly>
                           <div class="col-md-12" id="errortotlamnt" style="display:none;" align="center">
                              <strong style="color:red;font-size: 10px;" id="totlamntmsg"></strong>
                           </div>
                        </div>
                     </div>
                     <div class="clearfix"></div>

                     <input type="submit" name="<?php if(isset($_GET['id'])) { echo "apseditsbmt"; } else { echo "apssbmt"; } ?>" id="<?php if(isset($_GET['id'])) { echo "apseditsbmt"; } else { echo "apssbmt"; } ?>" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "Submit";} ?>" class="btn btn-success float-right mb-2 mr-2">
                   </div>
                      
                </form>
            </div><!-- /.row -->
        </section>  
            </div>
            <!-- /#page-wrapper -->
            <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
        <script type="text/javascript">
            function deletedata(val,type,amt){
                var totalamt = $('#totl_amnt').val();
                var parameter = 'deleteapsaction';
                var amt = amt;
                var restamt = parseInt(totalamt) - parseInt(amt);
                if(confirm('Are you sure you want to remove this record ?'))
                {
                    $.ajax({
                        url:"getajaxfile_dtl.php",
                        data:{val:val,type:type,parameter:parameter,amt:amt},
                        type:'POST',
                        success:function(data) {
                            if(data == 1){
                                alert("Remove Successfully");
                                $('#totl_amnt').val(restamt);
                            }else if(data == 2){
                                alert("Please Try Again");
                            }
                        }
                    });
                }
            }
        </script>
        <script>
        $(document).ready(function () {
           var sum = 0;
            $(".tolval").each(function () {
                if (!isNaN(this.value) && this.value.length != 0) {
                  sum += parseFloat(this.value);
                }
              });
          document.getElementById('totl_amnt').value = sum;
        });
        function docnochangefunc(docid,sectype,rowid,organisation){
                $('.loadaptbl').load('getothersdetails.php?docid='+docid+'&sectype='+sectype+'&rowid='+rowid+'&organisation='+organisation).fadeIn('fast');
            }
  </script>
    </body>
</html>