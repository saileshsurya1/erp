<?php
require_once('../../auth.php');
require_once('../../config.php');
date_default_timezone_set("Asia/Calcutta");

    if (isset($_POST["prjName"])) {
        $query = mysqli_query($con, "SELECT o.id as orgId,o.organisation,p.ptype_org,p.id as pjctid FROM prj_project as p LEFT JOIN prj_organisation as o on p.ptype_org = o.id WHERE p.id = '".$_POST["prjName"]."'");
        $res = mysqli_fetch_object($query);

        if($res->ptype_org == ''){
            echo '<option value="">--SELECT ORGANIZATION--</option>';
            $org_name = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status`='1'");
               while($org_name_fetch = mysqli_fetch_object($org_name)) {
                   echo '<option value="'.$org_name_fetch->id.'">'.$org_name_fetch->organisation.'</option>';
               }
        }else{
             echo '<option value="'.$res->orgId.'">'.$res->organisation.'</option>';
        }      
    }


      if(isset($_POST['a_t'])) {
        $id = $_POST['a_t'];
        $sql = "SELECT * from `prj_subproject` where status='1' AND `pid`=".$id."";
        $res = mysqli_query($con, $sql);
         echo '<option value="">--SELECT SUB_PROJECT--</option>';
            while($row = mysqli_fetch_object($res)) {
                if(mysqli_num_rows($res) > 0) {
                   echo '<option value="'. $row->id . '">'.$row->spname.'</option>';
                }
            }
      }

   if(isset($_POST['emp'])) {
        $id = $_POST['emp'];

         $qry = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$id'");
         $res = mysqli_fetch_object($qry);
         $a = $res->mstr_ref_id;

        if($a == 0){ 
            $ftchfrmsrvc = mysqli_query($con, "SELECT x.emp_name,x.department_id,y.dept_name,y.id FROM hr_employee_service_register x,hr_department y WHERE x.emp_name =$id AND x.department_id=y.id");
            $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
            echo '<option value="'. $mstrdata->department_id .'">'.$mstrdata->dept_name.'</option>';
          
        }else{
            $ftchfrmsrvc = mysqli_query($con, "SELECT x.emp_name,x.department_id,y.dept_name,y.id FROM hr_employee_service_register x,hr_department y WHERE x.ref_id =$a AND x.department_id=y.id");
            $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
            echo '<option value="'. $mstrdata->department_id .'">'.$mstrdata->dept_name.'</option>';
        }

         
      }


      if(isset($_POST['p_d'])) {
            $id = $_POST['p_d'];
            $sql = "SELECT x.*, y.id AS yid, y.unit_name FROM `module_prj_assignment` x 
                  INNER JOIN module_bsns_unit y ON x.bsnsunit_id = y.id 
                  WHERE x.`prj_id` = $id";

            if(isset($_POST['s_d'])) {
              $s_id = $_POST['s_d'];
              $sql .= " AND x.subprj_id = $s_id";
            }

            $res = mysqli_query($con, $sql);

             if($res && mysqli_num_rows($res) > 0) {
                 while($row = mysqli_fetch_assoc($res)) {
                     $select = isset($_POST['s_d']) && $row['subprj_id'] == $_POST['s_d'] ? 'selected' : '';
                     echo '<option value="'. $row['yid'] . '" ' . $select . '>'. $row['unit_name'] .'</option>';
                 }
             } else {
                 echo '<option value="NA" >NA</option>';
             }
      }



      if(isset($_POST['emp_id'])) {
        $sql = "SELECT emp_id FROM hr_emp_role WHERE app_status!=6";
        $res = mysqli_query($con, $sql);
         $all_id = array();
           while ($row = mysqli_fetch_assoc($res)) {
               $all_id[] = $row['emp_id'];
           }
         echo json_encode($all_id);
      }

?>
