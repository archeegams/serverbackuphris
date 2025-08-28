$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#idErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');

	    }
   	}

   	// $('#dataloadingTitle').html("Please Wait!");
	// $('#dataloading').modal('show');
   	showlistofmasterfileinactiveemployee();

   	function showlistofmasterfileinactiveemployee() {
   		
   		var searchEmployee = $('#searchEmployee').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_employeeInactive.php',
			data: 	{ master_key: "showlistofmasterfileinactiveemployee", searchEmployee: searchEmployee },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#showlistofmasterfileinactiveemployee').empty();
				$('#showlistofmasterfileinactiveemployee').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#searchEmployee').on('input',function(){

		showlistofmasterfileinactiveemployee();

	});

	
   	$('#showlistofmasterfileinactiveemployee').on('click','button',function(){

   		var arrtinactive 	= $(this).attr('id').split('*+*+*');
   		var inactiveKey 	= arrtinactive[0];
   		var inactiveID 		= arrtinactive[1];
   		var inactiveName 	= arrtinactive[2];
   		var inactiveDate 	= arrtinactive[3];
   		var inactivealtDate = arrtinactive[4];

   		if(inactiveKey	=== "timesheets"){

			$('#idTimesheetsModalEmpID').html(inactiveID);
			$('#idTimesheetsModalTitle').html(inactiveName+' • '+inactiveDate);
			$('#ta_periodStart').val(inactivealtDate);
			$('#ta_periodEnd').val(inactivealtDate);
			$('#idTimesheetsModal').modal('show');

   		}
	   		

   	});


   	$('#idConfirmationAttlog').on('click',function(){

   		$('#idConfirmation').modal('hide'); 
		$('#dataloading').modal('show');
   		$('#dataloadingTitle').html("Please Wait!");
   		var idEmpID = $('#idEmpID').html();
   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_employeeInactive.php',
			data: 	{ master_key: "idConfirmationAttlog", idEmpID: idEmpID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#dataloadingTitle').html(data);
				showlistofmasterfileinactiveemployee();
			}

		});

   	});

   	$('#btngenerate').on('click',function(){

   		var idEmpID 		= $('#idTimesheetsModalEmpID').html();
   		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var ta_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnd 		= new Date($('#ta_periodEnd').val());
		var getmonthEnd 	= pdTempEnd.getMonth() + 1;
		var ta_periodEnd 	= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_employeeInactive.php',
			data: 	{ master_key: "btngenerate", idEmpID:idEmpID, ta_periodStart:ta_periodStart, ta_periodEnd:ta_periodEnd, },
			success: function(data){
				// alert(data);
				// console.log(data);
				window.open( "../reports/printtimekeepingInactive.php", "_blank");
				$('#idTimesheetsModal').modal('hide');
			}

		});

   	});

});