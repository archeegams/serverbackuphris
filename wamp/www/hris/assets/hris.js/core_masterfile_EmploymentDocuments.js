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


   	idDocumentslist();

   	function idDocumentslist() {
   		
   		var idSearchDocuments = $('#idSearchDocuments').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentDocuments.php',
			data: 	{ master_key: "idDocumentslist", idSearchDocuments: idSearchDocuments },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idDocumentslist').empty();
				$('#idDocumentslist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchDocuments').on('input',function(){

		idDocumentslist();

	});

	
	$('#idNewDocumentsButton').on('click', function(){

		$('#idNewDocumentsModalTitle').html('New Documents');
		$('#mds_id').html('0');
		$('#mds_particular').val('');
		$('#mds_status').val('active');
		$('#idNewDocumentsModal').modal('show');
	   		
   	});


   	$('#idDocumentslist').on('click','a',function(){

   		var mdsInfo 		= $(this).attr('id').split('*+*+*');
   		var mds_Key 		= mdsInfo[0];
   		var mds_id 			= mdsInfo[1];
   		var mds_particular 	= mdsInfo[2];
   		var mds_Count 		= mdsInfo[3];
   		var mds_status 		= mdsInfo[4];

   		if(mds_Key === "edit"){

   			$('#mds_id').html(mds_id);
			$('#idNewDocumentsModalTitle').html('Documents : '+mds_particular);
			$('#mds_particular').val(mds_particular);
			$('#mds_status').val(mds_status);
			$('#idNewDocumentsModal').modal('show');

   		}else if(mds_Key === "remove"){

   			if(mds_Count == 0){

   				$('#idNewDocumentsModalConfirmationRemoveID').html(mds_id);
				$('#idNewDocumentsModalConfirmationRemoveTitle').html('Documents : '+mds_particular);
				$('#idNewDocumentsModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewDocumentsModalConfirmationRemoveEvent').on('click', function(){

   		var mds_id = $('#idNewDocumentsModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentDocuments.php',
			data: 	{ master_key: "idNewDocumentsModalConfirmationRemoveEvent", mds_id: mds_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewDocumentsModalConfirmationRemove').modal('hide');
		        idDocumentslist();
			}

		});

   	});




   	$('#idNewDocumentsModalSave').on('click', function(){

   		var mds_id 			= $('#mds_id').html();
		var mds_particular 	= $('#mds_particular').val();
		var mds_status 		= $('#mds_status').val();

		if(mds_particular === "" || mds_status === "" || mds_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewDocumentsModalConfirmationTitle').html('Documents : '+mds_particular);
			$('#idNewDocumentsModalConfirmation').modal('show');

		}

   	});

   	$('#idNewDocumentsModalConfirmationEvent').on('click',function(){

   		var mds_id 			= $('#mds_id').html();
		var mds_particular 	= $('#mds_particular').val();
		var mds_status 		= $('#mds_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentDocuments.php',
			data: 	{ master_key: "idNewDocumentsModalConfirmationEvent", mds_id:mds_id, 
					mds_particular:mds_particular, mds_status:mds_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewDocumentsModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewDocumentsModal').modal('hide');
					idDocumentslist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewDocumentsModal').modal('hide');
					idDocumentslist();

	        	}

			}

		});
	   		
   	});


   	

});