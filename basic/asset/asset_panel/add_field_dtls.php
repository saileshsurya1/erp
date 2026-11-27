<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   include_once('../../workflownotif.php');
   include_once('../../approvalmatrixfunction.php');
   date_default_timezone_set("Asia/Calcutta");
?>
<?php
if(isset($_POST['tsksbmt'])) {
  //echo "<pre>";print_r($_POST); exit;
  $subtype = $_POST['itemtype'];
  $created_by = $_SESSION['ERP_SESS_ID'];
  $sessionid = $created_by;
  $created_on    = date("Y-m-d H:i:s");
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
  $reqaprvlmsg      = $_POST['itemmsg'];
  $ip_addrs    = $_SERVER['REMOTE_ADDR'];
  $total = count($_POST['feildentry']);
//   for($i = 0; $i < $total; $i++) {
    $add_item = mysqli_real_escape_string($con, $_POST['feildentry']);
    if(isset($_POST['feildentry'])) {
      if(($_POST['feildentry'] )!="") {
        $vw_details = mysqli_query($con,"SELECT * FROM `aset_feild_entry` WHERE`feild_name` ='$add_item'");
        if(mysqli_num_rows($vw_details) > 0) {
          $msg = "Field already exsist..";
          echo '<script>alert("Field already exsist..")</script>';
        } else {
          // This update query is for status filter of all tab 
          $qry = mysqli_query($con,"UPDATE aset_feild_entry SET fltr_status = '0' WHERE sub_type_id = '$subtype'");
          $sql=  "INSERT INTO `aset_feild_entry` (`sub_type_id`, `feild_name`, `stage`,`status`,`fltr_status`,`created_by`) VALUES ('$subtype ','$add_item','0', '0','2','$created_by')";
        //   echo $sql;
        //   exit();
          
          $sql2 = mysqli_query($con, $sql);

          $last_id = mysqli_insert_id($con);
          $query2 = "INSERT INTO `aset_feild_msg_dtls`(`feild_id`, `feild_subtype_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`, `
            ip_addrs`) VALUES ('$last_id', '$subtype','0', '0', '0', '0','$reqaprvlmsg', '','$created_on','$ip_addrs')";

          $result2 = mysqli_query($con, $query2);
        }
      }
      if ($sql2) {
    //echo "<script>alert(1)</script>";
         //=========Work Flow Notification============
    $created_on = date('Y-m-d H:i:s');
    $page_url = "asset/asset_panel/asset_field_appr.php";
    $menuid = getMenuById($con,$page_url);
    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
    $efqcr = mysqli_query($con, $eqcr);
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;

     $stage_no = 0;
     $status = 0;
     $deptid = getdeptid($con,$sessionid);
     $reciever = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
     // $notificationmsg = "Asset Fieldis Created  by :  " . $created_by . " and pending for 1st stage Approval in your side. "; //notification msg
     // $sqlqry = mysqli_query($con, $sql);  
     //$last_id = mysqli_insert_id($con);

    //  $sub_type_qry = mysqli_query($con,"SELECT x.*,y.subtypenm as subtypenms FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` and x.`status`='1' AND y.`id`='$subtype'");
     
     $sub_type_qry = mysqli_query($con,"SELECT x.*,y.subtypenm as subtypenms FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND y.`id`='$subtype'");
     
     $sub_type_name = mysqli_fetch_object($sub_type_qry);

     $msg1 = "In Field details of asset module Field name ".$add_item." added under sub type ".$sub_type_name->subtypenms." added by ".$_SESSION['ERP_SESS_FULLNAME']."  waiting for 1st stage approval.";

     //sendWfnotification($con, $msg1, $last_id, "Asset Field", '', '',  $reciever, "asset/asset_panel/asset_field_appr.php?id=" . $last_id . "&menuid=" . $menuid . "0", $sessionid);
     // saveNotice($con, $last_id, "Asset Field", '', "asset/asset_panel/asset_field_appr.php?id=" . $last_id . "&menuid=" . $menuid . "", '', $msg1, $reciever, $sessionid, $created_on);

     saveNotice($con, $last_id, "Asset Field", '', "asset/asset_panel/asset_field_creation_view.php?id=" . $subtype . "&xid=" . $last_id . "&sub_type_id=".$subtype."", '', $msg1, $reciever, $sessionid, $created_on);
     //saveNotice($con, $tar_id, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
     //=========Work Flow Notification============
     
      echo "<script>alert('Asset Field notification send Successfully.');window.location.replace('add_asset_field.php');</script>";
     //exit();
    }   
    }
//   }
}
?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<!-- date picker -->
   <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
   <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
   <!-- date picker -->
<style type="text/css">
    .iti {
    position: relative;
    display: block;
}
</style>
<?php require_once '../../new_header.php' ?>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Asset Field Entry
               <span class="float-right list_icon mt-1">
                   <a href="add_asset_field.php" ><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
         </div>
           </div>
           <?php 
          if(isset($_GET['msg'])) {
            $msg = $_GET['msg'];
            echo "<i style=color:#33D15B;>".$msg."</i>";
          }
          if(isset($upmsg)) { echo "<i style=color:#33D15B;>".$upmsg."</i>"; }
          if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; }
          if(isset($msg)) { echo "<i style=color:#D71313;>".$msg."</i>"; } 
        ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <form class="form-row" name="form" method="POST" class="forms-sample" action="">
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                      <div class="form-group">
                                        <label for="reconcile" >Under Subtype :</label>
                                        <select name="itemtype" id="itemtype" class="form-control select2" value="" <?php if (isset($_GET['id'])) {echo " disabled='disabled'"; } ?> >
                                            <option value="">--Select Sub-Type--</option>
                                            <?php
                                                $eq = "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1' AND   `undergrp` = 'TYPE' AND `grptypnm` = '1'";
                                                $efq=mysqli_query($con,$eq); 
                                                while ($egq = mysqli_fetch_object($efq)) {
                                                  $select='';
                                                  if($egq->id==$ftch_dtl->sub_type_id) {
                                                      $select='selected';
                                                  }
                                                  echo '<option value="'. $egq->id . '"'.$select.'>'.$egq->subtypenm.'</option>';
                                                }
                                              ?>
                                        </select>
                                      </div>
                                    </div> 
                                    <div class="col-lg-12">
                                      <div id="field_entry"></div>
                                    </div>
                                    <div class="col-lg-12">
                                      <div id="field_entry_vechile"></div>
                                    </div>
                                    <div class="col-lg-12">
                                      <div id="field_add"></div>
                                    </div>
                                    <?php if(isset($_GET['id'])) { ?>
                                  <div class="input_fields_wrap">
                                    <div class="row">
                                      <div class="col-lg-3">
                                        <div class="form-group">
                                          <label for="feildlabel">Add Additional Information:</label>
                                          <?php
                                            $vet = mysqli_query($con,"SELECT * FROM `aset_feild_entry` WHERE sub_type_id = '".$ftch_dtl->sub_type_id."' "); 
                                            while($ftch = mysqli_fetch_object($vet)) {
                                              $total = count($ftch->feild_name);
                                              for($i = 0; $i < $total; $i++) {
                                          ?>
                                          <input type="text" class="form-control" name="feildentry" id="feild[]" value="<?php if(isset($_GET['id'])){echo  $ftch->feild_name; }?>" placeholder="Enter field name"  required="required"><br>

                                          <input type="hidden" class="form-control" name="hidden_feild_entry[]" id="feild[]"value="<?php if(isset($_GET['id'])){echo  $ftch->id; }?>" required="required">

                                          <?php 
                                              }
                                            }
                                          ?>
                                        </div>
                                      </div>
                                      <div class="col-lg-2">
                                        <div class="form-group">
                                          <button class="btn btn-primary btn-xs add_field_button">+</button>
                                        </div>
                                      </div>
                                    </div>
                                  </div> 
                                <?php } ?>
                              </fieldset>
                              <div class="col-lg-12">
                                <input type="submit" name="tsksbmt"  id="tsksbmt" value="SUBMIT" class="btn btn-success mr-2"  class="btn btn-success mr-2" style="float: right;" >  
                              </div>
                            </form>
                            <p style="padding-top:20px;">&nbsp;</p>    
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
 <?php require_once('../../new_footer.php'); ?>
 <script type="text/javascript">
      $(document).ready(function() {
        $("#tsksbmt").css("visibility", "hidden");
        $("#itemtype").change(function() {
          var subtype = $("#itemtype").val();
          if( subtype != '') {
            $.ajax({
              url:"feil_entry1.php",
              data:{s_id:subtype},
              type:'POST',
              success:function(data) {
                var sd = $.trim(data);
                $("#field_entry").html(sd);
              }

            });

            $.ajax({
              url:"add_field.php",
              data:{s_t:subtype},
              type:'POST',
              success:function(data) {
                var sd = $.trim(data);
                $("#field_add").html(sd);
              }
            });

            if (subtype == '6') {
              $.ajax({
                url:"field_entry2.php",
                data:{s_ty:subtype},
                type:'POST',
                success:function(data) {
                  var sd = $.trim(data);
                  $("#field_entry_vechile").html(sd);
                }
              });
            } else {
              $("#field_entry_vechile").html('');
            }
            $("#tsksbmt").css("visibility", "visible");
          }else{
            echo(jrfhckds);
          }
        });

        var subtype = $("#itemtype").val();
        if (subtype != '') {
          $.ajax({
            url:"feil_entry1.php",
            data:{s_id:subtype},
            type:'POST',
            success:function(data) {
              var sd = $.trim(data);
              $("#field_entry").html(sd);
            }
          });

          if (subtype == '6') {
            $.ajax({
              url:"field_entry2.php",
              data:{s_ty:subtype},
              type:'POST',
              success:function(data) {
                var sd = $.trim(data);
                $("#field_entry_vechile").html(sd);
              }
            });
          } else {
            $("#field_entry_vechile").html('');
          }
        }
      });
    </script>
    <script type="text/javascript">
    $(document).ready(function() {
      $("#tsksbmt").click(function(){
        var subtype = $("#itemtype").val();
        var feild_name = $("#feildentry").val();
        if (subtype =='') {
          $('#itemtype').css("border","2px solid #ec1313");
          alert("Please select sub-type");
          $('#itemtype').focus();
          return false;
        }

        if (feild_name =='') {
          $('#feildentry').css("border","2px solid #ec1313");
          alert("Provide your desired feild");
          $('#feildentry').focus();
          return false;
        } else {
          return true;
        }
      });
    });
  </script>