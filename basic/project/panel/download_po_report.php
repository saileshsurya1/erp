<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
$filename = "sim_po_status_report_sheet.csv";
$file = fopen($filename,"w");

$arr = array("Po No.","Date","Project");
fputcsv($file,$arr);

if(isset($_GET['sprid']) && isset($_GET['prid']))
    {
        $p_id = $_GET['prid'];
        $sp_id = $_GET['sprid'];
        
        $newm = "SELECT x.`award_value` FROM prj_order x, prj_order_details y WHERE x.`project_name`='$p_id' AND y.`sp_name`='$sp_id' AND x.`unique_id`=y.`unique_id`";
        $resm = mysqli_query($con,$newm);
        $fetchs = mysqli_fetch_object($resm); 

        $ftqry = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$p_id' AND `subprj_id`='$sp_id'");
        $ftobj = mysqli_fetch_object($ftqry); 
        
    }

                  $po = $_GET['po'];
                  $dte = $_GET['dte'];
                  $pid = $_GET['pid'];

                  $qry = mysqli_query($con, "SELECT pname FROM prj_project WHERE id=".$pid);
                  $obj = mysqli_fetch_object($qry);
                  $pro = $obj->pname;

                  $arr = array($po,$dte,$pro); 
                  fputcsv($file,$arr);

                  $lineData = array("SL NO.","Material","UOM","Qty");

                  $myqry = mysqli_query($con, "SELECT DISTINCT x.created_on as cdt FROM prj_dispatch x, prj_dispatch_initial_pr_material y WHERE x.unique_id=y.unique_id AND y.ref_po_no='$po' GROUP BY cdt");

                    $i = 1;
                    while($myobj = mysqli_fetch_object($myqry)){
                        
                      $date = $myobj->cdt;

                      $dte = "LOT ".$i." Tr. No. Dt.-".$date; 

                      $i++;

                      array_push($lineData,$dte); 

                    }                                                  
$nwln = array("Total Disp","Pending");
$tstln = array_merge($lineData,$nwln);
//print_r($lineData);
//exit();
fputcsv($file,$tstln);

$ftqry = mysqli_query($con, "SELECT y.*, z.material_name as mat FROM prj_po_order x, prj_dispatch_initial_po_material y, prj_material z WHERE y.po_no='$po' AND x.po_no=y.po_no AND y.modl_id=z.id GROUP BY y.modl_id");

$i =1;

while($ftobj=mysqli_fetch_object($ftqry))
{         
                $sl = $i;
                $mat = $ftobj->mat;
                if(isset($ftobj->uom)){ $uom = $ftobj->uom; }else{ $uom = 'NA'; }
                if(isset($ftobj->ordr_qty)) { $fq = $ftobj->ordr_qty; } else { $fq = 0; }
                //$ftobj = mysqli_fetch_object($fetqry);
                $lineData = array($sl,$mat,$uom,$fq);
                //fputcsv($file,$lineData);

                $myqry1 = mysqli_query($con, "SELECT DISTINCT x.created_on as cdt FROM prj_dispatch x, prj_dispatch_initial_pr_material y WHERE x.unique_id=y.unique_id AND y.ref_po_no='$po' GROUP BY cdt");

                $j = 1;
                
                while($myobj1 = mysqli_fetch_object($myqry1)){
                
                $nwqry = mysqli_query($con, "SELECT y.`dispatched_qty_pr` FROM prj_dispatch x, prj_dispatch_initial_pr_material y WHERE x.unique_id=y.unique_id AND y.matrl_id_pr='$ftobj->modl_id' AND y.ref_po_no='$po' AND x.created_on='$myobj1->cdt'");
                $nwobj=mysqli_fetch_object($nwqry);

                if(isset($nwobj->dispatched_qty_pr)) { $dis = $nwobj->dispatched_qty_pr; } else { $dis = 0; }
                $j++; 

                //$lineData = array($dis);
                array_push($lineData,$dis);
                //fputcsv($file,$lineData);

              }

                $ttl = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as smqty FROM prj_dispatch x, prj_dispatch_initial_pr_material y WHERE x.unique_id=y.unique_id AND y.matrl_id_pr='$ftobj->modl_id' AND y.ref_po_no='$po'");
                $ft_tl = mysqli_fetch_object($ttl);
                if(isset($ft_tl->smqty)) { $sum = $ft_tl->smqty; } else { $sum = 0; } 

                $res = $ftobj->ordr_qty-$ft_tl->smqty;

  
$nwln = array($sum,$res);
$tstln = array_merge($lineData,$nwln);
fputcsv($file,$tstln);


$i++; }

fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
unlink($filename);
exit();
?>