$(document).ready(function(){

	$(document).bind("contextmenu",function(e){
        return false;
   	});
   	
	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#modalerrorhandler').modal('hide');
	    	$('#dataloading').modal('hide');
	    }
   	}

   	showlistofmasterfileyearhistoryclosed();
	showtimekeepingperiodcoverHistoryclosed();
	
	function showtimekeepingperiodcoverHistoryclosed(){

		var pcperiodYear = $('#pcperiodYear').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_dailytimerecord.php',
	        data:{ 	master_key:"showtimekeepingperiodcoverHistoryclosed", pcperiodYear:pcperiodYear},
	        success: function(data) {
	        	// alert(data)
	        	// console.log(data);
	        	$('#showtimekeepingperiodcoverHistoryclosed').empty();
                $('#showtimekeepingperiodcoverHistoryclosed').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                // showlistofmasterfileemployeewithdepartmenthistory();
	        }
	    });

	}

	function showlistofmasterfileyearhistoryclosed(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showlistofmasterfileyearhistoryclosed", },
	        success: function(data) {
	        	$('#showlistofmasterfileyearhistoryclosed').empty();
                $('#showlistofmasterfileyearhistoryclosed').append(data);
	        }
	    });

	}

	$('#showlistofmasterfileyearhistoryclosed').change(function(){

		var pcperiodYear = $('#showlistofmasterfileyearhistoryclosed').val();
		$('#pcperiodYear').html(pcperiodYear);
		showtimekeepingperiodcoverHistoryclosed();


	});


	$('#showtimekeepingperiodcoverHistoryclosed').on('click','a',function(){

	    var temployeeinfo  	= $(this).attr('id');
	    var employeeinfo 	= temployeeinfo.split("*+*+*");
	    var employeeKey 	= employeeinfo[0];
	    var payrollStart 	= employeeinfo[1];
	    var payrollEnd 		= employeeinfo[2];
	    var counter 		= employeeinfo[3];

	    if(employeeKey === "dtrhistory"){

	    	if(counter == 0){

	    		$('#modalerrorhandlermessage').html('Data-Relation : Sorry, but the DTR Summary is not available.');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}else{

	    		$.ajax({
		        	type: 	'POST',
			        url: 	'../assets/hris.php/core_timesheets_dailytimerecord.php',
			        data:{ 	master_key:"periodcoverhistoryDetails", payrollStart:payrollStart, payrollEnd:payrollEnd },
			        success: function(data){
						// alert(data);
						// console.log(data);
						window.open( "../reports/printdailytimerecordattendance.php", "_blank");
							
					}

				});
	    	}


	    }
		    
	  
	});


	

});