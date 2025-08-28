$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });
   	
	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#dataloading').modal('hide');

	    }
   	}

	$('#dataloading').modal('show');
	
   	workplaceGenerationlist();

   	function workplaceGenerationlist() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_reports_employeeWorkplaceGeneration.php',
			data: 	{ master_key: "workplaceGenerationlist" },
			success: function(data){
				// alert(data);
				console.log(data);
				var workplaceGenerationlist = data.split('*#*#*');
				$('#workplaceGenerationlist').empty();
				$('#workplaceGenerationlist').append(workplaceGenerationlist[0]);
				$('#overviewYearTotal').html(workplaceGenerationlist[1]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	// $('#workplaceGenerationlist').on('click','button',function(){

   	// 	var auth_n 		= $(this).attr('id').split('*+*+*');
   	// 	var auth_key 	= auth_n[0];
   	// 	var auth_id 	= auth_n[1];
   	// 	var auth_Appid 	= auth_n[2];

   	// 	$.ajax({
	// 		type: 	'POST',
	// 		url: 	'../assets/hris.php/core_reports_employeeWorkplaceGeneration.php',
	// 		data: 	{ master_key: "profile_auth", profile_key: auth_key, profile_id: auth_id, auth_Appid:auth_Appid },
	// 		success: function(data){
	// 			// alert(data);
	// 			// console.log(data);
	// 			window.open("profile_directory.php#" + auth_id, "_blank");
	// 		}

	// 	});

   	// });

});