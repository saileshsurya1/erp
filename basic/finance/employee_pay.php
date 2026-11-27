<?php include("../config.php"); ?>

<?php
  if(isset($_GET['bimpid']) && isset($_GET['peid'])) // Fetch query 
  {
    $bimpid = $_GET['bimpid'];
    $peid = $_GET['peid'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `id`='$peid'");
    $row = mysqli_fetch_object($fetch);

    if ($row->trnscto == 'Employee') {
      $peuc = $row->unique_code;
      $fthemps = mysqli_query($con, "SELECT * FROM `fin_payment_entry_employee` WHERE `unq_code`='$peuc'");
      $empspe = mysqli_fetch_object($fthemps);
    }
  }
?>

<!-- Start of Scripts -->
  <!-- Form Validation -->
  <script type="text/javascript">
  	$(document).ready(function(){
        	
      $("#paysbmt").click(function(){
        	
        var empnm = $("#empnm").val();

        // Checking for Blank Fields.
        var numbers = /^[0-9]+\.?[0-9]*$/;

        if(empnm =='') {
          $('#empnm').css("border","2px solid #ec1313");
          alert("Select Employee Name");
          $('#empnm').focus();
          return false;
        }

        else {
        	return true;
        }
      });
    });
  </script>
  <!-- End of Form Validation -->

  <!-- Get Employee Code As Per Employee Selection -->
  <script type="text/javascript">
    $(document).ready(function(){
      $("#empnm").change(function(){
        var emid = $(this).val();
        if (emid != "") {
          $.ajax({
            url:"get_empcode.php",
            data:{empnm:emid},
            type:'POST',
            success:function(response) {
              var rslt = $.trim(response);
              document.getElementById("empcode").value = rslt;
            }
          });
        }
      });
    });
  </script>
  <!-- End of Get Employee Code As Per Employee Selection -->
<!-- End of Scripts -->

<div class="row" style="margin-top: 65px;">
	<center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Employee Payment Details</h4></center>
	<div class="col-lg-12">
    <input type="hidden" name="un_cd" id="un_cd" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { echo $row->unique_code; } ?>" readonly>
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
			<div class="form-group">
        <label for="empnm">Employee Name</label>
        <select class="form-control" name="empnm" id="empnm">
          <?php
            if (isset($_GET['bimpid']) && isset($_GET['peid'])) {
              $empid = $empspe->empnm;
              $gtempnm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empid'");
              $fthempnm = mysqli_fetch_object($gtempnm);

              echo "<option value='".$fthempnm->id."'>".$fthempnm->fullname."</option>";
            }
          ?>
        	<option value="">--- Employee Name ---</option>
        	<?php
        		$empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
        		while ($fthemp = mysqli_fetch_object($empqr)) {
        			echo "<option value='".$fthemp->id."'>".$fthemp->fullname."</option>";
        		}
        	?>
        </select>
      </div>
		</div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
      <div class="form-group">
        <label for="empcode">Employee Code</label>
        <input type="text" class="form-control" name="empcode" id="empcode" placeholder="Unique Employee Code" value="<?php if (isset($_GET['bimpid']) && isset($_GET['peid'])) { if ($empspe->empcode != 0) {echo $empspe->empcode;} else { echo "Employee Code Not Found"; } } ?>" readonly>
      </div>
    </div>
	</div>
</div>