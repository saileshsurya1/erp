<?php
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
  include_once('../../workflownotif.php'); //-for noftification
?>

  <!--
  ::Page Nomenclature::

  # Module Name: Finance Module
  # Page Name: beneficiary_acuntlist.php
  # About Page: This page is used for Beneficiary Account.
  # Creation By: Puja Verma
  # Creation Date: 11/07/2022
  # Modification Date: 22-09-23
  # Modification By: Puja Verma 
  # Table Name : fin_beneficiary_accuntdtls
  -->

<?php
  $menuid = $_GET['menuid']; //=manu id 
  $sessionid=$_SESSION['ERP_SESS_ID'];
  $getempfullnm = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id` = '$sessionid'");
  $ftchempnm = $getempfullnm->fetch_object();
  $empfull_name = $ftchempnm->fullname; //= employee full name

  $deptid = getdeptid($con, $sessionid); //= department id
  $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

  $created_at = date('Y-m-d H:i:s');
  $created_time = date('H:i:s');

  if(isset($_POST['submit'])) // Add query
  {
    $subtype = mysqli_real_escape_string($con, $_POST['subtype']);
    $beneficiary_nm = mysqli_real_escape_string($con, $_POST['beneficiary_nm']);
    $accunt_type = mysqli_real_escape_string($con, $_POST['accunt_type']);
    $domtic_ifsc = mysqli_real_escape_string($con, $_POST['domtic_ifsc']);
    $swift_code = mysqli_real_escape_string($con, $_POST['swift_code']);
    if($accunt_type == 'Domestic'){
      $account_no = mysqli_real_escape_string($con, $_POST['domtic_account_no']);
      $banknm = mysqli_real_escape_string($con, $_POST['domtic_banknm']);
      $branchnam = mysqli_real_escape_string($con, $_POST['domtic_branchnam']);
      $domtic_ifsc = mysqli_real_escape_string($con, $_POST['domtic_ifsc']);
      $swift_code = '';

    }else{
      $account_no = mysqli_real_escape_string($con, $_POST['intrntnal_account_no']);
      $banknm = mysqli_real_escape_string($con, $_POST['intrntnal_banknm']);
      $branchnam = mysqli_real_escape_string($con, $_POST['intrntnal_branchnam']);
      $domtic_ifsc = '';
      $swift_code = mysqli_real_escape_string($con, $_POST['swift_code']);
    }

    //////////////////////////Bank Details Attachment/////////////////////////////
    if($_FILES['bnkdtls_attch']['name'] !='' && !empty($_FILES['bnkdtls_attch']['name'])){

    $bnkfile = pathinfo($_FILES['bnkdtls_attch']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $bnkext = pathinfo($_FILES['bnkdtls_attch']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $bnkdtls_attch = $bnkfile.'-'.time().'.'.$bnkext;
    move_uploaded_file($_FILES["bnkdtls_attch"]["tmp_name"], 'images/bnkdtls_attch/'.$bnkdtls_attch);
    }  else{
      $bnkdtls_attch="";
    }

    //////////////////////////Bhim Screenshot Attachment/////////////////////////////
    if($_FILES['bhimscrnshot_attch']['name']!= '' && !empty($_FILES['bhimscrnshot_attch']['name'])){
      $bhim_file = pathinfo($_FILES['bhimscrnshot_attch']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $bhim_ext = pathinfo($_FILES['bhimscrnshot_attch']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $bhimscrnshot_attch = $bhim_file.'-'.time().'.'.$bhim_ext;
      move_uploaded_file($_FILES["bhimscrnshot_attch"]["tmp_name"], 'images/bhimscreenshot_attch/'.$bhimscrnshot_attch);
    }else{
        $bhimscrnshot_attch="";
    }

    $result = mysqli_query($con,"SELECT * FROM `fin_beneficiary_accuntdtls`  WHERE account_no = '$account_no' ");
    if(mysqli_num_rows($result) > 0)
    {
      $errormsg = "Account number already exists";
    }else{

      $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
      $created_byid = $_SESSION['ERP_SESS_ID'];
      $creation_on = date('Y-m-d');

      $insqry = mysqli_query($con, "INSERT INTO `fin_beneficiary_accuntdtls`(`subtype`, `beneficiary_nm`, `accunt_type`, `account_no`, `banknm`, `branchnam`, `domtic_ifsc`, `swift_code`, `bnkdtls_attch`, `bhimscrnshot_attch`, `reqmsg`, `created_by`, `creation_on`,`apvl_status`,`stage_no`) VALUES ('$subtype', '$beneficiary_nm', '$accunt_type', '$account_no', '$banknm', '$branchnam', '$domtic_ifsc', '$swift_code', '$bnkdtls_attch', '$bhimscrnshot_attch', '$reqmsg', '$created_byid', '$creation_on','0','0')");

      $last_id = mysqli_insert_id($con);
      if ($insqry) {
        //$msg = "Successfully Added ";
        $query1 = mysqli_query($con, "INSERT INTO `fin_beneficiary_accunt_apvl` (`benficary_acunt_id`, `aprvl_stage`, `aprvl_id`, `apvl_attch`, `msg`,`ip_address`,`created_at`,`created_time`,`created_by`, `remarks`,`act_status`, `updated_on`)VALUES('$last_id','0', '$sessionid', '','', '$ip_address', '$created_at','$created_time','$sessionid','','0','$created_at')");

        //=========Work Flow Notification============
        $stage_no = 0;
        $apvl_status = 0;
        $page_url = "master_fin/beneficiary/beneficiary_acuntlist.php";
        $employeeid = getapprover($con, $menuid, $stage_no, $apvl_status, '', '', $deptid, '',$sessionid);
        $notificationmsg = "New Beneficiary Account- " .$account_no. " is Created  by :  " . $empfull_name . " and pending for Approval in your side. "; 
        sendWfnotification($con,$notificationmsg,$last_id,"Beneficiary", '', '',$employeeid,$page_url,$sessionid);
        //=========Work Flow Notification============
        echo "<script>alert('Beneficiary Account Added Successfully.');window.location.replace('beneficiary_acuntlist.php');</script>";
      }

      else {
        $errormsg = "Unable To Add Details";
      }
    }
  }

  if(isset($_POST['updatesbmt'])) // Update query
  {
    $id = $_GET['id'];
    $subtype = mysqli_real_escape_string($con, $_POST['subtype']);
    $beneficiary_nm = mysqli_real_escape_string($con, $_POST['beneficiary_nm']);
    $accunt_type = mysqli_real_escape_string($con, $_POST['accunt_type']);
    $domtic_ifsc = mysqli_real_escape_string($con, $_POST['domtic_ifsc']);
    $swift_code = mysqli_real_escape_string($con, $_POST['swift_code']);
    if($accunt_type == 'Domestic'){
      $account_no = mysqli_real_escape_string($con, $_POST['domtic_account_no']);
      $banknm = mysqli_real_escape_string($con, $_POST['domtic_banknm']);
      $branchnam = mysqli_real_escape_string($con, $_POST['domtic_branchnam']);
      $domtic_ifsc = mysqli_real_escape_string($con, $_POST['domtic_ifsc']);
      $swift_code = '';

    }else{
      $account_no = mysqli_real_escape_string($con, $_POST['intrntnal_account_no']);
      $banknm = mysqli_real_escape_string($con, $_POST['intrntnal_banknm']);
      $branchnam = mysqli_real_escape_string($con, $_POST['intrntnal_branchnam']);
      $domtic_ifsc = '';
      $swift_code = mysqli_real_escape_string($con, $_POST['swift_code']);
    }
    //////////////////////////Bank Details Attachment/////////////////////////////
    if($_POST['oldbnkdtls_attch']!='' && $_FILES['bnkdtls_attch']['name']== FALSE) {
      $bnkdtls_attch = $_POST['oldbnkdtls_attch']; // old value
    }
    else if($_FILES['bnkdtls_attch']['name'] !='') {
      $bnkfile = pathinfo($_FILES['bnkdtls_attch']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $bnkext = pathinfo($_FILES['bnkdtls_attch']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $bnkdtls_attch = $bnkfile.'-'.time().'.'.$bnkext;
      move_uploaded_file($_FILES["bnkdtls_attch"]["tmp_name"], 'images/bnkdtls_attch/'.$bnkdtls_attch);
    } else {
      $bnkdtls_attch='';
    }

    //////////////////////////Bhim Screenshot Attachment/////////////////////////////
    if($_POST['oldbhimscrnshot_attch']!='' && $_FILES['bhimscrnshot_attch']['name']== FALSE) {
      $bhimscrnshot_attch = $_POST['oldbhimscrnshot_attch']; // old value
    }
    else if($_FILES['bhimscrnshot_attch']['name'] !='') {
      $bhim_file = pathinfo($_FILES['bhimscrnshot_attch']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $bhim_ext = pathinfo($_FILES['bhimscrnshot_attch']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $bhimscrnshot_attch = $bhim_file.'-'.time().'.'.$bhim_ext;
      move_uploaded_file($_FILES["bhimscrnshot_attch"]["tmp_name"], 'images/bhimscreenshot_attch/'.$bhimscrnshot_attch);
    } else{
      $bhimscrnshot_attch='';
    }
    $reqmsg = mysqli_real_escape_string($con, $_POST['reqmsg']);
    $created_byid = $_SESSION['ERP_SESS_ID'];
    $creation_on = date('Y-m-d');
    $updateqry = mysqli_query($con, "UPDATE `fin_beneficiary_accuntdtls` SET `subtype`='$subtype', `beneficiary_nm`='$beneficiary_nm', `accunt_type`='$accunt_type', `account_no`='$account_no', `banknm`='$banknm', `branchnam`='$branchnam', `domtic_ifsc`='$domtic_ifsc', `swift_code`='$swift_code', `bnkdtls_attch`='$bnkdtls_attch', `bhimscrnshot_attch`='$bhimscrnshot_attch', `reqmsg`='$reqmsg', `created_by`='$created_byid', `creation_on`='$creation_on', `apvl_status`='0',`stage_no`='0' WHERE id='$id' ");

    if ($updateqry) {
      //$msg = "Successfully Update ";
      $query1 = mysqli_query($con, "INSERT INTO `fin_beneficiary_accunt_apvl` (`benficary_acunt_id`, `aprvl_stage`, `aprvl_id`, `apvl_attch`, `msg`,`ip_address`,`created_at`,`created_time`,`created_by`, `remarks`,`act_status`, `updated_on`)VALUES('$id','0', '$sessionid', '','', '$ip_address', '$created_at','$created_time','$sessionid','','7','$created_at')");
      //=========Work Flow Notification============
      $last_id = $id;
      $stage_no = 0;
      $apvl_status = 0;
      $page_url = "master_fin/beneficiary/beneficiary_acuntlist.php";
      $employeeid = getapprover($con, $menuid, $stage_no, $apvl_status, '', '', $deptid, '',$sessionid);
      $notificationmsg = "New Beneficiary Account- " .$account_no. " is Updated  by :  " . $empfull_name . " and pending for Approval in your side. "; 
      sendWfnotification($con,$notificationmsg,$last_id,"Beneficiary", '', '',$employeeid,$page_url,$sessionid);
      //=========Work Flow Notification============
    } else {
      $errormsg = "Unable To Update Details";
    }
  }
?>
<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id`
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `fin_beneficiary_accuntdtls` WHERE `id`='$id'");
    $row = mysqli_fetch_object($fetch);
  }
?>
<?php 
  require_once ('../../new_header.php')  //== header 
?>
  <title>
    <?php 
    if(isset($_GET['id'])) { echo "Update Beneficiary Account"; } 
    else { echo "Add Beneficiary Account";} ?> : Suryam Group
  </title>
  <script>
    // Form Validation
    /*$(document).ready(function(){

      $("#submit").click(function(){*/
      function valid(){
        var subtype = $("#subtype").val();
        var beneficiary_nm = $("#beneficiary_nm").val();
        var accunt_type = $("#accunt_type").val();
        var domtic_account_no = $("#domtic_account_no").val();
        var domtic_banknm = $("#domtic_banknm").val();
        var domtic_branchnam = $("#domtic_branchnam").val();
        var domtic_ifsc = $("#domtic_ifsc").val();
        var intrntnal_account_no = $("#intrntnal_account_no").val();
        var intrntnal_banknm = $("#intrntnal_banknm").val();
        var intrntnal_branchnam = $("#intrntnal_branchnam").val();
        var swift_code = $("#swift_code").val();
        var bnkdtls_attch = $("#bnkdtls_attch").val();
        var bhimscrnshot_attch = $("#bhimscrnshot_attch").val();
        var reqmsg = $("#reqmsg").val();
        var domtic_reaccount_no = $("#reenter_account_no").val();
        var intrntnal_reaccount_no = $("#reenter_intrnal_account_no").val();

        if(subtype =='') {
          //$('#subtypediv').css("border","2px solid #ec1313");
          $('#subtypediv').focus();
          $('#subtypemsg' ).html("Select The SubType !");
          $('#errorsubtype').show().delay(6000).fadeOut();
          return false;
        }

        else if(beneficiary_nm =='') {

          //$('#beneficiary_nmdiv').css("border","2px solid #ec1313");
          $('#beneficiary_nmdiv').focus();
          $('#beneficiary_nmmsg' ).html("Select The Beneficiary !");
          $('#errorbeneficiary_nm').show().delay(6000).fadeOut();
          return false;
        }

        else if (accunt_type == '') {

          //$('#accunt_typediv').css("border","2px solid #ec1313");
          $('#accunt_typemsg' ).html("Select The Account Type !");
          $('#erroraccunt_type').show().delay(6000).fadeOut();
          $('#accunt_typediv').focus();
          return false;
        }
        else if (accunt_type == 'Domestic' && domtic_account_no == '') {
          $('#domtic_account_nomsg' ).html("Enter The Account Number !");
          $('#errordomtic_account_no').show().delay(6000).fadeOut();
          $('#domtic_account_no').focus();
          return false;
        }
        else if (accunt_type == 'Domestic' && domtic_reaccount_no == '') {
          $('#reenter_account_nomsg' ).html("Enter The Account Number !");
          $('#errorreenter_account_no').show().delay(6000).fadeOut();
          $('#reenter_account_no').focus();
          return false;
        }
        else if (domtic_reaccount_no != domtic_account_no) {
          $('#reenter_account_nomsg' ).html("Account number and Re-enter account number dose not match !");
          $('#errorreenter_account_no').show().delay(6000).fadeOut();
          $('#reenter_account_no').focus();
          return false;
        }
        
        else if (accunt_type == 'Domestic' && domtic_banknm == '') {
          $('#domtic_banknmmsg' ).html("Enter The Bank Name !");
          $('#errordomtic_banknm').show().delay(6000).fadeOut();
          $('#domtic_banknm').focus();
          return false;
        }
        else if (accunt_type == 'Domestic' && domtic_branchnam == '') {
          $('#domtic_branchnammsg' ).html("Enter The Branch Name !");
          $('#errordomtic_branchnam').show().delay(6000).fadeOut();
          $('#domtic_branchnam').focus();
          return false;
        }
        else if (accunt_type == 'Domestic' && domtic_ifsc=='') {
          $('#domtic_ifscmsg' ).html("Enter The IFSC Code !");
          $('#errordomtic_ifsc').show().delay(6000).fadeOut();
          $('#domtic_ifsc').focus();
          return false;
        }
        else if (accunt_type == 'International' && intrntnal_account_no == '') {
          $('#intrntnal_account_nomsg' ).html("Enter The Account Number !");
          $('#errorintrntnal_account_no').show().delay(6000).fadeOut();
          $('#intrntnal_account_no').focus();
          return false;
        }
        else if (accunt_type == 'International' && intrntnal_reaccount_no == '') {
          $('#reenter_intrnal_account_nomsg' ).html("Enter The Account Number !");
          $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
          $('#reenter_intrnal_account_no').focus();
          return false;
        }
        else if (intrntnal_reaccount_no != intrntnal_account_no) {
          $('#reenter_intrnal_account_nomsg' ).html("Account number and Re-enter account number dose not match !");
          $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
          $('#reenter_intrnal_account_no').focus();
          return false;
        }
        else if (accunt_type == 'International' && intrntnal_banknm == '') {
          $('#intrntnal_banknmmsg' ).html("Enter The Bank Name !");
          $('#errorintrntnal_banknm').show().delay(6000).fadeOut();
          $('#intrntnal_banknm').focus();
          return false;
        }
        else if (accunt_type == 'International' && intrntnal_branchnam == '') {
          $('#intrntnal_branchnammsg' ).html("Enter The Branch Name !");
          $('#errorintrntnal_branchnam').show().delay(6000).fadeOut();
          $('#intrntnal_branchnam').focus();
          return false;
        }
        else if (accunt_type == 'International' && swift_code=='') {
          $('#swift_codemsg' ).html("Enter The SWIFT Code !");
          $('#errorswift_code').show().delay(6000).fadeOut();
          $('#swift_code').focus();
          return false;
        }
        else if (bnkdtls_attch == '') {
          $('#bnkdtls_attchmsg' ).html("Provide Bank Details Attachment !");
          $('#errorbnkdtls_attch').show().delay(6000).fadeOut();
          $('#bnkdtls_attch').focus();
          return false;
        }
        else if (bhimscrnshot_attch == '') {
          $('#bhimscrnshot_attchmsg' ).html("Provide Bhim Screenshot Attachment !");
          $('#errorbhimscrnshot_attch').show().delay(6000).fadeOut();
          $('#bhimscrnshot_attch').focus();
          return false;
        }
        else if (reqmsg == '') {
          $('#reqmsgmsg' ).html("Enter Message Or Remarks !");
          $('#errorreqmsg').show().delay(6000).fadeOut();
          $('#reqmsg').focus();
          return false;
        }

        else {
          return true;
        }
      }
      /*});
    });*/
  </script>
  <!--start Beneficiary-->
  <script>
    function getBeneficiarydtls(){
       var sbtypid = $('#subtype').val();
       //alert(sbtypid);
       if(sbtypid!=''){
        $.ajax({
         url:'get_beneficiarydtls.php',
         data:{sbtypid:sbtypid},
         type:'POST',
         success:function(response){
            var resp = $.trim(response);
            $("#beneficiary_nm").html(resp);
          }
        });
      }
      else {
        $("#beneficiary_nm").html("<option value=''>Pick A Valid SubType</option>");
      }
    }
  </script>
  <script>
    $(document).ready(function() {   //allow only 11 char or digit
      $('input[name="domtic_ifsc"]').attr({ maxLength : 11 });
    });


    $(document).ready(function() {   //allow only number
      $('.numbr').each(function() {
        $(this).keyup(function(){
          this.value = this.value.replace(/[^0-9 ]/g,'');
        });
      });

      // $('.alphbt').each(function(){
      //   $(this).keyup(function(){
      //     this.value = this.value.replace(/^[a-zA-Z ]*$/,'');
      //   });

      // });
    });
  </script>
  <!--end Beneficiary -->
  <script>
    $(document).ready(function(){
      $('#accunt_type').change(function(){
        if (this.value == 'Domestic'){
          $('#domesticdtls').show();
          $('#internationaldtls').hide();
        }
        else if (this.value == 'International'){
          $('#internationaldtls').show();
          $('#domesticdtls').hide();
        }
        else{
          $('#domesticdtls').hide();
          $('#internationaldtls').hide();
        }
      });
    });
  </script>

  <?php if (isset($msg)) { ?>
    <script type="text/javascript">
       $(document).ready(function() {
        swal({
           title: 'FINANCE!',
           text: '<?= $msg; ?> !',
           type: 'success',
           confirmButtonColor: '#27934b',
           confirmButtonText: 'Ok'
         }).then((result) => {
           if (result.value == true) {
             window.location = "beneficiary_acuntlist.php";
           }
         });
       });
    </script>
    <?php 
  } 
  if (isset($errormsg)) { ?>
    <script type="text/javascript">
       $(document).ready(function() {
        swal({
           title: 'FINANCE!',
           text: '<?= $errormsg; ?> !',
           type: 'error',
           confirmButtonColor: '#b72727',
           confirmButtonText: 'Ok'
         }).then((result) => {
           if (result.value == true) {
             window.location = "beneficiary_acuntlist.php";
           }
         });
       });
    </script>
    <?php 
  } 
  ?>
  <div id="page-wrapper">
    <div class="container-fluid">
      <section class="top-sec">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder"><?php if(isset($_GET['id'])) { echo "Update Beneficiary Account"; } else { echo "Add Beneficiary Account"; } ?>
              <span class="float-right list_icon mt-1">
                <a href="##" onClick='javascript:location.href="beneficiary_acuntlist.php"'><i class="fa-duotone fa-square-left fa-xl"></i></a>
              </span>
           </h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>

        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php //if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            <form name="form" method="post" class="forms-sample" style="margin-left: 5px;" enctype="multipart/form-data" onsubmit="return valid()">
              <fieldset>
                <legend><h5><b style="color: #752c2c;">Details: </b></h5><span style="font-size: 11px; font-weight: bolder; color: #8e7038;">** Kindly don't refresh the page while entering Beneficiary Account Details.</span></legend>
               <!----------->
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="subtype">SubType</label>
                          <div id="subtypediv">
                            <select class="form-control select2" name="subtype" id="subtype" onchange="getBeneficiarydtls();">
                              <?php
                                $getsubtypqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith`!='Indivisual' AND `lnkwith`!='' ORDER BY subtypenm ASC");
                                  echo "<option value=''>-- Select SubType --</option>";
                                  $selected = "selected";
                                  while ($fthsbtyp = mysqli_fetch_object($getsubtypqr)) {
                                    if(isset($_GET['id'])){
                                    ?>
                                    <option value="<?php echo $fthsbtyp->id; ?>" <?php if($row->subtype == $fthsbtyp->id){ echo $selected; } ?> ><?php echo $fthsbtyp->subtypenm ; ?></option>
                                    <?php
                                    }
                                    else{
                                      echo "<option value='".$fthsbtyp->id."'>".$fthsbtyp->subtypenm."</option>";
                                    }
                                  }
                              ?>
                            </select>
                          </div>
                          <div class="col-md-12" id="errorsubtype" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="subtypemsg"></strong>
                          </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="beneficiary_nm">Beneficiary</label>
                        <div id="beneficiary_nmdiv">
                        <select class="form-control select2" name="beneficiary_nm" id="beneficiary_nm">
                        <?php
                          $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$row->subtype'");
                          $selected = "selected";
                          echo "<option value=''>-- Select Beneficiary --</option>";
                          $res = mysqli_fetch_object($sql);
                          $lnkwith=$res->lnkwith;
                          $col_nm=$res->col_nm;
                          $beneficiary_nmid = $row->beneficiary_nm;

                          if($col_nm != '') {
                            $qury=mysqli_query($con,"SELECT `id`, $col_nm FROM $lnkwith");
                            while($row1 = mysqli_fetch_object($qury)){
                              if(isset($_GET['id'])){
                              ?>
                              <option value="<?php echo $row1->id?>" <?php if($row->beneficiary_nm == $row1->id){ echo $selected; } ?> ><?php echo $row1->$col_nm; ?></option>
                              <?php
                              }
                              else{
                                echo "<option value='".$row1->id."'>".$row1->$col_nm."</option>";
                              }
                            }
                          }
                        ?>
                        </select>
                        </div>
                          <div class="col-md-12" id="errorbeneficiary_nm" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="beneficiary_nmmsg"></strong>
                          </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="accunt_type">Account Type</label>
                        <div id="accunt_typediv">
                        <select class="form-control" name="accunt_type" id="accunt_type">
                          <option value="">-- Select Account Type --</option>
                          <?php if(isset($_GET['id'])){
                          ?>
                            <option value="Domestic" <?php if($row->accunt_type=='Domestic'){ echo "selected";} ?> >Domestic</option>
                            <option value="International" <?php if($row->accunt_type=='International'){ echo "selected";} ?>  >International</option>
                          <?php
                          }
                          else{
                          ?>
                            <option value="Domestic">Domestic</option>
                            <option value="International">International</option>
                          <?php
                          } ?>
                        </select>
                        </div>
                          <div class="col-md-12" id="erroraccunt_type" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="accunt_typemsg"></strong>
                          </div>
                      </div>
                    </div>
                  </div>
                  <!--- Start Domestic--->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="domesticdtls" <?php if(!(isset($_GET['id']) && ($row->accunt_type=='Domestic'))){ echo "style='display: none;'"; } ?> >
                    <div class="form-row">
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="domtic_account_no">Account Number</label>
                          <input type="password" class="form-control numbr" name="domtic_account_no" id="domtic_account_no" placeholder="Enter Account Number" value="<?php if(isset($_GET['id']) && ($row->accunt_type=='Domestic')){ echo $row->account_no;} ?>" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                        </div>
                        <div class="col-md-12" id="errordomtic_account_no" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="domtic_account_nomsg"></strong>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="reenter_account_no">Re enter Account Number</label>
                          <input type="text" class="form-control numbr" name="reenter_account_no" id="reenter_account_no" placeholder="ReEnter Account Number" value="<?php if(isset($_GET['id']) && ($row->accunt_type=='Domestic')){ echo $row->account_no;} ?>" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                        </div>
                        <div class="col-md-12" id="errorreenter_account_no" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="reenter_account_nomsg"></strong>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="domtic_banknm">Bank Name</label>
                          <input type="text" class="form-control alphbt" name="domtic_banknm" id="domtic_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" value="<?php if(isset($_GET['id']) && ($row->accunt_type=='Domestic')){ echo $row->banknm;} ?>" autocomplete="off">
                        </div>
                        <div class="col-md-12" id="errordomtic_banknm" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="domtic_banknmmsg"></strong>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="domtic_branchnam">Branch Name</label>
                          <input type="text" class="form-control" name="domtic_branchnam" id="domtic_branchnam" placeholder="Enter Branch Name" value="<?php if(isset($_GET['id']) && ($row->accunt_type=='Domestic')){ echo $row->branchnam;} ?>" autocomplete="off">
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12" id="errordomtic_branchnam" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="domtic_branchnammsg"></strong>
                          </div>
                        </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="ifscdtls">
                        <div class="form-group">
                          <label for="domtic_ifsc">IFSC Code</label>
                          <input type="text" class="form-control" name="domtic_ifsc" id="domtic_ifsc" placeholder="Enter IFSC Code" maxlength="11" value="<?php if(isset($_GET['id']) && ($row->accunt_type=='Domestic')){ echo $row->domtic_ifsc;} ?>" autocomplete="off">
                        </div>
                        <div class="col-md-12" id="errordomtic_ifsc" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="domtic_ifscmsg"></strong>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!---- end  Domestic--->
                  <!--- Start International--->
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="internationaldtls" <?php if(!(isset($_GET['id']) && ($row->accunt_type=='International'))){ echo "style='display: none;'"; } ?>>
                    <div class="form-row">
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="intrntnal_account_no">Account Number</label>
                          <input type="password" class="form-control numbr" name="intrntnal_account_no" id="intrntnal_account_no" placeholder="Enter Account Number" value="<?php if(isset($_GET['id']) && ($row->accunt_type=='International')){ echo $row->account_no;} ?>" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                        </div>
                         <div class="col-lg-12" id="errorintrntnal_account_no" style="display:none;" align="center">
                                <strong style="color:red;font-size: 12px;" id="intrntnal_account_nomsg"></strong>
                          </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="reenter_intrnal_account_no">Re enter Account Number</label>
                          <input type="text" class="form-control numbr" name="reenter_intrnal_account_no" id="reenter_intrnal_account_no" placeholder="ReEnter Account Number" value="<?php if(isset($_GET['id']) && ($row->accunt_type=='International')){ echo $row->account_no;} ?>" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                        </div>
                        <div class="col-md-12" id="errorreenter_intrnal_account_no" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="reenter_intrnal_account_nomsg"></strong>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="intrntnal_banknm">Bank Name</label>
                          <input type="text" class="form-control alphbt" name="intrntnal_banknm" id="intrntnal_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" value="<?php if(isset($_GET['id']) && ($row->accunt_type=='International')){ echo $row->banknm;} ?>" autocomplete="off">
                        </div>
                        <div class="col-md-12" id="errorintrntnal_banknm" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="intrntnal_banknmmsg"></strong>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="intrntnal_branchnam">Branch Name</label>
                          <input type="text" class="form-control" name="intrntnal_branchnam" id="intrntnal_branchnam" placeholder="Enter Branch Name"  value="<?php if(isset($_GET['id']) && ($row->accunt_type=='International')){ echo $row->branchnam;} ?>" autocomplete="off">
                        </div>
                        <div class="col-md-12" id="errorintrntnal_branchnam" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="intrntnal_branchnammsg"></strong>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="swift_codedtls">
                        <div class="form-group">
                          <label for="swift_code">SWIFT Code</label>
                          <input type="text" class="form-control" name="swift_code" id="swift_code" placeholder="Enter SWIFT Code" value="<?php if(isset($_GET['id']) && ($row->accunt_type=='International')){ echo $row->swift_code;} ?>" autocomplete="off">
                        </div>
                        <div class="col-md-12" id="errorswift_code," style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="swift_code,msg"></strong>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!--- End International--->
                  <div class="col-lg-12">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group imgDiv">
                        <label for="bnkdtls_attch">Bank Details</label>
                        <input type="file" name="bnkdtls_attch" id="<?php if(isset($_GET['id'])){ echo "attchmnt1"; } else { echo "bnkdtls_attch";} ?>" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" value="<?php if(isset($_GET['id'])){ echo $row->bnkdtls_attch; }?>">
                        <span style="font-size:12px;" class="text-primary">(Upload passbook and cheque book front page )Only JPG,JPEG,PNG Image allowed.</span>
                        <?php
                        if(isset($_GET['id'])){
                          if($row->bnkdtls_attch!='')
                          { ?>
                            <img src="<?php echo 'images/bnkdtls_attch/'.$row->bnkdtls_attch; ?>" height=80 width=80 class="thumbnail" >
                            <input type="hidden" name="oldbnkdtls_attch" value="<?php echo $row->bnkdtls_attch; ?> "class= "form-control">
                          <?php
                          }
                        } ?>
                        <div class="col-md-12" id="errorbnkdtls_attch" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="bnkdtls_attchmsg"></strong>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group imgDiv">
                        <label for="bhimscrnshot_attch">Bhim Screenshot</label>
                        <input type="file" name="bhimscrnshot_attch" id="<?php if(isset($_GET['id'])){ echo "attchmnt2"; } else { echo "bhimscrnshot_attch";} ?>" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png">
                        <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>
                        <?php
                        if(isset($_GET['id'])){
                          if($row->bhimscrnshot_attch!='')
                          { ?>
                            <img src="<?php echo 'images/bhimscreenshot_attch/'.$row->bhimscrnshot_attch; ?>" height=80 width=80 class="thumbnail" >
                            <input type="hidden" name="oldbhimscrnshot_attch" value="<?php echo $row->bhimscrnshot_attch; ?> "class= "form-control">
                          <?php
                          }
                        } ?>
                        <div class="col-md-12" id="errorbhimscrnshot_attch" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="bhimscrnshot_attchmsg"></strong>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="reqmsg">Message/Remarks</label>
                        <textarea class="form-control" name="reqmsg" id="reqmsg" rows="3" placeholder="Any Remarks or Message" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) { echo $row->reqmsg; } ?></textarea>
                          <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
                              <strong style="color:red;font-size: 12px;" id="reqmsgmsg"></strong>
                          </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-12">
                    <div class="form-group">
                      <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "submit"; } ?>" id="submit" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2 submit1" style="margin-top: 15px; float: right;">
                    </div>
                  </div>
                </div>
              </fieldset>
            </form>
          </div>

        <!-- //Body Ends Here -->
        </div>
        <!-- /.row -->
      </section>
    </div>
  </div>
  <!-- /#page-wrapper -->
  <script>
    $(document).ready(function(){
      var acunt_num= false;
      $("#intrntnal_account_no,#domtic_account_no").keyup(function(){

        var account_numbr = $(this).val().trim();

        if(account_numbr != ''){
          $.ajax({
            url:'getcheck_avaibility.php',
            type: 'POST',
            data: {action:"check_accuntno", account_numbr:account_numbr},
            success: function(response){
              if (response == 1 ) {
                acunt_num = false;
                $("#domtic_account_nomsg,#intrntnal_account_nomsg").html("! Sorry.. Account Number Not Available");

                $("#errordomtic_account_no,#errorintrntnal_account_no").show().delay(6000).fadeOut();
                $('.submit1').prop('disabled', true);
              }else if(response == 0) {
                acunt_num = true;
                $('.submit1').prop('disabled', false);
                $("#errordomtic_account_no,#errorintrntnal_account_no").hide();

              }

            }

          });

        }
        else{

          $("#intrntnal_account_no,#domtic_account_no").val(''); 

        }

      });

    });
  </script>
  <script type="text/javascript">
    $(document).ready(function(){
      ezoom.onInit($('.imgDiv img'), {
        hideControlBtn: false,
        onClose: function (result) {
          console.log(result);
        },
        onRotate: function (result) {
          console.log(result);
        },
      });

    });
  </script>

<?php 
  require_once('../../new_footer.php');  //== footer
?>