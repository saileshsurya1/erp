<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
require_once '../../new_header.php';
?>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<!-- // Used For Auto Typing Search-->
<style type="text/css">
   .iti {
   position: relative;
   display: block;
   }
</style>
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
<script type="text/javascript">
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
    //  $('#itemname').selectize({
    //   sortField: 'text'
    //  });
   });
</script>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Add Item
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
                     <form class="form-row" method="POST" action="asset_function.php">
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="consumable">Item Type</label>
                              <select name="consumable" id="consumable" class="form-control select2" <?php if (isset($_GET['id'])) {echo 'disabled';}?>>
                                 <option value="">--Select Variety Type--</option>
                                 <option value="Asset" <?php if (isset($_GET['id'])) {
                                    if ($ftch_dtl->consumable == 'Asset') {
                                      echo "selected";
                                    }
                                    } ?> >Asset</option>
                                 <option value="Consumable" <?php if (isset($_GET['id'])) {
                                    if ($ftch_dtl->consumable == 'Consumable') {
                                      echo "selected";
                                    }
                                    } ?>>Consumable</option>
                              </select>
                              <div class="col-lg-10">
                                <h6 class="itemdiv " id="itemstr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                            </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="itemname">Item Name</label>
                              
                              <select name="itemname" class="form-control select2" id="itemname" required="">
                                 <option value="">--Select Material--</option>
                                 <?php
                                    $eq = "SELECT id,material_name,status,uom,hsn_code FROM `prj_material` WHERE `status`='1' AND uom!='' AND hsn_code!=''";
                                    $efq = mysqli_query($con, $eq);
                                    
                                    while ($egq = mysqli_fetch_object($efq)) {
                                      $select = '';
                                      if ($egq->id == $ftch_dtl->name) {
                                        $select = 'selected';
                                      }
                                      echo '<option value="' . $egq->id . '"' . $select . '>' . $egq->material_name . '</option>';
                                    }
                                    ?>
                              </select>
                             
                              <input type="hidden" name="item_name" id="item_name" value="<?php if (isset($_GET['id'])) {
                                 echo $fetch->material_name;
                                 } ?>">
                              <!-- ID For Who given the Task -->
                              <div class="col-lg-10">
                                <h6 class="itemnamediv " id="itemnamestr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                            </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="itemno">UOM</label>
                              <input type="text" class="form-control" name="itemno" id="itemno" readonly value="<?php if (isset($_GET['id'])) {
                                 echo $ftch_dtl->UOM;
                                 } ?>">
                           </div>
                           <div class="col-lg-10">
                             <h6 class="uomdiv " id="uomstr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                         </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="itemcode">HSN Code:</label>
                              <input type="text" class="form-control" name="itemcode" id="itemcode" readonly value="<?php if (isset($_GET['id'])) {
                                 echo $ftch_dtl->hsn;
                                 } ?>">
                              <!-- ID For Who given the Task -->
                           </div>
                           <?php
                           if(isset($_POST['matid'])) {
                                 $mid = $_POST['matid'];
                                 $m_qry = mysqli_query($con, "SELECT DISTINCT * FROM `prj_material` WHERE `id`=".$mid);
                                 $m_ftch = mysqli_fetch_object($m_qry);
                                   $response = array("material" => $m_ftch->material_name, "uom" => $m_ftch->uom, "hsn" => $m_ftch->hsn_code);
                                    echo json_encode($response);
                               }
                           ?>
                           <div class="col-lg-10">
                              <h6 class="hsndiv " id="hsnstr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="itemtype">Under Sub Type</label>
                              <select name="itemtype" id="itemtype" class="form-control select2" value="" <?php if (isset($_GET['id'])) {echo 'disabled';}?>>
                                 <option value="">--Select Sub-Type--</option>
                                 <?php
                                    $eq = "SELECT id,undergrp,grptypnm,status,subtypenm FROM `fin_grouping_subtype` WHERE `status`='1' AND   `undergrp` = 'TYPE' AND `grptypnm` = '1'";
                                    $efq = mysqli_query($con, $eq);
                                    
                                    while ($egq = mysqli_fetch_object($efq)) {
                                      $select = '';
                                      if ($egq->id == $ftch_dtl->sub_type) {
                                        $select = 'selected';
                                      }
                                      echo '<option value="' . $egq->id . '"' . $select . '>' . $egq->subtypenm . '</option>';
                                    }
                                    ?>
                              </select>
                              <div class="col-lg-10">
                                 <h6 class="subdiv " id="substr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="itemdesc">Description</label>
                              <textarea name="itemdesc" id="itemdesc" <?php if (isset($_GET['id'])) {echo 'disabled';}?> class="form-control" rows="2"><?php if (isset($_GET['id'])) {
                                 echo $ftch_dtl->description;
                                 } ?></textarea>
                              <!-- <input type="text" name="itemdesc" id="itemdesc" class="form-control" rows="2" value="<?php if (isset($_GET['id'])) {
                                 echo $ftch_dtl->description;
                                 } ?>" > -->
                           </div>
                           <div class="col-lg-10">
                              <h6 class="descdiv " id="descstr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="usertype">User Type</label>
                              <select name="usertype" id="usertype" class="form-control select2" <?php if (isset($_GET['id'])) {echo 'disabled';}?>>
                                 <option value="">--Select User Type--</option>
                                 <option value="Admin" <?php if (isset($_GET['id'])) {
                                    if ($ftch_dtl->asset_type == 'Admin') {
                                      echo "selected";
                                    }
                                    } ?>>Admin</option>
                                 <option value="User" <?php if (isset($_GET['id'])) {
                                    if ($ftch_dtl->asset_type == 'User') {
                                      echo "selected";
                                    }
                                    } ?>>User</option>
                                 dsf
                              </select>
                              <div class="col-lg-10">
                              <h6 class="userdiv " id="userstr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                           </div>
                        </div>
                        <?php
                           if (isset($_GET['id'])) {
                             if ($ftch_dtl->asset_type == 'Admin') {
                           ?>
                        <div id="load_code">
                           <div class="col-lg-3">
                              <div class="form-group">
                                 <label for="asetcode">Asset Code</label>
                                 <input type="text" class="form-control" name="asetcodee" id="asetcodee" value="<?php if (isset($_GET['id'])) {
                                    echo $ftch_dtl->asset_code;
                                    } ?>">
                              </div>
                              <div class="col-lg-10">
                              <h6 class="asetcodediv " id="asetcodestr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                           </div>
                        </div>
                        <?php
                           }
                           } else {
                           ?>
                        <div class="col-lg-3" id="show_cde">
                           <div class="form-group">
                              <label for="asetcode">Asset Code</label>
                              <input type="text" class="form-control" name="asetcode" id="asetcode" value="<?php if (isset($_GET['id'])) {
                                 echo $ftch_dtl->hsn;
                                  } ?>">
                           </div>
                           <div class="col-lg-10">
                              <h6 class="asetcodediv " id="asetcodestr" style="color:red;font-size: 13px;font-weight: bold;"></h6>
                           </div>
                        </div>
                        <?php
                           }
                           ?>
                        <?php
                           $asset_code_list = array();
                           $asset_code = mysqli_query($con, "SELECT `asset_code` FROM `aset_item_creation` WHERE `status` = '1' AND `asset_type` = 'Admin'");
                           if (mysqli_num_rows($asset_code) > 0) {
                             while ($fetch_code = mysqli_fetch_object($asset_code)) {
                               $asset_code_list[] = $fetch_code->asset_code;
                             }
                           }
                           ?>
                        <?php
                           if (isset($_GET['id'])) {
                             $got_id = $_GET['id'];
                             $fetch_id = mysqli_query($con, "SELECT * FROM `asset_category` WHERE `asset_id` = '$got_id' AND `status`='1' GROUP BY `category` ORDER BY `id`");
                             //echo "SELECT * FROM `asset_category` WHERE `asset_id` = '$got_id' AND `status`='1' GROUP BY `category` ORDER BY `id`";
                           
                             // $fetch_data = mysqli_fetch_object($fetch_id);
                           ?>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           <div class="form-group">
                              <label for="category">Is Category Required?</label>
                              <input type="checkbox" <?php if (isset($_GET['id'])) {echo 'disabled';}?> id="category" name="category" value="category" <?php if (mysqli_num_rows($fetch_id) > 0) { ?>checked="checked" <?php } ?>>
                           </div>
                        </div>
                        <?php
                           if (mysqli_num_rows($fetch_id) > 0) {
                           ?>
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
                                 <button type="button" <?php if (isset($_GET['id'])) {echo 'disabled';}?> class="btn btn-primary btn-xs add_field_button_sub_category_getid" id=" add_field_button_sub_category_getid" data-id="<?php echo $d; ?>">+</button>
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
                     <button type="button" class="btn btn-info btn-xs add_field_button" <?php if (isset($_GET['id'])) {echo 'disabled';}?>>+</button>
                     <input type="hidden" name="hidden_count" id="hidden_count" value="<?php echo $count_total; ?>">
                     </div>
                  </div>
                  <div id="categorycon" class="categorycon"></div>
                  <?php
                     } else {
                     ?>
                  <div id="categorycon" class="categorycon">
                     <div class="col-lg-10" style="border-style: double; ">
                        <div class="col-lg-5">
                           <div class="form-group">
                           <label for="category">Category:</label>
                           <input type="text" class="form-control" name="category[]" id="category" placeholder="Enter category name">
                           </div>
                        </div>
                        <div class="col-lg-5">
                           <div class="form-group">
                           <label for="subcategory">Is Sub-Category Required?</label>
                           <input type="checkbox" id="sub_category" name="sub_category1" value="subcategory">
                              <div id="subcategorycon1" class="subcategorycon">
                                 <div class="col-lg-10" style="border-color: grey;">
                                    <div class="form-group">
                                    <label for="subcategory">Sub-Category:</label>
                                    <input type="text" class="form-control" name="subcategory1[]" id="subcategory" placeholder="Enter subcatergory name">
                                    </div>
                                 </div>
                                 <div class="col-lg-2">
                                    <div class="form-group">
                                    <button type="button" class="btn btn-primary btn-xs add_field_button_sub_category" data-id="1">+</button>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-2">
                        <div class="form-group">
                        <button type="button" class="btn btn-info btn-xs add_field_button">+</button>
                        <input type="hidden" name="hidden_count" id="hidden_count" value="">
                        </div>
                     </div>
                  </div>
                  <?php
                     }
                     } else {
                     ?>
                  <div class="col-lg-12">
                  <!--  <div class="col-lg-4"> -->
                     <div class="form-group">
                     <label for="category">Is Category Required?</label>
                     <input type="checkbox" id="category" name="category" value="category">
                     </div>
                     <div id="categorycon" class="categorycon">
                        <div class="col-lg-10" style="border-style: double; ">
                           <div class="col-lg-5">
                              <div class="form-group">
                              <label for="category">Category:</label>
                              <input type="text"  class="form-control category_name" name="category[]" id="category" placeholder="Enter category name">
                              </div>
                           </div>
                           <div class="col-lg-5">
                              <div class="form-group">
                              <label for="subcategory">Is Sub-Category Required?</label>
                              <input type="checkbox" id="sub_category" name="sub_category1" value="subcategory">
                                 <div id="subcategorycon1" class="subcategorycon">
                                    <div class="col-lg-10" style="border-color: grey;">
                                       <div class="form-group">
                                       <label for="subcategory">Sub-Category:</label>
                                       <input type="text" class="form-control" name="subcategory1[]" id="subcategory" placeholder="Enter subcatergory name">
                                       </div>
                                    </div>
                                    <div class="col-lg-2">
                                       <div class="form-group">
                                       <button type="button" class="btn btn-primary btn-xs add_field_button_sub_category" data-id="1">+</button>
                                       <input type="hidden" name="hidden_count" id="hidden_count" value="">
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           </div>
                           <div class="col-lg-2">
                              <div class="form-group">
                                 <button type="button" class="btn btn-info btn-xs add_field_button">+</button>
                              </div>
                           </div>
                     </div>
                  <!--      </div> -->
                  <?php
                     }
                     ?>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="itemmsg">Message :</label>
                              <textarea name="itemmsg" id="itemmsg" <?php if (isset($_GET['id'])) {echo 'disabled';}?> class="form-control" rows="2"><?php if (isset($_GET['id'])) {
                                 echo $ftch_dtl->description;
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
                  
                  <input type="submit" name="itemsbmt" id="itemsbmt" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                 
                  </div>
                  
                  </form>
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
   </script>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
   // Form Validation
   $(document).ready(function() {
   
     $("#itemname").change(function() {
       var mat_id = $(this).val();
   
       $.ajax({
         url: "get_mtrls_aset.php",
         data: {
           matid: mat_id
         },
         type: 'POST',
         dataType: "json",
         success: function(response) {
           $("#item_name").val(response.material);
           $("#itemno").val(response.uom);
           $("#itemcode").val(response.hsn);
         }
       });
     });
   
     $("#itemsbmt").click(function() {
       var item_type = $("#consumable").val();
       var name = $("#itemname").val();
       var UOM = $("#itemno").val();
       var HSN = $("#itemcode").val();
       var select = $('#itemtype').val();
       var desc = $("#itemdesc").val();
       var usertype = $("#usertype").val();
       var assetcode = $("#asetcode").val();
       var msg = $("#itemmsg").val();
       // Checking for Blank Fields.
       if (item_type == "") {
          $('#consumable').css("border", "1px solid #ec1313");
          $('#consumable').focus();
          $("#itemstr").text("! Select item type ");
          $(".itemdiv").show().delay(3000).fadeOut();
          return false;
       }
       if (name == '') {
         $('#consumable').css("border", "1px solid #D3D3D3");
         $('#itemname').css("border", "2px solid #ec1313");
         $('#itemname').focus();
         $("#itemnamestr").text("! Select item name ");
         $(".itemnamediv").show().delay(4000).fadeOut();
         return false;
       }
       if (UOM == '') {
         $('#itemname').css("border", "1px solid #D3D3D3");
         $('#itemno').css("border", "2px solid #ec1313");
         $('#itemno').focus();
         $("#uomstr").text("! Uom necessary ");
         $(".uomdiv").show().delay(4000).fadeOut();
         return false;
       }
       if (HSN == '') {
         $('#consumable').css("border", "1px solid #D3D3D3");
         $('#itemname, #itemno').css("border", "1px solid #D3D3D3");
         $('#itemcode').css("border", "2px solid #ec1313");
         $('#itemcode').focus();
         $("#hsnstr").text("! provide hsn code ");
         $(".hsndiv").show().delay(4000).fadeOut();
         return false;
       }
       if (select == '') {
         $('#consumable').css("border", "1px solid #D3D3D3");
         $('#itemname, #itemno, #itemcode').css("border", "1px solid #D3D3D3");
         $('#itemtype').css("border", "2px solid #ec1313");
         $('#itemname').focus();
         $("#substr").text("! provide hsn code ");
         $(".subdiv").show().delay(4000).fadeOut();
         return false;
       }
       if (desc == '') {
         $('#consumable').css("border", "1px solid #D3D3D3");
         $('#itemname, #itemno, #itemcode, #itemtype').css("border", "1px solid #D3D3D3");
         $('#itemdesc').css("border", "2px solid #ec1313");
         $('#itemdesc').focus();
         $("#descstr").text("! description here ");
         $(".descdiv").show().delay(4000).fadeOut();
         return false;
       }
       if (usertype == '') {
         $('#consumable').css("border", "1px solid #D3D3D3");
         $('#itemname, #itemno, #itemcode, #itemtype,#itemdesc').css("border", "1px solid #D3D3D3");
         $('#usertype').css("border", "2px solid #ec1313");
         $('#usertype').focus();
         $("#userstr").text("! select user type ");
         $(".userdiv").show().delay(4000).fadeOut();
         return false;
       }
       if (assetcode == '' && usertype == 'Admin') {
         $('#consumable').css("border", "1px solid #D3D3D3");
         $('#itemname, #itemno, #itemcode, #itemtype,#itemdesc,#usertype').css("border", "1px solid #D3D3D3");
         $('#asetcode').css("border", "2px solid #ec1313");
         $('#asetcode').focus();
         $("#asetcodestr").text("! provide aset code ");
         $(".asetcodediv").show().delay(4000).fadeOut();
         return false;
       }if (msg == '' ) {
         $('#itemmsg').css("border", "1px solid #D3D3D3");
         $('#itemname, #itemno, #itemcode, #itemtype,#itemdesc,#usertype,#asetcode').css("border", "1px solid #D3D3D3");
         $('#asetcode').css("border", "2px solid #ec1313");
         $('#asetcode').focus();
         $("#msgstr").text("! Write your message here... ");
         $(".msgdiv").show().delay(4000).fadeOut();
         return false;
       } else {
         return true;
       }
     });
   });
</script>
<?php
   if (isset($_GET['id'])) {
   ?>
<script type="text/javascript">
   $(document).ready(function() {
     var usertype = $("#usertype").val();
     if (usertype == 'Admin') {
       $("#load_code").show();
       $("#usertype").change(function() {
   
         var usertype = $("#usertype").val();
   
         if (usertype == 'User') {
           $("#load_code").hide();
         }
       });
     } else {
       $("#load_code").hide();
       $("#usertype").change(function() {
         var usertype = $("#usertype").val();
   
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
     $("#usertype").change(function() {
       var usertype = $("#usertype").val();
   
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









