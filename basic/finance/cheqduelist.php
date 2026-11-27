<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: cheqduelist.php <self page name>
# About Page: Show cheque pending list , default list , completed list ,expire list.
        
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-08-20 <page creation date>

# Modification By: puja Verma
# Modification Date: 12-07-22

# Linked Page(s): NA
# Database Tables: chqissueentry

-->
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cheque Due : Suryam Group</title>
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
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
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
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

    <!--Choosen typing select style-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">

    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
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
        $('#dlrtbl,#dolrtbl,#dollartbl,#chqrchk,#chqecr').DataTable({
            dom: 'lBfrtip',
             pagingType: "simple_numbers",
             //scrollX: true,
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
      $(function(){
        $('#datepicker1, #datepicker2').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });


    function datsrch()
    {
      var org = $("#org").val();
      var fdt=$("#fdt").val();
      var tdt = $("#tdt").val();
      //alert(" org = "+org+" fdt = "+fdt+" tdt = "+tdt);    
      //window.location='cheqduelist.php';
      if(org!='' && fdt!='' && tdt!='' ){
        //alert("booooyuuu");
        window.location='cheqduelist.php?org='+org+'&fdt='+fdt+"&tdt="+tdt;
      }else if(org!='' && fdt=='' && tdt=='' ){
        //alert("brtyyuuu");
        window.location='cheqduelist.php?org='+org;
      }else if(org=='' && fdt!='' && tdt!=''){
        //alert("hju");
        window.location='cheqduelist.php?fdt='+fdt+'&tdt='+tdt;
      }else{
        //alert("bhu");
        window.location='cheqduelist.php';
      }
    }
    </script>
  </head>
  <body>
   <div id="wrapper">
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
     <?php require_once('../header.php'); // include Header Portion ?>
     <?php require_once('../menu.php'); // include Menu Portion ?>
    </nav>
    <div id="page-wrapper">
      <div class="row">
        <div class="col-lg-12">
          <h4 class="page-header">Cheque Due List</h4>
          <?php $sessionid=$_SESSION['ERP_SESS_ID']; ?>
          <?php
            //$sessionid=$_SESSION['ERP_SESS_ID'];
            // by default date-----*******{
            // $todaymonth=date('m');// current month.
            // $thisyear=date('Y'); //current year.
            // $lastdate=date("Y-m-t"); // LAST date of this month.
            // $firstdate="$thisyear-$todaymonth-01";  //FIRST date of this month.
            // $prdt=date("Y-m-d");

            // $whr_default = "";
            // $whr_pending = "";
            // $whr_other = "";
            // if(isset($_GET['org']) && $_GET['org']!='' ){
            //   $org = $_GET['org'];
            //   // echo "<br>$org<br>";
            //   $whr_default .= "  AND   x.`organisation` = '" . $org . "'";
            //   $whr_pending .= "  AND   x.`organisation` = '" . $org . "'";
            //   $whr_other .= "  AND   x.`organisation` = '" . $org . "'";
            // }
            // if(isset($_GET['fdt']) || isset($_GET['tdt'])){
            //   $fdt = $_GET['fdt'];
            //   $tdt = $_GET['tdt'];
            //   $whr_default .= " AND x.`validupto` <= '" . $tdt . "'";
            //   $whr_pending .= "  AND x.`validupto` < '" . $fdt ."'";
            //   $whr_other .= "  AND x.`chqenddate` >= '" . $fdt . "' AND x.`chqenddate` <= '" . $tdt . "'";
            // }
            //////////////////////////////////////////////////////////////////////// 
            // by default date-----*******
            $todaymonth=date('m');// current month.
            $thisyear=date('Y'); //current year.
            $lastdate=date("Y-m-t"); // LAST date of this month.
            $firstdate="$thisyear-$todaymonth-01";  //FIRST date of this month.
            $prdt=date("Y-m-d");

            $whr_default = "";
            $whr_other = "";
            $whr_complit="";
            if(isset($_GET['org']) && $_GET['org']!='' ){
              $org = $_GET['org'];
              $whr_default .= "  AND   x.`organisation` = '" . $org . "'";
              $whr_complit .= "  AND   x.`organisation` = '" . $org . "'";
              $whr_other .= "  AND   x.`organisation` = '" . $org . "'";
            }
            if(isset($_GET['fdt']) || isset($_GET['tdt'])){
              $fdt = $_GET['fdt'];
              $tdt = $_GET['tdt'];
              //$whr_default .= " AND x.`validupto` >= '" . $prdt . "' AND x.`validupto` BETWEEN '$fdt' AND '$tdt'";
              //$whr_complit .= " AND x.`validupto` BETWEEN '$fdt' AND '$tdt'";
              //$whr_other .= "  AND x.`chqenddate` >= '" . $fdt . "' AND x.`chqenddate` <= '" . $tdt . "'";
              $whr_default .= " AND x.`validupto` >= '" . $prdt . "' AND x.`validfrom` >= '" . $fdt . "' AND x.`validupto` <= '" . $tdt . "'";
              $whr_complit .= " AND x.`validfrom` >= '" . $fdt . "' AND x.`validupto` <= '" . $tdt . "'";
            }
            else{
              $whr_default .= " AND x.`validupto` >= '" . $prdt . "'";
            } ?>
        </div>
        <!-- /.col-lg-12 -->
      </div>
      <div class ="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="height: 70px;">
              <?php 
              $adtn="";
              $finhdid = array("13","8","216");    // Financial Dept Approval IDs
                          // Sambit = 328  Aurobinda sir=13  Jems sir=8 43=samarendra sangram sir
              if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {
                  $adtn=1;
                }
              ?>
              <div class="row">
                <div class="col-lg-12">
                  <div class="col-lg-3"></div>
                  <div class="col-lg-9">
                    <table>
                      <tr>
                        <form name='search' method='get'>
                          <td><h5>Search</h5></td> 
                          <td width="1%"></td>
                          <td>                        
                            <select name="org" id="org" class="form-control" onchange="datsrch()">
                            <?php
                            if(isset($_GET['org'])){
                              $orgisatn=$_GET['org'];
                              if($orgisatn!=''){
                                $orgnm=mysqli_query($con,"select * from prj_organisation where `status`='1' and id='$orgisatn'");
                                $orgdetl=mysqli_fetch_object($orgnm);
                              echo "<option value='".$orgdetl->id."'>".$orgdetl->organisation."</option>";
                              }
                               
                            } ?>
                            <option value="">---SELECT ORGANISATION---</option>
                            <?php
                            $sqll = mysqli_query($con,"select * from `prj_organisation` where status='1'") or die(mysqli_error($con));
                            while($rr = mysqli_fetch_object($sqll))
                            { 
                            $ids = $rr->id;
                            $organisation = $rr->organisation;
                            ?>
                            <option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option>
                            <?php } ?>
                            </select>
                          </td>
                          <td width="1%"></td>
                          <td><h5>From Date : </h5></td>
                          <td width="1%"></td>
                          <td>
                            <div class="input-group"  id='datepicker1'>
                              <input type="text" name="fdt" id="fdt" class="form-control" value="<?php if(isset($_GET['fdt']) || isset($_GET['tdt'])){ $fdt = $_GET['fdt'];  echo $fdt; } ?>" placeholder="From Date" autocomplete="off" required>
                              <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                          </td>
                          <td width="1%"></td>
                          <td><h5> Date To : </h5></td>
                          <td width="1%"></td>
                          <td>
                            <div class="input-group"  id='datepicker2'>
                              <input type="text" name="tdt" id="tdt" class="form-control" value="<?php if(isset($_GET['fdt']) || isset($_GET['tdt'])){ $tdt = $_GET['tdt']; echo $tdt; }?>" placeholder="To Date" autocomplete="off" required>
                              <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                          </td>
                          <td width="1%"></td>
                          <td>
                            <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success" onclick="datsrch();">
                          </td>
                        </form>
                        <?php 
                        if(isset($_GET['fdt']) || isset($_GET['tdt']) || isset($_GET['org'])){ ?>
                          <td style="text-align:center;" width="1%"></td>
                          <td align="center">
                            <button onclick="javascript:location.href='cheqduelist.php'" class="btn btn-primary">Refresh</button>
                          </td>
                        <?php 
                        } ?>
                      </tr>
                    </table>
                  </div>
                </div>
              </div>                
            </div>
            <div class="panel-body">
            <!--  -->
              <div class="panel tabbed-panel panel-primary">
                <div class="panel-heading clearfix">
                  <div style="margin-left:20px;">
                    <ul class="nav nav-tabs" style="font-weight: bold">
                      <li class="active"><a href="#duelist" data-toggle="tab">
                        <?php
                        $result=mysqli_query($con,"SELECT COUNT(x.`id`) as totl_due FROM `chqissueentry` x WHERE x.`chqtyp`<>'Security Deposit' AND x.`status`='1' AND x.`approvestatus`='1' ".$whr_default." AND NOT EXISTS (SELECT p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id=q.payent_id AND p.pay_approval_stat='2' AND q.chqno=x.id) ORDER BY x.`validupto` DESC ");
                        $total_results = mysqli_fetch_object($result); ?>
                        Due List(<?php echo $total_results->totl_due; ?>)</a>
                      </li>
                      <li><a href="#completed" data-toggle="tab">
                        <?php
                        $result=mysqli_query($con,"SELECT COUNT(x.`id`) as totl_complit,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x 
                          LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno 
                          LEFT JOIN fin_payment_entry p ON p.id=q.payent_id 
                          WHERE x.`chqtyp`<>'Security Deposit' AND x.`status`='1' AND x.`approvestatus`='1' AND p.pay_approval_stat='2' AND x.`recvdstatus`='2' ".$whr_complit." ORDER BY x.validupto DESC");
                        $total_results = mysqli_fetch_object($result); ?>
                        Completed Cheques (<?php echo $total_results->totl_complit; ?>)</a>
                      </li>
                      <li><a href="#tab-primary-4" data-toggle="tab">
                        <?php
                        $result=mysqli_query($con,"SELECT COUNT(x.`id`) as totl_cncl_retn FROM `chqissueentry` x WHERE x.`chqtyp`<>'Security Deposit' AND x.`status`='1' ".$whr_complit." AND ((x.approvestatus='2' || x.approvestatus='3') OR (x.approvestatus='1' AND x.validupto < '$prdt' AND x.id NOT IN(SELECT chqno FROM fin_payment_entry_chq))) ORDER BY x.validupto DESC");
                        $total_results = mysqli_fetch_object($result); ?>
                        Expire/Cancel/Returned Cheques(<?php echo $total_results->totl_cncl_retn; ?>)</a>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="panel-body">
                  <div class="tab-content">
                    <!--------Cheque Due List---------->
                    <div class="tab-pane fade in active" id="duelist">
                      <div>
                        <?php 
                        $result=mysqli_query($con,"SELECT sum(x.`amount`) as amnt FROM `chqissueentry` x WHERE x.`chqtyp`<>'Security Deposit' AND x.`status`='1' AND x.`approvestatus`='1' ".$whr_default." AND NOT EXISTS (SELECT p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id=q.payent_id AND p.pay_approval_stat='2' AND q.chqno=x.id) ORDER BY x.`validupto` DESC ");
                        $fch=mysqli_fetch_object($result);
                        $totlrslt = mysqli_num_rows($result);
                        if($fch->amnt!=''){
                          $amnt=$fch->amnt;
                        }else{
                          $amnt=0;
                        }
                        ?>
                        <h5>Total Amount = <span style="color:blue"><b><?php echo $amnt; ?></b></span></h5>
                      </div>
                      <div class="table-responsive">
                        <table id="dolrtbl" class="table table-striped table-hover table-bordered" width="100%">
                          <thead>
                            <tr> 
                              <th>Sl.No.</th>
                              <th>CHQ No.</th>
                              <th>Amount</th>
                              <th>valid from</th>
                              <th>valid upto</th>
                              <th>organisation</th>
                              <th>Issuing Bank</th>
                              <th>Department</th>
                              <th>Purpose</th>
                              <th>Party/Client</th>
                              <th>Cheque Status</th>
                              <th>Operations</th>
                            </tr> 
                          </thead>
                          <tbody>
                          <?php
                          $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,d.`organisation` as orgstn FROM `chqissueentry` x 
                            LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                            LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                            LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                            LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                            LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id`
                            LEFT JOIN prj_organisation d ON x.`organisation`=d.`id` 
                            WHERE x.`chqtyp`<>'Security Deposit' AND x.`status`='1' AND x.`approvestatus`='1' ".$whr_default." AND NOT EXISTS (SELECT p.`pay_approval_stat`, q.`payent_id`, q.`chqno` FROM `fin_payment_entry` p, `fin_payment_entry_chq` q WHERE p.id=q.payent_id AND p.pay_approval_stat='2' AND q.chqno=x.id) ORDER BY x.`validupto` DESC ");
                          $total_results = mysqli_num_rows($result);
                          $st=1;
                          while($fetch=mysqli_fetch_object($result))  
                          { $id=$fetch->id; ?>
                            <tr>
                              <td><?php  echo $st; ?></td>
                              <td><?php  echo $fetch->no_ofchq; ?></td>
                              <td><?php  echo $fetch->amount; ?></td>
                              <td><?php $validfrom=$fetch->validfrom; echo $fetch->validfrom; ?></td>
                              <td><?php $validupto=$fetch->validupto; echo $validupto; ?></td>
                              <td><?php echo $fetch->orgstn; ?></td>
                              <td><?php echo $fetch->bankname; ?></td>
                              <td><?php echo $fetch->dept_name; ?></td>
                              <td>
                                <?php 
                                  if($fetch->prps_rl_nm==0) {
                                  echo "OTHERS(SPECIFY DETAILS)";
                                  }else if($fetch->prps_rl_nm==2){  
                                  echo "Insurance";
                                  }else if($fetch->prps_rl_nm==3){  
                                  echo "Finance";          
                                  }else if($fetch->prps_rl_nm==4){  
                                  echo "New account Opening";
                                  }else if($fetch->prps_rl_nm==5){
                                  echo "For Unsecured Loan";
                                  }else if($fetch->prps_rl_nm==6){
                                  echo "DD";
                                  }else if($fetch->prps_rl_nm==7){
                                  echo "FD";
                                  }else if($fetch->prps_rl_nm==8){
                                  echo "Vendor";
                                  }else if($fetch->prps_rl_nm==9){
                                  echo "Transporter";
                                  }else if($fetch->prps_rl_nm==10){
                                  echo "Employee";
                                  }else if($fetch->prps_rl_nm==1){
                                  echo "SUPPLY";
                                  }
                                ?>   
                              </td>
                              <th>
                                <?php 
                                if($fetch->prps_typ==0){
                                  echo $fetch->party_other_nm;
                                }else{
                                  $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                  $res = mysqli_query($con, $sql);
                                  $fthsplr = mysqli_fetch_object($res);
                                  $suplrnm=$fthsplr->supplier_name;
                                  echo $suplrnm;
                                } ?>
                              </th>
                              <th> 
                                <?php 
                                if($prdt >= $validfrom){ echo "Due"; }
                                if($prdt < $validfrom){ echo "<span style='color:orange;'> Pending </span>"; } ?>
                              </th>
                              <td>
                                <a href="cheqdueview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                              </td>
                            </tr>
                          <?php $st++;
                          } ?>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <!-------------Cheque Complete---------------->
                    <div class="tab-pane fade" id="completed">
                      <div>
                        <?php 
                        $result=mysqli_query($con,"SELECT sum(x.`amount`) as amnt,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x 
                          LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno 
                          LEFT JOIN fin_payment_entry p ON p.id=q.payent_id 
                          WHERE x.`chqtyp`<>'Security Deposit' AND x.`status`='1' AND x.`approvestatus`='1' AND p.pay_approval_stat='2' AND x.`recvdstatus`='2' ".$whr_complit." ORDER BY x.validupto DESC");
                        $fch=mysqli_fetch_object($result);
                        $totlrslt = mysqli_num_rows($result);
                        if($fch->amnt!=''){
                          $amnt=$fch->amnt;
                        }else{
                          $amnt=0;
                        }
                        ?>
                        <h5>Total Amount = <span style="color:blue"><b><?php echo $amnt; ?></b></span></h5>
                      </div>
                      <div class="table-responsive">
                        <table id="dollartbl" class="table table-striped table-hover table-bordered" width="100%">
                          <thead>
                            <tr>
                              <th>Sl.No.</th>
                              <th>CHQ No.</th>
                              <th>Amount</th>
                              <th>valid from</th>
                              <th>valid upto</th>
                              <th>Completed Date</th>
                              <th>organisation</th>
                              <th>Issuing Bank</th>
                              <th>Department</th>
                              <th>Purpose</th>
                              <th>Party/Client</th>
                              <th>Cheque Status</th>
                              <th>Operations</th>
                            </tr>  
                          </thead>
                          <tbody>
                          <?php
                          $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,p.pay_approval_stat,p.sec_apprv_date,q.payent_id, q.chqno,d.`organisation` as orgstn FROM `chqissueentry` x 
                          LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno 
                          LEFT JOIN fin_payment_entry p ON p.id=q.payent_id 
                          LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id`
                          LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                          LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                          LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                          LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id`
                          LEFT JOIN prj_organisation d ON x.`organisation`=d.`id`  
                          WHERE x.`chqtyp`<>'Security Deposit' AND x.`status`='1' AND x.`approvestatus`='1' AND p.pay_approval_stat='2' AND x.`recvdstatus`='2' ".$whr_complit." ORDER BY x.validupto DESC");
                          $total_results = mysqli_num_rows($result); 
                          $st=1;
                          while($fetch=mysqli_fetch_object($result))  
                          { $id=$fetch->id; ?>
                            <tr>
                              <td><?php echo $st; ?></td>
                              <td><?php echo $fetch->no_ofchq; ?></td>
                              <td><?php echo $fetch->amount; ?></td>
                              <td><?php echo $fetch->validfrom; ?></td>
                              <td><?php echo $fetch->validupto; ?></td>
                              <td>
                                <?php
                                $sec_apprv_date = $fetch->sec_apprv_date; 
                                if($sec_apprv_date!="0000-00-00 00:00:00"){
                                  $phpdate = strtotime($sec_apprv_date);
                                  $complitdt = date('Y-m-d', $phpdate);
                                  echo $complitdt; }else{ echo "NA"; } ?>
                              </td>
                              <td><?php echo $fetch->orgstn; ?></td>
                              <td><?php echo $fetch->bankname; ?></td>
                              <td><?php echo $fetch->dept_name; ?></td>
                              <td>
                                <?php 
                                  if($fetch->prps_rl_nm==0) {
                                  echo "OTHERS(SPECIFY DETAILS)";
                                  }else if($fetch->prps_rl_nm==2){  
                                  echo "Insurance";
                                  }else if($fetch->prps_rl_nm==3){  
                                  echo "Finance";          
                                  }else if($fetch->prps_rl_nm==4){  
                                  echo "New account Opening";
                                  }else if($fetch->prps_rl_nm==5){
                                  echo "For Unsecured Loan";
                                  }else if($fetch->prps_rl_nm==6){
                                  echo "DD";
                                  }else if($fetch->prps_rl_nm==7){
                                  echo "FD";
                                  }else if($fetch->prps_rl_nm==8){
                                  echo "Vendor";
                                  }else if($fetch->prps_rl_nm==9){
                                  echo "Transporter";
                                  }else if($fetch->prps_rl_nm==10){
                                  echo "Employee";
                                  }else if($fetch->prps_rl_nm==1){
                                  echo "SUPPLY";
                                  }
                                ?>   
                              </td>
                              <th>
                                <?php 
                                if($fetch->prps_typ==0){
                                          echo $fetch->party_other_nm;
                                }else{
                                  $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                  $res = mysqli_query($con, $sql);
                                  $fthsplr = mysqli_fetch_object($res);
                                  $suplrnm=$fthsplr->supplier_name;
                                  echo $suplrnm;
                                } ?>
                              </th>
                              <th>
                                <?php 
                                if($fetch->approvestatus=='1' && $fetch->pay_approval_stat=='2'){ echo "<span style='color:green'>Completed</span>"; } ?>
                              </th>
                              <td>
                                <a href="cheqdueview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                              </td>
                            </tr>               
                          <?php $st++; 
                          }
                          // Error Message For Record Not Found.
                          ?>
                          </tbody>
                        </table>
                      </div>
                    </div>

                    <!---------Expire Cancel Return Cheque---------->
                    <div class="tab-pane fade" id="tab-primary-4">
                      <div>
                        <?php 
                        $result=mysqli_query($con,"SELECT sum(x.`amount`) as amnt FROM `chqissueentry` x WHERE x.`chqtyp`<>'Security Deposit' AND x.`status`='1' ".$whr_complit." AND ((x.approvestatus='2' || x.approvestatus='3') OR (x.approvestatus='1' AND x.validupto < '$prdt' AND x.id NOT IN(SELECT chqno FROM fin_payment_entry_chq))) ORDER BY x.validupto DESC");
                        $fch=mysqli_fetch_object($result);
                        $totlrslt = mysqli_num_rows($result);
                        if($fch->amnt!=''){
                          $amnt=$fch->amnt;
                        }else{
                          $amnt=0;
                        }
                        ?>
                        <h5>Total Amount = <span style="color:blue"><b><?php echo $amnt; ?></b></span></h5>
                      </div>
                      <div class="table-responsive">
                        <table id="chqecr" class="table table-striped table-hover table-bordered" width="100%">
                          <thead>
                            <tr> 
                              <th>Sl.No.</th>
                              <th>CHQ No.</th>
                              <th>Amount</th>
                              <th>valid from</th>
                              <th>valid upto</th>
                              <th>Expire/Cancel/Return Date</th>
                              <th>organisation</th>
                              <th>Issuing Bank</th>
                              <th>Department</th>
                              <th>Purpose</th>
                              <th>Party/Client</th>
                              <th>Cheque Status</th>
                              <th>Operations</th>
                            </tr> 
                          </thead>
                          <tbody>
                          <?php 
                          $result = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`, d.`organisation` as orgstn FROM `chqissueentry` x
                            LEFT JOIN `chq_rqentry` y ON x.`reqno`=y.`id`
                            LEFT JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                            LEFT JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                            LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` 
                            LEFT JOIN `chq_bkno_list` c ON x.`chqno`=c.`id`
                            LEFT JOIN prj_organisation d ON x.`organisation`=d.`id` 
                            WHERE x.`chqtyp`<>'Security Deposit' AND x.`status`='1' ".$whr_complit." AND ((x.approvestatus='2' || x.approvestatus='3') OR (x.approvestatus='1' AND x.validupto < '$prdt' AND x.id NOT IN(SELECT chqno FROM fin_payment_entry_chq))) ORDER BY x.validupto DESC");

                          $total_results = mysqli_num_rows($result);
                          $st=1;
                          while($fetch=mysqli_fetch_object($result))  
                          { $id=$fetch->id; ?>
                            <tr>
                              <td><?php  echo $st; ?></td>
                              <td><?php  echo $fetch->no_ofchq; ?></td>
                              <td><?php  echo $fetch->amount; ?></td>
                              <td><?php  echo $fetch->validfrom; ?></td>
                              <td><?php  $validupto = $fetch->validupto; echo $validupto; ?></td>
                              <td>
                                <?php 
                                if($fetch->chqenddate!=''){
                                  echo $fetch->chqenddate;
                                }else{
                                  $expirdt = date('Y-m-d', strtotime('+1 day', strtotime($validupto)));
                                  echo $expirdt;
                                } ?>
                              </td>
                              <td><?php echo $fetch->orgstn; ?></td>
                              <td><?php echo $fetch->bankname; ?></td>
                              <td><?php echo $fetch->dept_name; ?></td>
                              <td>
                                <?php 
                                if($fetch->prps_rl_nm==0) {
                                echo "OTHERS(SPECIFY DETAILS)";
                                }else if($fetch->prps_rl_nm==2){  
                                echo "Insurance";
                                }else if($fetch->prps_rl_nm==3){  
                                echo "Finance";
                                }else if($fetch->prps_rl_nm==4){
                                echo "New account Opening";
                                }else if($fetch->prps_rl_nm==5){
                                echo "For Unsecured Loan";
                                }else if($fetch->prps_rl_nm==6){
                                echo "DD";
                                }else if($fetch->prps_rl_nm==7){
                                echo "FD";
                                }else if($fetch->prps_rl_nm==8){
                                echo "Vendor";
                                }else if($fetch->prps_rl_nm==9){
                                echo "Transporter";
                                }else if($fetch->prps_rl_nm==10){
                                echo "Employee";
                                }else if($fetch->prps_rl_nm==1){
                                echo "SUPPLY";
                                } ?>   
                              </td>
                              <th>
                                  <?php if($fetch->prps_typ==0){
                                          echo $fetch->party_other_nm;
                              }else{
                                $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                $res = mysqli_query($con, $sql);
                                $fthsplr = mysqli_fetch_object($res);
                                $suplrnm=$fthsplr->supplier_name;
                                echo $suplrnm;
                              } ?>
                              </th>
                              <th>
                                <?php   
                                  if($fetch->approvestatus=='1' && $fetch->validupto < $prdt){ echo "<span style='color:red'> Expired </span>"; } 
                                  if($fetch->approvestatus=='2'){ echo "<span style='color:red'> Cancelled </span>"; } 
                                  if($fetch->approvestatus=='3'){ echo "<span style='color:red'> Returned </span>"; } ?>
                              </th>
                              <td>
                                <a href="cheqdueview.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                              </td>
                            </tr>
                          <?php $st++;
                          } ?>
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
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../footer.php'); ?>
    </div>

    </script>
    <script type="text/javascript">
    $(function(){    
    $("#org").chosen();
    });
    </script>
    <!-- /#wrapper -->
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->   
    <script src="../js/startmin.js"></script>
  </body>
</html>