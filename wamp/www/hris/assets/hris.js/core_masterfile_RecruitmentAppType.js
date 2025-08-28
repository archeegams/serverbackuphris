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

   	// $('#dataloading').modal('show');
   	// $('#dataloadingTitle').html('Please Wait!');

   	idApplicationTypelist();

   	function idApplicationTypelist() {
   		
   		var idSearchApplicationType = $('#idSearchApplicationType').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_RecruitmentAppType.php',
			data: 	{ master_key: "idApplicationTypelist", idSearchApplicationType: idSearchApplicationType },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idApplicationTypelist').empty();
				$('#idApplicationTypelist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchApplicationType').on('input',function(){

		idApplicationTypelist();

	});

	
	$('#idNewApplicationTypeButton').on('click', function(){

		$('#idNewApplicationTypeModalTitle').html('New Application Type');
		$('#atype_id').html('0');
		$('#atype_particular').val('');
		$('#atype_status').val('active');
		$('#idNewApplicationTypeModal').modal('show');
	   		
   	});


   	$('#idApplicationTypelist').on('click','a',function(){

   		var atypeInfo 		= $(this).attr('id').split('*+*+*');
   		var atype_Key 		= atypeInfo[0];
   		var atype_id 			= atypeInfo[1];
   		var atype_particular 	= atypeInfo[2];
   		var atype_Count 		= atypeInfo[3];
   		var atype_status 		= atypeInfo[4];

   		if(atype_Key === "edit"){

   			$('#atype_id').html(atype_id);
			$('#idNewApplicationTypeModalTitle').html('Application Type : '+atype_particular);
			$('#atype_particular').val(atype_particular);
			$('#atype_status').val(atype_status);
			$('#idNewApplicationTypeModal').modal('show');

   		}else if(atype_Key === "remove"){

   			if(atype_Count == 0){

   				$('#idNewApplicationTypeModalConfirmationRemoveID').html(atype_id);
				$('#idNewApplicationTypeModalConfirmationRemoveTitle').html('Application Type : '+atype_particular);
				$('#idNewApplicationTypeModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewApplicationTypeModalConfirmationRemoveEvent').on('click', function(){

   		var atype_id = $('#idNewApplicationTypeModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_RecruitmentAppType.php',
			data: 	{ master_key: "idNewApplicationTypeModalConfirmationRemoveEvent", atype_id: atype_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewApplicationTypeModalConfirmationRemove').modal('hide');
		        idApplicationTypelist();
			}

		});

   	});




   	$('#idNewApplicationTypeModalSave').on('click', function(){

   		var atype_id 			= $('#atype_id').html();
		var atype_particular 	= $('#atype_particular').val();
		var atype_status 		= $('#atype_status').val();

		if(atype_particular === "" || atype_status === "" || atype_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewApplicationTypeModalConfirmationTitle').html('Application Type : '+atype_particular);
			$('#idNewApplicationTypeModalConfirmation').modal('show');

		}

   	});

   	$('#idNewApplicationTypeModalConfirmationEvent').on('click',function(){

   		var atype_id 			= $('#atype_id').html();
		var atype_particular 	= $('#atype_particular').val();
		var atype_status 		= $('#atype_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_RecruitmentAppType.php',
			data: 	{ master_key: "idNewApplicationTypeModalConfirmationEvent", atype_id:atype_id, 
					atype_particular:atype_particular, atype_status:atype_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewApplicationTypeModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewApplicationTypeModal').modal('hide');
					idApplicationTypelist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewApplicationTypeModal').modal('hide');
					idApplicationTypelist();

	        	}

			}

		});
	   		
   	});


   	

});