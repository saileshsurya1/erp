<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Collection') {
      $pid = $row->id;
      $fthcol = mysqli_query($con, "SELECT * FROM `fin_payment_entry_collection` WHERE `payent_id`='$pid'");
      $cltnpe = mysqli_fetch_object($fthcol);
      // $gstin = $gstspe->gstinno;
    }
  }
  // else
  // {
  //   $peid = 0;
  //   $gstin = 0;
  // }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
    $(document).ready(function(){

      $("#paysbmt").click(function(){

        var gstinno = $("#gstinno").val();

        // Checking for Blank Fields.

        if(gstinno =='') {
          $('#gstinno').css("border","2px solid #ec1313");
          alert("Select GSTIN No.");
          $('#gstinno').focus();
          return false;
        }

        else {
          return true;
        }
      });
    });
  </script>
  <!-- End of Form Validation -->

<!-- End of Scripts -->

<div class="row" style="margin-top: 20px;">

  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Collection Payment Details</h4></center>

  <div class="col-lg-12">

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

      <div class="form-group">

        <label for="debtor_typ">Debtor Type</label>

        <select class="form-control" name="debtor_typ" id="debtor_typ" readonly>

          <?php

            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {

              $dtrid = $cltnpe->debtor_typ;

              $gtdtrnm = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `id`='$dtrid'");

              $fthdtr = mysqli_fetch_object($gtdtrnm);

              echo "<option value='".$fthdtr->id."'>".$fthdtr->subtypenm."</option>";

            }

          ?>

          <!-- <option value="">--- Select Debtor Type ---</option> -->

          <?php

            // $dbtrqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' AND `grptypnm`='5' AND `status`='1'");

            // while ($fthdbtr = mysqli_fetch_object($dbtrqr)) {

            //   echo "<option value='".$fthdbtr->id."'>".$fthdbtr->subtypenm."</option>";

            // }

          ?>

        </select>

      </div>

    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

      <div class="form-group">

        <label for="clientnm">Client Name</label>

        <select class="form-control" name="clientnm" id="clientnm" readonly>

          <?php 

            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {

              $clntid = $cltnpe->clientnm;

              $gtclntqr = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `id`='$clntid'");

              $fthcnm = mysqli_fetch_object($gtclntqr);

              echo "<option value='".$fthcnm->id."'>".$fthcnm->companynm."</option>";

            }

          ?>

          <!-- <option value="">--- Select Client Name ---</option> -->

        </select>

      </div>

    </div>

    <!----coded by puja  29-05-23 start----->

    <?php
    if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
      if($cltnpe->debtor_typ ==12){
        ?>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="transaction_for">Transaction For</label>
            <select class="form-control" name="transaction_for" id="transaction_for" readonly>
              <?php
                
                $transaction_for = $cltnpe->transaction_for;
                if($transaction_for !=''){
                  echo "<option value='".$transaction_for."'>".$transaction_for."</option>";
                }else{
                  echo "<option value='EPC'>EPC</option>";
                }
                
              ?>
            </select>
          </div>
        </div>
        <?php
      }
    }
    ?>

    <!----coded by puja  29-05-23 END----->

  </div>

  <!----coded by puja  29-05-23 start----->

  <?php 

  if (isset($_GET['bimpid']) && isset($_GET['peid'])) 

  {

    //if($cltnpe->transaction_for!='EPC')

    if($cltnpe->transaction_for=='RESCO')

    {

      ?>

      <div class="col-lg-12" id="showresco_dtls">

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

          <div class="form-group">

            <label for="prj_id">Project</label>

            <select class="form-control" name="prj_id" id="prj_id" readonly>

              <?php

              if (isset($_GET['bimpid']) && isset($_GET['peid']))

              {

                $prj_id = $cltnpe->prj_id;

                $get_prj = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE id='$prj_id' ");

                $fthprj = mysqli_fetch_object($get_prj);

                echo "<option value='".$fthprj->id."'>".$fthprj->pname."</option>";



              }

              ?>

            </select>

          </div>

        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

          <div class="form-group">

            <label for="subprj_id">Sub Project</label>

            <select class="form-control" name="subprj_id" id="subprj_id" readonly>

              <?php

              if (isset($_GET['bimpid']) && isset($_GET['peid']))

              {

                $subprj_id = $cltnpe->subprj_id;

                $get_subprj = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE id='$subprj_id' ");

                $fth_subprj = mysqli_fetch_object($get_subprj);

                echo "<option value='".$fth_subprj->id."'>".$fth_subprj->spname."</option>";



              }

              ?>

            </select>

          </div>

        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

          <div class="form-group">

            <label for="unit_nmid">UNIT Name</label>

            <select class="form-control" name="unit_nmid" id="unit_nmid" readonly>

              <?php

              if (isset($_GET['bimpid']) && isset($_GET['peid']))

              {

                $unit_nmid = $cltnpe->unit_nmid;

                $get_untdtls = mysqli_query($con, "SELECT `id`, `unitname` FROM `resco_unitbill` WHERE `id`='$unit_nmid'");

                $ftch_untdtls = mysqli_fetch_object($get_untdtls);

                echo '<option value="'. $ftch_untdtls->id . '">'.$ftch_untdtls->unitname.'</option>';

              }

              ?>

            </select>

          </div>

        </div>

      </div>

      <?php

    }

  }  ?>

  <!----coded by puja  29-05-23 end----->

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" id="shwRAmt">

      <div class="form-group">

        <label for="col_req_amt">Request Amount</label>

        <div class="input-group">

          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

          <input type="text" class="form-control" name="col_req_amt" id="col_req_amt" value="<?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $cltnpe->col_req_amt; } ?>" placeholder="9999.99" autocomplete="off" readonly>

        </div>

      </div>

    </div>

  </div>



  <!-- <div class="col-lg-12" id="showTbl" style="margin-top: 20px; display: none;">

    <div class="col-lg-12">

      <div class="table-responsive">

        <table class="table table-striped table-bordered" id="pays">

          <thead>

            <tr class="danger">

              <th>Invoice No.</th>

              <th>Project</th>

              <th>Sub Project</th>

              <th>Invoice Type</th>

              <th>Request Amount</th>

              <th>Actions</th>

            </tr>

          </thead>

          <tbody>

            <tr>

              <td>

                <select class="form-control" name="invc_no" id="invc_no">

                  <option value="">--- Select Invoice ---</option>

                </select>

              </td>

              <td>

                <input type="text" class="form-control" name="prjct" id="prjct" placeholder="Name of The Project" readonly>

              </td>

              <td>

                <input type="text" class="form-control" name="sbprjct" id="sbprjct" placeholder="Name of The Sub-Project" readonly>

              </td>

              <td>

                <select class="form-control" name="invctyp" id="invctyp">

                  <option value="">--- Select Invoice Type ---</option>

                  <option value="Supply">Supply</option>

                  <option value="CMC">CMC</option>

                  <option value="Trial Run">Trial Run</option>

                  <option value="RESCO">RESCO</option>

                  <option value="Work">Work</option>

                </select>

              </td>

              <td>

                <div class="input-group">

                  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                  <input type="text" class="form-control" name="amnt" id="amnt" placeholder="9999.99" autocomplete="off">

                </div>

              </td>

              <td>

                <input type="button" class="btn btn-primary btn-xs" name="addR" id="addR" value="+">

              </td>

            </tr>

          </tbody>

        </table>

      </div>

    </div>

  </div> -->



</div>