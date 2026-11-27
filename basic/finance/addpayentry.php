<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
  if (isset($_POST['cnfrm'])) {
    $bnkimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $created_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    $upqr = mysqli_query($con, "UPDATE `fin_banking_imports` SET `is_pay_aprvd`='1' WHERE `id`='$bnkimpid'");
    if ($upqr) {
      $updstat = mysqli_query($con, "UPDATE `fin_payment_entry` SET `pay_approval_stat`='1',`frst_apprv`='$created_by',`frst_apprv_date`='$created_on' WHERE `id`='$peid' AND `bnkimprt_id`='$bnkimpid'");
      if ($updstat) {
?>
<script type="text/javascript">
  alert("Payment Approved Successfully & Pending For Final Confirmation");
  window.close();
  window.opener.location.reload();
</script>
  
<?php  
      }
    }
  }
?>

<?php
  // if(isset($_POST['paysbmt'])) // Add query
  // { 

  //   // $unique_code = mysqli_real_escape_string($con, $_POST['unique_code']);
  //   $bankacc_id = mysqli_real_escape_string($con, $_POST['bankacc_id']);
  //   $preqnum = mysqli_real_escape_string($con, $_POST['preqnum']);
  //   $preqdate = mysqli_real_escape_string($con, $_POST['preqdate']);
  //   $preqby = mysqli_real_escape_string($con, $_POST['preqby']);
  //   $preqbyid = mysqli_real_escape_string($con, $_POST['preqbyid']);
  //   $trnsc_type = mysqli_real_escape_string($con, $_POST['trnsc_type']);
  //   $orgnsn_name = mysqli_real_escape_string($con, $_POST['orgnsn_name']);
  //   $trnscto = mysqli_real_escape_string($con, $_POST['trnscto']);
  //   // if ($trnscto == "Owner Withdraw" || $trnscto == "EMI" || $trnscto == "GST") {
  //   //   $projectnm = 0;
  //   //   $subprjnm = 0;
  //   //   $billmile = 0;
  //   // }
  //   // else {
  //   //   $projectnm = mysqli_real_escape_string($con, $_POST['projectnm']);
  //   //   $subprjnm = mysqli_real_escape_string($con, $_POST['subprjnm']);
  //   //   $billmile = mysqli_real_escape_string($con, $_POST['billmile']);
  //   // }
  //   $payee_nm = mysqli_real_escape_string($con, $_POST['payee_nm']);
  //   $reqamt = mysqli_real_escape_string($con, $_POST['reqamt']);
  //   $paidamt = mysqli_real_escape_string($con, $_POST['paidamt']);
  //   $created_by = $_SESSION['ERP_SESS_ID'];
  //   $created_on = date('Y-m-d H:i:s');

  //   // Main Payment Entry Table Insertion
  //   $insqry = mysqli_query($con, "INSERT INTO `fin_payment_entry` (`statement_id`, `bankacc_id`, `preqnum`, `preqdate`, `preqby`, `preqbyid`, `trnsc_type`, `orgnsn_name`, `trnscto`, `projectnm`, `subprjnm`, `billmile`, `payee_nm`, `reqamt`, `paidamt`, `created_by`, `created_on`, `status`) VALUES ('$unique_code', '$bankacc_id', '$preqnum', '$preqdate', '$preqby', '$preqbyid', '$trnsc_type', '$orgnsn_name', '$trnscto', '$projectnm', '$subprjnm', '$billmile', '$payee_nm', '$reqamt', '$paidamt', '$created_by', '$created_on', '1')");

  //   if ($insqry) {

  //     if ($trnscto == "Vendor") { // If Transaction Type is 'Vendor'
  //       $vendornm = mysqli_real_escape_string($con, $_POST['vendornm']);
  //       $crlimit = mysqli_real_escape_string($con, $_POST['crlimit']);
  //       $dtcrbal = mysqli_real_escape_string($con, $_POST['dtcrbal']);
  //       $jobodrnum = mysqli_real_escape_string($con, $_POST['jobodrnum']);
  //       $jobodrval = mysqli_real_escape_string($con, $_POST['jobodrval']);

  //       $vndrinqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_vendor` (`unq_code`, `reqnum`, `vendornm`, `crlimit`, `dtcrbal`, `jobodrnum`, `jobodrval`, `status`) VALUES ('$unique_code', '$preqnum', '$vendornm', '$crlimit', '$dtcrbal', '$jobodrnum', '$jobodrval', '1')");
  //     }

  //     else if ($trnscto == "Supplier") { // If Transaction Type is 'Supplier'
  //       $splrnm = mysqli_real_escape_string($con, $_POST['splrnm']);
  //       $po_num = mysqli_real_escape_string($con, $_POST['po_num']);

  //       $splrqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_supplier` (`unq_code`, `reqnum`, `splrnm`, `po_num`, `status`) VALUES ('$unique_code', '$preqnum', '$splrnm', '$po_num', '1')");
  //     }

  //     else if ($trnscto == "Transporter") { // If Transaction Type is 'Transporter'
  //       $trnsprtr_name = mysqli_real_escape_string($con, $_POST['trnsprtr_name']);
  //       $crdtlmt = mysqli_real_escape_string($con, $_POST['crdtlmt']);
  //       $dbtcrbal = mysqli_real_escape_string($con, $_POST['dbtcrbal']);

  //       $trnsptqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_transporter` (`unq_code`, `reqnum`, `trnsprtr_name`, `crdtlmt`, `dbtcrbal`, `status`) VALUES ('$unique_code', '$preqnum', '$trnsprtr_name', '$crdtlmt', '$dbtcrbal', '1')");
  //     }

  //     else if ($trnscto == "Employee") { // If Transaction Type is 'Employee'
  //       $empnm = mysqli_real_escape_string($con, $_POST['empnm']);
  //       $empcode = mysqli_real_escape_string($con, $_POST['empcode']);

  //       $empsqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_employee` (`unq_code`, `reqnum`, `empnm`, `empcode`, `status`) VALUES ('$unique_code', '$preqnum', '$empnm', '$empcode', '1')");
  //     }

  //     else if ($trnscto == "Owner Withdraw") { // If Transaction Type is 'Owner Withdraw'
  //       $owname = mysqli_real_escape_string($con, $_POST['owname']);

  //       $ownrwdqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_owner_withdraw` (`unq_code`, `reqnum`, `owname`, `status`) VALUES ('$unique_code', '$preqnum', '$owname', '1')");
  //     }

  //     else if ($trnscto == "EMI") { // If Transaction Type is 'EMI'
  //       $loanaccno = mysqli_real_escape_string($con, $_POST['loanaccno']);
  //       $bknconm = mysqli_real_escape_string($con, $_POST['bknconm']);
  //       $bnknbfco = mysqli_real_escape_string($con, $_POST['bnknbfco']);
  //       $reqprddt = mysqli_real_escape_string($con, $_POST['reqprddt']);

  //       $emitqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_emi` (`unq_code`, `reqnum`, `loanaccno`, `bknconm`, `bnknbfco`, `reqprddt`, `status`) VALUES ('$unique_code', '$preqnum', '$loanaccno', '$bknconm', '$bnknbfco', '$reqprddt', '1')");
  //     }

  //     else if ($trnscto == "GST") { // If Transaction Type is 'GST'
  //       $gstinno = mysqli_real_escape_string($con, $_POST['gstinno']);
  //       $statenm = mysqli_real_escape_string($con, $_POST['statenm']);

  //       $gsttqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_gst` (`unq_code`, `reqnum`, `gstinno`, `statenm`, `status`) VALUES ('$unique_code', '$preqnum', '$gstinno', '$statenm', '1')");
  //     }

  //     else if ($trnscto == "Others") { // If Transaction Type is 'Others'
  //       $othrhead = mysqli_real_escape_string($con, $_POST['othrhead']);
  //       $msgrmks = mysqli_real_escape_string($con, $_POST['msgrmks']);

  //       $othersqr = mysqli_query($con, "INSERT INTO `fin_payment_entry_others` (`unq_code`, `reqnum`, `othrhead`, `msgrmks`, `status`) VALUES ('$unique_code', '$preqnum', '$othrhead', '$msgrmks', '1')");
  //     }
    ?>
    
    <!-- <script type="text/javascript">
      alert("Payment Entry Details Added Successfully");
      window.close();
      window.opener.location.reload();
    </script> -->

    <?php 
      //$msg = "Payment Entry Details Added Successfully";
  //   }
  // }
?>

<?php 
  // if(isset($_POST['uppaysbmt'])) // Update query
  // {
  //   $bimpid = $_GET['bimpid'];
  //   $peid = $_GET['peid'];
  //   $orgnsn_name = mysqli_real_escape_string($con, $_POST['orgnsn_name']);
  //   $trnscto = mysqli_real_escape_string($con, $_POST['trnscto']);
  //   if ($trnscto == "Owner Withdraw" || $trnscto == "EMI" || $trnscto == "GST") {
  //     $projectnm = 0;
  //     $subprjnm = 0;
  //     $billmile = 0;
  //   }
  //   else {
  //     $projectnm = mysqli_real_escape_string($con, $_POST['projectnm']);
  //     $subprjnm = mysqli_real_escape_string($con, $_POST['subprjnm']);
  //     $billmile = mysqli_real_escape_string($con, $_POST['billmile']);
  //   }

  //   $up = mysqli_query($con, "UPDATE `fin_payment_entry` SET `orgnsn_name`='$orgnsn_name', `trnscto`='$trnscto', `projectnm`='$projectnm', `subprjnm`='$subprjnm', `billmile`='$billmile' WHERE `id`='$peid'");

  //   if ($up) {
  //     if ($trnscto == "Vendor") { // If Transaction Type is 'Vendor'
  //       $unqcd = mysqli_real_escape_string($con, $_POST['unqcd']);
  //       $vendornm = mysqli_real_escape_string($con, $_POST['vendornm']);

  //       $vndrupqr = mysqli_query($con, "UPDATE `fin_payment_entry_vendor` SET `vendornm`='$vendornm' WHERE `unq_code`='$unqcd'");
  //     }

  //     else if ($trnscto == "Supplier") { // If Transaction Type is 'Supplier'
  //       $unq_cd = mysqli_real_escape_string($con, $_POST['unq_cd']);
  //       $splrnm = mysqli_real_escape_string($con, $_POST['splrnm']);
  //       $po_num = mysqli_real_escape_string($con, $_POST['po_num']);

  //       $splrupqr = mysqli_query($con, "UPDATE `fin_payment_entry_supplier` SET `splrnm`='$splrnm', `po_num`='$po_num' WHERE `unq_code`='$unq_cd'");
  //     }

  //     else if ($trnscto == "Transporter") { // If Transaction Type is 'Transporter'
  //       $uncd = mysqli_real_escape_string($con, $_POST['uncd']);
  //       $trnsprtr_name = mysqli_real_escape_string($con, $_POST['trnsprtr_name']);

  //       $trnsupqr = mysqli_query($con, "UPDATE `fin_payment_entry_transporter` SET `trnsprtr_name`='$trnsprtr_name' WHERE `unq_code`='$uncd'");
  //     }

  //     else if ($trnscto == "Employee") {
  //       $un_cd = mysqli_real_escape_string($con, $_POST['un_cd']);
  //       $empnm = mysqli_real_escape_string($con, $_POST['empnm']);
  //       $empcode = mysqli_real_escape_string($con, $_POST['empcode']);

  //       $emplupqr = mysqli_query($con, "UPDATE `fin_payment_entry_employee` SET `empnm`='$empnm', `empcode`='$empcode' WHERE `unq_code`='$un_cd'");
  //     }

  //     else if ($trnscto == "Owner Withdraw") {
  //       $unqcode = mysqli_real_escape_string($con, $_POST['unqcode']);
  //       $owname = mysqli_real_escape_string($con, $_POST['owname']);

  //       $ownrwdupqr = mysqli_query($con, "UPDATE `fin_payment_entry_owner_withdraw` SET `owname`='$owname' WHERE `unq_code`='$unqcode'");
  //     }

  //     else if ($trnscto == "EMI") {
  //       $unq_code = mysqli_real_escape_string($con, $_POST['unq_code']);
  //       $loanaccno = mysqli_real_escape_string($con, $_POST['loanaccno']);
  //       $bknconm = mysqli_real_escape_string($con, $_POST['bknconm']);
  //       $bnknbfco = mysqli_real_escape_string($con, $_POST['bnknbfco']);
  //       $reqprddt = mysqli_real_escape_string($con, $_POST['reqprddt']);

  //       $emiupqr = mysqli_query($con, "UPDATE `fin_payment_entry_emi` SET `loanaccno`='$loanaccno', `bknconm`='$bknconm', `bnknbfco`='$bnknbfco', `reqprddt`='$reqprddt' WHERE `unq_code`='$unq_code'");
  //     }

  //     else if ($trnscto == "GST") {
  //       $ucd = mysqli_real_escape_string($con, $_POST['ucd']);
  //       $gstinno = mysqli_real_escape_string($con, $_POST['gstinno']);
  //       $statenm = mysqli_real_escape_string($con, $_POST['statenm']);

  //       $gstupqr = mysqli_query($con, "UPDATE `fin_payment_entry_gst` SET `gstinno`='$gstinno', `statenm`='$statenm' WHERE `unq_code`='$ucd'");
  //     }

  //     else if ($trnscto == "Others") {
  //       $u_cd = mysqli_real_escape_string($con, $_POST['u_cd']);
  //       $othrhead = mysqli_real_escape_string($con, $_POST['othrhead']);
  //       $msgrmks = mysqli_real_escape_string($con, $_POST['msgrmks']);

  //       $othrsupqr = mysqli_query($con, "UPDATE `fin_payment_entry_gst` SET `othrhead`='$othrhead', `msgrmks`='$msgrmks' WHERE `unq_code`='$u_cd'");
  //     }
    ?>

    <!-- <script type="text/javascript">
      alert("Payment Entry Details Updated Successfully");
      window.close();
      window.opener.location.reload();

      // window.opener.location.href="panel/mytask.php;
      // window.location.href="panel/mytask.php;
    </script> -->

    <?php 
      // $msg = "Payment Entry Details Updated Successfully";
  //   }
  // }
?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo "Update Payment Assignment"; } else if (isset($_GET['bimpid'])) { echo "Add Payment Assignment"; } ?> : Suryam Group</title>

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

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
   
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    

    <!-- Form fetching according to the dropdown selection during Edit/Update -->
    <script>
      <?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { ?>

        $(document).ready(function() {
          var trnscto = $("#trnscto").val();
          
          if(trnscto == "Vendor") {
            $.ajax({
              url:"vendor_payreq.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Supplier") {
            $.ajax({
              url:"supplier_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Transporter") {
            $.ajax({
              url:"transporter_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Withdraw") {
            $.ajax({
              url:"owner_withdraw_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          // else if(trnscto == "EMI") {
          //   $.ajax({
          //     url:"emi_pay.php",
          //     data:{bimpid:<?php // echo $_GET['bimpid'];?>,peid:<?php // echo $_GET['peid'];?>},
          //     type:'GET',
          //     success:function(response) {
          //       var resp = $.trim(response);
          //       $("#showPForm").html(resp);
          //     }
          //   });
          // }
          else if(trnscto == "GST") {
            $.ajax({
              url:"gst_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Collection") {
            $.ajax({
              url:"collection_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Expense") {
            $.ajax({
              url:"expense_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Rent") {
            $.ajax({
              url:"rent_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "DD") {
            $.ajax({
              url:"dd_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "FD") {
            $.ajax({
              url:"fd_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Cheque") {
            $.ajax({
              url:"cheque_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Salary Advance") {
            $.ajax({
              url:"saladv_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Loan Advance") {
            $.ajax({
              url:"loanadv_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Asset Finance") {
            $.ajax({
              url:"assetfin_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "LC Processing") {
            $.ajax({
              url:"<?php echo SITE_URL; ?>/basic/finance/payment_assign/LC_processing_pay_assign/lc_processing_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Salary Processing") {
            $.ajax({
              url:"sp_processing_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Loan Assignment") {
            $.ajax({
              url:"loan_assign_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          else if(trnscto == "Others") {
            $.ajax({
              url:"others_pay.php",
              data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>},
              type:'GET',
              success:function(response) {
                var resp = $.trim(response);
                $("#showPForm").html(resp);
              }
            });
          }
          // Code Added by Amit Mishra on 03-09-2022
          else if(trnscto == "Operator"){
            var bimpID = "<?php echo $_GET['bimpid']; ?>";
            var peID = "<?php echo $_GET['peid']; ?>";
            var preqNum = $("#preqnum").val();

            $.ajax({
              url:"operator_payment/ajaxOperators_pay.php",
              //data:{bimpid:<?php echo $_GET['bimpid'];?>,peid:<?php echo $_GET['peid'];?>,reqnum:preqnum},
              data:{bimpid:bimpID,peid:peID,reqnum:preqNum},
              type:'POST',
              success:function(response) {
                //var resp = $.trim(response);
                $("#showPForm").html(response);
              }
            });
          }
          else {
            $("#showPForm").html('');
          }
        });
      <?php } ?>
    </script>
    <!-- End of form fetching according to the dropdown selection during Edit/Update -->

    <!-- Fetch of Sub-Project As Per Project Selection -->
    <script>
      $(document).ready(function() {
        $("#projectnm").change(function() { 
          var prjid = $(this).val();
          if(prjid != "") {
            $.ajax({
              url:"getsubprj.php",
              data:{projectnm:prjid},
              type:'POST',
              success:function(response) {
                var resp = $.trim(response);
                $("#subprjnm").html(resp);
              }
            });
          } else {
            $("#subprjnm").html("<option value=''>Select A Valid Project Name</option>");
          }
        });
      });
    </script>
    <!-- End of fetching of Sub-Project -->

    <!-- Fetch of Billing Milestone As Per Project Selection -->
    <script>
      $(document).ready(function() {
        $("#projectnm").change(function() { 
          var prjid = $(this).val();
          if(prjid != "") {
            $.ajax({
              url:"getbillmile.php",
              data:{projectnm:prjid},
              type:'POST',
              success:function(result) {
                var res = $.trim(result);
                $("#billmile").html(res);
              }
            });
          } else {
            $("#billmile").html("<option value=''>Select A Valid Project Name</option>");
          }
        });
      });
    </script>
    <!-- End of fetching of Billing Milestone -->

  </head>
  
  <body>
    <div id="wrapper">
      <div id="page-wrapper" style="margin-left: 0;">
        <div class="row" style="margin-top: -35px;">
          <div class="col-lg-12">
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo "Update Payment Assignment"; } else if(isset($_GET['bimpid'])) { echo "Payment Assignment"; } ?></h3>
          </div>
          <!-- /.col-lg-12 -->
        </div>
      
        <!-- /.row -->
        <div class="row" style="margin: 10px;">
        <!-- Body Starts Here -->
          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <form name="form" method="post" class="forms-sample" style="margin-left: 5px;">
            <legend><h5 style="color: #008787;">Uploaded Payment Details</h5></legend>
            <?php
              if (isset($_GET['bimpid'])) {
                $bimpid = $_GET['bimpid'];
                $dtlsqr = mysqli_query($con, "SELECT x.*,y.* FROM `fin_banking_imports` x, `fin_statement_preview` y WHERE x.`preview_id`=y.`id` AND x.`id`='$bimpid' AND y.`status`='1'");
                $fthimps = mysqli_fetch_object($dtlsqr);
              }
            ?>
            <fieldset>
              <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="display: none;">
                  <div class="form-group">
                    <label for="stmnt_prvw">Statement Preview ID</label>
                    <input type="text" class="form-control" name="stmnt_prvw" id="stmnt_prvw" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->preview_id; } ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="preqnum">Payment Request No.</label>
                    <input type="text" class="form-control" name="preqnum" id="preqnum" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->pr_num; } ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="pay_orgnstn">Payment Under Organisation</label>
                    <select class="form-control" name="pay_orgnstn" id="pay_orgnstn" readonly>
                      <?php
                        if (isset($_GET['bimpid'])) {
                          $orgnid = $fthimps->orgnstn_id;
                          $orgqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$orgnid'");
                          $fthorg = mysqli_fetch_object($orgqr);
                          echo "<option value='".$fthorg->id."'>".$fthorg->organisation."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="pay_bnkacc">Payment Under Bank Account</label>
                    <select class="form-control" name="pay_bnkacc" id="pay_bnkacc" readonly>
                      <?php
                        if (isset($_GET['bimpid'])) {
                          $bnkaccid = $fthimps->bnkacc_id;
                          $bnkqr = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `id`='$bnkaccid'");
                          $fthbacc = mysqli_fetch_object($bnkqr);
                          echo "<option value='".$fthbacc->id."'>".$fthbacc->accnm."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="preqdate">Request Date</label>
                    <input type="text" name="preqdate" id="preqdate" class="form-control" value="" readonly>
                  </div>
                </div> -->
                <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="preqby">Request By</label>
                    <input type="text" class="form-control" name="preqby" id="preqby" value="" readonly>
                  </div>
                </div> -->
                <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="display: none;">
                  <div class="form-group">
                    <label for="preqbyid">Request By ID</label>
                    <input type="text" class="form-control" name="preqbyid" id="preqbyid" value="" readonly>
                  </div>
                </div> -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="trnsc_type">Payment Transaction Type</label>
                    <input type="text" class="form-control" name="trnsc_type" id="trnsc_type" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->transac_type; } ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="trnscto">Transaction To/Type</label>
                    <select class="form-control" name="trnscto" id="trnscto" readonly>
                    <?php
                      if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
                        echo "<option value='".$row->trnscto."'>".$row->trnscto."</option>";
                      }
                      else { 
                    ?>
                      <option value="">--- Select Transaction To/Type ---</option>
                      <option value="Supplier">Supplier</option>
                      <option value="Vendor">Vendor</option>
                      <option value="Transporter">Transporter</option>
                      <option value="GST">GST</option>
                      <option value="Withdraw">Withdraw</option>
                      <!-- <option value="EMI">EMI</option> -->
                      <option value="Collection">Collection</option>
                      <option value="Expense">Expense</option>
                      <option value="Rent">Rent</option>
                      <option value="Salary Advance">Salary Advance</option>
                      <option value="Loan Advance">LoanLoan Advance</option>
                      <option value="Asset Finance">Asset Finance</option>
                      <option value="Others">Others</option>
                    <?php } ?>
                    </select>
                  </div>
                </div>
                
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="payee_nm">Payee Name</label>
                    <input type="text" class="form-control" name="payee_nm" id="payee_nm" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->payee_name; } ?>" readonly>
                  </div>
                </div>
                <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="reqamt">Request Amount</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" class="form-control" name="reqamt" id="reqamt" placeholder="9999.99" autocomplete="off" readonly>
                    </div>
                  </div>
                </div> -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                  <div class="form-group">
                    <label for="paidamt">Paid/Approved Amount</label>
                    <div class="input-group">
                      <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                      <input type="text" class="form-control" name="paidamt" id="paidamt" value="<?php if (isset($_GET['bimpid'])) { echo $fthimps->transac_amt; } ?>" readonly>
                    </div>
                  </div>
                </div>
              </div>

              <div id="showPForm">
                
              </div>
            
              <div class="row">
                <div class="col-lg-12"> 
                  <div class="form-group">
                    <input type="submit" name="cnfrm" id="cnfrm" value="APPROVE & PASS" class="btn btn-success mr-2" style="margin-top: 15px; margin-bottom: 30px; float: right;">
                  </div>
                </div>
              </div>
            </fieldset>
          </form>
        <!-- //Body Ends Here -->     
        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

  </body>
</html>
