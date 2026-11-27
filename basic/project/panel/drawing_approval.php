<?php require_once('../../auth.php'); ?>
 <!-- authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>

<?php
  if(isset($_POST['flwp_sbmt'])){

    $unq_id = $_POST["unq_id"];
    $flwp_date = $_POST["flwp_date"];
    $person_name = $_POST["person_name"];
    $flwp_status = $_POST["flwp_status"];

    if(isset($_FILES['flwp_attach']['name'])){
        $loa_doc = pathinfo($_FILES['flwp_attach']['name'], PATHINFO_FILENAME); // Returns Filename without extention   
        $new_doc = pathinfo($_FILES['flwp_attach']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
        $loa_file = $loa_doc.'-'.time().'.'.$new_doc;
        //echo $loa_file;
        move_uploaded_file($_FILES["flwp_attach"]["tmp_name"], 'uploads/drwng_apv/'.$loa_file);
    }else{
        $loa_file = '';
    }
    //$flwp_attach = $_POST["flwp_attach"];
    $flwp_remarks = $_POST["flwp_remarks"];

    $ins_qry = "INSERT INTO `prj_drawing_flwup`(`unique_id`, `flwp_date`, `person_name`, `flwp_status`, `flwp_attach`, `flwp_remarks`) VALUES ('$unq_id','$flwp_date','$person_name','$flwp_status','$loa_file','$flwp_remarks')";
    $sql_ins = mysqli_query($con,$ins_qry);

    if($sql_ins){
      $msg="Follow-up Done...";
    }

  } 
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage Drawing Approval : Suryam Group</title>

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

        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />


<!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
		
		<link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->

<script>
    $(document).ready(function() { 
      startclock ();
    })
</script>

<style>
    .glyphicon{
        line-height: 0 !important;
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
    $(function () {
        $('#datetimepicker1,#datetimepicker2').datetimepicker(
            {format:'YYYY-MM-DD'},
        );
    });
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
                        <h4 class="page-header">Manage Drawing Approval</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
			<?php if(isset($msg)) { echo "<i style=color:#D71313;>".$msg."</i>"; } ?>		
	<div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <span><button onClick='javascript:location.href="add_drawing.php"' class="btn btn-success btn-xs" style="font-weight: bold;">RAISE</button> 
				</span>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">

                <section class="home-content-top">

    
    <!--our-quality-shadow-->
    
    
    <div class="tabbable-panel">
      <div class="tabbable-line">
        <ul class="nav nav-tabs tabtop">
          <li class="active"><a href="#tab_default1" data-toggle="tab">All Requests</a></li>
          <li> <a href="#tab_default2" data-toggle="tab">My Requests</a></li>
          <li> <a href="#tab_default3" data-toggle="tab">Pending</a></li>
          <li><a href="#tab_default4" data-toggle="tab">Approved</a></li>
        </ul>
        <div class="tab-content margin-tops">
          <div class="tab-pane fade in active" id="tab_default1">
            <div class="col-md-12 table-responsive" style="overflow: unset;">
          
<table class="table table-striped table-hover table-bordered tbl">
                <thead> 
                      <tr> 
                        <th>Sl. No</th>
                        <th>Project</th>
                        <th>Sub Project</th>
                        <th>DR No</th>
                        <th>Name</th>
                        <th>Attachment</th>
                        <th>Status</th>
                        <th>Operations</th>  
                      </tr> 
                    </thead> 
                <tbody>

                    <?php
                        $test = "SELECT x.`pname`,y.*,a.`spname` FROM `prj_project` x , `prj_drawing_apv` y, `prj_subproject` a WHERE x.`id` = y.`prj_id` AND y.`sub_prj_id` = a.`id` AND y.`status` ='1' ORDER BY y.`id` DESC";
                        $result = mysqli_query($con,$test); // Modified later

                        $cnt = 1;
                        while($fetchp=mysqli_fetch_object($result))
                        { 
                    ?>
                  <tr>
                       <td><?php echo $cnt; ?></td>
                       <td><?php echo $fetchp->pname; ?></td>
                        <td><?php echo $fetchp->spname; ?></td>
                        <td><?php echo $fetchp->dr_no; ?></td>
                        <td><?php echo $fetchp->drawing_name; ?></td>
                        <td>
                            <a href="downloaddrwng.php?id=<?php echo $fetchp->id; ?>&&download_file=<?php echo $fetchp->draw_attach; ?>"><?php echo $fetchp->draw_attach; ?></a>
                        </td>
                        <td>
                            <?php
                                $fstapv = $fetchp->first_stg_apv;
                                $scndapv = $fetchp->secnd_stg_apv;

                                if($fstapv == '0' && $scndapv == '0'){
                                    echo "<b style='color:red;'>" ."Pending". "</b>";
                                }elseif($fstapv == '1' && $scndapv == '0'){
                                    echo "<b style='color:orange;'>" . "Waiting for 2nd stage approval". "</b>";
                                }elseif($fstapv == '1' && $scndapv == '1'){
                                    echo "<b style='color:green;'>" . "Approved" ."</b>";
                                }elseif($fstapv == '2' || $scndapv == '2'){
                                    echo "<b style='color:darkred;'>" . "Cancelled" ."</b>";
                                }
                                elseif($fstapv == '3' || $scndapv == '3'){
                                    echo "<b style='color:darkblue;'>" . "Rechecked" ."</b>";
                                }
                            ?>
                        </td>
                        <td nowrap>
                            <a href="vw_drwng_apv.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>VIEW</b></a>
                            
                        </td>
                    </tr>

                <?php $cnt++; } ?>
                </tbody>
              </table>
    
               </div>
      
          </div>
        <div class="tab-pane fade in" id="tab_default2">
            <div class="col-md-12 table-responsive" style="overflow: unset;">
          
<table class="table table-striped table-hover table-bordered tbl">
                <thead> 
                      <tr> 
                        <th>Sl. No</th>
                        <th>Project</th>
                        <th>Sub Project</th>
                        <th>DR No</th>
                        <th>Name</th>
                        <th>Attachment</th>
                        <th>Status</th>
                        <th>Operations</th>  
                      </tr> 
                    </thead> 
                <tbody>

                    <?php
                        $log = $_SESSION['ERP_SESS_ID'];
                        $test = "SELECT x.`pname`,y.*,a.`spname` FROM `prj_project` x , `prj_drawing_apv` y, `prj_subproject` a WHERE x.`id` = y.`prj_id` AND y.`sub_prj_id` = a.`id` AND y.`status` ='1' AND y.`raised_by_id` = '$log' ORDER BY y.`id` DESC";
                        $result = mysqli_query($con,$test); // Modified later

                        $cnt = 1;
                        while($fetchp=mysqli_fetch_object($result))
                        { 
                    ?>
                  <tr>
                       <td><?php echo $cnt; ?></td>
                       <td><?php echo $fetchp->pname; ?></td>
                        <td><?php echo $fetchp->spname; ?></td>
                        <td><?php echo $fetchp->dr_no; ?></td>
                        <td><?php echo $fetchp->drawing_name; ?></td>
                        <td>
                            <a href="downloaddrwng.php?id=<?php echo $fetchp->id; ?>&&download_file=<?php echo $fetchp->draw_attach; ?>"><?php echo $fetchp->draw_attach; ?></a>
                        </td>
                        <td>
                            <?php
                                $fstapv = $fetchp->first_stg_apv;
                                $scndapv = $fetchp->secnd_stg_apv;

                                if($fstapv == '0' && $scndapv == '0'){
                                    echo "<b style='color:red;'>" ."Pending". "</b>";
                                }elseif($fstapv == '1' && $scndapv == '0'){
                                    echo "<b style='color:orange;'>" . "Waiting for 2nd stage approval". "</b>";
                                }elseif($fstapv == '1' && $scndapv == '1'){
                                    echo "<b style='color:green;'>" . "Approved" ."</b>";
                                }elseif($fstapv == '2' || $scndapv == '2'){
                                    echo "<b style='color:darkred;'>" . "Cancelled" ."</b>";
                                }elseif($fstapv == '3' || $scndapv == '3'){
                                    echo "<b style='color:darkblue;'>" . "Rechecked" ."</b>";
                                } 
                            ?>
                        </td>
                        <td nowrap>
                            <a href="vw_drwng_apv.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>VIEW</b></a>
                            <?php if($fetchp->first_stg_apv == '1' && $fetchp->secnd_stg_apv == '1'){ ?>
                                <button id="flwup<?php echo $fetchp->id; ?>" class="btn btn-primary btn-xs"><strong>FOLLOW UP</strong></button>
                            <?php } ?>

                            <?php if( ($fetchp->first_stg_apv == '0' && $fetchp->secnd_stg_apv == '0') || $fetchp->first_stg_apv == '3' || $fetchp->secnd_stg_apv == '3' ){ ?>
                                <a href="add_drawing.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>EDIT</b></a>
                            <?php } ?>
                        </td>

                        <script>
                          // This Script is Dynamic Hide/Show for "Followup" Table.
                            $(document).ready(function(){

                                $("#showdetail<?php echo $fetchp->id; ?>").hide();

                                $("#flwup<?php echo $fetchp->id; ?>").click(function(){

                                    $("#showdetail<?php echo $fetchp->id; ?>").toggle();
                                });

                                $("#clse<?php echo $fetchp->id; ?>").click(function(){

                                    $("#showdetail<?php echo $fetchp->id; ?>").hide();
                                });
                            });
                        </script>
                    </tr>

                    <tr> 
  <td colspan='8'>
    <table class="table table-bordered" id="showdetail<?php echo $fetchp->id; ?>" style="border:3px double darkred;">
      <tr>
        <td colspan='8'>
          <form name="revise_form" method="post" style="margin-top: 20px;" enctype="multipart/form-data">
            <input type="hidden" name="enquiry_id" value="<?php echo $fetchp->id; ?>"> 
            <div class="col-lg-12">
              <div class="col-lg-2">
                <div class="form-group"> 
                    <label for="flwp_date">Date</label>
                    <div class='input-group date' id='datetimepicker1'> 
                        <input type="text" class="form-control" name="flwp_date" id="flwp_date" placeholder="Enter Date">          
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span> 
                        </span>
                    </div>
                </div>
              </div>

              <div class="col-lg-3">
                    
                    <div class="form-group"> 
                        <label for="person_name">Location</label> 
                        <input type="text" name="person_name" id="person_name<?php echo $fetchp->id; ?>" class="form-control">
                         
                    </div>
                </div>

                <!-- <script>
                    $(document).ready(function () {
                        $('#person_name<?php echo $fetchp->id; ?>').selectize({
                          sortField: 'text'
                        });
                    });
                </script> -->

              <div class="col-lg-2">
                <div class="form-group">
                  <label for="flwp_status">Status</label>
                  <select class="form-control" name="flwp_status" id="flwp_status">
                      <option value="">Select Status</option>
                      <option value="Pending">Pending</option>
                      <option value="Completed">Completed</option>
                  </select>
                </div>
              </div>

              <div class="col-lg-2">
                    <div class="form-group">
                        <label for="flwp_attach">Attachment</label> 
                        <input type="file" name="flwp_attach" id="flwp_attach" class="form-control">
                    </div>
                </div>
              
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="flwp_remarks">Remarks</label>
                  <textarea name="flwp_remarks" id="flwp_remarks" placeholder="Enter Remarks" class="form-control"></textarea>
                  <input type="hidden" name="unq_id" id="unq_id" value="<?php echo $fetchp->unique_id; ?>" readonly>
                </div>
              </div>
            </div>
            <input type="submit" name="flwp_sbmt" id="flwp_sbmt" value="SUBMIT" class="btn btn-success mr-2" style="margin-top:5px;float: right;">
          </form>
        </td>
      </tr>

      <tr style="background-color: lightslategray;color: white;">
          <th>Sl.No</th>
          <th>Follow Up Date</th>
          <th>Person Name</th>
          <th>Status</th>
          <th>Attachment</th>
          <th>Remarks</th>
          <th><button id="clse<?php echo $fetchp->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
      </tr>

      <?php
        $flwqry = mysqli_query($con,"SELECT x.*, y.`fullname` FROM `prj_drawing_flwup` x, `mstr_emp` y WHERE x.`unique_id` = '$fetchp->unique_id' AND x.`person_name` = y.`id` ORDER BY id DESC ");
        $ik = 1;
        while($ftcflw = mysqli_fetch_object($flwqry)){ 
      ?>

      <tr>
          <td><?php echo $ik; ?></td>
          <td><?php echo $ftcflw->flwp_date; ?></td>
          <td><?php echo $ftcflw->fullname; ?></td>
          <td><?php echo $ftcflw->flwp_status; ?></td>
          <td>
            <a href="downloaddrwng.php?id=<?php echo $ftcflw->id; ?>&&download_file=<?php echo $ftcflw->flwp_attach; ?>"><?php echo $ftcflw->flwp_attach; ?></a>
          </td>
          <td><?php echo $ftcflw->flwp_remarks; ?></td>
          <td></td>
      </tr>
  <?php $ik++; } ?>
  </table>
</td>
</tr>
                <?php $cnt++; } ?>
                </tbody>
              </table>
               </div>
      
          </div>           
            
            <?php if ($_SESSION['ERP_SESS_ID'] == '215' || $_SESSION['ERP_SESS_ID'] == '74') { ?>

        <div class="tab-pane fade in" id="tab_default3">
            <div class="col-md-12">
          
            <table class="table table-striped table-hover table-bordered tbl">
                <thead> 
                    <tr> 
                        <th>Sl. No</th>
                        <th>Project</th>
                        <th>Sub Project</th>
                        <th>DR No</th>
                        <th>Name</th>
                        <th>Attachment</th>
                        <th>Status</th>
                        <th>Operations</th>  
                    </tr> 
                </thead> 
                <tbody>

                    <?php
                        if($_SESSION['ERP_SESS_ID'] == '215'){

                            $test = "SELECT x.`pname`,y.*,a.`spname` FROM `prj_project` x , `prj_drawing_apv` y, `prj_subproject` a WHERE x.`id` = y.`prj_id` AND y.`sub_prj_id` = a.`id` AND y.`status` ='1' AND y.`first_stg_apv` = '0' AND y.`secnd_stg_apv` = '0' ORDER BY y.`id` DESC";
                            $result = mysqli_query($con,$test);

                        }elseif($_SESSION['ERP_SESS_ID'] == '74'){
                            
                            $test = "SELECT x.`pname`,y.*,a.`spname` FROM `prj_project` x , `prj_drawing_apv` y, `prj_subproject` a WHERE x.`id` = y.`prj_id` AND y.`sub_prj_id` = a.`id` AND y.`status` ='1' AND y.`first_stg_apv` = '1' AND y.`secnd_stg_apv` = '0' ORDER BY y.`id` DESC";
                            $result = mysqli_query($con,$test);
                        }

                        $cnt = 1;
                        while($fetchp=mysqli_fetch_object($result))
                        { 
                    ?>
                    <tr>
                        <td><?php echo $cnt; ?></td>
                        <td><?php echo $fetchp->pname; ?></td>
                        <td><?php echo $fetchp->spname; ?></td>
                        <td><?php echo $fetchp->dr_no; ?></td>
                        <td><?php echo $fetchp->drawing_name; ?></td>
                        <td>
                            <a href="downloaddrwng.php?id=<?php echo $fetchp->id; ?>&&download_file=<?php echo $fetchp->draw_attach; ?>"><?php echo $fetchp->draw_attach; ?></a>
                        </td>
                        <td>
                            <?php
                                $fstapv = $fetchp->first_stg_apv;
                                $scndapv = $fetchp->secnd_stg_apv;

                                if($fstapv == '0' && $scndapv == '0'){
                                    echo "<b style='color:red;'>" ."Pending". "</b>";
                                }elseif($fstapv == '1' && $scndapv == '0'){
                                    echo "<b style='color:orange;'>" . "Waiting for 2nd stage approval". "</b>";
                                }else{
                                    echo "<b style='color:green;'>" . "Approved" ."</b>";
                                } 
                            ?>
                        </td>
                        <td nowrap>
                            <a href="vw_drwng_apv.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>VIEW</b></a>
                        </td>
                    </tr>

                    <?php $cnt++; } ?>
                </tbody>
            </table>
           
 
               </div>

          </div>
        <div class="tab-pane fade in" id="tab_default4">
            <div class="col-md-12">
          
<table class="table table-striped table-hover table-bordered tbl">
                <thead> 
                    <tr> 
                        <th>Sl. No</th>
                        <th>Project</th>
                        <th>Sub Project</th>
                        <th>DR No</th>
                        <th>Name</th>
                        <th>Attachment</th>
                        <th>Status</th>
                        <th>Operations</th>  
                    </tr> 
                </thead> 
                <tbody>

                    <?php
                        
                        $test = "SELECT x.`pname`,y.*,a.`spname` FROM `prj_project` x , `prj_drawing_apv` y, `prj_subproject` a WHERE x.`id` = y.`prj_id` AND y.`sub_prj_id` = a.`id` AND y.`status` ='1' AND y.`first_stg_apv` = '1' AND y.`secnd_stg_apv` = '1' ORDER BY y.`id` DESC";
                        $result = mysqli_query($con,$test); 
                    
                        $cnt = 1;

                        while($fetchp=mysqli_fetch_object($result))
                        { 
                    ?>
                    <tr>
                        <td><?php echo $cnt; ?></td>
                        <td><?php echo $fetchp->pname; ?></td>
                        <td><?php echo $fetchp->spname; ?></td>
                        <td><?php echo $fetchp->dr_no; ?></td>
                        <td><?php echo $fetchp->drawing_name; ?></td>
                        <td>
                            <a href="downloaddrwng.php?id=<?php echo $fetchp->id; ?>&&download_file=<?php echo $fetchp->draw_attach; ?>"><?php echo $fetchp->draw_attach; ?></a>
                        </td>
                        <td>
                            <?php
                                $fstapv = $fetchp->first_stg_apv;
                                $scndapv = $fetchp->secnd_stg_apv;

                                if($fstapv == '0' && $scndapv == '0'){
                                    echo "<b style='color:red;'>" ."Pending". "</b>";
                                }elseif($fstapv == '1' && $scndapv == '0'){
                                    echo "<b style='color:orange;'>" . "Waiting for 2nd stage approval". "</b>";
                                }else{
                                    echo "<b style='color:green;'>" . "Approved" ."</b>";
                                } 
                            ?>
                        </td>
                        <td nowrap>
                            <a href="vw_drwng_apv.php?id=<?php echo $fetchp->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>VIEW</b></a>
                        </td>
                    </tr>

                    <?php $cnt++; } ?>
                </tbody>
            </table>
    
               </div>
      
          </div>
              <?php } ?>
            </div>
          </div>
        </div>
</section>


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
