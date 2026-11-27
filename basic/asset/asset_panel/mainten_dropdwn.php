<?php 
    require_once('../../auth.php'); 
    require_once('../../config.php');

    if(isset($_POST['getSelect'])) {
        //print_r($_POST);
       if($_POST['select_search'] == '2') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT asset_req_no FROM aset_req_details ORDER BY id ASC";
            $fetdptqry = mysqli_query($con, $dptqry);
            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->asset_req_no . '">' . $getdptj->asset_req_no . '</option>';
       }
    }else if($_POST['select_search'] == '3') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT x.*,x.id as xid,y.id as yid,y.fullname FROM aset_req_details x,mstr_emp y WHERE x.req_by=y.id GROUP BY y.fullname";

           $fetdptqry = mysqli_query($con, $dptqry);
           while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->fullname . '">' . $getdptj->fullname . '</option>';
       }
    }else if($_POST['select_search'] == '4') {
        echo "<option value=''>---select---</option>
            <option value='0'>Pending</option>
            <option value='1'>Approved</option>
            <option value='3'>Recheck</option>
            <option value='6'>Cancel</option>
            <option value='4'>Hold</option>";
    }
}
?>