<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once('../../workflownotif.php'); ?>
<?php require_once '../../new_header.php'; ?>
<?php include('../../approvalmatrixfunction.php'); ?>
<title>Dynamic Mapping </title>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<style type="text/css">
      .iti {
            position: relative;
            display: block;
      }
</style>

<?php
$getid = $_GET['id'];
$sessionid = $_SESSION['ERP_SESS_ID'];
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;

$sq = mysqli_query($con, "select * from mstr_emp where id='$empid'") or die(mysqli_error($con));
while ($rrs = mysqli_fetch_array($sq)) {
      $cnnn = $rrs['fullname'];
}

$result = mysqli_query($con, "SELECT a.*, b.organisation,c.bnkname,d.fullname FROM fin_dyanamic_maping a LEFT JOIN prj_organisation b ON a.type_name = b.id LEFT JOIN fin_bank c ON a.typeto_name = c.id LEFT JOIN mstr_emp d ON a.crateor = d.id WHERE a.id = '$getid' ");

while ($row = mysqli_fetch_assoc($result)) {
      $id = $row['id'];
      $orgid = $row['type_name'];
      $bankid = $row['typeto_name'];
      $ac_no = $row['ac_no'];
      $organisation = $row['organisation'];
      $bnkname = $row['bnkname'];
      $fullname = $row['fullname'];
      $date = $row['date'];
}
?>

<?php
if (isset($_POST['submit'])) {


      $map_with = mysqli_escape_string($con, $_POST['mapwith']);
      $map_to = mysqli_escape_string($con, $_POST['mapto']);
      $type_name = mysqli_escape_string($con, $_POST['org']);
      $typeto_name = mysqli_escape_string($con, $_POST['bank']);
      $ac_no =  $_POST['typeno'];
      $descp = mysqli_escape_string($con, $_POST['descp']);
      $date = date("Y-m-d H:i:s");
      $creator =  $sessionid;
      $status = 1;
      $sql = mysqli_query($con, "UPDATE `fin_dyanamic_maping` SET `ac_no`='$ac_no' WHERE id='$getid'");

      if ($sql) {
            $sql2 = mysqli_query($con, "INSERT INTO `fin_dyanamic_maping_his`(`parent_id`, `descp`,`remark`, `createor`, `date`, `id_add`) VALUES ('$getid','$descp','Updated','$creator','$date','$user_ip')");
      }
      if ($sql2) {
?>
            <script>
                  alert('Mapping Update done !!!');
                  window.location.href = 'DynamicMapping.php';
            </script>

<?php
      }
}
?>

<div id="page-wrapper">
      <section class="top-sec">
            <div class="row">

                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2" style="margin: auto;">
                        <div class="list_icon text-right mt-1">
                              <a href="DynamicMapping.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                        </div>
                  </div>
            </div>
            <div class="row">
                  <form name="form" method="post" id="myForm" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <div class="panel panel-default">
                                    <div class="panel-heading">
                                          <!-- <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6"> -->
                                          <h4 class="m-0">Dynamic Mapping </h4>
                                          <!-- </div> -->
                                    </div>
                                    <div class="panel-body p-1">
                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                      <div class="form-group ">
                                                            <label for="transporter">Mapping With</label>
                                                            <select name="mapwith" id="mapwith" class="form-control select2 " disabled>
                                                                  <option value="">--- Select ---</option>
                                                                  <option value="Organisation" selected>Organisation</option>
                                                            </select>
                                                            <div class="col-md-12" id="errormapdiv" style="display:none;" align="center">
                                                                  <strong style="color:red;font-size: 10px;" id="errormapmsg"></strong>
                                                            </div>
                                                      </div>

                                                </div>
                                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                      <div class="form-group">
                                                            <label for="jobordr">Mapping To</label>
                                                            <select name="mapto" id="mapto" class="form-control select2" disabled>
                                                                  <option value="">--- Select ---</option>
                                                                  <option value="Bank" selected>Bank</option>
                                                            </select>
                                                            <div class="col-md-12" id="errormaptodiv" style="display:none;" align="center">
                                                                  <strong style="color:red;font-size: 10px;" id="errormaptomsg"></strong>
                                                            </div>
                                                      </div>
                                                </div>
                                          </div>
                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="types">
                                                <div id="maintype" class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                      <div class="form-group">
                                                            <label for="jobordr">Organisation Name</label>
                                                            <select name="org" id="org" class="form-control select2">
                                                                  <option value="">--- Select ---</option>
                                                                  <?php $sql = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` ORDER BY id DESC  ");
                                                                  while ($row = mysqli_fetch_assoc($sql)) {
                                                                        $id = $row['id'];
                                                                        $organisation = $row['organisation'];
                                                                  ?>
                                                                        <option value="<?php echo $id; ?>" <?php if ($id == $orgid) echo 'selected'; ?>><?php echo $organisation; ?></option>
                                                                  <?php } ?>
                                                            </select>
                                                            <div class="col-md-12" id="errordivorg" style="display:none;" align="center">
                                                                  <strong style="color:red;font-size: 10px;" id="errormsgorg"></strong>
                                                            </div>
                                                      </div>
                                                </div>
                                                <div id="maptot" class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                      <div class="form-group">
                                                            <label for="jobordr">Bank Name</label>
                                                            <select name="bank" id="bank" class="form-control select2">
                                                                  <option value="">--- Select ---</option>
                                                                  <?php $sql = mysqli_query($con, "SELECT id, bnkname FROM fin_bank ORDER BY id DESC ");
                                                                  while ($row = mysqli_fetch_assoc($sql)) {
                                                                        $id = $row['id'];
                                                                        $bnkname = $row['bnkname'];
                                                                  ?>
                                                                        <option value="<?php echo $id; ?>" <?php if ($id == $bankid) echo 'selected'; ?>><?php echo $bnkname; ?></option>
                                                                  <?php } ?>
                                                            </select>
                                                            <div class="col-md-12" id="errordivbank" style="display:none;" align="center">
                                                                  <strong style="color:red;font-size: 10px;" id="errormsgbank"></strong>
                                                            </div>
                                                      </div>
                                                </div>
                                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="typnoe" style="">
                                                      <div class="form-group ">
                                                            <label for="acnu">Demat Account Number</label>
                                                            <input type="text" class="form-control" id="typeno" name="typeno" value="<?php echo $ac_no ?>" onKeyPress="return isNumberKey(event)">
                                                      </div>
                                                </div>
                                          </div>
                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="sub">
                                                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-10">
                                                      <div class="form-group">
                                                            <textarea class="form-control" name="descp" id="descp"></textarea>
                                                      </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                                      <div class="form-group">
                                                            <button type="submit" class="btn btn-danger" name="submit" id="submit" style="margin:2rem 0 0 auto;display:block">Submit</button>

                                                      </div>
                                                </div>
                                          </div>
                                    </div>
                              </div>
                        </div>
                  </form>
            </div>
            <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                              <div class="panel-heading">
                                    <h5 class="p-0 m-0">Action History</h5>
                              </div>
                              <div class="panel-body p-1">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive">
                                          <table class="table table-bordered" style="margin-bottom: 0px;">
                                                <thead>
                                                      <tr>
                                                            <th class="text-center align-middle">Sl. No</th>
                                                            <th class="text-center align-middle">Createor</th>
                                                            <th class="text-center align-middle">Remark</th>
                                                            <th class="text-center align-middle">Message/ Instruction</th>
                                                            <th class="text-center align-middle">Date time</th>
                                                            <th class="text-center align-middle">IP Address</th>
                                                      </tr>
                                                </thead>
                                                <tbody>
                                                      <?php $getbmsqr = mysqli_query($con, "SELECT b.*, a.fullname FROM fin_dyanamic_maping_his b LEFT JOIN mstr_emp a ON a.id=b.createor WHERE b.parent_id=$getid");
                                                      $sl = 1;
                                                      while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                            $remark = $fthbms->remark;
                                                            $fullname = $fthbms->fullname;
                                                            $descp = $fthbms->descp;
                                                            $appv_ips = $fthbms->id_add;
                                                            $cret_date = date("d-m-Y", strtotime($fthbms->date));

                                                      ?>
                                                            <tr>
                                                                  <td class="text-center align-middle"><?php echo $sl; ?></td>
                                                                  <td class="text-center align-middle"><?php echo $fullname; ?></td>
                                                                  <td class="text-center align-middle"><?php echo $remark; ?></td>
                                                                  <td class="text-center align-middle"><?php echo $descp; ?></td>
                                                                  <td class="text-center align-middle"><?php echo $cret_date; ?></td>
                                                                  <td class="text-center align-middle"><?php echo $appv_ips; ?></td>
                                                            </tr>
                                                      <?php $sl++;
                                                      } ?>
                                                </tbody>
                                          </table>
                                    </div>

                              </div>
                        </div>

                  </div>

            </div>
      </section>
</div>
</div>


<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
      function maptype(type, fortype, reqtype) {
            if (type != "") {
                  $.ajax({
                        url: "ajax_util.php",
                        method: "POST",
                        data: {
                              action: "maptype",
                              type: type,
                              reqtype: reqtype
                        },
                        beforeSend: function() {
                              $('#' + fortype).html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                        },
                        success: function(response) {
                              var obj = jQuery.parseJSON(response); // Changed 'data' to 'response'
                              $('#' + fortype).html(obj['pgHtml']);
                              $('.select2').select2();

                              if (fortype == 'maptot') {
                                    $("#typnoe").css('display', 'block')
                              }
                        }

                  });
            } else {
                  $('#' + fortype).html('');
            }
      }

      function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode;
            if (charCode > 31 && (charCode != 46 && (charCode < 48 || charCode > 57)))
                  return false;
            return true;
      }
</script>
<script>
      $(document).ready(function() {
            $("#submit").on('click', function() {
                  var mapwith = $("#mapwith").val()
                  var mapto = $("#mapto").val()

                  if (mapwith == '') {
                        $("#errormapmsg").html("! Select at least one option");
                        $("#errormapdiv").show().delay(4000).fadeOut();
                        $("#mapwith").siblings(".select2-container").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                        $("#mapwith").siblings(".select2-container").find(".select2-selection").focus();
                        setTimeout(function() {
                              $("#mapwith").siblings(".select2-container").css("border", ""); // Reset border color
                        }, 4000);
                        return false;
                  }
                  if (mapto == '') {
                        $("#errormaptomsg").html("! Select at least one option");
                        $("#errormaptodiv").show().delay(6000).fadeOut();
                        $("#mapto").siblings(".select2-container").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                        $("#mapto").siblings(".select2-container").find(".select2-selection").focus();
                        setTimeout(function() {
                              $("#mapto").siblings(".select2-container").css("border", ""); // Reset border color
                        }, 4000);
                        return false;
                  }
                  if ($("#org").length) {
                        var inputInDynamicDiv = $("#org").val();
                        if (inputInDynamicDiv === '') {
                              $("#errormsgorg").html("! Select Organisation");
                              $("#errordivorg").show().delay(6000).fadeOut();
                              $("#org").siblings(".select2-container").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                              $("#org").siblings(".select2-container").find(".select2-selection").focus();
                              setTimeout(function() {
                                    $("#org").siblings(".select2-container").css("border", ""); // Reset border color
                              }, 4000);
                              return false;
                        }
                  }
                  if ($("#bank").length) {
                        var inputInDynamicDiv = $("#bank").val();
                        if (inputInDynamicDiv === '') {
                              $("#errormsgbank").html("! Select at least one option");
                              $("#errordivbank").show().delay(6000).fadeOut();
                              $("#bank").siblings(".select2-container").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                              $("#bank").siblings(".select2-container").find(".select2-selection").focus();
                              setTimeout(function() {
                                    $("#bank").siblings(".select2-container").css("border", ""); // Reset border color
                              }, 4000);
                              return false;
                        }
                  }
                  if ($("#typeno").length) {
                        var inputInDynamicDiv = $("#typeno").val();
                        if (inputInDynamicDiv === '') {
                              $("#errormsgbank").html("! Demat account number can't be blank");
                              $("#errordivbank").show().delay(6000).fadeOut();
                              $("#typeno").css("border", "1px solid #ec1313"); // Apply border to Select2 container
                              setTimeout(function() {
                                    $("#typeno").css("border", ""); // Reset border color
                              }, 4000);
                              return false;
                        }
                  }
                  var descp = $("#descp").val();
                  if (descp.trim() === '') {
                        $("#errordescpmsg").html("! Description is required");
                        $("#errordescpdiv").show().delay(6000).fadeOut();
                        $("#descp").css("border", "1px solid #ec1313");
                        $("#descp").focus();
                        setTimeout(function() {
                              $("#descp").css("border", ""); // Reset border color
                        }, 4000);
                        return false;
                  }
                  return true;

            })
      })
</script>