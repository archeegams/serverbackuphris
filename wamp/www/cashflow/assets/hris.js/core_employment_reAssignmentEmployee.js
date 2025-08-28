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
	    	$('#modalAlreadyReassignTracker').modal('hide');
	    	
	    }
   	}
   	var datetodayformat = $('#datetodayformat').html();
   	$('#empws_periodStart').val(datetodayformat);
   	$('#dataloading').modal('show');
   	empd_mdepID();
   	getEmployee();
   	listofEmployeeReassign();

   	function getEmployee(){
		
		var empd_empraID 			= $('#empd_empraID').html();
		var idSearchEmployee 	= $('#idSearchEmployee').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
	        data:{ 	master_key:"getEmployee", idSearchEmployee:idSearchEmployee, empd_empraID:empd_empraID },
	        success: function(data) {
                if(data == 0){
					$('#EmpID').html('0');
				}else{
					$('#getEmployee').empty();
                	$('#getEmployee').append(data);
                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
				}

	        }
	    });

	}

	$('#idSearchEmployee').on('input', function() {

		getEmployee();

	});


	$('#getEmployee').on('click','a',function(){

	    var idEmployeeTemp 	= $(this).attr('id');
	    var idEmployee 		= idEmployeeTemp.split("*+*+*");
	    var idEmpsKey 		= idEmployee[0];
	    var Empid			= idEmployee[1];
	    var appID			= idEmployee[2];
	    var EmpName			= idEmployee[3];
	    var EmpImage		= idEmployee[4];
	    var ReAssignCount	= idEmployee[5];

	    if(ReAssignCount == 0){
	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
		        data:{ 	master_key:"getEmployeeOldDesignation", appID:appID },
		        success: function(data) {
		        	$('#empd_branchFrom').val(data);
		        }
		    });
		    
		    // $('#empws_periodStart').val(datetodayformat);
		    $('#empd_id').html('0');
	    	$('#empd_appID').html(appID);
	    	$('#empd_Empid').html(Empid);
	    	$('#idNewReassignmentDesignationConfirmationName').html(EmpName);
	    	$('#empd_mdepID').val("Select Your Department");
	    	$('#idNewReassignmentDesignationTitle').html("Employee : "+EmpName);
	    	$('#empd_branchID').html('0');
	    	$('#empd_companyID').html('0');
	    	$('#idSearchCompanyBranch').val('');
	    	$('#empd_mposID').html('0');
	    	$('#idSearchHiredPosition').val('');
	    	$('#empd_dparticular').val('');
	    	$('#empd_reportedTo').html('0');
	    	$('#idSearchreportedTo').val('');
	    	$('#empd_reportedTo2').html('0');
	    	$('#idSearchreportedTo2').val('');
		    $('#idNewReassignmentDesignation').modal('show');

	    }else{

		    $('#modalAlreadyReassignTrackerName').html(EmpName);
		    $('#modalAlreadyReassignTrackerImage').html('<img src="'+EmpImage+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
		    $('#modalAlreadyReassignTracker').modal('show');
		    ErrorTimer = 0;

	    }
	    
	});


	function listofEmployeeReassign(){

		var empd_empraID = $('#empd_empraID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
	        data:{ 	master_key:"listofEmployeeReassign", empd_empraID:empd_empraID },
	        success: function(data) {
                if(data == 0){
					$('#EmpID').html('0');
				}else{
					$('#listofEmployeeReassign').empty();
                	$('#listofEmployeeReassign').append(data);
                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
				}
				ErrorTimer = 0;
	        }
	    });

	}

	$('#listofEmployeeReassign').on('click','a',function(){

	    var empReassignInfo 	= $(this).attr('id');
	    var empReassignDetails 	= empReassignInfo.split("*+*+*");
	    var empReassignKey 		= empReassignDetails[0];
	    var empReassignID 		= empReassignDetails[1];
	    var empReassignName 	= empReassignDetails[2];
	    var empReassignAppID 	= empReassignDetails[3];
	    var empReassignCount 	= empReassignDetails[4];
	    var empReassignEmpdID 	= empReassignDetails[5];
	    
	    if(empReassignKey === "edit"){

    		$('#empd_id').html(empReassignEmpdID);
	    	$('#idNewReassignmentDesignationTitle').html("Employee : "+empReassignName);
	    	$('#empd_appID').html(empReassignAppID);
	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
		        data:{ 	master_key:"listofEmployeeReassignEdit", empReassignEmpdID:empReassignEmpdID, },
		        success: function(data) {
		        	// alert(data);
			        // console.log(data);
			        var idReassignInfo = data.split("*+*+*");
			        $('#empd_id').html(idReassignInfo[0]);
			        $('#empd_branchFrom').val(idReassignInfo[1]);
			        $('#empws_periodStart').val(idReassignInfo[2]);
			        $('#empd_remark').val(idReassignInfo[3]);
			        $('#empd_branchID').html(idReassignInfo[4]);
			        $('#empd_companyID').html(idReassignInfo[5]);
			        $('#idSearchCompanyBranch').val(idReassignInfo[6]);
			        $('#empd_mposID').html(idReassignInfo[7]);
			        $('#idSearchHiredPosition').val(idReassignInfo[8]);
			        $('#empd_mdepID').val(idReassignInfo[9]);
			        $('#empd_dparticular').val(idReassignInfo[10]);
			        $('#empd_reportedTo').html(idReassignInfo[11]);
			        $('#idSearchreportedTo').val(idReassignInfo[12]);
			        $('#empd_reportedTo2').html(idReassignInfo[13]);
			        $('#idSearchreportedTo2').val(idReassignInfo[14]);
			        $('#empd_Empid').html(idReassignInfo[15]);

			        // document.getElementById("apptl_aremarkID").disabled = true;
		        }
		    });
		    
		    $('#idNewReassignmentDesignationConfirmationName').html("Employee : "+empReassignName);
	    	$('#idNewReassignmentDesignation').modal('show');


	    }else if(empReassignKey === "remove"){

	    	if(empReassignCount == 0){

	    		$('#idReAssignmentRemoveEmployeeConfirmationName').html("Employee : "+empReassignName);
	    		$('#idReAssignmentRemoveEmployeeConfirmationTitle').html('Deletion is Ready');
		    	$('#idReAssignmentRemoveEmployeeConfirmationID').html(empReassignEmpdID);
		    	$('#idReAssignmentRemoveEmployeeConfirmation').modal('show');

	    	}else{

	    		$('#idErrorMessage').html("Data-Relation : Sorry can't Delete Already Published");
	        	$('#idErrorModal').modal('show');
	        	ErrorTimer = 0;

	    	}
	    	
	    }
	   
	});

	$('#idReAssignmentRemoveEmployeeConfirmationEvent').on('click',function(){

		var empd_id = $('#idReAssignmentRemoveEmployeeConfirmationID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
	        data:{ 	master_key:"listofEmployeeReassignRemove", empd_id:empd_id },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idReAssignmentRemoveEmployeeConfirmation').modal('hide');
		        listofEmployeeReassign();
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
			$('#empd_companyID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
		        data:{ 	master_key:"getCompanyBranch", idSearchCompanyBranch:idSearchCompanyBranch},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getCompanyBranch').empty();
						x.style.display = "none";
						$('#empd_branchID').html('0');
						$('#empd_companyID').html('0');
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
	    var idComBranchName = idCompBranch.split("*+*+*");
	    var idKey 			= idComBranchName[0];
	    var idBrandID 		= idComBranchName[1];
	    var idBranchName 	= idComBranchName[2];
	    var idCompID 		= idComBranchName[2];
	    $('#idSearchCompanyBranch').val(idBranchName);
	    $('#empd_branchID').html(idBrandID);
	    $('#empd_companyID').html(idCompID);
	    var x = document.getElementById("getCompanyBranchDiv");
	    x.style.display = "none";
	   
	});

	$('#idSearchEmployee').on('input', function() {

		getEmployee();

	});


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
		        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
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

	$('#idSearchHiredPosition').on('input', function() {

		getHiredPosition();

	});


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

	});


	function empd_mdepID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
	        data:{ 	master_key:"empd_mdepID" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#empd_mdepID').empty();
                $('#empd_mdepID').append(data);
	        }
	    });

	}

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
		        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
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
		        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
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


	$('#idNewReassignmentDesignationSave').on('click',function(){

		var empd_id 			= $('#empd_id').html();
		var empd_appID 			= $('#empd_appID').html();
		var empd_empraID 		= $('#empd_empraID').html();
		var empd_branchID 		= $('#empd_branchID').html();
		var empd_mposID 		= $('#empd_mposID').html();
		var empd_mdepID 		= $('#empd_mdepID').children(":selected").attr("id");
		var empd_dparticular 	= $('#empd_dparticular').val();
		var empd_reportedTo 	= $('#empd_reportedTo').html();
		var empd_reportedTo2 	= $('#empd_reportedTo2').html();
		var empd_effectiveDate 	= $('#empws_periodStart').val();
		var empd_remark 		= $('#empd_remark').val();
		var empd_branchFrom 	= $('#empd_branchFrom').val();
		
		if(empd_empraID == 0
				|| empd_branchID == 0 
					|| empd_mposID == 0 
						|| empd_mdepID == 0 || empd_mdepID == null
							|| empd_reportedTo == 0 || empd_effectiveDate === "" || empd_remark === "" 
								|| empd_remark == null || empd_branchFrom === ""){

			$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else if(empd_reportedTo === empd_reportedTo2){ 

			$('#idErrorMessage').html('Data-Relation : Reported To must not the same!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else if(empd_reportedTo === empd_appID || empd_appID === empd_reportedTo2){ 

			$('#idErrorMessage').html('Data-Relation : Employee & Reported To must not the same!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewReassignmentDesignationConfirmationTitle').html("ReAssignment is Ready");
			$('#idNewReassignmentDesignationConfirmation').modal('show');

		}

	});


	$('#idNewReassignmentDesignationConfirmationEvent').on('click', function() {
		
		var empd_id 			= $('#empd_id').html();
		var empd_Empid 			= $('#empd_Empid').html();
		var empd_appID 			= $('#empd_appID').html();
		var empd_empraID 		= $('#empd_empraID').html();
		var empd_branchID 		= $('#empd_branchID').html();
		var empd_mposID 		= $('#empd_mposID').html();
		var empd_mdepID 		= $('#empd_mdepID').children(":selected").attr("id");
		var empd_dparticular 	= $('#empd_dparticular').val();
		var empd_reportedTo 	= $('#empd_reportedTo').html();
		var empd_reportedTo2 	= $('#empd_reportedTo2').html();
		var empd_remark 		= $('#empd_remark').val();
		var pdTempStart 		= new Date($('#empws_periodStart').val());
		var getmonthStart 		= pdTempStart.getMonth() + 1;
		var empd_effectiveDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		var empd_branchFrom 	= $('#empd_branchFrom').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
	        data:{ 	master_key:"idNewReassignmentDesignationConfirmationEvent", empd_id:empd_id, empd_appID:empd_appID, 
	        		empd_empraID:empd_empraID, empd_branchID:empd_branchID, empd_mposID:empd_mposID, empd_mdepID:empd_mdepID, 
	        		empd_dparticular:empd_dparticular, empd_reportedTo:empd_reportedTo, empd_reportedTo2:empd_reportedTo2, 
	        		empd_remark:empd_remark, empd_effectiveDate:empd_effectiveDate, empd_branchFrom:empd_branchFrom, 
	        		empd_Empid:empd_Empid },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        if(data === "success"){
		        	$('#idNewReassignmentDesignationConfirmation').modal('hide');
		        	$('#loadingTitle').html("Successfully Transmitted!");
		        	$('#dataloading').modal('show');
		        	$('#idNewReassignmentDesignation').modal('hide');
		        	ErrorTimer = 0;
		        	listofEmployeeReassign();

		        }else if(data == "alter"){

		        	$('#idNewReassignmentDesignationConfirmation').modal('hide');
		        	$('#loadingTitle').html("Successfully Altered!");
		        	$('#dataloading').modal('show');
		        	$('#idNewReassignmentDesignation').modal('hide');
		        	ErrorTimer = 0;
		        	listofEmployeeReassign();

		        }else{

		        	$('#idErrorMessage').html(data);
		        	$('#idErrorModal').modal('show');
		        	$('#idConfirmation').modal('hide');
		        	ErrorTimer = 0;

		        }
       			
	        }
	    });

	});
























});