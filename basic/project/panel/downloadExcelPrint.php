
<?php 
  require_once('../../config.php'); 
  error_reporting(0);

  $table_first_html=''; 

if(isset($_POST['prid'])){
    if(isset($_POST['sprid'])){

       $project = $_POST['prid'];  
       $subproj = $_POST['sprid']; 
      
      if($subproj!=''){

      $res = mysqli_query($con,"SELECT x.*, a.`distname`, b.`blockname`, c.`gpname`, f.bms,f.qty as assigqty,g.sub_bms,d.`villagename`,z.id FROM prj_order_add x, prj_order_details y, prj_order z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d ,prj_vendor_assign e,prj_vndr_bms_assign f,prj_sub_bms g WHERE z.`project_name`='$project' AND y.`sp_name`='$subproj'AND x.`unique_id`=y.`unique_id` AND y.`unique_id`=z.`unique_id` AND a.`id`=x.`did` AND b.`id`=x.`bid` AND c.`id`=x.`gid` AND  d.`id`=x.`vid` AND e.project_id = z.id AND e.`unique_id`=f.`unique_id` AND f.bms=g.id  AND x.`habitatname`=f.`habitat` group by x.`habitatname`,f.bms");

      }
  }
  if(isset($_POST['bm'])){

     $project = $_POST['prid'];  
     $subproj = $_POST['sprid']; 
     $bm = $_POST['bm']; 


      if($bm!=''){
       
        

      $res = mysqli_query($con,"SELECT x.*, a.`distname`, b.`blockname`, c.`gpname`, f.bms,f.qty as assigqty,g.sub_bms,d.`villagename`,z.id FROM prj_order_add x, prj_order_details y, prj_order z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d ,prj_vendor_assign e,prj_vndr_bms_assign f,prj_sub_bms g WHERE z.`project_name`='$project' AND y.`sp_name`='$subproj'AND x.`unique_id`=y.`unique_id` AND y.`unique_id`=z.`unique_id` AND a.`id`=x.`did` AND b.`id`=x.`bid` AND c.`id`=x.`gid` AND  d.`id`=x.`vid` AND e.project_id = z.id AND e.`unique_id`=f.`unique_id` AND f.bms=g.id  AND x.`habitatname`=f.`habitat` AND f.bms='$bm'  group by x.`habitatname`,f.bms ");

      }
  
}
 
  $table_first_html.='

    <table id="table_salesreport">
        <thead>
          <tr>
            <th>S/N</th>
          <th>DIST</th>
          <th>BLOCK</th>
          <th>GP</th>
          <th>HABITAT</th>
          <th>BM</th>
          <th>UNIT</th>
          <th>ASSIGNED</th>
          <th>PENDING</th>
          
          </tr>
        </thead>
    <tbody>';

$i=0;
while($get_val = mysqli_fetch_object($res)) { 

  $sql_work_qty = mysqli_query($con,"SELECT a.*  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$get_val->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` =  '$project' "); 
                 if(mysqli_num_rows($sql_work_qty)>0)
                 {
                  $sql_work_qty = mysqli_query($con,"SELECT SUM(a.vendor_qty) as total_vendor_qty  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$get_val->bms' AND b.`id`=a.`sub_work_lbr`  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` = '$project' "); 

                  $row_work_qty=mysqli_fetch_object($sql_work_qty);
                   $work_qty=$row_work_qty->total_vendor_qty;
                 }
                 else
                 {
                  $work_qty=1;
                 }

                $qty = $get_val->qty;
                 $unit = $work_qty*$qty;
                 $pend = $unit - $get_val->assigqty;
        $table_first_html.='
          <tr>
            <td>'.$i.'</td>
            <td>'.$get_val->distname.'</td>
            <td>'.$get_val->blockname.'</td>
            <td>'.$get_val->gpname.'</td>
            <td>'.$get_val->habitatname.'</td>
            <td>'.$get_val->sub_bms.'</td>
            <td>'.$unit.'</td>
            <td>'.$get_val->assigqty.'</td>
            <td>'.$pend.'</td>
           
           
          </tr>';
          $i++;
      }
        
  
    $table_first_html.='
    </tbody>
  </table>';
}
else{
   $table_first_html.='

   no record found'; 

}

  if ($_POST['getvaltype']=='excel') 
  {
    // header("Content-type: application/octet-stream"); 
    // header("Content-Disposition: attachment; filename=Sales Report.xls");
    echo $table_first_html;
  }

  if ($_POST['getvaltype']=='print') 
  {
    echo $table_first_html;
  }
 
?>



    












    








