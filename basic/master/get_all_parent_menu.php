<?php include("../config.php"); ?>
<?php
	$menuid = $_POST['menuID'];
    $query = mysqli_query($con, "SELECT * FROM `master_menu` WHERE `status`='1'  AND `id`=" . $menuid);
                     $sql = mysqli_fetch_object($query);
                        //$html ='<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12"><div class="form-group mb-1"><select class="form-control" name="module" id="module" readonly><option>'.$sql->menu_nme.'</option></select></div></div>';
                     if (!$sql->id==0)
                            {
                            $html1 = createOptionView($sql->parent_id, $con); 
                           //$html1 .= $html;
                            }
             echo $html1;
		
function createOptionView($menu, $con)
         { 
                     $query = mysqli_query($con, "SELECT * FROM `master_menu` WHERE `status`='1' AND `url` = '0' AND `id`=" . $menu);
                     $sql = mysqli_fetch_object($query);
                     //$html ='<div class="col-lg-2 col-md-2 col-sm-6 col-xs-12 mnu2"><div class="form-group mb-1"><input class="form-control" name="module" id="modules" readonly value="'.$sql->menu_nme.'" /></div></div>';
                     $html ='<input name="module" id="modules" value="'.$sql->menu_nme.'" type="hidden" />';
                     if (!$sql->id==0)
                            { 
                            $html1 = createOptionView($sql->parent_id, $con); 
                           $html1 .= $html;
                            }
             return $html1;
         }
?>