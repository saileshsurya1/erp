<?php 
 require_once('../auth.php');
 require_once('../config.php');
 require_once("../tender/mpdf/mpdf.php");
 include "../finance/fin_loan/clsLoan.php";
 $objLoan = new clsLoan($con);
 include "../finance/dbFunctions.php";
 $db = new Dbfunctions($con);
 ?>
<?php
if(isset($_GET['id'])){
  $id = $_GET['id'];
  $get_data = mysqli_query($con,"SELECT x.*,y.* FROM module_approval_matrix x INNER JOIN module_approval_matrix_details y ON x.id = y.parent_id WHERE x.id = '$id'");
  $fetch = mysqli_fetch_object($get_data);
}else {
    echo "No data found";
}



 $mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 0,     // font size - default 0
 '',    // default font family
 10,    // margin_left
 10,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'L');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align:center; font-weight:bold; color:Tomato">
    <h2>APPROVAL DETAILS</h2>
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
  <div class="row">
    <div class="container" style="margin-top:30px;">
    <hr>
      <fieldset>
        <legend style="color:#5bc0de;margin-top:30px;font-weight:bold;">Primary Details</legend>
        <hr>
        <?php
          $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");
          $ftchmod = mysqli_fetch_object($getmod);
          echo "<b>Module : </b>".$ftchmod->menu_nme;
        ?>
        <br>
        <?php
          $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");
          $ftchsubmod = mysqli_fetch_object($getsubsubmod);
          echo "<b>Sub-Module : </b>".$ftchsubmod->menu_nme;
        ?>
        <br>
        <?php
          $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");
          $ftchsubmod = mysqli_fetch_object($getsubsubmod);
          echo "<b>Form Menu : </b>".$ftchsubmod->menu_nme;
        ?>
        <br>
        <?php 
          if ($fetch->audit_req == '1'){
            echo "<b>Auditor Req : </b>Yes";
          }else if ($fetch->audit_req == '0'){
            echo "<b>Auditor Req : </b>No";
          }else{
            echo "<b>Auditor Req : </b>Not Required";
          }
        ?>
        <br>
        <?php 
          if ($fetch->priority_req == '1'){
            echo "<b>Audit Priority : </b>High";
          }else if($fetch->priority_req == '2'){
            echo "<b>Audit Priority : </b>Medium";
          }else if($fetch->priority_req == '3'){
            echo "<b>Audit Priority : </b>Low";
          }else{
            echo "Not Required";
          }
        ?>
        <br>
        <?php 
          if ($fetch->final_stage_req == '1'){
            echo "<b>Required One Stage After Final : </b>Yes";
          }else if($fetch->final_stage_req == '0'){
            echo "<b>Required One Stage After Final : </b>No";
          }else{
            echo "<b>Required One Stage After Final : </b>Not Required";
          }
        ?>
        <br>
        <?php
          if ($fetch->financial_status == '1'){
            echo "<b>Finance Status : </b>Yes";
          }else if($fetch->financial_status == '0'){
            echo "<b>Finance Status : </b>No";
          }else{
            echo "<b>Finance Status : </b>Not Required";
          }
        ?>
        <br>
        <?php 
          if ($fetch->cash_range_req == '1'){
            echo "<b>Cash Range : </b>Yes";
          }else if($fetch->cash_range_req == '0'){
            echo "<b>Cash Range : </b>No";
          }else if($fetch->cash_range_req == ''){
            echo "<b>Cash Range : </b>Not Required";
          }
        ?>
        <br>
        <?php 
          $getcby = mysqli_query($con, "SELECT * FROM mstr_emp WHERE status='1' AND id = '$fetch->created_by'");
          $ftchcby = mysqli_fetch_object($getcby);
          echo "<b>Created By : </b>".$ftchcby->fullname;
        ?>
        <br>
        <?php 
          echo "<b>Created On : </b>".$fetch->created_on;
        ?>
      </fieldset>
      <br>
      <hr>
      <br>
      <fieldset>
        <legend style="color:#5bc0de;font-weight:bold;">Approval Details</legend>
        <hr>
        <div class="col-lg-12">
          <table class="table table-hover table-bordered" id="appstage" border="" style="margin-bottom: 0px;" width="100%">
            <thead>
              <tr class="bg-dark">
                <th>Sl.No.</th>
                <th>Min.Amt.</th>
                <th>Mix.Amt.</th>
                <th>Stage Name</th>
                <th>Position</th>
                <th>Approver</th>
                <th>Status</th>
                <th>TAT</th>
                <th>Aging</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $approval_stage_qry = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '".$id."'");
                $n=1; 
                while($getapproval=mysqli_fetch_array($approval_stage_qry)){
                  $min_amt = $getapproval['min_amt'];
                  $max_amt = $getapproval['max_amt'];
                  $stg_name = $getapproval['stage'];
                  $emp_type = $getapproval['emp_type'];
                  $approver = $getapproval['approver'];
                  $remarks = $getapproval['remarks'];
                  $tat = $getapproval['tat'];
                  $aging = $getapproval['aging'];
              ?>
                <tr>
                  <td style="text-align:center;"><?php echo $n; ?></td>
                  <td style="text-align:center;"><?php echo $min_amt; ?></td>
                  <td style="text-align:center;"><?php echo $max_amt; ?></td>
                  <td style="text-align:center;"><?php echo $stg_name; ?></td>
                  <td style="text-align:center;"><?php echo $emp_type; ?></td>
                  <td style="text-align:center;"><?php echo $approver; ?></td>
                  <td style="text-align:center;"><?php echo $remarks; ?></td>
                  <td style="text-align:center;"><?php echo $tat; ?></td>
                  <td style="text-align:center;"><?php echo $aging; ?></td>
                </tr>
              <?php  $n++; }?>
            </tbody>
          </table>
        </div>
      </fieldset>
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
$mpdf->Output("Approval-Matrix-Detail".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>