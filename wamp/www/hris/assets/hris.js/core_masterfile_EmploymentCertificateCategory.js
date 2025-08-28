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

   	idCertificateList();

   	function idCertificateList() {
   		
   		var idSearchCertificate = $('#idSearchCertificate').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentCertificateCategory.php',
			data: 	{ master_key: "idCertificateList", idSearchCertificate: idSearchCertificate },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idCertificateList').empty();
				$('#idCertificateList').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchCertificate').on('input',function(){

		idCertificateList();

	});

	
	$('#idNewCertificateButton').on('click', function(){

		$('#idNewCertificateModalTitle').html('New COE Category');
		$('#mcc_id').html('0');
		$('#mcc_particular').val('');
		$('#mcc_initial').val('');
		$('#mcc_status').val('active');
		$('#idNewCertificateModal').modal('show');
	   		
   	});


   	$('#idCertificateList').on('click','a',function(){

   		var idCertificate 	= $(this).attr('id').split('*+*+*');
   		var mcc_Key 		= idCertificate[0];
   		var mcc_id 			= idCertificate[1];
   		var mcc_particular 	= idCertificate[2];
   		var mcc_Count 		= idCertificate[3];
   		var mcc_status 		= idCertificate[4];
   		var mcc_initial 	= idCertificate[5];

   		if(mcc_Key === "edit"){

   			$('#mcc_id').html(mcc_id);
			$('#idNewCertificateModalTitle').html('COE Category : '+mcc_particular);
			$('#mcc_particular').val(mcc_particular);
			$('#mcc_status').val(mcc_status);
			$('#mcc_initial').val(mcc_initial);
			$('#idNewCertificateModal').modal('show');

   		}else if(mcc_Key === "remove"){

   			if(mcc_Count == 0){

   				$('#idNewCertificateModalConfirmationRemoveID').html(mcc_id);
				$('#idNewCertificateModalConfirmationRemoveTitle').html('COE Category : '+mcc_particular);
				$('#idNewCertificateModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewCertificateModalConfirmationRemoveEvent').on('click', function(){

   		var mcc_id = $('#idNewCertificateModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentCertificateCategory.php',
			data: 	{ master_key: "idNewCertificateModalConfirmationRemoveEvent", mcc_id: mcc_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewCertificateModalConfirmationRemove').modal('hide');
		        idCertificateList();
			}

		});

   	});




   	$('#idNewCertificateModalSave').on('click', function(){

   		var mcc_id 			= $('#mcc_id').html();
		var mcc_particular 	= $('#mcc_particular').val();
		var mcc_status 		= $('#mcc_status').val();

		if(mcc_particular === "" || mcc_status === "" || mcc_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewCertificateModalConfirmationTitle').html('Certificate : '+mcc_particular);
			$('#idNewCertificateModalConfirmation').modal('show');

		}

   	});

   	$('#idNewCertificateModalConfirmationEvent').on('click',function(){

   		var mcc_id 			= $('#mcc_id').html();
		var mcc_particular 	= $('#mcc_particular').val();
		var mcc_status 		= $('#mcc_status').val();
		var mcc_initial 	= $('#mcc_initial').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentCertificateCategory.php',
			data: 	{ master_key: "idNewCertificateModalConfirmationEvent", mcc_id:mcc_id, 
					mcc_particular:mcc_particular, mcc_status:mcc_status, mcc_initial:mcc_initial },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewCertificateModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewCertificateModal').modal('hide');
					idCertificateList();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewCertificateModal').modal('hide');
					idCertificateList();

	        	}

			}

		});
	   		
   	});


   	

});