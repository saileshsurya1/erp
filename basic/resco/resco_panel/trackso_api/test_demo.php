<?php 
require_once('../../../auth.php');
require_once('../../../config.php'); 
require_once('function_api.php');
$token_dta= track_login();
$token=json_decode($token_dta);
// var_dump(json_decode($token_dta, true));
// print_r($token);
$_SESSION['token'] = $token->auth_token;
$token1 = $token->auth_token;
if (isset($_POST['insert'])) 
{
  
  $key1=$_POST['unit_key'];
  //date_default_timezone_set("Asia/Calcutta"); 
  //$key3=strtotime($_POST['from_dt']);
  //$key4=strtotime($_POST['to_date']);

  
  //echo $key3=$_POST['from_dt'];
  //echo $key3; exit(); 
  //echo $beginOfDay = strtotime("today", $key3); exit();
  // $_POST['to_date'];  

$d = DateTime::createFromFormat('Y-m-d',  $_POST['from_dt']);
if ($d === false) {
    die("Incorrect date string");
} else {
    echo $key3 = $d->getTimestamp();
}

$d = DateTime::createFromFormat('Y-m-d',  $_POST['to_date']);
if ($d === false) {
    die("Incorrect date string");
} else {
    echo $key4 = $d->getTimestamp();
}

  

// $aal=$SS;
//   $dtl= new DateTime("@$aal");  // convert UNIX timestamp to PHP DateTime
//   echo $date_timel = $dtl->format('Y-m-d'); // outp
  //echo $key2l='"Daily Energy", "Output Active Power"';
  //$key2=$_POST['parmnm'];
   //******************************************///

  // for ($i=1; $i <= 5; $i++) 
  // { 
    
  //   $per=20;
  //   $page=$i;

  //   $result=units_parameter($_SESSION['token'],$key1,$page,$per);
  //   $data=json_decode($result);
  //   //echo '<pre>';print_r($data);
  //   foreach($data->parameters as $fetch)
  //   {
  //     $w[] = $fetch->name;
  //   }                  
  // }
  // $key2 = json_encode($w);

  // echo '<pre>';
  // print_r($w);
  //echo $key2 = implode(',', $w);
  //echo $key2 = json_encode($key11);
  
  //$string_version = implode(',', $key2);

  //********************************************//
  $get_untparm = mysqli_query($con, "SELECT * FROM `resco_trckso_parm` WHERE unitkey_id='$key1'");
  while($fetch = mysqli_fetch_object($get_untparm))
  {
    $w[] = $fetch->parm_nm;
  }
  // echo '<pre>';
  // print_r($w);
  $key2 = '"'.implode('","', $w).'"';
  //$columns = "'" .implode("','", array_values($w)) . "'";
  // echo $columns; exit();
  // As per your API, the customer data should be structured this way
  $records='{ "units":{
                                    "'.$key1.'": [
                                    '.$key2.'
                                    ]},
                                    "from":'.$key3.',
                                    "to":'.$key4.'
                                    }';
  //////////////////////////////////////////////////////////////////////////
  $api_key="079B9546B8328014ECA25BDC04B99B88021267BF";


  $url = 'https://integrationsapi.trackso.in/integrations/v1/unit_data';
        
  /* Init cURL resource */
  $ch = curl_init($url);
      
  /* Array Parameter Data */
  //$data = ['page'=>$page, 'per'=>$per];
      
  /* pass encoded JSON string to the POST fields */ 
  curl_setopt($ch, CURLOPT_POSTFIELDS, $records);
      
  /* set the content type json */
  $headers = [];
  $headers[] = 'Content-Type:application/json';
  $token = $token1;
  $headers[] = "X-API-Key:".$api_key;
  $headers[] = "X-Auth-Token:".$token;
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
      
  /* set return type json */
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      
  /* execute request */
   $result = curl_exec($ch);
       
  /* close cURL resource */
  curl_close($ch);

  

  if($result !==false)
  {
    //var_dump($response); 
    //print_r($result);
    if($result!=''){
      // //print_r($result);
      $data1=json_decode($result);
      //echo '<pre>';print_r($data1); die;
      // print_r($result->getData()); die;
      //*********************testing purpose start**************************//
      // $result = json_decode($result, true);
      // //$result = reset($result)['data'];
      // $result = reset($result)['data'];
      // $sql  = "INSERT INTO featured";
      // $sql .= " (`".implode("`, `", array_keys($result[0]))."`) VALUES"; // make sure that $result contains the same number of key=>value pairs
      // foreach ($result as $array) {
      //     $sql .= " ('".implode("', '", $array)."'),";
      // }
      // $sql = substr($sql,0,-1); // remove last comma
      // // $result = mysql_query($sql) or die(mysql_error());
      // die($sql);
      //*********************testing purpose end**************************///

      //**********************my code for insert data******************************//
      $result = json_decode($result, true);
      $result = reset($result);
      echo "<pre>";
      // print_r($result); 

      // foreach($result['data'] as $ftch)
      // {
      //   $parms[] = $ftch['parameter_name'];
      //   $val[] = $ftch['value'];
      //   // $parms = $ftch['parameter_name'];
      //   // $val = $ftch['value'];
      //   $aa=$ftch['timestamp'];
      //   $dt = new DateTime("@$aa");  // convert UNIX timestamp to PHP DateTime
      //   $date_time = $dt->format('Y-m-d H:i:s'); // output = 2017-01-01 00:00:00
      //   // echo "<pre>";
      //   // print_r($date_time);
      //   //////////////////////////////////
      //   //$sql = mysqli_query($con, "INSERT INTO `resco_unitdata`(`date_time`,`timestamp`, `unt_keyid`, `value`, `parameter_name`, `unit_of_measure`, `latest_timestamp`,  `status`) VALUES ('$date_time', '".$ftch['timestamp']."', '$key1', '".$ftch['value']."', '".$ftch['parameter_name']."', '".$ftch['unit_of_measure']."', '".$ftch['latest_timestamp']."', '1')" );
        
      // }
      // if($sql)
      // {
      //   echo "ok";
      // }
      // else
      // {
      //   echo "not";
      // }
       $data = $result['data'];
       $count = count($data);
       //print_r($data);
       $cc;
       for($i=0;$i<$count;$i++)
       {
    
          if ($i== 0)
          {
            $pretimestamp = $data[$i]['timestamp'];
            $cc = 1;
            $k=0;
            $str = $data[$i]['parameter_name'].'='.$data[$i]['value'];
          }
          else
          {
            $nexttimestamp = $data[$i]['timestamp'];
          
            if($pretimestamp == $nexttimestamp)
            {
              $cc++;$k++;

              $str = $str.','.$data[$i]['parameter_name'].'='.$data[$i]['value'];
             
            }
            else
            {
              //$str = 'trackso_date='.$data[$i]['timestamp'].','.$str;
              //$str = 'unitkey_id='.$key1.'trackso_date='.$data[$i]['timestamp'].','.$str;
              //$str = 'unitkey_id='.$key1.','.'trackso_date='.$data[$i]['timestamp'].','.$str; 
              $dat = $data[$i]['timestamp'];
              $dat_1 = new DateTime("@$dat");  // convert UNIX timestamp to PHP DateTime
              $timestamp = $dat_1->format('Y-m-d H:i:s'); // output = 2017-01-01 00:00:00
              $date = $dat_1->format('Y-m-d');
              $str1 = '`unitkey_id`='."'".$key1."'".','.'`Trackso_Date`='."'".$timestamp."'".','.'`date`='."'".$date."'".','.$str; 
              print_r($str1);
              echo "<br>";
              ECHO "INSERT INTO `resco_trackso_untdatadtls` SET $str1";
              //New Timestamp
              $pretimestamp = $data[$i]['timestamp'];
              $cc = 1;

              $k=0;
              $str = $data[$i]['parameter_name'].'='.$data[$i]['value'];


            }
          }
        }
       //trackso_date='.$data[$i]['timestamp'] .','.
      // echo $timestamp = $data['timestamp'];
      // echo $parameter_name = $data['parameter_name'];
      // echo $value = $data['value'];

      $table = 'resco_trackso_untdatadtls'; /// get column name of table 
      $sql = 'DESCRIBE '.$table;
      $result = mysqli_query($con, $sql);
      $rows = array();
      while($row = mysqli_fetch_assoc($result)) {
        $cols[] = $row['Field'];
      }
       print_r($cols);
      // echo "<pre>";
      // print_r($parms);
      //$keys = array_keys($rows);
      // $columns = "'".implode("', '", $rows)."'";
      // $parms = "'" .implode("', '", $parms) . "'";
      // if($columns == $parms){
      //   echo "fgf";
      // }
      // $keys = array_keys($rows);
      // $vals = array_values($val);

      // $sql = 'INSERT INTO `table` '
      //      . '(' . implode(', ', $keys) . ') '
      //      . 'VALUES(' . implode(', ', $vals) . ')';
      //      die($sql);

      

      //******************************************************//
    }
    else{
      echo "no data available";
    }
  }
  else {
    print "Could not get a response";
  }
  exit;
  ////////////////////////////////////////////////////////////////////////////
  // $url= 'https://integrationsapi.trackso.in/integrations/v1/unit_data';
  // $options = array(
  //     'http' => array(
  //         'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
  //         'method'  => 'POST',
  //         'content' => http_build_query($data)
  //     )
  // );
  // $context  = stream_context_create($options);
  // $response = file_get_contents($url, false, $context);
  // if ($response === FALSE) { /* Handle error */ }
  //   $json_array=json_decode($response,TRUE);
  //   echo $json_array; exit();



   // function display_array_recursive($json_rec){
    //  if($json_rec){
    //    foreach($json_rec as $key=> $value){
    //      if(is_array($value)){
    //        display_array_recursive($value);
    //      }else{
    //        echo $key.'--'.$value.'<br>';
    //      } 
    //    } 
    //  } 
    // }
     //   display_array_recursive($json_array);

}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>Unit API : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../../../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../../../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../../../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../../../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../../../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->
    
    <link rel="shortcut icon" href="../../../images/favicon.png" />
    <!--Clock-->
    <script src="../../../js/clock.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script> 
    <!--//Clock-->
    <script>
      $(document).ready(function() {
        startclock ();
      })
    </script>


    <script>
    // Form Validation
    $(document).ready(function(){
      
      $("#grpsbmt").click(function(){
        var unit_key = $("#unit_key").val();
        var parmnm = $("#parmnm").val();
        var from_dt = $("#from_dt").val();
        var to_date = $("#to_date").val();

        // Checking for Blank Fields
        if( unit_key ==''){
          $("#untkymsg").html("! Please Selet The Unit Name");
          $("#erroruntky").show().delay(6000).fadeOut();
          $('#unit_key').css("border","2px solid #ec1313");  
          $('#unit_key').focus();
          return false;
        }
        if( parmnm ==''){  
          $("#parmmsg").html("! Please Selet The Parameters");
          $("#errorparm").show().delay(6000).fadeOut();
          $('#parmnm').css("border","2px solid #ec1313");  
          $('#parmnm').focus();
          return false;
        }
        if(from_dt =='') {
          $('#from_dt').css("border","2px solid #ec1313");
          alert("Select The From Date");
          $('#from_dt').focus();
          return false;
        }

        else if (to_date =='') {
          $('#from_dt').css("border","1px solid #D3D3D3");

          $('#to_date').css("border","2px solid #ec1313");
          alert("Mention To Date");
          $('#to_date').focus();
          return false;
        }

        else {
          return true;
        }
      });
    });

    </script>

    <!-- Script for DateTimepickers -->
    <script>
      $(function () {
        $('#from_dt,#to_date').datetimepicker({
          format:'YYYY-MM-DD',
        });
      });
    </script>
    <!-- End of Script for DateTimepickers -->
     <script>
      ////////////////get sub parameter name/////////////////   
      function load_unit(){
        var unit_key = $('#unit_key').val();
        //alert(unit_key);
        if(unit_key !=''){
          $.ajax({
            url:'get_untparm_nm.php',
            data:{unit_key_id:unit_key},
            type:'POST',
            success:function(response){
              var sd = $.trim(response);
              $('#sub').html(sd);
              
            }
          });
        }
        else{
          $('#sub').html('');
        }
      }
    </script>
    </head>
    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
        <?php require_once('../../../header.php'); // include Header Portion ?>

        <?php require_once('../../../menu.php'); // include Menu Portion ?>

        </nav>

        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Unit API Details</h3>
            </div>
            <!-- /.col-lg-12 -->
          </div>

          <!-- /.row -->
          <div class="row" style="margin: auto;">
          <!-- Body Starts Here -->
          <span style="float:right;">
            <!-- <button onClick='javascript:location.href="mnggroup.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button> -->
          </span>
          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <form name="form" method="post" class="forms-sample" style="margin-top: 20px;">
            <fieldset>
              <!-- <legend><h5><b style="color: #752c2c;">Details:</b></h5></legend>    -->
              <?php
              // $token_dta= track_login();
              // $token=json_decode($token_dta);
              // var_dump(json_decode($token_dta, true));
              // print_r($token);
              echo $_SESSION['token'] = $token->auth_token;
              echo "<br>";
              
              $epoch = 1664856532;
              $dt = new DateTime("@$epoch");  // convert UNIX timestamp to PHP DateTime
              echo $dt->format('Y-m-d H:i:s'); // output = 2017-01-01 00:00:00
              ?>
              <div class="row">
                <div class="col-lg-3">  
                  <div class="form-group"> 
                    <label for="Unit">Unit</label>
                    <select name="unit_key" id="unit_key" class="form-control" onchange="load_unit();">
                      <?php
                      $getunt = mysqli_query($con, "SELECT * FROM `resco_tracso_unit` WHERE `status`='1' ");
                      $selected = "selected";
                      if(mysqli_num_rows($getunt) > 0)
                      {
                        echo "<option value=''>--SELECT UNITS--</option>";
                        while($ftchunt = mysqli_fetch_object($getunt))
                        {
                          echo '<option value="'. $ftchunt->unit_key . '">'.$ftchunt->unit_nm.'</option>';
                        }
                      }
                      else{
                        echo "no data found";
                      }
                      ?>
                    </select> 
                  </div>
                  <div class="col-md-12" id="erroruntky" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="untkymsg"></strong> 
                  </div>
                </div>
                <!-- <div class="col-lg-3">  
                  <div class="form-group" id="sub"> 
                    <label for="parmnm">Parameters</label>
                    <select name="parmnm" id="parmnm" class="form-control parmnm">
                    
                    </select>
                  </div>
                  <div class="col-md-12" id="errorparm" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="parmmsg"></strong>  
                  </div>
                </div> -->
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="from_dt">From Date</label>
                    <input type="text" class="form-control" name="from_dt" id="from_dt" placeholder="Mention From Date" autocomplete="off" required>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="to_date">To Date</label>
                    <input type="text" class="form-control" name="to_date" id="to_date" placeholder="Mention To Date" autocomplete="off" required>
                  </div>
                </div>
                <div class="col-lg-12"> 
                  <div class="form-group">
                    <input type="submit" name="insert" id="insert" value="Insert" class="btn btn-success mr-2" style="margin-top: 20px; float: right;" onclick="submit_soap()">
                  </div>
                </div>
              </div>
            </fieldset>
          </form>
          
          <p style="padding-top:20px;">&nbsp;</p>


        <!-- //Body Ends Here -->     
        </div>
        <!-- /.row -->
      </div>
      <!-- /#page-wrapper -->
    <?php require_once('../../../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../../../js/startmin.js"></script>
    <script>
      $(function() {
        $("#unit_key").chosen();
        $("#parmnm").chosen();
        // $("#mat_name").chosen();
      });
    </script>
    <!-- <script>
      function submit_soap(){
      //alert('hiii');
      var key1=$("#unit_key").val();
      //alert(key1);
      var key2=$("#parmnm").val();
      //alert(key2);
      var key3=$("#from_dt").val();
      //alert(key3);
      var key4=$("#to_date").val();
      $.post("form_post.php",{key1:key1,key2:key2,key3:key3,key4:key4},
      function(data){
        $("#json_response").html(data);
      });
    }
    </script> -->
    <!-- <script>
        function submit_soap()
        {
          //alert('HH');
          var key1=$("#unit_key").val();
          //alert(key1);
          var key2=$("#parmnm").val();
          //alert(key2);
          var key3=$("#from_dt").val();
          //alert(key3);
          var key4=$("#to_date").val();
          //alert(unit_key);
          $.post('form_post.php',
          {
              key1:key1,
              key2:key2,
              key3:key3,
              key4:key4
          },
          function(data, status){
            //var response = JSON.parse(data);
            //$.each(response, function(key,value) {
            //   alert(value.aplicbl_date);
            // });
            //alert(data);
            $('#json_response').html(data);
          });
        }
      </script> -->
  </body>
</html>
