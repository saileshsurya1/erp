<?php require_once('../../config.php'); ?>
<?php require_once('../../auth.php'); ?>
<?php include('../../workflownotif.php');

$org_id = $_POST['org'];
$location = $_POST['location'];

$dte  = date('Y-m-d');
              $result1 = mysqli_query($con,"SELECT x.*,y.id as empID, y.fullname as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id = 0 AND x.emp_name = y.id AND y.status='1' AND x.location_id = '$location' AND x.org_nm = '$org_id'  UNION (SELECT x.*,y.id as empID, x.emp_name as name FROM hr_employee_service_register x, mstr_emp y WHERE ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND x.org_nm = '$org_id' AND x.location_id = '$location')");

              $output = array();
          while($prfq=mysqli_fetch_object($result1)){

            $output[] = array(
                'name' => $prfq->name,
                'id'  => $prfq->empID
               );

            }


   echo json_encode($output);
?>

