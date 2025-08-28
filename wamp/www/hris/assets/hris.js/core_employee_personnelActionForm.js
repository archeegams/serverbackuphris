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

   	idRateType();
   	idAllowanceType();
   	var datetoday 		= $('#datetoday').html();
   	var datetodayformat = $('#datetodayformat').html();

   	$('#idSearchEmployee').on('input', function() {

		listofmasterfileemployee();

	});

   	function listofmasterfileemployee(){
		
		var idSearchEmployee = $('#idSearchEmployee').val();
		var x = document.getElementById("listofmasterfileemployeeDivision");
		if(idSearchEmployee === ""){

			$('#listofmasterfileemployee').empty();
			x.style.display = "none";
			$('#EmpID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
		        data:{ 	master_key:"listofmasterfileemployee", idSearchEmployee:idSearchEmployee},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                if(data == 0){
						$('#listofmasterfileemployee').empty();
						x.style.display = "none";
						$('#EmpID').html('0');
					}else{
						x.style.display = "block";
						$('#listofmasterfileemployee').empty();
	                	$('#listofmasterfileemployee').append(data);
	                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
					}

		        }
		    });
		}

	}

	

	$('#listofmasterfileemployee').on('click','a',function(){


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
	    var compID			= idEmployee[12];

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID); 
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpFullName').html(idEmpName);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-'+idEmpStatus+' ms-1"></i></h5>');

	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+mes_particular);
	    $('#idEmpCompanyID').html(idEmpCompanyID+' • '+me_birthDate);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#idSearchEmployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#me_emprID').html(me_emprID);
	    $('#compID').html(compID);
	    
	    var x = document.getElementById("listofmasterfileemployeeDivision");
	    x.style.display = "none";
	    listofmasterfilerecentsalary();
	    getRecentAllowances();

	});

	function listofmasterfilerecentsalary(){
		
		var empr_appID 	= $('#EmpAppID').html();
		var me_emprID 	= $('#me_emprID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
	        data:{ 	master_key:"listofmasterfilerecentsalary", empr_appID:empr_appID, me_emprID:me_emprID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idRecentSalary').empty();
				$('#idRecentSalary').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;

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

	    		$('#modalerrorhandlermessage').html('Data-Relation : Cant Delete Rate Default');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

	    	}else{

	    		$('#modalidRecentSalaryRemoveConfirmationID').html(idEmprID);
			    $('#modalidRecentSalaryRemoveConfirmationTitle').html('Rate #'+idEmprID+' is ready for deletion');
			    $('#modalidRecentSalaryRemoveConfirmation').modal('show');

	    	}

	    }else if(idEmpsKey === "edit"){
	    	var idEmpName = $('#idEmpFullName').html();
	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
		        data:{ 	master_key:"listofmasterfilerecentsalaryEdit", idEmprID:idEmprID, },
		        success: function(data) {
		        	// alert(data);
			        // console.log(data);
			        var idEmployeeRate = data.split("*+*+*");
			        $('#empr_id').html(idEmployeeRate[0]);
			        $('#empr_period').val(idEmployeeRate[2]);
			        $('#empr_basic').val(idEmployeeRate[3]);
			        $('#empr_periodDate').val(idEmployeeRate[4]);
			        $('#empr_mrtID').val(idEmployeeRate[5]);
			        $('#empr_cola').val(idEmployeeRate[6]);

					if(idEmployeeRate[2] != "Daily Rate"){
						document.getElementById("empr_cola").disabled = true;
					}else{
						document.getElementById("empr_cola").disabled = false;
					}
			        // document.getElementById("apptl_aremarkID").disabled = true;
		        }
		    });
	    	// $('#empr_id').html(idEmprID);
			$('#modalidRecentSalaryTitle').html(idEmpName+" Alter Rate#"+idEmprID);
			$('#modalidRecentSalary').modal('show');

		}else if(idEmpsKey === "setdefault"){

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
		        data:{ 	master_key:"listofmasterfilerecentsalarySetDefault", idEmprID:idEmprID },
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
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalidRecentSalarySetDefault').modal('hide');
		        listofmasterfilerecentsalary();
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
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalidRecentSalaryRemoveConfirmation').modal('hide');
		        listofmasterfilerecentsalary();
	        }
	    });

	});


	$('#idNewSalary').on('click',function(){


		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : Please select Employee!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			if(EmpParticular === "Active" || EmpParticular === "Transferred"){

				var idEmpName = $('#idEmpFullName').html();
				$('#empr_id').html('0');
				$('#empr_mrtID').val('SALARY ADJUSTMENT');
				$('#empr_periodDate').val(datetodayformat);
				$('#modalidRecentSalaryTitle').html(""+idEmpName+" New Rate");
				$('#empr_basic').val('');
				$('#empr_cola').val('0');
				$('#modalidRecentSalary').modal('show');
				var empr_period = $('#empr_period').val();
				if(empr_period != "Daily Rate"){
					$('#empr_cola').val('0');
					document.getElementById("empr_cola").disabled = true;
				}else{
					document.getElementById("empr_cola").disabled = false;
				}

			}else{

				$('#modalerrorhandlermessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#modalerrorhandler').modal('show');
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
		var empr_mrtID 		= $('#empr_mrtID').children(":selected").attr("id");

		if(EmpID == 0 && EmpAppID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : Please select Employee!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			if(empr_periodDate === "" 
				|| empr_period === "" 
					|| empr_basic === "" 
						|| empr_basic == 0 
							|| empr_mrtID == null 
								|| empr_mrtID == 0){ 

				$('#modalerrorhandlermessage').html('Data-Relation : Please complete the Details!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

			}else{

				$('#modalidRecentSalaryConfirmationTitle').html('A '+empr_period+' of '+parseFloat(empr_basic).toFixed(2)+' is ready for being published.');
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
		var empr_mrtID 		= $('#empr_mrtID').children(":selected").attr("id");
		var empr_cola 		= $('#empr_cola').val();
		if(empr_cola === ""){
			empr_cola = 0;
		}

		if(EmpID == 0 && EmpAppID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : Please select Employee!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			if(empr_periodDate === "" 
				|| empr_period === "" 
					|| empr_basic === "" 
						|| empr_basic == 0 
							|| empr_mrtID == null 
								|| empr_mrtID == 0){ 

				$('#modalerrorhandlermessage').html('Data-Relation : Please complete the Details!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

			}else{

				$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
			        data:{ 	master_key:"modalidRecentSalaryConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, empr_id:empr_id, 
			        		empr_periodDate:empr_periodDate, empr_period:empr_period, empr_basic:empr_basic, empr_mrtID:empr_mrtID, 
			        		empr_cola:empr_cola},
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
			        	$('#modalidRecentSalaryConfirmation').modal('hide');
			        	if(data === "success"){

			        		$('#dataloadingTitle').html('Successfully Transmitted');
							$('#dataloading').modal('show');
							$('#modalidRecentSalary').modal('hide');
							listofmasterfilerecentsalary();

			        	}else if(data === "duplicate"){

			        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed!');
							$('#modalerrorhandler').modal('show');
							ErrorTimer = 0;

			        	}else if(data === "altered"){

			        		$('#dataloadingTitle').html('Successfully Altered');
							$('#dataloading').modal('show');
							$('#modalidRecentSalary').modal('hide');
							listofmasterfilerecentsalary();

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

	$('#empr_period').on('change',function(){

		var empr_period = $('#empr_period').val();
		if(empr_period != "Daily Rate"){
			$('#empr_cola').val('0');
			document.getElementById("empr_cola").disabled = true;
		}else{
			document.getElementById("empr_cola").disabled = false;
		}

	});

	$('#empws_periodStart').on('change',function(){

		var empws_periodStart = $('#empws_periodStart').val();
		$('#empws_periodEnd').val(empws_periodStart);

	});

	$('#idNewAllowances').on('click',function(){


		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : Please select Employee!');
			$('#modalerrorhandler').modal('show');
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

				$('#modalerrorhandlermessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#modalerrorhandler').modal('show');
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

			$('#modalerrorhandlermessage').html('Data-Relation : Please select Employee!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			if(empws_periodStart === "" || empws_periodEnd === "" 
				|| empa_amount === "" 
					|| empa_macID == null || empa_macID == 0){ 

				$('#modalerrorhandlermessage').html('Data-Relation : Please complete the Details!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

			}else{

				$('#modalidRecentAllowancesConfirmationTitle').html('A '+empa_macIDName+' of '+parseFloat(empa_amount).toFixed(2)
																+' is ready for being published.');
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

			$('#modalerrorhandlermessage').html('Data-Relation : Please select Employee!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			if(empws_periodStart === "" || empws_periodEnd === "" 
				|| empa_amount === "" 
					|| empa_macID == null || empa_macID == 0){ 

				$('#modalerrorhandlermessage').html('Data-Relation : Please complete the Details!');
				$('#modalerrorhandler').modal('show');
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

			        		$('#dataloadingTitle').html('Successfully Transmitted');
							$('#dataloading').modal('show');
							ErrorTimer = 0;
							$('#modalidRecentAllowances').modal('hide');
							getRecentAllowances();

			        	}else if(data === "duplicate"){

			        		$('#modalerrorhandlermessage').html('Data-Relation : Duplicate not Allowed!');
							$('#modalerrorhandler').modal('show');
							ErrorTimer = 0;

			        	}else if(data === "altered"){

			        		$('#dataloadingTitle').html('Successfully Altered');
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
		    $('#modalidRecentAllowancesRemoveConfirmationTitle').html('Approved Allowance #'+idEmpaID+' is Ready for Deletion!');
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
		        $('#dataloadingTitle').html(data);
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
		var compID 			= $('#compID').html();

		// alert(EmpID + EmpAppID);
		if(EmpID == 0 && EmpAppID == 0){

			$('#modalerrorhandlermessage').html('Data-Relation : Please select Employee!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_employee_personnelActionForm.php',
				data: 	{ master_key: "idPrintPAF", EmpID:EmpID, EmpAppID:EmpAppID, compID:compID},
				success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printpersonnelActionForm.php", "_blank");
				}

			});
			
		}

	});
	

});