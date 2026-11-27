<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<!--  ORIGINAL JOURNAL ENTRY FILE -->
<?php

  if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
    $ip = $_SERVER['HTTP_CLIENT_IP'];
  } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
  } else {
    $ip = $_SERVER['REMOTE_ADDR'];
  }
  $ipaddr = $ip;
  $emptyp=mysqli_query($con,"SELECT * from `mstr_emp_type` where status='1' and emp_id='$empnm'");
  $getdata=mysqli_fetch_object($emptyp);
  $emp_type=$getdata->emp_type;
?>
<?php
if(isset($_POST['rqstsbmt'])) // Add query      
{  
  $enteredby =$_SESSION['ERP_SESS_ID']; // $_SESSION['ERP_SESS_ID'];
  $created_on = date('Y-m-d H:i:s');
  $entbyempcod =mysqli_real_escape_string($con , $_POST['entbyempcod']);
 // $rqno = 'XYZ';
  if($entbyempcod=='NA')
  {
    $entbyempcod=0;
  }
  $dt =mysqli_real_escape_string($con , $_POST['dt']);
  $dt =date('Y-m-d',strtotime($dt));
  $empnm =mysqli_real_escape_string($con , $_POST['empnm']); // Used only for map the data to whom the task given. empnm
  $empcode =mysqli_real_escape_string($con , $_POST['empcode']); 
  if($empcode=='NA')
  {
    $empcode=0;
  }
  $projectnm = mysqli_real_escape_string($con , $_POST['projectnm']);
  $subproject =mysqli_real_escape_string($con , $_POST['subproject']);
  $bmsnm =mysqli_real_escape_string($con , $_POST['bmsnm']);
  $total_amount=mysqli_real_escape_string($con , $_POST['total_amount']);
  $current_date = date("Y-m-d H:i:s");
  $prrecd=mysqli_query($con,"SELECT ref_no FROM `exp_journal_entry` WHERE status='1' ORDER BY `id` DESC LIMIT 1");  // used for generating refence number
  $cntrd= ($prrecd);
  if($cntrd>0)
  {
    $rqnodata=mysqli_fetch_object($prrecd);
    $pr_reqno = $rqnodata->ref_no;
    $get=explode("-",$pr_reqno);
    $incr=$get[1]+1;
    $str='Exp-';
    $str.=$incr;
    $refno=$str;
  }
  else{
   $refno='Exp-1';
  }
 $emptyp=mysqli_query($con,"SELECT * from `mstr_emp_type` where status='1' and emp_id='$empnm'");
 $getdata=mysqli_fetch_object($emptyp);
 $emp_type=$getdata->emp_type;
 $prj_co=$getdata->prj_co;
 $dept_head=$getdata->dept_head;
 if($prj_co==0){
  $apprvl_stg=2;
  $frstapprvr = $dept_head;
 // echo "$apprvl_stg";
 }else{
  $apprvl_stg=1;
  $frstapprvr = $prj_co;
 // echo "$apprvl_stg";
 }
   $mssg = mysqli_real_escape_string($con , $_POST['mssg']);
   //$shtno = mysqli_real_escape_string($con , $_POST['shtno']);
   $org = mysqli_real_escape_string($con , $_POST['org']);   
   
   $datamove=mysqli_query($con,"INSERT INTO exp_journal_entry(ref_no,entered_by,entered_by_empcode,employee_name,enteredfor_empcode,project,subproject,billing_milestone,total_amount,dt,apprvl_stg,created_by,created_on,organisation,msg,is_new) VALUES ('$refno','$enteredby','$entbyempcod','$empnm','$empcode','$projectnm','$subproject','$bmsnm','$total_amount','$dt','$apprvl_stg','$enteredby','$current_date','$org','$mssg', 1)");
    $resultlast_id = mysqli_query($con,"SELECT MAX(`id`) AS lastid FROM `exp_journal_entry`");
    $fetchlast_id = mysqli_fetch_object($resultlast_id);
    $last_id = $fetchlast_id->lastid;
 
	$datamove1 = mysqli_query($con,"INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$last_id','$emp_type','$mssg','$ipaddr', 0, 'Raised', '$enteredby','$created_on')");
    //$datamove1=mysqli_query($con,"INSERT INTO exp_journal_approval (journal_id) VALUES ('$last_id')");
    
    $status_type = "Added";
    $notmsg = "Expense no. ". $refno. " of Rs.". $total_amount ." ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
    
    sendWfnotification($con,$notmsg,$last_id,"Journal Entry",$refno,$total_amount,$frstapprvr,"expense/panel/journalrequest.php",$enteredby);
    $expquery=mysqli_query($con,"SELECT * FROM `exp_journal_entry` WHERE `id`='$last_id' AND status='1'");
    $dataexpquery=mysqli_fetch_object($expquery);
    $exp_id=$dataexpquery->id;
    $ref_no=$dataexpquery->ref_no;
    if($datamove)
    {
      $expres = count($_POST['expres']);
      $amount = count($_POST['amount']);
      for($i = 0; $i < $amount; $i++)
      { 
        $cnt = $i+1;
        $exp_dt=mysqli_real_escape_string($con, $_POST['exp_dt'][$i]);
        $expresdt=mysqli_real_escape_string($con, $_POST['expresdt'][$i]);
        $expres1 =mysqli_real_escape_string($con, $_POST['expres'][$i]);
        $amount1=mysqli_real_escape_string($con, $_POST['amount'][$i]);
        $remark=mysqli_real_escape_string($con, $_POST['remark'][$i]);
        $imageno= mysqli_real_escape_string($con, $_POST['attchno'][$i]);
        //Image upload   ##########      ######
        if($expresdt==0){
          $particular=$expres1;
        }else{
          $particular=$expresdt;
        }
        $appendentry=mysqli_query($con,"INSERT INTO exp_journal_expenditure(`journal_id`,`amount`,`expense_reasons`,`expense_reasons_subgroup`,`attachment`,`exp_dt`,`remark`) VALUES ('$exp_id','$amount1','$expres1','$expresdt','','$exp_dt','$remark')");
        $explast_id = mysqli_insert_id($con);
        $appendentry=mysqli_query($con,"INSERT INTO exp_journal_expenditure_orginal(`journal_id`,`amount`,`expense_reasons`,`expense_reasons_subgroup`,`attachment`,`exp_dt`,`remark`,`created_by`) VALUES ('$exp_id','$amount1','$expres1','$expresdt','','$exp_dt','$remark','$enteredby')");

        $resultinslast_id = mysqli_query($con,"SELECT MAX(`id`) AS lastid FROM `exp_journal_expenditure_orginal`");
        $fetchlast_idexp = mysqli_fetch_object($resultinslast_id);
        $lastins_id = $fetchlast_idexp->lastid;

        $countimg = count($_FILES['attach']['name']);
        for($j = 0; $j < $imageno; $j++)
        {
         $shortnm=$_FILES['attach'.$cnt]['name'][$j];
          if($shortnm!=''){
            $tmpFilePath = $_FILES['attach'.$cnt]['tmp_name'][$j];
            $shortname = date('dmYHis').'-'.$_FILES['attach'.$cnt]['name'][$j];
            $filePath = "uploads/exp_journal/".date('dmYHis').'-'.$_FILES['attach'.$cnt]['name'][$j];
            move_uploaded_file($tmpFilePath, $filePath);
          }else{
            $shortname='';
          }
          $appendentry=mysqli_query($con,"INSERT INTO exp_journal_attachment(`journal_id`,`expenditure_id`,`attachment`) VALUES ('$exp_id','$explast_id','$shortname')");
         $appendentry1=mysqli_query($con,"INSERT INTO exp_journal_attachment(`journal_id`,`expenditure_id`,`attachment`) VALUES ('$exp_id','$lastins_id','$shortname')");
         //echo "INSERT INTO exp_journal_expenditure_orginal(`journal_id`,`lastins_id`,`attachment`) VALUES ('$exp_id','$explast_id','$shortname')";
        }
      }
      $msg="Journal expense added with Reference Number $ref_no";
    }else{
      $msg="Journal expense failed to add ";
    }
  }
?>
<?php
  if(isset($_POST['updatesbmt'])) // update query    
  {
    $id = $_GET['id']; 
    $result = mysqli_query($con,"SELECT `id`,`apprvl_stg`,`finl_aprvl`,`is_new` FROM `exp_journal_entry` WHERE `status`='1' AND `id`='$id'");
    $fetch = mysqli_fetch_object($result);
     
      $enteredby =$_SESSION['ERP_SESS_ID']; // $_SESSION['ERP_SESS_ID'];
      $projectnm = mysqli_real_escape_string($con , $_POST['projectnm']);
      $subproject =mysqli_real_escape_string($con , $_POST['subproject']);
      $bmsnm =mysqli_real_escape_string($con , $_POST['bmsnm']);
      $total_amount=mysqli_real_escape_string($con , $_POST['total_amount']);
      $empnm =mysqli_real_escape_string($con , $_POST['empnm']);
      $mssg = mysqli_real_escape_string($con , $_POST['mssg']);
      $org = mysqli_real_escape_string($con , $_POST['org']);
      $dt = mysqli_real_escape_string($con , $_POST['dt']);
      $dt = date('Y-m-d',strtotime($dt));
      $emptyp=mysqli_query($con,"SELECT * from `mstr_emp_type` where status='1' and emp_id='$empnm'");
      $getdata=mysqli_fetch_object($emptyp);
      $emp_type=$getdata->emp_type;
      $prj_co=$getdata->prj_co;
      $dept_head=$getdata->dept_head;
      if($prj_co==0){
        $apprvl_stg=2;
        $frstapprvr = $dept_head;
      }else{
        $apprvl_stg=1;
        $frstapprvr = $prj_co;
      }
    $datamove=mysqli_query($con,"UPDATE exp_journal_entry SET `dt`='$dt', `project` = '$projectnm', `subproject` = '$subproject ', `billing_milestone` = '$bmsnm' ,`total_amount` = '$total_amount', organisation='$org' , msg='$mssg', finl_aprvl='0' WHERE `id`='$id'");
    if($datamove)
    {
      $sqlmove=mysqli_query($con,"SELECT * FROM exp_journal_entry WHERE `id`='$id' and status='1'"); 
      $expenseid=mysqli_fetch_object($sqlmove);
      $apprvl_stg=$expenseid->apprvl_stg;
      $entered_by=$expenseid->entered_by;
      $created_on=$expenseid->created_on;
      $delquery=mysqli_query($con,"DELETE FROM `exp_journal_expenditure` WHERE `journal_id`='$expenseid->id'");  
      $appendentry=mysqli_query($con,"DELETE FROM `exp_journal_expenditure_orginal` WHERE `journal_id`='$expenseid->id'");
      if($delquery)
      {
      $expres = count($_POST['expres']);
      $amount = count($_POST['amount']);

      $request = $_POST['exp_id'];
      for($i = 0; $i < $amount; $i++)
      {     
        $cnt = $i+1;
        $exp_id1=mysqli_real_escape_string($con, $_POST['exp_id'][$i]);
        $exp_dt1=mysqli_real_escape_string($con, $_POST['exp_dt'][$i]);
        $expresdt1=mysqli_real_escape_string($con, $_POST['expresdt'][$i]);
        $expres1 =  mysqli_real_escape_string($con, $_POST['expres'][$i]);
        $amount1=  mysqli_real_escape_string($con, $_POST['amount'][$i]);
        $remark1=mysqli_real_escape_string($con, $_POST['remark'][$i]);
        $imageno= mysqli_real_escape_string($con, $_POST['attchno'][$i]);
        $imgcnt= $_FILES['attach'.$cnt]['name'];
        //image upload   ##################

        $delimiter = '/';
        $words = explode($delimiter, $exp_id1);
         
          $appendentry=mysqli_query($con,"INSERT into exp_journal_expenditure(`journal_id`,`amount`,`expense_reasons`,`expense_reasons_subgroup`,`exp_dt`,`remark`) values ('$expenseid->id','$amount1','$expres1','$expresdt1','$exp_dt1','$remark1')");
          $explast_id = mysqli_insert_id($con);
          $appendentry=mysqli_query($con,"INSERT into exp_journal_expenditure_orginal(`journal_id`,`amount`,`expense_reasons`,`expense_reasons_subgroup`,`exp_dt`,`remark`,`created_by`) values ('$expenseid->id','$amount1','$expres1','$expresdt1','$exp_dt1','$remark1','$enteredby')");
          $resultinslast_id = mysqli_query($con,"SELECT MAX(`id`) AS lastid FROM `exp_journal_expenditure_orginal`");
          $fetchlast_idexp = mysqli_fetch_object($resultinslast_id);
          $lastins_id = $fetchlast_idexp->lastid;

          $countimg = count($_FILES['attach']['name']);
          $delimiter = ',';
          $words = explode($delimiter, $exp_id1);
          if ($exp_id1!="") {
            foreach ($words as $word) {
              $appendentry=mysqli_query($con,"INSERT INTO exp_journal_attachment(`journal_id`,`expenditure_id`,`attachment`) VALUES ('$id','$explast_id','$word')");
              $appendentry=mysqli_query($con,"INSERT INTO exp_journal_attachment(`journal_id`,`expenditure_id`,`attachment`) VALUES ('$id','$lastins_id','$word')");
            }
          }
            //echo $value;
           
            for($j = 0; $j < $imageno; $j++)
            {
              $shortnm=$_FILES['attach'.$cnt]['name'][$j];
               if($shortnm!=''){
                $tmpFilePath = $_FILES['attach'.$cnt]['tmp_name'][$j];
                $shortname = date('dmYHis').'-'.$_FILES['attach'.$cnt]['name'][$j];
                $filePath = "uploads/exp_journal/".date('dmYHis').'-'.$_FILES['attach'.$cnt]['name'][$j];
                move_uploaded_file($tmpFilePath, $filePath);
              }else{
                $shortname='';
              }
              //echo $shortname;
              $appendentry=mysqli_query($con,"INSERT INTO exp_journal_attachment(`journal_id`,`expenditure_id`,`attachment`) VALUES('$id','$explast_id','$shortname')");
              $appendentry1=mysqli_query($con,"INSERT INTO exp_journal_attachment(`journal_id`,`expenditure_id`,`attachment`) VALUES ('$id','$lastins_id','$shortname')");
             // echo "INSERT INTO  exp_journal_attachment(`journal_id`,`expenditure_id`,`attachment`) VALUES ('$id','$explast_id','$0')";
            }
        if($expresdt1==0){
          $particular=$expres1;
        }else{
          $particular=$expresdt1;
        }
        if ($fetch->finl_aprvl=="3") {
			if($fetch->is_new=="1"){
			$datamove1 = mysqli_query($con,"INSERT INTO `exp_journal_approval_new` (jrnl_id,emp_type,aprvl_msg,aprvl_ip,aprvl_stg,action,aprvl_id,created_on) VALUES ('$id','$emp_type','$mssg','$ipaddr', 0, 'Raised', '$enteredby','$created_on')");
			}
          $status_type = "Modified";
          $notmsg = "Rechecked Expense no. ". $expenseid->ref_no. " of Rs.". $total_amount ." ".$status_type ." By ".$_SESSION['ERP_SESS_FULLNAME'];
          sendWfnotification($con,$notmsg,$id,"Journal Entry",$expenseid->ref_no,$total_amount,$frstapprvr,"expense/panel/journalrequest.php",$enteredby);
        }
      }
      $msg="Journal expense updated with Reference Number $expenseid->ref_no";
      }else
      {
        $msg="Payment request failed Successfully....!!!";
      }
    
    }else{
      $alertmsg="Journal expense already approved it can't be updated....!!!";
      echo '<script>alert("'.$alertmsg.'");</script>';
    } 
  }
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Journal Expense :"; } ?> : Suryam Group </title>
      <!-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">    
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="images/favicon.png" />
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
    <!-- select2 -->      
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">    
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>   
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>  
      <!-- select2 -->   
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <!-- Calendar -->
      <script type="text/javascript" src="../../calendar/datepicker.js"></script>
      <link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>
        <link href="../../css/custom-menu.css" rel="stylesheet" type="text/css">
        <link href="../../css/responcive.css" rel="stylesheet" type="text/css">
      <!-- //Calendar -->
      <!-- Used For Auto Typing Search -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
      <!-- // Used For Auto Typing Search-->    
      <!--Clock-->
      <script src="../../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
      <style type="text/css">
        .image-upload>input {
          display: none;
        }
      </style>
      <script>
        $(document).ready(function() { 
          startclock ();
      $('.select2').select2(); 
        })
      </script>
      <script type="text/javascript">  
        $(document).ready(function()
        {
          var max_fields      = 50; //Maximum input boxes allowed
          var wrapper         = $(".input_fields_wrap"); //Fields wrapper
          var add_button      = $(".add_field_button"); //Add button ID
          var z = 1; //initlal text box count
          var y =100;         
          $(add_button).click(function(e){ //on add input button click
          e.preventDefault(); //max input box allowed
          var x = $('.tot_fields_wrap').length;
          //alert(z);
          if(x < max_fields){ //max input box allowed
          x++;
          // y++;
          $(wrapper).append('<div class="col-lg-12 tot_fields_wrap" id="append"><div class="col-lg-2"><div class="form-group"><input type="hidden" class="form-control dtt validchk'+x+'" name="dupck[]" id="dupck'+x+'" data-id="'+x+'"><input type="hidden" name="exp_id[]" id="exp_id'+x+'" data-id="'+x+'" value=""><input type="text" class="form-control dtt validchk'+x+'" data-id="'+x+'" name="exp_dt[]" id="exp_dt'+x+'" placeholder="Enter Date" required></div></div><div class="col-lg-2"><div class="form-group"><select class="form-control select2 validchk'+x+'" name="expres[]" id="expres'+x+'" data-id="'+x+'" required><option>--select expense reason--</option><?php $getbmsqr = mysqli_query($con, "select id,subtypenm FROM fin_grouping_subtype where status='1'"); while($fthbms = mysqli_fetch_object($getbmsqr)) { echo '<option value="'. $fthbms->id .'">'. $fthbms->subtypenm .'</option>'; } ?></select></div></div><div class="col-lg-2"><div class="form-group"><select id="expresdt'+x+'" name="expresdt[]" data-id="'+x+'" class="form-control select2 validchk'+x+'" required><option value="">--Choose Sub Project--</option></select></div></div><input type="hidden" id="attchno'+x+'" name="attchno[]" data-id="'+x+'"><div class="col-lg-1"><div class="form-group"><input type="file" name="attach'+x+'[]" id="attach'+x+'" data-id="'+x+'" value="" placeholder="attachment" multiple /></div></div><div class="col-lg-2"><div class="form-group"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="number" step="0.01" class="form-control sum" id="amnt" name="amount[]" value="" placeholder="Amount Expenses" autocomplete="off" onkeyup="calc();" required></div></div></div><div class="col-lg-2"><div class="form-group"><div class="input-group"><textarea class="form-control" id="rmk" name="remark[]" placeholder="Remarks..."></textarea></div><div style="display: none;" id="shwdtlsid'+x+'"><button type="submit" class="btn btn-primary" style="font-weight:600" data-id="'+x+'" id="showdtls'+x+'">Show</button></div></div></div><div class="col-lg-1"><button class="btn btn-danger btn-xs " id="remove_field" style="margin-top:3px;">X</button></div><div id="status'+x+'"></div></div>');
          }

          $("#exp_dt"+x).datetimepicker({format:'YYYY-MM-DD'});
          $("#expres"+x).change(function(){
            var did = $(this).attr("data-id");
            var expres = $("#expres"+did).val();
            if( expres != ''){
              $.ajax({
                url:"expres.php",
                data:{exp:expres},
                type:'POST',
                success:function(hulk){
                  var pd = $.trim(hulk);
                  $("#expresdt"+did).html(pd);
                }
              });
            }
          });
      $("#exp_dt"+x).on('blur', function(event) {
            var did = $(this).attr("data-id");
            var empnm = $("#empnm").val();
            var projectnm = $("#projectnm").val();
            var subproject = $("#subprojectid").val();
            var exp_dt = $("#exp_dt"+did).val();
            var expres = $("#expres"+did).val();
            var expresdt = $("#expresdt"+x).val();
             if (exp_dt != '' && expres!= '') {
              $("#shwdtlsid"+did).css({ display: "block" });
              }
            if( exp_dt != ''){
              $.ajax({
                url:"ajaxchkdup.php",
                 type: "POST",
                data:{action : "checkdup",empnm:empnm,projectnm:projectnm,subproject:subproject,exp_dt:exp_dt,expres:expres,expresdt:expresdt},

                success:function(hulk) {
                  var pd = $.trim(hulk);
                  if (pd>='1') {
                    $("#exp_dt"+did).css("border","2px solid #ec1313");
                    $("#expres"+did).css("border","2px solid #ec1313");
                    $("#expresdt"+did).css("border","2px solid #ec1313");
                    alert("This expense already exist");
                  $("#dupck"+did).val("duplicate");
                    return false;
                  }else{
                    $("#exp_dt"+did).css("border","");
                    $("#expres"+did).css("border","");
                    $("#expresdt"+did).css("border","");
                  $("#dupck"+did).val("not");
                  }
                }
              });
            }
          })
          $(".validchk"+x).change(function(){
            var did = $(this).attr("data-id");
            var empnm = $("#empnm").val();
            var projectnm = $("#projectnm").val();
            var subproject = $("#subprojectid").val();
            var exp_dt = $("#exp_dt"+did).val();
            var expres = $("#expres"+did).val();
            var expresdt = $("#expresdt"+x).val();
              if (exp_dt != '' && expres!= '') {
                $("#shwdtlsid"+did).css({ display: "block" });
              }
            if( exp_dt != ''){
              $.ajax({
                url:"ajaxchkdup.php",
                 type: "POST",
                data:{action : "checkdup",empnm:empnm,projectnm:projectnm,subproject:subproject,exp_dt:exp_dt,expres:expres,expresdt:expresdt},

                success:function(hulk) {
                  var pd = $.trim(hulk);
                  if (pd>='1') {
                    $("#exp_dt"+did).css("border","2px solid #ec1313");
                    $("#expres"+did).css("border","2px solid #ec1313");
                    $("#expresdt"+did).css("border","2px solid #ec1313");
                    alert("This expense already exist");
          $("#dupck"+did).val("duplicate");
                    return false;
                  }else{
                    $("#exp_dt"+did).css("border","");
                    $("#expres"+did).css("border","");
                    $("#expresdt"+did).css("border","");
          $("#dupck"+did).val("not");
                  }
                }
              });
            }
          })
            $("#showdtls"+x).click(function(){
              var empnm = $("#empnm").val();
              var exp_dt = $("#exp_dt"+x).val();
              var expres = $("#expres"+x).val();
              var expresdt = $("#expresdt"+x).val();
              if( empnm =='')
                { 
                  $('#empnm').css("border","2px solid #ec1313");
                  alert("Enter Request For Name");
                  $('#empnm').focus();
                  return false;
                }
                $.ajax({
                  url: "ajaxchkdup.php",
                  type: "POST",
                  data: {action : "empdtls",empnm:empnm,exp_dt:exp_dt,expres:expres,expresdt:expresdt},
                  success: function(res){
                    // document.getElementById("emplist").style.display = "block";

                    $("#myModal").modal('show');
                    var pd = $.trim(res);
                    $(".modal-body").html(pd);
                  }
                });
              });
              function alldetails(dataid){
                expid = dataid;
                $.ajax({
                  url: "ajaxchkdup.php",
                  type: "POST",
                  data: {action : "expdtls",expid:expid},
                  success: function(res){
                    // document.getElementById("emplist").style.display = "block";

                    $("#myModal3").modal('show');
                    var pd = $.trim(res);
                    $(".modal-body3").html(pd);
                  }
                });
              }

          y++;
          });
          $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            calc();
            x--;
          });
        });
       
      </script>
     <script>
        // Form Validation
        $(document).ready(function()
        { 
          $("#rqstsbmt").click(function()
          {
            var empnm = $("#empnm").val();
            var empcordn = $("#empprjcord").val();
            var empcode = $("#empcode").val();
            var projectnm = $("#projectnm").val();
            var subproject = $("#subprojectid").val();
            var bmsnm = $("#bmsnm").val();
            var purpose =$("#purpose").val();
            var exp_dt1=$('#exp_dt1').val();
            var amnt=$('#amnt').val();
            var emptype=$('#emptype').val();
            var expres=$('#expres').val();
            var mssg=$('#mssg').val();
            var shtno=$('#shtno').val();
            var org=$('#org').val();
            var dt=$('#dt').val();
            var wrapper = $(".tot_fields_wrap"); //Fields wrapper
            var q = wrapper.length;
            var myarray = [];
            for(var i=0; i<q; i++)
            {
              var k =i+1;
              var imgcnt = document.getElementById('attach' + k).files.length;
              $('#attchno' + k).val(imgcnt);
              var a = $('#exp_dt' + k).val();
              var b = $('#expres' + k).val();
              var c = $('#expresdt' + k).val();
              var d = $('#dupck' + k).val();
        if (d == "duplicate") {
                  flag = true;
                  $("#exp_dt"+k).css("border","2px solid #ebd834");
                  $("#expres"+k).css("border","2px solid #ebd834");
                  $("#expresdt"+k).css("border","2px solid #ebd834");
                  alert("This expense already exist");
                  return false;
                }
              var test = a+"/"+b+"/"+c;
              myarray[i] = test;
            }
            for (i = 0; i < q; i++) {
              var k =i+1;
              var flag = false;
              for (j = 0; j < q; j++) {
              var x =j+1;
                if (i == j || myarray[i] == "" || myarray[j] == "")
                continue;
                if (myarray[i] == myarray[j]) {
                  flag = true;
                  $("#exp_dt"+k).css("border","2px solid #ebd834");
                  $("#expres"+k).css("border","2px solid #ebd834");
                  $("#expresdt"+k).css("border","2px solid #ebd834");
                  $("#exp_dt"+x).css("border","2px solid #ebd834");
                  $("#expres"+x).css("border","2px solid #ebd834");
                  $("#expresdt"+x).css("border","2px solid #ebd834");
                  alert("Duplicate Record Entry");
                 
                  return false;
                } 
                if (flag == false)
                $("#exp_dt"+k).css("border","");
                $("#expres"+k).css("border","");
                $("#expresdt"+k).css("border","");
                $("#exp_dt"+x).css("border","");
                $("#expres"+x).css("border","");
                $("#expresdt"+x).css("border","");
              }
            }
            var empnm = $("#empnm").val();
            var empcordn = $("#empprjcord").val();
            var empcode = $("#empcode").val();
            var projectnm = $("#projectnm").val();
            var subproject = $("#subproject").val();
            var bmsnm = $("#bmsnm").val();
            var purpose =$("#purpose").val();
            var exp_dt1=$('#exp_dt1').val();
            var amnt=$('#amnt').val();
            var emptype=$('#emptype').val();
            var expres=$('#expres').val();
            var mssg=$('#mssg').val();
            var shtno=$('#shtno').val();
            var org=$('#org').val();
            var dt=$('#dt').val();

            // Checking for Blank Fields.
            if( dt =='')
            {
              $('#dt').css("border","2px solid #ec1313");
              alert("Select Date...");
              $('#dt').focus();
              return false;
            }
            else if( empnm =='')
            { 
              $('#dt').css("border","1px solid #D3D3D3");
              $('#empnm').css("border","2px solid #ec1313");
              alert("Enter Request For Name");
              $('#empnm').focus();
              return false;
            }
            else if( emptype =='NA')
            {
              $('#empnm,#dt').css("border","1px solid #D3D3D3");

              $('#emptype').css("border","2px solid #ec1313");
              alert("Employee type could not be found of this employee !!!");
              $('#emptype').focus();
              return false;
            }
            else if( empcode =='')
            {
              $('#empnm,#dt').css("border","1px solid #D3D3D3");

              $('#empcode').css("border","2px solid #ec1313");
              alert("Enter Request For Code");
              $('#empcode').focus();
              return false;
            }
            else if( projectnm =='')
            {
              $(' #empnm,#dt, #empcode').css("border","1px solid #D3D3D3");

              $('#projectnm').css("border","2px solid #ec1313");
              alert("choose project name");
              $('#projectnm').focus();
              return false;
            }
            else if( org=='')
            {
              $(' #empnm,#dt, #projectnm,#empcode,#dbtcdtblnc,#crdlmt,#purpose').css("border","1px solid #D3D3D3");
              $('#org').css("border","2px solid #ec1313");
              alert("Select Organization");
              $('#org').focus();
              return false;
            }
            else if( exp_dt1=='')
            {
              $(' #empnm,#dt, #projectnm,#empcode,#dbtcdtblnc,#crdlmt,#purpose,#org,#org').css("border","1px solid #D3D3D3");
              $('#exp_dt1').css("border","2px solid #ec1313");
              alert("Enter Expense Date");
              $('#exp_dt1').focus();
              return false;
            }
            else if( amnt=='')
            {
              $('#empnm,#dt, #projectnm,#empcode,#dbtcdtblnc,#crdlmt,#purpose,#org,#exp_dt1').css("border","1px solid #D3D3D3");
              $('#amnt').css("border","2px solid #ec1313");
              alert("Employee amount can not be empty");
              $('#amnt').focus();
              return false;
            }
            else if(isNaN(amnt))
            {
              $(' #empnm,#dt, #projectnm,#empcode,#dbtcdtblnc,#crdlmt,#purpose,#org').css("border","1px solid #D3D3D3");
              $('#amnt').css("border","2px solid #ec1313");
              alert("Employee amount must be number");
              $('#amnt').focus();
              return false;
            }
            else if( expres=='')
            {
              $(' #empnm,#dt, #projectnm,#empcode,#dbtcdtblnc,#crdlmt,#purpose,#org,#amnt').css("border","1px solid #D3D3D3");
              $('#expres').css("border","2px solid #ec1313");
              alert("Expense reason can not be empty");
              $('#expres').focus();
              return false;
            }
            else if( mssg=='')
            {
              $(' #empnm,#dt, #projectnm,#empcode,#dbtcdtblnc,#crdlmt,#purpose,#org,#amnt,#expres,#org').css("border","1px solid #D3D3D3");
              $('#mssg').css("border","2px solid #ec1313");
              alert("Enter Some Message");
              $('#mssg').focus();
              return false;
            }
            else 
            {
              return true;
            }
          });
        });
      </script>
      <script type="text/javascript">
        function calc() {
          var totalsum= 0;
          $(".sum").each(function() 
          {
            totalsum += +$(this).val();
          });
          $("#total_amount").val(totalsum);
        }
      </script>
      <script>
        $(document).ready(function () {
          /*$('#empnm').selectize({
            sortField: 'text'
          });*/
        });
      </script>
      <script>
        $(document).ready(function () {
          /*$('#projectnm').selectize({
            sortField: 'text'
          });*/
        });
      </script>
      <script>
        $(document).ready(function () {
          /*$('#expres').selectize({
            sortField: 'text'
          });*/
        });
      </script>
      <script>
        $(function () {
         // $('#dt').datetimepicker({format:'YYYY-MM-DD'});
          $('#exp_dt1').datetimepicker({format:'YYYY-MM-DD'});
        });
      </script>
    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">               
        <?php require_once('../../header.php'); // include Header Portion ?>               
        <?php require_once('../../menu.php'); // include Menu Portion ?> 
        </nav>
        <!-- EMPLOYEE DATA RETRIEVE FROM SESSION VARIABLE ---------------                ---------->
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Journal Expense :"; } else { echo "Add Journal Expense :" ;} ?></h4>
              <?php if(isset($_GET['id'])) { ?>
              <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while updating journal expense.</span><br>
              <?php }else { ?>
              <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while entering journal expense.</span><br>
              <?php } ?>                           
              <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            </div>
          <!-- .col-lg-12 -->
          </div>
          <div class="row">
            <span style="float:right;">
              <?php if(isset($msg)) { ?>
              <a href="journallistbyme.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
              <?php }else { ?>
              <a onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
              <?php } ?>
            </span>
            <form name="form" method="POST" id="expns" class="forms-sample" enctype="multipart/form-data">
              <fieldset>
              <legend><h5><b>Expense  Info:</b></h5></legend>
              <?php if(isset($_GET['id'])){
                $id=$_GET['id'];
                $query = mysqli_query($con,"select * from exp_journal_entry where id='$id' and status='1'");
                $fetch = mysqli_fetch_object($query);
              } ?>
              <div class="col-lg-12">
                <?php      
                //session_start();
                $enteredid=$_SESSION['ERP_SESS_ID'];
                $enteredby=$_SESSION['ERP_SESS_FULLNAME'];
                $empunm=$_SESSION['ERP_SESS_USER'];
                $emputyp=$_SESSION['ERP_SESS_USERTYPE'];
                $dt = date('d-m-y');
                ?>
                <div class="col-lg-3">              
                  <div class="form-group">
                    <label for="ltr_ctg_nm">  Entered By :</label>
                    <input type="text" class="form-control" name="enteredby" id="enteredby" value="<?php  echo $enteredby ; ?>"  readonly>
                    <input type="hidden" class="form-control" name="enteredby" id="enteredby" value="<?php  echo $enteredid ; ?>"  readonly>             
                  </div>
                </div>
                <div class="col-lg-3">              
                  <div class="form-group">
                    <label for="ltr_ctg_nm"> Entered By Id :</label>
                    <?php 
                    $empcode="select * from hr_assign_department where empname_id ='$enteredid' and status='1'";      
                    //     ##   ###### query #########
                    $empcodequery=mysqli_query($con,$empcode);
                    $empcodedata=mysqli_fetch_object($empcodequery);
                    ?>
                    <input type="text" class="form-control" name="entbyempcod" id="entbyempcod" value="<?php if(isset($_GET['id'])){ if($fetch->entered_by_empcode!=0){echo $fetch->entered_by_empcode;}else{ echo "NA";} }else if($empcodedata){echo "$empcodedata->emp_cre_id";}else{ echo "NA";} ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-3">              
                  <div class="form-group">
                    <label for="ltr_ctg_nm"> Date :</label>
                    <?php if(isset($_GET['id'])) {?>
                    <input type="text" class="form-control" name="dt" id="dt" value="<?php $dt=$fetch->dt; echo date('d-m-Y',strtotime($dt)); ?>">
                    <?php }else { ?>
                    <input type="text" class="form-control" readonly name="dt" id="dt" value="<?php echo date('Y-m-d'); ?>" placeholder="Select Date Here">
                    <?php } ?>                               
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Expense For :</label>
                    <!-- ALL EMPLOYEE DATA RETRIEVE FROM MSTR_EMP table -----------    ------------->
                    <select id="empnm" name="empnm" class="form-control select2">
                      <?php 
                      if(isset($_GET['id'])) { 
                        $requestfor=$fetch->employee_name; 
                         $sql="SELECT id,fullname FROM mstr_emp WHERE `id`='$fetch->employee_name'";
                         $query=mysqli_query($con,$sql);
                        while($data=mysqli_fetch_object($query))
                        { ?>
                        <option value="<?php echo $data->id; ?>"><?php echo $data->fullname; ?></option>
                       <?php  }
                          ?>
                      <?php }else{ ?>
                        <option value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"><?php echo $_SESSION['ERP_SESS_FULLNAME'];?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
              <div class="col-lg-12">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Expense For Employee Code  :</label>
                     <?php 
                     if(isset($_GET['id'])) {
                      $sql = "SELECT * FROM hr_assign_department WHERE empname_id='$fetch->employee_name' AND status='1'";
                      }else{
                        $sql = "SELECT * FROM hr_assign_department WHERE empname_id='$enteredid' AND status='1'";
                      }
                      $res = mysqli_query($con, $sql);
                      if(mysqli_num_rows($res) > 0)
                      {
                        $row = mysqli_fetch_object($res);
                        $empcode=$row->emp_cre_id;
                      }else{
                        $empcode="NA";
                      }
                    ?>
                    <input type="text" class="form-control" name="empcode" id="empcode" value="<?php echo $empcode; ?>" placeholder="Entered For Emp Code" readonly>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Employee Type :</label>
                    <?php if(isset($_GET['id'])) {
                    $expfordetail=mysqli_query($con,"select * from mstr_emp_type where emp_id='$fetch->employee_name'");
                    $mstrdata=mysqli_fetch_object($expfordetail);
                    $emp_type=$mstrdata->emp_type;
                    $prj_co=$mstrdata->prj_co;
                    $dept_head=$mstrdata->dept_head;
                     if($emp_type=='0')
                       {
                         $emptype="Site Employee";
                       }else{
                        $emptype="Office Employee";
                       } 
                    }else{
                      $res = mysqli_query($con, "SELECT emp_type FROM mstr_emp_type WHERE `emp_id`='$enteredid' AND status='1'");
                      if(mysqli_num_rows($res) > 0) 
                      {
                         $row = mysqli_fetch_object($res);
                         $row->emp_type;
                         if($row->emp_type=='0')
                         {
                           $addemptype="Site Employee";
                         }else{
                          $addemptype="Office Employee";
                         }  
                      }else{
                        $addemptype="NA";
                      }
                    } ?>
                     <input type="text" class="form-control" name="emptype" id="emptype" value="<?php if(isset($_GET['id'])) { echo $emptype; }else{ echo $addemptype; } ?>" placeholder="Entered For Emp Code" readonly>
                  </div>
                </div>
                <div class="col-lg-3">
                    <div class="form-group">
                      <label for="ltr_ctg_nm">Employee Project Coordinator :</label>
                      <?php if(isset($_GET['id'])) {
                        if($prj_co!=0){
                          $prj_coqury=mysqli_query($con,"select * from mstr_emp where id='$prj_co' and status='1'");
                          $prj_codata=mysqli_fetch_object($prj_coqury);
                          $prj_co=$prj_codata->fullname;
                        }else{
                          $prj_co="NA";
                        }
                        ?>
                       <input type="text" class="form-control" name="empprjcord" id="empprjcord" value="<?php  echo $prj_co; ?>" placeholder="Entered For Emp Code" readonly>
                     <?php }else{
                      $res = mysqli_query($con, "SELECT prj_co from mstr_emp_type where `emp_id`='$enteredid' and status='1'");
                        if(mysqli_num_rows($res) > 0) 
                        {
                           $row = mysqli_fetch_object($res);
                           if($row->prj_co!=0){
                            $sql=mysqli_query($con, "SELECT fullname from mstr_emp where id='$row->prj_co' and status='1'");
                            $data=mysqli_fetch_object($sql);    
                            $empprjcord=$data->fullname;
                           }else
                           {
                             $empprjcord="NA";
                           }
                        }else{
                          $empprjcord="NA";
                        }
                      ?>
                       <input type="text" class="form-control" name="empprjcord" id="empprjcord" value="<?php echo $empprjcord; ?>" placeholder="Entered For Emp Code" readonly>
                     <?php } ?>
                    </div>
                </div>
                <div class="col-lg-3">              
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Employee Department Head :</label>
                      <?php if(isset($_GET['id'])) {
                        if($dept_head!=0)
                        {
                         $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$dept_head'");
                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                          $dept_headnm = $fetchqwerty->fullname;
                        }else{
                          $dept_headnm="NA";
                        }
                      ?>
                      <input type="text" class="form-control" name="empdepthd" id="empdepthd" value="<?php  echo $dept_headnm;  ?>" placeholder="Entered For Emp Code" readonly>
                    <?php }else{
                        $res = mysqli_query($con, "SELECT dept_head from mstr_emp_type where `emp_id`='$enteredid' and status='1'");
                        if(mysqli_num_rows($res) > 0) 
                        {
                          $row = mysqli_fetch_object($res);
                          $sql=mysqli_query($con, "SELECT fullname from mstr_emp where id='$row->dept_head'  and status='1'");
                          $data=mysqli_fetch_object($sql);
                          $empdepthd= $data->fullname;   
                        }else{
                          $empdepthd="NA";
                        }
                     ?>
                      <input type="text" class="form-control" name="empdepthd" id="empdepthd" value="<?php echo $empdepthd; ?>" placeholder="Entered For Emp Code" readonly>
                    <?php } ?>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="ltr_ctg_nm"> Project :</label>
                    <select id="projectnm" name="projectnm" class="form-control select2">
                      <?php 
                      if(isset($_GET['id'])) { 
                        $projectid=$fetch->project;
                        $sqlprojnm=mysqli_query($con,"SELECT pname,id FROM `prj_project` WHERE id='$projectid' AND status='1'");
                        $fetchprojnm=mysqli_fetch_object($sqlprojnm); 
                        echo '<option value="'.$fetchprojnm->id.'">'.$fetchprojnm->pname.'</option>';
                      } 
                      echo '<option value="">Choose Project</option>';
                      $pq = "SELECT * FROM `prj_project` where status='1'";
                      $pfq=mysqli_query($con,$pq);
                      while ($pgq = mysqli_fetch_object($pfq)) {
                        echo '<option value="'.$pgq->id.'">'.$pgq->pname.'</option>';
                      } ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3">              
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Sub - Project :</label>  
                    <select id="subprojectid" name="subproject" class="form-control select2">                   
                      <?php 
                      if(isset($_GET['id']))
                      {
                        $subproject=$fetch->subproject;
                        if($subproject==0)
                        { ?>
                          <option value="0"><?php echo "NA"; ?></option>
                          <?php
                          $sqlsubprojnmso=mysqli_query($con,"select spname,id from `prj_subproject` where pid=$fetchprojnm->id and status='1'");   // ### query #########
                          while($fetchsubprojnm=mysqli_fetch_object($sqlsubprojnmso)) {
                          echo '<option value="'.$fetchsubprojnm->id.'">'.$fetchsubprojnm->spname.'</option>';
                          }?>
                        <?php } else {
                          $sqlsubprojnm=mysqli_query($con,"select spname,id from `prj_subproject` where id='$subproject' and status='1'");       //  ######## query #########
                          $fetchsubprojnm=mysqli_fetch_object($sqlsubprojnm); ?>

                          <?php echo '<option value="'.$fetchsubprojnm->id.'">'.$fetchsubprojnm->spname.'</option>';
                          while($fetchsubprojnm=mysqli_fetch_object($sqlsubprojnm))
                          {
                          echo '<option value="'.$fetchsubprojnm->id.'">'.$fetchsubprojnm->spname.'</option>';
                          } ?>
                        <?php }
                      } else { ?>                                                  
                      <option value="">--Choose Sub Project--</option>
                    <?php } ?>
                    </select>
                    <!-- billing milestone getting up to me only  -->
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Billing Milestone :</label>
                    <select class="form-control select2" name="bmsnm" id="bmsnm">
                      <?php
                      if(isset($_GET['id']))
                      {
                        $bms = $fetch->billing_milestone;
                        if($bms == 0)
                        {
                          echo "<option value='0'>No Records Found</option>";
                        }
                        else
                        {
                          $gtbmsqr = mysqli_query($con, "Select * FROM `prj_sub_bms` WHERE `id`='$bms'");
                          $getbms = mysqli_fetch_object($gtbmsqr);
                          echo "<option value='".$getbms->id."'>".$getbms->sub_bms."</option>";
                        }
                      } ?>
                      <option value="">---Select Biling Milestone---</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="org">Organization</label>
                    <select name="org" id="org" class="form-control select2">
                      <?php if(isset($_GET['id'])){
                        $orgisatn=$fetch->organisation;
                        if($orgisatn!='' || $orgisatn!=0){
                          $orgnm=mysqli_query($con,"select * from prj_organisation where `status`='1' and id='$orgisatn'");
                          $orgdetl=mysqli_fetch_object($orgnm);
                          //echo $orgdetl->organisation;
                          echo "<option value='".$orgdetl->id."'>".$orgdetl->organisation."</option>";
                        }else{
                          echo "<option value=''>NA</option>";
                        }
                      } ?>
                      <option value="">---Select Organisation---</option>
                      <?php
                        $sqs = mysqli_query($con,"select * from prj_organisation where status='1'") or die(mysqli_error($con));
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
                </div>
              </div>
              <!-- <div class="col-lg-12">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="org">Expense Sheet Number :</label>                             
                    <input type="text" name="shtno" id="shtno" class="form-control" placeholder="Enter Sheet Number" value="<?php //if(isset($_GET['id'])){ if($fetch->shtno!=0){ echo "$fetch->shtno"; }   } ?>" onkeypress="return event.charCode >= 48 && event.charCode <= 57 || event.charCode >= 97 && event.charCode <= 122 || event.charCode >= 65 && event.charCode <= 90" onchange="checkdupsht(this.value)" required>  
                      <input type="hidden" name="chkdup" id="chkdup">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="org">Expense Sheet Attachment :</label>    
                     <?php //if(!isset($_GET['id'])){ ?>
                        <input type="file" class="form-control" name="sheetattach" id="sheetattach" placeholder="attachment">
                     <?php //}else{ ?>
                        <input type="file" class="form-control" name="sheetattach" id="sheetattach" placeholder="attachment">
                        <input type="hidden" class="form-control" name="oldsheetattach" id="oldsheetattach" value="<?php //echo $fetch->sht_attch; ?>">
                        <a class="Update" href="#"><?php //echo $fetch->sht_attch; ?></a>
                     <?php //} ?>  
                  </div>
                </div>
              </div> -->

                <?php if(isset($_GET['id'])){ ?>
                 <div class="col-lg-12">
                <div class="col-lg-3">
                 <!--  <div class="form-group">
                    <label for="org">Expense Sheet Number :</label>                             
                    <input type="text" name="shtno" id="shtno" class="form-control" placeholder="Enter Sheet Number" value="<?php //if(isset($_GET['id'])){ if($fetch->shtno!=0){ echo "$fetch->shtno"; }   } ?>" onkeypress="return event.charCode >= 48 && event.charCode <= 57 || event.charCode >= 97 && event.charCode <= 122 || event.charCode >= 65 && event.charCode <= 90" onchange="checkdupsht(this.value)" required>  
                      <input type="hidden" name="chkdup" id="chkdup">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="org">Expense Sheet Attachment :</label>    
                     
                        <input type="file" class="form-control" name="sheetattach" id="sheetattach" placeholder="attachment">
                        <input type="hidden" class="form-control" name="oldsheetattach" id="oldsheetattach" value="<?php //echo $fetch->sht_attch; ?>">
                        <a class="Update" href="#"><?php //echo $fetch->sht_attch; ?></a>
                  </div>
                </div> -->
              </div>
              <?php } ?>    
              <div id="MyPopup" class="modal fade" role="dialog">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">
                                &times;</button>
                            <h4 class="modal-title">
                                Expense Sheet Attachment
                            </h4>
                        </div>
                        <div class="modal-body">
                            <embed src="uploads/exp_journal/<?php echo $fetch->sht_attch; ?>" style="width:500px; height:500px;">
                            <a href="dwnload_file.php?download_file=<?php echo $fetch->sht_attch; ?>">Download</a> 
                        </div>
                        <div class="modal-footer">
                            <input type="button" id="btnClosePopup" value="Close" class="btn btn-danger" data-dismiss="modal" />
                        </div>
                    </div>
                </div>
            </div>
              <br>
              <!-- /.col-lg-12 --> <!-- <?php //if(isset($msg)) { echo $msg; } ?> -->
              <div class="row">
                <div class="col-lg-12">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">Expense Details :</label>
                  </div>
                </div>
                <?php if(!isset($_GET['id'])){ ?>
                  <div class="col-lg-12 tot_fields_wrap">
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label for="ltr_ctg_nm">Date :</label>
            <input type="hidden" class="form-control dtt validchk1" name="dupck[]" id="dupck1" data-id="1">
                        <input type="text" class="form-control dtt validchk1" name="exp_dt[]" id="exp_dt1" data-id="1" placeholder="Enter Date" required> 
                      </div>
                    </div>
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label for="ltr_ctg_nm">Expense Head :</label>
                        <select class="form-control select2 validchk1" name="expres[]" id="expres1" data-id="1" required>
                          <option value="">--select expense head--</option>
                          <?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'");
                          while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                          echo "<option value='".$fthbms->id."'>".$fthbms->subtypenm."</option>";
                          } ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label for="ltr_ctg_nm">Sub Category :</label>
                        <select id="expresdt1" name="expresdt[]" data-id="1" class="form-control select2 validchk1" required>
                          <option value="">--Choose Sub Category--</option>
                        </select>
                      </div>
                    </div>
                        <input type="hidden" id="attchno1" name="attchno[]" data-id="1">
                    <div class="col-lg-1">
                      <div class="form-group">
                        <label for="ltr_ctg_nm">Attachment:</label>
                        <input type="file" name="attach1[]" id="attach1" data-id="1" placeholder="attachment" multiple />
                      </div>
                    </div>
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label for="ltr_ctg_nm">Amount :</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="number" step="0.01" class="form-control sum" id="amnt" name="amount[]" placeholder="Amount Expense for" autocomplete="off" onkeyup="calc();">
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label for="ltr_ctg_nm">Remark :</label>
                        <div class="input-group">
                          <textarea class="form-control" id="rmk" name="remark[]" placeholder="Remarks..." autocomplete="off"></textarea>
                        </div>
                      </div>
                    </div>
                    <div style="display: none;" id="shwdtlsid">
                      <button type="button" onclick="showdtls(1)" class="btn btn-primary">Show</button>

                      <!-- <button type="submit" class="btn btn-primary" style="font-weight:600" data-toggle="modal" data-target="#myModal2">Show</button> -->
                    </div>
                  <?php } ?>
                  <div class="col-lg-1">
                    <div class="form-group">
                      <button class="btn btn-primary btn-xs add_field_button">+</button>
                    </div>
                  </div>
                </div>
                <div>
                  
                </div>
                <div class="input_fields_wrap">
                  <!-- ###################  APPEND FOR INSERT ################# -->
                  <?php
                  if(isset($_GET['id'])) 
                  {
                  $payreqid=$fetch->id;
                  $expenditure = mysqli_query($con,"SELECT x.`id` AS expid,x.`journal_id`,x.`amount`,x.`expense_reasons`,x.`expense_reasons_subgroup`,x.`attachment`,x.`exp_dt`,x.`remark`,y.* FROM exp_journal_expenditure x ,fin_grouping_subtype y WHERE journal_id='$payreqid' AND y.id=x.expense_reasons ORDER BY x.id ");
                  $datacount=mysqli_num_rows($expenditure);                              
                  $y=1;
                  $t=1;
                  while($expendituredata = mysqli_fetch_object($expenditure)) 
                  { ?>
                  <div class="col-lg-12 tot_fields_wrap" id="append">
                    <div class="col-lg-2">   
                      <div class="form-group">
                        <?php    if($y==1){     ?>
                          <label for="ltr_ctg_nm">Date :</label>
                          <?php     }  ?>
                          <?php 
                          $queryallimg = mysqli_query($con,"SELECT GROUP_CONCAT(`attachment`   SEPARATOR ',') AS attachments FROM `exp_journal_attachment` WHERE `journal_id`='$id' AND `expenditure_id`='$expendituredata->expid'");
                          //echo "SELECT GROUP_CONCAT(`attachment`   SEPARATOR ',') FROM `exp_journal_attachment` WHERE `journal_id`='$id' AND `expenditure_id`='$expendituredata->expid'";
                          $fetchallimg = mysqli_fetch_object($queryallimg);
                          ?>
                        <input type="hidden" name="exp_id[]" id="exp_id<?php echo $t; ?>" data-id="<?php echo $t; ?>" value="<?php echo $fetchallimg->attachments; ?>">

                        <input type="hidden" name="attchno[]" id="attchno<?php echo $t; ?>" data-id="<?php echo $t; ?>" value="">

                          <input type="text" class="form-control" data-id='<?php echo $t; ?>' id="exp_dt<?php echo $t; ?>" name="exp_dt[]" value="<?php echo $expendituredata->exp_dt; ?>">
                      </div>
                    </div>

                    <script>
                      $(function () {
                        $('#exp_dt<?php echo $t; ?>').datetimepicker({format:'YYYY-MM-DD'});
                      });
                    </script>
                    <div class="col-lg-2">   
                      <div class="form-group">
                        <?php    if($y==1){     ?>
                          <label for="ltr_ctg_nm">Expense Head :</label>
                          <?php     }  ?>
                          <select class="form-control select2" name="expres[]" id='expres<?php echo $t; ?>' data-id='<?php echo $t; ?>' required> 
                          <?php 
                          echo "<option value='".$expendituredata->expense_reasons."'>".$expendituredata->subtypenm."</option>";
                          ?> 
                          <option value=''>--select expense head--</option>
                          <?php 
                          $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'");
                          while ($fthbms = mysqli_fetch_object($getbmsqr)) { 
                          echo "<option value='".$fthbms->id."'>".$fthbms->subtypenm."</option>";
                          }  ?>
                        </select>
                      </div>
                    </div>
                    <script type="text/javascript">
                      $(document).ready(function(){
                        $("#expres<?php echo $t; ?>").change(function(){           
                          // var did = $(this).attr("data-id");
                          var expres = $("#expres<?php echo $t; ?>").val();
                          if( expres != ''){
                            // alert("hii");
                            $.ajax({
                            url:"expres.php",
                            data:{exp:expres},
                            type:'POST',
                            success:function(hulk){
                            var pd = $.trim(hulk);
                            $("#expresdt<?php echo $t; ?>").html(pd);
                            }
                            });
                          }
                          else {
                            $("#expresdt<?php echo $t; ?>").html('<option value="">Select Expense Reason</option>');
                          }
                        });
                      });
                    </script>
                    <div class="col-lg-2">   
                      <div class="form-group">
                        <?php if($y==1){ ?>
                        <label for="ltr_ctg_nm">Sub Category :</label>
                        <?php } ?>
                        <select class="form-control select2" name="expresdt[]" id='<?php echo "expresdt$t"; ?>' required>
                          <?php     
                          $column=$expendituredata->col_nm;
                          if($expendituredata->expense_reasons_subgroup==0){ ?>
                          <option value='0'>NA</option>
                          <?php  }else{
                          $subqry=mysqli_query($con,"SELECT $column  from $expendituredata->lnkwith where id='$expendituredata->expense_reasons_subgroup'");
                          $submitdt=mysqli_fetch_object($subqry);
                          echo "<option value='".$expendituredata->expense_reasons_subgroup."'>".$submitdt->$column."</option>";
                          }  ?>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-1">
                      <div class="form-group">
                        <?php  if($y==1){ ?>
                          <label for="ltr_ctg_nm">Attachment:</label>
                        <?php  } ?>
                        <input type="file" name="attach<?php echo $y; ?>[]" id="attach<?php echo $y; ?>" data-id="<?php echo $y; ?>" multiple />
                          
                        <a class="Update<?php echo $y; ?>" href="#">
                          <input type="text" class="form-control" name="inputattach[]" id="attachfile" value="<?php echo $expendituredata->attachment; ?>" placeholder="attachment" readonly>
                          </a>
                            <div id="MyPopup<?php echo $y; ?>" class="modal fade" role="dialog">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal">
                                            ×</button>
                                        <h4 class="modal-title">
                                            Expense Sheet Attachment
                                        </h4>
                                    </div>
                                    <div class="modal-body">
                                       <embed src="uploads/exp_journal/<?php echo $expendituredata->attachment; ?>" style="width:500px; height:500px;">
                                         <a href="dwnload_file.php?download_file=<?php echo $expendituredata->attachment; ?>">Download</a> 
                                   </div>
                                    <div class="modal-footer">
                                        <input type="button" id="btnClosePopup" value="Close" class="btn btn-danger" data-dismiss="modal">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <script type="text/javascript">
                          $(function () {
                              $("a[class='Update<?php echo $y; ?>']").click(function () {
                                  $("#MyPopup<?php echo $y; ?>").modal("show");
                                  return false;
                                });
                              });
                          </script>
                      </div>
                    </div> 
                    <div class="col-lg-2">
                      <div class="form-group">
                        <?php    if($y==1){     ?>
                        <label for="ltr_ctg_nm">Amount :</label>
                        <?php     }  ?>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="number" step="0.01" class="form-control sum" id="amnt" name="amount[]" value="<?php echo $expendituredata->amount; ?>" placeholder="Amount Expense for " autocomplete="off" onkeyup="calc();">
                        </div>
                      </div>
                    </div>       
                    <div class="col-lg-2">
                      <div class="form-group">
                        <?php    if($y==1){     ?>
                        <label for="ltr_ctg_nm">Remark :</label>
                        <?php     }  ?>
                        <div class="input-group">
                          <textarea class="form-control" id="rmk<?php echo $t; ?>" name="remark[]" placeholder="Remarks..." autocomplete="off"><?php echo $expendituredata->remark; ?></textarea>
                        </div>
                      </div>
                    </div>
                    <div id="shwdtlsid">
                      <button type="button" onclick="edshowdtls(<?php echo $t;?>)" class="btn btn-primary">Show</button>
                    </div>
                    <script type="text/javascript">
                      function edshowdtls(dataid){
                        var dt = dataid;
                        var empnm = $("#empnm").val();
                        var exp_dt = $("#exp_dt"+dt).val();
                        var expres = $("#expres"+dt).val();
                        var expresdt = $("#expresdt"+dt).val();
                        if( empnm =='')
                          { 
                            $('#empnm').css("border","2px solid #ec1313");
                            alert("Enter Request For Name");
                            $('#empnm').focus();
                            return false;
                          }
                          $.ajax({
                            url: "ajaxchkdup.php",
                            type: "POST",
                            data: {action : "empdtls",empnm:empnm,exp_dt:exp_dt,expres:expres,expresdt:expresdt},
                            success: function(res){
                              // document.getElementById("emplist").style.display = "block";

                              $("#myModal").modal('show');
                              var pd = $.trim(res);
                              $(".modal-body").html(pd);
                            }
                          });
                        };
                    </script>                       
                    <div class="col-lg-1">
                      <div class="form-group">
                        <?php if($y>1){ ?>
                          <button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;">X</button>
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                  <?php   $y++; ?>

                    <div class="col-lg-12">
                      <?php 
                      $queryimg = mysqli_query($con,"SELECT * FROM `exp_journal_attachment` WHERE `journal_id`='$id' AND `expenditure_id`='$expendituredata->expid'");
                       while($fetchimg = mysqli_fetch_object($queryimg)){ ?>
                        <div class="col-lg-2">
                          <?php echo $fetchimg->attachment; ?>
                         
                          <button type="button" class="btn btn-danger btn-xs remove_field" id="" onclick="deleteattach('<?php echo $fetchimg->id; ?>');" value="<?php echo $fetchimg->id; ?>" style="margin-top:3px;">X</button>
                        </div>
                        <?php } ?>
                    </div>
                 <?php $t++;
                  }
                  } ?>
                  <!-- ######### add button #### -->
                  <!-- ##################  ##################   ### -->                     
                </div>
                <div class="row">
                  <div class="col-lg-12">
                    <div class="col-lg-4">              
                      <div class="form-group">
                        <label for="ltr_ctg_nm">Total Amount :</label>
                        <div class="input-group">
                          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                          <input type="text" class="form-control" name="total_amount" id="total_amount" placeholder="Total amount here"  value="<?php if(isset($_GET['id'])) { echo $fetch->total_amount; } ?>" readonly>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-3">
                      <div class="form-group">
                        <label for="ltr_ctg_nm">Add Message :</label>   
                        <textarea name="mssg" id="mssg" class="form-control"  rows="1" cols="40" style="resize:none" placeholder="Add Message Here" required><?php if(isset($_GET['id'])){ echo "$fetch->msg"; } ?></textarea>
                      </div>
                    </div>    
                  </div>
                </div>
              </fieldset>
 
              <!-- Modal HTML -->
              <div class="modal fade" id="myModal" role="dialog">
                <div class="modal-dialog modal-lg">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title"></h5>
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                       
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal fade" id="myModal3" role="dialog">
                <div class="modal-dialog modal-lg">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title"></h5>
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body3">
                       
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-12" id="buttondiv">

                <?php 
                  if(isset($_GET['id'])){
                  $result = mysqli_query($con,"SELECT `id`,`empprjcord`,`apprvl_stg`,`finl_aprvl` FROM `exp_journal_entry` WHERE `status`='1' AND `id`='$id'");
                  $fetch = mysqli_fetch_object($result);
                  if($fetch->apprvl_stg=='1' || ($fetch->apprvl_stg=='2' && $fetch->empprjcord==0) || $fetch->finl_aprvl=='3'){ ?>

                <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "rqstsbmt" ;} ?>" id="rqstsbmt" value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "SUBMIT"; } ?>" class="btn btn-success mr-2" style="float:right;">
                 <?php }
                ?>
              <?php }else{ ?>
                <input type="submit" name="rqstsbmt" id="rqstsbmt" value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
              <?php }  ?>
              </div>
            </form>
            <p style="padding-top:20px;">&nbsp;</p>
          </div>
        <!-- /.row -->
        </div>
      <!-- /#page-wrapper -->
      <?php require_once('../../footer.php'); ?>
      </div> 
    <!-- /#wrapper -->    
    <script type="text/javascript">
      $("#empnm").change(function(){
   // var state = $(this).val();
      var empnm = $("#empnm").val();
       //alert(empnm);
      if( empnm != ''){
            $.ajax(
            {
              url:"checkempid.php",
              data:{s_nm:empnm},
              type:'POST',
              success:function(hulk) 
              {
                var sd = $.trim(hulk);
                var str = sd;
                var dprtinfo = str.split("*");
                document.getElementById("empcode").value = dprtinfo[0];
                document.getElementById("empdepthd").value = dprtinfo[1];
                document.getElementById("emptype").value = dprtinfo[2];
                document.getElementById("empprjcord").value = dprtinfo[3];
                // $("#empcode").val(sd);
              }
            });
          }
      })
      
      
      $("#projectnm").change(function(){
        var projectnm = $("#projectnm").val();
        if( projectnm != ''){
          $.ajax(
          {
            url:"projectnm.php",
            data:{bms:projectnm},
            type:'POST',
            success:function(hulk) 
            {
              var sd = $.trim(hulk);
              $("#bmsnm").html(sd);
            }
          });
        }
      })

      $(".validchk1").change(function(){
        var empnm = $("#empnm").val();
        var projectnm = $("#projectnm").val();
        var subproject = $("#subprojectid").val();
       // alert(subproject);
        var exp_dt = $("#exp_dt1").val();
        var expres = $("#expres1").val();
        var expresdt = $("#expresdt1").val();
        if (exp_dt != '' && expres!= '') {
          document.getElementById("shwdtlsid").style.display = "block";
        }
        if( exp_dt != ''){
          $.ajax({
            url:"ajaxchkdup.php",
             type: "POST",
            data:{action : "checkdup",empnm:empnm,projectnm:projectnm,subproject:subproject,exp_dt:exp_dt,expres:expres,expresdt:expresdt},
            
            success:function(hulk) {
              var pd = $.trim(hulk);
              if (pd>='1') {
                $("#exp_dt1").css("border","2px solid #ec1313");
                $("#expres1").css("border","2px solid #ec1313");
                $("#expresdt1").css("border","2px solid #ec1313");
                alert("This expense already exist");
                $("#dupck1").val("duplicate");
                return false;
              }else{
                $("#exp_dt1").css("border","");
                $("#expres1").css("border","");
                $("#expresdt1").css("border","");
                $("#dupck1").val("not");
              }
            }
          });
        }
      })
        $("#exp_dt1").on('blur', function(event) {
        var empnm = $("#empnm").val();
        var projectnm = $("#projectnm").val();
        var subproject = $("#subprojectid").val();
        var exp_dt = $("#exp_dt1").val();
        var expres = $("#expres1").val();
        var expresdt = $("#expresdt1").val();
        if (exp_dt != '' && expres!= '') {
          document.getElementById("shwdtlsid").style.display = "block";
        }
        if( exp_dt != ''){
          $.ajax({
            url:"ajaxchkdup.php",
             type: "POST",
            data:{action : "checkdup",empnm:empnm,projectnm:projectnm,subproject:subproject,exp_dt:exp_dt,expres:expres,expresdt:expresdt},
            
            success:function(hulk) {
              var pd = $.trim(hulk);
              if (pd>='1') {
                $("#exp_dt1").css("border","2px solid #ec1313");
                $("#expres1").css("border","2px solid #ec1313");
                $("#expresdt1").css("border","2px solid #ec1313");
                alert("This expense already exist");
                $("#dupck1").val("duplicate");
                return false;
              }else{
                $("#exp_dt1").css("border","");
                $("#expres1").css("border","");
                $("#expresdt1").css("border","");
                $("#dupck1").val("not");
              }
            }
          });
        }
      })  
      function showdtls(dataid){
        var empnm = $("#empnm").val();
        var exp_dt = $("#exp_dt1").val();
        var expres = $("#expres1").val();
        var expresdt = $("#expresdt1").val();
        if( empnm =='')
          { 
            $('#empnm').css("border","2px solid #ec1313");
            alert("Enter Request For Name");
            $('#empnm').focus();
            return false;
          }
          $.ajax({
            url: "ajaxchkdup.php",
            type: "POST",
            data: {action : "empdtls",empnm:empnm,exp_dt:exp_dt,expres:expres,expresdt:expresdt},
            success: function(res){
           // document.getElementById("emplist").style.display = "block";

            $("#myModal").modal('show');
              var pd = $.trim(res);
              $(".modal-body").html(pd);
            }
          });
        }

      function alldetails(jourid,headid,subproid){
         var jourid = jourid;
         var headid = headid;
         var subproid = subproid;
          $.ajax({
            url: "ajaxchkdup.php",
            type: "POST",
            data: {action : "expdtls",jourid:jourid,headid:headid,subproid:subproid},
            success: function(res){

            $("#myModal3").modal('show');
              var pd = $.trim(res);
              $(".modal-body3").html(pd);
            }
          });
        }
         $("#projectnm").change(function(){
          var projectnm = $("#projectnm").val();
          if( projectnm != ''){
            $.ajax({
              url:"projectnm.php",
              data:{pnm:projectnm},
              type:'POST',
              success:function(hulk) {
                var pd = $.trim(hulk);
                $("#subprojectid").html(pd);
              }
            });
          }
        })
      //  ############  ##############  all new for expense reason  ##########  #####
      $("#expres1").change(function(){
        $("#expresdt1").val('');
        var expres = $("#expres1").val();
        if(expres == '')
        {
          alert("Expense reason can not be empty");
          $('#expres').focus();
          $("#expresdt1").val("");
          return false;
        }
        if( expres != '')
        {
          $.ajax({
            url:"expres.php",
            data:{exp:expres},
            type:'POST',
            success:function(hulk){
              var pd = $.trim(hulk);
              $("#expresdt1").html(pd);
            }
          });
        }
      })
      function deleteattach(val){
        var delattach = 'delattach';
        if(confirm('Are you sure you want to remove this record ?'))
        {
            $.ajax({
                url:"ajax_expense.php",
                data:{val:val,delattach:delattach},
                type:'POST',
                success:function(data) {
                    if(data == 1){
                        alert("Remove Successfully");
                        location.reload();
                        $('#totl_amnt').val(restamt);
                    }else if(data == 2){
                        alert("Please Try Again");
                    }
                }
            });
        }
      }
      //######### ##### all new for expense reason ####### 
    </script>
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript               -->
    <script src="../../js/startmin.js"></script>
    <script type="text/javascript">
      $(function () {
          $("a[class='Update']").click(function () {
              $("#MyPopup").modal("show");
              return false;
          });
        });

    </script>
        <script src="../../js/custom-menu.js"></script>
    </body>
  </html>