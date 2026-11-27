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
    <h2>Manage Approval - Project Assign</h2>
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
                if(isset($_GET['pname'])){
                    $pname = $_GET['pname'];
                    $qry= mysqli_query($con, "SELECT * FROM prj_project WHERE id = $pname");
                    $fetch=mysqli_fetch_object($qry);
                    echo "Project Name : <b>$fetch->pname</b>";
                }
            ?><br>
            <?php 
                if(isset($_GET['spname'])){
                    $spname = $_GET['spname'];
                    $qry= mysqli_query($con, "SELECT * FROM prj_subproject WHERE id = $spname");
                    $fetch=mysqli_fetch_object($qry);
                    echo "Sub-Project Name : <b>$fetch->spname</b>";
                }
            ?><br>
            <?php 
                if(isset($_GET['uname'])){
                    $uname = $_GET['uname'];
                    $qry= mysqli_query($con, "SELECT * FROM module_bsns_unit WHERE id = $uname");
                    $fetch=mysqli_fetch_object($qry);
                    echo "Unit Name : <b>$fetch->unit_name</b>";
                }
            ?><br>
            <?php 
                if(isset($_GET['zname'])){
                    $zname = $_GET['zname'];
                    $qry= mysqli_query($con, "SELECT * FROM module_zone WHERE id = $zname");
                    $fetch=mysqli_fetch_object($qry);
                    echo "Zone Name : <b>$fetch->zone_name</b>";
                }
            ?><br>
            <?php 
                if(isset($_GET['segname'])){
                    $segname = $_GET['segname'];
                    $qry= mysqli_query($con, "SELECT * FROM module_segment WHERE id = $zname");
                    $fetch=mysqli_fetch_object($qry);
                    echo "Segment Name : <b>$fetch->segment_name</b>";
                }
            ?><br>
            <?php 
                if(isset($_GET['facname'])){
                    $facname = $_GET['facname'];
                    $qry= mysqli_query($con, "SELECT * FROM crmwtp_factory WHERE id = $facname");
                    $fetch=mysqli_fetch_object($qry);
                    echo "Factory Name : <b>$fetch->factory_name</b>";
                }
            ?><br>
            <?php 
                if(isset($_GET['assn_by'])){
                    $assn_by = $_GET['assn_by'];
                    $qry= mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $assn_by");
                    $fetch=mysqli_fetch_object($qry);
                    echo "Assigned By : <b>$fetch->fullname</b>";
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
                }else{$dateS = '1=1';}

                if(isset($_GET['zname']) && $_GET['zname'] !=""){ //c2
                    $zname=$_GET['zname'];
                    $znameS = "zone_id = '$zname'";
                }else{$znameS = '1=1';}
                  
                if(isset($_GET['uname']) && $_GET['uname'] !=""){ //c2
                    $uname=$_GET['uname'];
                    $unameS = "bsnsunit_id = '$uname'";
                }else{$unameS = '1=1';}

                if(isset($_GET['pname']) && $_GET['pname'] !=""){ //c5
                    $pname=$_GET['pname'];
                    $pnameS = "prj_id = '$pname'";
                }else{$pnameS = '1=1';}

                if(isset($_GET['spname']) && $_GET['spname'] !=""){ //c5
                    $spname=$_GET['spname'];
                    $spnameS = "subprj_id = '$spname'";
                }else{$spnameS = '1=1';}

                if(isset($_GET['assn_by']) && $_GET['assn_by'] !=""){ //c5
                    $assn_by=$_GET['assn_by'];
                    $assn_byS = "assign_by = '$assn_by'";
                }else{$assn_byS = '1=1';}
                  

            ?>
            <table class="table table-striped" id="datatable" bordered="1">
                <thead> 
                    <tr style="background-color:tomato;text-align: center;"> 
                        <th>SlNO</th>
                        <th>Project</th>
                        <th>Sub-Project</th>
                        <th>Business Unit</th>
                        <th>Zone</th>
                        <th>Assigned By</th>
                        <th>Assigned On</th>
                    </tr> 
                </thead> 
                <tbody>
                    <?php

                    $sql= "SELECT * FROM `module_prj_assignment` WHERE $dateS AND $unameS AND $znameS AND $pnameS AND $spnameS AND $assn_byS AND `status` = '1' ORDER BY id DESC";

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
                            <td>
                                <?php 
                                $project = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id ='$fetch->prj_id'");
                                $fetch_project = mysqli_fetch_object($project);
                                echo $fetch_project->pname;
                                ?>
                            </td> 
                            <td>
                                <?php 
                                $sub_project = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id ='$fetch->subprj_id'");
                                $fetch_sub_project = mysqli_fetch_object($sub_project);
                                echo $fetch_sub_project->spname;
                                ?>
                            </td>
                            <td>
                                <?php 
                                $unit_created = mysqli_query($con,"SELECT * FROM `module_bsns_unit` WHERE id ='$fetch->bsnsunit_id'");
                                $fetch_bsns_unit = mysqli_fetch_object($unit_created);
                                echo $fetch_bsns_unit->unit_name;
                                ?>
                            </td>
                            <td>
                                <?php 
                                $zone = mysqli_query($con,"SELECT * FROM `module_zone` WHERE id ='$fetch->zone_id'");
                                $fetch_zone = mysqli_fetch_object($zone);
                                echo $fetch_zone->zone_name;
                                ?>
                            </td>
                            <td>
                                <?php 
                                $assign_by = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE id ='$fetch->assign_by'");
                                $fetch_assign_by = mysqli_fetch_object($assign_by);
                                echo $fetch_assign_by->fullname;
                                ?>
                            </td>
                            <td><?php echo $fetch->created_on;?></td>
                        </tr>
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
$mpdf->Output("Mstr_Approval-Project-Assign".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>