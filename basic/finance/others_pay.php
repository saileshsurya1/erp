<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Others') {
      $pid = $row->id;
      $fthothr = mysqli_query($con, "SELECT * FROM `fin_payment_entry_others` WHERE `payent_id`='$pid'");
      $othrpe = mysqli_fetch_object($fthothr);
    }
  }
?>

<!-- Start of Scripts -->

<!-- End of Scripts -->


<div class="row" style="margin-top: 20px;">

  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Others Payment Details</h4></center>

  <div class="col-lg-12">

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

      <div class="form-group">

        <label for="othrhd">Head</label>

        <select class="form-control" name="othrhd" id="othrhd" readonly>

        <?php

          if (isset($_GET['bimpid']) && isset($_GET['peid'])) {

            $hdid = $othrpe->othrhd;

            $gethdqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$hdid'");

            $fchhd = mysqli_fetch_object($gethdqr);

            echo "<option value='".$fchhd->id."'>".$fchhd->subtypenm."</option>";

          }

        ?>

          <option value="">-- Select Head --</option>

        </select>

      </div>

    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

      <div class="form-group">

        <label for="particlr">Particular</label>

        <select class="form-control" name="particlr" id="particlr" readonly>

        <?php

          if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
            
            $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$othrpe->othrhd'");

            $res = mysqli_fetch_object($sql);

            $lnkwith=$res->lnkwith;

            $col_nm=$res->col_nm;



            $prclrid = $othrpe->particlr;

            $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");

            $fthprtclr = mysqli_fetch_object($gtprtclr);

            echo "<option value='".$fthprtclr->id."'>".$fthprtclr->$col_nm."</option>";

          }

        ?>

          <option value="">-- Select Particular --</option>

        </select>

      </div>

    </div>

    <!---start by puja 30-05-23---->

    <?php
    if (isset($_GET['bimpid']) && isset($_GET['peid'])){
      if($othrpe->othrhd ==12){
        ?>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">
            <label for="transctn_for_othr">Transaction For</label>
            <select class="form-control" name="transctn_for_othr" id="transctn_for_othr" readonly>
              <?php
                
                $transctn_for_othr = $othrpe->transctn_for_othr;
                if($transctn_for_othr !='')
                {
                  echo "<option value='".$transctn_for_othr."'>".$transctn_for_othr."</option>";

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

    <!---end by puja 30-05-23----->

  </div>

  <?php 

  if (isset($_GET['bimpid']) && isset($_GET['peid'])) 

  {

    //if($cltnpe->transaction_for!='EPC')

    if($othrpe->transctn_for_othr=='RESCO')

    {

      ?>

      <div class="col-lg-12" id="showresco_dtls">

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

          <div class="form-group">

            <label for="proj_id">Project</label>

            <select class="form-control" name="proj_id" id="proj_id" readonly>

              <?php

              if (isset($_GET['bimpid']) && isset($_GET['peid']))

              {

                $proj_id = $othrpe->proj_id;

                $get_prj = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE id='$proj_id' ");

                $fthprj = mysqli_fetch_object($get_prj);

                echo "<option value='".$fthprj->id."'>".$fthprj->pname."</option>";



              }

              ?>

            </select>

          </div>

        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

          <div class="form-group">

            <label for="subproj_id">Sub Project</label>

            <select class="form-control" name="subproj_id" id="subproj_id" readonly>

              <?php

              if (isset($_GET['bimpid']) && isset($_GET['peid']))

              {

                $subproj_id = $othrpe->subproj_id;

                $get_subprj = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE id='$subproj_id' ");

                $fth_subprj = mysqli_fetch_object($get_subprj);

                echo "<option value='".$fth_subprj->id."'>".$fth_subprj->spname."</option>";



              }

              ?>

            </select>

          </div>

        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

          <div class="form-group">

            <label for="unitnm_id">UNIT Name</label>

            <select class="form-control" name="unitnm_id" id="unitnm_id" readonly>

              <?php

              if (isset($_GET['bimpid']) && isset($_GET['peid']))

              {

                $unitnm_id = $othrpe->unitnm_id;

                $get_untdtls = mysqli_query($con, "SELECT `id`, `unitname` FROM `resco_unitbill` WHERE `id`='$unitnm_id'");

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

  }  

  ?>

  <div class="col-lg-12">

    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" id="shwRAmt">

      <div class="form-group">

        <label for="othr_req_amt">Request Amount</label>

        <div class="input-group">

          <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

          <input type="text" class="form-control" name="othr_req_amt" id="othr_req_amt" value="<?php if(isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $othrpe->othr_req_amt; } ?>" placeholder="9999.99" autocomplete="off" readonly>

        </div>

      </div>

    </div>

  </div>

</div>