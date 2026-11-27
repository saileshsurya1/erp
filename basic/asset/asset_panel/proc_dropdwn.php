<?php 
    require_once('../../auth.php'); 
    require_once('../../config.php');

    if(isset($_POST['getSelect'])) {
        //print_r($_POST);
       if($_POST['select_search'] == '1') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT aset_pr_no FROM aset_pr ORDER BY id ASC";
            $fetdptqry = mysqli_query($con, $dptqry);
            while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->aset_pr_no . '">' . $getdptj->aset_pr_no . '</option>';
       }
    }else if($_POST['select_search'] == '9') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT x.*,y.id as yid,y.fullname FROM aset_pr x,mstr_emp y WHERE x.req_by=y.id GROUP BY y.fullname";

           $fetdptqry = mysqli_query($con, $dptqry);
           while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->yid . '">' . $getdptj->fullname . '</option>';
       }
    }else if($_POST['select_search'] == '10') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT x.*,x.id as xid,y.id as yid,y.fullname FROM aset_pr_to x, mstr_emp y WHERE x.req_for = y.id GROUP BY y.fullname";

           $fetdptqry = mysqli_query($con, $dptqry);
           while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->yid . '">' . $getdptj->fullname . '</option>';
       }
    }else if($_POST['select_search'] == '3') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT x.*,y.id as yid,y.name,y.prj_matid FROM aset_pr_detail x,aset_item_creation y WHERE x.aset_name=y.id GROUP BY y.name";
           $fetdptqry = mysqli_query($con, $dptqry);
           while ($getdptj = mysqli_fetch_object($fetdptqry)) {
               echo '<option value="' . $getdptj->name . '">' . $getdptj->name . '</option>';
       }
    }else if($_POST['select_search'] == '8') {
         echo "<option value=''>---select---</option>";
            $dptqry = "SELECT x.*,y.id as yid,y.pname FROM aset_pr x,prj_project y WHERE x.project=y.id GROUP BY y.pname";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->yid . '">' . $getdptj->pname . '</option>';
       }
    }else if($_POST['select_search'] == '7') {
         echo "<option value=''>---select---</option>";
        $dptqry = "SELECT godown FROM aset_pr GROUP BY godown DESC ORDER BY id ASC";
       $fetdptqry = mysqli_query($con, $dptqry);
       while ($getdptj = mysqli_fetch_object($fetdptqry)) {
           echo '<option value="' . $getdptj->godown . '">' . $getdptj->godown . '</option>';
       }
    }else if($_POST['select_search'] == '2') {
        echo "<option value=''>---select---</option>
            <option value='2'>Pending</option>
            <option value='1'>Approved</option>
            <option value='3'>Recheck</option>
            <option value='6'>Cancel</option>";
    }
}
?>