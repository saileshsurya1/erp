<?php 
 error_reporting(0);
 require_once('../../auth.php');
 require_once('../../config.php');
 require_once("../../tender/mpdf/mpdf.php");

 ?>
<?php
$filename="epc_requisition_report".date("Y-m-d");

 $mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 '',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Office Requisition Data Report
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();       
?>

<html lang="en">

    <head>

</head>
<!-- <body onload="window.print();"> -->
    <body>
    <div class="panel-body">

         <div class="table-responsive">

        <?php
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
        //echo"<pre>"; print_r($fetchqwerty); exit;

        ?>
    <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php if($project_id!=""){?>
            <h5>Displaying Data Of Product Name:<?php echo $fetch9->pname;?></h5>
            <?php }?>
            <?php if($plc_by!=""){?>
            <h5>Placed By:<?php echo $mst_emp_row->fullname;?></h5>
            <?php }?>
            <?php if($bil_ml!=""){?>
            <h5>Billing Milestone:<?php echo $psb_r->sub_bms;?></h5>
            <?php }?>
            <?php if($date1!="" && $date2!=""){?>
            <h5> Req Date From :(<?php echo $date1;?>) To :(<?php echo $date2;?>)</h5>
            <?php }?>
        </h4>
         <table class="table table-striped table-bordered" id="tm_table">
           <thead>
                        <tr> 
                            <th>Sl. No</th>
                            <th>Req No</th>
                            <th>Req Date</th>
                            <th>Project Name</th>
                            <th>Sub Project</th>
                            <th>Billing Milestone</th>
                            <th>Placed By</th>
                            <th>Approval Date</th>
                            <th>Approved By</th>
                        </tr>
                  </thead>

          <tbody>
                <?php
                if(isset($_GET['project_id'])){
                $project_id = $_GET['project_id'];
                $plc_by = $_GET['plc_by'];
                $bil_ml = $_GET['bil_ml'];
                $date1 = date("Y-m-d", strtotime($_GET['date1']));
                $date2 = date("Y-m-d", strtotime($_GET['date2']));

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
                 //echo"<pre>"; print_r($result); exit;
                //  while($row = mysqli_fetch_array($result))
                // {
                //    print_r($row);exit;
                // } 
                $total_results = mysqli_num_rows($result); 
                $st=1;
                while($fetch=mysqli_fetch_object($result))  
                { ?>
            <tr> 

                <td><?php echo $st; ?></td> 
                <td><?php echo $fetch->reqno; ?></td>
                <td><?php echo $fetch->req_date; ?></td>
                <td><?php echo $fetch->pname; ?></td>
                <td><?php echo $fetch->spname; ?></td>
                <td><?php echo $fetch->sub_bms; ?></td>
                <td>
                  <?php
                    $place = mysqli_query($con, "SELECT b.`fullname` FROM `prj_requisition` x, `mstr_emp` b WHERE x.`reqno` = '$fetch->reqno' AND x.`placed_by` = b.`id` ");
                    $placeby = mysqli_fetch_object($place);
                    echo $placeby->fullname;
                  ?>
                </td>

                <?php
                  $apv = mysqli_query($con, "SELECT *,DATE(approval_date) as adt FROM `prj_req_approval` WHERE `reqno` = '$fetch->reqno' ");
                  $apvby = mysqli_fetch_object($apv);
                ?>
                <td>
                  <?php
                    $apv_dt = $apvby->approval_date;
                    if($apv_dt == ''){
                      echo "<b style='color:red;'>Not Approved</b>";
                    }else{
                      echo $apvby->adt;
                    }
                  ?>
                </td>
                
                <td>
                  <?php
                    $apvd = $apvby->approved_by;
                    if($apvd == ''){
                      echo "<b style='color:red;'>Not Approved</b>";
                    }else{
                      $ft_apv = mysqli_query($con,"SELECT a.`fullname` FROM `prj_req_approval` x, `mstr_emp` a WHERE x.`reqno` = '$fetch->reqno' AND x.`approved_by` = a.`id` ");
                      $aprvd = mysqli_fetch_object($ft_apv);
                      echo $aprvd->fullname;
                    }
                  ?>     
                </td>
            </tr>
    <?php 
            $st++;
        }
    // Error Message For Record Not Found.
?>
      </tbody>
        </table>
     </div>
 </div>
 </body>

</html>
<?php
$content = ob_get_contents();
ob_end_clean();

//call watermark content aand image
$mpdf->SetWatermarkText('Surya International');
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;
$mpdf->WriteHTML($content);

header("Content-Type: application/octet-stream");

// $file = $filename .".pdf";
// header("Content-Disposition: attachment; filename=" . urlencode($file));   
// header("Content-Type: application/octet-stream");
// header("Content-Type: application/download");
// header("Content-Description: File Transfer");            
// header("Content-Length: " . filesize($file));
// flush(); // this doesn't really matter.
// $fp = fopen($file, "r");
// while (!feof($fp))
// {
//     echo fread($fp, 65536);
//     flush(); // this is essential for large downloads
// } 
// fclose($fp);


//save the file put which location you need folder/filname
$mpdf->Output("Office_Requisition_report_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
//$mpdf->Output();


?>