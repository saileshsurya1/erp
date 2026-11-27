
<label for="godown">Transaction With</label>
<select name="transac_with" class="form-control select2">
<?php 

  require_once('../../config.php'); 

  echo'<option value="">Select Transaction With</option>';

  if($_GET['q'] == "Godown"){
    $qryorg = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' ");
    while ($rorg = mysqli_fetch_object($qryorg)) { 
      echo "<option value='". $rorg->id."'>" . $rorg->inventory_name."</option>";
    }
  }
  if($_GET['q'] == "Vendor"){
    $qryorg = mysqli_query($con,"SELECT * FROM prj_vendor WHERE status = '1' ");
    while ($rorg = mysqli_fetch_object($qryorg)) { 
      echo "<option value='". $rorg->id."'>" . $rorg->vendor_name."</option>";
    }
  }
  if($_GET['q'] == "Supplier"){
    $qryorg = mysqli_query($con,"SELECT * FROM prj_supplier WHERE status = '1' ");
    while ($rorg = mysqli_fetch_object($qryorg)) { 
      echo "<option value='". $rorg->id."'>" . $rorg->supplier_name."</option>";
    }
  }
  if($_GET['q'] == "NA"){
    echo "<option value='NA'>NA</option>";
  }

?>
</select>
<script type="text/javascript">

   $(function(){    

    $('.select2').select2();

      });

</script>
