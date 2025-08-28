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
	    	// $('#idConfirmationRemove').modal('hide');

	    }
   	}


   	// $('#dataloading').modal('show');

   	showlistofmasterfilereassignment();

	function showlistofmasterfilereassignment(){

		var idSearchReAssignment = $('#idSearchReAssignment').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"showlistofmasterfilereassignment", idSearchReAssignment:idSearchReAssignment },
	        success: function(data) {
	        	$('#showlistofmasterfilereassignment').empty();
                $('#showlistofmasterfilereassignment').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                // ErrorTimer = 0;
	        }
	    });

	}

	$('#idSearchReAssignment').on('input', function() {

		showlistofmasterfilereassignment();

	});

	$('#idNewHeader').on('click', function() {

		var datetodayformat = $('#datetodayformat').html();
		$('#empra_periodDate').val(datetodayformat);
		$('#empra_id').html('0');
		$('#empra_preparedBy').html('0');
		$('#empra_notedBy').html('0');
		$('#idSearchNotedBy').val('');
		$('#idSearchPreparedBy').val('');
		$('#empra_localserial').val('');
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"empra_serial"},
	        success: function(data) {
                $('#empra_serial').val(data);
	        }
	    });
		$('#modalmasterfilereassignmentTitle').html('New ReAssignment Header');
		$('#modalmasterfilereassignment').modal('show');

	});

	$('#modalmasterfilereassignmentSave').on('click', function() {

		var empra_localserial 	= $('#empra_localserial').val();
		var empra_id 			= $('#empra_id').html();
		var empra_compID 		= $('#empra_compID').html();

		var pdTemp 				= new Date($('#empra_periodDate').val());
		var getMonthaddday 		= pdTemp.getMonth() + 1;
		var empra_periodDate 	= pdTemp.getFullYear()+'-'+getMonthaddday+'-'+pdTemp.getDate();

		var empra_serial 		= $('#empra_serial').val();
		var empra_preparedBy 	= $('#empra_preparedBy').html();
		var idSearchPreparedBy 	= $('#idSearchPreparedBy').val();
		var empra_notedBy 		= $('#empra_notedBy').html();
		var idSearchNotedBy 	= $('#idSearchNotedBy').val();

		if(empra_localserial === "" 
			|| empra_periodDate === "" 
				|| empra_preparedBy == 0 
					|| empra_notedBy == 0){

			$('#idErrorMessage').html("Data-Relation : Pelase Complete the Information!");
   			$('#idErrorModal').modal('show');
   			ErrorTimer = 0;

   		}else if(empra_preparedBy === empra_notedBy){

			$('#idErrorMessage').html("Data-Relation : Prepared By & Noted By must not the same!");
   			$('#idErrorModal').modal('show');
   			ErrorTimer = 0;

		}else{

			$('#modalmasterfilereassignmentconfirmationTitle').html(empra_localserial);
			$('#modalmasterfilereassignmentconfirmation').modal('show');

		}

	});

	$('#modalmasterfilereassignmentconfirmationSave').on('click', function() {

		var empra_localserial 	= $('#empra_localserial').val();
		var empra_id 			= $('#empra_id').html();
		var empra_compID 		= $('#empra_compID').html();

		var pdTemp 				= new Date($('#empra_periodDate').val());
		var getMonthaddday 		= pdTemp.getMonth() + 1;
		var empra_periodDate 	= pdTemp.getFullYear()+'-'+getMonthaddday+'-'+pdTemp.getDate();

		var empra_serial 		= $('#empra_serial').val();
		var empra_preparedBy 	= $('#empra_preparedBy').html();
		var empra_notedBy 		= $('#empra_notedBy').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"modalmasterfilereassignmentconfirmationSave", empra_localserial:empra_localserial, empra_id:empra_id, 
	        		empra_periodDate:empra_periodDate, empra_serial:empra_serial, empra_preparedBy:empra_preparedBy, 
	        		empra_notedBy:empra_notedBy, empra_compID:empra_compID },
	        success: function(data) {
                // alert(data)
                // console.log(data);
                $('#modalmasterfilereassignmentconfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modalmasterfilereassignment').modal('hide');
					showlistofmasterfilereassignment();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modalmasterfilereassignment').modal('hide');
					showlistofmasterfilereassignment();

	        	}

	        }
	    });


	});



	$('#showlistofmasterfilereassignment').on('click','a',function(){

	    var idReAssignmentT = $(this).attr('id');
	    var idReAssignment 	= idReAssignmentT.split("*+*+*");
	    var idReAssignKey 	= idReAssignment[0];
	    var idReAssignID 	= idReAssignment[1];
	    var idReAssignCount = idReAssignment[2];
	    var idReAssSerial 	= idReAssignment[3];
	    var idReLocalSerial = idReAssignment[4];

	    if(idReAssignKey === "insertEmployee"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignment.php',
		        data:{ 	master_key:"insertEmployee", idReAssignID:idReAssignID, idReLocalSerial:idReLocalSerial },
		        success: function(data) {
		        	window.open( "employment_reAssignmentEmployee.php", "_self");
		        }
		    });

	    }else if(idReAssignKey === "printEmployee"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignment.php',
		        data:{ 	master_key:"printEmployee", idReAssignID:idReAssignID },
		        success: function(data) {
		        	// window.open( "https://www.geeksforgeeks.org", "_self");
		        	window.open( "../reports/printreAssignment.php", "_blank");
		        }
		    });

	    }else if(idReAssignKey === "editReassignment"){

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignment.php',
		        data:{ 	master_key:"editReassignment", idReAssignID:idReAssignID },
		        success: function(data) {
	                // alert(data);
	    			var idReAssEdition 	= data.split("*+*+*");
	    			$('#empra_id').html(idReAssEdition[0]);
	    			$('#empra_periodDate').val(idReAssEdition[1]);
	    			$('#empra_serial').val(idReAssEdition[2]);
	    			$('#empra_localserial').val(idReAssEdition[3]);
	    			$('#empra_preparedBy').html(idReAssEdition[4]);
	    			$('#idSearchPreparedBy').val(idReAssEdition[5]);
	    			$('#empra_notedBy').html(idReAssEdition[6]);
	    			$('#idSearchNotedBy').val(idReAssEdition[7]);
		        }
		    });
			$('#modalmasterfilereassignmentTitle').html('HRD#'+idReAssSerial);
			$('#modalmasterfilereassignment').modal('show');

	   	}else if(idReAssignKey === "removeReassignment"){

	   		if(idReAssignCount == 0){

	   			$('#modalmasterfilereassignmentremoveTitle').html('HRD#'+idReAssSerial+'<br/>Deletion is Ready');
		   		$('#modalmasterfilereassignmentremoveID').html(idReAssignID);
		   		$('#modalmasterfilereassignmentremove').modal('show');

	   		}else{

	   			$('#idErrorMessage').html("Deletion Failed due to Data-Relation,<br/>"+
	   								"Please remove Employee First before to Delete ReAssignment!");
	   			$('#idErrorModal').modal('show');
	   			ErrorTimer = 0;

	   		}

	    }

	});


	$('#modalmasterfilereassignmentremoveSave').on('click', function() {

		var empra_id = $('#modalmasterfilereassignmentremoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"modalmasterfilereassignmentremoveSave", empra_id:empra_id },
	        success: function(data) {
	        	$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
				$('#modalmasterfilereassignmentremove').modal('hide');
				showlistofmasterfilereassignment();
	        }
	    });


	});








	function getpreparedBy(){
		
		var idSearchPreparedBy = $('#idSearchPreparedBy').val();
		var x = document.getElementById("getPreparedByDIV");

		if(idSearchPreparedBy === ""){

			$('#getpreparedBy').empty();
			x.style.display = "none";
			$('#empra_preparedBy').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignment.php',
		        data:{ 	master_key:"getpreparedBy", idSearchPreparedBy:idSearchPreparedBy},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getpreparedBy').empty();
						x.style.display = "none";
						$('#empra_preparedBy').html('0');
					}else{
						x.style.display = "block";
						$('#getpreparedBy').empty();
	                	$('#getpreparedBy').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchPreparedBy').on('input', function() {

		getpreparedBy();

	});


	$('#getpreparedBy').on('click','a',function(){

	    var idInterviewInfo = $(this).attr('id');
	    var idInterview 	= idInterviewInfo.split("*+*+*");
	    var idKey 			= idInterview[0];
	    var idEmpID 		= idInterview[1];
	    var idEmpName 		= idInterview[2];
	    var idEmpStatus 	= idInterview[3];
	    var idEmpImage 		= idInterview[4];
	    $('#idSearchPreparedBy').val(idEmpName);
	    $('#empra_preparedBy').html(idEmpID);
	    var x = document.getElementById("getPreparedByDIV");
	    x.style.display = "none";
	   
	});


	function getnotedBy(){
		
		var idSearchNotedBy = $('#idSearchNotedBy').val();
		var x = document.getElementById("getNotedByDIV");

		if(idSearchNotedBy === ""){

			$('#getnotedBy').empty();
			x.style.display = "none";
			$('#empra_notedBy').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignment.php',
		        data:{ 	master_key:"getnotedBy", idSearchNotedBy:idSearchNotedBy},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getnotedBy').empty();
						x.style.display = "none";
						$('#empra_notedBy').html('0');
					}else{
						x.style.display = "block";
						$('#getnotedBy').empty();
	                	$('#getnotedBy').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchNotedBy').on('input', function() {

		getnotedBy();

	});


	$('#getnotedBy').on('click','a',function(){

	    var idInterviewInfo = $(this).attr('id');
	    var idInterview 	= idInterviewInfo.split("*+*+*");
	    var idKey 			= idInterview[0];
	    var idEmpID 		= idInterview[1];
	    var idEmpName 		= idInterview[2];
	    var idEmpStatus 	= idInterview[3];
	    var idEmpImage 		= idInterview[4];
	    $('#idSearchNotedBy').val(idEmpName);
	    $('#empra_notedBy').html(idEmpID);
	    var x = document.getElementById("getNotedByDIV");
	    x.style.display = "none";
	   
	});














































































	function getReligion(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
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
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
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
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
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
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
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
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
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
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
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
		        url: 	'../assets/hris.php/core_employment_reAssignment.php',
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


	function getHiredPosition(){
		
		var idSearchHiredPosition = $('#idSearchHiredPosition').val();
		var x = document.getElementById("getHiredPositionDiv");

		if(idSearchHiredPosition === ""){

			$('#getHiredPosition').empty();
			x.style.display = "none";
			$('#empd_mposID').html('0');

		}else{

			$('#empd_mposID').html('0');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignment.php',
		        data:{ 	master_key:"getHiredPosition", idSearchHiredPosition:idSearchHiredPosition },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getHiredPosition').empty();
						x.style.display = "none";
						$('#empd_mposID').html('0');
					}else{
						x.style.display = "block";
						$('#getHiredPosition').empty();
	                	$('#getHiredPosition').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	


	$('#getHiredPosition').on('click','a',function(){

	    var idPositionInfo 	= $(this).attr('id');
	    var idPosition 		= idPositionInfo.split("*+*+*");
	    var idKey 			= idPosition[0];
	    var idEmpID 		= idPosition[1];
	    var idPosParticular = idPosition[2];
	    var idPosType		= idPosition[3];
	    $('#idSearchHiredPosition').val(idPosParticular);
	    $('#empd_mposID').html(idEmpID);
	    $('#idPosType').html(idPosType);
	    var x = document.getElementById("getHiredPositionDiv");
	    x.style.display = "none";
	    // empd_mdepID();
	    // if(idPosType === "Support Group"){
	    // 	empd_mdepID();
	    // 	var departmentDiv = document.getElementById("getDepartmentDiv");
	    // 	departmentDiv.style.display = "block";
	    // }else{
	    // 	$('#empd_mdepID').val("Select Your Department");
	    // 	var departmentDiv = document.getElementById("getDepartmentDiv");
	    // 	departmentDiv.style.display = "none";
	    // }

	});

	function empd_mdepID(){
		var idPosType = $('#idPosType').html();
		alert(idPosType);
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"empd_mdepID", idPosType:idPosType },
	        success: function(data) {
	        	alert(data);
	        	console.log(data);
	        	$('#empd_mdepID').empty();
                $('#empd_mdepID').append(data);
	        }
	    });

	}

	function empd_companyID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"empd_companyID", },
	        success: function(data) {
	        	$('#empd_companyID').empty();
                $('#empd_companyID').append(data);
	        }
	    });

	}

	$('#empd_companyID').change(function(){

		var comp_id = $(this).children(":selected").attr("id");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"empd_branchID", comp_id:comp_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#empd_branchID').empty();
                $('#empd_branchID').append(data);
	        }
	    });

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

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID);
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-info ms-1"></i></h5>');

	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	    $('#idEmpCompanyID').html(idEmpCompanyID);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg '+
	    					'rounded-circle object-fit-cover border-0 img-thumbnail '+
	    					'user-profile-image">');
	    $('#idSearchEmployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    var x = document.getElementById("idSearchEmployeeDiv");
	    x.style.display = "none";
	    employmentstatus();
	    employmentworkstatus();
	    employmentdesignation();
	    employmentDetails();
	  	employmentbenefits();
	  	// empd_mdepID();

	});

	function employmentDetails(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		var x = document.getElementById("maindenameDiv");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"employmentDetails", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	// alert(data);
	        	var getEmployeeInfo 	= data.split("*+*+*");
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
	        	
	        	
                // $('#employmentdesignation').append(data);
                // $('[data-bs-toggle="tooltip"]').tooltip("hide");
                // ErrorTimer == 0;
	        }
	    });

	}

	function employmentstatus(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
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
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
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
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"employmentdesignation", EmpID:EmpID, EmpAppID:EmpAppID },
	        success: function(data) {
	        	$('#employmentdesignation').empty();
                $('#employmentdesignation').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function employmentbenefits(){

		var EmpID 		= $('#EmpID').html();
		var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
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

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			var getSalutation 	= $('#getSalutation').children(":selected").attr("id");
			var FName 			= $('#FName').val();
			var MName 			= $('#FName').val();
			var LName 			= $('#FName').val();

			var me_gender 		= $('#me_gender').children(":selected").attr("id");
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

			if(getSalutation === null || getSalutation == 0 
				|| FName === "" || MName === "" || LName === "" 
					|| me_gender === null || me_gender == 0 
						|| me_height === "" || me_mobileNumber === "" || me_birthDate === "" 
							|| me_birthPlace === "" || CallSign === "" || me_citizenship === "" 
								|| getReligion === null	|| getReligion == 0 
									|| getCiviStatus === null || getCiviStatus == 0 
										|| getEmpCategory === null || getEmpCategory == 0 
											|| C_AddressBlkSt === "" || C_AddressBrgy === "" 
												|| P_AddressBlkSt === "" || P_AddressBrgy === "" 
													|| getCPPresent === "" 
														|| getCPPermanent === ""){


					$('#idErrorMessage').html('Data-Relation : Please Complete the Details!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

			}else{

				$('#masterfileEmployeeSaveConfirmation').modal('show');

			}
		}

	});

	$('#masterfileEmployeeSaveConfirmationEvent').on('click',function(){

		var EmpID 			= $('#EmpID').html();
		var EmpAppID 		= $('#EmpAppID').html();
		var me_salutation 	= $('#getSalutation').children(":selected").attr("id");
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
		var me_mregID 		= $('#getReligion').children(":selected").attr("id");
		var me_mcsID 		= $('#getMaritalStatus').children(":selected").attr("id");
		var MaidenName 		= $('#MaidenName').val();
		var me_mbtypeID 	= $('#getBloodType').children(":selected").attr("id");
		// var me_mecID 		= $('#getEmploymentCategory').children(":selected").attr("id");

		var C_AddressBlkSt 	= $('#C_AddressBlkSt').val();
		var C_AddressBrgy 	= $('#C_AddressBrgy').val();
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
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"masterfileEmployeeSaveConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, 
	        		me_salutation:me_salutation, FName:FName, MName:MName, LName:LName, 
	        		me_gender:me_gender, me_height:me_height, me_mobileNumber:me_mobileNumber, 
	        		me_birthDate:me_birthDate, me_birthPlace:me_birthPlace, CallSign:CallSign, 
	        		me_citizenship:me_citizenship, me_mregID:me_mregID, me_mcsID:me_mcsID, 
	        		MaidenName:MaidenName, me_mbtypeID:me_mbtypeID, me_mecID:me_mecID, 
	        		C_AddressBlkSt:C_AddressBlkSt, C_AddressBrgy:C_AddressBrgy, 
	        		C_AddressCityTown:C_AddressCityTown, C_AddressProvince:C_AddressProvince, 
	        		P_AddressBlkSt:P_AddressBlkSt, P_AddressBrgy:P_AddressBrgy, 
	        		P_AddressCityTown:P_AddressCityTown, P_AddressProvince:P_AddressProvince, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
        		$('#loadingTitle').html(data);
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

		if(EmpID == 0 && EmpAppID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Employee!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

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
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"employmentbenefitsSaveConfirmationEvent", EmpID:EmpID, 
	        		EmpAppID:EmpAppID, eben_tin:eben_tin, eben_sss:eben_sss, 
	        		eben_pagibig:eben_pagibig, eben_health:eben_health, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
        		$('#loadingTitle').html(data);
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
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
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
				$('#emps_periodDate').val(datetoday);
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
		// var pdTemp 			= new Date($('#emps_periodDate').val());
		// var getMonthaddday 	= pdTemp.getMonth() + 1;
		// var emps_periodDate = pdTemp.getFullYear()+'-'+getMonthaddday+'-'+pdTemp.getDate();
		var emps_periodDate = $('#emps_periodDate').val();
		var emps_mesID 		= $('#emps_mesID').children(":selected").attr("id");
		var emps_particular = $('#emps_particular').val();

		if(emps_periodDate === "" || emps_mesID === null || emps_mesID == 0 || emps_particular === ""){

			$('#idErrorMessage').html('Data-Relation : Please complete the Required Information!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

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
		// var pdTemp 			= new Date($('#emps_periodDate').val());
		// var getMonthaddday 	= pdTemp.getMonth() + 1;
		// var emps_periodDate = pdTemp.getFullYear()+'-'+getMonthaddday+'-'+pdTemp.getDate();
		var emps_periodDate = $('#emps_periodDate').val();
		if(emps_periodDate === "" || emps_mesID === null || emps_mesID == 0 || emps_particular === ""){

			$('#idErrorMessage').html('Data-Relation : Please complete the Required Information!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignment.php',
		        data:{ 	master_key:"modalNewEmploymentStatusConfirmationEvent", EmpID:EmpID, 
		        		EmpAppID:EmpAppID, emps_id:emps_id, emps_appID:emps_appID, 
		        		emps_periodDate:emps_periodDate, emps_mesID:emps_mesID, 
		        		emps_particular:emps_particular, },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	$('#modalNewEmploymentStatusConfirmation').modal('hide');
		        	if(data === "success"){

		        		$('#loadingTitle').html('Successfully Transmitted');
						$('#dataloading').modal('show');
						ErrorTimer = 0;
						$('#modalNewEmploymentStatus').modal('hide');
						employmentstatus();

		        	}else if(data === "duplicate"){

		        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
						$('#idErrorModal').modal('show');
						ErrorTimer = 0;

		        	}else if(data === "altered"){

		        		$('#loadingTitle').html('Successfully Altered');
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
	    // alert(idEmploymentStatus);
	    if(idEmpsKey === "remove"){

	    	$('#modalNewEmploymentStatusConfirmationRemoveID').html(idEmpsID);
		    $('#modalNewEmploymentStatusConfirmationRemoveTitle').html(idEmpsParticular+'<br/>'
		    						+idEmpsPeriodDate+'<br>Deletion is Ready');
		    $('#modalNewEmploymentStatusConfirmationRemove').modal('show');

	    }else if(idEmpsKey === "edit"){

	    	$('#emps_id').html(idEmpsID);
	    	$('#emps_appID').val(idEmpAppID);
	    	$('#emps_periodDate').val(edit_periodDate);
	    	$('#emps_mesID').val(mes_particular);
	    	$('#emps_particular').val(emps_particular);
	    	$('#modalNewEmploymentStatusTitle').html("Alteration Employment Status #"+idEmpsID);
	    	document.getElementById("emps_mesID").disabled = true;
	    	$('#modalNewEmploymentStatus').modal('show');

	    }
	    

	});

	$('#modalNewEmploymentStatusConfirmationRemoveEvent').on('click',function(){

		var idEmpsID = $('#modalNewEmploymentStatusConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"modalNewEmploymentStatusConfirmationRemoveEvent", idEmpsID:idEmpsID },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#loadingTitle').html(data);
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
		        url: 	'../assets/hris.php/core_employment_reAssignment.php',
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
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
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

			if(EmpParticular === "Active" || EmpParticular === "Transferred"){

				$('#empws_id').html('0');
				$('#empws_particular').val('');
				$('#empws_periodStart').val(datetodayformat);
				$('#empws_periodEnd').val(datetodayformat);
				$('#modalEmpWorkStatusTitle').html("New Employment Work Status");
				$('#emps_appID').val(EmpAppID);
				$('#getEmploymentCategory').val('Inhouse');
				$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_employment_reAssignment.php',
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
		// x.style.display = "none";
		x.class = "form-control flatpickr-input";

		if(empws_periodStart === "" 
				|| empws_periodEnd === ""  
					|| empws_metID === null 
						|| empws_metID == 0 
							|| empws_particular === ""){

			$('#idErrorMessage').html('Data-Relation : Please complete the Required Information!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			var x = document.getElementById("empws_periodStart");
			// x.style.display = "none";
			x.class = "form-control flatpickr-input";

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
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"modalEmpWorkStatusConfirmationEvent", EmpID:EmpID, EmpAppID:EmpAppID, 
	        		empws_id:empws_id, empws_periodStart:empws_periodStart, 
	        		empws_periodEnd:empws_periodEnd, empws_metID:empws_metID, empws_mecID:empws_mecID, 
	        		empws_particular:empws_particular, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalEmpWorkStatusConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modalEmpWorkStatus').modal('hide');
					employmentworkstatus();
					masterfile_employmenttype();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#modalEmpWorkStatus').modal('hide');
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

	    if(idEmpsKey === "remove"){

	    	$('#modalEmpWorkStatusConfirmationRemoveID').html(idEmpsID);
		    $('#modalEmpWorkStatusConfirmationRemoveTitle').html(Tempmec_particular+' • '+Tempmet_particular+', '
		    						+TempperiodStart+'<br>Deletion is Ready');
		    $('#modalEmpWorkStatusConfirmationRemove').modal('show');

	    }else if(idEmpsKey === "edit"){

	    	$('#empws_id').html(idEmpsID);
	    	$('#empws_periodStart').val(TempperiodStart);
	    	$('#empws_periodEnd').val(TempperiodEnd);
	    	$('#getEmploymentCategory').val(Tempmec_particular);
	    	$('#empws_metID').val(Tempmet_particular);
	    	$('#empws_particular').val(empws_particular);
	    	$('#modalEmpWorkStatusTitle').html("Alteration Employment Work Status #"+idEmpsID);
	    	document.getElementById("getEmploymentCategory").disabled = true;
	    	document.getElementById("empws_metID").disabled = true;
	    	$('#modalEmpWorkStatus').modal('show');

	    }
	    

	});


	$('#modalEmpWorkStatusConfirmationRemoveEvent').on('click',function(){

		var empws_id = $('#modalEmpWorkStatusConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"modalEmpWorkStatusConfirmationRemoveEvent", empws_id:empws_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#modalEmpWorkStatusConfirmationRemove').modal('hide');
		        employmentworkstatus();
	        }
	    });

	});

	//  ----------- employment Designation ---------------


	$('#employmentdesignation').on('click','a',function(){

	    var idEmpDesignation 	= $(this).attr('id');
	    var idEmpDesignationD 	= idEmpDesignation.split("*+*+*");
	    var idEmpsKey 			= idEmpDesignationD[0];
	    var empd_id				= idEmpDesignationD[1];
	    var empd_appID 			= idEmpDesignationD[2];
	    var editEffectiveDate	= idEmpDesignationD[3];
	    var companyName			= idEmpDesignationD[4];
	    var companyBranch 		= idEmpDesignationD[5];
	    var editPositionID		= idEmpDesignationD[6];
	    var editPosition		= idEmpDesignationD[7];
	    var editDepartmentName 	= idEmpDesignationD[8];
	    var editReportedTo		= idEmpDesignationD[9];
	    var editReportedName	= idEmpDesignationD[10];
	    var editReportedTo2 	= idEmpDesignationD[11];
	    var editReportedName2	= idEmpDesignationD[12];
	    var editDepartmentType	= idEmpDesignationD[13];
	    $('#idPosType').html(editDepartmentType);
	    // empd_mdepID();
	    // alert(idEmpDesignation);

	    if(idEmpsKey === "edit"){

	    	$('#empd_id').html(empd_id);
	    	$('#empd_appID').html(empd_appID);
	    	$('#empd_appIDTemp').val(empd_appID);
	    	$('#empd_effectiveDate').val(editEffectiveDate);
	    	$('#empd_companyID').val(companyName);
	    	$('#empd_branchID').val(companyBranch);
	    	$('#empd_mposID').html(editPositionID);
	    	
	    	$('#idSearchHiredPosition').val(editPosition);
	    	$('#empd_mdepID').val(editDepartmentName);
	    	$('#empra_preparedBy').html(editReportedTo);
	    	$('#idSearchPreparedBy').val(editReportedName);
	    	$('#empra_notedBy').val(editReportedTo2);
	    	$('#idSearchNotedBy').val(editReportedName2);

	    	$('#idNewWorkStatusTitle').html("Alteration Designation #"+empd_id);
	    	$('#idNewWorkStatusModal').modal('show');

	    }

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



	//  ----------- Education Family Tree ---------------

	$('#btnNewFamilyTree').on('click',function(){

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



	//  ----------- Education Licenses ---------------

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


	//  ----------- Education Work Experience ---------------

	$('#btnNewWorkExperience').on('click',function(){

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


	//  ----------- Education Organization ---------------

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

	//  ----------- Education Internal Document ---------------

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




















































































	

	function apptl_aremarkID(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"apptl_aremarkID", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#apptl_aremarkID').empty();
                $('#apptl_aremarkID').append(data);
	        }
	    });

	}

	$('#idSearchEmployee').on('input', function() {

		getEmployee();

	});

	


	function getEmployeeInfo(){
		
		var idAppID = $('#idAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"getEmployeeInfo", idAppID:idAppID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var getEmployeeInfo 	= data.split("*+*+*");
	        	var idschl_particular 	= getEmployeeInfo[0];
			    var idschd_particular 	= getEmployeeInfo[1];
			    var idapp_schYear 		= getEmployeeInfo[2];
			    var idapp_schName 		= getEmployeeInfo[3];
			    var idapp_mobile 		= getEmployeeInfo[4];
			    var idapp_about 		= getEmployeeInfo[5];
			    var idapp_gender 		= getEmployeeInfo[6];
			    var idatype_particular 	= getEmployeeInfo[7];
			    var idcomp_name 		= getEmployeeInfo[8];

			    $('#idapp_schYear').html('<p class="mb-0"><i class="bi bi-calendar '+
			    				'align-baseline me-1"></i> '+ idapp_schYear+'</p>');
			    $('#idschd_particular').html(idschd_particular);
			    $('#idapp_schName').html('<p class="mb-0"><i class="bi bi-buildings '+
			    				'align-baseline me-1"></i> ' +idapp_schName+'</p>');
			    $('#idapp_about').html(idapp_about);

			    $('#idapp_mobile').html('<p class="mb-0"><i class="bi bi-telephone-forward '+
			    				'align-baseline me-1"></i> ' +idapp_mobile+'</p>');

			    $('#idapp_gender').html('<p class="mb-0"><i class="bi bi-person-check '+
			    				'align-baseline me-1"></i> ' +idapp_gender+'</p>');

			    $('#idatype_particular').html('<p class="mb-0"><i class="bi bi-send-check '+
			    				'align-baseline me-1"></i> ' +idatype_particular+'</p>');

			    $('#idcomp_name').html('<p class="mb-0"><i class="bi bi-building '+
			    				'align-baseline me-1"></i> ' +idcomp_name+'</p>');

			    

	        }
	    });

	}

	$('#getEmployee').on('click','button',function(){

	    var idEmployeeInfo = $(this).attr('id');
	    var idEmployee 	= idEmployeeInfo.split("*+*+*");
	    var idKey 			= idEmployee[0];
	    var idAppID 		= idEmployee[1];
	    var idAppName 		= idEmployee[2];
	    var idAppDate 		= idEmployee[3];
	    var idAppPosition 	= idEmployee[4];
	    var idAppRemark 	= idEmployee[5];
	    var imagesource 	= idEmployee[6];
	    var idAppHiredCount = idEmployee[7];
	   	
	   	if(idKey === "edit"){

	   		$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignment.php',
		        data:{ 	master_key:"idConfirmationRemoveEmployeeEdit", idAppID:idAppID },
		        success: function(data) {
		        	var idEmployeeInfo = data.split("*+*+*");
		        	$('#app_id').html(idEmployeeInfo[0]);
		        	$('#app_fname').val(idEmployeeInfo[1]);
		        	$('#app_lname').val(idEmployeeInfo[2]);
		        	$('#app_gender').val(idEmployeeInfo[3]);
		        	$('#app_schlID').val(idEmployeeInfo[14]);
		        	$('#app_schdID').html(idEmployeeInfo[5]);
		        	$('#app_schYear').val(idEmployeeInfo[6]);
		        	$('#idSearchAchievement').val(idEmployeeInfo[15]);
		        	$('#app_schName').val(idEmployeeInfo[7]);
		        	$('#cleave-phone').val(idEmployeeInfo[8]);
		        	$('#app_appliedDate').val(idEmployeeInfo[10]);
		        	$('#app_appliedFor').html(idEmployeeInfo[9]);
		        	$('#idSearchPosition').val(idEmployeeInfo[16]);
		        	$('#app_atypeID').val(idEmployeeInfo[17]);
		        	$('#app_about').val(idEmployeeInfo[11]);
		        }
		    });
			$('#idNewEmployeeFormTitle').html('Employee : '+idAppName);

	   	}else if(idKey === "remove"){

	   		if(idAppHiredCount == 0){

	   			$('#idConfirmationRemoveEmployeeTitle').html('Deletion is Ready');
	   			$('#idConfirmationRemoveEmployeeName').html('Employee : '+idAppName);
	   			$('#idConfirmationRemoveEmployeeID').html(idAppID);
	   			$('#idConfirmationRemoveEmployee').modal('show');

	   		}else{

	   			$('#idErrorMessage').html("Error : Can't Remove due to Data-Relation");
	   			$('#idErrorModal').modal('show');
	   			ErrorTimer = 0;

	   		}

	   	}
	  
	});


	$('#idEmployeeSaveUpdate').on('click', function(){

		var app_id 				= $('#app_id').html();
    	var app_fname 			= $('#app_fname').val();
    	var app_lname 			= $('#app_lname').val();
    	var app_gender 			= $('#app_gender').val();
    	var app_schlID 			= $('#app_schlID').children(":selected").attr("id");
    	var app_schdID 			= $('#app_schdID').html();
    	var app_schYear 		= $('#app_schYear').val();
    	var idSearchAchievement = $('#idSearchAchievement').val();
    	var app_schName 		= $('#app_schName').val();
    	var app_mobile 			= $('#cleave-phone').val();
    	var app_appliedDate 	= $('#app_appliedDate').val();
    	var app_appliedFor 		= $('#app_appliedFor').html();
    	var idSearchPosition 	= $('#idSearchPosition').val();
    	var app_atypeID 		= $('#app_atypeID').children(":selected").attr("id");
    	var app_about 			= $('#app_about').val();

    	if(app_fname === "" 
    		|| app_lname === "" 
    			|| app_gender === null 
    				|| app_schlID === null 
    					|| app_schYear === null 
    						|| idSearchAchievement === "" 
    							|| app_schName === "" 
    								|| app_mobile === ""
    									|| app_appliedDate === "" 
    										|| app_appliedFor == 0
    											|| idSearchPosition === "" 
    												|| app_atypeID === null 
    													|| app_about === ""){

    		$('#idErrorMessage').html("Error : Please complete the Details!");
   			$('#idErrorModal').modal('show');
   			ErrorTimer = 0;

    	}else{

    		$('#idConfirmationUpdateEmployeeName').html('Employee : '+app_fname+' '+app_lname);
			$('#idConfirmationUpdateEmployeeTitle').html("Alteration is Ready");
			$('#idConfirmationUpdateEmployee').modal('show');

    	}

		

	});

	$('#idConfirmationUpdateEmployeeEvent').on('click', function(){
		
		var app_id 				= $('#app_id').html();
    	var app_fname 			= $('#app_fname').val();
    	var app_lname 			= $('#app_lname').val();
    	var app_gender 			= $('#app_gender').val();
    	var app_schlID 			= $('#app_schlID').children(":selected").attr("id");
    	var app_schdID 			= $('#app_schdID').html();
    	var app_schYear 		= $('#app_schYear').val();
    	var idSearchAchievement = $('#idSearchAchievement').val();
    	var app_schName 		= $('#app_schName').val();
    	var app_mobile 			= $('#cleave-phone').val();
    	var app_appliedDate 	= $('#app_appliedDate').val();
    	var app_appliedFor 		= $('#app_appliedFor').html();
    	var idSearchPosition 	= $('#idSearchPosition').val();
    	var app_atypeID 		= $('#app_atypeID').children(":selected").attr("id");
    	var app_about 			= $('#app_about').val();
    	// alert(app_atypeID);
    	$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"idConfirmationUpdateEmployeeEvent", app_id:app_id, 
	        		app_fname:app_fname, app_lname:app_lname, app_gender:app_gender, 
	        		app_schlID:app_schlID, app_schdID:app_schdID, app_schYear:app_schYear, 
	        		idSearchAchievement:idSearchAchievement, app_schName:app_schName, 
	        		app_mobile:app_mobile, app_appliedDate:app_appliedDate, 
	        		app_appliedFor:app_appliedFor, idSearchPosition:idSearchPosition, 
	        		app_atypeID:app_atypeID, app_about:app_about },
	        success: function(data) {
	        	// alert(data);
	        	if(data == 2){
	        		
	        		$('#idErrorMessage').html("Error : Employee Already Registered!");
		   			$('#idErrorModal').modal('show');
		   			ErrorTimer = 0;

	        	}else{

	        		$('#idConfirmationUpdateEmployee').modal('hide');
	        		$('[data-bs-dismiss="offcanvas"]').click();
	        		$('#loadingTitle').html(data);
		        	$('#dataloading').modal('show');
	        		getEmployee();
	        		getTimeline();
	    			getEmployeeInfo();
	        		ErrorTimer = 0;

	        	}
	        	
	        }
	    });

	});


	$('#idConfirmationRemoveEmployeeEvent').on('click', function() {
		
		var idConfirmationRemoveEmployeeID = $('#idConfirmationRemoveEmployeeID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"idConfirmationRemoveEmployeeEvent", 
	        		idConfirmationRemoveEmployeeID:idConfirmationRemoveEmployeeID  },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idConfirmationRemoveEmployeeTitle').html(data);
	        	getEmployee();
	        	getTimeline();
	    		getEmployeeInfo();
	        	$('#idConfirmationRemoveEmployee').modal('hide');
	        }
	    });
		
	});



	function getTimeline(){
		
		var idAppID = $('#idAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"getTimeline", idAppID:idAppID  },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#Employeetimeline').empty();
                $('#Employeetimeline').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}


	$('#idNewRemark').on('click', function() {
		
		var idAppID = $('#idAppID').html();
		$('#apptl_appIDTemp').val(idAppID);
		$('#apptl_particular').val('');
		$('#idSearchInterviewer').val('');
		$('#apptl_recommendBy').html('0');
		$('#apptl_id').html('0');
		$('#apptl_aremarkID').val('For Initial Interview');
		document.getElementById("apptl_aremarkID").disabled = false;
		document.getElementById("apptl_interviewAt").class = "form-control flatpickr-input";
		// flatpickr-input
		if(idAppID == 0){

			$('#idErrorMessage').html("Data-Relation : Please select Employee!");
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#apptl_id').html('0');
			$('#idActivityTitle').html("New Remark Posting");
			$('#idNewRemarkModal').modal('show');

		}
		
	});


	function getInterviewer(){
		
		var idSearchInterviewer = $('#idSearchInterviewer').val();
		var x = document.getElementById("getInterviewerDiv");

		if(idSearchInterviewer === ""){

			$('#getInterviewer').empty();
			x.style.display = "none";
			$('#apptl_recommendBy').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignment.php',
		        data:{ 	master_key:"getInterviewer", idSearchInterviewer:idSearchInterviewer},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getInterviewer').empty();
						x.style.display = "none";
						$('#apptl_recommendBy').html('0');
					}else{
						x.style.display = "block";
						$('#getInterviewer').empty();
	                	$('#getInterviewer').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchInterviewer').on('input', function() {

		getInterviewer();

	});


	$('#getInterviewer').on('click','a',function(){

	    var idInterviewInfo = $(this).attr('id');
	    var idInterview 	= idInterviewInfo.split("*+*+*");
	    var idKey 			= idInterview[0];
	    var idEmpID 		= idInterview[1];
	    var idEmpName 		= idInterview[2];
	    var idEmpStatus 	= idInterview[3];
	    var idEmpImage 		= idInterview[4];
	    $('#idSearchInterviewer').val(idEmpName);
	    $('#apptl_recommendBy').html(idEmpID);
	    var x = document.getElementById("getInterviewerDiv");
	    x.style.display = "none";
	   
	});


	$('#apptl_SaveUpdate').on('click', function() {
		
		var apptl_id 			= $('#apptl_id').html();
		var idAppID 			= $('#idAppID').html();
		var apptl_aremarkID 	= $('#apptl_aremarkID').children(":selected").attr("id");
		var apptl_interviewAt 	= $('#apptl_interviewAt').val();
		var apptl_particular 	= $('#apptl_particular').val();
		var apptl_recommendBy 	= $('#apptl_recommendBy').html();

		if(idAppID == 0 
			|| apptl_interviewAt === '' 
				|| apptl_particular === '' 
					|| apptl_recommendBy == 0 
						|| apptl_aremarkID === null){

			$('#idErrorMessage').html("Data-Relation : Empty Field not Allowed!");
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idConfirmation').modal('show');

		}

	});

	$('#idConfirmationEvent').on('click', function() {
		
		var apptl_id 			= $('#apptl_id').html();
		var idAppID 			= $('#idAppID').html();
		var apptl_aremarkID 	= $('#apptl_aremarkID').children(":selected").attr("id");
		var apptl_aremarkIDName = $('#apptl_aremarkID').val();
		var apptl_interviewAt 	= $('#apptl_interviewAt').val();
		var apptl_particular 	= $('#apptl_particular').val();
		var apptl_recommendBy 	= $('#apptl_recommendBy').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"idConfirmationEvent", apptl_id:apptl_id, idAppID:idAppID, 
	        		apptl_interviewAt:apptl_interviewAt, apptl_particular:apptl_particular, 
	        		apptl_recommendBy:apptl_recommendBy, apptl_aremarkID:apptl_aremarkID, 
	        		apptl_aremarkIDName:apptl_aremarkIDName },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        if(data == 1){
		        	
		        	$('#idNewRemarkModal').modal('hide');
		        	$('#idConfirmation').modal('hide');
		        	$('#loadingTitle').html("Successfully Transmitted!");
		        	$('#dataloading').modal('show');
		        	ErrorTimer = 0;
		        	getTimeline();
	    			getEmployeeInfo();

		        }else if(data == 2){

		        	$('#idNewRemarkModal').modal('hide');
		        	$('#idConfirmation').modal('hide');
		        	$('#loadingTitle').html("Successfully Altered!");
		        	$('#dataloading').modal('show');
		        	ErrorTimer = 0;
		        	getTimeline();
	    			getEmployeeInfo();

		        }else{

		        	$('#idErrorMessage').html(data);
		        	$('#idErrorModal').modal('show');
		        	$('#idConfirmation').modal('hide');
		        	ErrorTimer = 0;

		        }
       			
	        }
	    });

	});


	$('#Employeetimeline').on('click','a',function(){

	    var Employeetimeline = $(this).attr('id');
	    var apptimeline 	= Employeetimeline.split("*+*+*");
	    var idKey 			= apptimeline[0];
	    var idapptl_id 		= apptimeline[1];
	    var idme_apptlID 	= apptimeline[2];

	    if(idKey === "edit"){

	    	if(idme_apptlID == 0){

	    		$('#apptl_id').html(idapptl_id);
		    	$('#idActivityTitle').html("Alteration Remark Posting");
		    	$.ajax({
			        type: 	'POST',
			        url: 	'../assets/hris.php/core_employment_reAssignment.php',
			        data:{ 	master_key:"EmployeetimelineAlterInformation", idapptl_id:idapptl_id, },
			        success: function(data) {
			        	// alert(data);
				        // console.log(data);
				        var idRemarkInformation = data.split("*+*+*");
				        $('#apptl_appIDTemp').val(idRemarkInformation[0]);
				        $('#apptl_interviewAt').val(idRemarkInformation[1]);
				        $('#apptl_aremarkID').val(idRemarkInformation[2]);
				        $('#apptl_particular').val(idRemarkInformation[3]);
				        $('#apptl_recommendBy').html(idRemarkInformation[4]);
				        $('#idSearchInterviewer').val(idRemarkInformation[5]);
				        document.getElementById("apptl_aremarkID").disabled = true;
			        }
			    });
		    	$('#idNewRemarkModal').modal('show');

	    	}else{

	    		$('#idErrorMessage').html("Data-Relation : Sorry can't Alter Already Hired!");
	        	$('#idErrorModal').modal('show');
	        	ErrorTimer = 0;

	    	}

	    }else if(idKey === "remove"){

	    	if(idme_apptlID == 0){

	    		$('#idConfirmationRemoveTitle').html('Deletion is Ready');
		    	$('#idConfirmationRemoveID').html(idapptl_id);
		    	$('#idConfirmationRemove').modal('show');

	    	}else{

	    		$('#idErrorMessage').html("Data-Relation : Sorry can't Delete Already Hired!");
	        	$('#idErrorModal').modal('show');
	        	ErrorTimer = 0;

	    	}
	    	
	    }
	   
	});

	$('#idConfirmationRemoveEvent').on('click', function() {
		
		var apptl_id = $('#idConfirmationRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"idConfirmationRemoveEvent", apptl_id:apptl_id, },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#idConfirmationRemove').modal('hide');
		        $('#dataloading').modal('show');
		        $('#loadingTitle').html(data);
		        ErrorTimer = 0;
		        getTimeline();
	    		getEmployeeInfo();
       			
	        }
	    });

	});



	// for Employee codes here------------------------------------------->

	$('#idNewEmployee').on('click', function() {
		
		$('#app_id').html('0');
    	$('#app_fname').val('');
    	$('#app_lname').val('');
    	$('#app_schdID').html('0');
    	$('#idSearchAchievement').val('');
    	$('#app_schName').val('');
    	$('#cleave-phone').val('');
    	$('#app_appliedDate').val('');
    	$('#app_appliedFor').html('0');
    	$('#idSearchPosition').val('');
    	$('#app_about').val('');
		$('#idNewEmployeeFormTitle').html('New Employee Information');

	});

	function app_schlID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"app_schlID" },
	        success: function(data) {
	            $('#app_schlID').empty();
				$('#app_schlID').append(data);
	        }
	    });
	}

	function app_schYear(){

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_reAssignment.php',
			data:{	master_key:"app_schYear" },
			success: function(data) {
	            $('#app_schYear').empty();
				$('#app_schYear').append(data);
	        }
		});

	}

	function getAchievement(){
		
		var app_schlID 			= $('#app_schlID').children(":selected").attr("id");
		var idSearchAchievement = $('#idSearchAchievement').val();
		var x = document.getElementById("getAchievementDiv");

		if(idSearchAchievement === ""){

			$('#getAchievement').empty();
			x.style.display = "none";
			$('#app_schdID').html('0');

		}else{

			$('#app_schdID').html('0');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignment.php',
		        data:{ 	master_key:"getAchievement", idSearchAchievement:idSearchAchievement, 
		        		app_schlID:app_schlID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getAchievement').empty();
						x.style.display = "none";
						$('#app_schdID').html('0');
					}else{
						x.style.display = "block";
						$('#getAchievement').empty();
	                	$('#getAchievement').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchAchievement').on('input', function() {

		getAchievement();

	});


	$('#getAchievement').on('click','a',function(){

	    var idAchievementInfo 	= $(this).attr('id');
	    var idAchievement 		= idAchievementInfo.split("*+*+*");
	    var idKey 				= idAchievement[0];
	    var idEmpID 			= idAchievement[1];
	    var idEmpName 			= idAchievement[2];
	    $('#idSearchAchievement').val(idEmpName);
	    $('#app_schdID').html(idEmpID);
	    var x = document.getElementById("getAchievementDiv");
	    x.style.display = "none";
	   
	});


	function getPosition(){
		
		var idSearchPosition = $('#idSearchPosition').val();
		var x = document.getElementById("getPositionDiv");

		if(idSearchPosition === ""){

			$('#getPosition').empty();
			x.style.display = "none";
			$('#app_appliedFor').html('0');

		}else{

			$('#app_appliedFor').html('0');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignment.php',
		        data:{ 	master_key:"getPosition", idSearchPosition:idSearchPosition },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getPosition').empty();
						x.style.display = "none";
						$('#app_appliedFor').html('0');
					}else{
						x.style.display = "block";
						$('#getPosition').empty();
	                	$('#getPosition').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchPosition').on('input', function() {

		getPosition();

	});


	$('#getPosition').on('click','a',function(){

	    var idPositionInfo 	= $(this).attr('id');
	    var idPosition 		= idPositionInfo.split("*+*+*");
	    var idKey 			= idPosition[0];
	    var idEmpID 		= idPosition[1];
	    var idEmpName 		= idPosition[2];
	    $('#idSearchPosition').val(idEmpName);
	    $('#app_appliedFor').html(idEmpID);
	    var x = document.getElementById("getPositionDiv");
	    x.style.display = "none";
	   
	});

	function app_atypeID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignment.php',
	        data:{ 	master_key:"app_atypeID" },
	        success: function(data) {
	            $('#app_atypeID').empty();
				$('#app_atypeID').append(data);
				ErrorTimer = 0;
	        }
	    });
	}



});