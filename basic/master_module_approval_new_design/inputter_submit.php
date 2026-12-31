<?php
require_once('../config.php');
require_once('../auth.php');
error_reporting(0);

?>

<?php
  if(isset($_POST['module'])){
    // $addEmpValues = $_POST['add_emp'];
    // $editEmpValues = $_POST['edit_emp'];
    // $viewEmpValues = $_POST['view_emp'];
    // $dwnldEmpValues = $_POST['dwnld_emp'];
    // $allValues = array_merge($addEmpValues, $editEmpValues, $viewEmpValues, $dwnldEmpValues);   // Merge all the submitted values into a single array
    // $uniqueValues = array_unique($allValues);                                                  // Remove duplicate values from the merged array
    // if (count($uniqueValues) === count($allValues)) {                                        // Check if the number of unique values is the same as the original array

      $module = $_POST['module'];
      $sub_module = $_POST['sub_module'];
      if ($_POST['4s_sub_module'] != '' && $_POST['3s_sub_module'] != '' && $_POST['s_sub_module'] != '' && $_POST['sub_module'] != '' && $_POST['module'] !='' ) {
        $menu_id = $_POST['4s_sub_module'];
        $main_parent_id = $_POST['module'];
        $parent_module_id = $_POST['3s_sub_module'];
      }else if ($_POST['4s_sub_module'] == '' && $_POST['3s_sub_module'] != '' && $_POST['s_sub_module'] != '' && $_POST['sub_module'] != '' && $_POST['module'] !=''){
        $menu_id = $_POST['3s_sub_module'];
        $main_parent_id = $_POST['module'];
        $parent_module_id = $_POST['s_sub_module'];
      }else if ($_POST['4s_sub_module'] == '' && $_POST['3s_sub_module'] != '' && $_POST['s_sub_module'] != '' && $_POST['sub_module'] != '' && $_POST['module'] !=''){
        $menu_id = $_POST['3s_sub_module'];
        $main_parent_id = $_POST['module'];
        $parent_module_id = $_POST['s_sub_module'];
      }else if ($_POST['4s_sub_module'] == '' && $_POST['3s_sub_module'] == '' && $_POST['s_sub_module'] != '' && $_POST['sub_module'] != '' && $_POST['module'] !=''){
        $menu_id = $_POST['s_sub_module'];
        $main_parent_id = $_POST['module'];
        $parent_module_id = $_POST['sub_module'];
      }else if ($_POST['4s_sub_module'] == '' && $_POST['3s_sub_module'] == '' && $_POST['s_sub_module'] == '' && $_POST['sub_module'] != '' && $_POST['module'] !='') {
        $menu_id = $_POST['sub_module'];
        $main_parent_id = $_POST['module'];
        $parent_module_id = $_POST['module'];
      }

      $created_by = $_SESSION['ERP_SESS_ID'];
      $created_on = date('Y-m-d H:i:s');

      $resultsr = mysqli_query($con, "SELECT * FROM module_inputter_matrix WHERE main_menu_id='$main_parent_id' AND menu_id = '$menu_id'");
      if ((mysqli_num_rows($resultsr)) > 0) {
        echo "This Module And Menu alredy Exist..!";
      }else{
        $query = mysqli_query($con,"INSERT INTO module_inputter_matrix (main_menu_id,parent_menu_id,menu_id,created_by, created_on, status) VALUES ('$main_parent_id','$parent_module_id','$menu_id','$created_by','$created_on','1')");
        
        $parent_id = $con->insert_id;

        if($query){
          $label = $_POST['label'];
          $elabel = $_POST['e_label'];
          $vlabel = $_POST['v_label'];
          $dlabel = $_POST['d_label'];

          //Ad
            $cntadd = count($_POST['add_cat']);
            for ($j=0; $j < $cntadd; $j++) {
              $category = $_POST['add_cat'][$j];
              $hidden_id = $_POST['get_hid'][$j];

              $department = $_POST['add_dept'][$j];
              $emp_type = $_POST['add_emp_type'][$j];
              if($emp_type == 'Office'){
                $category_type = '1';
              }else if ($emp_type == 'Site'){
                $category_type = '2';
              }else{
                $category_type = $department;
              }
              if($department!="" OR  $emp_type!=""){
                $insemp_dtls = mysqli_query($con, "INSERT INTO module_inputter_matrix_details(parent_id, label,category,category_type,status,created_by,created_on) VALUES ('$parent_id','$label','$category','$category_type','1','$created_by','$created_on')");
                $dtls_instid = $con->insert_id;

                if($insemp_dtls){
                  $emptest = $j+1;
                  $assign_emp = 'add_emp'.$emptest;         //echo $assign_emp;
                  $cntadddtl = count($_POST[$assign_emp]); //echo $cntempdtl;
                  if(in_array("all",$_POST[$assign_emp])){
                    $emp_all=1;
                    $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`,`emp_all`,`status`) VALUES ('$parent_id','$dtls_instid', '$emp_all', '1')");
                  }else{
                  for ($k=0; $k < $cntadddtl; $k++) {
                    $empnm = $_POST[$assign_emp][$k];
      
                    if($empnm!="all"){
                    $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`, `emp_id`, `status`) VALUES ('$parent_id','$dtls_instid', '$empnm', '1')");
                    }
                  }
                }
                } else{ }
              }
            }

          //Ed
            $cntedit = count($_POST['edit_cat']);  
            for ($j=0; $j < $cntedit; $j++) {
              $category = $_POST['edit_cat'][$j];
              $hidden_id = $_POST['edit_hid'][$j];

              $department = $_POST['edit_dept'][$j];
              $emp_type = $_POST['edit_emp_type'][$j];
              if($emp_type == 'Office'){
                $category_type = '1';
              }else if ($emp_type == 'Site'){
                $category_type = '2';
              }else{
                $category_type = $department;
              }

              if($department!="" OR  $emp_type!=""){
              $insemp_dtls = mysqli_query($con, "INSERT INTO module_inputter_matrix_details(parent_id, label,category,category_type,status,created_by,created_on) VALUES ('$parent_id','$elabel','$category','$category_type','1','$created_by','$created_on')");
              $dtls_instid = $con->insert_id;

              if($insemp_dtls){
                $emptest = $j+1;
                $assign_emp = 'edit_emp'.$emptest;         //echo $assign_emp;
                $cnteditdtl = count($_POST[$assign_emp]); //echo $cntempdtl;
                if(in_array("all",$_POST[$assign_emp])){
                  $emp_all=1;
                  $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`,`emp_all`,`status`) VALUES ('$parent_id','$dtls_instid', '$emp_all', '1')");
                }else{
                for ($k=0; $k < $cnteditdtl; $k++) {
                  $empnm = $_POST[$assign_emp][$k];
                  if($empnm!="all"){
                  $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`, `emp_id`, `status`) VALUES ('$parent_id','$dtls_instid', '$empnm', '1')");
                  }else{
                  $emp_all=1;
                  $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`, `emp_id`,`emp_all`,`status`) VALUES ('$parent_id','$dtls_instid', '$empnm', '$emp_all', '1')");
                  }
                }
              }
              } else{ }
            }
            }

          //Vw
            $cntview = count($_POST['view_cat']);
            for ($j=0; $j < $cntview; $j++) {
              $category = $_POST['view_cat'][$j];
              $hidden_id = $_POST['view_hid'][$j];

              $department = $_POST['view_dept'][$j];
              $emp_type = $_POST['view_emp_type'][$j];
              if($emp_type == 'Office'){
                $category_type = '1';
              }else if ($emp_type == 'Site'){
                $category_type = '2';
              }else{
                $category_type = $department;
              }
              if($department!="" OR  $emp_type!=""){
              $insemp_dtls = mysqli_query($con, "INSERT INTO module_inputter_matrix_details(parent_id, label,category,category_type,status,created_by,created_on) VALUES ('$parent_id','$vlabel','$category','$category_type','1','$created_by','$created_on')");
              $dtls_instid = $con->insert_id;

              if($insemp_dtls){
                $emptest = $j+1;
                $assign_emp = 'view_emp'.$emptest;         //echo $assign_emp;
                $cntviewdtl = count($_POST[$assign_emp]); //echo $cntempdtl;
                if(in_array("all",$_POST[$assign_emp])){
                  $emp_all=1;
                  $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`,`emp_all`,`status`) VALUES ('$parent_id','$dtls_instid', '$emp_all', '1')");
                }else{
                for ($k=0; $k < $cntviewdtl; $k++) {
                  $empnm = $_POST[$assign_emp][$k];
                  if($empnm!="all"){
                  $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`, `emp_id`, `status`) VALUES ('$parent_id','$dtls_instid', '$empnm', '1')");
                  }
                  }
                }
              } else{ }
            }
            }

          //Dw
            $cntdwnld = count($_POST['dwnld_cat']);
            for ($j=0; $j < $cntdwnld; $j++) {
              $category = $_POST['dwnld_cat'][$j];
              $hidden_id = $_POST['dwnld_hid'][$j];

              $department = $_POST['dwnld_dept'][$j];
              $emp_type = $_POST['dwnld_emp_type'][$j];
              if($emp_type == 'Office'){
                $category_type = '1';
              }else if ($emp_type == 'Site'){
                $category_type = '2';
              }else{
                $category_type = $department;
              }
              if($department!="" OR  $emp_type!=""){
              $insemp_dtls = mysqli_query($con, "INSERT INTO module_inputter_matrix_details(parent_id, label,category,category_type,status,created_by,created_on) VALUES ('$parent_id','$dlabel','$category','$category_type','1','$created_by','$created_on')");
              $dtls_instid = $con->insert_id;

              if($insemp_dtls){
                $emptest = $j+1;
                $assign_emp = 'dwnld_emp'.$emptest;         //echo $assign_emp;
                $cntdwnlddtl = count($_POST[$assign_emp]); //echo $cntempdtl;
                if(in_array("all",$_POST[$assign_emp])){
                  $emp_all=1;
                  $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`,`emp_all`,`status`) VALUES ('$parent_id','$dtls_instid', '$emp_all', '1')");
                }else{
                for ($k=0; $k < $cntdwnlddtl; $k++) {
                  $empnm = $_POST[$assign_emp][$k];
                  if($empnm!="all"){
                  $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`, `emp_id`, `status`) VALUES ('$parent_id','$dtls_instid', '$empnm', '1')");
                  }
                  }
                }
              } else{ }
            }
            }
        }
        echo "Success";
      }
    // } else {    // if Duplicate values were found

    //   $errorMessage = "Duplicate Inputter in Array";
    //   $redirectURL = "inputter_matrix_form.php?id=" . $main_parent_id . "&error=" . urlencode($errorMessage);
    //   echo "<script>
    //           alert('Duplicate Inputter in Array');
    //           document.location.href = '" . $redirectURL . "';
    //         </script>";
    //   exit();
    // }
  }
?>
