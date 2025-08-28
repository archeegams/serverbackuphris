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


   	idAgeGenerationlist();

   	function idAgeGenerationlist() {
   		
   		var idSearchAgeGeneration = $('#idSearchAgeGeneration').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentAgeGeneration.php',
			data: 	{ master_key: "idAgeGenerationlist", idSearchAgeGeneration: idSearchAgeGeneration },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idAgeGenerationlist').empty();
				$('#idAgeGenerationlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchAgeGeneration').on('input',function(){

		idAgeGenerationlist();

	});

	
	$('#idNewAgeGenerationButton').on('click', function(){

		$('#idNewAgeGenerationModalTitle').html('New Age Generation');
		$('#mga_id').html('0');
		$('#mga_particular').val('');
		$('#mga_yearStart').val('');
		$('#mga_yearEnd').val('');
		$('#mga_status').val('active');
		$('#idNewAgeGenerationModal').modal('show');
	   		
   	});


   	$('#idAgeGenerationlist').on('click','a',function(){

   		var depInfo 		= $(this).attr('id').split('*+*+*');
   		var mdes_Key 		= depInfo[0];
   		var mga_id 			= depInfo[1];
   		var mga_particular 	= depInfo[2];
   		var mec_Count 		= depInfo[3];
   		var mga_status 		= depInfo[4];
   		var mga_yearStart 	= depInfo[5];
   		var mga_yearEnd 	= depInfo[6];

   		if(mdes_Key === "edit"){

   			$('#mga_id').html(mga_id);
			$('#idNewAgeGenerationModalTitle').html('Age Generation : '+mga_particular);
			$('#mga_particular').val(mga_particular);
			$('#mga_status').val(mga_status);
			$('#mga_yearStart').val(mga_yearStart);
			$('#mga_yearEnd').val(mga_yearEnd);
			$('#idNewAgeGenerationModal').modal('show');

   		}else if(mdes_Key === "remove"){

   			if(mec_Count == 0){

   				$('#idNewAgeGenerationModalConfirmationRemoveID').html(mga_id);
				$('#idNewAgeGenerationModalConfirmationRemoveTitle').html('Age Generation : '+mga_particular);
				$('#idNewAgeGenerationModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewAgeGenerationModalConfirmationRemoveEvent').on('click', function(){

   		var mga_id = $('#idNewAgeGenerationModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentAgeGeneration.php',
			data: 	{ master_key: "idNewAgeGenerationModalConfirmationRemoveEvent", mga_id: mga_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewAgeGenerationModalConfirmationRemove').modal('hide');
		        idAgeGenerationlist();
			}

		});

   	});




   	$('#idNewAgeGenerationModalSave').on('click', function(){

   		var mga_id 			= $('#mga_id').html();
		var mga_particular 	= $('#mga_particular').val();
		var mga_yearStart 	= $('#mga_yearStart').val();
		var mga_yearEnd 	= $('#mga_yearEnd').val();
		var mga_status 		= $('#mga_status').val();

		if(mga_particular === "" || mga_status === "" || mga_status == null 
				|| mga_yearStart === "" || mga_yearEnd === "" || mga_yearStart == 0 || mga_yearEnd == 0){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewAgeGenerationModalConfirmationTitle').html('AgeGeneration : '+mga_particular);
			$('#idNewAgeGenerationModalConfirmation').modal('show');

		}

   	});

   	$('#idNewAgeGenerationModalConfirmationEvent').on('click',function(){

   		var mga_id 			= $('#mga_id').html();
		var mga_particular 	= $('#mga_particular').val();
		var mga_yearStart 	= $('#mga_yearStart').val();
		var mga_yearEnd 	= $('#mga_yearEnd').val();
		var mga_status 		= $('#mga_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentAgeGeneration.php',
			data: 	{ master_key: "idNewAgeGenerationModalConfirmationEvent", mga_id:mga_id, 
					mga_particular:mga_particular, mga_status:mga_status, mga_yearStart:mga_yearStart, 
					mga_yearEnd:mga_yearEnd,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewAgeGenerationModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewAgeGenerationModal').modal('hide');
					idAgeGenerationlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewAgeGenerationModal').modal('hide');
					idAgeGenerationlist();

	        	}

			}

		});
	   		
   	});


   	

});