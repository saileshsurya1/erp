<?php include("../config.php"); ?>
<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Loan Assignment') {
      $pid = $row->id;
      $fthlc = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan_oth` WHERE `payent_id`='$pid'");
      $salc = mysqli_fetch_object($fthlc);
      $count  = mysqli_num_rows($fthlc); 
      $lid = $salc->loan_id;
    }

    $getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `id`='$salc->oth_char'");
    $othr = mysqli_fetch_object($getheadqr);
  }
?>
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Loan Assignment</h4></center>
    <div class="col-lg-12">
      <div class="col-lg-4">
        <div class="form-group">
          <label for="loanid">Loan No.</label>
          <select class="form-control getloan" name="loanid" id="loanid" readonly>
            <?php
            $tdatel= date('Y-m-d');
            if (isset($_GET['bimpid'])) {
              $loanres = mysqli_query($con, "SELECT * FROM `fin_loan_master` WHERE `reffno`='$lid'");
              $total_results = mysqli_num_rows($loanres);
              if($total_results>0)
              {
                while ($ftholoan = mysqli_fetch_object($loanres)) { 
                echo "<option value='".$ftholoan->reffno ."'>".$ftholoan->reffno."</option>";
                } 
              }else{
                echo "<option value=''>No Records Found</option>";
              }
            }
            ?>
          </select>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="form-group">
          <label for="instname">Institution Name</label>
            <?php
           $sql = "SELECT `inst_type` FROM `fin_loan_master` WHERE `reffno`='$lid'";
          $res = mysqli_query($con, $sql);
          $row = mysqli_fetch_object($res);
            ?>
            <input type="text" class="form-control" name="" readonly value="<?php echo $inst_type=$row->inst_type;?>">
        </div>
      </div>
      <div class="col-lg-4">
        <div class="form-group">
          <label for="instname">Type</label>
          <input type="text" class="form-control" name="" readonly value="<?php echo $salc->pay_type;?>">
        </div>
      </div>
    </div>
    <?php if ($salc->pay_type=="EMI") { ?>
      <div class="col-lg-12" id="tblemi" style="margin-top: 10px;overflow-y:scroll;">
      <div class="form-group" id="tableresult">
        <table class="table table-bordered table-condensed table-striped">
          <thead>
            <tr style="background-color:#00CC99; color:#FFF"><td class="text-center" colspan="10"> EMI </td></tr>
            <tr>
              <th class="text-center">Sl No</th>
              <th class="text-center">EMI Date</th>
              <th class="text-center">Amount</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $result = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan` WHERE `payent_id`='$peid'");
            $i=1;
            while($fetch=mysqli_fetch_object($result))
            {
            ?>
            <tr>
              <td class="text-center"><?php echo $i; ?></td>
              <td class="text-center"><?php echo $fetch->emi_dt; ?></td>
              <td class="text-center"><?php echo $fetch->emi_amt; ?></td>
              </tr>
            <?php $i++; } ?>
            <tr>
              <td style="color:blue;" align="center" colspan="1">
              <label for="ltr_ctg_nm">Other :</label>
              </td>

              <td style="color:blue;" align="center" colspan="1">
              <input type="text" class="form-control persum" name="other_amt_emi" id="other_amt_emi"  value="<?php echo $othr->subtypenm;?>" readonly placeholder="Charges">
              </td>
              <td style="color:blue;" align="center">
              <input type="text" class="form-control persum" name="other_amt_emi" id="other_amt_emi"  value="<?php echo $salc->othr_amt;?>" readonly placeholder="Charges">
              </td>
            </tr>
            <tr>
              <td style="color:blue;" align="center" colspan="1">
                <label for="ltr_ctg_nm">Total :</label>
              </td>
              <td style="color:blue;" align="center">
                <input type="text" class="form-control persum" name="other_amt" id="other_amt"  value="<?php echo $salc->tot_amt;?>" readonly placeholder="Charges">
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <?php }elseif ($salc->pay_type=="Cash") { ?>
      <div class="col-lg-12" style="margin-top: 10px;" id="tblcash">
      <div class="form-group">
        <table class="table table-bordered table-condensed table-striped">
          <tbody>
            <tr>
              <td style="color:blue;" align="center" colspan="1">
                <label for="ltr_ctg_nm">Amount :</label>
              </td>
              <td style="color:blue;" align="center">
                <input type="text" class="form-control" name="cashamt" id="cashamt" readonly value="<?php echo $salc->cash_amt;?>">
              </td>
            </tr>
            <tr>
              <td style="color:blue;" align="center" colspan="1">
                <label for="ltr_ctg_nm">Other :</label>
              </td>
              <td style="color:blue;" align="center" colspan="2">
                <input type="text" class="form-control persum" name="other_amt_emi" id="other_amt_emi"  value="<?php echo $othr->subtypenm;?>" readonly placeholder="Charges">
              </td>
              <td style="color:blue;" align="center">
                <input type="text" class="form-control persum" name="other_amt_cash" id="other_amt_cash"  value="<?php echo $salc->othr_amt;?>" readonly placeholder="Charges">
              </td>
            </tr>
            <tr>
              <td style="color:blue;" align="center" colspan="1">
                <label for="ltr_ctg_nm">Total :</label>
              </td>
              <td style="color:blue;" align="center">
                <input type="text" class="form-control persum" name="other_amt" id="other_amt"  value="<?php echo $salc->tot_amt;?>" readonly placeholder="Charges">
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
   <?php }elseif ($salc->pay_type=="Others") { ?>
    <div class="col-lg-12" style="margin-top: 10px;" id="tblothr">
      <div class="form-group">
        <table class="table table-bordered table-condensed table-striped">
          <tbody>
            <tr>
              <td style="color:blue;" align="center" colspan="1">
                <label for="ltr_ctg_nm">Other :</label>
              </td>
              <td style="color:blue;" align="center" colspan="2">
                <input type="text" class="form-control persum" name="other_amt_emi" id="other_amt_emi"  value="<?php echo $othr->subtypenm;?>" readonly placeholder="Charges">
              </td>
              <td style="color:blue;" align="center">
                <input type="text" class="form-control persum" name="other_amt" id="other_amt"  value="<?php echo $salc->othr_amt;?>" readonly placeholder="Charges">
              </td>
            </tr>
            <tr>
              <td style="color:blue;" align="center" colspan="1">
                <label for="ltr_ctg_nm">Total :</label>
              </td>
              <td style="color:blue;" align="center">
                <input type="text" class="form-control persum" name="other_amt" id="other_amt"  value="<?php echo $salc->tot_amt;?>" readonly placeholder="Charges">
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
   <?php } ?>
</div>