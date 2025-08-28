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


   	idSalutationlist();

   	function idSalutationlist() {
   		
   		var idSearchSalutation = $('#idSearchSalutation').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentSalutation.php',
			data: 	{ master_key: "idSalutationlist", idSearchSalutation: idSearchSalutation },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idSalutationlist').empty();
				$('#idSalutationlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchSalutation').on('input',function(){

		idSalutationlist();

	});

	
	$('#idNewSalutationButton').on('click', function(){

		$('#idNewSalutationModalTitle').html('New Salutation');
		$('#msal_id').html('0');
		$('#msal_particular').val('');
		$('#msal_status').val('active');
		$('#idNewSalutationModal').modal('show');
	   		
   	});


   	$('#idSalutationlist').on('click','a',function(){

   		var msalInfo 		= $(this).attr('id').split('*+*+*');
   		var msal_Key 		= msalInfo[0];
   		var msal_id 			= msalInfo[1];
   		var msal_particular 	= msalInfo[2];
   		var msal_Count 		= msalInfo[3];
   		var msal_status 		= msalInfo[4];

   		if(msal_Key === "edit"){

   			$('#msal_id').html(msal_id);
			$('#idNewSalutationModalTitle').html('Salutation : '+msal_particular);
			$('#msal_particular').val(msal_particular);
			$('#msal_status').val(msal_status);
			$('#idNewSalutationModal').modal('show');

   		}else if(msal_Key === "remove"){

   			if(msal_Count == 0){

   				$('#idNewSalutationModalConfirmationRemoveID').html(msal_id);
				$('#idNewSalutationModalConfirmationRemoveTitle').html('Salutation : '+msal_particular);
				$('#idNewSalutationModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewSalutationModalConfirmationRemoveEvent').on('click', function(){

   		var msal_id = $('#idNewSalutationModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentSalutation.php',
			data: 	{ master_key: "idNewSalutationModalConfirmationRemoveEvent", msal_id: msal_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewSalutationModalConfirmationRemove').modal('hide');
		        idSalutationlist();
			}

		});

   	});




   	$('#idNewSalutationModalSave').on('click', function(){

   		var msal_id 			= $('#msal_id').html();
		var msal_particular 	= $('#msal_particular').val();
		var msal_status 		= $('#msal_status').val();

		if(msal_particular === "" || msal_status === "" || msal_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewSalutationModalConfirmationTitle').html('Salutation : '+msal_particular);
			$('#idNewSalutationModalConfirmation').modal('show');

		}

   	});

   	$('#idNewSalutationModalConfirmationEvent').on('click',function(){

   		var msal_id 			= $('#msal_id').html();
		var msal_particular 	= $('#msal_particular').val();
		var msal_status 		= $('#msal_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentSalutation.php',
			data: 	{ master_key: "idNewSalutationModalConfirmationEvent", msal_id:msal_id, 
					msal_particular:msal_particular, msal_status:msal_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewSalutationModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewSalutationModal').modal('hide');
					idSalutationlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewSalutationModal').modal('hide');
					idSalutationlist();

	        	}

			}

		});
	   		
   	});


   	

});