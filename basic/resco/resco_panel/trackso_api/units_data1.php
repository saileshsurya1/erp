<?php
require_once('../../../auth.php');
require_once('../../../config.php');
?>
  <script type="text/javascript">
        $(document).ready(function(){
          var dataTable = $('#maintain_table2').DataTable({
            dom: 'lBfrtip',
              buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'A0'},
              {extend: 'print',
                  customize: function(win) {
                      $(win.document.body).addClass('white-bg');
                      $(win.document.body).css('font-size', '10px');
                      $(win.document.body).find('table')
                              .addClass('compact')
                              .css('font-size', 'inherit');
          }
            }
        ]
          });
        });
    </script>
     <?php
       
                  if(isset($_POST['from_dt']) || isset($_POST['to_dt']))
                  {
                    $fromdt = $_POST['from_dt'];
                    $_SESSION['fromdate']=$_POST['from_dt'];
                    $todt = $_POST['to_dt'];
                    $_SESSION['todate']=$_POST['to_dt'];
                    $whr_complit="AND DATE(resco_trackso_untdatadtls.date) BETWEEN '$fromdt' AND '$todt'";
                  }else{
                    $whr_complit="AND 1=1";
                  }
                  ?> 
                    <table class="table table-striped" id="maintain_table2">
                              <?php
                              if($_SESSION['selectnumber']==""){
                                $sql = "SELECT * FROM resco_trackso_untdatadtls WHERE unitkey_id ='".$_POST['unit_key']."' $whr_complit ORDER BY id DESC";  
                              }else{
                                $parm_name = '`'.implode('`, `', $_SESSION['selectnumber']).'`';
                                $sql = "SELECT id,unitkey_id,date,Trackso_Date,$parm_name FROM resco_trackso_untdatadtls WHERE unitkey_id ='".$_POST['unit_key']."' $whr_complit ORDER BY id DESC";  
                              }
                           
                              $result = mysqli_query($con, $sql);
                              $arr = mysqli_fetch_all($result, MYSQLI_ASSOC);
                              
                              echo "<pre>";
                              //print_r($arr);
                               $count=count($arr);
                          
                              if($count >0)
                              {
                                $coloumns = array_keys($arr[0]);

                                $count = count($coloumns);
                                $count1 = count($arr);

                                ?>
                                <thead> 
                                  <tr>
                                    <?php
                                    for($i=3;$i<$count;$i++)
                                    {
                            
                                      if($arr[0][$coloumns[$i]] != NULL)
                                      {
                                        $coloumns_fld = str_replace('_', '  ', $coloumns[$i]);
                                        echo '<th>'.$coloumns_fld.'</th>';
                                      }
                                    }
                                    ?>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php
                                    for($j=0;$j<$count1;$j++)
                                    {
                                      echo "<tr>";
                                      for($i=3;$i<$count;$i++)
                                      {
                                        //if($arr[$j][$coloumns[$i]] != NULL)
                                        if($arr[0][$coloumns[$i]] != NULL )
                                        {
                                          echo '<td>'.$arr[$j][$coloumns[$i]].'</td>';
                                        }
                                      }
                                      echo "</tr>";
                                    }
                                  ?>
                                </tbody>
                              <?php
                              }
                              else
                              {
                                echo '<thead><tr><td></td></tr></thead>';
                                
                              } ?>

                              <?php
                             
                              ?>
                            </table>
                      