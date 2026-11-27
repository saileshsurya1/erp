<?php 
  require_once('../../auth.php');
  require_once('../../config.php');

  include_once('../../approvalmatrixfunction.php'); /// dynamic approval 

  $sessionid=$_SESSION['ERP_SESS_ID']; 
  
?>

<!-- 
::Page Nomenclature::

# Module Name: RESCO Module
# Page Name: clientlist.php <self page name>
# About Page: This page is used for listing clients details.
        
# Creation By: puja verma
# Creation Date:  22-3-23

# Modification By: 
# Modification Date: 

# Linked Page(s): 
# Database Table: resco_add_client.sql
# Database Table Link : prj_order.sql, prj_order_details.sql, fin_customers.sql
-->
<?php
  $menulink_url = str_replace("/basic/","",$_SERVER['REQUEST_URI']); // for live
  //$menulink_url = str_replace("/erp/basic/","",$_SERVER['REQUEST_URI']);  /// local
  $menuid = getMenuById($con,$menulink_url);// provide menu id
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">      
    <title>RESCO Client List : Suryam Group</title>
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
    <script>
      $(document).ready(function(){
        get_client_list();
      });

      function get_client_list(tab_type){
        //alert(tab_type);
        if(tab_type == undefined){
          var tab_type = 'all_request';
          
        }
        //alert(tab_type);
        var menuid = $('#menuid').val();

        $('#my_request_table').DataTable({

          "pagingType": "simple_numbers",
          "destroy": true,

          'ajax':{
              'type':'POST',
              'url':'resco_ajax/clients_ajax/get_client_list_tab.php',
              'dataType': 'json',
              'data': {
                'tab_type':tab_type,'menuid':menuid
              },
              
              'dataSrc': function (response) { 
                console.log(response) ;
                return response;
              }
          },
          'columns': [
              { data: 'slno' },
              { data: 'prj_nm' },
              { data: 'sub_prj' },
              { data: 'client_nm' },
              { data: 'address' },
              { data: 'gst_in' },
              { data: 'mob_no' },
              { data: 'mail_id' },
              { data: 'status' },
              { data: 'pending_wth_status' },
              { data: 'action_html' }
            ]
        });
      }
      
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
              <h3 class="page-header mark alert-success p-3"><b>Client List</b></h3>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!--<<<<<<<<<<<<<<<|||||||| B O D Y |||||||||||>>>>>>>>>>>>>>>>>-->
          <a href="client_add.php?menu_id=<?=$menuid;?>" class="btn btn-m btn-primary float-right mb-1" title="Click here to Add Client" style="float:right;margin-bottom:10px;">ADD CLIENT</a>
          <input type="hidden" name="menuid" id="menuid" value="<?= $menuid; ?>" class="btn btn-success">  
            <!--<<< Export PDF/Excel >>>-->
            <?php
            /*if(isset($_GET['date1'])&&isset($_GET['date2'])&&isset($_GET['prj_id'])&&isset($_GET['subp_id'])&&isset($_GET['unt_nm'])) {
              $date1 = $_GET['date1'];
              $date2 = $_GET['date2'];
              $prj_id = $_GET['prj_id'];
              $subp_id = $_GET['subp_id'];
              $unt_nm = $_GET['unt_nm'];
              if($date1 != '' || $date2 != '' || $prj_id != '' || $subp_id != ''  || $unt_nm != ''){
                ?>
                <a href="approval_matrix_excel.php?date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&prj=<?php echo $prj_id;?>&subp=<?php echo $subp_id;?>&unitnm=<?php echo $unt_nm;?>" style="float: left;" title="Download Excel" class="btn btn-default">Save as Excel</a>
                <a href="approval_matrix_pdf.php?date1=<?php echo $date1;?>&date2=<?php echo $date2;?>&prj=<?php echo $prj_id;?>&subp=<?php echo $subp_id;?>&unitnm=<?php echo $unt_nm;?>" target="_blank" style="float: left;" title="Download PDF" class="btn btn-default">Save as PDF</a>
                <?php
              }else{
                ?>
                <center><a href="#" class="" style="color:#aa0909; float:center; margin-bottom:5px;"><b>*** Opps...!!! No Record was Selected for Filter ***</b></a></center>
              <?php }
            } 
            else {
              ?>
              <a href="approval_matrix_pdf.php" class="btn btn-default" target="_blank" style="float: left; padding:0 4px;font-weight:bold;" title="Download PDF">Download PDF</a>
              <a href="approval_matrix_excel.php" class="btn btn-default" style="float:left;padding:0 4px;font-weight:bold;" title="Download Excel">Download Excel</a>
              <?php 
            }*/
            ?>
          <div class="row">
            <div class="col-lg-12">
              <div class="panel panel-default">
                <?php
                /*
                ?>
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
                <?php
                */
                ?>
                <div class="panel-heading" style="height:20px;">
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
                    // $whr_default = "";
                    // $whr_default1 = "";
                    // if(isset($_GET['search'])){     // When Search Action Performed
                    //   $date1 = $_GET['date1'];
                    //   $date2 = $_GET['date2'];
                    //   $prj_id = $_GET['prj_id'];
                    //   $subp_id = $_GET['subp_id'];
                    //   $unt_nm = $_GET['unt_nm'];
                    //   // $u_by = $_GET['u_by'];
                    // } 

                    // if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != "" && $_GET['date2'] != ""){ //c1
                    //   $date1=$_GET['date1'];
                    //   $date2=$_GET['date2'];
                    //   $whr_default .= " AND CAST(x.bill_dat AS date) BETWEEN '$date1' AND '$date2'";
                    //   $whr_default1 .= " AND CAST(bill_dat AS date) BETWEEN '$date1' AND '$date2'"; 
                    // }
                    // //else{$whr_default = ' AND 1=1';}

                    // if(isset($_GET['prj_id']) && $_GET['prj_id'] !=""){ //c5
                    //   $prj_id=$_GET['prj_id'];
                    //   $whr_default .= " AND x.p_id = '$prj_id'";
                    //   $whr_default1 .= "AND p_id = '$prj_id'";
                    // }//else{$whr_default = ' AND 1=1';}

                    // if(isset($_GET['subp_id']) && $_GET['subp_id'] !=""){ //c5
                    //   $subp_id=$_GET['subp_id'];
                    //   $whr_default .= " AND x.sub_id = '$subp_id'";
                    //   $whr_default1 .= " AND sub_id = '$subp_id'";
                    // }//else{$whr_default = ' AND 1=1';}

                    // if(isset($_GET['unt_nm']) && $_GET['unt_nm'] !=""){ //c5
                    //   $unt_nm=$_GET['unt_nm'];
                    //   $whr_default .= " AND x.grupbmsid = '$unt_nm'";
                    //   $whr_default1 .= " AND grupbmsid = '$unt_nm'";
                    // }//else{$whr_default = ' AND 1=1';}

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
                    <?php
                       $total_aprv_stage = getTotalapprovalstage($con,$menuid);  // Get Total Approval Stage
                      ////-all-///
                      $all_raco_clnt = mysqli_query($con,"SELECT * FROM `resco_add_client` WHERE status ='1' ");
                      $all_pro_ord = mysqli_query($con,"SELECT pr_ord.* FROM `prj_order` pr_ord 
                        INNER JOIN `prj_order_details` pr_ord_dtl ON pr_ord.unique_id=pr_ord_dtl.unique_id 
                        INNER JOIN `prj_project` prj ON pr_ord.project_name = prj.id 
                        INNER JOIN `fin_customers` fin_cusmr ON pr_ord.client_name = fin_cusmr.id WHERE prj.ptype ='RESCO' ");
                      //-my request-//
                      $my_request = mysqli_query($con,"SELECT * FROM `resco_add_client` WHERE status='1' AND `created_by`='$sessionid' ");
                      ///-approved-///
                      $apvl_list = mysqli_query($con,"SELECT * FROM `resco_add_client` WHERE status='1' AND  `apval_status` IN ('1') ");
                      ////-pending -////
                      
                      $total =  gettotal_pendingcount($con,'resco_add_client','apval_status','currentapprovalstage',$menuid,$_SESSION['ERP_SESS_ID'],'','','','subprj_id');
                      
                    ?>
                    <!---OD--->
                    <li class="active" data-interest="1">
                      <a href="#all" data-toggle="tab" onclick="get_client_list('all_request');">
                        <b>All <span class="badge" style="background: #31b0d5;margin-left: 5px;"><?= $all_raco_clnt->num_rows + $all_pro_ord->num_rows; ?></span></b>
                      </a>
                    </li>
                    <?php
                    /*if($total[0]>0)
                    {*/ 
                      ?>
                      <li data-interest="3">
                        <a href='#all' data-toggle='tab' onclick="get_client_list('my_pending');">
                          <b>My Pending <span class="badge" style="background: #31b0d5;margin-left: 5px;"><?=$total[0]; ?></span></b>
                        </a>
                      </li>
                      <?php 
                    //} 
                    ?>
                    <li data-interest="4">
                      <a href='#all' data-toggle='tab' onclick="get_client_list('my_request');">
                        <b>My Request <span class="badge" style="background: #31b0d5;margin-left: 5px;"><?=$my_request->num_rows;?></span></b>
                      </a>
                    </li>
                    <li data-interest="6">
                      <a href='#all' data-toggle='tab' onclick="get_client_list('approved');">
                        <b>Approved <span class="badge" style="background: #31b0d5;margin-left: 5px;"><?=$apvl_list->num_rows;?></span></b>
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
                              <th>Project</th>
                              <th>Sub-Project</th>
                              <th>Client</th>
                              <th>Address</th>
                              <th>GST IN</th>
                              <th>Cell</th>
                              <th>Mail</th>
                              <th>Status</th>
                              <th>Status Details</th>
                              <th>Details</th>
                            </tr>
                          </thead> 
                          <tbody>
                          </tbody>
                        </table>
                      </div><!-- /.table-responsive -->
                    </div>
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
