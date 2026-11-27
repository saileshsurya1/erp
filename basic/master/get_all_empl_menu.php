<?php include("../config.php");
$menu_id = $_POST['menuId'];
$wheremnu = getEmpList($menu_id, $con);
function getEmpList($menu, $con) { 
$empList = array(); 
$empList_1 = array();
    $mnu = '"'.$menu.'";s:7:"accType";s:1:"1";';
    $query6 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`= '0' AND `mnu_id` LIKE CONCAT('%$mnu%')");
    $sql6 = mysqli_num_rows($query6);
    if ($sql6 > 0) {
        $emplCon = '-1';                                  
    } else {
        $emplCon ='';
        
        $query5 = mysqli_query($con, "SELECT `dept_id`, `role` FROM `master_menu_access` WHERE `dept_id`<> '0' AND `mnu_id` LIKE CONCAT('%$mnu%')");
        $sql5 = mysqli_num_rows($query5);
        if ($sql5 > 0) {
            $emplCon .= " AND NOT (  ";
            while($sql5 = mysqli_fetch_object($query5)){
                $emplCon .= " (x.`department_id` = '$sql5->dept_id' AND x.`access_type` = '$sql5->role') OR ";

            }
            $emplCon .= '0)';
       } 
                       
    $query7 = mysqli_query($con, "SELECT `emp_id`  FROM `master_emp_mnu_access` WHERE `mnu_id` LIKE CONCAT('%$mnu%')");
    if (mysqli_num_rows($query7) > 0) { 
                            
        while($sql7 = mysqli_fetch_object($query7)){
                array_push($empList, $sql7->emp_id);
            }
            
          }
          

          $query10 = mysqli_query($con, "SELECT `emp_id`, `dept_id` FROM `master_emp_mnu_access` WHERE `dept_id`<>''");
          if (mysqli_num_rows($query10) > 0) {
            
          $sql10 = mysqli_fetch_object($query10);                        
          $arr14 = unserialize($sql->dept_id);                                                              
           foreach ($arr14 as $key => $value) {              
               $role = $value['role'];  
                 foreach ($role as $key2 => $value2) {                                                                    
                        if ($value2['accType'] == 1) { 
                            $query12 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $value['deptID'] . " AND `role`=" . $value2['roleID']);                           
                            $sql12 = mysqli_fetch_object($query12);
                            $arr15 = unserialize($sql12->mnu_id);                                           
                            foreach ($arr15 as $key3 => $value3) {                                                
                                if ($value3['accType'] === 0) { 
                                    unset($arr15[$key3]);                                    
                                }
                                if(in_array($menu, $arr15)){
                                  array_push($empList_1, $sql10->emp_id);              
                                }                                             
                            }                            
                                                                
                        }
                } 
            }                             
                
                                                             
            }
            $result = array_merge($empList, $empList_1);
            $empLists2 = implode(',',$result);
            if(!$empLists2==''){
            $emplCon .= 'AND emp_data.id NOT IN ('.$empLists2.')';}
            
            
    }            
                    
    return $emplCon;
} 

$result_mnu = mysqli_query($con, "SELECT `restict_emp` FROM `master_menu` WHERE `id` = '$menu_id' ");
$wheremnu1 = '';
//$empList_2  = array();
$empLists2 = '';$empLists3='';
$fetch = mysqli_fetch_object($result_mnu);
if(!$fetch->restict_emp==''){
    $arr = unserialize($fetch->restict_emp);}else{$arr=array();}
    //$arr2 = array_slice(unserialize($fetch->allow_emp), 1);
    /*foreach ($arr as $key => $value) {
        array_push($empList_2, $value);
            
    }*/
    //$empLists2 = implode(',',$arr2);
    
   /* if($empLists2!=''){
    $wheremnu1 .= 'AND emp_data.name NOT IN ('.$empLists2.')';
    }*/
    $empLists3 = implode(',',$arr);
    if($empLists3!=''){
    $wheremnu1 .= ' OR emp_data.id IN ('.$empLists3.')';
}

?>
<form id="form1" method="post" action="set_access_check.php">
    <input type="hidden" name="allowMenuId" value="<?php echo $menu_id;?>" />
<div class="form-group">
<select class="form-control" name="assignemp[]" multiple="multiple" id="assignemp">
                          <?php
                             $eq = "SELECT emp_data.`id`,emp_data.`fullname`,x.`position`, x.`department_id`, x.`access_type`, x.`employee_id`, d.dept_name  FROM `hr_employee_service_register` x JOIN (SELECT x.`id`,y.`status`,y.`fullname`,y.`id` as name FROM  `hr_employee_service_register` x JOIN `mstr_emp` y  ON ((x.`ref_id` = 0 AND x.`emp_name` = y.`id`) OR (x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id`))) emp_data ON emp_data.`id` = x.`id` JOIN hr_department d ON x.department_id = d.id WHERE emp_data.`status`='1' $wheremnu $wheremnu1 ORDER BY emp_data.`fullname` ASC";
                          $efq = mysqli_query($con, $eq);
                          while ($egq = mysqli_fetch_object($efq)) {
                          ?>
                          <option value="<?= $egq->id; ?>"><?= $egq->fullname; ?> (<?= $egq->dept_name.', '.$egq->position.', '.$egq->employee_id; ?>) </option>
                          <?php } ?>
                      </select>
                      </div>
                      <input type="button" name="sbmt" id="sbmt1" value="ADD" class="btn btn-success mr-2">
                      </div>
<script>
$(document).ready(function() {
    $('#assignemp').select2();
});
$('#sbmt1').on('click', function (event) {
        var menu_id =  $('#module').val();
        var aprform = $('#form1');
         $.ajax({
            url: "set_access_check.php",
            data: aprform.serialize(),
            type: 'POST',
                    success: function (data) {
                        load_data(menu_id,'1', 0);
                        
                       if (data == 1) {
                           $('#modaladdempl').modal('toggle');
                          swal({
                             title: 'Menu wise Access',
                             text: 'Successfully Added !',
                             type: 'success',
                             confirmButtonColor: '#DD6B55'
                          });
                       }
                    }
                 });
            });
</script>