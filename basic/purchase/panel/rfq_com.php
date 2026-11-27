<?php require_once('../../config.php'); ?>
<?php 
$result = mysqli_query($con,"SELECT * FROM `prj_rfq` WHERE `status`='1' ORDER BY `id` DESC");

while($fetch=mysqli_fetch_object($result))

{
$arrSupAmnt = array();

 $arrSupgst = array();

 $arrSupSum = array();

 $reid = $fetch->rfq_no;
 $id = $fetch->id;

 $new6 = mysqli_query($con, "SELECT y.`material_id` FROM `prj_rfq` x,`prj_item_req_all` y WHERE x.`unique_id`=y.`unique_id` AND x.`rfq_no`=$reid ");

       $j = 0;

                    while($fetchml4 = mysqli_fetch_object($new6)){

                         $new7= mysqli_query($con, "SELECT x.`amount`, x.`gst_amount` FROM `prj_cs_quotation_material` x, `prj_cs_quotation` y WHERE y. `rfq_no` = $reid AND y.`status`='1' AND  x.`unique_id` = y.`unique_id` AND x.`rate` <> 0 AND x.`matid`= ".$fetchml4->material_id);                        

 $arrRate[$j] = array();

 $arrGST[$j] = array();

 while($fetchmX5 = mysqli_fetch_object($new7)){     

     $arrRate[$j][] = $fetchmX5->amount;

     $arrGST[$j][] = $fetchmX5->gst_amount;
                    } 

                $j++;    }
                    

     $new5 = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `rfq_no` = $reid AND status='1'");

     $k = 0; 

                    while($fetchmX3 = mysqli_fetch_object($new5)){ 


                    $arrSupAmnt[] = $fetchmX3->total_sum_amount;

                    $arrSupgst[] = $fetchmX3->total_sum_gst;

                    $arrSupSum[] = $fetchmX3->total_sum_all; 

$new8 = mysqli_query($con, "SELECT y.`material_id` FROM `prj_rfq` x,`prj_item_req_all` y WHERE x.`unique_id`=y.`unique_id` AND x.`rfq_no`=$reid");

       $l = 0; 

                    while($fetchml6 = mysqli_fetch_object($new8)){
                       

                       $supRate = MIN($arrRate[$l]);

                       $supGST = MIN($$arrGST[$l]);


                       $new9= mysqli_query($con, "SELECT x.`rate` FROM `prj_cs_quotation_material` x, `prj_cs_quotation` y WHERE y.`rfq_no` = $reid AND y.`status`='1' AND  x.`unique_id` = y.`unique_id` AND y.`unique_id` = '$fetchmX3->unique_id' AND x.`matid`= ".$fetchml6->material_id);

                       $fetchmPa1 = mysqli_fetch_object($new9);                       

                         if($fetchmPa1->rate == 0){  $arrSupAmnt[$k] = $arrSupAmnt[$k] + $supRate; 

                            $arrSupgst[$k] = $arrSupgst[$k] + $supGST;

                            $arrSupSum[$k] = $arrSupAmnt[$k] +  $arrSupgst[$k];

                          }

                  $l++;  }
                    

                  $k++;  

                   }

                   $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `rfq_no` = $reid AND status='1' ");

                    $i = 0;

                    $count = 0; $label = "";

                    while($fetchmX = mysqli_fetch_object($new)){
                       

                $perSupSum = (($arrSupSum[$i]-min($arrSupSum))/max($arrSupSum))*100;
                
                  if(number_format($perSupSum,2)<3){
                    $count++;
                  }
$i++;
                  } 

                  if($count>1) {
                    $label = "Competitive";
                  } else {
                    $label = "Non Competitive";
                }

              $new_query = "UPDATE `prj_rfq` SET `rfq_status` = '$label' WHERE `id` = '$id' AND `rfq_no` = $reid";




        $new_sql = mysqli_query($con, $new_query);

               }