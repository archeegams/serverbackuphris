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
	    	$('#idConfirmationRemove').modal('hide');
	    }
   	}

   	listofmasterfileYears();
   	idDeductionforOutlist();

   	function listofmasterfileYears(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfileYears" },
	        success: function(data) {
	        	$('#listofmasterfileYears').empty();
                $('#listofmasterfileYears').append(data);
	        }
	    });

	}

   	function idDeductionforOutlist(){

   		$('#dataloading').modal('show');
		var idTodayYear = $('#idTodayYear').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_governmentloan.php',
	        data:{ 	master_key:"idDeductionforOutlist", idTodayYear:idTodayYear },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idDeductionforOutlist').empty();
                $('#idDeductionforOutlist').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}

	$('#listofmasterfileYears').change(function(){
		var idTodayYear = $('#listofmasterfileYears').val();
		$('#idTodayYear').html(idTodayYear);
		idDeductionforOutlist();
	});


	$('#idDeductionforOutlist').on('click','a',function(){

	    var idDForOUTsplit 	= $(this).attr('id');
	    var idDForOUT 		= idDForOUTsplit.split("*+*+*");
	    var idDForOUTKey 	= idDForOUT[0];
	    var dfo_id			= idDForOUT[1];
	    var mdfo_particular = idDForOUT[2];
	    var dfo_periodDate 	= idDForOUT[3];
	    var dfo_startedDate	= idDForOUT[4];
	    var dfo_endedDate	= idDForOUT[5];
	    var dfo_particular 	= idDForOUT[6];
	    var dfo_totalTerm	= idDForOUT[7];
	    var dfo_totalAmount = idDForOUT[8];
	    var dfo_totalDeduct	= idDForOUT[9];
	    var historycount 	= idDForOUT[10];


	    var config_category = $('#config_category').html();
	    var compName 		= $('#compName').html();
	    var idEmpFullName 	= $('#idEmpFullName').html();
	    var currentAddress 	= $('#currentAddress').html();

	    if(idDForOUTKey === "print"){

	    	$('#modalerrorhandlermessage').html('Data-Relation : Sorry, we are currently working on the print feature. We will get back to you soon.');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;
			
	    	// $.ajax({
	        // 	type: 	'POST',
		    //     url: 	'../assets/hris.php/core_employee_governmentloan.php',
		    //     data:{ 	master_key:"idDeductionforOutlistprint", dfo_id:dfo_id, dfo_startedDate:dfo_startedDate, dfo_totalAmount:dfo_totalAmount, 
		    //     		dfo_particular:dfo_particular, dfo_EmpIDFirst:dfo_EmpIDFirst, memployeeNameFirst:memployeeNameFirst, 
		    //     		dfo_EmpIDSecond:dfo_EmpIDSecond, memployeeNameSecond:memployeeNameSecond, dfo_memoNumber:dfo_memoNumber, dfo_EmpID:dfo_EmpID, 
		    //     		compName:compName, idEmpFullName:idEmpFullName, dfo_totalAmountWrd:dfo_totalAmountWrd, dfo_particularWrd:dfo_particularWrd, 
		    //     		dfo_startedDateExt:dfo_startedDateExt, currentAddress:currentAddress },
		    //     success: function(data){
			// 		window.open( "../reports/printemploymentInactiveAuthorityConsent.php", "_blank");
			// 	}
			// });

	    }

	});







});