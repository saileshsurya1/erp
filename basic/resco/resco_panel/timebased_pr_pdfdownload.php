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
                         $site_id = $_GET['site_id'];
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
   
   <table class="table table-striped table-bordered" id="bnkaccs">
                    <thead>
                      <tr>
                        <th>Sl No.</th>
                        <th>PROJECT NAME</th>
                        <th>OUTAKER NAME(SITES)</th>
                        <th>SITE KEY</th>
                        <th>PLANT CAPACITY</th>
                        <th>STATE</th>
                        <th>CITY</th>
                        <th>Date Wise</th>
                        
                      </tr>
                    </thead>
                    <tbody>
                          
                            <?php
                            $site_id = $_GET['site_id'];
                            $date1 = date("Y-m-d", strtotime($_GET['date1']));
                            $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                        
                            if(isset($_GET['date1']) && $_GET['date1']!=''){
                                $date1=$_GET['date1'];
                                $date2=$_GET['date2'];
                                $dtstmt="WHERE DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date1' AND '$date2'";
                            }else $dtstmt="WHERE 1=1";
                        
                            if(isset($_GET['site_id']) && $_GET['site_id']!=''){
                                $site_id=$_GET['site_id'];
                                $site="AND y.id='$site_id'";
                            }else $site="AND 1=1";
                            
                
                            $sql2="SELECT  site_key,site_name FROM resco_tracso_unit";
                            $sites=mysqli_query($con,$sql2);
                            $sitedetials =mysqli_fetch_object($sites);
                        
                            $sql3="SELECT unit_key,unit_nm FROM resco_tracso_unit WHERE site_key= '$sitedetials->site_key' AND unit_category_name='Inverter'";
                            $units=mysqli_query($con,$sql3);
                            $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco'
                             AND x.status = '1' AND y.status = '1' $site";
                            $result=mysqli_query($con,$res);

                            $i=0;
                            while($sitedetails =mysqli_fetch_object($result))
                            {
                            $i++;
                            ?>
                                    <tr>
                                            
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $sitedetails->pname; ?></td>  
                                            <td><?php echo $sitedetails->spname; ?></td> 
                                            <?php  
                                            $fetchdevicekey= "SELECT resco_device_details.device_key,resco_tracso_unit.site_key FROM `resco_device_details` 
                                            LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_device_details.device_key
                                            WHERE resco_device_details.project= '$sitedetails->prjid' AND resco_device_details.sub_project = '$sitedetails->yid'
                                             AND resco_device_details.status = '1' ORDER BY resco_device_details.id ASC";
                                            $fetchdevicekeysql=mysqli_query($con,$fetchdevicekey);
                                            $fetchdevicekeyqry=mysqli_fetch_object($fetchdevicekeysql);

                                            $inverter_capacity = mysqli_query($con,"SELECT SUM(`ac_capacity`) as `total_capacity` FROM `resco_device_details` 
                                            WHERE `project`='$sitedetails->prjid' AND `sub_project` = '$sitedetails->yid'  AND `category` = 'Inverter'");
                                            $invertercapacityqry=mysqli_fetch_object($inverter_capacity);

                                                
                                                ?>
                                            <td><span style="color:green;"><b><?php echo $fetchdevicekeyqry->site_key; ?></b></span> </td>  
                                            <td>
                                                <span style="color:green;"><b><?php 
                                                            echo $invertercapacityqry->total_capacity;  
                                                ?></b>
                                                </span>
                                            </td>  
                                            
                                            <td></td>  
                                            <td></td> 
                                
                                            <td>
                                            <table class="table-bordered w-100">
                                                <thead class="py-2">
                                                        <tr>
                                                            <th>Date</th>
                                                            <!-- <th>Unit Key</th> -->
                                                            <th>INSTANT P.R</th>
                                                            <th>DAY P.R</th>
                                                            <th>MONTH P.R</th>
                                                            <th>YEAR P.R</th>
                                                            <th>S.Y</th>
                                                            <th>CUF</th>
                                                            <th>Action</th>
                                                        </tr>
                                                </thead>
                                                <tbody class="py-2">
                                                <?php
                                                        $from_date=date_create($date1);
                                                        $to_date=date_create($date2);
                                                        $sumofsumofdaypr=0;
                                                        $diff=date_diff($from_date,$to_date);
                                                        $diffcal= $diff->format("%a");
                                                        $difference=$diffcal+1;
                                                        $countmonth=0;
                                                        $countyear=0;
                                                        $countsy=0;
                                                        $countcuf=0;
                                    for($j=0;$j<$difference;$j++)
                                    {
                                      
                                      if($j == 0){
                                        $date=$date1;
                                      }else{
                                        $date=date('Y-m-d', strtotime($date1 . '+'.$j.' day'));
                                      }
                                      $fetchtimebasedpr="SELECT instantpr,daypr,monthpr,yearpr,sy,cuf  FROM `resco_timebased_pr`
                                      WHERE site_key = '$fetchdevicekeyqry->site_key'
                                      AND DATE(Trackso_Date) BETWEEN '$date' AND '$date'
                                      ORDER BY Trackso_Date DESC LIMIT 1";
                                      $fetchtimebasedprsql=mysqli_query($con,$fetchtimebasedpr);
                                      $fetchtimebasedprqry =mysqli_fetch_object($fetchtimebasedprsql);

                                                ?>
                                                <tr>
                                                    <td><?php echo $date; ?></td>
                                                    <td><?php 
                                                    if($fetchdevicekeyqry->site_key != ""){
                                                      echo number_format($fetchtimebasedprqry->instantpr,2); 
                                                    }else{
                                                      echo "0.00";
                                                    }
                                                    ?></td> 
                                                    <td><?php 
                                                    if($fetchdevicekeyqry->site_key != ""){
                                                    echo number_format($fetchtimebasedprqry->daypr,2);
                                                    }else{
                                                      echo "0.00";
                                                    }
                                                     ?></td>  
                                  
                                                    <?php if($fetchdevicekeyqry->site_key != ""){
                                                      $countmonth =  $countmonth + number_format($fetchtimebasedprqry->monthpr,2) ;?>
                                                      
                                                    <?php if($j == $difference-1){ ?>
                                                      <td>
                                                        <?php echo  $countmonth ;?>
                                                      </td> 
                                                    <?php }else{
                                                    echo '<td ></td >';
                                                    } ?>
                                                    <?php
                                                    } else{ ?>
                                                    <td>0.00</td>
                                                    <?php } ?>
                                                    <?php if($fetchdevicekeyqry->site_key != "") {
                                                    $countyear=$countyear+number_format($fetchtimebasedprqry->yearpr,2);?>
                                                    <?php if($j == $difference-1){ ?>
                                                    <td ><?php echo $countyear;?></td> 
                                                    <?php }else{
                                                    echo '<td ></td >';
                                                    } ?>
                                                      <?php
                                                    } else{?>
                                                    <td>0.00</td>
                                                    <?php } ?>

                                                    <?php if($fetchdevicekeyqry->site_key != "") {
                                                    $countsy=$countsy+number_format($fetchtimebasedprqry->sy,2);?>
                                                    <?php if($j == $difference-1){ ?>
                                                    <td ><?php echo $countsy;?></td> 
                                                    <?php }else{
                                                    echo '<td ></td >';
                                                    } ?>
                                                      <?php
                                                    } else{?>
                                                    <td>0.00</td>
                                                    <?php } ?>
                                                    <?php if($fetchdevicekeyqry->site_key != "") {
                                                    $countcuf=$countcuf+number_format($fetchtimebasedprqry->cuf,2);?>
                                                    <?php if($j == $difference-1){ ?>
                                                    <td ><?php echo $countcuf;?></td> 
                                                    <?php }else{
                                                    echo '<td ></td >';
                                                    } ?>
                                                      <?php
                                                    } else{?>
                                                    <td>0.00</td>
                                                    <?php } ?>

                                                    <td><a href="viewdetailsitespr.php?site_id=<?php echo $sitedetails->yid; ?>&p_id=<?php echo $sitedetails->xid;?>&date1=<?php echo $date;?>&date2=<?php echo $date;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>SITE DETAILS</b></a></td> 
                                                </tr>
                                  
                                      
                                      <?php
                                    }  
                                                                                                                 
                                                ?> 
                                                    
                                                        
                                                </tbody>
                                            </table>
                                        </td>  
                                    
                                    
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