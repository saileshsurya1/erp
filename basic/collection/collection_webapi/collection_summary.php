<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');?>
<?php include_once('../workflownotif.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Monthly Summary:" ;} ?> : Suryam Group</title>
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
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
    <!-- // -->
    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <script>
        $(document).ready(function() { 
            startclock ();
         
            $('.tbl').DataTable(); 
        })

        $(function () {
            $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
        });
    </script>
    <style>
        @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
      .heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
      .heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
      .content-quality{float:left;width:193px;}
      .content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
      .content-quality p span{display:block;}
      .tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
      .tabtop .active a:before{content:"";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
      .tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
      .tabtop .active a:hover{color:#fff !important;}
      .tabtop .active a{background-color:#e31837 !important;color:#FFF !important;}
      .margin-tops{margin-top:30px;}
      .tabtop li a:last-child{padding:10px 22px;}
      .thbada{padding:10px 28px !important;}
      section p{font-family:'Lato', sans-serif;}
      .margin-tops4{margin-top:20px;}
      .tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
      .services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
      .services a:hover{color:#000;}
      .services h1{margin-top:0px !important;}
      .heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
    </style>
</head>
<body>

    <div id="wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); // include Menu Portion ?>
        </nav>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header">Monthly Summary</h4>
                </div>
                <?php if(isset($msg)) { echo $msg; } ?>
            </div>
            <div class="row">
                <form action="" method="get">
                    <div class="col-lg-12">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="amount">ORGANISATION</label>
                                <select class="form-control" name="organisation" id="organisation">
                                    <option value="">SELECT ORGANISATION</option>
                                    <?php
                                    $sql_org = mysqli_query($con,"SELECT id,organisation FROM prj_organisation");
                                    while($fetch_org = mysqli_fetch_object($sql_org))
                                    { 
                                        ?>
                                        <option value="<?php echo $fetch_org->id;?>" <?php if(isset($_GET['organisation']) && $fetch_org->id==$_GET['organisation']){echo "selected";}?>><?php echo $fetch_org->organisation;?></option>
                                        <?php 
                                    }
                                    ?>
                                </select>                            
                            </div>
                        </div>
                        <div class="form-group col-xs-12 col-sm-6 col-lg-3">
                            <label for="frm_dt">From Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                               <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php if(isset($_GET['frmdate'])){echo $_GET['frmdate']; }else{echo date('Y-m-01');}?>" name="frmdate" id="frmdate">
                               <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="form-group col-xs-12 col-sm-6 col-lg-3">
                            <label for="to_dt">To Date</label>
                            <div class='input-group date' id='datetimepicker2'>
                               <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php if(isset($_GET['todate']) ){ echo $_GET['todate'];}else{echo date('Y-m-t');} ?>" name="todate" id="todate">
                               <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                        </div>
                        <div class="col-lg-1" style="padding-top: 10px;">    
                            <input type="submit" name="submitd" id="submitdt" value="Search" class="btn btn-success btn-xs"/>      
                        </div> 

                        <?php 
                        if(isset($_GET['frmdate']))
                        { 
                            ?>  
                            <div class="col-lg-1" style="padding-top: 10px;"> 
                                <span>  
                                    <a href="collection_summary.php" class="btn btn-primary btn-xs">Refresh</a> 
                                </span> 
                            </div>
                        <?php 
                        } 
                        ?>
                    </div>
                </form>
            </div>

            <!-- /.row -->
            <div class="row">                
                <div class="col-lg-12">
                    <div class="panel panel-default">
                            
                        <div class="panel-body">
                            <div class="col-lg-12">
                                
                                <section class="home-content-top">
                                    <div class="tabbable-panel">
                                        <div class="tabbable-line">
                                            <ul class="nav nav-tabs tabtop">
                                                <li class="active"> <a href="#tab_default1" data-toggle="tab">PROJECT</a></li>
                                                <li> <a href="#tab_default2" data-toggle="tab">CMC</a></li>
                                            </ul>
        
                                            <div class="tab-content margin-tops">
                                                <div class="tab-pane fade in active" id="tab_default1">
                                                <?php 
                                                    $whr = "";
                                                    $whr1 = "";
                                                    $whr_ei = "";
                                                    $whr1_ei = "";
                                                    $whr_coll = "";
                                                    $whr1_coll = "";
                                                    $dwnlod_link = '';
                                                    if(isset($_GET['frmdate']) && isset($_GET['todate']) && isset($_GET['organisation']))
                                                    {
                                                        $frmdate=$_GET['frmdate'];
                                                        $todate=$_GET['todate'];
                                                        $org_id=$_GET['organisation'];



                                                        if ($_GET['frmdate']!='' && $_GET['todate']!= "") 
                                                        {
                                                            $whr .= "AND x.`dated` BETWEEN '".$frmdate."' AND '".$todate."' ";
                                                            $whr_ei .= "AND dtl_ei.`dated` BETWEEN '".$frmdate."' AND '".$todate."' ";
                                                            $whr_coll .= "AND x.`created_date` BETWEEN '".$frmdate."' AND '".$todate."' ";
                                                            $f_date=date('Y-m-d', strtotime('-1 day', strtotime($frmdate)));
                                                            $l_date=date('Y-m-d', strtotime('-1 day', strtotime($todate)));
                                                        }

                                                        if ($_GET['organisation']!='') 
                                                        {
                                                            $whr1 .= "AND x.`orgn`='".$org_id."' ";
                                                            $whr1_ei .= "AND dtl_ei.`org_id`='".$org_id."' ";
                                                            $whr1_coll .= "AND y.`org_id`='".$org_id."' ";
                                                        }
                                                        $dwnlod_link .= "&frmdate=".$frmdate."&todate=".$todate."&organisation=".$org_id;
                                                    }else{
                                                        $frmdate="";
                                                        $todate="";
                                                        $org_id="";
                                                        $f_date=date('Y-m-01');
                                                        $l_date=date('Y-m-t');
                                                        $whr .= "AND x.`dated` BETWEEN '".$f_date."' AND '".$l_date."' ";
                                                        $whr_ei .= "AND dtl_ei.`dated` BETWEEN '".$f_date."' AND '".$l_date."' ";
                                                        $whr_coll .= "AND x.`created_date` BETWEEN '".$f_date."' AND '".$l_date."' ";
                                                        $dwnlod_link .= "&frmdate=".$frmdate."&todate=".$todate."&organisation=".$org_id;
                                                    }
                                                    
                                                    ?>
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <span style="float:right; padding-right:10px;margin-bottom:5px;">
                                                                <a href="proj_month_summary_dwnload.php?type=excel<?=$dwnlod_link?>" class="btn btn-primary btn-xs">Excel</a>
                                                            </span>
                                                            <!-- <span style="float:right; padding-right:10px;margin-bottom:5px;">
                                                               <a href="proj_month_summary_dwnload.php?type=pdf<?=$dwnlod_link?>" class="btn btn-warning btn-xs">PDF</a>
                                                            </span> -->
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 table-responsive">
                                                        <table class="table table-striped table-hover table-bordered tbl">
                                                            <thead>
                                                                <tr>
                                                                    <th>SL.NO.</th>
                                                                    <th>ORGANISATION</th>
                                                                    <th>PROJECT</th>
                                                                    <th>SUB PROJECT</th>
                                                                    <th>OPENING AMOUNT</th>
                                                                    <th>BILLING AMOUNT</th>
                                                                    <th>COLLECTED RECEIVED AMOUNT</th>
                                                                    <th>COLLECTED DEDUCTION AMOUNT</th>
                                                                    <th>COLLECTED TOTAL AMOUNT</th>
                                                                    <th>OUTSTANDING</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="org_list">
                                                                <?php
                                                                $p=0;
                                                                $subprj_sql=mysqli_query($con,"SELECT * FROM prj_subproject");
                                                                
                                                                 while ($subprj_fetch = mysqli_fetch_object($subprj_sql)) 
                                                                 {
                                                                    
                                                                    $sql1 = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
                                                                    FROM prj_billprint AS x
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.orgn=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.dated <= '$f_date'");

                                                                    $sql_ei1= mysqli_query($con,"SELECT dtl_ei.*, y.spname, z.pname, org.organisation 
                                                                    FROM prj_billprint_ei AS x
                                                                    LEFT JOIN prj_billprint_ei_dtl AS dtl_ei ON dtl_ei.bill_id=x.id
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.org_id=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND dtl_ei.bill_type='EI' AND x.dtl_ei <= '$f_date'");

                                                                    $opening_proj=0;
                                                                    $opening_ei=0;
                                                                    $total_coll_amt1=0;
                                                                    $project_name="";
                                                                    $sub_project_name="";
                                                                    $organisation="";
                                                                    if(mysqli_num_rows($sql1)>0 || mysqli_num_rows($sql_ei1)>0) 
                                                                    {
                                                                    $sql = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
                                                                    FROM prj_billprint AS x
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.orgn=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.dated <= '$f_date'");

                                                                    $sql_ei= mysqli_query($con,"SELECT dtl_ei.*, y.spname, z.pname, org.organisation 
                                                                    FROM prj_billprint_ei AS x
                                                                    LEFT JOIN prj_billprint_ei_dtl AS dtl_ei ON dtl_ei.bill_id=x.id
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.org_id=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND dtl_ei.bill_type='EI' AND dtl_ei.dated <= '$f_date'");

                                                                        while ($fetch = mysqli_fetch_object($sql))
                                                                        {
                                                                        $unique_id = $fetch->unique_id;
                                                                        $project_name=$fetch->pname;
                                                                        $sub_project_name=$fetch->spname;
                                                                        $organisation=$fetch->organisation;
                                                                        
                                                                        $WS_amt_details = mysqli_query($con,"SELECT SUM(amount) AS WS_amnt FROM prj_amt_details  WHERE unique_id='".$unique_id."' ");
                                                                        if(mysqli_num_rows($WS_amt_details)>0){
                                                                        $fetch_WS_amt=mysqli_fetch_object($WS_amt_details);
                                                                        $proj_amt=$fetch_WS_amt->WS_amnt;
                                                                        }else{
                                                                        $proj_amt=0;   
                                                                        }
    
                                                                        $trial_amt_details = mysqli_query($con,"SELECT SUM(amount) AS trial_amnt FROM prj_amt_trial_details  WHERE unique_id='".$unique_id."' ");
                                                                        if(mysqli_num_rows($trial_amt_details)>0){
                                                                        $fetch_trial_amt=mysqli_fetch_object($trial_amt_details);
                                                                        $proj_trial_amnt=$fetch_trial_amt->trial_amnt;
                                                                        }else{
                                                                        $proj_trial_amnt=0;  
                                                                        }
    
                                                                        $opening_proj = $opening_proj+$proj_amt+$proj_trial_amnt;
                                                                        }
                                                                        
                                                                        while ($fetch_ei = mysqli_fetch_object($sql_ei))
                                                                        {
                                                                        $unique_id_ei = $fetch_ei->unique_id;
                                                                        $project_name=$fetch_ei->pname;
                                                                        $sub_project_name=$fetch_ei->spname;
                                                                        $organisation=$fetch_ei->organisation;
    
                                                                        $WS_amt_details_ei = mysqli_query($con,"SELECT SUM(amount) AS WS_amnt_ei FROM prj_amt_details_ei WHERE unique_id='".$unique_id_ei."' ");
                                                                        if(mysqli_num_rows($WS_amt_details_ei)>0){
                                                                        $fetch_WS_amt_ei=mysqli_fetch_object($WS_amt_details_ei);
                                                                        $proj_amt_ei=$fetch_WS_amt_ei->WS_amnt_ei;
                                                                        }else{
                                                                        $proj_amt_ei=0;   
                                                                        }
    
                                                                        $trial_amt_details_ei = mysqli_query($con,"SELECT SUM(amount) AS trial_amnt_ei FROM prj_amt_trial_details_ei  WHERE unique_id='".$unique_id_ei."' ");
                                                                        if(mysqli_num_rows($trial_amt_details_ei)>0){
                                                                        $fetch_trial_amt_ei=mysqli_fetch_object($trial_amt_details_ei);
                                                                        $proj_trial_amnt_ei=$fetch_trial_amt_ei->trial_amnt_ei;
                                                                        }else{
                                                                        $proj_trial_amnt_ei=0;  
                                                                        }
    
                                                                        $opening_ei = $opening_ei+$proj_amt_ei+$proj_trial_amnt_ei; 
                                                                        }

                                                                        $coll_sql1 = mysqli_query($con,"SELECT x.*, SUM(x.coll_amount) AS total_coll_amt1 FROM coll_collection AS x
                                                                        LEFT JOIN prj_billprint_ei AS y ON x.EI_invoice_no=y.EI_inv_no
                                                                        WHERE x.collection_approve NOT IN('3','6','9') AND x.collection_approve = '7' AND y.sp_id='$subprj_fetch->id'  AND x.created_date <= '$f_date'");
                                                                        
                                                                        $coll_fetch1=mysqli_fetch_object($coll_sql1);
                                                                        $total_coll_amt1=$coll_fetch1->total_coll_amt1;
                                                                        

                                                                    }else{
                                                                    $sql = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
                                                                    FROM prj_billprint AS x
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.orgn=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id'");

                                                                    $sql_ei= mysqli_query($con,"SELECT dtl_ei.*, y.spname, z.pname, org.organisation 
                                                                    FROM prj_billprint_ei AS x
                                                                    LEFT JOIN prj_billprint_ei_dtl AS dtl_ei ON dtl_ei.bill_id=x.id
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.org_id=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND dtl_ei.bill_type='EI'");
                                                                    }
                                                                if(mysqli_num_rows($sql)>0 || mysqli_num_rows($sql_ei)>0)
                                                                {
                                                                    while($row_fetch=mysqli_fetch_object($sql)){
                                                                        $project_name=$row_fetch->pname;
                                                                        $sub_project_name=$row_fetch->spname;
                                                                        $organisation=$row_fetch->organisation;
                                                                    }
                                                                    while($row_fetch1=mysqli_fetch_object($sql_ei)){
                                                                        $project_name=$row_fetch1->pname;
                                                                        $sub_project_name=$row_fetch1->spname;
                                                                        $organisation=$row_fetch1->organisation;
                                                                    }
                                                                    $proj_sql = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
                                                                    FROM prj_billprint AS x
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.orgn=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' $whr $whr1");

                                                                    $proj_sql_ei= mysqli_query($con,"SELECT dtl_ei.*, y.spname, z.pname, org.organisation 
                                                                    FROM prj_billprint_ei AS x
                                                                    LEFT JOIN prj_billprint_ei_dtl AS dtl_ei ON dtl_ei.bill_id=x.id
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.org_id=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND dtl_ei.bill_type='EI' $whr_ei $whr1_ei");

                                                                    $coll_sql = mysqli_query($con,"SELECT x.*, SUM(x.coll_amount) AS total_coll_amt,SUM(x.cash_rcv) AS tot_received_amt,SUM(x.deduction) AS tot_deduct_amt FROM coll_collection AS x
                                                                    LEFT JOIN prj_billprint_ei AS y ON x.EI_invoice_no=y.EI_inv_no
                                                                    WHERE x.collection_approve NOT IN('3','6','9') AND x.collection_approve = '7' AND y.sp_id='$subprj_fetch->id' $whr_coll");

                                                                    
                                                                    $p++;

                                                                    $total_WST_amnt=0;
                                                                    $total_WST_amnt_ei=0;
                                                                    
                                                                    
                                                                    if(mysqli_num_rows($proj_sql)>0){
                                                                        while ($proj_fetch = mysqli_fetch_object($proj_sql))
                                                                        {
                                                                        $unique_id = $proj_fetch->unique_id;
                                                                        $project_name=$proj_fetch->pname;
                                                                        $sub_project_name=$proj_fetch->spname;
                                                                        $organisation=$proj_fetch->organisation;

                                                                        $WS_amt_details = mysqli_query($con,"SELECT SUM(amount) AS WS_amnt FROM prj_amt_details  WHERE unique_id='".$unique_id."' ");
                                                                        if(mysqli_num_rows($WS_amt_details)>0){
                                                                        $fetch_WS_amt=mysqli_fetch_object($WS_amt_details);
                                                                        $proj_amt=$fetch_WS_amt->WS_amnt;
                                                                        }else{
                                                                        $proj_amt=0;   
                                                                        }

                                                                        $trial_amt_details = mysqli_query($con,"SELECT SUM(amount) AS trial_amnt FROM prj_amt_trial_details  WHERE unique_id='".$unique_id."' ");
                                                                        if(mysqli_num_rows($trial_amt_details)>0){
                                                                        $fetch_trial_amt=mysqli_fetch_object($trial_amt_details);
                                                                        $proj_trial_amnt=$fetch_trial_amt->trial_amnt;
                                                                        }else{
                                                                        $proj_trial_amnt=0;  
                                                                        }

                                                                        $total_WST_amnt = $total_WST_amnt+$proj_amt+$proj_trial_amnt;
                                                                        }
                                                                    }
                                                                    if(mysqli_num_rows($proj_sql_ei)>0){
                                                                        while ($proj_fetch_ei = mysqli_fetch_object($proj_sql_ei))
                                                                        {
                                                                        $unique_id_ei = $proj_fetch_ei->unique_id;
                                                                        $project_name=$proj_fetch_ei->pname;
                                                                        $sub_project_name=$proj_fetch_ei->spname;
                                                                        $organisation=$proj_fetch_ei->organisation;

                                                                        $WS_amt_details_ei = mysqli_query($con,"SELECT SUM(amount) AS WS_amnt_ei FROM prj_amt_details_ei WHERE unique_id='".$unique_id_ei."' ");
                                                                        if(mysqli_num_rows($WS_amt_details_ei)>0){
                                                                        $fetch_WS_amt_ei=mysqli_fetch_object($WS_amt_details_ei);
                                                                        $proj_amt_ei=$fetch_WS_amt_ei->WS_amnt_ei;
                                                                        }else{
                                                                        $proj_amt_ei=0;   
                                                                        }

                                                                        $trial_amt_details_ei = mysqli_query($con,"SELECT SUM(amount) AS trial_amnt_ei FROM prj_amt_trial_details_ei  WHERE unique_id='".$unique_id_ei."' ");
                                                                        if(mysqli_num_rows($trial_amt_details_ei)>0){
                                                                        $fetch_trial_amt_ei=mysqli_fetch_object($trial_amt_details_ei);
                                                                        $proj_trial_amnt_ei=$fetch_trial_amt_ei->trial_amnt_ei;
                                                                        }else{
                                                                        $proj_trial_amnt_ei=0;  
                                                                        }

                                                                        $total_WST_amnt_ei = $total_WST_amnt_ei+$proj_amt_ei+$proj_trial_amnt_ei;
                                                                        }
                                                                    }

                                                                   

                                                                    if(mysqli_num_rows($coll_sql)>0){
                                                                        $fetch_coll=mysqli_fetch_object($coll_sql);
                                                                        $total_coll_amt=$fetch_coll->total_coll_amt;
                                                                        $total_rcv_amt=$fetch_coll->tot_received_amt;
                                                                        $total_ded_amt=$fetch_coll->tot_deduct_amt;
                                                                    }else{
                                                                        $total_coll_amt=0;
                                                                        $total_rcv_amt=0;
                                                                        $total_ded_amt=0;
                                                                    }
                                                                    $opening=($opening_proj+$opening_ei)-$total_coll_amt1;
                                                                    $total_bill_amt = $total_WST_amnt+$total_WST_amnt_ei;
                                                                    $out_sta=($opening+$total_bill_amt)-$total_coll_amt;
                                                                    ?>
                                                                    <tr>
                                                                        <td><?=$p ?></td>
                                                                        <td><?php echo $organisation;?></td>
                                                                        <td><?php echo $project_name;?></td>
                                                                        <td><?php echo $sub_project_name;?></td>
                                                                        <td><?php echo number_format($opening,2);?></td>
                                                                        <td><?php echo "Rs.". number_format($total_bill_amt,2); ?></td>
                                                                        <td><?php echo number_format($total_rcv_amt,2);?></td>
                                                                        <td><?php echo number_format($total_ded_amt,2);?></td>
                                                                        <td><?php echo number_format($total_coll_amt,2);?></td>
                                                                        <td><?php echo number_format($out_sta,2);?></td>
                                                                    </tr>
                                                                    <?php
                                                                    }
                                                                }
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade " id="tab_default2">
                                                    <?php 
                                                    $whr = "";
                                                    $whr1 = "";
                                                    $whr_ei = "";
                                                    $whr1_ei = "";
                                                    $whr_coll = "";
                                                    $whr1_coll = "";
                                                    $dwnlod_link = '';
                                                    if(isset($_GET['frmdate']) && isset($_GET['todate']) && isset($_GET['organisation']))
                                                    {
                                                        $frmdate=$_GET['frmdate'];
                                                        $todate=$_GET['todate'];
                                                        $org_id=$_GET['organisation'];



                                                        if ($_GET['frmdate']!='' && $_GET['todate']!= "") 
                                                        {
                                                            $whr .= "AND x.`dated` BETWEEN '".$frmdate."' AND '".$todate."' ";
                                                            $whr_ei .= "AND x.`dated` BETWEEN '".$frmdate."' AND '".$todate."' ";
                                                            $whr_coll .= "AND x.`created_date` BETWEEN '".$frmdate."' AND '".$todate."' ";
                                                            $f_date=date('Y-m-d', strtotime('-1 day', strtotime($frmdate)));
                                                            $l_date=date('Y-m-d', strtotime('-1 day', strtotime($todate)));
                                                        }

                                                        if ($_GET['organisation']!='') 
                                                        {
                                                            $whr1 .= "AND x.`orgn`='".$org_id."' ";
                                                            $whr1_ei .= "AND x.`orgn`='".$org_id."' ";
                                                            $whr1_coll .= "AND y.`org_id`='".$org_id."' ";
                                                        }
                                                        $dwnlod_link .= "&frmdate=".$frmdate."&todate=".$todate."&org_id=".$org_id;
                                                    }else{
                                                        $frmdate="";
                                                        $todate="";
                                                        $org_id="";
                                                        $f_date=date('Y-m-01');
                                                        $l_date=date('Y-m-t');
                                                        $whr .= "AND x.`dated` BETWEEN '".$f_date."' AND '".$l_date."' ";
                                                        $whr_ei .= "AND x.`dated` BETWEEN '".$f_date."' AND '".$l_date."' ";
                                                        $whr_coll .= "AND x.`created_date` BETWEEN '".$f_date."' AND '".$l_date."' ";
                                                        $dwnlod_link .= "&frmdate=".$frmdate."&todate=".$todate."&org_id=".$org_id;
                                                    }
                                                    
                                                    ?>
                                                    <div class="row">
                                                        <div class="col-lg-12" id="download_show">
                                                        <span style="float:right; padding-right:10px;margin-bottom:5px;">
                                                        <a href="cmc_summary_dwnld_excel.php?type=excel<?php echo $dwnlod_link;?>" class="btn btn-primary btn-xs">Excel</a>
                                                        </span>
                                                        <!--<span style="float:right; padding-right:10px;margin-bottom:5px;">-->
                                                        <!--<a href="cmc_summary_dwnld_pdf.php?type=1&frmdate=<?php echo $frmdate;?>&todate=<?php echo $todate;?>&org_id=<?php echo $org_id;?>" class="btn btn-warning btn-xs">PDF</a>-->
                                                        <!--</span>-->
                                                        </div>
                                                    </div>
                                                    <?php 
                                                    //$fetch_inputer=Get_inputter_download($con,$ses_emp_id,$session_menu);
                                                    ?>
                                            
                                              
                                                    <div class="col-md-12 table-responsive">
                                                        <table class="table table-striped table-hover table-bordered tbl">
                                                            <thead>
                                                                <tr>
                                                                    <th>SL.NO.</th>
                                                                    <th>ORGANISATION</th>
                                                                    <th>PROJECT</th>
                                                                    <th>SUB PROJECT</th>
                                                                    <th>OPENING AMOUNT</th>
                                                                    <th>BILLING AMOUNT</th>
                                                                    <th>COLLECTED RECEIVED AMOUNT</th>
                                                                    <th>COLLECTED DEDUCTION AMOUNT</th>
                                                                    <th>COLLECTED TOTAL AMOUNT</th>
                                                                    <th>OUTSTANDING</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="org_list">
                                                                <?php 
                                                                $i=0;
                                                                $subprj_sql=mysqli_query($con,"SELECT * FROM prj_subproject");
                                                                
                                                                while ($subprj_fetch = mysqli_fetch_object($subprj_sql)) 
                                                                {
                                                                    // echo "SELECT x.*, y.spname, z.pname, org.organisation 
                                                                    // FROM coll_cmc_billprint AS x
                                                                    // LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    // LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    // LEFT JOIN prj_organisation AS org ON x.orgn=org.id
                                                                    // WHERE x.approve_status NOT IN(3,6,9) AND y.id='$subprj_fetch->id' AND x.bill_type='PI' AND x.dated < '$f_date'";echo "<br>";

                                                                    $sql1 = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
                                                                    FROM coll_cmc_billprint AS x
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.orgn=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.bill_type='PI' AND x.dated <= '$f_date'");

                                                                    $sql_ei1= mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
                                                                    FROM coll_cmc_billprint_ei AS x
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.orgn=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.ei_type='2' AND x.dated <= '$f_date'");

                                                                    $opening_cmc=0;
                                                                    $opening_cmc_ei=0;
                                                                    $total_coll_amt1=0;
                                                                    $project_name="";
                                                                    $sub_project_name="";
                                                                    $organisation="";

                                                                    if(mysqli_num_rows($sql1)>0 || mysqli_num_rows($sql_ei1)>0) 
                                                                    {
                                                                        
                                                                    $sql = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
                                                                    FROM coll_cmc_billprint AS x
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.orgn=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.bill_type='PI' AND x.dated <= '$f_date'");

                                                                    $sql_ei= mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
                                                                    FROM coll_cmc_billprint_ei AS x
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.orgn=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.ei_type='2' AND x.dated <= '$f_date'");

                                                                        while ($fetch=mysqli_fetch_object($sql)) {
                                                                            $unique_id = $fetch->unique_id;
                                                                            $project_name=$fetch->pname;
                                                                            $sub_project_name=$fetch->spname;
                                                                            $organisation=$fetch->organisation;
        
                                                                            $cmc_amt_details = mysqli_query($con,"SELECT SUM(amount) AS cmc_amnt FROM coll_cmc_amt_details  WHERE unique_id='".$unique_id."' ");
                                                                            if(mysqli_num_rows($cmc_amt_details)>0){
                                                                            $fetch_cmc_amt=mysqli_fetch_object($cmc_amt_details);
                                                                            $cmc_amt=$fetch_cmc_amt->cmc_amnt;
                                                                            }else{
                                                                            $cmc_amt=0;   
                                                                            }

                                                                            $opening_cmc = $opening_cmc+$cmc_amt;
                                                                        }

                                                                        while ($fetch_ei=mysqli_fetch_object($sql_ei)) {
                                                                            $unique_id_ei = $fetch_ei->unique_id;
                                                                            $project_name=$fetch_ei->pname;
                                                                            $sub_project_name=$fetch_ei->spname;
                                                                            $organisation=$fetch_ei->organisation;
        
                                                                            $cmc_amt_details_ei = mysqli_query($con,"SELECT SUM(amount) AS cmc_amnt_ei FROM coll_cmc_amt_details_ei  WHERE unique_id='".$unique_id_ei."' ");
                                                                            if(mysqli_num_rows($cmc_amt_details_ei)>0){
                                                                            $fetch_cmc_amt_ei=mysqli_fetch_object($cmc_amt_details_ei);
                                                                            $cmc_amt_ei=$fetch_cmc_amt_ei->cmc_amnt_ei;
                                                                            }else{
                                                                            $cmc_amt_ei=0;   
                                                                            }

                                                                            $opening_cmc_ei = $opening_cmc_ei+$cmc_amt_ei;
                                                                        }

                                                                        $coll_sql1 = mysqli_query($con,"SELECT x.*, SUM(x.coll_amount) AS total_coll_amt1 FROM coll_collection AS x
                                                                        LEFT JOIN coll_cmc_billprint_ei AS y ON x.EI_invoice_no=y.EI_inv_no
                                                                        WHERE x.collection_approve NOT IN('3','6','9') AND x.collection_approve = '7' AND y.sp_id='$subprj_fetch->id' AND x.created_date <= '$f_date'");

                                                                        $coll_fetch1=mysqli_fetch_object($coll_sql1);
                                                                        $total_coll_amt1=$coll_fetch1->total_coll_amt1;
                                                                        //echo $project_name;


                                                                    }else{
                                                                    $sql = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
                                                                    FROM coll_cmc_billprint AS x
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.orgn=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.bill_type='PI'");

                                                                    $sql_ei= mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
                                                                    FROM coll_cmc_billprint_ei AS x
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.orgn=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.ei_type='2'"); 
                                                                    }

                                                                    if(mysqli_num_rows($sql)>0 || mysqli_num_rows($sql_ei)>0) 
                                                                    {
                                                                        
                                                                    $cmc_sql = mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
                                                                    FROM coll_cmc_billprint AS x
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.orgn=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.bill_type='PI' $whr $whr1");

                                                                    $cmc_sql_ei= mysqli_query($con,"SELECT x.*, y.spname, z.pname, org.organisation 
                                                                    FROM coll_cmc_billprint_ei AS x
                                                                    LEFT JOIN prj_subproject AS y ON x.sp_id=y.id
                                                                    LEFT JOIN prj_project AS z ON x.project_id=z.id
                                                                    LEFT JOIN prj_organisation AS org ON x.orgn=org.id
                                                                    WHERE x.approve_status NOT IN('3','6','9') AND y.id='$subprj_fetch->id' AND x.ei_type='2' $whr_ei $whr1_ei");

                                                                    $coll_sql = mysqli_query($con,"SELECT x.*, SUM(x.coll_amount) AS total_coll_amt,SUM(x.cash_rcv) AS tot_received_amt,SUM(x.deduction) AS tot_deduct_amt FROM coll_collection AS x
                                                                    LEFT JOIN coll_cmc_billprint_ei AS y ON x.EI_invoice_no=y.EI_inv_no
                                                                    WHERE x.collection_approve NOT IN('3','6','9') AND x.collection_approve = '7' AND y.sp_id='$subprj_fetch->id' $whr_coll");

                                                                    $i++;
                                                                    $total_cmc_amnt=0;
                                                                    $total_cmc_amnt_ei=0;
                                                                    

                                                                    if(mysqli_num_rows($cmc_sql)>0){
                                                                        while ($cmc_fetch = mysqli_fetch_object($cmc_sql))
                                                                        {
                                                                        $unique_id = $cmc_fetch->unique_id;
                                                                        $project_name=$cmc_fetch->pname;
                                                                        $sub_project_name=$cmc_fetch->spname;
                                                                        $organisation=$cmc_fetch->organisation;

                                                                        $cmc_amt_details = mysqli_query($con,"SELECT SUM(amount) AS cmc_amnt FROM coll_cmc_amt_details  WHERE unique_id='".$unique_id."' ");
                                                                        if(mysqli_num_rows($cmc_amt_details)>0){
                                                                        $fetch_cmc_amt=mysqli_fetch_object($cmc_amt_details);
                                                                        $cmc_amt=$fetch_cmc_amt->cmc_amnt;
                                                                        }else{
                                                                        $cmc_amt=0;   
                                                                        }
                                                                        $total_cmc_amnt=$total_cmc_amnt+$cmc_amt;
                                                                        }
                                                                    }
                                                                    if(mysqli_num_rows($cmc_sql_ei)>0){
                                                                        while ($cmc_fetch_ei = mysqli_fetch_object($cmc_sql_ei))
                                                                        {
                                                                        $unique_id_ei = $cmc_fetch_ei->unique_id;
                                                                        $project_name=$cmc_fetch_ei->pname;
                                                                        $sub_project_name=$cmc_fetch_ei->spname;
                                                                        $organisation=$cmc_fetch_ei->organisation;

                                                                        $cmc_amt_details_ei = mysqli_query($con,"SELECT SUM(amount) AS cmc_amnt_ei FROM coll_cmc_amt_details_ei  WHERE unique_id='".$unique_id_ei."' ");
                                                                        if(mysqli_num_rows($cmc_amt_details_ei)>0){
                                                                        $fetch_cmc_amt_ei=mysqli_fetch_object($cmc_amt_details_ei);
                                                                        $cmc_amt_ei=$fetch_cmc_amt_ei->cmc_amnt_ei;
                                                                        }else{
                                                                        $cmc_amt_ei=0;   
                                                                        }

                                                                        $total_cmc_amnt_ei=$total_cmc_amnt_ei+$cmc_amt_ei;
                                                                        }
                                                                    }

                                                                   

                                                                    if(mysqli_num_rows($coll_sql)>0){
                                                                        $fetch_coll=mysqli_fetch_object($coll_sql);
                                                                        $total_coll_amt=$fetch_coll->total_coll_amt;
                                                                        $total_rcv_amt=$fetch_coll->tot_received_amt;
                                                                        $total_ded_amt=$fetch_coll->tot_deduct_amt;

                                                                    }else{
                                                                        $total_coll_amt=0;
                                                                        $total_rcv_amt=0;
                                                                        $total_ded_amt=0;
                                                                    }
                                                                    $opening=($opening_cmc+$opening_cmc_ei)-$total_coll_amt1;
                                                                    $total_bill_amt = $total_cmc_amnt+$total_cmc_amnt_ei;
                                                                    $out_sta=($opening+$total_bill_amt)-$total_coll_amt;

                                                                ?>
                                                                <tr>
                                                                    <td><?php echo $i;?></td>
                                                                    <td><?php echo $organisation;?></td>
                                                                    <td><?php echo $project_name;?></td>
                                                                    <td><?php echo $sub_project_name;?></td>
                                                                    <td><?php echo number_format($opening,2);?></td>
                                                                    <td><?php echo "Rs.". number_format($total_bill_amt,2); ?></td>
                                                                    <td><?php echo number_format($total_rcv_amt,2);?></td>
                                                                    <td><?php echo number_format($total_ded_amt,2);?></td>
                                                                    <td><?php echo number_format($total_coll_amt,2);?></td>
                                                                    <td><?php echo number_format($out_sta,2);?></td>
                                                                </tr>
                                                                <?php }}?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </section>

                            </div>
                        </div>
                            
                    </div>
                </div>              
            </div>
            <!-- /.row -->
        </div>
        <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>

    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

    <script type="text/javascript">
  
      var max_fields      = 20; //Maximum input boxes allowed
      // var wrapper         = $(".input_fields_wrap"); //Fields wrapper
      // var add_button      = $(".add_field_button"); //Add button ID

      var x = 1; //initlal text box count
      var y = 15;
      var z = 60;
      function adr(sl_no){ //on add input button click
      event.preventDefault();
      if(x < max_fields){ //max input box allowed
      x++; //text box increment

      $(".input_fields_wrap"+sl_no).append("<div id='append"+sl_no+"' class='col-lg-12'><div class='col-lg-4'> <div class='form-group'> <label for='jccflowdept'>CMC Flow Location</label> <input type='text' name='jccflowdept[]' id='jccflowdept' placeholder='Enter CMC Flow Location' class='form-control' required autocomplete='off'> </div></div><div class='col-lg-3'> <div class='form-group'> <label for='trgt_days'>Target Days</label> <input type='text' name='trgt_days[]' id='trgt_days' placeholder='Enter Target Days' class='form-control' required autocomplete='off' onkeyup='return getValues();'> </div></div><div class='col-lg-3'></div><div class='col-lg-4'> <div class='form-group'> <label for='remrks_gvn'>Remarks</label> <textarea name='remrks_gvn[]' id='remrks_gvn' placeholder='Remarks' class='form-control' autocomplete='off'></textarea> </div></div><button class='btn btn-danger btn-xs remove_field"+sl_no+"' style='margin-top:3px;margin-bottom:5px;' onclick='return rdr("+sl_no+");'>X</button></div>"); //add input box

      }



      y++;
      z++;


      };

      function rdr(sl_no){ //user click on remove text
      event.preventDefault();
      $('#append'+sl_no).remove(); x--;
      }
    </script>

</body>
</html>

