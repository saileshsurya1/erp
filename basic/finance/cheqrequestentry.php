<?php 
  require_once('../auth.php'); 
  require_once('../config.php');
  include_once('../workflownotif.php');
  date_default_timezone_set("Asia/Calcutta"); //- for time zone
?>
<?php 
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
  $createdby =$_SESSION['ERP_SESS_ID'];
  $current_date = date("Y-m-d H:i:s");

  if(isset($_POST['rqstsbmt'])) // Add query
  {
    $purpose =mysqli_real_escape_string($con , $_POST['purpose']);  //purpose column
    $amnt =mysqli_real_escape_string($con , $_POST['amnt']);
    $org =mysqli_real_escape_string($con , $_POST['org']);
    $chqtyp =mysqli_real_escape_string($con , $_POST['chqtyp']);
    $dscrptn =mysqli_real_escape_string($con , $_POST['dscrptn']);
    $noofchq =mysqli_real_escape_string($con , $_POST['noofchq']);  //dprtmnt
    $dprtmnt =mysqli_real_escape_string($con , $_POST['dprtmnt']);
    $deparment_id =mysqli_real_escape_string($con , $_POST['deparment_id']);
    $deparment_hed =mysqli_real_escape_string($con , $_POST['deparment_hed']);
    $approved_by = 0;
    //ref generatn
    $prrecd=mysqli_query($con,"SELECT chquniqnm from `chq_rqentry` where status='1' ORDER BY `id` DESC limit 1");  
    // used for generating refence number

    $cntrd=mysqli_num_rows($prrecd);
      if($cntrd>0)
      {
        $rqnodata=mysqli_fetch_object($prrecd);
        $pr_reqno = $rqnodata->chquniqnm;
        $get=explode("-",$pr_reqno);
        $incr=$get[1]+1;
        $str='CHQREQ-';
        $str.=$incr;
        $chqrfno=$str;
      }
      else{
       $chqrfno='CHQREQ-1';
      }

      if($purpose==1){
        $prpstype='1';
        $prpsothrnm='';
        $prtyothrnm='';
        $prtynm=mysqli_real_escape_string($con , $_POST['party']);
        $prjct='';
        //$ttl=mysqli_real_escape_string($con,$_POST['ttl']);
      }else{
        $prpstype='0';
        $prpsothrnm=mysqli_real_escape_string($con , $_POST['others']);
        $prtyothrnm=mysqli_real_escape_string($con , $_POST['partyone']);
        $prjct=mysqli_real_escape_string($con , $_POST['prjct']);
        $prtynm='';
        //    $ttl='';
      }
      if($_FILES['atach_img']['name'] !='' && !empty($_FILES['atach_img']['name'])){

        $bnkfile = pathinfo($_FILES['atach_img']['name'], PATHINFO_FILENAME); // Returns Filename without extention
        $bnkext = pathinfo($_FILES['atach_img']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
        $atach_img = $bnkfile.'-'.time().'.'.$bnkext;
        move_uploaded_file($_FILES["atach_img"]["tmp_name"], 'images/cheque_requst_attachmt/'.$atach_img);
      }  else{
        $atach_img="";
      }
      //$datamove=mysqli_query($con,"INSERT into chq_rqentry(organisation,enteredby,entrydate,propstyp,prpsnm,prpsother,prtynm,prtyother,amount,chqtyp,descrip,chquniqnm,aprvl_status,holdstatus,created_by,created_on,status,noofchq,dprtmnt) VALUES ('$org','$createdby','$current_date','$prpstype','$purpose','$prpsothrnm','$prtynm','$prtyothrnm','$amnt','$chqtyp','$dscrptn','$chqrfno','0','0','$createdby','$current_date','1','$noofchq','$dprtmnt')");
      $datamove=mysqli_query($con,"INSERT INTO `chq_rqentry`(`enteredby`, `entrydate`, `propstyp`, `prpsnm`, `prpsother`, `prtynm`, `prjct`, `prtyother`, `noofchq`, `amount`, `organisation`, `chqtyp`, `descrip`, `dprtmnt`, `chquniqnm`, `aprvl_status`, `holdstatus`, `created_by`, `created_on`, `atach_img`,`status`,`approved_by`, `deparment_id`, `deparment_hed`) VALUES ('$createdby', '$current_date', '$prpstype', '$purpose', '$prpsothrnm', '$prtynm', '$prjct', '$prtyothrnm', '$noofchq', '$amnt', '$org', '$chqtyp', '$dscrptn', '$dprtmnt', '$chqrfno', '0', '0', '$createdby', '$current_date', '$atach_img', '1', '$approved_by','$deparment_id', '$deparment_hed')");
      $last_id = mysqli_insert_id($con);
      if($datamove){
        if($purpose==1){
          $entity = count($_POST['prjnm']);
          $totalsum=0;
          for($i = 0; $i < $entity; $i++)
          {
            if($_POST['po'][$i]!='' || $_POST['prjnm'][$i]!='')
            {
              $po1=mysqli_real_escape_string($con, $_POST['po'][$i]);   ///   $entity1  
              $prj1=mysqli_real_escape_string($con , $_POST['prjnm'][$i]);
              $totl_po_amnt=mysqli_real_escape_string($con , $_POST['totl_po_amnt'][$i]);
              $prj_po_order_pounid=mysqli_real_escape_string($con , $_POST['prj_po_order_pounid'][$i]);
              $apnddatamove=mysqli_query($con,"INSERT into chq_rqentry_apnd(chq_rqentryid,pono,project,totl_po_amnt,total,prj_po_order_pounid) VALUES('$last_id','$prj_po_order_pounid','$prj1','$totl_po_amnt','$amnt','$po1')");
            }
          }
          //$msg="Data Successfully inserted";
          echo "<script>alert('Data Successfully inserted.');window.location.replace('cheqrequestlist.php');</script>";
        }else{
          //$msg="Data Successfully inserted";
          echo "<script>alert('Data Successfully inserted.');window.location.replace('cheqrequestlist.php');</script>";
        }

        $updthistory = mysqli_query($con,"INSERT INTO `chq_rqentry_aprvl`(`chq_rqentry_id`, `aprvr_stg`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$last_id','0','0','$createdby','$dscrptn','$current_date','Request Raised','$ip_address')");

        $notmsg = "Cheque Request no. ". $chqrfno. " of Rs.". $amnt ."raised by ".$_SESSION['ERP_SESS_FULLNAME'] ." is awaiting for first stage Approval";
        sendWfnotification($con,$notmsg,$last_id,"Cheque Request Entry",$chqrfno,$amnt,$deparment_hed,"finance/cheqrequestlist.php",$createdby);
      }else{
        $msg="Failed to Insert;";
      }
  }
?>
<?php
  if(isset($_POST['updatesbmt'])) // update query
  {
    $id = $_GET['id'];
    $ckhag=mysqli_query($con,"SELECT * FROM chq_rqentry where id='$id'");

    $purpose =mysqli_real_escape_string($con , $_POST['purpose']);      //purpose column
    $amnt =mysqli_real_escape_string($con , $_POST['amnt']);
    $org =mysqli_real_escape_string($con , $_POST['org']);
    $chqtyp =mysqli_real_escape_string($con , $_POST['chqtyp']);
    $dscrptn =mysqli_real_escape_string($con , $_POST['dscrptn']);
    $noofchq =mysqli_real_escape_string($con , $_POST['noofchq']); 
    $dprtmnt =mysqli_real_escape_string($con , $_POST['dprtmnt']);
    $deparment_id =mysqli_real_escape_string($con , $_POST['deparment_id']);
    $deparment_hed =mysqli_real_escape_string($con , $_POST['deparment_hed']);
    $approved_by = 0;
    //ref generatn
    if($purpose==1){
      $prpstype='1';
      $prpsothrnm='';
      $prtyothrnm='';
      $prtynm=mysqli_real_escape_string($con , $_POST['party']);
      $prjct='';
      // $ttl=mysqli_real_escape_string($con,$_POST['ttl']);
    }else{
      $prpstype='0';
      $prpsothrnm=mysqli_real_escape_string($con , $_POST['others']);
      $prtyothrnm=mysqli_real_escape_string($con , $_POST['partyone']);
      $prjct=mysqli_real_escape_string($con , $_POST['prjct']);
      $prtynm='';
      //$ttl='';
    }

    
    if($_POST['existing_img']!='' && $_FILES['atach_img']['name']== FALSE) {
      $atach_img = $_POST['existing_img']; // old value
    }
    else if($_FILES['atach_img']['name'] !='') {
      $bnkfile = pathinfo($_FILES['atach_img']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $bnkext = pathinfo($_FILES['atach_img']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $atach_img = $bnkfile.'-'.time().'.'.$bnkext;
      move_uploaded_file($_FILES["atach_img"]["tmp_name"], 'images/cheque_requst_attachmt/'.$atach_img);
    } else {
      $atach_img='';
    }

    /*$datamove=mysqli_query($con,"UPDATE chq_rqentry SET organisation='$org' , dprtmnt = '$dprtmnt' , propstyp = '$prpstype',prpsnm='$purpose',prpsother='$prpsothrnm',prtynm='$prtynm',prjct='$prjct', prtyother='$prtyothrnm',amount='$amnt',chqtyp='$chqtyp',descrip='$dscrptn',noofchq='$noofchq', deparment_id='$deparment_id', deparment_hed='$deparment_hed' WHERE `id`='$id'");*/
    //-- new 
    $datamove=mysqli_query($con,"UPDATE chq_rqentry SET organisation='$org' , dprtmnt = '$dprtmnt' , propstyp = '$prpstype',prpsnm='$purpose',prpsother='$prpsothrnm',prtynm='$prtynm',prjct='$prjct', prtyother='$prtyothrnm',amount='$amnt',chqtyp='$chqtyp',descrip='$dscrptn',atach_img='$atach_img',noofchq='$noofchq', deparment_id='$deparment_id', deparment_hed='$deparment_hed',`aprvl_status`='0',`holdstatus`='0',`created_by`='$createdby',`created_on`='$current_date',`status`='1',`approved_by`='$approved_by' WHERE `id`='$id'");

    if($datamove){
      $datamove=mysqli_query($con,"DELETE FROM chq_rqentry_apnd WHERE `chq_rqentryid`='$id'");
      if($purpose==1){
        $entity = count($_POST['prjnm']);
        //echo $entity."<br><br><br><br>";
        $totalsum=0;
        for($i = 0; $i < $entity; $i++)
        {
          if($_POST['po'][$i]!='' || $_POST['prjnm'][$i]!='')
          {
            $po1=mysqli_real_escape_string($con, $_POST['po'][$i]);   ///   $entity1
            $prj1=mysqli_real_escape_string($con , $_POST['prjnm'][$i]);
            $totl_po_amnt=mysqli_real_escape_string($con , $_POST['totl_po_amnt'][$i]);
            $prj_po_order_pounid=mysqli_real_escape_string($con , $_POST['prj_po_order_pounid'][$i]);
            $apnddatamove=mysqli_query($con,"INSERT into chq_rqentry_apnd(chq_rqentryid,pono,project,totl_po_amnt,total,prj_po_order_pounid) VALUES('$id','$prj_po_order_pounid','$prj1','$totl_po_amnt','$amnt','$po1')");
          }
        }
        $msg="Data Successfully Updated";
      }else{
        $msg="Data Successfully Updated";
      }

      $updthistory = mysqli_query($con,"INSERT INTO `chq_rqentry_aprvl`(`chq_rqentry_id`, `aprvr_stg`, `holdonstatus`, `aprvr_id`, `msg`, `updated_on`, `remarks`, `ip_address`) VALUES ('$id','0','0','$createdby','$dscrptn','$current_date','Update','$ip_address')");
    }else{
      $msg="Failed to Update";
    }
  }
?>
<?php
  $erpidsession = $_SESSION['ERP_SESS_ID'];
  //$dept_headapvl ='';
  $getdtls = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`='$erpidsession' AND status='1'");
  //while($efetch = mysqli_fetch_object($getdtls)){
  $efetch = mysqli_fetch_object($getdtls);
    $mstr_ref_id = $efetch->mstr_ref_id; 
      // echo "<pre>";
      // echo "print_r($mstr_ref_id)";
    if($mstr_ref_id =='0'){
      $getdpt_id = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `emp_name`='$efetch->id' ");
      while($ftchdpt_id = mysqli_fetch_object($getdpt_id)){
        $department_id = $ftchdpt_id->department_id;

        $getalldtls= mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `department_id`='$department_id' and `hierarchy_level`='1' and `addnl_lst_wrking_dt`='0000-00-00' ");
        
        while($ftchalldtls = mysqli_fetch_object($getalldtls)){
          if($ftchalldtls->ref_id =='0'){
            $getdpthead = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ftchalldtls->emp_name'");
            $ftchdpthead = mysqli_fetch_object($getdpthead);
            $dept_headapvl=$ftchdpthead->id;
          }
          else{
            $getdpthead = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `mstr_ref_id`='$ftchalldtls->ref_id'");
            $ftchdpthead = mysqli_fetch_object($getdpthead);
            $dept_headapvl=$ftchdpthead->id;
          }
        }

      }
      
    }
    else{
      $getdpt_id = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `ref_id`='$efetch->mstr_ref_id' ");
      while($ftchdpt_id = mysqli_fetch_object($getdpt_id)){
        $department_id = $ftchdpt_id->department_id;
        $getalldtls= mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `department_id`='$department_id' and `hierarchy_level`='1' and `addnl_lst_wrking_dt`='0000-00-00' ");
        while($ftchalldtls = mysqli_fetch_object($getalldtls))
        {
          if($ftchalldtls->ref_id =='0')
          {
            $getdpthead = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ftchalldtls->emp_name'");
            $ftchdpthead = mysqli_fetch_object($getdpthead);
            $dept_headapvl=$ftchdpthead->id; echo "<br>";
           // echo  $dept_headapvl;echo "<br>";
          }
          else{
            $getdpthead = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `mstr_ref_id`='$ftchalldtls->ref_id'");
            $ftchdpthead = mysqli_fetch_object($getdpthead);
            $dept_headapvl=$ftchdpthead->id;echo "<br>";
           // echo  $dept_headapvl;echo "<br>";
          }
        }

      }
      
    }
?>
<?php 
  if(isset($_GET['id'])){
  $id=$_GET['id'];
  $query = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `chq_rqentry` x
    LEFT JOIN mstr_emp y ON x.`enteredby`=y.`id` WHERE x.`id`='$id' AND x.`status`='1'");
  $fetch = mysqli_fetch_object($query);
  }  
?>
  <!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php if(isset($_GET['id'])) { echo "Update Cheque Request :"; } else { echo " Add Cheque Request :" ;} ?> : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">    
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="images/favicon.png" />
      <!-- Calendar -->
      <script type="text/javascript" src="../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
      <!-- //Calendar -->
      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" />
      <!-- // Used For Auto Typing Search-->
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>

      <!--Choosen typing select style-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href=
      "https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!--//Clock-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/>

      <!-- select2 -->
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <!-- select2 -->
      <script>
      $(document).ready(function() { 
        startclock ();
      })
      </script>
      <script>
        $(function(){    
          $('#org,#purpose,#chqtyp,#dprtmnt,#party,#prjct').select2();
        });
      </script>
      <script>
      function getcname()
      {

        var org = $("#org").val();
        var party = $("#party").val();
        var purpose = $("#purpose").val();
        // alert("org = "+org);
        if(party != '' && purpose=="1" && org!='')
        { //('dolrexpfrcoltn.php?eid='+idpass+'&ordrno='+ordrno)
          $('#orderdtls').load('ajaxapi/cheq_requset_ajax/projectpodata.php?suplr_pty='+party+'&orgnsn='+org).fadeIn('fast');
        }else
        {
          $('#orderdtls').load('ajaxapi/cheq_requset_ajax/projectpodata.php').fadeOut('fast');
        }
      }
      </script>
      <script type="text/javascript">
        $(document).ready(function(){
          $("#rqstsbmt").click(function()
          { 
            var org = $("#org").val();
            var purpose = $("#purpose").val();
            var amnt = $("#amnt").val();
            var chqtyp = $("#chqtyp").val();
            var others = $("#others").val();
            var partyone = $("#partyone").val();
            var dscrptn =$("#dscrptn").val();
            var party = $("#party").val();
            var prjct = $("#prjct").val();
            var atach_img = $("#atach_img").val();
            //var prjnm = $("#prjnm").val();
            //var po = $("#po").val();
            var isprjnmempty =0;
            var ispoempty = 0;
            var totlempty = 0;
            var noofchq = $("#noofchq").val();
            var dprtmnt = $("#dprtmnt").val();
            var totl_chqe_amnt = $("#totl_chqe_amnt").val();
            var totl_chqe_amnt = parseFloat(totl_chqe_amnt);
            var totl_used_amt = $("#totl_used_amt").val();
            var totl_used_amt = parseFloat(totl_used_amt);
            var remain_amt = totl_chqe_amnt-totl_used_amt;
            // Checking for Blank Fields.
            /*$('#purpose').css("border","1px solid #D3D3D3");
            $('#amnt').css("border","2px solid #ec1313");*/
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
              $("#dscrptnmsg").html("! Please Select The Department For");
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

      <script>
        $(document).ready(function () {
          /*$('#party').selectize({
            sortField: 'text'
          });*/
        });
      </script>
      <script type="text/javascript">
        $(function(){
          $("#purpose").change(function(){
            if($(this).val() != 1){
              $("#prtwo").hide();
              $("#prone").show();//prone
              $("#prthree").show();//prthree
              $("#otr").show();
              $("#prtybox").show();
              $('#orderdtls').load('ajaxapi/cheq_requset_ajax/projectpodata.php').fadeOut('fast');
            }else{
              $("#otr").hide();
              $("#prone").hide();
              $("#prthree").hide();
              $("#prtwo").show();   //prorgnl
              $("#prtybox").show();
            }
          });

          $("#org").change(function(){
            if ($(this).val() == ''){
              $("#prtwo").hide();
              $("#prone").hide();//prone
              $("#otr").hide();
              $("#prtybox").hide();
              $('#orderdtls').load('ajaxapi/cheq_requset_ajax/projectpodata.php').fadeOut('fast');
            }
          });
        });
      </script>
      <script>
        // function getrequestvalue(){
        //   var purpose = $("#purpose").val();
        //   var ttleamnt = $("#ttleamnt").val();
        //   var amnt = $("#amnt").val();
        //   if(purpose =='1' && Number(amnt) > Number(ttleamnt)) {
        //     $("#amnt").val("");
        //     alert("Amount Should be less or equal to Amount This =" +ttleamnt);
        //     $("#amnt").css("border","1px solid #ec1313");
        //     $("#amnt").focus();
        //   }
        // }
      </script>
    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">               
           <?php require_once('../header.php'); // include Header Portion ?>               
           <?php require_once('../menu.php'); // include Menu Portion ?> 
        </nav>
        <div id="page-wrapper">
        <section class="top-sec">
          <div class="row">
             <div class="col-lg-12 col-md-12">
                <h4 class="page-header alert-success p-3"><?php if(isset($_GET['id'])) { echo "Update Cheque Request :"; } else { echo "Add Cheque Request :";  } ?></h4>
                <?php if(isset($_GET['id'])) { ?>
                <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while updating Cheque Request.</span><br>
                <?php }else { ?>
                <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while entering Cheque Request.</span><br>
                <?php } ?>
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
             </div>
          </div>
          <div class="row">
            <div class="col-lg-10">
               <h4 class="float-left"><b>Cheque Info:</b></h4>
            </div>
            <div class="col-lg-2">
               <div class="float-right">
                  <?php if(isset($msg)) { ?>
                  <a href="cheqrequestlist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                  <?php }else { ?>
                  <a onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                  <?php } ?>
                </div>
            </div>
          </div>
          <div class="row">
            <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
                  <input type="hidden" name="idpass" id="idpass" value="<?php if(isset($_GET['id'])) { echo $fetch->id; } ?>" >
                  <div class="col-lg-12">
                     <?php 
                        $enteredid=$_SESSION['ERP_SESS_ID'];
                        $enteredby=$_SESSION['ERP_SESS_FULLNAME'];
                        $dt = date('d-m-y');
                        ?>
                     <!----------GET department head and department Id open------------->
                     <input type="hidden" name="deparment_id" id="deparment_id" value="<?php echo $department_id ; ?>" >
                     <input type="hidden" name="deparment_hed" id="deparment_hed" value="<?php echo $dept_headapvl; ?>" >  
                     <!----------GET department head and department Id CLOSE------------->
                     <div class="col-lg-4">
                        <div class="form-group">
                           <label for="enteredby">Entered By :</label>
                           <input type="text" class="form-control" name="enteredby" id="enteredby" value="<?php if(isset($_GET['id'])){ echo $fetch->fullname; }else{ echo $enteredby; } ?>"  readonly>
                           <input type="hidden" class="form-control" name="enteredby" id="enteredby" value="<?php  echo $enteredid ; ?>"  readonly>             
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="form-group">
                           <label for="dt"> Date :</label>
                           <?php  if(isset($_GET['id'])) {?>
                           <input type="text" class="form-control" name="dt" id="dt" value="<?php echo $fetch->entrydate; ?>"  readonly>
                           <?php }else { ?>
                           <input type="text" class="form-control" name="dt" id="dt" value="<?php echo  $dt; ?>"  readonly>
                           <?php } ?>                               
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="form-group">
                           <label for="org">Organisation :</label>
                           <select name="org" id="org" class="form-control" onchange="getcname()">
                              <?php
                                 if(isset($_GET['id'])){
                                   $orgisatn=$fetch->organisation;
                                     if($orgisatn!='' || $orgisatn!=0){
                                       $orgnm=mysqli_query($con,"SELECT * FROM prj_organisation WHERE `status`='1' and id='$orgisatn'");
                                       $orgdetl=mysqli_fetch_object($orgnm);
                                       echo "<option value='".$orgdetl->id."'>".$orgdetl->organisation."</option>";
                                     }else{
                                       echo "<option value=''>NA</option>";
                                     }
                                   } ?>
                              <option value="">---Select Organisation---</option>
                              <?php
                                 $sqs = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status='1'") or die(mysqli_error($con));
                                 while($rsm = mysqli_fetch_array($sqs))
                                 {
                                   $idds = $rsm['id'];
                                   $organisation = $rsm['organisation'];
                                   ?>
                              <option value="<?php echo $idds; ?>"><?php echo $organisation; ?></option>
                              <?php
                                 }
                                 ?>
                           </select>
                        </div>
                        <div class="col-md-12" id="errororg" style="display:none;" align="center">
                           <strong style="color:red;font-size: 14px;" id="orgmsg"></strong>  
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-12">
                  <div class="col-lg-4">
                     <div class="form-group">
                        <label for="ltr_ctg_nm">Purpose :</label>
                        <select id="purpose" name="purpose" class="form-control">
                           <?php  
                              if(isset($_GET['id'])) 
                              { 
                                if($fetch->propstyp=='1') {
                                  echo "<option value='1'>SUPPLY</option>";
                                }else{
                                  if($fetch->prpsnm=='0') {
                                    echo "<option value='0'>OTHERS(SPECIFY DETAILS)</option>";
                                  }else if($fetch->prpsnm=='2'){  
                                    echo "<option value='2'>Insurance</option>";
                                  }else if($fetch->prpsnm=='3'){  
                                    echo "<option value='3'>Finance</option>";                       
                                  }else if($fetch->prpsnm=='4'){  
                                    echo "<option value='4'>New account Opening</option>";                       
                                  }else if($fetch->prpsnm=='5'){  
                                    echo "<option value='5'>For Unsecured Loan</option>";                     
                                  }else if($fetch->prpsnm=='6'){  
                                    echo "<option value='6'>DD</option>";                       
                                  }else if($fetch->prpsnm=='7'){  
                                    echo "<option value='7'>FD</option>";                       
                                  }else if($fetch->prpsnm=='8'){  
                                    echo "<option value='8'>Vendor</option>";                       
                                  }else if($fetch->prpsnm=='9'){  
                                    echo "<option value='9'>Transporter</option>";                       
                                  }else if($fetch->prpsnm=='10'){ 
                                    echo "<option value='10'>Employee</option>";                      
                                  }                        
                                }
                              } ?>
                           <option value="">--Select Purpose--</option>
                           <option value="1">SUPPLY</option>
                           <option value="2">Insurance</option>
                           <option value="3">Finance</option>
                           <option value="4">New account Opening</option>
                           <option value="5">For Unsecured Loan</option>
                           <option value="6">DD</option>
                           <option value="7">FD</option>
                           <option value="8">Vendor</option>
                           <option value="9">Transporter</option>
                           <option value="10">Employee</option>
                           <option value="0">OTHERS(SPECIFY DETAILS)</option>
                        </select>
                     </div>
                     <div class="col-md-12" id="errorpurps" style="display:none;" align="center">
                        <strong style="color:red;font-size: 14px;" id="purpsmsg"></strong> 
                     </div>
                  </div>
                  <?php  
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
                        <strong style="color:red;font-size: 14px;" id="othrmsg"></strong> 
                     </div>
                  </div>
                  <?php  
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
                              <strong style="color:red;font-size: 14px;" id="ptyonemsg"></strong> 
                           </div>
                        </div>
            
                  <?php  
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
                        <select class="form-control" name="prjct" id="prjct">
                          <?php
                            if(isset($_GET['id'])){
                            $prjct=$fetch->prjct;
                            if($prjct!='' || $prjct!=0){
                            $prjnm=mysqli_query($con,"SELECT * FROM prj_project WHERE id='$prjct'");
                            $prjdetl=mysqli_fetch_object($prjnm);
                            echo "<option value='".$prjdetl->id."'>".$prjdetl->pname."</option>";
                            }else{
                            echo "<option value=''>NA</option>";
                            }
                            } ?>
                            <option value="">---Select Project---</option>
                            <?php
                            $sqs = mysqli_query($con,"SELECT `id`,`pname` FROM `prj_project`") or die(mysqli_error($con));
                            while($rsm = mysqli_fetch_array($sqs))
                            {
                            $idds = $rsm['id'];
                            $pname = $rsm['pname'];
                            ?>
                            <option value="<?php echo $idds; ?>"><?php echo $pname; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                      </div>
                      <div class="col-md-12" id="errorprjct" style="display:none;" align="center">
                        <strong style="color:red;font-size: 14px;" id="prjctmsg"></strong> 
                      </div>
                    </div>
                        <?php  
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
                                    <select id="party" name="party" class="form-control"  onchange="getcname()">
                                       <?php
                                          if(isset($_GET['id'])) {
                                            if($fetch->propstyp!='0'){
                                              $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                                              $fthsplr = mysqli_fetch_object($splrqr);
                                              echo "<option value='".$fetch->prtynm."'>".$fthsplr->supplier_name."</option>";
                                            }
                                          } ?>
                                       <option value="">--- Supplier Name ---</option>
                                       <?php
                                          $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' ORDER BY `supplier_name` ASC");
                                          while ($fthsplr = mysqli_fetch_object($splrqr)){
                                            echo "<option value='".$fthsplr->id."'>".$fthsplr->supplier_name."</option>";
                                          } ?>
                                    </select>
                                 </div>
                                 <div class="col-md-12" id="errorprty" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="prtymsg"></strong>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12 col-md-12 col-sm-12" id="orderdtls">
                           </div>
                           <div class="col-md-12" id="errortbl" style="display:none;">
                              <center><strong style="color:red;font-size: 14px;" id="tblmsg"></strong></center>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="prfee">Amount :</label>
                                    <div class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="number" step="0.01" name="amnt" id="amnt" class="form-control amntnum" placeholder="9699.99" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $fetch->amount; } ?>">
                                    </div>
                                    <div class="col-md-12" id="erroramnt" style="display:none;" align="center">
                                       <strong style="color:red;font-size: 14px;" id="amntmsg"></strong> 
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="prfee">Number of Cheques :</label>
                                    <input type="text" name="noofchq" id="noofchq" class="form-control" value="<?php if(isset($_GET['id'])) { echo $fetch->noofchq; } ?>"  onkeypress="return event.charCode >= 48 && event.charCode <= 57" placeholder="Mention Number of Cheques Here" maxlength='3' autocomplete="off">
                                 </div>
                                 <div class="col-md-12" id="errornochq" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="nochqmsg"></strong> 
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="ltr_ctg_nm">Cheque Type :</label>
                                    <select class="form-control" name="chqtyp" id="chqtyp">
                                       <?php if(isset($_GET['id'])) { 
                                          echo "<option value='".$fetch->chqtyp."' selected>". $fetch->chqtyp."</option>";
                                          } ?>
                                       <option value="">--Choose Type of Cheques--</option>
                                       <option value="Security Deposit">Security Deposit</option>
                                       <option value="Current Cheque">Current Cheque</option>
                                       <option value="PDC Cheque">PDC Cheque</option>
                                    </select>
                                 </div>
                                 <div class="col-md-12" id="errorchqtyp" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="chqtypmsg"></strong>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-12">
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="ltr_ctg_nm">DEPARTMENT :</label>
                                    <select id="dprtmnt" name="dprtmnt" class="form-control">
                                    <?php
                                       if(isset($_GET['id'])){
                                         $splrqr = mysqli_query($con, "SELECT * FROM `hr_department`  where status='1' AND `id`='$fetch->dprtmnt'");
                                         $fthsplr = mysqli_fetch_object($splrqr);
                                           echo "<option value='".$fetch->dprtmnt."'>".$fthsplr->dept_name."</option>";
                                       }
                                       
                                       $deptmntqry=mysqli_query($con,"SELECT * FROM `hr_department`  where status='1'");
                                       $deptcnt=mysqli_num_rows($deptmntqry);
                                       if($deptcnt>1)
                                       {
                                         echo "<option value=''>--Select Department--</option>";
                                         while($data=mysqli_fetch_object($deptmntqry))
                                         {
                                          echo "<option value='".$data->id."'>".$data->dept_name."</option>";  
                                         }
                                       }else{
                                         echo "<option>No Records Found</option>";
                                       } ?>
                                    </select>
                                 </div>
                                 <div class="col-md-12" id="errordptmt" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="dptmtmsg"></strong>
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                 <div class="form-group">
                                    <label for="leaversn">Description</label>
                                    <textarea name="dscrptn" id="dscrptn" class="form-control" rows="4" placeholder="Mention Details Here..." style="resize: none;"><?php if(isset($_GET['id'])){ echo $fetch->descrip; } ?></textarea>
                                 </div>
                                 <div class="col-md-12" id="errordscrptn" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 14px;" id="dscrptnmsg"></strong> 
                                 </div>
                              </div>
                              <div class="col-lg-4">
                                <div class="form-group">
                                  <label for="img_attch">Attachment</label>
                                    <?php 
                                    if(isset($_GET['id'])){ 
                                      ?>
                                        <div>
                                          <a href="images/cheque_requst_attachmt/<?php echo $fetch->atach_img; ?>" download>
                                            <?php echo $fetch->atach_img; ?>
                                          </a>
                                        </div>
                                        <input type="hidden" name="existing_img" value="<?php echo $fetch->atach_img; ?>">
                                      <?php 
                                    } 
                                    ?>
                                    <input type="file" name="atach_img" id="<?php if(isset($_GET['id'])){ echo "existing_img"; } else { echo "atach_img";} ?>" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png">
                                    <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>
                                </div>
                                <div class="col-md-12" id="erroratach_img" style="display:none;" align="center">
                                  <strong style="color:red;font-size: 14px;" id="atach_imgmsg"></strong>
                                </div>
                              </div>
                           </div>
                           <!-- /.col-lg-12 --> <!-- <?php //if(isset($msg)) { echo $msg; } ?> -->
             
               <div class="col-lg-12">
               <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "rqstsbmt"; } ?>" id="rqstsbmt" value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "INSERT"; } ?>" class="btn btn-success mr-2 mb-2" style="float:right;">
               </div>          
            </form>
          </div>
        </section>
      </div>
        <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
      </div>
      <script>
        $(document).ready(function () {
            loadmypage();
          });
        function loadmypage()
        {
          var org = $("#org").val();
          var idpass = $("#idpass").val();
          var party = $("#party").val();
          var purpose = $("#purpose").val(); 
          if(idpass != '' && party != '' && party!="0" && party!='' && purpose=="1" && org != '')
          {
            $('#orderdtls').load('ajaxapi/cheq_requset_ajax/projectpodata.php?edit_suplr_pty='+party+'&edit_id='+idpass+'&orgnsn='+org).fadeIn('fast');
          }
          else
          {
            $('#orderdtls').load('ajaxapi/cheq_requset_ajax/projectpodata.php?edit_suplr_pty='+party+'&edit_id='+idpass).fadeOut('fast');
          }
        } //  +'&odrno='+odrno+'&coltn='+coltn
      </script>
      <!-- <script>
        $(function(){    
        $("#org").chosen();
        $("#purpose").chosen();
        $("#chqtyp").chosen();
        
        $("#dprtmnt").chosen();
        });
      </script> -->
      
      <script type="text/javascript">
        $('.amntnum').keypress(function(event) {
          if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event.which > 57)) {
            event.preventDefault();
          }
        });
      </script>

      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
    </body>
  </html>