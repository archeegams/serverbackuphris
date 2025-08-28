$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });
   	
	// $('#dataloading').modal('show');

	current_periodcover();

	function current_periodcover(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_sample.php',
	        data:{ 	master_key:"current_periodcover", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idStatus').empty();
                $('#idStatus').append(data);
	        	// var periodtemp = data.split('*+*+*');
	        	// $('#periodcover').html("<i class='mdi mdi-calendar'></i> " + periodtemp[1] 
	        	// 						+ " • " + periodtemp[2]);
	            // $('#recentactivities').empty();
				// $('#recentactivities').append(periodtemp[3]);
				// $('#biometric_logs tbody').empty();
				// $('#biometric_logs tbody').append(periodtemp[4]);
				// setTimeout(() => { $('#dataloading').modal('hide'); }, 100);
	        }
	    });

	}

	// analytics();
	// todaysevent();
	// recentactivities();

	// function todaysevent(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_timesheets_current_all.php',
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
	//         url: 	'../assets/hris.php/core_timesheets_current_all.php',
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
	//         url: 	'../assets/hris.php/core_timesheets_current_all.php',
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
	// 		url: 	'../assets/hris.php/core_timesheets_current_all.php',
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
	// 		url: 	'../assets/hris.php/core_timesheets_current_all.php',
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
	// 		url: 	'../assets/hris.php/core_timesheets_current_all.php',
	// 		data: 	{ master_key: "profile_auth", profile_key: auth_key, profile_id: auth_id, },
	// 		success: function(data){
	// 			alert(data);
	// 			console.log(data);
	// 			window.open("profile#" + auth_id, "_blank");
	// 		}

	// 	});

   	// });

});