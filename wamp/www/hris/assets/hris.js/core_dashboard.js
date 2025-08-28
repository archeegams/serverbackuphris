$(document).ready(function(){

	$(document).bind("contextmenu",function(e){
        return false;
   	});

   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 3){
	    	$('#idErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');

	    }
   	}

   	// overviewYear()

	analytics();
	todaysevent();
	recentactivities();
	idEmployeeCategoryList();
	companyTally();
	branchTally();
	// idCompany();



	// function overviewYear(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_dashboard.php',
	//         data:{ 	master_key:"idYear", },
	//         success: function(data) {
	//         	alert(data);
	//         	console.log(data);
	//             $('#overviewYear').empty();
	// 			$('#overviewYear').append(data);
	//         }
	//     });

	// }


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

	function companyTally(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_dashboard.php',
	        data:{ 	master_key:"companyTally", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var companyTally = data.split('*+*+*');
	            $('#companyTally').empty();
				$('#companyTally').append(companyTally[0]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				$('#overviewYearTotal').html(companyTally[1]);
	        }
	    });

	}

	$('#companyTally').on('click','a',function(){

   		var config_category = $('#config_category').html();
   		var companyTally 	= $(this).attr('id').split('*#*#*');
   		var companyKey 		= companyTally[0];
   		var companyID 		= companyTally[1];
   		var companyName 	= companyTally[2];
   		var comprintoption 	= "company";
   		$('#overviewCompanyID').html(companyID);
   		$('#idCompanyName').html(companyName);
   		
   		
   		if(companyKey === "listofBranch"){

   			$('#dataloading').modal('show');
   			branchTally();

   		}else if(companyKey === "totalInactive"){

   			if(config_category === "superadministrator" 
	   			|| config_category === "hrdemployment" 
	   				|| config_category === "hrmanager"
	   					|| config_category === "internalaudit" 
	   						|| config_category === "internalaudithead"
	   							|| config_category === "boardofdirector"
	   								|| config_category === "hrtrainingdevs"){

	   			$.ajax({
					type: 	'POST',
					url: 	'../assets/hris.php/core_dashboard.php',
					data: 	{ master_key: "printEmployeeTallyInactive", exitcompanyKey: companyKey, exitcompanyID: companyID, 
							exitcompanyName:companyName, exitcomprintoption:comprintoption, headercompID:companyID },
					success: function(data){
						// alert(data);
						// console.log(data);
						window.open( "../reports/printlistofEmployeeInactivePresentYear.php", "_blank");

					}

				});

	   		}else{

				$('#idErrorMessage').html("Data-Relation : Sorry for any inconvenience, but unfortunately, we are unable to accommodate that request");
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

	   		}

   		}else{

   			if(config_category === "superadministrator" 
	   			|| config_category === "hrdemployment" 
	   				|| config_category === "hrmanager"
	   					|| config_category === "internalaudit" 
	   						|| config_category === "internalaudithead"
	   							|| config_category === "boardofdirector"
	   								|| config_category === "hrtrainingdevs"){

	   			$.ajax({
					type: 	'POST',
					url: 	'../assets/hris.php/core_dashboard.php',
					data: 	{ master_key: "printEmployeeTally", companyKey: companyKey, companyID: companyID, companyName:companyName, 
							comprintoption:comprintoption, headercompID:companyID },
					success: function(data){
						// alert(data);
						// console.log(data);
						window.open( "../reports/printlistofEmployee.php", "_blank");

					}

				});

	   		}else{

				$('#idErrorMessage').html("Data-Relation : Sorry for any inconvenience, but unfortunately, we are unable to accommodate that request");
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

	   		}

   		}
	   		
   	
   	});

   	function branchTally() {

   		var companyID = $('#overviewCompanyID').html();
   		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_dashboard.php',
	        data:{ 	master_key:"branchTally", comp_id:companyID },
	        success: function(data) {
	        	var branchTally = data.split('*+*+*');
	        	$('#branchTally').empty();
				$('#branchTally').append(branchTally[0]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				$('#branchYearTotal').html(branchTally[1]);
				ErrorTimer = 0;
				
	        }
	    });

   	}


   	$('#branchTally').on('click','a',function(){

   		var config_category = $('#config_category').html();
   		var branchTally 	= $(this).attr('id').split('*#*#*');
   		var companyKey 		= branchTally[0];
   		var companyID 		= branchTally[1];
   		var companyName 	= branchTally[2];
   		var headercompID 	= branchTally[3];
   		var comprintoption 	= "branch";

   		if(companyKey === "totalInactive"){

   			if(config_category === "superadministrator" 
	   			|| config_category === "hrdemployment" 
	   				|| config_category === "hrmanager"
	   					|| config_category === "internalaudit" 
	   						|| config_category === "internalaudithead"
	   							|| config_category === "boardofdirector"
	   								|| config_category === "hrtrainingdevs"){

	   			$.ajax({
					type: 	'POST',
					url: 	'../assets/hris.php/core_dashboard.php',
					data: 	{ master_key: "printEmployeeTallyInactive", exitcompanyKey: companyKey, exitcompanyID: companyID, 
							exitcompanyName:companyName, exitcomprintoption:comprintoption, headercompID:headercompID },
					success: function(data){
						// alert(data);
						// console.log(data);
						window.open( "../reports/printlistofEmployeeInactivePresentYear.php", "_blank");

					}

				});

	   		}else{

				$('#idErrorMessage').html("Data-Relation : Sorry for any inconvenience, but unfortunately, we are unable to accommodate that request");
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

	   		}

   		}else{

   			if(config_category === "superadministrator" 
	   			|| config_category === "hrdemployment" 
	   				|| config_category === "hrmanager"
	   					|| config_category === "internalaudit" 
	   						|| config_category === "internalaudithead"
	   							|| config_category === "boardofdirector"
	   								|| config_category === "hrtrainingdevs"){

	   			$.ajax({
					type: 	'POST',
					url: 	'../assets/hris.php/core_dashboard.php',
					data: 	{ master_key: "printEmployeeTally", companyKey: companyKey, companyID: companyID, companyName:companyName, 
							comprintoption:comprintoption, headercompID:headercompID },
					success: function(data){
						// alert(data);
						// console.log(data);
						window.open( "../reports/printlistofEmployee.php", "_blank");

					}

				});

	   		}else{

				$('#idErrorMessage').html("Data-Relation : Sorry for any inconvenience, but unfortunately, we are unable to accommodate that request");
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

	   		}

   		}

   	});

   	$('#idEmployeeCategoryList').on('click','a',function(){

   		var config_category = $('#config_category').html();
   		var empCategory 	= $(this).attr('id').split('*+*+*');
   		var mecKey 			= empCategory[0];
   		var mecID 			= empCategory[1];
   		var mecName 		= empCategory[2];
   		var cardprintOption = "category";

   		if(config_category === "superadministrator" 
   			|| config_category === "hrdemployment" 
   				|| config_category === "hrmanager"
   					|| config_category === "internalaudit" 
   						|| config_category === "internalaudithead"
   							|| config_category === "boardofdirector"
	   							|| config_category === "hrtrainingdevs"){

   			$.ajax({

				type: 	'POST',
				url: 	'../assets/hris.php/core_dashboard.php',
				data: 	{ master_key: "printEmployeeTallyCategory", mecKey:mecKey, mecID:mecID, mecName:mecName, cardprintOption:cardprintOption },
				success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printlistofEmployeeCategory.php", "_blank");
				}

			});

   		}else{

			$('#idErrorMessage').html("Data-Relation : Sorry for any inconvenience, but unfortunately, we are unable to accommodate that request");
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

   		}

   	});


   	$('#analytics').on('click','a',function(){

   		var config_category = $('#config_category').html();
   		var empAnalytics 	= $(this).attr('id').split('*+*+*');
   		var analyticsKey 	= empAnalytics[0];
   		var analyticsID 	= empAnalytics[1];
   		var analyticsName 	= empAnalytics[2];
   		var cardprintOption = "analytics";

   		if(config_category === "superadministrator" 
   			|| config_category === "hrdemployment" 
   				|| config_category === "hrmanager"
   					|| config_category === "internalaudit" 
   						|| config_category === "internalaudithead"
   							|| config_category === "boardofdirector"
	   							|| config_category === "hrtrainingdevs"){

   			$.ajax({

				type: 	'POST',
				url: 	'../assets/hris.php/core_dashboard.php',
				data: 	{ master_key: "printEmployeeTallyAnalytics", analyticsKey:analyticsKey, analyticsID:analyticsID, analyticsName:analyticsName, 
						cardprintOption:cardprintOption },
				success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printlistofEmployeeCategory.php", "_blank");
				}

			});

   		}else{

			$('#idErrorMessage').html("Data-Relation : Sorry for any inconvenience, but unfortunately, we are unable to accommodate that request");
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

   		}
   		
   	});






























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

	

	

	

   	// function idCompany(){

   	// 	// $overviewYearDesc = $('#overviewYearDesc').html();
	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_masterfileQuery.php',
	//         data:{ 	master_key:"idCompany", },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//             $('#idCompany').empty();
	// 			$('#idCompany').append(data);
	//         }
	//     });

	// }

	// $('#idCompany').change(function(){

	// 	var comp_id = $('#idCompany').children(":selected").attr("id");
   	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_dashboard.php',
	//         data:{ 	master_key:"branchTally", comp_id:comp_id },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//             $('#branchTally').empty();
	// 			$('#branchTally').append(data);
	// 			$('[data-bs-toggle="tooltip"]').tooltip("hide");
	//         }
	//     });

   	// });

   	


   	// $('#overviewYear').on('click','button',function(){

   	// 	var overviewYear 	= $(this).attr('id').split('*+*+*');
   	// 	var overKey 		= overviewYear[0];
   	// 	var overYear 		= overviewYear[1];

   	// 	$('#overviewYearDesc').html(overYear);
   	// 	alert(overYear);

   	// });

   	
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