
<?php
 // include('../config.php'); 

 //  $get_flddtls= mysqli_query($con, "SELECT * FROM `resco_setfield_dtls` WHERE `status`='1' ORDER BY id ASC");
 //  $result = array();
 //  $result1 = array();
  
 //    while($row = mysqli_fetch_assoc($get_flddtls))
 //    {

 //        
 //      $result[] = $row['fild_cod'];
 //      $result1[] = $row['caculatn_nm'];
             
 //         //$rr++;
 //    }
    //echo'<pre>';
      //print_r($result);
      //echo'<pre>';
      //print_r($result1);

function RemoveChar($str,$data,$getfield)
{
     
  $res = str_ireplace($getfield, $data, $str);
      // returning the result

    if(preg_match("/[a-z]/i", $res)){
      $str2 = RemoveChar($res,$data,$getfield);
      return $str2;
      }else{
      return $res;
    }

 } 
  // Given string

//   $data =  $result1;
//   $getfield = $result; //get the value from database.
//   //echo'<pre>';

//  // print_r($data);
//    $str = "((C+D)*E)";
 
//    $str1 = RemoveChar($str,$data,$getfield); 

//   $p = eval('return'.$str1.';');

// echo $p;
?>