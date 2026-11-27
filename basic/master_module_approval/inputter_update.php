<?php
require_once('../config.php');
require_once('../auth.php');
error_reporting(0);
?>
<?php
// echo "<pre>"; print_r($_POST);exit();
  // Remove
    if (isset($_POST['type'])) {
      $menuId = $_POST['menuId'];       //echo $menuId;
      $detailsId = $_POST['detailsId']; //echo $detailsId;
      $type = $_POST['type'];           //echo $type;
      $id = $_POST['id'];               //echo $id;
      $employee = "DELETE FROM `module_inputter_employee_details` WHERE main_parent_id = '$menuId' AND parent_id ='$id'"; 
      //echo $employee;
      $dlt_inputter_emp_dtls = mysqli_query($con, $employee);
      if (!$dlt_inputter_emp_dtls) {
        $error_message = mysqli_error($con);
        echo "msg: " . $error_message;
      }else{
        $message = "Inputter_Removed";
        echo "msg: " . $message;
      }
      $details = "DELETE FROM `module_inputter_matrix_details` WHERE parent_id = '$menuId' AND id = '$id'"; 
      //echo $details; 
      $dlt_inputter_dtls = mysqli_query($con, $details);
      if (!$dlt_inputter_dtls) {
        $error_message = mysqli_error($con);
        echo "msg: " . $error_message;
      }else{
        $message = "Inputter_Removed";
        echo "msg: " . $message;
      }
      // exit();
    }

  //Update
    if (isset($_POST['edit_inputter'])) {


        $main_parent_id = $_POST['edit_inputter'];
        $dlt_inputter_dtls = mysqli_query($con, "DELETE FROM `module_inputter_matrix_details` WHERE parent_id = '$main_parent_id'");//         
        $dlt_inputter_emp_dtls = mysqli_query($con, "DELETE FROM `module_inputter_employee_details` WHERE main_parent_id = '$main_parent_id'");    // Erase tables & recreate
      

        $created_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');
        $label = $_POST['label'];
        $elabel = $_POST['e_label'];
        $vlabel = $_POST['v_label'];
        $dlabel = $_POST['d_label'];
  
        $cntadd = count($_POST['add_cat']); 
        

        for ($j=0; $j < $cntadd; $j++) {
          $category_a = $_POST['add_cat'][$j];
          $add_cnt_no=$_POST['add_cnt_no'];
          $emptest=$add_cnt_no[$j];
          
          if($_POST['add_dept'][$j]!=""){
            $department = $_POST['add_dept'][$j];
          }
          if($_POST['add_emp_type'][$j]!=""){
            $department = $_POST['add_emp_type'][$j];
          }
          
          
            if($department == 'Office'){
            $category_type = '1';
            }else if ($department == 'Site'){
              $category_type = '2';
            }else{
              $category_type = $department;
            }
          
          
        //echo "INSERT INTO module_inputter_matrix_details(parent_id, label,category,category_type,status,created_by,created_on) VALUES ('$main_parent_id','$label','$category_a','$category_type','1','$created_by','$created_on')";
        if($category_a!=""){
          $insemp_dtls = mysqli_query($con, "INSERT INTO module_inputter_matrix_details(parent_id, label,category,category_type,status,created_by,created_on) VALUES ('$main_parent_id','$label','$category_a','$category_type','1','$created_by','$created_on')");
          $dtls_instid = $con->insert_id;
          if($insemp_dtls){
              
              $assign_emp = 'add_emp'.$emptest; 
              if(isset($_POST[$assign_emp])){
              $cntadddtl = count($_POST[$assign_emp]);
              if(in_array("all",$_POST[$assign_emp])){
                $emp_all=1;
                $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`,`emp_all`,`status`) VALUES ('$main_parent_id','$dtls_instid', '$emp_all', '1')");
              }else{
              for ($k=0; $k < $cntadddtl; $k++) {
                $empnm = $_POST[$assign_emp][$k];
                if($empnm!="all"){
                $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`, `emp_id`, `status`) VALUES ('$main_parent_id','$dtls_instid', '$empnm', '1')");
                }
                }
              }
            } 
          }else{ }
        }
        
    }

    $cntedit = count($_POST['edit_cat']);
        

        for ($j=0; $j < $cntedit; $j++) {
          $category_e = $_POST['edit_cat'][$j];
          $edit_cnt_no=$_POST['edit_cnt_no'];
          $emptest=$edit_cnt_no[$j];
          
          if($_POST['edit_dept'][$j]!=""){
            $department = $_POST['edit_dept'][$j];
          }
          if($_POST['edit_emp_type'][$j]!=""){
            $department = $_POST['edit_emp_type'][$j];
          }
          
          
            if($department == 'Office'){
            $category_type = '1';
            }else if ($department == 'Site'){
              $category_type = '2';
            }else{
              $category_type = $department;
            }
          
          
        //echo "INSERT INTO module_inputter_matrix_details(parent_id, label,category,category_type,status,created_by,created_on) VALUES ('$main_parent_id','$label','$category_e','$category_type','1','$created_by','$created_on')";
      if($category_e!=""){
        $insemp_dtls = mysqli_query($con, "INSERT INTO module_inputter_matrix_details(parent_id, label,category,category_type,status,created_by,created_on) VALUES ('$main_parent_id','$elabel','$category_e','$category_type','1','$created_by','$created_on')");
        $dtls_instid = $con->insert_id;
        if($insemp_dtls){
            
            $assign_emp = 'edit_emp'.$emptest;
            if(isset($_POST[$assign_emp])){
            $cntadddtl = count($_POST[$assign_emp]);
            if(in_array("all",$_POST[$assign_emp])){
              $emp_all=1;
              $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`,`emp_all`,`status`) VALUES ('$main_parent_id','$dtls_instid', '$emp_all', '1')");
            }else{
            for ($k=0; $k < $cntadddtl; $k++) {
              $empnm = $_POST[$assign_emp][$k];
              if($empnm!="all"){
              $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`, `emp_id`, `status`) VALUES ('$main_parent_id','$dtls_instid', '$empnm', '1')");
              }
              }
            }
          } 
        }else{ }
      }
    }

    $cntview = count($_POST['view_cat']);
        

        for ($j=0; $j < $cntview; $j++) {
          $category_v = $_POST['view_cat'][$j];
          $view_cnt_no=$_POST['view_cnt_no'];
          $emptest=$view_cnt_no[$j];
          
          if($_POST['view_dept'][$j]!=""){
            $department = $_POST['view_dept'][$j];
          }
          if($_POST['view_emp_type'][$j]!=""){
            $department = $_POST['view_emp_type'][$j];
          }
          
          
            if($department == 'Office'){
            $category_type = '1';
            }else if ($department == 'Site'){
              $category_type = '2';
            }else{
              $category_type = $department;
            }
          
          
        //echo "INSERT INTO module_inputter_matrix_details(parent_id, label,category,category_type,status,created_by,created_on) VALUES ('$main_parent_id','$label','$category_v','$category_type','1','$created_by','$created_on')";
      if($category_v!=""){
        $insemp_dtls = mysqli_query($con, "INSERT INTO module_inputter_matrix_details(parent_id, label,category,category_type,status,created_by,created_on) VALUES ('$main_parent_id','$vlabel','$category_v','$category_type','1','$created_by','$created_on')");
        $dtls_instid = $con->insert_id;
        if($insemp_dtls){
            
            $assign_emp = 'view_emp'.$emptest;
            if(isset($_POST[$assign_emp])){
            $cntadddtl = count($_POST[$assign_emp]);
            if(in_array("all",$_POST[$assign_emp])){
              $emp_all=1;
              $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`,`emp_all`,`status`) VALUES ('$main_parent_id','$dtls_instid', '$emp_all', '1')");
            }else{
            for ($k=0; $k < $cntadddtl; $k++) {
              $empnm = $_POST[$assign_emp][$k];
              if($empnm!="all"){
              $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`, `emp_id`, `status`) VALUES ('$main_parent_id','$dtls_instid', '$empnm', '1')");
              }
              }
            }
          } 
        }else{ }
      }
    }

    $cntdwnld = count($_POST['dwnld_cat']);
        

        for ($j=0; $j < $cntdwnld; $j++) {
          $category_d = $_POST['dwnld_cat'][$j];
          $dwnld_cnt_no=$_POST['dwnld_cnt_no'];
          $emptest=$dwnld_cnt_no[$j];
          
          if($_POST['dwnld_dept'][$j]!=""){
            $department = $_POST['dwnld_dept'][$j];
          }
          if($_POST['dwnld_emp_type'][$j]!=""){
            $department = $_POST['dwnld_emp_type'][$j];
          }
          
          
            if($department == 'Office'){
            $category_type = '1';
            }else if ($department == 'Site'){
              $category_type = '2';
            }else{
              $category_type = $department;
            }
          
          
        //echo "INSERT INTO module_inputter_matrix_details(parent_id, label,category,category_type,status,created_by,created_on) VALUES ('$main_parent_id','$label','$category_d','$category_type','1','$created_by','$created_on')";
      if($category_d!=""){
        $insemp_dtls = mysqli_query($con, "INSERT INTO module_inputter_matrix_details(parent_id, label,category,category_type,status,created_by,created_on) VALUES ('$main_parent_id','$dlabel','$category_d','$category_type','1','$created_by','$created_on')");
        $dtls_instid = $con->insert_id;
        if($insemp_dtls){
            
            $assign_emp = 'dwnld_emp'.$emptest;
            if(isset($_POST[$assign_emp])){ 
            $cntadddtl = count($_POST[$assign_emp]);
            if(in_array("all",$_POST[$assign_emp])){
              $emp_all=1;
              $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`,`emp_all`,`status`) VALUES ('$main_parent_id','$dtls_instid', '$emp_all', '1')");
            }else{
            for ($k=0; $k < $cntadddtl; $k++) {
              $empnm = $_POST[$assign_emp][$k];
              if($empnm!="all"){
              $insemp = mysqli_query($con, "INSERT INTO `module_inputter_employee_details` (`main_parent_id`,`parent_id`, `emp_id`, `status`) VALUES ('$main_parent_id','$dtls_instid', '$empnm', '1')");
              }
              }
            }
          } 
        }else{ }
      } 
    }
  }
  // exit();
    echo 'Success';
?>