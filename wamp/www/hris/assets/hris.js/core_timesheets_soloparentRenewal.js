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
	    	$('#idConfirmationRemove').modal('hide');
	    }
   	}

   	getTotalDaysAllocation();

   	function getTotalDaysAllocation(){

   		var tcurrentDate 	= new Date($('#tcurrentDate').html());
		var getmonthStart 	= tcurrentDate.getMonth() + 1;
		var icurrentDate 	= tcurrentDate.getFullYear()+'-'+getmonthStart+'-'+tcurrentDate.getDate();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_soloparentRenewal.php',
	        data:{ 	master_key:"getTotalDaysAllocation", icurrentDate:icurrentDate },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*+*+*');
                $('#ta_periodDays').val(data[0]);
	        	$('#ta_periodEnd').val(data[1]);
	        }
	    });

	}

	$('#idSearchEmployee').on('input', function() {

		getEmployee();

	});

	$('#getEmployee').on('click','a',function(){

	    var idEmployeeInfo 	= $(this).attr('id');
	    var idEmployee 		= idEmployeeInfo.split("*+*+*");
	    var idKey 			= idEmployee[0];
	    var idEmpID 		= idEmployee[1];
	    var idEmpName 		= idEmployee[2];
	    var idEmpWorkStatus = idEmployee[3];
	    var imagesource 	= idEmployee[4];
	    var idEmpPosition	= idEmployee[5];
	    var idEmpStatus		= idEmployee[6];
	    var idEmpCompanyID	= idEmployee[7];
	    var EmpAppID		= idEmployee[8];
	    var mes_particular	= idEmployee[9];
	    var compName		= idEmployee[10];
	    var me_mcsID		= idEmployee[11];

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID);
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-info ms-1"></i></h5>');

	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	    $('#idEmpCompanyID').html(idEmpCompanyID);
	    $('#idEmploymentWorkStatusParticular').html(idEmpWorkStatus);
	    $('#tspr_posName').html(idEmpPosition);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#idSearchEmployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#me_mcsID').html(me_mcsID);
	    $('#compName').html(compName);
	    $('#tidEmpName').html(idEmpName);
	    var x = document.getElementById("idSearchEmployeeDiv");
	    x.style.display = "none";
	    showlistofsprenewalID();

	  	// empd_mdepID();

	});

	function getEmployee(){
		
		var idSearchEmployee = $('#idSearchEmployee').val();
		var x = document.getElementById("idSearchEmployeeDiv");
		if(idSearchEmployee === ""){

			$('#getEmployee').empty();
			x.style.display = "none";
			$('#EmpID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"getEmployee", searchemployee:idSearchEmployee},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                if(data == 0){
						$('#getEmployee').empty();
						x.style.display = "none";
						$('#EmpID').html('0');
					}else{
						x.style.display = "block";
						$('#getEmployee').empty();
	                	$('#getEmployee').append(data);
	                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
					}

		        }
		    });

		}
	}


	function showlistofsprenewalID(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_soloparentRenewal.php',
	        data:{ 	master_key:"showlistofsprenewalID", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showlistofsprenewalID').empty();
                $('#showlistofsprenewalID').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;
	        }
	    });

	}


	$('#ta_periodStart').change(function(){

		var tcurrentDate 	= $('#ta_periodStart').val();
		$('#tcurrentDate').html(tcurrentDate);
		getTotalDaysAllocation();
		
	});


	$('#modalsoloparentrenewalSave').on('click',function(){

		var tspr_id 			= $('#tspr_id').html();
		var tspr_EmpID 			= $('#EmpID').html();
		var tspr_spidcNumber 	= $('#tspr_spidcNumber').val();
		var tpdTempStart 		= $('#ta_periodStart').val();
		var pdTempStart 		= new Date($('#ta_periodStart').val());
		var getmonthStart 		= pdTempStart.getMonth() + 1;
		var tspr_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnd 			= new Date($('#ta_periodEnd').val());
		var tpdTempEnd 			= $('#ta_periodEnd').val();
		var getmonthEnd 		= pdTempEnd.getMonth() + 1;
		var tspr_periodEnd 		= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		if(tspr_spidcNumber === "" || tspr_spidcNumber == 0 || pdTempStart === "" || pdTempEnd === ""){

			$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalsoloparentrenewalConfirmationTitle').html('SP Renewal from : '+pdTempStart+' until : '+tpdTempEnd+' with ID# '+
														tspr_spidcNumber+' is Ready');
			$('#modalsoloparentrenewalConfirmation').modal('show');

		}

	});

	$('#btnNewEmpRenewal').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
		var EmpWSParticular = $('#idEmploymentWorkStatusParticular').html();
		var me_mcsID 		= $('#me_mcsID').html();
		var yearToday 		= $('#yearToday').html();
		var tidEmpName 		= $('#tidEmpName').html();
		
		if(EmpID == 0 && EmpAppID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : please select employee!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else if(me_mcsID == 3){

			$('#modalerrorhandlermessage').html('Data-Relation : its not available for married!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else if(EmpParticular != 'Active'){

			$('#modalerrorhandlermessage').html('Data-Relation : employee is '+EmpParticular+'!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		// }else if(EmpWSParticular != "Regular"){

		// 	$('#modalerrorhandlermessage').html('Data-Relation : Renewal is for Regular Employee Only!');
		// 	$('#modalerrorhandler').modal('show');
		// 	ErrorTimer = 0;

		}else{

			$('#tspr_spidcNumber').val('');
			$('#modalsoloparentrenewalTitle').html('Solo Parent '+yearToday+' for '+tidEmpName+' Renewal');
			$('#modalsoloparentrenewal').modal('show');
			
		}

	});


	$('#modalsoloparentrenewalConfirmationEvent').on('click',function(){

		var tspr_id 			= $('#tspr_id').html();
		var tspr_EmpID 			= $('#EmpID').html();
		var tspr_spidcNumber 	= $('#tspr_spidcNumber').val();
		var tpdTempStart 		= $('#ta_periodStart').val();
		var pdTempStart 		= new Date($('#ta_periodStart').val());
		var getmonthStart 		= pdTempStart.getMonth() + 1;
		var tspr_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnd 			= new Date($('#ta_periodEnd').val());
		var tpdTempEnd 			= $('#ta_periodEnd').val();
		var getmonthEnd 		= pdTempEnd.getMonth() + 1;
		var tspr_periodEnd 		= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_soloparentRenewal.php',
	        data:{ 	master_key:"modalsoloparentrenewalConfirmationEvent", tspr_id:tspr_id, tspr_EmpID:tspr_EmpID, 
	        		tspr_spidcNumber:tspr_spidcNumber, tspr_periodStart:tspr_periodStart, tspr_periodEnd:tspr_periodEnd, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalsoloparentrenewalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Renewed');
					$('#dataloading').modal('show');
					$('#modalsoloparentrenewal').modal('hide');
					showlistofsprenewalID();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

				}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modalsoloparentrenewal').modal('hide');
					showlistofsprenewalID();

	        	}

	        }
	    });

	});


	$('#showlistofsprenewalID').on('click','a',function(){

		var tidEmpName 			= $('#tidEmpName').html();
	    var arrSPRenewal 		= $(this).attr('id').split("*+*+*");
	    var tsprKey 			= arrSPRenewal[0];
	    var tspr_id				= arrSPRenewal[1];
	    var tspr_spidcNumber 	= arrSPRenewal[2];
	    var tspr_periodStart 	= arrSPRenewal[3];
	    var tspr_periodEnd 		= arrSPRenewal[4];
	    var ta_periodDays 		= arrSPRenewal[5];

	    if(tsprKey === "edit"){

	    	$('#tspr_id').html(tspr_id);
	    	$('#tspr_spidcNumber').val(tspr_spidcNumber);
	    	$('#ta_periodStart').val(tspr_periodStart);
	    	$('#ta_periodEnd').val(tspr_periodEnd);
	    	$('#ta_periodDays').val(ta_periodDays);
	    	$('#modalsoloparentrenewalTitle').html('Solo Parent Alteration for '+tidEmpName+' Renewal');
			$('#modalsoloparentrenewal').modal('show');
	   
	    }else if(tsprKey === "remove"){

	    	$('#modalsoloparentrenewalConfirmationRemoveID').html(tspr_id);
		    $('#modalsoloparentrenewalConfirmationRemoveTitle').html(tidEmpName+', Solo Parent Period Cover : '+tspr_periodStart+' - '+
		    											tspr_periodEnd+' is ready for cancellation!');
		    $('#modalsoloparentrenewalConfirmationRemove').modal('show');

		}else if(tsprKey === "return"){

	    	$('#modalsoloparentrenewalConfirmationReturnID').html(tspr_id);
		    $('#modalsoloparentrenewalConfirmationReturnTitle').html(tidEmpName+', Solo Parent Period Cover : '+tspr_periodStart+' - '+
		    											tspr_periodEnd+' is ready for Active!');
		    $('#modalsoloparentrenewalConfirmationReturn').modal('show');

	    }

	});


	$('#modalsoloparentrenewalConfirmationRemoveEvent').on('click',function(){

		var tspr_id = $('#modalsoloparentrenewalConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_soloparentRenewal.php',
	        data:{ 	master_key:"modalsoloparentrenewalConfirmationRemoveEvent", tspr_id:tspr_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalsoloparentrenewalConfirmationRemove').modal('hide');
		        showlistofsprenewalID();
	        }
	    });

	});

	$('#modalsoloparentrenewalConfirmationReturnEvent').on('click',function(){

		var tspr_id = $('#modalsoloparentrenewalConfirmationReturnID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_soloparentRenewal.php',
	        data:{ 	master_key:"modalsoloparentrenewalConfirmationReturnEvent", tspr_id:tspr_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalsoloparentrenewalConfirmationReturn').modal('hide');
		        showlistofsprenewalID();
	        }
	    });

	});








































































	$('#tspr_mccID').change(function(){

		var getempStatus 	= $('#idEmploymentStatusParticular').html();
		var tspr_mccID 		= $(this).children(":selected").attr("id");

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_soloparentRenewal.php',
	        data:{ 	master_key:"idInitialPurpose", tspr_mccID:tspr_mccID },
	        success: function(data) {
	        	$('#tspr_purpose').val(data);
	        }
	    });
		
		
	});

	

	


	//  ----------- Start Search Employee Here ---------------

		$('#idsearchEmployee').on('input', function() {

			idSearchEmployeeName();

		});

		$('#idSearchEmployeeName').on('click','a',function(){

		    var idInterviewInfo = $(this).attr('id');
		    var idInterview 	= idInterviewInfo.split("*+*+*");
		    var idKey 			= idInterview[0];
		    var idEmpID 		= idInterview[1];
		    var idEmpName 		= idInterview[2];
		    var idEmpStatus 	= idInterview[3];
		    var idEmpImage 		= idInterview[4];
		    $('#idsearchEmployee').val(idEmpName);
		    $('#idSearchEmployeeID').html(idEmpID);
		    var x = document.getElementById("idSearchEmployeeNameDiv");
		    x.style.display = "none";
		   
		});

		function idSearchEmployeeName(){
			
			var idsearchEmployee = $('#idsearchEmployee').val();
			var x = document.getElementById("idSearchEmployeeNameDiv");

			if(idsearchEmployee === ""){

				$('#idSearchEmployeeName').empty();
				x.style.display = "none";
				$('#idSearchEmployeeID').html('0');

			}else{

				$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_masterfileQuery.php',
			        data:{ 	master_key:"idSearchEmployeeNameHR", idsearchEmployee:idsearchEmployee},
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
						if(data == 0){
							$('#idSearchEmployeeName').empty();
							x.style.display = "none";
							$('#idSearchEmployeeID').html('0');
						}else{
							x.style.display = "block";
							$('#idSearchEmployeeName').empty();
		                	$('#idSearchEmployeeName').append(data);
						}
			        	
			        }
			    });
			}
		}

	//  ----------- End of Search Employee Here ---------------

		


	// $('#btnNewEmpRenewal').on('click',function(){

	// 	var EmpID 			= $('#EmpID').html();
	// 	var EmpAppID 		= $('#EmpAppID').html();
	// 	var EmpParticular 	= $('#idEmploymentStatusParticular').html();
	// 	var EmpWSParticular = $('#idEmploymentWorkStatusParticular').html();
	// 	var me_mcsID 		= $('#me_mcsID').html();
	// 	var yearToday 		= $('#yearToday').html();

	// 	if(EmpID == 0 && EmpAppID == 0){

	// 		$('#modalerrorhandlermessage').html('Data-Relation : Please select Employee!');
	// 		$('#modalerrorhandler').modal('show');
	// 		ErrorTimer = 0;

	// 	}else if(me_mcsID == 3){

	// 		$('#modalerrorhandlermessage').html('Data-Relation : Its not available for Married!');
	// 		$('#modalerrorhandler').modal('show');
	// 		ErrorTimer = 0;

	// 	}else if(EmpParticular != 'Active'){

	// 		$('#modalerrorhandlermessage').html('Data-Relation : Employee is '+EmpParticular+'!');
	// 		$('#modalerrorhandler').modal('show');
	// 		ErrorTimer = 0;

	// 	// }else if(EmpWSParticular != "Regular"){

	// 	// 	$('#modalerrorhandlermessage').html('Data-Relation : Renewal is for Regular Employee Only!');
	// 	// 	$('#modalerrorhandler').modal('show');
	// 	// 	ErrorTimer = 0;

	// 	}else{

	// 		$('#modalsoloparentrenewalConfirmationTitle').html('Solo Parent Renewal '+yearToday+', is Ready');
	// 		$('#modalsoloparentrenewalConfirmation').modal('show');
			
	// 	}

	// });

	

	
	


	

	


});