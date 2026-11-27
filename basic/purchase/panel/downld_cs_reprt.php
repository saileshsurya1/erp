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
if((isset($_GET['type']))){
    if($_GET['type']==3){
    $mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: bold;">
        CS Pending Approval Details
    </div>');
    // Set a simple Footer including the page number
    }elseif($_GET['type']==4){
    $mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: bold;">
        CS Details
    </div>');
    }
    elseif($_GET['type']==5){
    $mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: bold;">
        Reopened CS Details
    </div>');
    }
    elseif($_GET['type']==1){
    $mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: bold;">
        CS Request Report
    </div>');
    }
    elseif($_GET['type']==2){
    $mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: bold;">
        CS Pending Details
    </div>');
    }
}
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
      $filename="cs_pend_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
        <?php
            if(isset($_GET['project_id']) && $_GET['project_id']!=""){
            $project_id = $_GET['project_id'];
            }else{
            $project_id ="";  
            }

            if($project_id!=""){
                    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
                    $result10 = mysqli_query($con,$p_sql);
                    $fetch10=mysqli_fetch_object($result10);
            }

        ?>
        <?php if($_GET['project_id'] != ""){?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($project_id!=""){
        ?>
        <h5>Project Name:(<?php echo $fetch10->pname;?>)</h5>
        <?php
            }
        }
        ?>
    </h4>
    <table>
        <thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>Sl. No.</th>
                <th>RFQ No.</th>
                <th>Project Type</th>
                <th>Project</th>
                <th>No Of Quotations</th>
            </tr>
        </thead>

        <tbody>
          <?php
                        
            if(isset($_GET['project_id']) && $_GET['project_id']!=''){
            $project_id=$_GET['project_id'];
            $srch_pct_id="x.prj_id='$project_id'";
            }else{
            $srch_pct_id="1=1";   
            }

            $sql="SELECT x.*,y.`pname`, z.`prj_type` as ptype FROM `prj_rfq` x, `prj_project` y, `mstr_rate_rqst_type` z WHERE x.`prj_id`=y.`id` AND x.`prj_type`= z.`id` AND $srch_pct_id ORDER BY x.`id` DESC";

            $ftqry = mysqli_query($con,$sql);
            
            $i = 1;
            while ($fetch=mysqli_fetch_object($ftqry)) {
            ?>

            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->rfq_no;?></td>
                <td><?php echo $fetch->ptype;?></td>
                <td><?php echo $fetch->pname;?></td>    
                <td>
                <?php $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);

                $cntftch = mysqli_fetch_object($cntqry);
                echo $cntftch->num; ?>
                </td>
            </tr>
            <?php $i++;} ?>
        </tbody>
    </table>
  </div>
 </div>
<?php }?>

<?php
    if((isset($_GET['type'])) && $_GET['type']==2){
      $filename="cs_pend_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
        <?php
            if(isset($_GET['project_id']) && $_GET['project_id']!=""){
            $project_id = $_GET['project_id'];
            }else{
            $project_id ="";  
            }

            if($project_id!=""){
                    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
                    $result10 = mysqli_query($con,$p_sql);
                    $fetch10=mysqli_fetch_object($result10);
            }

        ?>
        <?php if($_GET['project_id'] != ""){?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($project_id!=""){
        ?>
        <h5>Project Name:(<?php echo $fetch10->pname;?>)</h5>
        <?php
            }
        }
        ?>
    </h4>
    <table>
        <thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>Sl. No.</th>
                <th>RFQ No.</th>
                <th>Project Type</th>
                <th>Project</th>
                <th>No Of Quotations</th>
            </tr>
        </thead>

        <tbody>
          <?php
                        
            if(isset($_GET['project_id']) && $_GET['project_id']!=''){
            $project_id=$_GET['project_id'];
            $srch_pct_id="x.prj_id='$project_id'";
            }else{
            $srch_pct_id="1=1";   
            }

            $rf_qry = mysqli_query($con,"SELECT * FROM `prj_cs_approval` WHERE status='1'");

            // if(mysqli_num_rows($rf_qry) > 0){
            while($mtrl=mysqli_fetch_object($rf_qry)){ 

            $rfq_no_ref[] = $mtrl->rfq_no;
            $rfrn = implode(",",$rfq_no_ref);
             //echo $rfrn;

            } 

            $sql="SELECT x.*,y.`pname`, a.`prj_type` as ptype FROM `prj_rfq` x, `prj_project` y,`prj_cs_quotation` z,`mstr_rate_rqst_type` a WHERE x.`rfq_no`= z.`rfq_no`  AND x.`prj_id`=y.`id` AND $srch_pct_id AND x.`prj_type`= a.`id` AND z.`rfq_no` NOT IN($rfrn) GROUP BY z.`rfq_no` DESC";

            $ftqry = mysqli_query($con,$sql);
            
            $i = 1;
            while ($fetch=mysqli_fetch_object($ftqry)) {
            ?>

            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->rfq_no;?></td>
                <td><?php echo $fetch->ptype;?></td>
                <td><?php echo $fetch->pname;?></td>
                <td>
                <?php $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);

                $cntftch = mysqli_fetch_object($cntqry);
                echo $cntftch->num; ?>
                </td>
            </tr>
            <?php $i++;} ?>
        </tbody>
    </table>
  </div>
 </div>
<?php }?>

<?php
    if((isset($_GET['type'])) && $_GET['type']==3){
      $filename="cs_pend_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
        <?php
            if(isset($_GET['project_id']) && $_GET['project_id']!=""){
            $project_id = $_GET['project_id'];
            }else{
            $project_id ="";  
            }
            if(isset($_GET['date1']) && $_GET['date1']!=""){
            $date1 = $_GET['date1'];
            }else{
            $date1 ="";  
            }
            if(isset($_GET['date2']) && $_GET['date2']!=""){
            $date2 = $_GET['date2'];
            }else{
            $date2 ="";  
            }

            if($project_id!=""){
                    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
                    $result10 = mysqli_query($con,$p_sql);
                    $fetch10=mysqli_fetch_object($result10);
            }

        ?>
        <?php if($_GET['project_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($project_id!=""){
        ?>
        <h5>Project Name:(<?php echo $fetch10->pname;?>)</h5>
        
        <?php
        }
        ?>
        <?php
        if($_GET['date1'] != "" && $_GET['date2'] != ""){
        ?>
        <h5>From Date:(<?php echo $_GET['date1'];?>) To Date:(<?php echo $_GET['date2'];?>)</h5>
        <?php
            }
        }
        ?>
    </h4>
    <table>
     	<thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>Sl. No.</th>
                <th>CS No</th>
                <th>CS Date</th>
                <th>No. Of Quote</th>
                <th>Project Type</th>
                <th>Project</th>
                <th>RFQ No.</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>

    	<tbody>
          <?php
                        
            if(isset($_GET['project_id']) && $_GET['project_id']!=''){
            $project_id=$_GET['project_id'];
            $srch_pct_id="x.prjct_id='$project_id'";
            }else{
            $srch_pct_id="1=1";   
            }

            if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
            //echo "hii";exit;
            $date1=$_GET['date1'];
            $date2=$_GET['date2'];
            $dtstmt="AND DATE(x.created_on) BETWEEN '$date1' AND '$date2'";
            }else{
            $dtstmt="AND 1=1";
            }

            $sql="SELECT x.*,y.`pname` FROM `prj_cs_approval` x, `prj_project` y  WHERE x.`prjct_id`=y.`id` AND $srch_pct_id $dtstmt AND x.`status`='1' ORDER BY x.`id` DESC";

            $ftqry = mysqli_query($con,$sql);
            
            $i = 1;
            while ($fetch=mysqli_fetch_object($ftqry)) {

            if(($fetch->canceled_flag != 1 && $fetch->apprval_flag == 1 && ($_SESSION['ERP_SESS_ID'] == 16 || $_SESSION['ERP_SESS_ID']==483) ) || ($fetch->canceled_flag != 1 && $fetch->apprval_flag == 2 && ($_SESSION['ERP_SESS_ID'] == 18 || $_SESSION['ERP_SESS_ID']==74) ) || ($fetch->canceled_flag != 1 && $fetch->apprval_flag == 3 && ($_SESSION['ERP_SESS_ID'] == 202 || $_SESSION['ERP_SESS_ID']==74) ) )    { ?>

            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->id; ?></td>
                <td><?php  $date = $fetch->created_on;
                $dt = new DateTime($date);

                echo $dt->format('Y-m-d');?></td>
                <td><?php $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);

                $cntftch = mysqli_fetch_object($cntqry);
                echo $cntftch->num; ?></td>
                <td><?php $rfqqry = mysqli_query($con,"SELECT * from `prj_rfq` where `rfq_no` =".$fetch->rfq_no);

                $rfqftch = mysqli_fetch_object($rfqqry);
                $ptypeqry = mysqli_query($con,"SELECT * from `mstr_rate_rqst_type` where `id` =".$rfqftch->prj_type);

                $ptypeftch = mysqli_fetch_object($ptypeqry);
                echo $ptypeftch->prj_type; ?></td>
                <td><?php echo $fetch->pname; ?></td>
                <td><?php echo $fetch->rfq_no; ?></td>
                <td><?php   if($fetch->canceled_flag != '0'){

                echo 'CANCELED';
                }
                else{
                if($fetch->apprval_flag == '1'){

                echo 'INITIATED';

                }
                else if($fetch->apprval_flag == '2'){
                echo 'CHECKED';
                }
                else if($fetch->apprval_flag == '3'){
                echo 'PASSED';
                }
                else{
                echo 'APPROVED';
                } }?></td>
                <td>
                <?php if($fetch->canceled_flag != 1){ echo $fetch->apprvl_flag_dt;}else{ echo $fetch->canceled_dt;} ?>
                </td>
            </tr>
            <?php $i++;} ?>
            <?php  } ?>
        </tbody>
    </table>
  </div>
 </div>
<?php }?>

<?php
    if((isset($_GET['type'])) && $_GET['type']==4){
      $filename="all_cs_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
        <?php
            if(isset($_GET['project_id']) && $_GET['project_id']!=""){
            $project_id = $_GET['project_id'];
            }else{
            $project_id ="";  
            }
            if(isset($_GET['date1']) && $_GET['date1']!=""){
            $date1 = $_GET['date1'];
            }else{
            $date1 ="";  
            }
            if(isset($_GET['date2']) && $_GET['date2']!=""){
            $date2 = $_GET['date2'];
            }else{
            $date2 ="";  
            }

            if($project_id!=""){
                    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
                    $result10 = mysqli_query($con,$p_sql);
                    $fetch10=mysqli_fetch_object($result10);
            }

        ?>
        <?php if($_GET['project_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($project_id!=""){
        ?>
        <h5>Project Name:(<?php echo $fetch10->pname;?>)</h5>
        
        <?php
        }
        ?>
        <?php
        if($_GET['date1'] != "" && $_GET['date2'] != ""){
        ?>
        <h5>From Date:(<?php echo $_GET['date1'];?>) To Date:(<?php echo $_GET['date2'];?>)</h5>
        <?php
            }
        }
        ?>
    </h4>
    <table>
        <thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>CS No</th>
                <th>CS Date</th>
                <th>No. Of Quote</th>
                <th>Project Type</th>
                <th>Project</th>
                <th>RFQ No.</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
          <?php
                        
            if(isset($_GET['project_id']) && $_GET['project_id']!=''){
            $project_id=$_GET['project_id'];
            $srch_pct_id="x.prjct_id='$project_id'";
            }else{
            $srch_pct_id="1=1";   
            }

            if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
            //echo "hii";exit;
            $date1=$_GET['date1'];
            $date2=$_GET['date2'];
            $dtstmt="AND DATE(x.created_on) BETWEEN '$date1' AND '$date2'";
            }else{
            $dtstmt="AND 1=1";
            }

            $sql="SELECT x.*,y.`pname` FROM `prj_cs_approval` x, `prj_project` y WHERE x.`prjct_id`=y.`id` AND $srch_pct_id $dtstmt AND x.`status`='1' ORDER BY x.`id` DESC";

            $ftqry = mysqli_query($con,$sql);
            
            $i = 1;
            while ($fetch=mysqli_fetch_object($ftqry)) {

            ?>

            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->id; ?></td>
                <td><?php  $date = $fetch->created_on;
                $dt = new DateTime($date);

                echo $dt->format('Y-m-d');?></td>
                <td>
                <?php $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);

                $cntftch = mysqli_fetch_object($cntqry);
                echo $cntftch->num; ?>
                </td>
                <td>
                <?php $rfqqry = mysqli_query($con,"SELECT * from `prj_rfq` where `rfq_no` =".$fetch->rfq_no);

                $rfqftch = mysqli_fetch_object($rfqqry);
                $ptypeqry = mysqli_query($con,"SELECT * from `mstr_rate_rqst_type` where `id` =".$rfqftch->prj_type);

                $ptypeftch = mysqli_fetch_object($ptypeqry);
                echo $ptypeftch->prj_type; ?>
                </td>
                <td><?php echo $fetch->pname; ?></td>
                <td><?php echo $fetch->rfq_no; ?></td>
                <td>
                <?php   if($fetch->canceled_flag != '0'){

                echo 'CANCELED';
                }
                else{
                if($fetch->apprval_flag == '1'){

                echo 'INITIATED';

                }
                else if($fetch->apprval_flag == '2'){
                echo 'CHECKED';
                }
                else if($fetch->apprval_flag == '3'){
                echo 'PASSED';
                }
                else{
                echo 'APPROVED';
                } }?>



                </td>
                <td><?php if($fetch->canceled_flag != 1){ echo $fetch->apprvl_flag_dt;}else{ echo $fetch->canceled_dt;} ?></td>
            </tr>
            <?php $i++;} ?>
        </tbody>
    </table>
  </div>
 </div>
<?php }?>

<?php
    if((isset($_GET['type'])) && $_GET['type']==5){
      $filename="all_resp_cs_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
        <?php
            if(isset($_GET['project_id']) && $_GET['project_id']!=""){
            $project_id = $_GET['project_id'];
            }else{
            $project_id ="";  
            }
            if(isset($_GET['date1']) && $_GET['date1']!=""){
            $date1 = $_GET['date1'];
            }else{
            $date1 ="";  
            }
            if(isset($_GET['date2']) && $_GET['date2']!=""){
            $date2 = $_GET['date2'];
            }else{
            $date2 ="";  
            }

            if($project_id!=""){
                    $p_sql="SELECT * FROM prj_project WHERE id='$project_id' AND status='1'";
                    $result10 = mysqli_query($con,$p_sql);
                    $fetch10=mysqli_fetch_object($result10);
            }

        ?>
        <?php if($_GET['project_id'] != "" || $_GET['date1'] != "" || $_GET['date2'] != ""){?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 
         if($project_id!=""){
        ?>
        <h5>Project Name:(<?php echo $fetch10->pname;?>)</h5>
        
        <?php
        }
        ?>
        <?php
        if($_GET['date1'] != "" && $_GET['date2'] != ""){
        ?>
        <h5>From Date:(<?php echo $_GET['date1'];?>) To Date:(<?php echo $_GET['date2'];?>)</h5>
        <?php
            }
        }
        ?>
    </h4>
    <table>
        <thead style="border:1px solid; border-collapse: none;">
            <tr>
                <th>CS No</th>
                <th>CS Date</th>
                <th>No. Of Quote</th>
                <th>Project Type</th>
                <th>Project</th>
                <th>RFQ No.</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
          <?php
                        
            if(isset($_GET['project_id']) && $_GET['project_id']!=''){
            $project_id=$_GET['project_id'];
            $srch_pct_id="x.prjct_id='$project_id'";
            }else{
            $srch_pct_id="1=1";   
            }

            if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
            //echo "hii";exit;
            $date1=$_GET['date1'];
            $date2=$_GET['date2'];
            $dtstmt="AND DATE(x.created_on) BETWEEN '$date1' AND '$date2'";
            }else{
            $dtstmt="AND 1=1";
            }

            $sql="SELECT x.*,y.`pname` FROM `prj_cs_cncl_rfrnc` x, `prj_project` y WHERE x.`prjct_id`=y.`id` AND $srch_pct_id $dtstmt AND x.`status`='1' ORDER BY x.`id` DESC";

            $ftqry = mysqli_query($con,$sql);
            
            $i = 1;
            while ($fetch=mysqli_fetch_object($ftqry)) {

            ?>

            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->id; ?></td>
                <td><?php  $date = $fetch->created_on;
                $dt = new DateTime($date);

                echo $dt->format('Y-m-d');?></td>
                <td>
                <?php $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);

                $cntftch = mysqli_fetch_object($cntqry);
                echo $cntftch->num; ?>
                </td>
                <td>
                <?php $rfqqry = mysqli_query($con,"SELECT * from `prj_rfq` where `rfq_no` =".$fetch->rfq_no);

                $rfqftch = mysqli_fetch_object($rfqqry);
                $ptypeqry = mysqli_query($con,"SELECT * from `mstr_rate_rqst_type` where `id` =".$rfqftch->prj_type);

                $ptypeftch = mysqli_fetch_object($ptypeqry);
                echo $ptypeftch->prj_type; ?>
                </td>
                <td><?php echo $fetch->pname; ?></td>
                <td><?php echo $fetch->rfq_no; ?></td>
                <td>
                <?php   if($fetch->canceled_flag != '0'){

                echo 'CANCELED';
                }
                else{
                if($fetch->apprval_flag == '1'){

                echo 'INITIATED';

                }
                else if($fetch->apprval_flag == '2'){
                echo 'CHECKED';
                }
                else if($fetch->apprval_flag == '3'){
                echo 'PASSED';
                }
                else{
                echo 'APPROVED';
                } }?>



                </td>
                <td><?php if($fetch->canceled_flag != 1){ echo $fetch->apprvl_flag_dt;}else{ echo $fetch->canceled_dt;} ?></td>
            </tr>
            <?php $i++;} ?>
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