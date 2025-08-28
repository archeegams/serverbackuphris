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

   	listofemploymentsuspension();

   	function listofemploymentsuspension(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_disciplinarySuspension.php',
	        data:{ 	master_key:"listofemploymentsuspension", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#listofemploymentsuspension').empty();
				$('#listofemploymentsuspension').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
	        }
	    });

	}

   	$('#employmentsuspensionNewBtn').on('click',function(){

   		$('#ta_id').html('0');
		$('#employmentsuspensionModalTitle').html("New Date Disciplinary Suspension");
		$('#employmentsuspensionModal').modal('show');

	});


	$('#ta_periodStart').change(function(){

		getttotalDays();

   	});

   	$('#ta_periodEnd').change(function(){

		getttotalDays();

   	});

   	function getttotalDays() {

   		var ta_periodStart 		= $('#ta_periodStart').val();
		var ta_periodEnd 		= $('#ta_periodEnd').val();
   		var periodStartDate 	= new Date(ta_periodEnd);
    	var periodExpireDate 	= new Date(ta_periodStart);

    	if(periodExpireDate > periodStartDate){
			var numofDays 		= 1;
			$('#ta_periodEnd').val(ta_periodStart);
    	}else{
    		var diff 			= periodStartDate - periodExpireDate;
			var numofDays 		= (diff/(1000 * 3600 * 24)) + 1;
    	}
   		
		$('#ta_periodDays').val(numofDays);

   	}


   	$('#employmentsuspensionModalSave').on('click',function(){

   		var modalNotation 	= "";
   		var ta_id 			= $('#ta_id').html();
		var ta_empID 		= $('#EmpID').html();
		var ta_tamID 		= $('#ta_tamID').html();
		var ta_mtkaID 		= $('#ta_mtkaID').children(":selected").attr("id");
		var ta_particular 	= $('#ta_particular').val();
		var ta_periodDays 	= $('#ta_periodDays').val();

		var dperiodStart 	= $('#ta_periodStart').val();
		var dperiodEnd 		= $('#ta_periodEnd').val();

		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var ta_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempExpiry 	= new Date($('#ta_periodEnd').val());
		var getmonthExpiry 	= pdTempExpiry.getMonth() + 1;
		var ta_periodEnd 	= pdTempExpiry.getFullYear()+'-'+getmonthExpiry+'-'+pdTempExpiry.getDate();
		
		if(ta_mtkaID == null || ta_mtkaID == 0 
			|| ta_particular === "" || ta_periodStart === "" 
				|| ta_periodEnd === "" 
					|| ta_periodStart == null 
						|| ta_periodEnd == null){ 

			$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			if(ta_periodStart === ta_periodEnd){
				modalNotation = ' '+dperiodStart;
			}else{
				modalNotation = '<br/>Start: '+dperiodStart+' to: '+dperiodEnd;

			}

			$('#employmentsuspensionModalConfirmationTitle').html('Suspension Date '+modalNotation+'<br/>is Ready to File');
			$('#employmentsuspensionModalConfirmation').modal('show');

		}

	});


   	$('#employmentsuspensionModalConfirmationEvent').on('click',function(){

   		var ta_id 			= $('#ta_id').html();
		var ta_empID 		= $('#EmpID').html();
		var ta_tamID 		= $('#ta_tamID').html();
		var ta_mtkaID 		= $('#ta_mtkaID').children(":selected").attr("id");
		var ta_particular 	= $('#ta_particular').val();
		var ta_periodDays 	= $('#ta_periodDays').val();
		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var ta_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempExpiry 	= new Date($('#ta_periodEnd').val());
		var getmonthExpiry 	= pdTempExpiry.getMonth() + 1;
		var ta_periodEnd 	= pdTempExpiry.getFullYear()+'-'+getmonthExpiry+'-'+pdTempExpiry.getDate();
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_disciplinarySuspension.php',
	        data:{ 	master_key:"employmentsuspensionModalConfirmationEvent", ta_id:ta_id, ta_empID:ta_empID, ta_tamID:ta_tamID, ta_mtkaID:ta_mtkaID, 
	        		ta_particular:ta_particular, ta_periodDays:ta_periodDays, ta_periodStart:ta_periodStart, ta_periodEnd:ta_periodEnd, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#employmentsuspensionModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Filed');
					$('#dataloading').modal('show');
					$('#employmentsuspensionModal').modal('hide');
					listofemploymentsuspension();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered & Filed');
					$('#dataloading').modal('show');
					$('#employmentsuspensionModal').modal('hide');
					listofemploymentsuspension();

	        	}

	        }
	    });

	});

   	$('#listofemploymentsuspension').on('click','a',function(){

	    var idSuspensionsplit 	= $(this).attr('id');
	    var idSuspension 		= idSuspensionsplit.split("*+*+*");
	    var idSuspensionKey 	= idSuspension[0];
	    var ta_id				= idSuspension[1];
	    var ta_periodStart 		= idSuspension[2];
	    var ta_periodEnd		= idSuspension[3];
	    var ta_periodDays		= idSuspension[4];
		var modalNotation 		= "";

	    if(idSuspensionKey === "edit"){

	    	$('#ta_id').html(ta_id);
	    	$('#ta_periodStart').val(ta_periodStart);
	    	$('#ta_periodEnd').val(ta_periodEnd);
	    	$('#ta_periodDays').val(ta_periodDays);
			$('#employmentsuspensionModalTitle').html("Alteration of Disciplinary Suspension #"+ta_id);
			$('#employmentsuspensionModal').modal('show');

		}else if(idSuspensionKey === "remove"){

			if(ta_periodStart === ta_periodEnd){
				modalNotation = ' '+ta_periodStart;
			}else{
				modalNotation = '<br/>Start: '+ta_periodStart+' to: '+ta_periodEnd;
			}

	    	$('#employmentsuspensionModalConfirmationRemoveID').html(ta_id);
			$('#employmentsuspensionModalConfirmationRemoveTitle').html('Suspension Date '+modalNotation+'<br/> is Ready for Cancellation');
		    $('#employmentsuspensionModalConfirmationRemove').modal('show');

		// }else if(idSuspensionKey === "print"){


		// }else if(idSuspensionKey === "suspension"){

		// 	$.ajax({
		// 		type: 	'POST',
		// 		url: 	'../assets/hris.php/core_employee_disciplinarySuspension.php',
		// 		data: 	{ master_key: "employmentDisciplineprint", dnc_id:dnc_id, mdt_particular:mdt_particular, dnc_detail:dnc_detail, 
		// 				dnc_periodDate:dnc_periodDate, dnc_particular:dnc_particular, mdo_particular:mdo_particular, 
		// 				mdv_particular:mdv_particular, EmpID:EmpID, idEmpFullName:idEmpFullName, idEmpPosition:idEmpPosition},
		// 		success: function(data){
		// 			window.open("employee_disciplinarySuspension.php#"+dnc_id, "_blank");
		// 			// window.open("employee_disciplinarySuspension.php#"+dnc_id, "_self");

		// 		}

		// 	});

	    }
		    
	    
	});


   	$('#employmentsuspensionModalConfirmationRemoveEvent').on('click',function(){

		var ta_id = $('#employmentsuspensionModalConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_disciplinarySuspension.php',
	        data:{ 	master_key:"employmentsuspensionModalConfirmationRemoveEvent", ta_id:ta_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#employmentsuspensionModalConfirmationRemove').modal('hide');
		        listofemploymentsuspension();
	        }
	    });

	});


});