<?php
require_once('../../auth.php');
require_once('../../config.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<?php
 include_once('../../approvalmatrixfunction.php');
//  $menulink = str_replace("/basic/","",$_SERVER['REQUEST_URI']);
//  $menudetails = mysqli_query($con,"SELECT `id`,`menu_link` FROM master_menu WHERE menu_link ='".$menulink."'");
//  $menudetls=mysqli_fetch_object($menudetails);
//  $menuid =  $menudetls->id;
$url = 'finance/foodingrates/mngfoodexpense.php';
$menuid = getMenuById($con,$url);// provide menu id
?>
<!--
::Page Nomenclature::
# Module Name: Finance Module
# Page Name: mngfoodexpense.php
# About Page: This page is used for showing all fooding expense rate list.
# Creation By: Jyotsnamayee Nayak
# Creation Date: 2023-01-20
# Modification By:
# Modification Date:
# Linked Page(s): addfoodexpns.php
# Database Tables: fin_food_expense_details ,fin_food_expense_details_prev
-->
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Fooding Expence  : Suryam Group</title>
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
<script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
<![endif]-->
  <!-- jQuery -->
  <script src="../../js/jquery.min.js"></script>
  <!-- Bootstrap Core JavaScript -->
  <script src="../../js/bootstrap.min.js"></script>
  <link rel="shortcut icon" href="../../images/favicon.png" />
  <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
  <!-- Data tables-->
  <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
  <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
  <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
         <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>       
         <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
   <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
  <!-- Custom CSS -->
  <link href="../../css/startmin.css" rel="stylesheet">
  <!--Clock-->
  <script src="../../js/clock.js" type="text/javascript"></script>
          <link href="../../css/custom-menu.css" rel="stylesheet">
  <!--//Clock-->
  <script>
   $(document).ready(function(){
   startclock ();
   $('#location').selectize({
         sortField: 'text'
   });
   $('#raisedby').selectize({
         sortField: 'text'
   });
   $('#raisedon').datetimepicker({
      format: 'YYYY-MM-DD',
   });
   });
</script>
</head>
<body>
 <div id="wrapper">
  <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
    <?php require_once('../../header.php'); // include Header Portion ?>
    <?php require_once('../../menu.php'); // include Menu Portion ?>
  </nav>
  <div id="page-wrapper">
            <section class="top-sec">
               <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <h4 class="page-header alert-success p-3">Fooding Expence Rate List</h4>
                     <?php $sessionid=$_SESSION['ERP_SESS_ID'];?>
                  </div>
                  <!-- /.col-lg-12 -->
               </div>
               <div class ="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                     <div class="panel panel-default">
                        <div class="panel-heading">
                           <button onClick='javascript:location.href="addfoodexpns.php?menuid=<?= $menuid; ?>"' class="btn btn-primary btn-xs" style="font-weight: bold;float:right;">Raise</button>
                        <form id="filterform" method="POST" action="">
                              <div class="row">
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label>Select Location</label>
                                       <select class="form-control" name="location" id="location">
                                      <option value="">--- Select Location ---</option>
                                      <?php
                                      $dept_qry =mysqli_query($con,"SELECT * FROM hr_location WHERE status='1'");
                                      while ($dept_ftch = mysqli_fetch_object($dept_qry))
                                      {
                                       echo '<option value="'. $dept_ftch->id .'">'. $dept_ftch->lname .'</option> ';
                                       }
                                       ?>
                                    </select>
                                  </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label>Raised by</label>
                                       <select name="raisedby" id="raisedby" class="form-control"  >
                                        <option selected value="">--Select Raiser--</option>
                                        <?php
                                           $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                           $efq = mysqli_query($con, $eq);
                                           while ($egq = mysqli_fetch_object($efq)) {
                                               echo '<option value="' . $egq->id . '">' . $egq->fullname . '(' . $egq->designation . ')</option>';
                                           }
                                       ?>
                                     </select>
                                    </div>
                                 </div>
                                 <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label>Raised on</label>
                                       <input type="text" name="raisedon" id="raisedon" class="form-control input-sm dtt" value=""  placeholder="YY-MM-DD">
                                    </div>
                                 </div>
                                 <!-- <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                       <label>Status</label>
                                       <select name="status" id="status" class="form-control">
                                        <option selected value="">--Select status--</option>
                                        <option value="pending">pending</option>
                                        <option value="approved">approved</option>
                                        <option value="recheck">recheck</option>
                                        <option value="cancel">cancel</option>
                                       </select>
                                    </div>
                                 </div> -->
                                 <div class="col-lg-1 col-md-4 col-sm-3 col-xs-6 mt-4">
                                    <div class="form-group">
                                    <input type="button" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success form-control">
                                    <input type="hidden" name="parameter" id="parameter" value="all_list" class="btn btn-success">
                                    <input type="hidden" name="menuid" id="menuid" value="<?= $menuid; ?>" class="btn btn-success">
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-4 col-sm-3 col-xs-6 mt-4" id="refresh">
                                    <div class="form-group">
                                       <input type="button" onClick="window.location.reload();" value="Refresh" class="btn btn-info form-control" />
                                    </div>
                                 </div>
                              </div>
                           </form>
                        </div>
                        <div class="panel-body">
                           <!-- uy -->
                           <div class="panel tabbed-panel panel-primary border-0">
                              <div class="panel-heading clearfix">
                              <ul class="nav nav-tabs" style="font-weight: bold">
                                 <?php
                                     $all_foodrt_req = mysqli_query($con,"SELECT COUNT(id) AS all_foodrt FROM fin_food_expense_details ");
                                     $fetch_all_foodrt_req = mysqli_fetch_object($all_foodrt_req);
                                    /*   $stat = "(status='0' OR status='2')";
                                       $totalapprovalstage =  getTotalapprovalstage($con,$menuid);
                                        $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '".$menuid."' AND d.emp_id = '".$sessionid."'";
                                       $res = mysqli_query($con, $sql);
                                    if(mysqli_num_rows($res) > 0 ){
                                       $stage_details = mysqli_fetch_object($res);
                                       $stage_no = $stage_details->stage_no;
                                       if($stage_no == 1){
                                          $stagevalue = 0;
                                          $pen_foodrt_req = mysqli_query($con,"SELECT COUNT(id) AS pen_foodrt FROM fin_food_expense_details WHERE  $stat AND currentapprovalstage = ".$stagevalue." ");
                                          $fetch_pen_foodrt_req = mysqli_fetch_object($pen_foodrt_req);
                                          $pendingcount = $fetch_pen_foodrt_req->pen_foodrt;
                                       }elseif($stage_no == 0){
                                          $stagevalue = $totalapprovalstage - 1;
                                          $pen_foodrt_req = mysqli_query($con,"SELECT COUNT(id) AS pen_foodrt FROM fin_food_expense_details WHERE $stat AND  (currentapprovalstage = '".$stagevalue."') or (currentapprovalstage > '".$stagevalue."' AND status='2') ");
                                          $fetch_pen_foodrt_req = mysqli_fetch_object($pen_foodrt_req);
                                          $pendingcount = $fetch_pen_foodrt_req->pen_foodrt;
                                       }else{
                                          $stagevalue = $stage_no - 1;
                                          $pen_foodrt_req = mysqli_query($con,"SELECT COUNT(id) AS pen_foodrt FROM fin_food_expense_details WHERE $stat AND currentapprovalstage = '".$stagevalue."' ");
                                          $fetch_pen_foodrt_req = mysqli_fetch_object($pen_foodrt_req);
                                          $pendingcount = $fetch_pen_foodrt_req->pen_foodrt;
                                       }
                                    }else{
                                       $pendingcount = 0;
                                    }*/
                                    $url    = 'finance/foodingrates/mngfoodexpense.php';
                                    $menuid = getMenuById($con, $url); // provide menu id
                                    $table  = 'fin_food_expense_details';
                                    $field  = 'status';
                                    $field2 = 'currentapprovalstage';
                                    $emp_id = $sessionid;
                                    $tblid = 'id';
                                    $dtlstable = "fin_food_expense_approval_details";//details table name
                                    $dtlsrefidcol = "food_rate_id";// parent id coulmn name in details table
                                    $dtlsapprovercol ="approved_by";//to fetch approved by id from details table
                                    $dtlsstatuscol = "approved_status";
                                    $earray = gettotal_pendingcount($con,$table,$field,$field2,$menuid,'',$emp_id,'','','',$dtlstable,$dtlsrefidcol,$dtlsapprovercol,$dtlsstatuscol,$tblid);
                                    $pendingcount  = $earray[0];
                                     $apprv_foodrt_req = mysqli_query($con,"SELECT COUNT(id) AS apprv_foodrt FROM fin_food_expense_details WHERE status='1' ");
                                     $fetch_apprv_foodrt_req = mysqli_fetch_object($apprv_foodrt_req);
                                     $rech_foodrt_req = mysqli_query($con,"SELECT * FROM fin_food_expense_details WHERE status='3' AND created_by = '".$sessionid."'");
                                     $fetch_rech_foodrt_req = mysqli_fetch_object($rech_foodrt_req);
                                     $canc_foodrt_req = mysqli_query($con,"SELECT * FROM fin_food_expense_details WHERE status='6' AND created_by = '".$sessionid."'");
                                     $fetch_canc_foodrt_req = mysqli_fetch_object($canc_foodrt_req);
                                 ?>
                                    <li class="active">
                                       <a href="#tab-primary-1" data-toggle="tab"onclick="foodingrateList('all_list');">All (<?php echo $fetch_all_foodrt_req->all_foodrt;?>)</a>
                                    </li>
                                    <li>
                                       <a  href="#tab-primary-1" data-toggle="tab" onclick="foodingrateList('mypending_list');" href="#">My Pending (<?php
echo $pendingcount;
                                    //   if( $pendingcount != 0){
                                    //       echo $pendingcount;
                                    //   }else{
                                    //       echo 0;
                                    //   }
                                       ?>)</a>
                                    </li>
                                    <li>
                                       <a href="#tab-primary-1" data-toggle="tab" onclick="foodingrateList('approved_list');">Approved (<?php echo $fetch_apprv_foodrt_req->apprv_foodrt;?>)</a>
                                    </li>
                                       <?php //if(mysqli_num_rows($rech_foodrt_req) > 0){ ?>
                                    <li>
                                       <a href="#tab-primary-1" data-toggle="tab" onclick="foodingrateList('recheck_list');"> Recheck (<?php echo mysqli_num_rows($rech_foodrt_req);?>)</a>
                                    </li>
                                    <?php //} ?>
                                       <?php //if(mysqli_num_rows($canc_foodrt_req) > 0){ ?>
                                    <li>
                                       <a href="#tab-primary-1" data-toggle="tab" onclick="foodingrateList('cancel_list');">Cancel (<?php echo mysqli_num_rows($canc_foodrt_req);?>)</a>
                                    </li>
                                    <?php //} ?>
                                 </ul>
                              </div>
                              <div class="panel-body border-0">
                                 <div class="tab-content">
                                    <div class="tab-pane fade in active" id="tab-primary-1">
                                       <div class="table-responsive">
                                          <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">                                         
                                             <thead>
                                                <tr>
                                                   <th>Sl. No.</th>
                                                   <th>Organization</th>
                                                   <th>Location</th>
                                                   <th>No.of Person</th>
                                                   <th>Raised By</th>
                                                   <th>Raised On</th>
                                                   <th>Amount</th>
                                                   <th>Status</th>
                                                   <th>Pending with</th>
                                                   <th>Approval Remark</th>
                                                   <th>View</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                             </tbody>
                                          </table>
                                       </div>
                                    </div>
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
            <!-- /row ends here -->
            </section>
         </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../footer.php'); ?>
  </div>
  <!-- /#wrapper -->
  <script type="text/javascript">
    $(document).ready(function(){
      foodingrateList();
      $('#srcbtn').click(function(){ //for filter
                var location = $('#location').val();
                var raisedon = $('#raisedon').val();
                var raisedby = $('#raisedby').val();
                var status = $('#status').val();
                var parameter = $('#parameter').val();
               $('#dlrtbl').DataTable({
               "pagingType": "simple_numbers",
               "destroy": true,
               'ajax': {
                     'type':'POST',
                     'url':'ajax_foodingratelist.php',
                     'dataType': 'json',
                     'data':{
                     'location':location,'raisedon':raisedon,'raisedby':raisedby,'status':status,'parameter':parameter,'action': 'listview'
                     },
                  'dataSrc': function (response) {
                        // console.log(response) ;
                     // $('#refresh').html('<div class="form-group"><input type="button" onClick="window.location.reload();" value="Refresh" class="btn btn-info form-control" /></div>');
                     return response;
                     }
               },
               'columns': [
                  { data: 'cont_num' },
                  { data: 'organisation' },
                  { data: 'location' },
                  { data: 'noofperson' },
                  { data: 'raisedby' },
                  { data: 'raisedon' },
                  { data: 'amount' },
                  { data: 'status' },
                  { data: 'pendingwith' },
                  { data: 'approval_remark' },
                  { data: 'action_html' },
               ],
                  dom: 'lBfrtip',                  
                  buttons: [                    
                     {extend: 'csv'},
                     {extend: 'excel'},                   
                     ]
               });
            });
    });
    function foodingrateList(tab_type)
    {
      if (tab_type==undefined)
      {
        var tab_type = 'all_list';
      }
      $('#parameter').val(tab_type);
      var menuid = $('#menuid').val();
      //Pagination numbers
      $('#dlrtbl').DataTable({
        "pagingType": "simple_numbers",
        "destroy": true,
        'ajax': {
            'type':'POST',
            'url':'ajax_foodingratelist.php',
            'dataType': 'json',
            'data':{
              'tab_type':tab_type,'action': 'listview','menuid':menuid
            },
           'dataSrc': function (response) {
               // console.log(response) ;
              return response;
            }
        },
        'columns': [
           { data: 'cont_num' },
           { data: 'organisation' },
           { data: 'location' },
           { data: 'noofperson' },
           { data: 'raisedby' },
           { data: 'raisedon' },
           { data: 'amount' },
           { data: 'status' },
           { data: 'pendingwith' },
           { data: 'approval_remark' },
           { data: 'action_html' },
        ],
                  dom: 'lBfrtip',                  
                  buttons: [                    
                     {extend: 'csv'},
                     {extend: 'excel'},                   
                     ]
               }
      );
    }
  </script>
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="../../js/startmin.js"></script>
</body>
</html>