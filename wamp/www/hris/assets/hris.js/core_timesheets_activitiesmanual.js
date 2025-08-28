$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });
   	
   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 3){
	    	$('#modalerrorhandler').modal('hide');
	    	$('#dataloading').modal('hide');

	    }
   	}

   	var datetodayformat = $('#datetodayformat').html();
   	var latestDate 		= $('#latestDate').html();
   	
   	$('#dataloadingTitle').html("Please Wait!");
   	$('#dataloading').modal('show');
   	// get_hiredYear();
   	// idPeriodCoverClosed(); //closed
   	idPeriodCoverOpen();
   	idTimekeepingRemark();
   	idTimekeepingTrackingCategory();
   	listofmasterfileactivitycategoryManual();
   	listofmasterfileactivitycategory();

   	function idPeriodCoverOpen(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showtimekeepingperiodcoverHistoryopencover" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var idPC = data.split("*+*+*");
                $('#periodstart').html(idPC[0]);
                $('#periodend').html(idPC[1]);
                $('#trapPeriodStart').html(idPC[2]);
                $('#trapPeriodEnd').html(idPC[3]);
                ErrorTimer = 0;
	        }
	    });

	}

	function idPeriodCoverClosed(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showtimekeepingperiodcoverHistory" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var idPC = data.split("*+*+*");
                $('#periodstart').html(idPC[0]);
                $('#periodend').html(idPC[1]);
                $('#trapPeriodStart').html(idPC[2]);
                $('#trapPeriodEnd').html(idPC[3]);
                ErrorTimer = 0;
	        }
	    });

	}

   	function idTimekeepingRemark(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idTimekeepingRemark" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                $('#ta_mtkrID').empty();
                $('#ta_mtkrID').append(data);
                getfirsttrackingcategory();
	        }
	    });

	}

	function getfirsttrackingcategory(){
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"getfirsttrackingcategory" },
	        success: function(data) {
	        	var x = document.getElementById("onetimedivision");
				var y = document.getElementById("twotimedivision");
		   		if(data == 0){
		   			x.style.display = "none";
		   			y.style.display = "none";
		   		}else if(data == 1){
		   			x.style.display = "block";
		   			y.style.display = "none";
		   		}else if(data == 2){
		   			x.style.display = "none";
		   			y.style.display = "block";
		   		}
	        	$('#tktr_mtkthIDlogs').html(data);
	        }
	    });
	}
   	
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
		        url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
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

		$('#dataloading').modal('show');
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
	    var comp_name		= idEmployee[10];
	    var branch_name		= idEmployee[11];
	    var getempRate		= idEmployee[12];
	    var me_gender		= idEmployee[13];
	    var getCivilStatus	= idEmployee[14];
	    var empsperiodDate	= idEmployee[15];
	    var comp_id			= idEmployee[16];
	    var epos_mposID		= idEmployee[17];
	    var branch_id		= idEmployee[18];
	    
	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID);
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-info ms-1"></i></h5>');
	    $('#idEmpNameOnly').html(idEmpName);
	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	    $('#idEmpCompanyID').html(idEmpCompanyID);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#idSearchEmployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#me_gender').html(me_gender);
	    $('#comp_id').html(comp_id);
	    $('#branch_id').html(branch_id);
	    $('#epos_mposID').html(epos_mposID);
	    $('#getCivilStatus').html(getCivilStatus);
	    $('#empsperiodDate').html(empsperiodDate);
	    $('#idCompanyBranchRate').html(comp_name+' • '+branch_name+' • '+getempRate);
	    var x = document.getElementById("listofmasterfileemployeeDivision");
	    x.style.display = "none";
	    $('#idtamtkaID').html('0');
	    get_hiredYear();
	    listofmasterfileactivitycategory();

	});

	function get_hiredYear() {

		var EmpID 		= $('#idEmpID').html();
		var me_appID 	= $('#EmpAppID').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
			data: 	{ master_key: "get_hiredYear", EmpID:EmpID, me_appID:me_appID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#spanofyears').empty();
				$('#spanofyears').append(data);
				get_authEmpID();
			}

		});

   	}

   	function listofmasterfileactivitycategory(){

		// var me_gender 		= $('#me_gender').html();
		// var getCivilStatus 	= $('#getCivilStatus').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfileactivitycategory"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#listofmasterfileactivitycategory').empty();
				$('#listofmasterfileactivitycategory').append(data);
			}

		});

   	}

   	function listofmasterfileactivitycategoryManual() {

		// var me_gender 		= $('#me_gender').html();
		// var getCivilStatus 	= $('#getCivilStatus').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfileactivitycategoryManual"},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idActivitiesDropDown').empty();
				$('#idActivitiesDropDown').append(data);
			}

		});

   	}

   	$('#listofmasterfileactivitycategory').change(function(){

   		var EmpID 	= $('#idEmpID').html();
   		if(EmpID == 0){

			$('#modalerrorhandlermessage').html("Data-Relation : please search employee to view list of activities");
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

   		}else{

   			var idActivities 	= $('#listofmasterfileactivitycategory').children(":selected").attr("id");
	   		var idActivitiesArr = idActivities.split("*+*+*");
	   		$('#idtamtkaID').html(idActivitiesArr[1]);
	   		$('#dataloadingTitle').html("Please Wait!");
	   		$('#dataloading').modal('show');
	   		get_authEmpID();

   		}

   	});

   	// var idActivitiesDropDown 	= $('#idActivitiesDropDown').children(":selected").attr("id");
   	// 	var idActivitiesDropTemp 	= idActivitiesDropDown.split("*+*+*");
   	// 	var idActivitiesCode 		= idActivitiesDropTemp[0];
   	// 	var idActivitiesID 			= idActivitiesDropTemp[1];
   	// 	var idActivitiesCategory 	= idActivitiesDropTemp[2];
   	// 	var EmpID 			= $('#idEmpID').html();
	// 	var me_appID 		= $('#EmpAppID').html();
   	// 	var EmpParticular 	= $('#idEmploymentStatusParticular').html();

   	// 	if(EmpID == 0){

   	// 		ErrorTimer = 0;
   	// 		$('#modalerrorhandlermessage').html("Data-Relation : Please select Employee before to Continue!");
	// 		$('#modalerrorhandler').modal('show');

   	// 	}else{

   	// 		if(EmpParticular === "Active" || EmpParticular === "Transferred"){

	// 			var idActivitiesDropDownNm 	= $('#idActivitiesDropDown').val();
	// 	   		$('#idActivityTitle').html("Event : " + idActivitiesDropDownNm);
	// 	   		$('#ta_EventName').html(idActivitiesDropDownNm);
	// 	   		$('#ta_mtkaID').html(idActivitiesID);
	// 	   		$('#ta_mtkaCode').html(idActivitiesCode);
	// 	   		$('#hr_remark').val(idActivitiesCategory);
	// 	   		$('#ta_mtkrID').val("PERSONAL MATTERS");
	// 	   		$('#ta_id').html("0");
	// 	   		$('#ta_particular').val("");
	// 	   		$('#ta_address').val("");
	// 	   		$('#hr_particular').val("");
	// 	   		$('#ta_approvedBy').html("0");
	// 	   		$('#idSearchapprovedby').val("");
		   		
	// 	   		$('#ta_periodStart').val(datetodayformat);
	// 	   		$('#ta_periodEnd').val(datetodayformat);
	// 	   		$('#idNewActivities').modal('show');

	// 		}else{

				// $('#modalerrorhandlermessage').html('Data-Relation : Sorry for any inconvenience, we are unable to accommodate that request, '+
	   			// 								'employee is no longer connected to the company. Status : '+EmpParticular);
	// 			$('#modalerrorhandler').modal('show');
	// 			ErrorTimer = 0;

	// 		}
   	// 	}

   	function idActivitiesDropDown() {

   		var me_gender 				= $('#me_gender').html();
		var getCivilStatus 			= $('#getCivilStatus').html();
   		var idRemainingActivities 	= $('#remaining_activities').html();
   		var idRemainingBirthday 	= $('#current_birthday').html();
   		var idRemainingAnniversary	= $('#current_anniversary').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
			data: 	{ master_key: "idActivitiesDropDown", idRemainingActivities:idRemainingActivities, 
					idRemainingBirthday:idRemainingBirthday, idRemainingAnniversary:idRemainingAnniversary, 
					me_gender:me_gender, getCivilStatus:getCivilStatus, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idActivitiesDropDown').empty();
				$('#idActivitiesDropDown').append(data);
				ErrorTimer = 0;
			}

		});
   	}

   	$('#idActivitiesDropDown').change(function(){

		var idActivitiesDropDown 	= $('#idActivitiesDropDown').children(":selected").attr("id");
		var idActivitiesDropTemp 	= idActivitiesDropDown.split("*+*+*");
		var idActivitiesCode 		= idActivitiesDropTemp[0];
		var idActivitiesID 			= idActivitiesDropTemp[1];
		var idActivitiesCategory 	= idActivitiesDropTemp[2];

		var idActivitiesDropDownNm 	= $('#idActivitiesDropDown').val();
   		$('#idActivityTitle').html("Event : " + idActivitiesDropDownNm);
   		$('#ta_EventName').html(idActivitiesDropDownNm);
   		$('#ta_mtkaID').html(idActivitiesID);
   		$('#ta_mtkaCode').html(idActivitiesCode);
   		$('#ta_remark').html(idActivitiesCategory);
   		if(idActivitiesCategory === "all"){
   			$('#hr_remark').val("cancelled");
   		}else{
   			$('#hr_remark').val(idActivitiesCategory);
   		}

   	});

   	function get_authEmpID() {

   		var ta_mtkaID 		= $('#idtamtkaID').html();
   		var EmpID 			= $('#idEmpID').html();
   		var compID 			= $('#comp_id').html();
		var me_appID 		= $('#EmpAppID').html();
   		var YearSelect 		= $('#spanofyears').val();
   		var idPeriodStart 	= $('#periodstart').html();
   		var pdTempStart 	= new Date($('#trapPeriodEnd').html());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var trapPeriodEnd 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		var pdTempStart 	= new Date($('#trapPeriodStart').html());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var trapPeriodStart = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
			data: 	{ master_key: "get_authEmpID", YearSelect:YearSelect, EmpID:EmpID, me_appID:me_appID, 
					ta_mtkaID:ta_mtkaID, idPeriodStart:idPeriodStart, trapPeriodEnd:trapPeriodEnd, 
					trapPeriodStart:trapPeriodStart, compID:compID },
			success: function(data){
				// alert(data);
				// console.log(data);
				var activities_n = data.split("*+*+*");
				$('#total_activities').html(activities_n[0]);
				$('#current_activities').html(activities_n[1]);
				$('#remaining_activities').html(activities_n[2]);
				$('#current_birthday').html(activities_n[3]);
				$('#current_anniversary').html(activities_n[4]);
				// $('#timesheetactivities').empty();
				// $('#timesheetactivities').append(activities_n[5]);
				$('#timesheetactivitieslist').empty();
				$('#timesheetactivitieslist').append(activities_n[5]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
				// idActivitiesDropDown();
				tuo_category();
			}

		});

   	}

   	$('#timesheetactivitieslist').on('click','a', function(){

   		var timesheetactivitieslist = $(this).attr("id");
   		var timesheetactivities 	= timesheetactivitieslist.split("*#*#*");
   		var idtimesheetActivityKey 	= timesheetactivities[0];
   		var idtimesheetActivityID 	= timesheetactivities[1];
   		var idtimesheetActivitySer 	= timesheetactivities[2];
   		var idtimesheetMActivityID 	= timesheetactivities[3];
   		var idtimesheetFilingID 	= timesheetactivities[4];

   		$('#idtimesheetFilingID').html(idtimesheetFilingID);

   		if(idtimesheetActivityKey === "cancel"){

   			$('#idConfirmEventTitle').html("Cancellation is Ready");
   			$('#idCancelActivityID').html(idtimesheetActivityID);
   			$('#idtimesheetActivitySer').html(idtimesheetActivitySer);
   			$('#idCancelConfirmation').modal('show');

   		}else if(idtimesheetActivityKey === "Edit"){

   			if(idtimesheetMActivityID == 21 || idtimesheetMActivityID == 22){

   				$('#idUnderOvertimeTitle').html('Event : '+idtimesheetActivitySer);
	   			$('#tuo_categoryEventName').html(idtimesheetActivitySer);
	   			$.ajax({
					type: 	'POST',
					url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
					data: 	{ master_key: "timesheetactivitiesUOTEdit", tou_id:idtimesheetActivityID },
					success: function(data){
						// alert(data);
						// console.log(data);
						var activities_n = data.split("*+*+*");
						$('#tuo_particular').val(activities_n[0]);
						$('#tuo_periodStartDate').val(activities_n[1]);
						$('#tuo_periodEndDate').val(activities_n[2]);
						$('#tuo_periodStartTime').val(activities_n[3]);
						// $('#cleave-time-format').val(activities_n[3]);
						
						$('#tuo_periodEndTime').val(activities_n[4]);
						$('#tuo_consume').val(activities_n[5]);
						$('#tuo_breakDeduction').val(activities_n[6]);
						$('#tuo_category').val(activities_n[12]);
						$('#tuo_postedNotation').val(activities_n[8]);
						$('#tuo_postedRemark').val(activities_n[9]);
						$('#tuo_approvedBy').html(activities_n[10]);
						$('#idSearchapprovedbyTUO').val(activities_n[11]);
						$('#tuo_categoryEventName').html(activities_n[12]);
						$('#tuo_categoryID').html(activities_n[13]);
						$('#tuo_categoryCode').html(activities_n[7]);
						// alert(activities_n[3]+' • '+activities_n[4]);
						
					}
				});

	   			$('#tou_id').html(idtimesheetActivityID);
   				$('#idNewUnderOvertime').modal('show');


   			}else if(idtimesheetMActivityID == 20){

				// suspension here 


			}else if(idtimesheetMActivityID == 10){

				// tracking slip code here

				$('#idNewTrackingSlipTitle').html("Event : Tracking Slip");
				$.ajax({
					type: 	'POST',
					url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
					data: 	{ master_key: "timesheetactivitiesTrackingSlipEdit", tktr_id:idtimesheetActivityID },
					success: function(data){
						// alert(data);
						// console.log(data);
						var activities_n = data.split("*+*+*");
						$('#tktr_particular').val(activities_n[0]);
				   		$('#tktr_hrRemarks').val(activities_n[1]);
				   		$('#tktr_hrNotation').val(activities_n[2]);
				   		$('#tktr_approvedBy').html(activities_n[3]);
				   		$('#idSearchapprovedbyTracking').val(activities_n[4]);
				   		$('#tktr_periodDate').val(activities_n[5]);
				   		$('#tktr_mtkthIDlogs').html(activities_n[6]);
				   		// alert(activities_n[10]);

				   		var x = document.getElementById("onetimedivision");
						var y = document.getElementById("twotimedivision");
				   		if(activities_n[6] == 0){
				   			x.style.display = "none";
				   			y.style.display = "none";
				   			$('#two_startperiodTime').val(activities_n[7]);
				   			$('#two_endperiodTime').val(activities_n[8]);
				   		}else if(activities_n[6] == 1){
				   			x.style.display = "block";
				   			y.style.display = "none";
				   			$('#one_periodTime').val(activities_n[7]);
				   			$('#two_endperiodTime').val(activities_n[8]);
				   		}else if(activities_n[6] == 2){
				   			x.style.display = "none";
				   			y.style.display = "block";
				   			$('#two_startperiodTime').val(activities_n[7]);
				   			$('#two_endperiodTime').val(activities_n[8]);
				   		}
				   		$('#two_periodTotal').val(activities_n[9]);
				   		$('#tktr_mtkthID').val(activities_n[10]);
					}
				});

				$('#tktr_id').html(idtimesheetActivityID);
   				$('#idNewTrackingSlipForm').modal('show');

			}else{

				
	   			$('#idActivityTitle').html('Event : '+idtimesheetActivitySer);
	   			$('#ta_EventName').html(idtimesheetActivitySer);
	   			$.ajax({
					type: 	'POST',
					url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
					data: 	{ master_key: "timesheetactivitiesEdit", ta_id:idtimesheetActivityID },
					success: function(data){
						// alert(data);
						// console.log(data);
						var activities_n = data.split("*+*+*");
						$('#ta_particular').val(activities_n[0]);
						$('#ta_periodStart').val(activities_n[1]);
						$('#ta_periodEnd').val(activities_n[2]);
						if(activities_n[3] === "0.5"){
							$('#ta_periodDaysDropDown').val("Half Day");
						}else{
							$('#ta_periodDaysDropDown').val("Whole Day");
						}

						if(activities_n[3] > 1){
							document.getElementById("ta_periodDaysDropDown").disabled = true;
							$('#ta_periodDaysDropDown').val("Whole Day");
						}else{
							document.getElementById("ta_periodDaysDropDown").disabled = false;
						}
						$('#ta_periodDays').val(activities_n[3]);
						$('#ta_address').val(activities_n[4]);
						$('#ta_approvedBy').html(activities_n[5]);
						$('#idSearchapprovedby').val(activities_n[6]);
						$('#ta_mtkrID').val(activities_n[7]);
						$('#hr_remark').val(activities_n[8]);
						$('#hr_particular').val(activities_n[9]);
						$('#ta_mtkaCode').html(activities_n[10]);
						$('#ta_mtkaID').html(activities_n[11]);
						$('#ta_remark').html(activities_n[12]);
						// $('#idActivitiesDropDown').val(activities_n[13]);
						$('#idActivitiesDropDown').val(idtimesheetActivitySer);
						
					}
				});
				
				$('#ta_id').html(idtimesheetActivityID);
	   			$('#idNewActivities').modal('show');

			}

		}else if(idtimesheetActivityKey === "changeapproval"){

			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
				data: 	{ master_key: "changeapproval", ntka_taID:idtimesheetActivityID, ntka_mtkaID:idtimesheetMActivityID, 
						position:idtimesheetActivitySer },
				success: function(data){
					// alert(data);
					// console.log(data);
					var data = data.split("*+*+*");
					$('#idmodalactivitychangeofdesignationntkaID').html(data[0]);
					$('#idmodalactivitychangeofdesignationPositionID').html(data[1]);
					$('#idmodalactivitychangeofdesignationsearch').val(data[2]);
					$('#idmodalactivitychangeofdesignationRemoveConfirmationTitle').html("Remove Designation Approval :<br/>"+data[2]);
					// $('#idmodalactivitychangeofdesignationncompID').html(data[3]);
					var x = document.getElementById("idmodalactivitychangeofdesignationsearchdivision");
					x.style.display = "none";
				}
			});

			var y = document.getElementById("idmodalactivitychangeofdesignationRemove");
			if(idtimesheetFilingID == 1){
				y.style.display = "none";
			}else{
				if(idtimesheetActivitySer == 0){
					y.style.display = "none";
				}else{
					y.style.display = "block";
				}
					
			}

			$('#idmodalactivitychangeofdesignationName').html("Search Approver Name");
   			$('#idmodalactivitychangeofdesignationTitle').html("Change of Designation Approval");
   			$('#idmodalactivitychangeofdesignationID').html(idtimesheetActivityID);
   			$('#idmodalactivitychangeofdesignationmtkaID').html(idtimesheetMActivityID);
   			$('#idmodalactivitychangeofdesignationtally').html(idtimesheetFilingID);
   			$('#idmodalactivitychangeofdesignationold').html(idtimesheetActivitySer);
   			$('#idmodalactivitychangeofdesignation').modal('show');
   		
   		}  		

   	});

   	$('#idCancelConfirmationEvent').on('click', function(){

   		var idCancelActivityID = $('#idCancelActivityID').html();
   		$('#dataloading').modal('show');
   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
			data: 	{ master_key: "idCancelConfirmationEvent", idCancelActivityID:idCancelActivityID },
			success: function(data){
				// alert(data);
				// console.log(data);
				if(data == 1){

   					$('#idCancelConfirmation').modal('hide');
   					$('#dataloadingTitle').html('Successfully Filed');
   					
   					ErrorTimer = 0;

				}else if(data == 2){

					$('#idCancelConfirmation').modal('hide');
   					$('#dataloadingTitle').html('Done Processing...');
   					ErrorTimer = 0;

				}

				get_authEmpID();
				
			}
		});

   	});

   	


   	$('#spanofyears').change(function(){

   		$('#dataloadingTitle').html('Please Wait!');
   		$('#dataloading').modal('show');
   		get_authEmpID();

   	});


   	$('#idNewActivitiesBtn').on('click', function(){

   		
   		$('#idtimesheetFilingID').html("0");
   		var EmpID 			= $('#idEmpID').html();
		var me_appID 		= $('#EmpAppID').html();
		var empsperiodDate 	= new Date($('#empsperiodDate').html());
		var periodstart 	= new Date($('#periodstart').html());
   		var EmpParticular 	= $('#idEmploymentStatusParticular').html();

   		if(EmpID == 0){

   			ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : Please select Employee before to Continue!");
			$('#modalerrorhandler').modal('show');
					
   		}else{

   			if(EmpParticular === "Active" || EmpParticular === "Transferred"){

				var idActivitiesDropDownNm 	= $('#idActivitiesDropDown').val();
   				var idActivitiesDropDown 	= $('#idActivitiesDropDown').children(":selected").attr("id");
		   		var idActivitiesDropTemp 	= idActivitiesDropDown.split("*+*+*");
		   		var idActivitiesCode 		= idActivitiesDropTemp[0];
		   		var idActivitiesID 			= idActivitiesDropTemp[1];
		   		var idActivitiesCategory 	= idActivitiesDropTemp[2];
		   		$('#idActivityTitle').html("Event : " + idActivitiesDropDownNm);
		   		$('#ta_EventName').html(idActivitiesDropDownNm);
		   		$('#ta_mtkaID').html(idActivitiesID);
		   		$('#ta_mtkaCode').html(idActivitiesCode);
		   		$('#ta_remark').html(idActivitiesCategory);
		   		if(idActivitiesCategory === "all"){
		   			$('#hr_remark').val("cancelled");
		   		}else{
		   			$('#hr_remark').val(idActivitiesCategory);
		   		}
		   		$('#ta_mtkrID').val("PERSONAL MATTERS");
		   		$('#ta_id').html("0");
		   		$('#ta_particular').val("");
		   		$('#ta_address').val("");
		   		$('#hr_particular').val("");
		   		$('#ta_approvedBy').html("0");
		   		$('#idSearchapprovedby').val("");
		   		
		   		$('#ta_periodStart').val(datetodayformat);
		   		$('#ta_periodEnd').val(datetodayformat);
		   		$('#idNewActivities').modal('show');

			}else{

				if(empsperiodDate >= periodstart){

					var idActivitiesDropDownNm 	= $('#idActivitiesDropDown').val();
	   				var idActivitiesDropDown 	= $('#idActivitiesDropDown').children(":selected").attr("id");
			   		var idActivitiesDropTemp 	= idActivitiesDropDown.split("*+*+*");
			   		var idActivitiesCode 		= idActivitiesDropTemp[0];
			   		var idActivitiesID 			= idActivitiesDropTemp[1];
			   		var idActivitiesCategory 	= idActivitiesDropTemp[2];
			   		$('#idActivityTitle').html("Event : " + idActivitiesDropDownNm);
			   		$('#ta_EventName').html(idActivitiesDropDownNm);
			   		$('#ta_mtkaID').html(idActivitiesID);
			   		$('#ta_mtkaCode').html(idActivitiesCode);
			   		$('#ta_remark').html(idActivitiesCategory);
			   		if(idActivitiesCategory === "all"){
			   			$('#hr_remark').val("cancelled");
			   		}else{
			   			$('#hr_remark').val(idActivitiesCategory);
			   		}
			   		$('#ta_mtkrID').val("PERSONAL MATTERS");
			   		$('#ta_id').html("0");
			   		$('#ta_particular').val("");
			   		$('#ta_address').val("");
			   		$('#hr_particular').val("");
			   		$('#ta_approvedBy').html("0");
			   		$('#idSearchapprovedby').val("");
			   		
			   		$('#ta_periodStart').val(datetodayformat);
			   		$('#ta_periodEnd').val(datetodayformat);
			   		$('#idNewActivities').modal('show');

				}else{

					$('#modalerrorhandlermessage').html('Data-Relation : Sorry for any inconvenience, we are unable to accommodate that request, '+
	   											'employee is no longer connected to the company. Status : '+EmpParticular);
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

				}

				

			}
   		}
   		
   	});

   	$('#idBtnActivitiesSave').on('click', function(){

   		var ta_id 				= $('#ta_id').html();
   		var idEmpID 			= $('#idEmpID').html();
   		var ta_periodStart 		= $('#ta_periodStart').val();
   		var ta_periodEnd 		= $('#ta_periodEnd').val();
   		var ta_periodDays 		= $('#ta_periodDays').val();
   		var ta_particular 		= $('#ta_particular').val();
   		var ta_address 			= $('#ta_address').val();
   		var ta_EventName 		= $('#ta_EventName').html();
   		var ta_mtkaCode 		= $('#ta_mtkaCode').html();
   		var ta_mtkaID 			= $('#ta_mtkaID').html();
   		var ta_remark 			= $('#ta_remark').html();

   		var ta_approvedBy 		= $('#ta_approvedBy').html();
   		var idSearchapprovedby 	= $('#idSearchapprovedby').val();
   		var ta_mtkrID 			= $('#ta_mtkrID').children(":selected").attr("id");
   		var hr_remark 			= $('#hr_remark').val();
   		var hr_particular 		= $('#hr_particular').val();

   		if(ta_periodDays === 'false' || ta_periodDays == 0 || ta_periodStart === '' 
   				|| ta_periodEnd === '' || ta_particular === '' || ta_address === '' 
   					|| ta_approvedBy == 0 || ta_mtkrID == null || ta_mtkrID == 0 
   						|| hr_remark === "" || hr_remark == null){

			ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : False, Zero, Empty Field are'nt Allowed!");
			$('#modalerrorhandler').modal('show');

		}else{

			$('#idConfirmEventTitle').html("Event : "+ta_EventName + " is Ready!");
			$('#idConfirmation').modal('show');

		}


   	});

   	$('#idConfirmationEvent').on('click', function(){

   		var idtimesheetFilingID = $('#idtimesheetFilingID').html();
   		var ta_id 				= $('#ta_id').html();
   		var idEmpID 			= $('#idEmpID').html();
   		var pdTempStart 		= new Date($('#ta_periodStart').val());
		var getmonthStart 		= pdTempStart.getMonth() + 1;
		var ta_periodStart 		= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var pdTempEnd 			= new Date($('#ta_periodEnd').val());
		var getmonthEnd 		= pdTempEnd.getMonth() + 1;
		var ta_periodEnd 		= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

   		var ta_periodDays 		= $('#ta_periodDays').val();
   		var ta_particular 		= $('#ta_particular').val();
   		var ta_address 			= $('#ta_address').val();
   		var idEventTitle 		= $('#idActivitiesDropDown').val();
   		var idActivities 		= $('#idActivitiesDropDown').children(":selected").attr("id");
   		var ta_mtkaCode 		= $('#ta_mtkaCode').html();
   		var ta_mtkaID 			= $('#ta_mtkaID').html();
   		var ta_remark 			= $('#ta_remark').html();

   		var ta_approvedBy 		= $('#ta_approvedBy').html();
   		var idSearchapprovedby 	= $('#idSearchapprovedby').val();
   		var ta_mtkrID 			= $('#ta_mtkrID').children(":selected").attr("id");
   		var hr_remark 			= $('#hr_remark').val();
   		var hr_particular 		= $('#hr_particular').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
			data: 	{ master_key: "idConfirmationEvent", ta_id:ta_id, idEmpID:idEmpID, 
					ta_periodStart:ta_periodStart, ta_periodEnd:ta_periodEnd, 
					ta_periodDays:ta_periodDays, ta_particular:ta_particular, 
					ta_address:ta_address, ta_mtkaCode:ta_mtkaCode, ta_mtkaID:ta_mtkaID, 
					ta_remark:ta_remark, ta_approvedBy:ta_approvedBy, ta_mtkrID:ta_mtkrID, 
					hr_remark:hr_remark, hr_particular:hr_particular, idtimesheetFilingID:idtimesheetFilingID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Filed');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewActivities').modal('hide');
					get_authEmpID();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : Duplicate not Allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewActivities').modal('hide');
					get_authEmpID();

	        	}

			}

		});
   		
   	});

   	$('#ta_periodStart').change(function(){

   		var ta_periodStart 		= $(this).val();
   		const dateStart 		= new Date(ta_periodStart);
   		const datetoday 		= new Date();
   		var getDateStart 		= dateStart.getFullYear()+'-'+dateStart.getMonth()+'-'+dateStart.getDate();
   		var getDateToday 		= datetoday.getFullYear()+'-'+datetoday.getMonth()+'-'+datetoday.getDate();
   		const dateStartF 		= new Date(getDateStart);
   		const dateTodayF 		= new Date(getDateToday);
   		var ta_periodDaysDrop  	= $('#ta_periodDaysDropDown').children(":selected").attr("id");
   		$('#ta_periodEnd').val(ta_periodStart);
   		$('#ta_periodDays').val(ta_periodDaysDrop);
   		if(ta_periodDaysDrop > 1){
			document.getElementById("ta_periodDaysDropDown").disabled = true;
			$('#ta_periodDaysDropDown').val("Whole Day");
		}else{
			document.getElementById("ta_periodDaysDropDown").disabled = false;
		}

   	});

   	$('#ta_periodEnd').change(function(){

   		var ta_periodStart 		= $('#ta_periodStart').val();
   		var ta_periodEnd 		= $('#ta_periodEnd').val();
   		var date1 				= new Date(ta_periodEnd);
    	var date2 				= new Date(ta_periodStart);
    	var ta_periodDaysDrop  	= $('#ta_periodDaysDropDown').children(":selected").attr("id");

    	if(ta_periodStart === ""){

    		$('#ta_periodEnd').val('');
    		ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : Please select Starting Date!");
			$('#modalerrorhandler').modal('show');

    	}else if(date2 > date1){
   			
   			$('#ta_periodEnd').val(ta_periodStart);
   			ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : Sorry Date is Invalid, Please select Another Date!");
			$('#modalerrorhandler').modal('show');
   			

   		}else{

   			$('#ta_periodEnd').val(ta_periodEnd);
   			var diff 		= date1 - date2;
   			var numofDays 	= (diff/(1000 * 3600 * 24)) + parseFloat(ta_periodDaysDrop);
   			$('#ta_periodDays').val(numofDays);
   			if(numofDays > 1){
				document.getElementById("ta_periodDaysDropDown").disabled = true;
				$('#ta_periodDaysDropDown').val("Whole Day");
			}else{
				
				document.getElementById("ta_periodDaysDropDown").disabled = false;
			}

   		}

   		
   	});


   	$('#ta_periodDaysDropDown').change(function(){

   		var ta_periodStart 		= $('#ta_periodStart').val();
   		var ta_periodEnd 		= $('#ta_periodEnd').val();
   		var date1 				= new Date(ta_periodEnd);
    	var date2 				= new Date(ta_periodStart);
    	var ta_periodDaysDrop  	= $('#ta_periodDaysDropDown').children(":selected").attr("id");

    	if(ta_periodStart === ""){

    		$('#ta_periodEnd').val('');
    		ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : Please select Starting Date!");
			$('#modalerrorhandler').modal('show');

    	}else if(date2 > date1){
   			
   			$('#ta_periodEnd').val(ta_periodStart);
   			ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : Sorry Date is Invalid, Please select Another Date!");
			$('#modalerrorhandler').modal('show');
   			

   		}else{

   			$('#ta_periodEnd').val(ta_periodEnd);
   			var diff 		= date1 - date2;
   			var numofDays 	= (diff/(1000 * 3600 * 24)) + parseFloat(ta_periodDaysDrop);
   			$('#ta_periodDays').val(numofDays);

   		}

   	});


   	function getapprovedby(){
		
		var idSearchapprovedby = $('#idSearchapprovedby').val();
		var x = document.getElementById("getapprovedbyDiv");
		if(idSearchapprovedby === ""){

			$('#getapprovedby').empty();
			x.style.display = "none";
			$('#ta_approvedBy').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"idEmployee", idSearchEmployee:idSearchapprovedby},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getapprovedby').empty();
						x.style.display = "none";
						$('#ta_approvedBy').html('0');
					}else{
						x.style.display = "block";
						$('#getapprovedby').empty();
	                	$('#getapprovedby').append(data);
	                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
					}
		        	
		        }
		    });

		}
			

	}

	$('#idSearchapprovedby').on('input', function() {

		getapprovedby();

	});


	$('#getapprovedby').on('click','a',function(){

	    var idInterviewInfo = $(this).attr('id');
	    var idInterview 	= idInterviewInfo.split("*+*+*");
	    var idKey 			= idInterview[0];
	    var idEmpID 		= idInterview[1];
	    var idEmpName 		= idInterview[2];
	    var idEmpStatus 	= idInterview[3];
	    var idEmpImage 		= idInterview[4];
	    $('#idSearchapprovedby').val(idEmpName);
	    $('#ta_approvedBy').html(idEmpID);
	    var x = document.getElementById("getapprovedbyDiv");
	    x.style.display = "none";
	   
	});

	// getchange of approval here activity ---------------->

	function listofmasterfileactivitychangeofdesignation(){
		
		var idmodalactivitychangeofdesignationsearch = $('#idmodalactivitychangeofdesignationsearch').val();
		var x = document.getElementById("idmodalactivitychangeofdesignationsearchdivision");

		if(idmodalactivitychangeofdesignationsearch === ""){

			$('#listofmasterfileactivitychangeofdesignation').empty();
			x.style.display = "none";
			$('#idmodalactivitychangeofdesignationPositionID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"listofmasterfileactivitychangeofdesignation", searchEmployeeVal:idmodalactivitychangeofdesignationsearch},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#listofmasterfileactivitychangeofdesignation').empty();
						x.style.display = "none";
						$('#idmodalactivitychangeofdesignationPositionID').html('0');
					}else{
						x.style.display = "block";
						$('#listofmasterfileactivitychangeofdesignation').empty();
	                	$('#listofmasterfileactivitychangeofdesignation').append(data);
					}
		        	
		        }
		    });

		}	

	}

	$('#idmodalactivitychangeofdesignationsearch').on('input', function() {

		listofmasterfileactivitychangeofdesignation();

	});

	$('#listofmasterfileactivitychangeofdesignation').on('click','a',function(){

	    var idInterviewInfo = $(this).attr('id');
	    var idInterview 	= idInterviewInfo.split("*+*+*");
	    var idKey 			= idInterview[0];
	    var idEmpID 		= idInterview[1];
	    var idEmpName 		= idInterview[2];
	    var DesignationName = idInterview[3];
	    var DesignationID 	= idInterview[4];
	    $('#idmodalactivitychangeofdesignationsearch').val(DesignationName);
	    $('#idmodalactivitychangeofdesignationPositionID').html(DesignationID);
	    $('#idmodalactivitychangeofdesignationName').html("Approver Name : "+idEmpName);
	    var x = document.getElementById("idmodalactivitychangeofdesignationsearchdivision");
	    x.style.display = "none";
	   
	});

	$('#idmodalactivitychangeofdesignationSave').on('click', function(){

   		var ntka_taID 	= $('#idmodalactivitychangeofdesignationID').html();
   		var ntka_mtkaID = $('#idmodalactivitychangeofdesignationmtkaID').html();
   		var ntka_mposID = $('#idmodalactivitychangeofdesignationPositionID').html();
   		var ntka_mName 	= $('#idmodalactivitychangeofdesignationsearch').val();

   		if(ntka_mposID == 0 || ntka_mposID == null){

			ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : please select designation to change!");
			$('#modalerrorhandler').modal('show');

		}else{

			$('#idmodalactivitychangeofdesignationConfirmationTitle').html("New Designation Approval :<br/>"+ntka_mName);
			$('#idmodalactivitychangeofdesignationConfirmation').modal('show');

		}

   	});

   	$('#idmodalactivitychangeofdesignationConfirmationEvent').on('click', function(){

   		var ntka_taID 		= $('#idmodalactivitychangeofdesignationID').html();
   		var ntka_mtkaID 	= $('#idmodalactivitychangeofdesignationmtkaID').html();
   		var ntka_mposID 	= $('#idmodalactivitychangeofdesignationPositionID').html();
   		var ntka_mName 		= $('#idmodalactivitychangeofdesignationsearch').val();
   		var oldPostionID 	= $('#idmodalactivitychangeofdesignationold').html();

   		var ntka_ntkaID 	= $('#idmodalactivitychangeofdesignationntkaID').html();
   		var ntka_ntally 	= $('#idmodalactivitychangeofdesignationtally').html();
   		var ntka_compID 	= $('#comp_id').html();
   		var ntka_branchID 	= $('#branch_id').html();
   		var ntka_EmpID 		= $('#idEmpID').html();
   		var epos_mposID 	= $('#epos_mposID').html();
   		var trapPeriodStart = $('#trapPeriodStart').html();

   		var pdTempStart 		= new Date(trapPeriodStart);
		var getmonthStart 		= pdTempStart.getMonth() + 1;
		var ta_periodStart 		= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		// alert(ta_periodStart);
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
			data: 	{ master_key: "idmodalactivitychangeofdesignationConfirmationEvent", ntka_taID:ntka_taID, ntka_mtkaID:ntka_mtkaID, 
					ntka_mposID:ntka_mposID, ntka_ntkaID:ntka_ntkaID, ntka_compID:ntka_compID, ntka_branchID:ntka_branchID, 
					epos_mposID:epos_mposID, ntka_ntally:ntka_ntally, ntka_EmpID:ntka_EmpID, oldPostionID:oldPostionID, 
					ta_periodStart:ta_periodStart },

			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idmodalactivitychangeofdesignationConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Change Designation');
					$('#dataloading').modal('show');
					$('#idmodalactivitychangeofdesignation').modal('hide');
					get_authEmpID();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : Duplicate not Allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered Designation');
					$('#dataloading').modal('show');
					$('#idmodalactivitychangeofdesignation').modal('hide');
					get_authEmpID();

	        	}

			}

		});
   		
   	});

   	$('#idmodalactivitychangeofdesignationRemove').on('click', function(){

   		$('#idmodalactivitychangeofdesignationRemoveConfirmation').modal('show');

   	});

   	$('#idmodalactivitychangeofdesignationRemoveConfirmationEvent').on('click', function(){

   		var ntka_ntally 	= $('#idmodalactivitychangeofdesignationtally').html();
   		var ntka_compID 	= $('#comp_id').html();
   		var ntka_branchID 	= $('#branch_id').html();
   		var ntka_EmpID 		= $('#idEmpID').html();
   		var epos_mposID 	= $('#epos_mposID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
			data: 	{ master_key: "idmodalactivitychangeofdesignationRemoveConfirmationEvent", ntka_ntally:ntka_ntally, ntka_compID:ntka_compID, 
					ntka_branchID:ntka_branchID, ntka_EmpID:ntka_EmpID, epos_mposID:epos_mposID, },

			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idmodalactivitychangeofdesignationRemoveConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Remove Designation');
					$('#dataloading').modal('show');
					$('#idmodalactivitychangeofdesignation').modal('hide');
					get_authEmpID();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : Duplicate not Allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Remove Designation');
					$('#dataloading').modal('show');
					$('#idmodalactivitychangeofdesignation').modal('hide');
					get_authEmpID();

	        	}

			}

		});
   		
   	});

	// Undertime and Overtime Information here

	function tuo_category() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
			data: 	{ master_key: "tuo_category",  },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#tuo_category').empty();
				$('#tuo_category').append(data);
				ErrorTimer = 0;
			}

		});
   	}


   	$('#tuo_category').change(function(){

		var tuo_category 			= $('#tuo_category').children(":selected").attr("id");
		var idActivitiesDropTemp 	= tuo_category.split("*+*+*");
		var idActivitiesCode 		= idActivitiesDropTemp[0];
		var idActivitiesID 			= idActivitiesDropTemp[1];
		var idActivitiesCategory 	= idActivitiesDropTemp[2];

		var tuo_categoryNm 	= $('#tuo_category').val();
   		$('#idUnderOvertimeTitle').html("Event : " + tuo_categoryNm);
   		$('#tuo_categoryEventName').html(tuo_categoryNm);
   		$('#tuo_categoryID').html(idActivitiesID);
   		$('#tuo_categoryCode').html(idActivitiesCode);
   		if(idActivitiesCategory === "all"){
   			$('#tuo_postedRemark').val("cancelled");
   		}else{
   			$('#tuo_postedRemark').val(idActivitiesCategory);
   		}

   	});

   	function getapprovedbyTUO(){
		
		var idSearchapprovedbyTUO = $('#idSearchapprovedbyTUO').val();
		var x = document.getElementById("getapprovedbyTUODiv");

		if(idSearchapprovedbyTUO === ""){

			$('#getapprovedbyTUO').empty();
			x.style.display = "none";
			$('#tuo_approvedBy').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"idEmployee", idSearchEmployee:idSearchapprovedbyTUO},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getapprovedbyTUO').empty();
						x.style.display = "none";
						$('#tuo_approvedBy').html('0');
					}else{
						x.style.display = "block";
						$('#getapprovedbyTUO').empty();
	                	$('#getapprovedbyTUO').append(data);
					}
		        	
		        }
		    });

		}
	}

	$('#idSearchapprovedbyTUO').on('input', function() {

		getapprovedbyTUO();

	});


	$('#getapprovedbyTUO').on('click','a',function(){

	    var idInterviewInfo = $(this).attr('id');
	    var idInterview 	= idInterviewInfo.split("*+*+*");
	    var idKey 			= idInterview[0];
	    var idEmpID 		= idInterview[1];
	    var idEmpName 		= idInterview[2];
	    var idEmpStatus 	= idInterview[3];
	    var idEmpImage 		= idInterview[4];
	    $('#idSearchapprovedbyTUO').val(idEmpName);
	    $('#tuo_approvedBy').html(idEmpID);
	    var x = document.getElementById("getapprovedbyTUODiv");
	    x.style.display = "none";
	   
	});

	$('#idNewOverUnderTimeBtn').on('click', function(){
   		
   		$('#idtimesheetFilingID').html("0");
   		var EmpID 			= $('#idEmpID').html();
		var me_appID 		= $('#EmpAppID').html();
		var empsperiodDate 	= new Date($('#empsperiodDate').html());
		var periodstart 	= new Date($('#periodstart').html());
   		var EmpParticular 	= $('#idEmploymentStatusParticular').html();

   		if(EmpID == 0){

   			ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : Please select Employee before to Continue!");
			$('#modalerrorhandler').modal('show');

   		}else{

   			if(EmpParticular === "Active" || EmpParticular === "Transferred"){

				var tuo_categoryNm 			= $('#tuo_category').val();
   				var tuo_category 			= $('#tuo_category').children(":selected").attr("id");
		   		var idActivitiesDropTemp 	= tuo_category.split("*+*+*");
		   		var idActivitiesCode 		= idActivitiesDropTemp[0];
		   		var idActivitiesID 			= idActivitiesDropTemp[1];
		   		var idActivitiesCategory 	= idActivitiesDropTemp[2];
		   		$('#idUnderOvertimeTitle').html("Event : " + tuo_categoryNm);
		   		$('#tuo_categoryEventName').html(tuo_categoryNm);
		   		$('#tuo_categoryID').html(idActivitiesID);
		   		$('#tuo_categoryCode').html(idActivitiesCode);
		   		if(idActivitiesCategory === "all"){
		   			$('#tuo_postedRemark').val("cancelled");
		   		}else{
		   			$('#tuo_postedRemark').val(idActivitiesCategory);
		   		}
		   		$('#tou_id').html("0");
		   		$('#tuo_particular').val("");
		   		$('#tuo_postedNotation').val("");
		   		$('#tuo_approvedBy').html("0");
		   		$('#idSearchapprovedbyTUO').val("");
		   		
		   		$('#tuo_periodStartDate').val(datetodayformat);
		   		$('#tuo_periodEndDate').val(datetodayformat);
		   		$('#tuo_periodStartTime').val("");
		   		$('#tuo_periodEndTime').val("");
		   		$('#idNewUnderOvertime').modal('show');

			}else{

				if(empsperiodDate >= periodstart){

					var tuo_categoryNm 			= $('#tuo_category').val();
	   				var tuo_category 			= $('#tuo_category').children(":selected").attr("id");
			   		var idActivitiesDropTemp 	= tuo_category.split("*+*+*");
			   		var idActivitiesCode 		= idActivitiesDropTemp[0];
			   		var idActivitiesID 			= idActivitiesDropTemp[1];
			   		var idActivitiesCategory 	= idActivitiesDropTemp[2];
			   		$('#idUnderOvertimeTitle').html("Event : " + tuo_categoryNm);
			   		$('#tuo_categoryEventName').html(tuo_categoryNm);
			   		$('#tuo_categoryID').html(idActivitiesID);
			   		$('#tuo_categoryCode').html(idActivitiesCode);
			   		if(idActivitiesCategory === "all"){
			   			$('#tuo_postedRemark').val("cancelled");
			   		}else{
			   			$('#tuo_postedRemark').val(idActivitiesCategory);
			   		}
			   		$('#tou_id').html("0");
			   		$('#tuo_particular').val("");
			   		$('#tuo_postedNotation').val("");
			   		$('#tuo_approvedBy').html("0");
			   		$('#idSearchapprovedbyTUO').val("");
			   		
			   		$('#tuo_periodStartDate').val(datetodayformat);
			   		$('#tuo_periodEndDate').val(datetodayformat);
			   		$('#tuo_periodStartTime').val("");
			   		$('#tuo_periodEndTime').val("");
			   		$('#idNewUnderOvertime').modal('show');

				}else{

					$('#modalerrorhandlermessage').html('Data-Relation : Sorry for any inconvenience, we are unable to accommodate that request, '+
		   											'employee is no longer connected to the company. Status : '+EmpParticular);
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

				}

					
			}
   		}
   		
   	});

   	$('#tuo_periodStartDate').change(function(){

   		var tuo_periodStartDate = $(this).val();
   		const dateStart 		= new Date(tuo_periodStartDate);
   		const datetoday 		= new Date();
   		var getDateStart 		= dateStart.getFullYear()+'-'+dateStart.getMonth()+'-'+dateStart.getDate();
   		var getDateToday 		= datetoday.getFullYear()+'-'+datetoday.getMonth()+'-'+datetoday.getDate();
   		const dateStartF 		= new Date(getDateStart);
   		const dateTodayF 		= new Date(getDateToday);
   		$('#tuo_periodEndDate').val(tuo_periodStartDate);

   	});

   	$('#tuo_periodEndDate').change(function(){

   		var tuo_periodStartDate = $('#tuo_periodStartDate').val();
   		var tuo_periodEndDate 	= $('#tuo_periodEndDate').val();
   		var date1 				= new Date(tuo_periodEndDate);
    	var date2 				= new Date(tuo_periodStartDate);

    	if(tuo_periodStartDate === ""){

    		$('#tuo_periodEndDate').val('');
    		ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : Please select Starting Date!");
			$('#modalerrorhandler').modal('show');

    	}else if(date2 > date1){
   			
   			$('#tuo_periodEndDate').val(tuo_periodStartDate);
   			ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : Sorry Date is Invalid, Please select Another Date!");
			$('#modalerrorhandler').modal('show');
   			
   		}else{

   			$('#tuo_periodEndDate').val(tuo_periodEndDate);

   		}

   		
   	});

   	$('#tuo_periodStartTime').change(function(){

   		periodTiemConsume();

   	});

   	$('#tuo_periodEndTime').change(function(){

   		periodTiemConsume();

   	});

   	$('#tuo_breakDeduction').change(function(){

   		periodTiemConsume();

   	});

   	function periodTiemConsume(){
		
		var tuo_breakDeduction 	= $('#tuo_breakDeduction').val();
		var tuo_periodStartDate = $('#tuo_periodStartDate').val();
		var tuo_periodStartTime = $('#tuo_periodStartTime').val();
   		var tuo_periodEndDate 	= $('#tuo_periodEndDate').val();
		var tuo_periodEndTime 	= $('#tuo_periodEndTime').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
	        data:{ 	master_key:"periodTiemConsume", tuo_periodStartDate:tuo_periodStartDate, tuo_periodStartTime:tuo_periodStartTime, 
	        		tuo_periodEndDate:tuo_periodEndDate, tuo_periodEndTime:tuo_periodEndTime, tuo_breakDeduction:tuo_breakDeduction},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#tuo_consume').val(data);
	        	
	        }
	    });

	}

	// $('#idAmbotNimo').on('click', function(){
	// 	periodTiemConsume();
	// });

   	$('#idBtnUnderOverTimeSave').on('click', function(){

   		var tou_id 					= $('#ta_id').html();
   		var idEmpID 				= $('#idEmpID').html();
   		var tuo_particular 			= $('#tuo_particular').val();
   		var tuo_categoryEventName 	= $('#tuo_categoryEventName').html();
   		var tuo_categoryID 			= $('#tuo_categoryID').html();
   		var tuo_categoryCode 		= $('#tuo_categoryCode').html();
   		var tuo_postedRemark 		= $('#tuo_postedRemark').val();
   		
   		// var pdTempStart 			= new Date($('#ta_periodStart').val());
		// var getmonthStart 		= pdTempStart.getMonth() + 1;
		// var ta_periodStart 		= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		// var pdTempEnd 			= new Date($('#ta_periodEnd').val());
		// var getmonthEnd 			= pdTempEnd.getMonth() + 1;
		// var ta_periodEnd 		= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

   		// var tuo_periodStartDate 	= $('#tuo_periodStartDate').val();
   		var pdTempStart 			= new Date($('#tuo_periodStartDate').val());
		var getmonthStart 			= pdTempStart.getMonth() + 1;
		var tuo_periodStartDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

   		// var tuo_periodEndDate 		= $('#tuo_periodEndDate').val();
   		var pdTempEnd 				= new Date($('#tuo_periodEndDate').val());
		var getmonthEnd 			= pdTempEnd.getMonth() + 1;
		var tuo_periodEndDate 		= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

   		var tuo_periodStartTime 	= $('#tuo_periodStartTime').val();
   		var tuo_periodEndTime 		= $('#tuo_periodEndTime').val();
   		var tuo_consume 			= $('#tuo_consume').val();
   		var tuo_breakDeduction 		= $('#tuo_breakDeduction').val();
   		var tuo_approvedBy 			= $('#tuo_approvedBy').html();
   		var idSearchapprovedbyTUO 	= $('#idSearchapprovedbyTUO').val();
   		var tuo_postedNotation 		= $('#tuo_postedNotation').val();

   		if(tuo_consume === 'false' || tuo_consume == 0 || tuo_postedRemark == null || tuo_particular === '' 
   				|| tuo_periodStartDate === '' || tuo_periodEndDate === '' || tuo_periodStartTime === '' 
   					|| tuo_periodEndTime === '' || tuo_breakDeduction == null || tuo_approvedBy == 0 || tuo_categoryCode === "all"){

			ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : False, Zero, Empty Field are'nt Allowed!");
			$('#modalerrorhandler').modal('show');

		}else if(tuo_consume < 0){

			ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : Negative Time Consume not Allowed!");
			$('#modalerrorhandler').modal('show');

		}else{

			$('#idConfirmationUTOTitle').html("Event : "+tuo_categoryEventName + " is Ready!");
			$('#idConfirmationUTO').modal('show');

		}


   	});

   	$('#idConfirmationUTOEvent').on('click', function(){

   		var idtimesheetFilingID 	= $('#idtimesheetFilingID').html();
   		var tou_id 					= $('#tou_id').html();
   		var idEmpID 				= $('#idEmpID').html();
   		var tuo_particular 			= $('#tuo_particular').val();
   		var tuo_categoryEventName 	= $('#tuo_categoryEventName').html();
   		var tuo_categoryID 			= $('#tuo_categoryID').html();
   		var tuo_categoryCode 		= $('#tuo_categoryCode').html();
   		var tuo_postedRemark 		= $('#tuo_postedRemark').val();
   		
   		// var tuo_periodStartDate 	= $('#tuo_periodStartDate').val();
   		var pdTempStart 			= new Date($('#tuo_periodStartDate').val());
		var getmonthStart 			= pdTempStart.getMonth() + 1;
		var tuo_periodStartDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

   		// var tuo_periodEndDate 		= $('#tuo_periodEndDate').val();
   		var pdTempEnd 				= new Date($('#tuo_periodEndDate').val());
		var getmonthEnd 			= pdTempEnd.getMonth() + 1;
		var tuo_periodEndDate 		= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

   		var tuo_periodStartTime 	= $('#tuo_periodStartTime').val();
   		var tuo_periodEndTime 		= $('#tuo_periodEndTime').val();
   		var tuo_consume 			= $('#tuo_consume').val();
   		var tuo_breakDeduction 		= $('#tuo_breakDeduction').val();
   		var tuo_approvedBy 			= $('#tuo_approvedBy').html();
   		var idSearchapprovedbyTUO 	= $('#idSearchapprovedbyTUO').val();
   		var tuo_postedNotation 		= $('#tuo_postedNotation').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
			data: 	{ master_key: "idConfirmationUTOEvent", tou_id:tou_id, idEmpID:idEmpID, tuo_particular:tuo_particular, 
					tuo_categoryEventName:tuo_categoryEventName, tuo_categoryID:tuo_categoryID, tuo_categoryCode:tuo_categoryCode, 
					tuo_postedRemark:tuo_postedRemark, tuo_periodStartDate:tuo_periodStartDate, tuo_periodEndDate:tuo_periodEndDate, 
					tuo_periodStartTime:tuo_periodStartTime, tuo_periodEndTime:tuo_periodEndTime, tuo_consume:tuo_consume, 
					tuo_breakDeduction:tuo_breakDeduction, tuo_approvedBy:tuo_approvedBy, tuo_postedNotation:tuo_postedNotation, 
					idtimesheetFilingID:idtimesheetFilingID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idConfirmationUTO').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Filed');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewUnderOvertime').modal('hide');
					get_authEmpID();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : Duplicate not Allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewUnderOvertime').modal('hide');
					get_authEmpID();

	        	}

			}

		});
   		
   	});




   	// Tracking Slip Information here

   	function getapprovedbyTracking(){
		
		var idSearchapprovedbyTracking = $('#idSearchapprovedbyTracking').val();
		var x = document.getElementById("getapprovedbyTrackingDiv");

		if(idSearchapprovedbyTracking === ""){

			$('#getapprovedbyTracking').empty();
			x.style.display = "none";
			$('#tktr_approvedBy').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"idEmployee", idSearchEmployee:idSearchapprovedbyTracking},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#getapprovedbyTracking').empty();
						x.style.display = "none";
						$('#tktr_approvedBy').html('0');
					}else{
						x.style.display = "block";
						$('#getapprovedbyTracking').empty();
	                	$('#getapprovedbyTracking').append(data);
					}
		        	
		        }
		    });

		}
			
	}

	$('#idSearchapprovedbyTracking').on('input', function() {

		getapprovedbyTracking();

	});


	$('#getapprovedbyTracking').on('click','a',function(){

	    var idInterviewInfo = $(this).attr('id');
	    var idInterview 	= idInterviewInfo.split("*+*+*");
	    var idKey 			= idInterview[0];
	    var idEmpID 		= idInterview[1];
	    var idEmpName 		= idInterview[2];
	    var idEmpStatus 	= idInterview[3];
	    var idEmpImage 		= idInterview[4];
	    $('#idSearchapprovedbyTracking').val(idEmpName);
	    $('#tktr_approvedBy').html(idEmpID);
	    var x = document.getElementById("getapprovedbyTrackingDiv");
	    x.style.display = "none";
	   
	});

   	function idTimekeepingTrackingCategory() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "showlistofmasterfiletrackingcategory" },
			success: function(data){
				$('#tktr_mtkthID').empty();
				$('#tktr_mtkthID').append(data);
			}

		});

   	}

	$('#idNewTrackingSlipBtn').on('click', function(){
   		
   		$('#idtimesheetFilingID').html("0");
   		var EmpID 			= $('#idEmpID').html();
		var me_appID 		= $('#EmpAppID').html();
		var empsperiodDate 	= new Date($('#empsperiodDate').html());
		var periodstart 	= new Date($('#periodstart').html());
   		var EmpParticular 	= $('#idEmploymentStatusParticular').html();

   		if(EmpID == 0){

   			ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : Please select Employee before to Continue!");
			$('#modalerrorhandler').modal('show');

   		}else{

   			if(EmpParticular === "Active" || EmpParticular === "Transferred"){

		   		$('#idNewTrackingSlipTitle').html("Event : Tracking Slip");
		   		$('#tktr_id').html("0");
		   		$('#tktr_particular').val("");
		   		$('#tktr_hrRemarks').val("approvedwithpay");
		   		$('#tktr_hrNotation').val("");
		   		$('#tktr_approvedBy').html("0");
		   		$('#idSearchapprovedbyTracking').val("");
		   		$('#tktr_periodDate').val(datetodayformat);

		   		$('#idNewTrackingSlipForm').modal('show');

			}else{

				if(empsperiodDate >= periodstart){

					$('#idNewTrackingSlipTitle').html("Event : Tracking Slip");
			   		$('#tktr_id').html("0");
			   		$('#tktr_particular').val("");
			   		$('#tktr_hrRemarks').val("approvedwithpay");
			   		$('#tktr_hrNotation').val("");
			   		$('#tktr_approvedBy').html("0");
			   		$('#idSearchapprovedbyTracking').val("");
			   		$('#tktr_periodDate').val(datetodayformat);

			   		$('#idNewTrackingSlipForm').modal('show');

				}else{

					$('#modalerrorhandlermessage').html('Data-Relation : Sorry for any inconvenience, we are unable to accommodate that request, '+
		   											'employee is no longer connected to the company. Status : '+EmpParticular);
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

				}

			}
   		}
   		
   	});

   	$('#tktr_mtkthID').change(function(){

		var x = document.getElementById("onetimedivision");
		var y = document.getElementById("twotimedivision");
   		var tktr_mtkthIDlogs = $('#tktr_mtkthID').children(":selected").attr("id");
   		var tktr_mtkthIDTemp = tktr_mtkthIDlogs.split('*+*+*');
   		$('#tktr_mtkthIDlogs').html(tktr_mtkthIDTemp[1]);
   		if(tktr_mtkthIDTemp[1] == 0){
   			x.style.display = "none";
   			y.style.display = "none";
   		}else if(tktr_mtkthIDTemp[1] == 1){
   			x.style.display = "block";
   			y.style.display = "none";
   		}else if(tktr_mtkthIDTemp[1] == 2){
   			x.style.display = "none";
   			y.style.display = "block";
   		}

   	});

   	$('#two_startperiodTime').on('input', function() {
		two_periodTotal();
	});

   	$('#two_endperiodTime').on('input', function() {
		two_periodTotal();
	});

   	function two_periodTotal(){
		
		var tktr_periodDate 	= $('#tktr_periodDate').val();
		var two_startperiodTime = $('#two_startperiodTime').val();
		var two_endperiodTime 	= $('#two_endperiodTime').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
	        data:{ 	master_key:"two_periodTotal", tktr_periodDate:tktr_periodDate, two_startperiodTime:two_startperiodTime, 
	        		two_endperiodTime:two_endperiodTime,},
	        success: function(data) {
	        	$('#two_periodTotal').val(data);
	        }
	    });

	}

   	$('#idNewTrackingSlipSave').on('click', function(){

   		var tktr_id 		= $('#tktr_id').html();
   		var idEmpID 		= $('#idEmpID').html();
   		var tktr_startTime 	= "";
   		var tktr_endTime 	= "";
   		var tktr_EventName 	= $('#tktr_mtkthID').val();

   		var pdTempStart 	= new Date($('#tktr_periodDate').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var tktr_periodDate = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var tktr_mtkthIDlogs = $('#tktr_mtkthID').children(":selected").attr("id");
   		var tktr_mtkthIDTemp = tktr_mtkthIDlogs.split('*+*+*');
   		var tktr_mtkthID 	 = tktr_mtkthIDTemp[0];
   		var tktr_mtkthAttlog = tktr_mtkthIDTemp[1];
   		var one_periodTime 		= $('#one_periodTime').val();
   		var two_startperiodTime = $('#two_startperiodTime').val();
   		var two_endperiodTime 	= $('#two_endperiodTime').val();

   		if(tktr_mtkthAttlog == 0){
   			tktr_startTime 	= "00:00:00";
   			tktr_endTime 	= "00:00:00";
   		}else if(tktr_mtkthAttlog == 1){
   			tktr_startTime 	= one_periodTime;
   			tktr_endTime 	= "00:00:00";
   		}else if(tktr_mtkthAttlog == 2){
   			tktr_startTime 	= two_startperiodTime;
   			tktr_endTime 	= two_endperiodTime;
   		}

   		var tktr_particular = $('#tktr_particular').val();
   		var tktr_approvedBy = $('#tktr_approvedBy').html();
   		var tktr_hrRemarks 	= $('#tktr_hrRemarks').html();
   		var tktr_hrNotation = $('#tktr_hrNotation').html();

   		if(idEmpID == 0 || tktr_periodDate === '' || tktr_mtkthID == null || tktr_mtkthID === '' 
   				|| tktr_particular === '' || tktr_hrRemarks === '' || tktr_approvedBy == 0){

			ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : False, Zero, Empty Field are'nt Allowed!");
			$('#modalerrorhandler').modal('show');

		}else{

			if(tktr_mtkthAttlog == 0){
	   			$('#idConfirmationTrackingTitle').html("Tracking : "+tktr_EventName + " is Ready!");
	   		}else if(tktr_mtkthAttlog == 1){
	   			$('#idConfirmationTrackingTitle').html("Tracking : "+tktr_EventName + ", Time "+one_periodTime+" is Ready!");
	   		}else if(tktr_mtkthAttlog == 2){
	   			$('#idConfirmationTrackingTitle').html("Tracking : "+tktr_EventName + ",<br/>StartTime: "+two_startperiodTime+
	   											" & EndTime: "+two_endperiodTime+" is Ready!");
	   		}
			$('#idConfirmationTracking').modal('show');

		}


   	});

   	$('#idConfirmationTrackingEvent').on('click', function(){

   		var idtimesheetFilingID = $('#idtimesheetFilingID').html();
   		var tktr_id 			= $('#tktr_id').html();
   		var idEmpID 			= $('#idEmpID').html();
   		var tktr_startTime 		= "";
   		var tktr_endTime 		= "";
   		var tktr_EventName 		= $('#tktr_mtkthID').val();

   		var pdTempStart 		= new Date($('#tktr_periodDate').val());
		var getmonthStart 		= pdTempStart.getMonth() + 1;
		var tktr_periodDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		var tktr_mtkthIDlogs 	= $('#tktr_mtkthID').children(":selected").attr("id");
   		var tktr_mtkthIDTemp 	= tktr_mtkthIDlogs.split('*+*+*');
   		var tktr_mtkthID 	 	= tktr_mtkthIDTemp[0];
   		var tktr_mtkthAttlog 	= tktr_mtkthIDTemp[1];
   		var one_periodTime 		= $('#one_periodTime').val();
   		var two_startperiodTime = $('#two_startperiodTime').val();
   		var two_endperiodTime 	= $('#two_endperiodTime').val();

   		if(tktr_mtkthAttlog == 0){
   			tktr_startTime 	= "00:00:00";
   			tktr_endTime 	= "00:00:00";
   		}else if(tktr_mtkthAttlog == 1){
   			tktr_startTime 	= one_periodTime;
   			tktr_endTime 	= "00:00:00";
   		}else if(tktr_mtkthAttlog == 2){
   			tktr_startTime 	= two_startperiodTime;
   			tktr_endTime 	= two_endperiodTime;
   		}

   		var tktr_particular = $('#tktr_particular').val();
   		var tktr_approvedBy = $('#tktr_approvedBy').html();
   		var tktr_hrRemarks 	= $('#tktr_hrRemarks').val();
   		var tktr_hrNotation = $('#tktr_hrNotation').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
			data: 	{ master_key: "idConfirmationTrackingEvent", tktr_id:tktr_id, idEmpID:idEmpID, tktr_periodDate:tktr_periodDate, 
					tktr_mtkthID:tktr_mtkthID, tktr_mtkthAttlog:tktr_mtkthAttlog, tktr_startTime:tktr_startTime, tktr_endTime:tktr_endTime, 
					tktr_particular:tktr_particular, tktr_approvedBy:tktr_approvedBy, tktr_hrRemarks:tktr_hrRemarks, tktr_hrNotation:tktr_hrNotation, 
					idtimesheetFilingID:idtimesheetFilingID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idConfirmationTracking').modal('hide');
	        	if(data === "success"){

	        		$('#listofmasterfileactivitycategory').val('Tracking');
	        		$('#idtamtkaID').html('10')
	        		$('#dataloadingTitle').html('Successfully Filed');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewTrackingSlipForm').modal('hide');
					get_authEmpID();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : Duplicate not Allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#listofmasterfileactivitycategory').val('Tracking');
	        		$('#idtamtkaID').html('10')
	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewTrackingSlipForm').modal('hide');
					get_authEmpID();

	        	}

			}

		});
   		
   	});


   	$('#listofmasterfileactivitycategoryPrint').on('click', function(){

   		var EmpID 			= $('#EmpID').html();
   		var EmpName 		= $('#idEmpNameOnly').html();
   		var comp_id 		= $('#comp_id').html();
   		var spanofyears 	= $('#spanofyears').children(":selected").attr("id");
   		var idActivities 	= $('#listofmasterfileactivitycategory').children(":selected").attr("id");
   		var actCategoryName = $('#listofmasterfileactivitycategory').val();
   		var idActivitiesArr = idActivities.split("*+*+*");
   		var idActivitiesCat = idActivitiesArr[1];

   		if(EmpID == 0 || spanofyears == 0){

			ErrorTimer = 0;
   			$('#modalerrorhandlermessage').html("Data-Relation : Please select Employee & Year");
			$('#modalerrorhandler').modal('show');

		}else{

			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_timesheets_activitiesmanual.php',
				data: 	{ master_key: "listofmasterfileactivitycategoryPrint", EmpID:EmpID, spanofyears:spanofyears, 
						idActivitiesCat:idActivitiesCat, comp_id:comp_id, EmpName:EmpName, actCategoryName:actCategoryName },
				success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printemploymentActivities.php", "_blank");

				}

			});

		}


   	});


});