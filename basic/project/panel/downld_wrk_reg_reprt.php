<?php 
 error_reporting(0);
 require_once('../../auth.php');
 require_once('../../config.php');
 require_once("../../tender/mpdf/mpdf.php");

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
    Work Register Report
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
      $filename="work_reg_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
			if(isset($_GET['project_id'])){
            $project_id = $_GET['project_id'];
            }else{
            $project_id ="";  
            }
            if(isset($_GET['orgntn'])){
            $orgntn = $_GET['orgntn'];
            }else{
            $orgntn ="";  
            }

            if(isset($_GET['state'])){
            $state = $_GET['state'];
            }else{
            $state ="";  
            }
            if(isset($_GET['sproject_id'])){
            $sproject_id = $_GET['sproject_id'];
            }else{
            $sproject_id ="";  
            }
        if($project_id!="" || $state!="" ||$sproject_id!="" ||$orgntn!=""){
        ?>
		<h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of</h5>
        <?php 

         if($orgntn!=""){
                    $result9 = mysqli_query($con,"SELECT * FROM prj_organisation WHERE id='$orgntn'");
                    $fetch9=mysqli_fetch_object($result9);
        ?>
        <h5>Organisation Name:(<?php echo $fetch9->organisation;?>)</h5>
        <?php
            }

            if($project_id!=""){
                    $result10 = mysqli_query($con,"SELECT * FROM prj_project WHERE id='$project_id'");
                    $fetch10=mysqli_fetch_object($result10);
            
        ?>
        <h5>Project Name:(<?php echo $fetch10->pname;?>)</h5>
        <?php
            }

            if($sproject_id!=""){
                    $result12 = mysqli_query($con,"SELECT * FROM prj_subproject WHERE id='$sproject_id'");
                    $fetch12=mysqli_fetch_object($result12);
            
        ?>
        <h5>Sub Project Name:(<?php echo $fetch12->spname;?>)</h5>
        <?php
            }
            if($state!=""){
                    $result11 = mysqli_query($con,"SELECT * FROM main_state WHERE id='$state'");
                    $fetch11=mysqli_fetch_object($result11);
        ?>
        <h5>State Name:(<?php echo $fetch11->sname;?>)</h5>
        <?php
            }
        }
        ?>
    </h4>
    <table>
		 	<thead style="border:1px solid; border-collapse: none;">
        <tr>
            <th>SL. NO.</th>
            <th>Organisation Name</th>
            <th>State</th>
            <th>Project Name</th>
            <th>Sub Project</th>
            <th>Client Name</th>
            <th>CC</th>
            <th>Company PR No.</th>
            <th>Project PR no.</th>
            <th>Sub PR</th>
            <th>PR/SUBPR Name</th>
            <th>Material Recv DT</th>
            <th>UOM</th>
            <th>QTY RECV</th>
            <th>MATERIAL DISTRIBUTION DT</th>
            <th>TAT</th>
            <th>AGE</th>
            <th>WORK START DT</th>
            <th>TAT</th>
            <th>AGE</th>
            <th>WORK COMP DT</th>
            <th>TAT</th>
            <th>AGE</th>
            <th>COMP QTY</th>
            <th>PEND QTY</th>
        </tr>
      </thead>

			<tbody>
      <?php
      //1st
      if($_GET['orgntn']== "" && $_GET['state']=="" && $_GET['project_id']==""  && $_GET['sproject_id']==""){
          $ord_sql1="SELECT A.*, B.organisation as orgnname , C.pname as prj_name, D.companynm as client_name,F.sname AS state_name, H.spname AS sub_project FROM prj_order A 
              LEFT JOIN prj_organisation B ON A.orgn_name = B.id
              LEFT JOIN prj_project C ON A.project_name = C.id
              LEFT JOIN fin_customers D ON A.client_name = D.id
              LEFT JOIN main_state F ON F.id = D.bilstate
              LEFT JOIN prj_order_details G ON G.unique_id = A.unique_id
              LEFT JOIN prj_subproject H ON H.id = G.sp_name
              WHERE A.status='1' ORDER BY A.id DESC";
        $result = mysqli_query($con,$ord_sql1);
        }else{

        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
        //echo "hii";exit;
        $date1=$_GET['date1'];
        $date2=$_GET['date2'];
        //$dtstmt="AND DATE(A.issudt) BETWEEN '$date1' AND '$date2'";
        }else{
        $dtstmt="AND 1=1";
        }
        

        if(isset($_GET['orgntn']) && $_GET['orgntn']!=''){
        $srch_org_id=$_GET['orgntn'];
        $orgstmt=" B.id=".$srch_org_id."";
        }else{
        $orgstmt="1=1";   
        }

        if(isset($_GET['state']) && $_GET['state']!=''){
        $state_id=$_GET['state'];
        $statehead="AND F.id=".$state_id."";
        }else{
        $statehead="AND 1=1"; 
        }

        if(isset($_GET['project_id']) && $_GET['project_id']!=''){
        $prj_id=$_GET['project_id'];
        $projectsearch="AND C.id=".$prj_id."";
        }else {
        $projectsearch="AND 1=1";
        }
        if(isset($_GET['sproject_id']) && $_GET['sproject_id']!=''){
        $sproject_id=$_GET['sproject_id'];
        $sprojectsearch="AND H.id=".$sproject_id."";
        }else {
        $sprojectsearch="AND 1=1";
        }

        $ord_sql1="SELECT A.*, B.organisation as orgnname , C.pname as prj_name, D.companynm as client_name,F.sname AS state_name, H.spname AS sub_project FROM prj_order A 
          LEFT JOIN prj_organisation B ON A.orgn_name = B.id
          LEFT JOIN prj_project C ON A.project_name = C.id
          LEFT JOIN fin_customers D ON A.client_name = D.id
          LEFT JOIN main_state F ON F.id = D.bilstate
          LEFT JOIN prj_order_details G ON G.unique_id = A.unique_id
          LEFT JOIN prj_subproject H ON H.id = G.sp_name
          WHERE A.status='1' AND $orgstmt $statehead $projectsearch $sprojectsearch ORDER BY A.id DESC";
        $result = mysqli_query($con,$ord_sql1);
        }

      $st=1;
      while ($nwobj= mysqli_fetch_object($result))
      {
        $o_id=$nwobj->id;
        $sql1="SELECT * FROM prj_requisition WHERE project_name='$o_id' ORDER BY id DESC LIMIT 0,1";
        $qry=mysqli_query($con,$sql1);
        if(mysqli_num_rows($qry)>0){
        $nwobj1=mysqli_fetch_object($qry);
        $rquest_no = $nwobj1->reqno;
        }else{
        $rquest_no = "";  
        }
        if($rquest_no!=""){
        $sql2="SELECT * FROM prj_quote_material_vitual_table WHERE pr_no='$rquest_no' ORDER BY id DESC LIMIT 0,1";
        $result2 = mysqli_query($con,$sql2);
        $nwobj2 = mysqli_fetch_array($result2);
        $v_unique_id=$nwobj2['unique_id'];
        }else{
        $v_unique_id="";  
        }

        if($v_unique_id!=""){
        $sql4="SELECT * FROM prj_dispatch WHERE ref_unq_id='$v_unique_id'";
        $result4 = mysqli_query($con,$sql4);
        $nwobj4 = mysqli_fetch_array($result4);
        $d_inv_no=$nwobj4['inv_no'];
        }else{
        $d_inv_no="";
        }

        if($d_inv_no!=""){
        $sql5="SELECT * FROM prj_mrn WHERE inv_no='$d_inv_no'";
        $result5 = mysqli_query($con,$sql5);
        $nwobj5 = mysqli_fetch_array($result5);
        $m_arrival_dte=$nwobj5['arrival_dte'];
        $sql6="SELECT x.*,y.`material_name` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`mrn_matid`=y.`id` AND x.`status` = '1' AND x.`unique_id`='$nwobj5[id]'";
        $result6 = mysqli_query($con,$sql6);
        $nwobj6 = mysqli_fetch_array($result6);
        $mrn_uom=$nwobj6['mrn_uom'];
        $mrn_qty_recv=$nwobj6['mrn_qty_recv'];
        }else{
        $m_arrival_dte="";
        $mrn_uom="";
        $mrn_qty_recv="";
        }
      ?>
      <tr>
        <td><?php echo $st; ?></td>
        <td><?php echo $nwobj->orgnname?></td>
        <td><?php echo $nwobj->state_name;?> </td>
        <td><?php echo $nwobj->prj_name; ?></td>
        <td><?php echo $nwobj->sub_project; ?></td>
        <td><?php echo $nwobj->client_name; ?></td>
        <td></td>
        <td><?php echo $rquest_no;?></td>
        <td></td>
        <td></td>
        <td></td>
        <td><?php echo $m_arrival_dte;?></td>
        <td><?php echo $mrn_uom;?></td>
        <td><?php echo $mrn_qty_recv;?></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        
      </tr>
        <?php 
            $st++;
        }
            // Error Message For Record Not Found.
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
$mpdf->Output("$filename".date("Y-m-d").".pdf", 'D');

//out put in browser below output function
//$mpdf->Output();


?>