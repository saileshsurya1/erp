<?php 
  require_once('../../auth.php'); 
  require_once('../../config.php'); 
  $assetID = array("2","74","316","215","1","55","330","572");
date_default_timezone_set("Asia/Kolkata");   //India time (GMT+5:30)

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

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap-theme.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.10.6/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css" />
    <!-- Datatable CSS -->
    <link href="../../css/dataTables/dataTables.bootstrap.css" rel="stylesheet">
    <link href="../../css/dataTables/dataTables.responsive.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/fixedheader/3.3.2/css/fixedHeader.dataTables.min.css" rel="stylesheet">
     <!-- DataTables JavaScript -->
    <script src="../../js/dataTables/jquery.dataTables.min.js"></script>
    <script src="../../js/dataTables/dataTables.bootstrap.min.js"></script>
    <script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
    <script src="https://cdn.datatables.net/fixedheader/3.3.2/js/dataTables.fixedHeader.min.js"></script>
    <script>
      $(document).ready(function() {
        $('#excelbtn').click(function(){
          $("#listTable").table2excel({
              filename: "payment_term_excel",
              extend: 'csv'
          });
        });

        var table = $('#listTable').DataTable( {
          "lengthChange": false,
          "paging": false
        });
        new $.fn.dataTable.FixedHeader(table);
      });

      $(function() {
        var today = moment();
        var startOfPreviousMonth = today.subtract(1, 'month').startOf('month');
        var endOfPreviousMonth = today.endOf('month');
        $('#datetimepicker2').datetimepicker({
          viewMode: 'months',
          format: 'YYYY-MM',
          maxDate: endOfPreviousMonth
        });

        $('#datetimepicker2').on('dp.change', function(event) {
          var selectedDate = event.date.format('YYYY-MM');
          console.log(selectedDate);
          $.ajax ({
            url : "previous_due_payment_report.php",
            type : "POST",
            data : {selectedDate: selectedDate},
            success : function(response) {
              console.log(response);
              $("#previous_date").html(response);
              $(".hide_section").hide();
              var table = $('#previousList').DataTable( {
                "lengthChange": false,
                "paging": false
              });
            } 
          });
        });

        $('#datetimepicker2').on('keydown', function(event) {
            event.preventDefault();
        });
      });
    </script>
    <style>
      .btn-design {
        text-decoration:none;
        border: 1px solid #13706c;
      }
      .total {
        font-size: 18px;
        color: #c11616;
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
            <h4 class="page-header alert-success p-3 mb-2">Forth Coming Due Payment Report</h4>
          </div>
        </div>
        <div class="row">
          <div class='col-sm-3'>
            <div class="form-group">
              <div class='input-group date'>
                <label>Select Previous Date: </label><input type='text' class="form-control dd" id='datetimepicker2'/>
              </div>
            </div>
          </div>
          <div class='col-sm-2'>
            <div class="form-group">
              <div class='input-group date'>
                <label>From Date: </label><input type='date' class="form-control" id="from_date" name="from_date"/>
              </div>
            </div>
          </div>
          <div class='col-sm-2'>
            <div class="form-group">
              <div class='input-group date'>
                <label>To Date: </label><input type='date' class="form-control" id="to_date" name="to_date" onchange="myFunction();"/>
              </div>
            </div>
          </div>
          <div class='col-sm-3'>
            <a href="forth_coming_due_payment_report.php" type="button" class="btn btn-info mt-2"><span class="glyphicon glyphicon-refresh"><span></span></span></a>
            <button class="btn btn-primary btn-xs mt-2" id="excelbtn" style="margin-left:6%;"> Download Excel </button>
          </div>
        </div>
        <div id="previous_date"></div>
        <div id="date_wise_report"></div>
        <div class="hide_section">
          <?php
            $salary_query = mysqli_query($con, "SELECT SUM(total_ctc) as total FROM hr_employee_service_register WHERE addnl_lst_wrking_dt = '0000-00-00'");
            $salery_res = mysqli_fetch_object($salary_query);
            $salary_total = $salery_res->total * 3;
            $tender_total = 2500000 * 3;

            $loan_query = mysqli_query($con, "SELECT mst.orgid,mst.loanamnt,d.emi_amount,d.emi_startdate,d.emi_enddate,d.noofemi,d.emi_type,d.intrst_rate,d.tenure FROM fin_loan_master as mst LEFT JOIN fin_loan_emi_details as d on mst.reffno = d.flmreffno");
            while ($loan_res = mysqli_fetch_object($loan_query)) {
              $emimonth             = explode("-", $loan_res->emi_startdate);
              $fixedDateEveryMonth  = $emimonth[2];
              $start                = new DateTime(date('Y-m-') . $fixedDateEveryMonth);
              $totemi               = $loan_res->noofemi;
              $emitype              = $loan_res->emi_type;
              for($i=1; $i<=$totemi; $i++) {
                
                // loan date start
                if($i != 1) {
                  if($emitype=='monthly') {
                    $LoanDate = date('Y-m-d', strtotime( '+1 month', strtotime($LoanDate) ));
                  } else if($emitype=='quaterly') {
                    $LoanDate = date('Y-m-d', strtotime( '+3 month', strtotime($LoanDate) )); 
                  }
                } elseif ($i == 1) {
                  $LoanDate = $loan_res->emi_startdate;
                }

                // loandate end
                $outstanding = $latestoutstanding ='';

                // interest amount start
                if($i==1) {                       
                  $P = $loan_res->loanamnt;
                } else if ($i==2){
                  $P = $outstanding;
                } else {
                  $P = $latestoutstanding;
                }
                $T = $loan_res->tenure;;                    
                $R = $loan_res->intrst_rate;;
                $instrt = ($P*$R)/100;

                if($emitype=='monthly') {               
                  $mnthlyintrst = sprintf('%.2f', $instrt/12);
                }
                if($emitype=='quaterly') {
                  $mnthlyintrst = sprintf('%.2f', $instrt/4);
                }

                // principal amount start
                $principl = $loan_res->emi_amount - $mnthlyintrst;
                $prncplamnt = sprintf('%.2f', $principl);

                //total amount
                $totalprnclamnt = $mnthlyintrst + $prncplamnt;
                $total = sprintf('%.2f', $totalprnclamnt);

                $ffdate=date("Y-m-d", strtotime( date('Y-m-01')));
                $ffmonth=date("Y-m", strtotime( date('Y-m')));
                $ttdate=date("Y-m-t", strtotime($ffmonth));
                if(strtotime($LoanDate)>=strtotime($ffdate) && strtotime($LoanDate)<=strtotime($ttdate)) {
                  if(isset($newarray[$LoanDate])){
                    $newarray[$LoanDate]+=$total;
                  }
                  else $newarray[$LoanDate]=$total;
                }

                $ffdate=date("Y-m-d", strtotime( date('Y-m-01')." +1 months"));
                $ffmonth=date("Y-m", strtotime( date('Y-m')." +1 months"));
                $ttdate=date("Y-m-t", strtotime($ffmonth));
                if(strtotime($LoanDate)>=strtotime($ffdate) && strtotime($LoanDate)<=strtotime($ttdate)) {
                  if(isset($newarray[$LoanDate])) {
                    $newarray[$LoanDate]+=$total;
                  }
                  else $newarray[$LoanDate]=$total;
                }

                $ffdate=date("Y-m-d", strtotime( date('Y-m-01')." +2 months"));
                $ffmonth=date("Y-m", strtotime( date('Y-m')." +2 months"));
                $ttdate=date("Y-m-t", strtotime($ffmonth));
                if(strtotime($LoanDate)>=strtotime($ffdate) && strtotime($LoanDate)<=strtotime($ttdate)) {
                  if(isset($newarray[$LoanDate])) {
                    $newarray[$LoanDate]+=$total;
                  }
                  else $newarray[$LoanDate]=$total;
                }

                $nextmon = date('Y-m', strtotime('+1 months'));
                $monloan = date('Y-m', strtotime($LoanDate));
                if ($monloan == date("Y-m", strtotime( date('Y-m-01')))) {
                  if(isset($newmarray[$monloan])){
                    $newmarray[$monloan]+=$total;
                  }
                  else $newmarray[$monloan]=$total;
                }
                if ($monloan == date("Y-m", strtotime( date('Y-m-01')." +1 months"))) {
                  if(isset($newmarray[$monloan])){
                    $newmarray[$monloan]+=$total;
                  }
                  else $newmarray[$monloan]=$total;
                }
                if ($monloan == date("Y-m", strtotime( date('Y-m-01')." +2 months"))) {
                  if(isset($newmarray[$monloan])){
                    $newmarray[$monloan]+=$total;
                  }
                  else $newmarray[$monloan]=$total;
                }

                if($monloan >= date("Y-m", strtotime( date('Y-m-01'))) && $monloan <= date("Y-m", strtotime( date('Y-m-01')." +2 months"))) {
                  if(isset($newlnarray[$monloan])){
                    $newlnarray[$monloan]+=$total;
                  }
                  else $newlnarray[$monloan]=$total;
                }

                    
              }
            }

                //echo"<pre>";print_r($newlnarray);echo"</pre>";
          ?>
        
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="panel panel-default">
              <div class="panel-heading bg-info">

              </div>
              <div class="clerfix"></div>
              <div class="panel-body p-1">
                <div class="tab-content">
                  <div class="row"> 
                    <div class="col-md-2 p-0">

                    </div>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table table-bordered w-100 display nowrap">
                    <thead class="bg-dark"> 
                        <tr> 
                            <th>DUE DATE</th>
                            <th>LC</th>
                            <th>SUPPILER Comt/PDC</th>
                            <th>WORK</th>
                            <th>LOAN/EMI</th>
                            <th>TENDER FUND</th>
                            <th>SALARY</th>
                            <th>TOTAL</th>
                        </tr> 
                    </thead> 
                    <tbody>
                    <?php
                      for ($i = 0; $i <= 2; $i++) 
                      {
                        $months = date("Y-m", strtotime( date('Y-m-01')." +$i months"));
                        $ltrmonth = date("M", strtotime($months));
                        
                        $querylc = mysqli_query($con, "SELECT dtl.invcno, b.cday, dtl.invcdt, dtl.invcamnt, SUM(dtl.invcamnt) as totalamnt, DATE_ADD(dtl.invcdt, INTERVAL b.cday DAY) AS duedate
                        FROM fin_lcasgn_dtls AS dtl
                        LEFT JOIN fin_lcasgn AS b ON b.id = dtl.lcasgnid
                        WHERE dtl.rcrdstatus = '0'
                        GROUP BY dtl.invcdt"); 
                         
                      ?>
                        <tr>
                          <td><?php echo $ltrmonth ?></td>
                          <td>
                            <?php 
                              $totalc = 0;
                              while($reslc = mysqli_fetch_object($querylc)) {
                                $monlc = date('Y-m', strtotime($reslc->duedate));
                                $mon = date('Y-m', strtotime($months));
                                if ($monlc == $mon) {
                                    $totalc += $reslc->totalamnt;
                                }
                                
                                if($monlc == $mon) {
                                  if(isset($arraylcamnt[$monlc])) {
                                    $arraylcamnt[$monlc] += $reslc->totalamnt;
                                  }
                                  else $arraylcamnt[$monlc] = $reslc->totalamnt;
                                }
                              } 
                              echo number_format($totalc, 2);
                            ?>
                          </td>
                          <td></td>
                          <td></td>
                          <td>
                            <?php 
                              foreach($newmarray as $key => $row) {
                                if (date("M", strtotime($key)) == $ltrmonth) {
                                  echo number_format($row, 2);
                                }
                              } 
                            ?>
                          </td>
                          <td><?php echo number_format(2500000, 2); ?></td>
                          <td><?php echo number_format($salery_res->total, 2); ?></td>
                          <td></td>
                        </tr>
                        <?php } ?>
                      <tr>
                        <td><b style="color: red;font-weight: 800;">TOTAL</b></td>
                        <td>
                          <?php
                          if (isset($arraylcamnt)) {
                            foreach ($arraylcamnt as $row) {
                              echo number_format($row, 2);
                            }
                          } else {
                            echo '0.00';
                          } 
                          ?>
                        </td>
                        <td></td>
                        <td></td>
                        <td>
                          <?php
                            $data = 0;
                            foreach($newlnarray as $key => $totaloanamt) {
                              $data += $totaloanamt;  
                            }
                            echo number_format($data, 2);
                          ?>
                        </td>
                        <td><?php echo number_format($tender_total, 2); ?></td>
                        <td><?php echo number_format($salary_total, 2); ?></td>
                        <td></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="table-responsive">
                  <table class="table table-striped table-bordered table-hover width-100 table-responsive" id="listTable">
                    <thead class="bg-dark"> 
                        <tr> 
                            <th>DUE DATE</th>
                            <th>LC</th>
                            <th>SUPPILER Comt/PDC</th>
                            <th>WORK</th>
                            <th>LOAN/EMI</th>
                            <th>TENDER FUND</th>
                            <th>SALARY</th>
                            <th>TOTAL</th>
                        </tr> 
                    </thead> 
                    <tbody>
                        <?php 
                          $date=date("Y-m-d", strtotime( date('Y-m-01')));
                          $ffmonth=date("Y-m", strtotime( date('Y-m')." +2 months"));
                          $lastDayOfNextMonth=date("Y-m-t", strtotime($ffmonth));
                            for($date = $date; $date <= $lastDayOfNextMonth; $date = date('Y-m-d', strtotime($date . ' +1 day'))) {
                            $query = mysqli_query($con, "SELECT dtl.invcno, b.cday, dtl.invcdt, dtl.invcamnt, SUM(dtl.invcamnt) as totalamnt, DATE_ADD(dtl.invcdt, INTERVAL b.cday DAY) AS duedate
                            FROM fin_lcasgn_dtls AS dtl
                            LEFT JOIN fin_lcasgn AS b ON b.id = dtl.lcasgnid
                            WHERE dtl.rcrdstatus = '0'
                            GROUP BY dtl.invcdt");
                        ?>
                        <tr style="">
                          <td><?php echo $date; ?></td>
                          <td>
                            <?php
                              while ($res = mysqli_fetch_object($query)) {
                                if ($date == $res->duedate) {
                                  echo number_format($res->totalamnt, 2);
                                } else {
                                  continue;
                                }

                                $monlcdt = date('Y-m', strtotime($res->duedate));
                                $curlcdt = date('Y-m', strtotime($date));
                                if($curlcdt == $monlcdt) {
                                  if(isset($arraylc[$monlcdt])) {
                                    $arraylc[$monlcdt] += $res->totalamnt;
                                  }
                                    else $arraylc[$monlcdt] = $res->totalamnt;
                                }
                              }
                            ?>
                          </td>
                          <td></td>
                          <td></td>
                          <td>
                            <?php
                              foreach (array_keys($newarray) as $row) {
                                if ($date == $row) {
                                  echo number_format($newarray[$date], 2);
                                }
                              }
                            ?>
                          </td>
                          <td><?php echo (date('d', strtotime($date)) == "01") ? (number_format(2500000, 2)) : ''; ?></td>
                          <td><?php echo (date('d', strtotime($date)) == "01") ? (number_format($salery_res->total, 2)) : ''; ?></td>
                          <td></td>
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
      </div>
        <?php require_once('../../footer.php'); ?>
    </div>
    <script src="../../js/metisMenu.min.js"></script>
    <script src="../../js/startmin.js"></script>
    <script>
      function myFunction() {
        var fromDate    = $("#from_date").val();
        var toDate      = $("#to_date").val();
        var dataString  = 'fromDate=' + fromDate + '&toDate=' + toDate;
        $.ajax({
            type: "POST",
            url: "function.php",
            data: dataString,
            success: function(data) {
              $("#date_wise_report").html(data);
              $(".hide_section").hide();
            }
        });
      }
    </script>
  </body>
</html>
