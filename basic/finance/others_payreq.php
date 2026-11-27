<?php 
    include("../config.php");
    if(isset($_GET['prid'])) // Fetch query 
    {
      $prid = $_GET['prid'];
      $fthow = mysqli_query($con,"SELECT * FROM `fin_payment_request_others` WHERE `payreq_id`='$prid'");
      $orow = mysqli_fetch_object($fthow);
    }
?>
<!-- Start of Scripts -->
<?php include("payment_includes/validationfunction.php"); ?>
<!-- Form Validation -->
<script type="text/javascript">
    $(document).ready(function(){
      $("#paysbmt").click(function(){
        var othrhead = $("#othrhead").val();
        var prtclr = $("#prtclr").val();
        var prjid = $("#prjid").val();
        var subprj_id = $("#subprj_id").val();
        var reqst_amt = $("#reqst_amt").val();
        var reqmsg = $("#reqmsg").val(); 
         // Checking for Blank Fields.
          if(othrhead =='') {
            $("#othrheadmsg").html("! Please Select Head");
            $("#errorothrhead").show().delay(2000).fadeOut();
            $('#othrhead').css("border","1px solid #ec1313");
            $('#othrhead').focus();
            return false;
          }else if (prtclr =='') {
            $("#prtclrmsg").html("! Select The Particular Name");
            $("#errorprtclr").show().delay(2000).fadeOut();
            $('#prtclr').css("border","1px solid #ec1313");
            $('#prtclr').focus();
            return false;
          }else if (prjid =='') {
            $("#prjidmsg").html("! Select The Project Name");
            $("#errorprjid").show().delay(2000).fadeOut();
            $('#prjid').css("border","1px solid #ec1313");
            $('#prjid').focus();
            return false;
          }else if (subprj_id =='') {
            $("#subprj_idmsg").html("! Select The Sub Projects");
            $("#errorsubprj_id").show().delay(2000).fadeOut();
            $('#subprj_id').css("border","1px solid #ec1313");
            $('#subprj_id').focus();
            return false;
          }else if (reqst_amt =='') {
            $("#reqst_amtmsg").html("! Enter Request Amount");
            $("#errorreqst_amt").show().delay(2000).fadeOut();
            $('#reqst_amt').css("border","1px solid #ec1313");
            $('#reqst_amt').focus();
            return false;
          }else if (reqmsg =='') {
            $("#reqmsgmsg").html("! Enter Request Message");
            $("#errorreqmsg").show().delay(2000).fadeOut();
            $('#reqmsg').css("border","1px solid #ec1313");
            $('#reqmsg').focus();
            return false;
          }else {
            return true;
          }
      });
    });
</script>
<!-- End of Form Validation -->
<script type="text/javascript">
    $(document).ready(function(){
      $("#prtclr").change(function(){
        var prtclr = $("#prtclr").val();
        var othrhead = $("#othrhead").val();
        if (prtclr != "") {
          $('.getdetails').load('getbeneficiary_details.php?requesttype='+"collection"+'&id='+prtclr+'&subtype='+othrhead).fadeIn('fast');
        }
      });
    });
  </script>
<!-- End of Scripts -->
<div class="row mt-2">
     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Other Payment Details</h4>
      </div>
 
    <div class="form-rowrm">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="othrhead">Head</label>
                <select class="form-control" name="othrhead" id="othrhead" required>
                    <?php
                        if (isset($_GET['prid'])) {
                          $hdid = $orow->othrhead;
                          /*$gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$hdid' AND `lnkwith`!='Indivisual' AND `lnkwith`!=''");// as per requirement we show all sub type*/
                          /*$gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$hdid' AND `status`='1'");// as per requirement sushant sir 14 feb 23*/
                          $gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$hdid' AND `lnkwith`!='Indivisual' AND `lnkwith`!=''");
                          $fchhd = mysqli_fetch_object($gethdqr);
                          echo "<option value='".$fchhd->id."'>".$fchhd->subtypenm."</option>";
                        }
                        ?>
                    <option value="">-- Select Head --</option>
                    <?php
                        /*$getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith`!='Indivisual' AND `lnkwith`!=''");// as per requirement we show all sub type*/
                        /*$getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1'");// As per sushant sir 14 feb 2023*/
                        $getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith`!='Indivisual' AND `lnkwith`!=''");
                        while ($fthhd = mysqli_fetch_object($getheadqr)) {
                          echo "<option value='".$fthhd->id."'>".$fthhd->subtypenm."</option>";
                        }
                        ?>
                </select>
                <div class="col-md-12" id="errorothrhead" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="othrheadmsg"></strong>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="prtclr">Payment to be Credit to</label>
                <select class="form-control" name="prtclr" id="prtclr" required>
                    <?php
                        if (isset($_GET['prid'])) {
                          $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$orow->othrhead'");
                          $res = mysqli_fetch_object($sql);
                          $lnkwith=$res->lnkwith;
                          $col_nm=$res->col_nm;
                        
                          $prclrid = $orow->prtclr;
                          $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                          $fthprtclr = mysqli_fetch_object($gtprtclr);
                          echo "<option value='".$fthprtclr->id."'>".$fthprtclr->$col_nm."</option>";
                        }
                        ?>
                    <option value="">-- Select Payment to be Credit to --</option>
                </select>
                <div class="col-md-12" id="errorprtclr" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="prtclrmsg"></strong>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="prjid">Project Name</label>
                <select class="form-control" name="prjid" id="prjid">
                    <?php
                        if (isset($_GET['prid'])) {
                          $prjid = $orow->prjid;
                          $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
                          $fthpnm = mysqli_fetch_object($gtpnm);
                        
                          echo "<option value='".$fthpnm->id."'>".$fthpnm->pname."</option>";
                        }
                        ?>
                    <option value="">--- Select Project ---</option>
                    <?php
                        $prjqr = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status`='1'");
                        while ($prjnm = mysqli_fetch_object($prjqr)) {
                          echo "<option value='$prjnm->id'>".$prjnm->pname."</option>";
                        }
                        ?>
                </select>
                <div class="col-md-12" id="errorprjid" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="prjidmsg"></strong>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="subprj_id">Sub Project Name</label>
                <select class="form-control" name="subprj_id" id="subprj_id">
                    <?php
                        if (isset($_GET['prid'])) {
                          $spid = $orow->subprj_id;
                          $spqr = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`='$spid'");
                          $sprjnm = mysqli_fetch_object($spqr);
                          echo "<option value='".$sprjnm->id."'>".$sprjnm->spname."</option>";
                        }
                        ?>
                    <option value="">--- Select Sub Project ---</option>
                </select>
                <div class="col-md-12" id="errorsubprj_id" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="subprj_idmsg"></strong>
                </div>
            </div>
        </div>
    </div>
    <div id="getdetails" class="getdetails"></div>
    <div class="clearfix"></div>
    <div class="col-lg-12 col-md-12 col-sm-12 p-0">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="reqst_amt">Request Amount</label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control" name="reqst_amt" id="reqst_amt" value="<?php if(isset($_GET['prid'])) { echo $orow->reqst_amt; } ?>" placeholder="9999.99" autocomplete="off" onkeypress="return isNumber(event)">
                </div>
                <div class="col-md-12" id="errorreqst_amt" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="reqst_amtmsg"></strong>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="reqmsg">Message/Remarks</label>
                <textarea class="form-control" name="reqmsg" id="reqmsg" rows="3" placeholder="Any Remarks or Message" autocomplete="off" style="resize: none;"><?php if (isset($_GET['prid'])) { echo $orow->reqmsg; } ?></textarea>
            </div>
            <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
                <strong style="color:red;font-size: 14px;" id="reqmsgmsg"></strong>
            </div>
        </div>
    </div>
</div>