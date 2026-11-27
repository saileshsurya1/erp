<?php 
   error_reporting(0);
   require_once('../../auth.php');
   require_once('../../config.php');
   require_once("../../tender/mpdf/mpdf.php");
?>
<?php 
   $id=$_GET['id'];
   $query = mysqli_query($con,"SELECT x.*, b.`pname` from `exp_journal_entry` x, `prj_project` b WHERE x.`project`=b.`id` AND x.`id`='$id'");
   $fetch = mysqli_fetch_object($query);
   $orgisatn=$fetch->organisation;
   if($orgisatn=='' || $orgisatn==0){
      $orgnm = "NA";
   }else{
      $orgnm=mysqli_query($con,"SELECT * FROM prj_organisation WHERE `status`='1' AND id='$orgisatn'");
      $orgdetl=mysqli_fetch_object($orgnm);
      $orgnm =  $orgdetl->organisation;
   }
?>
<?php
   $mpdf = $mpdf = new mPDF('c',    // mode - default ''
   '',    // format - A4, for example, default ''
   0,     // font size - default 0
   '',    // default font family
   5,    // margin_left
   5,    // margin right
   5,    // margin top
   5,    // margin bottom
   5,     // margin header
   9,     // margin footer
   'P');  // L - landscape, P - portrait
   // Define the Header/Footer before writing anything so they appear on the first page
   //$mpdf->SetHTMLHeader('');
   // Set a simple Footer including the page number
   $mpdf->setFooter('{PAGENO}');    
   ob_start();       
?>
<html lang="en">
   <head>
      !-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <link href="../../css/custom-menu.css" rel="stylesheet" type="text/css">
      <link href="../../css/responcive.css" rel="stylesheet" type="text/css">
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="images/favicon.png"/>
      <style type="text/css">
         .pl{
         padding-left: 4px!important;
         }
         .p-1 {
         padding:4px!important;
         }
         .p-2 {
         padding:8px!important;
         }
         .text-center {
         text-align: center!important;
         }
         .border-secondary {
         border-color: #6c757d!important;
         }
         .col-lg-6 {
         flex: 0 0 auto;
         width: 50% !important;
         }
         .col-lg-12 {
         flex: 0 0 auto;
         width: 100% !important;
         }
         .col-lg-6 {
         width: 50% !important;
         }
         .fw-bolder {
         font-weight: bolder!important;
         }
         .py-2 {
         padding-top: 8px!important;
         padding-bottom: 8px!important;
         }
      </style>
   </head>
   <!-- <body onload="window.print();"> -->
   <body>
      <div id="wrapper">
      <!-- Navigation -->
         <div id="page-wrapper">
            <div class="row">
               <div> 
                  <h6 style="text-align: center; font-weight: bold;">Expense Sheet</h6>
                  <h6 style="text-align: center; font-weight: bold;"><?php echo $orgnm; ?></h6>
                  <h6 style="text-align: center; font-weight: bold;">
                     <?php
                     $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$fetch->employee_name'");
                     $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                     ?>
                     <?php echo "$fetchqwerty->fullname"; ?>
                  </h6>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12">
                  <div class="panel-body p-2"> 
                     <table class="table bg-col" style="width: 100%;" >
                        <tbody>
                           <tr>
                              <td style="width: 50%; padding-left: 4px" class="py-2">Reference No. : 
                              <?php echo $fetch->ref_no; ?>
                              </td>
                              <td style="width: 50%;" class="py-2">Expense For :
                              <?php     
                              $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$fetch->employee_name'");
                              $fetchqwerty=mysqli_fetch_object($sqlqwerty);   ?>
                              <?php echo "$fetchqwerty->fullname"; ?>  
                              </td>
                           </tr>
                           <tr>
                              <td style="width: 50%;  padding-left: 4px" class="py-2">Department :
                                 <?php    
                                 $deptquery = mysqli_query($con,"SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id AND y.id='$fetch->employee_name' AND y.status='1' UNION (SELECT x.id,x.ref_id,x.emp_name,x.department_id, y.id AS empid,y.mstr_ref_id,y.fullname FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.mstr_ref_id = x.ref_id AND y.status='1' AND y.id='$fetch->employee_name')");
                                 $fetchdept = mysqli_fetch_object($deptquery);
                                 $dptnmquery = mysqli_query($con,"SELECT `dept_name` from `hr_department` WHERE `id`='$fetchdept->department_id'");
                                 $fetchdptnm = mysqli_fetch_object($dptnmquery);
                                 echo $fetchdptnm->dept_name;
                                 ?>
                              </td>
                              <td style="width: 50%;" class="py-2">Project name :
                                 <?php echo $fetch->pname; ?>
                              </td>
                           </tr>
                           <tr>
                              <td style="width: 50%;  padding-left: 4px" class="py-2">Sub Project Name :
                                 <?php  $subprojectid=$fetch->subproject;
                                 if($subprojectid==0){ ?>
                                 <?php echo "NA"; ?>
                                 <?php } else{
                                 $sqlsubprojnm=mysqli_query($con,"SELECT spname from `prj_subproject` WHERE id=$subprojectid");
                                 $fetchsubprojnm=mysqli_fetch_object($sqlsubprojnm);
                                 ?>
                                 <?php echo $fetchsubprojnm->spname; ?> 
                                 <?php } ?>
                              </td>
                              <td style="width: 50%;" class="py-2">Bill Milestone :
                                 <?php
                                 $billmilestoneid=$fetch->billing_milestone;
                                 if($billmilestoneid==0){ ?>
                                 <?php echo "NA"; ?>
                                 <?php       }else{  
                                 $sqlbill=mysqli_query($con,"SELECT sub_bms from `prj_sub_bms` WHERE id=$billmilestoneid");
                                 $fetchbillmilestone=mysqli_fetch_object($sqlbill); ?>
                                 <?php echo $fetchbillmilestone->sub_bms; ?>
                                 <?php } ?>
                              </td>
                           </tr>
                           <tr>
                              <td style="width: 50%;  padding-left: 4px" class="py-2">Organisation :
                                 <?php echo $orgnm; ?>
                              </td>
                              <td style="width: 50%;" class="py-2">Entry Date :
                                 <?php  
                                 $crtd=$fetch->created_on;
                                 echo date('Y-m-d',strtotime($crtd));
                                 ?>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                     <legend><h5><b>Expense Info:-</b></h5></legend>
                     <table class="table table-bordered border-secondary">
                        <tr class="success">    
                           <th class="p-2"><label>Slno :</label></th>
                           <th class="p-2"><label>Date :</label></th>
                           <th class="p-2"><label>Expense Head :</label></th>
                           <th class="p-2"><label>Sub Category :</label></th>
                           <th class="p-2"><label>Amount : </label></th>
                           <th class="p-2"><label>Remark :</label></th>
                        </tr>
                        <?php
                        $jrnlid=$fetch->id;  
                        $expenditure = mysqli_query($con,"SELECT x.*,y.* FROM exp_journal_expenditure x ,fin_grouping_subtype y WHERE journal_id='$jrnlid' AND y.`id`=x.`expense_reasons` ORDER BY x.`id` ");
                        $y=1;
                        while($expendituredata = mysqli_fetch_object($expenditure)){
                        ?>
                        <tr>
                           <?php
                           $column=$expendituredata->col_nm;
                           if($expendituredata->expense_reasons_subgroup==0){
                           $subrsn='NA';
                           }else{
                           $subqry=mysqli_query($con,"SELECT $column  from $expendituredata->lnkwith WHERE id='$expendituredata->expense_reasons_subgroup'");
                           $submitdt=mysqli_fetch_object($subqry);
                           $subrsn=$submitdt->$column;
                           } ?>
                           <td class="p-1"> <?php echo $y; ?></td>
                           <td class="p-1"> <?php echo $expendituredata->exp_dt; ?></td>
                           <td class="p-1"> <?php echo $expendituredata->subtypenm; ?></td>
                           <td class="p-1"><?php echo $subrsn; ?></td>
                           <td class="p-1"><img src='../../images/rupee.jpg' height='15' class='rpimg'> <?php  echo $expendituredata->amount; ?></td>
                           <td class="p-1"><?php  echo $expendituredata->remark; ?></td>
                        </tr>
                        <?php $y++; } ?>
                        <tr>
                           <th colspan="4" class="p-2"> <?php echo "Total Amount" ?></th> 
                           <?php
                           $jrnlid=$fetch->id;                      
                           $expenditure = mysqli_query($con,"SELECT sum(`amount`) as ttalamount from exp_journal_expenditure WHERE journal_id='$jrnlid' ");
                           $expendituredata = mysqli_fetch_object($expenditure);  ?>
                           <td colspan="2"> <img src='../../images/rupee.jpg' height='15' class='rpimg'> <?php echo $expendituredata->ttalamount; ?></td>
                        </tr>
                     </table>
                     <legend><h5><b>Comment:-</b></h5></legend>
                     <table class="table bg-col" style="width: 100%;" >
                        <tbody>
                           <tr>
                              <td style="width: 100%; padding-left: 4px" class="py-2"> 
                                 <?php echo $fetch->msg; ?>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                     <?php if ($fetch->is_new=='1') { ?>
                                 <table class="table table-bordered">
                              <tr>
                                <th width="10%" style="background-color: #85929E;color: white;">Status :</th>
                                <th width="25%" style="background-color: #85929E;color: white;">Approval Stage Status :</th>
                                <th width="25%" style="background-color: #85929E;color: white;">Message :</th>
                                <th width="15%" style="background-color: #85929E;color: white;">Date :</th>
                                <th width="25%" style="background-color: #85929E;color: white;">Status By:</th>
                             </tr>
                             <?php            
                              $enteredid=$_SESSION['ERP_SESS_ID'];
                              $result = mysqli_query($con,"SELECT * FROM `exp_journal_approval_new` WHERE `jrnl_id`='$jrnlid'"); 
                              $st=1;
                              while($fetch=mysqli_fetch_object($result))  
                              { ?>
                               <tr>
                                <td><?php echo $st; ?></td>
                                <td><?php echo $fetch->action; ?></td>
                                <td><?php echo $fetch->aprvl_msg; ?></td>
                                <td><?php echo $fetch->created_on; ?></td>
                                <td>
                                  <?php     
                                     $sqlqwerty=mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id='$fetch->aprvl_id'");
                                     $fetchqwerty=mysqli_fetch_object($sqlqwerty);   ?>
                                  <?php echo "$fetchqwerty->fullname"; ?>
                                  </td>
                             </tr>
                              <?php $st++; 
                              } ?>
                            </table>
                     <?php  }else{  ?>
                     <table class="table table-bordered">
                                 <tr>
                                    <th width="10%" style="background-color: #85929E;color: white;">Status :</th>
                                    <th width="25%" style="background-color: #85929E;color: white;">Approval Stage Status :</th>
                                    <th width="25%" style="background-color: #85929E;color: white;">Message :</th>
                                    <th width="15%" style="background-color: #85929E;color: white;">Date :</th>
                                    <th width="25%" style="background-color: #85929E;color: white;">Status By:</th>
                                 </tr>
                         <tr>
                                    <td>Raised</td>
                                    <td>Raised by 
                                      <?php     
                                             $sqlqwerty=mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id='$fetch->entered_by'");
                                             $fetchqwerty=mysqli_fetch_object($sqlqwerty);   ?>
                                          <?php echo "$fetchqwerty->fullname"; ?>
                                    </td>
                                    <td><?php echo $fetch->msg; ?></td>
                                    <td><?php $crtd=$fetch->created_on;
                                             echo date('Y-m-d',strtotime($crtd)); ?></td>
                                    <td>
                                       <?php     
                                             $sqlqwerty=mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id='$fetch->entered_by'");
                                             $fetchqwerty=mysqli_fetch_object($sqlqwerty);   ?>
                                          <?php echo "$fetchqwerty->fullname"; ?>
                                    </td>
                                 </tr>
                                 <?php                     
                                    $rsqlquery=mysqli_query($con,"SELECT * FROM `exp_journal_approval_rej` WHERE `journal_id`='$jrnlid'");
                                    $rcnt=mysqli_num_rows($rsqlquery);
                                    while($rdata=mysqli_fetch_object($rsqlquery))  {
                                    if($rcnt>0){
                                     // $rdata=mysqli_fetch_object($rsqlquery)
                                       ?>
                                 <?php if($rdata->pro_co_id !="0"){ ?>
                                 <tr>
                                    <td>
                                       <?php 
                                          if($rdata->pro_co_status =="1"){
                                            $status = "Approved";
                                          }elseif($rdata->pro_co_status =="2"){
                                            $status = "Cancelled";
                                          }elseif($rdata->pro_co_status =="3"){
                                            $status = "Rechecked";
                                          }
                                          echo $status;
                                          ?>
                                    </td>
                                    <td>Project Coordinator</td>
                                    <td><?php echo $rdata->pro_co_apprv_rsn;?></td>
                                    <td><?php echo $rdata->pro_co_appv_dt;?></td>
                                    <td>
                                       <?php
                                          $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$rdata->pro_co_id'");
                                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          echo $empnm = $fetchqwerty->fullname;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php }} ?>
                                 <?php 
                                    if($rcnt>0){
                                    if($rdata->depthd_id !="0"){ ?>
                                 <tr>
                                    <td>
                                       <?php 
                                          if($rdata->depthd_status =="1"){
                                          $status = "Approved";
                                          }elseif($rdata->depthd_status =="2"){
                                          $status = "Cancelled";
                                          }elseif($rdata->depthd_status =="3"){
                                            $status = "Rechecked";
                                          }
                                          echo $status;
                                          ?>
                                    </td>
                                    <td>Department Head</td>
                                    <td><?php echo $rdata->depthd_apprv_rsn;?></td>
                                    <td><?php echo $rdata->depthd_appv_dt;?></td>
                                    <td>
                                       <?php
                                          $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$rdata->depthd_id'");
                                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          echo $empnm = $fetchqwerty->fullname;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php } }?>
                                 <?php 
                                    if($rcnt>0){
                                    if($rdata->comm_emp_id !="0"){ ?>
                                 <tr>
                                    <td>
                                       <?php 
                                          if($rdata->comm_emp_status =="1"){
                                          $status = "Approved";
                                          }elseif($rdata->comm_emp_status =="2"){
                                          $status = "Cancelled";
                                          }elseif($rdata->comm_emp_status =="3"){
                                          $status = "Rechecked";
                                          }
                                          echo $status;
                                          ?>
                                    </td>
                                    <td>Commercial employee</td>
                                    <td><?php echo $rdata->comm_emp_apprv_rsn;?></td>
                                    <td><?php echo $rdata->comm_emp_appv_dt;?></td>
                                    <td>
                                       <?php
                                          $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$rdata->comm_emp_id'");
                                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          echo $empnm = $fetchqwerty->fullname;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php } }?>
                                 <?php  
                                    if($rcnt>0){
                                    if($rdata->comm_hd_id !="0"){ ?>
                                 <tr>
                                    <td>
                                       <?php 
                                          if($rdata->comm_hd_status =="1"){
                                          $status = "Approved";
                                          }elseif($rdata->comm_hd_status =="2"){
                                          $status = "Cancelled";
                                          }elseif($rdata->comm_hd_status =="3"){
                                              $status = "Rechecked";
                                            }
                                          echo $status;
                                          ?>
                                    </td>
                                    <td>Commercial Head</td>
                                    <td><?php echo $rdata->comm_hd_apprv_rsn;?></td>
                                    <td><?php echo $rdata->comm_hd_appv_dt;?></td>
                                    <td>
                                       <?php
                                          $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$rdata->comm_hd_id'");
                                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          echo $empnm = $fetchqwerty->fullname;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php } }?>
                                 <?php 
                                    if($rcnt>0){
                                    if($rdata->fin_emp_id !="0"){ ?>
                                 <tr>
                                    <td>
                                       <?php 
                                          if($rdata->fin_emp_status =="1"){
                                          $status = "Approved";
                                          }elseif($rdata->fin_emp_status =="2"){
                                          $status = "Cancelled";
                                          }elseif($rdata->fin_emp_status =="3"){
                                              $status = "Rechecked";
                                          }
                                          echo $status;
                                          ?>
                                    </td>
                                    <td>Finance Employee</td>
                                    <td><?php echo $rdata->fin_emp_apprv_rsn;?></td>
                                    <td><?php echo $rdata->fin_emp_appv_dt;?></td>
                                    <td>
                                       <?php
                                          $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$rdata->fin_emp_id'");
                                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          echo $empnm = $fetchqwerty->fullname;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php } }?>
                                 <?php 
                                    if($rcnt>0){
                                    if($rdata->fin_hd_id !="0"){ ?>
                                 <tr>
                                    <td>
                                       <?php 
                                          if($rdata->fin_hd_status =="1"){
                                          $status = "Approved";
                                          }elseif($rdata->fin_hd_status =="2"){
                                          $status = "Cancelled";
                                          }elseif($rdata->fin_hd_status =="3"){
                                          $status = "Rechecked";
                                          }
                                          echo $status;
                                          ?>
                                    </td>
                                    <td>Finance Head</td>
                                    <td><?php echo $rdata->fin_hd_apprv_rsn;?></td>
                                    <td><?php echo $rdata->fin_hd_appv_dt;?></td>
                                    <td>
                                       <?php
                                          $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$rdata->fin_hd_id'");
                                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          echo $empnm = $fetchqwerty->fullname;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php } }?>
                                 <?php 
                                    if($rcnt>0){
                                       ?>
                                 <tr>
                                    <td>Raised</td>
                                    <td>Raised by 
                                      <?php     
                                          $sqlqwerty=mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id='$fetch->entered_by'");
                                             $fetchqwerty=mysqli_fetch_object($sqlqwerty);   ?>
                                       <?php echo "$fetchqwerty->fullname"; ?>
                                    </td>
                                    <td><?php echo $fetch->msg; ?></td>
                                    <td><?php $crtd=$fetch->created_on;
                                             echo date('Y-m-d',strtotime($crtd)); ?></td>
                                    <td>
                                       <?php     
                                             $sqlqwerty=mysqli_query($con,"SELECT fullname FROM `mstr_emp` WHERE id='$fetch->entered_by'");
                                             $fetchqwerty=mysqli_fetch_object($sqlqwerty);   ?>
                                          <?php echo "$fetchqwerty->fullname"; ?>
                                    </td>
                                 </tr>
                                 <?php } ?>
                                 <?php } ?>
                                 <?php                     
                                    $sqlquery=mysqli_query($con,"SELECT * FROM `exp_journal_approval` WHERE `journal_id`='$jrnlid'");

                                    $cnt=mysqli_num_rows($sqlquery);
                                    if($cnt>0){
                                      $data=mysqli_fetch_object($sqlquery) ?>
                                 <?php if($data->pro_co_id !="0"){ ?>
                                 <tr>
                                    <td>
                                       <?php 
                                          if($data->pro_co_status =="1"){
                                            $status = "Approved";
                                          }elseif($data->pro_co_status =="2"){
                                            $status = "Cancelled";
                                          }
                                          echo $status;
                                          ?>
                                    </td>
                                    <td>Project Coordinator</td>
                                    <td><?php echo $data->pro_co_apprv_rsn;?></td>
                                    <td><?php echo $data->pro_co_appv_dt;?></td>
                                    <td>
                                       <?php
                                          $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$data->pro_co_id'");
                                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          echo $empnm = $fetchqwerty->fullname;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php  }?>
                                 <?php 
                                    if($data->depthd_id !="0"){ ?>
                                 <tr>
                                    <td>
                                       <?php 
                                          if($data->depthd_status =="1"){
                                            $status = "Approved";
                                          }elseif($data->depthd_status =="2"){
                                            $status = "Cancelled";
                                          }
                                          echo $status;
                                          ?>
                                    </td>
                                    <td>Department Head</td>
                                    <td><?php echo $data->depthd_apprv_rsn;?></td>
                                    <td><?php echo $data->depthd_appv_dt;?></td>
                                    <td>
                                       <?php
                                          $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$data->depthd_id'");
                                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          echo $empnm = $fetchqwerty->fullname;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php  }?>
                                 <?php 
                                    if($data->comm_emp_id !="0"){ ?>
                                 <tr>
                                    <td>
                                       <?php 
                                          if($data->comm_emp_status =="1"){
                                            $status = "Approved";
                                          }elseif($data->comm_emp_status =="2"){
                                            $status = "Cancelled";
                                          }
                                          echo $status;
                                          ?>
                                    </td>
                                    <td>Commercial employee</td>
                                    <td><?php echo $data->comm_emp_apprv_rsn;?></td>
                                    <td><?php echo $data->comm_emp_appv_dt;?></td>
                                    <td>
                                       <?php
                                          $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$data->comm_emp_id'");
                                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          echo $empnm = $fetchqwerty->fullname;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php  }?>
                                 <?php 
                                    if($data->comm_hd_id !="0"){ ?>
                                 <tr>
                                    <td>
                                       <?php 
                                          if($data->comm_hd_status =="1"){
                                            $status = "Approved";
                                          }elseif($data->comm_hd_status =="2"){
                                            $status = "Cancelled";
                                          }
                                          echo $status;
                                          ?>
                                    </td>
                                    <td>Commercial Head</td>
                                    <td><?php echo $data->comm_hd_apprv_rsn;?></td>
                                    <td><?php echo $data->comm_hd_appv_dt;?></td>
                                    <td>
                                       <?php
                                          $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$data->comm_hd_id'");
                                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          echo $empnm = $fetchqwerty->fullname;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php  }?>
                                 <?php 
                                    if($data->fin_emp_id !="0"){ ?>
                                 <tr>
                                    <td>
                                       <?php 
                                          if($data->fin_emp_status =="1"){
                                            $status = "Approved";
                                          }elseif($data->fin_emp_status =="2"){
                                            $status = "Cancelled";
                                          }
                                          echo $status;
                                          ?>
                                    </td>
                                    <td>Finance Employee</td>
                                    <td><?php echo $data->fin_emp_apprv_rsn;?></td>
                                    <td><?php echo $data->fin_emp_appv_dt;?></td>
                                    <td>
                                       <?php
                                          $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$data->fin_emp_id'");
                                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          echo $empnm = $fetchqwerty->fullname;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php  }?>
                                 <?php 
                                    if($data->fin_hd_id !="0"){ ?>
                                 <tr>
                                    <td>
                                       <?php 
                                          if($data->fin_hd_status =="1"){
                                            $status = "Approved";
                                          }elseif($data->fin_hd_status =="2"){
                                            $status = "Cancelled";
                                          }
                                          echo $status;
                                          ?>
                                    </td>
                                    <td>Finance Head</td>
                                    <td><?php echo $data->fin_hd_apprv_rsn;?></td>
                                    <td><?php echo $data->fin_hd_appv_dt;?></td>
                                    <td>
                                       <?php
                                          $sqlqwerty=mysqli_query($con,"SELECT fullname from `mstr_emp` WHERE id='$data->fin_hd_id'");
                                          $fetchqwerty=mysqli_fetch_object($sqlqwerty);
                                          echo $empnm = $fetchqwerty->fullname;
                                          ?>
                                    </td>
                                 </tr>
                                 <?php  }?>
                                 <?php  
                                    }else{ ?>
                                 <tr>
                                    <th colspan="4"  class="text-center"> No Records Found...</th>
                                 </tr>
                                 <?php } ?>
                              </table>
                  <?php } ?>
                  </div>
               <!-- /.table-responsive -->
               </div>
            <!-- /.panel-body -->
            </div>
         </div>              
      <!-- //Body Ends Here -->      
      </div>
   </body>
</html>
<?php
   $content = ob_get_contents();
   ob_end_clean();
   $mpdf->watermarkTextAlpha = 0.1;
   $mpdf->WriteHTML($content);
   // D is for download, I is for browser output, F is for local save, S is to return as string.
   $mpdf->Output("expense_sheet".date("Y-m-d").".pdf", 'D');
   //out put in browser below output function
   $mpdf->Output();
?>