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

   	idcashFlowlist();

   	function idcashFlowlist() {
   		
   		var idSearchcashFlow = $('#idSearchcashFlow').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_cashFlowHeader.php',
			data: 	{ master_key: "idcashFlowlist", idSearchcashFlow: idSearchcashFlow },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idcashFlowlist').empty();
				$('#idcashFlowlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchcashFlow').on('input',function(){

		idcashFlowlist();

	});

	
	$('#idNewashFlowButton').on('click', function(){

		$('#idModelCashFlowHeaderTitle').html('New Bank');
		$('#mcfh_id').html('0');
		$('#mcfh_particular').val('');
		$('#mcfh_status').val('active');
		$('#idModelCashFlowHeader').modal('show');
	   		
   	});


   	$('#idcashFlowlist').on('click','a',function(){

   		var mcfhInfo 		= $(this).attr('id').split('*+*+*');
   		var mcfh_Key 		= mcfhInfo[0];
   		var mcfh_id 		= mcfhInfo[1];
   		var mcfh_particular = mcfhInfo[2];
   		var mcfh_groupby 	= mcfhInfo[3];
   		var mcfh_Count 		= mcfhInfo[4];
   		var mcfh_status 	= mcfhInfo[5];

   		if(mcfh_Key === "edit"){

   			$('#mcfh_id').html(mcfh_id);
			$('#idModelCashFlowHeaderTitle').html('CFH Description : '+mcfh_particular);
			$('#mcfh_particular').val(mcfh_particular);
			$('#mcfh_groupby').val(mcfh_groupby);
			$('#mcfh_status').val(mcfh_status);
			$('#idModelCashFlowHeader').modal('show');

   		}else if(mcfh_Key === "remove"){

   			if(mcfh_Count == 0){

   				$('#idModelCashFlowHeaderConfirmationRemoveID').html(mcfh_id);
				$('#idModelCashFlowHeaderConfirmationRemoveTitle').html('CFH Description : '+mcfh_particular);
				$('#idModelCashFlowHeaderConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idModelCashFlowHeaderConfirmationRemoveEvent').on('click', function(){

   		var mcfh_id = $('#idModelCashFlowHeaderConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_cashFlowHeader.php',
			data: 	{ master_key: "idModelCashFlowHeaderConfirmationRemoveEvent", mcfh_id: mcfh_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idModelCashFlowHeaderConfirmationRemove').modal('hide');
		        idcashFlowlist();
			}

		});

   	});




   	$('#idModelCashFlowHeaderSave').on('click', function(){

   		var mcfh_id 			= $('#mcfh_id').html();
		var mcfh_particular 	= $('#mcfh_particular').val();
		var mcfh_status 		= $('#mcfh_status').val();
		var mcfh_groupby 			= $('#mcfh_groupby').val();

		if(mcfh_particular === "" || mcfh_status === "" || mcfh_status == null || mcfh_groupby === "" || mcfh_groupby == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idModelCashFlowHeaderConfirmationTitle').html('CFH Description : '+mcfh_particular);
			$('#idModelCashFlowHeaderConfirmation').modal('show');

		}

   	});

   	$('#idModelCashFlowHeaderConfirmationEvent').on('click',function(){

   		var mcfh_id 			= $('#mcfh_id').html();
		var mcfh_particular 	= $('#mcfh_particular').val();
		var mcfh_status 		= $('#mcfh_status').val();
		var mcfh_groupby 			= $('#mcfh_groupby').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_cashFlowHeader.php',
			data: 	{ master_key: "idModelCashFlowHeaderConfirmationEvent", mcfh_id:mcfh_id, 
					mcfh_particular:mcfh_particular, mcfh_status:mcfh_status, mcfh_groupby:mcfh_groupby },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idModelCashFlowHeaderConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idModelCashFlowHeader').modal('hide');
					idcashFlowlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idModelCashFlowHeader').modal('hide');
					idcashFlowlist();

	        	}

			}

		});
	   		
   	});


   	

});