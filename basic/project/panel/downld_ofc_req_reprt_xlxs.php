<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
$filename="oofice_requisition_report".date("Y-m-d").".csv";
$file = fopen($filename,"w");
$sqlquery="";

            $project_id = $_GET['project_id'];
      $plc_by = $_GET['plc_by'];
      $bil_ml = $_GET['bil_ml'];
      if(isset($_GET['date1'])&&$_GET['date1']!=""){
          $date1 = date("Y-m-d", strtotime($_GET['date1']));
      }else{
          $date1 = "";
      }
      if(isset($_GET['date2'])&&$_GET['date2']!=""){
          $date2 = date("Y-m-d", strtotime($_GET['date2']));
      }else{
          $date2 = "";
      }
            $enteredid=$_SESSION['ERP_SESS_ID'];
          if(isset($_GET['project_id'])){
                $project_id = $_GET['project_id'];
                $plc_by = $_GET['plc_by'];
                $bil_ml = $_GET['bil_ml'];
                if(isset($_GET['date1'])&&$_GET['date1']!=""){
                    $date1 = date("Y-m-d", strtotime($_GET['date1']));
                }else{
                    $date1 = "";
                }
                if(isset($_GET['date2'])&&$_GET['date2']!=""){
                    $date2 = date("Y-m-d", strtotime($_GET['date2']));
                }else{
                    $date2 = "";
                }

                  if($project_id!= "" && $plc_by!= "" && $bil_ml!= "" &&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['date1']!=""&&$_GET['date2']!=""){

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`placed_by` =m.`id` AND m.`id`=$plc_by AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }
                  else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['plc_by']=="" && $_GET['bil_ml']=="" && $_GET['date1']=="" && $_GET['date2']==""){

                  $project_id = $_GET['project_id'];

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }

                  else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['plc_by']!="" && $_GET['bil_ml']=="" && $_GET['date1']=="" && $_GET['date2']==""){

                  $project_id = $_GET['project_id'];
                  $plc_by = $_GET['plc_by'];

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =$plc_by AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }
                  else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['plc_by']!="" && $_GET['bil_ml']!="" && $_GET['date1']=="" && $_GET['date2']==""){

                  $project_id = $_GET['project_id'];
                  $plc_by = $_GET['plc_by'];
                  $bil_ml = $_GET['bil_ml'];

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =$plc_by AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }
                  else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['plc_by']=="" && $_GET['bil_ml']!="" && $_GET['date1']=="" && $_GET['date2']==""){

                  $project_id = $_GET['project_id'];
                  $bil_ml = $_GET['bil_ml'];

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }

                  else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['plc_by']!="" && $_GET['bil_ml']=="" && $_GET['date1']!="" && $_GET['date2']!=""){

                  $project_id = $_GET['project_id'];
                  $plc_by = $_GET['plc_by'];
                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                  $date2 = date("Y-m-d", strtotime($_GET['date2']));

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =$plc_by AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }

                  else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['plc_by']=="" && $_GET['bil_ml']!="" && $_GET['date1']!="" && $_GET['date2']!=""){

                  $project_id = $_GET['project_id'];
                  $bil_ml = $_GET['bil_ml'];
                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                  $date2 = date("Y-m-d", strtotime($_GET['date2']));

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }
                  else if(isset($_GET['project_id'])&&$_GET['project_id']!= "" && $_GET['plc_by']=="" && $_GET['bil_ml']=="" && $_GET['date1']!="" && $_GET['date2']!=""){

                  $project_id = $_GET['project_id'];
                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                  $date2 = date("Y-m-d", strtotime($_GET['date2']));

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND y.`id`=$project_id AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }
                  else if($_GET['project_id']== "" && $_GET['plc_by']=="" && $_GET['bil_ml']=="" && $_GET['date1']!="" && $_GET['date2']!=""){
                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                  $date2 = date("Y-m-d", strtotime($_GET['date2']));

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }
                  else if($_GET['project_id']== "" && $_GET['plc_by']!="" && $_GET['bil_ml']=="" && $_GET['date1']!="" && $_GET['date2']!=""){
                  $plc_by = $_GET['plc_by'];
                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                  $date2 = date("Y-m-d", strtotime($_GET['date2']));

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND m.`id`=$plc_by AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }
                  else if($_GET['project_id']== "" && $_GET['plc_by']=="" && $_GET['bil_ml']!="" && $_GET['date1']!="" && $_GET['date2']!=""){
                  $bil_ml = $_GET['bil_ml'];
                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                  $date2 = date("Y-m-d", strtotime($_GET['date2']));

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }
                  else if($_GET['project_id']== "" && $_GET['plc_by']!="" && $_GET['bil_ml']!="" && $_GET['date1']!="" && $_GET['date2']!=""){
                  $bil_ml = $_GET['bil_ml'];
                  $bil_ml = $_GET['bil_ml'];
                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                  $date2 = date("Y-m-d", strtotime($_GET['date2']));

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND m.`id`=$plc_by AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' AND DATE(DATE_FORMAT (x.`req_date`,'%Y-%m-%d')) BETWEEN '$date1' AND '$date2' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }
                  else if($_GET['project_id']== "" && $_GET['plc_by']!="" && $_GET['bil_ml']!="" && $_GET['date1']=="" && $_GET['date2']==""){
                  $bil_ml = $_GET['bil_ml'];
                  $plc_by = $_GET['plc_by'];

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND m.`id`=$plc_by AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }
                  else if($_GET['project_id']== "" && $_GET['plc_by']=="" && $_GET['bil_ml']!="" && $_GET['date1']=="" && $_GET['date2']==""){
                  $bil_ml = $_GET['bil_ml'];

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND x.`sub_work` = c.`id` AND c.`id`=$bil_ml AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }
                  else if($_GET['project_id']== "" && $_GET['plc_by']!="" && $_GET['bil_ml']=="" && $_GET['date1']=="" && $_GET['date2']==""){
                  $plc_by = $_GET['plc_by'];

                  $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`placed_by` =m.`id` AND m.`id`=$plc_by AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
                  $result = mysqli_query($con,$test);

                  }
                }
                else{

                $test = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c,`mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND x.`placed_by`=m.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.`project_type` = 'Office' ORDER BY x.`created_on`";
                $result = mysqli_query($con,$test);

                }
    
    $lineData = array("Sl. No","Req No.","Req Date","Project Name.","Sub Project","Billing Milestone","Placed By","Approval Date","Approved By");


fputcsv($file,$lineData);
 
    $i=1;      
    while($fetch=mysqli_fetch_object($result))
    {    
   
        $a = $fetch->reqno;
                $b = $fetch->req_date;
                $c = $fetch->pname;
                $d = $fetch->spname;
                $e = $fetch->sub_bms;

        $place = mysqli_query($con, "SELECT b.`fullname` FROM `prj_requisition` x, `mstr_emp` b WHERE x.`reqno` = '$fetch->reqno' AND x.`placed_by` = b.`id` ");
        $placeby = mysqli_fetch_object($place);

        $f = $placeby->fullname;

        $apv = mysqli_query($con, "SELECT *,DATE(approval_date) as adt FROM `prj_req_approval` WHERE `reqno` = '$fetch->reqno' ");
        $apvby = mysqli_fetch_object($apv);

        $apvd = $apvby->approval_date;
        if($apvd == ''){
          $g = "Not Approved";
        }else{
          $g = $apvby->adt;
        }

        $apvd = $apvby->approved_by;
        if($apvd == ''){
          $h = "Not Approved";
        }else{
          $ft_apv = mysqli_query($con,"SELECT a.`fullname` FROM `prj_req_approval` x, `mstr_emp` a WHERE x.`reqno` = '$fetch->reqno' AND x.`approved_by` = a.`id` ");
          $aprvd = mysqli_fetch_object($ft_apv);
          $h = $aprvd->fullname;
        } 

        $lineData = array($i,$a,$b,$c,$d,$e,$f,$g,$h,);
                        
    fputcsv($file,$lineData); 
    $i++; 
            }
    fclose($file);

  $project_id = $_GET['project_id'];
  $plc_by = $_GET['plc_by'];
  $bil_ml = $_GET['bil_ml'];
  if(isset($_GET['date1'])&&$_GET['date1']!=""){
      $date1 = date("Y-m-d", strtotime($_GET['date1']));
  }else{
      $date1 = "";
  }
  if(isset($_GET['date2'])&&$_GET['date2']!=""){
      $date2 = date("Y-m-d", strtotime($_GET['date2']));
  }else{
      $date2 = "";
  }
  if($project_id!=""){
  $result9 = mysqli_query($con,"SELECT id,pname FROM prj_project where id='$project_id'");
  $fetch9=mysqli_fetch_object($result9);
  }
  if($plc_by!=""){
      $mst_emp=mysqli_query($con,"SELECT id,fullname FROM mstr_emp where id='$plc_by'");
      $mst_emp_row=mysqli_fetch_object($mst_emp);
  }
  if($bil_ml!=""){
      $psb=mysqli_query($con,"SELECT id,sub_bms FROM prj_sub_bms where id='$bil_ml'");
      $psb_r=mysqli_fetch_object($psb);
  }
    header("Content-Description: File Transfer");
    
    header("Content-Disposition: attachment; filename=".$filename);
    header("Content-Type: application/csv"); 
    header("Content-Type: text/html");
    
  if($project_id!=""){
    $a1= "Displaying Data Of Product Name: ($fetch9->pname)";

    $contents1 = "$a1 \t \n";
    echo $contents1;
  }
  if($plc_by!=""){
      $a2= "Placed By:($mst_emp_row->fullname)";

      $contents2 = "$a2 \t \n";
      echo $contents2;
    }
  if($bil_ml!=""){
      $a3= "Displaying Data Of Billing Milestone: ($psb_r->sub_bms)";

      $contents3 = "$a3 \t \n";
      echo $contents3;
    }

 if($date1!="" && $date2!=""){
      $a4= "Req Date From : ($date1) To Date : ($date2)";

      $contents4 = "$a4 \t \n";
      echo $contents4;
    }
    readfile($filename); 
    unlink($filename);
exit();
?>

