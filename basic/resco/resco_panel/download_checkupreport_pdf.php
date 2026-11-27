<?php 
 require_once('../../auth.php');
 require_once('../../config.php');
 require_once("../../tender/mpdf/mpdf.php");
 include "../../finance/fin_loan/clsLoan.php";
 $objLoan = new clsLoan($con);
 include "../../finance/dbFunctions.php";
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
    RESCO - Check-up Report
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
            $spname = $_GET['spname'];
            $sql= "SELECT fullname FROM mstr_emp y WHERE id = $spname";
            $qry= mysqli_query($con, $sql);
            $fetch2=mysqli_fetch_object($qry);
            ?>
            <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <?php
                if(isset($_GET['spname'])){
                    echo "Displaying Data Of : ($fetch2->fullname)";
                }else{
                    echo "No data to show";
                }
                ?>
            </h4>
            <?php
                // if(isset($_GET['search_sbmt']))
                // {
                if(isset($_GET['spname']) && $_GET['spname'] !="") {
                    $spname = $_GET['spname'];
                    $spnameS = "x.person_assigned = '$spname'"; 
                }
                else{$spnameS = '1=1';}

                $result = mysqli_query($con,"SELECT x.* FROM resco_assignment x,mstr_emp y WHERE x.checkup_cleaning ='yes' AND x.status ='1' AND x.person_assigned = y.id AND $spnameS GROUP BY x.person_assigned");
                
                // } else{
                // $result = mysqli_query($con,"SELECT * FROM `resco_assignment` WHERE `checkup_cleaning` ='yes' AND `status` ='1' GROUP BY `person_assigned`");
                // }  
            ?>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="datatable">
                        <thead> 
                        <tr> 
                            <th>SlNO</th>
                            <th>Assigned Operator</th>
                            <th>Assigned Sites</th>
                            <th>Total Unit</th>
                        </tr> 
                        </thead> 
                        <tbody>
                            <?php
                            $query = mysqli_num_rows($result);
                            if($query == 0){ // Set For Record Not Found
                                $Error_message="NO RECORDS FOUND.";
                            }
                            $a=1; 
                            while($fetch_prj=mysqli_fetch_object($result))
                            {
                                ?>
                                <tr>
                                <td><?php echo $a; ?></td>
                                <td>
                                    <?php 
                                    $emp_name = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$fetch_prj->person_assigned' AND `status` = '1'");
                                    $fetch_emp_name = mysqli_fetch_object($emp_name);
                                    echo $fetch_emp_name->fullname;
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    $total_site = mysqli_query($con,"SELECT * FROM `resco_assignment` WHERE `checkup_cleaning` ='yes' AND `person_assigned` = '$fetch_prj->person_assigned' AND `status` ='1'");
                                    echo $total_count = mysqli_num_rows($total_site);

                                    ?>
                                </td>
                                <td><?php echo $total_count;?> </td>
                                </tr>
                                <?php $a++; 
                            }?>
                        </tbody>
                    </table>
                </div>         <!-- //.table-responsive -->
            </div>          <!-- //.panel-body -->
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
$mpdf->Output("Resco-Checkup-Operator-Report".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>
