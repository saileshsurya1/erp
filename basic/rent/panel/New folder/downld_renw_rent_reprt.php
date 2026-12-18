<?php 
 error_reporting(0);
 require_once('../../auth.php');
 require_once('../../config.php');
 require_once("mpdf/mpdf.php");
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
if((isset($_GET['type'])) && $_GET['type']==1){
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Onging Rent Report
</div>');
}else{
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    Closed Rent Report
</div>');    
}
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
      $filename="ongoing_rent_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
            <?php
            if(isset($_GET['orgnstn_id'])){
            $orgnstn_id = $_GET['orgnstn_id'];
            }else{
            $orgnstn_id ="";  
            }
            
            if(isset($_GET['date1'])){
            $date1 = $_GET['date1'];
            }else{
            $date1 ="";  
            }
            if(isset($_GET['date2'])){
            $date2 = $_GET['date2'];
            }else{
            $date2 ="";  
            }       

        ?>
        <?php if($_GET['orgnstn_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($orgnstn_id!=""){
            $o_sql="SELECT * FROM `prj_organisation` WHERE `status` = '1' AND id='$orgnstn_id'";
                $result11 = mysqli_query($con,$o_sql);
                $fetch11=mysqli_fetch_object($result11);
        ?>
        <h5>Organisation:(<?php echo $fetch11->organisation;?>)</h5>
        
        <?php
        }
        ?>
        <?php
        if($date1 != "" && $date2 != ""){
        ?>
        <h5>From Date:(<?php echo $date1;?>) To Date:(<?php echo $date2;?>)</h5>
        <?php
        }
        ?>
        <?php
        }else{
        ?>
        <h5>Displaying Data Of Ongoing Rent Report</h5>
        <?php
        }
        ?>
    </h4>
    <table>
     	<thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>Sl. No.</th>
                <th>Rent Code</th>
                <th>Owner</th>
                <th>Organisation</th>
                <th>Project</th>
                <th>Sub Project</th>
                <th>Amount</th>
                <th>Start Dt.</th>
                <th>End Dt.</th>
            </tr>
        </thead>

    	<tbody>
          <?php
                        
            if(isset($_GET['orgnstn_id']) && $_GET['orgnstn_id']!=''){
            $orgnstn_id =  mysqli_real_escape_string($con, $_GET['orgnstn_id']);
            $srch_org_id="AND x.org_id=$orgnstn_id";
            }else{
            $srch_org_id="AND 1=1";   
            }   
            

            if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!='')
            {
            $date1=$_GET['date1'];
            $date2=$_GET['date2'];
            $dtstmt="AND DATE(x.rent_start_dt) BETWEEN '$date1' AND '$date2'";
            }else{
            $dtstmt="AND 1=1";    
            }
            echo $sql1="SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`status`='1' AND x.`ent_status`='1' AND x.`currenr_rent_status`='1' $srch_org_id $dtstmt";

            $ftqry = mysqli_query($con,$sql1);
            
            $i = 1;

           while ($fetch= mysqli_fetch_object($ftqry)) {
            ?>
            <tr class="cont">

                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->rent_code; ?></td>
                <td><?php echo $fetch->companynm; ?></td>
                <td><?php echo $fetch->organisation; ?></td>
                <td><?php echo $fetch->pname; ?></td>
                <td><?php echo $fetch->spname; ?></td>
                <td><?php echo $fetch->sd_amount; ?></td>
                <td><?php echo $fetch->rent_start_dt; ?></td>
                <td><?php echo $fetch->rent_end_dt; ?></td>
            </tr>
            <?php $i++;}?>
        </tbody>
    </table>
  </div>
 </div>
<?php }?>



<?php
    if((isset($_GET['type'])) && $_GET['type']==2){
      $filename="closed_rent_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
            <?php
            if(isset($_GET['orgnstn_id'])){
            $orgnstn_id = $_GET['orgnstn_id'];
            }else{
            $orgnstn_id ="";  
            }
            
            if(isset($_GET['date1'])){
            $date1 = $_GET['date1'];
            }else{
            $date1 ="";  
            }
            if(isset($_GET['date2'])){
            $date2 = $_GET['date2'];
            }else{
            $date2 ="";  
            }       

        ?>
        <?php if($_GET['orgnstn_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($orgnstn_id!=""){
            $o_sql="SELECT * FROM `prj_organisation` WHERE `status` = '1' AND id='$orgnstn_id'";
                $result11 = mysqli_query($con,$o_sql);
                $fetch11=mysqli_fetch_object($result11);
        ?>
        <h5>Organisation:(<?php echo $fetch11->organisation;?>)</h5>
        
        <?php
        }
        ?>
        <?php
        if($date1 != "" && $date2 != ""){
        ?>
        <h5>From Date:(<?php echo $date1;?>) To Date:(<?php echo $date2;?>)</h5>
        <?php
            }
        ?>
        <?php
        }else{
        ?>
        <h5>Displaying Data Of Ongoing Rent Report</h5>
        <?php
        }
        ?>
    </h4>
    <table>
        <thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>Sl. No.</th>
                <th>Rent Code</th>
                <th>Owner</th>
                <th>Organisation</th>
                <th>Project</th>
                <th>Sub Project</th>
                <th>Amount</th>
                <th>Start Dt.</th>
                <th>End Dt.</th>
            </tr>
        </thead>

        <tbody>
          <?php
                        
            if(isset($_GET['orgnstn_id']) && $_GET['orgnstn_id']!=''){
            $orgnstn_id =  mysqli_real_escape_string($con, $_GET['orgnstn_id']);
            $srch_org_id="AND x.org_id=$orgnstn_id";
            }else{
            $srch_org_id="AND 1=1";   
            }   
            

            if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!='')
            {
            $date1=$_GET['date1'];
            $date2=$_GET['date2'];
            $dtstmt="AND DATE(x.rent_start_dt) BETWEEN '$date1' AND '$date2'";
            }else{
            $dtstmt="AND 1=1";    
            }
            echo $sql1="SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`status`='1' AND x.`ent_status`='1' AND x.`currenr_rent_status`='2' $srch_org_id $dtstmt";

            $ftqry = mysqli_query($con,$sql1);
            
            $i = 1;

           while ($fetch= mysqli_fetch_object($ftqry)) {
            ?>
            <tr class="cont">

                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->rent_code; ?></td>
                <td><?php echo $fetch->companynm; ?></td>
                <td><?php echo $fetch->organisation; ?></td>
                <td><?php echo $fetch->pname; ?></td>
                <td><?php echo $fetch->spname; ?></td>
                <td><?php echo $fetch->sd_amount; ?></td>
                <td><?php echo $fetch->rent_start_dt; ?></td>
                <td><?php echo $fetch->rent_end_dt; ?></td>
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