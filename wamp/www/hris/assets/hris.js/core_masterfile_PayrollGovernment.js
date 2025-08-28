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


   	listofmasterfileGovernement();

   	function listofmasterfileGovernement() {
   		
   		var idmGovernmentSearch = $('#idmGovernmentSearch').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_PayrollGovernment.php',
			data: 	{ master_key: "listofmasterfileGovernement", idmGovernmentSearch: idmGovernmentSearch },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#listofmasterfileGovernement').empty();
				$('#listofmasterfileGovernement').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idmGovernmentSearch').on('input',function(){

		listofmasterfileGovernement();

	});

	
	$('#idmGovernmentnewBtn').on('click', function(){

		$('#idmGovernmentModalTitle').html('New Government');
		$('#mgov_id').html('0');
		$('#mgov_particular').val('');
		$('#mgov_patternID').val('');
		$('#mgov_status').val('active');
		$('#mgov_code').val('');
		$('#mgov_day').val('15');
		$('#idmGovernmentModal').modal('show');
	   		
   	});


   	$('#listofmasterfileGovernement').on('click','a',function(){

   		var depInfo 		= $(this).attr('id').split('*+*+*');
   		var mdep_Key 		= depInfo[0];
   		var mgov_id 		= depInfo[1];
   		var mgov_particular = depInfo[2];
   		var mdep_Count 		= depInfo[3];
   		var mgov_status 	= depInfo[4];
   		var mgov_patternID 	= depInfo[5];
   		var mgov_code 		= depInfo[6];
   		var mgov_day 		= depInfo[7];

   		if(mdep_Key === "edit"){

   			$('#mgov_id').html(mgov_id);
			$('#idmGovernmentModalTitle').html('Government : '+mgov_particular);
			$('#mgov_particular').val(mgov_particular);
			$('#mgov_status').val(mgov_status);
			$('#mgov_patternID').val(mgov_patternID);
			$('#mgov_code').val(mgov_code);
			$('#mgov_day').val(mgov_day);
			$('#idmGovernmentModal').modal('show');

   		}else if(mdep_Key === "remove"){

   			if(mdep_Count == 0){

   				$('#idmGovernmentModalConfirmationRemoveID').html(mgov_id);
				$('#idmGovernmentModalConfirmationRemoveTitle').html('Government : '+mgov_particular);
				$('#idmGovernmentModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idmGovernmentModalConfirmationRemoveEvent').on('click', function(){

   		var mgov_id = $('#idmGovernmentModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_PayrollGovernment.php',
			data: 	{ master_key: "idmGovernmentModalConfirmationRemoveEvent", mgov_id: mgov_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idmGovernmentModalConfirmationRemove').modal('hide');
		        listofmasterfileGovernement();
			}

		});

   	});




   	$('#idmGovernmentModalSave').on('click', function(){

   		var mgov_id 		= $('#mgov_id').html();
		var mgov_particular = $('#mgov_particular').val();
		var mgov_status 	= $('#mgov_status').val();
		var mgov_category 	= $('#mgov_category').val();
		var mgov_patternID 	= $('#mgov_patternID').val();
		var mgov_code 		= $('#mgov_code').val();
		var mgov_day 		= $('#mgov_day').val();
		
		if(mgov_particular === "" || mgov_status === "" || mgov_patternID === "" || mgov_status == null || mgov_category == null || 
				mgov_code === "" || mgov_day == null){

			$('#idErrorMessage').html('Data-Relation : empty is not allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idmGovernmentModalConfirmationTitle').html('Government : '+mgov_particular);
			$('#idmGovernmentModalConfirmation').modal('show');

		}

   	});

   	$('#idmGovernmentModalConfirmationEvent').on('click',function(){

   		var mgov_id 		= $('#mgov_id').html();
		var mgov_particular = $('#mgov_particular').val();
		var mgov_status 	= $('#mgov_status').val();
		var mgov_category 	= $('#mgov_category').val();
		var mgov_patternID 	= $('#mgov_patternID').val();
		var mgov_code 		= $('#mgov_code').val();
		var mgov_day 		= $('#mgov_day').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_PayrollGovernment.php',
			data: 	{ master_key: "idmGovernmentModalConfirmationEvent", mgov_id:mgov_id, mgov_particular:mgov_particular, 
					mgov_status:mgov_status, mgov_category:mgov_category, mgov_patternID:mgov_patternID, mgov_code:mgov_code, 
					mgov_day:mgov_day, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idmGovernmentModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idmGovernmentModal').modal('hide');
					listofmasterfileGovernement();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idmGovernmentModal').modal('hide');
					listofmasterfileGovernement();

	        	}

			}

		});
	   		
   	});


   	

});