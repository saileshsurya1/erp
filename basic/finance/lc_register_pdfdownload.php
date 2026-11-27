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
    Lc Register Report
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
                              <th>Sl. No.</th>
                              <th>Supplier Name</th>
                              <th>Organisation</th>
                              <th>Bank Name</th>
                              <th>Date</th>
                              <th>LC Number</th>
                              <th>LC Amount</th>
                              <th>Project</th>
                              <!-- <th>Material</th> -->
                              <th>Due date</th>
                              <th>Credit Days</th>
                              <th>Status</th>
                            </tr> 
                          </thead>
                    <tbody>
            <?php           
                $enteredid=$_SESSION['ERP_SESS_ID'];
                //$result = mysqli_query($con,"SELECT * FROM `dolr_pymnt_entry` WHERE status='1' ORDER BY `id` desc ");
                $srch_org_id = $_GET['srch_org_id'];
                              $sup_id = $_GET['sup_id'];
                              //echo $sup_id;exit;
                              $prj_id = $_GET['prj_id'];
                              $status = $_GET['status'];
                              //echo $sup_id;exit;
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
                              $dtstmt="AND DATE(A.issudt) BETWEEN '$date1' AND '$date2'";

                              if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
                                $srch_org_id=$_GET['srch_org_id'];
                                $orgstmt=" A.orgid=".$srch_org_id."";
                              }else $orgstmt="1=1";
                              
                              if(isset($_GET['sup_id']) && $_GET['sup_id']!=''){
                                $sup_id=$_GET['sup_id'];
                                $suphead="AND B.splrid=".$sup_id."";
                              }else $suphead="AND 1=1";
                              
                              if(isset($_GET['prj_id']) && $_GET['prj_id']!=''){
                                $prj_id=$_GET['prj_id'];
                                $projectsearch="AND F.id=".$prj_id."";
                              }else $projectsearch="AND 1=1";
                              if(isset($_GET['status']) && $_GET['status']!=''){
                                $status=$_GET['status'];
                                $stsstmt="AND A.status=$status";
                              }else $stsstmt="AND 1=1";

                              $live_result = mysqli_query($con,"SELECT A.*,Supl.supplier_name,Org.organisation,Bank.bnkname as bannkname,A.issudt as issuedate,A.lcnum,A.amnt,F.pname,F.id as prjid,H.material_name as materailname,H.id as materialid
                              FROM fin_lce A
                              LEFT JOIN fin_bank Bank ON A.issuebank = Bank.id
                              LEFT JOIN prj_supplier Supl ON A.partyid = Supl.id
                              LEFT JOIN prj_organisation Org ON A.orgid = Org.id
                              LEFT JOIN fin_lcr C ON A.lcrreqnum = C.id
                              LEFT JOIN fin_lcr_po_dtls D ON A.id = D.lcr_id
                              LEFT JOIN prj_po_order E ON D.po_no = E.id
                              LEFT JOIN prj_project F ON E.prj_id = F.id
                              LEFT JOIN prj_quote_material_vitual_table G ON E.prj_id = G.pr_no
                              LEFT JOIN prj_material H ON G.material_id = H.id
                              WHERE $orgstmt $suphead $projectsearch $dtstmt
                              GROUP BY F.pname
                              ORDER BY A.id DESC");
               

                $total_results = mysqli_num_rows($live_result);
                if($total_results == 0) 
                {
                    $Error_message="NO RECORDS FOUND";
                } 
              $st=1;
              while( $fetch_live=mysqli_fetch_object($live_result) )
                              { 
                                $date1=date_create(date("Y-m-d"));
                                $date2=date_create($fetch_live->exprdt);
                                $diff=date_diff($date1,$date2);
                                $expirediff=$diff->format("%R%a");
                                $finstatus=$fetch_live->status;
                                //echo $expirediff;exit;
                                $invc_no = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE unique_id = '".$fetch_live->PO_uniq_id."' order by `id` desc");
                                $data_invc_no=mysqli_fetch_object($invc_no);

                                if(isset($_GET['status']) && $_GET['status']== "Live" ) { 
                                  if($expirediff >= 0 && $fetch->status != 2){
                                ?>
                                <tr>
                                  <td><?php  echo $st; ?></td>
                                  <td><?php  echo $fetch_live->supplier_name; ?></td>
                                  <td><?php  echo $fetch_live->organisation; ?></td>
                                  <td><?php  echo $fetch_live->bannkname; ?></td>
                                  <td><?php  echo $fetch_live->issudt; ?></td>
                                
                                  <td><?php  echo $fetch_live->lcnum; ?></td>  
                                  <td><?php  echo $fetch_live->amnt; ?></td>  
                                  <td><?php  echo $fetch_live->pname; ?></td>  
                                  <?php
                                      $qry = "SELECT H.material_name as materailname From prj_quote_material_vitual_table A
                                      LEFT JOIN prj_material H ON A.material_id = H.id
                                      WHERE A.pr_no='$fetch_live->prjid'
                                      ORDER BY A.id DESC";
                                      $sql=mysqli_query($con,$qry);
                                ?>

                                <!-- <td>
                                      <?php 
                                      // $cnt=1;
                                      // while($material = mysqli_fetch_object($sql)){
                                      //     echo $material->materailname;
                                      // $cnt++; }
                                      ?>
                                </td>     -->
                                  <td>
                                  <?php  echo $fetch_live->exprdt; ?>
                                  </td>
                                  <td><?php  echo $fetch_live->cday; ?></td>
                          
                                  <td>
                                    <?php  echo "<span style='color:green;'><b>LIVE</b></span>"; ?>
                                  <?php
                                  // if($finstatus == 0){
                                  //   echo "<span style='color:green;'><b>Completed</b></span>";
                                  // }
                                  // if($finstatus == 1){
                                  //   echo "<span style='color:blue;'><b>Process</b></span>";
                                  // }
                                  // if($finstatus == 2){
                                  //   echo "<span style='color:red;'><b>Cancelled</b></span>";
                                  // }
                                  ?>
                                  </td>
                                </tr>
                              <?php
                               $st++;
                              }
                            }
                            if(isset($_GET['status']) && $_GET['status']== "Expired" ) { 
                              if($expirediff < 0 && $fetch->status != 2){
                                ?>
                                <tr>
                                  <td><?php  echo $st; ?></td>
                                  <td><?php  echo $fetch_live->supplier_name; ?></td>
                                  <td><?php  echo $fetch_live->organisation; ?></td>
                                  <td><?php  echo $fetch_live->bannkname; ?></td>
                                  <td><?php  echo $fetch_live->issudt; ?></td>
                                
                                  <td><?php  echo $fetch_live->lcnum; ?></td>  
                                  <td><?php  echo $fetch_live->amnt; ?></td>  
                                  <td><?php  echo $fetch_live->pname; ?></td>  
                                  <?php
                                      $qry = "SELECT H.material_name as materailname From prj_quote_material_vitual_table A
                                      LEFT JOIN prj_material H ON A.material_id = H.id
                                      WHERE A.pr_no='$fetch_live->prjid'
                                      ORDER BY A.id DESC";
                                      $sql=mysqli_query($con,$qry);
                                ?>

                                <!-- <td>
                                      <?php 
                                      // $cnt=1;
                                      // while($material = mysqli_fetch_object($sql)){
                                      //     echo $material->materailname;
                                      // $cnt++; }
                                      ?>
                                </td>     -->
                                  <td>
                                  <?php  echo $fetch_live->exprdt; ?>
                                  </td>
                                  <td><?php  echo $fetch_live->cday; ?></td>
                          
                                  <td>
                                  <?php  echo "<span style='color:red;'><b>Expired</b></span>"; ?>
                                  <?php
                                  // if($finstatus == 0){
                                  //   echo "<span style='color:green;'><b>Completed</b></span>";
                                  // }
                                  // if($finstatus == 1){
                                  //   echo "<span style='color:blue;'><b>Process</b></span>";
                                  // }
                                  // if($finstatus == 2){
                                  //   echo "<span style='color:red;'><b>Cancelled</b></span>";
                                  // }
                                  ?>
                                  </td>
                                </tr>
                              <?php
                               $st++;
                              }
                            }
                            if(isset($_GET['status']) && $_GET['status']== "Cancelled" ) { 
                              if($fetch_live->status == 2){
                                ?>
                                 <tr>
                                  <td><?php  echo $st; ?></td>
                                  <td><?php  echo $fetch_live->supplier_name; ?></td>
                                  <td><?php  echo $fetch_live->organisation; ?></td>
                                  <td><?php  echo $fetch_live->bannkname; ?></td>
                                  <td><?php  echo $fetch_live->issudt; ?></td>
                                
                                  <td><?php  echo $fetch_live->lcnum; ?></td>  
                                  <td><?php  echo $fetch_live->amnt; ?></td>  
                                  <td><?php  echo $fetch_live->pname; ?></td>  
                                  <?php
                                      $qry = "SELECT H.material_name as materailname From prj_quote_material_vitual_table A
                                      LEFT JOIN prj_material H ON A.material_id = H.id
                                      WHERE A.pr_no='$fetch_live->prjid'
                                      ORDER BY A.id DESC";
                                      $sql=mysqli_query($con,$qry);
                                ?>

                                <!-- <td>
                                      <?php 
                                      // $cnt=1;
                                      // while($material = mysqli_fetch_object($sql)){
                                      //     echo $material->materailname;
                                      // $cnt++; }
                                      ?>
                                </td>     -->
                                  <td>
                                  <?php  echo $fetch_live->exprdt; ?>
                                  </td>
                                  <td><?php  echo $fetch_live->cday; ?></td>
                          
                                  <td>
                                    <?php
                                      echo "<span style='color:red;'>Cancelled</span>";
                                    ?>
                                  </td>
                                </tr>
                              <?php
                               $st++;
                              }
                            }
                            if(isset($_GET['status']) && $_GET['status']== "ALL" ) { 
                              ?>
                               <tr>
                                <td><?php  echo $st; ?></td>
                                <td><?php  echo $fetch_live->supplier_name; ?></td>
                                <td><?php  echo $fetch_live->organisation; ?></td>
                                <td><?php  echo $fetch_live->bannkname; ?></td>
                                <td><?php  echo $fetch_live->issudt; ?></td>
                              
                                <td><?php  echo $fetch_live->lcnum; ?></td>  
                                <td><?php  echo $fetch_live->amnt; ?></td>  
                                <td><?php  echo $fetch_live->pname; ?></td>  
                                <?php
                                    $qry = "SELECT H.material_name as materailname From prj_quote_material_vitual_table A
                                    LEFT JOIN prj_material H ON A.material_id = H.id
                                    WHERE A.pr_no='$fetch_live->prjid'
                                    ORDER BY A.id DESC";
                                    $sql=mysqli_query($con,$qry);
                              ?>

                              <!-- <td>
                                    <?php 
                                    // $cnt=1;
                                    // while($material = mysqli_fetch_object($sql)){
                                    //     echo $material->materailname;
                                    // $cnt++; }
                                    ?>
                              </td>    -->
                                <td>
                                <?php  echo $fetch_live->exprdt; ?>
                                </td>
                                <td><?php  echo $fetch_live->cday; ?></td>
                        
                                <td>
                                <?php
                                if($fetch_live->status == 0){
                                  echo "<span style='color:green;'><b>Completed</b></span>";
                                }
                                if($fetch_live->status == 1){
                                  echo "<span style='color:blue;'><b>Process</b></span>";
                                }
                                if($fetch_live->status == 2){
                                  echo "<span style='color:red;'><b>Cancelled</b></span>";
                                }
                                ?>
                                </td>
                              </tr>
                            <?php
                             $st++;
                            
                          }

                              }
                              
                            ?>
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
$mpdf->Output("lc_register_pdfdownload_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>