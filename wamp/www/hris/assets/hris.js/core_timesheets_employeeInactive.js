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
   		var inactivecount 	= arrtinactive[5];
   		var inactiveAppID 	= arrtinactive[6];
   		var inactivecompID 	= arrtinactive[7];

   		if(inactiveKey	=== "timesheets"){

			$('#modaltimesheetsEmpID').html(inactiveID);
			$('#modaltimesheetsAppID').html(inactiveAppID);
			$('#modaltimesheetsEmpName').html(inactiveName);
			$('#modaltimesheetsTitle').html(inactiveName+' • '+inactiveDate);
			$('#modaltimesheetscompID').html(inactivecompID);
			$('#ta_periodStart').val(inactivealtDate);
			$('#ta_periodEnd').val(inactivealtDate);
			$('#modaltimesheets').modal('show');

		}else if(inactiveKey === "biometric"){

			$('#modalbioattlogtransferEmpID').html(inactiveID);
			$('#modalbioattlogtransferTitle').html(inactiveName);
			$('#modalbioattlogtransferStart').html(inactiveDate);
			$('#modalbioattlogtransferEnd').html(inactivealtDate);
			$('#modalbioattlogtransferDetails').html('Data-Relation: <b class="text-dark">'+inactivecount+' attlog was discovered;</b> '+
												'are you certain you want to backup and move it to a new location?');
			$('#modalbioattlogtransfer').modal('show');

   		}
	   		

   	});


   	$('#modalbioattlogtransferConfirmation').on('click',function(){

   		$('#dataloadingTitle').html("Please Wait!");
   		$('#dataloading').modal('show');
   		var EmpID 		= $('#modalbioattlogtransferEmpID').html();
   		var periodStart = $('#modalbioattlogtransferStart').html();
   		var periodEnd 	= $('#modalbioattlogtransferEnd').html();

   		$.ajax({

			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_employeeInactive.php',
			data: 	{ master_key: "modalbioattlogtransferConfirmation", EmpID:EmpID, periodStart:periodStart, periodEnd:periodEnd, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#modalbioattlogtransfer').modal('hide');
				$('#dataloadingTitle').html(data);
				showlistofmasterfileinactiveemployee();
			}

		});

   	});


   	$('#btnprint').on('click',function(){

   		var EmpID 			= $('#modaltimesheetsEmpID').html();
   		var AppID 			= $('#modaltimesheetsAppID').html();
   		var EmpName 		= $('#modaltimesheetsEmpName').html();
   		var compID 			= $('#modaltimesheetscompID').html();
   		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var ta_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnd 		= new Date($('#ta_periodEnd').val());
		var getmonthEnd 	= pdTempEnd.getMonth() + 1;
		var ta_periodEnd 	= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		if(pdTempStart > pdTempEnd){

			$('#modalerrorhandlermessage').html('Data-Relation : the beginning date should not be greater than the ending date.');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_timesheets_employeeInactive.php',
				data: 	{ master_key: "btnprint", EmpID:EmpID, AppID:AppID, ta_periodStart:ta_periodStart, ta_periodEnd:ta_periodEnd, 
						EmpName:EmpName, compID:compID },
				success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printdailytimerecordattendance.php", "_blank");
					$('#modaltimesheets').modal('hide');
				}

			});
			
		}

	   		

   	});

   	$('#btngenerate').on('click',function(){
   		var EmpName = $('#modaltimesheetsEmpName').html();
   		$('#modaldtrreadingTitle').html(EmpName+' Daily Time Record Reading');
   		$('#modaltimesheets').modal('hide');
   		$('#modaldtrreading').modal('show');

   	});

});