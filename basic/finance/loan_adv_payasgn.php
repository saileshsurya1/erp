<?php require_once('../auth.php'); ?>
<script type="text/javascript">
  $(document).ready(function(){
    $(document).on('change', '#benif_acc', function(){
      var benif_acc_la = $(this).val();
        if (benif_acc_la != "") {
          $.ajax({
            url:"get_fin_ajax.php",
            data:{benif_acc_la:benif_acc_la},
            type:'GET',
            success:function(response) {
              var resp = $.trim(response);
              document.getElementById("loan_id").value = resp;
              $("#loan_id").html(resp);
            }
          });
        }
        else {
          $("#loan_id").val("<option value=''>No Result Found</option>");
        }
    });
  });
</script>
<div class="row" style="margin-top: 20px;">
  <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Loan Advance</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Benificiary A/c</label>
        <select class="form-control" name="benif_acc" id="benif_acc">
          <option value="">-- Select Benificiary A/c --</option>
          <?php
            $eq = "SELECT * FROM `mstr_emp` order by `fullname` ASC";
            $efq=mysqli_query($con,$eq); 

            while ($egq = mysqli_fetch_object($efq))
            { 
              echo '<option value="'. $egq->id . '">' . $egq->fullname .'</option>';
            }
          ?>
        </select>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Loan ID</label>
        <select class="form-control" name="loan_id" id="loan_id">
        </select>
      </div>
    </div>
    <div class="col-lg-4">
      <label for="type">Remarks</label>
      <textarea class="form-control" name="la_remarks" id="la_remarks"></textarea>
    </div>
  </div>
  <div class="col-lg-12" id="rent_bind">
  </div>        
</div>