<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Purchase Register : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../../css/timeline.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>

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

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>
    <script>
         $(document).ready(function() {
         $('#srch_org_id').select2();
         });
        $(document).ready(function() {
        $('#dept_id').select2();
        });
        $(document).ready(function() {
        $('#prj_id').select2();
        });
        $(document).ready(function() {
        $('#sub_id').select2();
        });
    </script>
    <script>
  $(function()
  {
    $('#datepicker1, #datepicker2').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>
     <script>
      $(document).ready(function() {
        $('#bnkaccs').DataTable({
              scrollY: 400,
              scrollX: true,
              paging:false,
              searching:false
        }); 
        });
    </script>

  </head>
  
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../../header.php'); // include Header Portion ?>
      <?php require_once('../../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header mark  alert-success p-3">Purchase Register Report BMS WISE</h4>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12">
              
                <form name='search' method='get'>
                    
                    <div class="form-group  col-sm-12 col-lg-3">
                      <label for="pid"><b>Project</b></label>
                          <select name="prj_id" id="prj_id" class="form-control ">
                          <option value="">--All Project--</option>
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
                  
                  <div class="form-group col-sm-12 col-lg-3">
                 
                    <label for="pid"><b>From Date</b></label>
                    <div class='input-group date' id='datepicker1'>
                    <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                  
                  </div>
                  <div class="form-group col-sm-12 col-lg-3">
                  
                  <label for="pid"><b>To Date</b></label>
                    <div class='input-group date' id='datepicker2'>
                    <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                
                  </div>
    
                  <div class="col-sm-12 col-lg-2">
                  <input type="submit" id="srcbtn" name="search" value="Search" class="btn btn-success" style="margin-top: 20px;">
                  </div>
                  <div class="col-sm-12 col-lg-1">
                    <a href="purchase_register_bms_wise_report.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                  </div>
                </form>
              </div>
          <!-- /.col-lg-12 -->
        </div>
        
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height: 40px;">
              <?php 
                          if(isset($_GET['search'])){

                              $status = $_GET['status'];
                              $emid = $_GET['srch_org_id'];
                              $dept_id = $_GET['dept_id'];
                              $prj_id = $_GET['prj_id'];
                              $sub_id = $_GET['sub_id'];
                              $date_1 = $_GET['date1'];
                              $date_2 = $_GET['date2']; 
                              $edt = date('Y-m-d');
                              $bf1year=date('Y-m-d', strtotime('-1 day', strtotime($edt)));
                      ?>    

                      <form method="post" class="form-inline" action="Purchase_register_bms_pdfdownload.php?date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&prj_id=<?php echo $prj_id ?>"> 
                          <input type="hidden" id="type" value="#tab-primary-1" name="type">
                          <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                      </form>
                      <form method="post" class="form-inline" action="Purchase_register_bms_excelexport.php?date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&prj_id=<?php echo $prj_id ?>"> 
                          <input type="hidden" id="type2" value="#tab-primary-1" name="type2">
                          <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                      </form>
                  <?php } ?>  
              </div>

              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                  <table class="table table-striped table-bordered" id="bnkaccs" >
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>PROJECT NAME</th>
                        <th>DATE</th>
                        <th>DETAILS</th>
                       
                       
                      </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(isset($_GET['search'])){
                        $srch_org_id = $_GET['srch_org_id'];
                        $dept_id = $_GET['dept_id'];
                        $prj_id = $_GET['prj_id'];
                        $sub_id = $_GET['sub_id'];
                        $status = $_GET['status'];
                        $date_1=$_GET['date1'];
                        $date_2=$_GET['date2'];

                        $date1 = date("Y-m-d", strtotime($_GET['date1']));
                        $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                        $edt = date('Y-m-d');
                        $bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));

                        $search='&prj_id='.$prj_id.'&date1='.$date_1.'&date2='.$date_2.'&search='.$search;

                        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                            $date1=$_GET['date1'];
                            $date2=$_GET['date2'];
                            $dtstmt="AND DATE(z.created_on) BETWEEN '$date1' AND '$date2'";
                        }
                        else{
                            $date1=$bf1year;
                            $date2=$edt;	
                            $dtstmt="AND 1=1";

                        }
                        if(isset($_GET['prj_id']) && $_GET['prj_id']!=''){
                            $prj_id=$_GET['prj_id'];
                            $projectsearch="AND x.id=".$prj_id."";
                          }else $projectsearch="AND 1=1";
                            
                          $testdata = "SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id` as mtid, x.`id` as pjid,s.id as cid  FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a,prj_supplier s WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND z.`status` ='1' AND z.`purchase_status` = '1' AND s.`id` = y.`client_name` AND z.`fnl_aprv` = '1' AND z.`first_aprv_status` = '1' AND z.`second_aprv_status` = '1' $projectsearch $dtstmt ORDER BY z.`id` DESC";
                          $datatble=mysqli_query($con,$testdata);   

                        }else{
                          $testdata = "SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id` as mtid, x.`id` as pjid,s.id as cid  FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a,prj_supplier s WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND z.`status` ='1' AND z.`purchase_status` = '1' AND s.`id` = y.`client_name` AND z.`fnl_aprv` = '1' AND z.`first_aprv_status` = '1' AND z.`second_aprv_status` = '1' ORDER BY z.`id` DESC";
                          $datatble=mysqli_query($con,$testdata);   
                        }
                               
                        $data_num=mysqli_num_rows($datatble);
                        $pages = $data_num;
                        $limit = 5;
                        if (isset($_GET['page']))
                        {
                        $page = $_GET['page'];
                        } else {
                        $page = 0;
                        }
                        if($page) 
                        $start = ($page - 1) * $limit;
                        else
                        $start = 0;
                        if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
                        $prev = $page - 1;                          // Previous page is page - 1
                        $first_number = $prev+1;                    // Mid Portion 
                        $showing_limit = $first_number+2;           // Pagination
                        $next = $showing_limit + 1;                 // Next page is page + 1
                        $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
                        $last_number = $lastpage-2;
                        $pagination = "";
                        if($lastpage > 1)
                        {   
                        $pagination .= "<div class=\"pagination\">";
                        // Previous button
                        if ($page > 1) 
                        {
                        $pagination.= "<a href=\"?page=1$search\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                        $pagination.= "<a href=\"?page=$prev$search\">« Previous</a> &nbsp;&nbsp;&nbsp;";
                        }
                        else
                        {
                        $pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
                        $pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 
                        }
                        if ($page > $last_number)
                        {
                        for($i = $last_number; $i <= $last_number+2; $i++)
                        {
                        if($i!=0){
                        $pagination .= '<a href="?page='.$i.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                        }
                        }
                        }
                        else
                        {
                        for($i = $first_number; $i <= $showing_limit; $i++)
                        {
                        $pagination .= '<a href="?page='.$i.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                        }
                        }
                        // Next button
                        if ($page < $last_number)
                        {
                        $pagination.= "<a href=\"?page=$next$search\">Next »</a> &nbsp;&nbsp;&nbsp;";
                        $pagination.= "<a href=\"?page=$lastpage$search\">Last »|</a>";
                        }
                        else
                        {
                        $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                        $pagination.= "<span class=\"disabled\">Last »|</span>";
                        }
                        $pagination.= "</div>\n";       
                        }
                        if($data_num == 0) // Set For Record Not Found 
                        {
                        $Error_message="NO RECORDS FOUND.";
                        }

                      if(isset($_GET['search'])){
                        
                          $test = "SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id` as mtid, x.`id` as pjid,s.id as cid  FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a,prj_supplier s WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND z.`status` ='1' AND z.`purchase_status` = '1' AND s.`id` = y.`client_name` AND z.`fnl_aprv` = '1' AND z.`first_aprv_status` = '1' AND z.`second_aprv_status` = '1' $projectsearch $dtstmt ORDER BY z.`id` DESC limit $start,$limit";
                          $query=mysqli_query($con,$test);
                      }else{
                        $test = "SELECT x.`pname`,a.`spname`,z.`created_on`,z.`id` as mtid, x.`id` as pjid,s.id as cid  FROM `prj_project` x , `prj_order` y, `prj_bill_material` z, `prj_subproject` a,prj_supplier s WHERE z.`project_name` = y.`id` AND y.`project_name` = x.`id` AND z.`sub_id` = a.`id` AND z.`status` ='1' AND z.`purchase_status` = '1' AND s.`id` = y.`client_name` AND z.`fnl_aprv` = '1' AND z.`first_aprv_status` = '1' AND z.`second_aprv_status` = '1' ORDER BY z.`id` DESC limit $start,$limit";
                          $query=mysqli_query($con,$test);
                      }

                    
                
                         $i=$start+1;
                         while($fth=mysqli_fetch_object($query))
                         {      
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $fth->pname; ?></td>
                            <td><?php echo $fth->created_on; ?></td>
                            <td>
                                    <table border="1px solid" style="width:70%">
                                        <tr>
                                        <?php
                                    
                                     $vwb = "SELECT DISTINCT z.*,x.`project_name`,y.unique_id as unid,prj_bms_supply_mstr.bms_supply FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z,prj_bms_supply_mstr WHERE x.`id` = $fth->mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id` AND prj_bms_supply_mstr.id =z.main_bms_id";
                                              // $result = $con -> query($vwb);
                                              //   $rs = $result -> fetch_all(MYSQLI_ASSOC);
                                              //   print_r($rs);exit;
                                        $bmsqry=mysqli_query($con,$vwb);
                                         
                                     
                                        $r=1;
                                        while($fetchbms=mysqli_fetch_object($bmsqry)) {?>
                                            <tr>
                                            <?php 
                                            // $bmnamesql ="SELECT `bms_supply` FROM prj_bms_supply_mstr WHERE id = $fetchbms->main_bms_id ";
                                            //       // $result = $con -> query($bmnamesql);
                                            //       // $rs = $result -> fetch_all(MYSQLI_ASSOC);
                                            //       // print_r($rs);exit;
                                            //       $bmname=mysqli_query($con,$bmnamesql);
                                            //       $bmnameqry = mysqli_fetch_object($bmname);
                                             ?>
                                            <td><?php echo $fetchbms->bms_supply;?></td>
                                            <?php $r++; ?>
                                            <script>
                                            $(document).ready(function() {
                                            $('#bnkaccs1<?=$i.'_'.$r?>').DataTable({
                                                scrollY: 100,
                                                scrollX: true,
                                                pageLength:4,
                                                searching:false
                                            
                                            }); 
                                            });
                                            </script>
                                            <td>
                                                <table id="bnkaccs1<?=$i.'_'.$r?>">
                                                    <thead>
                                                            <tr>
                                                                <th>MATERIAL NAME</th>
                                                                <th>RATE</th>
                                                                <th>UOM</th>
                                                                <th>QTY</th>
                                                                <th>AMT</th>
                                                                <th>GST</th>
                                                                <th>GST AMT</th>
                                                                <th>TTL AMT</th>
                                                                <th>REQUEST  QTY</th> 
                                                                <th>PO QTY</th> 
                                                                <th>RATE</th>
                                                                <th>DIFFERENCE</th>
                                                                <th>DATE OF PURCHASE</th>
                                                                <th>DATE OF DESPATCHED</th>
                                                                <th>DATE OF RECEIVED</th>
                                                                <th>RECVD QTY</th>
                                                                <th>RECEIVED AT</th>
                                                                <th>RECEIVED BY</th>
                                                                <th>AMT</th>
                                                                <th>GST</th>
                                                                <th>GST AMT</th>
                                                                <th>TTL AMT</th>
                                                                <th>BAL QTY</th>
                                                                <th>BAL AMT</th>
                                                            </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 

                                                           $ftqry = "SELECT y.*,a.`material_name`,a.`uom`,a.`id` as mtide,z.`supplier_name` FROM `prj_bill_material` x,`prj_material_info` y,`prj_material` a, `prj_supplier` z WHERE x.`id` = $fth->mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $fetchbms->id AND y.`material_name` = a.`id` AND y.`supplier` = z.`id` AND y.`update_status` = '1'  ";
                                                           $query3=mysqli_query($con,$ftqry);
                                                            //  $result = $con -> query($ftqry);
                                                            //  $rs = $result -> fetch_all(MYSQLI_ASSOC);
                                                            //  print_r($rs);exit;

                                                            $sql_fetchm ="SELECT SUM(y.final_qty) as fnl FROM `prj_requisition` x, `prj_requisition_bom` y, `mstr_emp` b, `prj_material` c, `prj_req_approval` d WHERE x.project_name= $fth->pjid AND x.unique_id = y.unique_id AND x.unique_id = d.unique_id AND d.approve = '0' AND x.sub_work = $fetchbms->id AND x.req_person = b.id AND y.material_name = $fth->mtid AND x.status='1'";

                                                            // $result = $con -> query($sql_fetchm);
                                                            //  $rs = $result -> fetch_all(MYSQLI_ASSOC);
                                                            //  print_r($rs);
                                                            $prjrqqry=mysqli_query($con,$sql_fetchm);
                                                            $prjqty = mysqli_fetch_object($prjrqqry);

                                                           $sql_fetchpo = "SELECT x.`quotn_id`,y.`material_name`,b.* FROM `pur_po_terms` x, `prj_quotation` a, `prj_quotation_material` b, `prj_material` y WHERE x.`prj_id` = $fth->pjid AND x.`quotn_id` =a.`quote_no` AND b.`unique_id` = $fetchbms->unid AND b.`matid` = $fth->mtid AND b.`status`='1' ";
                                                           $purchaseqqry=mysqli_query($con,$sql_fetchpo);
                                                           $purchasedetails = mysqli_fetch_object($purchaseqqry);

                                                            $dispatchdate = "SELECT x.*,y.`supplier_name`,z.`pname`,a.`organisation`,b.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_project` z,`prj_organisation` a,`prj_inventory` b,WHERE x.`suplr_name_id`=y.`id` AND x.`prj_id`=$fth->pjid AND x.unique_id=$fetchbms->unid AND x.`org_name_id`=a.`id` AND x.`godwn_id`=b.`id` AND x.`status`='1' AND x.`arrvl_flag`= '1'  ORDER BY x.`id` DESC";
                                                            $dispatchdatesql = mysqli_query($con,$dispatchdate); 
                                                            $dispatchdateqry = mysqli_fetch_object($dispatchdatesql);

                                                             $suppliermrn="SELECT x.*,y.`inventory_name`,z.`supplier_name` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z WHERE x.`suplr_name_id` =$fth->cid AND x.unique_id=$fetchbms->unid  AND x.`godwn_id` = y.`id` ORDER BY x.`id` DESC";
                                                            $suppliermrnsql = mysqli_query($con,$suppliermrn); 
                                                            $suppliermrnqry = mysqli_fetch_object($suppliermrnsql);

                                                           $inv_mtrl_qry="SELECT x.dispatched_qty FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` z WHERE z.`status`='1' AND x.`unique_id`= $fetchbms->unid" ;
                                                           $inv_mtrlsql = mysqli_query($con,$inv_mtrl_qry); 
                                                           $inv_mtrlqry = mysqli_fetch_object($inv_mtrlsql);
                                                            // $result = $con -> query($sql_fetchpo);
                                                            // $rs = $result -> fetch_all(MYSQLI_ASSOC);
                                                            // print_r($rs);exit;

                                      
                                                            $cnt=1;
                                                            while($fetch=mysqli_fetch_object($query3)) {
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $fetch->material_name; ?></td>
                                                                <td><?php echo $fetch->per_pc; ?></td>
                                                                <td><?php echo $fetch->uom; ?></td>
                                                                <td><?php echo $fetch->qty; ?></td>
                                                                <td><?php echo $fetch->total_pc; ?></td>
                                                                <td><?php echo $fetch->gst_percent; ?></td>
                                                                <td><?php echo $fetch->gst_value; ?></td>
                                                                <td><?php echo $fetch->total_amount; ?></td>
                                                                <td><?php echo $prjqty->fnl; ?></td>
                                                                <td><?php echo $purchasedetails->qty; ?></td>
                                                                <td><?php echo $purchasedetails->rate; ?></td>
                                                                <td><?php echo $prjqty->fnl-$purchasedetails->qty; ?></td>
                                                                <!-- <td><?php //echo $dispatchdateqry->dispatch_date; ?></td> -->
                                                                <td>N/A</td>
                                                                <td><?php echo $dispatchdateqry->dispatch_date;?></td>
                                                                <td><?php echo $suppliermrnqry->arrival_dte; ?></td>
                  
                                                                <td><?php echo $inv_mtrlqry->dispatched_qty; ?></td>
                                                                <td>N/A</td>
                                                                <td>N/A</td>
                                                                <td><?php echo $amt=$purchasedetails->rate*$inv_mtrlqry->dispatched_qty; ?></td>
                                                                <td><?php echo $purchasedetails->gst_rate; ?></td>
                                                                <td><?php echo $gstamt=$amt*$purchasedetails->gst_rate; ?></td>
                                                                <td><?php echo $amt+$gstamt; ?></td>
                                                                <td><?php echo $balqty=$purchasedetails->qty-$inv_mtrlqry->dispatched_qty; ?></td>
                                                                <td><?php echo $fetch->total_pc+$balqty;?></td>
                                                            </tr>
                                                            <?php  $cnt++; }
                                                            ?>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                        <?php }?>
                                        
                                        </tr>
                                        
                                    </table>
                            </td>
                     
                            
                            
                        </tr>
                        <?php $i++; } ?>
                    </tbody>
                  </table>
                </div>
                    <?php 
                    //Displaying Pagination. 
                  echo $pagination;
                ?>
                <!-- /.table-responsive -->
              </div>
              <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
          </div>
        <!-- //Body Ends Here -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->
  <?php require_once('../../footer.php'); ?>
  </div>
  <!-- /#wrapper -->

  <!-- Metis Menu Plugin JavaScript -->
  <script src="../../js/metisMenu.min.js"></script>

  <!-- Custom Theme JavaScript -->
  <script src="../../js/startmin.js"></script>

  </body>
</html>
