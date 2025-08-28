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
	    	$('#modalAlreadyReassignTracker').modal('hide');
	    	
	    }
   	}
   	var datetodayformat = $('#datetodayformat').html();
   	$('#empws_periodStart').val(datetodayformat);
   	$('#dataloadingTitle').html("Please Wait!");
   	$('#dataloading').modal('show');
   	empd_mdepID();
   	showlistofmasterfilereemployee();
   	showlistofmasterfilereassignment();
   	selectlistofmasterfilecompany();

   	function showlistofmasterfilereemployee(){
		
		var empd_empraID 			= $('#empd_empraID').html();
		var searchmasterfilemployee = $('#searchmasterfilemployee').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
	        data:{ 	master_key:"showlistofmasterfilereemployee", searchmasterfilemployee:searchmasterfilemployee, empd_empraID:empd_empraID },
	        success: function(data) {
                if(data == 0){
					$('#EmpID').html('0');
				}else{
					$('#showlistofmasterfilereemployee').empty();
                	$('#showlistofmasterfilereemployee').append(data);
                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
                	ErrorTimer = 0;
				}

	        }
	    });

	}


	$('#searchmasterfilemployee').on('input', function() {

		showlistofmasterfilereemployee();

	});


	$('#showlistofmasterfilereemployee').on('click','a',function(){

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
		        data:{ 	master_key:"retrieveoldemployeedesignation", appID:appID },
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
	    	$('#idNewReassignmentDesignationTitle').html("EMPLOYEE : "+EmpName);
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
	    	$('#idUserPrivilege').val('employee');
		    $('#idNewReassignmentDesignation').modal('show');

	    }else{

		    $('#modalAlreadyReassignTrackerName').html(EmpName);
		    $('#modalAlreadyReassignTrackerImage').html('<img src="'+EmpImage+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
		    $('#modalAlreadyReassignTracker').modal('show');
		    ErrorTimer = 0;

	    }
	    
	});


	function showlistofmasterfilereassignment(){

		var empd_empraID = $('#empd_empraID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
	        data:{ 	master_key:"showlistofmasterfilereassignment", empd_empraID:empd_empraID },
	        success: function(data) {
                if(data == 0){
					$('#EmpID').html('0');
				}else{
					$('#showlistofmasterfilereassignment').empty();
                	$('#showlistofmasterfilereassignment').append(data);
                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
				}
				ErrorTimer = 0;
	        }
	    });

	}

	$('#showlistofmasterfilereassignment').on('click','a',function(){

		
	    var reassignmentdetail 	= $(this).attr('id');
	    var reassignmenttdetail = reassignmentdetail.split("*+*+*");
	    var reassignment_Key 	= reassignmenttdetail[0];
	    var reassignment_ID 	= reassignmenttdetail[1];
	    var reassignment_mpName = reassignmenttdetail[2];
	    var reassignment_AppID 	= reassignmenttdetail[3];
	    var reassignment_Count 	= reassignmenttdetail[4];
	    var reassignment_EmpdID = reassignmenttdetail[5];
	    var reassignment_compID = reassignmenttdetail[6];
	    var reassignment_cName 	= reassignmenttdetail[7];
	    var reassignment_EmpID 	= reassignmenttdetail[8];
	    var reassignment_Date 	= reassignmenttdetail[9];
	    $('#comp_id').html(reassignment_compID);
	    $('#comp_name').html('COMPANY : '+reassignment_cName);
	    $('#emprb_EmpID').html(reassignment_EmpID);
	    $('#emprb_effectiveDate').html(reassignment_Date);
	    
	    if(reassignment_Key === "edit"){

    		$('#empd_id').html(reassignment_EmpdID);
	    	$('#idNewReassignmentDesignationTitle').html("EMPLOYEE : "+reassignment_mpName);
	    	$('#empd_appID').html(reassignment_AppID);
	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
		        data:{ 	master_key:"showlistofmasterfilereassignmentedit", reassignment_EmpdID:reassignment_EmpdID, },
		        success: function(data) {
		        	// alert(data);
			        // console.log(data);
			        var detailsreassignment = data.split("*+*+*");
			        $('#empd_id').html(detailsreassignment[0]);
			        $('#empd_branchFrom').val(detailsreassignment[1]);
			        $('#empws_periodStart').val(detailsreassignment[2]);
			        $('#empd_remark').val(detailsreassignment[3]);
			        $('#empd_branchID').html(detailsreassignment[4]);
			        $('#empd_companyID').html(detailsreassignment[5]);
			        $('#idSearchCompanyBranch').val(detailsreassignment[6]);
			        $('#empd_mposID').html(detailsreassignment[7]);
			        $('#idSearchHiredPosition').val(detailsreassignment[8]);
			        $('#empd_mdepID').val(detailsreassignment[9]);
			        $('#empd_dparticular').val(detailsreassignment[10]);
			        $('#empd_reportedTo').html(detailsreassignment[11]);
			        $('#idSearchreportedTo').val(detailsreassignment[12]);
			        $('#empd_reportedTo2').html(detailsreassignment[13]);
			        $('#idSearchreportedTo2').val(detailsreassignment[14]);
			        $('#empd_Empid').html(detailsreassignment[15]);
			        $('#idUserPrivilege').html(detailsreassignment[16]);
			        // document.getElementById("apptl_aremarkID").disabled = true;
		        }
		    });
		    
		    $('#idNewReassignmentDesignationConfirmationName').html("EMPLOYEE : "+reassignment_mpName);
	    	$('#idNewReassignmentDesignation').modal('show');


	    }else if(reassignment_Key === "remove"){

	    	if(reassignment_Count == 0){

	    		$('#idReAssignmentRemoveEmployeeConfirmationName').html(reassignment_mpName);
	    		$('#idReAssignmentRemoveEmployeeConfirmationTitle').html('deletion is ready');
		    	$('#idReAssignmentRemoveEmployeeConfirmationID').html(reassignment_EmpdID);
		    	$('#idReAssignmentRemoveEmployeeConfirmation').modal('show');

	    	}else{

	    		$('#modalerrorhandlermessage').html("Data-Relation : sorry can't delete already activated!");
	        	$('#modalerrorhandler').modal('show');
	        	ErrorTimer = 0;

	    	}

	    }else if(reassignment_Key === "newbranch"){
	    	
	    	// selectlistofmasterfilecompanyonlyfirstresult();
	    	$('#comp_id').html(reassignment_compID);
	    	listofmasterfilebranchrequest();
	    	$('#selectlistofmasterfilecompany').val(reassignment_cName);
	    	$('#selectlistofmasterfilebranch').val('SELECT YOUR BRANCH');
	    	$('#showlistofmasterfileBranchEmpName').html(reassignment_mpName);
	    	$('#showlistofmasterfileBranchEmpName').html(reassignment_mpName);
	    	$('#showlistofmasterfileBranch').modal('show');
	    	selectlistofmasterfilebranch();

	    }
	   
	});

	$('#idReAssignmentRemoveEmployeeConfirmationEvent').on('click',function(){

		var empd_id 		= $('#idReAssignmentRemoveEmployeeConfirmationID').html();
		var empd_empraID 	= $('#empd_empraID').html();
		var emprb_EmpID 	= $('#emprb_EmpID').html();
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
	        data:{ 	master_key:"showlistofmasterfilereassignmentRemove", empd_id:empd_id, empd_empraID:empd_empraID, emprb_EmpID:emprb_EmpID },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        $('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idReAssignmentRemoveEmployeeConfirmation').modal('hide');
		        showlistofmasterfilereassignment();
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
	    var idCompID 		= idComBranchName[3];
	    $('#idSearchCompanyBranch').val(idBranchName);
	    $('#empd_branchID').html(idBrandID);
	    $('#empd_companyID').html(idCompID);
	    var x = document.getElementById("getCompanyBranchDiv");
	    x.style.display = "none";
	   
	});

	$('#searchmasterfilemployee').on('input', function() {

		showlistofmasterfilereemployee();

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
		        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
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

			$('#modalerrorhandlermessage').html('Data-Relation : Please complete the Details!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else if(empd_reportedTo === empd_reportedTo2){ 

			$('#modalerrorhandlermessage').html('Data-Relation : Reported To must not the same!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else if(empd_reportedTo === empd_appID || empd_appID === empd_reportedTo2){ 

			$('#modalerrorhandlermessage').html('Data-Relation : Employee & Reported To must not the same!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewReassignmentDesignationConfirmationTitle').html("reassignment is ready");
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
		var idUserPrivilege 	= $('#idUserPrivilege').html();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
	        data:{ 	master_key:"idNewReassignmentDesignationConfirmationEvent", empd_id:empd_id, empd_appID:empd_appID, 
	        		empd_empraID:empd_empraID, empd_branchID:empd_branchID, empd_mposID:empd_mposID, empd_mdepID:empd_mdepID, 
	        		empd_dparticular:empd_dparticular, empd_reportedTo:empd_reportedTo, empd_reportedTo2:empd_reportedTo2, 
	        		empd_remark:empd_remark, empd_effectiveDate:empd_effectiveDate, empd_branchFrom:empd_branchFrom, 
	        		empd_Empid:empd_Empid, idUserPrivilege:idUserPrivilege },
	        success: function(data) {
	        	// alert(data);
		        // console.log(data);
		        if(data === "success"){
		        	showlistofmasterfilereemployee();
		        	$('#idNewReassignmentDesignationConfirmation').modal('hide');
		        	$('#dataloadingTitle').html("Successfully Transmitted!");
		        	$('#dataloading').modal('show');
		        	$('#idNewReassignmentDesignation').modal('hide');
		        	showlistofmasterfilereassignment();

		        }else if(data == "alter"){

		        	showlistofmasterfilereemployee();
		        	$('#idNewReassignmentDesignationConfirmation').modal('hide');
		        	$('#dataloadingTitle').html("Successfully Altered!");
		        	$('#dataloading').modal('show');
		        	$('#idNewReassignmentDesignation').modal('hide');
		        	showlistofmasterfilereassignment();

		        }else{

		        	$('#modalerrorhandlermessage').html(data);
		        	$('#modalerrorhandler').modal('show');
		        	$('#idConfirmation').modal('hide');
		        	ErrorTimer = 0;

		        }
       			
	        }
	    });

	});


	function selectlistofmasterfilecompany(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilecompanyonly", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#selectlistofmasterfilecompany').empty();
                $('#selectlistofmasterfilecompany').append(data);
	        }
	    });

	}

	function selectlistofmasterfilecompanyonlyfirstresult(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilecompanyonlyfirstresult", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#comp_id').html(data);
	        }
	    });

	}


	$('#selectlistofmasterfilecompany').change(function(){

		var comp_id = $('#selectlistofmasterfilecompany').children(":selected").attr("id");
		$('#comp_id').html(comp_id);
		selectlistofmasterfilebranch();
		listofmasterfilebranchrequest();

	});


	function selectlistofmasterfilebranch(){

		var comp_id = $('#comp_id').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilebranch", comp_id:comp_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#selectlistofmasterfilebranch').empty();
                $('#selectlistofmasterfilebranch').append(data);
	        }
	    });

	}


	$('#newsubmitmasterfilebranch').on('click',function(){

   		var comp_id 			= $('#selectlistofmasterfilecompany').children(":selected").attr("id");
   		var empd_empraID 		= $('#empd_empraID').html();
   		var branch_id 			= $('#selectlistofmasterfilebranch').children(":selected").attr("id");
   		var emprb_EmpID 		= $('#emprb_EmpID').html();
   		var emprb_effectiveDate = $('#emprb_effectiveDate').html();

   		if(branch_id == 0){

   			$('#modalerrorhandlermessage').html("Data-Relation : Sorry Error, Please select branch!");
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

   		}else{

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
				data: 	{ master_key: "newsubmitmasterfilebranch", comp_id:comp_id, branch_id:branch_id, emprb_EmpID:emprb_EmpID, 
						emprb_effectiveDate:emprb_effectiveDate, empd_empraID:empd_empraID},
				success: function(data){
					// alert(data);
					// console.log(data);
					if(data == 1){
						$('#dataloadingTitle').html("Successfully Transmitted!");
						$('#dataloading').modal('show');
						ErrorTimer = 0;
						listofmasterfilebranchrequest();
					}else if(data == 2){
						$('#modalerrorhandlermessage').html("Data-Relation : Duplicate Branch not Allowed!");
						$('#modalerrorhandler').modal('show');
						ErrorTimer = 0;
					}

				}

			});
   		}

   	});

   	$('#closesubmitmasterfilebranch').on('click',function(){
   		$('#selectlistofmasterfilecompany').val("SELECT YOUR COMPANY");
   		showlistofmasterfilereassignment();
   		selectlistofmasterfilebranch();
   	});

	function listofmasterfilebranchrequest() {

   		var comp_id 			= $('#comp_id').html();
   		var empd_empraID 		= $('#empd_empraID').html();
   		// var comp_id 			= $('#selectlistofmasterfilecompany').children(":selected").attr("id");
   		var emprb_EmpID 		= $('#emprb_EmpID').html();
   		var emprb_effectiveDate = $('#emprb_effectiveDate').html();

   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
	        data:{ 	master_key:"listofmasterfilebranchrequest", comp_id:comp_id, empd_empraID:empd_empraID, 
	        		emprb_EmpID:emprb_EmpID, emprb_effectiveDate:emprb_effectiveDate, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	            $('#listofmasterfilebranchrequest').empty();
				$('#listofmasterfilebranchrequest').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

   	}


   	$('#listofmasterfilebranchrequest').on('click','a',function(){

   		var requestbranch 	= $(this).attr('id').split('*+*+*');
   		var reqbranch_Key 	= requestbranch[0];
   		var reqbranch_ID 	= requestbranch[1];
   		var reqbranch_Name 	= requestbranch[2];

   		$('#modallistofmasterfileBranchRemoveID').html(reqbranch_ID);
   		$('#modallistofmasterfileBranchRemoveTitle').html(reqbranch_Name);
   		$('#modallistofmasterfileBranchRemove').modal('show');
   		
   	});


   	$('#modallistofmasterfileBranchRemoveEvent').on('click',function(){

   		var emprb_id = $('#modallistofmasterfileBranchRemoveID').html();
   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_reAssignmentEmployee.php',
			data: 	{ master_key: "modallistofmasterfileBranchRemoveEvent", emprb_id:emprb_id },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#modallistofmasterfileBranchRemove').modal('hide');
				listofmasterfilebranchrequest();

			}

		});
   		
   	});












});