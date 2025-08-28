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

	selectlistofmasterfilecompanyonlyfirstresult();
   	showlistofmasterfileyearhistoryclosed();
	selectlistofmasterfilecompanyonly();
	showtimekeepingperiodcoverHistoryclosedopen();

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
		showlistofbankcashconvertersummary();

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
                showlistofbankcashconvertersummary();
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
                showlistofbankcashconvertersummary();
	        }
	    });

	}

	$('#showtimekeepingperiodcoverHistoryclosedopen').change(function(){

		showlistofbankcashconvertersummary();

	});


	function selectlistofmasterfilecompanyonly(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_reports_bankcashconvertersummarytofinance.php',
	        data:{ 	master_key:"selectlistofmasterfilecompanyonly", },
	        success: function(data) {
	        	$('#selectlistofmasterfilecompanyonly').empty();
                $('#selectlistofmasterfilecompanyonly').append(data);
	        }
	    });

	}

	$('#selectlistofmasterfilecompanyonly').change(function(){

		var arrData = $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id").split('*+*+*');
		$('#comp_id').html(arrData[0]);
		$('#comp_category').html(arrData[1]);
		showlistofbankcashconvertersummary();

	});

	function selectlistofmasterfilecompanyonlyfirstresult(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_reports_bankcashconvertersummarytofinance.php',
	        data:{ 	master_key:"selectlistofmasterfilecompanyonlyfirstresult", },
	        success: function(data) {
	        	var arrData = data.split('*+*+*');
	        	$('#comp_id').html(arrData[0]);
	        	$('#comp_category').html(arrData[1]);
	        }
	    });

	}

	function showlistofbankcashconvertersummary(){
		
		var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryclosedopen').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split('*+*+*');
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		var compID 			= $('#comp_id').html();
		var compCategory 	= $('#comp_category').html();
		var compName 		= $('#selectlistofmasterfilecompanyonly').val();
	
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_reports_bankcashconvertersummarytofinance.php',
	        data:{ 	master_key:"showlistofbankcashconvertersummary", resperiondstart:resperiondstart, 
	        		resperiondend:resperiondend, compID:compID, compName:compName, compCategory:compCategory},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var arrData = data.split('#*#*#');
	        	$('#showlistofbankcashconvertersummary').empty();
                $('#showlistofbankcashconvertersummary').append(arrData[0]);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                $('#totalConverterAmount').html(arrData[1]);
                ErrorTimer = 0;
	        }
	    });

	}

	$('#showlistofbankcashconvertersummary').on('click','a',function(){

	    var arrpayroll  	= $(this).attr('id').split("*+*+*");
	    var payrollKey 		= arrpayroll[0];
	    var payrollCompID 	= arrpayroll[1];
	    var payrollCompName = arrpayroll[2];
	    var payrollStart 	= arrpayroll[3];
	    var payrollEnd 		= arrpayroll[4];
	    var payrollbankID 	= arrpayroll[5];
	    var payrollcategory = arrpayroll[6];
	    var payrollAmount 	= arrpayroll[7];

	    if(payrollKey === "bankgeneration"){

	    	if(payrollAmount == 0){

		    	$('#modalerrorhandlermessage').html('Data-Relation : Zero Amount is not allowed to generate!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}else{

	    		$.ajax({
		        	type: 	'POST',
			        url: 	'../assets/hris.php/core_reports_bankcashconvertersummarytofinance.php',
			        data:{ 	master_key:"branchconverter", payrollStart:payrollStart, payrollEnd:payrollEnd, payrollDate:payrollDate, 
			        		payrollcompID:payrollcompID, payrollbranchID:payrollbranchID, payrollnetpay:payrollnetpay, 
			        		payrollcompName:payrollcompName, payrollbranchNM:payrollbranchNM, pyconverterName:pyconverterName, 
			        		payrollconverID:payrollconverID },
			        success: function(data){
						// alert(data);
						// console.log(data);
						window.open( "../reports/printpayrollconverter.php", "_blank");
							
					}

				});

	    	}

	    }

	    // if(converterKey === "branchconverter"){

	    // 	$.ajax({
	    //     	type: 	'POST',
		//         url: 	'../assets/hris.php/core_reports_bankcashconvertersummarytofinance.php',
		//         data:{ 	master_key:"branchconverter", payrollStart:payrollStart, payrollEnd:payrollEnd, payrollDate:payrollDate, 
		//         		payrollcompID:payrollcompID, payrollbranchID:payrollbranchID, payrollnetpay:payrollnetpay, 
		//         		payrollcompName:payrollcompName, payrollbranchNM:payrollbranchNM, pyconverterName:pyconverterName, 
		//         		payrollconverID:payrollconverID },
		//         success: function(data){
		// 			// alert(data);
		// 			// console.log(data);
		// 			window.open( "../reports/printpayrollconverter.php", "_blank");
						
		// 		}

		// 	});

	    // }
	  
	});


   	$('#btnPrintableallemployee').on('click', function(){


   		var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryclosedopen').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split("*+*+*");
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		// var compID 			= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var arrCompany 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id").split('*+*+*');
		var compID 			= arrCompany[0];
		var compCategory 	= arrCompany[1];
		var compName 		= $('#selectlistofmasterfilecompanyonly').val();
		var converterID 	= $('#selectlistofmasterfilebankcash').children(":selected").attr("id");
		var converterName 	= $('#selectlistofmasterfilebankcash').val();
	
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_reports_bankcashconvertersummarytofinance.php',
	        data:{ 	master_key:"allemployeeconverter", resperiondstart:resperiondstart, resperiondend:resperiondend, compID:compID, 
	        		compName:compName, converterID:converterID, converterName:converterName, compCategory:compCategory},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                window.open( "../reports/printpayrollconverterallemployee.php", "_blank");
	        }
	    });

   	});

   	$('#btnPrintablepercompany').on('click', function(){

   		var arrperiodcover 	= $('#showtimekeepingperiodcoverHistoryclosedopen').children(":selected").attr("id");
		var resperiodcover 	= arrperiodcover.split("*+*+*");
		var resperiondstart = resperiodcover[0];
		var resperiondend 	= resperiodcover[1];
		// var compID 			= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var arrCompany 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id").split('*+*+*');
		var compID 			= arrCompany[0];
		var compCategory 	= arrCompany[1];
		var compName 		= $('#selectlistofmasterfilecompanyonly').val();
		var converterID 	= $('#selectlistofmasterfilebankcash').children(":selected").attr("id");
		var converterName 	= $('#selectlistofmasterfilebankcash').val();
	
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_reports_bankcashconvertersummarytofinance.php',
	        data:{ 	master_key:"percompanyconverter", resperiondstart:resperiondstart, resperiondend:resperiondend, compID:compID, 
	        		compName:compName, converterID:converterID, converterName:converterName, compCategory:compCategory},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                window.open( "../reports/printpayrollconvertercompany.php", "_blank");
	        }
	    });

   	});


});