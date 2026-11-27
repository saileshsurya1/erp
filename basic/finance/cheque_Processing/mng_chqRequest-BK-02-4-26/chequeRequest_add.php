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
        

        $prrecd=mysqli_query($con,"SELECT chquniqnm FROM `chq_rqentry` WHERE  status='1' ORDER BY `id` DESC limit 1");  
        $cntrd=mysqli_num_rows($prrecd);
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

        if($purpose==1){
            $propstyp         = '1';
            $prpsothrnm       = '';
            $prtyothrnm       = '';
            $prtynm           = mysqli_real_escape_string($con , $_POST['party']);
            $subprjct         = '';
            $prjct            = '';
            //$ttl            = mysqli_real_escape_string($con,$_POST['ttl']); subprjct
        }else{
            $propstyp         = '0';
            $prpsothrnm       = mysqli_real_escape_string($con , $_POST['others']);
            $prtyothrnm       = mysqli_real_escape_string($con , $_POST['partyone']);
            $prjct            = mysqli_real_escape_string($con , $_POST['prjct']);
            $subprjct         = mysqli_real_escape_string($con , $_POST['subprjct']);
            $prtynm           = '';
            //$ttl            = '';
        }
        if($_FILES['atach_img']['name'] !='' && !empty($_FILES['atach_img']['name'])){

            $bnkfile = pathinfo($_FILES['atach_img']['name'], PATHINFO_FILENAME); // Returns Filename without extention
            $bnkext = pathinfo($_FILES['atach_img']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
            $atach_img = $bnkfile.'-'.time().'.'.$bnkext;
            move_uploaded_file($_FILES["atach_img"]["tmp_name"], 'cheque_requst_attachmt/'.$atach_img);
        }  else{
            $atach_img="";
        }
        // $datamove=mysqli_query($con,"INSERT INTO `chq_rqentry`(`enteredby`, `entrydate`, `propstyp`, `prpsnm`, `prpsother`, `prtynm`, `prjct`, `prtyother`, `noofchq`, `amount`, `organisation`, `chqtyp`, `descrip`, `dprtmnt`, `chquniqnm`, `aprvl_status`, `holdstatus`, `created_by`, `created_on`, `atach_img`,`status`,`approved_by`, `deparment_id`, `deparment_hed`) VALUES ('$createdby', '$current_date', '$propstyp', '$purpose', '$prpsothrnm', '$prtynm', '$prjct', '$prtyothrnm', '$noofchq', '$amount', '$organisation', '$chqtyp', '$dscrptn', '$dprtmnt', '$chqrfno', '0', '0', '$createdby', '$current_date', '$atach_img', '1', '$approved_by','$deparment_id', '$deparment_hed')");

        $datamove=mysqli_query($con,"INSERT INTO `chq_rqentry`(`enteredby`, `deparment_id`, `deparment_hed`, `entrydate`, `propstyp`, `prpsnm`, `prpsother`, `prtynm`, `prjct`, `subprjct`, `prtyother`, `noofchq`, `amount`, `organisation`,`chqtyp`, `descrip`, `dprtmnt`, `chquniqnm`, `aprvl_status`, `stage_no`,`holdstatus`, `created_by`, `created_on`, `atach_img`, `status`, `approved_by`) VALUES ('$enteredby','$deparment_id','$deparment_hed','$entrydate','$propstyp','$purpose','$prpsothrnm','$prtynm','$prjct','$subprjct','$prtyothrnm','$noofchq','$amount','$organisation','$chqtyp','$descrip','$dprtmnt','$chquniqnm','$aprvl_status','$stage_no','$holdstatus','$sessionid','$current_date','$atach_img','$status','$approved_by')");

        $last_id = mysqli_insert_id($con);
        if($datamove){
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

                        $apnddatamove=mysqli_query($con,"INSERT into `chq_rqentry_apnd`(chq_rqentryid,pono,project,subprjId,totl_po_amnt,total,prj_po_order_pounid) VALUES('$last_id','$po1','$prj1','$subprjId','$totl_po_amnt','$amount','$prj_po_order_pounid')");
                    }
                }
            //$msg="Data Successfully inserted";
            //echo "<script>alert('Data Successfully inserted.');window.location.replace('chequeRequest_List.php');</script>";
            }else{
            //$msg="Data Successfully inserted";
            //echo "<script>alert('Data Successfully inserted.');window.location.replace('chequeRequest_List.php');</script>";
            }
            
            //----history table data insert 
            $histry_msg          = "Cheque No.: $chquniqnm Has Been Added Successfully";
            $remarks             = "Request Raised";
            // $updthistory = mysqli_query($con,"INSERT INTO `chq_rqentry_aprvl`(`chq_rqentry_id`, `aprvr_stg`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$last_id','0','0','$createdby','$dscrptn','$current_date','Request Raised','$ip_address')");
 
            $updthistory = mysqli_query($con,"INSERT INTO `chq_rqentry_aprvl`(`chq_rqentry_id`, `aprvr_stg`, `history_stage_no`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$last_id','$aprvl_status','$stage_no', '$holdstatus', '$sessionid', '$descrip', '$current_date', '$remarks', '$ip_address')");

            //- notification --//
            if($purpose==1){
                $project_id = $_POST['prjnm'];
                $subprj_id  = $_POST['subprjId'];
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
            //-- notification --/
            echo "<script>alert('Data Successfully inserted.');window.location.replace('chequeRequest_List.php');</script>";
        }else{
            $msg="Failed to Insert;";
            echo "Error: " . mysqli_error($con); // Output error for debugging
            echo "<script>alert('Data Failed to Insert.');window.location.replace('chequeRequest_add.php');</script>";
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
            $prjct            = '';
            $subprjct         = '';
            //$ttl            = mysqli_real_escape_string($con,$_POST['ttl']);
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
  
        //-- old  
        //$datamove=mysqli_query($con,"UPDATE chq_rqentry SET organisation='$org' , dprtmnt = '$dprtmnt' , propstyp = '$prpstype',prpsnm='$purpose',prpsother='$prpsothrnm',prtynm='$prtynm',prjct='$prjct', prtyother='$prtyothrnm',amount='$amnt',chqtyp='$chqtyp',descrip='$dscrptn',atach_img='$atach_img',noofchq='$noofchq', deparment_id='$deparment_id', deparment_hed='$deparment_hed',`aprvl_status`='0',`holdstatus`='0',`created_by`='$createdby',`created_on`='$current_date',`status`='1',`approved_by`='$approved_by' WHERE `id`='$id'");
        //--New
        $datamove=mysqli_query($con,"UPDATE `chq_rqentry` SET `enteredby`='$enteredby',`deparment_id`='$deparment_id',`deparment_hed`='$deparment_hed',`entrydate`='$entrydate',`propstyp`='$propstyp',`prpsnm`='$purpose',`prpsother`='$prpsothrnm',`prtynm`='$prtynm',`prjct`='$prjct',`subprjct`='$subprjct',`prtyother`='$prtyothrnm',`noofchq`='$noofchq',`amount`='$amount',`organisation`='$organisation',`chqtyp`='$chqtyp',`descrip`='$descrip',`dprtmnt`='$dprtmnt',`aprvl_status`='$aprvl_status',`holdstatus`='$holdstatus',`created_by`='$sessionid',`created_on`='$current_date',`atach_img`='$atach_img',`status`='$status',`approved_by`='$approved_by' WHERE `id`='$id' ");
  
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
                $project_id = $_POST['prjnm'];
                $subprj_id  = $_POST['subprjId'];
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
                var org = $("#org").val();
                var purpose     = $("#purpose").val();
                var amnt        = $("#amnt").val();
                var chqtyp      = $("#chqtyp").val();
                var others      = $("#others").val();
                var partyone    = $("#partyone").val();
                var dscrptn     = $("#dscrptn").val();
                var party       = $("#party").val();
                var prjct       = $("#prjct").val();
                var subprjct    = $("#subprjct").val();
                var atach_img   = $("#atach_img").val();
                //var prjnm     = $("#prjnm").val();
                //var po        = $("#po").val();
                var isprjnmempty= 0;
                var ispoempty   = 0;
                var totlempty   = 0;
                var noofchq     = $("#noofchq").val();
                var dprtmnt     = $("#dprtmnt").val();
                var totl_chqe_amnt = $("#totl_chqe_amnt").val();
                var totl_chqe_amnt = parseFloat(totl_chqe_amnt);
                var totl_used_amt  = $("#totl_used_amt").val();
                var totl_used_amt  = parseFloat(totl_used_amt);
                var remain_amt     = totl_chqe_amnt-totl_used_amt;
                
                var subprj_Incvalue_SW = $("#subprj_Incvalue_SW").val().trim(); //- "Dr" / "Cr"
                var subprj_Incvalue_SW = parseFloat(subprj_Incvalue_SW);
                
                if (text.includes("Dr")) {
                    total_prjBalance = -subprj_Incvalue_SW;
                }
                // Checking for Blank Fields.
                if( org ==''){
                    $("#orgmsg").html("! Please Select The Organisation For");
                    $("#errororg").show().delay(6000).fadeOut();
                    $('#org').css("border","2px solid red");
                    //alert("Select Organisation");
                    $('#org').focus();
                    return false;
                }else if( purpose ==''){
                    $('#org').css("border","1px solid #D3D3D3");
                    $("#purpsmsg").html("! Please Select The Purpose For");
                    $("#errorpurps").show().delay(6000).fadeOut();
                    $('#purpose').css("border","2px solid #ec1313");
                    //alert("Select Purpose");  
                    $('#purpose').focus();
                    return false;
                }else if( purpose =='1' && party=='' ){
                    $('#purpose').css("border","1px solid #D3D3D3");
                    $("#prtymsg").html("! Please Select The Party Name For");
                    $("#errorprty").show().delay(6000).fadeOut();
                    $('#party').css("border","2px solid #ec1313");
                    //alert("Select Party Name");
                    $('#party').focus();
                    return false;
                }
                //else if( purpose =='1' && party!='' && prjnm==''){
                //   $('#purpose,#party').css("border","1px solid #D3D3D3");
                //   $('#prjnm').css("border","2px solid #ec1313");
                //   alert("Select Project");
                //   $('#prjnm').focus();
                //   return false;
                // }else if( purpose =='1' && party!='' && po==''){
                //   $('#purpose,#party,#prjnm').css("border","1px solid #D3D3D3");
                //   $('#po').css("border","2px solid #ec1313");
                //   alert("Select PO No.");
                //   $('#po').focus();
                //   return false;
                // }
                $(".prjnm").each(function (item) {
                    var po=$(this).parent().parent().find('.po').val();
                    var totl_po_amnt=$(this).parent().parent().find('.totl_po_amnt').val();
                    var prjnm = $(this).val();
                    if(purpose =='1' && party!='' && prjnm==''){
                        $("#tblmsg").html("! Please Select Project");
                        $("#errortbl").show().delay(6000).fadeOut();
                        // $('#prjnm').focus();
                        $(this).focus();
                        isprjnmempty=Number(isprjnmempty+1);
                        return false;
                    }
                    else if(purpose =='1' && party!='' && po==''){
                        $("#tblmsg").html("! Please Select PO No");
                        $("#errortbl").show().delay(6000).fadeOut();
                        $(this).parent().parent().find('.po').focus();
                        ispoempty=Number(ispoempty+1);
                        return false;
                    }

                    else if(purpose =='1' && party!='' && totl_po_amnt=='' ){
                        $("#tblmsg").html("! Please Provide Amount");
                        $("#errortbl").show().delay(6000).fadeOut();
                        // $('#totl_po_amnt').focus();
                        $(this).parent().parent().find('.totl_po_amnt').focus();
                        totlempty=Number(totlempty+1);
                        return false;
                    }
                    else if(purpose =='1' && party!='' && (totl_po_amnt=='' || totl_po_amnt=='0.00' || totl_po_amnt=='0') ){
                        $("#tblmsg").html("Amount 0 Not Allow");
                        $("#errortbl").show().delay(6000).fadeOut();
                        // $('#totl_po_amnt').focus();
                        $(this).parent().parent().find('.totl_po_amnt').focus();
                        totlempty=Number(totlempty+1);
                        return false;
                    }
                
                });
                if(isprjnmempty>0 || ispoempty>0 || totlempty>0){
                    return false;
                }
                else if( purpose !='1' && others=='' ){
                    $('#purpose').css("border","1px solid #D3D3D3");
                    $("#othrmsg").html("! Please Enter Other Purpose Name");
                    $("#errorothr").show().delay(6000).fadeOut();
                    $('#others').css("border","2px solid #ec1313");
                    //alert("Enter Other Purpose Name");  
                    $('#others').focus();
                    return false;
                }else if( purpose !='1' && partyone=='' ){
                    $('#purpose,#others').css("border","1px solid #D3D3D3");
                    $("#ptyonemsg").html("! Please Enter Other Party Name");
                    $("#errorptyone").show().delay(6000).fadeOut();
                    $('#partyone').css("border","2px solid #ec1313");
                    //alert("Enter Other Party Name");  
                    $('#partyone').focus();
                    return false;
                }else if( purpose !='1' && prjct=='' ){
                    $('#purpose,#others,#partyone').css("border","1px solid #D3D3D3");
                    $("#prjctmsg").html("! Please Select Project Name");
                    $("#errorprjct").show().delay(6000).fadeOut();
                    $('#prjct').css("border","2px solid #ec1313");
                    //alert("Enter Other Party Name");  
                    $('#prjct').focus();
                    return false;
                }else if( purpose !='1' && subprjct=='' ){
                    $('#purpose,#others,#partyone,#prjct').css("border","1px solid #D3D3D3");
                    $("#subprjctmsg").html("! Please Select Sub Project Name");
                    $("#errorsubprjct").show().delay(6000).fadeOut();
                    $('#subprjct').css("border","2px solid #ec1313");  
                    $('#subprjct').focus();
                    return false;
                }else if( amnt =='' || amnt =='0'){
                    $('#purpose,#partyone,#po').css("border","1px solid #D3D3D3"); 
                    $("#amntmsg").html("! Please Enter Amount");
                    $("#erroramnt").show().delay(6000).fadeOut();
                    $('#amnt').css("border","2px solid #ec1313");
                    //alert("Enter Amount");  
                    $('#amnt').focus();
                    return false;
                }
                else if(purpose =='1' && amnt > remain_amt) {
                    $("#amnt").val("");
                    //alert("Amount Should be less or equal to Amount This =" +remain_amt);
                    alert("You are request above amount Rs." +totl_chqe_amnt+" Please request less or equal that amount =" +remain_amt);
                    $("#amnt").css("border","1px solid #ec1313");
                    $("#amnt,#totl_chqe_amnt").focus();
                    return false;
                }
                else if( noofchq ==''){
                    $('#purpose,#amnt').css("border","1px solid #D3D3D3");
                    $("#nochqmsg").html("! Please Enter Number of Cheque");
                    $("#errornochq").show().delay(6000).fadeOut();
                    $('#noofchq').css("border","2px solid #ec1313");
                    //alert("Enter Number of Cheque");  
                    $('#noofchq').focus();
                    return false;
                }else if( chqtyp==''){
                    $('#purpose,#amnt,#noofchq').css("border","1px solid #D3D3D3");
                    $("#chqtypmsg").html("! Please Select The Cheque Type For");
                    $("#errorchqtyp").show().delay(6000).fadeOut();
                    $('#chqtyp').css("border","2px solid #ec1313");
                    //alert("Choose Cheque Type");    
                    $('#chqtyp').focus();
                    return false;
                }else if( dprtmnt==''){
                    $('#purpose,#amnt,#chqtyp').css("border","1px solid #D3D3D3");
                    $("#dptmtmsg").html("! Please Select The Department For");
                    $("#errordptmt").show().delay(6000).fadeOut();
                    $('#dprtmnt').css("border","2px solid #ec1313");
                    //alert("Select Department");
                    $('#dprtmnt').focus();
                    return false;
                }
                else if( dscrptn==''){
                    $('#purpose,#dprtmnt,#chqtyp').css("border","1px solid #D3D3D3");
                    $("#dscrptnmsg").html("! Please Enter The Description");
                    $("#errordscrptn").show().delay(6000).fadeOut();
                    $('#dscrptn').css("border","2px solid #ec1313");
                    //alert("Enter Descrption");  
                    $('#dscrptn').focus();
                    return false;
                }else if( atach_img==''){
                    $('#purpose,#dprtmnt,#chqtyp').css("border","1px solid #D3D3D3");
                    $("#atach_imgmsg").html("! Please Provide Attachment");
                    $("#erroratach_img").show().delay(6000).fadeOut();
                    $('#atach_img').css("border","2px solid #ec1313");
                    //alert("Enter Descrption");  
                    $('#atach_img').focus();
                    return false;
                }else{
                    return true;
                }
            })
        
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
                                            <select class="form-control select2" name="prjct" id="prjct" onchange="getSubProjct();">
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
<?php require_once('../../../new_footer.php'); ?>
     
    <script>
        $(document).ready(function () {
            loadmypage();
        });
        function loadmypage(){
            var org = $("#org").val();
            var idpass = $("#idpass").val();
            var party = $("#party").val();
            var purpose = $("#purpose").val(); 
            if(idpass != '' && party != '' && party!="0" && party!='' && purpose=="1" && org != ''){
                $('#orderdtls').load('projectpodata.php?edit_suplr_pty='+party+'&edit_id='+idpass+'&orgnsn='+org).fadeIn('fast');
            }
            // else{
            //     $('#orderdtls').load('projectpodata.php?edit_suplr_pty='+party+'&edit_id='+idpass+'&orgnsn='+org).fadeOut('fast');
            // }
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
