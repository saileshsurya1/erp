<?php 
	require_once('../../auth.php');
	require_once('../../config.php'); 
	$sessionid=$_SESSION['ERP_SESS_ID'];
?>



<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">      
		<title>Bill Approval List : Suryam Group</title>
		<!-- Bootstrap Core CSS -->

    <link href="../../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->

    <link href="../../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->

    <link href="../../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->

    <!-- Morris Charts CSS -->

    <link href="../../css/morris.css" rel="stylesheet">

    <link href="../../css/startmin.css" rel="stylesheet">



    <!-- Custom Fonts -->

    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

    <!--[if lt IE 9]>

    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

    <![endif]-->

    <!-- jQuery -->

    <!-- <script src="../js/jquery.min.js"></script> -->

    <!-- Bootstrap Core JavaScript -->

    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script type="text/javascript" charset="utf8" src="  https://code.jquery.com/jquery-3.5.1.js"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

    <!-- DATETIMEPICKER CDNs -->

    <!-- <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

       <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css"> -->

    <!-- DATETIMEPICKER CDNs -->

    <link rel="shortcut icon" href="../../images/favicon.png" />

    <!--Clock-->

    <script src="../../js/clock.js" type="text/javascript"></script>

    <!--//Clock-->

    <!-- Data tables-->

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">

    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>

    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>

    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>

    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Used For Auto Typing Search -->

    <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <!-- // Used For Auto Typing Search-->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<!-- Custom CSS -->
		<style>
			.nav-tabs>li.active>a, .nav-tabs>li.active>a:focus, .nav-tabs>li.active>a:hover {
			    color: #555;
			    cursor: default;
			    background-color: #f0ad4e;
			    border: 1px solid #ddd;
			    border-bottom-color: transparent;
			}
			.nav-tabs>li>a {
			    margin-right: 2px;
			    line-height: 1.42857143;
			    border: 2px solid transparent;
			    border-radius: 15px 15px 0 0;
			}
		</style>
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
		<script>
			$(document).ready(function() { 
			  startclock ();
			})
		</script>
		<script>
		  $(document).ready(function() { 
		    //startclock ();
			  $('#my_request_table,#all_cl_request_table,#pending_cl_hr_request_table,#pending_table').DataTable();
			  $('#unt_nm, #subp_id, #prj_id').select2({
			  	sortField: 'text'
        });
        
			});
		</script>
		<script>
      $(function() {
        $('#datepicker1, #datepicker2').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
    </script>
		
	</head>
	<body>
		<div id="wrapper">
			<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
				<?php
				  require_once('../../header.php'); // include Header Portion 
          require_once('../../menu.php'); // include Menu Portion 
        ?>
      </nav>
      <div id="page-wrapper">
      	<section class="top-sec">
	      	<div class="row">
	      		<div class="col-lg-12">
	      			<!-- <h4 class="page-header">Charity List</h4> -->
	      			<h3 class="page-header mark alert-success p-3"><b>Bill Approval List</b></h3>
	      		</div>
	      		<!-- /.col-lg-12 -->
	      	</div>
	      	<!--<<<<<<<<<<<<<<<|||||||| B O D Y |||||||||||>>>>>>>>>>>>>>>>>-->  
            <!--<<< Export PDF/Excel >>>-->
            <?php
            if(isset($_GET['date1'])&&isset($_GET['date2'])&&isset($_GET['mod'])&&isset($_GET['sbmod'])&&isset($_GET['assn_by'])) {
              $date1 = $_GET['date1'];
              $date2 = $_GET['date2'];
              $mod = $_GET['mod'];
              $sbmod = $_GET['sbmod'];
              $assn_by = $_GET['assn_by'];
              if($date1 != '' || $date2 != '' || $assn_by != '' || $mod != ''  || $sbmod != ''){
                ?>
                <a href="approval_matrix_excel.php?date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&mod=<?php echo $mod;?>&sbmod=<?php echo $sbmod;?>&assn_by=<?php echo $assn_by;?>" style="float: left;" title="Download Excel" class="btn btn-default">Save as Excel</a>
                <a href="approval_matrix_pdf.php?date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&mod=<?php echo $mod;?>&sbmod=<?php echo $sbmod;?>&assn_by=<?php echo $assn_by;?>" target="_blank" style="float: left;" title="Download PDF" class="btn btn-default">Save as PDF</a>
                <?php
              }else{
                ?>
                <center><a href="#" class="" style="color:#aa0909; float:center; margin-bottom:5px;"><b>*** Opps...!!! No Record was Selected for Filter ***</b></a></center>
              <?php }
            } 
            else {
              ?>
              
              <?php 
            } ?>
	      	<div class="row">
	      		<div class="col-lg-12">
	      			<div class="panel panel-default">
	      				<form name='search' method='GET' style="margin-top:10px;">
                  <div class="col-lg-12">

                    <!-- Module -->
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label for="mod"><b>Project:</b></label>
                        <select name="prj_id" id="prj_id" class="form-control">
                          <option class="w3-opacity" value="">--- Project ---</option>
                          <?php
                            $qry1 = "SELECT x.*, y.id as yid, y.pname FROM resco_bill_unitvalu_invice x, prj_project y  WHERE x.p_id = y.id GROUP BY x.p_id";
                            $srch_prj=mysqli_query($con,$qry1);
                            while ($prj = mysqli_fetch_object($srch_prj)) {
                              $selected = ( $prj->yid==$_GET['prj_id'] ? ' selected' : '' );
                              echo '<option value="'.$prj->yid.'"'.$selected.'>'.$prj->pname.'</option>';
                            }
                          ?>
                        </select>
                      </div>
                    </div>
                    <!-- Sub-Module -->
                    <div class="col-lg-2">
                      <div class="form-group">
                        <label for="sbmod"><b>Sub Project :</b></label>
                        <select name="subp_id" id="subp_id" class="form-control ">
                          <option class="w3-opacity" value="">--- Sub Project ---</option>
                          <?php
                            $qry1 = "SELECT x.*, y.id as yid, y.spname FROM resco_bill_unitvalu_invice x, prj_subproject y  WHERE x.sub_id = y.id GROUP BY x.sub_id";
                            $srch_subp=mysqli_query($con,$qry1);
                            while ($subp = mysqli_fetch_object($srch_subp)) {
                              $selected = ( $subp->yid==$_GET['subp_id'] ? ' selected' : '' );
                              echo '<option value="'.$subp->yid.'"'.$selected.'>'.$subp->spname.'</option>';
                            }
                          ?>
                        </select>
                      </div>
                    </div>
                      <!-- Created By -->
                    <div class="col-lg-2">
                      <label for="assn_by"><b>Unit Name :</b></label>
                      <select name="unt_nm" id="unt_nm" class="form-control">
                        <option value="">--- Select Unit Name : ---</option>
                        <?php 
                          $srch_unt_nm=mysqli_query($con,"SELECT x.grupbmsid, y.unitname, y.id AS yid FROM resco_bill_unitvalu_invice x, resco_unitbill y WHERE x.grupbmsid = y.id GROUP BY x.grupbmsid");
                          while ($unt_nm = mysqli_fetch_object($srch_unt_nm)) { 
                            $selected = ( $unt_nm->yid==$_GET['unt_nm'] ? ' selected' : '' );
                            echo '<option value="'.$unt_nm->yid.'" '.$selected.'>'.$unt_nm->unitname.'</option>';
                          }
                        ?>
                      </select>
                    </div>
                    <!-- From Date -->
                    <div class="col-lg-2">
                      <label for="datepicker1"><b>Created From :</b></label>  
                      <div class='input-group date' id='datepicker1'> 
                        <input type="text" name="date1" id="date1" class="form-control" placeholder="From   YYYY-MM-DD " autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      </div>
                    </div>
                    <!-- To Date -->
                    <div class="col-lg-2"> 
                      <label for="datepicker2"><b>Created To :</b></label> 
                      <div class='input-group date' id='datepicker2'> 
                        <input type="text" name="date2" id="date2" class="form-control" placeholder="To    YYYY-MM-DD " autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                      </div>
                    </div>
                    <!-- Search  -->
                    <div class="col-lg-1">
                      <button type="submit" class="btn btn-success btn-md" name="search" style="font-weight:bold;margin-top:20px;padding:5px 15px;">Search</button>
                    </div>            <!--   //col-2> -->
                    <!-- Refresh -->
                    <div class="col-lg-1">
                      <button onClick='javascript:location.href="unit_bill_apvllist.php"' type="reset" class="btn btn-info btn-md" style="font-weight:bold;margin-top:20px;padding:5px 10px;">Refresh</button>
                    </div>            <!--  //col-1> -->
                  </div>
                </form>          <!--  //form> -->
		      			<div class="panel-heading" style="height:60px;">
		      				<center><span> <!-- SweetAlert -->
                  <?php if (isset($_GET['msg'])){ ?>
                    <script>
                      swal.fire({
                        title: "Successfully",
                        text: "You clicked the button!",
                        icon: "success"
                      });
                    </script>
                  <?php } ?>
                </span></center>
		      				<!--<<<<- Filter - CONDITION->>>>-->
                    <?php
                    $whr_default = "";
                    $whr_default1 = "";
                    if(isset($_GET['search'])){     // When Search Action Performed
                      $date1 = $_GET['date1'];
                      $date2 = $_GET['date2'];
                      $prj_id = $_GET['prj_id'];
                      $subp_id = $_GET['subp_id'];
                      $unt_nm = $_GET['unt_nm'];
                      // $u_by = $_GET['u_by'];
                    } 

                    if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != "" && $_GET['date2'] != ""){ //c1
                      $date1=$_GET['date1'];
                      $date2=$_GET['date2'];
                      $whr_default .= " AND CAST(x.bill_dat AS date) BETWEEN '$date1' AND '$date2'";
                      $whr_default1 .= " AND CAST(bill_dat AS date) BETWEEN '$date1' AND '$date2'"; 
                    }
                    //else{$whr_default = ' AND 1=1';}

                    if(isset($_GET['prj_id']) && $_GET['prj_id'] !=""){ //c5
                      $prj_id=$_GET['prj_id'];
                      $whr_default .= " AND x.p_id = '$prj_id'";
                      $whr_default1 .= "AND p_id = '$prj_id'";
                    }//else{$whr_default = ' AND 1=1';}

                    if(isset($_GET['subp_id']) && $_GET['subp_id'] !=""){ //c5
                      $subp_id=$_GET['subp_id'];
                      $whr_default .= " AND x.sub_id = '$subp_id'";
                      $whr_default1 .= " AND sub_id = '$subp_id'";
                    }//else{$whr_default = ' AND 1=1';}

                    if(isset($_GET['unt_nm']) && $_GET['unt_nm'] !=""){ //c5
                      $unt_nm=$_GET['unt_nm'];
                      $whr_default .= " AND x.grupbmsid = '$unt_nm'";
                      $whr_default1 .= " AND grupbmsid = '$unt_nm'";
                    }//else{$whr_default = ' AND 1=1';}

                    ////*********Retrive data ***********//
                    // $query = "SELECT x.*, x.id AS prmanetid, y.*, SUM(y.pr_reading) AS total_presntrd, SUM(y.genration) AS total_genratn, COUNT(y.indibisulbms_id) AS cunttotl FROM `resco_bill_unitvalu_invice` x 
                    //   LEFT JOIN `resco_bill_unitvalu` y ON x.`id`= y.`bil_invic_id`
                    //   LEFT JOIN `mstr_emp` z ON z.`id`= x.`created_by`
                    //   WHERE y.`status`= '1' ".$whr_default." GROUP BY y.bill_dt ORDER BY y.bill_dt DESC"; 
                    // $result= mysqli_query($con, $query);
                    ?>
		            </div>
		      			<!-- panel heading ends-->
		      			<div class="panel-body">
		      				<ul class="nav nav-tabs tabtop" id="credit">
									  <!---OD--->
										<li class="active" data-interest="1">
											<a href="#all" data-toggle="tab">
												<?php
                        $result = mysqli_query($con,"SELECT COUNT(id) AS all_count FROM `resco_bill_unitvalu_invice` WHERE status ='1' ".$whr_default1." ORDER BY id DESC ");
                        $total_results = mysqli_fetch_object($result);
                        ?>
                        <b>All (<?=$total_results->all_count; ?>)</b>
                      </a>
		                </li>
		                <li data-interest="3">
											<a href='#pending' data-toggle='tab'>
												<?php 
                          $peding_stg = '';
                          $admin_1stapvl = array("489");  // deepika biswal
                          $admin_2ndapvl = array("615"); //615=jogasish sir
                          if (in_array($sessionid, $admin_1stapvl)) {
                            $peding_stg = " AND y.`apval_status` IN ('0') ";
                          }
                          else if (in_array($sessionid, $admin_2ndapvl)) {
                            $peding_stg = " AND y.`apval_status` IN ('2') ";
                          }
                          else{
                            $peding_stg = "AND y.created_by='$sessionid' AND y.`apval_status` IN ('0','2')";
                          }
                          $result = mysqli_query($con,"SELECT COUNT(y.id) AS peding_count FROM `resco_bill_unitvalu_invice` y WHERE y.status='1' ".$peding_stg." ".$whr_default1." ORDER BY y.id DESC");
                          $total_results = mysqli_fetch_object($result);
                             
                          if($peding_stg!=''){
                            $total = $total_results->peding_count;
                          }else{
                            $total = 0;
                          }
                        ?>
												<b>Pending (<?=$total; ?>)</b>
											</a>
										</li>
										<li data-interest="4">
											<a href='#approved' data-toggle='tab'>
												<?php
                        $result = mysqli_query($con,"SELECT COUNT(id) AS apvl_count FROM `resco_bill_unitvalu_invice` WHERE status='1' AND `apval_status` IN ('1') ".$whr_default1." ORDER BY `id` DESC");
                          $total_results = mysqli_fetch_object($result); ?>
												<b>Approved (<?=$total_results->apvl_count;?>)</b>
											</a>
										</li>
										<li data-interest="6">
											<a href='#recheck' data-toggle='tab'>
												<?php
                        $result = mysqli_query($con,"SELECT COUNT(id) AS rechek_count FROM `resco_bill_unitvalu_invice` WHERE status='1' AND created_by='$sessionid' AND `apval_status` IN ('6') ".$whr_default1." ORDER BY `id` DESC");
                          $total_results = mysqli_fetch_object($result); ?>
												<b>Recheck (<?= $total_results->rechek_count; ?>)</b>
											</a>
										</li>
										<li data-interest="7">
											<a href='#reject' data-toggle='tab'>
												<?php
                        $result = mysqli_query($con,"SELECT COUNT(id) AS rejct_count FROM `resco_bill_unitvalu_invice` WHERE status='1' AND `apval_status` IN ('7') ".$whr_default1." ORDER BY `id` DESC");
                          $total_results = mysqli_fetch_object($result); ?>
												<b>Reject (<?=$total_results->rejct_count; ?>)</b>
											</a>
										</li>
		              </ul>
		              <div class="tab-content" style="margin:10px;">
		              	<!-------All tabs table--start------------>
		              	<div class="tab-pane fade in active" id="all">
		              		<div class="table-responsive">
		            				<table class="table table-striped" id="my_request_table">
		            					<thead> 
		            						<tr style="background-color:#d9edf7"> 
		          							  <th>SlNO</th>
		                          <th style="min-width: 80px;">Project</th>
		                          <th style="min-width: 80px;">Sub Project</th>
		                          <th style="min-width: 80px;">Unit Name</th>
                              <th style="min-width:80px;">Request Date</th>
		                          <th style="min-width:80px;">Previous Date</th>
		                          <th style="min-width: 80px;">Previous Reading</th>
                              <th style="min-width:80px;">BILL Date</th>
		                          <th style="min-width: 80px;">Present Reading</th>
		                          <th style="min-width: 80px;">Generation</th>
		                          <th style="min-width:80px;">BILL Status</th>
		                          <th style="min-width: 80px;">Reading Status</th>
		                          <th style="min-width: 80px;">Email Status</th>
		                          <th style="min-width: 80px;">Pending With</th>
		                          <th style="display: none;">Approval Status</th>
		                          <th style="min-width:80px;">Details</th>
		                        </tr>
		                      </thead> 
		                      <tbody id="all_data_show_new">
                            <?php
                            $query = "SELECT x.*, x.id AS prmanetid, y.*, SUM(y.pr_reading) AS total_presntrd, SUM(y.genration) AS total_genratn, COUNT(y.indibisulbms_id) AS cunttotl FROM `resco_bill_unitvalu_invice` x 
			                      LEFT JOIN `resco_bill_unitvalu` y ON x.`id`= y.`bil_invic_id`
			                      LEFT JOIN `mstr_emp` z ON z.`id`= x.`created_by`
			                      WHERE y.`status`= '1' ".$whr_default." GROUP BY y.bill_dt ORDER BY y.bill_dt DESC"; 
			                    $result= mysqli_query($con, $query);
                            $total_results = mysqli_num_rows($result);
                            if($total_results == 0) {// Set For Record Not Found 
                              $Error_message="NO RECORDS FOUND.";
                            }
                            $i=1;
                            while($fetch=mysqli_fetch_object($result))
                            {
                            	$total_presntrd = $fetch->total_presntrd;
                              $total_genratn=  $fetch->total_genratn;
                              $total_prevrd = $total_presntrd - $total_genratn;
                              
                              ?>
                              <tr>  
                                <td><?php echo $i;?></td> 
                                <td>
                                  <?php 
                                    $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id ='$fetch->p_id'");
                                    $fetch_project = mysqli_fetch_object($project);
                                    echo $fetch_project->pname;
                                  ?>
                                </td> 
                                <td>
                                  <?php 
                                    $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id ='$fetch->sub_id'");
                                    $fetch_sub_project = mysqli_fetch_object($sub_project);
                                    echo $fetch_sub_project->spname;
                                  ?>
                                </td>
                                <td>
                                  <?php 
                                    $get_untnm  = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `id`= '$fetch->grupbmsid'");
                                    $fetch_untnm = mysqli_fetch_object($get_untnm);
                                    echo $fetch_untnm->unitname;
                                  ?>
                                </td>
                                <td><?= date('d-m-Y', strtotime($fetch->invice_dat)); ?></td>
                                <td><?= date('d-m-Y', strtotime($fetch->prev_dt)); ?></td>
                                <td><?= $total_prevrd; ?></td>
                                <td><?= $bill_dt = date('d-m-Y', strtotime($fetch->bill_dt)); ?></td>
                                <td><?= $total_presntrd; ?></td>
                                <td><?= $total_genratn; ?></td>
                                <td>
                                  <?php 
                                  if($fetch->apval_status =='0'){ 
                                    $stus = '<b style=color:blue;>Raised</b>'; }
                                  if($fetch->apval_status =='1'){ 
                                    $stus = '<b style=color:green;>Approved</b>'; }
                                  if($fetch->apval_status =='2'){ 
                                    $stus = '<b style=color:#31b0d5;>Passed</b>'; }
                                  // if($fetch->apval_status =='3'){ 
                                  //   $stus = '<b style=color:#0b9978;>Released</b>'; }
                                  if($fetch->apval_status =='6'){ 
                                    $stus = '<b style=color:#0f6d69;>Recheck</b>'; }
                                  if($fetch->apval_status =='7'){ 
                                    $stus = '<b style=color:red;>Reject</b>'; }
                                  //$stus = '<b style=color:blue;>Raised</b>';
                                  echo $stus;
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    $get_dtl = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `status` = '1' AND proj='$fetch->p_id' AND subpr_name='$fetch->sub_id' AND unitname='$fetch_untnm->unitname' ");
                                    $ftch_dtl = mysqli_fetch_object($get_dtl);  
                                    $get_id = $ftch_dtl->id;
                                    $mtch_indivdualbms = mysqli_query($con,"SELECT COUNT(x.unity) AS cunttotl1 FROM `resco_untbill_details` x 
                                      LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` WHERE x.`pid`='$get_id' AND x.status='1'"); 
                                    $ftch_indivdualbms =  mysqli_fetch_object($mtch_indivdualbms);
                                    $totl_cuntbms = $ftch_indivdualbms->cunttotl1;
                                    $totl_singlbms = $fetch->cunttotl;
                                    if($totl_singlbms == $totl_cuntbms){
                                      echo '<b style=color:green;>CAPTURED</b>';
                                      
                                    }
                                    if($totl_singlbms != $totl_cuntbms){
                                      echo '<b>NOT CAPTURED</b>';
                                    }
                                    
                                    ?>
                                </td>
                                <td>
                                  <?php
                                  if($fetch->email_sts =='0'){ 
                                    echo '<b style=color:orange;>Not Send</b>';
                                  }
                                  if($fetch->email_sts =='1'){
                                    echo '<b style=color:green;>Send</b>';
                                  }
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");
                                    $fetch_name = mysqli_fetch_object($name);
                                    $fetch_name->fullname;
                                    if($fetch->apval_status=='0'){
                                      echo "<span style='color: #0f6d69;'>Pending With DEEPIKA BISWAL</span>";
                                    }if($fetch->apval_status=='2'){
                                      echo "<span style='color: #0f6d69;'>Pending With JOGASHISH BARIK</span>";
                                    }if($fetch->apval_status=='1'){
                                      echo "<span style='color: #0f6d69;'>Approved By $fetch_name->fullname </span>";
                                    }
                                    if($fetch->apval_status=='6'){
                                      echo "<span style='color: #0f6d69;'>Recheck By $fetch_name->fullname </span>";
                                    }
                                    if($fetch->apval_status=='7'){
                                      echo "<span style='color: #0f6d69;'>Rejected By $fetch_name->fullname </span>";
                                    }

                                  ?>
                                  
                                </td>
                                <td style="display: none;">
                                  <?php
                                  ///if(in_array($sessionid, $fststg_admin)) {
                                  ?>
                                  <button class="btn btn-success" type="button" data-toggle="modal" data-target="#untdetail<?php echo $fetch->prmanetid; ?>" style="border-radius: 3rem;"><strong>Approve</strong></button>
                                  <?php //} ?>
                                  <!-- Modal popup approval start-->
                                  <form method="POST">
                                    <div class="modal fade" id="untdetail<?php echo $fetch->prmanetid; ?>" role="dialog">
                                      <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                        <!-- Modal content-->
                                        <div class="modal-content">
                                          <div class="modal-header">
                                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                                          <legend><h5><b style="color: #5bc0de;">Approval Message :</b></h5></legend>
                                          </div>
                                          <div class="modal-body">
                                            <div class ="row">
                                              <div class="col-lg-12" >
                                                <!-- new work -->
                                                <div class="row">
                                                  <!-- <form method="POST"> -->
                                                    <div class="col-lg-9">
                                                      <div class="form-group">
                                                        <label for="reason">Reason :</label>
                                                        <textarea class="form-control" style="resize: none;" rows="3" name="reason_msg" id="reason_msg<?=$fetch->prmanetid?>" placeholder="Mention the Reason of Approval/ Reject/ Recheck"></textarea>
                                                       
                                                      </div>
                                                    </div>
                                                    <div class="col-lg-3" style="padding-top:30px;">
                                                      <input type="submit" name="reject_btn" id="reject_btn" value="Reject" class="btn btn-danger" style="float: right;" onclick="return loadinput3(<?=$fetch->prmanetid?>)">
                                                      <input type="submit" name="rechk_btn" id="rechk_btn" value="Recheck" class="btn btn-primary" style="float: right;" onclick="return loadinput3(<?=$fetch->prmanetid?>)">
                                                      <input type="submit" name="apvl_btn" id="apvl_btn" value="Approve" class="btn btn-success" style="float: right;" onclick="return loadinput3(<?=$fetch->prmanetid?>)">
                                                    </div>
                                                  <!-- </form>    -->                                         
                                                </div>
                                                <div class="row" id="errordiv3<?=$fetch->prmanetid?>" style="display: none;padding-left:20px;">
                                                    <strong style="color:red;" id="errormsg3<?=$fetch->prmanetid?>"></strong>
                                                </div>
                                                <!-- new work -->
                                              </div>
                                            </div>
                                          </div>
                                          <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                            <!-- <input type="submit" class="btn btn-primary" name="send_mail" value="Send"> -->
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </form> 
                                  <!-- Modal popup approval end -->
                                </td>

                                <td>
                                  <a href="unit_bill_apvllist_view.php?id=<?=$fetch->bil_invic_id?>&p_id=<?php echo $fetch->p_id; ?>&sub_id=<?php echo $fetch->sub_id; ?>&unt_id=<?php echo $fetch->grupbmsid; ?>&bill_dt=<?php echo $fetch->bill_dt; ?>" class="text-decoration-none">
                                    <button type="button" class="btn btn-primary mb-1 mr-1"><i class="fa fa-eye"></i> View</button>
                                  </a>
                                </td>
                              </tr>
                            <?php $i++; } ?>
                          </tbody>
		                    </table>
		                  </div><!-- /.table-responsive -->
		                </div>
		                <!--------All tabs table--end------------>
                    <!-------pending tabs table--start------------>
                    <div class="tab-pane fade" id="pending">
                      <div class="table-responsive">
                        <table class="table table-striped" id="my_request_table">
                          <thead> 
                            <tr style="background-color:#d9edf7"> 
                              <th>SlNO</th>
                              <th style="min-width: 80px;">Project</th>
                              <th style="min-width: 80px;">Sub Project</th>
                              <th style="min-width: 80px;">Unit Name</th>
                              <th style="min-width:80px;">Request Date</th>
                              <th style="min-width:80px;">Previous Date</th>
                              <th style="min-width: 80px;">Previous Reading</th>
                              <th style="min-width:80px;">BILL Date</th>
                              <th style="min-width: 80px;">Present Reading</th>
                              <th style="min-width: 80px;">Generation</th>
                              <th style="min-width:80px;">BILL Status</th>
                              <th style="min-width: 80px;">Reading Status</th>
                              <th style="min-width: 80px;">Email Status</th>
                              <th style="min-width: 80px;">Pending With</th>
                              <th style="min-width:80px;">Details</th>
                            </tr>
                          </thead> 
                          <tbody id="all_data_show_new">
                            <?php
                            $query = "SELECT x.*, x.id AS prmanetid, y.*, SUM(y.pr_reading) AS total_presntrd, SUM(y.genration) AS total_genratn, COUNT(y.indibisulbms_id) AS cunttotl FROM `resco_bill_unitvalu_invice` x 
                            LEFT JOIN `resco_bill_unitvalu` y ON x.`id`= y.`bil_invic_id`
                            LEFT JOIN `mstr_emp` z ON z.`id`= x.`created_by`
                            WHERE y.`status`= '1' ".$peding_stg." ".$whr_default." GROUP BY y.bill_dt ORDER BY y.bill_dt DESC"; 
                          $result= mysqli_query($con, $query);
                            $total_results = mysqli_num_rows($result);
                            if($total_results == 0) {// Set For Record Not Found 
                              $Error_message="NO RECORDS FOUND.";
                            }
                            $i=1;
                            while($fetch=mysqli_fetch_object($result))
                            {
                              $total_presntrd = $fetch->total_presntrd;
                              $total_genratn=  $fetch->total_genratn;
                              $total_prevrd = $total_presntrd - $total_genratn;
                              
                              ?>
                              <tr>  
                                <td><?php echo $i;?></td> 
                                <td>
                                  <?php 
                                    $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id ='$fetch->p_id'");
                                    $fetch_project = mysqli_fetch_object($project);
                                    echo $fetch_project->pname;
                                  ?>
                                </td> 
                                <td>
                                  <?php 
                                    $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id ='$fetch->sub_id'");
                                    $fetch_sub_project = mysqli_fetch_object($sub_project);
                                    echo $fetch_sub_project->spname;
                                  ?>
                                </td>
                                <td>
                                  <?php 
                                    $get_untnm  = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `id`= '$fetch->grupbmsid'");
                                    $fetch_untnm = mysqli_fetch_object($get_untnm);
                                    echo $fetch_untnm->unitname;
                                  ?>
                                </td>
                                <td><?= date('d-m-Y', strtotime($fetch->invice_dat)); ?></td>
                                <td><?= date('d-m-Y', strtotime($fetch->prev_dt)); ?></td>
                                <td><?= $total_prevrd; ?></td>
                                <td><?= $bill_dt = date('d-m-Y', strtotime($fetch->bill_dt)); ?></td>
                                <td><?= $total_presntrd; ?></td>
                                <td><?= $total_genratn; ?></td>
                                <td>
                                  <?php 
                                  if($fetch->apval_status =='0'){ 
                                    $stus = '<b style=color:blue;>Raised</b>'; }
                                  if($fetch->apval_status =='1'){ 
                                    $stus = '<b style=color:green;>Approved</b>'; }
                                  if($fetch->apval_status =='2'){ 
                                    $stus = '<b style=color:#31b0d5;>Passed</b>'; }
                                  // if($fetch->apval_status =='3'){ 
                                  //   $stus = '<b style=color:#0b9978;>Released</b>'; }
                                  if($fetch->apval_status =='6'){ 
                                    $stus = '<b style=color:#0f6d69;>Recheck</b>'; }
                                  if($fetch->apval_status =='7'){ 
                                    $stus = '<b style=color:red;>Reject</b>'; }
                                  //$stus = '<b style=color:blue;>Raised</b>';
                                  echo $stus;
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    $get_dtl = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `status` = '1' AND proj='$fetch->p_id' AND subpr_name='$fetch->sub_id' AND unitname='$fetch_untnm->unitname' ");
                                    $ftch_dtl = mysqli_fetch_object($get_dtl);  
                                    $get_id = $ftch_dtl->id;
                                    $mtch_indivdualbms = mysqli_query($con,"SELECT COUNT(x.unity) AS cunttotl1 FROM `resco_untbill_details` x 
                                      LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` WHERE x.`pid`='$get_id' AND x.status='1'"); 
                                    $ftch_indivdualbms =  mysqli_fetch_object($mtch_indivdualbms);
                                    $totl_cuntbms = $ftch_indivdualbms->cunttotl1;
                                    $totl_singlbms = $fetch->cunttotl;
                                    if($totl_singlbms == $totl_cuntbms){
                                      echo '<b style=color:green;>CAPTURED</b>';
                                      
                                    }
                                    if($totl_singlbms != $totl_cuntbms){
                                      echo '<b>NOT CAPTURED</b>';
                                    }
                                    
                                    ?>
                                </td>
                                <td>
                                  <?php
                                  if($fetch->email_sts =='0'){ 
                                    echo '<b style=color:orange;>Not Send</b>';
                                  }
                                  if($fetch->email_sts =='1'){
                                    echo '<b style=color:green;>Send</b>';
                                  }
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");
                                    $fetch_name = mysqli_fetch_object($name);
                                    $fetch_name->fullname;
                                    if($fetch->apval_status=='0'){
                                      echo "<span style='color: #0f6d69;'>Pending With DEEPIKA BISWAL </span>";
                                    }if($fetch->apval_status=='2'){
                                      echo "<span style='color: #0f6d69;'>Pending With JOGASHISH BARIK</span>";
                                    }

                                  ?>
                                  
                                </td>
                                <td>
                                  <a href="unit_bill_apvllist_view.php?id=<?=$fetch->bil_invic_id?>&p_id=<?php echo $fetch->p_id; ?>&sub_id=<?php echo $fetch->sub_id; ?>&unt_id=<?php echo $fetch->grupbmsid; ?>&bill_dt=<?php echo $fetch->bill_dt; ?>" class="text-decoration-none">
                                    <button type="button" class="btn btn-primary mb-1 mr-1"><i class="fa fa-eye"></i> View</button>
                                  </a>
                                </td>
                              </tr>
                            <?php $i++; } ?>
                          </tbody>
                        </table>
                      </div><!-- /.table-responsive -->
                    </div>
                    <!--------pending tabs table--end------------>
                    <!-------approved tabs table--start------------>
                    <div class="tab-pane fade" id="approved">
                      <div class="table-responsive">
                        <table class="table table-striped" id="my_request_table">
                          <thead> 
                            <tr style="background-color:#d9edf7"> 
                              <th>SlNO</th>
                              <th style="min-width: 80px;">Project</th>
                              <th style="min-width: 80px;">Sub Project</th>
                              <th style="min-width: 80px;">Unit Name</th>
                              <th style="min-width:80px;">Request Date</th>
                              <th style="min-width:80px;">Previous Date</th>
                              <th style="min-width: 80px;">Previous Reading</th>
                              <th style="min-width:80px;">BILL Date</th>
                              <th style="min-width: 80px;">Present Reading</th>
                              <th style="min-width: 80px;">Generation</th>
                              <th style="min-width:80px;">BILL Status</th>
                              <th style="min-width: 80px;">Reading Status</th>
                              <th style="min-width: 80px;">Email Status</th>
                              <th style="min-width: 80px;">Pending With</th>
                              <th style="min-width:80px;">Details</th>
                            </tr>
                          </thead> 
                          <tbody id="all_data_show_new">
                            <?php
                            $query = "SELECT x.*, x.id AS prmanetid, y.*, SUM(y.pr_reading) AS total_presntrd, SUM(y.genration) AS total_genratn, COUNT(y.indibisulbms_id) AS cunttotl FROM `resco_bill_unitvalu_invice` x 
                            LEFT JOIN `resco_bill_unitvalu` y ON x.`id`= y.`bil_invic_id`
                            LEFT JOIN `mstr_emp` z ON z.`id`= x.`created_by`
                            WHERE y.`status`= '1' AND y.apval_status IN ('1') ".$whr_default." GROUP BY y.bill_dt ORDER BY y.bill_dt DESC"; 
                          $result= mysqli_query($con, $query);
                            $total_results = mysqli_num_rows($result);
                            if($total_results == 0) {// Set For Record Not Found 
                              $Error_message="NO RECORDS FOUND.";
                            }
                            $i=1;
                            while($fetch=mysqli_fetch_object($result))
                            {
                              $total_presntrd = $fetch->total_presntrd;
                              $total_genratn=  $fetch->total_genratn;
                              $total_prevrd = $total_presntrd - $total_genratn;
                              
                              ?>
                              <tr>  
                                <td><?php echo $i;?></td> 
                                <td>
                                  <?php 
                                    $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id ='$fetch->p_id'");
                                    $fetch_project = mysqli_fetch_object($project);
                                    echo $fetch_project->pname;
                                  ?>
                                </td> 
                                <td>
                                  <?php 
                                    $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id ='$fetch->sub_id'");
                                    $fetch_sub_project = mysqli_fetch_object($sub_project);
                                    echo $fetch_sub_project->spname;
                                  ?>
                                </td>
                                <td>
                                  <?php 
                                    $get_untnm  = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `id`= '$fetch->grupbmsid'");
                                    $fetch_untnm = mysqli_fetch_object($get_untnm);
                                    echo $fetch_untnm->unitname;
                                  ?>
                                </td>
                                <td><?= date('d-m-Y', strtotime($fetch->invice_dat)); ?></td>
                                <td><?= date('d-m-Y', strtotime($fetch->prev_dt)); ?></td>
                                <td><?= $total_prevrd; ?></td>
                                <td><?= $bill_dt = date('d-m-Y', strtotime($fetch->bill_dt)); ?></td>
                                <td><?= $total_presntrd; ?></td>
                                <td><?= $total_genratn; ?></td>
                                <td>
                                  <?php
                                  if($fetch->apval_status =='1'){ 
                                    $stus = '<b style=color:green;>Approved</b>'; }
                                  
                                  echo $stus;
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    $get_dtl = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `status` = '1' AND proj='$fetch->p_id' AND subpr_name='$fetch->sub_id' AND unitname='$fetch_untnm->unitname' ");
                                    $ftch_dtl = mysqli_fetch_object($get_dtl);  
                                    $get_id = $ftch_dtl->id;
                                    $mtch_indivdualbms = mysqli_query($con,"SELECT COUNT(x.unity) AS cunttotl1 FROM `resco_untbill_details` x 
                                      LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` WHERE x.`pid`='$get_id' AND x.status='1'"); 
                                    $ftch_indivdualbms =  mysqli_fetch_object($mtch_indivdualbms);
                                    $totl_cuntbms = $ftch_indivdualbms->cunttotl1;
                                    $totl_singlbms = $fetch->cunttotl;
                                    if($totl_singlbms == $totl_cuntbms){
                                      echo '<b style=color:green;>CAPTURED</b>';
                                      
                                    }
                                    if($totl_singlbms != $totl_cuntbms){
                                      echo '<b>NOT CAPTURED</b>';
                                    }
                                    
                                    ?>
                                </td>
                                <td>
                                  <?php
                                  if($fetch->email_sts =='0'){ 
                                    echo '<b style=color:orange;>Not Send</b>';
                                  }
                                  if($fetch->email_sts =='1'){
                                    echo '<b style=color:green;>Send</b>';
                                  }
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");
                                    $fetch_name = mysqli_fetch_object($name);
                                    $fetch_name->fullname;
                                    if($fetch->apval_status=='1'){
                                      echo "<span style='color: #0f6d69;'>Approved By $fetch_name->fullname </span>";
                                    }
                                  ?>
                                  
                                </td>
                                <td>
                                  <a href="unit_bill_apvllist_view.php?id=<?=$fetch->bil_invic_id?>&p_id=<?php echo $fetch->p_id; ?>&sub_id=<?php echo $fetch->sub_id; ?>&unt_id=<?php echo $fetch->grupbmsid; ?>&bill_dt=<?php echo $fetch->bill_dt; ?>" class="text-decoration-none">
                                    <button type="button" class="btn btn-primary mb-1 mr-1"><i class="fa fa-eye"></i> View</button>
                                  </a>
                                </td>
                              </tr>
                            <?php $i++; } ?>
                          </tbody>
                        </table>
                      </div><!-- /.table-responsive -->
                    </div>
                    <!--------approved tabs table--end------------>
                    <!-------recheck tabs table--start------------>
                    <div class="tab-pane fade" id="recheck">
                      <div class="table-responsive">
                        <table class="table table-striped" id="my_request_table">
                          <thead> 
                            <tr style="background-color:#d9edf7"> 
                              <th>SlNO</th>
                              <th style="min-width: 80px;">Project</th>
                              <th style="min-width: 80px;">Sub Project</th>
                              <th style="min-width: 80px;">Unit Name</th>
                              <th style="min-width:80px;">Request Date</th>
                              <th style="min-width:80px;">Previous Date</th>
                              <th style="min-width: 80px;">Previous Reading</th>
                              <th style="min-width:80px;">BILL Date</th>
                              <th style="min-width: 80px;">Present Reading</th>
                              <th style="min-width: 80px;">Generation</th>
                              <th style="min-width:80px;">BILL Status</th>
                              <th style="min-width: 80px;">Reading Status</th>
                              <th style="min-width: 80px;">Email Status</th>
                              <th style="min-width: 80px;">Pending With</th>
                              <th style="min-width:80px;">Details</th>
                            </tr>
                          </thead> 
                          <tbody id="all_data_show_new">
                            <?php
                            $query = "SELECT x.*, x.id AS prmanetid, y.*, SUM(y.pr_reading) AS total_presntrd, SUM(y.genration) AS total_genratn, COUNT(y.indibisulbms_id) AS cunttotl FROM `resco_bill_unitvalu_invice` x 
                            LEFT JOIN `resco_bill_unitvalu` y ON x.`id`= y.`bil_invic_id`
                            LEFT JOIN `mstr_emp` z ON z.`id`= x.`created_by`
                            WHERE y.`status`= '1' AND y.created_by='$sessionid' AND y.apval_status IN ('6') ".$whr_default." GROUP BY y.bill_dt ORDER BY y.bill_dt DESC"; 
                          $result= mysqli_query($con, $query);
                            $total_results = mysqli_num_rows($result);
                            if($total_results == 0) {// Set For Record Not Found 
                              $Error_message="NO RECORDS FOUND.";
                            }
                            $i=1;
                            while($fetch=mysqli_fetch_object($result))
                            {
                              $total_presntrd = $fetch->total_presntrd;
                              $total_genratn=  $fetch->total_genratn;
                              $total_prevrd = $total_presntrd - $total_genratn;
                              
                              ?>
                              <tr>  
                                <td><?php echo $i;?></td> 
                                <td>
                                  <?php 
                                    $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id ='$fetch->p_id'");
                                    $fetch_project = mysqli_fetch_object($project);
                                    echo $fetch_project->pname;
                                  ?>
                                </td> 
                                <td>
                                  <?php 
                                    $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id ='$fetch->sub_id'");
                                    $fetch_sub_project = mysqli_fetch_object($sub_project);
                                    echo $fetch_sub_project->spname;
                                  ?>
                                </td>
                                <td>
                                  <?php 
                                    $get_untnm  = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `id`= '$fetch->grupbmsid'");
                                    $fetch_untnm = mysqli_fetch_object($get_untnm);
                                    echo $fetch_untnm->unitname;
                                  ?>
                                </td>
                                <td><?= date('d-m-Y', strtotime($fetch->invice_dat)); ?></td>
                                <td><?= date('d-m-Y', strtotime($fetch->prev_dt)); ?></td>
                                <td><?= $total_prevrd; ?></td>
                                <td><?= $bill_dt = date('d-m-Y', strtotime($fetch->bill_dt)); ?></td>
                                <td><?= $total_presntrd; ?></td>
                                <td><?= $total_genratn; ?></td>
                                <td>
                                  <?php
                                  if($fetch->apval_status =='6'){ 
                                    $stus = '<b style=color:#0f6d69;>Recheck</b>'; }
                                  echo $stus;
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    $get_dtl = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `status` = '1' AND proj='$fetch->p_id' AND subpr_name='$fetch->sub_id' AND unitname='$fetch_untnm->unitname' ");
                                    $ftch_dtl = mysqli_fetch_object($get_dtl);  
                                    $get_id = $ftch_dtl->id;
                                    $mtch_indivdualbms = mysqli_query($con,"SELECT COUNT(x.unity) AS cunttotl1 FROM `resco_untbill_details` x 
                                      LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` WHERE x.`pid`='$get_id' AND x.status='1'"); 
                                    $ftch_indivdualbms =  mysqli_fetch_object($mtch_indivdualbms);
                                    $totl_cuntbms = $ftch_indivdualbms->cunttotl1;
                                    $totl_singlbms = $fetch->cunttotl;
                                    if($totl_singlbms == $totl_cuntbms){
                                      echo '<b style=color:green;>CAPTURED</b>';
                                      
                                    }
                                    if($totl_singlbms != $totl_cuntbms){
                                      echo '<b>NOT CAPTURED</b>';
                                    }
                                    
                                    ?>
                                </td>
                                <td>
                                  <?php
                                  if($fetch->email_sts =='0'){ 
                                    echo '<b style=color:orange;>Not Send</b>';
                                  }
                                  if($fetch->email_sts =='1'){
                                    echo '<b style=color:green;>Send</b>';
                                  }
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");
                                    $fetch_name = mysqli_fetch_object($name);
                                    $fetch_name->fullname;
                                    if($fetch->apval_status=='6'){
                                      echo "<span style='color: #0f6d69;'>Recheck By $fetch_name->fullname </span>";
                                    }
                                  ?>
                                  
                                </td>
                                <td>
                                  <a href="unit_bill_apvllist_view.php?id=<?=$fetch->bil_invic_id?>&p_id=<?php echo $fetch->p_id; ?>&sub_id=<?php echo $fetch->sub_id; ?>&unt_id=<?php echo $fetch->grupbmsid; ?>&bill_dt=<?php echo $fetch->bill_dt; ?>" class="text-decoration-none">
                                    <button type="button" class="btn btn-primary mb-1 mr-1"><i class="fa fa-eye"></i> View</button>
                                  </a>
                                </td>
                              </tr>
                            <?php $i++; } ?>
                          </tbody>
                        </table>
                      </div><!-- /.table-responsive -->
                    </div>
                    <!--------recheck tabs table--end------------>
                    <!-------reject tabs table--start------------>
                    <div class="tab-pane fade" id="reject">
                      <div class="table-responsive">
                        <table class="table table-striped" id="my_request_table">
                          <thead> 
                            <tr style="background-color:#d9edf7"> 
                              <th>SlNO</th>
                              <th style="min-width: 80px;">Project</th>
                              <th style="min-width: 80px;">Sub Project</th>
                              <th style="min-width: 80px;">Unit Name</th>
                              <th style="min-width:80px;">Request Date</th>
                              <th style="min-width:80px;">Previous Date</th>
                              <th style="min-width: 80px;">Previous Reading</th>
                              <th style="min-width:80px;">BILL Date</th>
                              <th style="min-width: 80px;">Present Reading</th>
                              <th style="min-width: 80px;">Generation</th>
                              <th style="min-width:80px;">BILL Status</th>
                              <th style="min-width: 80px;">Reading Status</th>
                              <th style="min-width: 80px;">Email Status</th>
                              <th style="min-width: 80px;">Pending With</th>
                              <th style="min-width:80px;">Details</th>
                            </tr>
                          </thead> 
                          <tbody id="all_data_show_new">
                            <?php
                            $query = "SELECT x.*, x.id AS prmanetid, y.*, SUM(y.pr_reading) AS total_presntrd, SUM(y.genration) AS total_genratn, COUNT(y.indibisulbms_id) AS cunttotl FROM `resco_bill_unitvalu_invice` x 
                            LEFT JOIN `resco_bill_unitvalu` y ON x.`id`= y.`bil_invic_id`
                            LEFT JOIN `mstr_emp` z ON z.`id`= x.`created_by`
                            WHERE y.`status`= '1' AND y.apval_status IN ('7') ".$whr_default." GROUP BY y.bill_dt ORDER BY y.bill_dt DESC"; 
                          $result= mysqli_query($con, $query);
                            $total_results = mysqli_num_rows($result);
                            if($total_results == 0) {// Set For Record Not Found 
                              $Error_message="NO RECORDS FOUND.";
                            }
                            $i=1;
                            while($fetch=mysqli_fetch_object($result))
                            {
                              $total_presntrd = $fetch->total_presntrd;
                              $total_genratn=  $fetch->total_genratn;
                              $total_prevrd = $total_presntrd - $total_genratn;
                              
                              ?>
                              <tr>  
                                <td><?php echo $i;?></td> 
                                <td>
                                  <?php 
                                    $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id ='$fetch->p_id'");
                                    $fetch_project = mysqli_fetch_object($project);
                                    echo $fetch_project->pname;
                                  ?>
                                </td> 
                                <td>
                                  <?php 
                                    $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id ='$fetch->sub_id'");
                                    $fetch_sub_project = mysqli_fetch_object($sub_project);
                                    echo $fetch_sub_project->spname;
                                  ?>
                                </td>
                                <td>
                                  <?php 
                                    $get_untnm  = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `id`= '$fetch->grupbmsid'");
                                    $fetch_untnm = mysqli_fetch_object($get_untnm);
                                    echo $fetch_untnm->unitname;
                                  ?>
                                </td>
                                <td><?= date('d-m-Y', strtotime($fetch->invice_dat)); ?></td>
                                <td><?= date('d-m-Y', strtotime($fetch->prev_dt)); ?></td>
                                <td><?= $total_prevrd; ?></td>
                                <td><?= $bill_dt = date('d-m-Y', strtotime($fetch->bill_dt)); ?></td>
                                <td><?= $total_presntrd; ?></td>
                                <td><?= $total_genratn; ?></td>
                                <td>
                                  <?php 
                                  if($fetch->apval_status =='7'){ 
                                    $stus = '<b style=color:red;>Reject</b>'; }
                                  echo $stus;
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    $get_dtl = mysqli_query($con, "SELECT * FROM `resco_unitbill` WHERE `status` = '1' AND proj='$fetch->p_id' AND subpr_name='$fetch->sub_id' AND unitname='$fetch_untnm->unitname' ");
                                    $ftch_dtl = mysqli_fetch_object($get_dtl);  
                                    $get_id = $ftch_dtl->id;
                                    $mtch_indivdualbms = mysqli_query($con,"SELECT COUNT(x.unity) AS cunttotl1 FROM `resco_untbill_details` x 
                                      LEFT JOIN resco_prjdetails y ON x.`unity` = y.`id` WHERE x.`pid`='$get_id' AND x.status='1'"); 
                                    $ftch_indivdualbms =  mysqli_fetch_object($mtch_indivdualbms);
                                    $totl_cuntbms = $ftch_indivdualbms->cunttotl1;
                                    $totl_singlbms = $fetch->cunttotl;
                                    if($totl_singlbms == $totl_cuntbms){
                                      echo '<b style=color:green;>CAPTURED</b>';
                                      
                                    }
                                    if($totl_singlbms != $totl_cuntbms){
                                      echo '<b>NOT CAPTURED</b>';
                                    }
                                    
                                    ?>
                                </td>
                                <td>
                                  <?php
                                  if($fetch->email_sts =='0'){ 
                                    echo '<b style=color:orange;>Not Send</b>';
                                  }
                                  if($fetch->email_sts =='1'){
                                    echo '<b style=color:green;>Send</b>';
                                  }
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    $name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`= '$fetch->aproval_by'");
                                    $fetch_name = mysqli_fetch_object($name);
                                    $fetch_name->fullname;
                                    if($fetch->apval_status=='7'){
                                      echo "<span style='color: #0f6d69;'>Rejected By $fetch_name->fullname </span>";
                                    }

                                  ?>
                                </td>
                                <td>
                                  <a href="unit_bill_apvllist_view.php?id=<?=$fetch->bil_invic_id?>&p_id=<?php echo $fetch->p_id; ?>&sub_id=<?php echo $fetch->sub_id; ?>&unt_id=<?php echo $fetch->grupbmsid; ?>&bill_dt=<?php echo $fetch->bill_dt; ?>" class="text-decoration-none">
                                    <button type="button" class="btn btn-primary mb-1 mr-1"><i class="fa fa-eye"></i> View</button>
                                  </a>
                                </td>
                              </tr>
                            <?php $i++; } ?>
                          </tbody>
                        </table>
                      </div><!-- /.table-responsive -->
                    </div>
                    <!--------reject tabs table--end------------>
		              </div>
		            </div>	
		            <!-- panel body ends-->
		          </div>
						</div>
	          <!-- /.col-lg-12 -->
	        </div>
	        <!-- /.row end -->
	      </section>
			</div>
			<!-- /#page-wrapper -->
			<!-- </div> -->
			<!-- /#wrapper -->
		  <?php require_once('../../footer.php'); ?>
		</div>
		<!-- /#wrapper -->
		<!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../../js/startmin.js"></script>
  </body>
</html>
