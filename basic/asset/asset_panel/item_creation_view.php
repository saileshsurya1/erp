<?php 
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php');
require_once('msg_function.php');

// Rejection Stage
if (isset($_POST['rejection'])) {
  $itemid       = mysqli_real_escape_string($con, $_POST['itemid']);
  $rjctn        = mysqli_real_escape_string($con, $_POST['rjctn']);
  $stg_id       = mysqli_real_escape_string($con, $_POST['stg_id']);
  $req_to       = '55';
  $rjct_on      = date('Y-m-d H:i:s');
  $updrjct      = mysqli_query($con, "UPDATE `aset_item_creation` SET `reason`='$rjctn',`req_to`='$req_to',`status`='0' WHERE `id`='$itemid'");

  // Notification send code
  $last_id            = $_GET['id'];
  $created_by         = $_SESSION['ERP_SESS_ID'];
  $approver_qry       = mysqli_query($con, "SELECT * FROM asset_approval_matrix where aprv_form='Item Details'");
  $approver_id        = mysqli_fetch_object($approver_qry);
  $item_details_qry   = mysqli_query($con, "SELECT * FROM aset_item_creation where `id`='$itemid'");
  $item_details_data  = mysqli_fetch_object($item_details_qry);
  $amount             = "";
  $apprv_id           = '55';
  $created_id         = $created_by;
  $msg1               = "Item named ".$item_details_data->name . " in Item entry of Asset module is rejected by  " . $_SESSION['ERP_SESS_FULLNAME'] . " for reason - " . $item_details_data->reason;
  $page_url           = "asset/asset_panel/listing.php";

  sendWfnotification($con, $msg1, $last_id, "Asset", 'NA', 'NA', $apprv_id, $page_url, $created_id);
  set_msg('Item Has Been Rejected.','danger');

  if ($updrjct) {
    echo '<script>
      window.location = "listing.php";
    </script>';
  }
}

// Approval Stage
if (isset($_POST['stgaprvl'])) {
  $itemid             = mysqli_real_escape_string($con, $_POST['itemid']);
  $aprvn              = mysqli_real_escape_string($con, $_POST['aprvn']);
  $curemp             = $_SESSION['ERP_SESS_ID'];
  $created_on         = date('Y-m-d H:i:s');
  $created_by         = $_SESSION['ERP_SESS_ID'];
  $srchqr             = mysqli_query($con, "SELECT * FROM `aset_item_creation` WHERE `id`=" . "'.$itemid.'");
  $fthstg             = mysqli_fetch_object($srchqr);
  $final_aprval       = 1;
  $aprvstg            = 2;
  $updfstg            = mysqli_query($con, "UPDATE `aset_item_creation` SET `status`='1',`reason`='$aprvn',`created_by`='$created_by' WHERE `id`='$itemid'");
  
  $last_id            = $_GET['id'];
  $created_by         = $_SESSION['ERP_SESS_ID'];
  $approver_qry       = mysqli_query($con, "SELECT * FROM asset_approval_matrix where aprv_form='Item Details'");
  $approver_id        = mysqli_fetch_object($approver_qry);
  $item_details_qry   = mysqli_query($con, "SELECT * FROM aset_item_creation where `id`=" . "'$itemid'");
  $item_details_data  = mysqli_fetch_object($item_details_qry);
  
  // item details
  $amount             = "";
  $apprv_id           = '55';
  $created_id         = $created_by;
  $msg1               = $item_details_data->name . " is approved by " . $_SESSION['ERP_SESS_FULLNAME']." in Item details section of Asset module.";

  $page_url           = "asset/asset_panel/listing.php";
  sendWfnotification($con, $msg1, $last_id, "Asset", 'NA', 'NA', $apprv_id, $page_url, $created_id);
  set_msg('Item Approved.','success');
  // Notification send code

  $msg = "Item Approved";
  if ($updfstg) {
    echo '<script>
      window.location = "listing.php";
    </script>';
  }
}

// code for edit original
if (isset($_GET['id'])) {
  $item_id      = $_GET['stgaprvl'];
  $id           = $_GET['id'];
  $vw           = mysqli_query($con, "SELECT * FROM `aset_item_creation` WHERE `id`=" . "'$id'");
  $ftch_dtl     = mysqli_fetch_object($vw);

  if (isset($_POST['upreqsubmit'])) {
    $item_type        = $_POST['consumable'];
    $name             = $_POST['item_name'];
    $matid            = $_POST['itemname'];
    $UOM              = $_POST['itemno'];
    $HSN              = $_POST['itemcode'];
    $subtype          = $_POST['itemtype'];
    $description      = $_POST['itemdesc'];
    $asset_type       = $_POST['usertype'];
    if ($asset_type == 'Admin') {
      $asset_code     = $_POST['asetcode'];
    } else {
      $asset_code = '';
    }

    // hidden value
    $query1 = "UPDATE `aset_item_creation` SET `consumable`='$item_type', `name`='$name',`UOM`='$UOM',`hsn`='$HSN',`sub_type`='$subtype',`description`='$description',`asset_type`='$asset_type',`asset_code`='$asset_code', `prj_matid`='$matid',`status`='1' WHERE id = $id ";
    $sql1 = mysqli_query($con, $query1);
    $total = count($_POST['category']);
    for ($e = 0; $e < $total; $e++) {
      if (!isset($_POST['hidden_category'][$e])) {
        $f = $e + 1;
        $category_item = mysqli_real_escape_string($con, $_POST['category'][$e]);
        if ($category_item != '') {
          if (isset($_POST['sub_category' . $f])) {
            $subcategory = count($_POST['subcategory' . $f]);
            for ($j = 0; $j < $subcategory; $j++) {
              $subcategory_item = mysqli_real_escape_string($con, $_POST['subcategory' . $f][$j]);
              if ($subcategory_item != '') {
                $category_insert = mysqli_query($con, "INSERT INTO `asset_category` (`asset_id`, `category`, `sub_category`,`status`) VALUES ('$id','$category_item', '$subcategory_item','1')");
              }
            }
          } else {
            $category_insert = mysqli_query($con, "INSERT INTO `asset_category` (`asset_id`, `category`,`status`) VALUES ('$id','$category_item','1')");
          }
        }
      } else {
        $h = $e + 100;
        if (isset($_POST['hidden_category'][$e])) {
          $category_item      = mysqli_real_escape_string($con, $_POST['category'][$e]);
          $hidden_category    = mysqli_real_escape_string($con, $_POST['hidden_category'][$e]);
          $check_update       = mysqli_query($con, "SELECT * FROM `asset_category` WHERE `asset_id` = '$id' AND `id`='$hidden_category'");
          $check_value        = mysqli_fetch_object($check_update);
          $check_group        = mysqli_query($con, "UPDATE `asset_category` SET `category`='$category_item' WHERE `category` ='$check_value->category' AND  `asset_id` = '$id'");
          $subcategory        = count($_POST['subcategory' . $h]);
          for ($k = 0; $k < $subcategory; $k++) {
            if (!isset($_POST['hidden_subcategory' . $h][$k])) {
              $subcategory_item = mysqli_real_escape_string($con, $_POST['subcategory' . $h][$k]);
              if ($subcategory_item != '') {
                $hidden_subcategory = mysqli_real_escape_string($con, $_POST['hidden_subcategory' . $h][$k]);
                if ($k == 0) {
                  $category_update = mysqli_query($con, "UPDATE `asset_category` SET `sub_category`='$subcategory_item' WHERE id =$hidden_category ");
                } else {
                  $category_insert = mysqli_query($con, "INSERT INTO `asset_category` (`asset_id`, `category`, `sub_category`,`status`) VALUES ('$id','$category_item', '$subcategory_item','1')");
                }
              }
            } else {
              $subcategory_item     = mysqli_real_escape_string($con, $_POST['subcategory' . $h][$k]);
              $hidden_subcategory   = mysqli_real_escape_string($con, $_POST['hidden_subcategory' . $h][$k]);
              $category_update      = mysqli_query($con, "UPDATE `asset_category` SET `sub_category`='$subcategory_item' WHERE id =$hidden_subcategory ");
            }
          }
        }
      }
    }


    if ($sql1) {
      $upmsg = " Your data is updated.";
      header("Location: item_creation.php?msg=$upmsg&id=$id");
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Asset Item Creation : Suryam Group</title>
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <link href="../../css/timeline.css" rel="stylesheet">
    <link href="../../css/startmin.css" rel="stylesheet">
    <link href="../../css/custom-menu.css" rel="stylesheet" type="text/css">
    <link href="../../css/responsive.css" rel="stylesheet" type="text/css">
    <link href="../../css/morris.css" rel="stylesheet">
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../../js/jquery.min.js"></script>
    <script src="../../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <script src="../../js/clock.js" type="text/javascript"></script>
    <script type="text/javascript" src="../../calendar/datepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"
        integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <script src="../../js/clock.js" type="text/javascript"></script>
    <script>
    $(document).ready(function() {
        startclock();

        var max_fields = 5; //Maximum input boxes allowed
        var wrapper = $(".categorycon"); //Fields wrapper
        var add_button = $(".add_field_button");
        if ($('#hidden_count').val() != '') {
          var count = parseInt($('#hidden_count').val());
          var x = parseInt(count) + parseInt("1");
        } else {
          var x = 1;
        }
        var w = 1;

        $(add_button).click(function(e) { //on add input button click
          e.preventDefault();
          if (w < max_fields) { //max input box allowed
            w++;
            if ($('#hidden_count').val() == '') {
            x++;
            }
            $(wrapper).append(
              '<div id="append" class="col-lg-10" style="border-style: double; padding:5px; margin-top:5px;" ><div class="col-lg-5"><div class="form-group"><label for="category">Category:</label><input type="text"  class="form-control category_name" name="category[]" id="category" placeholder="Enter category name" ></div></div><div class="col-lg-5"><div class="form-group"><label for="subcategory">Is Sub-Category Required?</label><input type="checkbox" id="sub_category' +
              x + '" name="sub_category' + x + '" value="subcategory' + x + '" data-id="' +
              x + '"><div id="subcategorycon' + x +
              '" ><div class="col-lg-10"><div class="form-group"><label for="subcategory">Sub-Category:</label><input type="text" class="form-control" name="subcategory' +
              x + '[]" id="subcategory' + x +
              '" placeholder="Enter subcatergory name" ></div></div><div class="col-lg-2"> <div class="form-group"><button type="button" class="btn btn-primary btn-xs" id="subcat' +
              x + '" data-id="' + x +
              '">+</button></div></div></div> </div></div><button type="button" class="btn btn-warning" id="rmv_tbl">X</button></div>'
              );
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
                $('#subcategorycon' + chid).hide();
            }
            if ($('#hidden_count').val() != '') {
                x++;
            }

            var y = 1;
            var wrapper_sub = $("#subcategorycon" + chid);
            $("#subcat" + chid).click(function(e) {
              if (y < max_fields) { //max input box allowed
                y++; //text box increment
                $(wrapper_sub).append(
                  '<div id="sub_append" class="col-lg-12"><div class="col-lg-10" ><div class="form-group"><input type="text" class="form-control" name="subcategory' +
                  chid +
                  '[]" id="subcategory" placeholder="enter subcategory name" ></div></div> <button type="button" class="btn btn-danger btn-xs remove_field_subcategory" id="sub_remove" style="margin-left:25px;">x</button></div>'
                  ); //add input box
              }
            });

            $(wrapper_sub).on("click", "#sub_remove", function(
            e) { //user click on remove text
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
      })
    </script>

    <?php if (isset($_GET['id'])) { ?>

    <script type="text/javascript">
      $(document).ready(function() {

        var add_button_subcategory = $(".add_field_button_sub_category_getid"); //Add button ID

        $(add_button_subcategory).click(function(e) {
          var getid = $(this).data('id');
          var y = 1;
          var max_fields = 5;
          var wrapper_sub = $("#subcategorycon" + getid);
          e.preventDefault();
          if (y < max_fields) { //max input box allowed
            var dataid = $(this).data('id');
            y++;
            $(wrapper_sub).append(
              '<div id="sub_append" class="col-lg-12"><div class="col-lg-4" style="margin-left:410px;"><div class="form-group"><input type="text" class="form-control" name="subcategory' +
              getid +
              '[]" id="subcategory" placeholder="enter subcategory name" ></div></div> <button type="button" class="btn btn-danger btn-xs remove_field_subcategory" >x</button></div>'
              ); //add input box
          }
          $(wrapper_sub).on("click", ".remove_field_subcategory", function(
          e) { //user click on remove text
              e.preventDefault();
              $(this).parent('#sub_append').remove();
              y--;
          })

        });
      });
    </script>
    <?php } ?>

    <script type="text/javascript">
    $(document).ready(function() {
      var max_fields = 5; //Maximum input boxes allowed
      var add_button_subcategory = $(".add_field_button_sub_category"); //Add button ID
      var wrapper_sub = $("#subcategorycon1"); //Fields wrapper
      var y = 1; //initlal text box count
      $(add_button_subcategory).click(function(e) {
        e.preventDefault();
        if (y < max_fields) { //max input box allowed
          y++; //text box increment
          var dataid = $(this).data('id');
          $(wrapper_sub).append(
            '<div id="sub_append" class="col-lg-12"><div class="col-lg-10"><div class="form-group"><input type="text" class="form-control" name="subcategory1[]" id="subcategory" placeholder="enter subcategory name" ></div></div> <button type="button" class="btn btn-danger btn-xs remove_field_subcategory" style="margin-left:25px;">x</button></div>'
            ); //add input box
        }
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
    </script>
</head>
<body>
    <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php 
        require_once('../../header.php');
        require_once('../../menu.php'); 
        ?>
      </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header">Item Creation</h4>
            <?php if(isset($_GET['pg']) && $_GET['pg'] == 'pndng') { ?>
            <span>
              <button onClick='javascript:location.href="<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
            </span>
            <?php } else {?>
            <span>
              <button onClick='javascript:location.href="listing.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
            <?php } 

            echo get_msg();

            if (isset($_GET['sucmsg'])) {
              $sucmsg = $_GET['sucmsg'];
              echo "<i style=color:#33D15B;>" . $sucmsg . "</i>";
            } 

            if (isset($msgel)) {
              echo "<i style=color:#D71313;>" . $msgel . "</i>";
            } 
            
            if (isset($upmsg)) {
              echo "<i style=color:#33D15B;>" . $upmsg . "</i>";
            } 
            ?>
          </div>
        </div>
        <div class="row">
          <form name="form" method="post" class="forms-sample">
            <fieldset>
              <legend>
                  <h5><b>&nbsp;</b></h5>
              </legend>
              <div class="input_fields_wrap">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="consumable">Item Type</label>
                    <?php 
                      if (isset($_GET['id'])) {
                        if ($ftch_dtl->consumable == 'Asset') {
                          echo 'Asset';
                        }
                      } 
                      
                      if (isset($_GET['id'])) {
                        if ($ftch_dtl->consumable == 'Consumable') {
                          echo 'Consumable';
                        }
                      } 
                    ?>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="itemname">Item Name</label>
                    <?php
                      $query = "SELECT `prj_matid` as zz FROM `aset_item_creation`";
                      $result = mysqli_query($con, $query);
                      while ($matfq = mysqli_fetch_object($result)) {
                        $mat_id_ref[] = "'" . $matfq->zz . "'";
                        $rfrn = implode(",", $mat_id_ref);
                      } 
                      
                      if (isset($_GET['id'])) {
                        $sql_fetchs = mysqli_query($con, "SELECT * FROM `prj_material` WHERE status='1' AND `id` =" . $ftch_dtl->prj_matid);
                        $fetch = mysqli_fetch_object($sql_fetchs);
                        echo $fetch->material_name;
                      } 
                      ?>
                      <input type="hidden" name="item_name" id="item_name" value="<?php if (isset($_GET['id'])) {
                                                                  echo $fetch->material_name; } ?>">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                      <label for="itemno">UOM</label>
                      <?php 
                        if (isset($_GET['id'])) {
                          echo $ftch_dtl->UOM;
                        } 
                      ?>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                      <label for="itemcode">HSN Code:</label>
                      <?php 
                        if (isset($_GET['id'])) {
                          echo $ftch_dtl->hsn;
                        } 
                      ?>
                  </div>
                </div>
                <div class="col-lg-3" style="clear: both;">
                  <div class="form-group">
                    <label for="itemtype">Under Sub Type</label>
                    <?php
                      $eq   = "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1' AND   `undergrp` = 'TYPE' AND `grptypnm` = '1'";
                      $efq  = mysqli_query($con, $eq);
                      while ($egq = mysqli_fetch_object($efq)) {
                        if ($egq->id == $ftch_dtl->sub_type) {
                          echo $egq->subtypenm;
                        }
                      }
                    ?>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="itemdesc">Description</label>
                    <?php 
                      if (isset($_GET['id'])) {
                        echo $ftch_dtl->description;
                      }
                    ?>
                  </div>
                </div>
                <input type="hidden" name="usertype" id="usertype" value="<?php if (isset($_GET['id'])) { echo "Admin"; }  ?>">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="usertype">User Type</label>
                    <?php 
                      if (isset($_GET['id'])) {
                        if ($ftch_dtl->asset_type == 'Admin') {
                          echo "Admin";
                        }
                      }

                      if (isset($_GET['id'])) {
                        if ($ftch_dtl->asset_type == 'User') {
                          echo "User";
                        }
                      } ?>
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
                            <?php 
                              //if (isset($_GET['id'])) {
                                echo "$ftch_dtl->asset_code";
                              //}
                            ?>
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
                    <?php 
                      if (isset($_GET['id'])) {
                        echo $ftch_dtl->hsn;
                      }
                    ?>
                  </div>
                </div>
                <?php } ?>


                <?php
                  $asset_code_list = array();
                  $asset_code = mysqli_query($con, "SELECT `asset_code` FROM `aset_item_creation` WHERE `status` = '1' AND `asset_type` = 'Admin'");
                  if (mysqli_num_rows($asset_code) > 0) {
                    while ($fetch_code = mysqli_fetch_object($asset_code)) {
                      $asset_code_list[] = $fetch_code->asset_code;
                    }
                  }
                

                  if (isset($_GET['id'])) {
                    $got_id = $_GET['id'];
                    $fetch_id = mysqli_query($con, "SELECT * FROM `asset_category` WHERE `asset_id` = '$got_id' AND `status`='1' GROUP BY `category` ORDER BY `id`");
                  
                    if (mysqli_num_rows($fetch_id) > 0) {
                    ?>

                    <div class="col-lg-10" style="border-style: double; padding: 5px;">
                      <div class="form-row">
                        <div class="col col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="category">Category:</label>
                            </div>
                        </div>
                        <div class="col col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="subcategory">Sub-Category</label>
                            </div>
                      </div>
                    </div>

                      <?php
                      $d = 100;
                      $count_total = mysqli_num_rows($fetch_id);
                      while ($fetch_category = mysqli_fetch_object($fetch_id)) {
                      ?>
                      <div class="col-lg-12 col-md-12">
                        <div class="col-lg-3 col-md-3 col-sm-6 p-0">
                          <?php echo $fetch_category->category; ?>
                          <input type="hidden" name="hidden_category[]" id="hidden_category[]" class="form-control" value="<?php echo $fetch_category->id; ?>">
                      ` </div>
                        <?php
                          if ($fetch_category->sub_category != '') {
                            $sub_cat_name = mysqli_query($con, "SELECT * FROM `asset_category` WHERE `asset_id` = '$got_id' AND `status`='1' AND `category` = '$fetch_category->category'");
                            $c = 1;
                        ?>
                        <div class="col-lg-4 col-md-4 col-sm-6 p-0">
                          <?php 
                            while ($subcat = mysqli_fetch_object($sub_cat_name)) {
                            echo $subcat->sub_category; 
                          ?>
                          <input type="hidden" class="form-control" name="hidden_subcategory<?php echo $d; ?>[]" id="hidden_subcategory" value="<?php echo $subcat->id; ?>"><br>
                          <?php
                            $c++;
                          }
                          ?>
                        </div>
                        <?php } else { ?>
                        <div class="col-lg-4" id="showsubcategory<?php echo $d; ?>">
                          <input type="text" class="form-control" name="subcategory<?php echo $d; ?>[]" id="subcategory" placeholder="Enter subcatergory name">
                        </div>
                        <?php
                        }
                        $d++;
                        ?>
                      </div>
                      <?php 
                      }
                      ?>
                    </div>
                    <div id="categorycon" class="categorycon"></div>
                    <?php
                    } 
                  } 
                  ?>
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="float-right">
                      <?php
                        $curemp = $_SESSION['ERP_SESS_ID'];
                        $aprvl_stage_qry = mysqli_query($con, "SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Item Details'");
                        $aprvl_stage = mysqli_fetch_object($aprvl_stage_qry);
                        if ($curemp == $aprvl_stage->frstgemp && $ftch_dtl->status == '3') {
                        ?>
                        <!-- $ftch_dtl->aprvl_stage == '1' -->
                        <button type="button" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl<?php echo $ftch_dtl->id; ?>">Approve</button>
                        <button type="button" class="btn btn-danger btn-xs" name="rjctaprvl" id="rjctaprvl<?php echo $ftch_dtl->id; ?>">Reject</button>
                        <?php } ?>
                    </div>
                    <?php if ($curemp == '55') { ?>
                      <input type="submit" name="<?php if (isset($_GET['id'])) {
                                  echo 'upreqsubmit';
                                } elseif (!isset($_GET['stgaprvl'])) {
                                  echo 'itemsbmt';
                                } ?>" id="itemsbmt" value="<?php if (isset($_GET['id'])) {
                                                              echo 'UPDATE';
                                                            } elseif (!isset($_GET['stgaprvl'])) {
                                                              echo 'SUBMIT';
                                                            } ?>" class="btn btn-success mr-2"
                          class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                      <?php } ?>
                  </div>
                  <!-- Reject section kalyani -->
                  <script type="text/javascript">
                  $(document).ready(function() {
                    $("#rejection").click(function() {
                      var rjctnmsg = $("#rjctn").val();
                      if (rjctnmsg == "") {
                        $('#rjctn').css("border", "2px solid #ec1313");
                        alert("Please mention the reason for rejection");
                        $('#rjctn').focus();
                        return false;
                      }
                    });
                    $('#rjctaprvl<?php echo $ftch_dtl->id; ?>').on('click', function(event) {
                      $('#reject<?php echo $ftch_dtl->id; ?>').toggle('show');
                        if ($('#asigntec<?php echo $ftch_dtl->id; ?>').is(":visible")) {
                            $('#asigntec<?php echo $ftch_dtl->id; ?>').hide();
                        }
                      });
                    });
                  </script>
                  <div id="reject<?php echo $ftch_dtl->id; ?>" style="display: none;">
                      <form method="post" class="forms-sample">
                          <div class="row">
                              <input type="hidden" name="itemid" id="itemid"
                                  value="<?php echo $ftch_dtl->id; ?>">
                              <input type="hidden" name="stg_id" id="stg_id"
                                  value="<?php echo $ftch_dtl->aprvl_stage; ?>">
                              <div class="col-lg-8">
                                  <div class="form-group">
                                      <label for="rjctn" style="color: #de140e;">Reject Reason</label>
                                      <textarea class="form-control" name="rjctn" id="rjctn" rows="3"
                                          style="resize: none;" placeholder="Mention briefly why you want to cancel it"></textarea>
                                  </div>
                              </div>
                              <div class="col-lg-4">
                                  <input type="submit" name="rejection" id="rejection" value="Submit & Cancel"
                                      class="btn btn-danger mr-2"
                                      style="margin-top: 40px; font-weight: bolder;">
                              </div>
                          </div>
                      </form>
                  </div>
                  <!-- Reject section end kalyani -->
                  <!-- approve section start -->
                  <script type="text/javascript">
                  jQuery(document).ready(function() {
                      jQuery('#stgaprvl<?php echo $ftch_dtl->id; ?>').on('click', function(event) {
                        jQuery('#asigntec<?php echo $ftch_dtl->id; ?>').toggle('show');
                        if ($('#reject<?php echo $ftch_dtl->id; ?>').is(":visible")) {
                            $('#reject<?php echo $ftch_dtl->id; ?>').hide();
                        }

                        $('#aprvn').prop('required', true);
                      });
                  });
                  </script>
                  <div id="asigntec<?php echo $ftch_dtl->id; ?>" style="display: none;">
                      <form method="post" class="forms-sample">
                          <div class="row">
                              <input type="hidden" name="assign_by" id="assign_by"
                                  value="<?php echo $_SESSION['ERP_SESS_ID'] ?>">
                              <input type="hidden" name="itemid" id="itemid"
                                  value="<?php echo $ftch_dtl->id; ?>">
                              <div class="col-lg-8">
                                  <div class="form-group">
                                      <label for="rjctn" style="color: #de140e;">Approve Reason</label>
                                      <textarea class="form-control" name="aprvn" id="aprvn" rows="3"
                                          style="resize: none;" placeholder="Mention briefly why you want to cancel it"></textarea>
                                  </div>
                              </div>
                              <div class="col-lg-4">
                                  <input type="submit" name="stgaprvl" id="stgaprvl" value="Submit"
                                      class="btn btn-success mr-2"
                                      style="margin-top: 40px; font-weight: bolder;">
                              </div>
                          </div>
                      </form>
                  </div>
                  <!-- approve section end -->
              </div>
            </fieldset>
          </form>
          <p style="padding-top:20px;">&nbsp;</p>
        </div>
      </div>
      <?php require_once('../../footer.php'); ?>
    </div>
    <script src="../../js/metisMenu.min.js"></script>
    <script src="../../js/startmin.js"></script>
  </body>
  <script>
// Form Validation
  $(document).ready(function() {
    $("#itemname").change(function() {
      var mat_id = $(this).val();
      $.ajax({
        url: "get_mtrls_aset.php",
        data: {matid: mat_id},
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
        // Checking for Blank Fields.
        if (item_type == 0) {
            $('#consumable').css("border", "2px solid #ec1313");
            alert("Please provide item type");
            $('#consumable').focus();
            return false;
        }
        if (name == '') {
            $('#consumable').css("border", "1px solid #D3D3D3");
            $('#itemname').css("border", "2px solid #ec1313");
            alert("Please provide item name");
            $('#itemname').focus();
            return false;
        }
        if (UOM == '') {
            $('#itemname').css("border", "1px solid #D3D3D3");
            $('#itemno').css("border", "2px solid #ec1313");
            alert("Provide UOM ");
            $('#itemno').focus();
            return false;
        }
        if (HSN == '') {
            $('#consumable').css("border", "1px solid #D3D3D3");
            $('#itemname, #itemno').css("border", "1px solid #D3D3D3");
            $('#itemcode').css("border", "2px solid #ec1313");
            alert("Provide HSN code");
            $('#itemcode').focus();
            return false;
        }
        if (select == '') {
            $('#consumable').css("border", "1px solid #D3D3D3");
            $('#itemname, #itemno, #itemcode').css("border", "1px solid #D3D3D3");
            $('#itemtype').css("border", "2px solid #ec1313");
            alert("Select sub type");
            $('#itemname').focus();
            return false;
        }
        if (desc == '') {
            $('#consumable').css("border", "1px solid #D3D3D3");
            $('#itemname, #itemno, #itemcode, #itemtype').css("border", "1px solid #D3D3D3");

            $('#itemdesc').css("border", "2px solid #ec1313");
            alert("Provide description ");
            $('#itemdesc').focus();
            return false;
        }
        if (usertype == '') {
            $('#consumable').css("border", "1px solid #D3D3D3");
            $('#itemname, #itemno, #itemcode, #itemtype,#itemdesc').css("border", "1px solid #D3D3D3");

            $('#usertype').css("border", "2px solid #ec1313");
            alert("Provide its user type");
            $('#usertype').focus();
            return false;
        }
        if (assetcode == '' && usertype == 'Admin') {
            $('#consumable').css("border", "1px solid #D3D3D3");
            $('#itemname, #itemno, #itemcode, #itemtype,#itemdesc,#usertype').css("border",
                "1px solid #D3D3D3");

            $('#asetcode').css("border", "2px solid #ec1313");
            alert("Provide the asset code for the admin listed asset ");
            $('#asetcode').focus();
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

</html>