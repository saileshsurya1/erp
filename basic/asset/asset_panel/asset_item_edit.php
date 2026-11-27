<?php require_once('../../config.php'); 
      require_once('../../auth.php');
      require_once '../../new_header.php';
      include('../../workflownotif.php');
      include_once('../../approvalmatrixfunction.php');
?>
<?php 
if(isset($_POST['update'])) { // Update querya
   // echo "<pre>";print_r($_POST);exit;
  $id            = $_GET['id']; 
  $sub_type      = $_POST['subtype'];
  $consumable    = $_POST['consumable'];
  $description   = $_POST['desc'];
  $asset_type    = $_POST['assettype'];
  $message       = $_POST['itemmsg'];
  $name          = $_POST['name'];
  $stage_no = 0;
  $status = 0;
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];

  $qry = "UPDATE `aset_item_creation` SET `sub_type`='$sub_type',`consumable`='$consumable',`description`='$description',`reason`='$message',`status`='0',`aprvl_stage`='0' WHERE  id ='$id'";
  $sql = mysqli_query($con, $qry);
  
  $qryvls = "INSERT INTO aset_item_msg_dtls(aset_id, approved_by, status, app_status, stage_no,ip_addrs) VALUES ('$id','$sessionid','0','0','0','$ip_addrs')";
  $sql1 = mysqli_query($con, $qryvls);
  

  if (isset($sql) AND isset($sql1)) {
    $created_on = date('Y-m-d H:i:s');
    $url = 'asset/asset_panel/asset_listing.php';
    $menuid = getMenuById($con,$url);
    $sessionid      = $_SESSION['ERP_SESS_ID'];
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

     $stage_no = 0;
     $status = 0;
     $sessionid      = $_SESSION['ERP_SESS_ID'];
     $deptid = getdeptid($con,$sessionid);
     $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
      $qry = mysqli_query($con,"SELECT subtypenm FROM fin_grouping_subtype WHERE id = $sub_type");
      $qry1 = mysqli_fetch_object($qry);
      $sub = $qry1->subtypenm;
     
     $notificationmsg = "Item named ".$name. " Under Sub Type " .$sub." is created by ".$created_by." under item details after recheck waiting for approval in your side.";
     
     saveNotice($con, $id,"Item Details", '', "asset/asset_panel/asset_item_creation_view.php?id=" . $id . "&menuid=" . $menuid . "", '', $notificationmsg, $reciever, $sessionid, $created_on);
  echo"<script>alert('Asset item Updated successfully');
       document.location.href='add_asset_item.php';</script>";
  }
}
?>
<?php
if(isset($_GET['id'])) {
$id = $_GET['id'];
$edit_data = mysqli_query($con, "SELECT * FROM `aset_item_creation` WHERE `id`=".$id);

$edit_value = mysqli_fetch_object($edit_data);
}
?>

<?php
   if (isset($_GET['id'])) {
   ?>

<script type="text/javascript">
   $(document).ready(function() {
     var max_fields = 5; //Maximum input boxes allowed
     var wrapper = $(".categorycon"); //Fields wrapper
     var add_button = $(".add_field_button");
     //Add button ID
   
     if ($('#hidden_count').val() != '') {
       var count = parseInt($('#hidden_count').val());
       var x = parseInt(count) + parseInt("1");
   
       // var max_fields = parseInt(x)+parseInt("5");
       // alert(max_fields);
   
     } else {
       var x = 1;
   
     }
     var w = 1;
   
     //initlal text box count
     //initlal text box count
     $(add_button).click(function(e) { //on add input button click
       e.preventDefault();
   
       if (w < max_fields) { //max input box allowed
         //text box increment
         w++;
         if ($('#hidden_count').val() == '') {
           x++;
         }
         $(wrapper).append('<div id="append" class="col-lg-10" style="border-style: double; padding:5px; margin-top:5px;" ><div class="col-lg-5"><div class="form-group"><label for="category">Category:</label><input type="text"  class="form-control category_name" name="category[]" id="category" placeholder="Enter category name" ></div></div><div class="col-lg-5"><div class="form-group"><label for="subcategory">Is Sub-Category Required?</label><input type="checkbox" id="sub_category' + x + '" name="sub_category' + x + '" value="subcategory' + x + '" data-id="' + x + '"><div id="subcategorycon' + x + '" ><div class="col-lg-10"><div class="form-group"><label for="subcategory">Sub-Category:</label><input type="text" class="form-control" name="subcategory' + x + '[]" id="subcategory' + x + '" placeholder="Enter subcatergory name" ></div></div><div class="col-lg-2"> <div class="form-group"><button type="button" class="btn btn-primary btn-xs" id="subcat' + x + '" data-id="' + x + '">+</button></div></div></div> </div></div><button type="button" class="btn btn-warning" id="rmv_tbl">X</button></div>'); //add input box
       }
       $(".category_name").prop('required', true);
       e.preventDefault();
   
       $('#subcategorycon' + x).hide();
       $('#sub_category' + x).click(function() {
         var chid = $(this).data('id');
         $('#subcategorycon' + chid).hide();
         if ($(this).is(":checked")) {
   
   
           $('#subcategorycon' + chid).show();
           $('#subcategory').prop('required', true);
         } else {
           // alert(chid);
           $('#subcategorycon' + chid).hide();
           // $('#subcategorycon'+chid).css('display','none');
           // $('#subcategorycon'+x).hide();
         }
         if ($('#hidden_count').val() != '') {
           x++;
         }
         var y = 1;
         var wrapper_sub = $("#subcategorycon" + chid);
         $("#subcat" + chid).click(function(e) {
           if (y < max_fields) { //max input box allowed
             y++; //text box increment
   
             $(wrapper_sub).append('<div id="sub_append" class="col-lg-12"><div class="col-lg-10" ><div class="form-group"><input type="text" class="form-control" name="subcategory' + chid + '[]" id="subcategory" placeholder="enter subcategory name" ></div></div> <button type="button" class="btn btn-danger btn-xs remove_field_subcategory" id="sub_remove" style="margin-left:25px;">x</button></div>'); //add input box
           }
   
           /*$('#feildlabel'+x).selectize({
               sortField: 'text'
                 });*/
         });
         $(wrapper_sub).on("click", "#sub_remove", function(e) { //user click on remove text
           e.preventDefault();
           $(this).parent('#sub_append').remove();
           y--;
         })
       });
     });
     $(wrapper).on("click", "#rmv_tbl", function(e) { //user click on remove text
       $(this).parent('#append').remove();
       x--;
     });
   });
</script>
<?php } ?>
<?php
   if (isset($_GET['id'])) {
   ?>
<script type="text/javascript">
   $(document).ready(function() {
   
     //Maximum input boxes allowed
     var add_button_subcategory = $(".add_field_button_sub_category_getid"); //Add button ID
     //Fields wrapper
   
     //initlal text box count
   
     $(add_button_subcategory).click(function(e) {
       var getid = $(this).data('id');
   
       var y = 1;
   
       var max_fields = 5;
       //alert(getid);
       var wrapper_sub = $("#subcategorycon" + getid);
   
       //on add input button click
       e.preventDefault();
       if (y < max_fields) { //max input box allowed
         //text box increment
         var dataid = $(this).data('id');
   
         y++;
   
         $(wrapper_sub).append('<div id="sub_append" class="col-lg-12"><div class="col-lg-4" style="margin-left:410px;"><div class="form-group"><input type="text" class="form-control" name="subcategory' + getid + '[]" id="subcategory" placeholder="enter subcategory name" ></div></div> <button type="button" class="btn btn-danger btn-xs remove_field_subcategory" >x</button></div>'); //add input box
       }
   
       /*$('#feildlabel'+x).selectize({
           sortField: 'text'
             });*/
       $(wrapper_sub).on("click", ".remove_field_subcategory", function(e) { //user click on remove text
         e.preventDefault();
         $(this).parent('#sub_append').remove();
         y--;
       })
   
     });
   });
</script>
<?php
   }
   
   ?>
<!-- <script type="text/javascript">
   $(document).ready(function(){var max_fields = 5; //Maximum input boxes allowed
     var add_button_subcategory = $(".add_field_button_sub_category"); //Add button ID
     var wrapper_sub = $("#subcategorycon1"); //Fields wrapper
   
     var y = 1; //initlal text box count
     $(add_button_subcategory).click(function(e) {
       //on add input button click
       e.preventDefault();
       if (y < max_fields) { //max input box allowed
         y++; //text box increment
         var dataid = $(this).data('id');
         //alert(dataid);
   
   
         $(wrapper_sub).append('<div id="sub_append" class="col-lg-12"><div class="col-lg-10"><div class="form-group"><input type="text" class="form-control" name="subcategory1[]" id="subcategory" placeholder="enter subcategory name" ></div></div> <button type="button" class="btn btn-danger btn-xs remove_field_subcategory" style="margin-left:25px;">x</button></div>'); //add input box
       }
   
       /*$('#feildlabel'+x).selectize({
           sortField: 'text'
             });*/
     });
   
     $(wrapper_sub).on("click", ".remove_field_subcategory", function(e) { //user click on remove text
       e.preventDefault();
       $(this).parent('#sub_append').remove();
       y--;
     })
     $('#itemname').selectize({
       sortField: 'text'
     });
   });
</script> -->

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Update Asset Item
               <span class="float-right list_icon mt-1">
                   <a href="add_asset_item.php" ><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
         </div>
        </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <form class="form-row" name="form" method="POST" class="forms-sample" >
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                         <label for="itemname">Item Type:</label>
                                         <select name="consumable" id="consumable" class="form-control select2" <?php if (isset($_GET['id'])) {}?>>
                                 <option value="">--Select Variety Type--</option>
                                 <option value="Asset" <?php if (isset($_GET['id'])) {
                                    if ($edit_value->consumable == 'Asset') {
                                      echo "selected";
                                    }
                                    } ?> >Asset</option>
                                 <option value="Consumable" <?php if (isset($_GET['id'])) {
                                    if ($edit_value->consumable == 'Consumable') {
                                      echo "selected";
                                    }
                                    } ?>>Consumable</option>
                              </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                         <label for="itemname">Item Name:</label>
                                         <input name="name" id = "name" class="form-control" value="<?php echo $edit_value->name; ?>" readonly>

                                        </div>
                                    </div>
                                     <div class="col-lg-3">
                                        <div class="form-group">
                                         <label for="arrear">Uom:</label>
                                         <input type="hidden" name="arrear" id = "arrear" value="<?php echo $edit_value->cId; ?>">
                                         <input class="form-control" value="<?php echo $edit_value->UOM; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                         <label for="arrear">HSN Code:</label>
                                         <input type="hidden" name="arrear" id = "arrear" value="<?php echo $edit_value->cId; ?>">
                                         <input class="form-control" value="<?php echo $edit_value->hsn; ?>" readonly>
                                        </div>
                                    </div>
                                <div class="col-lg-3">
                                       <div class="form-group">
                                          <label for="consumable">Under Sub Type</label>
                                            <select name="subtype" id="subtype" class="form-control" >
                                          <?php
                                                $get_arr_cal = mysqli_query($con, "SELECT id,undergrp,grptypnm,subtypenm FROM fin_grouping_subtype WHERE undergrp='Type' AND grptypnm='1'");
                                                while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                                    <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($edit_value->sub_type == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->subtypenm; ?></option>
                                                <?php } ?>
                                          </select>
                                       </div>
                                    </div>

                                    <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="ltr_ctg_nm1"> Description : </label>
                                        <textarea  id="desc" name="desc" class="form-control" rows="3"    style="resize:none"><?php echo $edit_value->description; ?></textarea>
                                    </div>
                                </div>
                                    <div class="col-lg-3">
                                       <div class="form-group">
                                          <label for="asettype">User Type</label>
                                           <select name="asettype" id="asettype" class="form-control select2" <?php if (isset($_GET['id'])) {echo 'disabled';}?>>
                                 <option value="">--Select User Type--</option>
                                 <option value="Admin" <?php if (isset($_GET['id'])) {
                                    if ($edit_value->asset_type == 'Admin') {
                                      echo "selected";
                                    }
                                    } ?>>Admin</option>
                                 <option value="User" <?php if (isset($_GET['id'])) {
                                    if ($edit_value->asset_type == 'User') {
                                      echo "selected";
                                    }
                                    } ?>>User</option>
                                 dsf
                              </select>
                                       </div>
                                    </div>
                                    <?php
                                       if (isset($_GET['id'])) {
                                         if ($edit_value->asset_type == 'Admin') {
                                       ?>
                                    <!-- <div id=""> -->
                                       <div class="col-lg-3" id="load_code">
                                          <div class="form-group">
                                             <label for="asetcode">Asset Code</label>
                                             <input type="text" class="form-control" name="asetcodee" id="asetcodee" value="<?php if (isset($_GET['id'])) {
                                                echo $edit_value->asset_code;
                                                } ?>">
                                          </div>
                                          <div class="col-lg-10">
                                          <h6 class="asetcodediv " id="asetcodestr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                                       </div>
                                       </div>
                                    <!-- </div> -->
                                    <?php
                                       }
                                       } else {
                                       ?>
                                       <div id="show_cde">
                                    <div class="col-lg-3" >
                                       <div class="form-group">
                                          <label for="asetcode">Asset Code</label>
                                          <input type="text" class="form-control" name="asetcode" id="asetcode" value="<?php if (isset($_GET['id'])) {
                                             echo $edit_value->hsn;
                                              } ?>">
                                       </div>
                                       <div class="col-lg-10">
                                          <h6 class="asetcodediv " id="asetcodestr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                                       </div>
                                    </div>
                                </div>
                                    <?php
                                       }
                                       ?>
                                        <?php
                           if (isset($_GET['id'])) {
                             $got_id = $_GET['id'];
                             $fetch_id = mysqli_query($con, "SELECT * FROM `asset_category` WHERE `asset_id` = '$got_id' AND `status`='1' GROUP BY `category` ORDER BY `id`");
                           ?>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-group">
                              <label for="category">Is Category Required?</label>
                              <input type="checkbox" <?php if (isset($_GET['id'])) {echo 'disabled';}?> id="category" name="category" value="category" <?php if (mysqli_num_rows($fetch_id) > 0) { ?>checked="checked" <?php } ?>>
                           </div>
                        
                        <?php
                           if (mysqli_num_rows($fetch_id) > 0) {
                           ?>
                            <div id="categorycon" class="categorycon">
                        <div class="col-lg-10" style="border-style: double; padding: 5px;">
                           <div class="form-group">
                              <label for="category">Category:</label>
                           </div>
                           <?php
                              $d = 100;
                              $count_total = mysqli_num_rows($fetch_id);
                              while ($fetch_category = mysqli_fetch_object($fetch_id)) {
                              
                              
                              ?>
                           <div class="col-lg-5">
                              <input type="text" class="form-control category_name" name="category[]"  id="category" value="<?php echo $fetch_category->category; ?>" <?php if (isset($_GET['id'])) {echo 'disabled';}?> style="margin-bottom: 10px;">
                              <input type="hidden" name="hidden_category[]" id="hidden_category[]" class="form-control" value="<?php echo $fetch_category->id; ?>">
                           </div>
                           <div class="col-lg-5">
                              <div class="form-group">
                                 <label for="subcategory">Is Sub-Category Required?</label>
                                 <input type="checkbox" id="sub_category<?php echo $d; ?>" <?php if (isset($_GET['id'])) {echo 'disabled';}?> name="sub_category<?php echo $d; ?>" value="subcategory" <?php if ($fetch_category->sub_category != '') {
                                    echo "checked ";
                                    } ?>>
                              </div>
                           </div>
                           <div class="col-lg-1">
                              <div class="form-group">
                                 <!-- <button type="button" <?php if (isset($_GET['id'])) {echo 'disabled';}?> class="btn btn-primary btn-xs add_field_button_sub_category_getid" id=" add_field_button_sub_category_getid" data-id="<?php echo $d; ?>">+</button> -->
                              </div>
                           </div>
                           <?php
                              if ($fetch_category->sub_category != '') {
                                $sub_cat_name = mysqli_query($con, "SELECT * FROM `asset_category` WHERE `asset_id` = '$got_id' AND `status`='1' AND `category` = '$fetch_category->category'");
                                $c = 1;
                                while ($subcat = mysqli_fetch_object($sub_cat_name)) {
                              ?>
                           <div class="col-lg-4" style="margin-left: 420px;">
                              <input type="text" <?php if (isset($_GET['id'])) {echo 'disabled';}?> class="form-control" name="subcategory<?php echo $d; ?>[]" id="subcategory" placeholder="Enter subcatergory name" value="<?php echo $subcat->sub_category; ?>" style="margin-bottom: 10px;">
                              <input type="hidden" class="form-control" name="hidden_subcategory<?php echo $d; ?>[]" id="hidden_subcategory" value="<?php echo $subcat->id; ?>">
                           </div>
                           <?php
                              $c++;
                              }
                              ?>
                           <div id="subcategorycon<?php echo $d; ?>" class="subcategorycon"> </div>
                           <?php
                              } else {
                              ?>
                           <div class="col-lg-4" style="margin-left: 420px;" id="showsubcategory<?php echo $d; ?>">
                              <div class="form-group">
                                 <!--  <label for="subcategory">Sub-Category:</label> -->
                                 <input type="text" class="form-control" name="subcategory<?php echo $d; ?>[]" id="subcategory" placeholder="Enter subcatergory name">
                              </div>
                           </div>
                           <div id="subcategorycon<?php echo $d; ?>" class="subcategorycon"> </div>
                           <?php
                              }
                              $d++;
                              }
                              ?>
                        </div>
                  </div>

                  <div class="col-lg-2">
                     <div class="form-group">
                     <!-- <button type="button" class="btn btn-info btn-xs add_field_button" <?php if (isset($_GET['id'])) {echo 'disabled';}?>>+</button> -->
                     <input type="hidden" name="hidden_count" id="hidden_count" value="<?php echo $count_total; ?>">
                     </div>
                  </div>
                  <div id="categorycon" class="categorycon"></div>
                  <?php
                     } }
                     ?>
                  
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mt-4">
                           <div class="form-group">
                              <label for="itemmsg">Message :</label>
                              <textarea name="itemmsg" id="itemmsg" <?php if (isset($_GET['id'])) {}?> class="form-control" rows="2"><?php if (isset($_GET['id'])) {
                                 echo $edit_value->reason;
                                 } ?></textarea>
                              <!-- <input type="text" name="itemdesc" id="itemdesc" class="form-control" rows="2" value="<?php if (isset($_GET['id'])) {
                                 echo $ftch_dtl->description;
                                 } ?>" > -->
                           </div>
                           <div class="col-lg-10">
                              <h6 class="msgdiv " id="msgstr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                        </div>
                                    <div class="col-lg-12">
                                        <input type="submit" value="Update" name="update" class="btn btn-primary btn-md " id="validationForm" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                                    </div>
                                </form>
                            </div> 
                         </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php require_once('../../new_footer.php'); ?>
   <script type='text/javascript'>
$("#validationForm").click(function(){
    // Make quick references to our fields
    //alert("hiiiiiii");
    var arrear_cal = document.getElementById('arr_c').value;
    var apdate = document.getElementById('id_0').value;
    var desc = document.getElementById('desc').value;
    var remark = document.getElementById('myCheck').value;

    if( arrear_cal=="" || arrear_cal==null){
         alert("Please Select arrear calculation on");
         return false;
     }if( apdate=="" || apdate==null){
         alert("Please Enter applicable date");
         return false;
     }if( desc=="" || desc==null){
         alert("Please Enter description");
         return false;
     }if( remark=="" || remark==null){
         alert("Please Enter remark");
         return false;
     }
});
</script>
<?php
   if (isset($_GET['id'])) {
   ?>
<script type="text/javascript">
   $(document).ready(function() {
     var usertype = $("#asettype").val();
     if (usertype == 'Admin') {
       $("#load_code").show();
       $("#asettype").change(function() {
   
         var usertype = $("#assettype").val();
   
         if (usertype == 'User') {
           $("#load_code").hide();
         }
       });
     } else {
       $("#load_code").hide();
       $("#asettype").change(function() {
         var usertype = $("#asettype").val();
   
         if (usertype == 'Admin') {
           $.ajax({
             url: "admin_asset_code.php",
   
             type: 'POST',
             success: function(data) {
   
               var sd = $.trim(data);
   
               $("#load_code_inner").html(sd);
             }
           });
         }
       });
     }
   });
</script>
<?php
   }
   ?>
<script type="text/javascript">
   $(document).ready(function() {
     $("#show_cde").hide();
     $("#asettype").change(function() {
       var usertype = $("#asettype").val();
       alert(usertype);
   
       if (usertype == 'Admin') {
         $("#show_cde").show();
   
       } else {
         $("#show_cde").hide();
       }
     });
   });
</script>
<script type="text/javascript">
   $(document).ready(function() {
     if (!$("#asetcode").val() == '') {
       $("#asetcode").blur(function() {
         asst = $(this).val();
         var lower_case = asst.toLowerCase();
         var jqueryarray = <?php echo json_encode($asset_code_list); ?>;
         //alert(lower_case);
         var format = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]+/;
         if (jqueryarray.includes(lower_case)) {
           alert("This already exists");
   
         } else if (format.test(asst)) {
           alert('Special characters should not be included');
         }
       });
       //var asetcode = $('#asetcode').val();
       //
     }
   });
</script>


<?php
   if (!isset($_GET['id'])) {
   ?>
<script type="text/javascript">
   $(document).ready(function() {
     $("#categorycon").hide();
     $("#category").click(function() {
       if ($(this).is(":checked")) {
         $("#categorycon").show();
         $(".category_name").prop('required', true);
       } else {
         $("#categorycon").hide();
       }
     });
   });
</script>
<script type="text/javascript">
   $(document).ready(function() {
     $("#subcategorycon1").hide();
     $("#sub_category").click(function() {
       if ($(this).is(":checked")) {
         $("#subcategorycon1").show();
       } else {
         $("#subcategorycon1").hide();
       }
     });
   });
</script>
<?php
   } else {
     $got_id = $_GET['id'];
     $fetch_id = mysqli_query($con, "SELECT * FROM `asset_category` WHERE `asset_id` = '$got_id' AND `status`='1' GROUP BY `category` ORDER BY `id`");
     if (mysqli_num_rows($fetch_id) == 0) {
     ?>
<script type="text/javascript">
   $(document).ready(function() {
     $("#categorycon").hide();
     $("#category").click(function() {
       if ($(this).is(":checked")) {
         $("#categorycon").show();
       } else {
         $("#categorycon").hide();
       }
     });
   });
</script>
<script type="text/javascript">
   $(document).ready(function() {
     $("#subcategorycon1").hide();
     $("#sub_category").click(function() {
       if ($(this).is(":checked")) {
         $("#subcategorycon1").show();
       } else {
         $("#subcategorycon1").hide();
       }
     });
   });
</script>
<?php
   } else {
     $n = 0;
     while ($fetch_data_detail = mysqli_fetch_object($fetch_id)) {
       if ($fetch_data_detail->sub_category == '') {
         $p = $n + 100;
     ?>
<input type="hidden" name="var_value" id="var_value" value="<?php echo $p; ?>">
<script type="text/javascript">
   $(document).ready(function() {
     value = $('#var_value').val();
     $("#showsubcategory" + value).hide();
     $("#sub_category" + value).click(function() {
       if ($(this).is(":checked")) {
         $("#showsubcategory" + value).show();
       } else {
         $("#showsubcategory" + value).hide();
       }
     });
   });
</script>
<?php
   }
   $n++;
   }
   }
   }
   ?>


  



  