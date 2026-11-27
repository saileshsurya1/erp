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
    Incoming Payment Register Report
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
                        <th>TXN DATE</th>
                        <th>DESCRIPTION</th>
                        <th>REF NO./CHEQUE NO.</th>
                        <th>DEBIT</th>
                        <th>TRASACTION TYPE</th>
                        <th>Request For</th>
                        <th>PROJECT NAME</th>
                        <th>SUBPROJECT NAME</th>
                        <th>DEPARTMENT/CLIENT</th>
                        <th>Reason Of Payment</th>
                        <th>Approved By</th>
                        <th>COMPANY NAME</th>
                        <th>Bank NAME</th>
                        <th>ACCOUNT NUMBER</th>
                        
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                      
                      $srch_org_id = $_GET['srch_org_id'];
                      $dept_id = $_GET['dept_id'];
                      $prj_id = $_GET['prj_id'];
                      $sub_id = $_GET['sub_id'];
                      $status = $_GET['status'];
                      //echo $sup_id;exit;
                      $date1 = date("Y-m-d", strtotime($_GET['date1']));
                      $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                      $edt = date('Y-m-d');
                      $bf1year=date('Y-m-d', strtotime('-1095 day', strtotime($edt)));


                      if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                        //echo "hii";exit;
                        $date1=$_GET['date1'];
                        $date2=$_GET['date2'];
                      }else{
                        $date1=$bf1year;
                        $date2=$edt;	
                      }
                      $dtstmt="AND DATE(y.transac_dt) BETWEEN '$date1' AND '$date2'";

                      if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!=''){
                        $srch_org_id=$_GET['srch_org_id'];
                        $orgstmt="AND x.orgnsn_name=".$srch_org_id."";
                      }else $orgstmt="AND 1=1";
                      
                      if(isset($_GET['dept_id']) && $_GET['dept_id']!=''){
                        $dept_id=$_GET['dept_id'];
                        $suphead="AND c.party_name=".$dept_id."";
                      }else $suphead="AND 1=1";
                      
                      if(isset($_GET['prj_id']) && $_GET['prj_id']!=''){
                        $prj_id=$_GET['prj_id'];
                        $projectsearch="AND e.id=".$prj_id."";
                      }else $projectsearch="AND 1=1";

                      if(isset($_GET['sub_id']) && $_GET['sub_id']!=''){
                        $sub_id=$_GET['sub_id'];
                        $subprj="AND c.sub_prj=$sub_id";
                      }else $subprj="AND 1=1";
                      
                      
                      $result = mysqli_query($con, "SELECT x.*, x.id as payentid, y.*, y.id as bnkimpid, z.*,Org.organisation,bnk.accnm,bnk.accntnum FROM `fin_payment_entry` x
                      LEFT JOIN fin_banking_imports y ON x.bnkimprt_id = y.id
                      LEFT JOIN fin_statement_preview z ON x.statement_id = z.id
                      LEFT JOIN prj_organisation Org ON x.orgnsn_name = Org.id
                      LEFT JOIN fin_bankaccount bnk ON x.bankacc_id = bnk.id
                      WHERE x.`pay_approval_stat`='2' AND z.`status`='1' AND x.`trnsc_type`='Debit'
                      $orgstmt $dtstmt
                      ORDER BY y.`transac_dt` ASC");
                      
                        
                     $i=1;
                     while($fth=mysqli_fetch_object($result))
                     {      
                     ?>             
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fth->transac_dt; ?></td>
                        <td><?php echo $fth->payee_name; ?></td>
                        <td><?php echo $fth->reference; ?></td>
                        <td><?php echo $fth->transac_amt; ?></td>
                        <td><?php echo $fth->transac_type; ?></td>
                        <td><?php echo $fth->trnscto; ?></td>
                        <?php 
                          if ($fth->trnscto == "Supplier") {
                            $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname,a.spname FROM `fin_payment_entry_supplier` x, `prj_supplier` y, `prj_project` z,prj_subproject a WHERE x.`suplrnm`=y.`id` AND x.`prj_name`=z.`id` AND x.`payent_id`='$fth->payentid' AND x.`subprj_nm`= a.`id`");
                            $fthsplr = mysqli_fetch_object($splrqr);
                            $cre_to = $fthsplr->supplier_name;
                            $prjname = $fthsplr->pname;
                            $subprjname=$fthsplr->spname;
                          }
                          elseif ($fth->trnscto == "Vendor") {
                            $vnqr =  mysqli_query($con, "SELECT x.*,y.vendor_name,z.pname,a.spname FROM `fin_payment_entry_vendor` x, `prj_vendor` y, `prj_project` z,prj_subproject a WHERE x.`vndrnm`=y.`id` AND x.`prjct_name`=z.`id` AND x.`payent_id`='$fth->payentid' AND x.`subprjct_nm`= a.`id`");
                            $fthvndrs = mysqli_fetch_object($vnqr);
                            $cre_to = $fthvndrs->vendor_name;
                            $prjname = $fthvndrs->pname;
                            $subprjname=$fthvndrs->spname;
                          }
                          elseif ($fth->trnscto == "Bank Transfer") {
                            $vnqr =  mysqli_query($con, "SELECT x.*, y.bnkname FROM `fin_payment_entry_lc` x, `fin_bank` y WHERE x.`bnkaccnt`=y.`id`  AND x.`payent_id`='$fth->payentid' ");

                            $fthvndrs = mysqli_fetch_object($vnqr);
                            $cre_to = $fthvndrs->bnkname;
                            $prjname = "Not Available";
                            $subprjname="Not Available";
                          }
                          elseif ($fth->trnscto == "LC Processing") {
                            $vnqr =  mysqli_query($con, "SELECT x.*, y.supplier_name FROM `fin_payment_entry_bank_trans` x, `prj_supplier` y WHERE x.`client_id`=y.`id`  AND x.`payent_id`='$fth->payentid' ");
                            $fthvndrs = mysqli_fetch_object($vnqr);
                            $cre_to = $fthvndrs->supplier_name;
                            $prjname = "Not Available";
                            $subprjname="Not Available";
                          }
                          elseif ($fth->trnscto == "Loan Advance") {
                            $vnqr =  mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payment_entry_loan_adv` x, `mstr_emp` y WHERE x.`fullname_id`=y.`id`  AND x.`payent_id`='$fth->payentid' ");
                            $fthvndrs = mysqli_fetch_object($vnqr);
                            $cre_to = $fthvndrs->fullname;
                            $prjname = "Not Available";
                            $subprjname="Not Available";
                          }
                          elseif ($fth->trnscto == "Transporter") {
                            $vnqr =  mysqli_query($con, "SELECT x.*,y.transport_name,z.pname,a.spname FROM `fin_payment_entry_transporter` x, `prj_transport` y, `prj_project` z,prj_subproject a WHERE x.`trnsprtrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payent_id`='$fth->payentid' AND x.`subprjnm`= a.`id`");
                            $fthvndrs = mysqli_fetch_object($vnqr);
                            $cre_to = $fthvndrs->transport_name;
                            $prjname = $fthvndrs->pname;
                            $subprjname=$fthvndrs->spname;

                          }
                          elseif ($fth->trnscto == "GST") {
                            $cre_to = "Not Available";
                            $prjname = "Not Available";
                            $subprjname="Not Available";
                          }elseif ($fth->trnscto == "Withdraw") {
                            $cre_to = "Not Available";
                            $prjname = "Not Available";
                            $subprjname="Not Available";
                          }
                          elseif ($fth->trnscto == "Collection") {
                            $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_entry_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`clientnm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payent_id`='$fth->payentid'");
                            $fthcln = mysqli_fetch_object($clnqr);
                            $cre_to = $fthcln->companynm;
                            $prjname = "Not Available";
                            $subprjname="Not Available";
                          }
                          elseif ($fth->trnscto == "Rent") {
                          $rentprtqr = mysqli_query($con, "SELECT x.*,y.supplier_name, z.pname, a.spname FROM `fin_payment_entry_rent` x, `prj_project` z, `prj_subproject` a,`prj_supplier` y  WHERE  x.`prjct`= z.`id` AND x.`sub_prj`= a.`id` AND x.`client`= y.`id` AND x.`payent_id`='$fth->payentid'");
                          
                            $fthtrns = mysqli_fetch_object($rentprtqr);
                            $cre_to = $fthtrns->supplier_name;
                            $prjname = $fthtrns->pname;
                            $subprjname=$fthtrns->spname;
                          }
                          elseif ($fth->trnscto == "Others") {
                            
                          $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_entry_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhd`=y.`id` AND x.`payent_id`='$fth->payentid'");

                          $fthothr = mysqli_fetch_object($othrqr);
                              if ($fthothr->prtclr != 0) {
                                $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                                $res = mysqli_fetch_object($sql);
                                $lnkwith=$res->lnkwith;
                                $col_nm=$res->col_nm;
                                $prclrid = $fthothr->prtclr;
                                $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                                $fthprtclr = mysqli_fetch_object($gtprtclr);
                            $cre_to = $fthprtclr->$col_nm;
                              }
                            else {
                              $cre_to = "Not Available";
                              $prjname = "Not Available";
                              $subprjname="Not Available";
                            }
                            $prjname = $fthothr->pname ? $fthothr->pname : "Not Available";
                            $subprjname="Not Available";
                          }else{
                            $cre_to = "Not Available";
                            $prjname = "Not Available";
                            $subprjname="Not Available";
                          }
                        ?>
                        <td> <?php echo $prjname; ?></td>
                        <td><?php echo $subprjname; ?></td>
                        <td><?php echo $cre_to; ?></td>
                        <td><?php echo $fth->dscrptn; ?></td>
                        <?php
                        $sql1=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fth->frst_apprv' and status='1'");
                        $sql2=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fth->sec_apprv' and status='1'");
                        $approver_1=mysqli_fetch_object($sql1);
                        $approver_2=mysqli_fetch_object($sql2);
                        ?>
                        <td>
                        <?php
                        if($fth->frst_apprv != 0 && $fth->sec_apprv == 0 ){
                            echo $approver_1->fullname;
                        }elseif($fth->frst_apprv != 0 && $fth->sec_apprv != 0){
                            echo $approver_2->fullname;
                        }else{
                            echo "Not Yet Approved";
                        }
                        ?>
                        </td>
                        <td><?php echo $fth->organisation; ?></td>
                        <td><?php echo $fth->accnm; ?></td>
                        <td><?php echo $fth->accntnum; ?></td>
          
                        </tr>
               <?php  $i++;}  ?>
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
$mpdf->Output("Incoming_register_pdfdownload_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>