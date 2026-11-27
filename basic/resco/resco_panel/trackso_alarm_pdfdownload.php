<?php 
 //error_reporting(0);
 require_once('../../auth.php');
 require_once('../../config.php');
 require_once("../../tender/mpdf/mpdf.php");
 error_reporting(E_ERROR | E_PARSE);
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
    Time Based Pr Report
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
                        //  foreach ($_GET['site_id'] as $siteid){
                        //   print_r($siteid);exit;
                        //  }
                         $site_id = $_SESSION['site_id'];
                         $date1 = date("Y-m-d", strtotime($_GET['date1']));
                         $date2 = date("Y-m-d", strtotime($_GET['date2']));
                         $prj = mysqli_query($con,"SELECT x.`site_name` FROM `resco_site` x WHERE x.`site_key` = '$site_id'");
                         $prjname = mysqli_fetch_object($prj);
                         ?>
                         <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                         <?php if(isset($_GET['site_id'])&&$_GET['date1']=="" )
                         {echo "Displaying Data Of : ($prjname->site_name)";} 
                         else if(isset($_GET['date1']) && $_GET['site_id']=="" ) 
                         {
                         echo "Displaying From Date : ($date1) To Date : ($date2) ";
                         }
                         else if(isset($_GET['site_id'])&&isset($_GET['date1'])&&isset($_GET['date2'])){
                         echo "Displaying Data Of : ($prjname->site_name) From Date :($date1) To :($date2)";
                         }else{
                         echo "No data to show";
                         }
                        ?></h4>
   
<table border="1px solid" class="table table-striped w-100" id="bnkaccs">
                <thead style="background-color:#bec3ac;">
                   <tr>
                        <th>Sl No.</th>
                        <th>START TIME</th>
                        <th>END TIME</th>
                        <th>SITE KEY</th>
                        <th>SITE NAME</th>
                        <th>UNIT KEY</th>
                        <th>UNIT NAME</th>
                        <th>FAULT CODE</th>
                        <th>DESCRIPTION</th>
                  </tr>
                </thead>
                    <?php
    
                      $site_id = $_SESSION['site_id'];
                      $date1 = date("Y-m-d", strtotime($_GET['date1']));
                      $date2 = date("Y-m-d", strtotime($_GET['date2']));  

                      $search='&site_id='.$site_id.'&date1='.$date_1.'&date2='.$date_2.'&search='.$search;
                        if(isset($_GET['date1']) && $_GET['date1']!=''){
                            $date1=$_GET['date1'];
                            $date2=$_GET['date2'];
                            $dtstmt="WHERE DATE(resco_tracso_alaram_data.start_time) BETWEEN '$date1' AND '$date2'";
                        }else $dtstmt="WHERE 1=1";
                        if(!isset($_SESSION['site_id'])){
                        $siteqry="1=1";
                        }else{
                        foreach ($_SESSION['site_id'] as $siteid){
                            $siteqry=$siteqry." OR site_key='".$siteid."'";
                        }
                        $siteqry=ltrim($siteqry,' OR ');
                        }
                            $alaramdetails="SELECT * FROM `resco_tracso_alaram_data` $dtstmt AND ( $siteqry)";
                            $alaramdetailsqry=mysqli_query($con,$alaramdetails);
                      
                        ?>
                    
                    <tbody>
                                <?php 
                                    $i=0;
                                    while($alaramdetailsql =mysqli_fetch_object($alaramdetailsqry))
                                    {
                                    $i++;
                                ?>
                                <?php // if($checkrowkey >0){ ?>
                                    <tr>
                                        <td><?php  echo $i; ?></td> 
                                        <td><?php echo $alaramdetailsql->start_time; ?></td>  
                                        <td><?php echo $alaramdetailsql->end_time; ?></td>  
                                        <td><?php echo $alaramdetailsql->site_key; ?></td>  
                                        <td><?php echo $alaramdetailsql->sitename; ?></td>  
                                        <td><?php echo $alaramdetailsql->unit_key; ?></td>  
                                        <td><?php echo $alaramdetailsql->unitname; ?></td>  
                                        <td><?php echo $alaramdetailsql->Fault_Code; ?></td>  
                                        <td><?php echo $alaramdetailsql->description; ?></td>  
                                        
                                    </tr>
                                    <?php } ?>
                           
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
$mpdf->Output("Time_Based_Pr_report".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
$mpdf->Output();


?>