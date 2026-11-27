<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<?php include("../config.php"); ?>

<?php
  if(isset($_GET['prid'])) // Fetch query 
  {
    $prid = $_GET['prid'];
    $fthsplr = mysqli_query($con,"SELECT * FROM `fin_payment_request_supplier` WHERE `payreq_id`='$prid'");
    $srow = mysqli_fetch_object($fthsplr);
  }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
    $(document).ready(function(){
    
      $("#paysbmt").click(function() {
      
        var splrnm = $("#splrnm").val();
        var prjctnm = $("#prjctnm").val();
        var po_num = $("#po_num").val();

        // Checking for Blank Fields.

        if(splrnm =='') {
          $('#payreqfor').css("border","1px solid #D3D3D3");

          $('#splrnm').css("border","2px solid #ec1313");
          alert("Pick The Supplier Name");
          $('#splrnm').focus();
          return false;
        }

        else if (prjctnm =='') {
          $('#payreqfor, #splrnm').css("border","1px solid #D3D3D3");

          $('#prjctnm').css("border","2px solid #ec1313");
          alert("Select Project Name");
          $('#prjctnm').focus();
          return false;
        }

        else if (po_num =='') {
          $('#payreqfor, #splrnm, #prjctnm').css("border","1px solid #D3D3D3");

          $('#po_num').css("border","2px solid #ec1313");
          alert("Select PO Number");
          $('#po_num').focus();
          return false;
        }

        else {
          return true;
        }
      });
    });
  </script>
  <!-- End of Form Validation -->

  <script>
    $(document).ready(function () {
      $('#splrnm').selectize({
        sortField: 'text'
      });
    });
  </script>

  <!-- Get Cr Limit & Project As Per Supplier Selection -->
  <script type="text/javascript">
    function getCrPrj() {
      var splrid = $("#splrnm").val();
      if (splrid != "") {
        $.ajax({
          url:"get_crlmt_prj.php",
          data:{sup_id:splrid},
          type:'POST',
          success:function(response) {
            var res = JSON.parse(response);
            $("#crlim").val(res.crdtlmt);
            $("#prjctnm").html(res.prjnames);
          }
        });
      }
      else {
        $("#crlim").val('');
        $("#prjctnm").html("<option value=''>Pick A Valid Supplier</option>");
      }
    }

    $(document).ready(function(){
      $("#splrnm").change(function(){
        getCrPrj();
      });
    });

  <?php // if(isset($_GET['prid'])) { ?>
    // $(document).ready(function(){
    //   getCrPrj();
    // });
  <?php // } ?>
  </script>
  <!-- End of Get Cr Limit & Project As Per Supplier Selection -->

  <!-- Get PO As Per Project Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#prjctnm").change(function(){
        var prjid = $(this).val();
        var splrid = $("#splrnm").val();

        if (prjid != "") {
          $.ajax({
            url:"get_po.php",
            data:{prjj:prjid,supl:splrid},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#po_num").html(resp);
            }
          });
        }
        else {
          $("#po_num").html("<option value=''>No PO Found</option>");
        }
      });
    });
  </script>
  <!-- End of Get PO As Per Project Selection -->

  <!-- Get PO Details As Per PO No. Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#po_num").change(function(){
        var ponm = $(this).val();

        if (ponm != "") {
          $.ajax({
            url:"get_po.php",
            data:{ponum:ponm},
            type:'POST',
            success:function(result) {
              var rslt = $.trim(result);
              var poinfo = rslt.split("#");
              
              document.getElementById("poamt").value = poinfo[0];
              document.getElementById("podt").value = poinfo[1];
              document.getElementById("trnsprtamt").value = poinfo[2];
              document.getElementById("inspcamt").value = poinfo[3];
            }
          });
        }
        else {
          $("#poamt").val("");
          $("#podt").val("");
          $("#trnsprtamt").val("");
          $("#inspcamt").val("");
        }
      });
    });
  </script>
  <!-- End of Get PO Details As Per PO No. Selection -->

  <!-- Get PRs As Per PO Selection -->
  <script type="text/javascript">
    function showPR() {
      var ponmbr = $("#po_num").val();
      if (ponmbr != "") {
        $.ajax({
          <?php if(isset($_GET['prid'])) { ?>            
            url:"updt_pr_dtls.php",
            data:{prqid:<?php echo $_GET['prid']; ?>},
          <?php } else{ ?>
            url:"get_pr_dtls.php",
            data:{ponm:ponmbr},
          <?php } ?>
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            $("#prDtls").html(resp);
          }
        });
      }
      else {
        $("#prDtls").html('');
      }
    }

    $(document).ready(function(){
      $("#po_num").change(function(){
        showPR();
      });
    });

  <?php if (isset($_GET['prid'])) { ?>
    $(document).ready(function(){
      showPR();
    });
  <?php } ?>
  </script>
  <!-- End of Get PRs As Per PO Selection -->
<!-- End of Scripts -->

<!-- Supplier Form -->
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Supplier Payment Details</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="splrnm">Supplier Name</label>
        <select class="form-control" name="splrnm" id="splrnm">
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
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="dcbal">Debit/Credit Balance</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="dcbal" id="dcbal" value="<?php if(isset($_GET['prid'])) { echo $srow->dcbal; } ?>" placeholder="9999.99" autocomplete="off" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="crlim">Credit Limit</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="crlim" id="crlim" value="<?php if(isset($_GET['prid'])) { echo $srow->crlim; } ?>" placeholder="9999.99" autocomplete="off" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="prjctnm">Project Name</label>
        <select class="form-control" name="prjctnm" id="prjctnm">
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
    </div>
  </div>
  <div class="col-lg-12">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="po_num">PO Number</label>
        <select class="form-control" name="po_num" id="po_num">
        <?php 
          if (isset($_GET['prid'])) {
            echo "<option value='".$srow->po_num."'>".$srow->po_num."</option>";
          }
        ?>
          <option value="">--- Purchase Order ---</option>
        </select>
      </div>
    </div>
    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="podt">PO Date</label>
        <input type="text" name="podt" id="podt" class="form-control" value="<?php if(isset($_GET['prid'])) { echo $srow->podt; } ?>" placeholder="yyyy-mm-dd" readonly>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="poamt">PO Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="poamt" id="poamt" value="<?php if(isset($_GET['prid'])) { echo $srow->poamt; } ?>" placeholder="9999.99" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="trnsprtamt">Transportation Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="trnsprtamt" id="trnsprtamt" value="<?php if(isset($_GET['prid'])) { echo $srow->trnsprtamt; } ?>" placeholder="9999.99" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="inspcamt">Inspection Amount</label>
        <div class="input-group">
          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
          <input type="text" class="form-control" name="inspcamt" id="inspcamt" value="<?php if(isset($_GET['prid'])) { echo $srow->inspcamt; } ?>" placeholder="9999.99" readonly>
        </div>
      </div>
    </div>
    <div class="col-lg-12" id="prDtls">
      
    </div>
  </div>
</div>
<!-- End of Supplier Form -->