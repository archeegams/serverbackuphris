$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });
   	
	// $('#dataloading').modal('show');

	current_periodcover();

	function current_periodcover(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_current.php',
	        data:{ 	master_key:"current_periodcover", },
	        success: function(data) {
	        	alert(data);
	        	console.log(data);
	        	var periodtemp = data.split('*+*+*');
	        	$('#periodcover').html("<i class='mdi mdi-calendar'></i> " + periodtemp[1] 
	        							+ " • " + periodtemp[2]);
	            // $('#recentactivities').empty();
				// $('#recentactivities').append(periodtemp[3]);
				$('#biometricLogs tbody').empty();
				$('#biometricLogs tbody').append(periodtemp[3]);
				// setTimeout(() => { $('#dataloading').modal('hide'); }, 100);
	        }
	    });

	}


	$('#biometricLogs').on('click','a',function(){

		var tks_remarks = $('#tks_remarks').html();

		if(tks_remarks === "posted"){

			$('#error_msg').html('Data-Relation : Timekeeping Attlog is Already ' 
							+ tks_remarks.toUpperCase() + '!');
			$('#iderrorModal').modal('show');

		}else{

		    var idAttloglistn  	= $(this).attr('id');
		    var idAttloglist 	= idAttloglistn.split("*#*#*");
		    var idKey 			= idAttloglist[0];
		    var idEmpID 		= idAttloglist[1];
		    var idPeriodDate 	= idAttloglist[2];
		    var idPeriodTime 	= idAttloglist[3];
		    var idPeriodTimein 	= idAttloglist[4];
		    var idPeriodMinutes = idAttloglist[5];

		    if(idKey === "idFirstInLate"){

		    	$('#idEmpID').html(idEmpID);
			    $('#idPeriodDate').html(idPeriodDate);
			    $('#idPeriodTime').html(idPeriodTime);
			    $('#idPeriodTimein').html(idPeriodTimein);
			    $('#idPeriodMinutes').html(idPeriodMinutes);
			    $('#idAttloglist_remark').html('Office Hour');

			    $('#idAttloglist_tardinessdate').html('TARDINESS DATE : ' + idPeriodDate);
			    $('#idAttloglist_tardinesstime').html('<i class="ph-clock-afternoon-bold ' + 
			    								'align-middle me-1"></i>' 
			    								+ idPeriodTime + ' • ' + idPeriodTimein);
			    $('#idAttloglist_tardinessdminutes').html('Note : Please Double check before to ' 
			    								+ 'Confirm <b class="text-primary-emphasis">' 
			    								+ idPeriodMinutes + ' minute(s)</b> Tardiness!');
			    $('#idAttloglist_tardinessFirstIn').modal('show');

			}else if(idKey === "idBreakTimeLate"){

				var idDeductionLate = 0;
				var idDeductionMin 	= 0;
				if(idPeriodMinutes > 60){
					idDeductionMin 	= 60;
					idDeductionLate = idPeriodMinutes - 60;
			    	
			    	$('#bidAttloglist_remark').html('Lunchtime');

			    }else{
			    	idDeductionLate = idPeriodMinutes;
			    }

				$('#bidEmpID').html(idEmpID);
			    $('#bidPeriodDate').html(idPeriodDate);
			    $('#bidPeriodTime').html(idPeriodTime);
			    $('#bidPeriodTimein').html(idPeriodTimein);
			    $('#bidPeriodMinutes').html(idDeductionLate);
			    $('#bidMinDeduction').html(idDeductionMin);
			    $('#bidMinTotal').html(idPeriodMinutes);

			    $('#bidAttloglist_tardinessdate').html('TARDINESS DATE : ' + idPeriodDate);
			    $('#bidAttloglist_tardinesstime').html('<i class="ph-clock-afternoon-bold ' + 
			    								'align-middle me-1"></i>' 
			    								+ idPeriodTime + ' • ' + idPeriodTimein);
			    $('#bidAttloglist_tardinessdminutes').html('Note : Please Double check before to ' 
			    								+ 'Confirm <b class="text-primary-emphasis">' 
			    								+ idDeductionLate + ' minute(s)</b> Tardiness!');
			    $('#idAttloglist_tardinessBreakTime').modal('show');

			}else if(idKey === "idSnackTimeLate"){

				var idDeductionLate = 0;
				var idDeductionMin 	= 0;
				if(idPeriodMinutes > 15){
					idDeductionMin 	= 15;
					idDeductionLate = idPeriodMinutes - 15;
			    	
			    	$('#bidAttloglist_remark').html('Breaktime');

			    }else{
			    	idDeductionLate = idPeriodMinutes;
			    }

				$('#bidEmpID').html(idEmpID);
			    $('#bidPeriodDate').html(idPeriodDate);
			    $('#bidPeriodTime').html(idPeriodTime);
			    $('#bidPeriodTimein').html(idPeriodTimein);
			    $('#bidPeriodMinutes').html(idDeductionLate);
			    $('#bidMinDeduction').html(idDeductionMin);
			    $('#bidMinTotal').html(idPeriodMinutes);

			    $('#bidAttloglist_tardinessdate').html('TARDINESS DATE : ' + idPeriodDate);
			    $('#bidAttloglist_tardinesstime').html('<i class="ph-clock-afternoon-bold ' + 
			    								'align-middle me-1"></i>' 
			    								+ idPeriodTime + ' • ' + idPeriodTimein);
			    $('#bidAttloglist_tardinessdminutes').html('Note : Please Double check before to ' 
			    								+ 'Confirm <b class="text-primary-emphasis">' 
			    								+ idDeductionLate + ' minute(s)</b> Tardiness!');
			    $('#idAttloglist_tardinessBreakTime').modal('show');

			}else if(idKey === "EventViewer"){

				var idViewerKey = idAttloglist[1];
		    	var idEventID 	= idAttloglist[2];

		    	if(idViewerKey === "tardiness"){
		    		
		    		$.ajax({
				        type: 	'POST',
				        url: 	'../assets/hris.php/core_timesheets_current.php',
				        data:{ 	master_key:"idEventViewer", idViewerKey:idViewerKey, 
				        		idEventID:idEventID },
				        success: function(data) {
				        	// alert(data);
				        	// console.log(data);
				        	var idEventN = data.split('*+*+*');
				        	$('#idEventTitle').html("Tardiness Deduction");
				        	$('#idEventDate').html(idEventN[1]);
				        	$('#idEventTStart').html(idEventN[2]);
				        	$('#idEventTEnd').html(idEventN[3]);
				        	$('#idEventSerial').html(idEventN[0]);
				        	$('#idEventParticular').html(idEventN[5]);
				        	$('#EventButton').html(idEventN[6]);
				        	$('#idEventViewer').modal('show');
				        }
				    });

				}else if(idViewerKey === "notimeinout"){

					$.ajax({
				        type: 	'POST',
				        url: 	'../assets/hris.php/core_timesheets_current.php',
				        data:{ 	master_key:"idEventViewer", idViewerKey:idViewerKey, 
				        		idEventID:idEventID },
				        success: function(data) {
				        	// alert(data);
				        	// console.log(data);
				        	var idEventN = data.split('*+*+*');
				        	$('#idEventTitle').html(idEventN[4] + ' Deduction');
				        	$('#idEventDate').html(idEventN[1]);
				        	$('#idEventTStart').html(idEventN[2]);
				        	$('#idEventTEnd').html(idEventN[3]);
				        	$('#idEventSerial').html(idEventN[0]);
				        	$('#idEventParticular').html(idEventN[5]);
				        	$('#EventButton').html(idEventN[6]);
				        	$('#idEventViewer').modal('show');
				        }
				    });

				// }else if(idViewerKey === "absent"){

				// 	$.ajax({
				//         type: 	'POST',
				//         url: 	'../assets/hris.php/core_timesheets_current.php',
				//         data:{ 	master_key:"idEventViewer", idViewerKey:idViewerKey, 
				//         		idEventID:idEventID },
				//         success: function(data) {
				//         	// alert(data);
				//         	// console.log(data);
				//         	var idEventN = data.split('*+*+*');
				//         	$('#idEventTitle').html(idEventN[4] + ' Deduction');
				//         	$('#idEventDate').html(idEventN[1]);
				//         	$('#idEventTStart').html(idEventN[2]);
				//         	$('#idEventTEnd').html(idEventN[3]);
				//         	$('#idEventSerial').html(idEventN[0]);
				//         	$('#idEventParticular').html(idEventN[5]);
				//         	$('#EventButton').html(idEventN[6]);
				//         	$('#idEventViewer').modal('show');
				//         }
				//     });

		    	}else{

		    		$.ajax({
				        type: 	'POST',
				        url: 	'../assets/hris.php/core_timesheets_current.php',
				        data:{ 	master_key:"idEventViewer", idViewerKey:idViewerKey, 
				        		idEventID:idEventID },
				        success: function(data) {
				        	// alert(data);
				        	// console.log(data);
				        	var idEventN = data.split('*+*+*');
				        	$('#idEventHeaderDiv').html(idEventN[0]);
				        	$('#idEventDateActivities').html(idEventN[1]);
				        	$('#idEventSerialActivities').html(idEventN[2]);
				        	$('#idEventDays').html(idEventN[3]);
				        	$('#idEventParticularActivities').html(idEventN[4]);
				        	// $('#idEventDate').html(idEventN[1]);
				        	// $('#idEventTStart').html(idEventN[2]);
				        	// $('#idEventTEnd').html(idEventN[3]);
				        	// $('#idEventSerial').html(idEventN[0]);
				        	// $('#idEventParticular').html(idEventN[5]);
				        	// $('#EventButton').html(idEventN[6]);
				        	$('#idEventViewerActivities').modal('show');
				        }
				    });

		    	}

		    }
			    

		}
	  
	});

	// analytics();
	// todaysevent();
	// recentactivities();

	// function todaysevent(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_timesheets_current.php',
	//         data:{ 	master_key:"todaysevent", },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//             $('#todaysevent').empty();
	// 			$('#todaysevent').append(data);
	//         }
	//     });

	// }

	// function analytics(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_timesheets_current.php',
	//         data:{ 	master_key:"analytics", },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//             $('#analytics').empty();
	// 			$('#analytics').append(data);
	//         }
	//     });

	// }

	// function recentactivities(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_timesheets_current.php',
	//         data:{ 	master_key:"recentactivities", },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//             $('#recentactivities').empty();
	// 			$('#recentactivities').append(data);
	//         }
	//     });

	// }
   	
   	// get_hiredYear();

   	// function get_hiredYear() {

	// 	$.ajax({
	// 		type: 	'POST',
	// 		url: 	'../assets/hris.php/core_timesheets_current.php',
	// 		data: 	{ master_key: "get_hiredYear", },
	// 		success: function(data){
	// 			// alert(data);
	// 			// console.log(data);
	// 			$('#spanofyears').empty();
	// 			$('#spanofyears').append(data);
	// 			get_authEmpID();
	// 		}

	// 	});

   	// }

   	// function get_authEmpID() {
   	// 	var getempstatus_yearend = $('#spanofyears').val();
   	// 	// alert(getempstatus_yearend);
	// 	$.ajax({
	// 		type: 	'POST',
	// 		url: 	'../assets/hris.php/core_timesheets_current.php',
	// 		data: 	{ master_key: "get_authEmpID", getempstatus_yearend:getempstatus_yearend},
	// 		success: function(data){
	// 			// alert(data);
	// 			// console.log(data);
	// 			var activities_n = data.split("*+*+*");
	// 			$('#total_activities').html(activities_n[0]);
	// 			$('#current_activities').html(activities_n[1]);
	// 			$('#remaining_activities').html(activities_n[2]);
	// 		}

	// 	});

   	// }


   	// $('#spanofyears').change(function(){

   	// 	get_authEmpID();

   	// });

   	// $('#search_employee').on('input',function(){

	// 	search_employee();

	// });


   	// $('#employee_list').on('click','button',function(){

   	// 	var auth_n 		= $(this).attr('id').split('*+*+*');
   	// 	var auth_key 	= auth_n[0];
   	// 	var auth_id 	= auth_n[1];

   	// 	$.ajax({
	// 		type: 	'POST',
	// 		url: 	'../assets/hris.php/core_timesheets_current.php',
	// 		data: 	{ master_key: "profile_auth", profile_key: auth_key, profile_id: auth_id, },
	// 		success: function(data){
	// 			alert(data);
	// 			console.log(data);
	// 			window.open("profile#" + auth_id, "_blank");
	// 		}

	// 	});

   	// });

});