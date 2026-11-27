<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Rate Chart : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <link href="../../css/responsive.css" rel="stylesheet">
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
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>

        <![endif]-->
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

        

        <link rel="shortcut icon" href="../../images/favicon.png" />
<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
        <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
<!--Data Table-->  
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!--End Data Table-->

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
    $(document).ready(function () {
      //Pagination numbers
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
    $(document).ready(function() {
      $("#yearpicker").change(function() { 
        var yr_nm = $(this).val();
        //alert(yr_nm);
        if(yr_nm != "") {
          window.location.href = "new_rate_chart.php?yearpicker="+yr_nm;
        }
      });
    });
</script>
<script type="text/javascript">
function reload()
  {


  var val=search.mtrl_id.value;
 // ;
 
//alert (c);
 var parameterone = (document.location.href.match(/\?/) ? '&' : '?') + 'mtrl_id';

 //alert(parameterone);
 document.location.href = document.location.href + parameterone + '=' + val;

  }
</script>
    </head>
    <body>

        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="page-header">Rate Chart Report</h4>
            </div>
                    <!-- /.col-lg-12 -->
            <div class="col-lg-12 col-md-12 col-sm-12">
                <form name="form" method="get" onsubmit="return valid_form();">
                  <div class="form-row">
                     <div class="form-group col-xs-12 col-sm-6 col-md-6 col-lg-3">
                        <label for="pid"><b>Select Year</b></label>
                        <select name="yearpicker" class="form-control" id="yearpicker">
                            <option value="">---Select Year---</option>
                            <?php
                            if(isset($_GET['yearpicker'])){
                            $yearpicker = $_GET['yearpicker'];
                            $now_year=date("Y");
                            }else{
                            $yearpicker = date("Y");
                            $now_year=date("Y");
                            }
                            for ($i = $now_year; $i > 2000; $i--)
                            { 
                            
                            ?>
                            <option value="<?php echo $i;?>"<?php if($yearpicker==$i){echo "selected";}?>><?php echo $i;?></option>
                            <?php
                            }
                            ?>
                        </select>
                     </div>
                     <div class="form-group col-xs-12 col-sm-12 col-md-6 col-lg-3">
                        <label for="year">Select Material</label>
                        <select name="mtrl_id" class="form-control" id="mtrl_id" required="">
                        <option value="">--Select Material--</option>
                        <?php 
                        $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_material` WHERE status='1' ");

                       while ($fetch = mysqli_fetch_object($sql_fetchs))
                        { 
                        $selected = ( $fetch->id==$_GET['mtrl_id'] ? ' selected' : '' );
                        echo '<option value="'.$fetch->id.'"'.$selected.'>'.$fetch->material_name.'</option>';
                        }
                        ?>
                        </select>
                     </div>
                     <div class="form-group col-xs-12 col-sm-6 col-lg-6 text-right">
                        <div style="margin-top: 23px;">
                          <input type="submit" name="Search" class="btn btn-primary btn-xs" value="Search">
                           <a href="new_rate_chart.php?yearpicker=<?php echo date("Y"); ?>" type="button" class="btn btn-info"><span class = "glyphicon glyphicon-refresh"><span></a>
                        </div>
                     </div>
                  </div>
                </form>
            </div>
        </div>
         
                <!-- /.row -->
        <div class="row">
                <!-- Body Starts Here -->    
        <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   
            <div class="col-lg-12">
              <div class="panel panel-default">
                <div class="panel-heading">
                    <b>Year:</b> <?php if(isset($_GET['yearpicker'])) {
                      echo $_GET['yearpicker'];
                    }else{
                    echo date("Y");
                    ?>

                    <?php
                    } 
                    if(isset($_GET['yearpicker'])){
                    $yearpicker = $_GET['yearpicker'];
                    }else{
                    $yearpicker = date("Y"); 
                    }
                    if(isset($_GET['mtrl_id'])){
                    $mtrl_id = $_GET['mtrl_id'];
                    }else{
                    $mtrl_id ="";  
                    }
                    ?>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_rate_chart.php?yearpicker=<?php echo $yearpicker;?>&mtrl_id=<?php echo $mtrl_id;?>&type=1"> 
                        <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    </span>
                    <span style="float:right;">
                    <form method="post" class="form-inline" action="downld_rate_chart_xlxs.php?yearpicker=<?php echo $yearpicker;?>&mtrl_id=<?php echo $mtrl_id;?>&type=1">
                        <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                    </form>
                    
                    </span>
                  
              </div>
          <!-- /.panel-heading -->
          <div class="panel-body">
            <div class="table-responsive">
                <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                    <thead>
                        <tr>
                            <th>Sl. No.</th>
                            <th>Materials</th>
                            <th>Jan</th>
                            <th>Feb</th>
                            <th>Mar</th>
                            <th>April</th>
                            <th>May</th>
                            <th>June</th>
                            <th>July</th>
                            <th>Aug</th>
                            <th>Sep</th>
                            <th>Oct</th>
                            <th>Nov</th>
                            <th>Dec</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php

                    if(isset($_GET['mtrl_id']) && $_GET['mtrl_id']!="") // For Search

                    {
                    $mtrl_id = mysqli_real_escape_string($con,$_GET['mtrl_id']);
                    $yr = $_GET['yearpicker'];  // Prevent SQL-Injection
                    $test = "SELECT a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id AND a.`matid`='$mtrl_id' and YEAR(z.`created_on`)='$yr' UNION SELECT t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` AND t.`material_id`='$mtrl_id' and YEAR(s.`created_on`)='$yr' and s.`status`='1' ";
                    // echo  $test;exit;

                    }

                    else{
                    if(isset($_GET['yearpicker']) && $_GET['yearpicker']!=""){
                       $yr = $_GET['yearpicker']; 
                       }else{
                            $yr = date("Y");
                       }
                    $test = "SELECT a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and YEAR(z.`created_on`)='$yr'  UNION SELECT t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and YEAR(s.`created_on`)='$yr'  and s.`status`='1' ";
                    }

                    $result = mysqli_query($con,$test); 
                    if(mysqli_num_rows($result)>0){
                    $i=1; 
                    while($fetchp=mysqli_fetch_object($result))
                    {
                    ?>
                    <tr class="cont">
                        <td><?php echo $i; ?></td>
                        <td>
                        <?php $mname = mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id`=".$fetchp->matid) ;
                        $mtft = mysqli_fetch_object($mname);
                        ?> <a href="view_rate_chart.php?id=<?php echo $fetchp->matid; ?>&yr=<?php echo $yr; ?>" style="text-decoration:none;color:#0d8707;" ><b><?php echo $mtft->material_name;?></b></a>
                        </td>
                        <td><?php $test2 = "SELECT  L.created_on,L.rate,L.matid From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='01' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='01' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                        // echo $test2;exit;
                        $result2 = mysqli_query($con,$test2);
                        if($rw = mysqli_num_rows($result2) > 0){
                        $fetchp2=mysqli_fetch_object($result2);
                        echo 'RS:'.$fetchp2->rate; }?></td>
                        <td><?php $testfeb = "SELECT  L.created_on,L.rate,L.matid From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='02' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='02' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                        $resultfeb = mysqli_query($con,$testfeb);
                        if($rwfeb = mysqli_num_rows($resultfeb) > 0){
                        $fetchpfeb=mysqli_fetch_object($resultfeb);

                        echo 'RS: '.$fetchpfeb->rate; }?>
                        </td>
                        <td>
                        <?php $testmar = "SELECT  L.created_on,L.rate,L.matid
                        From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='03' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='03' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                        $resultmar = mysqli_query($con,$testmar);
                        if($rwmar = mysqli_num_rows($resultmar) > 0){
                        $fetchpmar=mysqli_fetch_object($resultmar);

                        echo 'RS: '.$fetchpmar->rate; }?>
                        </td>
                        <td>
                        <?php $testapr = "SELECT  L.created_on,L.rate,L.matid
                        From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='04' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='04' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                        $resultapr = mysqli_query($con,$testapr);
                        if($rwapr = mysqli_num_rows($resultapr) > 0){
                        $fetchpapr=mysqli_fetch_object($resultapr);

                        echo 'RS: '.$fetchpapr->rate; }?>
                        </td>
                        <td>
                        <?php $testmay = "SELECT  L.created_on,L.rate,L.matid
                        From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='05' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='05' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                        $resultmay = mysqli_query($con,$testmay);
                        if($rwmay = mysqli_num_rows($resultmay) > 0){
                        $fetchpmay=mysqli_fetch_object($resultmay);

                        echo 'RS: '.$fetchpmay->rate; }?>
                        </td>
                        <td>
                        <?php $testjun = "SELECT  L.created_on,L.rate,L.matid
                        From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='06' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='06' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                        $resultjun = mysqli_query($con,$testjun);
                        if($rwjun = mysqli_num_rows($resultjun) > 0){
                        $fetchpjun=mysqli_fetch_object($resultjun);

                        echo 'RS: '.$fetchpjun->rate; }?>
                        </td>
                        <td>
                        <?php $testjul = "SELECT  L.created_on,L.rate,L.matid
                        From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='07' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='07' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                        $resultjul = mysqli_query($con,$testjul);
                        if($rwjul = mysqli_num_rows($resultjul) > 0){
                        $fetchpjul=mysqli_fetch_object($resultjul);

                        echo 'RS: '.$fetchpjul->rate; }?>
                        </td>
                        <td>
                        <?php $testaug = "SELECT  L.created_on,L.rate,L.matid
                        From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='08' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='08' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                        $resultaug = mysqli_query($con,$testaug);
                        if($rwaug = mysqli_num_rows($resultaug) > 0){
                        $fetchpaug=mysqli_fetch_object($resultaug);

                        echo 'RS: '.$fetchpaug->rate; }?>
                            
                        </td>
                        <td>
                        <?php $testsep = "SELECT  L.created_on,L.rate,L.matid
                        From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='09' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='09' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                        $resultsep = mysqli_query($con,$testsep);
                        if($rwsep = mysqli_num_rows($resultsep) > 0){
                        $fetchpsep=mysqli_fetch_object($resultsep);

                        echo 'RS: '.$fetchpsep->rate; }?>

                        </td>
                        <td>
                        <?php $testoct = "SELECT  L.created_on,L.rate,L.matid
                        From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='10' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='10' and YEAR(s.`created_on`)='$yr'  ) AS  L    order by L.created_on desc"; 
                        $resultoct = mysqli_query($con,$testoct);
                        if($rwoct = mysqli_num_rows($resultoct) > 0){
                        $fetchpoct=mysqli_fetch_object($resultoct);

                        echo 'RS: '.$fetchpoct->rate; }?>
                            
                        </td>
                        <td>
                        <?php $testnov = "SELECT  L.created_on,L.rate,L.matid
                        From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='11' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='11' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                        $resultnov = mysqli_query($con,$testnov);
                        if($rwnov = mysqli_num_rows($resultnov) > 0){
                        $fetchpnov=mysqli_fetch_object($resultnov);

                        echo 'RS: '.$fetchpnov->rate; }?>
                            
                        </td>
                        <td>
                        <?php $testdec = "SELECT  L.created_on,L.rate,L.matid
                        From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='12' and YEAR(z.`created_on`)='$yr'  UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='12' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                        $resultdec = mysqli_query($con,$testdec);
                        if($rwdec = mysqli_num_rows($resultdec) > 0){
                        $fetchpdec=mysqli_fetch_object($resultdec);

                        echo 'RS: '.$fetchpdec->rate; }?>
                            
                        </td>
                    </tr>
                    <?php $i++;}}?>
                    </tbody>
                </table>


            </div>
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

<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
    }
?>
                                        
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->
<script>
    $(document).ready(function() {
    $('#mtrl_id').select2();
    });
</script>
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>
       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
