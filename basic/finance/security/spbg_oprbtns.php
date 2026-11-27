<?php include("../../config.php");  ?>
<?php
    if(isset($_POST['orgnsspbg'])) {
    	$emdorgan = mysqli_real_escape_string($con, $_POST['orgnsspbg']);
    ?>
<span style="margin-left: 12px;">
<button id="bglive" class="btn btn-primary btn-md" style="font-weight: bold;">Live</button>
<button id="bgclos" class="btn btn-danger btn-md" style="font-weight: bold;">Close</button>
</span>
<br><br>
<div id="chktbl"></div>
<script type="text/javascript">
    $(document).ready(function(){
    	$("#bglive").click(function(){
    		var orgnspbglv= $("#orgns_spbg").val();
         	if(orgnspbglv !=''){
	           	$.ajax({
	            	async: true,
	             	url:"spbg_operatntbl.php",
	             	data:{orgnspbglv:orgnspbglv},
	             	type:'POST',
	              	success:function(data) {
	                	$("#chktbl").html(data);
	            		$('#livebg').DataTable({
	                 		pagingType: "full_numbers",
	                  		stateSave: true 
	                  	});
	              		getlemdTotala();
	              	}
	           	})
         	}
    	});
    });
    function getlemdTotala()
    {
    	var actctol=0 ;
    	$( ".lvtol" ).each(function() {
         	actctol += Number($( this ).text());
      	});
    	$('#totlv').text(actctol.toFixed(2));
	}
    $(document).ready(function(){
    	$("#bgclos").click(function(){
    		var orgncls= $("#orgns_spbg").val();
    		if(orgncls != ''){    
    			$.ajax({
                   async:true,
                   url:"spbg_operatntbl.php",
                   data:{orgclose:orgncls},
                   type:'POST',
                   success:function(data){
                        $("#chktbl").html(data);   
		                $('#closebg').DataTable({
		                	pagingType: "full_numbers",
		                  	stateSave: true  
		                });
                    	getcemdotala();
                   	}
    			})
    		}
    	});
    });
    function getcemdotala()
    { 
    	var acttol=0 ;
    	$( ".clstol" ).each(function() {
         	acttol += Number($( this ).text());
        });
    	$('#ctotal').text(acttol.toFixed(2));
	}
</script>
<?php }?>