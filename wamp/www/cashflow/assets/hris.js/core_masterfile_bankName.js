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

   	idbankNamelist();

   	function idbankNamelist() {
   		
   		var idSearchbankName = $('#idSearchbankName').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankName.php',
			data: 	{ master_key: "idbankNamelist", idSearchbankName: idSearchbankName },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idbankNamelist').empty();
				$('#idbankNamelist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchbankName').on('input',function(){

		idbankNamelist();

	});

	
	$('#idNewbankNameButton').on('click', function(){

		$('#idModelBankTitle').html('New Bank Description');
		$('#mbn_id').html('0');
		$('#mbn_abbreviation').val('');
		$('#mbn_particular').val('');
		$('#mbn_status').val('active');
		$('#idModelBank').modal('show');
	   		
   	});


   	$('#idbankNamelist').on('click','a',function(){

   		var mbnInfo 			= $(this).attr('id').split('*+*+*');
   		var mbn_Key 			= mbnInfo[0];
   		var mbn_id 				= mbnInfo[1];
   		var mbn_particular 		= mbnInfo[2];
   		var mbn_Count 			= mbnInfo[3];
   		var mbn_status 			= mbnInfo[4];
   		var mbn_abbreviation 	= mbnInfo[5];

   		if(mbn_Key === "edit"){

   			$('#mbn_id').html(mbn_id);
			$('#idModelBankTitle').html('Bank Name : '+mbn_particular);
   			$('#mbn_abbreviation').val(mbn_abbreviation);
			$('#mbn_particular').val(mbn_particular);
			$('#mbn_status').val(mbn_status);
			$('#idModelBank').modal('show');

   		}else if(mbn_Key === "remove"){

   			if(mbn_Count == 0){

   				$('#idModelBankConfirmationRemoveID').html(mbn_id);
				$('#idModelBankConfirmationRemoveTitle').html('Bank Name : '+mbn_particular);
				$('#idModelBankConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idModelBankConfirmationRemoveEvent').on('click', function(){

   		var mbn_id = $('#idModelBankConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankName.php',
			data: 	{ master_key: "idModelBankConfirmationRemoveEvent", mbn_id: mbn_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idModelBankConfirmationRemove').modal('hide');
		        idbankNamelist();
			}

		});

   	});




   	$('#idModelBankSave').on('click', function(){

   		var mbn_id 				= $('#mbn_id').html();
   		var mbn_abbreviation 	= $('#mbn_abbreviation').val();
		var mbn_particular 		= $('#mbn_particular').val();
		var mbn_status 			= $('#mbn_status').val();

		if(mbn_abbreviation === ""  || mbn_particular === "" || mbn_status === "" || mbn_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idModelBankConfirmationTitle').html('Back Name : '+mbn_particular);
			$('#idModelBankConfirmation').modal('show');

		}

   	});

   	$('#idModelBankConfirmationEvent').on('click',function(){

   		var mbn_id 				= $('#mbn_id').html();
   		var mbn_abbreviation 	= $('#mbn_abbreviation').val();
		var mbn_particular 		= $('#mbn_particular').val();
		var mbn_status 			= $('#mbn_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankName.php',
			data: 	{ master_key: "idModelBankConfirmationEvent", mbn_id:mbn_id, 
					mbn_particular:mbn_particular, mbn_status:mbn_status, mbn_abbreviation:mbn_abbreviation},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idModelBankConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idModelBank').modal('hide');
					idbankNamelist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idModelBank').modal('hide');
					idbankNamelist();

	        	}

			}

		});
	   		
   	});


   	

});