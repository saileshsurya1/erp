<?php 
 error_reporting(0);
 require_once('../../auth.php');
 require_once('../../config.php');
 require_once("../../tender/mpdf/mpdf.php");
 //require_once('function.php');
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
    Rate Chart Report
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
    <?php
    if((isset($_GET['type'])) && $_GET['type']==1){
      $filename="rate_chart_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
        <?php
            if(isset($_GET['mtrl_id']) && $_GET['mtrl_id']!=""){
            $mtrl_id = $_GET['mtrl_id'];
            }else{
            $mtrl_id ="";  
            }
            if(isset($_GET['yearpicker']) && $_GET['yearpicker']!=""){
            $yr = $_GET['yearpicker'];
            }else{
            $yr ="";  
            }

            if($mtrl_id!=""){
                    $p_sql="SELECT * FROM `prj_material` WHERE status='1' AND id='$mtrl_id'";
                    $result10 = mysqli_query($con,$p_sql);
                    $fetch10=mysqli_fetch_object($result10);
            }
                    

        ?>
        <?php if($_GET['mtrl_id'] != "" || $_GET['yearpicker'] != ""){?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($yr!=""){
        ?>
        <h5>Year:(<?php echo $yr;?>)</h5>
        <?php
        }
        if($mtrl_id!=""){
        ?>
        <h5>Material Name:(<?php echo $fetch10->material_name;?>)
        
        <?php
            }
        }
        ?>
    </h4>
    <table>
     	<thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>Sl. No.</th>
                <th>Materials</th>
                <th>Jan</th>
                <th>Feb</th>
                <th>Mar</th>
                <th>April</th>
                <th>May</th>
                <th>June</th>
                <th>July</th>
                <th>Aug</th>
                <th>Sep</th>
                <th>Oct</th>
                <th>Nov</th>
                <th>Dec</th>
            </tr>
        </thead>

    	<tbody>
          <?php
                        
            if(isset($_GET['mtrl_id']) && $_GET['mtrl_id']!="") // For Search

            {
            $mtrl_id = mysqli_real_escape_string($con,$_GET['mtrl_id']);
            $yr = $_GET['yearpicker'];  // Prevent SQL-Injection
            $test = "SELECT a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id AND a.`matid`='$mtrl_id' and YEAR(z.`created_on`)='$yr' UNION SELECT t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` AND t.`material_id`='$mtrl_id' and YEAR(s.`created_on`)='$yr' and s.`status`='1' ";
            // echo  $test;exit;

            }

            else{
            $yr = $_GET['yearpicker']; 
            $test = "SELECT a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and YEAR(z.`created_on`)='$yr'  UNION SELECT t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and YEAR(s.`created_on`)='$yr'  and s.`status`='1' ";
            }

            $result = mysqli_query($con,$test); 

            $i=1; 
            while($fetchp=mysqli_fetch_object($result))
            {
            ?>
            <tr class="cont">
                <td><?php echo $i; ?></td>
                <td>
                <?php $mname = mysqli_query($con,"SELECT * FROM `prj_material` WHERE `id`=".$fetchp->matid) ;
                $mtft = mysqli_fetch_object($mname);
                ?><b><?php echo $mtft->material_name;?></b>
                </td>
                <td><?php $test2 = "SELECT  L.created_on,L.rate,L.matid From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='01' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='01' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                // echo $test2;exit;
                $result2 = mysqli_query($con,$test2);
                if($rw = mysqli_num_rows($result2) > 0){
                $fetchp2=mysqli_fetch_object($result2);
                echo 'RS:'.$fetchp2->rate; }?>
                </td>
                <td><?php $testfeb = "SELECT  L.created_on,L.rate,L.matid From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='02' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='02' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultfeb = mysqli_query($con,$testfeb);
                if($rwfeb = mysqli_num_rows($resultfeb) > 0){
                $fetchpfeb=mysqli_fetch_object($resultfeb);

                echo 'RS: '.$fetchpfeb->rate; }?>
                </td>
                <td>
                <?php $testmar = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='03' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='03' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultmar = mysqli_query($con,$testmar);
                if($rwmar = mysqli_num_rows($resultmar) > 0){
                $fetchpmar=mysqli_fetch_object($resultmar);

                echo 'RS: '.$fetchpmar->rate; }?>
                </td>
                <td>
                <?php $testapr = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='04' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='04' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultapr = mysqli_query($con,$testapr);
                if($rwapr = mysqli_num_rows($resultapr) > 0){
                $fetchpapr=mysqli_fetch_object($resultapr);

                echo 'RS: '.$fetchpapr->rate; }?>
                </td>
                <td>
                <?php $testmay = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='05' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='05' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultmay = mysqli_query($con,$testmay);
                if($rwmay = mysqli_num_rows($resultmay) > 0){
                $fetchpmay=mysqli_fetch_object($resultmay);

                echo 'RS: '.$fetchpmay->rate; }?>
                </td>
                <td>
                <?php $testjun = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='06' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='06' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultjun = mysqli_query($con,$testjun);
                if($rwjun = mysqli_num_rows($resultjun) > 0){
                $fetchpjun=mysqli_fetch_object($resultjun);

                echo 'RS: '.$fetchpjun->rate; }?>
                </td>
                <td>
                <?php $testjul = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='07' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='07' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultjul = mysqli_query($con,$testjul);
                if($rwjul = mysqli_num_rows($resultjul) > 0){
                $fetchpjul=mysqli_fetch_object($resultjul);

                echo 'RS: '.$fetchpjul->rate; }?>
                </td>
                <td>
                <?php $testaug = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='08' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='08' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultaug = mysqli_query($con,$testaug);
                if($rwaug = mysqli_num_rows($resultaug) > 0){
                $fetchpaug=mysqli_fetch_object($resultaug);

                echo 'RS: '.$fetchpaug->rate; }?>
                    
                </td>
                <td>
                <?php $testsep = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='09' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='09' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultsep = mysqli_query($con,$testsep);
                if($rwsep = mysqli_num_rows($resultsep) > 0){
                $fetchpsep=mysqli_fetch_object($resultsep);

                echo 'RS: '.$fetchpsep->rate; }?>

                </td>
                <td>
                <?php $testoct = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='10' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='10' and YEAR(s.`created_on`)='$yr'  ) AS  L    order by L.created_on desc"; 
                $resultoct = mysqli_query($con,$testoct);
                if($rwoct = mysqli_num_rows($resultoct) > 0){
                $fetchpoct=mysqli_fetch_object($resultoct);

                echo 'RS: '.$fetchpoct->rate; }?>
                    
                </td>
                <td>
                <?php $testnov = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='11' and YEAR(z.`created_on`)='$yr'   UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='11' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultnov = mysqli_query($con,$testnov);
                if($rwnov = mysqli_num_rows($resultnov) > 0){
                $fetchpnov=mysqli_fetch_object($resultnov);

                echo 'RS: '.$fetchpnov->rate; }?>
                    
                </td>
                <td>
                <?php $testdec = "SELECT  L.created_on,L.rate,L.matid
                From    ( SELECT z.created_on,a.rate,a.matid FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->matid' and MONTH(z.`created_on`)='12' and YEAR(z.`created_on`)='$yr'  UNION SELECT s.`created_on`,t.rate,t.material_id FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->matid' and MONTH(s.`created_on`)='12' and YEAR(s.`created_on`)='$yr' ) AS  L    order by L.created_on desc"; 
                $resultdec = mysqli_query($con,$testdec);
                if($rwdec = mysqli_num_rows($resultdec) > 0){
                $fetchpdec=mysqli_fetch_object($resultdec);

                echo 'RS: '.$fetchpdec->rate; }?>
                    
                </td>
            </tr>
            <?php $i++;}?>
        </tbody>
    </table>
  </div>
 </div>
<?php }?>
</body>

</html>
<?php
//exit;
$content = ob_get_contents();
ob_end_clean();

//call watermark content aand image
$mpdf->SetWatermarkText('Surya International');
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;
$mpdf->WriteHTML($content);


//save the file put which location you need folder/filname
$mpdf->Output("$filename".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
//$mpdf->Output();


?>