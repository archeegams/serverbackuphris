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

   	idRateType();
   	idAllowanceType();
   	var datetoday 		= $('#datetoday').html();
   	var datetodayformat = $('#datetodayformat').html();

   	$('#idSearchEmployee').on('input', function() {

		getEmployee();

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
		        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
		        data:{ 	master_key:"getEmployee", idSearchEmployee:idSearchEmployee},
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
	    var me_emprID		= idEmployee[10];
	    var me_birthDate	= idEmployee[11];

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID); 
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-info ms-1"></i></h5>');

	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	    $('#idEmpCompanyID').html(idEmpCompanyID+' • '+me_birthDate);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#idSearchEmployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#me_emprID').html(me_emprID);
	    var x = document.getElementById("idSearchEmployeeDiv");
	    x.style.display = "none";
	    getRecentSalary();
	    getRecentAllowances();

	});

	function getRecentSalary(){
		
		var empr_appID 	= $('#EmpAppID').html();
		var me_emprID 	= $('#me_emprID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
	        data:{ 	master_key:"getRecentSalary", empr_appID:empr_appID, me_emprID:me_emprID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idRecentSalary').empty();
				$('#idRecentSalary').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");

	        }
	    });

	}

	function getRecentAllowances(){

		var empr_appID 	= $('#EmpAppID').html();
		var me_emprID 	= $('#me_emprID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
	        data:{ 	master_key:"getRecentAllowances", empr_appID:empr_appID, me_emprID:me_emprID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idRecentAllowances').empty();
				$('#idRecentAllowances').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");

	        }
	    });

	}

	function idRateType(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idRateType" },
	        success: function(data) {
	        	$('#empr_mrtID').empty();
                $('#empr_mrtID').append(data);
	        }
	    });

	}


	$('#idRecentSalary').on('click','a',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
	    var idSalaryInfo 	= $(this).attr('id');
	    var idSalary 		= idSalaryInfo.split("*+*+*");
	    var idEmpsKey 		= idSalary[0];
	    var idEmprID		= idSalary[1];
	    var idDefault		= idSalary[2];

	    if(idEmpsKey === "remove"){

	    	if(idDefault === "default"){

	    		$('#idErrorMessage').html('Data-Relation : Cant Delete Rate Default');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

	    	}else{

	    		$('#modalidRecentSalaryRemoveConfirmationID').html(idEmprID);
			    $('#modalidRecentSalaryRemoveConfirmationTitle').html('Rate #'+idEmprID+'<br>Deletion is Ready');
			    $('#modalidRecentSalaryRemoveConfirmation').modal('show');

	    	}

	    }else if(idEmpsKey === "edit"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
		        data:{ 	master_key:"getRecentSalaryEdit", idEmprID:idEmprID, },
		        success: function(data) {
		        	// alert(data);
			        // console.log(data);
			        var idEmployeeRate = data.split("*+*+*");
			        $('#empr_id').html(idEmployeeRate[0]);
			        $('#empr_period').val(idEmployeeRate[2]);
			        $('#empr_basic').val(idEmployeeRate[3]);
			        $('#empr_cola').val(idEmployeeRate[4]);
			        $('#empr_periodDate').val(idEmployeeRate[5]);
			        $('#empr_mrtID').val(idEmployeeRate[6]);
			        // document.getElementById("apptl_aremarkID").disabled = true;
		        }
		    });
	    	// $('#empr_id').html(idEmprID);
			$('#modalidRecentSalaryTitle').html("Alter Employee Rate#"+idEmprID);
			$('#modalidRecentSalary').modal('show');

		}else if(idEmpsKey === "setdefault"){

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
		        data:{ 	master_key:"getRecentSalarySetDefault", idEmprID:idEmprID },
		        success: function(data) {
		        	var idEmployeeRate = data.split("*+*+*");
			        $('#modalidRecentSalarySetDefaultID').html(idEmployeeRate[0]);
			        $('#modalidRecentSalarySetDefaultTitle').html(idEmployeeRate[1]);
		        }
		    });
			$('#modalidRecentSalarySetDefault').modal('show');

	    }
	    
	});


	$('#modalidRecentSalarySetDefaultEvent').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
		var me_emprID 		= $('#modalidRecentSalarySetDefaultID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
	        data:{ 	master_key:"modalidRecentSalarySetDefaultEvent", me_emprID:me_emprID, EmpID:EmpID },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#me_emprID').html(me_emprID);
		        $('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#modalidRecentSalarySetDefault').modal('hide');
		        getRecentSalary();
	        }
	    });

	});

	$('#modalidRecentSalaryRemoveConfirmationEvent').on('click',function(){

		var idEmprID = $('#modalidRecentSalaryRemoveConfirmationID').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
	        data:{ 	master_key:"modalidRecentSalaryRemoveConfirmationEvent", idEmprID:idEmprID },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#modalidRecentSalaryRemoveConfirmation').modal('hide');
		        getRecentSalary();
	        }
	    });

	});


	$('#idNewSalary').on('click',function(){


		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			if(EmpParticular === "Active" || EmpParticular === "Transferred"){

				$('#empr_id').html('0');
				$('#empr_mrtID').val('STARTING RATE');
				$('#empr_periodDate').val(datetodayformat);
				$('#modalidRecentSalaryTitle').html("New Employment Rate");
				$('#empr_basic').val('');
				$('#empr_cola').val('0');
				$('#modalidRecentSalary').modal('show');

			}else{

				$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}
			
		}

	});

	$('#modalidRecentSalarySave').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var empr_id 		= $('#empr_id').html();

		var pdTempStart 	= new Date($('#empr_periodDate').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var empr_periodDate = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var empr_period 	= $('#empr_period').val();
		var empr_basic 		= $('#empr_basic').val();
		var empr_cola 		= $('#empr_cola').val();
		var empr_mrtID 		= $('#empr_mrtID').children(":selected").attr("id");

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			if(empr_periodDate === "" 
				|| empr_period === "" 
					|| empr_basic === "" 
						|| empr_basic == 0 
							|| empr_mrtID == null 
								|| empr_mrtID == 0){ 

				$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}else{

				$('#modalidRecentSalaryConfirmationTitle').html(empr_period+' : '+parseFloat(empr_basic).toFixed(2) +' <br/> Cola : '+
													parseFloat(empr_cola).toFixed(2)+', <br/>is Ready to Publish');
				$('#modalidRecentSalaryConfirmation').modal('show');

			}

		}

	});

	$('#modalidRecentSalaryConfirmationEvent').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var empr_id 		= $('#empr_id').html();

		var pdTempStart 	= new Date($('#empr_periodDate').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var empr_periodDate = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var empr_period 	= $('#empr_period').val();
		var empr_basic 		= $('#empr_basic').val();
		var empr_cola 		= $('#empr_cola').val();
		var empr_mrtID 		= $('#empr_mrtID').children(":selected").attr("id");

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			if(empr_periodDate === "" 
				|| empr_period === "" 
					|| empr_basic === "" 
						|| empr_basic == 0 
							|| empr_mrtID == null 
								|| empr_mrtID == 0){ 

				$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}else{

				$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
			        data:{ 	master_key:"modalidRecentSalaryConfirmationEvent", EmpID:EmpID, 
			        		EmpAppID:EmpAppID, empr_id:empr_id, empr_periodDate:empr_periodDate, 
			        		empr_period:empr_period, empr_basic:empr_basic, empr_cola:empr_cola, 
			        		empr_mrtID:empr_mrtID, },
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
			        	$('#modalidRecentSalaryConfirmation').modal('hide');
			        	if(data === "success"){

			        		$('#loadingTitle').html('Successfully Transmitted');
							$('#dataloading').modal('show');
							ErrorTimer = 0;
							$('#modalidRecentSalary').modal('hide');
							getRecentSalary();

			        	}else if(data === "duplicate"){

			        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
							$('#idErrorModal').modal('show');
							ErrorTimer = 0;

			        	}else if(data === "altered"){

			        		$('#loadingTitle').html('Successfully Altered');
							$('#dataloading').modal('show');
							ErrorTimer = 0;
							$('#modalidRecentSalary').modal('hide');
							getRecentSalary();

			        	}

			        }
			    });

			}

		}

	});


	function idAllowanceType(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idAllowanceType" },
	        success: function(data) {
	        	$('#empa_macID').empty();
                $('#empa_macID').append(data);
	        }
	    });

	}

	$('#empws_periodStart').on('change',function(){

		var empws_periodStart = $('#empws_periodStart').val();
		$('#empws_periodEnd').val(empws_periodStart);

	});

	$('#idNewAllowances').on('click',function(){


		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			if(EmpParticular === "Active" || EmpParticular === "Transferred"){

				$('#empa_id').html('0');
				$('#empa_macID').val('MANAGEMENT DISCRETIONARY (MDA)');
				$('#empws_periodStart').val(datetodayformat);
				$('#empws_periodEnd').val(datetodayformat);
				$('#modalidRecentAllowancesTitle').html("New Allowances Approved");
				$('#empa_amount').val('');
				$('#modalidRecentAllowances').modal('show');

			}else{

				$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}
			
		}

	});

	$('#modalidRecentAllowancesSave').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var empa_id 		= $('#empa_id').html();

		var pdTempStart 	= new Date($('#empws_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var empws_periodStart = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		var pdTempEnd 		= new Date($('#empws_periodEnd').val());
		var getmonthEnd 	= pdTempEnd.getMonth() + 1;
		var empws_periodEnd = pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		var empa_amount 	= $('#empa_amount').val();
		var empa_macID 		= $('#empa_macID').children(":selected").attr("id");
		var empa_macIDName 	= $('#empa_macID').val();

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			if(empws_periodStart === "" || empws_periodEnd === "" 
				|| empa_amount === "" 
					|| empa_macID == null || empa_macID == 0){ 

				$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}else{

				$('#modalidRecentAllowancesConfirmationTitle').html(empa_macIDName+'<br/>Amount : '+parseFloat(empa_amount).toFixed(2)+
															'<br/>is Ready to Publish');
				$('#modalidRecentAllowancesConfirmation').modal('show');

			}

		}

	});

	$('#modalidRecentAllowancesConfirmationEvent').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var empa_id 		= $('#empa_id').html();

		var pdTempStart 	= new Date($('#empws_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var empws_periodStart = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		var pdTempEnd 		= new Date($('#empws_periodEnd').val());
		var getmonthEnd 	= pdTempEnd.getMonth() + 1;
		var empws_periodEnd = pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		var empa_amount 	= $('#empa_amount').val();
		var empa_macID 		= $('#empa_macID').children(":selected").attr("id");

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			if(empws_periodStart === "" || empws_periodEnd === "" 
				|| empa_amount === "" 
					|| empa_macID == null || empa_macID == 0){ 

				$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}else{

				$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
			        data:{ 	master_key:"modalidRecentAllowancesConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, empa_id:empa_id, 
			        		empws_periodStart:empws_periodStart, empws_periodEnd:empws_periodEnd, empa_amount:empa_amount, 
			        		empa_macID:empa_macID, },
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
			        	$('#modalidRecentAllowancesConfirmation').modal('hide');
			        	if(data === "success"){

			        		$('#loadingTitle').html('Successfully Transmitted');
							$('#dataloading').modal('show');
							ErrorTimer = 0;
							$('#modalidRecentAllowances').modal('hide');
							getRecentAllowances();

			        	}else if(data === "duplicate"){

			        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
							$('#idErrorModal').modal('show');
							ErrorTimer = 0;

			        	}else if(data === "altered"){

			        		$('#loadingTitle').html('Successfully Altered');
							$('#dataloading').modal('show');
							ErrorTimer = 0;
							$('#modalidRecentAllowances').modal('hide');
							getRecentAllowances();

			        	}

			        }
			    });

			}

		}

	});

	$('#idRecentAllowances').on('click','a',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
	    var idAllowanceInfo = $(this).attr('id');
	    var idAllowance 	= idAllowanceInfo.split("*+*+*");
	    var idEmpsKey 		= idAllowance[0];
	    var idEmpaID		= idAllowance[1];
	    if(idEmpsKey === "remove"){

	    	$('#modalidRecentAllowancesRemoveConfirmationID').html(idEmpaID);
		    $('#modalidRecentAllowancesRemoveConfirmationTitle').html('Approved Allowance #'+idEmpaID+' <br/>is Ready for Deletion!');
		    $('#modalidRecentAllowancesRemoveConfirmation').modal('show');

	    }else if(idEmpsKey === "edit"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
		        data:{ 	master_key:"idRecentAllowancesEdit", idEmpaID:idEmpaID, },
		        success: function(data) {
		        	// alert(data);
			        // console.log(data);
			        var idEmployeeRate = data.split("*+*+*");
			        $('#empa_id').html(idEmployeeRate[0]);
			        $('#empa_amount').val(idEmployeeRate[2]);
			        $('#empws_periodStart').val(idEmployeeRate[3]);
			        $('#empws_periodEnd').val(idEmployeeRate[4]);
			        $('#empa_macID').val(idEmployeeRate[5]);
			        // document.getElementById("apptl_aremarkID").disabled = true;
		        }
		    });

			$('#modalidRecentAllowancesTitle').html("Alter Allowance Approved#"+idEmpaID);
			$('#modalidRecentAllowances').modal('show');


	    }
	    
	});

	$('#modalidRecentAllowancesRemoveConfirmationEvent').on('click',function(){

		var idEmpaID = $('#modalidRecentAllowancesRemoveConfirmationID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
	        data:{ 	master_key:"modalidRecentAllowancesRemoveConfirmationEvent", idEmpaID:idEmpaID },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#modalidRecentAllowancesRemoveConfirmation').modal('hide');
		        getRecentAllowances();
	        }
	    });

	});


	$('#idPrintPAF').on('click',function(){


		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();

		// alert(EmpID + EmpAppID);
		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
				data: 	{ master_key: "idPrintPAF", EmpID:EmpID, EmpAppID:EmpAppID, },
				success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printpersonnelActionForm.php", "_blank");
				}

			});
			
		}

	});
	

});