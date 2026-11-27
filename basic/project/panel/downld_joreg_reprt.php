<?php 
 error_reporting(0);
 require_once('../../auth.php');
 require_once('../../config.php');
 require_once("../../tender/mpdf/mpdf.php");
 require_once('function.php');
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
    Job Order Register Report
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
      $filename="work_joreg_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">
        <?php
        if($_GET['project_id'] != "" || $_GET['orgntn'] != "" || $_GET['state'] != "" || $_GET['vendor'] != "" || $_GET['mast_emp'] != "" || $_GET['date1'] != ""|| $_GET['date2'] != ""  || $_GET['status'] != ""){
            $orgntn = $_GET['orgntn'];
            $state = $_GET['state'];
            $project_id = $_GET['project_id'];
            $vendor = $_GET['vendor'];
            $date1 = $_GET['date1'];
            $date2 = $_GET['date2'];
            $mast_emp = $_GET['mast_emp'];
            $status = $_GET['status'];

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
            if($state!=""){
                    $result11 = mysqli_query($con,"SELECT * FROM main_state WHERE id='$state'");
                    $fetch11=mysqli_fetch_object($result11);
        ?>
        <h5>State Name:(<?php echo $fetch11->sname;?>)</h5>
        <?php
            }
        ?>
        <?php
        if($_GET['vendor'] != ""){ 
                    $result12 = mysqli_query($con,"SELECT id,vendor_name FROM prj_vendor WHERE id='$vendor'");
                    $fetch12=mysqli_fetch_object($result12);
        ?>
        <h5>Vendor Name:(<?php echo $fetch12->vendor_name;?>)</h5>
        <?php
            }
        ?>
         <?php
        if($_GET['mast_emp'] != ""){ 
                    $result13 = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE fullname LIKE '%$mast_emp%' LIMIT 0,1");
                    $fetch13=mysqli_fetch_object($result13);
        ?>
        <h5>Job Request By:(<?php echo $fetch13->fullname;?>)</h5>
        <?php
            }
        ?>
        <?php
        if($_GET['date1'] != "" && $_GET['date2'] != ""){
        ?>
        <h5>From Date:(<?php echo $_GET['date1'];?>) To Date:(<?php echo $_GET['date2'];?>)</h5>
        <?php
            }
        ?>
        <?php
        if($_GET['status'] != ""){
        ?>
        <h5>Status:(<?php if($_GET['status']==0){echo "Active";}elseif($_GET['status']==1){echo "Cancelled";}elseif($_GET['status']==2){echo "Closed";}?>)</h5>
        <?php
            }
        ?>
        <?php
        }else{
        ?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <h5>Displaying Data Of All Job Order Register</h5>
        <?php }?>
    </h4>
    <table>
		 	<thead>
        <tr>
            <th>Sl. No</th>
            <th>PROJECT NAME</th>
            <th>SUB PROJECT</th>
            <th>STATE</th>
            <th>VENDOR NAME</th>
            <th>JO NO.</th>
            <th>JO DATE</th>
            <th>VENDOR ADDRESS</th>
            <th>CONTACT NO.</th>
            <th>VENDOR GST NO.</th>
            <th>VENDOR PAN</th>
            <th>VENDOR ACC NO</th>
            <th>BILLING TO</th>
            <th>GST NO</th>
            <th>PAN</th>
            <th>WORK DETAIL</th>
            <th>UOM</th>
            <th>QTY</th>
            <th>RATE</th>
            <th>AMT</th>
            <th>GST %</th>
            <th>GST AMT</th>
            <th>TTL AMOUNT</th>
            <th>OTHER AMOUNT</th>
            <th>GROSS AMOUNT</th>
            <th>ADVANCED PAYMENT</th>
            <th>DEDUCTION TERM</th>
            <th>PAYMENT TERM</th>
            <th>TAXES & DUTIES</th>
            <th>SPECIAL CLAUSE</th>
            <th>JO REQUEST BY</th>
            <th>STG-1 APV BY</th>
            <th>DATE</th>
            <th>TAT</th>
            <th>AGE</th>
            <th>STG-2 APV BY</th>
            <th>DATE</th>
            <th>TAT</th>
            <th>AGE</th>
            <th>Remark</th>
        </tr>
      </thead>

			<tbody>
      <?php
      //1st
     if($_GET['project_id'] == "" && $_GET['orgntn'] == "" && $_GET['state'] == "" && $_GET['vendor'] == "" && $_GET['mast_emp'] == "" && $_GET['date1'] == "" && $_GET['date2'] == ""  && $_GET['status'] == ""){
          $ord_sql1="SELECT A.*,B.pname as proj_name,C.sname as state_name,D.vendor_name as vendor_name,E.organisation as orgn_name,F.fullname as emp_name1, G.fullname as emp_name2 FROM prj_joborder_req A 
              LEFT JOIN prj_project B ON A.proj_id = B.id
              LEFT JOIN main_state C ON A.state = C.id
              LEFT JOIN prj_vendor D ON A.vendor = D.id
              LEFT JOIN prj_organisation E ON A.orgn = E.id
              LEFT JOIN mstr_emp F ON A.first_stage_approve_by = F.id
              LEFT JOIN mstr_emp G ON A.second_stage_approve_by = G.id
              ORDER BY A.id ASC";
        $result = mysqli_query($con,$ord_sql1);
        }else{

        if($_GET['project_id'] != "" || $_GET['orgntn'] != "" || $_GET['state'] != "" || $_GET['vendor'] != "" || $_GET['mast_emp'] != "" || $_GET['date1'] != ""|| $_GET['date2'] != ""  || $_GET['status'] != ""){
        //echo "hii";exit;
        if(isset($_GET['date1']) && $_GET['date1']!='' && isset($_GET['date2']) && $_GET['date2']!=''){
                    //echo "hii";exit;
                    $date1=$_GET['date1'];
                    $date2=$_GET['date2'];
                    $dtstmt="AND DATE(A.jondt) BETWEEN '$date1' AND '$date2'";
                    }else{
                    $dtstmt="AND 1=1";
                    }

                    if(isset($_GET['orgntn']) && $_GET['orgntn']!=''){
                    $srch_org_id=$_GET['orgntn'];
                    $orgstmt=" E.id=".$srch_org_id."";
                    }else{
                    $orgstmt="1=1";   
                    }
                    
                    if(isset($_GET['vendor']) && $_GET['vendor']!=''){
                    $srch_vendor_id=$_GET['vendor'];
                    $vendstmt="AND D.id=".$srch_vendor_id."";
                    }else{
                    $vendstmt="AND 1=1";   
                    }

                    if(isset($_GET['mast_emp']) && $_GET['mast_emp']!=''){
                    $srch_emp=$_GET['mast_emp'];
                    $empstmt="AND A.req_by LIKE '%".$srch_emp."%'";
                    }else{
                    $empstmt="AND 1=1";   
                    }

                    if(isset($_GET['state']) && $_GET['state']!=''){
                    $state_id=$_GET['state'];
                    $statehead="AND C.id=".$state_id."";
                    }else{
                    $statehead="AND 1=1"; 
                    }

                    if(isset($_GET['project_id']) && $_GET['project_id']!=''){
                    $prj_id=$_GET['project_id'];
                    $projectsearch="AND B.id=".$prj_id."";
                    }else {
                    $projectsearch="AND 1=1";
                    }

                    if(isset($_GET['status']) && $_GET['status']!=''){
                    $status=$_GET['status'];
                    $statussearch="AND A.jo_status=".$status."";
                    }else {
                    $statussearch="AND 1=1";
                    }

        $ord_sql1="SELECT A.*,B.pname as proj_name,C.sname as state_name,D.vendor_name as vendor_name,E.organisation as orgn_name,F.fullname as emp_name1, G.fullname as emp_name2 FROM prj_joborder_req A 
            LEFT JOIN prj_project B ON A.proj_id = B.id
            LEFT JOIN main_state C ON A.state = C.id
            LEFT JOIN prj_vendor D ON A.vendor = D.id
            LEFT JOIN prj_organisation E ON A.orgn = E.id
            LEFT JOIN mstr_emp F ON A.first_stage_approve_by = F.id
            LEFT JOIN mstr_emp G ON A.second_stage_approve_by = G.id
            WHERE $orgstmt $statehead $empstmt $projectsearch $vendstmt $statussearch $dtstmt ORDER BY A.id";
        $result = mysqli_query($con,$ord_sql1);
        }
    }
    //echo "hiii";

      $st=1;
      while ($nwobj= mysqli_fetch_object($result))
      {
        $jondts = $nwobj->jondt;
        // if($jondt!=0000-00-00){
        // $jondts = date('d-m-Y',strtotime($jondt));
        // }else{
        // $jondts ="";  
        // }
        $vendor_contact = getDtls($con,'vendor_contact','prj_vendor','id',$nwobj->vendor);
        $joborder_type =$nwobj->joborder_type;
        $uniqval_val = $nwobj->uniqval;
        if($joborder_type==1)
        {
            $sql2="select x.*,y.sub_bms from prj_joborder_req_dtls x, prj_sub_bms y where x.uniqcode='$uniqval_val' AND x.bm = y.id GROUP BY x.sub_proj_id";
            $result2 = mysqli_query($con,$sql2);
        }
        else{
            $sql2="select x.*,y.sub_bms from prj_joborder_req_dtls x, prj_sub_bms_rate y where x.uniqcode='$uniqval_val' AND x.bm = y.id GROUP BY x.sub_proj_id";
            $result2 = mysqli_query($con,$sql2); 
        }
        $sub_proj_no=mysqli_num_rows($result2);
        $fetchp1=mysqli_fetch_object($result2);
        $sub_proj_id = $fetchp1->sub_proj_id;
        $sub_proj = getDtls($con,'spname','prj_subproject','id',$sub_proj_id);

        $orgn = $nwobj->orgn;
        $state = $nwobj->state;
        $adrs = 'Billing Address';
        if($orgn!="" && $state!="" && $adrs!=""){
        $cmpnygst = getDtls1($con,'gst_no','pur_address','org_id',$orgn,'sid',$state,'addrss_type',$adrs);

        $org_pan1 = substr($cmpnygst, 2);
        $org_pan = substr($org_pan1, 0, -3);
        }else{
        $cmpnygst ="";
        $org_pan ="";  
        }

        $uniqval=$nwobj->uniqval;
        $count_uniqval="select sum(total) as tot from prj_joborder_req_dtls where uniqcode='$uniqval'";

        
        $sql1="SELECT * FROM prj_joborder_req_dtls where uniqcode='$uniqval'";
        $query1=mysqli_query($con,$sql1);
        $num_row_d=mysqli_num_rows($query1);
        $ttl_amount=0;
        while($row=mysqli_fetch_object($query1)){
            $t_amount=($row->qty * $row->unit_price)+$row->gstval;
            $ttl_amount=$ttl_amount+$t_amount;
            $tl_amount=$ttl_amount;
        }
        $total_amount=$tl_amount+$nwobj->load_chrg;
        //print_r($rows);
        if($num_row_d==0){
        $num_row1=1; 
        }else{
        $num_row1 = $num_row_d;  
        }

        $joid=$nwobj->id;
        $sql_approve="SELECT * from  prj_project_aprrove where prjo_id='$joid' AND status!=0 AND status!=1";
        $resultapp = mysqli_query($con,$sql_approve);
        $resultapp_no = mysqli_num_rows($resultapp);
        if($resultapp_no>0){
        $stg_1="NA";
        $stg_2="NA";
        while($ftchappv = mysqli_fetch_object($resultapp)){
            if($ftchappv->approve_by==16){
            $stg_1=$ftchappv->approve_date; 
            }
            if($ftchappv->approve_by==18){
               $stg_2=$ftchappv->approve_date;
            }
        }
        
        }else{
        $stg_1="NA";
        $stg_2="NA";
        }
      ?>
        <tr>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $st; ?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->proj_name;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $sub_proj;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->state_name;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->vendor_name;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->jon;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $jondts;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->addr;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $vendor_contact;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->gst_no;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->pan;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->account_no;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->orgn_name;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $cmpnygst;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $org_pan;?></td>
            <?php
            if($uniqval!=""){ 
            $sql1="SELECT * FROM prj_joborder_req_dtls where uniqcode='$uniqval' LIMIT 0,1";
            $query1=mysqli_query($con,$sql1);
            while($row1=mysqli_fetch_object($query1)){
            $ttl_amt=$row1->total_amnt+$row1->gstval;
            ?>
            <td><?php echo $row1->work_descp;?></td>
            <td><?php echo $row1->uom;?></td>
            <td><?php echo $row1->qty;?></td>
            <td><?php echo $row1->unit_price;?></td>
            <td><?php echo $row1->total_amnt;?></td>
            <td><?php echo $row1->gst_percent;?></td>
            <td><?php echo $row1->gstval;?></td>
            <td><?php echo $ttl_amt;?></td>
            <?php }}else{?>
            <td><?php echo "";?></td>
            <td><?php echo "";?></td>
            <td><?php echo "";?></td>
            <td><?php echo "";?></td>
            <td><?php echo "";?></td>
            <td><?php echo "";?></td>
            <td><?php echo "";?></td>
            <td><?php echo "";?></td>
            <?php }?>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->load_chrg;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $total_amount;?></td>
            <td rowspan="<?php echo $num_row1;?>"></td>
            <td rowspan="<?php echo $num_row1;?>"></td>
            <td rowspan="<?php echo $num_row1;?>"></td>
            <td rowspan="<?php echo $num_row1;?>"></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->spcl_cls;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->req_by;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->emp_name1;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $stg_1;?></td>
            <td rowspan="<?php echo $num_row1;?>"></td>
            <td rowspan="<?php echo $num_row1;?>"></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $nwobj->emp_name2;?></td>
            <td rowspan="<?php echo $num_row1;?>"><?php echo $stg_2;?></td>
            <td rowspan="<?php echo $num_row1;?>"></td>
            <td rowspan="<?php echo $num_row1;?>"></td>
            <td rowspan="<?php echo $num_row1;?>">
                <?php 
                if($nwobj->jo_status==0){
                    echo "Active";
                }elseif($nwobj->jo_status==1){
                    echo "Cancelled";
                }elseif($nwobj->jo_status==2){
                    echo "Closed";
                }
                ?>
            </td>
        </tr>
        <?php
        if($uniqval!=""){  
        $sql2="SELECT * FROM prj_joborder_req_dtls where uniqcode='$uniqval' LIMIT 1,$num_row1";
        $query2=mysqli_query($con,$sql2);
        while($row2=mysqli_fetch_object($query2)){
        $ttl_amt1=$row2->total_amnt+$row2->gstval;
        ?>
        <tr>
            <td><?php echo $row2->work_descp;?></td>
            <td><?php echo $row2->uom;?></td>
            <td><?php echo $row2->qty;?></td>
            <td><?php echo $row2->unit_price;?></td>
            <td><?php echo $row2->total_amnt;?></td>
            <td><?php echo $row2->gst_percent;?></td>
            <td><?php echo $row2->gstval;?></td>
            <td><?php echo $ttl_amt1;?></td>
        </tr>
        <?php }}else{?>
        <tr>
            <td><?php echo "";?></td>
            <td><?php echo "";?></td>
            <td><?php echo "";?></td>
            <td><?php echo "";?></td>
            <td><?php echo "";?></td>
            <td><?php echo "";?></td>
            <td><?php echo "";?></td>
            <td><?php echo "";?></td>
        </tr>
        <?php }?>
        <?php $st++; }?>
        <?php // Error Message For Record Not Found.

        if(isset($Error_message))

        {

        echo "<tr align='center'><td colspan='38'> $Error_message </td></tr>";

        }

        ?>
      </tbody>
    </table>
  </div>
 </div>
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