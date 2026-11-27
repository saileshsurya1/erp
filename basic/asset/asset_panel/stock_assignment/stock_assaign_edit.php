<?php
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../workflownotif.php');
   include_once('../../../approvalmatrixfunction.php');
   ?>
<?php 
if(isset($_POST['itemsbmt'])) { 
  // Assuming $con is your mysqli connection object
  $id            = $_GET['id']; 
  $asset_no      = $_GET['aset_no'];
  $assaign_to    = mysqli_real_escape_string($con, $_POST['ass_to']);
  $assaign_dt    = mysqli_real_escape_string($con, $_POST['from_date']);
  $project_site = mysqli_real_escape_string($con, $_POST['site']);
  $stage_no      = 0;
  $status        = 0;
  $ip_addrs     = $_SERVER['REMOTE_ADDR'];
  $sessionid    = $_SESSION['ERP_SESS_ID'];
  $created_date  = date("Y-m-d H:i:s");

  $update = "UPDATE `aset_stock_assaignment` SET `assaign_to`='$assaign_to', `assaign_dt`='$assaign_dt', `project_site`='$project_site', `appr_status`='0', `stage`='0' WHERE id='$id'";

  $qry = mysqli_query($con, $update);
  $qryvls = "INSERT INTO `aset_stock_assign_msg_dtls`(`stock_assign_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`,`ip_addrs`) VALUES ('$id','$sessionid','0','0','0','','','$created_date','$ip_addrs')";

  $sql1 = mysqli_query($con, $qryvls);
 
  if ($qry && $sql1) {
    $created_on = date('Y-m-d H:i:s');
    $page_url = "asset/asset_panel/stock_assignment/stock_assign.php";
    $menuid = getMenuById($con,$page_url);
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
     $qtr = mysqli_query($con, "SELECT x.*,x.description as xdesc, y.* FROM  aset_stock_entry  x, aset_item_creation  y WHERE  x.auto_serial = '$asset_no' AND x.item_name = y.id");

     $fetch = mysqli_fetch_object($qtr);
    
      $msg1 =  "Asset named ".$fetch->xdesc." with asset no. ".$asset_no." After Updated by ".$_SESSION['ERP_SESS_FULLNAME']." is pending for approval in your side";
      $page_url = "asset/asset_panel/stock_assignment/stock_assign.php";
      // sendWfnotification($con, $msg1, $last_id, "Asset", '', '',  $reciever, "asset/asset_panel/stock_assign.php?id=" . $last_id . "&menuid=" . $menuid . "", $sessionid);
      saveNotice($con, $id, "stock assign", '', "asset/asset_panel/stock_assignment/stock_assaign_view.php?aset_no=" . $asset_no . "&id=" . $id . "", '', $msg1, $reciever, $sessionid, $created_on);
     
     //=========Work Flow Notification============
     
    echo "<script>alert('Stock Assaign Updated successfully');
          document.location.href='stock_assign.php';</script>";
  } else {
    echo "Error: " . mysqli_error($con);
  }
}
?>

<?php
if(isset($_GET['id'])) {
$id = $_GET['id'];
$asset_no = $_GET['aset_no'];
$edit_data = mysqli_query($con, "SELECT x.*, y.* FROM `aset_stock_assaignment` x JOIN `aset_stock_entry` y ON x.asset_no = y.auto_serial WHERE x.`id`= $id AND x.`asset_no`= '$asset_no'");

$edit_value = mysqli_fetch_object($edit_data);
//echo"<pre>";print_r($edit_value);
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
<?php require_once '../../../new_header.php' ?>
<div id="page-wrapper">
<section class="top-sec">
   <div class="row">
     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text center">Asset Stock Assignment Edit
                 <span class="float-right list_icon mt-1">
                     <a href="manage_stock_assign.php"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
           </div>
      <?php
         if(isset($_GET['aset_no'])) {
           ?>
      <?php if(isset($_GET['msg'])) { 
         $msg = $_GET['msg'];
         echo "<i style=color:#33D15B;>".$msg."</i>";
         } ?>
      <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
      <?php if(isset($upmsg)) { echo "<i style=color:#33D15B;>".$upmsg."</i>"; } ?>
      <?php
         }
         else{
          ?>
      <?php if(isset($_GET['msg'])) { 
         $msg = $_GET['msg'];
         echo "<i style=color:#33D15B;>".$msg."</i>";
         } ?>
      <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
      <?php if(isset($upmsg)) { echo "<i style=color:#33D15B;>".$upmsg."</i>"; } ?>
      <?php } ?>
   </div>
   <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <div class="panel panel-default">
            <div class="panel-body p-1">
               <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> -->
                  <form class="" name="form" method="POST" class="" action="">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="ass_no">Asset No:</label>
                      <input type="text" class="form-control" name="ass_no" id="ass_no" autocomplete="off" value="<?php echo $edit_value->asset_no?>" readonly>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <div class="form-row">
                            <!-- <label for="used">USED:</label> -->
                                <!-- <select name = "used" id="used" class="form-control" value="<?php //echo $edit_value->used ; ?>"> -->
                                 <!--  <option value="0"><?php echo $edit_value->used ; ?></option>
                                  <option value="1">Old</option>
                                  <option value="2">New</option>
                                </select> -->
                            </div>
                        </div>
                    </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-row">
                            <label for="aset_name">Asset Name:</label>
                            <input type="text" name="aset_name" id="aset_name" class="form-control" value="<?php echo htmlspecialchars($edit_value->description); ?>" readonly>
                        <!--            <?php echo $fetch->description ; ?> -->
                          </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">

                            <label for="ass_ser">Serial NO:</label>
                            <input type="text" name="ass_ser" id= "ass_ser "class="form-control" value="<?php echo $edit_value->serial_no ; ?>" readonly>

                          </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">

                            <label for="ass_qty">QTY:</label>
                             <input type="text" name="ass_qty" id="ass_qty"class="form-control" value="<?php echo $edit_value->qty ; ?>" readonly>

                          </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">

                            <label for="ass_godown">Godown:</label>
                            <input type="text" name="ass_godown" id="ass_godown" class="form-control" value="<?php echo $edit_value->godowo ; ?>" readonly>
                          </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="ass_to">Assign To:</label>
                                 <select name="ass_to" id="ass_to" class="form-control select2">
                                    <?php
                                        $get_arr_cal = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC");
                                        while($get_arr_cal_res = mysqli_fetch_object($get_arr_cal)) { ?>
                                            <option value="<?php echo $get_arr_cal_res->id; ?>" <?php if($edit_value->assaign_to == $get_arr_cal_res->id) {echo "selected";} ?>><?php echo $get_arr_cal_res->fullname; ?></option>
                                        <?php } ?>
                                 </select>
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <label for="pdate"> Assign Date:</label>
                                  <input type="text" name="from_date" id="from_date" placeholder="YYYY-MM-DD"  class="form-control datepicker" autocomplete="off" value="<?php echo $edit_value->assaign_dt ; ?>">
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                <label for="psite"> Project Site:</label>
                                 <input type="text" name="site" id="site"   class="form-control" autocomplete="off" value="<?php echo $edit_value->project_site ; ?>">
                              </div>
                            </div>
                            <div class="col-lg-12">
                              <div id="km_run"></div>
                            </div>
                                          <!--   <div class="row"> -->
                            <div class="col-lg-12" >
                               <input type="submit" name="itemsbmt"  id="itemsbmt"
                             value="Update" class="btn btn-success mr-2"  class="btn btn-success mr-2" style="float: right;" >
                            </div> 
                        
                       <!--  <div class="row">
                           <div id="used_details"></div>
                        </div>
                        <div class="row">
                           <div id="used_details_data"></div>
                        </div>
                        <div class="row">
                           <div id="assaignment_details"></div>
                        </div> -->
                        <?php //} ?>
                  </form>
                  </div>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script type="text/javascript">
     $(document).ready(function(){
      startclock ();
// 
  // $("#ass_no").blur(function(){
    $('#tasksbmt').click(function(){
    var asset = $("#ass_no").val();
     if( asset != ''){
          $.ajax({
            url:"stock.php",
            data:{s_id:asset},
            type:'POST',
            success:function(data) { 
              var sd = $.trim(data);
              $("#used_details").html(sd);
            }
          });
            $.ajax({
            url:"stock_details.php",
            data:{s_d:asset},
            type:'POST',
            success:function(data) {
              var sd = $.trim(data);
              $("#used_details_data").html(sd);
            }
          });
            $.ajax({
            url:"stock_assaignment_field.php",
            data:{asetno:asset},
            type:'POST',
            success:function(data) {
              var sd = $.trim(data);
              $("#assaignment_details").html(sd);
              // $("#tasksbmt").css("visibility", "hidden");
            }
          });
       }
function loaddate() {
  $('#pdate,#read_date').datetimepicker({
      format:'YYYY-MM-DD',
      widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
        }
    });
}
});
});
</script>
<script type="text/javascript">
   $(document).ready(function(){
    $("#tasksbmt").click(function(){
      var asset_no = $("#ass_no").val();
      if( asset_no ==''){
        $('#ass_no').css("border","2px solid #ec1313");
        alert("Please provide the asset no.");
        $('#ass_no').focus();
        return false;
      }  
   });
   });
</script>
<script>
$('#from_date').datetimepicker({

          format:'YYYY-MM-DD',
          
          widgetPositioning:{
            horizontal: 'auto',
            vertical: 'bottom'
        }
        });
</script>
