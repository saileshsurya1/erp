<?php 
  require_once('../../auth.php'); 
  require_once('../../config.php');
  include('../../workflownotif.php');   
  include "Rentfunctions.php";
  include('../../approvalmatrixfunction.php');
  require_once '../../new_header.php'; 
  $msg = '';
?>
<style>
  /* Style for form fields when validation message is shown */
  .form-group {
    position: relative;
  }
  .error-message {
    color: red;
    position: absolute;
    top: 100%;
    left: 0;
  }
</style>
<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {    
  $id = $_GET['id'];  
  $query = "SELECT * FROM `fin_bankname` WHERE `id`='$id'";
  $result = mysqli_query($con, $query);
  $row = mysqli_fetch_assoc($result); 
  }
?>
<script>
    $(document).ready(function() {
      startclock();
    });

    function editvalidatefunction(){   
    $(".error-message").text("");
    var bnkname = $("#bnkname").val();
    var urlParams = new URLSearchParams(window.location.search);    
    var id = urlParams.get("id");
   
    if( bnkname ==''){
      $("#bnkname_idmsg").html("Please, Enter Bank Name.");
      $("#errorbnk_id").show().delay(6000).fadeOut();
      $('#bnkname').css("border","1px solid #ec1313");
      $('#bnkname').focus();
      $("#bnkname").delay(5000).css("border", "1px solid #ccc");
      return false;  

    }else{
     
        var formData = new FormData(document.getElementById("userForm"));        
        var url = "<?php echo SITE_URL; ?>/basic/master_fin/manageBank/update_bankname.php?id=" + id;
        $.ajax({
          type: "POST",
          url: url,
          data: formData,
          processData: false,
          contentType: false,
          success: function(data) {
            if (data == 1) {
              alert("Bank name updated Successfully ");
              window.location.href = 'mng_bankname.php';
            }else if(data == 2){
              alert("Bank name already exists. Please enter different name.");
            }          
          },
          error: function(xhr, status, error) {
                    console.log("AJAX request failed with status " + status + ": " + error);
                }
        });      
  }
  }
    function validatefunction(){
        $(".error-message").text("");
        var bnkname = $("#bnkname").val();
        if( bnkname ==''){
            $("#bnkname_idmsg").html("Please, Enter Bank Name.");
            $("#errorbnk_id").show().delay(6000).fadeOut();
            $('#bnkname').css("border","1px solid #ec1313");
            $('#bnkname').focus();
            $("#bnkname").delay(5000).css("border", "1px solid #ccc");
            return false;
        }else{
            var formData = new FormData(document.getElementById("userForm"));
            $.ajax({
                type: "POST",
                url: "<?php echo SITE_URL; ?>/basic/master_fin/manageBank/insert_bankname.php",
                data: formData,
                processData: false,
                contentType: false,
                success: function(data){                    
                    if(data == 1){
                        alert("Bank Name Added Successfully");
                        window.location.href = 'mng_bankname.php';
                    } else if( data==2){
                        alert("Bank name already exsit, please enter other name");
                        window.location.href = 'add_banknm.php';
                    }else if(data==3){
                        alert("Data is Not inserted !please try again");
                        window.location.href = 'add_banknm.php';
                    }
                },
                error: function(xhr, status, error) {
                console.log("Something went wrong: " + error);
                }
            });
        }
    }
</script>
<div id="page-wrapper">
    <section class="top-sec">
      <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <h4 class="m-1"><?php if(isset($_GET['id'])) { echo "Update An Organisation :"; } else { echo "Add Bank Name" ;} ?></h4>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="list_icon text-right mt-1">
            <a href="mng_bankname.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
          </div>
        </div>
      </div>
      <!-- /.col-lg-12 -->
      <div><?php echo $msg; ?></div>
      <!-- /.row -->
      <div class="row"> 
        <!-- Body Starts Here -->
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
                
                  <!-- START OF DEPARTMENT DETAILS -->
                  <fieldset style="margin-left: 10px;">
                    <legend><h5><b style="color: #752c2c;">&nbsp;</b></h5></legend>
                    <div class="col-lg-12">
                        <div class="col-lg-4 col-md-6 col-sm-4">
                          <div class="form-group">
                            
                            <input type="hidden" id="action" name="action" value="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "usrsbmt";} ?>">
                                      
                            <div class="form-group">
                              <label for="bnkname">Bank Name</label>
                              <input type="text" class="form-control" name="bnkname" id="bnkname" placeholder="Enter Bank Name" autocomplete="off" value="<?php echo $row['bankname'];  ?>">
                              <span id="bnkname-error" class="error-message" style="color: red;"></span>
                                        <div class="col-md-12" id="errorbnk_id" style="display:none;" align="center">
                                          <strong style="color:red;font-size: 12px;" id="bnkname_idmsg"></strong>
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
                                                          
                                  <!-- END OF DEPARTMENT DETAILS -->
                </form>
              </div>
            </div>
          </div>
        </div>
        <p style="padding-top:20px;">&nbsp;</p>
      </div>
  </section>
<!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php
  require_once('../../new_footer.php');
?>



        
   
    