$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });
   	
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
	showtimekeepingperiodcoverHistoryclosedopen();
	// selectlistofmasterfilecompanyonlyfirstresult();
	// selectlistofmasterfilecompanyonly();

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
		showtimekeepingperiodcoverHistoryclosedopen();

	});

	$('#selectlistofmasterfilebankcash').change(function(){

		var converteratmID = $('#selectlistofmasterfilebankcash').children(":selected").attr("id");
		$('#converteratmID').html(converteratmID);
		showlistofforoutdeductionsummary();

	});

	function selectlistofmasterfilebankcash(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilebankcash"},
	        success: function(data) {
	        	// alert(data)
	        	// console.log(data);
	        	$('#selectlistofmasterfilebankcash').empty();
                $('#selectlistofmasterfilebankcash').append(data);
                showlistofforoutdeductionsummary();
	        }
	    });

	}

	function showtimekeepingperiodcoverHistoryclosedopen(){

		var pcperiodYear = $('#pcperiodYear').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showtimekeepingperiodcoverHistoryclosedopen", pcperiodYear:pcperiodYear},
	        success: function(data) {
	        	// alert(data)
	        	// console.log(data);
	        	$('#showtimekeepingperiodcoverHistoryclosedopen').empty();
                $('#showtimekeepingperiodcoverHistoryclosedopen').append(data);
                showlistofforoutdeductionsummary();
	        }
	    });

	}

	$('#showtimekeepingperiodcoverHistoryclosedopen').change(function(){

		showlistofforoutdeductionsummary();

	});


	// function selectlistofmasterfilecompanyonly(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_payroll_remittanceforoutsummaryOverview.php',
	//         data:{ 	master_key:"selectlistofmasterfilecompanyonly", },
	//         success: function(data) {
	//         	$('#selectlistofmasterfilecompanyonly').empty();
    //             $('#selectlistofmasterfilecompanyonly').append(data);
	//         }
	//     });

	// }

	// $('#selectlistofmasterfilecompanyonly').change(function(){

	// 	var arrData = $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id").split('*+*+*');
	// 	$('#comp_id').html(arrData[0]);
	// 	$('#comp_category').html(arrData[1]);
	// 	showlistofforoutdeductionsummary();

	// });

	// function selectlistofmasterfilecompanyonlyfirstresult(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_payroll_remittanceforoutsummaryOverview.php',
	//         data:{ 	master_key:"selectlistofmasterfilecompanyonlyfirstresult", },
	//         success: function(data) {
	//         	var arrData = data.split('*+*+*');
	//         	$('#comp_id').html(arrData[0]);
	//         	$('#comp_category').html(arrData[1]);
	//         }
	//     });

	// }

	function showlistofforoutdeductionsummary(){
		
		var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryclosedopen').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split('*+*+*');
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
	
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_remittanceforoutsummaryOverview.php',
	        data:{ 	master_key:"showlistofforoutdeductionsummary", resperiondstart:resperiondstart, resperiondend:resperiondend },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var arrData = data.split('#*#*#');
	        	$('#showlistofforoutdeductionsummary').empty();
                $('#showlistofforoutdeductionsummary').append(arrData[0]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                $('#totalConverterAmount').html(arrData[1]);
                ErrorTimer = 0;
	        }
	    });

	}

	$('#showlistofforoutdeductionsummary').on('click','a',function(){

	    var arrDeduction  	= $(this).attr('id').split("*+*+*");
	    var deductionKey 	= arrDeduction[0];
	    var deductioncompID = arrDeduction[1];
	    var payrollStart 	= arrDeduction[2];
	    var payrollEnd 		= arrDeduction[3];
	    var deductionID 	= arrDeduction[4];
	    var deductionDesc 	= arrDeduction[5];
	    var deducitonAmount = arrDeduction[6];
	    var memployeeName 	= arrDeduction[7];

	    if(deductionKey === "foroutgeneration"){

	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_remittanceforoutsummaryOverview.php',
		        data:{ 	master_key:"deductionsummaryoverviewbydetails", deductioncompID:deductioncompID, payrollStart:payrollStart, 
		        		payrollEnd:payrollEnd, deductionID:deductionID, deductionDesc:deductionDesc, deducitonAmount:deducitonAmount, 
		        		memployeeName:memployeeName },
		        success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printpayrollforoutemployeeoverview.php", "_blank");
						
				}

			});

	    }

	  
	});


   	$('#btnforoutoverviewwithpayee').on('click', function(){

   		var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryclosedopen').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split('*+*+*');
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		var totalDeduction 	= $('#totalConverterAmount').html();
		
		if(totalDeduction != "0.00"){
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_remittanceforoutsummaryOverview.php',
		        data:{ 	master_key:"payrollforoutsummaryoverview",resperiondstart:resperiondstart, resperiondend:resperiondend },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                window.open( "../reports/printpayrollforoutsummaryoverviewwithpayee.php", "_blank");
		        }
		    });
		}else{
			$('#modalerrorhandlermessage').html('Data-Relation : Zero Amount is not allowed to generate!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;
		}

   	});

   	$('#btnforoutoverview').on('click', function(){

   		var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryclosedopen').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split('*+*+*');
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		var totalDeduction 	= $('#totalConverterAmount').html();
		
		if(totalDeduction != "0.00"){
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_remittanceforoutsummaryOverview.php',
		        data:{ 	master_key:"payrollforoutsummaryoverview",resperiondstart:resperiondstart, resperiondend:resperiondend },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                window.open( "../reports/printpayrollforoutsummaryoverview.php", "_blank");
		        }
		    });
		}else{
			$('#modalerrorhandlermessage').html('Data-Relation : Zero Amount is not allowed to generate!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;
		}
			
   	});



});