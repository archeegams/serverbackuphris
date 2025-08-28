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
	listofmasterfilebasicsalary();
	
	function listofmasterfilebasicsalary(){

		var pcperiodYear = $('#pcperiodYear').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_Undecember.php',
	        data:{ 	master_key:"listofmasterfilebasicsalary", pcperiodYear:pcperiodYear},
	        success: function(data) {
	        	// alert(data)
	        	// console.log(data);
	        	var arrData = data.split('*+*+*');
	        	$('#listofmasterfilebasicsalary').empty();
                $('#listofmasterfilebasicsalary').append(arrData[0]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                $('#EstimatedTotal').html(arrData[1]);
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
		listofmasterfilebasicsalary();


	});


	$('#listofmasterfilebasicsalary').on('click','a',function(){

	    var temployeeinfo  	= $(this).attr('id');
	    var employeeinfo 	= temployeeinfo.split("*+*+*");
	    var employeeKey 	= employeeinfo[0];
	    var payrollStart 	= employeeinfo[1];
	    var payrollEnd 		= employeeinfo[2];
	    var counter 		= employeeinfo[3];
	    var payrollmmecID 	= employeeinfo[4];

	    if(employeeKey === "dtrhistory"){

	    	if(counter == 0){

	    		$('#modalerrorhandlermessage').html('Data-Relation : Sorry, but the Employee Payslip is not available.');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}else{

	    		$.ajax({
		        	type: 	'POST',
			        url: 	'../assets/hris.php/core_payroll_Undecember.php',
			        data:{ 	master_key:"periodcoverhistoryDetails", payrollStart:payrollStart, payrollEnd:payrollEnd, payrollmmecID:payrollmmecID },
			        success: function(data){
						// alert(data);
						// console.log(data);
						window.open( "../reports/printpayrollpayslip.php", "_blank");
							
					}

				});
				
	    	}

	    }else if(employeeKey === "currentDTR"){

	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_Undecember.php',
		        data:{ 	master_key:"modalprintindividualattlogconfirmation", payrollStart:payrollStart, payrollEnd:payrollEnd, 
		        		payrollmmecID:payrollmmecID },
		        success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printdailytimerecordattendancecurrent.php", "_blank");
						
				}

			});

	    }
		    
	  
	});


	

});