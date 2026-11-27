<?php
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
$type = $_GET['type'];

?>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<title>Transport Payment Request: Surya Group</title>
<style>
  .field_mandatory {
    color: red;
  }
</style>
<script>
  $(document).ready(function() {
    $('.select2').select2();
  });
</script>
<?php
if (isset($_GET['prid'])) // Fetch query 
{
  $prid = $_GET['prid'];
  $fthtrns = mysqli_query($con, "SELECT * FROM `fin_payment_request_transporter` WHERE `payreq_id`='$prid'");
  $trow = mysqli_fetch_object($fthtrns);
  $fetchqry = mysqli_query($con, "SELECT organisation_id FROM `fin_all_pay_request` WHERE `pay_request_id`='$prid'");
  $orgrow = mysqli_fetch_object($fetchqry);
}
?>
<div class="row mt-2">
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Transporter Payment Details</h4>
  </div>

  <div class="form-row">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="orgnstn">Organisation <span style="color:red">*</span></label>
        <select class="form-control select2" name="orgnstn" id="orgnstn">
          <option value="">--- Select Organisation ---</option>
          <?php
          if (isset($_GET['prid']) && isset($orgrow->organisation_id)) {
            $orgid = mysqli_real_escape_string($con, $orgrow->organisation_id);
            $gtorgnm = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `id`='$orgid' LIMIT 1");

            if ($fthorgnm = mysqli_fetch_object($gtorgnm)) {
              echo "<option value='" . $fthorgnm->id . "' selected>" . $fthorgnm->organisation . "</option>";
            }
          } else {
            $orgid = '';
          }
          $orgqr = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`!='$orgid'ORDER BY `organisation` ASC");
          while ($fthorg = mysqli_fetch_object($orgqr)) {
            echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
          }
          ?>
        </select>
      </div>
      <input type="hidden" id="editid" value="<?= isset($_GET['prid']) ? $_GET['prid'] : '' ?>" />
      <div class="col-md-12" id="errororgnstn" style="display:none;" align="center">
        <span style="color:red;font-size: 12px;" id="orgnstnmsg"></span>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="trnsprtnm">Transporter Name <span style="color:red">*</span></label>
        <select class="form-control select2" name="trnsprtnm" id="trnsprtnm">
          <!-- <option value="">--- Select Transporter Name ---</option> -->
          <?php
          if (isset($_GET['prid']) && isset($trow->trnsprtnm)) {
            $trnsprtid = mysqli_real_escape_string($con, $trow->trnsprtnm);
            $gttnm = mysqli_query($con, "SELECT `id`, `pan`,`transport_name`,`dprtmnt`,`bilphone` FROM `prj_transport` WHERE `id`='$trnsprtid' AND `status` = '1' AND tport_status = '1' LIMIT 1");

            if ($fthtnm = mysqli_fetch_object($gttnm)) {
              echo "<option value='" . $fthtnm->id . "' selected>" . $fthtnm->transport_name .
                " (" . htmlspecialchars($fthtnm->pan) . ", " . htmlspecialchars($fthtnm->bilphone) . ", " .
                htmlspecialchars($fthtnm->dprtmnt) . ")</option>";
            }
          } else {
            $trnsprtid = '';
          }

          $partynm = 'transport_name';
          $pancol = 'pan';
          $tancol = 'tsnprt_tan';
          $lnkwith = 'prj_transport';
          echo getDebtorTypeDetails($con, $partynm, $pancol, $tancol, $lnkwith, '');
          ?>
        </select>
      </div>
      <div class="col-md-12" id="errortns" style="display:none;" align="center">
        <strong style="color:red;font-size: 12px;" id="tnsmsg"></strong>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="cr_lmt">Transport Credit Limit</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

          <input type="text" name="cr_lmt" id="crlim" class="form-control" data-toggle="modal" data-target="#myModal2" placeholder="0.00" value="<?php if (isset($_GET['prid'])) {
                                                                                                                                                    echo $trow->cr_lmt;
                                                                                                                                                  } ?>" readonly onclick="detialmodels(1, 'trnsCreditLimit_dtls')">
          <input type="hidden" class="form-control" name="Trnsprtcrlim" id="Trnsprtcrlim" value="<?php if (isset($_GET['prid'])) {
                                                                                                    echo $trow->cr_lmt;
                                                                                                  } ?>" placeholder="0.00" autocomplete="off">
          <input type="hidden" class="form-control" name="Trnsprt_crlmtid" id="trnsid">
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="dt_cr_bal">Transport Debit/Credit Balance</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" name="dt_cr_bal" id="dt_cr_bal" class="form-control" data-toggle="modal" data-target="#myModal2" placeholder="0.00" value="<?php if (isset($_GET['prid'])) {
                                                                                                                                                          echo $trow->dt_cr_bal;
                                                                                                                                                        } ?>" readonly onclick="showtransporterledger()">
          <input type="hidden" class="form-control" name="trnsprt_dcbal" id="trnsprt_dcbal" value="<?php if (isset($_GET['prid'])) {
                                                                                                      echo $trow->dcbal;
                                                                                                    } ?>" placeholder="0.00" autocomplete="off" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="inprocessAmntS">Transport Inprocess Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="inprocessAmntS" id="inprocessAmntS" onclick="detialmodels(3, 'detailsView')" data-toggle="modal" data-target="#myModal2" placeholder="0.00" autocomplete="off" readonly>
          <input type="hidden" class="form-control" name="pendingtoAsign" id="pendingtoAsign" placeholder="approved but not paied" readonly>
          <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
          <input type="hidden" name="bankimport" id="bankimport" value="" class="form-control">
          <input type="hidden" name="inpamS" id="inpamS" value="" class="form-control">
          <input type="hidden" name="adjPen" id="adjPen" value="" class="form-control">
          <input type="hidden" name="jrnlExpPen" id="jrnlExpPen" value="" class="form-control">
          <input type="hidden" name="DirDbPen" id="DirDbPen" value="" class="form-control">
          <input type="hidden" name="chqReqapvednotcncl" id="chqReqapvednotcncl" value="" class="form-control">
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="balnceAmntTrnsprt">Transport Balance</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="balnceAmntTrnsprt" id="balnceAmntTrnsprt" value="<?php //if(isset($_GET['prid'])) { echo $srow->dcbal; } 
                                                                                                          ?>" placeholder="0.00" autocomplete="off" readonly>
        </div>

      </div>
    </div>
    <div class="col-lg-6 col-md-12 mt-4" id="errortrnsBamount" style="display:none;" align="center">
      <strong style="color:red;font-size: 10px;" id="trnsBamountmsg"></strong>
    </div>
    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
      <label for="note" style="color:red"> ** Note :</label>
      <label for=""> Transport Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Transport_Credit_Limit <label style="color:red"> + </label> Transport Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Transport_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
    </div>
  </div>
  <div class="clearfix"></div>
  <div id="getdetails" class="getdetails"></div>
  <div class="form-row">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="prjid">Project Name <span style="color:red">*</span></label>
        <select class="form-control select2" name="prjid" id="prjid">
          <?php
          $prjid = '';
          if (isset($_GET['prid'])) {
            $prjid = $trow->prjid;
            $gtpnm = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id` = '$prjid'");
            if ($gtpnm && mysqli_num_rows($gtpnm) > 0) {
              $fthpnm = mysqli_fetch_object($gtpnm);
              echo "<option value='" . htmlspecialchars($prjid, ENT_QUOTES) . "'>" . htmlspecialchars($fthpnm->pname, ENT_QUOTES) . "</option>";
            }
          }
          ?>
          <option value="">------Select------</option>
          <?php
          $prjqr = mysqli_query($con, "SELECT `id`, `pname` FROM `prj_project` WHERE `status` = '1' AND `id` != '$prjid' ORDER BY `pname` ASC");
          while ($fthprj = mysqli_fetch_object($prjqr)) {
            echo "<option value='" . htmlspecialchars($fthprj->id, ENT_QUOTES) . "'>" . htmlspecialchars($fthprj->pname, ENT_QUOTES) . "</option>";
          }
          ?>
        </select>
      </div>
      <div class="col-md-12" id="errortnsp" style="display:none;" align="center">
        <strong style="color:red;font-size: 12px;" id="tnsmsgp"></strong>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="subprj_id">Sub Project Name <span style="color:red">*</span></label>
        <select class="form-control select2" name="subprj_id" id="subprj_id">
          <?php
          if (isset($_GET['prid'])) {
            $spid = $trow->subprj_id;
            $spqr = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`='$spid'");
            $sprjnm = mysqli_fetch_object($spqr);
            echo "<option value='" . $trow->subprj_id . "'>" . $sprjnm->spname . "</option>";
          }
          ?>
        </select>
      </div>
      <div class="col-md-12" id="errortnssp" style="display:none;" align="center">
        <strong style="color:red;font-size: 12px;" id="tnsmsgsp"></strong>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="totvendorpaid">Project Value </label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="subprj_value" id="subprj_value" placeholder="0.00" readonly>
        </div>
        <div class="col-md-12" id="errorsubprjVal" style="display:none;" align="center">
          <strong style="color:red;font-size: 10px;" id="subprjValmmsg"></strong>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <label for="prjnm">Project Credit Limit <span class="field_mandatory">*</span></label>
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
        <input type="text" class="form-control pointer-cursor" name="SprjCrL" id="SprjCrL" onclick="extractDetails('creditLimitview', 'SubPrjCrlView')" data-toggle="modal" data-target="#myModal2" readonly>
        <input type="hidden" class="form-control" name="SprjCrLId" id="SprjCrLId" readonly>
        <div class="col-md-12" id="errorprjcrl" style="display:none;" align="center">
          <strong style="color:red;font-size: 10px;" id="prjcrlmsg"></strong>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="totvendorpaid">Project Debit/Credit Balance </label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control pointer-cursor" name="sprjDRCRbalance_sw" id="sprjDRCRbalance_sw" onclick="extractDetails('', 'sprjDRCRDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
          <input type="hidden" class="form-control" name="sprjDRCRbalance" id="sprjDRCRbalance" readonly> <!----Subproject wise total Collection Amount--->
          <input type="hidden" class="form-control" name="sprjOveralCollection" id="sprjOveralCollection" readonly> <!----Subproject wise total Collection Amount--->
          <input type="hidden" class="form-control" name="sprjOveralPaidAmount" id="sprjOveralPaidAmount" readonly> <!---- Subproject Wise total paid Amount ='2' --->
        </div>
        <div class="col-md-12" id="errorsubprjValInc" style="display:none;" align="center">
          <strong style="color:red;font-size: 10px;" id="subprjIncValmmsg"></strong>
        </div>
      </div>
    </div>

    <!--  -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <label for="prjnm">Project Inprocess Amount<span class="field_mandatory">*</span></label>
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
        <input type="text" class="form-control pointer-cursor" name="totInprcesAmntSubprjwise" id="totInprcesAmntSubprjwise" onclick="extractDetails('', 'sprjDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
        <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly> <!----Payment Request Pending Sub-project Wise--->
        <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
        <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
        <input type="hidden" class="form-control" name="H_PendingChequeEntry" id="H_PendingChequeEntry" readonly> <!----Cheque Entry Pending Project  Wise //Newly did 16-04-2026--->
        <input type="hidden" class="form-control" name="I_ApprovedChequeEntryNotIssued" id="I_ApprovedChequeEntryNotIssued" readonly> <!----Cheque Entry aprpoved but not Issued Project  Wise //Newly did 16-04-2026--->
        <div class="col-md-12" id="errorprjInpAmnt" style="display:none;" align="center">
          <strong style="color:red;font-size: 10px;" id="prjInpAmntmsg"></strong>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <label for="sprjnmb">Project Balance <span class="field_mandatory">*</span></label>
      <div class="input-group">
        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
        <input type="hidden" class="form-control" name="subprj_Incvalue" id="subprj_Incvalue" placeholder="0.00" readonly>
        <input type="text" class="form-control" name="subprj_Incvalue_SW" id="subprj_Incvalue_SW" placeholder="0.00" readonly>

      </div>
    </div>
    <div class="col-lg-3 col-md-6 mt-4" id="errorsprjBamount" style="display:none;" align="center">
      <strong style="color:red;font-size: 10px;" id="sprjBamountmsg"></strong>
    </div>
    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
      <label for="note" style="color:red"> ** Note :</label>
      <label for=""> Project Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Project_Credit_Limit <label style="color:red"> + </label> Project Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Project_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="bms_id">Billing Milestone </label>
        <select class="form-control select2" name="bms_id" id="bms_id">
          <?php
          if (isset($_GET['prid'])) {
            $bmsid = $trow->bms_id;
            $blmsqr = mysqli_query($con, "SELECT sub_bms FROM `prj_sub_bms` WHERE `id`='$bmsid'");
            $bmsnm = mysqli_fetch_object($blmsqr);
            echo "<option value='" . $trow->bms_id . "'>" . $bmsnm->sub_bms . "</option>";
          }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="po_no">PO Number </label>
        <select class="form-control select2" name="po_no" id="po_no">
          <?php
          if (isset($_GET['prid'])) {
            $poid = $trow->po_no;
            $po_qr = mysqli_query($con, "SELECT po_no FROM `prj_po_order` WHERE `po_no`='$poid'");
            $ponm = mysqli_fetch_object($po_qr);
            echo "<option value='" . $trow->po_no . "'>" . $ponm->po_no . "</option>";
          }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="plc_from">Place From <span style="color:red">*</span></label>
        <input type="text" name="plc_from" id="plc_from" class="form-control" placeholder="Source Place" value="<?php if (isset($_GET['prid'])) {
                                                                                                                  echo $trow->plc_from;
                                                                                                                } ?>" autocomplete="off">
      </div>
      <div class="col-md-12" id="errortnsf" style="display:none;" align="center">
        <strong style="color:red;font-size: 12px;" id="tnsmsgf"></strong>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="place_to">Place To <span style="color:red">*</span></label>
        <input type="text" name="place_to" id="place_to" class="form-control" placeholder="Destination Place" value="<?php if (isset($_GET['prid'])) {
                                                                                                                        echo $trow->place_to;
                                                                                                                      } ?>" autocomplete="off">
      </div>
      <div class="col-md-12" id="errortnst" style="display:none;" align="center">
        <strong style="color:red;font-size: 12px;" id="tnsmsgt"></strong>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="distance">Distance <span style="color:red">*</span></label>
        <div class="input-group">
          <input type="text" name="distance" id="distance" class="form-control" value="<?php if (isset($_GET['prid'])) {
                                                                                          echo $trow->distance;
                                                                                        } ?>" placeholder="99.99" autocomplete="off" onkeyup="calc()" onKeyPress="return isNumber(event)">
          <span class="input-group-addon" style="font-weight: bold;">kms</span>
        </div>
        <div class="col-md-12" id="errortnsd" style="display:none;" align="center">
          <strong style="color:red;font-size: 12px;" id="tnsmsgd"></strong>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="material">Material <span style="color:red">*</span></label>
        <input type="text" name="material" id="material" class="form-control" value="<?php if (isset($_GET['prid'])) {
                                                                                        echo $trow->material;
                                                                                      } ?>" placeholder="Material Name" autocomplete="off">
      </div>
      <div class="col-md-12" id="errortnsm" style="display:none;" align="center">
        <strong style="color:red;font-size: 12px;" id="tnsmsgm"></strong>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="mat_weight">Material Weight <span style="color:red">*</span></label>
        <div class="input-group">
          <input type="text" name="mat_weight" id="mat_weight" class="form-control" value="<?php if (isset($_GET['prid'])) {
                                                                                              echo $trow->mat_weight;
                                                                                            } ?>" placeholder="Weight in KG" autocomplete="off" onkeyup="calc()" onKeyPress="return isNumber(event)">
          <span class="input-group-addon" style="font-weight: bold;">kgs</span>
        </div>
        <div class="col-md-12" id="errortnw" style="display:none;" align="center">
          <strong style="color:red;font-size: 12px;" id="tnsmsgw"></strong>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="srvc_typ">Service Type <span style="color:red">*</span></label>
        <select class="form-control select2" name="srvc_typ" id="srvc_typ">
          <option value="">--- Select Service Type ---</option>
          <?php
          if (isset($_GET['prid']) && isset($trow->srvc_typ)) {
            echo "<option value='" . $trow->srvc_typ . "' selected>" . $trow->srvc_typ . "</option>";
          }
          ?>
          <option value="Full Truck">Full Truck</option>
          <option value="Part Load">Part Load</option>
          <option value="Sharing">Sharing</option>
        </select>
      </div>
      <div class="col-md-12" id="errortnsser" style="display:none;" align="center">
        <strong style="color:red;font-size: 12px;" id="tnsmsgser"></strong>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="lorry_model">Lorry Model <span style="color:red">*</span></label>
        <input type="text" name="lorry_model" id="lorry_model" class="form-control" value="<?php if (isset($_GET['prid'])) {
                                                                                              echo $trow->lorry_model;
                                                                                            } ?>" placeholder="Model Name" autocomplete="off">
      </div>
      <div class="col-md-12" id="errortnsl" style="display:none;" align="center">
        <strong style="color:red;font-size: 12px;" id="tnsmsgl"></strong>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="dala_type">Dala Type</label>
        <input type="text" name="dala_type" id="dala_type" class="form-control" value="<?php if (isset($_GET['prid'])) {
                                                                                          echo $trow->dala_type;
                                                                                        } ?>" placeholder="Type of Dala" autocomplete="off">
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="carry_cap">Carrying Capacity <span style="color:red">*</span></label>
        <div class="input-group">
          <input type="text" name="carry_cap" id="carry_cap" class="form-control" autocomplete="off" value="<?php if (isset($_GET['prid'])) {
                                                                                                              echo $trow->carry_cap;
                                                                                                            } ?>" placeholder="Carrying Capacity in KG" onKeyPress="return isNumber(event)">
          <span class="input-group-addon" style="font-weight: bold;">kgs</span>
        </div>
        <div class="col-md-12" id="errortnsc" style="display:none;" align="center">
          <strong style="color:red;font-size: 12px;" id="tnsmsgc"></strong>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="amount">Total Amount <span style="color:red">*</span></label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="amount" id="amount" value="<?php if (isset($_GET['prid'])) {
                                                                                      echo $trow->amount;
                                                                                    } ?>" placeholder="9999.99" autocomplete="off" onkeyup="calc()" onKeyPress="return isNumber(event)">
        </div>
        <div class="col-md-12" id="errortnsa" style="display:none;" align="center">
          <strong style="color:red;font-size: 12px;" id="tnsmsga"></strong>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="rate_per_km">Rate Per KM </label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" name="rate_per_km" id="rate_per_km" class="form-control" value="<?php if (isset($_GET['prid'])) {
                                                                                                echo $trow->rate_per_km;
                                                                                              } ?>" placeholder="Rate/km" readonly>
          <span class="input-group-addon" style="font-weight: bold;">/km</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="rate_per_kg">Rate Per KG </label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" name="rate_per_kg" id="rate_per_kg" class="form-control" value="<?php if (isset($_GET['prid'])) {
                                                                                                echo $trow->rate_per_kg;
                                                                                              } ?>" placeholder="Rate/kg" readonly>
          <span class="input-group-addon" style="font-weight: bold;">/kg</span>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="adv_cent">Advance Percentage <span style="color:red">*</span></label>
        <div class="input-group">
          <input type="text" name="adv_cent" id="adv_cent" class="form-control" value="<?php if (isset($_GET['prid'])) {
                                                                                          echo $trow->adv_cent;
                                                                                        } ?>" placeholder="99.99" autocomplete="off" onkeyup="calc()" onKeyPress="return isNumber(event)">
          <span class="input-group-addon"><i class="fa fa-percent"></i></span>
        </div>
        <div class="col-md-12" id="errortnsadv" style="display:none;" align="center">
          <strong style="color:red;font-size: 12px;" id="tnsmsgadv"></strong>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="adv_amnt">Advance Amount </label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="adv_amnt" id="adv_amnt" value="<?php if (isset($_GET['prid'])) {
                                                                                          echo $trow->adv_amnt;
                                                                                        } ?>" placeholder="9999.99" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="final_amnt">Final Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="final_amnt" id="final_amnt" value="<?php if (isset($_GET['prid'])) {
                                                                                              echo $trow->final_amnt;
                                                                                            } ?>" placeholder="9999.99" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="rqst_amnt">Request Amount <span class="field_mandatory">*</span></label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="rqst_amnt" id="rqst_amnt" value="<?php if (isset($_GET['prid'])) {
                                                                                            echo $trow->rqst_amnt;
                                                                                          } ?>" onKeyPress="return isNumber(event)" placeholder="9999.99" autocomplete="off">
        </div>
        <div class="col-md-12" id="errortnsr" style="display:none;" align="center">
          <strong style="color:red;font-size: 12px;" id="tnsmsgr"></strong>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
      <div class="form-group">
        <label for="attachment">Attachment <span style="color:blue;">(multiple attachment) </span><span class="field_mandatory">*</span></label>

        <?php
        if (isset($_GET['prid'])) { ?>
          <input type="hidden" name="attchfile[]" value="<?= htmlspecialchars($trow->attachments) ?>">
          <input type="file" class="form-control" name="attach[]" id="attach" multiple>
          <?php
          $attachments = explode(',', $trow->attachments);
          foreach ($attachments as $attachment) {
            $attachment = trim($attachment);
            if (!empty($attachment)) {
              echo '<div style="margin-bottom: 10px;">';
              echo '<a href="uploads/' . $attachment . '" target="_blank">' . $attachment . '</a>';
              echo ' <button type="button" class="btn btn-danger btn-sm remove-attachment" data-file="' . $attachment . '">X</button>';
              echo '</div>';
            }
          }
          ?>

        <?php } else { ?>
          <input type="file" class="form-control" name="attach[]" id="attach" accept=".jpg,.jpeg,.png,.doc,.pdf,.xlsx,.xls,.csv" multiple>
        <?php } ?>

        <div class="col-md-12" id="errorattach" style="display:none;" align="center">
          <strong style="color:red;font-size: 12px;" id="attachmsg"></strong>
        </div>
      </div>
    </div>

    <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
      <div class="form-group">
        <label for="reqmsg" style="color: #d78b01;">Message <span class="field_mandatory">*</span></label>
        <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"><?php if (isset($_GET['prid'])) {
                                                                                                                                                echo $trow->reqmsg;
                                                                                                                                              } ?></textarea>
      </div>
      <div class="col-md-12" id="errortnsmsg" style="display:none;" align="center">
        <strong style="color:red;font-size: 12px;" id="tnsmsgmsg"></strong>
      </div>
    </div>
  </div>

</div>

<?php include("modalsForDetailsViewPage.php");  ?>
<!-- Form Validation -->
<script type="text/javascript">
  $(document).ready(function() {
    $("#paysbmt").click(function() {
      //var reqamt = $(".t_ttl").val();
      var request_type = $('#emergency').val();
      var orgnstn = $("#orgnstn").val();
      var trnsprtnm = $("#trnsprtnm").val();
      var prjid = $("#prjid").val();
      var subprj_id = $("#subprj_id").val();
      var plc_from = $("#plc_from").val();
      var place_to = $("#place_to").val();
      var distance = $("#distance").val();
      var material = $("#material").val();
      var mat_weight = $("#mat_weight").val();
      var srvc_typ = $("#srvc_typ").val();
      var lorry_model = $("#lorry_model").val();
      var carry_cap = $("#carry_cap").val();
      var amount = $("#amount").val();
      var adv_cent = $("#adv_cent").val();
      var rqst_amnt = $("#rqst_amnt").val();
      var attachment = $("#attach").val();
      var existingAttachments = $("input[name='attchfile[]']").length;
      var reqmsg = $("#reqmsg").val();
      var balnceAmntTrnsprt = $("#balnceAmntTrnsprt").val();
      var subprj_Incvalue = $("#subprj_Incvalue").val();
      // Checking for Blank Fields.
      if (request_type == '') {
        $("#emeg_cd_idmsg").html("Enter Payment Type");
        $("#err_emer").show().delay(6000).fadeOut();
        $('#emergency').css("border", "1px solid #ec1313");
        $('#emergency').focus();
        return false;
      } else if (orgnstn == '') {
        $("#orgnstnmsg").html("! Select Organisation");
        $("#errororgnstn").show().delay(1000).fadeOut();
        $('#orgnstn').css("border", "1px solid #ec1313");
        $('#orgnstn').focus();
        return false;
      } else if (trnsprtnm == '') {
        $('#trnsprtnm').css("border", "1px solid #ec1313");
        $("#tnsmsg").html("! Pick The Transporter Name");
        $("#errortns").show().delay(1000).fadeOut();
        $('#trnsprtnm').focus();
        return false;
      } else if (prjid == '') {
        $('#prjid').css("border", "2px solid #ec1313");
        $("#tnsmsgp").html("! Pick A Project Name");
        $("#errortnsp").show().delay(1000).fadeOut();
        $('#prjid').focus();
        return false;
      } else if (subprj_id == '') {
        $('#subprj_id').css("border", "2px solid #ec1313");
        $("#tnsmsgsp").html("! Pick A Sub Project Name");
        $("#errortnssp").show().delay(1000).fadeOut();
        $('#subprj_id').focus();
        return false;
      } else if (plc_from == '') {
        $('#plc_from').css("border", "2px solid #ec1313");
        $("#tnsmsgf").html("! Mention The Source Place Name");
        $("#errortnsf").show().delay(1000).fadeOut();
        $('#plc_from').focus();
        return false;
      } else if (place_to == '') {
        $('#place_to').css("border", "2px solid #ec1313");
        $("#tnsmsgt").html("! Mention The Destination Place Name");
        $("#errortnst").show().delay(1000).fadeOut();
        $('#place_to').focus();
        return false;
      } else if (distance == '') {
        $('#distance').css("border", "2px solid #ec1313");
        $("#tnsmsgd").html("! Mention Total Distance");
        $("#errortnsd").show().delay(1000).fadeOut();
        $('#distance').focus();
        return false;
      } else if (material == '') {
        $('#material').css("border", "2px solid #ec1313");
        $("#tnsmsgm").html("! Mention The Material Name");
        $("#errortnsm").show().delay(1000).fadeOut();
        $('#material').focus();
        return false;
      } else if (mat_weight == '') {
        $('#mat_weight').css("border", "2px solid #ec1313");
        $("#tnsmsgw").html("! Provide Material Weight");
        $("#errortnw").show().delay(1000).fadeOut();
        $('#mat_weight').focus();
        return false;
      } else if (srvc_typ == '') {
        $('#srvc_typ').css("border", "2px solid #ec1313");
        $("#tnsmsgser").html("! Select Service Type");
        $("#errortnsser").show().delay(1000).fadeOut();
        $('#srvc_typ').focus();
        return false;
      } else if (lorry_model == '') {
        $('#lorry_model').css("border", "2px solid #ec1313");
        $("#tnsmsgl").html("! Mention The Lorry Model");
        $("#errortnsl").show().delay(1000).fadeOut();
        $('#lorry_model').focus();
        return false;
      } else if (carry_cap == '') {
        $('#carry_cap').css("border", "2px solid #ec1313");
        $("#tnsmsgc").html("! Mention The Lorry Carrying Capacity");
        $("#errortnsc").show().delay(1000).fadeOut();
        $('#carry_cap').focus();
        return false;
      } else if (amount == '') {
        $('#amount').css("border", "2px solid #ec1313");
        $("#tnsmsga").html("! Mention The Total Amount");
        $("#errortnsa").show().delay(1000).fadeOut();
        $('#amount').focus();
        return false;
      } else if (adv_cent == '') {
        $('#adv_cent').css("border", "2px solid #ec1313");
        $("#tnsmsgadv").html("! Mention The Advance Percentage");
        $("#errortnsadv").show().delay(1000).fadeOut();
        $('#adv_cent').focus();
        return false;
      } else if (rqst_amnt == '') {
        $('#rqst_amnt').css("border", "2px solid #ec1313");
        $("#tnsmsgr").html("! Mention The Request Amount");
        $("#errortnsr").show().delay(1000).fadeOut();
        $('#rqst_amnt').focus();
        return false;
      } else if (attachment == '' && existingAttachments == 0) {
        $('#attach').css("border", "2px solid #ec1313");
        $("#attachmsg").html("! Kindly choose any attachment");
        $("#errorattach").show().delay(1000).fadeOut();
        $('#attach').focus();
        return false;
      } else if (reqmsg == '') {
        $('#reqmsg').css("border", "2px solid #ec1313");
        $("#tnsmsgmsg").html("! Mention The Message");
        $("#errortnsmsg").show().delay(1000).fadeOut();
        $('#reqmsg').focus();
        return false;
      } else if (request_type != '1' && Number(rqst_amnt) > Number(subprj_Incvalue)) {
        $('#subprj_Incvalue_SW').css("border", "1px solid #ec1313");
        $('#rqst_amnt').css("border", "1px solid #ec1313");
        $("#sprjBamountmsg").html("! Request Amount Should Less Than Project Credit Limit Balance");
        $("#errorsprjBamount").show().delay(6000).fadeOut();
        $('#subprj_Incvalue_SW').focus();
        return false;
      } else if (request_type != '1' && Number(rqst_amnt) > Number(balnceAmntTrnsprt)) {
        $('#balnceAmntTrnsprt').css("border", "1px solid #ec1313");
        $('#rqst_amnt').css("border", "1px solid #ec1313");
        $("#trnsBamountmsg").html("! Request Amount Should Less Than Transport Credit Limit Balance");
        $("#errortrnsBamount").show().delay(6000).fadeOut();
        $('#balnceAmntTrnsprt').focus();
        return false;
      } else {
        return true;
      }
    });

    $("#prjid").change(function() {
      var edit_id = $("#editid").val();
      var prjctid = $(this).val();
      var organid = $('#orgnstn').val();
      if (prjctid != "") {
        $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/get_subprj_po_dtls.php",
          data: {
            prjid: prjctid,
            organid: organid
          },
          type: 'POST',
          success: function(response) {
            var resp = JSON.parse(response);
            $("#subprj_id").html(resp.subprjs);
            $("#po_no").html(resp.pos);
          }
        });
        $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
          data: {
            action: 'getProjectReportValueNew',
            p_id: prjctid,
            pageType: edit_id,
            requestType: "Transporter",
          },
          beforeSend: function() {
            $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
          },
          type: 'POST',
          success: function(response) {
            $("#Loader").html('');

            // Parse the JSON response
            var parsedResponse = JSON.parse(response);

            // ==========================================
            // 1. PROJECT DETAILS (From ProjectDtls array)
            // ==========================================
            $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
            $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
            $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
            $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);

            // ==========================================
            // 2. THE MAIN TOTALS (From totals array)
            // ==========================================
            // Your A, B, C, D metrics
            $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
            $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
            $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
            $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);
            $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
            $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026

            // The Overall Balances
            $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
            $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);

            // The Dr/Cr Balances
            $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
            $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);

            // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
            $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);

            // ==========================================
            // 3. DEBUG LEDGER SAVING (For Note 2!)
            // ==========================================
            // Instead of just saving the supplier arrays, we now save the ENTIRE debug ledger 
            // to sessionStorage. This way, when the user clicks on A, B, C, or D, you can 
            // easily pull this data to show them the exact Request IDs in your HTML modal/table!
            sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
          }
        });
      } else {
        $("#subprj_id").html("<option value=''>Pick A Valid Project</option>");
        $("#po_no").html("<option value=''>Pick A Valid Project</option>");

        $("#bms_id").html("<option value='NA'>NA</option>");
        $("#subprj_value").val('');
        $("#SprjCrL").val('');
        $("#SprjCrLId").val('');


        $("#totInprcesAmntSubprjwise").val('');
        $("#totPenPayreqSubprjWise").val('');
        $("#totPenPayAsignSubprjWise").val('');
        $("#totPenBankImpSubprjWise").val('');

        $("#subprj_Incvalue_SW").val('');
        $("#subprj_Incvalue").val('');
        $("#sprjDRCRbalance_sw").val('');
        $("#sprjDRCRbalance").val('');
        $("#sprjOveralCollection").val('');

        $("#sprjOveralPaidAmount").val('');
      }
      $("#subprj_id").html("<option value=''>Pick A Valid Project</option>");
      $("#po_no").html("<option value=''>Pick A Valid Project</option>");

      $("#bms_id").html("<option value='NA'>NA</option>");
      $("#subprj_value").val('');
      $("#SprjCrL").val('');
      $("#SprjCrLId").val('');


      $("#totInprcesAmntSubprjwise").val('');
      $("#totPenPayreqSubprjWise").val('');
      $("#totPenPayAsignSubprjWise").val('');
      $("#totPenBankImpSubprjWise").val('');

      $("#subprj_Incvalue_SW").val('');
      $("#subprj_Incvalue").val('');
      $("#sprjDRCRbalance_sw").val('');
      $("#sprjDRCRbalance").val('');
      $("#sprjOveralCollection").val('');

      $("#sprjOveralPaidAmount").val('');
    });
    $("#subprj_id").change(function() {
      var subprj_id = $(this).val();
      var prjid = $('#prjid').val();
      if (subprj_id != "") {
        $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/get_subprj_po_dtls.php",
          data: {
            subprj_id: subprj_id
          },
          type: 'POST',
          success: function(response) {
            var resp = JSON.parse(response);
            $("#bms_id").html(resp.tbms);
          }
        });

      } else {
        $("#bms_id").html("<option value='NA'>NA</option>");

      }
    });

    $("#trnsprtnm").change(function() {
      trnsport_amountFun();
      var trnsid = $(this).val();
      if (trnsid) {
        //$('.getdetails').load('<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/getbeneficiary_details.php?requesttype=' + "transporter" + '&id=' + trnsid + '&subtype=' + 3).fadeIn('fast').hide();
        $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/get_subprj_po_dtls.php",
          data: {
            trns_id: trnsid
          },
          type: 'POST',
          success: function(response) {

            var res = JSON.parse(response);

            var trnscramnt = res.tcrltm;

            // If null, undefined, empty → set 0.00
            if (!trnscramnt || trnscramnt === "null") {
              trnscramnt = "0.00";
            }

            // Set raw amount
            $("#Trnsprtcrlim").val(trnscramnt);

            // Add display format
            var displayAmount = trnscramnt + " Cr";

            $("#crlim").val(displayAmount);
            $("#trnsid").val(res.tid ? res.tid : 0);
          }
        });
      } else {
        $("#crlim").val('');
        $("#Trnsprtcrlim").val('');
        $("#trnsid").val('');
      }
    });
  });
</script>
<script type="text/javascript">
  function calc() {
    var distance = 0;
    var weight = 0;
    var total_amt = 0;
    var adv_cent = 0;
    var rate_per_km = 0;
    var rate_per_kg = 0;
    var adv_amt = 0;
    var remain_amt = 0;

    distance = Number($("#distance").val());
    weight = Number($("#mat_weight").val());
    total_amt = Number($("#amount").val());
    adv_cent = Number($("#adv_cent").val());

    rate_per_km = (total_amt / distance).toFixed(2);
    rate_per_kg = (total_amt / weight).toFixed(2);
    adv_amt = ((total_amt * adv_cent) / 100).toFixed(2);
    remain_amt = (total_amt - adv_amt).toFixed(2);

    $("#rate_per_km").val(parseFloat(rate_per_km));
    $("#rate_per_kg").val(parseFloat(rate_per_kg));
    $("#adv_amnt").val(parseFloat(adv_amt));
    $("#final_amnt").val(parseFloat(remain_amt));
  }
</script>
<script>
  function showtransporterledger() {
    var trans_id = $('#trnsprtnm').val();
    $("#invdtlmodhead").html("Please Wait for a While...");
    $("#invdtlmodbdy").html('<p style="text-align:center;padding:20px;">Loading...</p>');
    $.ajax({
      url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/gettransportledger.php",
      type: "POST",
      data: {
        action: "showtransporterledgerstmt",
        cust_id: trans_id,
      },
      success: function(res) {
        $("#invdtlmodhead").html("Transporter Ledger Statement");
        $("#invdtlmodbdy").html(res);
      }
    });
  }

  function detialmodels(usrtype, clickedInputField) {
    $("#invdtlmodhead").html("Please Wait for a While...");
    $("#invdtlmodbdy").html('<p style="text-align:center;padding:20px;">Loading...</p>');

    if (clickedInputField == 'trnsCreditLimit_dtls') {
      var action = "trnsCreditLimit_dtls";
      var trnsprtid = $('#trnsid').val();
      $("#invdtlmodhead").html("Transporter Credit Limit");
    } else if (clickedInputField == 'detailsView') {
      action = "detailsView";
      var trnsprtid = $('#trnsprtnm').val();
      var totl_inpamntS = $('#inpamS').val();
      var pendingtoAsign = $('#pendingtoAsign').val();
      var pendingtoApprove = $('#pendingtoApprove').val();
      var penToBankingImport = $('#bankimport').val();
      var chqReqapvednotcncl = $('#chqReqapvednotcncl').val();
      var editid = $('#editid').val();

      var adjPen = $("#adjPen").val();
      var jrnlExpPen = $("#jrnlExpPen").val();
      var DirDbPen = $("#DirDbPen").val();

      $("#invdtlmodhead").html('Tottal Inprocess Amount Details');
    }

    $.ajax({
      url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/gettransportledger.php",
      type: "POST",
      data: {
        action: action,
        trnsprtid: trnsprtid,
        usrtype: usrtype,
        totl_inpamntS: totl_inpamntS,
        pendingtoAsign: pendingtoAsign,
        pendingtoApprove: pendingtoApprove,
        penToBankingImport: penToBankingImport,
        chqReqapvednotcncl: chqReqapvednotcncl,
        variable1: adjPen,
        variable2: jrnlExpPen,
        variable3: DirDbPen,
        pageType: editid

      },
      success: function(res) {

        $("#invdtlmodbdy").html(res);
      },
      error: function(xhr, status, err) {
        $("#invdtlmodbdy").html("<p style='color:red;padding:15px;'>Error loading data. Please try again.</p>");
      }
    });
  }

  function trnsport_amountFun() {
    var trnsprtnm = $('#trnsprtnm').val();
    var editid = $('#editid').val();
    if (trnsprtnm != '') {
      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/gettransportledger.php",
        data: {
          action: "trnsprtAmountdtls",
          trnsprtid: trnsprtnm,
          pageType: editid
        },
        type: "POST",
        success: function(response) {
          var data = JSON.parse(response);
          var Trnsprt_dr_crVal1 = data.Trnsprt_dr_crVal1;
          var Trnsprt_dr_crVal2 = data.Trnsprt_dr_crVal2;
          var trnsportBalance = data.TransporterBalance;

          var ReqPendingAmountAdj = parseFloat(data.ReqPendingAmountAdj) || 0;
          var ReqPendingAmountJrnlExp = parseFloat(data.ReqPendingAmountJrnlExp) || 0;
          var DirectDebitPendingPay = parseFloat(data.DirectDebitPendingPay) || 0;

          $('#dt_cr_bal').val(data.debitCrdit);
          $('#trnsprt_dcbal').val(Trnsprt_dr_crVal2);
          $('#inprocessAmntS').val(data.TotInprocss4Transporter);
          $('#inpamS').val(data.TotInprocss4Transporter);
          $('#pendingtoAsign').val(data.TotPendingPayAssign);
          $('#bankimport').val(data.TotPending4BankImport); //- total approved payment assign
          $('#pendingtoApprove').val(data.TotPendingPayReq);
          $('#chqReqapvednotcncl').val(data.chqReqapvednotcncl);

          var x = parseFloat($("#Trnsprtcrlim").val().replace(/,/g, '')) || 0;
          var y = parseFloat(trnsportBalance) || 0;

          $("#adjPen").val(ReqPendingAmountAdj);
          $("#jrnlExpPen").val(ReqPendingAmountJrnlExp);
          $("#DirDbPen").val(DirectDebitPendingPay);


          var balnceAmntTrnsprt = x + y;
          balnceAmntTrnsprt = balnceAmntTrnsprt.toFixed(2);
          $("#balnceAmntTrnsprt").val(balnceAmntTrnsprt);
        }
      });
    }
  }

  function DetailsViewofThis(Types, category) {


    // $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')

    $("#invdtlmodbdy3").html('<p style="text-align:center;padding:20px;">Loading...</p>');

    var trnsprtnm = $('#trnsprtnm').val();
    var p_no = $('#prjid').val();
    var editid = $('#editid').val();
    
    if (
    category == 'PR0243-SP' || 
    category == 'CR0999-SP' || 
    category == 'CR01-SP' || 
    category == 'PBNK-SP' || 
    category == 'PA01-SP'
    ) {
        var URL = "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php";
    } else {
        var URL = "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/gettransportledger.php";
    }


    $("#invdtlmodhead3").html(Types);
    $.ajax({
      url: URL,
      type: "POST",
      data: {
        action: 'DetailsViewofThis',
        subAction: category,
        trnsprt_id: trnsprtnm,
        p_no: p_no,
        pageType: editid,
        requestType: "Transporter",


      },
      success: function(res) {
        $("#invdtlmodbdy3").html(res);
      }
    });
  }

  function extractDetails(usrtype, clickedInputField) {

    var p_no = $('#prjid').val();
    var edit_id = $("#editid").val();

    var action = "";
    var variable1 = '';
    var variable2 = '';
    var variable3 = '';
    var variable4 = '';
    var variable5 = '';
    var variable6 = '';
    var variable7 = '';

    if (clickedInputField != 'getSubdetails') {
      $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
      $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
    } else {
      $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
      $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
    }


    if (clickedInputField == 'SubPrjCrlView') {
      action = "SubPrjCrlView";
      variable1 = $('#SprjCrLId').val();
      variable2 = p_no;
      variable3 = $('#subprj_id').val();

    } else if (clickedInputField == 'sprjDtlsview') {
      action = "sprjDtlsview";
      variable1 = p_no;
      variable3 = $("#totInprcesAmntSubprjwise").val();
      variable4 = $("#totPenPayreqSubprjWise").val();
      variable5 = $("#totPenPayAsignSubprjWise").val();
      variable6 = $("#totPenBankImpSubprjWise").val();
        variable2 = $('#H_PendingChequeEntry').val();            
        variable7 = $('#I_ApprovedChequeEntryNotIssued').val();

    } else if (clickedInputField == 'sprjDRCRDtlsview') {
      action = "sprjDRCRDtlsview";
      variable1 = p_no;
      variable2 = $('#subprj_id').val();
      variable3 = $('#sprjOveralCollection').val(); //this varible name are not realted to it's name
      variable4 = $('#sprjDRCRbalance').val(); //this varible name are not realted to it's name
      variable5 = $('#sprjOveralPaidAmount').val(); //this varible name are not realted to it's name            

    } else if (clickedInputField == 'getSubdetails') {
      action = "getSubdetails";
      variable1 = p_no;
      variable2 = $('#subprj_id').val();
      variable3 = usrtype;
    }
    $.ajax({
      url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
      type: "POST",
      data: {
        action: action,
        variable1: variable1,
        variable2: variable2,
        variable3: variable3,
        variable4: variable4,
        variable5: variable5,
        variable6: variable6,
        variable7: variable7,
        pageType: edit_id,
        requestType: "Transporter",
      },

      success: function(res) {
        if (clickedInputField == 'getSubdetails') {
          $("#invdtlmodhead3").html("Details view ");
          $("#invdtlmodbdy3").empty().html(res);
        } else {
          $("#invdtlmodbdy").empty().html(res);
          if (clickedInputField == "Vcrlimit") {
            $("#invdtlmodhead").html('Vendor Credit Limit Details');
          } else if (clickedInputField == "jobCrlimit") {
            $("#invdtlmodhead").html('Job Order Credit Limit Details');
          } else if (clickedInputField == "SubPrjCrlView") {
            $("#invdtlmodhead").html('Project Credit Limit Details');
          } else if (clickedInputField == "sprjDtlsview") {
            $("#invdtlmodhead").html("Details view of Project's  Inprocess Amount ");
          } else if (clickedInputField == 'jobodervalue') {
            $("#invdtlmodhead").html('Job Oder Details View ');
          } else if (clickedInputField == 'sprjDRCRDtlsview') {
            $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
          } else if (clickedInputField == 'invcval') {
            $("#invdtlmodhead").html('Approved Vendor Invoice Details ');
          }
        }

      }
    });
  }


  $(document).ready(function() {
    $(".remove-attachment").click(function() {
      var fileToRemove = $(this).data("file");
      var parentDiv = $(this).closest(".attachment-item");

      if (confirm("Are you sure you want to remove this file?")) {
        $.ajax({
          url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/get_subprj_po_dtls.php",
          type: "POST",
          data: {
            file: fileToRemove,
            payreq_id: <?= json_encode($_GET['prid']) ?>,
            action: "delete_attachment"
          },
          success: function(response) {
            if (response.trim() === "success") {
              parentDiv.remove();
              location.reload();
            } else {
              alert("Error removing file. Please try again.");
            }
          }
        });
      }
    });

  });

  $(document).ready(function() {
    var edit_id = $("#editid").val();
    var prjid = $('#prjid').val();
    if (edit_id != '') {
      var trnsport_nm = $("#trnsprtnm").val();
      //alert(trnsport_nm);
      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/transporterPayment/get_subprj_po_dtls.php",
        data: {
          trns_id: trnsport_nm
        },
        type: 'POST',
        success: function(response) {

          var res = JSON.parse(response);

          var trnscramnt = res.tcrltm;

          // If null, undefined, empty → set 0.00
          if (!trnscramnt || trnscramnt === "null") {
            trnscramnt = "0.00";
          }

          // Set raw amount
          $("#Trnsprtcrlim").val(trnscramnt);

          // Add display format
          var displayAmount = trnscramnt + " Cr";

          $("#crlim").val(displayAmount);
          $("#trnsid").val(res.tid ? res.tid : 0);
          trnsport_amountFun();
        }
      });

      $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
        data: {
          action: 'getProjectReportValueNew',
          p_id: prjid,
          pageType: edit_id,
          requestType: "Transporter",

        },
        beforeSend: function() {
          $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
        },
        type: 'POST',
        success: function(response) {
          $("#Loader").html('');

          // Parse the JSON response
          var parsedResponse = JSON.parse(response);

          // ==========================================
          // 1. PROJECT DETAILS (From ProjectDtls array)
          // ==========================================
          $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
          $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
          $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
          $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);

          // ==========================================
          // 2. THE MAIN TOTALS (From totals array)
          // ==========================================
          // Your A, B, C, D metrics
          $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
          $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
          $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
          $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);
          $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
          $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026

          // The Overall Balances
          $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
          $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);

          // The Dr/Cr Balances
          $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
          $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);

          // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
          $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);

          // ==========================================
          // 3. DEBUG LEDGER SAVING (For Note 2!)
          // ==========================================
          // Instead of just saving the supplier arrays, we now save the ENTIRE debug ledger 
          // to sessionStorage. This way, when the user clicks on A, B, C, or D, you can 
          // easily pull this data to show them the exact Request IDs in your HTML modal/table!
          sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
        }
      });

    } else {
      $("#crlim").val('');
      $("#Trnsprtcrlim").val('');
      $("#trnsid").val('');
    }

  });
</script>
<?php
// for details of pan,department of party name
function getDebtorTypeDetails($con, $partyColumn, $panColumn, $tanColumn, $lnkwith, $dbtrtype = '')
{
  $options = '<option value="">---- Select Employee ----</option>';

  $table = mysqli_real_escape_string($con, $lnkwith);

  $query_str = "SELECT id, `$partyColumn`, `$panColumn`, `$tanColumn`, pan_or_tan_prefer, supplyplace, bilphone, dprtmnt FROM `$table` WHERE `status`='1'";

  if ($dbtrtype) {
    $query_str .= " AND group_subtype='" . mysqli_real_escape_string($con, $dbtrtype) . "'";
  }

  $query = mysqli_query($con, $query_str);

  if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
      $pan = '';
      if ($row['pan_or_tan_prefer'] == 0) {
        $pan = $row[$panColumn];
      } elseif ($row['pan_or_tan_prefer'] == 1) {
        $pan = $row[$tanColumn];
      }

      // Get state name
      $state = '';
      $getstate = mysqli_query($con, "SELECT sname FROM prj_state WHERE id='" . mysqli_real_escape_string($con, $row['supplyplace']) . "'");
      if ($statede = $getstate->fetch_object()) {
        $state = $statede->sname;
      }

      $phone = htmlspecialchars($row['bilphone']);
      $depart = htmlspecialchars($row['dprtmnt']);
      $partyName = htmlspecialchars($row[$partyColumn]);

      $optionName = $partyName . ' (' . htmlspecialchars($pan) . ', ' . htmlspecialchars($state) . ', ' . $phone . ', ' . htmlspecialchars($depart) . ')';

      $options .= '<option value="' . htmlspecialchars($row['id']) . '">' . $optionName . '</option>';
    }
  }

  return $options;
}
?>