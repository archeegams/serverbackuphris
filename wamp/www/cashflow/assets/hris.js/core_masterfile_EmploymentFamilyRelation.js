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


   	idFamilyRelationlist();

   	function idFamilyRelationlist() {
   		
   		var idSearchFamilyRelation = $('#idSearchFamilyRelation').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentFamilyRelation.php',
			data: 	{ master_key: "idFamilyRelationlist", idSearchFamilyRelation: idSearchFamilyRelation },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idFamilyRelationlist').empty();
				$('#idFamilyRelationlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchFamilyRelation').on('input',function(){

		idFamilyRelationlist();

	});

	
	$('#idNewFamilyRelationButton').on('click', function(){

		$('#idNewFamilyRelationModalTitle').html('New Family Relation');
		$('#mfr_id').html('0');
		$('#mfr_particular').val('');
		$('#mfr_status').val('active');
		$('#idNewFamilyRelationModal').modal('show');
	   		
   	});


   	$('#idFamilyRelationlist').on('click','a',function(){

   		var mfrInfo 		= $(this).attr('id').split('*+*+*');
   		var mfr_Key 		= mfrInfo[0];
   		var mfr_id 			= mfrInfo[1];
   		var mfr_particular 	= mfrInfo[2];
   		var mfr_Count 		= mfrInfo[3];
   		var mfr_status 		= mfrInfo[4];

   		if(mfr_Key === "edit"){

   			$('#mfr_id').html(mfr_id);
			$('#idNewFamilyRelationModalTitle').html('Family Relation : '+mfr_particular);
			$('#mfr_particular').val(mfr_particular);
			$('#mfr_status').val(mfr_status);
			$('#idNewFamilyRelationModal').modal('show');

   		}else if(mfr_Key === "remove"){

   			if(mfr_Count == 0){

   				$('#idNewFamilyRelationModalConfirmationRemoveID').html(mfr_id);
				$('#idNewFamilyRelationModalConfirmationRemoveTitle').html('Family Relation : '+mfr_particular);
				$('#idNewFamilyRelationModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewFamilyRelationModalConfirmationRemoveEvent').on('click', function(){

   		var mfr_id = $('#idNewFamilyRelationModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentFamilyRelation.php',
			data: 	{ master_key: "idNewFamilyRelationModalConfirmationRemoveEvent", mfr_id: mfr_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewFamilyRelationModalConfirmationRemove').modal('hide');
		        idFamilyRelationlist();
			}

		});

   	});




   	$('#idNewFamilyRelationModalSave').on('click', function(){

   		var mfr_id 			= $('#mfr_id').html();
		var mfr_particular 	= $('#mfr_particular').val();
		var mfr_status 		= $('#mfr_status').val();

		if(mfr_particular === "" || mfr_status === "" || mfr_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewFamilyRelationModalConfirmationTitle').html('Family Relation : '+mfr_particular);
			$('#idNewFamilyRelationModalConfirmation').modal('show');

		}

   	});

   	$('#idNewFamilyRelationModalConfirmationEvent').on('click',function(){

   		var mfr_id 			= $('#mfr_id').html();
		var mfr_particular 	= $('#mfr_particular').val();
		var mfr_status 		= $('#mfr_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentFamilyRelation.php',
			data: 	{ master_key: "idNewFamilyRelationModalConfirmationEvent", mfr_id:mfr_id, 
					mfr_particular:mfr_particular, mfr_status:mfr_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewFamilyRelationModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewFamilyRelationModal').modal('hide');
					idFamilyRelationlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewFamilyRelationModal').modal('hide');
					idFamilyRelationlist();

	        	}

			}

		});
	   		
   	});


   	

});