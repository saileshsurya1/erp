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
    Material Receive Report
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
    <?php if((isset($_GET['godown_id'])) && (isset($_GET['frm_dt'])) && (isset($_GET['to_dt']))){
      $filename="prj_material_receive_rprt".date("Y-m-d");
    ?>
    <div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
                            $godown_id = $_GET['godown_id'];
                    $frm_dt = $_GET['frm_dt'];
                    $to_dt = $_GET['to_dt'];
                    $date1 = date("Y-m-d", strtotime($frm_dt));
                    //$to_date = date('Y-m-d');
                    $date2 = date("Y-m-d", strtotime($to_dt));
            if($godown_id!=""){
                    $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$godown_id'");
                    $fetch9=mysqli_fetch_object($result9);

                    $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$godown_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
                    $resm = mysqli_query($con,$newm);
                    $fetchs = mysqli_fetch_object($resm);
                    if(isset($fetchs->fullname)){
                        $str_incharge=$fetchs->fullname;
                    }else{
                       $str_incharge="Others"; 
                    }
            }

        ?>
        <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['godown_id'])&&$_GET['frm_dt']!=""&&$_GET['to_dt']!="")
         {
        ?>
            <h5>Displaying Data Of Inventory Name:(<?php echo $fetch9->inventory_name;?>)</h5><h5> Store Incharge:(<?php echo $str_incharge;?>)</h5>
            <h5> From Date:(<?php echo $date1;?>) To date:(<?php echo $date2;?>)</h5>
        <?php
        }
        else{
          echo "No data to show";
        }
        ?></h4>
    <table style="border:1px solid; border-collapse: none; align:center;">
            <thead style="border:1px solid; border-collapse: none;">
        <tr>
          <th style="border:1px solid; border-collapse: none;">SL. NO.</th>
          <th style="border:1px solid; border-collapse: none;">MRN NO</th>
          <th style="border:1px solid; border-collapse: none;">DATE</th>
          <th style="border:1px solid; border-collapse: none;">RECEIVED BY</th>
          <th style="border:1px solid; border-collapse: none;">SUPPLIER</th>
          <th style="border:1px solid; border-collapse: none;">TRANSPORTER</th>
          <th style="border:1px solid; border-collapse: none;">CONSIGNMENT NO</th>
          <th style="border:1px solid; border-collapse: none;">VEHICLE NO</th>
          <th style="border:1px solid; border-collapse: none;">TRANSIT NO</th>
        </tr>
      </thead>

            <tbody>
      <?php
      //1st
      $sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$godown_id'");
      $row= mysqli_fetch_object($sql);
      $sql1="SELECT x.*, y.`fullname`, z.`supplier_name` FROM `prj_mrn` x, `mstr_emp` y, `prj_supplier` z WHERE x.`godwn_id` = '$godown_id' AND x.`createdby_id` = y.`id` AND x.`suplr_name_id`  = z.`id` AND DATE(x.`mrn_dte`) BETWEEN '$frm_dt' AND '$to_dt'";
      $ftqry=mysqli_query($con,$sql1);

       //echo"<pre>"; print_r($result); exit;
      //  while($row = mysqli_fetch_array($result))
      // {
      //    print_r($row);exit;
      // } 
      $st=1;
      while ($fetch= mysqli_fetch_object($ftqry))
      {
      ?>
      <tr>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $st; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $fetch->mrn_no; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $fetch->mrn_dte; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $fetch->fullname; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $fetch->supplier_name; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;">
          <?php
            $trnp = mysqli_query($con,"SELECT * FROM prj_dispatch WHERE inv_no = '$fetch->inv_no' ");
            $ftnp = mysqli_fetch_object($trnp);
            echo $ftnp->transporter;
          ?>
        </td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $ftnp->consgnmnt_no; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $ftnp->vehicle; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"></td>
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
<?php }?>
<?php if((isset($_GET['gdwn_vndr_id'])) && (isset($_GET['frm_dt_vndr'])) && (isset($_GET['to_dt_vndr']))){ 
$filename="prj_material_receive_rprt1".date("Y-m-d");
?>
<div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
                    $godown_vndr_id = $_GET['gdwn_vndr_id'];
                    $frm_dt = $_GET['frm_dt_vndr'];
                    $to_dt = $_GET['to_dt_vndr'];
                    $date1 = date("Y-m-d", strtotime($frm_dt));
                    //$to_date = date('Y-m-d');
                    $date2 = date("Y-m-d", strtotime($to_dt));
            if($godown_vndr_id!=""){
            $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$godown_vndr_id'");
            $fetch9=mysqli_fetch_object($result9);

            $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$gdwn_vndr_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
                    $resm = mysqli_query($con,$newm);
                    $fetchs = mysqli_fetch_object($resm);
                    if(isset($fetchs->fullname)){
                        $str_incharge=$fetchs->fullname;
                    }else{
                       $str_incharge="Others"; 
                    }
            }

        ?>
    <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['gdwn_vndr_id'])&&$_GET['frm_dt_vndr']!=""&&$_GET['to_dt_vndr']!="")
         {
        ?>
            <h5>Displaying Data Of Inventory Name:(<?php echo $fetch9->inventory_name;?>)</h5>
            <h5>Store Incharge:(<?php echo $str_incharge;?>)</h5><h5> From Date:(<?php echo $date1;?>) To date:(<?php echo $date2;?>)</h5>
        <?php
        }
        else{
          echo "No data to show";
        }
        ?></h4>
    <table style="border:1px solid; border-collapse: none; align:center;">
      <thead style="border:1px solid; border-collapse: none;">
        <tr>
          <th style="border:1px solid; border-collapse: none;">SL. NO.</th>
          <th style="border:1px solid; border-collapse: none;">MRN NO</th>
          <th style="border:1px solid; border-collapse: none;">DATE</th>
          <th style="border:1px solid; border-collapse: none;">RECEIVED BY</th>
          <th style="border:1px solid; border-collapse: none;">BMS</th>
          <th style="border:1px solid; border-collapse: none;">SUB-PROJECT</th>
          <th style="border:1px solid; border-collapse: none;">VENDOR</th>
          <th style="border:1px solid; border-collapse: none;">RETURNED BY</th>
          <th style="border:1px solid; border-collapse: none;">GRN NO</th>
          <th style="border:1px solid; border-collapse: none;">TRANSIT NO</th>
        </tr>
      </thead>

      <tbody>
      <?php
      //1st
      $sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$godown_vndr_id'");
      $row= mysqli_fetch_object($sql);
      $sql1="SELECT x.*, y.`fullname`, z.`vendor_name`, a.`rspn_by_id` , b.`sub_bms`, c.`spname` FROM `prj_mtrl_mrn` x, `mstr_emp` y, `prj_vendor` z, `prj_mtrl_rtrn_gdwn` a, `prj_sub_bms` b, `prj_subproject` c WHERE x.`godown_id` = '$godown_vndr_id' AND x.`rspn_by_id` = y.`id` AND x.`vndr_id`  = z.`id` AND x.`pmr_no` = a.`pmr_no` AND a.`bms` = b.`id` AND x.`sp_id` = c.`id` AND DATE(x.`date_req`) BETWEEN '$frm_dt' AND '$to_dt' ";
      $ftqry = mysqli_query($con,$sql1);

       //echo"<pre>"; print_r($result); exit;
      //  while($row = mysqli_fetch_array($result))
      // {
      //    print_r($row);exit;
      // } 
      $st=1;
      while ($fetch= mysqli_fetch_object($ftqry))
      {
      ?>
      <tr>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $st; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $fetch->pmr_no; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $fetch->created_on; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $fetch->fullname; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $fetch->sub_bms; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $fetch->spname; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $fetch->vendor_name; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php
              $ft_nm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = '$fetch->rspn_by_id' ");
              $qnm = mysqli_fetch_object($ft_nm);
              echo $qnm->fullname; 
            ?>
        </td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"></td>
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
<?php }?>
<?php if((isset($_GET['gdwn_str_id'])) && (isset($_GET['frm_dt_str']))  && (isset($_GET['to_dt_str']))){ 
$filename="prj_material_receive_rprt2".date("Y-m-d");
?>
<div class="panel-body" style="text-align:center;">

         <div class="table-responsive">

        <?php
                    $godown_store_id = $_GET['gdwn_str_id'];
                    $frm_dt = $_GET['frm_dt_str'];
                    $to_dt = $_GET['to_dt_str'];
                    $date1 = date("Y-m-d", strtotime($frm_dt));
                    //$to_date = date('Y-m-d');
                    $date2 = date("Y-m-d", strtotime($to_dt));
            if($godown_id!=""){
            $result9 = mysqli_query($con,"SELECT * FROM prj_inventory WHERE id='$godown_store_id'");
            $fetch9=mysqli_fetch_object($result9);

            $newm = "SELECT y.`fullname` FROM `prj_inventory` x, `mstr_emp` y WHERE x.`id`=$gdwn_str_id AND x.`godown_incharge` = y.`id` AND x.`status` ='1'";
                    $resm = mysqli_query($con,$newm);
                    $fetchs = mysqli_fetch_object($resm);
                    if(isset($fetchs->fullname)){
                        $str_incharge=$fetchs->fullname;
                    }else{
                       $str_incharge="Others"; 
                    }
            }

        ?>
    <h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <?php 
         if(isset($_GET['gdwn_str_id'])&&$_GET['frm_dt_str']!=""&&$_GET['to_dt_str']!="")
         {
        ?>
            <h5>Displaying Data Of Inventory Name:(<?php echo $fetch9->inventory_name;?>)</h5>
            <h5>Store Incharge:(<?php echo $str_incharge;?>)</h5>
            <h5> From Date:(<?php echo $date1;?>) To date:(<?php echo $date2;?>)</h5>
        <?php
        }
        else{
          echo "No data to show";
        }
        ?></h4>
    <table style="border:1px solid; border-collapse: none; align:center;">
      <thead style="border:1px solid; border-collapse: none;">
        <tr>
          <th style="border:1px solid; border-collapse: none;">SL. NO.</th>
          <th style="border:1px solid; border-collapse: none;">REQ NO</th>
          <th style="border:1px solid; border-collapse: none;">DATE</th>
          <th style="border:1px solid; border-collapse: none;">APROVED BY</th>
          <th style="border:1px solid; border-collapse: none;">RETURNED STORE</th>
          <th style="border:1px solid; border-collapse: none;">RETURNED BY</th>
          <th style="border:1px solid; border-collapse: none;">REMARK</th>
        </tr>
      </thead>

      <tbody>
      <?php
      //1st
      $sql=mysqli_query($con,"SELECT inventory_name FROM prj_inventory where id='$godown_store_id'");
      $row= mysqli_fetch_object($sql);
      $sql1="SELECT x.*, y.`fullname`, z.`inventory_name` FROM `prj_str_dsptch` x, `mstr_emp` y, `prj_inventory` z WHERE x.`to_str` = '$godown_store_id' AND x.`req_by_id` = y.`id` AND x.`to_str`  = z.`id`  AND DATE(x.`req_dt`) BETWEEN '$frm_dt' AND '$to_dt'  ";
      $ftqry = mysqli_query($con,$sql1);

       //echo"<pre>"; print_r($result); exit;
      //  while($row = mysqli_fetch_array($result))
      // {
      //    print_r($row);exit;
      // } 
      $st=1;
      while ($fetch= mysqli_fetch_object($ftqry))
      {
      ?>
      <tr>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $st; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $fetch->req_no; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $fetch->req_dt; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php
        if($fetch->apv_by)
        {
              $ft_nm = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id = '$fetch->apv_by' ");
              $qnm = mysqli_fetch_object($ft_nm);
              echo $qnm->fullname;
        } 
            ?>
        </td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php 
         $ft_nm = mysqli_query($con,"SELECT inventory_name FROM prj_inventory WHERE id = '$fetch->frm_str' ");
              $qnm2 = mysqli_fetch_object($ft_nm);
              echo $qnm2->inventory_name;
         ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $fetch->fullname; ?></td>
        <td style="text-align: center;border:1px solid;border:1px solid; border-collapse: none;"><?php echo $fetch->remark; ?></td>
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
<?php }?>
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