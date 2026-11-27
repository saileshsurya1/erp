<?php 
  require_once('../../auth.php'); 
  require_once('../../config.php');
  include('../../workflownotif.php');   
  include "Rentfunctions.php";
  include('../../approvalmatrixfunction.php');
  require_once '../../new_header.php'; 
  $msg = '';
?>
<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {    
    $id = $_GET['id'];  
    $query = "SELECT * FROM `prj_organisation` WHERE `id`='$id'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result); 
  }

  // Fetch all PRIMARY organisations for secondary dropdown
  $primary_orgs = [];
  $pq = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE org_type='primary' ORDER BY `organisation` ASC");
  if($pq) {
    while($pr = mysqli_fetch_assoc($pq)) {
      $primary_orgs[] = $pr;
    }
  }
?>

<script>
$(document).ready(function() {
    startclock();

    // Read the currently checked radio and toggle accordingly
    var currentType = $('input[name="org_type"]:checked').val();
    if(currentType) {
      toggleOrgType(currentType);
    } else {
      toggleOrgType('primary');
    }
});
  // Show/hide secondary fields
function toggleOrgType(type) {
    if (type === 'secondary') {
        $("#secondary_fields").show();
    } else {
        $("#secondary_fields").hide();
        // *** FIX: Clear secondary fields when Primary is selected ***
        $("#parent_org_id").val('');
        $("#effective_from").val('');
    }
}
  function editvalidatefunction(){
   
    $(".error-message").text("");

    var organisation = $("#organisation").val();
    var description  = $("#description").val();
    var cin_no       = $("#cin_no").val();
    var cd_no        = $("#cd_no").val();
    var fa_id_pic    = $("#fa_id_pic").val(); 
    var stmp_id_pic  = $("#stmp_id_pic").val();
    var org_type     = $('input[name="org_type"]:checked').val();

    var urlParams = new URLSearchParams(window.location.search);
    var id = urlParams.get("id");

    // Validate org_type
    if(!org_type) {
      alert("! Please select Organisation Type (Primary / Secondary).");
      return false;
    }

    // Validate secondary fields
    if(org_type === 'secondary') {
      if($("#parent_org_id").val() === '') {
        $("#parent_org_msg").html("! Please select a Parent Organisation.");
        $("#error_parent_org").show().delay(6000).fadeOut();
        $('#parent_org_id').css("border","1px solid #ec1313");
        $('#parent_org_id').focus();
        $("#parent_org_id").delay(5000).css("border","1px solid #ccc");
        return false;
      }
      if($("#effective_from").val() === '') {
        $("#effective_from_msg").html("! Please select Effective From Date.");
        $("#error_effective_from").show().delay(6000).fadeOut();
        $('#effective_from').css("border","1px solid #ec1313");
        $('#effective_from').focus();
        $("#effective_from").delay(5000).css("border","1px solid #ccc");
        return false;
      }
    }

    if(organisation == ''){
      $("#org_idmsg").html("! Select Organisation.");
      $("#errororg_id").show().delay(6000).fadeOut();
      $('#organisation').css("border","1px solid #ec1313");
      $('#organisation').focus();
      $("#organisation").delay(5000).css("border", "1px solid #ccc");
      return false;

    }else if(cin_no == ''){
      $("#prj_idmsg").html("! Select CIN No.");
      $("#errorprj_id").show().delay(6000).fadeOut();
      $('#cin_no').css("border","1px solid #ec1313");
      $('#cin_no').focus();
      $("#cin_no").delay(5000).css("border", "1px solid #ccc");
      return false;

    }else if(cd_no == ''){
      $("#cd_idmsg").html("! Enter Organisation Code.");
      $("#errorcd_no").show().delay(6000).fadeOut();
      $('#cd_no').css("border","1px solid #ec1313");
      $('#cd_no').focus();
      $("#cd_no").delay(5000).css("border", "1px solid #ccc");
      return false;

    }else if(description == ''){
      $("#desc_idmsg").html("! Select Description.");
      $("#errdesc_id").show().delay(6000).fadeOut();
      $('#description').css("border","1px solid #ec1313");
      $('#description').focus();
      $("#description").delay(5000).css("border", "1px solid #ccc");
      return false;

    }else if(fa_id_pic !== '' && !isValidImageExtension(fa_id_pic)){          
      $("#fa_id_pic_msg").html("! Invalid image extension. Please upload a JPG or JPEG file.");
      $("#errorfa_id_pic").show().delay(6000).fadeOut();
      $('#fa_id_pic').css("border", "1px solid #ec1313");
      $('#fa_id_pic').focus();
      $("#fa_id_pic").delay(5000).css("border", "1px solid #ccc");
      return false;

    }else if(stmp_id_pic !== '' && !isValidImageExtension(stmp_id_pic)){          
      $("#stmp_id_pic_msg").html("! Invalid image extension. Please upload a JPG or JPEG file.");
      $("#errorstmp_id_pic").show().delay(6000).fadeOut();
      $('#stmp_id_pic').css("border", "1px solid #ec1313");
      $('#stmp_id_pic').focus();
      $("#fa_id_pic").delay(5000).css("border", "1px solid #ccc");
      return false;

    }else{
      if(id !== null){
        var formData = new FormData(document.getElementById("userForm"));
        var url = "<?php echo SITE_URL; ?>/basic/master_fin/mngorganization/update_mngorganization.php?id=" + id;
        $.ajax({
          type: "POST",
          url: url,
          data: formData,
          processData: false,
          contentType: false,
          success: function(data) {   
            //alert(data);         
            if(data == 1){
              alert("Organisation details updated Successfully.");
              window.location.href = 'mngorg.php';
            }else{
              alert("Something went wrong. Please try again.");
            }
          },
          error: function(xhr, status, error){
            console.log("Something went wrong: " + error);
          }
        });
      }else{
        alert("ID is missing in the URL.");
      }
    }
  }

  function validatefunction() { 
    $(".error-message").text("");
    var organisation = $("#organisation").val();
    var description  = $("#description").val();
    var cin_no       = $("#cin_no").val();
    var cd_no        = $("#cd_no").val();
    var fa_id_pic    = $("#fa_id_pic").val();
    var stmp_id_pic  = $("#stmp_id_pic").val();
    var org_type     = $('input[name="org_type"]:checked').val();

    // Validate org_type
    if(!org_type){
      alert("! Please select Organisation Type (Primary / Secondary).");
      return false;
    }

    // Validate secondary fields
    if(org_type === 'secondary'){
      if($("#parent_org_id").val() === ''){
        $("#parent_org_msg").html("! Please select a Parent Organisation.");
        $("#error_parent_org").show().delay(6000).fadeOut();
        $('#parent_org_id').css("border","1px solid #ec1313");
        $('#parent_org_id').focus();
        $("#parent_org_id").delay(5000).css("border","1px solid #ccc");
        return false;
      }
      if($("#effective_from").val() === ''){
        $("#effective_from_msg").html("! Please select Effective From Date.");
        $("#error_effective_from").show().delay(6000).fadeOut();
        $('#effective_from').css("border","1px solid #ec1313");
        $('#effective_from').focus();
        $("#effective_from").delay(5000).css("border","1px solid #ccc");
        return false;
      }
    }

    if(organisation == ''){
      $("#org_idmsg").html("! Select Organisation.");
      $("#errororg_id").show().delay(6000).fadeOut();
      $('#organisation').css("border","1px solid #ec1313");
      $('#organisation').focus();
      $("#organisation").delay(5000).css("border", "1px solid #ccc");
      return false;

    }else if(cin_no == ''){
      $("#prj_idmsg").html("! Select CIN No.");
      $("#errorprj_id").show().delay(6000).fadeOut();
      $('#cin_no').css("border","1px solid #ec1313");
      $('#cin_no').focus();
      $("#cin_no").delay(5000).css("border", "1px solid #ccc");
      return false;

    }else if(cd_no == ''){
      $("#cd_idmsg").html("! Enter Organisation Code.");
      $("#errorcd_no").show().delay(6000).fadeOut();
      $('#cd_no').css("border","1px solid #ec1313");
      $('#cd_no').focus();
      $("#cd_no").delay(5000).css("border", "1px solid #ccc");
      return false;

    }else if(fa_id_pic == ''){
      $("#fa_id_pic_msg").html("! Letter head image can't be blank.");
      $("#errorfa_id_pic").show().delay(6000).fadeOut();
      $('#fa_id_pic').css("border","1px solid #ec1313");
      $('#fa_id_pic').focus();
      $("#fa_id_pic").delay(5000).css("border", "1px solid #ccc");
      return false;

    }else if(fa_id_pic != '' && !isValidImageExtension(fa_id_pic)){          
      $("#fa_id_pic_msg").html("! Invalid image extension. Please upload a JPG or JPEG file.");
      $("#errorfa_id_pic").show().delay(6000).fadeOut();
      $('#fa_id_pic').css("border", "1px solid #ec1313");
      $('#fa_id_pic').focus();
      $("#fa_id_pic").delay(5000).css("border", "1px solid #ccc");
      return false;      

    }else if(stmp_id_pic == ''){
      $("#stmp_id_pic_msg").html("! Stamp image can't be blank.");
      $("#errorstmp_id_pic").show().delay(6000).fadeOut();
      $('#stmp_id_pic').css("border", "1px solid #ec1313");
      $('#stmp_id_pic').focus();
      $("#fa_id_pic").delay(5000).css("border", "1px solid #ccc");
      return false;

    }else if(stmp_id_pic != '' && !isValidImageExtension(stmp_id_pic)){
      $("#stmp_id_pic_msg").html("! Invalid image extension. Please upload a JPG or JPEG file.");
      $("#errorstmp_id_pic").show().delay(6000).fadeOut();
      $('#stmp_id_pic').css("border", "1px solid #ec1313");
      $('#stmp_id_pic').focus();
      $("#fa_id_pic").delay(5000).css("border", "1px solid #ccc");
      return false;

    }else if(description == ''){
      $("#desc_idmsg").html("! Select Description.");
      $("#errdesc_id").show().delay(6000).fadeOut();
      $('#description').css("border","1px solid #ec1313");
      $('#description').focus();
      $("#description").delay(5000).css("border", "1px solid #ccc");
      return false;

    }else{
      var formData = new FormData(document.getElementById("userForm"));
      $.ajax({
        type: "POST",
        url: "<?php echo SITE_URL; ?>/basic/master_fin/mngorganization/insert_organization.php",
        data: formData,
        processData: false,
        contentType: false,
        success: function(data){
          // alert(data);
          if(data == 1){
            alert("Organisation name inserted Successfully.");
            window.location.href = 'mngorg.php';
          }else if(data == 2){
            alert("Organization name already exists. Please choose a different name.");
            window.location.href = 'addorganisation.php';
          }else if(data == 3){
            alert("Data is Not inserted! Please try again.");
            window.location.href = 'addorganisation.php';
          }
        },
        error: function(xhr, status, error){
          console.log("Something went wrong: " + error);
        }
      });
    }
  }   

  function isValidImageExtension(filename) {
    var validExtensions = ['jpg', 'jpeg', 'png'];
    var fileExtension = filename.split('.').pop().toLowerCase();
    return validExtensions.includes(fileExtension);
  }
  
  $(document).ready(function() {
    startclock();

    // Read the currently checked radio and toggle accordingly
    var currentType = $('input[name="org_type"]:checked').val();
    if(currentType) {
      toggleOrgType(currentType);
    } else {
      toggleOrgType('primary');
    }

    // Auto-fetch CIN No. and Org Code when Parent Organisation is selected
    // Using delegated binding since #parent_org_id may be re-rendered by select2
    $(document).on('change', '#parent_org_id', function() {
        var parentId = $(this).val();

        if(parentId === '') {
            return; // nothing selected, leave fields as-is
        }

        $.ajax({
            type: "GET",
            url: "<?php echo SITE_URL; ?>/basic/master_fin/mngorganization/fetch_parent_org_details.php",
            data: { parent_id: parentId },
            dataType: "json",
            success: function(response) {
                if(response.status == 1) {
                    $("#cin_no").val(response.cin_no);
                    $("#cd_no").val(response.org_cd);
                } else {
                    $("#cin_no").val('');
                    $("#cd_no").val('');
                }
            },
            error: function(xhr, status, error) {
                console.log("Failed to fetch parent org details: " + error);
            }
        });
    });
});
</script>

<style>
  .form-group {
    position: relative;
  }
  .error-message {
    color: red;
    position: absolute;
    top: 100%;
    left: 0;
  }
  .org-type-radio label {
    margin-right: 20px;
    font-weight: normal;
    cursor: pointer;
  }
  .org-type-radio input[type="radio"] {
    margin-right: 5px;
  }
  #secondary_fields {
    display: none;
  }
</style>

<div id="page-wrapper">
  <section class="top-sec">
    <div class="row">
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
        <h4 class="m-1"><?php if(isset($_GET['id'])) { echo "Update An Organisation :"; } else { echo "Add An Organisation"; } ?></h4>
      </div>
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
        <div class="list_icon text-right mt-1">
          <a href="mngorg.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
        </div>
      </div>
    </div>
    <div><?php echo $msg; ?></div>
    <div class="row"> 
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel panel-default">
          <div class="panel-body p-1">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div id="message">
                <?php
                if (!empty($msg)) {
                  echo "<p style='color: " . ($sql ? 'green' : 'red') . ";'><strong>$msg</strong></p>";
                }
                ?>
              </div>

              <form name="form" id="userForm" class="forms-sample" enctype="multipart/form-data">              
                <fieldset style="margin-left: 10px;">
                  <legend><h5><b style="color: #752c2c;">&nbsp;</b></h5></legend>
                  <div class="col-lg-12">

                    <!-- ====== Organisation Type Radio ====== -->
                    <div class="col-lg-12 col-md-12 col-sm-12" style="margin-bottom:15px;">
                      <div class="form-group">
                        <label><strong>Organisation Type</strong></label><br>
                        <div class="org-type-radio">
                          <label>
                           <!-- Primary Radio -->
                            <input type="radio" name="org_type" value="primary"
                              onclick="toggleOrgType('primary')"
                              <?php
                                $saved_type = isset($row['org_type']) ? $row['org_type'] : '';
                                if(!isset($_GET['id'])) {
                                  // ADD mode: default primary
                                  echo 'checked';
                                } elseif($saved_type == 'primary' || $saved_type == '') {
                                  // EDIT mode: only check primary if actually saved as primary
                                  echo 'checked';
                                }
                              ?>>
                            Primary
                            
                            <!-- Secondary Radio -->
                            <input type="radio" name="org_type" value="secondary"
                              onclick="toggleOrgType('secondary')"
                              <?php
                                if(isset($_GET['id']) && isset($row['org_type']) && $row['org_type'] == 'secondary') {
                                  echo 'checked';
                                }
                              ?>>
                            Secondary
                     </label>
                        </div>
                      </div>
                    </div>

                    <!-- ====== Secondary Fields (hidden by default) ====== -->
                    <div id="secondary_fields" class="col-lg-12 col-md-12 col-sm-12" style="margin-bottom:15px;">
                      <div class="col-lg-4 col-md-6 col-sm-4">
                        <div class="form-group">
                          <label for="parent_org_id">Parent Organisation <span style="color:red;">*</span></label>
                          <select class="form-control select2" name="parent_org_id" id="parent_org_id">
                            <option value="">-- Select Parent Organisation --</option>
                            <?php foreach($primary_orgs as $pr): ?>
                              <option value="<?php echo $pr['id']; ?>"
                                <?php if(isset($row['parent_org_id']) && $row['parent_org_id'] == $pr['id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($pr['organisation']); ?>
                              </option>
                            <?php endforeach; ?>
                          </select>
                          <div class="col-md-12" id="error_parent_org" style="display:none;" align="center">
                            <strong style="color:red;font-size:12px;" id="parent_org_msg"></strong>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-4 col-md-6 col-sm-4">
                        <div class="form-group">
                          <label for="effective_from">Effective From Date <span style="color:red;">*</span></label>
                          <input type="date" class="form-control" name="effective_from" id="effective_from"
                            value="<?php echo isset($row['effective_from']) ? $row['effective_from'] : ''; ?>">
                          <div class="col-md-12" id="error_effective_from" style="display:none;" align="center">
                            <strong style="color:red;font-size:12px;" id="effective_from_msg"></strong>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- ====== End Secondary Fields ====== -->

                    <div class="col-lg-4 col-md-6 col-sm-4">
                      <div class="form-group">
                        <input type="hidden" id="action" name="action" value="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "usrsbmt"; } ?>">
                        <div class="form-group">
                          <label for="organisation">Organisation Name</label>
                          <input type="text" class="form-control" name="organisation" id="organisation" autocomplete="off" value="<?php echo isset($row['organisation']) ? $row['organisation'] : ''; ?>">
                          <span id="organisation-error" class="error-message" style="color: red;"></span>
                          <div class="col-md-12" id="errororg_id" style="display:none;" align="center">
                            <strong style="color:red;font-size: 12px;" id="org_idmsg"></strong>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-4">
                      <div class="form-group">
                        <label for="cin_no">CIN No.</label>
                        <input type="text" class="form-control" name="cin_no" id="cin_no" placeholder="CIN of The Organisation" autocomplete="off" value="<?php echo isset($row['cin_no']) ? $row['cin_no'] : ''; ?>">
                        <span id="cin_no-error" class="error-message" style="color: red;"></span>
                        <div class="col-md-12" id="errorprj_id" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="prj_idmsg"></strong>
                        </div>
                      </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-4">
                      <div class="form-group">
                        <label for="cd_no">Organisation Code</label>
                        <input type="text" class="form-control" name="cd_no" id="cd_no" maxlength="3" placeholder="Code of The Organisation" autocomplete="off" value="<?php echo isset($row['org_cd']) ? $row['org_cd'] : ''; ?>">
                        <span id="cin_no-error" class="error-message" style="color: red;"></span>
                        <div class="col-md-12" id="errorcd_no" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="cd_idmsg"></strong>
                        </div>
                      </div>
                    </div>

                    <div class="col-lg-4 col-md-4 col-sm-4">
                      <div class="form-group">
                        <label for="letter_head_image">Letter Head Image</label>
                        <input type="file" name="fa_id_pic" id="fa_id_pic" class="form-control" value="" autocomplete="off">
                        <?php
                          if(isset($_GET['id'])) {
                            $ltrhead_image = $row['ltrhead_image'];
                            if(!empty($ltrhead_image)) {
                              echo 'image: ' . $ltrhead_image . '<br>';
                              echo '<input type="hidden" name="fa_id_pic_u" value="' . $ltrhead_image . '" class="form-control">';
                            } else {
                              echo 'No existing Image found.';
                              echo '<input type="hidden" name="fa_id_pic_u" value="" class="form-control">';
                            }
                          }
                        ?>
                        <span id="letter_head_error" class="error-message" style="color: red;"></span>
                        <div class="col-md-12" id="errorfa_id_pic" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="fa_id_pic_msg"></strong>
                        </div>
                      </div>
                    </div>

                    <br><br><br><br><br>

                    <div class="col-lg-4 col-md-4 col-sm-4">
                      <div class="form-group">
                        <label for="stmp_id_pic">Stamp Image</label>
                        <input type="file" name="stmp_id_pic" id="stmp_id_pic" class="form-control" value="" autocomplete="off">
                        <?php
                          if(isset($_GET['id'])) {
                            $stmp_id_pic = $row['stmp_id_pic'];
                            if(!empty($stmp_id_pic)) {
                              echo 'Image: ' . $stmp_id_pic . '<br>';
                              echo '<input type="hidden" name="stmp_id_pic_u" value="' . $stmp_id_pic . '" class="form-control">';
                            } else {
                              echo 'No existing Image found.';
                              echo '<input type="hidden" name="stmp_id_pic_u" value="" class="form-control">';
                            }
                          }
                        ?>
                        <span id="stmp_id_pic_error" class="error-message" style="color: red;"></span>
                        <div class="col-md-12" id="errorstmp_id_pic" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="stmp_id_pic_msg"></strong>
                        </div>
                      </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-4">
                      <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" name="description" id="description" rows="3" style="resize: none;" placeholder="Description of The Organisation"><?php echo isset($row['description']) ? $row['description'] : ''; ?></textarea>
                        <span id="description-error" class="error-message" style="color: red;"></span>
                        <div class="col-md-12" id="errdesc_id" style="display:none;" align="center">
                          <strong style="color:red;font-size: 12px;" id="desc_idmsg"></strong>
                        </div>
                      </div>
                    </div>

                  </div>
                  <?php
                    if(isset($_GET['id'])){
                      echo '<input type="button" class="btn btn-success mr-2" value="UPDATE" style="float:right;" onclick="editvalidatefunction();">';
                    } else {
                      echo '<input type="button" class="btn btn-success mr-2" value="ADD" style="float:right;" onclick="validatefunction();">';
                    }
                  ?>
                </fieldset>                                                        
              </form>
            </div>
          </div>
        </div>
      </div>
      <p style="padding-top:20px;">&nbsp;</p>
    </div>
  </section>
</div>

<?php
  require_once('../../new_footer.php');
?>