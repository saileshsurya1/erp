<?php 
    require_once('../../auth.php'); 
    require_once('../../config.php');

    if(isset($_POST['getSelect'])) {
        //print_r($_POST);
       if($_POST['select_search'] == '1') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT auto_serial FROM aset_stock_entry ORDER BY auto_serial ASC";
            $fetdptqry = mysqli_query($con, $dptqry);
            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->auto_serial . '">' . $getdptj->auto_serial . '</option>';
       }
    }else if($_POST['select_search'] == '2') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT z.serial_no FROM aset_stock_entry z GROUP BY serial_no ASC";
           $fetdptqry = mysqli_query($con, $dptqry);
           while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->serial_no . '">' . $getdptj->serial_no . '</option>';
       }
    }else if($_POST['select_search'] == '3') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT z.description FROM aset_stock_entry z GROUP BY description ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->description . '">' . $getdptj->description . '</option>';
       }
    }else if($_POST['select_search'] == '13') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT z.aset_category FROM aset_stock_entry z GROUP BY aset_category ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->aset_category . '">' . $getdptj->aset_category . '</option>';
       }
    }else if($_POST['select_search'] == '14') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT z.aset_subcatagory FROM aset_stock_entry z GROUP BY aset_subcatagory ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->aset_subcatagory . '">' . $getdptj->aset_subcatagory . '</option>';
       }
    }else if($_POST['select_search'] == '5') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT z.supplier FROM aset_stock_entry z GROUP BY supplier ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->supplier . '">' . $getdptj->supplier . '</option>';
       }
    }else if($_POST['select_search'] == '6') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT z.inv_no FROM aset_stock_entry z GROUP BY inv_no ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->inv_no . '">' . $getdptj->inv_no . '</option>';
       }
    }else if($_POST['select_search'] == '7') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT z.qty FROM aset_stock_entry z GROUP BY qty ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->qty . '">' . $getdptj->qty . '</option>';
       }
    }else if($_POST['select_search'] == '11') {
        $spname = mysqli_real_escape_string($con,$_POST['spname']);
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT x.*, y.* FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = y.id AND y.name LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY y.name";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->name . '">' . $getdptj->name . '</option>';
       }
    }else if($_POST['select_search'] == '8') {
        $spname = mysqli_real_escape_string($con,$_POST['spname']);
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT x.*, x.id as xid, y.*, y.id as id FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.project_site LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->project_site . '">' . $getdptj->project_site . '</option>';
       }
    }else if($_POST['select_search'] == '9') {
        $spname = mysqli_real_escape_string($con,$_POST['spname']);
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT x.*, y.* FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.fullname LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->fullname . '">' . $getdptj->fullname . '</option>';
       }
    }else if($_POST['select_search'] == '12') {
         echo "<option value=''>---select---</option>
         <option value='1'> assigned</option>
        <option value='2'> Not assigned</option>";
        
    }else if($_POST['select_search'] == '16') {
        echo "<option value=''>---select---</option>
            <option value='2'>Pending</option>
            <option value='1'>Approved</option>
            <option value='3'>Recheck</option>
            <option value='6'>Cancel</option>";
    }
}
?>