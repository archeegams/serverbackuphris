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


   	idRemarkslist();

   	function idRemarkslist() {
   		
   		var idSearchRemarks = $('#idSearchRemarks').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingRemarks.php',
			data: 	{ master_key: "idRemarkslist", idSearchRemarks: idSearchRemarks },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idRemarkslist').empty();
				$('#idRemarkslist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchRemarks').on('input',function(){

		idRemarkslist();

	});

	
	$('#idNewRemarksButton').on('click', function(){

		$('#idNewRemarksModalTitle').html('New Remarks');
		$('#mtkr_id').html('0');
		$('#mtkr_particular').val('');
		$('#mtkr_status').val('active');
		$('#idNewRemarksModal').modal('show');
	   		
   	});


   	$('#idRemarkslist').on('click','a',function(){

   		var mtkrInfo 			= $(this).attr('id').split('*+*+*');
   		var mtkr_Key 			= mtkrInfo[0];
   		var mtkr_id 			= mtkrInfo[1];
   		var mtkr_particular 	= mtkrInfo[2];
   		var mtkr_Count 			= mtkrInfo[3];
   		var mtkr_status 		= mtkrInfo[4];

   		if(mtkr_Key === "edit"){

   			$('#mtkr_id').html(mtkr_id);
			$('#idNewRemarksModalTitle').html('Remarks : '+mtkr_particular);
			$('#mtkr_particular').val(mtkr_particular);
			$('#mtkr_status').val(mtkr_status);
			$('#idNewRemarksModal').modal('show');

   		}else if(mtkr_Key === "remove"){

   			if(mtkr_Count == 0){

   				$('#idNewRemarksModalConfirmationRemoveID').html(mtkr_id);
				$('#idNewRemarksModalConfirmationRemoveTitle').html('Remarks : '+mtkr_particular);
				$('#idNewRemarksModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewRemarksModalConfirmationRemoveEvent').on('click', function(){

   		var mtkr_id = $('#idNewRemarksModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingRemarks.php',
			data: 	{ master_key: "idNewRemarksModalConfirmationRemoveEvent", mtkr_id: mtkr_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewRemarksModalConfirmationRemove').modal('hide');
		        idRemarkslist();
			}

		});

   	});




   	$('#idNewRemarksModalSave').on('click', function(){

   		var mtkr_id 		= $('#mtkr_id').html();
		var mtkr_particular = $('#mtkr_particular').val();
		var mtkr_status 	= $('#mtkr_status').val();

		if(mtkr_particular === "" || mtkr_status === "" || mtkr_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewRemarksModalConfirmationTitle').html('Remarks : '+mtkr_particular);
			$('#idNewRemarksModalConfirmation').modal('show');

		}

   	});

   	$('#idNewRemarksModalConfirmationEvent').on('click',function(){

   		var mtkr_id 		= $('#mtkr_id').html();
		var mtkr_particular = $('#mtkr_particular').val();
		var mtkr_status 	= $('#mtkr_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_TimekeepingRemarks.php',
			data: 	{ master_key: "idNewRemarksModalConfirmationEvent", mtkr_id:mtkr_id, 
					mtkr_particular:mtkr_particular, mtkr_status:mtkr_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewRemarksModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewRemarksModal').modal('hide');
					idRemarkslist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewRemarksModal').modal('hide');
					idRemarkslist();

	        	}

			}

		});
	   		
   	});


   	

});