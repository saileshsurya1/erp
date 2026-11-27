<?php 
require_once('../../auth.php'); 
require_once('../../config.php');
require_once '../../new_header.php' 
?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<style type="text/css">
    .iti {
    position: relative;
    display: block;
}
</style>
<?php  
  if (isset($_POST['mstr_dtlssbmt'])) {
    $pid = $_POST['mstr_type'];
    $parent = mysqli_query($con, "SELECT `mstr_type` FROM `master_type` WHERE `status`='1' AND `id`='$pid'");
    $parent_name = mysqli_fetch_object($parent)->mstr_type;
    $encode_pname = 'master-'.strtolower(str_replace(' ', '', $parent_name));
    $mstr_dtls_1 = $_POST['mstr_dtls_val'];
    $mstr_dtls_2 = $_POST['mstr_dtls_name'];
    $created_by = $_SESSION['ERP_SESS_ID'];
    $count_val = count($_POST['mstr_dtls_val']);
    // Prevent Duplicacy
    $dupcheck = mysqli_query($con, "SELECT * FROM `master_type_dtls` WHERE `parent_id`='$pid'");
    if (mysqli_num_rows($dupcheck) > 0) {
      echo "<script>document.location='add_mstr_type_dtls.php?existmsg=Master Type Value Already Exists.'</script>";
      exit;
    }
    else{ 
      for ($j = 0; $j < $count_val; $j++) {
        $mstr_dtls_v = $_POST['mstr_dtls_val'][$j];
        $mstr_dtls_n = $_POST['mstr_dtls_name'][$j];
        $mstr_dtls_val = strtolower(mysqli_real_escape_string($con, $mstr_dtls_v));
        $mstr_dtls_name = strtoupper(mysqli_real_escape_string($con, $mstr_dtls_n));
        $dupcheck = mysqli_query($con, "SELECT * FROM `master_type_dtls` WHERE `parent_id`='$pid' AND `mstr_type_name`='$mstr_dtls_name'");
        if (mysqli_num_rows($dupcheck) > 0) {
          echo "<script>document.location='add_mstr_type_dtls.php?existmsg=Master Type Value Already Exists.'</script>";
          exit;
        }else{

        $sql = mysqli_query($con, "INSERT INTO `master_type_dtls` (`parent_id`, `parent_name`, `mstr_type_value`, `mstr_type_name`, `created_on`, `created_by`, `status`) VALUES ('$pid','$encode_pname','$mstr_dtls_v','$mstr_dtls_name', NOW(), '$created_by', '1')");
        }//exit;
        if($j>0){
        echo "<script>document.location='mng_mstr_dtls.php?success=Value Added Successfully.'</script>";
        }
      }
    }
  }
//UPDATE query-conditions                                     
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upmstr_dtlssbmt'])) {      // Check if the form was submitted
    $pid = $_POST['mstr_type'];
    $parent = mysqli_query($con, "SELECT `mstr_type` FROM `master_type` WHERE `status`='1' AND `id`='$pid'");
    $parent_name = mysqli_fetch_object($parent)->mstr_type;
    $encode_pname = 'master-'.strtolower(str_replace(' ', '', $parent_name));
    if(isset($_POST['mstr_dtls_val'])){
    $mstr_dtls_1 = $_POST['mstr_dtls_val'];
    $mstr_dtls_2 = $_POST['mstr_dtls_name'];
    $count_val = count($_POST['mstr_dtls_val']);
    $created_by = $_SESSION['ERP_SESS_ID'];
    // Prevent Duplicacy
      for ($j = 0; $j < $count_val; $j++) {
        $mstr_dtls_v = $_POST['mstr_dtls_val'][$j];
        $mstr_dtls_n = $_POST['mstr_dtls_name'][$j];
        $mstr_dtls_val = strtolower(mysqli_real_escape_string($con, $mstr_dtls_v));
        $mstr_dtls_name = strtoupper(mysqli_real_escape_string($con, $mstr_dtls_n));

        $dupcheck = mysqli_query($con, "SELECT * FROM `master_type_dtls` WHERE `parent_id`='$pid' AND `mstr_type_name`='$mstr_dtls_name'");
        $dupcheck1 = mysqli_query($con, "SELECT * FROM `master_type_dtls` WHERE `parent_id`='$pid'");
        $parent_name = mysqli_fetch_object($dupcheck1)->parent_name;
        //$encode_pname = 'master-'.strtolower(str_replace(' ', '', $parent_name));
        if (mysqli_num_rows($dupcheck) > 0) {
          echo "<script>document.location='mng_mstr_dtls.php?existmsg=Master Type Value Already Exists.'</script>";
          exit;
        }else{

        $sql = mysqli_query($con, "INSERT INTO `master_type_dtls` (`parent_id`, `parent_name`, `mstr_type_value`, `mstr_type_name`, `created_on`, `created_by`, `status`) VALUES ('$pid','$parent_name','$mstr_dtls_val','$mstr_dtls_name', NOW(), '$created_by', '1')");
      }
      if($j>0){
      echo "<script>document.location='mng_mstr_dtls.php?success=Value Update Successfully.'</script>";
      }
    }
    }else{
      echo "<script>document.location='mng_mstr_dtls.php?success=Value Update Successfully.'</script>";
    }
  }
//Fetch query w.r.t id 
$get_id = isset($_GET['id']);
  if($get_id) {  
    $id = $_GET['id'];
    $qry = mysqli_query($con,"SELECT * FROM master_type_dtls where id=".$id);
    $row = mysqli_fetch_array($qry);
  }
?>
    <div id="page-wrapper">
         <section class="top-sec">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder" style="color:#900c09;"><?php if($get_id) { echo "Update Master Type Details:"; } else { echo "Create Master Type Details:" ;} ?></h4>
            </div>   <!-- /.col-lg-12 -->
          </div>    <!-- /.row -->
          <div class="row">       <!-- Body Starts Here -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
              <button onclick="goBack()" class="btn btn-warning mr-2">Back To List</button>
            </div>
          </div>
            <!-- SweertAlert -->
              <span>
                <?php if (isset($_GET['existmsg'])){ ?>
                  <script>
                    // document.addEventListener('DOMContentLoaded', function() {
                    //   const status = "<?php echo $_GET['existmsg']; ?>";
                    //   if (sessionStorage.getItem('sweetAlertDisplayed') !== 'true' && status) { // Check if the Sweet Alert has already been displayed
                        swal.fire({
                          title: "Already Exist...!",
                          text: "Master Type Details already exists in the data.",
                          icon: "error"
                        });
                    //     sessionStorage.setItem('sweetAlertDisplayed', 'true'); // Set the flag indicating that the Sweet Alert has been displayed
                    //   }
                    // });
                  </script>
                <?php } ?>
              </span>
            <form name="add_name" id="add_name" method="post">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="row">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="mstr_type">MASTER TYPE :</label>
                      <select name="mstr_type" id="mstr_type" class="form-control mstr_type select2" onfocusout="checkName(this)"  autocomplete="off">
                        <?php
                        if($get_id){
                          if($row['parent_id'] != 0){
                            $getmt = mysqli_query($con, "SELECT * FROM `master_type` WHERE `status`='1' AND `id`='".$row['parent_id']."'");
                            $ftchmt = mysqli_fetch_object($getmt);
                            echo '<option value="'.$ftchmt->id.'">'.$ftchmt->mstr_type.'</option>';
                          }
                        }else{
                          ?>
                          <option class="w3-opacity" value="">--- Select Master Type ---</option>
                          <?php
                          $qry1 = "SELECT * FROM `master_type` WHERE `status` = '1' ORDER BY id DESC";
                          $srch_mstr_type = mysqli_query($con, $qry1);
                          while ($mstr_type = mysqli_fetch_object($srch_mstr_type)) {
                          ?>
                          <option value="<?php echo $mstr_type->id;?>"><?php echo $mstr_type->mstr_type;?></option>
                          <?php 
                          }
                        }
                        ?>
                      </select> 
                      
                      <!-- type="hidden" -->
                      <div class="col-md-12" id="errormt" style="display:none;" align="center">
                        <strong style="color:red;font-size: 11px;" id="mtmsg"></strong>
                      </div>
                    </div>
                  </div>
                </div>
                
                <div class="row">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <button type="button" name="add" id="add" class="btn btn-primary">Add More</button>
                      
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="dynamic_field">    
                <?php
                if($get_id) {
                $result1 = mysqli_query($con, "SELECT * FROM master_type_dtls WHERE parent_id = '".$row['parent_id']."'");
                $dtl_no=0;
                while($row1 = mysqli_fetch_object($result1)) { ?>
                <div class="row">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="mstr_type">MASTER TYPE VALUE :</label>  
                      <input type="text" class="form-control" value="<?php echo $row1->mstr_type_value; ?>" readonly/>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="mstr_type">MASTER TYPE Name :</label>
                      <input type="text" class="form-control" value="<?php echo $row1->mstr_type_name; ?>" readonly/>
                    </div>
                  </div>

                </div>
                <?php
                $dtl_no++;
                }
                ?>
                <input type="hidden" name="dtl_no" id="dtl_no" value="0">
                <?php
                }else { ?>
                <div class="row">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="mstr_type">MASTER TYPE VALUE :</label>
                      <input type="text" name="mstr_dtls_val[]" id="mstr_dtls_val1" placeholder="Enter Master Type Values" class="form-control" />
                      <div class="col-md-12" id="errormtd_v1" style="display:none;" align="center">
                        <strong style="color:red;font-size: 11px;" id="mtdmsg_v1"></strong>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="mstr_type">MASTER TYPE Name :</label>
                      <input type="text" name="mstr_dtls_name[]" id="mstr_dtls_name1" placeholder="Enter Master Type Names" class="form-control" />
                      <div class="col-md-12" id="errormtd_n1" style="display:none;" align="center">
                        <strong style="color:red;font-size: 11px;" id="mtdmsg_n1"></strong>
                      </div>
                    </div>
                  </div>
                </div>
                <input type="hidden" name="dtl_no" id="dtl_no" value="1">
                <?php } ?>
              </div>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="row">
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">  
                    <input type="submit" name="<?php if($get_id) { echo 'upmstr_dtlssbmt'; } else { echo 'mstr_dtlssbmt'; } ?>" id="<?php if($get_id) { echo 'upmstr_dtlssbmt'; } else { echo 'mstr_dtlssbmt'; } ?>" value="<?php if($get_id) { echo 'UPDATE'; } else { echo 'CREATE'; } ?>" class="btn btn-success mr-2" style="margin-top: 24px;">
                  </div>
                </div>
              </div>
            </form>
            <!-- //Body Ends Here -->  
          </div>           <!-- /.row -->
        </section>
    </div>
<?php require_once('../../new_footer.php'); ?>
 <!-- Form Validation -->
<script>
      $(document).ready(function(){
        var dtl_no=$("#dtl_no").val()
        var i=dtl_no;
        $('#add').click(function(){
        i++;
        $('#dynamic_field').append('<div class="row" id="rmv_row'+i+'"><div class="col-lg-3"><div class="form-group"><label for="mstr_type">MASTER TYPE VALUE :</label><input type="text" name="mstr_dtls_val[]" id="mstr_dtls_val'+i+'" placeholder="Enter Master Type Values" class="form-control" /><div class="col-md-12" id="errormtd_v'+i+'" style="display:none;" align="center"><strong style="color:red;font-size: 11px;" id="mtdmsg_v'+i+'"></strong></div></div></div><div class="col-lg-3"><div class="form-group"><label for="mstr_type">MASTER TYPE Name :</label><input type="text" name="mstr_dtls_name[]" id="mstr_dtls_name'+i+'" placeholder="Enter Master Type Names" class="form-control" /><div class="col-md-12" id="errormtd_n'+i+'" style="display:none;" align="center"><strong style="color:red;font-size: 11px;" id="mtdmsg_n'+i+'"></strong></div></div></div><button type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove">X</button></div>');
        });
      $(document).on('click', '.btn_remove', function(){
      var button_id = $(this).attr("id"); 
      $('#rmv_row'+button_id+'').remove();
        });
      });
    </script>
<script>
  $(document).ready(function() {
    $("#mstr_dtlssbmt").click(function() {
      var mstr_type = $("#mstr_type").val();
      var mstr_dtls_val = document.querySelectorAll('[id^=mstr_dtls_val]');
      var mstr_dtls_name = document.querySelectorAll('[id^=mstr_dtls_name]');
      if (mstr_type == '') { 
        $("#mtmsg").html("* Master Type can not be Blank");
        $("#errormt").show().delay(6000).fadeOut();
        $('#mstr_type').css("border", "2px solid #ec1313");
        $('#mstr_type').focus();

        return false;
      }
      //alert(mstr_dtls_val.length);
      if(mstr_dtls_val.length>0){
        for (let x = 0; x < mstr_dtls_val.length; x++) {
          if ($(mstr_dtls_val[x]).val() == ''){
          $("#mtdmsg_v" + (x+1)).html("* Value can not be Blank");
          $("#errormtd_v" + (x+1)).show().delay(6000).fadeOut();
          $('#mstr_dtls_val' + (x+1)).css("border", "2px solid #ec1313");
          $('#mstr_dtls_val' + (x+1)).focus();
          return false;
          }
        }
      }

      if(mstr_dtls_name.length>0){
        for (let a = 0; a < mstr_dtls_name.length; a++) {
          if ($(mstr_dtls_name[a]).val() == ''){
          $("#mtdmsg_n" + (a+1)).html("* Value can not be Blank");
          $("#errormtd_n" + (a+1)).show().delay(6000).fadeOut();
          $('#mstr_dtls_name' + (a+1)).css("border", "2px solid #ec1313");
          $('#mstr_dtls_name' + (a+1)).focus();
          return false;
          }
        }
      }
      //alert(mstr_dtls_name.length);
      return true;
    });
  });
  $(document).ready(function() { 
    $("#upmstr_dtlssbmt").click(function() {
      var isValid = true;
      $('.mstr_dtls').each(function() {
        if ($(this).val() == '') {
          $(this).css("border", "2px solid #ec1313");
          $(this).focus();
          var errorMsg = "* " + $(this).attr('name') + " can not be Blank";
          var errorId = "error" + $(this).attr('id');
          $("#" + errorId).html(errorMsg).show().delay(6000).fadeOut();
          isValid = false;
        }
      });
      return isValid;
    });
  });
  function goBack() {
    window.history.back();
  }
</script>

   
  




