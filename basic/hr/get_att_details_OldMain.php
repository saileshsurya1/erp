<?php require_once "../auth.php";
include "../config.php";
include "attendance_function.php";
/*======================================================================================
# Module Name: HR Module
# Page Name: get_att_details.php
# About Page: This page is used for get attendance Report of all employee.
# Creation By: Sradha Suman Behera
# Creation Date: 23-05-2023
# Modification By: 
# Modification Date: 
# Linked Page(s): 
======================================================================================*/
?>
<?php
$d = cal_days_in_month(CAL_GREGORIAN, $_POST["month"], $_POST["year"]);
$yr = $_POST["year"];
$mnth = $_POST["month"];
$montharray = [$yr, $mnth];
$yrmonth = implode("-", $montharray);
$mnthnm = date("F", strtotime($yrmonth));
$msdt = date("Y-m-01", strtotime($yrmonth));
$mldt = date("Y-m-t", strtotime($yrmonth));
?>
<style>
    .table-responsive {
      overflow: scroll;
      height: 40em;
    }
.table-responsive th {
      position: sticky;
      top: 0;
      white-space: nowrap;
    }
    thead tr th {
       background-color:#a2fc8b;
       padding: 10px 40px;
       z-index: 10;
     }
      thead tr:first-child th {
       background-color:#ed7b88;       
     }
     .table-responsive td {      
       white-space: nowrap;
    }
.table-responsive .stickones th{  
   position: sticky;
   top: 0px;
   z-index: 10;
}
 .notfound{
            display: none;
          }
  <?php if (in_array($_SESSION["ERP_SESS_ID"], ["43"]))
{ ?>
                          .table-responsive .stickones th{  
  
   top: 30px;
 }<?php
} ?>
</style>
<script>
         $(document).ready(function() { 
          // startclock ();
           $('.tbl').DataTable();
         })
      </script>
      
<div class="container-fluid">
                <!-- Body Starts Here -->
                <div class="row">
                     <div class="col-lg-4"></div>
                     <div class="col-lg-4">
                       <h6><strong>Monthly All Employee's Attendance List (<?php echo $mnthnm; ?>)</strong></h6>
                
                     </div>
                     <form method="post" action="all_download_csv_report.php"><input type="hidden" name="org" value="<?php echo $_POST["orgntn"]; ?>" />
                                    <input type="hidden" name="loc" value="<?php echo $_POST["loc"]; ?>" />
                                    <input type="hidden" name="month" value="<?php echo $_POST["month"]; ?>" />
                                    <input type="hidden" name="year" value="<?php echo $_POST["year"]; ?>" />
                                    <div class="col-lg-4 text-right"><h5><input type="submit" class="btn btn-primary" style="font-weight:600" value="Download CSV" /></h5></div>
                    </form>
                </div>
                <div class="row">
                        <div class="panel panel-default">
                                               
                            <!-- /.panel-heading --> 
                            <script>
                              function printlist(divname){
        
                                 var divToPrint=document.getElementById(divname);
                                 var newWin=window.open('','Print-Window');
                                 newWin.document.open();
                                 newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td colspan="3" align="center"><strong>Month: <?php echo $currmont; ?></strong></td></tr><tr><td align="center"><strong>Total Working Days: <?php echo $d; ?></strong></td><td align="center"><strong>Total Employee Processed: <?php echo $process; ?></strong></td><td align="center"><strong>Total Employee Pending: <?php echo $emp_count; ?></strong></td></tr></table>'+divToPrint.innerHTML+'</body></html>');
                                 newWin.document.close();
                                 setTimeout(function(){newWin.close();},10);
                                 }
                            </script>        
                            
                            <?php
                               $basicdtls = ["SL. NO", "EMPLOYEE NAME", "EMP ID", "ORGANISATION", "LOCATION", "DEPARTMENT", ];
                                 for ($i = 1;$i <= $d;$i++)
                                   {
    $monthdays[] = "DAY " . $i;
}
                               $attdtls = ["PRESENT", "ABSENT", "OFF DAYS", "OD", "TOTAL", "FL", "HL", "AP", "AB", "LV BALANCE", "LA", "AO", "LD", "LCB", "PRESENT DAYS", ];
                               $tharray = array_merge($basicdtls, $monthdays, $attdtls);
                               $count= sizeof($tharray);
                              ?>
                            <div class="panel-body" id="empsalprocessdiv" style="padding:0;">
                                
                                <div class="table-responsive">
                                    
                                     <table class="table table-striped table-bordered table-hover tbl" style='padding:5px;'>                        
                                         <thead>               
                                           <tr class="stickones"style="background-color:#a2fc8b;"> 
                                               <?php foreach ($tharray as $value)
                                                 {
    echo '<th scope="col"><strong>' . $value . "</strong></th>";
} ?>                                                  
                                            </tr>
                                          </thead>
                                          <tbody>
                                           <?php
                                            $whr = '';
                                            $whr1 = '';
                                            $whr2 = '';
                                            $whr3 = '';
                                            $whr4 = '';
                                      
                                      if (isset($_POST["orgntn"]))
                                        {
                                          $orgntn = $_POST["orgntn"];
                                            if ($orgntn != "" && $orgntn != 0)
                                              {
                                                $whr .= "y.`org_nm` = ".$orgntn;
                                              }else{ $whr = '1=1'; }
                                        }else{ $whr = '1=1'; }
                                      if (isset($_POST["emptype"]))
                                        {
                                          $loct = $_POST["emptype"];
                                            if ($loct != "")
                                              {
                                                $whr1 .= "x.`loc_type` = '" . $loct . "'";
                                              }else{ $whr1 = '1=1'; }
                                         }else{ $whr1 = '1=1'; }
                                      if (isset($_POST["emp"]))
                                         {
                                           $emp = $_POST["emp"];
                                            if ($emp != "")
                                              {
                                             $whr2.="m.`fullname` LIKE '%$emp%' ";
        
                                              }
                                         }else{ $whr2 = '1=1'; }
                                      if (isset($_POST["ofcid"]))
                                         {
                                           $lid = $_POST["ofcid"];
                                           
                                            if ($lid != "")
                                              {
                                             $whr3 .= "x.`loc_id` = " . $lid;
        
                                              }else{ $whr3 = '1=1'; }
                                         }else{ $whr3 = '1=1'; }
                                      if (isset($_POST["deptid"]))
                                         {
                                           $dep = $_POST["deptid"];
                                          
                                            if ($dep != "")
                                              {
                                             $whr4 .= "x.`dept` = " . $dep;
        
                                              }else{ $whr4 = '1=1'; }
                                         }else{ $whr4 = '1=1'; }
                                      
                                      
                                    $sql_fetchemp = mysqli_query($con, "SELECT x.`mstr_emp_id`, x.`srvc_reg_id`,x.`loc_id`, x.`loc_type`, y.`employee_id`,z.`lname`,k.`dept_name`,l.`organisation`, m.`fullname` FROM `hr_attendance_mstr` x, `hr_employee_service_register` y, `hr_location` z, `hr_department` k, `prj_organisation` l, `mstr_emp` m WHERE x.`srvc_reg_id` = y.`id` AND x.`loc_id`= z.`id` AND x.`dept` = k.`id` AND y.`org_nm` = l.`id` AND x.`mstr_emp_id`=m.id AND x.`pdate` BETWEEN '$msdt' AND '$mldt' AND ($whr) AND ($whr1) AND ($whr2) AND ($whr3) AND ($whr4) GROUP BY x.`mstr_emp_id` ORDER BY m.fullname");
                                            
                                       $i = 1;
                                            while ($fetchm = mysqli_fetch_object($sql_fetchemp))
                                              { ?>
                                                                 
                                                    <tr>
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetchm->fullname; ?></td>
                                                        <td><?php echo $fetchm->employee_id; ?></td>
                                                        <td><?php echo $fetchm->organisation; ?></td>
                                                        <td><?php echo $fetchm->lname; ?></td>
                                                        <td><?php echo $fetchm->dept_name; ?></td>
                                                         <?php
    for ($j = 1;$j <= $d;$j++)
    {
        $newDate = $yr . "-" . $mnth . "-" . $j;
        $status = attStatus($con, $newDate, $yr, $fetchm->loc_id,$fetchm->loc_type, $fetchm->mstr_emp_id);
        $status == "P" ? "one" : ($status == "A" ? "two" : ($status == "s" ? "three" : ($status == "H" ? "four" : ($status == "AHD" ? "four" : ($status == "OD" ? "four" : ($status == "ON OD" ? "four" : ($status == "OFF OD" ? "four" : ($status == "FL" ? "four" : ($status == "HL" ? "four" : ($status == "H" ? "four" : ($status == "HD" ? "four" : ($status == "FHD" ? "four" : ($status == "SHD" ? "four" : "false")))))))))))));
        //else
        echo '<td style="background-color:#D7DBDD ">' . $status['status'][1] . "</td>";

        //-------Sanjay 17-11-2023
        // echo "<pre>";
        // print_r($status);
        // echo "</pre>";
        //-------Sanjay 17-11-2023
    }
    $present = [];
    $present = attendanceComponents($con, $msdt, $mldt, $fetchm->mstr_emp_id, $yr);

    //-------Sanjay 18-11-2023
    // echo "<pre>";
    // print_r($present);
    // echo "</pre>";
    //-------Sanjay 18-11-2023

?>
                                                        <td><?php echo $ttlpresent = $present[0]; ?></td>
                                                        <td><?php echo $ttlabsent = $present[1]; ?></td>
                                                        <td><?php echo $offday = $present[2]; ?></td>
                                                        <td><?php echo $od = $present[3]; ?></td>
                                                        <td><?php if ($offday > 0 && ($ttlpresent > 0 || $present[4] == $od || ($present[4] != $od && $od > 2)))
    {
        //---------Here we calculate total in report phase by adding total present,total absent and total off days.
        $totalrpt = $ttlpresent + $ttlabsent + $offday + $od;
        echo $totalrpt;
    }
    else
    {
        echo $totalrpt = 0;
    } ?></td>
                                                        <td><?php
    $ftchflrw = TotalFullLeave($con, $fetchm->mstr_emp_id, $msdt, $mldt);
    if ($ftchflrw > 0)
    {
        echo $fl = $ftchflrw * 1;
    }
    else
    {
        echo $fl = 0;
    }
?></td>
                                                        <td><?php
    $ftchhlrw = TotalHalfLeave($con, $fetchm->mstr_emp_id, $msdt, $mldt);
    if ($ftchhlrw > 0)
    {
        echo $hl = $ftchhlrw * 0.5;
    }
    else
    {
        echo $hl = 0;
    }
?></td>
                                                        <td><?php echo $ap = $ttlpresent + $offday + $od - $hl; ?></td>
                                                        <td><?php echo $ab = $totalrpt - $ap; ?></td>
                                                        <td><?php
    $latecome = Totallatecome($con, $fetchm->loc_id, $fetchm->mstr_emp_id, $msdt, $mldt, $yr);
    $earlygo = Totalearlygo($con, $fetchm->loc_id, $fetchm->mstr_emp_id, $msdt, $mldt, $yr);
    if ($latecome[6] - 1 < 0)
    {
        $lc = 0;
    }
    else
    {
        $lc = $latecome[6] - 1;
    }
    if ($earlygo[6] - 1 < 0)
    {
        $rrlygo = 0;
    }
    else
    {
        $rrlygo = $earlygo[6] - 1;
    }
    $ldc = $lc + $rrlygo;
    if ($ldc > 0)
    {
        $ld = $ldc * 0.5;
    }
    else
    {
        $ld = 0;
    } //Fetching ao if present in draft..
    $unique_id = $fetchm->loc_id . "-" . $fetchm->loc_type . "-" . $yr . "-" . $mnth;
    $ftchdrftao = mysqli_query($con, "SELECT `ao` FROM `hr_attendance_draftsave` WHERE `unique_id`='$unique_id' AND `emp_id`='$fetchm->mstr_emp_id'");
    $ftchdrftaorw = mysqli_num_rows($ftchdrftao);
    $ftchdrftaors = mysqli_fetch_object($ftchdrftao);
    if ($ftchdrftaorw > 0)
    {
        $ao = $ftchdrftaors->ao;
    }
    else
    {
        $ao = 0;
    } //Fetching ao if present in draft endssss.. //$srvc_reg = $ftchloc_tprs->srvc_reg_id;
    //Fetch joining date...
    $ftchjoindt = mysqli_query($con, "SELECT `date_of_joining` FROM `hr_employee_service_register` WHERE `id`='$fetchm->srvc_reg_id'");
    $doj = mysqli_fetch_object($ftchjoindt);
    $a = date("Y-m-d", strtotime($doj->date_of_joining . "+90 days")); //echo '<td class="ladjustmentc'.$sl.'">'.$srvc_reg.'-'.$mstr_id.'-'.$msdt.'-'.$mldt.'-'.$a.'</td>';
    $lvbldata = lvdetails($con, $fetchm->srvc_reg_id, $fetchm->mstr_emp_id, $msdt, $mldt, $a, $fl, $hl);
    //actual leave balance...
    if ($lvbldata[0] > 0)
    {
        $lvblncactal = $lvbldata[0];
    }
    else
    {
        $lvblncactal = 0;
    }
    $leavedatarw = $lvbldata[0]; //Condition for leave start date.....
    if (($a >= $msdt && $a < $mldt) || ($a > $msdt && $a <= $mldt))
    {
        $lvopblf = $lvblncactal + $ao - $ld;
        if ($lvopblf < 0)
        {
            $lvopbl = 0; //This value should deduct from present days.
            $pdmns = $lvopblf;
        }
        else
        {
            $lvopbl = $lvopblf;
            $pdmns = 0;
        }
        //Leave adjust in fst half....
        $lvadjustfsthlf = $lvopbl - $lvbldata[1]; ///.....................................
        if ($lvadjustfsthlf == 0)
        {
            $restcl = 0;
            $lvadjustfsthlf = $lvbldata[1];
            $lvnotadjust = 0;
        }
        elseif ($lvadjustfsthlf > 0)
        {
            $restcl = $lvadjustfsthlf;
            $lvadjustfsthlf = $lvbldata[1];
            $lvnotadjust = 0;
        }
        elseif ($lvadjustfsthlf < 0)
        {
            $restcl = 0;
            $lvadjustfsthlf = $lvbldata[1] + $lvadjustfsthlf;
            $lvnotadjust = $lvbldata[1] - $lvadjustfsthlf;
        } //Leave balance on leave start date..
        $lvblonlvsdt = $restcl + $lvbldata[3] + $lvbldata[2];
        $lb = $lvblonlvsdt; //Month closing report for lvbl...
        $lvcbrpt = $lvblonlvsdt - $lvbldata[4];
        //Leave closing.......
        if ($lvcbrpt > 0)
        {
            $lvclbl = $lvcbrpt;
        }
        else
        {
            $lvclbl = 0;
        }
        //Opening balance....
        if ($lvblonlvsdt > 0)
        {
            $lvbl = $lvblonlvsdt;
        }
        else
        {
            $lvbl = 0;
        }
        //Leave adjust.......
        $lvadjust = $lvadjustfsthlf + $lvbldata[4];
    }
    else
    {
        $lvopblf = $lvblncactal + $ao - $ld;
        if ($lvopblf < 0)
        {
            $lb = 0; //This value should deduct from present days.
            $pdmns = $lvopblf;
        }
        else
        {
            $lb = $lvopblf;
            $pdmns = 0;
        }
        //Leave Adjustment...
        $lacount = $fl + $hl;
        if ($lacount < $lb)
        {
            $lvadjust = $lacount;
        }
        else
        {
            $lvadjust = $lb;
        } //Leave Closing Balance..........
        $lvcbrpt = $lb - $lvadjust;
        if ($lvcbrpt > 0)
        {
            $lvclbl = $lvcbrpt;
        }
        else
        {
            $lvclbl = 0;
        }
    }
    echo $lvbldata[0];
?></td>
                                                        <td><?php echo $lvadjust; ?></td>
                                                        <td><?php echo $ao; ?></td>
                                                        <td><?php echo $ld; ?></td>
                                                        <td><?php
    $lvcb = $lb - $lvadjust;
    echo $lvcb;
?></td>
                                                        <td><?php if ($pdmns < 0)
    {
        echo $pd = $ap + $lvadjust + $pdmns;
    }
    else
    {
        echo $pd = $ap + $lvadjust;
    } ?></td>
                                                     </tr>
                                                  <?php $i++;
}
                                         
                                         ?>
                                               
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
