<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
   if(isset($_POST['bankaccsbmt'])) // Add query
   { 
     $accnm = mysqli_real_escape_string($con, $_POST['accnm']);
   
     $acc_type = mysqli_real_escape_string($con, $_POST['acc_type']);
   
     $bnkname = mysqli_real_escape_string($con, $_POST['bnkname']);
     $accntnum = mysqli_real_escape_string($con, $_POST['accntnum']);
     $orgid = mysqli_real_escape_string($con, $_POST['orgid']);
     $accamount = mysqli_real_escape_string($con, $_POST['accamount']);
     $accdesc = mysqli_real_escape_string($con, $_POST['accdesc']);
     $empid = $_SESSION['ERP_SESS_ID'];
   
     $created_on = date('Y-m-d H:i:s');
   
     //account type(bank=1 and workingCapital=2)
     if ($acc_type=='bank_acc') 
     {
       $insqry = mysqli_query($con, "INSERT INTO `fin_bankaccount` (`accnm`, `bnkname`, `accntnum`, `orgid`, `accamount`, `update_amt`, `accdesc`, `created_by`, `acc_type`, `created_on`,`status`) VALUES ('$accnm', '$bnkname', '$accntnum', '$orgid', '$accamount', '$accamount', '$accdesc', '$empid', '1', '$created_on', '1')");
     }
   
     if ($acc_type=='work_capital_acc') 
     {
       $insqry = mysqli_query($con, "INSERT INTO `fin_bankaccount` (`accnm`, `bnkname`, `accntnum`, `orgid`, `accamount`, `update_amt`, `accdesc`, `created_by`, `acc_type`, `created_on`,`status`) VALUES ('$accnm', '$bnkname', '$accntnum', '$orgid', '$accamount', '$accamount', '$accdesc', '$empid', '2', '$created_on', '1')");
     }
   
     if ($insqry) 
     {
       $msg = "<p style='color:#1578a5;'><strong>Bank Account Details Added Successfully</strong></p>";
     }
   }
   ?>
<?php 
   if(isset($_POST['upbankaccsbmt'])) // Update query
   {
     $id = $_GET['id'];
     $accnm = mysqli_real_escape_string($con, $_POST['accnm']);
     // $bnkname = mysqli_real_escape_string($con, $_POST['bnkname']);
     // $accntnum = mysqli_real_escape_string($con, $_POST['accntnum']);
     $accamount = mysqli_real_escape_string($con, $_POST['accamount']);
     $accdesc = mysqli_real_escape_string($con, $_POST['accdesc']);
   
     $up = mysqli_query($con, "UPDATE `fin_bankaccount` SET `accnm`='$accnm', `accamount`='$accamount', `accdesc`='$accdesc' WHERE `id`='$id'");
   
     if ($up) 
     {
       $msg = "Bank Account Details Updated Successfully";
     }
   }
   ?>
<?php
   if(isset($_GET['id'])) // Fetch query w.r.t `id`
   {
     $id = $_GET['id'];
     $fetch = mysqli_query($con,"SELECT * FROM `fin_bankaccount` WHERE `id`=".$id);
     $row = mysqli_fetch_object($fetch);
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?php if(isset($_GET['id'])) { echo "Update Bank Account"; } else { echo "Add Bank Account" ;} ?> : Suryam Group</title>

       <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
         <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">

      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- jQuery -->
      <script src="../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <!-- <script src="../js/bootstrap.min.js"></script> -->
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <link rel="shortcut icon" href="../images/favicon.png" />
      <!--Clock-->
      <script src="../js/clock.js" type="text/javascript"></script>
      <!--//Clock-->
      <script>
         $(document).ready(function() { 
           startclock ();
         })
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
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h3 class="page-header alert-success p-3 mb-2 text-center fw-bolder text-uppercase" style="color: #900c09;">
                      <?php if(isset($_GET['id'])) { echo "Update Bank Account"; } else { echo "Add Bank Account" ;} ?> 
                     </h3>
                 </div>
                 <div class="col-lg-12 col-md-12 col-sm-12">
                  <div class="text-right">
                   <button onClick='<?php if(isset($msg)) { echo 'javascript:history.go(-2)';} else{ echo 'javascript:history.go(-1)';}?>' class="btn btn-warning">Back</button>
                  </div>
                 </div>
              </div>
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                     <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <fieldset>
                           <legend>
                              <h5 class="fw-bolder text-danger">Details:</h5>
                           </legend>
                           <?php if (!isset($_GET['id'])) { ?>
                           <h6>
                              <span style="color: #e80000;">
                                 <strong>* Please Enter The Details Carefully As Bank Details & Amount Can Not Be Changed Later.</strong>
                              </span>
                           </h6>
                           <?php } ?>
                           <input type="hidden" name="bankacc_id" value="<?php if(isset($_GET['id'])) { echo $_GET['id']; } ?>">
                           <input type="hidden" name="bank_id" id="bank_id" value="<?php if(isset($_GET['bank_id'])) { echo $_GET['bank_id']; } ?>">
                           <div class="form-row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="accnm">Account Name</label>
                                    <input type="text" class="form-control" name="accnm" id="accnm" placeholder="Ex: My Savings Account/Corporate Account" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->accnm; } ?>">
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="accnm">Account Type</label>
                                    <select class="form-control" name="acc_type" onchange="get_bank_work_data();" <?php if(isset($_GET['id'])) { echo "disabled"; } ?>>
                                       <option value="">--Select Account Type--</option>
                                       <?php
                                          if( isset($_GET['id']))
                                          {
                                          ?>
                                       <option value="bank_acc" <?php if($row->acc_type=='1'){echo "selected";}?> >Bank Account</option>
                                       <option value="work_capital_acc" <?php if($row->acc_type=='2'){echo "selected";}?> >Working Capital Account</option>
                                       <?php
                                          }
                                          else
                                          {
                                          ?>
                                       <option value="bank_acc">Bank Account</option>
                                       <option value="work_capital_acc">Working Capital Account</option>
                                       <?php
                                          }
                                          ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="bnkname">Bank & Branch Name</label>
                                    <select name="bnkname" id="bnkname" class="form-control" onchange="get_bank_wrk_dtl();" required <?php if(isset($_GET['id'])){echo "disabled";}?>
                                       >
                                       <option value="">NO DATA</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="ifsc">IFSC Code</label>
                                    <input type="text" class="form-control" name="ifsc" id="ifsc" placeholder="IFSC code of the branch" readonly>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="location">Location</label>
                                    <input type="text" class="form-control" name="location" id="location" placeholder="Location of the branch" readonly>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="accntnum">Account Number</label>
                                    <input type="text" class="form-control" name="accntnum" id="accntnum" placeholder="Bank Account Number" readonly>
                                 </div>
                              </div>
                              <input type="hidden" class="form-control" name="orgid" id="orgid" readonly>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="ognstnnm">Organisation Name</label>
                                    <input type="text" class="form-control" name="ognstnnm" id="ognstnnm" placeholder="Location of the branch" readonly>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="accamount">Amount</label>
                                    <div class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="accamount" id="accamount" class="form-control" placeholder="9699.99" value="<?php if (isset($_GET['id'])) { echo $row->accamount; } ?>" autocomplete="off">
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                 <div class="form-group">
                                    <label for="accdesc">Description</label>
                                    <textarea name="accdesc" id="accdesc" class="form-control" rows="2" placeholder="Describe Briefly" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) { echo $row->accdesc; } ?></textarea>
                                 </div>
                              </div>
                              <div class="col-lg-12 col-md-12 col-sm-12">
                                 <div class="form-group">
                                    <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upbankaccsbmt"; } else { echo "bankaccsbmt" ;} ?>" id="bankaccsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD";} ?>" class="btn btn-success mb-2 float-right">
                                 </div>
                              </div>
                           </div>
                        </fieldset>
                     </form>
                  </div>
               </div>
            </section>
         </div>
         <?php require_once('../footer.php'); ?>
      </div>
  <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../js/startmin.js"></script>
      <script type="text/javascript">
         $(document).ready(function() {
           get_bank_work_data();
           get_bank_wrk_dtl();
         });
         
         function get_bank_work_data()
         {
           
           let acc_type_val=$('select[name="acc_type"]').val(),
           bankacc_id=$('input[name="bankacc_id"]').val(); //for edit part
           // alert(bankacc_id);
         
           $.ajax({
             url:"<?php echo SITE_URL; ?>/basic/finance/wrk_ajaxapi/get_bank_work_data.php",
             data:{ acctype_val:acc_type_val, bankacc_id:bankacc_id },
             //dataType: "html",
             type:'POST',
             success:function(data) 
             {
               $('#bnkname').html(data);
             }
           });
         
         }
         
         function get_bank_wrk_dtl()
         {
           if ( $('#bank_id').val()!=='' ) 
           {
             var bnk_id = $('#bank_id').val();
           }
           else
           {
             var bnk_id = $('#bnkname').val();
           }
           
           let acc_type_val=$('select[name="acc_type"]').val();
           
           if(bnk_id != "") 
           {
             $.ajax({
               url:"<?php echo SITE_URL; ?>/basic/finance/bnkifsc.php",
               data:{ bnkname:bnk_id, acc_type_val:acc_type_val },
               beforeSend: function() {
                 // alert(this.data);return false;
               },
               type:'POST',
               success:function(response) 
               {
                 var resp = $.trim(response);
         
                 var str = resp;
                 var bankinfo = str.split("#");
                
                 document.getElementById("ifsc").value = bankinfo[0];
                 document.getElementById("location").value = bankinfo[1];
                 document.getElementById("accntnum").value = bankinfo[2];
                 document.getElementById("ognstnnm").value = bankinfo[3];
                 document.getElementById("orgid").value = bankinfo[4];
               }
             });
           }
           else 
           {
             document.getElementById("ifsc").value = '';
             document.getElementById("location").value = '';
             document.getElementById("accntnum").value = '';
             document.getElementById("ognstnnm").value = '';
             document.getElementById("orgid").value = '';
           }
         }
      </script>
      <script type="text/javascript">
         // Form Validation
         $(document).ready(function(){
           
           $("#bankaccsbmt").click(function(){
             
             var accnm = $("#accnm").val();
             var bnkname = $("#bnkname").val();
             // var accntnum = $("#accntnum").val();
             var accamount = $("#accamount").val();
         
             // Checking for Blank Fields
             var numbers = /^[0-9]+\.?[0-9]*$/;
         
             if (accnm == '') {
               $('#accnm').css("border","2px solid #ec1313");
               alert("Mention The Account Name");
               $('#accnm').focus();
               return false;
             }
         
             else if(bnkname ==''){
               $('#accnm').css("border","1px solid #D3D3D3");
         
               $('#bnkname').css("border","2px solid #ec1313");
               alert("Pick The Bank Along With Its Branch Name");
               $('#bnkname').focus();
               return false;
             }
         
             else if (accamount == '') {
               $('#accnm, #bnkname').css("border","1px solid #D3D3D3");
         
               $('#accamount').css("border","2px solid #ec1313");
               alert("Mention The Total Balance In Your Account");
               $('#accamount').focus();
               return false;
             }
         
             else if(!accamount.match(numbers)){
               $('#accamount').css("border","2px solid #ec1313");
               alert("Provide Amount In Numbers or Decimals");
               $('#accamount').focus();
               return false;
             }
         
             else {
               return true;
             }
           });
         });
         
      </script>
      <script type="text/javascript">
         $(function () {
           $('#datetimepicker1').datetimepicker({
             format:'YYYY-MM-DD',
           });
         });
      </script>
   </body>
</html>