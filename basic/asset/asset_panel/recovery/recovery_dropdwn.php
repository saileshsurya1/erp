<?php 
    require_once('../../../auth.php'); 
    require_once('../../../config.php');

    if(isset($_POST['getSelect'])) {
        //print_r($_POST);
       if($_POST['select_search'] == '1') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT auto_serial FROM aset_stock_entry ORDER BY auto_serial ASC";
            $fetdptqry = mysqli_query($con, $dptqry);
            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->auto_serial . '">' . $getdptj->auto_serial . '</option>';
       }
    }else if($_POST['select_search'] == '3') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT z.location FROM aset_recovery z GROUP BY location ASC";
           $fetdptqry = mysqli_query($con, $dptqry);
           while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->location . '">' . $getdptj->location . '</option>';
       }
    }else if($_POST['select_search'] == '4') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT z.description,z.id FROM aset_stock_entry z GROUP BY description ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->description . '">' . $getdptj->description . '</option>';
       }
    }else if($_POST['select_search'] == '5') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT z.fullname FROM mstr_emp z GROUP BY fullname ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->fullname . '">' . $getdptj->fullname . '</option>';
       }
    }else if($_POST['select_search'] == '6') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT z.quality FROM aset_recovery z GROUP BY quality ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->quality . '">' . $getdptj->quality . '</option>';
       }
    }else if($_POST['select_search'] == '7') {
         echo "<option value=''>---select---</option>";
         $dptqry = "SELECT z.reson FROM aset_recovery z GROUP BY reson ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->reson . '">' . $getdptj->reson . '</option>';
       }
    }else if($_POST['select_search'] == '8') {
        echo "<option value=''>---select---</option>
            <option value='2'>Pending</option>
            <option value='1'>Approved</option>
            <option value='3'>Recheck</option>
            <option value='6'>Cancel</option>";
    }
}

?>