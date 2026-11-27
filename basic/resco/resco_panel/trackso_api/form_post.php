
	
<?php


//require_once('function_api.php');
//print_r($_POST);

$key1=$_POST['key1'];
$key2=$_POST['key2'];
$key3=strtotime($_POST['key3']);

$key4=strtotime($_POST['key4']);
$url = 'https://integrationsapi.trackso.in/integrations/v1/unit_data';
$data = array('key1' => $key1, 'key2' => $key2, 'key3' => $key3, 'key4' => $key4);
$options = array(
    'http' => array(
        'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
        'method'  => 'POST',
        'content' => http_build_query($data)
    )
);
$context  = stream_context_create($options);
$response = file_get_contents($url, false, $context);
if ($response === FALSE) { /* Handle error */ }
  $json_array=json_decode($response,TRUE);
   echo $json_array;
 // function display_array_recursive($json_rec){
	// 	if($json_rec){
	// 		foreach($json_rec as $key=> $value){
	// 			if(is_array($value)){
	// 				display_array_recursive($value);
	// 			}else{
	// 				echo $key.'--'.$value.'<br>';
	// 			}	
	// 		}	
	// 	}	
	// }
   //  	display_array_recursive($json_array);




 ?>