<?php 
    require_once('../auth.php');
    require_once('../config.php');
    include_once('../workflownotif.php');  // Workflow Notification
    include_once('../approvalmatrixfunction.php'); /// dynamic approval
    require_once('../new_header.php');
    date_default_timezone_set("Asia/Calcutta"); //- for time zone 


    //--- Get Department id according to employee id 
    function GetDepartmentId($con,$employeeid){
        $deptdetails = mysqli_query($con, "SELECT x.department_id as department_id, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.id='".$employeeid. "' UNION (SELECT x.department_id as department_id, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.id='".$employeeid. "')");
        $deptcount = mysqli_num_rows($deptdetails);
        if($deptcount > 0){
            $deptcountdetails = mysqli_fetch_object($deptdetails);
            $departmentid = $deptcountdetails->department_id;
        }else{
            $departmentid = 0;
        }
        return $departmentid;
    }
?>
<?php
    $id=$_GET['id'];
    
    $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
    $sessionid=$_SESSION['ERP_SESS_ID']; //-- session id
    $referrer=basename($_SERVER['HTTP_REFERER']);

    $query = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x,`mstr_emp` y WHERE x.`enteredby`=y.`id` AND x.`id`='$id'");
    $fetch = mysqli_fetch_object($query);
    $amnt = $fetch->amount;
    $chqrfno =  $fetch->chquniqnm;
    $createdby =  $fetch->created_by;
    
    //=========department head approval start=========
        //---Old Query start----
        /*$getalldtls= mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `department_id`='$fetch->deparment_id' and `hierarchy_level`='1' and `addnl_lst_wrking_dt`='0000-00-00' ");
        $ftchalldtls = mysqli_fetch_object($getalldtls);
        if($ftchalldtls->ref_id =='0'){
            $getdpthead = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ftchalldtls->emp_name'");
            $ftchdpthead = mysqli_fetch_object($getdpthead);
            $dept_headapvl=$ftchdpthead->id; 
        }else{
            $getdpthead = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `mstr_ref_id`='$ftchalldtls->ref_id'");
            $ftchdpthead = mysqli_fetch_object($getdpthead);
            $dept_headapvl=$ftchdpthead->id;
        }*/
        //---Old Query end----

        //---NEW Query start----

        $departmntid = GetDepartmentId($con,$createdby); //- department id 
        //--get departme head id ---
        $headsql = mysqli_query($con, "SELECT y.head_name 
                  FROM `hr_department` x, `module_set_position` y 
                  WHERE x.id = y.position AND y.abbreviation = 'DH' AND y.position = '".$departmntid."' ");
        $ftch_sqlHed = mysqli_fetch_object($headsql);
        $dept_headapvl=$ftch_sqlHed->head_name;

        //---NEW Query end----
    //=========department head approval end=========
    if(isset($_POST['approve'])){ 
     
        $referrer=base64_decode($_POST['referrer']);
        // $id = $_GET['id'];
        // $dolrpyrqid= $id;
        $modify_by=$_SESSION['ERP_SESS_ID'];
        $dt = date("Y-m-d H:i:s");
        $msge= mysqli_real_escape_string($con, $_POST['msg']);
        $apsts= mysqli_real_escape_string($con, $_POST['apsts']);
        $aprvst ='';
        $finempid = array("1","895");   // kk sir=1 ,895-DIKSHA SINGH   --2nd stage approval
        $finhdid = array("87","20" ,"53");    //umesh rout , rohit mallick , vishwajeet
        $first = $dept_headapvl;  ////deparment head approval  --1st approval 

        if ($_SESSION['ERP_SESS_ID'] == $first) {
            $aprvstg=1;
        }else if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {
            $aprvstg=2;
        }else if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
            $aprvstg=3;
        }

        if($apsts=='hold'){
            if($aprvstg==1){                  // Sambit ID
                $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id , aprvr_stg , holdonstatus , aprvr_id , msg,updated_on , `remarks`, `ip_address`) VALUES ('$id','5','1','$modify_by','$msge','$dt','Hold','$ip_address')");
                $updatesql=mysqli_query($con,"UPDATE chq_rqentry SET holdstatus='1',approved_by='$modify_by' WHERE id='$id'");
            }
            if($aprvstg==2){                           // Sushant Sir
                $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id , aprvr_stg , holdonstatus , aprvr_id,msg,updated_on , `remarks`, `ip_address`) VALUES ('$id','5','1','$modify_by','$msge','$dt','Hold','$ip_address')");
                $updatesql=mysqli_query($con,"UPDATE chq_rqentry SET holdstatus='1',approved_by='$modify_by' WHERE id='$id'");
            }
            if($aprvstg==3){                            // Lalit Sir
                $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id , aprvr_stg , holdonstatus, aprvr_id,msg,updated_on , `remarks`, `ip_address`) VALUES ('$id','5','1','$modify_by','$msge','$dt','Hold','$ip_address')");
                $updatesql=mysqli_query($con,"UPDATE chq_rqentry SET holdstatus='1',approved_by='$modify_by' WHERE id='$id'");
            }
            $notmsg = "Cheque Request no. ". $chqrfno. " of Rs.". $amnt ." hold by ".$_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con,$notmsg,$id,"Cheque Request Entry",$chqrfno,$amnt,$createdby,"finance/cheqrequestlist.php",$sessionid);
            $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET holdstatus='1' WHERE  id='$id'");
              $msg="Cheque Request on Hold ...";
              //header("Location: chqentryview.php?id=$id");
            if($referrer=="pendingapprovals.php"){
              echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
              exit();
            }else{
              //header("Location: cheqrequestlist.php");
              echo "<script>alert('Submitted Successfully.');window.location.replace('cheqrequestlist.php');</script>";
            }
        }
        //---cancel -----
        if($apsts=='cancel'){
            //$status='0';
            //$updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET  holdstatus='0' , aprvl_status='4' WHERE id='$id'");

            if($aprvstg==1){                            // 1st stage
                $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id ,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','4','0','$modify_by','$msge','$dt','Cancel','$ip_address');");
                $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET holdstatus='0' , aprvl_status='4',approved_by='$modify_by' WHERE  id='$id' ");
            }
            if($aprvstg==2){                            // 2nd stage
                $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id ,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','4','0','$modify_by','$msge','$dt','Cancel','$ip_address');");
                $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET holdstatus='0' , aprvl_status='4',approved_by='$modify_by' WHERE  id='$id' ");
            }
            if($aprvstg==3){                            // 3rd stage
                $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id , aprvr_stg , holdonstatus , aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','4','0','$modify_by','$msge','$dt','Cancel','$ip_address');");
                $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET holdstatus='0' , aprvl_status='4',approved_by='$modify_by' WHERE  id='$id' ");
            }
            $notmsg = "Cheque Request no. ". $chqrfno. " of Rs.". $amnt ." cancelled by ".$_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con,$notmsg,$id,"Cheque Request Entry",$chqrfno,$amnt,$createdby,"finance/cheqrequestlist.php",$sessionid);
            //header("Location: cheqrequestlist.php");
            echo "<script>alert('Submitted Successfully.');window.location.replace('cheqrequestlist.php');</script>";
        }
        //--- approved ---
        if($apsts=='approve'){
            if($aprvstg==1){                           // Sambit ID
                $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id ,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','1','0','$modify_by','$msge','$dt','Passed','$ip_address')");
                $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET  holdstatus='0' , aprvl_status='1',approved_by='$modify_by' WHERE id='$id'");
                $apprvid = "1";
            }
            if($aprvstg==2){                           // sushant Sir
                $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id , aprvr_stg , holdonstatus,aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','2','0','$modify_by','$msge','$dt','Approved','$ip_address');");
                $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET  holdstatus='0' , aprvl_status='2',approved_by='$modify_by' WHERE id='$id'");
                $apprvid = "43";
            }
            if($aprvstg==3){                            // Lalit Sir
                $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id , aprvr_stg , holdonstatus , aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','3','0','$modify_by','$msge','$dt','Released','$ip_address');");
                $updatesql=mysqli_query($con,"UPDATE  chq_rqentry SET holdstatus='0',aprvl_status='3',approved_by='$modify_by' WHERE id='$id'");
                $apprvid = $createdby;
            }
            $notmsg = "Cheque Request no. ". $chqrfno. " of Rs.". $amnt ." Approved By ".$_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con,$notmsg,$id,"Cheque Request Entry",$chqrfno,$amnt,$apprvid,"finance/cheqrequestlist.php",$sessionid);
            $msg="Approval done ...";
            if($referrer=="pendingapprovals.php"){
              echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
              exit();
            }else{
              //header("Location: cheqrequestlist.php");
              echo "<script>alert('Submitted Successfully.');window.location.replace('cheqrequestlist.php');</script>";
            }
        }
        //--- recheck ---
        if($apsts=='recheck'){ 
            if($aprvstg==1){                            // 1st stage
                $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id ,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','7','0','$modify_by','$msge','$dt','Recheck','$ip_address')");
                $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET holdstatus='0' , aprvl_status='7',approved_by='$modify_by' WHERE  id='$id' ");
            }
            if($aprvstg==2){                            // 2nd stage
                $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id ,aprvr_stg,holdonstatus,aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','7','0','$modify_by','$msge','$dt','Recheck','$ip_address')");
                $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET holdstatus='0' , aprvl_status='7',approved_by='$modify_by' WHERE  id='$id' ");
            }
            if($aprvstg==3){                            // 3rd stage
                $insertsql=mysqli_query($con,"INSERT INTO chq_rqentry_aprvl (chq_rqentry_id , aprvr_stg , holdonstatus , aprvr_id,msg,updated_on, `remarks`, `ip_address`) VALUES ('$id','7','0','$modify_by','$msge','$dt','Recheck','$ip_address')");
                $updatesql=mysqli_query($con,"UPDATE  chq_rqentry  SET holdstatus='0' , aprvl_status='7',approved_by='$modify_by' WHERE  id='$id' ");
            }
            $notmsg = "Cheque Request no. ". $chqrfno. " of Rs.". $amnt ." rechecked by ".$_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con,$notmsg,$id,"Cheque Request Entry",$chqrfno,$amnt,$createdby,"finance/cheqrequestlist.php",$sessionid);
            $msg="Cheque Request sent for recheck ...";
            if($referrer=="pendingapprovals.php"){
                echo '<script>alert("'.$msg.'"); window.location.replace("../approvals/'.$referrer.'");</script>';
                exit();
            }else{
                //header("Location: cheqrequestlist.php");
                echo "<script>alert('Submitted Successfully.');window.location.replace('cheqrequestlist.php');</script>";
            }
        }
    } 
?>
    <title>Cheque Request View: Suryam Group</title>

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
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Date : </label>
                                <?php echo $fetch->entrydate; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Cheque Reference Number : </label>
                                <?php echo $fetch->chquniqnm; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Entered By : </label>
                                <?php echo $fetch->fullname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Purpose : </label>
                                <?php 
                                if($fetch->propstyp=='1') {
                                    echo "SUPPLY</option>";
                                }else{
                                    if($fetch->prpsnm==0) {
                                        echo "OTHERS(SPECIFY DETAILS)";
                                    }else if($fetch->prpsnm==2){  
                                        echo "Insurance";
                                    }else if($fetch->prpsnm==3){
                                        echo "Finance";
                                    }else if($fetch->prpsnm==4){  
                                        echo "New account Opening";
                                    }else if($fetch->prpsnm==5){  
                                        echo "For Unsecured Loan";
                                    }else if($fetch->prpsnm==6){  
                                        echo "DD";
                                    }else if($fetch->prpsnm==7){
                                        echo "FD";   
                                    }else if($fetch->prpsnm==8){  
                                        echo "Vendor";
                                    }else if($fetch->prpsnm==9){
                                        echo "Transporter";
                                    }else if($fetch->prpsnm==10){
                                        echo "Employee";
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <?php 
                        if($fetch->propstyp!='1'){
                            ?>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Other Purpose :</label>
                                    <?php echo $fetch->prpsother; ?>
                                </div>
                            </div>
                        <?php } ?>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Party :</label>
                                <?php 
                                if($fetch->propstyp!='1'){
                                    echo $fetch->prtyother;
                                }else{ 
                                    $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                                    $fthsplr = mysqli_fetch_object($splrqr);
                                    echo $fthsplr->supplier_name;
                                } 
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Organisation :</label>
                                <?php  
                                $orgisatn=$fetch->organisation;
                                if($orgisatn=='' || $orgisatn==0){
                                    echo "NA";
                                }else{
                                    $orgnm=mysqli_query($con,"SELECT * from prj_organisation where `status`='1' and id='$orgisatn'");
                                    $orgdetl=mysqli_fetch_object($orgnm);
                                    echo $orgdetl->organisation;
                                } 
                                ?>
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
                                <?php echo $fetch->noofchq; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Cheque Type:  </label>
                                <?php echo $fetch->chqtyp; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Cheque Description: </label>
                                <?php echo $fetch->descrip; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Status:  </label>
                                <?php 
                                $holdstatus=$fetch->holdstatus;
                                if($holdstatus=='1'){ 
                                    echo 'On Hold'; 
                                }else{ 
                                    $aprv=$fetch->aprvl_status;
                                    if($aprv=='0'){ 
                                        echo 'Raised';
                                    } 
                                    if($aprv=='1'){ 
                                        echo 'Passed';
                                    }
                                    if($aprv=='2'){
                                        echo 'Approved';
                                    } 
                                    if($aprv=='4'){ 
                                        echo 'Cancel';
                                    }
                                    if($aprv=='3'){ 
                                        echo 'Released';
                                    } 
                                    if($aprv=='7'){ 
                                        echo 'Recheck';
                                    }  
                                } 
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Department: </label>
                                <?php
                                $dprtmnt=$fetch->dprtmnt;
                                $splrqr = mysqli_query($con, "SELECT * FROM `hr_department`  where status='1' AND `id`='$dprtmnt'");
                                $fthsplr = mysqli_fetch_object($splrqr);
                                echo $fthsplr->dept_name;
                                ?>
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
                        if($fetch->atach_img !=''){ 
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

                                        $img_file_name = $fetch->atach_img;
                                        $ext = strtolower(pathinfo($img_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                        if (in_array($ext, $supported_img)) {
                                            echo '<div class="form-group mb-0" id="imgDiv">
                                            <img src="images/cheque_requst_attachmt/' . $fetch->atach_img . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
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
                                    <th style="background-color: #85929E;color: white;">Supplier Credit Limit</th>
                                    <th style="background-color: #85929E;color: white;">Supplier Debit/Credit Balance :</th>
                                    <th style="background-color: #85929E;color: white;">Inprocess Amount (Supplier Wise):</th>
                                    <th style="background-color: #85929E;color: white;">Balance (Supplier) :</th>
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
                                            url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/cheque_Reqst/suplr_relateAll_data.php",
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
                                        url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/cheque_Reqst/suplr_relateAll_data.php",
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
                                            url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/cheque_Reqst/get_splrcrlmt_prj.php",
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
                                        url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/cheque_Reqst/suplr_relateAll_data.php",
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
                                        url: "<?php echo SITE_URL; ?>/basic/finance/cheque_Processing/cheque_Reqst/suplr_relateAll_data.php",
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
                            include("cheque_Processing/cheque_Reqst/modelsForDetailsViewPage.php");
                        }
                        ?>
                        <!--------------CHEQUE REQUEST POPUP END-------------------->
                        <div class="col-lg-12">
                            <?php
                            if($fetch->prpsnm==1){ 
                                ?>
                                <table class="table table-bordered">
                                    <tr>
                                        <th style="background-color: #85929E;color: white;">Project :</th>
                                        <th style="background-color: #85929E;color: white;">PO Number:</th>
                                        <th style="background-color: #85929E;color: white;">Amount:</th>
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
                        <!-- input here -->
                        <div class="col-lg-12 col-md-12">
                            <div class="float-left">
                                <h5><b>Cheque Request Approval Status Info:-</b></h5>
                            </div>
                            <table class="table table-bordered">
                                <tr>
                                    <th style="background-color: #85929E;color: white;">Date :</th>
                                    <th style="background-color: #85929E;color: white;">Approval Stage Status :</th>
                                    <th style="background-color: #85929E;color: white;">Approved By:</th>
                                    <th style="background-color: #85929E;color: white;">Message :</th>
                                </tr>
                                <?php                     
                                $sqlquery=mysqli_query($con,"SELECT x.*,y.`fullname` from chq_rqentry_aprvl x,mstr_emp y WHERE x.`chq_rqentry_id`='$id' and y.`id`=x.`aprvr_id` order by x.id desc");
                                //echo "SELECT x.*,y.`fullname` from chq_rqentry_aprvl x,mstr_emp y WHERE x.`chq_rqentry_id`='$id' and y.`id`=x.`aprvr_id` order by id desc";
                                $cnt=mysqli_num_rows($sqlquery);
                                if($cnt>0){
                                    while($data=mysqli_fetch_object($sqlquery)){ 
                                        ?>
                                        <tr>
                                            <td><?php  echo $data->updated_on; ?></td>
                                            <td>
                                                <?php 
                                                if($data->holdonstatus==1){
                                                    echo "On Hold";
                                                }else{
                                                    //if($data->aprvr_stg==4 ){ echo "recheck"; }if($data->aprvr_stg==0 ){ echo "Raised"; } if($data->aprvr_stg==1){ echo "Passed"; } if($data->aprvr_stg==2){ echo "Approved"; } if($data->aprvr_stg==3){ echo "Released"; }

                                                    if($data->aprvr_stg==7 ){ echo "Recheck"; }
                                                    if($data->aprvr_stg==0 ){ echo "Raised"; } 
                                                    if($data->aprvr_stg==1){ echo "Passed"; } 
                                                    if($data->aprvr_stg==2){ echo "Approved"; } 
                                                    if($data->aprvr_stg==3){ echo "Released"; }
                                                    if($data->aprvr_stg==4){ echo "Cancel"; }
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo $data->fullname; ?></td>
                                            <td><?php echo $data->msg; ?></td>
                                            <!-- new -->
                                        </tr>
                                        <?php  
                                    }
                                }else{ 
                                    ?>
                                    <tr>
                                        <th colspan="4"  class="text-center"> No Records Found...</th>
                                    </tr>
                                    <?php 
                                } 
                                ?>
                            </table>
                            <div>
                                <?php
                                $aprvlstg=$fetch->aprvl_status;
                                // --1st stage approval
                                $rr = $dept_headapvl; //department head approval id  

                                // --2nd stage approval 
                                //$finempid = array("1","12","42"); 12-akhilesh sir ,42= babita mam 
                                $finempid = array("1","895"); // kk sir=1 //895-DIKSHA SINGH

                                $finhdid = array("87","20" ,"53");

                                $aprvl_status= '';

                                if ($_SESSION['ERP_SESS_ID'] == $rr) {
                                    $aprvl_status= '0';
                                }else if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {
                                    //$adtn=" AND x.`aprvl_status`= '1' ";
                                    $aprvl_status= '1';
                                }else if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
                                    //$adtn=" AND x.`aprvl_status`= '2' ";
                                    $aprvl_status= '2';
                                }
                                //if(($sessionid==328 && $aprvlstg=='0') || ($sessionid==74 && $aprvlstg=='1') || ($sessionid==216 && $aprvlstg=='2'))
                                if($aprvlstg==$aprvl_status){ 
                                    ?>
                                    <form name="form" method="POST" class="forms-sample">
                                        <div class="float-left">
                                            <h5><b>Update Cheque Request Status:</b></h5>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="ltr_ctg_nm"> Update Status :</label>
                                                    <select class="form-control"  name="apsts" id="apsts">
                                                        <option value="approve">Approve</option>
                                                        <option value="hold">Hold</option>
                                                        <option value="cancel">Cancel</option>
                                                        <?php //if($aprvlstg!='0'){ ?>
                                                        <option value="recheck">Recheck</option>
                                                        <?php //} ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="ltr_ctg_nm"> Add Message :</label>
                                                    <textarea name="msg" id="msg" class="form-control"  rows="1" cols="40"  placeholder=" description of expenses" style="resize:none" required></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <input type="hidden" name="referrer" id="referrer" value=" <?php echo base64_encode($referrer)?>">
                                                    <input type="submit" name="approve" id="submit" value="APPR0VE" class="btn btn-success" style="margin-top:20px">
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                   <?php 
                                } 
                                ?>
                            </div>
                        </div>
                    </div>
                    <!-- /.panel -->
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
                </div>
                <!--// Body Ends Here -->     
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../new_footer.php'); ?>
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

