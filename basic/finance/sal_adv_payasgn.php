<?php require_once('../auth.php'); ?>
<script type="text/javascript">
  $(document).ready(function(){
    $(document).on('change', '#benif_acc', function(){
      var benif_acc = $(this).val();
        if (benif_acc != "") {
          $.ajax({
            url:"get_fin_ajax.php",
            data:{benif_acc_sa:benif_acc},
            type:'GET',
            success:function(response) {
              var resp = $.trim(response);
              document.getElementById("esa_id").value = resp;
              $("#esa_id").html(resp);
            }
          });
        }
        else {
          $("#esa_id").val("<option value='0'>No Result Found</option>");
        }
    });
  });
</script>
<div class="row" style="margin-top: 20px;">
	<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Salary Advance</h4></center>
  <div class="col-lg-12">
    <div class="col-lg-4">
      <div class="form-group">
        <label for="org_id">Benificiary A/c</label>
        <select class="form-control" name="benif_acc" id="benif_acc">
          <option value="">-- Select Benificiary A/c --</option>
          <?php
            $eq = "SELECT * FROM `mstr_emp`  order by `fullname` ASC";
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
        <label for="org_id">ESA ID</label>
        <select class="form-control" name="esa_id" id="esa_id">
           
        </select>
      </div>
    </div>
    <div class="col-lg-4">
      <label for="type">Remarks</label>
      <textarea class="form-control" name="sa_remarks" id="sa_remarks"></textarea>
    </div>
  </div>
  <div class="col-lg-12" id="rent_bind">
  </div>        
</div>