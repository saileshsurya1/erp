<?php
  header("Cache-Control: no-cache, must-revalidate");
  header("Content-type: application/x-msdownload");
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Type: application/x-msexcel');
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');

   //print_r($_GET); exit;
      //==============use function=========
 $filename="manualpunch_report".time().".xls";
 //print_r($filename);
  header("Content-Disposition: attachment; filename=$filename"); 
  header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
  header("Expires: 0");
  $name =$_GET["name"];
  // echo $name;exit();
    ?>
    <table>
      <thead class="bg-dark">
         <tr><td colspan='4' align='center'><strong>MANUAL PUNCHER'S REPORT of <?php echo $name ; ?></strong></td></tr>
         <tr>
            <th class=>S/N</th>
            <th class="invoicenum">REQUEST DATE</th>
            <th class="text-center rwqno">APPLIED FOR DATE</th>
            <th class="text-center rwqno">TYPE</th>
         </tr>
      </thead>
      <tbody>
         <?php
            $query =$_GET["query"];
            $short_by = " ORDER BY pdate DESC";
            $result = mysqli_query($con, $query . $short_by);
            $i =1;
            $b ="";
            $a="";
            while ($res = mysqli_fetch_object($result)) {
             if ($res->in_status == '2'){
                $raise_date=date('d-m-Y', strtotime($res->pdate));

                if($res->in_status == '2' && $res->min_entry_time != '0000-00-00 00:00:00'){
                  $indttime = $res->min_entry_time;
                  $requestdt = date('d-m-Y', strtotime($indttime)); 
                }else{ 
                  $requestdt = '0000-00-00 00:00:00'; 
                }

                if($res->in_status == '2'){
                   $b="IN"; $typ="in"; 
                }else if($res->out_status == '2'){
                  $b="OUT"; $typ="out"; 
                } 
          ?>
                  <tr>
                   <td><?php echo $i;?></td>
                   <td><?php echo $raise_date; ?></td>
                   <td><?php echo $requestdt;?></td>
                   <td><?php echo $b; ?></td>
                </tr>
          <?php
                  $i++;
              }

              if ($res->out_status == '2'){
                $raise_date=date('d-m-Y', strtotime($res->pdate));

                if($res->out_status == '2' && $res->mout_entry_time != '0000-00-00 00:00:00'){
                  $outdttime = $res->mout_entry_time; 
                  $requestdt = date('d-m-Y', strtotime($outdttime)); 
                }else{ 
                  $requestdt = '0000-00-00 00:00:00'; 
                }

                if($res->out_status == '2'){$b="OUT"; $typ="out"; }  
          ?>   
                <tr>
                   <td><?php echo $i;?></td>
                   <td><?php echo $raise_date; ?></td>
                   <td><?php echo $requestdt;?></td>
                   <td><?php echo $b; ?></td>
                </tr>
          <?php 
                  $i++;
                }
              //   
               } 
          ?> 
      </tbody>
    </table>
