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

   	idDisicpinaryType();
   	idDisicpinaryOffense();
   	idDisicpinaryVerdict();

   	var datetoday 		= $('#datetoday').html();
   	var datetodayformat = $('#datetodayformat').html();

   	function idDisicpinaryType(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idDisicpinaryType" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#emd_mdtID').empty();
				$('#emd_mdtID').append(data);

	        }
	    });

	}

	function idDisicpinaryOffense(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idDisicpinaryOffense" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#emd_mdoID').empty();
				$('#emd_mdoID').append(data);

	        }
	    });

	}

	function idDisicpinaryVerdict(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idDisicpinaryVerdict" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#emd_mdvID').empty();
				$('#emd_mdvID').append(data);

	        }
	    });

	}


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
		        url: 	'../assets/hris.php/core_employee_disciplinaryAction.php',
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
	    var x = document.getElementById("idSearchEmployeeDiv");
	    x.style.display = "none";
	    idRecentDisciplinary();

	});

	function idRecentDisciplinary(){
		
		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_disciplinaryAction.php',
	        data:{ 	master_key:"idRecentDisciplinary", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idRecentDisciplinary').empty();
				$('#idRecentDisciplinary').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");

	        }
	    });

	}


	$('#idBtnDiscipline').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
		// alert("bah");
		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			if(EmpParticular === "Active" || EmpParticular === "Transferred"){

				$('#emd_id').html('0');
				$('#emd_mdoID').val('INCIDENT REPORT');
				$('#emd_mdvID').val('WRITTEN REPRIMAND');
				$('#emd_periodDate').val(datetodayformat);
				$('#emd_detail').val('');
				$('#emd_particular').val('');
				$('#idModalDisciplineTitle').html("New Disciplinary Action Taking");
				$('#idModalDiscipline').modal('show');

			}else{

				$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}
			
		}

	});

	$('#idRecentDisciplinary').on('click','a',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
	    var idSalaryInfo 	= $(this).attr('id');
	    var idSalary 		= idSalaryInfo.split("*+*+*");
	    var idEmdKey 		= idSalary[0];
	    var idEmdID		= idSalary[1];

	    if(EmpParticular === "Active" || EmpParticular === "Transferred"){

			if(idEmdKey === "remove"){

		    // 	$('#modalNewEmploymentStatusConfirmationRemoveID').html(idEmpsID);
			//     $('#modalNewEmploymentStatusConfirmationRemoveTitle').html(idEmpsParticular+'<br/>'
			//     						+idEmpsPeriodDate+'<br>Deletion is Ready');
			//     $('#modalNewEmploymentStatusConfirmationRemove').modal('show');

		    }else if(idEmdKey === "edit"){

		    	$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_employee_disciplinaryAction.php',
			        data:{ 	master_key:"idRecentDisciplinaryEdit", idEmdID:idEmdID, },
			        success: function(data) {
			        	// alert(data);
				        // console.log(data);
				        var idDisicpinaryInfo = data.split("*+*+*");
				        $('#emd_id').html(idDisicpinaryInfo[0]);
				        $('#emd_mdtID').val(idDisicpinaryInfo[1]);
				        $('#emd_detail').val(idDisicpinaryInfo[2]);
				        $('#emd_periodDate').val(idDisicpinaryInfo[3]);
				        $('#emd_mdoID').val(idDisicpinaryInfo[4]);
				        $('#emd_mdvID').val(idDisicpinaryInfo[5]);
				        $('#emd_particular').val(idDisicpinaryInfo[6]);
				        
				        // document.getElementById("apptl_aremarkID").disabled = true;
			        }
			    });
		    	// $('#empr_id').html(idEmdID);
				$('#idModalDisciplineTitle').html("Disciplinary Action Taking#"+idEmdID);
				$('#idModalDiscipline').modal('show');

		    }

		}else{

			$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}
		    
	    
	});


	$('#idModalDisciplineSave').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var emd_id 			= $('#emd_id').html();
		var emd_mdtID 		= $('#emd_mdtID').children(":selected").attr("id");
		var emd_mdtIDName 	= $('#emd_mdtID').val();
		var emd_detail 		= $('#emd_detail').val();
		var pdTempStart 	= new Date($('#emd_periodDate').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var emd_periodDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		var emd_mdoID 		= $('#emd_mdoID').children(":selected").attr("id");
		var emd_mdoIDName 	= $('#emd_mdoID').val();
		var emd_mdvID 		= $('#emd_mdvID').children(":selected").attr("id");
		var emd_mdvIDName 	= $('#emd_mdvID').val();
		var emd_particular 	= $('#emd_particular').val();
		
		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			if(emd_mdtID == null || emd_mdtID == 0 
				|| emd_detail === "" 
					|| emd_periodDate === "" 
						|| emd_mdoID == null || emd_mdoID == 0 
							|| emd_mdvID == null || emd_mdvID == 0){ 

				$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}else{

				$('#idModalDisciplineConfirmationTitle').html(emd_mdtIDName+'<br/>'+emd_mdoIDName+' • '+emd_mdvIDName);
				$('#idModalDisciplineConfirmation').modal('show');

			}

		}

	});

	$('#idModalDisciplineConfirmationEvent').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var emd_id 			= $('#emd_id').html();
		var emd_mdtID 		= $('#emd_mdtID').children(":selected").attr("id");
		var emd_detail 		= $('#emd_detail').val();
		var pdTempStart 	= new Date($('#emd_periodDate').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var emd_periodDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		var emd_mdoID 		= $('#emd_mdoID').children(":selected").attr("id");
		var emd_mdvID 		= $('#emd_mdvID').children(":selected").attr("id");
		var emd_particular 	= $('#emd_particular').val();
		
		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			if(emd_mdtID == null || emd_mdtID == 0 
				|| emd_detail === "" 
					|| emd_periodDate === "" 
						|| emd_mdoID == null || emd_mdoID == 0 
							|| emd_mdvID == null || emd_mdvID == 0){

				$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}else{

				$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_employee_disciplinaryAction.php',
			        data:{ 	master_key:"idModalDisciplineConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, 
			        		emd_id:emd_id, emd_mdtID:emd_mdtID, emd_detail:emd_detail, emd_periodDate:emd_periodDate, 
			        		emd_mdoID:emd_mdoID, emd_mdvID:emd_mdvID, emd_particular:emd_particular, },
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
			        	$('#idModalDisciplineConfirmation').modal('hide');
			        	if(data === "success"){

			        		$('#loadingTitle').html('Successfully Transmitted');
							$('#dataloading').modal('show');
							ErrorTimer = 0;
							$('#idModalDiscipline').modal('hide');
							idRecentDisciplinary();

			        	}else if(data === "duplicate"){

			        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
							$('#idErrorModal').modal('show');
							ErrorTimer = 0;

			        	}else if(data === "altered"){

			        		$('#loadingTitle').html('Successfully Altered');
							$('#dataloading').modal('show');
							ErrorTimer = 0;
							$('#idModalDiscipline').modal('hide');
							idRecentDisciplinary();

			        	}

			        }
			    });

			}

		}

	});





























































	function getRecentAllowances(){

		var empr_appID 	= $('#EmpAppID').html();
		var me_emprID 	= $('#me_emprID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_disciplinaryAction.php',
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


	


	$('#modalidRecentSalarySetDefaultEvent').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();
		var me_emprID 		= $('#modalidRecentSalarySetDefaultID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_disciplinaryAction.php',
	        data:{ 	master_key:"modalidRecentSalarySetDefaultEvent", me_emprID:me_emprID, EmpID:EmpID },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#me_emprID').html(me_emprID);
		        $('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#modalidRecentSalarySetDefault').modal('hide');
		        idRecentDisciplinary();
	        }
	    });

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
			        url: 	'../assets/hris.php/core_employee_disciplinaryAction.php',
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
							idRecentDisciplinary();

			        	}else if(data === "duplicate"){

			        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
							$('#idErrorModal').modal('show');
							ErrorTimer = 0;

			        	}else if(data === "altered"){

			        		$('#loadingTitle').html('Successfully Altered');
							$('#dataloading').modal('show');
							ErrorTimer = 0;
							$('#modalidRecentSalary').modal('hide');
							idRecentDisciplinary();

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
			        url: 	'../assets/hris.php/core_employee_disciplinaryAction.php',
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
	    var idEmdKey 		= idAllowance[0];
	    var idEmpaID		= idAllowance[1];
	    if(idEmdKey === "remove"){

	    	$('#modalidRecentAllowancesRemoveConfirmationID').html(idEmpaID);
		    $('#modalidRecentAllowancesRemoveConfirmationTitle').html('Approved Allowance #'+idEmpaID+' <br/>is Ready for Deletion!');
		    $('#modalidRecentAllowancesRemoveConfirmation').modal('show');

	    }else if(idEmdKey === "edit"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employee_disciplinaryAction.php',
		        data:{ 	master_key:"idRecentAllowancesEdit", idEmpaID:idEmpaID, },
		        success: function(data) {
		        	// alert(data);
			        // console.log(data);
			        var idDisicpinaryInfo = data.split("*+*+*");
			        $('#empa_id').html(idDisicpinaryInfo[0]);
			        $('#empa_amount').val(idDisicpinaryInfo[2]);
			        $('#empws_periodStart').val(idDisicpinaryInfo[3]);
			        $('#empws_periodEnd').val(idDisicpinaryInfo[4]);
			        $('#empa_macID').val(idDisicpinaryInfo[5]);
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
	        url: 	'../assets/hris.php/core_employee_disciplinaryAction.php',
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
	

});