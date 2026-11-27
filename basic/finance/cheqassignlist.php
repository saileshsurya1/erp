<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cheque Assign : Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>

    <!--//Clock-->

    <script>
    $(document).ready(function(){
      startclock ();
    })
    </script>
    <script>
      $(document).ready(function(){
        //Pagination numbers
        $('#dlrtbl,#dolrtbl,#dollartbl,#chqrchk,#chqecr').DataTable({
        //Pagination numbers
          dom: 'lBfrtip',
          pagingType: "simple_numbers",
          //scrollX: true,
          buttons: [
            {extend: 'copy'},
            {extend: 'csv'},
            {extend: 'excel'},
            {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
            {extend: 'print',
              customize: function(win) {
                $(win.document.body).addClass('white-bg');
                $(win.document.body).css('font-size', '10px');
                $(win.document.body).find('table')
                    .addClass('compact')
                    .css('font-size', 'inherit');
                }
            }
          ]
        });
      });
    </script>
  </head>
  <body>
    <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>
      <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12">
                     <h4 class="page-header alert-success p-3">Cheque Assign List</h4>
                     <?php 
                        $sessionid=$_SESSION['ERP_SESS_ID'];
                        $pdate = date('Y-m-d');
                        ?>
                  </div>
                  <!-- /.col-lg-12 -->
               </div>

               <div class ="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel panel-default">
                        <div class="panel-body">
                           <!-- uy -->
                           <div class="border-0 m-0 panel panel-info tabbed-panel">
                              <div class="panel-heading clearfix">
                                 <ul class="nav nav-tabs" style="font-weight: bold">
                                    <li class="active"><a href="#tab-primary-1" data-toggle="tab">
                                       <?php
                                          $result = mysqli_query($con,"SELECT COUNT(x.id) AS all_num,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x 
                                            LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno 
                                            LEFT JOIN fin_payment_entry p ON p.id=q.payent_id 
                                            WHERE x.`status`='1' AND x.`prps_rl_nm`='1' AND (x.`approvestatus`='1' OR p.pay_approval_stat='2') AND x.`recvdstatus`='2' ORDER BY x.`id` DESC");
                                          
                                          $total_results = mysqli_fetch_object($result); ?>
                                       All (<?php echo $total_results->all_num;?>)</a>
                                    </li>
                                    <li><a href="#tab-primary-2" data-toggle="tab">
                                       <?php
                                          $result = mysqli_query($con,"SELECT COUNT(x.id) as total_live FROM `chqissueentry` x WHERE x.`status`='1' AND x.`prps_rl_nm`='1' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND x.`assign_status` IN ('0','1','2') AND NOT EXISTS (SELECT p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id=q.payent_id AND p.pay_approval_stat='2' AND q.chqno=x.id) ORDER BY x.`id` DESC");
                                          $total_results = mysqli_fetch_object($result); ?>
                                       Live Cheques (<?php echo $total_results->total_live; ?>)</a>
                                    </li>
                                    <li><a href="#tab-primary-3" data-toggle="tab">
                                       <?php
                                          $result = mysqli_query($con,"SELECT COUNT(x.id) AS total_complit, p.pay_approval_stat, q.payent_id, q.chqno FROM `chqissueentry` x 
                                            LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno 
                                            LEFT JOIN fin_payment_entry p ON p.id=q.payent_id 
                                            WHERE x.`status`='1' AND x.`prps_rl_nm`='1' AND x.`approvestatus`='1' AND p.pay_approval_stat='2' AND x.`recvdstatus`='2' AND x.`assign_status`='2'ORDER BY x.`id` DESC");
                                          $total_results = mysqli_fetch_object($result); ?>
                                       Completed Cheques (<?php echo $total_results->total_complit; ?>)</a>
                                    </li>
                                    <li><a href="#tab-primary-4" data-toggle="tab">
                                       <?php
                                          $result = mysqli_query($con,"SELECT COUNT(id) as total_cncl FROM `chqissueentry` WHERE `status`='1' and `prps_rl_nm`='1' AND `approvestatus`='1' AND `recvdstatus`='2' AND `assign_status`='3' ORDER BY `id` DESC");
                                          $total_results = mysqli_fetch_object($result); ?>
                                       Cancel Cheques (<?php echo $total_results->total_cncl; ?>)</a>
                                    </li>
                                    <?php
                                       // $pndngassign_status='';
                                       // $assignassign_status="";
                                       // $recheckid="";
                                       // $commhdid = array("327","18","328"); // Commercial Dept Approval IDs
                                       //   // Ashutosh=327   sisr sir = 18  Sambit=328
                                       // $finempid = array("281","74","216"); // Financial Dept Approval IDs   
                                       //   // lalit sir =216    Bikash Sir=281   Sushant sir=74
                                       // //$finhdid = array("13","8");    // Financial Dept Approval IDs
                                       //   // Sambit = 328  Aurobinda sir=13  Jems sir=8 43=samarendra sangram sir
                                       // if (in_array($_SESSION['ERP_SESS_ID'], $commhdid)) {
                                       //   $pndngassign_status="0";
                                       //   //$assignassign_status="1";
                                       //   $assignassign_status="AND (x.assign_status='1' or x.assign_status='2')";
                                       //   $recheckid="4";
                                       // }
                                       // else if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {
                                       //   $pndngassign_status="1";
                                       //   $assignassign_status="AND x.assign_status='2'";
                                       //   //$pndngassign_status=" AND x.`aprvl_status`= '1' ";
                                       // }
                                       /////////////////////////////////////////////////////////////////////////// 
                                       $pndngassign_status='';
                                       $assignassign_status="";
                                       $recheckid="";
                                       $fstadm_apvlstg = array("52"); // First Stage Approval IDs
                                                               // Uttam Kumar Mishra=52 
                                       //$purchase_hedid = array("82"); // Purchase Dept Head Approval IDs
                                       ////////Purchase Dept Head Approval IDs /////////
                                       $get_purchs_hdid= mysqli_query($con, "SELECT ref_id, emp_name FROM `hr_employee_service_register` WHERE `department_id`='10' AND `hierarchy_level`='1' ");
                                       while($ftch_purchs_hdid = mysqli_fetch_object($get_purchs_hdid)){
                                         if($ftch_purchs_hdid->ref_id=='0'){
                                           $get_prhedempid= mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$ftch_purchs_hdid->emp_name' AND status='1' ");
                                           $ftch_prhedempid = mysqli_fetch_object($get_prhedempid);
                                           $purchase_hedid = $ftch_prhedempid->id;
                                       
                                         }else{
                                           $get_prhed_msempid= mysqli_query($con, "SELECT * FROM `mstr_emp_type` WHERE `emp_id`='$ftch_purchs_hdid->ref_id' AND status='1' ");
                                           $ftch_prhed_msempid = mysqli_fetch_object($get_prhedempid);
                                            $purchase_hedid = $ftch_prhed_msempid->emp_id;
                                         }
                                       }
                                       //echo $aprvrid;
                                       ///////////////Purchase Dept Head Approval IDs //////////////   
                                       
                                       if (in_array($_SESSION['ERP_SESS_ID'], $fstadm_apvlstg)) {
                                         $pndngassign_status="0";
                                         $assignassign_status="AND (x.assign_status='1')";
                                         $recheckid="4";
                                       }
                                       else if ($_SESSION['ERP_SESS_ID']==$purchase_hedid) {
                                         $pndngassign_status="1";
                                         $assignassign_status="AND x.assign_status='2'";
                                       }
                                       ?>
                                    <li><a href="#tab-primary-5" data-toggle="tab">
                                       <?php
                                          // $result = mysqli_query($con,"SELECT COUNT(x.id) AS totl_asign FROM `chqissueentry` x 
                                          //   LEFT JOIN `chq_asgn_po_aprvl` d ON x.`id`=d.`chq_isue_id` 
                                          //   WHERE x.`status`='1' AND x.`prps_rl_nm`='1' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND d.`aprvr_id`='$sessionid' and d.`aprvr_stg`='1' ".$assignassign_status." ORDER BY x.`id` DESC ");
                                          $result = mysqli_query($con,"SELECT COUNT(x.id) AS totl_asign FROM `chqissueentry` x
                                            WHERE x.`status`='1' AND x.`prps_rl_nm`='1' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND x.`rcvdby`= '$sessionid' ORDER BY x.`id` DESC ");
                                          $total_results = mysqli_fetch_object($result); ?>
                                       My Assigns (<?php echo $total_results->totl_asign; ?>)</a>
                                    </li>
                                    <li><a href="#tab-primary-6" data-toggle="tab">
                                       <?php
                                          $result = mysqli_query($con,"SELECT COUNT(id) as total_pending FROM `chqissueentry` WHERE `status`='1' AND `prps_rl_nm`='1' AND `approvestatus`='1' AND `recvdstatus`='2' AND `assign_status`='$pndngassign_status' order by `id` DESC ");
                                          $total_results = mysqli_fetch_object($result); ?>
                                       My Pendings (<?php echo $total_results->total_pending; ?>)</a>
                                    </li>
                                    <li><a href="#tab-primary-7" data-toggle="tab">
                                       <?php
                                          $result = mysqli_query($con,"SELECT COUNT(id) as total_rechk FROM `chqissueentry` WHERE `status`='1' AND `prps_rl_nm`='1' AND `approvestatus`='1' AND `recvdstatus`='2' AND `assign_status`='$recheckid' ORDER BY `id` DESC ");
                                          $total_results = mysqli_fetch_object($result);?>
                                       My Rechecks (<?php echo $total_results->total_rechk; ?>)</a>
                                    </li>
                                 </ul>
                              </div>
                              <!--------start all------------->                        
                              <div class="panel-body">
                                 <div class="tab-content">
                                    <div class="tab-pane fade in active" id="tab-primary-1">
                                       <div class="table-responsive">
                                          <table id="dlrtbl" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Req no.</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Assign Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x 
                                                   LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno 
                                                   LEFT JOIN fin_payment_entry p ON p.id=q.payent_id 
                                                   LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id`
                                                   LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                                                   LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                                                   LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                                                   LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` 
                                                   WHERE x.`status`='1' and x.`prps_rl_nm`='1' AND (x.`approvestatus`='1' OR p.pay_approval_stat='2') AND x.`recvdstatus`='2' ORDER BY x.`id` DESC");
                                                   $total_results = mysqli_num_rows($result);
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))
                                                   { 
                                                     $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php  echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm; ?></td>
                                                   <td><?php  echo $fetch->no_ofchq; ?></td>
                                                   <td><?php  echo $fetch->amount; ?></td>
                                                   <td><?php  echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <td>
                                                      <?php 
                                                         if($fetch->prps_typ==0){
                                                           echo $fetch->party_other_nm;
                                                         }else{
                                                         $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                         $res = mysqli_query($con, $sql);
                                                         $fthsplr = mysqli_fetch_object($res);
                                                         $suplrnm=$fthsplr->supplier_name;
                                                         echo $suplrnm;
                                                         } ?>
                                                      </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->approvestatus=='1' && $fetch->validupto >= $pdate && $fetch->pay_approval_stat!='2'){ echo "<span style='color:green'>Live</span>"; } 
                                                         if($fetch->approvestatus=='1' && $fetch->pay_approval_stat=='2'){ echo "<span style='color:green'>Completed</span>"; } ?>
                                                   </th>
                                                   <th>
                                                      <?php
                                                         if($fetch->assign_status==0){ echo "<span style='color:orange'> Pending </span>"; }
                                                         if($fetch->assign_status==1){ echo "<span style='color:blue'> Submitted </span>"; }
                                                         if($fetch->assign_status==2){ echo "<span style='color:green'> Assigned </span>"; }
                                                         if($fetch->assign_status==3){ echo "<span style='color:red'> Cancel </span>"; }
                                                         if($fetch->assign_status==4){ echo "<span style='color:brown'> Recheck 
                                                           </span>"; } ?>
                                                   </th>
                                                   <td>
                                                 <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" class="text-decoration-none">
                                                    <button type="button" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> View</button>
                                                 </a>
                                                   </td>
                                                </tr>
                                                <?php $st++; 
                                                   }       // Error Message For Record Not Found. 
                                                   ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!---------End All------------>
                                    <!---------start Live Cheque----------->
                                    <div class="tab-pane fade" id="tab-primary-2">
                                       <div class="table-responsive">
                                          <table id="dolrtbl" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Req no.</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Assign Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x 
                                                     LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                                                     LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                                                     LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                                                     LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                                                     LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` 
                                                     WHERE x.`status`='1' AND x.`prps_rl_nm`='1' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND x.`assign_status` IN ('0','1','2') AND NOT EXISTS (SELECT p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id=q.payent_id AND p.pay_approval_stat='2' AND q.chqno=x.id) ORDER BY x.`id` DESC ");
                                                   $total_results = mysqli_num_rows($result);
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))  
                                                   { $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm;?></td>
                                                   <td><?php echo $fetch->no_ofchq; ?></td>
                                                   <td><?php echo $fetch->amount; ?></td>
                                                   <td><?php echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <th>
                                                      <?php 
                                                         if($fetch->prps_typ==0){
                                                           echo $fetch->party_other_nm;
                                                         }else{
                                                          $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                           $res = mysqli_query($con, $sql);
                                                           $fthsplr = mysqli_fetch_object($res);
                                                           $suplrnm=$fthsplr->supplier_name;
                                                           echo $suplrnm;
                                                         } ?>
                                                   </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->approvestatus=='1'){ echo "<span style='color:green'>Live</span>";} ?>
                                                   </th>
                                                   <th>
                                                      <?php
                                                         if($fetch->assign_status==0){ echo "<span style='color:orange'> Pending </span>"; }
                                                         if($fetch->assign_status==1){ echo "<span style='color:blue'> Submitted </span>"; }
                                                         if($fetch->assign_status==2){ echo "<span style='color:green'> Assigned </span>"; } ?>
                                                   </th>
                                                   <td>
                                                <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" class="text-decoration-none">
                                                    <button type="button" class="btn btn-primary btn-xs mb-1 mr-1"><i class="fa fa-eye"></i> View</button>
                                                 </a>               
                                         
                                                   </td>
                                                </tr>
                                                <?php $st++;
                                                   } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!--------End Live Cheque------->  
                                    <!--------Start Completed Cheques------->   
                                    <div class="tab-pane fade" id="tab-primary-3">
                                       <div class="table-responsive">
                                          <table id="dollartbl" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Req no.</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Assign Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x 
                                                   LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno 
                                                   LEFT JOIN fin_payment_entry p ON p.id=q.payent_id 
                                                   LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id`
                                                   LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                                                   LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                                                   LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                                                   LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` 
                                                   WHERE x.`status`='1' AND x.`prps_rl_nm`='1' AND x.`approvestatus`='1' AND p.pay_approval_stat='2' AND x.`recvdstatus`='2' AND x.`assign_status`='2'ORDER BY x.`id` DESC");
                                                   $total_results = mysqli_num_rows($result); 
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))  
                                                   { $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm; ?></td>
                                                   <td><?php echo $fetch->no_ofchq; ?></td>
                                                   <td><?php echo $fetch->amount; ?></td>
                                                   <td><?php echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <th>
                                                      <?php 
                                                         if($fetch->prps_typ==0){
                                                           echo $fetch->party_other_nm;
                                                         }else{
                                                           $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                           $res = mysqli_query($con, $sql);
                                                           $fthsplr = mysqli_fetch_object($res);
                                                           $suplrnm=$fthsplr->supplier_name;
                                                           echo $suplrnm;
                                                         } ?>
                                                   </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->approvestatus=='1' && $fetch->pay_approval_stat=='2'){ echo "<span style='color:green'>Completed</span>"; } ?>
                                                   </th>
                                                   <th>
                                                      <?php
                                                         if($fetch->assign_status==0){ echo "<span style='color:orange'> Pending </span>"; }
                                                         if($fetch->assign_status==1){ echo "<span style='color:blue'>Submitted </span>"; }
                                                         if($fetch->assign_status==3){ echo "<span style='color:red'> Cancel </span>"; }
                                                         if($fetch->assign_status==4){ echo "<span style='color:brown'> Recheck</span>"; }
                                                         if($fetch->assign_status==2){ echo "<span style='color:green'> Assigned </span>"; } ?>
                                                   </th>
                                                   <td>
                                                      <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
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
                                    <!--------End Completed Cheques------->  
                                    <!--------Start Cancel Cheques------->  
                                    <div class="tab-pane fade" id="tab-primary-4">
                                       <div class="table-responsive">
                                          <table id="chqecr" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Req no.</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Assign Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x 
                                                     LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                                                     LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                                                     LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                                                     LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                                                     LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` 
                                                     WHERE x.`status`='1' AND x.`prps_rl_nm`='1' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND `assign_status`='3' ORDER BY x.`id` DESC "); 
                                                   $total_results = mysqli_num_rows($result);
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))  
                                                   { $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm;?></td>
                                                   <td><?php echo $fetch->no_ofchq; ?></td>
                                                   <td><?php echo $fetch->amount; ?></td>
                                                   <td><?php echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <th>
                                                      <?php 
                                                         if($fetch->prps_typ==0){
                                                           echo $fetch->party_other_nm;
                                                         }else{
                                                           $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                           $res = mysqli_query($con, $sql);
                                                           $fthsplr = mysqli_fetch_object($res);
                                                           $suplrnm=$fthsplr->supplier_name;
                                                           echo $suplrnm;
                                                         } ?>
                                                   </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->approvestatus=='1'){ echo "<span style='color:green'> Live </span>"; } 
                                                         ?>
                                                   </th>
                                                   <th>
                                                      <?php
                                                         if($fetch->assign_status==0){ echo "<span style='color:orange'> Pending </span>"; }
                                                         if($fetch->assign_status==1){ echo "<span style='color:blue'>Submitted </span>"; }
                                                         if($fetch->assign_status==3){ echo "<span style='color:red'> Cancel </span>"; }
                                                         if($fetch->assign_status==4){ echo "<span style='color:brown'> Recheck</span>"; }
                                                         if($fetch->assign_status==2){ echo "<span style='color:green'> Assigned </span>"; } ?>
                                                   </th>
                                                   <td>
                                                      <?php
                                                         if($fetch->assign_status==0){  ?>
                                                      <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a><!-- 
                                                         <a href="cheqassignview.php?id=<?php // echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> -->
                                                      <?php
                                                         }else if($fetch->assign_status==1){ ?>
                                                      <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                                      <?php
                                                         }else if($fetch->assign_status==3 || $fetch->assign_status==2){ ?>
                                                      <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                                      <?php } ?>
                                                   </td>
                                                </tr>
                                                <?php $st++;
                                                   } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!--------End Cancel Cheques-------> 
                                    <!-----start My Assigns------>
                                    <div class="tab-pane fade" id="tab-primary-5">
                                       <div class="table-responsive">
                                          <table id="chqrchk" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Req no.</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Assign Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   // $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x 
                                                   //   LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                                                   //   LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                                                   //   LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                                                   //   LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                                                   //   LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id`
                                                   //   WHERE x.`status`='1' AND x.`prps_rl_nm`='1' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND d.`aprvr_id`='$sessionid' and d.`aprvr_stg`='1' ".$assignassign_status." ORDER BY x.`id` DESC ");
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x 
                                                     LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                                                     LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                                                     LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                                                     LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                                                     LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id`
                                                     WHERE x.`status`='1' AND x.`prps_rl_nm`='1' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND x.`rcvdby`= '$sessionid' ORDER BY x.`id` DESC ");
                                                   $total_results = mysqli_num_rows($result);
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))  
                                                   { $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm; ?></td>
                                                   <td><?php echo $fetch->no_ofchq; ?></td>
                                                   <td><?php echo $fetch->amount; ?></td>
                                                   <td><?php echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <th>
                                                      <?php 
                                                         if($fetch->prps_typ==0){
                                                           echo $fetch->party_other_nm;
                                                         }else{
                                                          $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                           $res = mysqli_query($con, $sql);
                                                           $fthsplr = mysqli_fetch_object($res);
                                                           $suplrnm=$fthsplr->supplier_name;
                                                           echo $suplrnm;
                                                         } ?>
                                                   </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->approvestatus=='1'){ echo "<span style='color:green'> Live </span>"; } ?> 
                                                   </th>
                                                   <th>
                                                      <?php
                                                         if($fetch->assign_status==0){ echo "<span style='color:orange'> Pending </span>"; }
                                                         if($fetch->assign_status==1){ echo "<span style='color:blue'>Submitted </span>"; }
                                                         if($fetch->assign_status==3){ echo "<span style='color:red'> Cancel </span>"; }
                                                         if($fetch->assign_status==4){ echo "<span style='color:brown'> Recheck </span>"; }
                                                         if($fetch->assign_status==2){ echo "<span style='color:green'> Assigned </span>"; } ?>
                                                   </th>
                                                   <td>
                                                      <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                                      <?php
                                                         //if($fetch->assign_status==0){  ?>
                                                      <!-- <a href="cheqassignentry.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Assign</b></a>
                                                         <a href="cheqassignview.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> -->
                                                      <?php
                                                         //}else if($fetch->assign_status==1){ ?>   <!-- prev page name == cheqassigneditlist.php  -->
                                                      <!-- <a href="cheqassignentry.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Edit</b></a> 
                                                         <a href="cheqassignview.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> --> 
                                                      <?php
                                                         //}else if($fetch->assign_status==3 || $fetch->assign_status==2){ ?>
                                                      <!-- <a href="cheqassignview.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> -->
                                                      <?php 
                                                         //} ?>
                                                   </td>
                                                </tr>
                                                <?php $st++; 
                                                   }
                                                   ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!-----end My Assigns------>
                                    <!-----start My Pendings------> 
                                    <div class="tab-pane fade" id="tab-primary-6">
                                       <div class="table-responsive">
                                          <table id="chqrchk" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Req no.</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Assign Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x 
                                                       LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                                                       LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                                                       LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                                                       LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                                                       LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id`
                                                       WHERE x.`status`='1' AND x.`prps_rl_nm`='1' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND x.`assign_status`='$pndngassign_status' ORDER BY x.`id` DESC ");
                                                   $total_results = mysqli_num_rows($result);        
                                                   if($total_results>0){
                                                   $st=1;
                                                     while($fetch=mysqli_fetch_object($result))  
                                                     { $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm; ?> </td>
                                                   <td><?php echo $fetch->no_ofchq; ?></td>
                                                   <td><?php echo $fetch->amount; ?></td>
                                                   <td><?php echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <th>
                                                      <?php 
                                                         if($fetch->prps_typ==0){
                                                           echo $fetch->party_other_nm;
                                                         }else{
                                                           $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                           $res = mysqli_query($con, $sql);
                                                           $fthsplr = mysqli_fetch_object($res);
                                                           $suplrnm=$fthsplr->supplier_name;
                                                           echo $suplrnm;
                                                         } ?>
                                                   </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->approvestatus=='1'){ echo "<span style='color:green'> Live </span>"; } ?> 
                                                   </th>
                                                   <th>
                                                      <?php
                                                         if($fetch->assign_status==0){ echo "<span style='color:orange'> Pending </span>"; }
                                                         if($fetch->assign_status==1){ echo "<span style='color:blue'>Submitted </span>"; }
                                                         if($fetch->assign_status==3){ echo "<span style='color:red'> Cancel </span>"; }
                                                         if($fetch->assign_status==4){ echo "<span style='color:brown'> Recheck </span>"; }
                                                         if($fetch->assign_status==2){ echo "<span style='color:green'> Assigned </span>"; } ?>
                                                   </th>
                                                   <td>
                                                      <?php
                                                         if($fetch->assign_status==0){  ?>
                                                      <a href="cheqassignentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Assign</b></a>
                                                      <!-- <a href="cheqassignview.php?id=<?php // echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>--><!-- 
                                                         <a href="cheqassignview.php?id=<?php // echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> -->
                                                      <?php
                                                         }else if($fetch->assign_status==1){ ?>   <!-- prev page name == cheqassigneditlist.php  -->
                                                      <!-- <a href="cheqassignentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Edit</b></a> -->
                                                      <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View & Approve</b></a>
                                                      <?php
                                                         }else if($fetch->assign_status==3 || $fetch->assign_status==2){ ?>
                                                      <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                                      <?php 
                                                         } ?>
                                                   </td>
                                                </tr>
                                                <?php $st++; 
                                                   }
                                                   } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!-----end My Pendings------>
                                    <!-----start Recheck------> 
                                    <div class="tab-pane fade" id="tab-primary-7">
                                       <div class="table-responsive">
                                          <table id="chqrchk" class="table table-striped table-hover table-bordered">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Req no.</th>
                                                   <th>CHQ No.</th>
                                                   <th>Amount</th>
                                                   <th>Issue Dt.</th>
                                                   <th>CHQ Type</th>
                                                   <th>Party/Client</th>
                                                   <th>Cheque Status</th>
                                                   <th>Assign Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq` FROM `chqissueentry` x 
                                                       LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                                                       LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                                                       LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                                                       LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                                                       LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` 
                                                       WHERE x.`status`='1' AND x.`prps_rl_nm`='1' AND x.`approvestatus`='1' AND x.`recvdstatus`='2' AND x.`assign_status`='$recheckid' ORDER BY x.`id` DESC ");
                                                   
                                                   $total_results = mysqli_num_rows($result);
                                                   
                                                   $st=1;
                                                   while($fetch=mysqli_fetch_object($result))
                                                   { 
                                                     $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php echo $st; ?></td>
                                                   <td><?php echo $fetch->chquniqnm; ?> </td>
                                                   <td><?php echo $fetch->chqno; ?></td>
                                                   <td><?php echo $fetch->amount; ?></td>
                                                   <td><?php echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->chqtyp; ?></td>
                                                   <th>
                                                      <?php 
                                                         if($fetch->prps_typ==0){
                                                           echo $fetch->party_other_nm;
                                                         }else{
                                                           $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                           $res = mysqli_query($con, $sql);
                                                           $fthsplr = mysqli_fetch_object($res);
                                                           $suplrnm=$fthsplr->supplier_name;
                                                           echo $suplrnm;
                                                         } ?>
                                                   </th>
                                                   <th>
                                                      <?php 
                                                         if($fetch->approvestatus=='1'){ echo "<span style='color:green'> Live </span>"; } ?> 
                                                   </th>
                                                   <th>
                                                      <?php
                                                         if($fetch->assign_status==0){ echo "<span style='color:orange'> Pending </span>"; }
                                                         if($fetch->assign_status==1){ echo "<span style='color:blue'>Submitted </span>"; }
                                                         if($fetch->assign_status==3){ echo "<span style='color:red'> Cancel </span>"; }
                                                         if($fetch->assign_status==4){ echo "<span style='color:brown'> Recheck </span>"; }
                                                         if($fetch->assign_status==2){ echo "<span style='color:green'> Assigned </span>"; } ?>
                                                   </th>
                                                   <td>
                                                      <?php
                                                         if($fetch->assign_status==4){ ?>   <!-- prev page name == cheqassigneditlist.php  -->
                                                      <a href="cheqassignentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Edit</b></a> 
                                                      <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> 
                                                      <?php
                                                         } ?>
                                                      <?php
                                                         if($fetch->assign_status==0){  ?>
                                                      <a href="cheqassignentry.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Assign</b></a>
                                                      <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a><!-- 
                                                         <a href="cheqassignview.php?id=<?php // echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> -->
                                                      <?php
                                                         }else if($fetch->assign_status==1){ ?>   <!-- prev page name == cheqassigneditlist.php  -->
                                                      <!-- <a href="cheqassignentry.php?id=<?php //echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>Edit</b></a> -->
                                                      <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View & Approve</b></a>
                                                      <?php
                                                         }else if($fetch->assign_status==3 || $fetch->assign_status==2){ ?>
                                                      <a href="cheqassignview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                                      <?php 
                                                         } ?>
                                                   </td>
                                                </tr>
                                                <?php $st++; 
                                                   }
                                                   ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!-----end Recheck------>                                
                                 </div>
                              </div>
                           </div>
                           <!-- uy -->
                           <!-- /.table-responsive -->
                        </div>
                        <!-- panel body ends-->
                     </div>
                  </div>
               </div><!-- /row ends here -->
            </section>
         </div>
         <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->   
    <script src="../js/startmin.js"></script>
  </body>
</html>