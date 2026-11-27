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
    Working Capital Register Data Report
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
         $organisation2=$db->shownamefromidAlt("organisation","prj_organisation","id=$srch_org_id");
         ?>
         <h4>
         <?php
        if(isset($_GET['srch_org_id'])&&$_GET['srch_org_id']!=""){
         echo "Displaying Data Organization : ($organisation2)";
        }
        ?>
         </h4>
     
         <table class="table table-striped table-bordered" id="tm_table">
                    <thead>
                        <tr>  
                                  <th>SL.NO.</th>
                                  <th>ORGANISATION</th>
                                  <th>LOAN TYPE</th>
                                  <th>INST TYPE</th>
                                  <th>INST NAME</th>
                                  <th>SANCTION ID</th>
                                  <th>Expired Date</th>
                                  <th>LOAN AC NO</th>
                                  <th>LOAN SUB TYPE</th>
                                  <th>SANCTIONED AMT</th>
                                  <th>UTILIZED LIMIT</th>
                                  <th>RATE OF INT</th>
                                  <th>CREATED BY</th>
                                  <th>LOAN STATUS</th>
    
                       </tr> 
                    </thead>

                    <tbody>
                    <?php

        // $tday = date('Y-m-d');
        // $session_id = $_SESSION['ERP_SESS_ID'];
        // $type = $_REQUEST['type'];
        // //echo $type;exit;
        // $empId = array('43');
        // $empId1 = array('8');
        // $result = mysqli_query($con,"SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid` AND y.`org_id`='$srch_org_id' AND x.`firstg_apv`='1' AND x.`scndstg_apv`='2'  ORDER BY y.`id` DESC");

        // $qry2=mysqli_fetch_object($result);
        //   $expdate=$qry2->do_exp;
        //   //echo $expdate;exit;
        //   if($expdate  >= $tday){
        //   $result2 = mysqli_query($con,"SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid` AND y.`org_id`='$srch_org_id' AND x.`firstg_apv`='1' AND x.`scndstg_apv`='2' AND x.`do_exp` >= '$tday' ORDER BY y.`id` DESC");
        //   }else{
        //     $result2 = mysqli_query($con,"SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid` AND y.`org_id`='$srch_org_id' AND x.`firstg_apv`='1' AND x.`scndstg_apv`='2' AND x.`do_exp` < '$tday' ORDER BY y.`id` DESC");
        //   }
          if(isset($_GET['srch_org_id'])) 
    {
      $orgid = $_GET['srch_org_id'];
    }
    else
    {
      $orgid = '';
    }

        $tday = date('Y-m-d');
        $type=$_GET['type'];
        //echo $type;exit;
        $session_id = $_SESSION['ERP_SESS_ID'];
        $empId = array('43');
        $empId1 = array('8');
        if ($type =='active_data') 
          {
          $result = mysqli_query($con,"SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid` AND y.`org_id`='$orgid' AND x.`firstg_apv`='1' AND x.`scndstg_apv`='2' AND x.`do_exp` >= '$tday' ORDER BY y.`id` DESC");

       }
       if ($type =='expire_data') 
       {
          $result = mysqli_query($con,"SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid` AND y.`org_id`='$orgid' AND x.`firstg_apv`='1' AND x.`scndstg_apv`='2' AND x.`do_exp` < '$tday' ORDER BY y.`id` DESC");
        }
        $i=0;
        if ($result->num_rows>0) 
        {
     
          while($fetch=mysqli_fetch_object($result))
          {
          
            $i++; 

            ?>
            <tr>
              <td><?php echo $i; ?></td>
              <td>
                  <?php
                    $getorg = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                    $fthorg = mysqli_fetch_object($getorg);
                    echo $fthorg->organisation;
                  ?>
              </td>
              <td><?php echo $fetch->loantype; ?></td>
              <td><?php echo $fetch->intitnfrom_typ; ?></td>
              <td><?php echo $fetch->bnkname;?></td>
              <td><?php echo $fetch->sanc_id; ?></td>
              <td><?php echo $fetch->do_exp; ?></td>
              <td><?php echo $fetch->bnkaccno; ?></td>
              <td><?php echo $fetch->loansub_typ; ?></td>
              <td><?php echo $fetch->lmt_amt; ?></td>
              <td><?php //echo $fetch->lmt_amt; ?></td>
              <td><?php echo $fetch->rtofintrst; ?></td>
              <td>
                <?php
                  $getcretby = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->created_by'");
                  $ftch_crtby = mysqli_fetch_object($getcretby);
                  echo $ftch_crtby->fullname;
                ?>
              </td>
              <td>
                <?php
                    if ($type =='active_data') 
                    {
                  echo "<b style='color:green;'>ACTIVE</b>";
                  }
                  if ($type =='expire_data') 
                    {
                    echo "<b style='color:red;'>Close</b>";
                  }
                ?>
              </td>
            </tr>
          <?php
          }
        }
        else 
        {
          echo "<tr><td colspan='14'><center> No Record Found</center></td></tr>";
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
$mpdf->Output("Term_Loan_Register_report_live".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>