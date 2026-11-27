<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
 <select  name="spname"  id="spname" class="form-control select2">
  <option value="1">-- Select Asset no-- </option>
       <?php
       $dptqry = "SELECT z.auto_serial FROM aset_stock_entry z GROUP BY auto_serial ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->auto_serial . '">' . $getdptj->auto_serial . '</option>';
       }
       ?>
       <option value="2">-- Select Asset-- </option>
       <?php
       $dptqry = "SELECT z.serial_no FROM aset_stock_entry z GROUP BY serial_no ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->serial_no . '">' . $getdptj->serial_no . '</option>';
       }
       ?>
       <option value="3">-- Select Asset-- </option>
       <?php
       $dptqry = "SELECT z.description FROM aset_stock_entry z GROUP BY description ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->description . '">' . $getdptj->description . '</option>';
       }
       ?>
       <option value="4">-- Select Asset-- </option>
       <?php
       $dptqry = "SELECT z.aset_category FROM aset_stock_entry z GROUP BY aset_category ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->aset_category . '">' . $getdptj->aset_category . '</option>';
       }
       ?>
       <option value="5">-- Select Asset-- </option>
       <?php
       $dptqry = "SELECT z.aset_subcatagory FROM aset_stock_entry z GROUP BY aset_subcatagory ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->aset_subcatagory . '">' . $getdptj->aset_category . '</option>';
       }
       ?>
       <option value="6">-- Select Asset-- </option>
       <?php
       $dptqry = "SELECT z.supplier FROM aset_stock_entry z GROUP BY supplier ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->supplier . '">' . $getdptj->supplier . '</option>';
       }
       ?>
       <option value="6">-- Select Asset-- </option>
       <?php
       $dptqry = "SELECT z.inv_no FROM aset_stock_entry z GROUP BY inv_no ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->inv_no . '">' . $getdptj->inv_no . '</option>';
       }
       ?>
</select>