<?php
 require_once('../../auth.php'); 
 require_once('../../config.php'); 
 $assetID = array("2","74","316","215","1","55","330","572");
date_default_timezone_set("Asia/Kolkata");   //India time (GMT+5:30)
$firstDate = date("Y-m-d", strtotime( date($_POST['fromDate'])));
$lastDate = date("Y-m-d", strtotime( date($_POST['toDate'])));

$salary_query = mysqli_query($con, "SELECT SUM(total_ctc) as total FROM hr_employee_service_register WHERE addnl_lst_wrking_dt = '0000-00-00' OR (addnl_lst_wrking_dt BETWEEN $firstDate AND $lastDate)");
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

                $ffdate=date("Y-m-d", strtotime( date($firstDate)));
                $ttdate=date("Y-m-d", strtotime( date($lastDate)));
                if(strtotime($LoanDate) >= strtotime($ffdate) && strtotime($LoanDate) <= strtotime($ttdate)) {
                  if(isset($newarray[$LoanDate])){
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
                      for ($i = 0; $i <= 2; $i++) {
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
                            <th>LC/</th>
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
                          $date=date("Y-m-d", strtotime( date($firstDate)));
                          $ffmonth=date("Y-m", strtotime( date($lastDate)));
                          $lastDayOfNextMonth=date("Y-m-d", strtotime($lastDate));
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

                                $monlcdt = date('Y-m-d', strtotime($res->duedate));
                                $curlcdt = date('Y-m-d', strtotime($date));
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