<?php include("../config.php"); ?>

<?php
  if(isset($_POST['ponum'])) { 
    $po_nm = $_POST['ponum'];
    $pr_qry = mysqli_query($con,"SELECT DISTINCT(x.`pr_no`)as pr FROM `prj_quote_material_vitual_table` x,`prj_po_order` y WHERE x.`unique_id`=y.`unique_id` AND y.`po_no`='$po_nm' ");

    if (mysqli_num_rows($pr_qry) > 0) {
      echo "<option value=''>--- Pick A PR ---</option>";
      while($pr_ftch= mysqli_fetch_object($pr_qry)) {
        echo "<option value='".$pr_ftch->pr."'>".$pr_ftch->pr."</option>";
      }
    }
  }
?>