<?php
session_start();
require_once('../../config.php');
include_once('mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');
if(isset($_GET['intValue'])) {
$mpdf = new mPDF('c',    // mode - default ''
 'A4-L',    // format - A4, for example, default ''
 11,     // font size - default 0
 'Calibri',    // default font family
 10,    // margin_left
 10,    // margin right
 10,    // margin top
 10,    // margin bottom
 5,     // margin header
 5,     // margin footer
 'L');  // L - landscape, P - portrait

 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: 500;">
    <h4 colspan="7" align="center">Stock Report Pdf List</h4>
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}'); 
ob_start();
?> 
<div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="10" cellspacing="5" style="border-collapse: collapse;font-family: Arial;">
                      <tr bgcolor="#bce8f1;">
                         <th class="sorting">SN</th>
                           <th class="text-center sorting">ASSET NO</th>
                           <th class="text-center sorting">SERIAL NO</th>
                           <th class="text-center sorting">NAME OF ASSET</th>
                           <th class="text-center sorting">SUBTYPE</th>
                           <th class="text-center sorting">CATEGORY</th>
                           <th class="text-center sorting">SUB CATEGORY</th>
                           <th class="text-center sorting">DATE OF PURCHASE</th>
                           <th class="text-center sorting">SUPPLIER</th>
                           <th class="text-center sorting">INVOICE NO</th>
                           <th class="text-center sorting">QTY</th>
                           <th class="text-center sorting">ITEM SUBTYPE</th>
                           <th class="text-center sorting">ORGANISATION</th>
                           <th class="text-center sorting">CURRENT LOCATION</th>
                           <th class="text-center sorting">USED BY</th>
                           <th class="text-center sorting">FROM DATE</th>
                           <th class="text-center sorting">STATUS</th>
                           <th class="text-center sorting">OPERATION</th>
                      </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i=1;
                   $wherecon = "";
                   $search = $_GET['select_search'];
                    $tabId  = $_GET['intValue'];
                    $spname = $_GET['spname'];
                    $pname = $_GET['pname'];
                    $fromdate = $_GET['fromDate'];
                    $todate = $_GET['toDate'];
                    $query = $_GET["query"];
                        $search_input_all = $_GET['search_input_all'];
                        $sortby =  "ORDER BY x.id DESC";
                        $table = '';
                        $wherecon="";

                    if ($_GET['pname']) {
                        $dop = str_replace('/', '-', $_GET["pname"]);  
                        $date1 = date("Y-m-d", strtotime($dop));
                        if ($search ==4) {
                        $wherecon .=" AND Date(x.date_purchase) = '".$date1."' ";
                        }else if($search ==10){
                            $wherecon .="AND Date(a.assaign_dt) = '".$date1."' ";
                        }
                    }
                    if ($search ==1) {
                     $wherecon .=" AND x.auto_serial = '".$spname."' ";
                    }else if($search ==2){
                      $wherecon .=" AND x.serial_no = '".$spname."' ";
                    }else if($search ==3){
                      $wherecon .=" AND x.description = '".$spname."' ";
                    }else if($search ==5){
                      $wherecon .=" AND x.supplier = '".$spname."' ";
                    }else if($search ==6){
                      $wherecon .=" AND x.inv_no = '".$spname."' ";
                    }else if($search ==7){
                      $wherecon .=" AND x.qty = '".$spname."' ";
                    }else if($search ==8){
                      $wherecon .=" AND a.project_site = '".$spname."' ";
                    }else if($search ==9){
                      $wherecon .=" AND a.fullname = '".$spname."' ";
                    }else if($search ==10){
                      $wherecon .=" AND a.fullname = '".$spname."' ";
                    }else if($search ==15){
                      $wherecon .=" AND w.subtypenm = '".$spname."' ";
                    }else if($search ==11){
                      $wherecon .=" AND y.name = '".$spname."' ";
                    }else if($search ==16){
                      $wherecon .=" AND z.organisation = '".$spname."' ";
                    }else if($search ==13){
                      $wherecon .=" AND aset_category= '".$spname."' ";
                    }else if($search ==14){
                      $wherecon .=" AND aset_subcatagory= '".$spname."' ";
                    }

                    if ($_GET["fromDate"] && $_GET["toDate"]) {
                        $fdate = str_replace('/', '-', $_GET["fromDate"]);
                        $tdate = str_replace('/', '-', $_GET["toDate"]);  
                        $date1 = date("Y-m-d", strtotime($fdate));
                        $date2 = date("Y-m-d", strtotime($tdate));
                        $wherecon .="  AND date(created_on) BETWEEN '$date1' AND '$date2' ";
                    }

                    if (!empty($search_input_all)) {
                    $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
                    $is_date = false;
                    foreach ($possible_formats as $format) {
                        $date = DateTime::createFromFormat($format, $search_input_all);
                        if ($date !== false && !array_sum($date->getLastErrors())) {
                            $search_input_all1 = $date->format('Y-m-d');
                            $query .= " AND DATE(a.created_on) = '" . $search_input_all1 . "'";
                            $is_date = true;
                            break;
                        }
                    }
                    if (!$is_date) {
                        $query .= " AND (x.auto_serial LIKE '%" . $search_input_all . "%'|| x.serial_no LIKE '%" . $search_input_all . "%'|| x.description LIKE '%" . $search_input_all . "%'|| x.supplier LIKE '%" . $search_input_all . "%'||  x.inv_no LIKE '%" . $search_input_all . "%'|| x.qty LIKE '%" . $search_input_all . "%' || x.aset_category LIKE '%" . $search_input_all . "%'|| x.aset_subcatagory LIKE '%" . $search_input_all . "%'|| w.subtypenm LIKE '%" . $search_input_all . "%'|| y.name LIKE '%" . $search_input_all . "%' || z.organisation LIKE '%" . $search_input_all . "%')";
                    }
                }
                    // if($tabId == '1') {
                    //     if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || $_GET["spname"] !='' || $_GET["pname"] != '' || $_GET["select_search"] !='') {
                    // $result = mysqli_query($con,"SELECT x.*,x.description as xdescription,y.sub_type,z.* FROM  aset_stock_entry x ,  aset_item_creation  y , prj_organisation z WHERE x.item_name = y.id AND x.organisation = z.id AND x.asset_type = 'User' $wherecon GROUP BY x.auto_serial");
                    // }else{
                    // $result = mysqli_query($con,"SELECT x.*,x.description as xdescription,y.sub_type,z.* FROM  aset_stock_entry x ,  aset_item_creation  y , prj_organisation z WHERE x.item_name = y.id AND x.organisation = z.id AND x.asset_type = 'User' GROUP BY x.auto_serial");
                    // } 
                    // }else if($tabId == '2') {
                    //     if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || $_GET["spname"] !='' || $_GET["pname"] != '' || $_GET["select_search"] !='') {
                    // $result = mysqli_query($con,"SELECT x.*,x.description as xdescription,y.sub_type,z.* FROM  aset_stock_entry x ,  aset_item_creation  y , prj_organisation z WHERE x.item_name = y.id AND x.organisation = z.id AND x.asset_type = 'Admin' $wherecon GROUP BY x.auto_serial");
                    // }else{
                    //   $result = mysqli_query($con,"SELECT x.*,x.description as xdescription,y.sub_type,z.* FROM  aset_stock_entry x ,  aset_item_creation  y , prj_organisation z WHERE x.item_name = y.id AND x.organisation = z.id AND x.asset_type = 'Admin' GROUP BY x.auto_serial");  
                    // }
                    // } 

                $query.= $wherecon;
                $query.=$sortby;
                $result =mysqli_query($con,$query);
                   
                      while ($fetch = mysqli_fetch_object($result)) {
                       //echo"<pre>";print_r($row);
                    ?>
                    <tr>  
                        <td><?php echo $i; ?></td> 
                        <td><?php echo $fetch->auto_serial;   ?></td>
                        
                        <td><?php echo $fetch->serial_no; ?></td>
                        <td><?php echo $fetch->xdescription; ?></td>
                        <?php
                        $sub_type = $fetch->sub_type;
                         $ass_subtype = mysqli_query($con, "SELECT x.*, y.* FROM aset_item_creation  x, fin_grouping_subtype y WHERE x.sub_type = '$sub_type' AND x.sub_type = y.id") ;
                         $fetch_type = mysqli_fetch_object($ass_subtype);
                        ?>

                         <td><?php echo $fetch_type->subtypenm; ?></td>
                         <td>
                          <?php
                          if( $fetch->aset_category != '')
                          {
                            echo $fetch->aset_category;
                          }
                          ?>
                        </td>
                        <td><?php
                          if( $fetch->aset_subcatagory != '')
                          {
                            echo $fetch->aset_subcatagory;
                          }
                          ?></td>
                        <td><?php echo $fetch->date_purchase; ?></td>
                        <td><?php echo $fetch->supplier; ?></td>
                        <td><?php echo $fetch->inv_no; ?></td>
                        <td><?php echo $fetch->qty; ?></td>
                        <td>
                         <?php

                        $serial = $fetch->item_name;
                        // echo $serial;
                        $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
                        if(mysqli_num_rows($ass_data) > 0){
                        while($fetch_ass_data = mysqli_fetch_object($ass_data))
                        {


                        ?>
                        <?php echo $fetch_ass_data->name; ?></td>
                        <?php
                      }
                    }
                      ?>
                  
                         <td> <?php 
                      $serial = $fetch->auto_serial;
                      $org = mysqli_query($con,"SELECT x.*,y.* FROM  aset_stock_entry x ,prj_organisation  y WHERE x.organisation = y.id AND x.auto_serial = '$serial'  GROUP BY x.auto_serial");
                      while ($fetch_org = mysqli_fetch_object($org)) {
                       ?>
                     <?php echo $fetch_org->organisation; ?>
                       <?php
                     }
                     ?></td>
                        <?php

                        $serial = $fetch->auto_serial;
                        // echo $serial;
                        $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no AND y.status = '1' ORDER BY y.id DESC LIMIT 1") ;
                        if(mysqli_num_rows($ass_data) > 0){
                        while($fetch_ass_data = mysqli_fetch_object($ass_data))
                        {


                        ?>
                            <td><?php echo $fetch_ass_data->project_site  ?></td>
                            <td><?php echo $fetch_ass_data->fullname; ?></td>
                            <td><?php echo $fetch_ass_data->assaign_dt; ?></td>
                            <td>Assigned</td>

                             <td><!-- <a href="item_creation.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>view</b></a> -->
                            <a href="stock_detal_data.php?id=<?php echo $fetch_ass_data->xid;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>

                            
                        </td>
                        <?php 

                        }
                        } 

                        else 
                        {
                        ?>
                              <td><?php echo $fetch->godowo; ?></td>
                              <td></td>
                              <td></td>
                               <td>Not assigned</td>
                              <td><!-- <a href="item_creation.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>view</b></a> -->
                            <a href="stock_detal_data.php?id=<?php echo $fetch->id;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a>
                            
                            
                        </td>
                        <?php 
                        }
                        
                        ?>
                     
                       
                    </tr> 
                   <?php $i++; } ?>
                   </tbody>
            </table>
            </div>
         </div>
      </div>
   </div>               
<?php
}
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra
$stylesheet = '<style>.table td, .table th {
        font-size: 11px;
    }
.bordn{
  border-bottom:none;
}</style>';
$mpdf->WriteHTML($stylesheet,1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Stock Report.pdf', 'D'); 
exit;
?>