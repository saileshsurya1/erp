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
    Term Loan Register Data Report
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
                                    <th>SL.NO.</th>
                                    <th>Sanction ID</th>
                                    <th>LETTER NO.</th>
                                    <th>FINANCIAL INST NAME</th>
                                    <th>BRANCH</th>
                                    <th>FIN INST TYPE</th>
                                    <th>ORGANISATION</th>
                                    <th>SANC AMT</th>
                                    <th>DT OF SANC</th>
                                    <th>DT OF EXP</th>
                                    <th>STATUS</th>
                       </tr> 
                    </thead>
                    <tbody>
            <?php           
                $enteredid=$_SESSION['ERP_SESS_ID'];
                //$result = mysqli_query($con,"SELECT * FROM `dolr_pymnt_entry` WHERE status='1' ORDER BY `id` desc ");
                $srch_org_id = $_GET['srch_org_id'];
                $date1 = $_GET['date1'];
                $date2 = $_GET['date2'];
                $type = $_REQUEST['type'];

                if($type == "#all" ){
                    if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `id` DESC");
                      }
                      else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                      {  
                          
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `id` DESC");
      
                      }
                      else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2'  ORDER BY `id` DESC");
                      }
                      else{
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` ORDER BY `id` DESC");
  
                      }

                $total_results = mysqli_num_rows($result);
                if($total_results == 0) 
                {
                    $Error_message="NO RECORDS FOUND";
                } 
              $i=1;
              while($fetch=mysqli_fetch_object($result))  
              {   
              ?>
              <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $fetch->sanc_id; ?></td>
                    <td><?php echo $fetch->letter_no; ?></td>
                    <td>
                        <?php
                        if ($fetch->fin_inst_type == 'Bank') {
                            $bnkid = $fetch->bank_nbfc_id;
                            $bnkqr = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$bnkid' AND `status`='1'");
                            $fthbnk = mysqli_fetch_object($bnkqr);
                            echo $fthbnk->bankname;
                        } else {
                            $nbfcid = $fetch->bank_nbfc_id;
                            $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                            $fthnbfc = mysqli_fetch_object($nbfcqr);
                            echo $fthnbfc->nbfcname;
                        }
                        ?>
                    </td>
                    <td><?php echo $fetch->branch_name; ?></td>
                    <td><?php echo $fetch->fin_inst_type; ?></td>
                    <td>
                        <?php
                            $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                            $fthorg = mysqli_fetch_object($nbfcqr);
                            echo $fthorg->organisation;
                        ?>
                    </td>
                    <td><?php echo $fetch->sanc_amt; ?></td>
                    <td><?php echo $fetch->do_sanc; ?></td>
                    <td><?php echo $fetch->do_exp; ?></td>
                    <td>
                    <?php if($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0){
                    echo "Waiting For Approval";
                    } elseif ($fetch->firstg_apv == 1 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0) {
                    echo "First Stage(Approve)";
                    }
                    elseif($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 3 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0)
                    {
                    echo "First Stage(Recheck)";
                    }
                    elseif ($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 5 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0) {
                    echo "First Stage(Cancel)";
                    }
                    elseif ($fetch->firstg_apv == 1 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 2 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 0) {
                    echo "Second Stage(Approve)";
                    }
                    elseif($fetch->firstg_apv == 0 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 4 && $fetch->scndstg_cancl == 0){
                    echo "Second Stage(Recheck)";
                    }
                    elseif($fetch->firstg_apv == 1 && $fetch->firstg_rechk == 0 && $fetch->firstg_cancl == 0 && $fetch->scndstg_apv == 0 && $fetch->scndstg_rechk == 0 && $fetch->scndstg_cancl == 6){
                    echo "Second Stage(Cancel)";
                    }
                    ?>
                    </td>
                    </tr>         

            <?php $i++; } ?>
            <?php // Error Message For Record Not Found.
            if(isset($Error_message))
                {
            echo "<tr align='center'><td colspan='24'> $Error_message </td></tr>";
                }

                }
                if($type == "#pending" ){
                if($_SESSION['ERP_SESS_ID']=='43'){
                    if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                
                      $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' 
                      AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                    }
                    else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                    {  
                        
                      $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' 
                      AND fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `sanc_id` ASC");
    
                    }
                    else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                      $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' 
                       AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                    }
                    else{
                      $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='0' AND `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' ORDER BY `sanc_id` ASC");

                    }
                   }
                   else if ($_SESSION['ERP_SESS_ID']=='8') {
                    if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                
                      $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE  `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1'
                       AND '$date2' ORDER BY `sanc_id` ASC");
                    }
                    else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                    {  
                      $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE  `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' AND fin_loan_sanction.org_id=".$srch_org_id."  ORDER BY `sanc_id` ASC");
    
                    }
                    else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                      $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE  `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1'
                       AND '$date2' ORDER BY `sanc_id` ASC");
                    }
                    else{
                      $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE  `firstg_rechk`='0' AND `firstg_cancl`='0' AND `scndstg_apv`='0' AND `scndstg_rechk`='0' AND `scndstg_cancl`='0' ORDER BY `sanc_id` ASC");

                    }
                   }
                   $total_results = mysqli_num_rows($result);
                if($total_results == 0) 
                {
                    $Error_message="NO RECORDS FOUND";
                } 
              $i=1;
              while($fetch=mysqli_fetch_object($result))  
              {   
              ?>
              <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->sanc_id; ?></td>
                                    <td><?php echo $fetch->letter_no; ?></td>
                                    <td>
                                      <?php
                                        if ($fetch->fin_inst_type == 'Bank') {
                                          $bnkid = $fetch->bank_nbfc_id;
                                          $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid' AND `status`='1'");
                                          $fthbnk = mysqli_fetch_object($bnkqr);
                                          echo $fthbnk->bnkname;
                                        } else {
                                          $nbfcid = $fetch->bank_nbfc_id;
                                          $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                                          $fthnbfc = mysqli_fetch_object($nbfcqr);
                                          echo $fthnbfc->nbfcname;
                                        }
                                      ?>
                                    </td>
                                    <td><?php echo $fetch->branch_name; ?></td>
                                    <td><?php echo $fetch->fin_inst_type; ?></td>
                                    <td>
                                        <?php
                                          $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                          $fthorg = mysqli_fetch_object($nbfcqr);
                                          echo $fthorg->organisation;
                                        ?>
                                    </td>
                                    <td><?php echo $fetch->sanc_amt; ?></td>
                                    <td><?php echo $fetch->do_sanc; ?></td>
                                    <td><?php echo $fetch->do_exp; ?></td>
                                    <td><?php echo "Pending"; ?></td>
                                    
                                  </tr>         

            <?php $i++; } ?>
            <?php // Error Message For Record Not Found.
            if(isset($Error_message))
                {
            echo "<tr align='center'><td colspan='24'> $Error_message </td></tr>";
                }
                }
                if($type == "#recheck"){
                    if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                        
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_rechk`='3' AND `scndstg_rechk`='4' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                      }
                      else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                      {  
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_rechk`='3' AND `scndstg_rechk`='4' AND fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `sanc_id` ASC");  
                    
      
                      }
                      else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_rechk`='3' AND `scndstg_rechk`='4' AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                      }
                      else{
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_rechk`='3' AND `scndstg_rechk`='4' ORDER BY `sanc_id` ASC");
  
                      }
                      $total_results = mysqli_num_rows($result);
                      if($total_results == 0) 
                      {
                          $Error_message="NO RECORDS FOUND";
                      } 
                    $i=1;
                    while($fetch=mysqli_fetch_object($result))  
                    {   
                    ?>
                    <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $fetch->sanc_id; ?></td>
                            <td><?php echo $fetch->letter_no; ?></td>
                            <td>
                                <?php
                                if ($fetch->fin_inst_type == 'Bank') {
                                    $bnkid = $fetch->bank_nbfc_id;
                                    $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid' AND `status`='1'");
                                    $fthbnk = mysqli_fetch_object($bnkqr);
                                    echo $fthbnk->bnkname;
                                } else {
                                    $nbfcid = $fetch->bank_nbfc_id;
                                    $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                                    $fthnbfc = mysqli_fetch_object($nbfcqr);
                                    echo $fthnbfc->nbfcname;
                                }
                                ?>
                            </td>
                            <td><?php echo $fetch->branch_name; ?></td>
                            <td><?php echo $fetch->fin_inst_type; ?></td>
                            <td>
                                <?php
                                    $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                    $fthorg = mysqli_fetch_object($nbfcqr);
                                    echo $fthorg->organisation;
                                ?>
                            </td>
                            <td><?php echo $fetch->sanc_amt; ?></td>
                            <td><?php echo $fetch->do_sanc; ?></td>
                            <td><?php echo $fetch->do_exp; ?></td>
                            <td><?php echo "Recheck"; ?></td>
                            
                    </tr>    
      
                  <?php $i++; } ?>
                  <?php // Error Message For Record Not Found.
                  if(isset($Error_message))
                      {
                  echo "<tr align='center'><td colspan='24'> $Error_message </td></tr>";
                      }

                }
                if($type == "#live"){
                    if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                        
            
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='1' AND `scndstg_apv`='2' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                      }
                      else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                      {  
                        
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='1' AND `scndstg_apv`='2' AND fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `sanc_id` ASC");
                    
      
                      }
                      else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='1' AND `scndstg_apv`='2' AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                      }
                      else{
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_apv`='1' AND `scndstg_apv`='2' ORDER BY `sanc_id` ASC");
  
                      }
                      $total_results = mysqli_num_rows($result);
                if($total_results == 0) 
                {
                    $Error_message="NO RECORDS FOUND";
                } 
              $i=1;
              while($fetch=mysqli_fetch_object($result))  
              {   
              ?>
              <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->sanc_id; ?></td>
                        <td><?php echo $fetch->letter_no; ?></td>
                        <td>
                            <?php
                            if ($fetch->fin_inst_type == 'Bank') {
                                $bnkid = $fetch->bank_nbfc_id;
                                $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid' AND `status`='1'");
                                $fthbnk = mysqli_fetch_object($bnkqr);
                                echo $fthbnk->bnkname;
                            } else {
                                $nbfcid = $fetch->bank_nbfc_id;
                                $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                                $fthnbfc = mysqli_fetch_object($nbfcqr);
                                echo $fthnbfc->nbfcname;
                            }
                            ?>
                        </td>
                        <td><?php echo $fetch->branch_name; ?></td>
                        <td><?php echo $fetch->fin_inst_type; ?></td>
                        <td>
                            <?php
                                $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                $fthorg = mysqli_fetch_object($nbfcqr);
                                echo $fthorg->organisation;
                            ?>
                        </td>
                        <td><?php echo $fetch->sanc_amt; ?></td>
                        <td><?php echo $fetch->do_sanc; ?></td>
                        <td><?php echo $fetch->do_exp; ?></td>
                        <td><?php echo "Approved"; ?></td>
            </tr>         

            <?php $i++; } ?>
            <?php // Error Message For Record Not Found.
            if(isset($Error_message))
                {
            echo "<tr align='center'><td colspan='24'> $Error_message </td></tr>";
                }
                }
                if($type == "#closed"){
                    if(isset($_GET['srch_org_id'])&&isset($_GET['date1']) && isset($_GET['date2'])&&$_GET['srch_org_id']!= ""&&$_GET['date1']!=""&&$_GET['date2']!=""){
                        
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_cancl`='5' OR `scndstg_cancl`='6' AND fin_loan_sanction.org_id=".$srch_org_id." AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
        
                      }
                      else if(isset($_GET['srch_org_id']) && $_GET['srch_org_id']!= "" &&$_GET['date1']== ""&&$_GET['date2']== "" ) 
                      {  
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_cancl`='5' OR `scndstg_cancl`='6' AND fin_loan_sanction.org_id=".$srch_org_id." ORDER BY `sanc_id` ASC");
                       }
                      else if($_GET['srch_org_id']=="" && isset($_GET['date1']) && isset($_GET['date2'])){
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_cancl`='5' OR `scndstg_cancl`='6' AND DATE(fin_loan_sanction.`do_exp`) BETWEEN '$date1' AND '$date2' ORDER BY `sanc_id` ASC");
                    
                      }
                      else{
                        $result = mysqli_query($con,"SELECT * FROM `fin_loan_sanction` WHERE `firstg_cancl`='5' OR `scndstg_cancl`='6' ORDER BY `sanc_id` ASC");
  
                      }
                      $total_results = mysqli_num_rows($result);
                if($total_results == 0) 
                {
                    $Error_message="NO RECORDS FOUND";
                } 
              $i=1;
              while($fetch=mysqli_fetch_object($result))  
              {   
              ?>
              <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->sanc_id; ?></td>
                        <td><?php echo $fetch->letter_no; ?></td>
                        <td>
                            <?php
                            if ($fetch->fin_inst_type == 'Bank') {
                                $bnkid = $fetch->bank_nbfc_id;
                                $bnkqr = mysqli_query($con, "SELECT `bnkname` FROM `fin_bank` WHERE `id`='$bnkid' AND `status`='1'");
                                $fthbnk = mysqli_fetch_object($bnkqr);
                                echo $fthbnk->bnkname;
                            } else {
                                $nbfcid = $fetch->bank_nbfc_id;
                                $nbfcqr = mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid' AND `status`='1'");
                                $fthnbfc = mysqli_fetch_object($nbfcqr);
                                echo $fthnbfc->nbfcname;
                            }
                            ?>
                        </td>
                        <td><?php echo $fetch->branch_name; ?></td>
                        <td><?php echo $fetch->fin_inst_type; ?></td>
                        <td>
                            <?php
                                $nbfcqr = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                $fthorg = mysqli_fetch_object($nbfcqr);
                                echo $fthorg->organisation;
                            ?>
                        </td>
                        <td><?php echo $fetch->sanc_amt; ?></td>
                        <td><?php echo $fetch->do_sanc; ?></td>
                        <td><?php echo $fetch->do_exp; ?></td>
                        <td><?php echo "Closed"; ?></td>
            </tr>       

            <?php $i++; } ?>
            <?php // Error Message For Record Not Found.
            if(isset($Error_message))
                {
            echo "<tr align='center'><td colspan='24'> $Error_message </td></tr>";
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
$mpdf->Output("loan_sanction_pdfdownload_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>