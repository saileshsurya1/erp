<?php 
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php'); 
require_once('msg_function.php'); 

if(isset($_GET['id'])){
  $id = $_GET['id'];
  $vw = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE  x.`sub_type_id`='$id'and x.`sub_type_id` = y.`id` ");
  $ftch_dtl = mysqli_fetch_object($vw);
}

// new approval code start
if (isset($_POST['stgaprvl'])) {
  extract($_GET);
  $fieldid = mysqli_real_escape_string($con, $_POST['fieldid']);
  $aprvn = mysqli_real_escape_string($con, $_POST['aprvn']);
  $curemp = $_SESSION['ERP_SESS_ID'];	
  $created_on = date('Y-m-d H:i:s');
  $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Field Details'");
  $apprver_list = mysqli_fetch_object($approver_qry);
  $srchqr = mysqli_query($con, "SELECT * FROM `aset_feild_entry` WHERE `id`="."'".$fieldid."'");
  $fthstg = mysqli_fetch_object($srchqr);
  $asset_name_qry = mysqli_query($con, "SELECT * FROM fin_grouping_subtype where `id`='$fthstg->sub_type_id'");
  $asset_name =  mysqli_fetch_object($asset_name_qry);

  // Notification send code (Will send notification when edited by Manoranjan sir)
  $created_by = $_SESSION['ERP_SESS_ID'];
  $amount = "";
  $apprv_id = '55' ;
  $created_id = $created_by;
  $msg1 = "In Field Details of Asset module ".$fthstg->feild_name." under subtype ".$asset_name->subtypenm." is approved by ".$_SESSION['ERP_SESS_FULLNAME'];
  $page_url = "asset/asset_panel/viewpg_feild_entry.php?id=".$fthstg->sub_type_id;
  sendWfnotification($con,$msg1,$last_id,"Asset",'NA','NA',$apprv_id,$page_url,$created_id);
  // Notification send code
  $aprvstg = 2;
  $req_to = '55';
  $updfstg = mysqli_query($con, "UPDATE `aset_feild_entry` SET `status`='1',`req_to`='$req_to',`reason`='$aprvn' WHERE `id`='$fieldid' ");
  if ($updfstg) {
    echo '<script>window.location = "view.php";</script>';
  }
}

// new approval code end
if(isset($_POST['rejection'])) {
  echo "<pre>"; print_r($_POST); exit;
  $fieldid = mysqli_real_escape_string($con, $_POST['fieldid']);
  $rjctn = mysqli_real_escape_string($con, $_POST['rjctn']);
  $stg_id = mysqli_real_escape_string($con, $_POST['stg_id']);
  $approver_query =  mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Field Details'");
  $apprver_list = mysqli_fetch_object($approver_query);
  $req_to = '55';
  $rjct_on = date('Y-m-d H:i:s');
  $updrjct = mysqli_query($con, "UPDATE `aset_feild_entry` SET `reason`='$rjctn',`final_aprval`='2',`status`='0',`aprvl_stage`='$stg_id',`req_to`='$req_to' WHERE `id`='$fieldid'");
  // Notification send code
  $created_by = $_SESSION['ERP_SESS_ID'];
  $approver_qry = mysqli_query($con,"SELECT * FROM asset_approval_matrix where aprv_form='Field Details'");
  $approver_id = mysqli_fetch_object($approver_qry);
  $item_details_qry = mysqli_query($con,"SELECT * FROM aset_feild_entry where `id`='$fieldid'");
  $item_details_data = mysqli_fetch_object($item_details_qry);
  $sub_item_details_qry = mysqli_query($con,"SELECT * FROM fin_grouping_subtype where `id`='$item_details_data->sub_type_id'");
  $sub_item_details_data = mysqli_fetch_object($sub_item_details_qry);
  $amount = "";
  $apprv_id = '55' ;
  $created_id = $created_by;
  $msg1 = "In Field details of asset module Field name ".$item_details_data->feild_name. " under sub type ".$sub_item_details_data->subtypenm." is rejected by ".$_SESSION['ERP_SESS_FULLNAME']." for reason  ".$item_details_data->reason;
  $page_url = "asset/asset_panel/viewpg_feild_entry.php?id=".$item_details_data->sub_type_id;
  sendWfnotification($con,$msg1,$last_id,"Asset",'NA','NA',$apprv_id,$page_url,$created_id);
  // End Notification send code 
  header("location:viewpg_feild_entry.php?id=".$id."&delmsg=".$delmsg);
  if ($updrjct) {
    echo '<script>window.location = "view.php";</script>';
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Asset Field Entry : Suryam Group </title>
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <link href="../../css/timeline.css" rel="stylesheet">
    <link href="../../css/startmin.css" rel="stylesheet">
    <link href="../../css/custom-menu.css" rel="stylesheet" type="text/css">
    <link href="../../css/responcive.css" rel="stylesheet" type="text/css">
    <link href="../../css/morris.css" rel="stylesheet">
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../../js/jquery.min.js"></script>
    <script src="../../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <script type="text/javascript" src="../../calendar/datepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"
        integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"
        integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <script src="../../js/clock.js" type="text/javascript"></script>
    <style type="text/css">
    table,
    tr,
    td {
        text-align: center;
    }
    </style>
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
          <h4 class="page-header">Field Details</h4>
          <span><button onClick='javascript:location.href="view.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button></span>
          <?php 
            echo get_msg();
            if(isset($_GET['msg'])) { 
              $msg = $_GET['msg'];
              echo "<i style=color:#33D15B;>".$msg."</i>";
            } 
            if(isset($_GET['delmsg'])) { 
            $msg = $_GET['delmsg'];
            echo "<i style=color:#de140e;>".$msg."</i>";
            } 
          ?>
        </div>
      </div>
      <form>
        <div class="row">
          <div class="col-lg-6">
            <div class="form-group">
              <label for="itemname"> Sub Type:</label>
              <?php echo $ftch_dtl->subtypenm; ?>
            </div>
          </div>
        </div>
        <input type="hidden" name="hidd_id" id="hidd_id" value="<?php echo $ftch_dtl->sub_type_id; ?>">
        <div class="col-lg-12">
            <div id="field_entry"></div>
        </div>
        <div class="col-lg-12">
            <div id="field_entry_vechile"></div>
        </div>
        <div class="row">
          <div class="col-lg-6">
            <div class="form-group">
            <?php
              $curemp = $_SESSION['ERP_SESS_ID'];	
              $field_id = $_GET['id'];
              $aprvl_stage_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Field Details'");
              $aprvl_stage = mysqli_fetch_object($aprvl_stage_qry); 
            ?>
              <table class="table table-striped table-bordered">
                <tr>
                  <th>Field Name</th>
                  <th>Created On</th>
                  <th>Status</th>
                  <th>Remark</th>
                  <?php if ( $curemp == $aprvl_stage->frstgemp ) { ?>
                  <th>Action</th>
                  <?php }?>
                </tr>
                <?php
                  if(isset($_GET['id']) || isset($_GET['stgaprvl'])) {
                  $vet = mysqli_query($con,"SELECT * FROM `aset_feild_entry` WHERE sub_type_id = '".$ftch_dtl->sub_type_id."' ");
                  //echo "SELECT * FROM `aset_feild_entry` WHERE sub_type_id = '".$ftch_dtl->sub_type_id."' "; exit;
                  while($ftch = mysqli_fetch_object($vet)) {
                    $total = count($ftch->feild_name);
                    for($i = 0; $i < $total; $i++) {
                      echo '<tr>';
                      echo '<td>'. $ftch->feild_name . '</td>' ;
                      echo '<td>'. $ftch->created_on . '</td>' ;
                      echo '<td>';
                      if($ftch->status == 0) {
                          echo 'Rejected';
                        } elseif ($ftch->status == 1) {
                          echo 'Approved';
                        } else {
                          echo 'Pending';
                        }
                        echo '</td>';
                        echo '<td>'.$ftch->reason.'</td>';
                        if ( $curemp == $aprvl_stage->frstgemp ) {

                ?>
                <td>
                  <?php  
                  //  Display approve reject button
                    if($ftch->status == 3){
                  ?>
                  <button type="button" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl<?php echo $ftch->id; ?>">Approve</button>
                  <button type="button" class="btn btn-danger btn-xs" name="rjctaprvl" id="rjctaprvl<?php echo $ftch->id; ?>">Reject</button>
                  <?php  
                    } else {
                      echo 'NA';
                    }
                  ?>
                </td>
                <?php }  
                  echo '</tr>';
                      }
                    }
                  }
                ?>
              </table>
            </div>
          </div>
        </div>
      </form>
      <?php
        $curemp = $_SESSION['ERP_SESS_ID'];	
        $aprvl_stage_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Field Details'");
        $aprvl_stage = mysqli_fetch_object($aprvl_stage_qry);
        $rejct_vet = mysqli_query($con,"SELECT * FROM `aset_feild_entry` WHERE sub_type_id = '".$ftch_dtl->sub_type_id."' ");
        if ( $curemp == $aprvl_stage->frstgemp ) {
      ?>

      <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
              <!-- <a href="viewpg_feild_entry.php?stgaprvl=<?php if(isset($ftch_dtl)){echo $ftch_dtl->id;} ?>" class="btn btn-success btn-xs" name="stgaprvl" id="stgaprvl" onClick="return confirm('Are You Sure You Want To Approve?');">Approve</a>
              <button type="button" class="btn btn-danger btn-xs" name="rjctaprvl" id="rjctaprvl<?php echo $ftch_dtl->id; ?>">Reject</button> -->
            </div>
          </div>
        </div>
        <?php
          }
          while($frejct = mysqli_fetch_object($rejct_vet)) {
        ?>
        <script type="text/javascript">
          $(document).ready(function() {
            $('#rjctaprvl<?php echo $frejct->id; ?>').on('click', function(event) {
              if ($('#aprve<?php echo $frejct->id; ?>').is(":visible")) {
                $('#aprve<?php echo $frejct->id; ?>').hide();
              }
              $('#reject<?php echo $frejct->id; ?>').toggle('show');
              $('#rjctn').prop('required', true);
            });
            $('#stgaprvl<?php echo $frejct->id; ?>').on('click', function(event) {
              if ($('#reject<?php echo $frejct->id; ?>').is(":visible")) {
                $('#reject<?php echo $frejct->id; ?>').hide();
              }
              $('#aprve<?php echo $frejct->id; ?>').toggle('show');
              $('#aprvn').prop('required', true);
            });
          });
        </script>
        <div id="reject<?php echo $frejct->id; ?>" style="display: none;">
          <form method="post" class="forms-sample">
            <div class="row">
              <input type="hidden" name="fieldid" id="fieldid" value="<?php echo $frejct->id; ?>">
              <input type="hidden" name="stg_id" id="stg_id" value="<?php echo $frejct->aprvl_stage; ?>">
              <div class="col-lg-8">
                <div class="form-group">
                  <label for="rjctn" style="color: #de140e;">Reject Reason</label>
                  <textarea class="form-control" required name="rjctn" id="rjctn" rows="3" style="resize: none;" placeholder="Mention briefly why you want to cancel it"></textarea>
                </div>
              </div>
              <div class="col-lg-4">
                  <input type="submit" name="rejection" id="rejection<?php echo $frejct->id; ?>" value="Submit & Cancel" class="btn btn-danger mr-2" style="margin-top: 40px; font-weight: bolder;">
              </div>
            </div>
          </form>
          </div>
          <div id="aprve<?php echo $frejct->id; ?>" style="display: none;">
            <form method="post" class="forms-sample">
              <div class="row">
                <input type="hidden" name="fieldid" id="fieldid" value="<?php echo $frejct->id; ?>">
                <input type="hidden" name="stg_id" id="stg_id" value="<?php echo $frejct->aprvl_stage; ?>">
                <div class="col-lg-8">
                    <div class="form-group">
                        <label for="aprvn" style="color: #de140e;">Approve Reason</label>
                        <textarea class="form-control" name="aprvn" id="aprvn" rows="3" style="resize: none;" placeholder="Mention briefly why you want to approve it"></textarea>
                    </div>
                </div>
                <div class="col-lg-4">
                    <input type="submit" name="stgaprvl" id="stgaprvl<?php echo $frejct->id; ?>" value="Submit" class="btn btn-success mr-2" style="margin-top: 40px; font-weight: bolder;">
                </div>
              </div>
            </form>
          </div>
          <?php }?>
          <!-- Reject section end kalyani -->
          <p style="padding-top:20px;">&nbsp;</p>
        </div>
      </div>
      <?php require_once('../../footer.php'); ?>
    </div>

    <script src="../../js/metisMenu.min.js"></script>
    <script src="../../js/startmin.js"></script>
  </body>

<script type="text/javascript">
$(document).ready(function() {
  var subtype = $("#hidd_id").val();
  if (subtype != '') {
    $.ajax({
      url: "feil_entry1.php",
      data: {s_id: subtype},
      type: 'POST',
      success: function(data) {
        var sd = $.trim(data);
        $("#field_entry").html(sd);
      }
    });

    $.ajax({
      url: "add_field.php",
      data: {s_t: subtype},
      type: 'POST',
      success: function(data) {
        var sd = $.trim(data);
        $("#field_add").html(sd);
      }
    });
    if (subtype == '6') {
      $.ajax({
        url: "field_entry2.php",
        data: {s_ty: subtype},
        type: 'POST',
        success: function(data) {
          var sd = $.trim(data);
          $("#field_entry_vechile").html(sd);
        }
      });
    } else {
      $("#field_entry_vechile").html('');
    }
    $("#tsksbmt").css("visibility", "visible");
  }
});
</script>

</html>