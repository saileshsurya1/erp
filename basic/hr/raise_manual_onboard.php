<?php require_once('../config.php'); ?>
<?php require_once '../new_header.php';
date_default_timezone_set("Asia/Kolkata"); 

if(isset($_POST['submit'])) {
  $created_date = date('Y-m-d H:i:s');
  $get_mobile_no = mysqli_query($con, "SELECT phone_no FROM hr_onboarding_cvshortlisting_walkin_merge WHERE phone_no = '".$_POST['mobile']."'");
  $res = mysqli_num_rows($get_mobile_no);
  if($res == '0') {
    $insert_query = mysqli_query($con, "INSERT INTO `hr_onboarding_cvshortlisting_walkin_merge`(`row_id`, `jd_no`, `per_name`, `total_exp`, `dept`, `phone_no`, `email_id`, `apply_pos`, `loctn`, `exp_sal`, `final_round_approve`, `from_cvshrtlst_or_walkin`, `creation_date`, `status`, `req_raise`, `apprv_status`, `first_qrtr_incr`, `father_spouse_name`, `address`, `send_mail`, `emp_srvc_reg`, `offer_letter_attchmnt`) VALUES ('','','".$_POST['name']."','".$_POST['total_exp']."','".$_POST['dept']."','".$_POST['mobile']."','".$_POST['email']."','".$_POST['position']."','".$_POST['loc']."','".$_POST['exp_salary']."','','manual','$created_date','1','Pending','','Pending','".$_POST['father_name']."','".$_POST['address']."','Pending','0','')");

    if($insert_query) {
      echo "<script>window.location.href='onboarding_process_selected.php';</script>";
    }
  } else {
    $msg = "Mobile no already exist...retry again";
    echo '<script> window.location = "raise_manual_onboard.php?msg='.$msg.'";
    </script>';
  }
}
?>
<!==Country Code Start===>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<style type="text/css">
    .iti {
    position: relative;
    display: block;
}
</style>
<!==Country Code End===>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                  <h4 class="m-1">Manual Onboarding</h4>
                  <p class="text-danger" style="font-size: 16px;">
                    <?php 
                      $ms = $_GET['msg'];
                      if(isset($_GET['msg'])) { echo $ms; } 
                    ?>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                 <!--<div class="list_icon text-right mt-1">-->
                 <!--    <a href="../new_index.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>-->
                 <!--  </div>-->
              </div>
           </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <form class="form-row" method="POST" action="" enctype="multipart/form-data">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Name</label>
                                            <input class="form-control" placeholder="Enter your name" name="name" id="fname">
                                            <p id="name-error-msg" class="text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Department</label>
                                        <select class="form-control select2" name="dept" id="dept">
                                            <option value="">---Select---</option>
                                            <?php 
                                            $dept = mysqli_query($con, "SELECT * FROM hr_department");
                                            while($dept_res = mysqli_fetch_object($dept)) {
                                            ?>
                                            <option value="<?php echo $dept_res->id; ?>"><?php echo $dept_res->dept_name; ?></option>
                                            <?php } ?>
                                        </select>
                                        <p id="dept-error-msg" class="text-danger"></p>
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Location</label>
                                        <select class="form-control select2" name="loc" id="loc">
                                            <option value="">---Select---</option>
                                            <?php 
                                            $loc = mysqli_query($con, "SELECT * FROM hr_location");
                                            while($loc_res = mysqli_fetch_object($loc)) {
                                            ?>
                                            <option value="<?php echo $loc_res->id; ?>"><?php echo $loc_res->lname; ?></option>
                                            <?php } ?>
                                        </select>
                                        <p id="loc-error-msg" class="text-danger"></p>
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Position</label>
                                        <input class="form-control" placeholder="Enter your position" name="position" id="position">
                                        <p id="position-error-msg" class="text-danger"></p>
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Total Experience</label>
                                        <input type="text" class="form-control" placeholder="Enter your total experience" name="total_exp" id="total_exp" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                        <p id="texp-error-msg" class="text-danger"></p>
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" class="form-control" placeholder="Enter your email" name="email" id="email">
                                        <p id="email-error-msg" class="text-danger"></p>
                                      </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Mobile</label>
                                            <input class="form-control" placeholder="Enter your mobile" maxlength="10" name="mobile" id="mobile" onkeypress="return isNumber(event)">
                                            <p id="mobile-error-msg" class="text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Exp.Salary</label>
                                            <input class="form-control" placeholder="Enter your expected salart" name="exp_salary" id="exp_salary" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                                            <p id="expsalary-error-msg" class="text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Father's Name</label>
                                            <input type="text" class="form-control" name="father_name" id="father_name" placeholder="Enter your father's name">
                                            <p id="fname-error-msg" class="text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                         <div class="form-group">
                                            <label>Address</label>
                                            <textarea class="form-control" rows="3" name="address" id="address"></textarea>
                                            <p id="address-error-msg" class="text-danger"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12"></div>
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <label></label>
                                         <div class="form-group input-group float-right mt-2">
                                            <input type="submit" class="btn btn-info" id="submit" name="submit" value="Submit">
                                        </div>
                                    </div>
                                </form>
                            </div> 
                         </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
      //countrycode js ------------>
      $(function() {
        $("#country").change(function() {
          let countryCode = $(this).find('option:selected').data('country-code');
          let value = "+" + $(this).val();
          $('#txtPhone').val(value).intlTelInput("setCountry", countryCode);
        });
        
        var code = "+91";
        $('#txtPhone').val(code).intlTelInput();
      });

      function isNumber(evt) {
        evt = (evt) ? evt : window.event;
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
          alert("Please enter only Numbers.");
          return false;
        }

        return true;
      }

      // Validation

      $("#submit").on( "click", function() {
        var name        = $("#fname").val();
        var dept_id     = $("#dept").val();
        var loc_id      = $("#loc").val();
        var position    = $("#position").val();
        var total_exp   = $("#total_exp").val();
        var email       = $("#email").val();
        var mobile      = $("#mobile").val();
        var expsalary   = $("#exp_salary").val();
        var fname       = $("#father_name").val();
        var address     = $("#address").val();

        if (name =='') {
          $('#fname').css("border","2px solid #ec1313");
          $('#name-error-msg').html("Please provide name");
          $('#fname').focus();
          return false;
        } else {
          $('#fname').css("border","");
          $('#name-error-msg').hide();
        }
        if (dept_id =='') {
          $('#dept').css("border","2px solid #ec1313");
          $('#dept-error-msg').html("Please provide department name");
          $('#dept').focus();
          return false;
        } else {
          $('#dept_id').css("border","");
          $('#dept-error-msg').hide();
        }
        if (loc_id =='') {
          $('#loc').css("border","2px solid #ec1313");
          $('#loc-error-msg').html("Please provide location name");
          $('#loc_id').focus();
          return false;
        } else {
          $('#loc_id').css("border","");
          $('#loc-error-msg').hide();
        }
        if (position =='') {
          $('#position').css("border","2px solid #ec1313");
          $('#position-error-msg').html("Please provide your position");
          $('#position').focus();
          return false;
        } else {
          $('#position').css("border","");
          $('#position-error-msg').hide();
        }
        if (total_exp =='') {
          $('#total_exp').css("border","2px solid #ec1313");
          $('#texp-error-msg').html("Please provide your total experience");
          $('#total_exp').focus();
          return false;
        } else {
          $('#total_exp').css("border","");
          $('#texp-error-msg').hide();
        }
        if (email =='') {
          $('#email').css("border","2px solid #ec1313");
          $('#email-error-msg').html("Please provide your email");
          $('#email').focus();
          return false;
        } else {
          $('#email').css("border","");
          $('#email-error-msg').hide();
        }
        if (mobile =='') {
          $('#mobile').css("border","2px solid #ec1313");
          $('#mobile-error-msg').html("Please provide your mobile no");
          $('#mobile').focus();
          return false;
        } else {
          $('#mobile').css("border","");
          $('#mobile-error-msg').hide();
        } 
        if (expsalary =='') {
          $('#exp_salary').css("border","2px solid #ec1313");
          $('#expsalary-error-msg').html("Please provide Expected salary");
          $('#exp_salary').focus();
          return false;
        } else {
          $('#exp_salary').css("border","");
          $('#expsalary-error-msg').hide();
        }
        if (fname =='') {
          $('#father_name').css("border","2px solid #ec1313");
          $('#fname-error-msg').html("Please provide your Father's name");
          $('#father_name').focus();
          return false;
        } else {
          $('#father_name').css("border","");
          $('#fname-error-msg').hide();
        }
        if (address =='') {
          $('#address').css("border","2px solid #ec1313");
          $('#address-error-msg').html("Please provide address");
          $('#address').focus();
          return false;
        } else {
          return true;
        }
      });


    </script>
    <!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>

   
  





