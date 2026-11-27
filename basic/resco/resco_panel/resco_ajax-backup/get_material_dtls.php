<?php
  require_once('../../../config.php');
?>  
    <?php
      if(isset($_GET['mat_name_id']))
      {
        $id = $_GET['mat_name_id'];
        $query = mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id` = '$id' AND status='1'");
        $fetch_material = mysqli_fetch_object($query);
        $uom_name = $fetch_material->uom;
        $hsn_code_nm = $fetch_material->hsn_code;

        echo $uom_name."#".$hsn_code_nm;
      }
    ?>
    <?php
    // if(isset($_POST['material_id'])){

    //   $material_id = $_POST['material_id'];
    //   $arrayName = array();
      
    //   $query = mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id` = '$material_id' AND status='1'");
    //   if(mysqli_num_rows($query) > 0){
    //     while($fetch_material = mysqli_fetch_object($query)){
    //       $arrayName['uom'] = $fetch_material->uom;
    //       $arrayName['hsn_code'] = $fetch_material->hsn_code;

    //     }
    //   }
    //   echo json_encode($arrayName);
    // }

    // if(isset($_POST['pid']))
    // {
    //   $id = $_POST['pid'];
    //   $query = mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id` = '$id' AND status='1'");
    //  $fetch_material = mysqli_fetch_object($query);
    //  echo $fetch_material->uom;

    // }

    ?>
    