<?php require_once('../auth.php'); ?>
<script type="text/javascript">
$(document).ready(function() {
    $('#tblemi').hide();
    $('#tblcash').hide();
    $('#tblothr').hide();
  });
</script>
<script type="text/javascript">
  $("#account_no").change(function(){
    var account_no = $("#account_no").val();
    if( account_no != '')
    {
      $.ajax(
      {
        url:"get_fin_ajax.php",
        data:{account_no:account_no},
        type:'POST',
        success:function(response)
        {
          var sd = $.trim(response);
          var str = sd;
          var acc=str.split("*");
          document.getElementById("instname").value = acc[0];
          document.getElementById("refno").value = acc[1];
        }
      });
    }else{
      document.getElementById("instname").value = '';
    }
  })
</script>
<script type="text/javascript">
  $(".getloan").change(function(){
    var account_no = $("#account_no").val();
    var typeid = $("#typeid").val();
    if (typeid =='EMI') {
      $('#tblcash').hide();
      $('#tblothr').hide();
    }else if (typeid =='Cash') {
      $('#tblcash').show();
      $('#tblemi').hide();
      $('#tblothr').hide();
    }else if (typeid =='Others') {
      $('#tblcash').hide();
      $('#tblemi').hide();
      $('#tblothr').show();
    }

    if( account_no != '' && typeid =='EMI')
    {
      $.ajax(
      {
        url:"get_loan_emi_record.php",
        data:{account_no:account_no},
        type:'POST',
        success:function(response)
        {
          $('#tblemi').show();
          var sd = $.trim(response);
          $('#tableresult').html(sd);
        }
      });
    }else{
      $('#tblemi').hide();
      document.getElementById("tableresult").value = '';
    }
  })
</script>
<script type="text/javascript">
  $(".cashsum").keyup(function(){   
    var totalsum= 0;
  $(".cashsum").each(function() 
  {
    totalsum += +$(this).val();
  });
  $("#total_amt_cash").val(totalsum);
});
  $(".othsum").keyup(function(){ 
    totalothsum = $(this).val();  
  $("#total_amt_oth").val(totalothsum);
});
</script>
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Loan Assignment</h4></center>
    <div class="col-lg-12">
      <div class="col-lg-3">
        <div class="form-group">
          <label for="loanid">Account No.</label>
          <select class="form-control getloan" name="account_no" id="account_no">
            <option value="">-- Select Acc No. --</option>
            <?php
            $tdatel= date('Y-m-d');
            if (isset($_GET['bimpid'])) {
              $loanres = mysqli_query($con, "SELECT * FROM `fin_loan_master` WHERE `status`='1' ORDER BY `id` DESC");
              $total_results = mysqli_num_rows($loanres);
              if($total_results>0)
              {
                while ($ftholoan = mysqli_fetch_object($loanres)) { 
                echo "<option value='".$ftholoan->loan_accntno ."'>".$ftholoan->loan_accntno."</option>";
                } 
              }else{
                echo "<option value=''>No Records Found</option>";
              }
            }
            ?>
          </select>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="form-group">
          <label for="instname">Loan Ref No.</label>
          <input type="text" class="form-control" name="refno" id="refno" readonly>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="form-group">
          <label for="instname">Institution Name</label>
          <input type="text" class="form-control" name="instname" id="instname" readonly>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="form-group">
          <label for="instname">Type</label>
          <select class="form-control getloan" name="typeid" id="typeid">
            <option value="">-- Select --</option>
            <option value="EMI">EMI</option>
            <option value="Cash">Cash</option>
            <option value="Others">Others</option>
          </select>
        </div>
      </div>
    </div>
    <div class="col-lg-12" id="tblemi" style="margin-top: 10px;">
      <div class="form-group" id="tableresult">
        
      </div>
    </div>
    <div class="col-lg-12" style="margin-top: 10px;" id="tblcash">
      <div class="form-group">
        <table class="table table-bordered table-condensed table-striped">
          <tbody>
            <tr>
              <td style="color:blue;" align="center" colspan="1">
                <label for="ltr_ctg_nm">Amount :</label>
              </td>
              <td style="color:blue;" align="center">
                <input type="text" class="form-control cashsum" name="cashamt" id="cashamt">
              </td>
            </tr>
            <tr>
              <td style="color:blue;" align="center" colspan="1">
                <label for="ltr_ctg_nm">Other :</label>
              </td>
              <td style="color:blue;" align="center" colspan="2">
                <select class="form-control" name="other_crg_cash" id="other_crg_cash">
                <option value="">-- Select --</option>
                <?php
                $getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith`!='Indivisual' AND `lnkwith`!=''");

                while ($fthhd = mysqli_fetch_object($getheadqr)) {
                echo "<option value='".$fthhd->id."'>".$fthhd->subtypenm."</option>";
                }
                ?>
                </select>
              </td>
              <td style="color:blue;" align="center">
                <input type="text" class="form-control cashsum" name="other_amt_cash" id="other_amt_cash"  value="" placeholder="Charges">
              </td>
            </tr>
            <tr>
              <td style="color:blue;" align="center" colspan="1">
                  <label for="ltr_ctg_nm">Total :</label>
                </td>
                <td style="color:blue;" align="center">
                  <input type="text" class="form-control" name="total_amt_cash" id="total_amt_cash" value="" placeholder="Total">
                </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="col-lg-12" style="margin-top: 10px;" id="tblothr">
      <div class="form-group">
        <table class="table table-bordered table-condensed table-striped">
          <tbody>
            <tr>
              <td style="color:blue;" align="center" colspan="1">
                <label for="ltr_ctg_nm">Other :</label>
              </td>
              <td style="color:blue;" align="center" colspan="2">
                <select class="form-control" name="other_crg" id="other_crg">
                <option value="">-- Select --</option>
                <?php
                $getheadqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith`!='Indivisual' AND `lnkwith`!=''");

                while ($fthhd = mysqli_fetch_object($getheadqr)) {
                echo "<option value='".$fthhd->id."'>".$fthhd->subtypenm."</option>";
                }
                ?>
                </select>
              </td>
              <td style="color:blue;" align="center">
                <input type="text" class="form-control othsum" name="other_amt" id="other_amt"  value="" placeholder="Charges">
              </td>
            </tr>
            <tr>
              <td style="color:blue;" align="center" colspan="1">
                  <label for="ltr_ctg_nm">Total :</label>
                </td>
                <td style="color:blue;" align="center">
                  <input type="text" class="form-control" name="total_amt_oth" id="total_amt_oth" value="" placeholder="Total">
                </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>  
</div>