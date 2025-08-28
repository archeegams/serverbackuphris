$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });
   	
   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 3){
	    	$('#idErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');
	    	$('#underMaintenance').modal('hide');
	    }
   	}

   	var datetodayformat = $('#datetodayformat').html();
   	var latestDate 		= $('#latestDate').html();

   	$('#dataloading').modal('show');
   	$('#dataloadingTitle').html("Please Wait!");
   	// getTrapDate();
   	idTimekeepingRemark();
   	idTimekeepingTrackingHeader();
   	getEmployee();
   	idPeriodCover();

   	// function getTrapDate(){
		
	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_timesheets_activities.php',
	//         data:{ 	master_key:"getTrapDate" },
	//         success: function(data) {
	//         	alert(data);
	//         	console.log(data);
	//         	var idPC 			= data.split("*+*+*");
	// 		    var idPeriodStart 	= idPC[0];
	// 		    var idPeriodEnd 	= idPC[1];
	// 		    alert(idPeriodStart);
	// 		    $('#trapPeriodStart').html(idPeriodStart);
    //             $('#trapPeriodEnd').html(idPeriodEnd);
	//         }
	//     });

	// }

   	function idPeriodCover(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idPeriodCoverLatest" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var idPC 			= data.split("*+*+*");
                $('#periodstart').html(idPC[0]);
                $('#periodend').html(idPC[1]);
                $('#trapPeriodStart').html(idPC[2]);
                $('#trapPeriodEnd').html(idPC[3]);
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
	        }
	    });

	}

   	function getEmployee(){

   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activities.php',
	        data:{ 	master_key:"getEmployee", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
			    var idEmployee 		= data.split("*+*+*");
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
			    var epos_headmposID		= idEmployee[15];
			    var epos_deputymposID	= idEmployee[16];
			    var branch_id		= idEmployee[17];
			    var company_id		= idEmployee[18];

			    $('#idEmployeeInfo').html(data);
			    $('#idEmpID').html(idEmpID);
			    $('#EmpAppID').html(EmpAppID);
			    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
			    				'align-baseline text-info ms-1"></i></h5>');

			    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
			    $('#idEmpCompanyID').html(idEmpCompanyID);
			    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
			    $('#idSearchEmployee').val(idEmpName);
			    $('#idEmploymentStatusParticular').html(mes_particular);
			    $('#EmpID').html(idEmpID);
			    $('#me_gender').html(me_gender);
			    $('#getCivilStatus').html(getCivilStatus);
			    $('#idCompanyBranchRate').html(comp_name+' • '+branch_name+' • '+getempRate);
			    $('#epos_headmposID').html(epos_headmposID);
			    $('#epos_deputymposID').html(epos_deputymposID);
			    $('#branch_id').html(branch_id);
			    $('#company_id').html(company_id);
			    get_hiredYear();
			    idTimekeepingActivities();

	        }
	    });

	}


	function get_hiredYear() {

		var EmpID 		= $('#idEmpID').html();
		var me_appID 	= $('#EmpAppID').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activities.php',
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

   	function idTimekeepingActivities() {

		var me_gender 		= $('#me_gender').html();
		var getCivilStatus 	= $('#getCivilStatus').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idTimekeepingActivities", me_gender:me_gender, getCivilStatus:getCivilStatus },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idTimekeepingActivities').empty();
				$('#idTimekeepingActivities').append(data);
				ErrorTimer = 0;
			}

		});

   	}

   	function idTimekeepingActivitiesEdit() {

		var me_gender 		= $('#me_gender').html();
		var getCivilStatus 	= $('#getCivilStatus').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idTimekeepingActivitiesEdit", me_gender:me_gender, getCivilStatus:getCivilStatus },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idActivitiesDropDown').empty();
				$('#idActivitiesDropDown').append(data);
			}

		});

   	}

   	$('#idTimekeepingActivities').change(function(){

   		$('#dataloading').modal('show');
   		$('#dataloadingTitle').html("Please Wait!");
   		var idActivities 	= $('#idTimekeepingActivities').children(":selected").attr("id");
   		var idActivitiesArr = idActivities.split("*+*+*");
   		$('#idtamtkaID').html(idActivitiesArr[1]);
   		get_authEmpID();

   	});

   	function idActivitiesDropDown() {

   		var me_gender 				= $('#me_gender').html();
		var getCivilStatus 			= $('#getCivilStatus').html();
   		var idRemainingActivities 	= $('#remaining_activities').html();
   		var idRemainingBirthday 	= $('#current_birthday').html();
   		var idRemainingAnniversary	= $('#current_anniversary').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activities.php',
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
   		trapDays();

   	});

   	function get_authEmpID() {

   		var ta_mtkaID 		= $('#idtamtkaID').html();
   		var EmpID 			= $('#idEmpID').html();
		var me_appID 		= $('#EmpAppID').html();
   		var YearSelect 		= $('#spanofyears').val();
   		var idPeriodStart 	= $('#periodstart').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activities.php',
			data: 	{ master_key: "get_authEmpID", YearSelect:YearSelect, EmpID:EmpID, me_appID:me_appID, 
					ta_mtkaID:ta_mtkaID, idPeriodStart:idPeriodStart },
			success: function(data){
				// alert(data);
				// console.log(data);
				var activities_n = data.split("*+*+*");
				$('#total_activities').html(activities_n[0]);
				$('#current_activities').html(activities_n[1]);
				$('#remaining_activities').html(activities_n[2]);
				$('#current_birthday').html(activities_n[3]);
				$('#current_anniversary').html(activities_n[4]);
				$('#timesheetactivitieslist').empty();
				$('#timesheetactivitieslist').append(activities_n[5]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
				idActivitiesDropDown();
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
   		var idtimesheetName 		= timesheetactivities[4];

   		if(idtimesheetActivityKey === "cancel"){

   			$('#idCancelConfirmationTitle').html("Cancellation of "+idtimesheetName+" is Ready");
   			$('#idCancelConfirmationID').html(idtimesheetActivityID);
   			$('#idCancelConfirmation_mtkaID').html(idtimesheetMActivityID);
   			$('#idCancelConfirmation_Name').html(idtimesheetName);
   			$('#idtimesheetActivitySer').html('SERIAL#'+idtimesheetActivitySer);
   			$('#idCancelConfirmation').modal('show');

   		}else if(idtimesheetActivityKey === "Edit"){

   			if(idtimesheetMActivityID == 21 || idtimesheetMActivityID == 22){

   				$('#idUnderOvertimeTitle').html('Event : '+idtimesheetActivitySer);
	   			$('#tuo_categoryEventName').html(idtimesheetActivitySer);
	   			$.ajax({
					type: 	'POST',
					url: 	'../assets/hris.php/core_timesheets_activities.php',
					data: 	{ master_key: "timesheetactivitiesUOTEdit", tou_id:idtimesheetActivityID },
					success: function(data){
						// alert(data);
						// console.log(data);
						var activities_n = data.split("*+*+*");
						$('#tuo_particular').val(activities_n[0]);
						$('#tuo_periodStartDate').val(activities_n[1]);
						$('#tuo_periodEndDate').val(activities_n[2]);
						$('#tuo_periodStartTime').val(activities_n[3]);
						$('#tuo_periodEndTime').val(activities_n[4]);
						$('#tuo_consume').val(activities_n[5]);
						$('#tuo_breakDeduction').val(activities_n[6]);
						$('#tuo_category').val(activities_n[12]);
						$('#tuo_postedNotation').val(activities_n[8]);
						$('#tuo_postedRemark').val(activities_n[9]);
						$('#tuo_approvedBy').html(activities_n[10]);
						$('#idSearchapprovedbyTUO').val(activities_n[11]);
						$('#tuo_categoryEventName').html(activities_n[12]);
						$('#tuo_categoryID').val('0');
						$('#tuo_categoryCode').html(activities_n[7]);
						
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
					url: 	'../assets/hris.php/core_timesheets_activities.php',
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
						
					}
				});

				$('#tktr_id').html(idtimesheetActivityID);
   				$('#idNewTrackingSlipForm').modal('show');

			}else{

				idTimekeepingActivitiesEdit();
	   			$('#idActivityTitle').html('Event : '+idtimesheetActivitySer);
	   			$('#ta_EventName').html(idtimesheetActivitySer);
	   			$.ajax({
					type: 	'POST',
					url: 	'../assets/hris.php/core_timesheets_activities.php',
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
						// $('#hr_remark').val(activities_n[8]);
						// $('#hr_particular').val(activities_n[9]);
						$('#ta_mtkaCode').html(activities_n[10]);
						$('#ta_mtkaID').html(activities_n[11]);
						$('#ta_remark').html(activities_n[12]);
						$('#idActivitiesDropDown').val(idtimesheetActivitySer);
						
					}
				});
				
				$('#ta_id').html(idtimesheetActivityID);
	   			$('#idNewActivities').modal('show');

			}

		}else if(idtimesheetActivityKey === "Rchange"){

   			// $('#idConfirmEventTitle').html("Cancellation is Ready");
   			// $('#idCancelConfirmationID').html(idtimesheetActivityID);
   			// $('#idtimesheetActivitySer').html('SERIAL#'+idtimesheetActivitySer);
   			// $('#idCancelConfirmation').modal('show');

   		}else if(idtimesheetActivityKey === "Rcancel"){

   			$('#idActivitiesCancelmtkaID').html(idtimesheetMActivityID);
   			$('#idActivitiesCancelmtkaName').html(idtimesheetName);
   			$('#idActivitiesCancelLinkID').html(idtimesheetActivityID);
   			$('#idActivitiesRequestCancelTitle').html("Request For Cancellation");
	    	$('#idActivitiesRequestCancelReason').val('');
	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activities.php',
		        data:{ 	master_key:"idActivitiesRequestCancel", ntka_id:idtimesheetActivityID, ntka_mtkaID:idtimesheetMActivityID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                $('#idActivitiesRequestCancelParticular').empty();
	                $('#idActivitiesRequestCancelParticular').append(data);
	                $('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });
   			$('#idActivitiesRequestCancel').modal('show');

   		}else if(idtimesheetActivityKey === "details"){

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activities.php',
		        data:{ 	master_key:"idActivitiesdetails", ntka_id:idtimesheetActivityID, ntka_mtkaID:idtimesheetMActivityID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                $('#idActivityApprovalDetailsInformation').empty();
	                $('#idActivityApprovalDetailsInformation').append(data);
	                // $('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });
		    $('#idActivityApprovalDetails').modal('show');
   		
   		}  		

   	});

   	$('#idCancelConfirmationEvent').on('click', function(){

   		var idCancelConfirmationID 		= $('#idCancelConfirmationID').html();
   		var idCancelConfirmation_mtkaID = $('#idCancelConfirmation_mtkaID').html();
   		var idCancelConfirmation_Name 	= $('#idCancelConfirmation_Name').html();
   		$('#dataloading').modal('show');

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activities.php',
			data: 	{ master_key: "idCancelConfirmationEvent", idCancelConfirmationID:idCancelConfirmationID, 
					idCancelConfirmation_mtkaID:idCancelConfirmation_mtkaID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idCancelConfirmation').modal('hide');
				$('#dataloadingTitle').html('Successfully Cancelled ' + idCancelConfirmation_Name);
				get_authEmpID();
				
			}
		});

   	});

   	


   	$('#spanofyears').change(function(){

   		$('#dataloadingTitle').html('Please Wait!');
   		get_authEmpID();

   	});


   	$('#idNewActivitiesBtn').on('click', function(){

   		var EmpID 				= $('#idEmpID').html();
		var me_appID 			= $('#EmpAppID').html();
   		var EmpParticular 		= $('#idEmploymentStatusParticular').html();
   		var epos_headmposID 	= $('#epos_headmposID').html();
   		var epos_deputymposID 	= $('#epos_deputymposID').html();
   		var branch_id 			= $('#branch_id').html();
   		var company_id 			= $('#company_id').html();

   		if(EmpID == 0){

   			ErrorTimer = 0;
   			$('#idErrorMessage').html("Data-Relation : Please select Employee before to Continue!");
			$('#idErrorModal').modal('show');

   		}else{

   			if(epos_headmposID == 0 && epos_deputymposID == 0){

   				$('#idErrorMessage').html('Data-Relation : Please contact HR Personnel to configure your Approval Head');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}else{

   				if(branch_id == 0 || company_id == 0){

	   				$('#idErrorMessage').html('Data-Relation : Please contact HR Personnel to configure your Company & Branch');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	   			}else{

	   				if(EmpParticular === "Active"){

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

						$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
						$('#idErrorModal').modal('show');
						ErrorTimer = 0;

					}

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

   		if(ta_periodDays === 'false' 
   			|| ta_periodDays == 0 
   				|| ta_periodStart === '' 
   					|| ta_periodEnd === '' 
   						|| ta_particular === '' 
   							|| ta_address === ''){

			ErrorTimer = 0;
   			$('#idErrorMessage').html("Data-Relation : False, Zero, Empty Field are'nt Allowed!");
			$('#idErrorModal').modal('show');

		}else{

			$('#idConfirmEventTitle').html("Event : "+ta_EventName + " is Ready!");
			$('#idConfirmation').modal('show');

		}


   	});

   	$('#idConfirmationEvent').on('click', function(){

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

   		var epos_headmposID 	= $('#epos_headmposID').html();
   		var epos_deputymposID 	= $('#epos_deputymposID').html();
   		var branch_id 			= $('#branch_id').html();
   		var company_id 			= $('#company_id').html();

   		// var ta_approvedBy 		= $('#ta_approvedBy').html();
   		// var idSearchapprovedby 	= $('#idSearchapprovedby').val();
   		// var ta_mtkrID 			= $('#ta_mtkrID').children(":selected").attr("id");
   		// var hr_remark 			= $('#hr_remark').val();
   		// var hr_particular 		= $('#hr_particular').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activities.php',
			data: 	{ master_key: "idConfirmationEvent", ta_id:ta_id, idEmpID:idEmpID, 
					ta_periodStart:ta_periodStart, ta_periodEnd:ta_periodEnd, 
					ta_periodDays:ta_periodDays, ta_particular:ta_particular, 
					ta_address:ta_address, ta_mtkaCode:ta_mtkaCode, ta_mtkaID:ta_mtkaID, 
					ta_remark:ta_remark, epos_headmposID:epos_headmposID, 
					epos_deputymposID:epos_deputymposID, branch_id:branch_id, company_id:company_id },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewActivities').modal('hide');
					get_authEmpID();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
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

		var latestDate 		= $('#latestDate').html();
		var trapPeriodStart = $('#trapPeriodStart').html();
		var trapPeriodEnd 	= $('#trapPeriodEnd').html();
		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var ta_periodStart 	= getmonthStart+'-'+pdTempStart.getDate()+'-'+pdTempStart.getFullYear();

		var latestDate 		= new Date(latestDate);
		var trapPeriodStart = new Date(trapPeriodStart);
		var trapPeriodEnd 	= new Date(trapPeriodEnd);
		var taPeriodStart 	= new Date(ta_periodStart);

		if(latestDate <= trapPeriodEnd){
			if(trapPeriodStart <= taPeriodStart){
			}else{
				$('#ta_periodStart').val(datetodayformat);
				$('#ta_periodEnd').val(datetodayformat);
	   			$('#idErrorMessage').html("Data-Relation : The final filing and approval of the "+
	   								"activities will happen on the 2nd and 17th of every month");
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;
			}
		}
		trapDays();
   	});

   	$('#ta_periodEnd').change(function(){

   		trapPeriodEndDate();
		trapDays();

   	});

   	function trapPeriodEndDate() {

   		var ta_periodStart 		= $('#ta_periodStart').val();
   		var ta_periodEnd 		= $('#ta_periodEnd').val();
   		var date1 				= new Date(ta_periodEnd);
    	var date2 				= new Date(ta_periodStart);
    	var ta_periodDaysDrop  	= $('#ta_periodDaysDropDown').children(":selected").attr("id");

    	if(ta_periodStart === ""){

    		$('#ta_periodEnd').val('');
   			$('#idErrorMessage').html("Data-Relation : Please select Starting Date!");
			$('#idErrorModal').modal('show');
			// $('#ta_periodDays').val("0");
    		ErrorTimer 	= 0;
			numofDays 	= 0;

    	}else if(date2 > date1){
   			
   			$('#ta_periodEnd').val(ta_periodStart);
   			$('#idErrorMessage').html("Data-Relation : Sorry Date is Invalid, Please select Another Date!");
			$('#idErrorModal').modal('show');
			// $('#ta_periodDays').val("1");
   			ErrorTimer 	= 0;
   			numofDays 	= 1;
   		
   		}else{

   			$('#ta_periodEnd').val(ta_periodEnd);
   			var diff 		= date1 - date2;
			var numofDays 	= (diff/(1000 * 3600 * 24));
   			
   		}

		if(numofDays > 1){
			document.getElementById("ta_periodDaysDropDown").disabled = true;
			$('#ta_periodDaysDropDown').val("Whole Day");
			numofDays = numofDays + 1;
		}else{
			numofDays = numofDays + parseFloat(ta_periodDaysDrop);
			document.getElementById("ta_periodDaysDropDown").disabled = false;
			if(ta_periodDaysDrop == 0.5){
				$('#ta_periodDaysDropDown').val("Half Day");
			}else{
				$('#ta_periodDaysDropDown').val("Whole Day");
			}
		}
		$('#ta_periodDays').val(numofDays);	
		
   	}

   	function trapDays(){

   		var ta_mtkaID = $('#ta_mtkaID').html();
   		var numofDays = $('#ta_periodDays').val();
		if(ta_mtkaID == 1 || ta_mtkaID == 3){

			var pdTempStart 	= new Date($('#ta_periodStart').val());
			var getmonthStart 	= pdTempStart.getMonth() + 1;
			var ta_periodStart 	= getmonthStart+'-'+pdTempStart.getDate()+'-'+pdTempStart.getFullYear();
			var FirstDate 		= new Date(ta_periodStart);
			var SecondDate 		= new Date(latestDate);
			const diffTime 		= Math.abs(SecondDate - FirstDate);
			const diffDays 		= Math.ceil(diffTime / (1000 * 60 * 60 * 24));

			if(SecondDate < FirstDate){

				$('#totaldays').html(diffDays);
				var tempDaysCount 	= 0;
				var tempMessage 	= "";
		   		if(numofDays == 0.5){
		   			tempDaysCount = 1;
		   			tempMessage = "Must 1 Day prior";
		   		}else if(numofDays == 1){
		   			tempDaysCount = 3;
		   			tempMessage = "Must 3 Days prior";
		   		}else if(numofDays >= 2 && numofDays <= 4){
		   			tempDaysCount = 5;
		   			tempMessage = "Must 5 Days prior";
		   		}else if(numofDays >= 5){
		   			tempDaysCount = 14;
		   			tempMessage = "Must 2 Weeks or a Month prior";
		   		}

		   		if(tempDaysCount > diffDays){

		   			$('#idErrorMessage').html("Data-Relation : Sorry, "+tempMessage);
					$('#idErrorModal').modal('show');
		    		ErrorTimer = 0;
		    		$('#idActivitiesDropDown').val("Absent");
		    		$('#idActivityTitle').html("Event : Absent");
		    		// $('#ta_periodEnd').val($('#ta_periodStart').val());
		    		// $('#ta_periodDays').val('1');
		   		}else{
		   			$('#idActivitiesDropDown').val("Vacation Leave");
		   			$('#idActivityTitle').html("Event : Vacation Leave");
		   		}
			}else{
				$('#idActivitiesDropDown').val("Absent");
				$('#idActivityTitle').html("Event : Absent");
				
			}

			// if(diffDays > 1){
    		// 	document.getElementById("ta_periodDaysDropDown").disabled = true;
    		// }else{
    		// 	document.getElementById("ta_periodDaysDropDown").disabled = false;
    		// }
    		// alert(diffDays);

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

		}

   	}


   	$('#ta_periodDaysDropDown').change(function(){

   		var ta_periodStart 		= $('#ta_periodStart').val();
   		var ta_periodEnd 		= $('#ta_periodEnd').val();
   		var date1 				= new Date(ta_periodEnd);
    	var date2 				= new Date(ta_periodStart);
    	var ta_periodDaysDrop  	= $('#ta_periodDaysDropDown').children(":selected").attr("id");

    	if(ta_periodStart === ""){

    		$('#ta_periodEnd').val('');
   			$('#idErrorMessage').html("Data-Relation : Please select Starting Date!");
			$('#idErrorModal').modal('show');
			$('#ta_periodDays').val("0");
    		ErrorTimer = 0;

    	}else if(date2 > date1){
   			
   			$('#ta_periodEnd').val(ta_periodStart);
   			$('#idErrorMessage').html("Data-Relation : Sorry Date is Invalid, Please select Another Date!");
			$('#idErrorModal').modal('show');
   			$('#ta_periodDays').val("1");
   			ErrorTimer = 0;

   		}else{

   			$('#ta_periodEnd').val(ta_periodEnd);
   			var diff 		= date1 - date2;
   			var numofDays 	= (diff/(1000 * 3600 * 24)) + parseFloat(ta_periodDaysDrop);
   			$('#ta_periodDays').val(numofDays);

   		}

   		trapDays();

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

	// Undertime and Overtime Information here

	function tuo_category() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activities.php',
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
   			$('#tuo_remark').html("cancelled");
   		}else{
   			$('#tuo_remark').html(idActivitiesCategory);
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
   		
   		var EmpID 				= $('#idEmpID').html();
		var me_appID 			= $('#EmpAppID').html();
   		var EmpParticular 		= $('#idEmploymentStatusParticular').html();
   		var epos_headmposID 	= $('#epos_headmposID').html();
   		var epos_deputymposID 	= $('#epos_deputymposID').html();
   		var branch_id 			= $('#branch_id').html();
   		var company_id 			= $('#company_id').html();

   		if(EmpID == 0){

   			ErrorTimer = 0;
   			$('#idErrorMessage').html("Data-Relation : Please select Employee before to Continue!");
			$('#idErrorModal').modal('show');

   		}else{

   			if(epos_headmposID == 0 && epos_deputymposID == 0){

   				$('#idErrorMessage').html('Data-Relation : Please contact HR Personnel to configure your Approval Head');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}else{

   				if(branch_id == 0 || company_id == 0){

	   				$('#idErrorMessage').html('Data-Relation : Please contact HR Personnel to configure your Company & Branch');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	   			}else{

		   			if(EmpParticular === "Active"){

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
				   			$('#tuo_remark').html("cancelled");
				   		}else{
				   			$('#tuo_remark').html(idActivitiesCategory);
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

						$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
						$('#idErrorModal').modal('show');
						ErrorTimer = 0;

					}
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
   			$('#idErrorMessage').html("Data-Relation : Please select Starting Date!");
			$('#idErrorModal').modal('show');

    	}else if(date2 > date1){
   			
   			$('#tuo_periodEndDate').val(tuo_periodStartDate);
   			ErrorTimer = 0;
   			$('#idErrorMessage').html("Data-Relation : Sorry Date is Invalid, Please select Another Date!");
			$('#idErrorModal').modal('show');
   			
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

   	// $('#tuo_breakDeduction').change(function(){

   	// 	periodTiemConsume();

   	// });

   	function periodTiemConsume(){
		
		// var tuo_breakDeduction 	= $('#tuo_breakDeduction').val();
		var tuo_periodStartDate = $('#tuo_periodStartDate').val();
		var tuo_periodStartTime = $('#tuo_periodStartTime').val();
   		var tuo_periodEndDate 	= $('#tuo_periodEndDate').val();
		var tuo_periodEndTime 	= $('#tuo_periodEndTime').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activities.php',
	        data:{ 	master_key:"periodTiemConsume", tuo_periodStartDate:tuo_periodStartDate, tuo_periodStartTime:tuo_periodStartTime, 
	        		tuo_periodEndDate:tuo_periodEndDate, tuo_periodEndTime:tuo_periodEndTime,},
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

   		var tou_id 					= $('#tou_id').html();
   		var idEmpID 				= $('#idEmpID').html();
   		var tuo_particular 			= $('#tuo_particular').val();
   		var tuo_categoryEventName 	= $('#tuo_categoryEventName').html();
   		var tuo_categoryID 			= $('#tuo_categoryID').html();
   		var tuo_categoryCode 		= $('#tuo_categoryCode').html();
   		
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

   		if(tuo_consume === 'false' || tuo_consume == 0 || tuo_particular === '' 
   				|| tuo_periodStartDate === '' || tuo_periodEndDate === '' || tuo_periodStartTime === '' 
   					|| tuo_periodEndTime === '' || tuo_categoryCode === "all"){

			ErrorTimer = 0;
   			$('#idErrorMessage').html("Data-Relation : False, Zero, Empty Field are'nt Allowed!");
			$('#idErrorModal').modal('show');

		}else if(tuo_consume < 0){

			ErrorTimer = 0;
   			$('#idErrorMessage').html("Data-Relation : Negative Time Consume not Allowed!");
			$('#idErrorModal').modal('show');

		}else{

			$('#idConfirmationUTOTitle').html("Event : "+tuo_categoryEventName + " is Ready!");
			$('#idConfirmationUTO').modal('show');

		}


   	});

   	$('#idConfirmationUTOEvent').on('click', function(){

   		var tou_id 					= $('#tou_id').html();
   		var idEmpID 				= $('#idEmpID').html();
   		var tuo_particular 			= $('#tuo_particular').val();
   		var tuo_categoryEventName 	= $('#tuo_categoryEventName').html();
   		var tuo_categoryID 			= $('#tuo_categoryID').html();
   		var tuo_categoryCode 		= $('#tuo_categoryCode').html();
   		var tuo_remark 				= $('#tuo_remark').html();
   		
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

   		var epos_headmposID 		= $('#epos_headmposID').html();
   		var epos_deputymposID 		= $('#epos_deputymposID').html();
   		var branch_id 				= $('#branch_id').html();
   		var company_id 				= $('#company_id').html();


		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activities.php',
			data: 	{ master_key: "idConfirmationUTOEvent", tou_id:tou_id, idEmpID:idEmpID, tuo_particular:tuo_particular, 
					tuo_categoryEventName:tuo_categoryEventName, tuo_categoryID:tuo_categoryID, tuo_categoryCode:tuo_categoryCode, 
					tuo_periodStartDate:tuo_periodStartDate, tuo_periodEndDate:tuo_periodEndDate, tuo_remark:tuo_remark, 
					tuo_periodStartTime:tuo_periodStartTime, tuo_periodEndTime:tuo_periodEndTime, tuo_consume:tuo_consume, 
					epos_headmposID:epos_headmposID, epos_deputymposID:epos_deputymposID, branch_id:branch_id, company_id:company_id },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idConfirmationUTO').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewUnderOvertime').modal('hide');
					get_authEmpID();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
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

   	function idTimekeepingTrackingHeader() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idTimekeepingTrackingHeader" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#tktr_mtkthID').empty();
				$('#tktr_mtkthID').append(data);
			}

		});

   	}

	$('#idNewTrackingSlipBtn').on('click', function(){
   		
		$('#underMaintenance').modal('show');
		ErrorTimer = 0;

   		// var EmpID 				= $('#idEmpID').html();
		// var me_appID 			= $('#EmpAppID').html();
   		// var EmpParticular 		= $('#idEmploymentStatusParticular').html();
   		// var epos_headmposID 	= $('#epos_headmposID').html();
   		// var epos_deputymposID 	= $('#epos_deputymposID').html();
   		// var branch_id 			= $('#branch_id').html();
   		// var company_id 			= $('#company_id').html();

   		// if(EmpID == 0){

   		// 	ErrorTimer = 0;
   		// 	$('#idErrorMessage').html("Data-Relation : Please select Employee before to Continue!");
		// 	$('#idErrorModal').modal('show');

   		// }else{

   		// 	if(epos_headmposID == 0 && epos_deputymposID == 0){

   		// 		$('#idErrorMessage').html('Data-Relation : Please contact HR Personnel to configure your Approval Head');
		// 		$('#idErrorModal').modal('show');
		// 		ErrorTimer = 0;

   		// 	}else{

   		// 		if(branch_id == 0 || company_id == 0){

	   	// 			$('#idErrorMessage').html('Data-Relation : Please contact HR Personnel to configure your Company & Branch');
		// 			$('#idErrorModal').modal('show');
		// 			ErrorTimer = 0;

	   	// 		}else{

		//    			if(EmpParticular === "Active"){

		// 		   		$('#idNewTrackingSlipTitle').html("Event : Tracking Slip");
		// 		   		$('#tktr_id').html("0");
		// 		   		$('#tktr_particular').val("");
		// 		   		$('#tktr_hrRemarks').val("approvedwithpay");
		// 		   		$('#tktr_hrNotation').val("");
		// 		   		$('#tktr_approvedBy').html("0");
		// 		   		$('#idSearchapprovedbyTracking').val("");
		// 		   		$('#tktr_periodDate').val(datetodayformat);

		// 		   		$('#idNewTrackingSlipForm').modal('show');

		// 			}else{

		// 				$('#idErrorMessage').html('Data-Relation : Employee is Already '+EmpParticular);
		// 				$('#idErrorModal').modal('show');
		// 				ErrorTimer = 0;

		// 			}
		// 		}
		// 	}
			
   		// }
   		
   	});

   	$('#idNewTrackingSlipSave').on('click', function(){

   		var tktr_id 		= $('#tktr_id').html();
   		var idEmpID 		= $('#idEmpID').html();
   		// var tktr_periodDate = $('#tktr_periodDate').val();

   		var pdTempStart 	= new Date($('#tktr_periodDate').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var tktr_periodDate = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

   		var tktr_mtkthID 	= $('#tktr_mtkthID').children(":selected").attr("id");
   		var tktr_EventName 	= $('#tktr_mtkthID').val();
   		var tktr_particular = $('#tktr_particular').val();
   		var tktr_approvedBy = $('#tktr_approvedBy').html();
   		var tktr_hrRemarks 	= $('#tktr_hrRemarks').html();
   		var tktr_hrNotation = $('#tktr_hrNotation').html();

   		if(idEmpID == 0 || tktr_periodDate === '' || tktr_mtkthID == null || tktr_mtkthID === '' 
   				|| tktr_particular === '' || tktr_hrRemarks === '' || tktr_approvedBy == 0){

			ErrorTimer = 0;
   			$('#idErrorMessage').html("Data-Relation : False, Zero, Empty Field are'nt Allowed!");
			$('#idErrorModal').modal('show');

		}else{

			$('#idConfirmationTrackingTitle').html("Event : "+tktr_EventName + " is Ready!");
			$('#idConfirmationTracking').modal('show');

		}


   	});

   	$('#idConfirmationTrackingEvent').on('click', function(){

   		var tktr_id 		= $('#tktr_id').html();
   		var idEmpID 		= $('#idEmpID').html();
   		// var tktr_periodDate = $('#tktr_periodDate').val();

   		var pdTempStart 	= new Date($('#tktr_periodDate').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var tktr_periodDate = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

   		var tktr_mtkthID 	= $('#tktr_mtkthID').children(":selected").attr("id");
   		var tktr_particular = $('#tktr_particular').val();
   		var tktr_approvedBy = $('#tktr_approvedBy').html();
   		var tktr_hrRemarks 	= $('#tktr_hrRemarks').val();
   		var tktr_hrNotation = $('#tktr_hrNotation').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activities.php',
			data: 	{ master_key: "idConfirmationTrackingEvent", tktr_id:tktr_id, idEmpID:idEmpID, tktr_periodDate:tktr_periodDate, 
					tktr_mtkthID:tktr_mtkthID, tktr_particular:tktr_particular, tktr_approvedBy:tktr_approvedBy, 
					tktr_hrRemarks:tktr_hrRemarks, tktr_hrNotation:tktr_hrNotation, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idConfirmationTracking').modal('hide');
	        	if(data === "success"){

	        		$('#idTimekeepingActivities').val('TRACKING');
	        		$('#idtamtkaID').html('10')
	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewTrackingSlipForm').modal('hide');
					get_authEmpID();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#idTimekeepingActivities').val('TRACKING');
	        		$('#idtamtkaID').html('10')
	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewTrackingSlipForm').modal('hide');
					get_authEmpID();

	        	}

			}

		});
   		
   	});
   	

   	$('#idActivitiesRequestCancelSave').on('click', function(){

   		var idActivitiesID 		= $('#idActivitiesCancelLinkID').html();
   		var idCanlceParticular 	= $('#idActivitiesRequestCancelReason').val();
   		if(idCanlceParticular === ""){

   			$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;
   			
   		}else{

   			$('#idActivitiesRequestCancelConfirmationTitle').html('Cancellation #'+idActivitiesID+' is Ready');
   			$('#idActivitiesRequestCancelConfirmationReason').html('Reason : '+idCanlceParticular);
   			$('#idActivitiesRequestCancelConfirmation').modal('show');
   		}

   	});

   	$('#idActivitiesRequestCancelConfirmationSave').on('click', function(){

   		var idActivitiesID 		= $('#idActivitiesCancelLinkID').html();
   		var ntkarca_mtkaID 		= $('#idActivitiesCancelmtkaID').html();
   		var idCanlceParticular 	= $('#idActivitiesRequestCancelReason').val();
   		var epos_headmposID 	= $('#epos_headmposID').html();
   		var epos_deputymposID 	= $('#epos_deputymposID').html();
   		var branch_id 			= $('#branch_id').html();
   		var company_id 			= $('#company_id').html();

   		if(idCanlceParticular === ""){

   			$('#idErrorMessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#idErrorModal').modal('show');
	    	ErrorTimer = 0;
   			
   		}else{

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activities.php',
		        data:{ 	master_key:"idActivitiesRequestCancelConfirmationSave", idActivitiesID:idActivitiesID, 
		        		idCanlceParticular:idCanlceParticular, epos_headmposID:epos_headmposID, 
		        		epos_deputymposID:epos_deputymposID, branch_id:branch_id, company_id:company_id, 
		        		ntkarca_mtkaID:ntkarca_mtkaID },
		        success: function(data) {
		        	// alert(data);
		        	$('#idActivitiesRequestCancelConfirmation').modal('hide');
		        	$('#dataloadingTitle').html(data);
	                $('#dataloading').modal('show');
	                $('#idActivitiesRequestCancel').modal('hide');
	                get_authEmpID();
		        }
		    });

   		}
   	});



});