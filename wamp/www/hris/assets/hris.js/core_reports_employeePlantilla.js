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
   	
	$('#dataloading').modal('show');
	
   	plantillalist();

   	function plantillalist() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_reports_employeePlantilla.php',
			data: 	{ master_key: "plantillalist" },
			success: function(data){
				// alert(data);
				// console.log(data);
				var plantillalist = data.split('*#*#*');
				$('#plantillalist').empty();
				$('#plantillalist').append(plantillalist[0]);
				$('#overviewYearTotal').html(plantillalist[1]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#plantillalist').on('click','a',function(){

   		var config_category = $('#config_category').html();
   		var plantillalist 	= $(this).attr('id').split('*+*+*');
   		var companyKey 		= plantillalist[0];
   		var companyID 		= plantillalist[1];
   		var companymetID 	= plantillalist[2];
   		var companyName 	= plantillalist[3];
   		var comprintoption 	= "plantillalist";

		if(config_category === "superadministrator" 
   			|| config_category === "hrstaff" 
   				|| config_category === "hrmanager"
   					|| config_category === "internalaudit" 
   						|| config_category === "internalaudithead"
   							|| config_category === "boardofdirector" 
   								|| config_category === "hrmanagerpmo"){

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_reports_employeePlantilla.php',
				data: 	{ master_key: "printEmployeeTally", companyKey: companyKey, companyID: companyID, companyName:companyName, 
						comprintoption:comprintoption, companymetID:companymetID },
				success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printlistofEmployee.php", "_blank");

				}

			});

   		}else{

			ErrorTimer = 0;
			$('#idErrorMessage').html("Data-Relation : Sorry for any inconvenience, but unfortunately, we are unable to accommodate that request");
			$('#idErrorModal').modal('show');

   		}

   	});

});