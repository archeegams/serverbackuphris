$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#idErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');

	    }
   	}
   	
   	$('#dataloadingTitle').html("Please Wait!");
   	$('#dataloading').modal('show');
	plantillasharinglist();

	function plantillasharinglist(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_reports_employeePlantillaShare.php',
	        data:{ 	master_key:"plantillasharinglist", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var plantillasharinglist = data.split('*+*+*');
	            $('#plantillasharinglist').empty();
				$('#plantillasharinglist').append(plantillasharinglist[0]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				$('#overviewYearTotal').html(plantillasharinglist[1]);
				ErrorTimer = 0;
	        }
	    });

	}

	$('#plantillasharinglist').on('click','a',function(){

   		var config_category 		= $('#config_category').html();
   		var plantillasharinglist 	= $(this).attr('id').split('*#*#*');
   		var plantillaKey 			= plantillasharinglist[0];
   		var plantillaCompID 		= plantillasharinglist[1];
   		var plantillaName 			= plantillasharinglist[2];
   		var plantillaPositionTypeID = plantillasharinglist[3];
   		var comprintoption 			= "plantilla";
  
   		if(plantillaKey === "totalMPosition"){

   			if(config_category === "superadministrator" 
	   			|| config_category === "hrstaff" 
	   				|| config_category === "hrmanager"
	   					|| config_category === "internalaudit" 
	   						|| config_category === "internalaudithead"
	   							|| config_category === "boardofdirector"){

	   			$.ajax({
					type: 	'POST',
					url: 	'../assets/hris.php/core_reports_employeePlantillaShare.php',
					data: 	{ master_key: "printPositionType", plantillaKey: plantillaKey, plantillaCompID: plantillaCompID, plantillaName:plantillaName, 
							comprintoption:"plantillaPosition", plantillaPositionTypeID:plantillaPositionTypeID },
					success: function(data){
						// alert(data);
						// console.log(data);
						window.open( "../reports/printlistofDesignation.php", "_blank");

					}

				});

	   		}else{

				ErrorTimer = 0;
				$('#idErrorMessage').html("Data-Relation : Sorry for any inconvenience, but unfortunately, we are unable to accommodate that request");
				$('#idErrorModal').modal('show');

	   		}

   		}else if(plantillaKey === "totalpositionType"){

   			if(config_category === "superadministrator" 
	   			|| config_category === "hrstaff" 
	   				|| config_category === "hrmanager"
	   					|| config_category === "internalaudit" 
	   						|| config_category === "internalaudithead"
	   							|| config_category === "boardofdirector"){

	   			$.ajax({
					type: 	'POST',
					url: 	'../assets/hris.php/core_reports_employeePlantillaShare.php',
					data: 	{ master_key: "printPositionType", plantillaKey: plantillaKey, plantillaCompID: plantillaCompID, plantillaName:plantillaName, 
							comprintoption:"plantillaPositionType", plantillaPositionTypeID:plantillaPositionTypeID },
					success: function(data){
						// alert(data);
						// console.log(data);
						window.open( "../reports/printlistofDesignation.php", "_blank");

					}

				});

	   		}else{

				ErrorTimer = 0;
				$('#idErrorMessage').html("Data-Relation : Sorry for any inconvenience, but unfortunately, we are unable to accommodate that request");
				$('#idErrorModal').modal('show');

	   		}

   		}else{

   			if(config_category === "superadministrator" 
	   			|| config_category === "hrstaff" 
	   				|| config_category === "hrmanager"
	   					|| config_category === "internalaudit" 
	   						|| config_category === "internalaudithead"
	   							|| config_category === "boardofdirector"){

	   			$.ajax({
					type: 	'POST',
					url: 	'../assets/hris.php/core_reports_employeePlantillaShare.php',
					data: 	{ master_key: "printEmployeeTally", plantillaKey: plantillaKey, plantillaCompID: plantillaCompID, plantillaName:plantillaName, 
							comprintoption:"company", plantillaPositionTypeID:plantillaPositionTypeID },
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

   		}
	   		
   	
   	});


});