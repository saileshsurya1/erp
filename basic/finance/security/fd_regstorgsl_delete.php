<?php include("../../config.php"); ?>
<?php
    if(isset($_POST['organisation'])) {
       $orgid= $_POST['organisation'];
?>     
<span style="margin-left: 12px;">
<button id="livefdr" class="btn btn-primary btn-md" style="font-weight: bold;">Live</button>
<button id="clser" class="btn btn-danger btn-xm" style="font-weight: bold;">Closed</button>            
</span><br><br> 
<div id="fdopt" class="col-lg-12">
</div>
<script type="text/javascript">
    $(document).ready(function(){
        $("#clser").click(function(){
            var organysr =$("#slctorg").val();
            if(organysr !=''){
                $.ajax({ 
                    url:"<?php echo SITE_URL; ?>/basic/finance/security/fd_closedrg.php",    
                    data:{orga:organysr},
                    type:'POST',
                    success:function(data) {
                        $("#fdopt").html(data);
                        $('#alfd').DataTable({
                            pagingType: "full_numbers",
                            stateSave: true  
                        });
                        getclTotala();
                    }
                })
            }
        })
    })
</script>
<script type="text/javascript">
    function getclTotala()
    {
        var actctol=0 ;
        $(".ctol" ).each(function() {
            actctol += Number($( this ).text());
        });
        $('#sumactval').text(actctol.toFixed(2));
    }
</script>
<script type="text/javascript">
    $(document).ready(function(){
        $("#livefdr").click(function(){
            var organlv =$("#slctorg").val();
            if(organlv !=''){
                $.ajax({
                    async: true,
                    url:"<?php echo SITE_URL; ?>/basic/finance/security/fd_closedrg.php",
                    data:{organisation:organlv},
                    type:'POST',
                    success:function(data) {
                        $("#fdopt").html(data);
                        $('#alfd').DataTable({
                            pagingType: "full_numbers",
                            stateSave: true
                        });
                        getTotala();
                    }
                })
            }
        })
   })
</script>
<script type="text/javascript">
    function getTotala()
    {
        var acttol=0 ;
        $( ".tol" ).each(function() {
            acttol += Number($( this ).text());
        });
        $('#sumval').text(acttol.toFixed(2));
    } 
</script>
<?php } ?>