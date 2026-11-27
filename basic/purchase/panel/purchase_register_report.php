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
              // scrollY: 400,
              // scrollX: true,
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
            <h4 class="page-header mark  alert-success p-3">Purchase Register Report</h4>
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
                    <a href="purchase_register_report.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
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
                      <form method="post" class="form-inline" action="Purchase_register_pdfdownload.php?date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&prj_id=<?php echo $prj_id ?>"> 
                          <input type="hidden" id="type" value="#tab-primary-1" name="type">
                          <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                      </form>
                      <form method="post" class="form-inline" action="Purchase_register_excelexport.php?date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>&prj_id=<?php echo $prj_id ?>"> 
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
                        <th>CS REQUEST DT</th>
                        <th>CS REQUEST BY</th>
                        <th>WARRANTY PERIOD</th>
                        <th>STG-1 APV</th>
                        <th>STG-2 APV</th>
                        <th>FINAL APV</th>
                        <th>PO TERM</th>
                        <th>STG-1 APV DT</th>
                        <th>STG-2 APV DT</th>
                        <th>STG-3 APV DT</th>
                        <th>PO DATE</th>
                        <th>PO NO</th>
                        <th>PO ACCEPTANCE DT</th>
                        <th>PAY REQ DT</th>
                        <th>PAY REQ BY</th>
                        <th>STG-1 APV DATE</th>
                        <th>STG-2 APV DATE</th>
                        <th>STG-3 APV DATE</th>
                        <th>PR OFF DT</th>
                        <th>MAT DESPATCH DT</th>
                        <th>MATERIAL REACHED DT</th>
                        <th>MRN</th>
                        <th>GODOWN NAME</th>
                        <th>TAT</th>
                        <th>AGE</th>
                        <th>SUPPLIER INVOICE PROCESSING</th>
                       
                       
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
                        $limit = 1;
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
                                      <th>BMS NAME</th>
                                      <th>Material Details</th>
                                      <th>PROCUREMENT REQUEST(DATE)</th>
                                      <th>COMPANY PR NO</th>
                                      <th>PROJECT PR NO</th>
                                      <th>REQUEST DT(ENTRY DT)</th>
                                      <th>REQUEST BY</th>
                                      <th>STG APV DT</th>
                                      <th>STG APV BY</th>
                                      
                                    </tr>
                                        <tr>
                                        <?php
                                    
                                     $vwb = "SELECT DISTINCT z.*,x.`project_name`,y.unique_id as unid,prj_bms_supply_mstr.bms_supply FROM `prj_bill_material` x, `prj_material_info` y, `prj_sub_bms` z,prj_bms_supply_mstr WHERE x.`id` = $fth->mtid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = z.`id` AND prj_bms_supply_mstr.id =z.main_bms_id";
                                       
                                        $bmsqry=mysqli_query($con,$vwb);
                                         
                                     
                                        $r=1;
                                        while($fetchbms=mysqli_fetch_object($bmsqry)) {?>
                                            <tr>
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

                                                            

                                      
                                                            $cnt=1;
                                                            while($fetch=mysqli_fetch_object($query3)) {
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $fetch->material_name; ?></td>
                                                                <td><?php echo $fetch->per_pc; ?></td>
                                                                <td><?php echo $fetch->uom; ?></td>
                                                                <td><?php echo $fetch->qty; ?></td>
                                                                <td><?php echo $fetch->total_pc; ?></td>
                                                               
                                                            </tr>
                                                            <?php  $cnt++; }
                                                            ?>
                                                    </tbody>
                                                </table>
                                            </td>
                                          <?php                      
                                             $qry4="SELECT c.sub_work,c.req_date,c.created_on,c.reqno,c.placed_by,c.sp_id,c.id as reqid FROM prj_requisition c
                                             WHERE  c.`project_name` = $fth->pjid
                                             AND c.sub_work = $fetchbms->id"; 
                                             $reqdata=mysqli_query($con,$qry4);
                                             $reqquery=mysqli_fetch_object($reqdata);
                                            ?>
                                            <td><?php echo $reqquery->req_date; ?></td>
                                            <td><?php echo $reqquery->reqno; ?> </td>
                                            <td> </td>
                                            <td><?php echo $reqquery->created_on; ?> </td>
                                            <?php 
                                            $qryrq="SELECT m.fullname FROM mstr_emp m
                                            WHERE  m.`id` = $reqquery->placed_by";
                                            $reqempby=mysqli_query($con,$qryrq);
                                            $reqempbyquery=mysqli_fetch_object($reqempby);?>
                                            <td><?php echo $reqempbyquery->fullname; ?> </td>
                                            <?php
                                            $ft_apv = mysqli_query($con,"SELECT a.`fullname`,x.approval_date FROM `prj_req_approval` x, `mstr_emp` a WHERE x.`reqno` = $reqquery->reqno AND x.`approved_by` = a.`id` ");
                                            $aprvd = mysqli_fetch_object($ft_apv);
                                            ?>
                                            <td><?php echo $aprvd->approval_date; ?> </td>
                                            <td><?php echo $aprvd->fullname; ?> </td>
                                            
                                        </tr>
                                        <?php }?>
                                        
                                        </tr>
                                        
                                    </table>
                            </td>
                            <?php 
                       
                        $sql3="SELECT x.*,y.`pname`,a.`fullname`,b.cs_status FROM prj_cs_approval x
                        LEFT JOIN prj_project y ON x.prjct_id = y.id
                        LEFT JOIN prj_cs_quotation z ON x.rfq_no = z.rfq_no
                        LEFT JOIN mstr_emp a ON x.raised_by_id = a.id
                        LEFT JOIN prj_cs_approval_msg b ON x.rfq_no = b.rfq_no
                        WHERE x.prjct_id = $fth->pjid";


                        $newpp=mysqli_query($con,$sql3);
                        $fetchpurchase = mysqli_fetch_object($newpp);
                        ?>
                        <td><?php echo $fetchpurchase->req_date; ?> </td>
                        <td><?php echo $fetchpurchase->fullname; ?> </td>
                        
                       
                        <td> </td>
                        <?php $csstatus=$fetchpurchase->cs_status ?>   
                        <td>
                        <?php if($csstatus == 1){
                        $newpp2 = mysqli_query($con,"SELECT a.`fullname` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='1'");
                         $aprvd1 = mysqli_fetch_object($newpp2);
                            ?>
                            <?php echo $aprvd1->fullname; ?>
                         <?php  } ?>                
                         </td>
                         <td>
                        <?php if($csstatus == 2){
                        $newpp2 = mysqli_query($con,"SELECT a.`fullname` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='2'");
                         $aprvd1 = mysqli_fetch_object($newpp2);
                            ?>
                            <?php echo $aprvd1->fullname; ?>
                         <?php  } ?>                
                         </td>
                         <td>
                        <?php if($csstatus == 3){
                        $newpp2 = mysqli_query($con,"SELECT a.`fullname` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='3 '");
                         $aprvd1 = mysqli_fetch_object($newpp2);
                            ?>
                            <?php echo $aprvd1->fullname; ?>
                         <?php  } ?>                
                         </td>
                        
                        <td> </td>
                        <td>
                        <?php if($csstatus == 1){
                        $newpp2 = mysqli_query($con,"SELECT b.`status_dt` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='1'");
                         $aprvd1 = mysqli_fetch_object($newpp2);
                            ?>
                            <?php echo $aprvd1->status_dt; ?>
                         <?php  } ?>                
                         </td>
                         <td>
                        <?php if($csstatus == 2){
                        $newpp2 = mysqli_query($con,"SELECT b.`status_dt` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='2'");
                         $aprvd1 = mysqli_fetch_object($newpp2);
                            ?>
                            <?php echo $aprvd1->status_dt; ?>
                         <?php  } ?>                
                         </td>
                         <td>
                        <?php if($csstatus == 3){
                        $newpp2 = mysqli_query($con,"SELECT b.`status_dt` FROM `prj_cs_approval` x,`prj_project` y,`prj_cs_quotation` z,`mstr_emp` a,`prj_cs_approval_msg` b WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = $fth->pjid AND x.`rfq_no` = b.`rfq_no` AND b.`prsn_id` = a.`id` AND b.`cs_status`='3 '");
                         $aprvd1 = mysqli_fetch_object($newpp2);
                            ?>
                            <?php echo $aprvd1->status_dt; ?>
                         <?php  } ?>                
                         </td>
                         <?php 
                          $result2 = mysqli_query($con,"SELECT y.po_no,DATE(y.created_on) as apprv_date  FROM `prj_po_order` y WHERE y.`prj_id` = $fth->pjid");
                          $fetch3 = mysqli_fetch_object($result2);
                        ?>
                        <td><?php echo $fetch3->apprv_date; ?> </td>
                        <td><?php echo $fetch3->po_no; ?> </td>
                       
                        <td> </td>
                        <?php 
                         $qrypay="SELECT f.payreq_dt,f.payreq_by_id as payby,f.pay_request_id as payreq FROM fin_all_pay_request f,fin_payment_request_supplier s
                         WHERE s.payreq_id = $reqquery->reqid AND  S.`prjctnm` = $fth->pjid ";
                         $payreqdata=mysqli_query($con,$qrypay);
                         $payreqquery=mysqli_fetch_object($payreqdata);

                              $sql5 = "SELECT a.`fullname` FROM  `mstr_emp` a WHERE a.`id`='$payreqquery->payby'";
                              $qry5=mysqli_query($con,$sql5);
                              $reqby = mysqli_fetch_object($qry5);
                        
                         ?>
                        <td><?php echo $payreqquery->payreq_dt; ?></td>
                        <td><?php echo $reqby->fullname; ?></td>
                        <?php 
                        $sql6 = "SELECT a.`reqaprvstg`,a.`created_on` FROM  `fin_payreq_aprvl_msg` a WHERE a.`payreqid`='$payreqquery->payreq'";
                        $qry5=mysqli_query($con,$sql6);
                        $fetch4 = mysqli_fetch_object($qry5);
                        ?>
                        <?php if($fetch4->reqaprvstg == 1){
                        $qry6 = mysqli_query($con,"SELECT a.`reqaprvstg`,a.`created_on` FROM  `fin_payreq_aprvl_msg` a WHERE a.`payreqid`='$payreqquery->payreq' AND a.`reqaprvstg`='1'");
                         $apprv_st = mysqli_fetch_object($qry6);
                         $aprvsts=$apprv_st->created_on;
                         $apdate = date('Y:m:d', strtotime($aprvsts));
                        ?>
                        <?php  } ?>  

                        <?php if($fetch4->reqaprvstg == 2){
                        $qry6 = mysqli_query($con,"SELECT a.`reqaprvstg`,a.`created_on` FROM  `fin_payreq_aprvl_msg` a WHERE a.`payreqid`='$payreqquery->payreq' AND a.`reqaprvstg`='2'");
                         $apprv_st = mysqli_fetch_object($qry6);
                         $aprvsts=$apprv_st->created_on;
                         $apdate2 = date('Y:m:d', strtotime($aprvsts));
                        ?>
                        <?php  } ?> 
                        <?php if($fetch4->reqaprvstg == 3){
                        $qry6 = mysqli_query($con,"SELECT a.`reqaprvstg`,a.`created_on` FROM  `fin_payreq_aprvl_msg` a WHERE a.`payreqid`='$payreqquery->payreq' AND a.`reqaprvstg`='3'");
                         $apprv_st = mysqli_fetch_object($qry6);
                         $aprvsts=$apprv_st->created_on;
                         $apdate3 = date('Y:m:d', strtotime($aprvsts));
                        ?>
                        <?php  } ?> 
                        <td> <?php echo $apdate; ?></td>
                        <td><?php echo $apdate2; ?> </td>
                        <td><?php echo $apdate3; ?> </td>

                        <td> </td>
                        <?php 
                        //$qry7 = mysqli_query($con,"SELECT a.`dispatch_date`,a.`arrval_date`,a.inv_no invno FROM  `prj_dispatch` a WHERE a.`prj_id`='$fth->pjid'");
                        $qry7 = mysqli_query($con,"SELECT x.* FROM `prj_dispatch` x,`prj_supplier` y,`prj_inventory` z , `prj_organisation` a WHERE  x.`suplr_name_id`='$fth->cid' AND x.`godwn_id`=z.`id` AND x.`org_name_id`=a.`id` AND x.`status`='1' GROUP BY x.`unique_id`");
                        $dispatch = mysqli_fetch_object($qry7);
                         ?>
                        <td><?php echo $dispatch->dispatch_date; ?> </td>
                        <td><?php echo $dispatch->arrval_date; ?> </td>
                        <?php
                             $sql7=mysqli_query($con,"SELECT a.inv_no FROM prj_dispatch a
                             LEFT JOIN prj_project y ON a.prj_id = y.id
                             WHERE a.prj_id = '$fth->pjid'
                             GROUP BY a.prj_id"); 
                             $mrn=mysqli_fetch_object($sql7);

                             $sql10="SELECT a.mrn_status FROM prj_mrn a
                             WHERE a.inv_no = '$mrn->inv_no'";
                             $mrnst=mysqli_query($con,$sql10);
                             $mrn_status = mysqli_fetch_object($mrnst);
                                
                           
                             $sql8="SELECT a.mrn_no FROM prj_mrn a
                             WHERE a.inv_no = '$mrn->inv_no'
                             Group BY a.inv_no";
                             $mrnname=mysqli_query($con,$sql8);

                             $sql9="SELECT y.inventory_name FROM prj_mrn a
                             LEFT JOIN prj_inventory y ON a.godwn_id = y.id
                             WHERE a.inv_no = '$mrn->inv_no'
                             Group BY a.inv_no";
                             $godownname=mysqli_query($con,$sql9);

                        ?>
                        <td>
                            <?php 
                            $cnt=1;
                            while($fetchmrn=mysqli_fetch_object($mrnname)) {
                                echo $fetchmrn->mrn_no;
                                $cnt++; }
                            ?>
                        </td>
                        <td> 
                            <?php 
                                $cnt=1;
                                while($fetchgdwn=mysqli_fetch_object($godownname)) {
                                echo $fetchgdwn->inventory_name;
                                $cnt++; }
                            ?>
                        </td>
                        <td> </td>
                        <td> </td>
                        <td><?php if ($mrn_status->mrn_status == '0'){ echo 'No';} else if($mrn_status->mrn_status ==  1) { echo 'Recheck';}else if($mrn_status->mrn_status ==  2){echo 'Submitted';} else{ echo 'Approved';} ?></td>                           
                            
                            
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
