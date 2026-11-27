<?php
  require_once('../../../../auth.php');
  require_once('../../../../config.php'); 
  require_once('get_calculation.php'); 
?>
<?php
  $fild_cod = $_POST['fild_cod'];
  $caculatn_nm = $_POST['caculatn_nm'];
  
  $data =  $caculatn_nm;
  $getfield = $fild_cod; 
  //print_r($data); die();
  $total = count($data); //die;
  for($i=0; $i<$total; $i++)
  {
    $str = "($data[$i])"; //die;
    $all_data1 = RemoveChar($str,$data,$getfield); 
    $all_data_val = eval('return'.$all_data1.';');
    //$all_dataval[] = round(($all_data_val), 2);
    //$all_dataval = round(($all_data_val), 2);
    //echo $all_dataval;
    $all_dataval[] = number_format((float)$all_data_val, 2, '.', '');
  }
  echo json_encode($all_dataval);
  
?>
                                        