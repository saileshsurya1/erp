<script>
      	  				getcname(1);
      	  				function getcname(vall){
      	  					var orgns=$("#org").val();		
      	  					if(vall != "") {
      	  						var orgname=$("#org option:selected").text();
      	  						var pgheading=$(".page-header").text();
      	  						$(".page-header").text("Finance Reports/ Statements For "+orgname);
      	  						$("#us_type").val(16);
      	  						$(".panel-body").show();
      	  						$("#headdiv").show();
      	  						$("#suppdtls").hide();
      	  						$("#downloadiv").hide();
      	  					}else{
      	  						document.location="finreport.php";
      	  					}

      	  					$("#csttypediv").hide();

      	  					$("#downloadiv").show();
      	  					$("#custoptions").load("util4.php?action=gstoptions&orgns="+orgns).fadeIn("fast");
      	  					supl("",21);
      	  				}

      	  				function supl(cstmrtype,custid){
      	  					//alert(custid);
      	  					$("#suppdtls").html('<div id="loader"></div><div id="pageoverlay"></div>');
      	  					//$("#usertype"+us_type).addClass("active");					
      	  					
      	  					var orgns=$("#org").val();
      	  					var us_type=$("#us_type").val();				
      	  					if(orgns ==""){
      	  						alert('Please Select Organisation..............');
      	  						$('#org').css("border","2px solid #ec1313");
      	  						$('#org').focus();	 
      	  					}else{
      	  						var fdts = "";
      	  						var tdts = "";					
      	  						var fdts=$("#fdts").val();
      	  						var tdts=$("#tdts").val();

      	  						//var cstmrtype=$("#cstmrtype").val();
      	  						//var custid=$("#custid").val();
      	  						var cstmrtypestmt="";
      	  						var custidstmt="";				
      	  						if(typeof cstmrtype=="undefined" || cstmrtype==""){
      	  							cstmrtypestmt="";
      	  						}
      	  						else {
      	  							cstmrtypestmt+="&cstmrtype="+cstmrtype;
      	  						}	
      	  						
      	  						if(typeof custid=="undefined" || custid==""){
      	  							custidstmt="";
      	  						}
      	  						else {
      	  							custidstmt+="&custid="+custid;  
      	  						}	

      	  						//console.log('us_type='+us_type+'\norgns='+orgns+'\ncstmrtypestmt='+cstmrtypestmt+'\ncustidstmt='+custidstmt+'\nfdts='+fdts+'\ntdts='+tdts);

      	  						$("#frm_date").val(fdts);
      	  						$("#t_date").val(tdts);
      	  						$("#organisation_id").val(orgns);
      	  						$("#c_type").val(cstmrtype);
      	  						$("#c_id").val(custid);

      	  						if(us_type==1 || us_type==2 || us_type==3 || us_type==4 || us_type==11 || us_type==15 || us_type==16){
      	  							$("#downloadiv").show();
      	  						}else{
      	  							$("#downloadiv").hide();
      	  							$("#cstmrtype").val("");
      	  							$("#custid").val("");
      	  						}

      	  						var orgname=$("#org option:selected").text();
      	  						var headname=$("#us_type option:selected").text();
      	  						var pgheading="Finance Reports/ Statements";
      	  						if(orgns!='')pgheading+=" For "+orgname;
      	  						if(us_type>0){
      	  							pgheading=headname+" "+pgheading;
      	  							if(us_type ==1){//New supplier							
      	  								$('#suppdtls').load('util.php?action=supplierlist4ledger&orgns='+orgns+cstmrtypestmt+custidstmt+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
      	  							}			
      	  							else if(us_type ==2){ //new vendor							
      	  								$('#suppdtls').load('util2.php?action=vendlist4ledger&orgns='+orgns+cstmrtypestmt+custidstmt+'&fdts='+fdts+'&tdts='+tdts+'&us_type='+us_type).fadeIn('fast');
      	  							}			
      	  							else if(us_type ==3){ //new transport							
      	  								$('#suppdtls').load('util2.php?action=translist4ledger&orgns='+orgns+cstmrtypestmt+custidstmt+'&fdts='+fdts+'&tdts='+tdts+'&us_type='+us_type).fadeIn('fast');
      	  							}			
      	  							else if(us_type ==4){ //new emp							
      	  								$('#suppdtls').load('util2.php?action=emplist4ledgr&orgns='+orgns+cstmrtypestmt+custidstmt+'&fdts='+fdts+'&tdts='+tdts+'&us_type='+us_type).fadeIn('fast');
      	  							}
      	  							//else if(us_type == "4")$('#suppdtls').load('employee.php?orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
      	  							else if(us_type ==11){							
      	  								$('#suppdtls').load('util.php?action=custlist4ledger&orgns='+orgns+cstmrtypestmt+custidstmt+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
      	  							}
      	  							else if(us_type ==15){							
      	  								$('#suppdtls').load('util4.php?action=genlist4ledger&orgns='+orgns+cstmrtypestmt+custidstmt+'&fdts='+fdts+'&tdts='+tdts).fadeIn('fast');
      	  							}
      	  							else if(us_type ==16){							
      	  								$('#suppdtls').load('util4.php?action=gstlist4ledger&orgns='+orgns+'&fdts='+fdts+'&tdts='+tdts+custidstmt).fadeIn('fast');
      	  							}
      	  							$("#suppdtls").show();
      	  						}else $("#suppdtls").hide();
      	  						$(".page-header").text(pgheading);			
      	  					}

      	  					// $("#loader").hide();
      	  					// $("#pageoverlay").hide();	
      	  				}
      	  		</script>