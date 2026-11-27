<?php 
    require_once('../../../auth.php'); 
    require_once('../../../config.php');

    if(isset($_POST['getSelect'])) {
        //print_r($_POST);
       if($_POST['select_search'] == '1') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT auto_serial FROM aset_stock_entry ORDER BY id ASC";
            $fetdptqry = mysqli_query($con, $dptqry);
            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->auto_serial . '">' . $getdptj->auto_serial . '</option>';
       }
    }else if($_POST['select_search'] == '2') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT z.serial_no FROM aset_stock_entry z GROUP BY serial_no";
           $fetdptqry = mysqli_query($con, $dptqry);
           while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->serial_no . '">' . $getdptj->serial_no . '</option>';
       }
    }else if($_POST['select_search'] == '3') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT z.description FROM aset_stock_entry z GROUP BY description";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->description . '">' . $getdptj->description . '</option>';
       }
    }else if($_POST['select_search'] == '13') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT z.aset_category FROM aset_stock_entry z GROUP BY aset_category";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->aset_category . '">' . $getdptj->aset_category . '</option>';
       }
    }else if($_POST['select_search'] == '14') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT z.aset_subcatagory FROM aset_stock_entry z GROUP BY aset_subcatagory";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->aset_subcatagory . '">' . $getdptj->aset_subcatagory . '</option>';
       }
    }else if($_POST['select_search'] == '15') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT id,subtypenm FROM fin_grouping_subtype WHERE grptypnm = '1'";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->id . '">' . $getdptj->subtypenm . '</option>';
       }
    }else if($_POST['select_search'] == '16') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT organisation FROM prj_organisation";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->organisation . '">' . $getdptj->organisation . '</option>';
       }
    }else if($_POST['select_search'] == '5') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT z.supplier FROM aset_stock_entry z GROUP BY supplier";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->supplier . '">' . $getdptj->supplier . '</option>';
       }
    }else if($_POST['select_search'] == '6') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT z.inv_no FROM aset_stock_entry z GROUP BY inv_no";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->inv_no . '">' . $getdptj->inv_no . '</option>';
       }
    }else if($_POST['select_search'] == '7') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT z.qty FROM aset_stock_entry z GROUP BY qty";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->qty . '">' . $getdptj->qty . '</option>';
       }
    }else if($_POST['select_search'] == '11') {
        $spname = mysqli_real_escape_string($con,$_POST['spname']);
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT x.*,x.id as xid, y.* FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = y.id AND (x.asset_type = 'Admin' OR x.asset_type = 'User') GROUP BY y.name";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->name . '">' . $getdptj->name . '</option>';
       }
    }else if($_POST['select_search'] == '8') {
        $spname = mysqli_real_escape_string($con,$_POST['spname']);
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT x.*, x.id as xid, y.*, y.id as id FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.project_site LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY y.project_site";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->project_site . '">' . $getdptj->project_site . '</option>';
       }
    }else if($_POST['select_search'] == '9') {
        $spname = mysqli_real_escape_string($con,$_POST['spname']);
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT x.*, y.*,y.id as yid,y.assaign_to,z.id,z.fullname FROM aset_stock_entry  x, aset_stock_assaignment y,mstr_emp z WHERE x.auto_serial = y.asset_no AND x.asset_type = 'User' AND y.assaign_to=z.id GROUP BY z.fullname";

       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->assaign_to . '">' . $getdptj->fullname . '</option>';
       }
    }else if($_POST['select_search'] == '12') {
         echo "<option value=''>---select---</option>
         <option value='1'> Assigned</option>
        <option value='0'> Not assigned</option>";
        
    }else if($_POST['select_search'] == '17') {
        echo "<option value=''>---select---</option>
            <option value='0'>Pending</option>
            <option value='1'>Approved</option>
            <option value='3'>Recheck</option>
            <option value='6'>Cancel</option>";
    }

    //column dropdown for vehicle report
    else if($_POST['select_search'] == '21') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT aset_no FROM aset_vehicle_report GROUP BY aset_no ORDER BY aset_no ASC";
            $fetdptqry = mysqli_query($con, $dptqry);
            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->aset_no . '">' . $getdptj->aset_no . '</option>';
       }
    }else if($_POST['select_search'] == '22') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT vname FROM aset_vehicle_report GROUP BY vname ORDER BY vname DESC";
            $fetdptqry = mysqli_query($con, $dptqry);
            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->vname . '">' . $getdptj->vname . '</option>';
       }
    }else if($_POST['select_search'] == '23') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT location FROM aset_vehicle_report GROUP BY location ORDER BY location ASC";
            $fetdptqry = mysqli_query($con, $dptqry);
            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->location . '">' . $getdptj->location . '</option>';
       }
    }else if($_POST['select_search'] == '24') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT x. *,y.*,z.fullname  FROM aset_vehicle_report x,aset_stock_assaignment y, mstr_emp z  WHERE x.aset_no = y.asset_no AND x.updated_by = y.assaign_to AND y.assaign_to = z.id GROUP BY z.fullname ORDER BY y.id";
            $fetdptqry = mysqli_query($con, $dptqry);
            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->fullname . '">' . $getdptj->fullname . '</option>';
       }
    }
}
?>