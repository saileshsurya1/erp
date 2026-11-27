<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
   $first_approver=array('43'); //samarendrA
   ?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<!-- 
   ::Page Nomenclature::
   
   # Module Name: Finance Module <Module name for which is it used>
   # Page Name: lcduelistview.php  <self page name>
   # About Page: This page is used for lc add page.
           
   # Creation By: Saheb sir <who created the page>
   # Creation Date: 2021-08-02 <page creation date>
   
   # Modification By: Sambit Kumar Pati <who recently modified this page>
   # Modification Date: 2021-08-31 <page modification date>
   
   # Linked Page(s): lcreqentry.php,lcreqlist.php <pages name that link with this page>
   # Database Tables: lcr, lcr_req_aprv,lcr_other_terms, lcr_po_dtls,prj_po_order <tables name that link with this page>
   
   -->
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>LC Due : Suryam Group</title>

      <link href="../css/bootstrap.min.css" rel="stylesheet">
      <link href="../css/metisMenu.min.css" rel="stylesheet">
      <link href="../css/timeline.css" rel="stylesheet">
      <link href="../css/startmin.css" rel="stylesheet">
      <link href="../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <!-- HTML5 Shim AND Respond.js IE8 support of HTML5 elements AND media queries -->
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
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
      <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
      <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
      <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href=
         "https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
     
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
         $(' #myreq').DataTable({
            "pagingType": "simple_numbers"
          });
          
         });
         $(document).ready(function() {
               $('#srch_org_id').select2();
               });
         $(document).ready(function() {
         $('#sup_id').select2();
         });
         $(document).ready(function() {
         $('#prj_id').select2();
         });
         $(document).ready(function() {
              $('#dlrtbl').DataTable({
                dom: 'lBfrtip',
                    scrollY: 300,
                    scrollX: true,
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
      <script>
         function gettype(){
           var attributeValue=  document.getElementById("livetab").getAttribute("href");
           if(attributeValue == "#tab-primary-1"){
             $("#type").val(attributeValue);
             $("#type2").val(attributeValue);
           }
         
         }
         function gettype2(){
           var attributeValue=  document.getElementById("closetab").getAttribute("href");
           if(attributeValue == "#tab-primary-99"){
             $("#type").val(attributeValue);
             $("#type2").val(attributeValue);
           }
         }
         
      </script>
      <script>
         $(function()
         {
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
                     <h4 class="page-header alert-success p-3">LC Register Report</h4>
                     <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
                  </div>

                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <form name='search' method='get'>
                        <div class="form-row">
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="pid"><b>Organisation</b></label>
                                 <select name="srch_org_id" id="srch_org_id" class="form-control ">
                                    <option value="">--All Organisation--</option>
                                    <?php
                                       $pq = "SELECT id,organisation FROM prj_organisation"; 
                                       $pfq=mysqli_query($con,$pq); 
                                       
                                       while ($pgq = mysqli_fetch_object($pfq))
                                               { 
                                           $selected = ( $pgq->id==$_GET['srch_org_id'] ? ' selected' : '' );
                                           echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->organisation.'</option>';
                                           // echo '<option value="'. $pgq->id . '">' . $pgq->organisation .'</option>';
                                               }
                                       ?>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="pid"><b>Supplier</b></label>
                                 <select name="sup_id" id="sup_id" class="form-control ">
                                    <option value="">--Select Siupplier--</option>
                                    <?php
                                       $su = "SELECT id,supplier_name FROM prj_supplier"; 
                                       $su2=mysqli_query($con,$su); 
                                       
                                       while ($sup = mysqli_fetch_object($su2))
                                               { 
                                           $selected = ( $sup->id==$_GET['sup_id'] ? ' selected' : '' );
                                           echo '<option value="'.$sup->id.'"'.$selected.'>'.$sup->supplier_name.'</option>';
                                           // echo '<option value="'. $sup->id . '">' . $pgq->organisation .'</option>';
                                               }
                                       ?>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="pid"><b>Project</b></label>
                                 <select name="prj_id" id="prj_id" class="form-control ">
                                    <option value="">--Select Project--</option>
                                    <?php
                                       $qry3 = "SELECT id,pname FROM prj_project"; 
                                       $prj2=mysqli_query($con,$qry3); 
                                       
                                       while ($prj = mysqli_fetch_object($prj2))
                                               { 
                                           $selected = ( $prj->id==$_GET['prj_id'] ? ' selected' : '' );
                                           echo '<option value="'.$prj->id.'"'.$selected.'>'.$prj->pname.'</option>';
                                           // echo '<option value="'. $sup->id . '">' . $pgq->organisation .'</option>';
                                               }
                                       ?>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                               <div class="form-group">
                                 <label for="pid"><b>From Date</b></label>
                                 <div class='input-group date' id='datepicker1'>
                                    <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="pid"><b>To Date</b></label>
                                 <div class='input-group date' id='datepicker2'>
                                    <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="pid"><b>Status&nbsp;&nbsp;<span style="color:red;">(Choose staus first)</span></b></label>
                                 <select name="status" id="status" class="form-control mycng">
                                    <option value="ALL">ALL</option>
                                    <option  value="Live" <?=$_GET['status'] == 'Live' ? ' selected="selected"' : '';?>>Live</option>
                                    <option value="Expired" <?=$_GET['status'] == 'Expired' ? ' selected="selected"' : '';?>>Expired</option>
                                    <option value="Cancelled" <?=$_GET['status'] == 'Cancelled' ? ' selected="selected"' : '';?>>Cancelled</option>
                                 </select>
                              </div>
                           </div>
                           <div class="col-lg-1 col-md-1 col-sm-3 mt-3 mb-1">
                              <input type="submit" id="srcbtn" value="Search" class="btn btn-success">
                           </div>
                           <div class="col-lg-1 col-md-1 col-sm-3 mt-3 mb-1">
                              <a href="lc_register_report.php" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>

               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="panel panel-default">

                        <div class="panel-heading">
                           <?php 
                              if(isset($_GET['srch_org_id'])){ 
                              
                                  $status = $_GET['status'];
                                  $emid = $_GET['srch_org_id'];
                                  $sup_id = $_GET['sup_id'];
                                  $prj_id = $_GET['prj_id'];
                                  $status = $_GET['status'];
                                  $date_1 = $_GET['date1'];
                                  $date_2 = $_GET['date2']; 
                                  $edt = date('Y-m-d');
                                  $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));
                              ?>
                              <div class="form-row">
                                    <form method="post" class="mr-3" action="lc_register_pdfdownload.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&sup_id=<?php echo $sup_id ?>&prj_id=<?php echo $prj_id ?>&status=<?php echo $status ?>"> 
                                       <input type="hidden" id="type" value="#tab-primary-1" name="type">
                                       <input type="submit" name="smtdown_treport" value="PDF" class="btn btn-warning fw-bolder">
                                    </form>
                                    <form method="post" action="lc_register_excelexport.php?srch_org_id=<?php echo $emid ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&sup_id=<?php echo $sup_id ?>&prj_id=<?php echo $prj_id ?>&status=<?php echo $status ?>"> 
                                       <input type="hidden" id="type2" value="#tab-primary-1" name="type2">
                                       <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success fw-bolder">
                                    </form>
                              </div>
                           <?php } ?>  
                        </div>
                        <div class="panel-body">
                           <!-- uy -->
                           <div class="tab-content">
                              <div class="tab-pane fade in active" id="tab-primary-1">
                                 <div class="table-responsive">
                                    <table id="dlrtbl" class="table table-striped table-hover table-bordered w-100">
                                       <thead>
                                          <tr class="bg-dark">
                                             <th>Sl. No.</th>
                                             <th>Supplier Name</th>
                                             <th>Organisation</th>
                                             <th>Bank Name</th>
                                             <th>Date</th>
                                             <th>LC Number</th>
                                             <th>LC Amount</th>
                                             <th>Project</th>
                                             <!-- <th>Material</th> -->
                                             <th>Due date</th>
                                             <th>Credit Days</th>
                                             <th>Status</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $st=1;
                                             $srch_org_id = $_GET['srch_org_id'];
                                             $sup_id = $_GET['sup_id'];
                                             $prj_id = $_GET['prj_id'];
                                             $status = $_GET['status'];
                                             
                                             $date1 = date("Y-m-d", strtotime($_GET['date1']));
                                             $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                                             $edt = date('Y-m-d');
                                             $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));
                                             
                                             
                                             if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                                               //echo "hii";exit;
                                               $date1=$_GET['date1'];
                                               $date2=$_GET['date2'];
                                             }else{
                                               $date1=$bf1year;
                                               $date2=$edt; 
                                             }
                                             $dtstmt="AND DATE(A.issudt) BETWEEN '$date1' AND '$date2'";
                                             
                                             if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
                                               $srch_org_id=$_GET['srch_org_id'];
                                               $orgstmt=" A.orgid=".$srch_org_id."";
                                             }else $orgstmt="1=1";
                                             
                                             if(isset($_GET['sup_id']) && $_GET['sup_id']!=''){
                                               $sup_id=$_GET['sup_id'];
                                               $suphead="AND A.partyid=".$sup_id."";
                                             }else $suphead="AND 1=1";
                                             
                                             if(isset($_GET['prj_id']) && $_GET['prj_id']!=''){
                                               $prj_id=$_GET['prj_id'];
                                               $projectsearch="AND F.id=".$prj_id."";
                                             }else $projectsearch="AND 1=1";
                                             if(isset($_GET['status']) && $_GET['status']!=''){
                                               $status=$_GET['status'];
                                               $stsstmt="AND A.status=$status";
                                             }else $stsstmt="AND 1=1";
                                             $tdatel= date('Y-m-d');
                                             
                                             $mainsql = "SELECT A.*,Supl.supplier_name,Org.organisation,Bank.bnkname as bannkname,A.issudt as issuedate,A.lcnum,A.amnt,F.pname,F.id as prjid,H.material_name as materailname,H.id as materialid
                                             FROM fin_lce A
                                             LEFT JOIN fin_bank Bank ON A.issuebank = Bank.id
                                             LEFT JOIN prj_supplier Supl ON A.partyid = Supl.id
                                             LEFT JOIN prj_organisation Org ON A.orgid = Org.id
                                             LEFT JOIN fin_lcr C ON A.lcrreqnum = C.id
                                             LEFT JOIN fin_lcr_po_dtls D ON A.id = D.lcr_id
                                             LEFT JOIN prj_po_order E ON D.po_no = E.id
                                             LEFT JOIN prj_project F ON E.prj_id = F.id
                                             LEFT JOIN prj_quote_material_vitual_table G ON E.prj_id = G.pr_no
                                             LEFT JOIN prj_material H ON G.material_id = H.id
                                             WHERE $orgstmt $suphead $projectsearch $dtstmt
                                             GROUP BY F.pname
                                             ORDER BY A.id DESC";
                                             
                                                 // $result = $con -> query($mainsql);
                                                 // $rs = $result -> fetch_all(MYSQLI_ASSOC);
                                                 // print_r($rs);exit;
                                               
                                             
                                             $live_result=mysqli_query($con,$mainsql);
                                             
                                             
                                             while( $fetch_live=mysqli_fetch_object($live_result) )
                                             { 
                                               $date1=date_create(date("Y-m-d"));
                                               $date2=date_create($fetch_live->exprdt);
                                               $diff=date_diff($date1,$date2);
                                               $expirediff=$diff->format("%R%a");
                                               $finstatus=$fetch_live->status;
                                             
                                               $invc_no = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE unique_id = '".$fetch_live->PO_uniq_id."' order by `id` desc");
                                               $data_invc_no=mysqli_fetch_object($invc_no);
                                             
                                               if(isset($_GET['status']) && $_GET['status']== "Live" ) { 
                                                 if($expirediff >= 0 && $fetch->status != 2){
                                               ?>
                                          <tr>
                                             <td><?php  echo $st; ?></td>
                                             <td><?php  echo $fetch_live->supplier_name; ?></td>
                                             <td><?php  echo $fetch_live->organisation; ?></td>
                                             <td><?php  echo $fetch_live->bannkname; ?></td>
                                             <td><?php  echo $fetch_live->issudt; ?></td>
                                             <td><?php  echo $fetch_live->lcnum; ?></td>
                                             <td><?php  echo $fetch_live->amnt; ?></td>
                                             <td><?php  echo $fetch_live->pname; ?></td>
                                             <?php
                                                $qry = "SELECT H.material_name as materailname From prj_quote_material_vitual_table A
                                                LEFT JOIN prj_material H ON A.material_id = H.id
                                                WHERE A.pr_no='$fetch_live->prjid'
                                                ORDER BY A.id DESC";
                                                $sql=mysqli_query($con,$qry);
                                                ?>
                                             <!-- <td>
                                                <?php 
                                                   // $cnt=1;
                                                   // while($material = mysqli_fetch_object($sql)){
                                                   //     echo $material->materailname;
                                                   // $cnt++; }
                                                   ?>
                                                </td>   -->
                                             <td>
                                                <?php  echo $fetch_live->exprdt; ?>
                                             </td>
                                             <td><?php  echo $fetch_live->cday; ?></td>
                                             <td>
                                                <?php  echo "<span style='color:green;'><b>LIVE</b></span>"; ?>
                                                <?php
                                                   // if($finstatus == 0){
                                                   //   echo "<span style='color:green;'><b>Completed</b></span>";
                                                   // }
                                                   // if($finstatus == 1){
                                                   //   echo "<span style='color:blue;'><b>Process</b></span>";
                                                   // }
                                                   // if($finstatus == 2){
                                                   //   echo "<span style='color:red;'><b>Cancelled</b></span>";
                                                   // }
                                                   ?>
                                             </td>
                                          </tr>
                                          <?php
                                             $st++;
                                             }
                                             }
                                             if(isset($_GET['status']) && $_GET['status']== "Expired" ) { 
                                             if($expirediff < 0 && $fetch->status != 2){
                                              ?>
                                          <tr>
                                             <td><?php  echo $st; ?></td>
                                             <td><?php  echo $fetch_live->supplier_name; ?></td>
                                             <td><?php  echo $fetch_live->organisation; ?></td>
                                             <td><?php  echo $fetch_live->bannkname; ?></td>
                                             <td><?php  echo $fetch_live->issudt; ?></td>
                                             <td><?php  echo $fetch_live->lcnum; ?></td>
                                             <td><?php  echo $fetch_live->amnt; ?></td>
                                             <td><?php  echo $fetch_live->pname; ?></td>
                                             <?php
                                                $qry = "SELECT H.material_name as materailname From prj_quote_material_vitual_table A
                                                LEFT JOIN prj_material H ON A.material_id = H.id
                                                WHERE A.pr_no='$fetch_live->prjid'
                                                ORDER BY A.id DESC";
                                                $sql=mysqli_query($con,$qry);
                                                ?>
                                             <!-- <td>
                                                <?php 
                                                   // $cnt=1;
                                                   // while($material = mysqli_fetch_object($sql)){
                                                   //     echo $material->materailname;
                                                   // $cnt++; }
                                                   ?>
                                                </td>    -->
                                             <td>
                                                <?php  echo $fetch_live->exprdt; ?>
                                             </td>
                                             <td><?php  echo $fetch_live->cday; ?></td>
                                             <td>
                                                <?php  echo "<span style='color:red;'><b>Expired</b></span>"; ?>
                                                <?php
                                                   // if($finstatus == 0){
                                                   //   echo "<span style='color:green;'><b>Completed</b></span>";
                                                   // }
                                                   // if($finstatus == 1){
                                                   //   echo "<span style='color:blue;'><b>Process</b></span>";
                                                   // }
                                                   // if($finstatus == 2){
                                                   //   echo "<span style='color:red;'><b>Cancelled</b></span>";
                                                   // }
                                                   ?>
                                             </td>
                                          </tr>
                                          <?php
                                             $st++;
                                             }
                                             }
                                             if(isset($_GET['status']) && $_GET['status']== "Cancelled" ) { 
                                             if($fetch_live->status == 2){
                                              ?>
                                          <tr>
                                             <td><?php  echo $st; ?></td>
                                             <td><?php  echo $fetch_live->supplier_name; ?></td>
                                             <td><?php  echo $fetch_live->organisation; ?></td>
                                             <td><?php  echo $fetch_live->bannkname; ?></td>
                                             <td><?php  echo $fetch_live->issudt; ?></td>
                                             <td><?php  echo $fetch_live->lcnum; ?></td>
                                             <td><?php  echo $fetch_live->amnt; ?></td>
                                             <td><?php  echo $fetch_live->pname; ?></td>
                                             <?php
                                                $qry = "SELECT H.material_name as materailname From prj_quote_material_vitual_table A
                                                LEFT JOIN prj_material H ON A.material_id = H.id
                                                WHERE A.pr_no='$fetch_live->prjid'
                                                ORDER BY A.id DESC";
                                                $sql=mysqli_query($con,$qry);
                                                ?>
                                             <!-- <td>
                                                <?php 
                                                   // $cnt=1;
                                                   // while($material = mysqli_fetch_object($sql)){
                                                   //     echo $material->materailname;
                                                   // $cnt++; }
                                                   ?>
                                                </td>    -->
                                             <td>
                                                <?php  echo $fetch_live->exprdt; ?>
                                             </td>
                                             <td><?php  echo $fetch_live->cday; ?></td>
                                             <td>
                                                <?php
                                                   echo "<span style='color:red;'>Cancelled</span>";
                                                   ?>
                                             </td>
                                          </tr>
                                          <?php
                                             $st++;
                                             }
                                             }
                                             if(isset($_GET['status']) && $_GET['status']== "ALL" ) { 
                                              ?>
                                          <tr>
                                             <td><?php  echo $st; ?></td>
                                             <td><?php  echo $fetch_live->supplier_name; ?></td>
                                             <td><?php  echo $fetch_live->organisation; ?></td>
                                             <td><?php  echo $fetch_live->bannkname; ?></td>
                                             <td><?php  echo $fetch_live->issudt; ?></td>
                                             <td><?php  echo $fetch_live->lcnum; ?></td>
                                             <td><?php  echo $fetch_live->amnt; ?></td>
                                             <td><?php  echo $fetch_live->pname; ?></td>
                                             <?php
                                                $qry = "SELECT H.material_name as materailname From prj_quote_material_vitual_table A
                                                LEFT JOIN prj_material H ON A.material_id = H.id
                                                WHERE A.pr_no='$fetch_live->prjid'
                                                ORDER BY A.id DESC";
                                                $sql=mysqli_query($con,$qry);
                                                ?>
                                             <!-- <td>
                                                <?php 
                                                   // $cnt=1;
                                                   // while($material = mysqli_fetch_object($sql)){
                                                   //     echo $material->materailname;
                                                   // $cnt++; }
                                                   ?>
                                                </td>    -->
                                             <td>
                                                <?php  echo $fetch_live->exprdt; ?>
                                             </td>
                                             <td><?php  echo $fetch_live->cday; ?></td>
                                             <td>
                                                <?php
                                                   if($fetch_live->status == 0){
                                                     echo "<span style='color:green;'><b>Completed</b></span>";
                                                   }
                                                   if($fetch_live->status == 1){
                                                     echo "<span style='color:blue;'><b>Process</b></span>";
                                                   }
                                                   if($fetch_live->status == 2){
                                                     echo "<span style='color:red;'><b>Cancelled</b></span>";
                                                   }
                                                   ?>
                                             </td>
                                          </tr>
                                          <?php
                                             $st++;
                                             
                                             }
                                             
                                             }
                                             
                                             ?>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                           </div>
                           <!-- uy -->
                           <!-- /.table-responsive -->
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
      <!-- /#wrapper -->
      <script src="../js/metisMenu.min.js"></script>
      <script src="../js/startmin.js"></script>
   </body>
</html>