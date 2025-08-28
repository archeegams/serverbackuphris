$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });
   	
   	// var ErrorTimer = setInterval(timerIncrement, 1000);
	// function timerIncrement(){
    //  	ErrorTimer++;
    //  	if(ErrorTimer == 3){
	//     	$('#idErrorModal').modal('hide');
	//     }
   	// }

   	getEmployeeInformation();
	governmentcontributionNumber();
   	// employmentrate();
   	otherInformation();
	employmenteducation();
   	employmentfamilytree();
   	employmentdesignation();
   	employmentworkstatus();
   	employmentstatus();
   	employmentlicense();
   	employmentworkexperience();
   	employmentorganization();
	employmentdocument();

	function getEmployeeInformation() {

   		var getempstatus_yearend = $('#spanofyears').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_profile_user.php',
			data: 	{ master_key: "getEmployeeInformation", getempstatus_yearend:getempstatus_yearend},
			success: function(data){
				// alert(data);
				// console.log(data);
				var employeeInfo = data.split("*+*+*");
				$('#permanentAddress').html(employeeInfo[1]);
				$('#currentAddress').html(employeeInfo[2]);

			}

		});

   	}

   	function otherInformation(){

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_profile_user.php',
			data: 	{ master_key: "otherInformation" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#otherInformation').empty();
				$('#otherInformation').append(data);
				// idActivitiesDropDown();

			}

		});

   	}

   	function employmenteducation(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_profile_user.php',
	        data:{ 	master_key:"employmenteducation"},
	        success: function(data) {
	        	$('#employmenteducation').empty();
                $('#employmenteducation').append(data);
	        }
	    });

	}

   	// function employmentrate(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_profile_user.php',
	//         data:{ 	master_key:"employmentrate" },
	//         success: function(data) {
	//         	$('#employmentrate').empty();
    //             $('#employmentrate').append(data);
    //             $('[data-bs-toggle="tooltip"]').tooltip("hide");
	//         }
	//     });

	// }

	function employmentfamilytree(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_profile_user.php',
	        data:{ 	master_key:"employmentfamilytree" },
	        success: function(data) {
	        	$('#employmentfamilytree').empty();
                $('#employmentfamilytree').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function employmentdesignation(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_profile_user.php',
	        data:{ 	master_key:"employmentdesignation" },
	        success: function(data) {
	        	$('#employmentdesignation').empty();
                $('#employmentdesignation').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function employmentworkstatus(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_profile_user.php',
	        data:{ 	master_key:"employmentworkstatus" },
	        success: function(data) {
	        	$('#employmentworkstatus').empty();
                $('#employmentworkstatus').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}


	function employmentstatus(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_profile_user.php',
	        data:{ 	master_key:"employmentstatus" },
	        success: function(data) {
	        	$('#employmentstatus').empty();
                $('#employmentstatus').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}


	function employmentlicense(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_profile_user.php',
	        data:{ 	master_key:"employmentlicense" },
	        success: function(data) {
	        	// alert(data);
	        	$('#employmentlicense').empty();
                $('#employmentlicense').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function employmentworkexperience(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_profile_user.php',
	        data:{ 	master_key:"employmentworkexperience" },
	        success: function(data) {
	        	$('#employmentworkexperience').empty();
                $('#employmentworkexperience').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}


	function employmentorganization(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_profile_user.php',
	        data:{ 	master_key:"employmentorganization" },
	        success: function(data) {
	        	// alert(data);
	        	$('#employmentorganization').empty();
                $('#employmentorganization').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function employmentdocument(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_profile_user.php',
	        data:{ 	master_key:"employmentdocument" },
	        success: function(data) {
	        	// alert(data);
	        	$('#employmentdocument').empty();
                $('#employmentdocument').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function governmentcontributionNumber(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_profile_user.php',
	        data:{ 	master_key:"governmentcontributionNumber" },
	        success: function(data) {
	        	// alert(data);
	        	$('#governmentcontributionNumber').empty();
                $('#governmentcontributionNumber').append(data);
	        }
	    });

	}










});