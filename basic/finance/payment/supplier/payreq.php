<?php   
   include("../../../config.php"); 
   include("Suppayment_ajax.php");
   $type = $_GET['type'];
?>
 <script src="<?php echo SITE_URL; ?>/basic/finance/js/finance_payment.js"></script>
<style>
.field_mandatory{
  color:red;
}
  </style>
<script type="text/javascript">
    $(document).ready(function(){
      $("#paysbmt").click(function(){
         var splrnm = $("#splrnm").val();
         var prjctnm = $("#prjctnm").val();
         var po_num = $("#po_num").val();
         var reqmsg = $("#reqmsg").val();
         var numbers = /^[0-9]+\.?[0-9]*$/;
         if(splrnm =='') {
            $("#splrnmmsg").html("! Please Select The Supplier Name");
            $("#errorsplrnm").show().delay(6000).fadeOut();
            $('#splrnm').css("border","1px solid #ec1313");
            $('#splrnm').focus();
            return false;
         }else if (prjctnm =='') {
            $("#prjctnmmsg").html("! Please Select Project Name");
            $("#errorprjctnm").show().delay(6000).fadeOut();
            $('#prjctnm').css("border","1px solid #ec1313");
            $('#prjctnm').focus();
            return false;
         }else if (po_num =='') {
            $("#po_nummsg").html("! Please Select PO Number");
            $("#errorpo_num").show().delay(6000).fadeOut();
            $('#po_num').css("border","1px solid #ec1313");
            $('#po_num').focus();
            return false;
         }
      });
    });
</script>
<script>
   $(document).ready(function() {
     $('.select2').select2();
   });
</script>
<?php
if ($type == 'Supplier') {?>
<div class="row mt-2">
     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Supplier Payment Details</h4>
     </div>
     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="splrnm">Supplier Name <span class="field_mandatory">*</span></label>
              <select class="form-control select2" name="splrnm" id="splrnm">
                 <?php
                    if (isset($_GET['prid'])) {
                      $splid = $srow->splrnm;
                      $gtsplm = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id`='$splid' ORDER BY `supplier_name` ASC");
                      $fthsplm = mysqli_fetch_object($gtsplm);
                    
                      echo "<option value='".$fthsplm->id."'>".$fthsplm->supplier_name."</option>";
                    }
                    ?>
                 <option value="">--- Supplier Name ---</option>
                 <?php
                    $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' ORDER BY `supplier_name` ASC");
                    while ($fthsplr = mysqli_fetch_object($splrqr)) {
                      echo "<option value='".$fthsplr->id."'>".$fthsplr->supplier_name."</option>";
                    }
                    ?>
              </select>
           </div>
           <div class="col-md-12" id="errorsplrnm" style="display:none;" align="center">
              <strong style="color:red;font-size: 10px;" id="splrnmmsg"></strong>
           </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="dcbal">Debit/Credit Balance</label>
              <div class="input-group">
                 <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                 <input type="text" class="form-control" name="dcbal" id="dcbal" value="<?php if(isset($_GET['prid'])) { echo $srow->dcbal; } ?>" placeholder="" autocomplete="off" readonly>
              </div>
           </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="crlim">Credit Limit</label>
              <div class="input-group">
                 <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                 <input type="text" class="form-control" name="crlim" id="crlim" value="<?php if(isset($_GET['prid'])) { echo $srow->crlim; } ?>" placeholder="" autocomplete="off" readonly>
              </div>
           </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="prjctnm">Project Name <span class="field_mandatory">*</span></label>
              <select class="form-control select2" name="prjctnm" id="prjctnm">
                 <?php
                    if (isset($_GET['prid'])) {
                      $prjid = $srow->prjctnm;
                      $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
                      $fthpnm = mysqli_fetch_object($gtpnm);
                    
                      echo "<option value='".$srow->prjctnm."'>".$fthpnm->pname."</option>";
                    }
                    ?>
                 <option value="">--- Select Project ---</option>
              </select>
           </div>
           <div class="col-md-12" id="errorprjctnm" style="display:none;" align="center">
              <strong style="color:red;font-size: 10px;" id="prjctnmmsg"></strong>
           </div>
        </div>
        <div id="getdetails" class="getdetails"></div>
     </div>
     <div class="clearfix"></div>
     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="po_num">PO Number <span class="field_mandatory">*</span></label>
              <select class="form-control select2" name="po_num" id="po_num">
                 <?php 
                    if (isset($_GET['prid'])) {
                      echo "<option value='".$srow->po_num."'>".$srow->po_num."</option>";
                    }
                    ?>
                 <option value="">--- Purchase Order ---</option>
              </select>
           </div>
           <div class="col-md-12" id="errorpo_num" style="display:none;" align="center">
              <strong style="color:red;font-size: 10px;" id="po_nummsg"></strong>
           </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="podt">organisation Name</label>
              <input type="text" name="organname" id="organname" class="form-control" value="<?php if(isset($_GET['prid'])) { echo $srow->organname; } ?>" readonly>
           </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="podt">PO Date</label>
              <input type="text" name="podt" id="podt" class="form-control" value="<?php if(isset($_GET['prid'])) { echo $srow->podt; } ?>" placeholder="yyyy-mm-dd" readonly>
           </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="poamt">PO Amount</label>
              <div class="input-group">
                 <span class="input-group-addon currencycls"></span>
                 <input type="text" class="form-control" name="poamt" id="poamt" value="<?php if(isset($_GET['prid'])) { echo $srow->poamt; } ?>" placeholder="" readonly>
              </div>
           </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="trnsprtamt">LC Amount</label>
              <div class="input-group">
                 <span class="input-group-addon currencycls"></span>
                 <input type="text" class="form-control" name="lcamt" id="lcamt" value="" placeholder="" readonly>
              </div>
           </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="trnsprtamt">Cheque Amount</label>
              <div class="input-group">
                 <span class="input-group-addon currencycls"></span>
                 <input type="text" class="form-control" name="chequeamt" id="chequeamt" value="" placeholder="" readonly>
              </div>
           </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="trnsprtamt">Transportation Amount</label>
              <div class="input-group">
                 <span class="input-group-addon currencycls"></span>
                 <input type="text" class="form-control" name="trnsprtamt" id="trnsprtamt" value="<?php if(isset($_GET['prid'])) { echo $srow->trnsprtamt; } ?>" placeholder="" readonly>
              </div>
           </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="inspcamt">Inspection Amount</label>
              <div class="input-group">
                 <span class="input-group-addon currencycls"></span>
                 <input type="text" class="form-control" name="inspcamt" id="inspcamt" value="<?php if(isset($_GET['prid'])) { echo $srow->inspcamt; } ?>" placeholder="" readonly>
              </div>
           </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
           <div class="form-group">
              <label for="trnsprtamt">PO Credit Amount(Amount for request)</label>
              <div class="input-group">
                 <span class="input-group-addon currencycls"></span>
                 <input type="text" class="form-control" name="creditamt" id="creditamt" value="" placeholder="" readonly>
              </div>
           </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-lg-12" id="prDtls"></div>
     </div>
  </div>
<?php }?>
