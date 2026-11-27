<?php 
 //error_reporting(0);
 require_once('../auth.php');
 require_once('../config.php');
 require_once("../tender/mpdf/mpdf.php");
 include "fin_loan/clsLoan.php";
 $objLoan = new clsLoan($con);
 include "dbFunctions.php";
 $db = new Dbfunctions($con);
 ?>
<?php

 $mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 '',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    FD Register Report
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();       
?>

<html lang="en">

    <head>

</head>
<!-- <body onload="window.print();"> -->
    <body>
    <div class="panel-body">

         <div class="table-responsive">
        <?php 
         $srch_org_id = $_GET['srch_org_id'];
         $date1 = date("Y-m-d", strtotime($_GET['date1']));
         $date2 = date("Y-m-d", strtotime($_GET['date2']));
         //echo $srch_org_id;exit;
         $organisation2=$db->shownamefromidAlt("organisation","prj_organisation","id=$srch_org_id");
         ?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php if(isset($_GET['srch_org_id'])&&$_GET['date1']==""&&$_GET['date2']=="" )
         {echo "Displaying Data Of : ($organisation2)";} 
        else if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['srch_org_id']=="" ) 
        {
          echo "Displaying From Date : ($date1) To Date : ($date2) ";
        }
        else if(isset($_GET['srch_org_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
          echo "Displaying Data Of : ($organisation2) From Date :($date1) To :($date2)";
        }else{
          echo "No data to show";
        }
        ?></h4>
     
         <table class="table table-striped table-bordered" id="tm_table">
                        <thead>
                        <tr> 
                                    <th>#</th>
                                    <th>Organisation</th>
                                    <th>Bank Name</th>
                                    <th>Bank Ac Number</th>
                                    <th>FD Number</th>
                                    <th>FD Amount</th>
                                    <th>State</th>
                                    <th>Line(Y/N)</th>
                                    <th>Line Issued In Fav. Of</th>
                                    <th>FD Date</th>
                                    <th>Expiry/Renewal Date </th>
                                    <th>Rate of Interest</th>
                                    <th>Tenure(days)</th>
                                    <th>Raised By</th>
                                    <th>Status</th>
                            </tr> 
                      </thead>
                      <tbody>
                          <?php
                  $tdatel= date('Y-m-d');
                  $status = $_GET['status'];
                  $srch_org_id = $_GET['srch_org_id'];
                  $state_id = $_GET['state_id'];
                  //echo $srch_org_id;exit;
                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                  $date2 = date("Y-m-d", strtotime($_GET['date2']));    
                  $edt = date('Y-m-d');
                  $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));

                  if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                    //echo "hii";exit;
                    $date1=$_GET['date1'];
                    $date2=$_GET['date2'];
                  }else{
                    $date1=$bf1year;
                    $date2=$edt;	
                  }
                  $dtstmt="AND DATE(x.fd_date) BETWEEN '$date1' AND '$date2'";

                  if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
                    $srch_org_id=$_GET['srch_org_id'];
                    $orgstmt=" x.orgnist=".$srch_org_id."";
                  }else $orgstmt="1=1";
                  
                  if(isset($_GET['state_id']) && $_GET['state_id']!=''){
                    $state_id=$_GET['state_id'];
                    $statesrch="AND B.state=".$state_id."";
                  }else $statesrch="AND 1=1";

                      
                      $query = mysqli_query($con, "SELECT x.*,Org.organisation,D.sname,C.isuedto FROM `fin_fddtls` x 
                      LEFT JOIN prj_organisation Org ON x.orgnist = Org.id
                      LEFT JOIN fin_fd_useddetail B ON x.id = B.fd_id
                      LEFT JOIN prj_state D ON B.state = D.id
                      LEFT JOIN fin_bgdtls C ON B.security_no = C.bgdoc_no
                      WHERE $orgstmt $statesrch $dtstmt
                      ORDER BY x.`id` DESC");

                        $i=1;
                        while($fetch=mysqli_fetch_object($query))
                          {
                            $date1=date_create(date("Y-m-d"));
                            $date2=date_create($fetch->fdexpr_date);
                            $diff=date_diff($date1,$date2);
                            $expirediff=$diff->format("%R%a");
                            $finstatus=$fetch->status;

                            //echo $expirediff;exit;
                            
                            if(isset($_GET['status']) && $_GET['status']== "Live" ) { 
                              if($expirediff >= 0 && $fetch->status != 7 && $fetch->status != 6 && $fetch->status != 5){
                                ?>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php  echo $fetch->organisation; ?></td>
                                    <td><?php  echo $fetch->fd_banknm; ?></td>
                                    <td><?php  echo $fetch->accntno; ?></td>
                                    <td><?php  echo $fetch->fd_no; ?></td>
                                    <td><?php  echo $fetch->fd_amt; ?></td>
                                    <td><?php  echo $fetch->sname; ?></td>
                                    <td><?php  echo $fetch->fd_lien; ?></td>
                                    <td><?php  echo $fetch->isuedto; ?></td>
                                    <td><?php  echo $fetch->fd_date; ?></td>
                                    <td><?php  echo $fetch->fdexpr_date; ?></td>
                                    <td><?php  echo $fetch->fb_rateint; ?></td>
                                    <td><?php  echo $fetch->fd_days; ?></td>
                                    <td>
                                    <?php 
                                        $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                        $fetchemp = mysqli_fetch_object($sqlrby);
                                        echo $fetchemp->fullname;
                                        ?>
                                    </td>
                                    <td>
                                    <?php echo "<span style='color:green;'><b>Live</b></span>"; ?>
                                  <?php
                                  // if($finstatus == 0){
                                  //   echo "<span style='color:red;'><b>Inactive</b></span>";
                                  // }
                                  // if($finstatus == 1){
                                  //   echo "<span style='color:green;'><b>1st Approve</b></span>";
                                  // }
                                  // if($finstatus == 2){
                                  //   echo "<span style='color:green;'><b>2nd Approve</b></span>";
                                  // }
                                  // if($finstatus == 3){
                                  //   echo "<span style='color:green;'><b>Used</b></span>";
                                  // }
                                  // if($finstatus == 4){
                                  //   echo "<span style='color:green;'><b>Return</b></span>";
                                  // }
                                  // if($finstatus == 5){
                                  //   echo "<span style='color:red;'><b>Enchashed</b></span>";
                                  // }
                                  // if($finstatus == 6){
                                  //   echo "<span style='color:red;'><b>1st Cancel</b></span>";
                                  // }
                                  // if($finstatus == 7){
                                  //   echo "<span style='color:red;'><b>2nd Cancel</b></span>";
                                  // }
                                  // if($finstatus == 8){
                                  //   echo "<span style='color:green;'><b>Recheck</b></span>";
                                  // }
                                  // if($finstatus == 9){
                                  //   echo "<span style='color:green;'><b>2nd Recheck</b></span>";
                                  // }
                                  // if($finstatus == 10){
                                  //   echo "<span style='color:green;'><b>Live</b></span>";
                                  // }
                                  ?>       
                                  </td>
                                  </tr>
                                <?php $i++;
                              }
                            }
                            
                            if(isset($_GET['status']) && $_GET['status']== "Expired" ) { 
                              if($expirediff < 0 && $fetch->status != 7 && $fetch->status != 6 && $fetch->status != 5){
                                ?>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php  echo $fetch->organisation; ?></td>
                                    <td><?php  echo $fetch->fd_banknm; ?></td>
                                    <td><?php  echo $fetch->accntno; ?></td>
                                    <td><?php  echo $fetch->fd_no; ?></td>
                                    <td><?php  echo $fetch->fd_amt; ?></td>
                                    <td><?php  echo $fetch->sname; ?></td>
                                    <td><?php  echo $fetch->fd_lien; ?></td>
                                    <td><?php  echo $fetch->isuedto; ?></td>
                                    <td><?php  echo $fetch->fd_date; ?></td>
                                    <td><?php  echo $fetch->fdexpr_date; ?></td>
                                    <td><?php  echo $fetch->fb_rateint; ?></td>
                                    <td><?php  echo $fetch->fd_days; ?></td>
                                    <td>
                                  <?php echo "<span style='color:red;'><b>Expired</b></span>"; ?>
                                  <?php
                                  // if($finstatus == 0){
                                  //   echo "<span style='color:red;'><b>Inactive</b></span>";
                                  // }
                                  // if($finstatus == 1){
                                  //   echo "<span style='color:green;'><b>1st Approve</b></span>";
                                  // }
                                  // if($finstatus == 2){
                                  //   echo "<span style='color:green;'><b>2nd Approve</b></span>";
                                  // }
                                  // if($finstatus == 3){
                                  //   echo "<span style='color:green;'><b>Used</b></span>";
                                  // }
                                  // if($finstatus == 4){
                                  //   echo "<span style='color:green;'><b>Return</b></span>";
                                  // }
                                  // if($finstatus == 5){
                                  //   echo "<span style='color:red;'><b>Enchashed</b></span>";
                                  // }
                                  // if($finstatus == 6){
                                  //   echo "<span style='color:red;'><b>1st Cancel</b></span>";
                                  // }
                                  // if($finstatus == 7){
                                  //   echo "<span style='color:red;'><b>2nd Cancel</b></span>";
                                  // }
                                  // if($finstatus == 8){
                                  //   echo "<span style='color:green;'><b>Recheck</b></span>";
                                  // }
                                  // if($finstatus == 9){
                                  //   echo "<span style='color:green;'><b>2nd Recheck</b></span>";
                                  // }
                                  // if($finstatus == 10){
                                  //   echo "<span style='color:red;'><b>Expired</b></span>";
                                  // }
                                  ?>   
                                  </td>
                                  </tr>
                                <?php $i++;
                              }
                            }
                            if(isset($_GET['status']) && $_GET['status']== "Cancelled" ) { 

                              if($fetch->status == 6 || $fetch->status == 7){
                                ?>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php  echo $fetch->organisation; ?></td>
                                    <td><?php  echo $fetch->fd_banknm; ?></td>
                                    <td><?php  echo $fetch->accntno; ?></td>
                                    <td><?php  echo $fetch->fd_no; ?></td>
                                    <td><?php  echo $fetch->fd_amt; ?></td>
                                    <td><?php  echo $fetch->sname; ?></td>
                                    <td><?php  echo $fetch->fd_lien; ?></td>
                                    <td><?php  echo $fetch->isuedto; ?></td>
                                    <td><?php  echo $fetch->fd_date; ?></td>
                                    <td><?php  echo $fetch->fdexpr_date; ?></td>
                                    <td><?php  echo $fetch->fb_rateint; ?></td>
                                    <td><?php  echo $fetch->fd_days; ?></td>
                                    <td>
                                    <?php 
                                        $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                        $fetchemp = mysqli_fetch_object($sqlrby);
                                        echo $fetchemp->fullname;
                                        ?>
                                    </td>
                                    <td>
                                    <?php  echo "<span style='color:red;'><b>Cancelled</b></span>";?>
                                  <?php
                                  // if(isset($_GET['status']) && $_GET['status']== "Live" ) { 
                                  //   echo "<span style='color:green;'><b>Live</b></span>";
                                  // }
                                  // if(isset($_GET['status']) && $_GET['status']== "Expired" ) { 
                                  //   echo "<span style='color:red;'><b>Expired</b></span>";
                                  // }
                                  // if(isset($_GET['status']) && $_GET['status']== "Cancelled" ) { 
                                  //   echo "<span style='color:red;'><b>Cancelled</b></span>";
                                  // }
                                  // if(isset($_GET['status']) && $_GET['status']== "Encashed" ) { 
                                  //   echo "<span style='color:red;'><b>Encashed</b></span>";
                                  // }

                                  ?>       
                                  </td>
                                  </tr>
                                <?php $i++;
                              }
                            }
                            if(isset($_GET['status']) && $_GET['status']== "Encashed" ) { 

                              if($fetch->status == 5){
                                ?>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php  echo $fetch->organisation; ?></td>
                                    <td><?php  echo $fetch->fd_banknm; ?></td>
                                    <td><?php  echo $fetch->accntno; ?></td>
                                    <td><?php  echo $fetch->fd_no; ?></td>
                                    <td><?php  echo $fetch->fd_amt; ?></td>
                                    <td><?php  echo $fetch->sname; ?></td>
                                    <td><?php  echo $fetch->fd_lien; ?></td>
                                    <td><?php  echo $fetch->isuedto; ?></td>
                                    <td><?php  echo $fetch->fd_date; ?></td>
                                    <td><?php  echo $fetch->fdexpr_date; ?></td>
                                    <td><?php  echo $fetch->fb_rateint; ?></td>
                                    <td><?php  echo $fetch->fd_days; ?></td>
                                    <td>
                                    <?php 
                                        $sqlrby= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                        $fetchemp = mysqli_fetch_object($sqlrby);
                                        echo $fetchemp->fullname;
                                        ?>
                                    </td>
                                    <td>
                                    <?php echo "<span style='color:red;'><b>Encashed</b></span>"; ?>
                                  <?php
                                  // if(isset($_GET['status']) && $_GET['status']== "Live" ) { 
                                  //   echo "<span style='color:green;'><b>Live</b></span>";
                                  // }
                                  // if(isset($_GET['status']) && $_GET['status']== "Expired" ) { 
                                  //   echo "<span style='color:red;'><b>Expired</b></span>";
                                  // }
                                  // if(isset($_GET['status']) && $_GET['status']== "Cancelled" ) { 
                                  //   echo "<span style='color:red;'><b>Cancelled</b></span>";
                                  // }
                                  // if(isset($_GET['status']) && $_GET['status']== "Encashed" ) { 
                                  //   echo "<span style='color:red;'><b>Encashed</b></span>";
                                  // }
                                  ?>       
                                  </td>
                                  </tr>
                                <?php $i++;
                              }
                              
                            }

                          

                        }?>

          
                           </tbody>
        </table>
     </div>
 </div>
 </body>

</html>
<?php
$content = ob_get_contents();
ob_end_clean();

//call watermark content aand image
$mpdf->SetWatermarkText('Surya International');
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;
$mpdf->WriteHTML($content);

//save the file put which location you need folder/filname
$mpdf->Output("FD_register_pdfdownload_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>