<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module <Module name for which is it used>
   # Page Name: cheqduelist.php <self page name>
   # About Page: Show cheque pending list , default list , completed list ,expire list.
   
   # Creation By: Sambit Kumar Pati <who created the page>
   # Creation Date: 2021-08-20 <page creation date>
   
   # Modification By: Puja Verma
   # Modification Date: 2022-07-13
   
   # Linked Page(s): NA
   # Database Tables: chqissueentry
   
   -->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Cheque Report : Suryam Group</title>
   
      <!-- Bootstrap Core CSS -->
      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../css/startmin.css" rel="stylesheet">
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
      <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
      <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <!--Choosen typing select style-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href=
         "https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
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
           $('#dlrtbl,#dolrtbl,#chqrchk,#chqecr').DataTable({
           dom: 'lBfrtip',
                 scrollY: 300,
                 scrollX: true,
                 buttons: [
                     'csv', 'excel', 'pdf', 'print'
                 ]
                 
           });
         });
         $(document).ready(function() {
         $('#dollartbl').DataTable({
            });
           });
           $(document).ready(function() {
         $('#dollartbl1').DataTable({
            });
           });
           $(document).ready(function() {
         $('#dollartbl2').DataTable({
            });
           });
      </script>
      <script>
         $(function(){
           $('#datepicker1, #datepicker2').datetimepicker({
             format:'YYYY-MM-DD',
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
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <h4 class="page-header alert-success p-3 fw-bolder">Cheque Report List</h4>
                        <?php
                        $whrliv=""; 
                        $whr = "";
                        $whrdeflt ="";
                        $prasentdt=date("Y-m-d");
                          if(isset($_GET['fdt']) || isset($_GET['tdt'])){
                            $fdt = $_GET['fdt'];
                            $tdt = $_GET['tdt'];
                            $fmfd=date("Y-m-d",strtotime($fdt));
                            $fmtd=date("Y-m-d",strtotime($tdt));
                            if (isset($_GET['fdt'])!="" AND isset($_GET['tdt'])!="") {
                            $whr .= " AND  x.validfrom BETWEEN '$fmfd' AND '$fmtd'";
                            $whrdeflt .= " AND x.validfrom <= '$prasentdt' AND  x.validfrom BETWEEN '$fmfd' AND '$fmtd'";
                            $whrliv .=" AND x.validfrom BETWEEN '$fmfd' AND '$fmtd' ";
                            }
                          }else{
                            $whr .= " AND  x.validfrom between DATE_FORMAT(current_date() ,'%Y-%m-01') and current_date()";
                            $whrdeflt .= " AND  x.validfrom <= '$prasentdt' AND  x.validfrom between DATE_FORMAT(current_date() ,'%Y-%m-01') and current_date()";
                            $whrliv .=" AND MONTH(x.validfrom)=MONTH(now()) AND YEAR(x.validfrom)=YEAR(now()) ";
                            //$whrliv=" x.validfrom >= (LAST_DAY(NOW()) + INTERVAL 1 DAY - INTERVAL 1 MONTH) AND x.validfrom <  (LAST_DAY(NOW()) + INTERVAL 1 DAY) ";
                            //created_at > DATE_SUB(NOW(), INTERVAL 1 MONTH)
                          }
                        ?>
                  </div>
               </div>
               <div class="row">
                  <form name='search' method='get'>
                     <div class="form-row">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <div class='input-group datetimepicker1' id='datepicker1'> 
                                 <input type="text"  name="fdt" id="fdt" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date" value="<?php if(isset($_GET['fdt']) || isset($_GET['tdt'])){ $fdt = $_GET['fdt'];  echo $fdt; } ?>">  
                                 <span class="input-group-addon">                          
                                 <span class="glyphicon glyphicon-calendar"></span>
                                 </span>               
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <div class='input-group datetimepicker1' id='datepicker2'> 
                                 <input type="text" name="tdt" id="tdt" placeholder="To Date" class="form-control" autocomplete="off"  placeholder="To Date" value="<?php if(isset($_GET['fdt']) || isset($_GET['tdt'])){ $tdt = $_GET['tdt']; echo $tdt; }?>">  <span class="input-group-addon">                          
                                 <span class="glyphicon glyphicon-calendar"></span>                        
                                 </span>               
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 mb-1">
                           <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success">
                           <?php 
                              if(isset($_GET['fdt']) || isset($_GET['tdt'])){ ?>
                           <a href="chequereport.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                           <?php } ?>
                        </div>
                     </div>
                  </form>
               </div>

               <div class ="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <div class="form-row">
                              <form method="POST" id="excelpdfrm">
                                 <input type="hidden" name="action" id="axntype" value="lcreport">
                                 <input type="hidden"  name="fdt" id="fdt" placeholder="From Date" class="form-control" autocomplete="off"  placeholder="From Date" value="<?php if(isset($_GET['fdt']) || isset($_GET['tdt'])){ $fdt = $_GET['fdt'];  echo $fdt; } ?>"> 
                                 <input type="hidden" name="tdt" id="tdt" placeholder="To Date" class="form-control" autocomplete="off"  placeholder="To Date" value="<?php if(isset($_GET['fdt']) || isset($_GET['tdt'])){ $tdt = $_GET['tdt']; echo $tdt; }?>">
                              </form>
                              <button type="submit" class="btn btn-primary mr-3" onclick="excelpdf(1)">PDF</button>
                              <button type="submit" class="btn btn-warning" onclick="excelpdf(2)">Excel</button>
                           </div>          
                        </div>

                        <div class="panel-body">
                           <div class="border-0 mb-0 panel panel-success tabbed-panel">
                              <div class="panel-heading clearfix">
                                 <div class="panel-title pull-left p-0">
                                    <ul class="nav nav-tabs fw-bolder">
                                       <li class="active"><a href="#Live" data-toggle="tab">
                                          <?php
                                             $result = mysqli_query($con,"SELECT COUNT(x.id) as total_live FROM `chqissueentry` x WHERE x.`status`='1'  AND x.`approvestatus`='1' AND x.validupto >= '$prasentdt' ".$whrliv." AND NOT EXISTS (SELECT p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id=q.payent_id AND p.pay_approval_stat='2' AND q.chqno=x.id) ORDER BY x.`id` DESC");
                                             $total_results = mysqli_fetch_object($result); 
                                             ?>
                                          Live(<?php echo $total_results->total_live; ?>)</a>
                                       </li>
                                       <li>
                                          <a href="#Completed" data-toggle="tab">
                                          <?php
                                             $result=mysqli_query($con,"SELECT COUNT(x.`id`) as totl_complit,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x 
                                               LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno 
                                               LEFT JOIN fin_payment_entry p ON p.id=q.payent_id 
                                               WHERE x.`status`='1' AND x.`approvestatus`='1' AND p.pay_approval_stat='2' AND x.`recvdstatus`='2' ".$whrliv." ORDER BY x.`id` DESC");
                                             $total_results = mysqli_fetch_object($result); 
                                             ?>
                                          Completed(<?php echo $total_results->totl_complit; ?>)</a>
                                       </li>
                                       <li>
                                          <a href="#Canceled" data-toggle="tab">
                                          <?php
                                             $result=mysqli_query($con,"SELECT COUNT(x.id) as totl_cnl FROM `chqissueentry` x WHERE x.`status`='1' AND x.approvestatus='2' ".$whrliv." ORDER BY x.id DESC");
                                             $total_results = mysqli_fetch_object($result); 
                                             ?>
                                          Cancel(<?php echo $total_results->totl_cnl; ?>)</a>
                                       </li>
                                       <li>
                                          <a href="#Due" data-toggle="tab">
                                          <?php
                                             $result=mysqli_query($con,"SELECT COUNT(x.`id`) as totl_due FROM `chqissueentry` x WHERE x.`status`='1' AND x.`approvestatus`='1' AND x.validupto >= '$prasentdt' ".$whrdeflt." AND NOT EXISTS (SELECT p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id=q.payent_id AND p.pay_approval_stat='2' AND q.chqno=x.id) ORDER BY x.`id` DESC ");
                                             $total_results = mysqli_fetch_object($result); ?> 
                                          Due(<?php echo $total_results->totl_due; ?>) </a>
                                       </li>
                                    </ul>
                                 </div>
                                 <div class="pull-right"></div>
                              </div>

                              <div class="panel-body">
                                 <div class="tab-content">
                                    <div class="tab-pane fade in active" id="Live">
                                       <div>
                                          <?php
                                             $result = mysqli_query($con,"SELECT sum(x.`amount`) as amnt FROM `chqissueentry` x WHERE x.`status`='1'  AND x.`approvestatus`='1' AND x.validupto >= '$prasentdt' ".$whrliv." AND NOT EXISTS (SELECT p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id=q.payent_id AND p.pay_approval_stat='2' AND q.chqno=x.id) ORDER BY x.`id` DESC");
                                             $fch=mysqli_fetch_object($result);
                                             $totlrslt = mysqli_num_rows($result);
                                             if($fch->amnt!=''){
                                               $amnt=$fch->amnt;
                                             }else{
                                               $amnt=0;
                                             }
                                             ?>
                                          <h5>Total Amount = <span style="color:blue"><b><?php echo $amnt; ?></b></span></h5>
                                       </div>
                                       <div class="table-responsive">
                                          <table id="dolrtbl" class="table table-striped table-hover table-bordered w-100">
                                             <thead class = "w-100">
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Organisation</th>
                                                   <th>Cheque No.</th>
                                                   <th>Cheque Issue Date</th>
                                                   <th>Amount</th>
                                                   <th>Bank</th>
                                                   <th>Account No</th>
                                                   <th>Benificiary Bame</th>
                                                   <th>Project</th>
                                                   <th>Due Date</th>
                                                   <th>Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody >
                                                <?php 
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`accnum`, b.`fullname`, c.`no_ofchq`,d.`organisation` as orgstn FROM `chqissueentry` x 
                                                     LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                                                     LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                                                     LEFT JOIN `fin_bank` a ON x.`bnkacountno`=a.`id` 
                                                     LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                                                     LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id`
                                                     LEFT JOIN prj_organisation d ON x.`organisation`=d.`id` 
                                                     WHERE x.`status`='1'  AND x.`approvestatus`='1' AND x.validupto >= '$prasentdt' ".$whrliv." AND NOT EXISTS (SELECT p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id=q.payent_id AND p.pay_approval_stat='2' AND q.chqno=x.id) ORDER BY x.`id` DESC ");
                                                     $total_results = mysqli_num_rows($result);
                                                     $i=0;
                                                     while($fetch=mysqli_fetch_object($result))  
                                                     {
                                                     $i++;
                                                     $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php  echo $i; ?></td>
                                                   <td><?php echo $fetch->orgstn; ?></td>
                                                   <td><?php  echo $fetch->no_ofchq; ?></td>
                                                   <td><?php  echo $fetch->issuedate; ?></td>
                                                   <td><?php  echo $fetch->amount; ?></td>
                                                   
                                                   <td><?php echo $fetch->bankname; ?></td>
                                                   <td><?php echo $fetch->accnum; ?></td>
                                                   <td> 
                                                      <?php
                                                         if($fetch->prps_typ=='0' ){
                                                         echo $fetch->party_other_nm;
                                                         }else{
                                                         $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                         $res = mysqli_query($con, $sql);
                                                         $fthsplr = mysqli_fetch_object($res);
                                                         echo $fthsplr->supplier_name;
                                                         }?>
                                                   </td>
                                                   <td>
                                                      <?php
                                                         $get_chunqid=mysqli_query($con,"SELECT * FROM `chq_rqentry` where `status`='1' AND `id`='$fetch->reqno' AND `organisation`='$fetch->organisation' AND `aprvl_status`='3'");
                                                         if(mysqli_num_rows($get_chunqid) > 0)
                                                         { 
                                                           $ftch_chunqid=mysqli_fetch_object($get_chunqid); 
                                                           $sqlquery=mysqli_query($con,"SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x,prj_project y WHERE x.`chq_rqentryid`='$ftch_chunqid->id' and x.`project`=y.`id` "); 
                                                           if(mysqli_num_rows($sqlquery)>0)
                                                           {
                                                             $prjdata=mysqli_fetch_object($sqlquery);
                                                             echo $prjdata->pname;                                
                                                           }
                                                         }
                                                         ?> 
                                                   </td>
                                                   <td><?php echo $fetch->validfrom;?></td>
                                                   <td><?php
                                                      if($fetch->approvestatus=='1'){ echo "<span style='color:green'>Live</span>"; } ?> 
                                                   </td>
                                                   <td>
                                                      <a href="chqview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                   </td>
                                                </tr>
                                                <?php } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!------cheque complete--------->
                                    <div class="tab-pane fade" id="Completed">
                                       <div>
                                          <?php 
                                             $result=mysqli_query($con,"SELECT sum(x.`amount`) as amnt,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x 
                                               LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno 
                                               LEFT JOIN fin_payment_entry p ON p.id=q.payent_id 
                                               WHERE x.`status`='1' AND x.`approvestatus`='1' AND p.pay_approval_stat='2' AND x.`recvdstatus`='2' ".$whrliv." ORDER BY x.`id` DESC");
                                             $fch=mysqli_fetch_object($result);
                                             $totlrslt = mysqli_num_rows($result);
                                             if($fch->amnt!=''){
                                             $amnt=$fch->amnt;
                                             }else{
                                             $amnt=0;
                                             }
                                             ?>
                                          <h5>Total Amount = <span style="color:blue"><b><?php echo $amnt; ?></b></span></h5>
                                       </div>
                                       <div class="table-responsive">
                                          <table id="dollartbl" class="table table-striped table-hover table-bordered w-100">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Organisation</th>
                                                   <th>Cheque No.</th>
                                                   <th>Cheque Issue Date</th>
                                                   <th>Amount</th>
                                                   <th>Bank</th>
                                                   <th>Account No</th>
                                                   <th>Benificiary Bame</th>
                                                   <th>Project</th>
                                                   <th>Due Date</th>
                                                   <th>Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`accnum`, b.`fullname`, c.`no_ofchq`,p.pay_approval_stat,p.sec_apprv_date, q.chqno,d.`organisation` as orgstn FROM `chqissueentry` x 
                                                     LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno 
                                                     LEFT JOIN fin_payment_entry p ON p.id=q.payent_id 
                                                     LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id`
                                                     LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                                                     LEFT JOIN `fin_bank` a ON x.`bnkacountno`=a.`id` 
                                                     LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                                                     LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id`
                                                     LEFT JOIN prj_organisation d ON x.`organisation`=d.`id`  
                                                     WHERE x.`status`='1' AND x.`approvestatus`='1' AND p.pay_approval_stat='2' AND x.`recvdstatus`='2' ".$whrliv." ORDER BY x.id DESC");
                                                   
                                                   $total_results = mysqli_num_rows($result);
                                                   $i=0;
                                                   while($fetch=mysqli_fetch_object($result))  
                                                   { $i++;
                                                   $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php  echo $i; ?></td>
                                                   <td><?php echo $fetch->orgstn; ?></td>
                                                   <td><?php  echo $fetch->no_ofchq; ?></td>
                                                   <td><?php  echo $fetch->issuedate; ?></td>
                                                   <td><?php  echo $fetch->amount; ?></td>
                                                   <td><?php echo $fetch->bankname; ?></td>
                                                   <td><?php echo $fetch->accnum; ?></td>
                                                   <td> 
                                                      <?php
                                                         if($fetch->prps_typ=='0' ){
                                                         echo $fetch->party_other_nm;
                                                         }else{
                                                           $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                           $res = mysqli_query($con, $sql);
                                                           $fthsplr = mysqli_fetch_object($res);
                                                           echo $fthsplr->supplier_name;
                                                         }?>
                                                   </td>
                                                   <td>
                                                      <?php
                                                         $get_chunqid=mysqli_query($con,"SELECT * FROM `chq_rqentry` where `status`='1' AND `id`='$fetch->reqno' AND `organisation`='$fetch->organisation' AND `aprvl_status`='3'");
                                                         if(mysqli_num_rows($get_chunqid) > 0)
                                                         { 
                                                           $ftch_chunqid=mysqli_fetch_object($get_chunqid); 
                                                           $sqlquery=mysqli_query($con,"SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x,prj_project y WHERE x.`chq_rqentryid`='$ftch_chunqid->id' and x.`project`=y.`id` "); 
                                                           if(mysqli_num_rows($sqlquery)>0)
                                                           {
                                                           $prjdata=mysqli_fetch_object($sqlquery);
                                                           echo $prjdata->pname;                                
                                                           }
                                                         }
                                                         ?> 
                                                   </td>
                                                   <td><?php echo $fetch->validfrom;?></td>
                                                   <td>
                                                      <?php 
                                                         if($fetch->approvestatus=='1' && $fetch->pay_approval_stat=='2'){ echo "<span style='color:green'>Completed</span>"; } ?>
                                                   </td>
                                                   <td>
                                                      <a href="chqview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                   </td>
                                                </tr>
                                                <?php 
                                                   } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!-------cancel cheque------->
                                    <div class="tab-pane fade" id="Canceled">
                                       <div>
                                          <?php 
                                             $result=mysqli_query($con,"SELECT sum(x.`amount`) as amnt FROM `chqissueentry` x WHERE x.`status`='1' AND x.approvestatus='2' ".$whrliv." ORDER BY x.id DESC");
                                             $fch=mysqli_fetch_object($result);
                                             $totlrslt = mysqli_num_rows($result);
                                             if($fch->amnt!=''){
                                               $amnt=$fch->amnt;
                                             }else{
                                               $amnt=0;
                                             }
                                             ?>
                                          <h5>Total Amount = <span style="color:blue"><b><?php echo $amnt; ?></b></span></h5>
                                       </div>
                                       <div class="table-responsive">
                                          <table id="dollartbl1" class="table table-striped table-hover table-bordered w-100">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Organisation</th>
                                                   <th>Cheque No.</th>
                                                   <th>Cheque Issue Date</th>
                                                   <th>Amount</th>
                                                   <th>Bank</th>
                                                   <th>Account No</th>
                                                   <th>Benificiary Bame</th>
                                                   <th>Project</th>
                                                   <th>Due Date</th>
                                                   <th>Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php 
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.accnum, b.`fullname`, c.`no_ofchq`,d.`organisation` as orgstn FROM `chqissueentry` x 
                                                     LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                                                     LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                                                     LEFT JOIN `fin_bank` a ON x.`bnkacountno`=a.`id` 
                                                     LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                                                     LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id`
                                                     LEFT JOIN prj_organisation d ON x.`organisation`=d.`id` 
                                                     WHERE x.`status`='1'  AND x.`approvestatus`='2' ".$whrliv." ORDER BY x.`id` DESC ");
                                                   $total_results = mysqli_num_rows($result);
                                                   $i=0;
                                                   while($fetch=mysqli_fetch_object($result))  
                                                   { $i++;
                                                   $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php  echo $i; ?></td>
                                                   <td><?php echo $fetch->orgstn; ?></td>
                                                   <td><?php  echo $fetch->no_ofchq; ?></td>
                                                   <td><?php  echo $fetch->issuedate; ?></td>
                                                   <td><?php  echo $fetch->amount; ?></td>
                                                   <td><?php echo $fetch->bankname; ?></td>
                                                   <td><?php echo $fetch->accnum; ?></td>
                                                   <td>
                                                      <?php
                                                         if($fetch->prps_typ=='0' ){
                                                         echo $fetch->party_other_nm;
                                                         }else{
                                                         $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                         $res = mysqli_query($con, $sql);
                                                         $fthsplr = mysqli_fetch_object($res);
                                                         echo $fthsplr->supplier_name;
                                                         }?>
                                                   </td>
                                                   <td>
                                                      <?php
                                                         $get_chunqid=mysqli_query($con,"SELECT * FROM `chq_rqentry` where `status`='1' AND `id`='$fetch->reqno' AND `organisation`='$fetch->organisation' AND `aprvl_status`='3'");
                                                         if(mysqli_num_rows($get_chunqid) > 0)
                                                         { 
                                                           $ftch_chunqid=mysqli_fetch_object($get_chunqid); 
                                                           $sqlquery=mysqli_query($con,"SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x,prj_project y WHERE x.`chq_rqentryid`='$ftch_chunqid->id' and x.`project`=y.`id` "); 
                                                           if(mysqli_num_rows($sqlquery)>0)
                                                           {
                                                             $prjdata=mysqli_fetch_object($sqlquery);
                                                             echo $prjdata->pname;                                
                                                           }
                                                         }
                                                         ?> 
                                                   </td>
                                                   <td><?php echo $fetch->validfrom;?></td>
                                                   <td>
                                                      <?php
                                                         if($fetch->approvestatus=='2'){ echo "<span style='color:red'> Cancelled </span>"; }   ?> 
                                                   </td>
                                                   <td>
                                                      <a href="chqview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                   </td>
                                                </tr>
                                                <?php 
                                                   } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                    <!---------cheque due-------->
                                    <div class="tab-pane fade" id="Due">
                                       <div>
                                          <?php 
                                             $result=mysqli_query($con,"SELECT sum(x.`amount`) as amnt FROM `chqissueentry` x WHERE x.`status`='1' AND x.`approvestatus`='1' AND x.validupto >= '$prasentdt' ".$whrdeflt." AND NOT EXISTS (SELECT p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id=q.payent_id AND p.pay_approval_stat='2' AND q.chqno=x.id) ORDER BY x.`id` DESC ");
                                             $fch=mysqli_fetch_object($result);
                                             $totlrslt = mysqli_num_rows($result);
                                             if($fch->amnt!=''){
                                               $amnt=$fch->amnt;
                                             }else{
                                               $amnt=0;
                                             }
                                             ?>
                                          <h5>Total Amount = <span style="color:blue"><b><?php echo $amnt; ?></b></span></h5>
                                       </div>
                                       <div class="table-responsive">
                                          <table id="dollartbl2" class="table table-striped table-hover table-bordered w-100">
                                             <thead>
                                                <tr>
                                                   <th>Sl.No.</th>
                                                   <th>Organisation</th>
                                                   <th>Cheque No.</th>
                                                   <th>Cheque Issue Date</th>
                                                   <th>Amount</th>
                                                   <th>Bank</th>
                                                   <th>Account No</th>
                                                   <th>Benificiary Bame</th>
                                                   <th>Project</th>
                                                   <th>Due Date</th>
                                                   <th>Status</th>
                                                   <th>Operations</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <?php
                                                   $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.accnum, b.`fullname`, c.`no_ofchq`,d.`organisation` as orgstn FROM `chqissueentry` x 
                                                     LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                                                     LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                                                     LEFT JOIN `fin_bank` a ON x.`bnkacountno`=a.`id` 
                                                     LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                                                     LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id`
                                                     LEFT JOIN prj_organisation d ON x.`organisation`=d.`id` 
                                                     WHERE x.`status`='1' AND x.`approvestatus`='1' AND x.validupto >= '$prasentdt' ".$whrdeflt." AND NOT EXISTS (SELECT p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id=q.payent_id AND p.pay_approval_stat='2' AND q.chqno=x.id) ORDER BY x.`id` DESC ");
                                                   $total_results = mysqli_num_rows($result);
                                                   $i=0;
                                                   while($fetch=mysqli_fetch_object($result))  
                                                   { $i++;
                                                   $id=$fetch->id; ?>
                                                <tr>
                                                   <td><?php echo $i; ?></td>
                                                   <td><?php echo $fetch->orgstn; ?></td>
                                                   <td><?php echo $fetch->no_ofchq; ?></td>
                                                   <td><?php echo $fetch->issuedate; ?></td>
                                                   <td><?php echo $fetch->amount; ?></td>
                                                   <td><?php echo $fetch->bankname; ?></td>
                                                   <td><?php echo $fetch->accnum; ?></td>
                                                   <td>
                                                      <?php
                                                         if($fetch->prps_typ=='0' ){
                                                           echo $fetch->party_other_nm;
                                                         }else{
                                                           $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                                           $res = mysqli_query($con, $sql);
                                                           $fthsplr = mysqli_fetch_object($res);
                                                           echo $fthsplr->supplier_name;
                                                         }
                                                         ?>
                                                   </td>
                                                   <td>
                                                      <?php
                                                         $get_chunqid=mysqli_query($con,"SELECT * FROM `chq_rqentry` where `status`='1' AND `id`='$fetch->reqno' AND `organisation`='$fetch->organisation' AND `aprvl_status`='3'");
                                                         if(mysqli_num_rows($get_chunqid) > 0)
                                                         { 
                                                         $ftch_chunqid=mysqli_fetch_object($get_chunqid); 
                                                         $sqlquery=mysqli_query($con,"SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x,prj_project y WHERE x.`chq_rqentryid`='$ftch_chunqid->id' and x.`project`=y.`id` "); 
                                                         if(mysqli_num_rows($sqlquery)>0)
                                                         {
                                                         $prjdata=mysqli_fetch_object($sqlquery);
                                                         echo $prjdata->pname;                                
                                                         }
                                                         }
                                                         ?> 
                                                   </td>
                                                   <td><?php echo $fetch->validfrom;?></td>
                                                   <td><?php
                                                      if($prasentdt >= $fetch->validfrom){ echo "Due"; }  ?> 
                                                   </td>
                                                   <td>
                                                      <a href="chqview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                   </td>
                                                </tr>
                                                <?php 
                                                   } ?>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <!-- panel body ends-->
                     </div>
                  </div>
               </div>
            </section>
         </div>
         <!-- /#page-wrapper -->
         <?php require_once('../footer.php'); ?>
      </div>
      <script type="text/javascript">
         $(function(){    
         $("#org").chosen();
         });
         function excelpdf(optn){
           if(optn==1){
             $("#excelpdfrm").attr('action', 'chqpdfdownload.php');
             $("#excelpdfrm").submit();
           }
           else if(optn==2){
             $("#excelpdfrm").attr('action', 'chqexcelexport.php');
             $("#excelpdfrm").submit();
           }
         }
      </script>

      <!-- /#wrapper -->
    
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->   
      <script src="../js/startmin.js"></script>
   </body>
</html>