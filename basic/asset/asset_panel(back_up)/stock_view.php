<?php 
  require_once('../../auth.php'); 
  require_once('../../config.php'); 
  $assetID = array("2","74","316","215","1","55","330","572");
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Asset Item Stock : Suryam Group</title>
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <link href="../../css/timeline.css" rel="stylesheet">
    <link href="../../css/startmin.css" rel="stylesheet">
    <link href="../../css/custom-menu.css" rel="stylesheet" type="text/css">
    <link href="../../css/responcive.css" rel="stylesheet" type="text/css">
    <link href="../../css/morris.css" rel="stylesheet">
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../../js/jquery.min.js"></script>
    <script src="../../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <script src="../../js/clock.js" type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">


     <!---link for csv and excel sheet download for this page------>
   <!-- <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
   <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
   <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
   <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
   <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
   <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css"> -->
   <!---------------------------------------------------------------->

    <!-- Datatable CSS -->
    <link href="../../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">
    <link href="../../css/dataTables/dataTables.responsive.css" rel="stylesheet">
     <!-- DataTables JavaScript -->
    <script src="../../js/dataTables/jquery.dataTables.min.js"></script>
    <script src="../../js/dataTables/dataTables.bootstrap.min.js"></script>
    <script>
      $(document).ready(function() { 
        $('#listTable').DataTable({
            "aaSorting": [],
            "aLengthMenu": [[25, 50, 75, -1], [25, 50, 75, "All"]],
            "iDisplayLength": 25,
        });
        startclock ();
        $('#sdate, #tdate').datetimepicker({
            format:'YYYY-MM-DD',
            widgetPositioning:{
                horizontal: 'auto',
                vertical: 'bottom'
            }
        });
        ///////
        $("#submitdt").click(function() {
          var sdate = $("#sdate").val();
          var tdate = $("#tdate").val();

          if( sdate =='') {
            $('#sdate').css("border","2px solid #ec1313");
            alert("Please provide from date");
            $('#sdate').focus();
            return false;
          }
          if( tdate =='') {
            $('#sdate').css("border","1px solid #D3D3D3");
            $('#tdate').css("border","2px solid #ec1313");
            alert("Please provide the from date ");
            $('#tdate').focus();
            return false;
          } else {
            return true;
          }
        });
        //////
        $("#submitnm").click(function() {
          var sname = $("#spname").val();
          var choose = $("#select_search").val();
          if( choose =='') {
            $('#select_search').css("border","2px solid #ec1313");
            alert("Please provide field for search");
            $('#select_search').focus();
            return false;
          }

          if( sname ==''){
            $('#spname').css("border","2px solid #ec1313");
            alert("Please provide name for search");
            $('#spname').focus();
              return false;
            } else {
              return true;
          }
        });
      });

      function getPic() {
        var select_search = document.getElementById('select_search').value;
        if(select_search == '4' || select_search == '10') {
          showDate();
        } else if(select_search == '12' ) {
          $('#ldt').load('form3.php').fadeIn('fast');
        } else if(select_search ==  '15') {
          $('#ldt').load('form4.php').fadeIn('fast');
        } else {
          $('#ldt').load('gettxtfld.php').fadeIn('fast');
        }
      }

      function showDate() {
        $('#spname').datetimepicker({
          format:'YYYY-MM-DD',
          widgetPositioning:{
            horizontal: 'auto',
            vertical: 'bottom'
          }
        });
      }

      function closeDate(){
        $('#spname').datepicker({
          format: "YYYY-MM-DD"
        }).on('change', function(){
          $('.datepicker').hide();
        });
      }
    </script>
    <style>
      .btn-design {
        text-decoration:none;
        border: 1px solid #13706c;
      }
    </style>
  </head>
  <body>
    <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php 
          require_once('../../header.php');
          require_once('../../menu.php');
        ?>
      </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12">
              <h4 class="page-header alert-success p-3 mb-2">Stock Entry</h4>
          </div>
          <?php
            if(isset($_GET['msg'])) { 
              $msg = $_GET['msg'];
              echo "<i style=color:#33D15B;>".$msg."</i>";
            } 
          ?>
        </div>
        
        <div class="row pt-2">
          <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="panel panel-default">
              <div class="panel-heading bg-info" style="height: 43px;">
                  <div class="col-lg-8 col-md-8 col-sm-12 p-0">
                    <span>
                      <button type="button" onClick='javascript:location.href="stock_view.php"' class="btn active bg-primary" style="font-weight: bold;border: 1px solid #13706c;">User Asset List</button>
                      <?php 
                        $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                        $apprver_list = mysqli_fetch_object($approver_qry);
                      ?>
                        
                      <?php 
                        if ($apprver_list->frstgemp == $_SESSION['ERP_SESS_ID']) {
                      ?>           
                        <button type="button" onClick='javascript:location.href="asset_pending_list.php"' class="btn btn-design">PENDING</button>
                        <button type="button" onClick='javascript:location.href="asset_pending_admin_list.php"' class="btn btn-design">PENDING ADMIN ASSET LIST</button>
                        <button type="button" onClick='javascript:location.href="asset_approved_list.php"' class="btn btn-design">APPROVED</button>
                        <button type="button" onClick='javascript:location.href="asset_rejected_list.php"' class="btn btn-design">REJECTED</button>
                      <?php } else { ?>
                        <button type="button" onClick='javascript:location.href="asset_pending_list.php"' class="btn btn-design">PENDING</button>
                        <button type="button" onClick='javascript:location.href="asset_approved_list.php"' class="btn btn-design">APPROVED</button>
                        <button type="button" onClick='javascript:location.href="asset_rejected_list.php"' class="btn btn-design">REJECTED</button>
                      <?php }
                        if (in_array($_SESSION['ERP_SESS_ID'], $assetID)) {
                      ?>  
                        <button type="button" onClick='javascript:location.href="admin_asset_list.php"' class="btn btn-design">ADMIN ASSET LIST</button>
                      <?php } 
                      if ($apprver_list->frstgemp != $_SESSION['ERP_SESS_ID']) { ?>
                      <a href="stock_entry.php" class="btn btn-design"><b>ADD  STOCK ENTRY </b></a>
                      <?php } ?>
                    </span>
                  </div>
              </div>
              <div class="clerfix"></div>
              <div class="panel-body p-1">
                <div class="tab-content">
                  <div class="row"> 
                    <div class="col-md-7 p-0">
                    <form name='search' method='POST'>
                      <div class="col-lg-4">  
                        <div class="form-group"> 
                          <input type="text" name="sdate" id="sdate" placeholder="From date"  class="form-control datepicker" >
                        </div>
                      </div>
                      <div class="col-lg-4">  
                        <div class="form-group"> 
                          <input type="text" name="tdate" id="tdate" placeholder="To date"  class="form-control datepicker">
                        </div>
                      </div>
                      <div class="col-lg-1">  
                        <div class="form-group"> 
                          <input type='submit' name="submitdt" id="submitdt" value='Search' class="btn btn-success btn-xs">
                        </div>
                      </div>
                      <?php 
                        if(isset($_POST['submitdt'])) { 
                      ?>
                        <a href="stock_view.php" type="button" class="btn btn-info"><span class ="glyphicon glyphicon-refresh"><span></a>
                      <?php 
                        } 
                        if (isset($_POST['sdate']) || isset($_POST['tdate']) || isset($_POST['spname'])) {
                          if ($_POST['sdate'] != '' || $_POST['tdate'] !=''  ) {
                      ?>
                        <div class="col-lg-3" style="padding-left: 50px;">
                          <a href="print.php?sdate=<?php echo $_POST['sdate'];?>&tdate=<?php echo $_POST['tdate'];?>&spname=<?php echo $_POST['spname'];?>&select_search=<?php echo $_POST['select_search'];?>" class="btn btn-warning btn-xs" style="text-decoration:none;" target="_blank"><b>Print</b></a>
                          <a href="download.php?sdate=<?php echo $_POST['sdate'];?>&tdate=<?php echo $_POST['tdate'];?>&spname=<?php echo $_POST['spname'];?>&select_search=<?php echo $_POST['select_search'];?>" class="btn btn-warning btn-xs" style="text-decoration:none;" ><b>Download</b></a>
                          </div>
                        <?php } else { ?>
                          <div class="col-lg-3" style="padding-left: 50px;">
                          <a href="print.php" class="btn btn-warning btn-xs" style="text-decoration:none;"  target="_blank" ><b>Print</b></a>
                          <a href="download.php" class="btn btn-warning btn-xs" style="text-decoration:none;"><b>Download</b></a>
                        </div>
                      <?php
                          } 
                        } else  {
                      ?>
                      <div class="col-lg-3" style="padding-left: 50px;"> 
                        <a href="print.php" class="btn btn-warning btn-xs" style="text-decoration:none;"  target="_blank" ><b>Print</b></a>
                        <a href="download.php" class="btn btn-warning btn-xs" style="text-decoration:none;"><b>Download</b></a>
                      </div>
                      <?php } ?>
                    </form>
                    </div>
                    <div class="col-md-5">
                    <form name="text_search" method="GET">                    
                      <div class="col-lg-4">
                        <select  name="select_search" class="form-control"  id="select_search" onchange="getPic()">
                          <option value>--select by search--</option>
                          <option value="1">Asset no</option>
                          <option value = "2">Serial no</option>
                          <option value = "3">Name of Asset</option>
                          <option value="13"> Category</option>
                          <option value="14">Sub Category</option>
                          <option value = "4">Date of purchase</option>
                          <option value = "5">Supplier</option>
                          <option value="6">Invoice No</option>
                          <option value="7">QTY</option>
                          <option value="11">Item Sub Type</option>
                          <option value="8">Current Location</option>
                          <option value="9">Used By</option>
                          <option value="10">From Date</option>
                          <option value="12">Status</option>
                        </select>
                      </div>
                      <div class="col-lg-4" >
                        <div id="ldt">
                          <input type='text' name='spname' placeholder='Search Asset-Name' class="form-control"  id="spname" autocomplete="off" class="w-100">
                        </div>
                      </div>
                      <div class="col-lg-2" >
                        <input type='submit' name="submitnm" id="submitnm" value='Search' class="btn btn-success btn-xs" >
                      </div>
                      <div class="col-lg-2 col-md-2">
                      <?php if(isset($_GET['submitnm'])) { ?>
                        <a href="stock_view.php" type="button" class="btn btn-info"><span class ="glyphicon glyphicon-refresh"><span></a>
                      <?php } ?>
                      </div> 
                    </form>
                    </div>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table table-striped table-bordered table-hover width-100 table-responsive" id="listTable">
                    <thead class="bg-dark"> 
                      <tr> 
                        <th>Slno</th>
                        <th>Asset No</th>
                        <th>Serial No</th>
                        <th>Name Of Asset</th>
                        <th>Category</th>
                        <th>Sub-Category</th>
                        <th> Date Of Purchase</th>
                        <th> Supplier</th>
                        <th> Invoice No</th>
                        <th> QTY</th>
                        <th>Item Sub Type</th>
                        <th> Current Location</th>
                        <th> Used By</th>
                        <th> From Date</th>
                        <th>Approval Status</th>
                        <th>Status</th>
                        <th>Operations</th> 
                      </tr> 
                    </thead> 
                    <tbody>
                      <?php
                        if(isset($_POST['submitdt'])) {
                          $spdate = $_POST['sdate'];
                          $SESSION['spdate']= $spdate;
                          $pdate = $_POST['tdate'];
                          $SESSION['pdate']= $pdate;
                          $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND date_purchase BETWEEN '$spdate' AND '$pdate' "); 
                        } 
                        else if (isset($_GET['submitnm'])) {
                         // echo "<pre>";print_r($_GET); exit;
                          $search = $_GET['select_search'];
                          if($search == 1) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND auto_serial LIKE '%$spname%'");
                          } else if($search == 2) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND serial_no LIKE '%$spname%'");
                          } else if($search == 3) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND description LIKE '%$spname%' ");
                          } else if($search == 4) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND date_purchase LIKE '%$spname%'");
                          } else if($search == 5) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND supplier LIKE '%$spname%'");
                          } else if($search == 6) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND inv_no LIKE '%$spname%' ");
                          } else if($search == 7) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' AND qty LIKE '%$spname%' ");
                          } else if($search == 8) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $abc = mysqli_query($con,"SELECT x.*, x.id as xid, y.*, y.id as id FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.project_site LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                            if(mysqli_num_rows($abc) >1) {
                              $result = mysqli_query($con,"SELECT x.*, x.id as xid, y.*, y.id as id FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.project_site LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                            } else {
                              $result = mysqli_query($con,"SELECT x.*, x.id as xid, y.*, y.id as id FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND x.godowo LIKE '%$spname%'  AND x.asset_type = 'User' GROUP BY x.auto_serial");
                            }
                          } else if($search == 9) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.fullname LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial ");
                          } else if($search == 10) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = y.asset_no AND y.assaign_dt LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                          } else if($search == 11) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = y.id AND y.name LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                          } else if($search == 15) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM  aset_stock_entry  x, vw_aset_stock_assaignment y WHERE y.status = '$spname' AND x.asset_type = 'User' GROUP BY auto_serial");
                          } else if($search == 12) {
                            $spname = $_GET['spname'];
                            if($spname == '1')
                            {
                              $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND x.asset_type = 'User' GROUP BY x.auto_serial");
                              
                            } else if($spname == '2') {
                              $result = mysqli_query($con,"SELECT  *  from   aset_stock_entry  WHERE `auto_serial`  NOT IN (SELECT asset_no from aset_stock_assaignment GROUP BY asset_no)");
                            }
                          } else if($search == 13) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = y.id AND x.aset_category LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                          } else if($search == 14) {
                            $spname = mysqli_real_escape_string($con,$_GET['spname']);
                            $result = mysqli_query($con,"SELECT x.*, y.* FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = y.id AND x.aset_subcatagory LIKE '%$spname%' AND x.asset_type = 'User' GROUP BY x.auto_serial");
                          } else {
                            $spname = mysqli_real_escape_string($con,$_POST['spname']);
                            $result = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE description LIKE '%$spname%' AND `asset_type` = 'User'  ");
                          }
                  
                        } else {
                          $result = mysqli_query($con," SELECT * FROM aset_stock_entry WHERE `asset_type` = 'User' ORDER BY id DESC");
                        }
                          $i = '1'; 
                          while($fetch=mysqli_fetch_object($result)) {
                      ?>
                      <tr>
                        <td><?php echo $i++; ?></td> 
                        <td><?php echo $fetch->auto_serial ?></td>
                        <td><?php echo $fetch->serial_no; ?></td>
                        <td><?php echo $fetch->description; ?></td>
                        <td>
                          <?php
                          if( $fetch->aset_category != '') {
                            echo $fetch->aset_category;
                          }
                          ?>
                        </td>
                        <td>
                          <?php
                            if( $fetch->aset_subcatagory != '') {
                              echo $fetch->aset_subcatagory;
                            }
                          ?>
                        </td>
                        <td><?php echo $fetch->date_purchase; ?></td>
                        <td><?php echo $fetch->supplier; ?></td>
                        <td><?php echo $fetch->inv_no; ?></td>
                        <td><?php echo $fetch->qty; ?></td>
                        <td>
                          <?php
                            $serial = $fetch->item_name;
                            $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;

                            if(mysqli_num_rows($ass_data) > 0) {
                              while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                                $fetch_ass_data->name;
                              }
                            }
                          ?>
                        </td>
                          <?php
                            $serial = $fetch->auto_serial;
                            $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no  ORDER BY y.id DESC LIMIT 1");
                            
                            $co = mysqli_num_rows($ass_data);
                            if(mysqli_num_rows($ass_data) > 0) {
                              while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                          ?>
                        <td><?php echo $fetch_ass_data->project_site; ?></td>
                        <td><?php echo $fetch_ass_data->fullname; ?></td>
                        <td><?php echo $fetch_ass_data->assaign_dt; ?></td>
                        <td>
                          <?php 
                            if ($fetch_ass_data->status == 1) {
                              echo 'Approved';
                            }elseif ($fetch_ass_data->status == 0) {
                              echo 'Rejected';
                            }else{
                              echo 'Pending';
                            }
                          ?>
                        </td>
                        <td>Assigned</td>
                        <td nowrap>
                          <a href="vw_stock_report.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                          <?php
                            $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                            $apprver_list = mysqli_fetch_object($approver_qry);
                            if ($apprver_list->scstgemp == $_SESSION['ERP_SESS_ID']) {
                          ?>
                          <a href="stock_entry.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Edit</b></a>
                          <?php } ?>
                        </td>
                        <?php 
                            }
                          } else {
                        ?>
                        <td><?php echo $fetch->godowo; ?></td>
                        <td></td>
                        <td></td>
                        <td>
                          <?php 
                            if ($fetch->status == 1) {
                              echo 'Approved';
                            }elseif ($fetch->status == 0) {
                              echo 'Rejected';
                            }else{
                              echo 'Pending';
                            }
                          ?>
                        </td>
                        <td>Not assigned</td>
                        <td>
                          <a href="vw_stock_report.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                          <?php
                            $approver_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Stock Entry'");
                            $apprver_list = mysqli_fetch_object($approver_qry);
                            if ($apprver_list->scstgemp == $_SESSION['ERP_SESS_ID']) {
                          ?>
                          <a href="stock_entry.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Edit</b></a>
                          <?php  } ?>    
                        </td>
                        <?php } ?>
                      </tr> 
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>                                
        </div>
      </div>
        <?php require_once('../../footer.php'); ?>
    </div>
    <script src="../../js/metisMenu.min.js"></script>
    <script src="../../js/startmin.js"></script>
  </body>
</html>
