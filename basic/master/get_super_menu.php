<?php require_once ('../config.php'); ?>

<?php 
$menu = $_POST['mnu'];
echo createOptionView($menu, $con);

function createOptionView($menu,  $con){
      
$query = mysqli_query($con, "SELECT * FROM `master_live_menu` WHERE `id`=" . $menu);

                     $sql = mysqli_fetch_object($query);
                    
                     if (!$sql->parent_id==0)
                            {  
                            echo ',' . $sql->super_menu;    
                           createOptionView($sql->parent_id, $con); 
                            
                         
                            } 
                          
                        return $super_mnu;
                        }
?>