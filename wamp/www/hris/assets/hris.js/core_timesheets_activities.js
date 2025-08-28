$(document).ready(function(){

	$(document).bind("contextmenu",function(e){
        return false;
   	});
   	
   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#modalerrorhandler').modal('hide');
	    	$('#dataloading').modal('hide');
	    	$('#underMaintenance').modal('hide');
	    	$('#underMaintenanceChangeDetails').modal('hide');
	    }
   	}

   	var datetodayformat = $('#datetodayformat').html();
   	var latestDate 		= $('#latestDate').html();

   	$('#dataloadingTitle').html("Please Wait!");
   	$('#dataloading').modal('show');
   	// getTrapDate();
   	showtimekeepingperiodcover();
   	showlistofmasterfiletrackingcategory();
   	idTimekeepingRemark();
   	getEmployee();

   	function showtimekeepingperiodcover(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"showtimekeepingperiodcoverLatest" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var periodCover = data.split("*+*+*");
                $('#periodstart').html(periodCover[0]);
                $('#periodend').html(periodCover[1]);
                $('#trapPeriodStart').html(periodCover[2]);
                $('#trapPeriodEnd').html(periodCover[3]);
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

   	function getEmployee(){

   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activities.php',
	        data:{ 	master_key:"getEmployee", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
			    var idEmployee 			= data.split("*+*+*");
			    var idKey 				= idEmployee[0];
			    var idEmpID 			= idEmployee[1];
			    var idEmpName 			= idEmployee[2];
			    var idEmpWorkStatus 	= idEmployee[3];
			    var imagesource 		= idEmployee[4];
			    var idEmpPosition		= idEmployee[5];
			    var idEmpStatus			= idEmployee[6];
			    var idEmpCompanyID		= idEmployee[7];
			    var EmpAppID			= idEmployee[8];
			    var mes_particular		= idEmployee[9];
			    var comp_name			= idEmployee[10];
			    var branch_name			= idEmployee[11];
			    var getempRate			= idEmployee[12];
			    var me_gender			= idEmployee[13];
			    var getCivilStatus		= idEmployee[14];
			    var epos_headmposID		= idEmployee[15];
			    var epos_deputymposID	= idEmployee[16];
			    var branch_id			= idEmployee[17];
			    var company_id			= idEmployee[18];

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

   		var idActivities 	= $('#idTimekeepingActivities').children(":selected").attr("id");
   		var idActivitiesArr = idActivities.split("*+*+*");
   		$('#idtamtkaID').html(idActivitiesArr[1]);
   		$('#dataloadingTitle').html("Please Wait!");
   		$('#dataloading').modal('show');
   		get_authEmpID();

   	});

   	function idActivitiesDropDown() {

   		var me_gender 				= $('#me_gender').html();
   		var EmpID 					= $('#idEmpID').html();
		var me_appID 				= $('#EmpAppID').html();
		var getCivilStatus 			= $('#getCivilStatus').html();
   		var idRemainingActivities 	= $('#remaining_activities').html();
   		var idRemainingBirthday 	= $('#current_birthday').html();
   		var idRemainingAnniversary	= $('#current_anniversary').html();
   		var idRemaining_soloparent 	= $('#remaining_soloparent').html();
   		var YearSelect 				= $('#spanofyears').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activities.php',
			data: 	{ master_key: "idActivitiesDropDown", idRemainingActivities:idRemainingActivities, 
					idRemainingBirthday:idRemainingBirthday, idRemainingAnniversary:idRemainingAnniversary, 
					me_gender:me_gender, getCivilStatus:getCivilStatus, me_appID:me_appID, YearSelect:YearSelect, 
					EmpID:EmpID, idRemaining_soloparent:idRemaining_soloparent },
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
		var idActivitiesmtkanumdays = idActivitiesDropTemp[3];
		var idActivitiesDropDownNm 	= $('#idActivitiesDropDown').val();
   		$('#idActivityTitle').html("CATEGORY : " + idActivitiesDropDownNm);
   		$('#ta_EventName').html(idActivitiesDropDownNm);
   		$('#ta_mtkaID').html(idActivitiesID);
   		$('#ta_mtkaCode').html(idActivitiesCode);
   		$('#ta_remark').html(idActivitiesCategory);
   		$('#mtka_numdays').html(idActivitiesmtkanumdays);
   		taPeriodStartandEnd();

   	});

   	function get_authEmpID() {

   		var ta_mtkaID 		= $('#idtamtkaID').html();
   		var EmpID 			= $('#idEmpID').html();
		var me_appID 		= $('#EmpAppID').html();
   		var YearSelect 		= $('#spanofyears').val();
   		var idPeriodStart 	= $('#periodstart').html();
   		// var trapPeriodEnd 	= $('#trapPeriodEnd').html();
   		var pdTempStart 	= new Date($('#trapPeriodEnd').html());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var trapPeriodEnd 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activities.php',
			data: 	{ master_key: "get_authEmpID", YearSelect:YearSelect, EmpID:EmpID, me_appID:me_appID, 
					ta_mtkaID:ta_mtkaID, idPeriodStart:idPeriodStart, trapPeriodEnd:trapPeriodEnd },
			success: function(data){
				// alert(data);
				// console.log(data);
				var activities_n = data.split("*+*+*");
				$('#total_activities').html(activities_n[0]);
				$('#current_activities').html(activities_n[1]);
				$('#remaining_leaves').html(activities_n[2]);
				$('#remaining_activities').html(activities_n[3]);
				$('#remaining_soloparent').html(activities_n[4]);
				$('#current_birthday').html(activities_n[5]);
				$('#current_anniversary').html(activities_n[6]);
				$('#timesheetactivitieslist').empty();
				$('#timesheetactivitieslist').append(activities_n[7]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
				idActivitiesDropDown();
				showlistofmasterfileunderovercategory();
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

   			$('#idCancelConfirmationTitle').html("Cancellation of "+idtimesheetName+" is ready");
   			$('#idCancelConfirmationID').html(idtimesheetActivityID);
   			$('#idCancelConfirmation_mtkaID').html(idtimesheetMActivityID);
   			$('#idCancelConfirmation_Name').html(idtimesheetName);
   			$('#idtimesheetActivitySer').html(idtimesheetActivitySer);
   			$('#idCancelConfirmation').modal('show');

   		}else if(idtimesheetActivityKey === "Edit"){

   			if(idtimesheetMActivityID == 21 || idtimesheetMActivityID == 22){

   				$('#idUnderOvertimeTitle').html('CATEGORY : '+idtimesheetActivitySer);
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
   				$('#modalunderovertime').modal('show');


   			}else if(idtimesheetMActivityID == 20){

				// suspension here 


			}else if(idtimesheetMActivityID == 10){

				// tracking slip code here
				$('#idNewTrackingSlipTitle').html("CATEGORY : TRACKING SLIP");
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
   				$('#modaltrackingslip').modal('show');

			}else{

				idTimekeepingActivitiesEdit();
	   			$('#idActivityTitle').html('CATEGORY : '+idtimesheetActivitySer);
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
	   			$('#modalactivitycategory').modal('show');

			}

		}else if(idtimesheetActivityKey === "Rchange"){

   			// $('#idConfirmEventTitle').html("Cancellation is Ready");
   			// $('#idCancelConfirmationID').html(idtimesheetActivityID);
   			// $('#idtimesheetActivitySer').html('SERIAL#'+idtimesheetActivitySer);
   			// $('#idCancelConfirmation').modal('show');

   			// $('#idActivitiesRequestChangemtkaID').html(idtimesheetMActivityID);
   			// $('#idActivitiesRequestChangemtkaName').html(idtimesheetName);
   			// $('#idActivitiesRequestChangeLinkID').html(idtimesheetActivityID);
   			// $('#idActivitiesRequestChangeTitle').html("Request For Change of Information");
	    	// $('#idActivitiesRequestChangeReason').val('');
	    	// $.ajax({
		    //     type: 	'POST',
		    //     url: 	'../assets/hris.php/core_timesheets_activities.php',
		    //     data:{ 	master_key:"idActivitiesRequestChange", ntka_id:idtimesheetActivityID, ntka_mtkaID:idtimesheetMActivityID },
		    //     success: function(data) {
		    //     	// alert(data);
		    //     	// console.log(data);
		    //     	var arrChangeInformation = data.split("*+*+*");
	        //         $('#idActivitiesRequestChangeParticular').empty();
	        //         $('#idActivitiesRequestChangeParticular').append(arrChangeInformation[0]);
	        //         $('#changeta_periodStart').val(arrChangeInformation[1]);
	        //         $('#changeta_periodEnd').val(arrChangeInformation[2]);
	        //         $('#changeta_periodDays').val(arrChangeInformation[3]);
	        //         $('#changeta_periodDaysDropDown').val(arrChangeInformation[4]);
	        //         if(arrChangeInformation[3] > 1){
			// 			document.getElementById("changeta_periodDaysDropDown").disabled = true;
			// 		}else{
			// 			document.getElementById("changeta_periodDaysDropDown").disabled = false;
			// 			if(arrChangeInformation[3] == 0.5){
			// 				$('#changeta_periodDaysDropDown').val("Half Day");
			// 			}else{
			// 				$('#changeta_periodDaysDropDown').val("Whole Day");
			// 			}
			// 		}
	        //         // $('[data-bs-toggle="tooltip"]').tooltip("hide");
		    //     }
		    // });
   			// $('#idActivitiesRequestChange').modal('show');

   			$('#underMaintenanceChangeDetails').modal('show');
   			ErrorTimer = 0;

   		}else if(idtimesheetActivityKey === "Rcancel"){

   			$('#idActivitiesCancelmtkaID').html(idtimesheetMActivityID);
   			$('#idActivitiesCancelmtkaName').html(idtimesheetName);
   			$('#idActivitiesCancelLinkID').html(idtimesheetActivityID);
   			$('#modalcancellationrequestTitle').html("Request For Cancellation");
	    	$('#modalcancellationrequestReason').val('');
	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activities.php',
		        data:{ 	master_key:"modalcancellationrequest", ntka_id:idtimesheetActivityID, ntka_mtkaID:idtimesheetMActivityID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                $('#modalcancellationrequestdetails').empty();
	                $('#modalcancellationrequestdetails').append(data);
	                $('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });
   			$('#modalcancellationrequest').modal('show');

   		}else if(idtimesheetActivityKey === "details"){

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activities.php',
		        data:{ 	master_key:"showactivitydetails", ntka_id:idtimesheetActivityID, ntka_mtkaID:idtimesheetMActivityID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                $('#showactivitydetailsinformation').empty();
	                $('#showactivitydetailsinformation').append(data);
	                $('[data-bs-toggle="tooltip"]').tooltip("hide");
		        }
		    });
		    $('#modalactivitydetails').modal('show');

		}else if(idtimesheetActivityKey === "print"){

			var transID = idtimesheetActivityID;
			var mtkaID 	= idtimesheetMActivityID;
			var mtkaNm 	= idtimesheetActivitySer;
			var EmpID 	= $('#EmpID').html();
			var remleav = $('#remaining_leaves').html();

			$.ajax({
	        	type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activities.php',
		        data:{ 	master_key:"printsheetactivitiesdetails", transID:transID, mtkaID:mtkaID, EmpID:EmpID, mtkaNm:mtkaNm, remleav:remleav },
		        success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printindividualtimesheetactivities.php", "_blank");
						
				}

			});
   		
   		}  		

   	});

   	$('#idCancelConfirmationEvent').on('click', function(){

   		var idCancelConfirmationID 		= $('#idCancelConfirmationID').html();
   		var idCancelConfirmation_mtkaID = $('#idCancelConfirmation_mtkaID').html();
   		var idCancelConfirmation_Name 	= $('#idCancelConfirmation_Name').html();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activities.php',
			data: 	{ master_key: "idCancelConfirmationEvent", idCancelConfirmationID:idCancelConfirmationID, 
					idCancelConfirmation_mtkaID:idCancelConfirmation_mtkaID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idCancelConfirmation').modal('hide');
				if(data === "success"){
					$('#dataloadingTitle').html('Successfully Cancelled ' + idCancelConfirmation_Name);
					$('#dataloading').modal('show');
					ErrorTimer = 0;
				}else if(data === "approved"){

					$('#modalerrorhandlermessage').html('Data-Relation : Sorry, already approved activity!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;
				}
				get_authEmpID();
				// 
				// if(data === "success"){
					

	        	// }else if(data === "cancelled"){

	        	// 	$('#modalerrorhandlermessage').html('Data-Relation : Sorry, already approved activity!');
				// 	$('#modalerrorhandler').modal('show');
				// 	ErrorTimer = 0;
	        	// }
				// get_authEmpID();
				
			}
		});

   	});

   	$('#spanofyears').change(function(){

   		$('#dataloadingTitle').html("Please Wait!");
   		$('#dataloading').modal('show');
   		get_authEmpID();

   	});


   	$('#newbtncategory').on('click', function(){

   		var EmpID 				= $('#idEmpID').html();
		var me_appID 			= $('#EmpAppID').html();
   		var EmpParticular 		= $('#idEmploymentStatusParticular').html();
   		var epos_headmposID 	= $('#epos_headmposID').html();
   		var epos_deputymposID 	= $('#epos_deputymposID').html();
   		var branch_id 			= $('#branch_id').html();
   		var company_id 			= $('#company_id').html();
   		var me_gender 			= $('#me_gender').html();
		var getCivilStatus 		= $('#getCivilStatus').html();
		var datetodayformat 	= $('#datetodayformat').html();

		$('#ta_periodStart').val(datetodayformat);
		$('#ta_periodEnd').val(datetodayformat);
		$('#ta_periodDays').val(1);

   		if(EmpID == 0){

   			$('#modalerrorhandlermessage').html("Data-Relation : Please select Employee before to Continue!");
			$('#modalerrorhandler').modal('show');
   			ErrorTimer = 0;

   		}else{


   			if(epos_headmposID == 0 && epos_deputymposID == 0){

   				$('#modalerrorhandlermessage').html('Data-Relation : Please contact HR Personnel to configure your Approval Head');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

   			}else{


   				if(branch_id == 0 || company_id == 0){

	   				$('#modalerrorhandlermessage').html('Data-Relation : Please contact HR Personnel to configure your Company & Branch');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

				}else if(me_gender == 0 || getCivilStatus == 0){

	   				$('#modalerrorhandlermessage').html('Data-Relation : Please contact your Employment to Update your Details');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	   			}else{

	   				if(EmpParticular === "Active"){

						var idActivitiesDropDownNm 	= $('#idActivitiesDropDown').val();
		   				var idActivitiesDropDown 	= $('#idActivitiesDropDown').children(":selected").attr("id");
				   		var idActivitiesDropTemp 	= idActivitiesDropDown.split("*+*+*");
				   		var idActivitiesCode 		= idActivitiesDropTemp[0];
				   		var idActivitiesID 			= idActivitiesDropTemp[1];
				   		var idActivitiesCategory 	= idActivitiesDropTemp[2];
				   		var idActivitiesmtkanumdays = idActivitiesDropTemp[3];
				   		$('#idActivityTitle').html("CATEGORY : " + idActivitiesDropDownNm);
				   		$('#ta_EventName').html(idActivitiesDropDownNm);
				   		$('#ta_mtkaID').html(idActivitiesID);
				   		$('#ta_mtkaCode').html(idActivitiesCode);
				   		$('#ta_remark').html(idActivitiesCategory);
   						$('#mtka_numdays').html(idActivitiesmtkanumdays);
				   		$('#ta_mtkrID').val("PERSONAL MATTERS");
				   		$('#ta_id').html("0");
				   		$('#ta_particular').val("");
				   		$('#ta_address').val("");
				   		$('#hr_particular').val("");
				   		$('#ta_approvedBy').html("0");
				   		$('#idSearchapprovedby').val("");
				   		$('#totaldays').html('1');
				   		
				   		// $('#ta_periodStart').val(datetodayformat);
				   		$('#ta_periodEnd').val(datetodayformat);
				   		$('#modalactivitycategory').modal('show');

					}else{

						$('#modalerrorhandlermessage').html('Data-Relation : Sorry for any inconvenience, we are unable to accommodate that request, '+
	   											'employee is no longer connected to the company. Status : '+EmpParticular);
						$('#modalerrorhandler').modal('show');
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

   		var periodend 			= $('#periodend').html();
   		
   		var numofDays 			= $('#ta_periodDays').val();
   		var latestDate 			= $('#latestDate').html();
		var trapPeriodStart 	= $('#trapPeriodStart').html();
		var trapPeriodEnd 		= $('#trapPeriodEnd').html();
    	var ta_periodDaysDrop  	= $('#ta_periodDaysDropDown').children(":selected").attr("id");

   		if(ta_periodDays === 'false' 
   			|| ta_periodDays == 0 
   				|| ta_periodStart === '' 
   					|| ta_periodEnd === '' 
   						|| ta_particular === '' 
   							|| ta_address === ''){

   			$('#modalerrorhandlermessage').html("Data-Relation : False, Zero, Empty Field are'nt allowed!");
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else if(ta_periodStart != ta_periodEnd && ta_periodDays == 1){

   			$('#modalerrorhandlermessage').html("Data-Relation : Please double check your date range!");
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			var latestperiodend 	= new Date(periodend);
	   		var latestDate 			= new Date(latestDate);
	   		var taActivityStartDate = new Date(ta_periodEnd);
	    	var taActivityEndDate 	= new Date(ta_periodStart);
	    	var trapPeriodStart 	= new Date(trapPeriodStart);
	    	var trapPeriodEnd 		= new Date(trapPeriodEnd);

	    	if(latestDate <= trapPeriodEnd){

				if(trapPeriodStart <= taActivityEndDate){

					$('#idConfirmEventTitle').html("CATEGORY : "+ta_EventName + " is Ready!");
					$('#idConfirmation').modal('show');

				}else{

					$('#ta_periodDays').html('1');
					document.getElementById("ta_periodDaysDropDown").disabled = false;
					$('#ta_periodStart').val(datetodayformat);
					$('#ta_periodEnd').val(datetodayformat);
					$('#idActivitiesDropDown').val("ABSENT");
					$('#idActivityTitle').html("CATEGORY : ABSENT");
		   			$('#modalerrorhandlermessage').html("Data-Relation : The final filing and approval of the "+
		   								"activities will happen on the 2nd and 17th of every month");
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;
				}

			}else{

				if(latestperiodend < taActivityEndDate){

					$('#idConfirmEventTitle').html("CATEGORY : "+ta_EventName + " is Ready!");
					$('#idConfirmation').modal('show');

				}else{

					$('#ta_periodDays').html('1');
					document.getElementById("ta_periodDaysDropDown").disabled = false;
					$('#ta_periodStart').val(datetodayformat);
					$('#ta_periodEnd').val(datetodayformat);
					$('#idActivitiesDropDown').val("ABSENT");
					$('#idActivityTitle').html("CATEGORY : ABSENT");
		   			$('#modalerrorhandlermessage').html("Data-Relation : The final filing and approval of the "+
		   								"activities will happen on the 2nd and 17th of every month");
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

				}

			}

		}

   	});

   	// $('#ta_periodStart').change(function(){
   	// 	taPeriodStartandEnd();
   	// });

   	$('#ta_periodStart').on('input', function() {
		taPeriodStartandEnd();
	});

   	// $('#ta_periodEnd').change(function(){
   	// 	taPeriodStartandEnd();
   	// });

   	$('#ta_periodEnd').on('input', function() {
		taPeriodStartandEnd();
	});


   	$('#ta_periodDaysDropDown').change(function(){

   		taPeriodStartandEnd();

   	});

   	function taPeriodStartandEnd() {

   		var currentLeave 		= $('#remaining_activities').html();
   		var currentSoloparent 	= $('#remaining_soloparent').html();
   		var ta_mtkaID 			= $('#ta_mtkaID').html();
	   	var numofDays 			= $('#ta_periodDays').val();
		var latestDate 			= $('#latestDate').html();
		var trapPeriodStart 	= $('#trapPeriodStart').html();
		var trapPeriodEnd 		= $('#trapPeriodEnd').html();
   		var ta_periodStart 		= $('#ta_periodStart').val();
   		var ta_periodEnd 		= $('#ta_periodEnd').val();

   		var periodend 			= $('#periodend').html();
   		var latestperiodend 	= new Date(periodend);
   		
   		var latestDate 			= new Date(latestDate);
   		var taActivityStartDate = new Date(ta_periodEnd);
    	var taActivityEndDate 	= new Date(ta_periodStart);
    	var periodSelectedStart = new Date(ta_periodStart);
    	var trapPeriodStart 	= new Date(trapPeriodStart);
    	var trapPeriodEnd 		= new Date(trapPeriodEnd);
    	var periodCoverEnd 		= new Date(periodend);
    	var ta_periodDaysDrop  	= $('#ta_periodDaysDropDown').children(":selected").attr("id");

    	if(ta_periodStart === ""){

    		$('#ta_periodEnd').val(datetodayformat);
    		$('#totaldays').html('0');

    	}else if(taActivityEndDate > taActivityStartDate){
   			
   			$('#ta_periodEnd').val(ta_periodStart);
   			$('#totaldays').html('0');
   		
   		}else{

   			$('#ta_periodEnd').val(ta_periodEnd);
   			$('#totaldays').html('0');
   			
   		}

   		var pdTempStart 	= new Date($('#ta_periodStart').val());
		var getmonthStart 	= pdTempStart.getMonth() + 1;
		var ta_periodStart 	= getmonthStart+'-'+pdTempStart.getDate()+'-'+pdTempStart.getFullYear();
		var FirstDate 		= new Date(ta_periodStart);
		var SecondDate 		= new Date(latestDate);
		const diffTime 		= Math.abs(SecondDate - FirstDate);
		const diffDays 		= Math.ceil(diffTime / (1000 * 60 * 60 * 24));
		$('#totaldays').html(diffDays);

    	if(latestDate <= trapPeriodEnd){

    		if(periodSelectedStart >= trapPeriodStart){

    			getStardEndDateTrap();

    		}else{

				$('#ta_periodDays').html('1');
				document.getElementById("ta_periodDaysDropDown").disabled = false;
				$('#ta_periodStart').val(datetodayformat);
				$('#ta_periodEnd').val(datetodayformat);
				$('#idActivitiesDropDown').val("ABSENT");
				$('#idActivityTitle').html("CATEGORY : ABSENT");
				$('#modalerrorhandlermessage').html("Data-Relation : The final filing and approval of the "+
									"activities will happen on the 2nd and 17th of every month");
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;
				// getStardEndDateTrap();

    		}

    	}else{

			if(periodSelectedStart > periodCoverEnd){

    			getStardEndDateTrap();

    		}else{

				$('#ta_periodDays').html('1');
				document.getElementById("ta_periodDaysDropDown").disabled = false;
				$('#ta_periodStart').val(datetodayformat);
				$('#ta_periodEnd').val(datetodayformat);
				$('#idActivitiesDropDown').val("ABSENT");
				$('#idActivityTitle').html("CATEGORY : ABSENT");
				$('#modalerrorhandlermessage').html("Data-Relation : The final filing and approval of the "+
									"activities will happen on the 2nd and 17th of every month");
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;
				// getStardEndDateTrap();

    		}

    	}

   	}

   	function getStardEndDateTrap(){

   		var totaldays 			= $('#totaldays').html();
   		var latestDate 			= $('#latestDate').html();
   		var currentLeave 		= $('#remaining_activities').html();
   		var currentSoloparent 	= $('#remaining_soloparent').html();
   		var mtka_numdays 		= $('#mtka_numdays').html();
   		var ta_mtkaID 			= $('#ta_mtkaID').html();
   		var ta_periodStart 		= $('#ta_periodStart').val();
   		var ta_periodEnd 		= $('#ta_periodEnd').val();
   		var taActivityStartDate = new Date(ta_periodEnd);
    	var taActivityEndDate 	= new Date(ta_periodStart);
		var FirstDate 			= new Date(ta_periodStart);
		var SecondDate 			= new Date(latestDate);
    	var ta_periodDaysDrop  	= $('#ta_periodDaysDropDown').children(":selected").attr("id");
   		var diff 				= taActivityStartDate - taActivityEndDate;
		var numofDays 			= (diff/(1000 * 3600 * 24));
		if(numofDays > 1){
			$('#ta_periodDaysDropDown').val("Whole Day");
			numofDays = numofDays + 1;
		}else{
			numofDays = numofDays + parseFloat(ta_periodDaysDrop);
			if(ta_periodDaysDrop == 0.5){
				$('#ta_periodDaysDropDown').val("Half Day");
			}else{
				$('#ta_periodDaysDropDown').val("Whole Day");
			}
		}

		if(numofDays > 1){
			document.getElementById("ta_periodDaysDropDown").disabled = true;
		}else{
			document.getElementById("ta_periodDaysDropDown").disabled = false;
		}

		var tempDaysCount 	= 0;
		var tempMessage 	= "";
   		if(numofDays == 0.5){
   			tempDaysCount 	= 1;
   			tempMessage 	= "Must 1 Day prior";
   		}else if(numofDays == 1){
   			tempDaysCount 	= 3;
   			tempMessage 	= "Must 3 Days prior";
   		}else if(numofDays >= 2 && numofDays <= 4){
   			tempDaysCount 	= 5;
   			tempMessage 	= "Must 5 Days prior";
   		}else if(numofDays >= 5){
   			tempDaysCount 	= 14;
   			tempMessage 	= "Must 2 Weeks or a Month prior";
   		}
   		$('#tempDaysCount').html(tempDaysCount);
		$('#ta_periodDays').val(numofDays);

		// alert(tempDaysCount+' '+numofDays);

		if(ta_mtkaID == 1 || ta_mtkaID == 2 || ta_mtkaID == 3 || ta_mtkaID == 25){

			if(FirstDate >= SecondDate){

				if(parseFloat(tempDaysCount) == parseFloat(totaldays)){
		   			
		   			if(parseFloat(currentLeave) < parseFloat(numofDays)){
						$('#idActivitiesDropDown').val("ABSENT");
						$('#idActivityTitle').html("CATEGORY : ABSENT");
						$('#modalerrorhandlermessage').html("Data-Relation : Sorry, Remaining Leave is "+currentLeave+ " Day(s)");
						$('#modalerrorhandler').modal('show');
						$('#tempDaysCount').html("1");
						ErrorTimer = 0;
			   		}else{
			   			$('#idActivitiesDropDown').val("LEAVE CREDIT");
		   				$('#idActivityTitle').html("CATEGORY : LEAVE CREDIT");
			   		}

				}else if(parseFloat(tempDaysCount) > parseFloat(totaldays)){

	   				$('#modalerrorhandlermessage').html("Data-Relation : Sorry, "+tempMessage);
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

		    		$('#idActivitiesDropDown').val("ABSENT");
		    		$('#idActivityTitle').html("CATEGORY : ABSENT");
		    		
		   		}else{

		   			if(parseFloat(currentLeave) < parseFloat(numofDays)){
						$('#idActivitiesDropDown').val("ABSENT");
						$('#idActivityTitle').html("CATEGORY : ABSENT");
						$('#modalerrorhandlermessage').html("Data-Relation : Sorry, Remaining Leave is "+currentLeave+ " Day(s)");
						$('#modalerrorhandler').modal('show');
						$('#tempDaysCount').html("1");
						ErrorTimer = 0;
			   		}else{
			   			$('#idActivitiesDropDown').val("LEAVE CREDIT");
		   				$('#idActivityTitle').html("CATEGORY : LEAVE CREDIT");
			   		}
		   		
		   		}

			}else{

				$('#idActivitiesDropDown').val("ABSENT");
				$('#idActivityTitle').html("CATEGORY : ABSENT");

			}

		}

		// if(ta_mtkaID == 1 || ta_mtkaID == 2 || ta_mtkaID == 25){

		// 	if(parseFloat(currentLeave) < parseFloat(numofDays)){
		// 		$('#idActivitiesDropDown').val("ABSENT");
		// 		$('#idActivityTitle').html("CATEGORY : ABSENT");
		// 		$('#modalerrorhandlermessage').html("Data-Relation : Sorry, Remaining Leave is "+currentLeave+ " Day(s)");
		// 		$('#modalerrorhandler').modal('show');
		// 		$('#tempDaysCount').html("1");
		// 		ErrorTimer = 0;
	 //   		}
				
		// }

		if(ta_mtkaID == 14){

			if(parseFloat(currentSoloparent) < parseFloat(numofDays)){
				$('#idActivitiesDropDown').val("ABSENT");
				$('#idActivityTitle').html("CATEGORY : ABSENT");
				$('#modalerrorhandlermessage').html("Data-Relation : Sorry, Available Solo Parent Leave is "+currentSoloparent+ " Day(s)");
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;
	   		}
				
		}

		if(ta_mtkaID == 5){

			if(parseFloat(mtka_numdays) < parseFloat(numofDays)){
				$('#idActivitiesDropDown').val("ABSENT");
				$('#idActivityTitle').html("CATEGORY : ABSENT");
				$('#modalerrorhandlermessage').html("Data-Relation : Sorry, Anniversary Leave is "+mtka_numdays+ " day only!");
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;
	   		}
				
		}

		if(ta_mtkaID == 4){

			if(parseFloat(mtka_numdays) < parseFloat(numofDays)){
				$('#idActivitiesDropDown').val("ABSENT");
				$('#idActivityTitle').html("CATEGORY : ABSENT");
				$('#modalerrorhandlermessage').html("Data-Relation : Sorry, Birthday Leave is "+mtka_numdays+ " day only!");
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;
	   		}
				
		}

		var idActivitiesDropDown 	= $('#idActivitiesDropDown').children(":selected").attr("id");
		var idActivitiesDropTemp 	= idActivitiesDropDown.split("*+*+*");
		var idActivitiesCode 		= idActivitiesDropTemp[0];
		var idActivitiesID 			= idActivitiesDropTemp[1];
		var idActivitiesCategory 	= idActivitiesDropTemp[2];
		var idActivitiesmtkanumdays = idActivitiesDropTemp[3];
		var idActivitiesDropDownNm 	= $('#idActivitiesDropDown').val();
   		$('#idActivityTitle').html("CATEGORY : " + idActivitiesDropDownNm);
   		$('#ta_EventName').html(idActivitiesDropDownNm);
   		$('#ta_mtkaID').html(idActivitiesID);
   		$('#ta_mtkaCode').html(idActivitiesCode);
   		$('#ta_remark').html(idActivitiesCategory);
   		$('#mtka_numdays').html(idActivitiesmtkanumdays);

   	}


   	$('#idConfirmationActivitySave').on('click', function(){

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

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activities.php',
			data: 	{ master_key: "idConfirmationActivitySave", ta_id:ta_id, idEmpID:idEmpID, 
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

	        		$('#dataloadingTitle').html('Successfully Filed');
					$('#dataloading').modal('show');
					$('#modalactivitycategory').modal('hide');
					get_authEmpID();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : Duplicate not Allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modalactivitycategory').modal('hide');
					get_authEmpID();

	        	}

			}

		});
   		
   	});



	// Undertime and Overtime Information here

	function showlistofmasterfileunderovercategory() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "showlistofmasterfileunderovercategory",  },
			success: function(data){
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
   		$('#idUnderOvertimeTitle').html("CATEGORY : " + tuo_categoryNm);
   		$('#tuo_categoryEventName').html(tuo_categoryNm);
   		$('#tuo_categoryID').html(idActivitiesID);
   		$('#tuo_categoryCode').html(idActivitiesCode);
   		if(idActivitiesCategory === "all"){
   			$('#tuo_remark').html("cancelled");
   		}else{
   			$('#tuo_remark').html(idActivitiesCategory);
   		}

   	});

	$('#newbtnunderovercategory').on('click', function(){
   		
   		var EmpID 				= $('#idEmpID').html();
		var me_appID 			= $('#EmpAppID').html();
   		var EmpParticular 		= $('#idEmploymentStatusParticular').html();
   		var epos_headmposID 	= $('#epos_headmposID').html();
   		var epos_deputymposID 	= $('#epos_deputymposID').html();
   		var branch_id 			= $('#branch_id').html();
   		var company_id 			= $('#company_id').html();
   		var me_gender 			= $('#me_gender').html();
		var getCivilStatus 		= $('#getCivilStatus').html();

   		if(EmpID == 0){

   			$('#modalerrorhandlermessage').html('Data-Relation : Sorry for any inconvenience, we are unable to accommodate that request, '+
	   											'please select employee before to continue');
			$('#modalerrorhandler').modal('show');
   			ErrorTimer = 0;

   		}else{

   			if(epos_headmposID == 0 && epos_deputymposID == 0){

   				$('#modalerrorhandlermessage').html('Data-Relation : Sorry for any inconvenience, we are unable to accommodate that request, '+
	   											'please contact your employment staff to configure your Approval Details');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

   			}else{

   				if(branch_id == 0 || company_id == 0){

	   				$('#modalerrorhandlermessage').html('Data-Relation : Sorry for any inconvenience, we are unable to accommodate that request, '+
	   											'please contact your employment staff to update your Company & Branch');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

				}else if(me_gender == 0 || getCivilStatus == 0){

	   				$('#modalerrorhandlermessage').html('Data-Relation : Sorry for any inconvenience, we are unable to accommodate that request, '+
	   											'please contact your employment staff to update your Information');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	   			}else{

		   			if(EmpParticular === "Active"){

						var tuo_categoryNm 			= $('#tuo_category').val();
		   				var tuo_category 			= $('#tuo_category').children(":selected").attr("id");
				   		var idActivitiesDropTemp 	= tuo_category.split("*+*+*");
				   		var idActivitiesCode 		= idActivitiesDropTemp[0];
				   		var idActivitiesID 			= idActivitiesDropTemp[1];
				   		var idActivitiesCategory 	= idActivitiesDropTemp[2];
				   		$('#idUnderOvertimeTitle').html("CATEGORY : " + tuo_categoryNm);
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
				   		$('#modalunderovertime').modal('show');

					}else{

						$('#modalerrorhandlermessage').html('Data-Relation : Sorry for any inconvenience, we are unable to accommodate that request, '+
	   											'employee is no longer connected to the company. Status : '+EmpParticular);
						$('#modalerrorhandler').modal('show');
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
   			$('#modalerrorhandlermessage').html("Data-Relation : Please select Starting Date!");
			$('#modalerrorhandler').modal('show');
    		ErrorTimer = 0;

    	}else if(date2 > date1){
   			
   			$('#tuo_periodEndDate').val(tuo_periodStartDate);
   			$('#modalerrorhandlermessage').html("Data-Relation : Sorry Date is Invalid, Please select Another Date!");
			$('#modalerrorhandler').modal('show');
   			ErrorTimer = 0;
   			
   		}else{

   			$('#tuo_periodEndDate').val(tuo_periodEndDate);

   		}

   		
   	});


   	$('#tuo_periodStartTime').on('input', function() {
		periodtimeconsume();
	});

   	// $('#tuo_periodEndTime').change(function(){
   	// 	periodtimeconsume();
   	// });
   	$('#tuo_periodEndTime').on('input', function() {
		periodtimeconsume();
	});

   	// $('#tuo_breakDeduction').change(function(){

   	// 	periodtimeconsume();

   	// });

   	function periodtimeconsume(){
		
		var tuo_periodStartDate = $('#tuo_periodStartDate').val();
		var tuo_periodStartTime = $('#tuo_periodStartTime').val();
		var tuo_periodEndTime 	= $('#tuo_periodEndTime').val();
		

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_activities.php',
	        data:{ 	master_key:"periodtimeconsume", tuo_periodStartDate:tuo_periodStartDate, tuo_periodStartTime:tuo_periodStartTime, 
	        		tuo_periodEndTime:tuo_periodEndTime,},
	        success: function(data) {
	        	$('#tuo_consume').val(data);
	        }
	    });

	}

   	// function periodtimeconsume(){
		
	// 	// var tuo_breakDeduction 	= $('#tuo_breakDeduction').val();
	// 	var tuo_periodStartDate = $('#tuo_periodStartDate').val();
	// 	var tuo_periodStartTime = $('#tuo_periodStartTime').val();
   	// 	var tuo_periodEndDate 	= $('#tuo_periodEndDate').val();
	// 	var tuo_periodEndTime 	= $('#tuo_periodEndTime').val();

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_timesheets_activities.php',
	//         data:{ 	master_key:"periodtimeconsume", tuo_periodStartDate:tuo_periodStartDate, tuo_periodStartTime:tuo_periodStartTime, 
	//         		tuo_periodEndDate:tuo_periodEndDate, tuo_periodEndTime:tuo_periodEndTime,},
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#tuo_consume').val(data);
	        	
	//         }
	//     });

	// }

	// $('#idAmbotNimo').on('click', function(){
	// 	periodtimeconsume();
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
   		// var pdTempEnd 				= new Date($('#tuo_periodEndDate').val());
		// var getmonthEnd 			= pdTempEnd.getMonth() + 1;
		// var tuo_periodEndDate 		= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

   		var tuo_periodStartTime 	= $('#tuo_periodStartTime').val();
   		var tuo_periodEndTime 		= $('#tuo_periodEndTime').val();
   		var tuo_consume 			= $('#tuo_consume').val();

   		if(tuo_consume === 'false' || tuo_consume == 0 || tuo_particular === '' || tuo_periodStartDate === '' || tuo_periodStartTime === '' 
   				|| tuo_periodEndTime === '' || tuo_categoryCode === "all"){

   			$('#modalerrorhandlermessage').html("Data-Relation : False, Zero, Empty Field are'nt Allowed!");
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else if(tuo_periodEndTime < tuo_periodStartTime){

			$('#modalerrorhandlermessage').html("Data-Relation : Sorry Time Interval is invalid");
			$('#modalerrorhandler').modal('show');
   			ErrorTimer = 0;

		}else if(tuo_consume < 0){

   			$('#modalerrorhandlermessage').html("Data-Relation : Negative Time Consume not Allowed!");
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			if(tuo_categoryID == 21 && tuo_consume === "3.01"){

				$('#modalerrorhandlermessage').html("Data-Relation : Sorry Undertime more than 3 Hours is not allowed!");
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

			}else if(tuo_categoryID == 21 && tuo_consume > 3.01){

				$('#modalerrorhandlermessage').html("Data-Relation : Sorry Undertime more than 3 Hours is not allowed!");
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

			}else{

				$('#idConfirmationUTOTitle').html("CATEGORY : "+tuo_categoryEventName + " is Ready!");
				$('#idConfirmationUTO').modal('show');

			}

				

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
   		// var pdTempEnd 				= new Date($('#tuo_periodEndDate').val());
		// var getmonthEnd 			= pdTempEnd.getMonth() + 1;
		// var tuo_periodEndDate 		= pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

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
					tuo_periodStartDate:tuo_periodStartDate, tuo_remark:tuo_remark, tuo_periodStartTime:tuo_periodStartTime, 
					tuo_periodEndTime:tuo_periodEndTime, tuo_consume:tuo_consume, epos_headmposID:epos_headmposID, 
					epos_deputymposID:epos_deputymposID, branch_id:branch_id, company_id:company_id },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idConfirmationUTO').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Filed');
					$('#dataloading').modal('show');
					$('#modalunderovertime').modal('hide');
					get_authEmpID();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : Duplicate not Allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modalunderovertime').modal('hide');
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

   	function showlistofmasterfiletrackingcategory() {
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

	$('#newbtntrackingslip').on('click', function(){
   	
   		var EmpID 				= $('#idEmpID').html();
		var me_appID 			= $('#EmpAppID').html();
   		var EmpParticular 		= $('#idEmploymentStatusParticular').html();
   		var epos_headmposID 	= $('#epos_headmposID').html();
   		var epos_deputymposID 	= $('#epos_deputymposID').html();
   		var branch_id 			= $('#branch_id').html();
   		var company_id 			= $('#company_id').html();

   		if(EmpID == 0){

   			$('#modalerrorhandlermessage').html("Data-Relation : Please select Employee before to Continue!");
			$('#modalerrorhandler').modal('show');
   			ErrorTimer = 0;

   		}else{

   			if(epos_headmposID == 0 && epos_deputymposID == 0){

   				$('#modalerrorhandlermessage').html('Data-Relation : Please contact HR Personnel to configure your Approval Head');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

   			}else{

   				if(branch_id == 0 || company_id == 0){

	   				$('#modalerrorhandlermessage').html('Data-Relation : Please contact HR Personnel to configure your Company & Branch');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	   			}else{

		   			if(EmpParticular === "Active"){

				   		$('#idNewTrackingSlipTitle').html("CATEGORY : TRACKING SLIP");
				   		$('#tktr_id').html("0");
				   		$('#tktr_particular').val("");
				   		$('#tktr_hrRemarks').val("approvedwithpay");
				   		$('#tktr_hrNotation').val("");
				   		$('#tktr_approvedBy').html("0");
				   		$('#idSearchapprovedbyTracking').val("");
				   		$('#tktr_periodDate').val(datetodayformat);
				   		$('#modaltrackingslip').modal('show');

					}else{

						$('#modalerrorhandlermessage').html('Data-Relation : Sorry for any inconvenience, we are unable to accommodate that request, '+
	   											'employee is no longer connected to the company. Status : '+EmpParticular);
						$('#modalerrorhandler').modal('show');
						ErrorTimer = 0;

					}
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
	        url: 	'../assets/hris.php/core_timesheets_activities.php',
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

   		if(idEmpID == 0 || tktr_periodDate === '' || tktr_mtkthID == null || tktr_mtkthID === '' || tktr_particular === ''){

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

   		var epos_headmposID 	= $('#epos_headmposID').html();
   		var epos_deputymposID 	= $('#epos_deputymposID').html();
   		var branch_id 			= $('#branch_id').html();
   		var company_id 			= $('#company_id').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_timesheets_activities.php',
			data: 	{ master_key: "idConfirmationTrackingEvent", tktr_id:tktr_id, idEmpID:idEmpID, tktr_periodDate:tktr_periodDate, 
					tktr_mtkthID:tktr_mtkthID,tktr_mtkthAttlog:tktr_mtkthAttlog, tktr_startTime:tktr_startTime, tktr_endTime:tktr_endTime, 
					tktr_particular:tktr_particular, epos_headmposID:epos_headmposID, epos_deputymposID:epos_deputymposID, branch_id:branch_id, 
					company_id:company_id, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idConfirmationTracking').modal('hide');
	        	if(data === "success"){

	        		$('#idTimekeepingActivities').val('TRACKING');
	        		$('#idtamtkaID').html('10')
	        		$('#dataloadingTitle').html('Successfully Filed');
					$('#dataloading').modal('show');
					$('#modaltrackingslip').modal('hide');
					get_authEmpID();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : Duplicate not Allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#idTimekeepingActivities').val('TRACKING');
	        		$('#idtamtkaID').html('10')
	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modaltrackingslip').modal('hide');
					get_authEmpID();

	        	}

			}

		});
   		
   	});
   	

   	$('#modalcancellationrequestSave').on('click', function(){

   		var idActivitiesID 		= $('#idActivitiesCancelLinkID').html();
   		var idCanlceParticular 	= $('#modalcancellationrequestReason').val();
   		if(idCanlceParticular === ""){

   			$('#modalerrorhandlermessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#modalerrorhandler').modal('show');
	    	ErrorTimer = 0;
   			
   		}else{

   			$('#modalcancellationrequestConfirmationTitle').html('Cancellation #'+idActivitiesID+' is Ready');
   			$('#modalcancellationrequestConfirmationReason').html('Reason : '+idCanlceParticular);
   			$('#modalcancellationrequestConfirmation').modal('show');
   		}

   	});

   	$('#modalcancellationrequestConfirmationSave').on('click', function(){

   		var idActivitiesID 		= $('#idActivitiesCancelLinkID').html();
   		var ntkarca_mtkaID 		= $('#idActivitiesCancelmtkaID').html();
   		var idCanlceParticular 	= $('#modalcancellationrequestReason').val();
   		var epos_headmposID 	= $('#epos_headmposID').html();
   		var epos_deputymposID 	= $('#epos_deputymposID').html();
   		var branch_id 			= $('#branch_id').html();
   		var company_id 			= $('#company_id').html();

   		if(idCanlceParticular === ""){

   			$('#modalerrorhandlermessage').html("Data-Relation : Empty Reason are not allowed!");
	    	$('#modalerrorhandler').modal('show');
	    	ErrorTimer = 0;
   			
   		}else{

   			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_timesheets_activities.php',
		        data:{ 	master_key:"modalcancellationrequestConfirmationSave", idActivitiesID:idActivitiesID, 
		        		idCanlceParticular:idCanlceParticular, epos_headmposID:epos_headmposID, 
		        		epos_deputymposID:epos_deputymposID, branch_id:branch_id, company_id:company_id, 
		        		ntkarca_mtkaID:ntkarca_mtkaID },
		        success: function(data) {
		        	// alert(data);
		        	$('#modalcancellationrequestConfirmation').modal('hide');
		        	$('#dataloadingTitle').html(data);
	                $('#dataloading').modal('show');
	                $('#modalcancellationrequest').modal('hide');
	                get_authEmpID();
		        }
		    });

   		}
   	});

   	//----change of date and information --------->

   	$('#changeta_periodStart').change(function(){

   		changetaPeriodStartandEnd();

   	});

   	$('#changeta_periodEnd').change(function(){

   		changetaPeriodStartandEnd();

   	});

   	$('#changeta_periodDaysDropDown').change(function(){

   		changetaPeriodStartandEnd();

   	});

   	function changetaPeriodStartandEnd() {

	   	var numofDays 			= $('#changeta_periodDays').val();
		var latestDate 			= $('#latestDate').html();
		var trapPeriodStart 	= $('#trapPeriodStart').html();
		var trapPeriodEnd 		= $('#trapPeriodEnd').html();
   		var ta_periodStart 		= $('#changeta_periodStart').val();
   		var ta_periodEnd 		= $('#changeta_periodEnd').val();

   		var periodend 			= $('#periodend').html();
   		var latestperiodend 	= new Date(periodend);
   		
   		var latestDate 			= new Date(latestDate);
   		var taActivityStartDate = new Date(ta_periodEnd);
    	var taActivityEndDate 	= new Date(ta_periodStart);
    	var trapPeriodStart 	= new Date(trapPeriodStart);
    	var trapPeriodEnd 		= new Date(trapPeriodEnd);
    	var ta_periodDaysDrop  	= $('#changeta_periodDaysDropDown').children(":selected").attr("id");

   		if(ta_periodStart === ""){

    		$('#changeta_periodEnd').val(datetodayformat);

    	}else if(taActivityEndDate > taActivityStartDate){
   			
   			$('#changeta_periodEnd').val(ta_periodStart);
   		
   		}else{

   			$('#changeta_periodEnd').val(ta_periodEnd);
   			
   		}

    	if(latestDate <= trapPeriodEnd){

			if(trapPeriodStart <= taActivityEndDate){

				changegetStardEndDateTrap();

			}else{

				$('#ta_periodDays').html('1');
				document.getElementById("ta_periodDaysDropDown").disabled = false;
				$('#changeta_periodStart').val(datetodayformat);
				$('#changeta_periodEnd').val(datetodayformat);
				$('#idActivitiesDropDown').val("ABSENT");
				$('#idActivityTitle').html("CATEGORY : ABSENT");
	   			$('#modalerrorhandlermessage').html("Data-Relation : The final filing and approval of the "+
	   								"activities will happen on the 2nd and 17th of every month");
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;
				// changegetStardEndDateTrap();

			}

		}else{

			if(latestperiodend < taActivityEndDate){

				changegetStardEndDateTrap();

			}else{

				$('#ta_periodDays').html('1');
				document.getElementById("ta_periodDaysDropDown").disabled = false;
				$('#changeta_periodStart').val(datetodayformat);
				$('#changeta_periodEnd').val(datetodayformat);
				$('#idActivitiesDropDown').val("ABSENT");
				$('#idActivityTitle').html("CATEGORY : ABSENT");
	   			$('#modalerrorhandlermessage').html("Data-Relation : The final filing and approval of the "+
	   								"activities will happen on the 2nd and 17th of every month");
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;
				changegetStardEndDateTrap();

			}

		}

   	}

   	function changegetStardEndDateTrap(){

   		var ta_periodStart 		= $('#changeta_periodStart').val();
   		var ta_periodEnd 		= $('#changeta_periodEnd').val();
   		var taActivityStartDate = new Date(ta_periodEnd);
    	var taActivityEndDate 	= new Date(ta_periodStart);
    	var ta_periodDaysDrop  	= $('#changeta_periodDaysDropDown').children(":selected").attr("id");
   		var diff 				= taActivityStartDate - taActivityEndDate;
		var numofDays 			= (diff/(1000 * 3600 * 24));
		if(numofDays > 1){
			$('#changeta_periodDaysDropDown').val("Whole Day");
			numofDays = numofDays + 1;
		}else{
			numofDays = numofDays + parseFloat(ta_periodDaysDrop);
			if(ta_periodDaysDrop == 0.5){
				$('#changeta_periodDaysDropDown').val("Half Day");
			}else{
				$('#changeta_periodDaysDropDown').val("Whole Day");
			}
		}

		if(numofDays > 1){
			document.getElementById("ta_periodDaysDropDown").disabled = true;
		}else{
			document.getElementById("ta_periodDaysDropDown").disabled = false;
		}

		$('#changeta_periodDays').val(numofDays);

   	}


});