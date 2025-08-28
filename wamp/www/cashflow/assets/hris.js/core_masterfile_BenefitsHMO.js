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


   	idBenefitsHMOlist();

   	function idBenefitsHMOlist() {
   		
   		var idSearchBenefitsHMO = $('#idSearchBenefitsHMO').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_BenefitsHMO.php',
			data: 	{ master_key: "idBenefitsHMOlist", idSearchBenefitsHMO: idSearchBenefitsHMO },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idBenefitsHMOlist').empty();
				$('#idBenefitsHMOlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchBenefitsHMO').on('input',function(){

		idBenefitsHMOlist();

	});

	
	$('#idNewBenefitsHMOButton').on('click', function(){

		$('#idNewBenefitsHMOModalTitle').html('New HMO');
		$('#mbh_id').html('0');
		$('#mbh_particular').val('');
		$('#mbh_status').val('active');
		$('#idNewBenefitsHMOModal').modal('show');
	   		
   	});


   	$('#idBenefitsHMOlist').on('click','a',function(){

   		var depInfo 		= $(this).attr('id').split('*+*+*');
   		var mbh_Key 		= depInfo[0];
   		var mbh_id 			= depInfo[1];
   		var mbh_particular 	= depInfo[2];
   		var mbh_Count 		= depInfo[3];
   		var mbh_status 		= depInfo[4];

   		if(mbh_Key === "edit"){

   			$('#mbh_id').html(mbh_id);
			$('#idNewBenefitsHMOModalTitle').html('HMO : '+mbh_particular);
			$('#mbh_particular').val(mbh_particular);
			$('#mbh_status').val(mbh_status);
			$('#idNewBenefitsHMOModal').modal('show');

   		}else if(mbh_Key === "remove"){

   			if(mbh_Count == 0){

   				$('#idNewBenefitsHMOModalConfirmationRemoveID').html(mbh_id);
				$('#idNewBenefitsHMOModalConfirmationRemoveTitle').html('HMO : '+mbh_particular);
				$('#idNewBenefitsHMOModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewBenefitsHMOModalConfirmationRemoveEvent').on('click', function(){

   		var mbh_id = $('#idNewBenefitsHMOModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_BenefitsHMO.php',
			data: 	{ master_key: "idNewBenefitsHMOModalConfirmationRemoveEvent", mbh_id: mbh_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewBenefitsHMOModalConfirmationRemove').modal('hide');
		        idBenefitsHMOlist();
			}

		});

   	});




   	$('#idNewBenefitsHMOModalSave').on('click', function(){

   		var mbh_id 		= $('#mbh_id').html();
		var mbh_particular = $('#mbh_particular').val();
		var mbh_status 	= $('#mbh_status').val();

		if(mbh_particular === "" || mbh_status === "" || mbh_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewBenefitsHMOModalConfirmationTitle').html('BenefitsHMO : '+mbh_particular);
			$('#idNewBenefitsHMOModalConfirmation').modal('show');

		}

   	});

   	$('#idNewBenefitsHMOModalConfirmationEvent').on('click',function(){

   		var mbh_id 			= $('#mbh_id').html();
		var mbh_particular 	= $('#mbh_particular').val();
		var mbh_status 		= $('#mbh_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_BenefitsHMO.php',
			data: 	{ master_key: "idNewBenefitsHMOModalConfirmationEvent", mbh_id:mbh_id, 
					mbh_particular:mbh_particular, mbh_status:mbh_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewBenefitsHMOModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewBenefitsHMOModal').modal('hide');
					idBenefitsHMOlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewBenefitsHMOModal').modal('hide');
					idBenefitsHMOlist();

	        	}

			}

		});
	   		
   	});


   	

});