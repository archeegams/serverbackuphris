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

	    }
   	}

	analytics();
	todaysevent();
	recentactivities();
	idEmployeeCategoryList();
	companyTally();
	idCompany();

	function todaysevent(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_dashboard.php',
	        data:{ 	master_key:"todaysevent", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	            $('#todaysevent').empty();
				$('#todaysevent').append(data);
	        }
	    });

	}

	function analytics(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_dashboard.php',
	        data:{ 	master_key:"analytics", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	            $('#analytics').empty();
				$('#analytics').append(data);
	        }
	    });

	}

	function recentactivities(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_dashboard.php',
	        data:{ 	master_key:"recentactivities", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	            $('#recentactivities').empty();
				$('#recentactivities').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function companyTally(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_dashboard.php',
	        data:{ 	master_key:"companyTally", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	            $('#companyTally').empty();
				$('#companyTally').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function idEmployeeCategoryList(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_dashboard.php',
	        data:{ 	master_key:"idEmployeeCategoryList", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	            $('#idEmployeeCategoryList').empty();
				$('#idEmployeeCategoryList').append(data);
	        }
	    });

	}

	$('#idEmployeeCategoryList').on('click','h3',function(){

   		var empCategory = $(this).attr('id').split('*+*+*');
   		var mecKey 	= empCategory[0];
   		var mecID 	= empCategory[1];

   		$.ajax({

			type: 	'POST',
			url: 	'../assets/hris.php/core_dashboard.php',
			data: 	{ master_key: "printEmployeeCategoryList", mecKey:mecKey, mecID:mecID, },
			success: function(data){
				// alert(data);
				// console.log(data);
				window.open( "../reports/printtimekeepingEmployeeCategory.php", "_blank");
			}

		});

   	});

   	function idCompany(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idCompany", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	            $('#idCompany').empty();
				$('#idCompany').append(data);
	        }
	    });

	}

	$('#idCompany').change(function(){

		var comp_id = $('#idCompany').children(":selected").attr("id");
   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_dashboard.php',
	        data:{ 	master_key:"branchTally", comp_id:comp_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	            $('#branchTally').empty();
				$('#branchTally').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

   	});

   	$('#companyTally').on('click','a',function(){

   		var config_category = $('#config_category').html();
   		var companyTally = $(this).attr('id').split('*#*#*');
   		var companyKey 	= companyTally[0];
   		var companyID 	= companyTally[1];
   		
   		if(config_category === "superadministrator" 
   			|| config_category === "hrstaff" 
   				|| config_category === "hrmanager"){

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_dashboard.php',
				data: 	{ master_key: "printcompanyTally", companyKey: companyKey, companyID: companyID, },
				success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printdashboardCompanyTally.php", "_blank");

				}

			});

		}else if(config_category === "internalaudit" || config_category === "internalauditHead"){

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_dashboard.php',
				data: 	{ master_key: "printcompanyTally", companyKey: companyKey, companyID: companyID, },
				success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printdashboardCompanyTally.php", "_blank");

				}

			});

   		}else{

			ErrorTimer = 0;
			$('#idErrorMessage').html("Data-Relation : Sorry you're not allowed to Print!");
			$('#idErrorModal').modal('show');

   		}
   		

   	});


   	$('#branchTally').on('click','a',function(){

   		var config_category = $('#config_category').html();
   		var branchTally = $(this).attr('id').split('*#*#*');
   		var branchKey 	= branchTally[0];
   		var branchID 	= branchTally[1];

   		if(config_category === "superadministrator" || config_category === "hrstaff" || config_category === "hrmanager"){

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_dashboard.php',
				data: 	{ master_key: "printbranchTally", branchKey: branchKey, branchID: branchID, },
				success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printdashboardBranchTally.php", "_blank");

				}

			});

		}else if(config_category === "internalaudit" || config_category === "internalauditHead"){

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_dashboard.php',
				data: 	{ master_key: "printbranchTally", branchKey: branchKey, branchID: branchID, },
				success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printdashboardBranchTallyAudit.php", "_blank");

				}

			});

   		}else{

			ErrorTimer = 0;
			$('#idErrorMessage').html("Data-Relation : Sorry you're not allowed to Print!");
			$('#idErrorModal').modal('show');

   		}
   		

   	});

   	
   	// get_hiredYear();

   	// function get_hiredYear() {

	// 	$.ajax({
	// 		type: 	'POST',
	// 		url: 	'../assets/hris.php/core_dashboard.php',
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
	// 		url: 	'../assets/hris.php/core_dashboard.php',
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

   	// 	var empCategory 		= $(this).attr('id').split('*+*+*');
   	// 	var auth_key 	= empCategory[0];
   	// 	var auth_id 	= empCategory[1];

   	// 	$.ajax({
	// 		type: 	'POST',
	// 		url: 	'../assets/hris.php/core_dashboard.php',
	// 		data: 	{ master_key: "profile_auth", profile_key: auth_key, profile_id: auth_id, },
	// 		success: function(data){
	// 			alert(data);
	// 			console.log(data);
	// 			window.open("profile#" + auth_id, "_blank");
	// 		}

	// 	});

   	// });

});