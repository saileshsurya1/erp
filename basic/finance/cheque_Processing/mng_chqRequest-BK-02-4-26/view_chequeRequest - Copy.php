<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../workflownotif.php');  // Workflow Notification
    include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
    require_once('../../../new_header.php');
    date_default_timezone_set("Asia/Calcutta"); //- for time zone 

?>
    <title> View Cheque Request : Suryam Group</title>
<?php
    $menulink_url = 'finance/cheque_Processing/mng_chqRequest/chequeRequest_apvr_List.php';
    $menuid       = getMenuById($con,$menulink_url);// provide menu id
    $id           = $_GET['id'];
    $ip_address   = $_SERVER['REMOTE_ADDR']; //-ip address
    $sessionid    = $_SESSION['ERP_SESS_ID']; //-- session id

    $query = mysqli_query($con,"SELECT x.*, CASE WHEN x.`propstyp` != '1' THEN x.`prtyother` ELSE s.`supplier_name` END AS `party_name`, m.`fullname` AS `createdNam`, CASE WHEN x.organisation IS NULL OR x.organisation = 0 THEN 'NA'  ELSE o.organisation END AS `organisation`, h.`dept_name` FROM `chq_rqentry` x
            LEFT JOIN `prj_supplier` s ON x.`prtynm` = s.`id` AND s.`status` = '1'
            LEFT JOIN `mstr_emp` m ON x.created_by=m.id 
            LEFT JOIN `prj_organisation` o ON x.organisation=o.id  
            LEFT JOIN `hr_department` h ON x.dprtmnt=h.id 
            WHERE x.`status` = '1' AND x.`id`='$id' ");
    $fetch = mysqli_fetch_object($query);
    $main_id       = $fetch->id;
    $entrydate     = ($fetch->entrydate !='') ? date('d-m-Y',strtotime($fetch->entrydate)) :'';
    $chquniqnm     = $fetch->chquniqnm;
    $organisation  = $fetch->organisation;
    $propstyp      = $fetch->propstyp; 
    $prpsnm        = $fetch->prpsnm;
    $party_name    = $fetch->party_name;
    $noofchq       = $fetch->noofchq;
    $description   = $fetch->descrip;
    $dept_name     = $fetch->dept_name;
    $atach_img     = $fetch->atach_img;
    //--cheque type
    $chqtyp        = $fetch->chqtyp;
    if($chqtyp =='1'){
        $chqtypDetail = 'Security Deposit';
    }else if($chqtyp =='2'){
        $chqtypDetail = 'Current Cheque';
    }else if($chqtyp =='1'){
        $chqtypDetail = 'PDC Cheque';
    }else{
        $chqtypDetail = $chqtyp;
    }
    $amount        = $fetch->amount;
    $createdNam    = $fetch->createdNam;
    $crdt          = $fetch->created_on;
    $created_on    = ($crdt !='') ? date('d-m-Y h:i:s A',strtotime($crdt)) :'';
    $created_by    = $fetch->created_by;
    $aprvl_status  = $fetch->aprvl_status;
    $stage_no      = $fetchp->stage_no;
    $deptid        = getdeptid($con, $created_by); //- dipartment id

    if($propstyp=='1') {
        $purpose =  "SUPPLY";
    }else{
        if($prpsnm==0) {
            $purpose = "OTHERS(SPECIFY DETAILS)";
        }else if($prpsnm==2){  
            $purpose = "Insurance";
        }else if($prpsnm==3){  
            $purpose = "Finance";                       
        }else if($prpsnm==4){  
            $purpose = "New account Opening";                       
        }else if($prpsnm==5){  
            $purpose = "For Unsecured Loan";                     
        }else if($prpsnm==6){  
            $purpose = "DD";                       
        }else if($prpsnm==7){  
            $purpose = "FD";                       
        }else if($prpsnm==8){  
            $purpose = "Vendor";                       
        }else if($prpsnm==9){  
            $purpose = "Transporter";                       
        }else if($prpsnm==10){ 
            $purpose = "Employee";                      
        }
    }
    
    //=========department head approval end=========
    // if(isset($_POST['approve'])){ 
     
    //     $referrer=base64_decode($_POST['referrer']);
    //     // $id = $_GET['id'];
    //     // $dolrpyrqid= $id;
    //     $modify_by=$_SESSION['ERP_SESS_ID'];
    //     $dt = date("Y-m-d H:i:s");
    //     $msge= mysqli_real_escape_string($con, $_POST['msg']);
    //     $apsts= mysqli_real_escape_string($con, $_POST['apsts']);
    //     $aprvst ='';
    //     $finempid = array("1","895");   // kk sir=1 ,895-DIKSHA SINGH   --2nd stage approval
    //     $finhdid = array("87","20" ,"53");    //umesh rout , rohit mallick , vishwajeet
    //     $first = $dept_headapvl;  ////deparment head approval  --1st approval 

    //     if ($_SESSION['ERP_SESS_ID'] == $first) {
    //         $aprvstg=1;
    //     }else if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {
    //         $aprvstg=2;
    //     }else if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
    //         $aprvstg=3;
    //     }

    //     if($apsts=='hold'){
    //         if($aprvstg==1){                  // Sambit ID
    //             $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id , aprvr_stg , holdonstatus , aprvr_id , msg,updated_on , `remarks`, `ip_address`) VALUES ('$id','5','1','$modify_by','$msge','$dt','Hold','$ip_address')");
    //             $updatesql=mysqli_query($con,"UPDATE chq_rqentry SET holdstatus='1',approved_by='$modify_by' WHERE id='$id'");
    //         }
    //         if($aprvstg==2){                           // Sushant Sir
    //             $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id , aprvr_stg , holdonstatus , aprvr_id,msg,updated_on , `remarks`, `ip_address`) VALUES ('$id','5','1','$modify_by','$msge','$dt','Hold','$ip_address')");
    //             $updatesql=mysqli_query($con,"UPDATE chq_rqentry SET holdstatus='1',approved_by='$modify_by' WHERE id='$id'");
    //         }
    //         if($aprvstg==3){                            // Lalit Sir
    //             $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id , aprvr_stg , holdonstatus, aprvr_id,msg,updated_on , `remarks`, `ip_address`) VALUES ('$id','5','1','$modify_by','$msge','$dt','Hold','$ip_address')");
    //             $updatesql=mysqli_query($con,"UPDATE chq_rqentry SET holdstatus='1',approved_by='$modify_by' WHERE id='$id'");
    //         }
    //         $notmsg = "Cheque Request no. ". $chqrfno. " of Rs.". $amnt ." hold by ".$_SESSION['ERP_SESS_FULLNAME'];
    //         sendWfnotification($con,$notmsg,$id,"Cheque Request Entry",$chqrfno,$amnt,$createdby,"finance/cheqrequestlist.php",$sessionid);
    //         $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET holdstatus='1' WHERE  id='$id'");
    //           $msg="Cheque Request on Hold ...";
    //           //header("Location: chqentryview.php?id=$id");
    //         if($referrer=="pendingapprovals.php"){
    //           echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
    //           exit();
    //         }else{
    //           //header("Location: cheqrequestlist.php");
    //           echo "<script>alert('Submitted Successfully.');window.location.replace('cheqrequestlist.php');</script>";
    //         }
    //     }
    //     //---cancel -----
    //     if($apsts=='cancel'){
    //         //$status='0';
    //         //$updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET  holdstatus='0' , aprvl_status='4' WHERE id='$id'");

    //         if($aprvstg==1){                            // 1st stage
    //             $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id ,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','4','0','$modify_by','$msge','$dt','Cancel','$ip_address');");
    //             $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET holdstatus='0' , aprvl_status='4',approved_by='$modify_by' WHERE  id='$id' ");
    //         }
    //         if($aprvstg==2){                            // 2nd stage
    //             $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id ,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','4','0','$modify_by','$msge','$dt','Cancel','$ip_address');");
    //             $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET holdstatus='0' , aprvl_status='4',approved_by='$modify_by' WHERE  id='$id' ");
    //         }
    //         if($aprvstg==3){                            // 3rd stage
    //             $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id , aprvr_stg , holdonstatus , aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','4','0','$modify_by','$msge','$dt','Cancel','$ip_address');");
    //             $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET holdstatus='0' , aprvl_status='4',approved_by='$modify_by' WHERE  id='$id' ");
    //         }
    //         $notmsg = "Cheque Request no. ". $chqrfno. " of Rs.". $amnt ." cancelled by ".$_SESSION['ERP_SESS_FULLNAME'];
    //         sendWfnotification($con,$notmsg,$id,"Cheque Request Entry",$chqrfno,$amnt,$createdby,"finance/cheqrequestlist.php",$sessionid);
    //         //header("Location: cheqrequestlist.php");
    //         echo "<script>alert('Submitted Successfully.');window.location.replace('cheqrequestlist.php');</script>";
    //     }
    //     //--- approved ---
    //     if($apsts=='approve'){
    //         if($aprvstg==1){                           // Sambit ID
    //             $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id ,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','1','0','$modify_by','$msge','$dt','Passed','$ip_address')");
    //             $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET  holdstatus='0' , aprvl_status='1',approved_by='$modify_by' WHERE id='$id'");
    //             $apprvid = "1";
    //         }
    //         if($aprvstg==2){                           // sushant Sir
    //             $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id , aprvr_stg , holdonstatus,aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','2','0','$modify_by','$msge','$dt','Approved','$ip_address');");
    //             $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET  holdstatus='0' , aprvl_status='2',approved_by='$modify_by' WHERE id='$id'");
    //             $apprvid = "43";
    //         }
    //         if($aprvstg==3){                            // Lalit Sir
    //             $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id , aprvr_stg , holdonstatus , aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','3','0','$modify_by','$msge','$dt','Released','$ip_address');");
    //             $updatesql=mysqli_query($con,"UPDATE  chq_rqentry SET holdstatus='0',aprvl_status='3',approved_by='$modify_by' WHERE id='$id'");
    //             $apprvid = $createdby;
    //         }
    //         $notmsg = "Cheque Request no. ". $chqrfno. " of Rs.". $amnt ." Approved By ".$_SESSION['ERP_SESS_FULLNAME'];
    //         sendWfnotification($con,$notmsg,$id,"Cheque Request Entry",$chqrfno,$amnt,$apprvid,"finance/cheqrequestlist.php",$sessionid);
    //         $msg="Approval done ...";
    //         if($referrer=="pendingapprovals.php"){
    //           echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
    //           exit();
    //         }else{
    //           //header("Location: cheqrequestlist.php");
    //           echo "<script>alert('Submitted Successfully.');window.location.replace('cheqrequestlist.php');</script>";
    //         }
    //     }
    //     //--- recheck ---
    //     if($apsts=='recheck'){ 
    //         if($aprvstg==1){                            // 1st stage
    //             $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id ,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','7','0','$modify_by','$msge','$dt','Recheck','$ip_address')");
    //             $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET holdstatus='0' , aprvl_status='7',approved_by='$modify_by' WHERE  id='$id' ");
    //         }
    //         if($aprvstg==2){                            // 2nd stage
    //             $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id ,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','7','0','$modify_by','$msge','$dt','Recheck','$ip_address')");
    //             $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET holdstatus='0' , aprvl_status='7',approved_by='$modify_by' WHERE  id='$id' ");
    //         }
    //         if($aprvstg==3){                            // 3rd stage
    //             $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id , aprvr_stg , holdonstatus , aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','7','0','$modify_by','$msge','$dt','Recheck','$ip_address')");
    //             $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET holdstatus='0' , aprvl_status='7',approved_by='$modify_by' WHERE  id='$id' ");
    //         }
    //         $notmsg = "Cheque Request no. ". $chqrfno. " of Rs.". $amnt ." rechecked by ".$_SESSION['ERP_SESS_FULLNAME'];
    //         sendWfnotification($con,$notmsg,$id,"Cheque Request Entry",$chqrfno,$amnt,$createdby,"finance/cheqrequestlist.php",$sessionid);
    //         $msg="Cheque Request sent for recheck ...";
    //         if($referrer=="pendingapprovals.php"){
    //             echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
    //             exit();
    //         }else{
    //             //header("Location: cheqrequestlist.php");
    //             echo "<script>alert('Submitted Successfully.');window.location.replace('cheqrequestlist.php');</script>";
    //         }
    //     }
    // } 
    ?>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 text-center"><b>View Cheque Request Details</b>
                        <span class="pull-right list_icon">
                            <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-2x fa-duotone fa-square-left"></i></a>
                        </span>
                    </h4>
                </div> 
            </div> 
            <div class="row">
                <div class="col-lg-10">
                    <h4 class="float-left"><b>Basic Info :-</b></h4>
                </div>
                <!-- <div class="col-lg-2">
                    <div class="float-right">
                        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                        <?php if(isset($msg)){ ?>
                            <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                        <?php }else{ ?>
                        <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                        <?php } ?>
                    </div>
                </div> -->
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="panel-body p-2">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Date : </label>
                                    <?php echo $entrydate; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Cheque Reference Number : </label>
                                    <?php echo $chquniqnm; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Entered By : </label>
                                    <?php echo $createdNam; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Purpose : </label>
                                    <?php echo $purpose; ?>
                                </div>
                            </div>
                            <?php 
                            if($propstyp!='1'){
                                ?>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Other Purpose :</label>
                                        <?php echo $fetch->prpsother; ?>
                                    </div>
                                </div>
                                <?php 
                            } 
                            ?>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Party :</label>
                                    <?php
                                    echo $party_name; 
                                    // if($propstyp!='1'){
                                    //     echo $fetch->prtyother;
                                    // }else{ 
                                    //     $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                                    //     $fthsplr = mysqli_fetch_object($splrqr);
                                    //     echo $fthsplr->supplier_name;
                                    // } 
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Organisation :</label>
                                    <?php echo $organisation; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Amount :</label>
                                    <?php echo $fetch->amount; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Number of Cheques :</label>
                                    <?php echo $noofchq; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Cheque Type:  </label>
                                    <?php echo $chqtypDetail; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Department: </label>
                                    <?php echo $dept_name;?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Cheque Description: </label>
                                    <?php echo $description; ?>
                                </div>
                            </div>
                            <?php 
                            if($fetch->prpsnm!=1){ 
                                ?>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Project: </label>
                                        <?php
                                        $prjnm=mysqli_query($con,"SELECT `pname` FROM prj_project WHERE id='$fetch->prjct'");
                                        $prjdetl=mysqli_fetch_object($prjnm);
                                        echo $prjdetl->pname;
                                        ?>
                                    </div>
                                </div>
                                <?php 
                            } ?>
                            <?php 
                            if($atach_img !=''){ 
                                ?>
                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Attachment: </label>
                                        <strong>
                                            <?php
                                            $supported_img = array(
                                                'jpg',
                                                'jpeg',
                                                'png'
                                            );

                                            $img_file_name = $atach_img;
                                            $ext = strtolower(pathinfo($img_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                            if (in_array($ext, $supported_img)) {
                                                echo '<div class="form-group mb-0" id="imgDiv">
                                                <img src="cheque_requst_attachmt/' . $atach_img . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                            }else {
                                                echo '<div class="form-group mb-0" id="imgDiv">
                                                <img src="../images/logo2.png" class="thumbnail" alt="Image" width="150" height="100" style="margin:0px">
                                                </div>';
                                            }
                                            ?>
                                        </strong> 
                                    </div>
                                </div>
                                <?php 
                            } 
                            ?>
                        </div>
                        <!--------------CHEQUE REQUEST POPUP START-------------------->
                        <?php

                        if($fetch->propstyp=='1') {
                            $splrqrId = mysqli_query($con, "SELECT id,supplier_name FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                            $fthsplrId = mysqli_fetch_object($splrqrId);
                            $splirID = $fthsplrId->id;
                            ?>
                            <div class="col-lg-12">
                                <input type="hidden" name="splrnm" id="splrnm" value="<?php echo $splirID;?>">
                                <div class="float-left">
                                    <h5><b>Current Ledger Of Supplier:-</b></h5>
                                </div>
                                <table class="table table-bordered">
                                <tr>
                                    <th style="background-color: #adf0d8;">Supplier Credit Limit</th>
                                    <th style="background-color: #adf0d8;">Supplier Debit/Credit Balance :</th>
                                    <th style="background-color: #adf0d8;">Inprocess Amount (Supplier Wise):</th>
                                    <th style="background-color: #adf0d8;">Balance (Supplier) :</th>
                                </tr>
                                <tr>
                                    <td>
                                        <!-- <span class="input-group-addon"><i class="fa fa-rupee"></i></span> -->
                                        <input type="text" class="form-control" name="crlim" id="crlim" value="<?php //if(isset($_GET['prid'])) { echo $srow->crlim; } ?>" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal_dtls1" onclick="detialmodels(1, 'suplrCreditLimit_dtls')">
                                        <input type="hidden" class="form-control" name="Suplrcrlim" id="Suplrcrlim" value="<?php //if(isset($_GET['prid'])) { echo $srow->crlim; } ?>"  placeholder="0.00" autocomplete="off" readonly>
                                        <input type="hidden" class="form-control" name="suplr_ovralid" id="suplr_ovralid" readonly>
                                    </td>
                                    <td>
                                        <!-- <span class="input-group-addon"><i class="fa fa-rupee"></i></span> -->
                                        <input type="text" class="form-control" name="dcbal" id="dcbal" value="<?php //if(isset($_GET['prid'])) { echo $srow->dcbal; } ?>" data-toggle="modal" data-target="#myModal" placeholder="0.00" autocomplete="off" readonly onclick="showSupplierledger()">
                                        <input type="hidden" class="form-control" name="suplr_dcbal" id="suplr_dcbal" value="<?php// if(isset($_GET['prid'])) { echo $srow->dcbal; } ?>" placeholder="0.00" autocomplete="off" readonly>
                                    </td>
                                    <td>
                                        <!-- <span class="input-group-addon"><i class="fa fa-rupee"></i></span> -->
                                        <input type="text" class="form-control" name="inprocessAmntS" id="inprocessAmntS" onclick="detialmodels(3, 'detailsView')" data-toggle="modal" data-target="#myModal_dtls1" placeholder="0.00" autocomplete="off" readonly>
                                        <input type="hidden" class="form-control" name="pendingtoAsign" id="pendingtoAsign" placeholder="approved but not paied" readonly>
                                        <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
                                        <input type="hidden" name="bankimport" id="bankimport" value="" class="form-control">
                                        <input type="hidden" name="inpamS" id="inpamS" value="" class="form-control">
                                        <input type="hidden" name="chqReqapvednotcncl" id="chqReqapvednotcncl" value="" class="form-control">
                                    </td>
                                    <td>
                                        <!-- <span class="input-group-addon"><i class="fa fa-rupee"></i></span> -->
                                        <input type="text" class="form-control" name="balnceAmntSuplr" id="balnceAmntSuplr" value="<?php //if(isset($_GET['prid'])) { echo $srow->dcbal; } ?>" placeholder="0.00" autocomplete="off" readonly>
                                    </td>
                                </tr>
                            </div>
                            <script>
                                $(document).ready(function() {
                                    //$('#splrnm').change(function() {
                                        //Reset();
                                        suplr_amountFun();
                                        getCrPrj();
                                    //});
                                });
                                function suplr_amountFun() {
                                    var suplr_id = $("#splrnm").val();
                                    //alert(suplr_id);
                                    if (suplr_id != '') {
                                        $.ajax({
                                            url: "cheque_Reqst_creditDebit/suplr_relateAll_data.php",
                                            data: {
                                                action: "suplrAmountdtls",
                                                suplr_id: suplr_id
                                            },
                                            type: "POST",
                                            success: function(response) {
                                                var data = JSON.parse(response);
                                                var suplr_dr_crVal1 = data.suplr_dr_crVal1;
                                                var suplr_dr_crVal2 = data.suplr_dr_crVal2;
                                                $('#dcbal').val(suplr_dr_crVal1);
                                                $('#suplr_dcbal').val(suplr_dr_crVal2);
                                                $('#inprocessAmntS').val(data.inprocessAmntS);
                                                $('#inpamS').val(data.inprocessAmntS);
                                                $('#pendingtoAsign').val(data.totpendingtoAsign);
                                                $('#bankimport').val(data.penToBankingImport); //- total approved payment assign
                                                $('#pendingtoApprove').val(data.pendingtoApprove);
                                                $('#chqReqapvednotcncl').val(data.chqReqapvednotcncl);

                                                var x = parseFloat($("#Suplrcrlim").val().replace(/,/g, '')) || 0;
                                                var y = parseFloat($("#suplr_dcbal").val().replace(/,/g, '')) || 0;
                                                var z = parseFloat($("#inpamS").val().replace(/,/g, '')) || 0;
                                                //alert (z);
                                                var balnceAmntSuplr = x + y - z;
                                                balnceAmntSuplr = balnceAmntSuplr.toFixed(2);
                                                $("#balnceAmntSuplr").val(balnceAmntSuplr);
                                            }
                                        });
                                    }
                                }
                            </script>
                            <!---get suplier debit credit balance ---->
                            <script>
                                function showSupplierledger() {
                                    var splrnm_id = $("#splrnm").val();
                                    //alert(splrnm_id);
                                    $.ajax({
                                        url: "cheque_Reqst_creditDebit/suplr_relateAll_data.php",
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
                                }
                            </script>
                            <script>
                                //Get Cr Limit & Project As Per Supplier Selection  old
                                function getCrPrj() {
                                    var splrid = $("#splrnm").val();
                                    if (splrid != "") {
                                        $.ajax({
                                            url: "cheque_Reqst_creditDebit/get_splrcrlmt_prj.php",
                                            data: {
                                                sup_id: splrid
                                            },
                                            type: 'POST',
                                            success: function(response) {
                                                var res = JSON.parse(response);
                                                var suplramnt = res.suplramntcrltm;
                                                $("#Suplrcrlim").val(res.suplramntcrltm);
                                                suplramnt += ' Cr ';
                                                $("#crlim").val(suplramnt);
                                                $("#suplr_ovralid").val(res.suplr_ovralid);
                                            }
                                        });
                                    } else {
                                        $("#crlim").val('');
                                        $("#Suplrcrlim").val('');
                                    }
                                }


                                //-- supplier credit limit pupop details
                                function detialmodels(usrtype, clickedInputField) {
                                    $("#invdtlmodbdy").html("");
                                    $("#invdtlmodhead").html("Supplier Invoice Details");
                                    var action = "";
                                    var splrnm = $('#splrnm').val();
                                    if (clickedInputField == 'detailsView') {
                                        action = "detailsView";
                                        var suplirid = splrnm;
                                        var totl_inpamntS = $('#inpamS').val();
                                        var pendingtoAsign = $('#pendingtoAsign').val();
                                        var pendingtoApprove = $('#pendingtoApprove').val();
                                        var penToBankingImport = $('#bankimport').val();
                                        var chqReqapvednotcncl = $('#chqReqapvednotcncl').val();
                                        $("#invdtlmodhead").html('Tottal Inprocess Amount Details');
                                    } else if (clickedInputField == 'suplrCreditLimit_dtls') {
                                        action = "suplrCreditLimit_dtls";
                                        var suplirid = $('#suplr_ovralid').val();
                                        $("#invdtlmodhead").html('Supplier Credit Limit Details');
                                    }
                                    $.ajax({
                                        url: "cheque_Reqst_creditDebit/suplr_relateAll_data.php",
                                        type: "POST",
                                        data: {
                                            action: action,
                                            suplirid: suplirid,
                                            totl_inpamntS: totl_inpamntS,
                                            usrtype: usrtype,
                                            pendingtoAsign: pendingtoAsign,
                                            pendingtoApprove: pendingtoApprove,
                                            penToBankingImport: penToBankingImport,
                                            chqReqapvednotcncl: chqReqapvednotcncl
                                        },
                                        success: function(res) {
                                            $("#invdtlmodbdy").html(res);
                                        }
                                    });
                                }

                                //-- inprocess amount pending for approval
                                function extractDetailsFor_InprocesAmntdtls(usrtype, action, suplir_id) {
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
                                        url: "cheque_Reqst_creditDebit/suplr_relateAll_data.php",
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
                                }

                            </script>
                            <?php
                            include("cheque_Reqst_creditDebit/modelsForDetailsViewPage.php");
                        }
                        ?>
                        <!--------------CHEQUE REQUEST POPUP END-------------------->
                        <div class="col-lg-12">
                            <?php
                            if($fetch->prpsnm==1){ 
                                ?>
                                <table class="table table-bordered">
                                    <tr>
                                        <th style="background-color: #e9c6e7;">Project :</th>
                                        <th style="background-color: #e9c6e7;">PO Number:</th>
                                        <th style="background-color: #e9c6e7;">Amount:</th>
                                    </tr>
                                    <?php                     
                                    $sqlquery=mysqli_query($con,"SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x,prj_project y WHERE x.`chq_rqentryid`='$id' and x.`project`=y.`id` ");
                                    $cnt=mysqli_num_rows($sqlquery);
                                    if($cnt>0){
                                        while($data=mysqli_fetch_object($sqlquery)){ 
                                            $ponumber = $data->pono;
                                            $query= mysqli_query($con, "SELECT id  FROM `prj_po_order` WHERE `status`='1' AND `po_no`='".$ponumber."'");
                                            $data2=mysqli_fetch_object($query);
                                            $poid=$data2->id;
                                            ?>
                                            <tr>
                                                <td><?php  echo $data->pname; ?></td>
                                                <td class="openpomodal" data-toggle="modal" data-target="#poopenmodal" data-poid="<?php echo $poid; ?>" style="color:#0000FF; cursor:pointer; font-size:12px">
                                                    <?php echo $data->pono; ?>
                                                </td>
                                                <td><?php  echo $data->totl_po_amnt; ?></td>
                                            </tr>
                                            <?php 
                                        }
                                    }else{ ?>
                                        <tr>
                                            <th colspan="2"  class="text-center"> No Records Found...</th>
                                        </tr>
                                        <?php 
                                    } 
                                    ?>
                                </table>
                                <?php
                            } 
                            ?>            
                        </div>
                        <!-------- Approval Section start ---------->
                        <?php
                        //- status with
                        $histrytable          = "chq_rqentry_aprvl"; //- history table 
                        $history_fornid       = "chq_rqentry_id";
                        //$maintbl_id         = $_GET['id']; // - main table id
                        $histry_apvlid        = "aprvr_id"; //= history table approve_status by id
                        $histry_act_status    = 'aprvr_stg'; //= history table where approve_status status store
                        $histry_remrk         = "remarks"; //history table 
                        $stageColumnHistory   = "history_stage_no"; //- history table stage no
                        
                        $prj_id               = '';
                        $subprj_id            = ''; 
                        $request_amount = $amount;
                        $approver_dtls = checkbutton($con, $menuid, $stage_no, $aprvl_status, $prj_id, $subprj_id, $deptid, $request_amount, $histrytable='', $history_fornid='', $id, $histry_apvlid='', $histry_act_status='', $created_by, $stageColumnHistory);

                        $approver = explode(",", $approver_dtls);
                        //print_r($approver);
                        $cntapprvrs = count($approver);
                        if ($aprvl_status == 1) {
                            $appr_code = "post";
                        }else{
                            $appr_code = "during";
                        }

                        $approver_query = mysqli_query($con,"SELECT `aprvr_id` FROM chq_rqentry_aprvl WHERE  chq_rqentry_id = '$id' AND aprvr_stg = '4' ORDER BY `updated_on` DESC LIMIT 1");
                        $rent_approver = mysqli_fetch_object($approver_query);
                        $approved_by = $rent_approver->aprvr_id;
                        
                        $qry = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='".$appr_code."' ORDER BY layout.name");

                        $tab_query = mysqli_query($con,"SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
                        ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                            <div class="panel panel-default">
                                <?php if (in_array($sessionid, $approver) && ($aprvl_status == 0 || $aprvl_status == 2 || $aprvl_status == 4 )) { ?>
                                <div class="panel-heading clearfix p-1 bg-dark">
                                    <div class="pull-left">

                                        <div class="nav nav-pills">
                                            <?php  while ($fetch = mysqli_fetch_array($qry)) { 
                                                if( $aprvl_status != 4 && $fetch['name']!="Release"){
                                                    
                                            ?>

                                            <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                            <?php }else if($fetch['name']=="Release" && $aprvl_status == 4 && $approved_by == $sessionid){ ?>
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
                                                        <input type="hidden" name="aprvl_status" value="<?= $aprvl_status; ?>"
                                                            id="aprvl_status">
                                                        <input type="hidden" name="created_id" value="<?= $created_by; ?>"
                                                            id="created_id">
                                                        <input type="hidden" name="stage_no" value="<?= $stage_no; ?>"
                                                            id="stage_no">

                                                        <?php while ($fetch_button = mysqli_fetch_array($tab_query)){
                                                                $button_active = $fetch_button[name];
                                                            } ?>
                                                        <input type="hidden" name="dynamic_button"
                                                            value="<?= $button_active; ?>" id="dynamic_button">
                                                        <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                            id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                            class="btn btn-success mr-2 mt-4"
                                                            onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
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
                        <!---------Approval Trail Section Start ------------>
                        <?php
                        $resultapp = mysqli_query($con,"SELECT x.*,y.`fullname` FROM chq_rqentry_aprvl x,mstr_emp y WHERE x.`chq_rqentry_id`='$id' AND y.`id`=x.`aprvr_id` ORDER BY x.id DESC");
                        if($resultapp->num_rows > 0){
                            ?>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="panel panel-default">
                                    <div class="panel-heading bg-dark">
                                        <h5 class="fw-bolder m-0">Approval Trail:</h5>
                                    </div>
                                    <div class="panel-body">
                                        <div class="panel-group" id="accordion">
                                            <div class="panel panel-default">
                                                <div class="panel-heading">
                                                    <h4 class="panel-title">
                                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                                                            class="text-decoration-none"> <i
                                                                class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details
                                                            :</a>
                                                    </h4>
                                                </div>
                                                <div id="collapseOne" class="panel-collapse collapse in">
                                                    <div class="panel-body">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                            <div class="table-responsive">
                                                                <table class="table table-striped table-bordered table-hover">
                                                                    <thead class="bg-success">
                                                                        <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                                        <th class="text-center">Status</th>
                                                                        <th class="text-center">Action By</th>
                                                                        <th class="text-center">Message</th>
                                                                        <th class="text-center">Trail Date and Time</th>
                                                                        <th class="text-center">IP Address</th>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                        $i = 1; 
                                                                        while ($row = mysqli_fetch_object($resultapp)) {
                                                                            $stats        = $row->aprvr_stg;
                                                                            $remarks      = $row->remarks;
                                                                            $message_all  = $row->msg;
                                                                            if($remarks !=''){
                                                                                $remark_stat = $remarks;
                                                                            }else{
                                                                                if($stats == '0'){
                                                                                    $remark_stat = "<b style='color:orange;'>Raised</b>";
                                                                                }
                                                                                if($stats == '2'){
                                                                                    $remark_stat = "<b style='color:#337ab7;'>Approved</b>";
                                                                                }
                                                                                if($stats == '3'){
                                                                                    $remark_stat = "<b style='color:green;'>Released</b>";
                                                                                }
                                                                                if($stats == '1'){
                                                                                    $remark_stat = "<b style='color:#31b0d5;'>Passed</b>";
                                                                                }
                                                                                if($stats == '6'){
                                                                                    $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                                                }
                                                                                if($stats == '7'){
                                                                                    $remark_stat = "<b style='color:red;'>Recheck</b>";
                                                                                }
                                                                                
                                                                            }
                                                                            ?>
                                                                            <tr>
                                                                                <td class="text-center"><?php echo $i; ?></td>
                                                                                <td class="text-center"><?php echo $remark_stat; ?>
                                                                                </td>
                                                                                <td class="text-center"><?php echo $row->fullname; ?></td>
                                                                                <td class="text-center"><?php echo $message_all; ?>
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <?php echo date('d-m-Y h:i:s A', strtotime($row->updated_on)); ?>
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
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
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        } 
                        ?>
                        <!---------Approval Trail Section END ------------>
                    </div>
                    <!-- /.panel -->
                    <!------- Modal for PO Number Start --------->
                    <div class="modal fade" id="poopenmodal" tabindex="-1" role="dialog">     
                        <!--- today changed sreedhar--->
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h4 class="modal-title" id="po_Details">PO Details</h4>
                                </div>
                                <div class="modal-body">
                                    <div class="loader">
                                        Your request is processing.....please wait
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!------- Modal for PO Number Start --------->
                </div>
                <!--// Body Ends Here -->     
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../../new_footer.php'); ?>
    <script>
        $(document).ready(function() {
            ezoom.onInit($('#imgDiv img'), {
                hideControlBtn: false,
                onClose: function(result) {
                    console.log(result);
                },
                onRotate: function(result) {
                    console.log(result);
                },
            });
        });
    </script>
    <script> 
        $('.openpomodal').on('click',function() {
            var poid = $(this).data("poid");
            $.ajax({
                type: 'POST',
                url: "<?php echo SITE_URL; ?>/basic/finance/podeatilsreturn.php",
                data: { poid : poid },
                cache: false,
                beforeSend: function() {
                    $('.loader').show(); // Assuming that you have some loader defined
                },
                success: function(html){
                   $("#poopenmodal").find(".modal-body").empty();
                   $("#poopenmodal").find(".modal-body").append(html);
                },
            });
        });
    </script>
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
                url: "chequeRequest_Approval_ajax.php",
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
                            title: 'Cheque Request ' + tab_name,
                            text: 'Successfully ' + tab_name + '!',
                            type: 'success',
                            confirmButtonColor: '#DD6B55'
                        }, function() {
                            window.history.back();
                        });
                    }
                }
            });


        }
    </script>

