$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

   	
	// $('#dataloading').modal('show');

	idCompany();
	idPeriodCover();

	function idCompany(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_current_history.php',
	        data:{ 	master_key:"idCompany", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idCompany').empty();
                $('#idCompany').append(data);
				// setTimeout(() => { $('#dataloading').modal('hide'); }, 100);
	        }
	    });

	}

	function idPeriodCover(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_current_history.php',
	        data:{ 	master_key:"idPeriodCover", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idPeriodCover').empty();
                $('#idPeriodCover').append(data);
	        }
	    });

	}


	$('#idCompany').change(function(){

		var comp_id = $(this).children(":selected").attr("id");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_current_history.php',
	        data:{ 	master_key:"idBranch", comp_id:comp_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idBranch').empty();
                $('#idBranch').append(data);
                $('#idDeparment').empty();
                $('#idDeparment').append("<option selected id='0'>Select Your Department</option>");
                getEmployee();
	        }
	    });

	});


	$('#idBranch').change(function(){

		var branch_id = $(this).children(":selected").attr("id");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_current_history.php',
	        data:{ 	master_key:"idDeparment", branch_id:branch_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idDeparment').empty();
                $('#idDeparment').append(data);
                getEmployee();
	        }
	    });

	});

	$('#idDeparment').change(function(){

		getEmployee();

	});

	function getEmployee(){
		
		var branch_id = $('#idBranch').children(":selected").attr("id");
		var depart_id = $('#idDeparment').children(":selected").attr("id");
		var period_id = $('#idPeriodCover').children(":selected").attr("id");
		var period_idn 	= period_id.split("*+*+*");
		var periodstart = period_idn[1];
		var periodend 	= period_idn[2];
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_current_history.php',
	        data:{ 	master_key:"getEmployee", branch_id:branch_id, depart_id:depart_id, 
	        		periodstart:periodstart, periodend:periodend },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#getEmployee').empty();
                $('#getEmployee').append(data);
	        }
	    });

	}


	$('#getEmployee').on('click','a',function(){

	    var idTimekeepingn  = $(this).attr('id');
	    var idTimekeeping 	= idTimekeepingn.split("*+*+*");
	    var idKey 			= idTimekeeping[0];
	    var idEmpID 		= idTimekeeping[1];
	    var idPeriodStart 	= idTimekeeping[2];
	    var idPeriodEnd 	= idTimekeeping[3];
	    var idFullname 		= idTimekeeping[4];
	    $('#getBionumber').html(idEmpID);
	    $('#getFullname').html(idFullname);
	    $('#dataloading').modal('show');

	    $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_timesheets_current_history.php',
	        data:{ 	master_key:"getPeriodCover", idKey:idKey, idEmpID:idEmpID, 
	        		idPeriodStart:idPeriodStart, idPeriodEnd:idPeriodEnd },
	        success: function(data) {
	        	alert(data);
	        	console.log(data);
	        	var isResultData = data.split('*+*+*');
	        	$('#biometric_logs tbody').empty();
				$('#biometric_logs tbody').append(isResultData[0]);
				$('#recentactivities').empty();
				$('#recentactivities').append(isResultData[1]);
				setTimeout(() => { $('#dataloading').modal('hide'); }, 100);
	        }
	    });
	  
	});
























	// analytics();
	// todaysevent();
	// recentactivities();

	// function todaysevent(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_timesheets_current_history.php',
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
	//         url: 	'../assets/hris.php/core_timesheets_current_history.php',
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
	//         url: 	'../assets/hris.php/core_timesheets_current_history.php',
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
	// 		url: 	'../assets/hris.php/core_timesheets_current_history.php',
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
	// 		url: 	'../assets/hris.php/core_timesheets_current_history.php',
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
	// 		url: 	'../assets/hris.php/core_timesheets_current_history.php',
	// 		data: 	{ master_key: "profile_auth", profile_key: auth_key, profile_id: auth_id, },
	// 		success: function(data){
	// 			alert(data);
	// 			console.log(data);
	// 			window.open("profile#" + auth_id, "_blank");
	// 		}

	// 	});

   	// });

});