<?php 
   require_once('../../auth.php');
   require_once('../../config.php'); 
   require_once '../../new_header.php';
   ?>
<style type="text/css">
   .iti {
   position: relative;
   display: block;
   }
</style>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Add Godown
               <span class="float-right list_icon mt-1">
               <a href="mygodown.php" ><i class="fa-duotone fa-square-left fa-xl"></i></a>
               </span>
            </h4>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-body p-1">
                  <form class="form-row" method="POST" enctype="multipart/form-data" action="godown_function.php">
                     <!-- <form method="post" enctype="multipart/form-data" name="formUploadFile">    -->
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="godown">Godown Name</label>
                           <input type="text" class="form-control" name="inventory_name" id="inventory_name" placeholder="Inventory Name" autocomplete='off' >
                           <h5 class="godowndiv " id="godownstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                        </div>
                     </div>
                     <?php
                        $sel = "SELECT * from mstr_emp WHERE status= '1'";
                        $res = mysqli_query($con,$sel);

                        $sel1 = "SELECT * from mstr_emp WHERE status= '1'";
                        $res1 = mysqli_query($con,$sel1);

                        $sel2 = "SELECT * from mstr_emp WHERE status= '1'";
                        $res2 = mysqli_query($con,$sel2); 
                    ?>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="godown_incharge">Godown Incharge</label>
                            <select name="godown_incharge" id="godown_incharge" class="form-control select2">
                                <option value="">Select Godown Incharge</option>
                                <?php while ($row = mysqli_fetch_object($res)) { ?>
                                    <?php echo "<option value='" . $row->id ."'>" . $row->fullname."</option>";
                                } ?>
                            </select>
                            <h5 class="godown_indiv " id="godown_instr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                            <label for="godown_mngr">Godown Manager</label>
                            <select name="godown_mngr" id="godown_mngr" class="form-control select2">
                                <option value="">Select Godown Manager</option>
                                <?php while ($row1 = mysqli_fetch_object($res1)) { ?>
                                    <?php echo "<option value='" . $row1->id ."'>" . $row1->fullname."</option>";
                                } ?>
                            </select>
                            <h5 class="godown_mandiv " id="godown_manstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="godown_keeper">Storekeeper</label>
                            <select name="godown_keeper" id="godown_keeper" class="form-control select2">
                                <option value="">Select Storekeeper</option>
                                <?php while ($row2 = mysqli_fetch_object($res2)) { ?>
                                    <?php echo "<option value='" . $row2->id ."'>" . $row2->fullname."</option>";
                                } ?>
                            </select>
                            <h5 class="godown_keepdiv " id="godown_keepstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                        <label for="godown_type"> Godown Type</label>
                            <select name="godown_type" id="godown_type" class="form-control select2">
                                
                                <option value="">Select Godown Type</option>
                                <?php
                                    echo $sql = "SELECT id,parent_name,mstr_type_name FROM `master_type_dtls` WHERE `status`='1' and `parent_name`='master-godowntype'";
                                    $result = mysqli_query($con, $sql);

                                    while ($row = mysqli_fetch_object($result)) {
                                       echo '<option value="' . $row->id . '">' . $row->mstr_type_name . '</option>';
                                    }
                                    ?>
                            </select>
                            <h5 class="godown_tydiv " id="godown_tystr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                        <label for="godown_category"> Godown Category</label>
                            <select name="godown_category" id="godown_category" class="form-control select2">
                                
                                <option value="">Select Godown Type</option>
                                <option value="1">Primary</option>
                                <option value="2">Sub-Godown</option>
                                <?php
                                    // echo $sql = "SELECT id,godown FROM `master_type_dtls` WHERE `status`='1' and `parent_name`='master-godowntype'";
                                    // $result = mysqli_query($con, $sql);

                                    // while ($row = mysqli_fetch_object($result)) {
                                    //    echo '<option value="' . $row->id . '">' . $row->mstr_type_name . '</option>';
                                    // }
                                    ?>
                            </select>
                            <h5 class="godown_cathdiv " id="godown_cathstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="itemmsg">Remarks :</label>
                           <textarea name="itemmsg" id="itemmsg" class="form-control" rows="2"></textarea>
                           <h5 class="msgdiv " id="msgstr" style="color:red;font-size: 12px;font-weight: bold;"></h5>
                        </div>
                     </div>
                     <div class="col-lg-12">
                        <input type="submit" name="itemsbmt" id="itemsbmt" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
// Form Validation
$(document).ready(function(){
$("#itemsbmt").click(function(){
var inventory_name = $("#inventory_name").val();
var godown_incharge = $("#godown_incharge").val();
var godown_mngr = $("#godown_mngr").val();
var godown_keeper = $("#godown_keeper").val();
var godown_type = $("#godown_type").val();
var godown_category = $("#godown_category").val();
var msg = $("#itemmsg").val();

if(inventory_name ==''){
$('#inventory_name').css("border","1px solid #ec1313");
$('#inventory_name').focus();
$("#godownstr").text("! Enter Inventory name ");
$(".godowndiv").show().delay(3000).fadeOut();
return false;
}
if(godown_incharge ==''){
$('#inventory_name').css("border","1px solid #ccc");
$("#godown_instr").text("! Select Godown Incharge ");
$(".godown_indiv").show().delay(3000).fadeOut();
return false;
}
if(godown_mngr ==''){
$("#godown_manstr").text("! Select Godown Manager");
$(".godown_mandiv").show().delay(3000).fadeOut();
return false;
}
if(godown_keeper ==''){
$("#godown_keepstr").text("! Select Store Keeper");
$(".godown_keepdiv").show().delay(3000).fadeOut();
return false;
}
if(godown_type ==''){
$("#godown_tystr").text("! Select Godown type");
$(".godown_tydiv").show().delay(3000).fadeOut();
return false;
}
if(godown_category ==''){
$("#godown_cathstr").text("! Select Godown Category");
$(".godown_cathdiv").show().delay(3000).fadeOut();
return false;
}
if(msg ==''){
$('#itemmsg').css("border","1px solid #ec1313");
$('#itemmsg').focus();
$("#msgstr").text("! Enter Inventory name ");
$(".msgdiv").show().delay(3000).fadeOut();
return false;
}

});
});

</script>