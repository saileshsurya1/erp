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
                
                if($_SESSION['fromdate']=="" || $_SESSION['todate']=="")
                {
                  $whr_complit="AND 1=1";}
                  else{
                    $fromdt =$_SESSION['fromdate'];
                  $todt = $_SESSION['todate'];
                  $whr_complit="AND DATE(resco_trackso_untdatadtls.date) BETWEEN '$fromdt' AND '$todt'";
                  }
                  
                
                  ?> 

                    
                      <table class="table table-striped" id="maintain_table2">
                               
                              <?php
                                
                                $selectednumbers = $_POST['selectednumbers'];
                                $_SESSION['selectnumber']=$_POST['selectednumbers'];
                                $parm_name = '`'.implode('`, `', $selectednumbers).'`';

                              $sql = "SELECT Trackso_Date,$parm_name FROM resco_trackso_untdatadtls WHERE unitkey_id ='".$_POST['unit_key']."' $whr_complit ORDER BY id DESC";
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
                                    for($i=0;$i<$count;$i++)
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
                                      for($i=0;$i<$count;$i++)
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

                            </table>
                      