<?php 
	$api_key="079B9546B8328014ECA25BDC04B99B88021267BF";
    //api_sign_in using Api key
    function track_login()
    {
    	global $api_key;
        /* API URL */
	    $url = 'https://integrationsapi.trackso.in/integrations/v1/api_sign_in';
	        
	    /* Init cURL resource */
	    $ch = curl_init($url);
	        
	    /* Array Parameter Data */
	    $data = ['email'=>'surya.group095@gmail.com', 'password'=>'surya123'];
	        
	    /* pass encoded JSON string to the POST fields */
	    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
	        
	    /* set the content type json */
	    $headers = [];
	    //$headers[] = 'Content-Type:application/json';
	    $headers[] = "X-API-Key:".$api_key;
	    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	        
	    /* set return type json */
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	        
	    /* execute request */
	    return $result = curl_exec($ch);
	         
	    /* close cURL resource */
	    curl_close($ch);
    }
    function all_sites($token,$page,$per)
    {
    	global $api_key;
        /* API URL */
	    $url = 'https://integrationsapi.trackso.in/integrations/v1/sites?page='.$page.'&per='.$per;
	        
	    /* Init cURL resource */
	    $ch = curl_init($url);
	        
	    /* Array Parameter Data */
	    //$data = ['page'=>$page, 'per'=>$per];
	        
	    /* pass encoded JSON string to the POST fields */
	    //curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
	        
	    /* set the content type json */
	    $headers = [];
	    $headers[] = 'Content-Type:application/json';
	    $token = $token;
	    $headers[] = "X-API-Key:".$api_key;
	    $headers[] = "X-Auth-Token:".$token;
	    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	        
	    /* set return type json */
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	        
	    /* execute request */
	    return $result = curl_exec($ch);
	         
	    /* close cURL resource */
	    curl_close($ch);
    }
    function all_units($token,$page,$per)
    {
    	global $api_key;
        /* API URL */
	    $url = 'https://integrationsapi.trackso.in/integrations/v1/units?page='.$page.'&per='.$per;
	        
	    /* Init cURL resource */
	    $ch = curl_init($url);
	        
	    /* Array Parameter Data */
	    //$data = ['page'=>$page, 'per'=>$per];
	        
	    /* pass encoded JSON string to the POST fields */
	    //curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
	        
	    /* set the content type json */
	    $headers = [];
	    $headers[] = 'Content-Type:application/json';
	    $token = $token;
	    $headers[] = "X-API-Key:".$api_key;
	    $headers[] = "X-Auth-Token:".$token;
	    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	        
	    /* set return type json */
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	        
	    /* execute request */
	    return $result = curl_exec($ch);
	         
	    /* close cURL resource */
	    curl_close($ch);
    }
    function units_parameter($token,$unit_key,$page,$per)
    {
    	global $api_key;
        /* API URL */
	    $url = 'https://integrationsapi.trackso.in/integrations/v1/parameters?unit_key='.$unit_key.'&page='.$page.'&per='.$per;
	        
	    /* Init cURL resource */
	    $ch = curl_init($url);
	        
	    /* Array Parameter Data */
	    //$data = ['page'=>$page, 'per'=>$per];
	        
	    /* pass encoded JSON string to the POST fields */
	    //curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
	        
	    /* set the content type json */
	    $headers = [];
	    $headers[] = 'Content-Type:application/json';
	    $token = $token;
	    $headers[] = "X-API-Key:".$api_key;
	    $headers[] = "X-Auth-Token:".$token;
	    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	        
	    /* set return type json */
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	        
	    /* execute request */
	    return $result = curl_exec($ch);
	         
	    /* close cURL resource */
	    curl_close($ch);
    }
    function all_unit_data($token,$data)
    {
    	global $api_key;
        /* API URL */
	    $url = 'https://integrationsapi.trackso.in/integrations/v1/unit_data';
	        
	    /* Init cURL resource */
	    $ch = curl_init($url);
	        
	    /* Array Parameter Data */
	    //$data = ['page'=>$page, 'per'=>$per];
	        
	    /* pass encoded JSON string to the POST fields */
	    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
	        
	    /* set the content type json */
	    $headers = [];
	    $headers[] = 'Content-Type:application/json';
	    $token = $token;
	    $headers[] = "X-API-Key:".$api_key;
	    $headers[] = "X-Auth-Token:".$token;
	    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	        
	    /* set return type json */
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	        
	    /* execute request */
	    return $result = curl_exec($ch);
	         
	    /* close cURL resource */
	    curl_close($ch);
    }

    
?>