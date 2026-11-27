<?php
 require_once('../../auth.php');
 require_once('../../config.php');

if ((isset($_POST['prj_id'])) && (!empty($_POST['prj_id']))) {

    $prj_id = mysqli_real_escape_string($con, $_POST['prj_id']);
    $prj_qry = "SELECT * FROM `prj_project` WHERE `id`='".$prj_id."'";
    $prj_qry_result = mysqli_query($con, $prj_qry);
    while ($row = mysqli_fetch_assoc($prj_qry_result)) {
      $prj_type = $row['ptype'];
      $prj_org = $row['ptype_org'];
  }
    if($prj_type == 'Corporate'){
      $subprj_query = "SELECT * FROM `prj_organisation` WHERE status ='1' ";
    }
    else{
     // $subprj_query = "SELECT * FROM `prj_organisation` WHERE `id` ='$prj_org' ";
      
      $subprj_query = "SELECT * FROM `prj_organisation` WHERE status ='1' ";
    }
    $subprj_result = mysqli_query($con, $subprj_query);
    $options = '<option value="" selected>--Select Organisation--</option>';
    while ($row = mysqli_fetch_assoc($subprj_result)) {
        $options .= '<option value="' . $row["id"] . '">' . $row["organisation"] . '</option>';
    }

    echo $options;
}else{
    $subprj_query = "SELECT * FROM `prj_organisation` WHERE status ='1' ";
    $subprj_result = mysqli_query($con, $subprj_query);

    $options = '<option value="" selected>--Select Organisation--</option>';
    while ($row = mysqli_fetch_assoc($subprj_result)) {
        $options .= '<option value="' . $row["id"] . '">' . $row["organisation"] . '</option>';
    }

    echo $options;
}
?>