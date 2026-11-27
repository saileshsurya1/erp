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
<div style="text-align:center; font-weight:bold;">
    <h2>Manage Approval - Business Unit Details</h2>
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
    <br>
    <div class="panel-body">
        <div class="table-responsive">
            <?php 
                if(isset($_GET['uname'])){
                    $uname = $_GET['uname'];
                    echo "Unit Name : <b> $uname</b>";
                }
            ?><br>
            <?php 
                if(isset($_GET['prps'])){
                    $prps = $_GET['prps'];
                    echo "Purpose : <b>$prps</b>";
                }
            ?><br>
            <?php 
                if(isset($_GET['cby'])){
                    $cby = $_GET['cby'];
                    $qry= mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $cby");
                    $fetch=mysqli_fetch_object($qry);
                    echo "Created By : <b>$fetch->fullname</b>";
                }
            ?><br>
            <?php 
                if(isset($_GET['date1']) && isset($_GET['date2'])){
                    $date1 = $_GET['date1'];
                    $date2 = $_GET['date2'];
                    echo "Date Range of : <b>$date1</b> _&_ <b>$date2</b>";
                }
            ?>
            <br>
                
            </h4><br>
            <?php
                if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != "" && $_GET['date2'] != ""){ //c1
                    $date1=$_GET['date1'];
                    $date2=$_GET['date2'];
                    $dateS = "CAST(created_on AS date) BETWEEN '$date1' AND '$date2'"; 
                }
                else{$dateS = '1=1';}

                if(isset($_GET['uname']) && $_GET['uname'] !=""){ //c2
                    $uname=$_GET['uname'];
                    $unameS = "unit_name = '$uname'";
                }else{$unameS = '1=1';}

                if(isset($_GET['prps']) && $_GET['prps'] !=""){ //c3
                    $prps=$_GET['prps'];
                    $prpsS = "purpose = '$prps'";
                }else{$prpsS = '1=1';}

                  if(isset($_GET['cby']) && $_GET['cby'] !=""){ //c4
                    $cby=$_GET['cby'];
                    $cbyS = "created_by = '$cby'";
                }else{$cbyS = '1=1';}

                  

            ?>
            <table class="table table-striped" id="datatable" bordered="1">
                <thead> 
                    <tr style="background-color:tomato;text-align: center;"> 
                        <th>SlNO</th>
                        <th>Unit Name</th>
                        <th>Purpose</th>
                        <th>Created On</th>
                        <th>Created BY</th>
                    </tr> 
                </thead> 
                <tbody>
                    <?php

                    $sql= "SELECT * FROM `module_bsns_unit` WHERE $dateS AND $unameS AND $prpsS AND $cbyS AND`status` = '1' ORDER BY id DESC";

                    // echo $res;exit;
                    $query= mysqli_query($con, $sql);

                    $i=1; 
                    $result = mysqli_num_rows($query);
                    if($result == 0){ // Set For Record Not Found
                    $Error_message="NO RECORDS FOUND.";
                    }
                    while($fetch=mysqli_fetch_object($query))
                    { ?>
                        <tr>  
                        <td><?php echo $i;?></td> 
                          <td><?php echo $fetch->unit_name;?></td> 
                          <td><?php echo $fetch->purpose;?></td>
                          <td><?php echo $fetch->created_on;?></td>
                          <td>
                            <?php 
                              $unit_created = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id ='$fetch->created_by'");
                              $fetch_bsns_unit = mysqli_fetch_object($unit_created);
                              echo $fetch_bsns_unit->fullname;
                            ?>
                          </td>                        </tr>
                        <?php $i++; 
                    } ?>
                </tbody>
            </table>
        </div>         <!-- //.table-responsive -->
    </div>            <!-- //.panel-body -->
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
$mpdf->Output("Mstr_Approval-BusinessUnit".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>