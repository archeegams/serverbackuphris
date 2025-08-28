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
	    	$('#idConfirmationRemove').modal('hide');
	    }
   	}

   	var datetoday 		= $('#datetoday').html();
   	var datetodayformat = $('#datetodayformat').html();

   	$('#dataloading').modal('show');
   	masterfile_employmentstatus();
   	masterfile_employmenttype();
   	masterfile_familyrelation();
	masterfile_department();
   	schoollevel();
	getEmployee();
	getSalutation();
	getReligion();
	getMaritalStatus();
	getBloodType();
	getEmploymentCategory();
	getCityandProvince();
	idRateType();

	function getSalutation(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"getSalutation" },
	        success: function(data) {
	        	$('#getSalutation').empty();
                $('#getSalutation').append(data);
	        }
	    });

	}

	function getReligion(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"getReligion" },
	        success: function(data) {
	        	$('#getReligion').empty();
                $('#getReligion').append(data);
	        }
	    });

	}

	function getMaritalStatus(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"getMaritalStatus" },
	        success: function(data) {
	        	$('#getMaritalStatus').empty();
                $('#getMaritalStatus').append(data);
	        }
	    });

	}

	function getBloodType(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"getBloodType" },
	        success: function(data) {
	        	$('#getBloodType').empty();
                $('#getBloodType').append(data);
	        }
	    });

	}

	function getBloodType(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"getBloodType" },
	        success: function(data) {
	        	$('#getBloodType').empty();
                $('#getBloodType').append(data);
	        }
	    });

	}

	function getEmploymentCategory(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"getEmploymentCategory" },
	        success: function(data) {
	        	$('#getEmploymentCategory').empty();
                $('#getEmploymentCategory').append(data);

	        }
	    });

	}

	function getCityandProvince(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"getCityandProvince" },
	        success: function(data) {
	        	$('#getCityandProvincePresent').empty();
                $('#getCityandProvincePresent').append(data);
                $('#getCityandProvincePermanent').empty();
                $('#getCityandProvincePermanent').append(data);
                ErrorTimer = 0;
	        }
	    });

	}

	function idRateType(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idRateTypeEmployment" },
	        success: function(data) {
	        	$('#empr_mrtID').empty();
                $('#empr_mrtID').append(data);
	        }
	    });

	}

	function schoollevel(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"schoollevel" },
	        success: function(data) {
	        	$('#empft_schlID').empty();
                $('#empft_schlID').append(data);
                $('#emped_schlID').empty();
                $('#emped_schlID').append(data);
	        }
	    });

	}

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
		        url: 	'../assets/hris.php/core_employment_information.php',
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

	$('#idSearchEmployee').on('input', function() {

		getEmployee();

	});


	function getHiredPosition(){
		
		var idSearchHiredPosition 	= $('#idSearchHiredPosition').val();
		var empd_companyID 			= $('#empd_companyID').html();
		var x = document.getElementById("getHiredPositionDiv");

		if(idSearchHiredPosition === ""){

			$('#getHiredPosition').empty();
			x.style.display = "none";
			$('#empd_mposID').html('0');
			$('#idUserPrivilege').html('employee');

		}else{

			$('#empd_mposID').html('0');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_information.php',
		        data:{ 	master_key:"getHiredPosition", idSearchHiredPosition:idSearchHiredPosition, empd_companyID:empd_companyID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getHiredPosition').empty();
						x.style.display = "none";
						$('#empd_mposID').html('0');
						$('#idUserPrivilege').html('employee');
					}else{
						x.style.display = "block";
						$('#getHiredPosition').empty();
	                	$('#getHiredPosition').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchHiredPosition').on('input', function() {

		getHiredPosition();

	});


	$('#getHiredPosition').on('click','a',function(){

	    var idPositionInfo 	= $(this).attr('id');
	    var idPosition 		= idPositionInfo.split("*+*+*");
	    var idKey 			= idPosition[0];
	    var idEmpID 		= idPosition[1];
	    var idPosParticular = idPosition[2];
	    var idUserPrivilege	= idPosition[3];
	    $('#idSearchHiredPosition').val(idPosParticular);
	    $('#empd_mposID').html(idEmpID);
	    $('#idUserPrivilege').html(idUserPrivilege);
	    var x = document.getElementById("getHiredPositionDiv");
	    x.style.display = "none";
	    // empd_mdepID();
	    // if(idUserPrivilege === "Support Group"){
	    // 	empd_mdepID();
	    // 	var departmentDiv = document.getElementById("getDepartmentDiv");
	    // 	departmentDiv.style.display = "block";
	    // }else{
	    // 	$('#empd_mdepID').val("Select Your Department");
	    // 	var departmentDiv = document.getElementById("getDepartmentDiv");
	    // 	departmentDiv.style.display = "none";
	    // }

	});

	// function empd_mdepID(){
	// 	var idUserPrivilege = $('#idUserPrivilege').html();
	// 	alert(idUserPrivilege);
	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_recruitment_applicant.php',
	//         data:{ 	master_key:"empd_mdepID", idUserPrivilege:idUserPrivilege },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#empd_mdepID').empty();
    //             $('#empd_mdepID').append(data);
	//         }
	//     });

	// }

	// function empd_branchcompany(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_employment_information.php',
	//         data:{ 	master_key:"empd_branchcompany", },
	//         success: function(data) {
	//         	$('#empd_branchcompany').empty();
    //             $('#empd_branchcompany').append(data);
	//         }
	//     });

	// }

	function getreportedTo(){
		
		var idSearchreportedTo = $('#idSearchreportedTo').val();
		var x = document.getElementById("getreportedToDiv");

		if(idSearchreportedTo === ""){

			$('#getreportedTo').empty();
			x.style.display = "none";
			$('#empd_reportedTo').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_recruitment_applicant.php',
		        data:{ 	master_key:"getreportedTo", idSearchreportedTo:idSearchreportedTo},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getreportedTo').empty();
						x.style.display = "none";
						$('#empd_reportedTo').html('0');
					}else{
						x.style.display = "block";
						$('#getreportedTo').empty();
	                	$('#getreportedTo').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchreportedTo').on('input', function() {

		getreportedTo();

	});


	$('#getreportedTo').on('click','a',function(){

	    var idInterviewInfo = $(this).attr('id');
	    var idInterview 	= idInterviewInfo.split("*+*+*");
	    var idKey 			= idInterview[0];
	    var idEmpID 		= idInterview[1];
	    var idEmpName 		= idInterview[2];
	    var idEmpStatus 	= idInterview[3];
	    var idEmpImage 		= idInterview[4];
	    $('#idSearchreportedTo').val(idEmpName);
	    $('#empd_reportedTo').html(idEmpID);
	    var x = document.getElementById("getreportedToDiv");
	    x.style.display = "none";
	   
	});


	function getreportedTo2(){
		
		var idSearchreportedTo2 = $('#idSearchreportedTo2').val();
		var x = document.getElementById("getreportedTo2Div");

		if(idSearchreportedTo2 === ""){

			$('#getreportedTo2').empty();
			x.style.display = "none";
			$('#empd_reportedTo2').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_recruitment_applicant.php',
		        data:{ 	master_key:"getreportedTo2", idSearchreportedTo2:idSearchreportedTo2},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getreportedTo2').empty();
						x.style.display = "none";
						$('#empd_reportedTo2').html('0');
					}else{
						x.style.display = "block";
						$('#getreportedTo2').empty();
	                	$('#getreportedTo2').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchreportedTo2').on('input', function() {

		getreportedTo2();

	});


	$('#getreportedTo2').on('click','a',function(){

	    var idInterviewInfo = $(this).attr('id');
	    var idInterview 	= idInterviewInfo.split("*+*+*");
	    var idKey 			= idInterview[0];
	    var idEmpID 		= idInterview[1];
	    var idEmpName 		= idInterview[2];
	    var idEmpStatus 	= idInterview[3];
	    var idEmpImage 		= idInterview[4];
	    $('#idSearchreportedTo2').val(idEmpName);
	    $('#empd_reportedTo2').html(idEmpID);
	    var x = document.getElementById("getreportedTo2Div");
	    x.style.display = "none";
	   
	});


	$('#getEmployee').on('click','a',function(){

		// $('#dataloading').modal('show');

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
	    var empstatusBadge	= idEmployee[10];

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID);
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-'+empstatusBadge+' ms-1"></i></h5>');

	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	    $('#idEmpCompanyID').html(idEmpCompanyID);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#idSearchEmployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#EmpID').html(idEmpID);
	    var x = document.getElementById("idSearchEmployeeDiv");
	    x.style.display = "none";
	    employmentstatus();
	    employmentworkstatus();
	    employmentdesignation();
	    employmentDetails();
	  	// employmentbenefits();
	  	employmentrate();
	  	employmenteducation();
	  	employmentfamilytree();
	  	employmentlicense();
	  	employmentworkexperience();
	  	employmentorganization();
	  	// employmentdocument();
	  	// empd_mdepID();

	});

	function employmentDetails(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		var x = document.getElementById("maindenameDiv");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentDetails", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	// alert(data);
	        	var getEmployeeInfo = data.split("*+*+*");
	        	$('#me_atmNumber').val(getEmployeeInfo[0]);
	        	$('#FName').val(getEmployeeInfo[1]);
	        	$('#MName').val(getEmployeeInfo[2]);
	        	$('#LName').val(getEmployeeInfo[3]);
	        	$('#CallSign').val(getEmployeeInfo[5]);
	        	$('#cleave-phone').val(getEmployeeInfo[14]);
	        	$('#me_birthDate').val(getEmployeeInfo[15]);
	        	$('#me_birthPlace').val(getEmployeeInfo[16]);
	        	$('#me_gender').val(getEmployeeInfo[17]);
	        	$('#me_citizenship').val(getEmployeeInfo[18]);
	        	$('#me_height').val(getEmployeeInfo[19]);
	        	$('#getMaritalStatus').val(getEmployeeInfo[20]);
	        	$('#getReligion').val(getEmployeeInfo[21]);
	        	$('#getBloodType').val(getEmployeeInfo[23]);
	        	$('#getSalutation').val(getEmployeeInfo[22]);
	        	$('#me_mecID').val(getEmployeeInfo[24]);
	        	$('#P_AddressBlkSt').val(getEmployeeInfo[6]);
	        	$('#P_AddressBrgy').val(getEmployeeInfo[7]);
	        	if(getEmployeeInfo[8] === "*" && getEmployeeInfo[9] === "*"){
	        		$('#getCityandProvincePermanent').val("Select Your City & Province");
	        	}else{
	        		$('#getCityandProvincePermanent').val(getEmployeeInfo[8]+', '+getEmployeeInfo[9]);
	        	}
	        	
	        	if(getEmployeeInfo[20] === "Married" && getEmployeeInfo[17] === "Female"){
	        		x.style.display = "block";
	        		$('#MaidenName').val(getEmployeeInfo[4]);
	        	}else{
	        		x.style.display = "none";
					$('#MaidenName').val('');
	        	}

	        	$('#C_AddressBlkSt').val(getEmployeeInfo[10]);
	        	$('#C_AddressBrgy').val(getEmployeeInfo[11]);
	        	if(getEmployeeInfo[12] === "*" && getEmployeeInfo[13] === "*"){
	        		$('#getCityandProvincePresent').val("Select Your City & Province");
	        	}else{
	        		$('#getCityandProvincePresent').val(getEmployeeInfo[12]+', '+getEmployeeInfo[13]);
	        	}
	        	
	        	$('#me_emprID').html(getEmployeeInfo[25]);
	        	
                // $('#employmentdesignation').append(data);
                // $('[data-bs-toggle="tooltip"]').tooltip("hide");
                // ErrorTimer == 0;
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

	function employmentstatus(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentstatus", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	$('#employmentstatus').empty();
                $('#employmentstatus').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function employmentworkstatus(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentworkstatus", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	$('#employmentworkstatus').empty();
                $('#employmentworkstatus').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function employmentdesignation(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentdesignation", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	$('#employmentdesignation').empty();
                $('#employmentdesignation').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function employmentrate(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		var me_emprID 	= $('#me_emprID').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentrate", EmpID:EmpID, EmpAppID:EmpAppID, me_emprID:me_emprID },
	        success: function(data) {
	        	$('#employmentrate').empty();
                $('#employmentrate').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function employmenteducation(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmenteducation", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	$('#employmenteducation').empty();
                $('#employmenteducation').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}


	function employmentfamilytree(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentfamilytree", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	$('#employmentfamilytree').empty();
                $('#employmentfamilytree').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function employmentlicense(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentlicense", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	// alert(data);
	        	$('#employmentlicense').empty();
                $('#employmentlicense').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}


	function employmentworkexperience(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentworkexperience", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	$('#employmentworkexperience').empty();
                $('#employmentworkexperience').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function employmentorganization(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentorganization", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	// alert(data);
	        	$('#employmentorganization').empty();
                $('#employmentorganization').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function employmentdocument(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentdocument", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	// alert(data);
	        	$('#employmentdocument').empty();
                $('#employmentdocument').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}


	function employmentbenefits(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentbenefits", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	var getBenefitInfo 	= data.split("*+*+*");
	        	$('#eben_tin').val(getBenefitInfo[0]);
	        	$('#eben_sss').val(getBenefitInfo[3]);
	        	$('#eben_pagibig').val(getBenefitInfo[2]);
	        	$('#eben_health').val(getBenefitInfo[1]);
	        }
	    });

	}

	$('#getMaritalStatus').change(function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{
			var mcs_id 		= $(this).children(":selected").attr("id");
			var me_gender 	= $('#me_gender').val();
			var x = document.getElementById("maindenameDiv");
			if(mcs_id == 3 && me_gender === "Female"){
				x.style.display = "block";
			}else{
				x.style.display = "none";
				$('#MaidenName').val('');
			}
		}

	});

	$('#me_gender').change(function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{
			var mcs_id 		= $(this).children(":selected").attr("id");
			var me_gender 	= $('#me_gender').val();
			var x = document.getElementById("maindenameDiv");
			if(mcs_id == 3 && me_gender === "Female"){
				x.style.display = "block";
			}else{
				x.style.display = "none";
				$('#MaidenName').val('');
			}
		}

	});

	//  ----------- employment personal details ---------------

	$('#masterfileEmployeeSave').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			if(EmpParticular === "Active" || EmpParticular === "Transferred"){

				var getSalutation 	= $('#getSalutation').children(":selected").attr("id");
				var FName 			= $('#FName').val();
				var MName 			= $('#MName').val();
				var LName 			= $('#LName').val();

				var me_gender 		= $('#me_gender').val();
				var me_height 		= $('#me_height').val();
				var me_mobileNumber = $('#cleave-phone').val();
				var me_birthDate 	= $('#me_birthDate').val();
				var me_birthPlace 	= $('#me_birthPlace').val();
				var CallSign 		= $('#CallSign').val();
				var me_citizenship 	= $('#me_citizenship').val();
				var getReligion 	= $('#getReligion').children(":selected").attr("id");
				var getCiviStatus 	= $('#getMaritalStatus').children(":selected").attr("id");
				var MaidenName 		= $('#MaidenName').val();
				var getBloodType 	= $('#getBloodType').children(":selected").attr("id");
				// var getEmpCategory 	= $('#getEmploymentCategory').children(":selected").attr("id");

				var C_AddressBlkSt 	= $('#C_AddressBlkSt').val();
				var C_AddressBrgy 	= $('#C_AddressBrgy').val();
				var getCPPresent 	= $('#getCityandProvincePresent').val();
				var P_AddressBlkSt 	= $('#P_AddressBlkSt').val();
				var P_AddressBrgy 	= $('#P_AddressBrgy').val();
				var getCPPermanent 	= $('#getCityandProvincePermanent').val();
				

				if(getSalutation == null || getSalutation == 0 
					|| FName === "" || LName === "" 
						|| me_gender == null || me_gender == 0 
							|| me_height === "" || me_mobileNumber === "" || me_birthDate === "" 
								|| me_birthPlace === "" || CallSign === "" || me_citizenship === "" 
									|| getReligion == null	|| getReligion == 0 
										|| getCiviStatus == null || getCiviStatus == 0 
											|| C_AddressBlkSt === "" || C_AddressBrgy === "" 
												|| P_AddressBlkSt === "" || P_AddressBrgy === "" 
													|| getCPPresent === "" || getCPPresent == null || getCPPresent == 0 
														|| getCPPermanent === "" || getCPPermanent == null || getCPPermanent == 0){


						$('#idErrorMessage').html('Data-Relation : Please Complete the Details!');
						$('#idErrorModal').modal('show');
						ErrorTimer = 0;

				}else if($('#getMaritalStatus').val() === "Married" && me_gender === "Female" && MaidenName === ""){

					// if(MaidenName === ""){

						$('#idErrorMessage').html('Data-Relation : Maiden Name must not Empty!');
						$('#idErrorModal').modal('show');
						ErrorTimer = 0;

					// }
					

				}else{


					$('#masterfileEmployeeSaveConfirmation').modal('show');

				}

			}else{

				$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}
			
		}

	});

	$('#masterfileEmployeeSaveConfirmationEvent').on('click',function(){

		var EmpID 				= $('#EmpID').html();
		var EmpAppID 			= $('#EmpAppID').html();
		var me_salutation 		= $('#getSalutation').children(":selected").attr("id");
		var FName 				= $('#FName').val();
		var MName 				= $('#MName').val();
		var LName 				= $('#LName').val();

		var me_gender 			= $('#me_gender').val();
		var me_height 			= $('#me_height').val();
		var me_mobileNumber 	= $('#cleave-phone').val();
		// var me_birthDate 		= $('#me_birthDate').val();
		var pdTempStart 		= new Date($('#me_birthDate').val());
		var getmonthStart 		= pdTempStart.getMonth() + 1;
		var me_birthDate 		= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var me_birthPlace 		= $('#me_birthPlace').val();
		var CallSign 			= $('#CallSign').val();
		var me_citizenship 		= $('#me_citizenship').val();
		var me_mregID 			= $('#getReligion').children(":selected").attr("id");
		var me_mcsID 			= $('#getMaritalStatus').children(":selected").attr("id");
		var MaidenName 			= $('#MaidenName').val();
		var me_mbtypeID 		= $('#getBloodType').children(":selected").attr("id");
		// var me_mecID 		= $('#getEmploymentCategory').children(":selected").attr("id");

		var C_AddressBlkSt 		= $('#C_AddressBlkSt').val();
		var C_AddressBrgy 		= $('#C_AddressBrgy').val();
		var getCPPresent 		= $('#getCityandProvincePresent').val();
		var getCPPresentT 		= getCPPresent.split(", ");
		var C_AddressCityTown 	= getCPPresentT[0];
		var C_AddressProvince 	= getCPPresentT[1];

		var P_AddressBlkSt 		= $('#P_AddressBlkSt').val();
		var P_AddressBrgy 		= $('#P_AddressBrgy').val();
		var getCPPermanent 		= $('#getCityandProvincePermanent').val();
		var getCPPermanentT 	= getCPPermanent.split(", ");
		var P_AddressCityTown 	= getCPPermanentT[0];
		var P_AddressProvince 	= getCPPermanentT[1];

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"masterfileEmployeeSaveConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, 
	        		me_salutation:me_salutation, FName:FName, MName:MName, LName:LName, 
	        		me_gender:me_gender, me_height:me_height, me_mobileNumber:me_mobileNumber, 
	        		me_birthDate:me_birthDate, me_birthPlace:me_birthPlace, CallSign:CallSign, 
	        		me_citizenship:me_citizenship, me_mregID:me_mregID, me_mcsID:me_mcsID, 
	        		MaidenName:MaidenName, me_mbtypeID:me_mbtypeID, 
	        		C_AddressBlkSt:C_AddressBlkSt, C_AddressBrgy:C_AddressBrgy, 
	        		C_AddressCityTown:C_AddressCityTown, C_AddressProvince:C_AddressProvince, 
	        		P_AddressBlkSt:P_AddressBlkSt, P_AddressBrgy:P_AddressBrgy, 
	        		P_AddressCityTown:P_AddressCityTown, P_AddressProvince:P_AddressProvince, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
        		$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
	        	$('#masterfileEmployeeSaveConfirmation').modal('hide');

	        }
	    });

	});


	//  ----------- employment government number ---------------

	$('#employmentbenefitsSave').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			// if(EmpParticular === "Active" || EmpParticular === "Transferred"){

				var eben_tin 		= $('#eben_tin').val();
				var eben_sss 		= $('#eben_sss').val();
				var eben_pagibig 	= $('#eben_pagibig').val();
				var eben_health 	= $('#eben_health').val();

				if(eben_tin === "" || eben_sss === "" || eben_pagibig === "" || eben_health === ""){

					$('#idErrorMessage').html('Data-Relation : Please Complete the Details!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

				}else{

					$('#employmentbenefitsSaveConfirmation').modal('show');

				}

			// }else{

			// 	$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
			// 	$('#idErrorModal').modal('show');
			// 	ErrorTimer = 0;

			// }
			
		}

	});

	$('#employmentbenefitsSaveConfirmationEvent').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var eben_tin 		= $('#eben_tin').val();
		var eben_sss 		= $('#eben_sss').val();
		var eben_pagibig 	= $('#eben_pagibig').val();
		var eben_health 	= $('#eben_health').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentbenefitsSaveConfirmationEvent", EmpID:EmpID, 
	        		EmpAppID:EmpAppID, eben_tin:eben_tin, eben_sss:eben_sss, 
	        		eben_pagibig:eben_pagibig, eben_health:eben_health, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
        		$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
	        	$('#employmentbenefitsSaveConfirmation').modal('hide');

	        }
	    });


	});

	//  ----------- employment status ---------------

	function masterfile_employmentstatus(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"masterfile_employmentstatus" },
	        success: function(data) {
	        	$('#emps_mesID').empty();
                $('#emps_mesID').append(data);
	        }
	    });

	}

	$('#btnNewEmploymentStatus').on('click',function(){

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

				$('#emps_id').html('0');
				$('#emps_particular').val('');
				// $('#emps_periodDate').val(datetoday);
				$('#modalNewEmploymentStatusTitle').html("New Employment Status");
				$('#emps_appID').val(EmpAppID);
				document.getElementById("emps_mesID").disabled = false;
				$('#modalNewEmploymentStatus').modal('show');

			}else{

				$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}
			
		}

	});

	$('#modalNewEmploymentStatusSave').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var emps_id 		= $('#emps_id').html();
		var emps_appID 		= $('#emps_appID').val();
		var emps_periodDate = $('#emps_periodDate').val();
		var emps_mesID 		= $('#emps_mesID').children(":selected").attr("id");
		var emps_mesName 	= $('#emps_mesID').val();
		var emps_particular = $('#emps_particular').val();

		if(emps_periodDate === "" || emps_mesID == null || emps_mesID == 0 || emps_particular === ""){

			$('#idErrorMessage').html('Data-Relation : Please complete the Required Information!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalNewEmploymentStatusConfirmationTitle').html(emps_mesName+' is Ready');
			$('#modalNewEmploymentStatusConfirmation').modal('show');

		}

	});

	$('#modalNewEmploymentStatusConfirmationEvent').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var emps_id 		= $('#emps_id').html();
		var emps_appID 		= $('#emps_appID').val();
		var emps_mesID 		= $('#emps_mesID').children(":selected").attr("id");
		var emps_particular = $('#emps_particular').val();
		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var emps_periodDate = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		if(emps_periodDate === "" || emps_mesID == null || emps_mesID == 0 || emps_particular === ""){

			$('#idErrorMessage').html('Data-Relation : Please complete the Required Information!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_information.php',
		        data:{ 	master_key:"modalNewEmploymentStatusConfirmationEvent", EmpID:EmpID, 
		        		EmpAppID:EmpAppID, emps_id:emps_id, emps_appID:emps_appID, 
		        		emps_periodDate:emps_periodDate, emps_mesID:emps_mesID, 
		        		emps_particular:emps_particular, },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	$('#modalNewEmploymentStatusConfirmation').modal('hide');
		        	if(data === "success"){

		        		$('#dataloadingTitle').html('Successfully Transmitted');
						$('#dataloading').modal('show');
						ErrorTimer = 0;
						$('#modalNewEmploymentStatus').modal('hide');
						employmentstatus();

		        	}else if(data === "duplicate"){

		        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
						$('#idErrorModal').modal('show');
						ErrorTimer = 0;

		        	}else if(data === "altered"){

		        		$('#dataloadingTitle').html('Successfully Altered');
						$('#dataloading').modal('show');
						ErrorTimer = 0;
						$('#modalNewEmploymentStatus').modal('hide');
						employmentstatus();

		        	}

		        }
		    });

		}

	});

	$('#employmentstatus').on('click','a',function(){

	    var idEmploymentStatus 	= $(this).attr('id');
	    var idEmpStatus 		= idEmploymentStatus.split("*+*+*");
	    var idEmpsKey 			= idEmpStatus[0];
	    var idEmpsID			= idEmpStatus[1];
	    var idEmpsParticular 	= idEmpStatus[2];
	    var idEmpsPeriodDate	= idEmpStatus[3];
	    var idEmpAppID			= idEmpStatus[4];
	    var edit_periodDate		= idEmpStatus[5];
	    var mes_particular		= idEmpStatus[6];
	    var emps_particular		= idEmpStatus[7];
	    
	    if(idEmpsKey === "remove"){

	    	$('#modalNewEmploymentStatusConfirmationRemoveID').html(idEmpsID);
		    $('#modalNewEmploymentStatusConfirmationRemoveTitle').html(idEmpsParticular+'<br/>'
		    						+idEmpsPeriodDate+',<br>deletion is ready');
		    $('#modalNewEmploymentStatusConfirmationRemove').modal('show');

	    }else if(idEmpsKey === "edit"){

	    	var config_category = $('#config_category').html();

	    	$('#emps_id').html(idEmpsID);
	    	$('#emps_appID').val(idEmpAppID);
	    	$('#ta_periodStart').val(edit_periodDate);
	    	$('#emps_mesID').val(mes_particular);
	    	$('#emps_particular').val(emps_particular);
	    	$('#modalNewEmploymentStatusTitle').html("Alteration Employment Status #"+idEmpsID);
	    	if(config_category === "superadministrator"){
	    		document.getElementById("emps_mesID").disabled = false;
	    	}else{
	    		document.getElementById("emps_mesID").disabled = true;
	    	}
	    	
	    	$('#modalNewEmploymentStatus').modal('show');

	    }else if(idEmpsKey === "setdefault"){

	    	$('#idEmploymentStatusSetDefaultID').html(idEmpsID);
	    	$('#idEmploymentStatusSetDefault').modal('show');

	    }
	    
	});

	$('#idEmploymentStatusSetDefaultEvent').on('click',function(){

		var EmpID 		= $('#EmpID').html();
		var me_empsID 	= $('#idEmploymentStatusSetDefaultID').html();
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"idEmploymentStatusSetDefaultEvent", me_empsID:me_empsID, EmpID:EmpID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
				$('#idEmploymentStatusSetDefault').modal('hide');
				employmentstatus();

	        }
	    });

	});



	$('#modalNewEmploymentStatusConfirmationRemoveEvent').on('click',function(){

		var idEmpsID = $('#modalNewEmploymentStatusConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"modalNewEmploymentStatusConfirmationRemoveEvent", idEmpsID:idEmpsID },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#modalNewEmploymentStatusConfirmationRemove').modal('hide');
		        employmentstatus();
	        }
	    });

	});


	//  ----------- Employment Work Status ---------------

	$('#getEmploymentCategory').change(function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpCategory 	= $(this).val();

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_information.php',
		        data:{ 	master_key:"masterfile_employmenttype", EmpCategory:EmpCategory },
		        success: function(data) {
		        	$('#empws_metID').empty();
	                $('#empws_metID').append(data);
		        }
		    });
		}

	});

	function masterfile_employmenttype(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"masterfile_employmenttype", EmpCategory:"Inhouse" },
	        success: function(data) {
	        	$('#empws_metID').empty();
                $('#empws_metID').append(data);
	        }
	    });

	}

	$('#btnNewWorkStatus').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;
			// $('#idSearchEmployee').focus();

		}else{

			if(EmpParticular === "Active" || EmpParticular === "Transferred" || EmpParticular === "Retired"){

				$('#empws_id').html('0');
				$('#empws_particular').val('');
				$('#empws_periodStart').val(datetodayformat);
				$('#empws_periodEnd').val(datetodayformat);
				$('#modalEmpWorkStatusTitle').html("New Employment Work Status");
				$('#emps_appID').val(EmpAppID);
				$('#getEmploymentCategory').val('Inhouse');
				$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_employment_information.php',
			        data:{ 	master_key:"masterfile_employmenttype", EmpCategory:"Inhouse" },
			        success: function(data) {
			        	$('#empws_metID').empty();
		                $('#empws_metID').append(data);
			        }
			    });
				document.getElementById("empws_metID").disabled = false;
				document.getElementById("getEmploymentCategory").disabled = false;
				$('#modalEmpWorkStatus').modal('show');

			}else{

				$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}
			
		}

	});

	$('#modalEmpWorkStatusSave').on('click',function(){

		var EmpID 				= $('#EmpID').html();
		var EmpAppID 			= $('#EmpAppID').html();
		var empws_id 			= $('#empws_id').html();
		var pdTempStart 		= new Date($('#empws_periodStart').val());
		var getmonthStart 		= pdTempStart.getMonth() + 1;
		var empws_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnd 			= new Date($('#empws_periodEnd').val());
		var getmonthEnd 		= pdTempEnd.getMonth() + 1;
		var empws_periodEnd 	= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		var empws_metID 		= $('#empws_metID').children(":selected").attr("id");
		var empws_particular 	= $('#empws_particular').val();

		var x = document.getElementById("empws_periodStart");

		if(empws_periodStart === "" 
				|| empws_periodEnd === ""  
					|| empws_metID == null 
						|| empws_metID == 0 
							|| empws_particular === ""){

			$('#idErrorMessage').html('Data-Relation : Please complete the Required Information!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			var x = document.getElementById("empws_periodStart");
			$('#modalEmpWorkStatusConfirmationTitle').html('Work Status is Ready');
			$('#modalEmpWorkStatusConfirmation').modal('show');

		}

	});

	$('#modalEmpWorkStatusConfirmationEvent').on('click',function(){

		var EmpID 				= $('#EmpID').html();
		var EmpAppID 			= $('#EmpAppID').html();
		var empws_id 			= $('#empws_id').html();
		var pdTempStart 		= new Date($('#empws_periodStart').val());
		var getmonthStart 		= pdTempStart.getMonth() + 1;
		var empws_periodStart 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnd 			= new Date($('#empws_periodEnd').val());
		var getmonthEnd 		= pdTempEnd.getMonth() + 1;
		var empws_periodEnd 	= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		var empws_metID 		= $('#empws_metID').children(":selected").attr("id");
		var empws_mecID 		= $('#getEmploymentCategory').children(":selected").attr("id");
		var empws_particular 	= $('#empws_particular').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"modalEmpWorkStatusConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, 
	        		empws_id:empws_id, empws_periodStart:empws_periodStart, 
	        		empws_periodEnd:empws_periodEnd, empws_metID:empws_metID, empws_mecID:empws_mecID, 
	        		empws_particular:empws_particular, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalEmpWorkStatusConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#modalEmpWorkStatus').modal('hide');
					ErrorTimer = 0;
					employmentworkstatus();
					masterfile_employmenttype();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modalEmpWorkStatus').modal('hide');
					ErrorTimer = 0;
					employmentworkstatus();
					masterfile_employmenttype();

	        	}

	        }
	    });

	});

	$('#modalEmpWorkStatusClose').on('click',function(){

		masterfile_employmenttype();

	});


	$('#employmentworkstatus').on('click','a',function(){

	    var idEmpWorkStatus 	= $(this).attr('id');
	    var idEmpStatus 		= idEmpWorkStatus.split("*+*+*");
	    var idEmpsKey 			= idEmpStatus[0];
	    var idEmpsID			= idEmpStatus[1];
	    var TempperiodStart 	= idEmpStatus[2];
	    var TempperiodEnd		= idEmpStatus[3];
	    var Tempmec_particular	= idEmpStatus[4];
	    var Tempmet_particular 	= idEmpStatus[5];
	    var empws_particular	= idEmpStatus[6];
	    var empws_metID			= idEmpStatus[7];
	    var config_category 	= $('#config_category').html();

	    if(idEmpsKey === "remove"){

	    	$('#modalEmpWorkStatusConfirmationRemoveID').html(idEmpsID);
		    $('#modalEmpWorkStatusConfirmationRemoveTitle').html(Tempmec_particular+' • '+Tempmet_particular+', '
		    						+TempperiodStart+',<br>deletion is ready');
		    $('#modalEmpWorkStatusConfirmationRemove').modal('show');

	    }else if(idEmpsKey === "edit"){

	    	$('#empws_id').html(idEmpsID);
	    	$('#empws_periodStart').val(TempperiodStart);
	    	$('#empws_periodEnd').val(TempperiodEnd);
	    	$('#getEmploymentCategory').val(Tempmec_particular);
	    	$('#empws_metID').val(Tempmet_particular);
	    	$('#empws_particular').val(empws_particular);
	    	$('#modalEmpWorkStatusTitle').html("Alteration Employment Work Status #"+idEmpsID);

			if(config_category === "superadministrator" || config_category === "hrmanager"){
	    		document.getElementById("getEmploymentCategory").disabled = false;
	    		document.getElementById("empws_metID").disabled = false;
	    	}else{
	    		document.getElementById("getEmploymentCategory").disabled = true;
	    		document.getElementById("empws_metID").disabled = true;
	    	}
	    	
	    	$('#modalEmpWorkStatus').modal('show');

	    }else if(idEmpsKey === "setdefault"){

	    	$('#idWorkStatusSetDefaultID').html(idEmpsID);
	    	$('#idWorkStatusSetDefault').modal('show');

	    }else if(idEmpsKey === "printevaluation"){
	    	
	    	$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_information.php',
		        data:{ 	master_key:"employmentprintevaluation", idEmpsID:idEmpsID, TempperiodStart:TempperiodStart, TempperiodEnd:TempperiodEnd, },
		        success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printemployeProbitionaryEvaluation.php", "_blank");
				}

			});

	    }else if(idEmpsKey === "print"){

	    	// alert(idEmpsID+' '+Tempmet_particular+' '+empws_particular+' '+empws_metID);
	    	if(Tempmet_particular === "Regular" || empws_metID == 4){

	    		$.ajax({
		        	type: 	'POST',
			        url: 	'../assets/hris.php/core_employment_information.php',
			        data:{ 	master_key:"employmentworkstatusprint", idEmpsID:idEmpsID, Tempmet_particular:Tempmet_particular, 
			        		empws_metID:empws_metID, },
			        success: function(data){
						// alert(data);
						// console.log(data);
						window.open( "../reports/printemploymentcontract_regular.php", "_blank");
					}

				});

			}else if(empws_metID == 6){

	    		$.ajax({
		        	type: 	'POST',
			        url: 	'../assets/hris.php/core_employment_information.php',
			        data:{ 	master_key:"employmentworkstatusprint", idEmpsID:idEmpsID, Tempmet_particular:Tempmet_particular, 
			        		empws_metID:empws_metID, },
			        success: function(data){
						// alert(data);
						// console.log(data);
						window.open( "../reports/printemploymentcontract_projectbase.php", "_blank");
					}

				});

			}else if(empws_metID == 7){

	    		$.ajax({
		        	type: 	'POST',
			        url: 	'../assets/hris.php/core_employment_information.php',
			        data:{ 	master_key:"employmentworkstatusprint", idEmpsID:idEmpsID, Tempmet_particular:Tempmet_particular, 
			        		empws_metID:empws_metID, },
			        success: function(data){
						// alert(data);
						// console.log(data);
						window.open( "../reports/printemploymentcontract_workingstudent.php", "_blank");
					}

				});

	    	}else{

	    		$.ajax({
		        	type: 	'POST',
			        url: 	'../assets/hris.php/core_employment_information.php',
			        data:{ 	master_key:"employmentworkstatusprint", idEmpsID:idEmpsID, Tempmet_particular:Tempmet_particular, 
			        		empws_metID:empws_metID, },
			        success: function(data){
						// alert(data);
						// console.log(data);
						window.open( "../reports/printemploymentcontract_probationary.php", "_blank");
					}

				});

	    	}
		    	

	    }

	});

	$('#empws_periodStart').change(function(){

   		var ta_periodStart 		= $(this).val();
   		const dateStart 		= new Date(ta_periodStart);
   		const datetoday 		= new Date();
   		var getDateStart 		= dateStart.getFullYear()+'-'+dateStart.getMonth()+'-'+dateStart.getDate();
   		var getDateToday 		= datetoday.getFullYear()+'-'+datetoday.getMonth()+'-'+datetoday.getDate();
   		const dateStartF 		= new Date(getDateStart);
   		const dateTodayF 		= new Date(getDateToday);
   		$('#empws_periodEnd').val(ta_periodStart);

   	});

   	$('#empws_periodEnd').change(function(){

   		var ta_periodStart 		= $('#empws_periodStart').val();
   		var ta_periodEnd 		= $('#empws_periodEnd').val();
   		var date1 				= new Date(ta_periodEnd);
    	var date2 				= new Date(ta_periodStart);

    	if(ta_periodStart === ""){

    		$('#empws_periodEnd').val('');
    		ErrorTimer = 0;
   			$('#idErrorMessage').html("Data-Relation : Please select Starting Date!");
			$('#idErrorModal').modal('show');

    	}else if(date2 > date1){
   			
   			$('#empws_periodEnd').val(ta_periodStart);
   			ErrorTimer = 0;
   			$('#idErrorMessage').html("Data-Relation : Sorry Date is Invalid, Please select Another Date!");
			$('#idErrorModal').modal('show');

   		}else{

   			$('#empws_periodEnd').val(ta_periodEnd);

   		}

   		
   	});


	$('#idWorkStatusSetDefaultEvent').on('click',function(){

		var EmpID 		= $('#EmpID').html();
		var empws_id 	= $('#idWorkStatusSetDefaultID').html();
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"idWorkStatusSetDefaultEvent", empws_id:empws_id, EmpID:EmpID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
				$('#idWorkStatusSetDefault').modal('hide');
				employmentworkstatus();

	        }
	    });

	});


	$('#modalEmpWorkStatusConfirmationRemoveEvent').on('click',function(){

		var empws_id = $('#modalEmpWorkStatusConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"modalEmpWorkStatusConfirmationRemoveEvent", empws_id:empws_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#modalEmpWorkStatusConfirmationRemove').modal('hide');
		        employmentworkstatus();
	        }
	    });

	});

	//  ----------- employment Designation ---------------

	function masterfile_department(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"masterfile_department" },
	        success: function(data) {
	        	$('#empd_mdepID').empty();
                $('#empd_mdepID').append(data);
	        }
	    });

	}

	$('#modalemploymentdesignationSave').on('click',function(){

		var EmpID 				= $('#EmpID').html();
		var EmpAppID 			= $('#EmpAppID').html();
		var empd_id 			= $('#empd_id').html();
		var empd_branchID 		= $('#empd_branchID').html();
		var empd_mposID 		= $('#empd_mposID').html();
		var empd_mdepID 		= $('#empd_mdepID').children(":selected").attr("id");
		var empd_reportedTo 	= $('#empd_reportedTo').html();
		var empd_reportedTo2 	= $('#empd_reportedTo2').html();
		
		if(empd_id == 0
				|| empd_branchID == 0 
					|| empd_mposID == 0 
						|| empd_mdepID == 0 || empd_mdepID == null
							|| empd_reportedTo == 0){ 

			$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else if(empd_reportedTo === empd_reportedTo2){ 

			$('#idErrorMessage').html('Data-Relation : Reported To must not the same!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else if(empd_reportedTo === EmpID || EmpID === empd_reportedTo2){ 

			$('#idErrorMessage').html('Data-Relation : Employee & Reported To must not the same!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalemploymentdesignationConfirmationTitle').html("Designation Alteration is Ready");
			$('#modalemploymentdesignationConfirmation').modal('show');

		}

	});

	$('#modalemploymentdesignationConfirmationEvent').on('click',function(){

		var EmpID 				= $('#EmpID').html();
		var EmpAppID 			= $('#EmpAppID').html();
		var empd_id 			= $('#empd_id').html();
		var empd_branchID 		= $('#empd_branchID').html();
		var empd_mposID 		= $('#empd_mposID').html();
		var empd_mdepID 		= $('#empd_mdepID').children(":selected").attr("id");
		var empd_reportedTo 	= $('#empd_reportedTo').html();
		var empd_reportedTo2 	= $('#empd_reportedTo2').html();
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"modalemploymentdesignationConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, 
	        		empd_id:empd_id, empd_branchID:empd_branchID, empd_mposID:empd_mposID, 
	        		empd_mdepID:empd_mdepID, empd_reportedTo:empd_reportedTo, 
	        		empd_reportedTo2:empd_reportedTo2, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalemploymentdesignationConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modalemploymentdesignation').modal('hide');
					employmentdesignation();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modalemploymentdesignation').modal('hide');
					employmentdesignation();

	        	}

	        }
	    });

	});

	$('#employmentdesignation').on('click','a',function(){

	    var idEmpDesignation 		= $(this).attr('id');
	    var idEmpDesignationD 		= idEmpDesignation.split("*+*+*");
	    var idEmpsKey 				= idEmpDesignationD[0];
	    var empd_id					= idEmpDesignationD[1];
	    var empd_appID 				= idEmpDesignationD[2];
	    var editEffectiveDate		= idEmpDesignationD[3];
	    var companyName				= idEmpDesignationD[4];
	    var companyBranch 			= idEmpDesignationD[5];
	    var editPositionID			= idEmpDesignationD[6];
	    var editPosition			= idEmpDesignationD[7];
	    var editDepartmentName 		= idEmpDesignationD[8];
	    var editReportedTo			= idEmpDesignationD[9];
	    var editReportedName		= idEmpDesignationD[10];
	    var editReportedTo2 		= idEmpDesignationD[11];
	    var editReportedName2		= idEmpDesignationD[12];
	    // var editDepartmentType	= idEmpDesignationD[13];
	    var empd_branchID			= idEmpDesignationD[13];
	    var idSearchCompanyBranch	= idEmpDesignationD[14];
	    var empd_companyID			= idEmpDesignationD[15];
	    var idUserPrivilege			= idEmpDesignationD[16];
	    var empd_empraID			= idEmpDesignationD[17];
	    var employeeID				= idEmpDesignationD[18];
	    // $('#idUserPrivilege').html(editDepartmentType);
	    // empd_mdepID();
	    // alert(idEmpDesignation);

	    if(idEmpsKey === "edit"){

	    	$('#empd_id').html(empd_id);
	    	$('#empd_appID').html(empd_appID);
	    	$('#empd_appIDTemp').val(empd_appID);
	    	$('#empd_effectiveDate').val(editEffectiveDate);
	    	$('#empd_companyID').val(companyName);
	    	$('#empd_mposID').html(editPositionID);
	    	
	    	$('#idSearchHiredPosition').val(editPosition);
	    	$('#empd_mdepID').val(editDepartmentName);
	    	$('#empd_reportedTo').html(editReportedTo);
	    	$('#idSearchreportedTo').val(editReportedName);
	    	$('#empd_reportedTo2').html(editReportedTo2);
	    	$('#idSearchreportedTo2').val(editReportedName2);

	    	$('#empd_branchID').html(empd_branchID);
	    	$('#empd_companyID').html(empd_companyID);
	    	$('#idSearchCompanyBranch').val(idSearchCompanyBranch);

	    	$('#idUserPrivilege').html(idUserPrivilege);

	    	$('#modalemploymentdesignationTitle').html("Alteration Designation #"+empd_id);
	    	$('#modalemploymentdesignation').modal('show');

	    }else if(idEmpsKey === "setdefault"){

	    	
	    	$('#idDesignationSetDefaultUserPrivilege').html(idUserPrivilege);
	    	$('#idDesignationSetDefaultID').html(empd_id);
	    	$('#idDesignationSetDefault').modal('show');

	    }else if(idEmpsKey === "remove"){

	    	$('#modalemploymentdesignationConfirmationRemoveID').html(empd_id);
	    	$('#modalemploymentdesignationConfirmationRemoveEmpID').html(employeeID);
	    	$('#modalemploymentdesignationConfirmationRemoveEmpraID').html(empd_empraID);
		    $('#modalemploymentdesignationConfirmationRemoveTitle').html('#'+empd_id+', deletion is ready');
		    $('#modalemploymentdesignationConfirmationRemove').modal('show');

	    }

	});

	$('#idDesignationSetDefaultEvent').on('click',function(){

		var EmpID 	= $('#EmpID').html();
		var empd_id = $('#idDesignationSetDefaultID').html();
		var Econfig = $('#idDesignationSetDefaultUserPrivilege').html();
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"idDesignationSetDefaultEvent", empd_id:empd_id, EmpID:EmpID, Econfig:Econfig },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
				$('#idDesignationSetDefault').modal('hide');
				employmentdesignation();

	        }
	    });

	});

	$('#modalemploymentdesignationConfirmationRemoveEvent').on('click', function() {
		
		$('#dataloading').modal('show');
		$('#dataloadingTitle').html("Please Wait!");
		var empd_id 		= $('#modalemploymentdesignationConfirmationRemoveID').html();
		var employeeID		= $('#modalemploymentdesignationConfirmationRemoveEmpID').html();
		var empd_empraID 	= $('#modalemploymentdesignationConfirmationRemoveEmpraID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentdesignationRemove", empd_id:empd_id, empd_empraID:empd_empraID, employeeID:employeeID},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dataloadingTitle').html(data);
	        	$('#modalemploymentdesignationConfirmationRemove').modal('hide');
	        	employmentdesignation();
				ErrorTimer = 0;
	        }
	    });
		
	});

	function getCompanyBranch(){
		
		var idSearchCompanyBranch = $('#idSearchCompanyBranch').val();
		var x = document.getElementById("getCompanyBranchDiv");

		if(idSearchCompanyBranch === ""){

			$('#getCompanyBranch').empty();
			x.style.display = "none";
			$('#empd_branchID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_information.php',
		        data:{ 	master_key:"getCompanyBranch", idSearchCompanyBranch:idSearchCompanyBranch},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getCompanyBranch').empty();
						x.style.display = "none";
						$('#empd_branchID').html('0');
					}else{
						x.style.display = "block";
						$('#getCompanyBranch').empty();
	                	$('#getCompanyBranch').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchCompanyBranch').on('input', function() {

		getCompanyBranch();

	});


	$('#getCompanyBranch').on('click','a',function(){

	    var idCompBranch 	= $(this).attr('id');
	    var idBranchName 	= idCompBranch.split("*+*+*");
	    var idKey 			= idBranchName[0];
	    var idEmpID 		= idBranchName[1];
	    var idEmpName 		= idBranchName[2];
	    $('#idSearchCompanyBranch').val(idEmpName);
	    $('#empd_branchID').html(idEmpID);
	    var x = document.getElementById("getCompanyBranchDiv");
	    x.style.display = "none";
	   
	});




	//  ----------- Education Attainment ---------------

	$('#btnNewEducationAttainment').on('click',function(){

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

				$('#emped_id').html('0');
				$('#emped_schdID').html('0');
				$('#idSearchAttaintment').val('');
				$('#emped_name').val('');
				$('#emped_address').val('');
				$('#emped_achievement').val('');
				$('#emped_periodStart').val('');
				$('#emped_periodEnd').val('');
				$('#modalemploymenteducationTitle').html("New Education Attainment");
				$('#modalemploymenteducation').modal('show');

			}else{

				$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}
			
		}

	});

	$('#modalemploymenteducationSave').on('click',function(){

		var EmpID 				= $('#EmpID').html();
		var EmpAppID 			= $('#EmpAppID').html();
		var emped_id 			= $('#emped_id').html();
		var emped_schlIDval 	= $('#emped_schlID').val();
		var emped_schlID 		= $('#emped_schlID').children(":selected").attr("id");
		var idSearchAttaintment = $('#idSearchAttaintment').val();
		var emped_schdID 		= $('#emped_schdID').html();
		var emped_name 			= $('#emped_name').val();
		var emped_address 		= $('#emped_address').val();
		var emped_achievement 	= $('#emped_achievement').val();
		var emped_periodStart 	= $('#emped_periodStart').val();
		var emped_periodEnd 	= $('#emped_periodEnd').val();
		
		if(emped_schlID === "" || emped_schlID == null
				|| emped_schdID == 0 
					|| emped_name === ""
						|| emped_address === "" 
							|| emped_periodStart === ""
								|| emped_periodEnd === ""){ 

			$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalemploymenteducationConfirmationTitle').html(idSearchAttaintment+" is Ready");
			$('#modalemploymenteducationConfirmation').modal('show');

		}

	});

	$('#modalemploymenteducationConfirmationEvent').on('click',function(){

		var EmpID 				= $('#EmpID').html();
		var EmpAppID 			= $('#EmpAppID').html();
		var emped_id 			= $('#emped_id').html();
		var emped_schlID 		= $('#emped_schlID').children(":selected").attr("id");
		var emped_schdID 		= $('#emped_schdID').html();
		var emped_name 			= $('#emped_name').val();
		var emped_address 		= $('#emped_address').val();
		var emped_achievement 	= $('#emped_achievement').val();
		var emped_periodStart 	= $('#emped_periodStart').val();
		var emped_periodEnd 	= $('#emped_periodEnd').val();
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"modalemploymenteducationConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, 
	        		emped_id:emped_id, emped_schlID:emped_schlID, emped_schdID:emped_schdID, emped_name:emped_name, 
	        		emped_address:emped_address, emped_achievement:emped_achievement, 
	        		emped_periodStart:emped_periodStart, emped_periodEnd:emped_periodEnd, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalemploymenteducationConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modalemploymenteducation').modal('hide');
					employmenteducation();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modalemploymenteducation').modal('hide');
					employmenteducation();

	        	}

	        }
	    });

	});

	$('#employmenteducation').on('click','a',function(){

	    var idEmpLicenseTemp 	= $(this).attr('id');
	    var idEmpLicense 		= idEmpLicenseTemp.split("*+*+*");
	    var idEmpsKey 			= idEmpLicense[0];
	    var emped_id			= idEmpLicense[1];

	    if(idEmpsKey === "remove"){

	    	$('#modalemploymenteducationConfirmationRemoveID').html(emped_id);
		    $('#modalemploymenteducationConfirmationRemoveTitle').html('#'+emped_id+', deletion is ready');
		    $('#modalemploymenteducationConfirmationRemove').modal('show');

	    }else if(idEmpsKey === "edit"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_information.php',
		        data:{ 	master_key:"employmenteducationEdit", emped_id:emped_id, },
		        success: function(data) {
		        	// alert(data);
			        // console.log(data);
			        var idEducation = data.split("*+*+*");
			        $('#emped_id').html(idEducation[0]);
			        $('#emped_schlID').val(idEducation[9]);
			        $('#emped_schdID').html(idEducation[3]);
			        $('#idSearchAttaintment').val(idEducation[10]);
			        $('#emped_name').val(idEducation[4]);
			        $('#emped_address').val(idEducation[5]);
			        $('#emped_achievement').val(idEducation[6]);
			        $('#emped_periodStart').val(idEducation[7]);
			        $('#emped_periodEnd').val(idEducation[8]);

			        // document.getElementById("apptl_aremarkID").disabled = true;
		        }
		    });
	    	// $('#empr_id').html(idempr_id);
			$('#modalemploymenteducationTitle').html("Alter Education Attainment ("+emped_id+")");
			$('#modalemploymenteducation').modal('show');

	    }
	    
	});


	$('#modalemploymenteducationConfirmationRemoveEvent').on('click', function() {
		
		var emped_id = $('#modalemploymenteducationConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmenteducationRemove", emped_id:emped_id  },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
	        	$('#modalemploymenteducationConfirmationRemove').modal('hide');
	        	employmenteducation();
	        }
	    });
		
	});



	//  ----------- employment Family Tree ---------------

	function masterfile_familyrelation(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"masterfile_familyrelation" },
	        success: function(data) {
	        	$('#empft_mfrID').empty();
                $('#empft_mfrID').append(data);
	        }
	    });

	}

	$('#btnNewFamilyTree').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			if(EmpParticular === "Active" || EmpParticular === "Transferred"){

				$('#empft_id').html('0');
				$('#empft_Name').val('');
				$('#empft_dateBirth').val('');
				$('#empft_occupation').val('');
				$('#employmentfamilytreeTitle').html("New Family Member");
				$('#modalemploymentfamilytree').modal('show');

			}else{

				$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}
			
		}

	});

	$('#employmentfamilytreeSave').on('click',function(){

		var EmpID 				= $('#EmpID').html();
		var EmpAppID 			= $('#EmpAppID').html();
		var empft_id 			= $('#empft_id').html();
		var empft_mfrID 		= $('#empft_mfrID').children(":selected").attr("id");
		var empft_Name 			= $('#empft_Name').val();
		var empft_dateBirth 	= $('#empft_dateBirth').val();
		var empft_schlID 		= $('#empft_schlID').children(":selected").attr("id");
		var empft_occupation 	= $('#empft_occupation').val();
		
		if(empft_Name === "" 
				|| empft_occupation === "" 
					|| empft_mfrID == null
						|| empft_schlID == null){ 

			$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalemploymentfamilytreeConfirmationTitle').html(empft_Name + " is Ready");
			$('#modalemploymentfamilytreeConfirmation').modal('show');

		}

	});

	$('#modalemploymentfamilytreeConfirmationEvent').on('click',function(){

		var EmpID 				= $('#EmpID').html();
		var EmpAppID 			= $('#EmpAppID').html();
		var empft_id 			= $('#empft_id').html();
		var empft_mfrID 		= $('#empft_mfrID').children(":selected").attr("id");
		var empft_Name 			= $('#empft_Name').val();
		var empft_dateBirthTemp = $('#empft_dateBirth').val();
		var empft_schlID 		= $('#empft_schlID').children(":selected").attr("id");
		var empft_occupation 	= $('#empft_occupation').val();
		if(empft_dateBirthTemp === ""){
			var empft_dateBirth 	= "0000-00-00";
		}else{
			var pdTempStart 		= new Date($('#empft_dateBirth').val());
			var getmonthStart 		= pdTempStart.getMonth() + 1;
			var empft_dateBirth 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		}
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"modalemploymentfamilytreeConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, 
	        		empft_id:empft_id, empft_mfrID:empft_mfrID, empft_Name:empft_Name, 
	        		empft_dateBirth:empft_dateBirth, empft_schlID:empft_schlID, 
	        		empft_occupation:empft_occupation, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalemploymentfamilytreeConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modalemploymentfamilytree').modal('hide');
					employmentfamilytree();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modalemploymentfamilytree').modal('hide');
					employmentfamilytree();

	        	}

	        }
	    });

	});

	$('#employmentfamilytree').on('click','a',function(){

	    var idFamilyTreeTemp 	= $(this).attr('id');
	    var idFamilyTree 		= idFamilyTreeTemp.split("*+*+*");
	    var idEmpsKey 			= idFamilyTree[0];
	    var empft_id			= idFamilyTree[1];

	    // alert(idFamilyTreeTemp);

	    if(idEmpsKey === "remove"){

	    	$('#modalemploymentfamilytreeConfirmationRemoveID').html(empft_id);
		    $('#modalemploymentfamilytreeConfirmationRemoveTitle').html('#'+empft_id+', deletion is ready');
		    $('#modalemploymentfamilytreeConfirmationRemove').modal('show');

	    }else if(idEmpsKey === "edit"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_information.php',
		        data:{ 	master_key:"employmentfamilytreeEdit", empft_id:empft_id, },
		        success: function(data) {
		        	// alert(data);
			        // console.log(data);
			        var idEmployeeRate = data.split("*+*+*");
			        $('#empft_id').html(idEmployeeRate[0]);
			        $('#empft_Name').val(idEmployeeRate[2]);
			        $('#empft_mfrID').val(idEmployeeRate[3]);
			        $('#empft_dateBirth').val(idEmployeeRate[4]);
			        $('#empft_schlID').val(idEmployeeRate[5]);
			        $('#empft_occupation').val(idEmployeeRate[6]);
			        // document.getElementById("apptl_aremarkID").disabled = true;
		        }
		    });
	    	// $('#empr_id').html(idempr_id);
			$('#employmentfamilytreeTitle').html("Alter Family Member ("+empft_id+")");
			$('#modalemploymentfamilytree').modal('show');

	    }
	    
	});


	$('#modalemploymentfamilytreeConfirmationRemoveEvent').on('click', function() {
		
		var empft_id = $('#modalemploymentfamilytreeConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentfamilytreeRemove", empft_id:empft_id  },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
	        	$('#modalemploymentfamilytreeConfirmationRemove').modal('hide');
	        	employmentfamilytree();
	        }
	    });
		
	});


	//  ----------- employment Licenses ---------------

	$('#btnNewLicenses').on('click',function(){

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

				$('#empl_id').html('0');
				$('#empl_periodDate').val('');
				$('#empl_type').val('');
				$('#empl_detail').val('');
				$('#empl_rating').val('');
				$('#modalemploymentlicenseTitle').html("New License");
				$('#modalemploymentlicense').modal('show');

			}else{

				$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}
			
		}

	});


	$('#modalemploymentlicenseSave').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var empl_id 		= $('#empl_id').html();
		var empl_periodDate = $('#empl_periodDate').val();
		var empl_type 		= $('#empl_type').val();
		var empl_detail 	= $('#empl_detail').val();
		var empl_rating 	= $('#empl_rating').val();
		
		if(empl_periodDate === "" 
				|| empl_type === "" 
					|| empl_detail === ""
						|| empl_rating === ""){ 

			$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalemploymentlicenseConfirmationTitle').html(empl_type + " is Ready");
			$('#modalemploymentlicenseConfirmation').modal('show');

		}

	});

	$('#modalemploymentlicenseConfirmationEvent').on('click',function(){

		var EmpID 				= $('#EmpID').html();
		var EmpAppID 			= $('#EmpAppID').html();
		var empl_id 			= $('#empl_id').html();
		var empl_type 			= $('#empl_type').val();
		var empl_detail 		= $('#empl_detail').val();
		var empl_periodDateTemp = $('#empl_periodDate').val();
		var empl_rating 		= $('#empl_rating').val();
		if(empl_periodDateTemp === ""){
			var empl_periodDate 	= "0000-00-00";
		}else{
			var pdTempStart 		= new Date($('#empl_periodDate').val());
			var getmonthStart 		= pdTempStart.getMonth() + 1;
			var empl_periodDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		}
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"modalemploymentlicenseConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, 
	        		empl_id:empl_id, empl_type:empl_type, empl_detail:empl_detail, empl_rating:empl_rating, 
	        		empl_periodDate:empl_periodDate, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalemploymentlicenseConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modalemploymentlicense').modal('hide');
					employmentlicense();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modalemploymentlicense').modal('hide');
					employmentlicense();

	        	}

	        }
	    });

	});

	$('#employmentlicense').on('click','a',function(){

	    var idEmpLicenseTemp 	= $(this).attr('id');
	    var idEmpLicense 		= idEmpLicenseTemp.split("*+*+*");
	    var idEmpsKey 			= idEmpLicense[0];
	    var empl_id				= idEmpLicense[1];

	    // alert(idFamilyTreeTemp);

	    if(idEmpsKey === "remove"){

	    	$('#modalemploymentlicenseConfirmationRemoveID').html(empl_id);
		    $('#modalemploymentlicenseConfirmationRemoveTitle').html('#'+empl_id+', deletion is ready');
		    $('#modalemploymentlicenseConfirmationRemove').modal('show');

	    }else if(idEmpsKey === "edit"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_information.php',
		        data:{ 	master_key:"employmentlicenseEdit", empl_id:empl_id, },
		        success: function(data) {
		        	// alert(data);
			        // console.log(data);
			        var idEmployeeRate = data.split("*+*+*");
			        $('#empl_id').html(idEmployeeRate[0]);
			        $('#empl_periodDate').val(idEmployeeRate[5]);
			        $('#empl_type').val(idEmployeeRate[2]);
			        $('#empl_detail').val(idEmployeeRate[4]);
			        $('#empl_rating').val(idEmployeeRate[3]);
			        // document.getElementById("apptl_aremarkID").disabled = true;
		        }
		    });
	    	// $('#empr_id').html(idempr_id);
			$('#modalemploymentlicenseTitle').html("Alter License ("+empl_id+")");
			$('#modalemploymentlicense').modal('show');

	    }
	    
	});


	$('#modalemploymentlicenseConfirmationRemoveEvent').on('click', function() {
		
		var empl_id = $('#modalemploymentlicenseConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentlicenseRemove", empl_id:empl_id  },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
	        	$('#modalemploymentlicenseConfirmationRemove').modal('hide');
	        	employmentlicense();
	        }
	    });
		
	});


	//  ----------- employment Work Experience ---------------

	$('#btnNewWorkExperience').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var EmpParticular 	= $('#idEmploymentStatusParticular').html();

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			if(EmpParticular === "Active" || EmpParticular === "Transferred"){

				$('#empwe_id').html('0');
				$('#empwe_periodStart').val(datetodayformat);
				$('#empwe_periodEnd').val(datetodayformat);
		        $('#empwe_company').val('');
		        $('#empwe_position').val('');
		        $('#empwe_status').val('');
		        $('#empwe_scope').val('');
				$('#modelEmploymentworkExperienceTitle').html("Employee Recent Work Experience");
				$('#modelEmploymentworkExperience').modal('show');

			}else{

				$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}
			
			
		}

	});

	$('#modelEmploymentworkExperienceSave').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var empwe_id 		= $('#empwe_id').html();

		var pdTempStart 	= new Date($('#empwe_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var empwe_periodStart = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnd 		= new Date($('#empwe_periodEnd').val());
		var getmonthEnd 	= pdTempEnd.getMonth() + 1;
		var empwe_periodEnd = pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		var empwe_company 	= $('#empwe_company').val();
		var empwe_position 	= $('#empwe_position').val();
		var empwe_status 	= $('#empwe_status').val();
		var empwe_scope 	= $('#empwe_scope').val();

		if(empwe_periodStart === "" 
			|| empwe_periodEnd === "" 
				|| empwe_company === "" 
					|| empwe_position === ""
						|| empwe_status === "" 
							|| empwe_scope === ""){ 

			$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modelEmploymentworkExperienceConfirmationTitle').html("Recet Experience is Ready");
			$('#modelEmploymentworkExperienceConfirmation').modal('show');

		}

	});

	$('#modelEmploymentworkExperienceConfirmationEvent').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var empwe_id 		= $('#empwe_id').html();

		var pdTempStart 	= new Date($('#empwe_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var empwe_periodStart = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnd 		= new Date($('#empwe_periodEnd').val());
		var getmonthEnd 	= pdTempEnd.getMonth() + 1;
		var empwe_periodEnd = pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

		var empwe_company 	= $('#empwe_company').val();
		var empwe_position 	= $('#empwe_position').val();
		var empwe_status 	= $('#empwe_status').val();
		var empwe_scope 	= $('#empwe_scope').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"modelEmploymentworkExperienceConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, 
	        		empwe_id:empwe_id, empwe_periodStart:empwe_periodStart, empwe_periodEnd:empwe_periodEnd, 
	        		empwe_company:empwe_company, empwe_position:empwe_position, empwe_status:empwe_status, 
	        		empwe_scope:empwe_scope, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modelEmploymentworkExperienceConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modelEmploymentworkExperience').modal('hide');
					employmentworkexperience();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modelEmploymentworkExperience').modal('hide');
					employmentworkexperience();

	        	}

	        }
	    });

	});

	$('#employmentworkexperience').on('click','a',function(){

	    var idExperienceTemp 	= $(this).attr('id');
	    var idExperience 		= idExperienceTemp.split("*+*+*");
	    var idEmpsKey 			= idExperience[0];
	    var empwe_id			= idExperience[1];

	    if(idEmpsKey === "remove"){

	    	$('#modelEmploymentworkExperienceConfirmationRemoveID').html(empwe_id);
		    $('#modelEmploymentworkExperienceConfirmationRemoveTitle').html('#'+empwe_id+', deletion is ready');
		    $('#modelEmploymentworkExperienceConfirmationRemove').modal('show');

	    }else if(idEmpsKey === "edit"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_information.php',
		        data:{ 	master_key:"employmentworkexperienceEdit", empwe_id:empwe_id, },
		        success: function(data) {
		        	// alert(data);
			        // console.log(data);
			        var idWorkExperience = data.split("*+*+*");
			        $('#empwe_id').html(idWorkExperience[0]);
			        $('#empwe_periodStart').val(idWorkExperience[2]);
			        $('#empwe_periodEnd').val(idWorkExperience[3]);
			        $('#empwe_company').val(idWorkExperience[4]);
			        $('#empwe_position').val(idWorkExperience[5]);
			        $('#empwe_status').val(idWorkExperience[6]);
			        $('#empwe_scope').val(idWorkExperience[7]);
			        // document.getElementById("apptl_aremarkID").disabled = true;
		        }
		    });
	    	// $('#empr_id').html(idempr_id);
			$('#modelEmploymentworkExperienceTitle').html("Alter Recent Experience#"+empwe_id);
			$('#modelEmploymentworkExperience').modal('show');

	    }
	    
	});


	$('#modelEmploymentworkExperienceConfirmationRemoveEvent').on('click', function() {
		
		var modelEmploymentworkExperienceConfirmationRemoveID = $('#modelEmploymentworkExperienceConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentworkexperienceRemove", empwe_id:modelEmploymentworkExperienceConfirmationRemoveID  },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
	        	$('#modelEmploymentworkExperienceConfirmationRemove').modal('hide');
	        	employmentworkexperience();
	        }
	    });
		
	});



	//  ----------- employment Organization ---------------

	$('#btnNewOrganization').on('click',function(){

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

				$('#empo_id').html('0');
				$('#empo_particular').val('');
				$('#empo_rank').val('');
				$('#empo_periodDate').val('');
				$('#modalemploymentorganizationTitle').html("New Organization");
				$('#modalemploymentorganization').modal('show');

			}else{

				$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}
			
		}

	});

	$('#modalemploymentorganizationSave').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var empo_id 		= $('#empo_id').html();
		var empo_periodDate = $('#empo_periodDate').val();
		var empo_particular = $('#empo_particular').val();
		var empo_rank 		= $('#empo_rank').val();
		
		if(empo_periodDate === "" 
				|| empo_particular === "" 
					|| empo_rank === ""){ 

			$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalemploymentorganizationConfirmationTitle').html(empo_particular + " is Ready");
			$('#modalemploymentorganizationConfirmation').modal('show');

		}

	});

	$('#modalemploymentorganizationConfirmationEvent').on('click',function(){

		var EmpID 				= $('#EmpID').html();
		var EmpAppID 			= $('#EmpAppID').html();
		var empo_id 			= $('#empo_id').html();
		var empo_particular 	= $('#empo_particular').val();
		var empo_rank 			= $('#empo_rank').val();
		var empo_periodDateTemp = $('#empo_periodDate').val();
		if(empo_periodDateTemp === ""){
			var empo_periodDate 	= "0000-00-00";
		}else{
			var pdTempStart 		= new Date($('#empo_periodDate').val());
			var getmonthStart 		= pdTempStart.getMonth() + 1;
			var empo_periodDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		}
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"modalemploymentorganizationConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, 
	        		empo_id:empo_id, empo_particular:empo_particular, empo_rank:empo_rank, 
	        		empo_periodDate:empo_periodDate, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalemploymentorganizationConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modalemploymentorganization').modal('hide');
					employmentorganization();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modalemploymentorganization').modal('hide');
					employmentorganization();

	        	}

	        }
	    });

	});

	$('#employmentorganization').on('click','a',function(){

	    var idEmpLicenseTemp 	= $(this).attr('id');
	    var idEmpLicense 		= idEmpLicenseTemp.split("*+*+*");
	    var idEmpsKey 			= idEmpLicense[0];
	    var empo_id				= idEmpLicense[1];

	    // alert(idFamilyTreeTemp);

	    if(idEmpsKey === "remove"){

	    	$('#modalemploymentorganizationConfirmationRemoveID').html(empo_id);
		    $('#modalemploymentorganizationConfirmationRemoveTitle').html('#'+empo_id+', deletion is ready');
		    $('#modalemploymentorganizationConfirmationRemove').modal('show');

	    }else if(idEmpsKey === "edit"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_information.php',
		        data:{ 	master_key:"employmentorganizationEdit", empo_id:empo_id, },
		        success: function(data) {
		        	// alert(data);
			        // console.log(data);
			        var idOrganization = data.split("*+*+*");
			        $('#empo_id').html(idOrganization[0]);
			        $('#empo_periodDate').val(idOrganization[4]);
			        $('#empo_particular').val(idOrganization[2]);
			        $('#empo_rank').val(idOrganization[3]);
			        // document.getElementById("apptl_aremarkID").disabled = true;
		        }
		    });
	    	// $('#empr_id').html(idempr_id);
			$('#modalemploymentorganizationTitle').html("Alter Organization ("+empo_id+")");
			$('#modalemploymentorganization').modal('show');

	    }
	    
	});


	$('#modalemploymentorganizationConfirmationRemoveEvent').on('click', function() {
		
		var empo_id = $('#modalemploymentorganizationConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_information.php',
	        data:{ 	master_key:"employmentorganizationRemove", empo_id:empo_id  },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
	        	$('#modalemploymentorganizationConfirmationRemove').modal('hide');
	        	employmentorganization();
	        }
	    });
		
	});


	//  ----------- employment Internal Document ---------------

	$('#btnNewInternalDocument').on('click',function(){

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

				$('#empws_id').html('0');
				$('#empws_particular').val('');
				$('#empws_periodStart').val(datetodayformat);
				$('#empws_periodEnd').val(datetodayformat);
				$('#modalEmpWorkStatusTitle').html("New Employment Work Status");
				$('#emps_appID').val(EmpAppID);
				document.getElementById("empws_metID").disabled = false;
				document.getElementById("getEmploymentCategory").disabled = false;
				$('#modalEmpWorkStatus').modal('show');

			}else{

				$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}
			
		}

	});


	//  ----------- employment Rate ---------------

	$('#btnNewRate').on('click',function(){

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
				$('#empr_periodDate').val(datetodayformat);
				$('#modalEmploymentRateTitle').html("New Employment Rate");
				$('#modalEmploymentRate').modal('show');
				var empr_period = $('#empr_period').val();
				if(empr_period != "Daily Rate"){
					$('#empr_cola').val('0');
					document.getElementById("empr_cola").disabled = true;
				}else{
					document.getElementById("empr_cola").disabled = false;
				}

			}else{

				$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

			}
			
		}

	});

	$('#modalEmploymentRateSave').on('click',function(){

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

				$('#modalEmploymentRateConfirmationTitle').html(empr_period+' : '+empr_basic+',<br/>Salary is Ready');
				$('#modalEmploymentRateConfirmation').modal('show');

			}

		}

	});

	$('#modalEmploymentRateConfirmationEvent').on('click',function(){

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
			        url: 	'../assets/hris.php/core_employment_information.php',
			        data:{ 	master_key:"modalEmploymentRateConfirmationEvent", EmpID:EmpID, 
			        		EmpAppID:EmpAppID, empr_id:empr_id, empr_periodDate:empr_periodDate, 
			        		empr_period:empr_period, empr_basic:empr_basic, empr_mrtID:empr_mrtID, 
			        		empr_cola:empr_cola},
			        success: function(data) {
			        	// alert(data);
			        	// console.log(data);
			        	$('#modalEmploymentRateConfirmation').modal('hide');
			        	if(data === "success"){

			        		$('#dataloadingTitle').html('Successfully Transmitted');
							$('#dataloading').modal('show');
							ErrorTimer = 0;
							$('#modalEmploymentRate').modal('hide');
							employmentrate();

			        	}else if(data === "duplicate"){

			        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
							$('#idErrorModal').modal('show');
							ErrorTimer = 0;

			        	}else if(data === "altered"){

			        		$('#dataloadingTitle').html('Successfully Altered');
							$('#dataloading').modal('show');
							ErrorTimer = 0;
							$('#modalEmploymentRate').modal('hide');
							employmentrate();

			        	}

			        }
			    });

			}

		}

	});

	$('#employmentrate').on('click','a',function(){

	    var idEmploymentStatus 	= $(this).attr('id');
	    var idEmpStatus 		= idEmploymentStatus.split("*+*+*");
	    var idEmpsKey 			= idEmpStatus[0];
	    var idempr_id			= idEmpStatus[1];

	    if(idEmpsKey === "remove"){

	    // 	$('#modalNewEmploymentStatusConfirmationRemoveID').html(idEmpsID);
		//     $('#modalNewEmploymentStatusConfirmationRemoveTitle').html(idEmpsParticular+'<br/>'
		//     						+idEmpsPeriodDate+'<br, deletion is ready');
		//     $('#modalNewEmploymentStatusConfirmationRemove').modal('show');

	    }else if(idEmpsKey === "edit"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_information.php',
		        data:{ 	master_key:"employmentrateEdit", idempr_id:idempr_id, },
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
			        // document.getElementById("apptl_aremarkID").disabled = true;
		        }
		    });
	    	// $('#empr_id').html(idempr_id);
			$('#modalEmploymentRateTitle').html("Alter Employee Rate#"+idempr_id);
			$('#modalEmploymentRate').modal('show');

	    }
	    
	});


	function getEducatuionAttaintment(){
		
		var emped_schlID 		= $('#emped_schlID').children(":selected").attr("id");
		var idSearchAttaintment = $('#idSearchAttaintment').val();
		var x = document.getElementById("getEducatuionAttaintmentDiv");

		if(idSearchAttaintment === ""){

			$('#getEducatuionAttaintment').empty();
			x.style.display = "none";
			$('#emped_schdID').html('0');

		}else{

			$('#emped_schdID').html('0');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_information.php',
		        data:{ 	master_key:"getEducatuionAttaintment", idSearchAttaintment:idSearchAttaintment, 
		        		emped_schlID:emped_schlID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getEducatuionAttaintment').empty();
						x.style.display = "none";
						$('#emped_schdID').html('0');
					}else{
						x.style.display = "block";
						$('#getEducatuionAttaintment').empty();
	                	$('#getEducatuionAttaintment').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchAttaintment').on('input', function() {

		getEducatuionAttaintment();

	});


	$('#getEducatuionAttaintment').on('click','a',function(){

	    var idAchievementInfo 	= $(this).attr('id');
	    var idAchievement 		= idAchievementInfo.split("*+*+*");
	    var idKey 				= idAchievement[0];
	    var idEmpID 			= idAchievement[1];
	    var idEmpName 			= idAchievement[2];
	    $('#idSearchAttaintment').val(idEmpName);
	    $('#emped_schdID').html(idEmpID);
	    var x = document.getElementById("getEducatuionAttaintmentDiv");
	    x.style.display = "none";
	   
	});


});