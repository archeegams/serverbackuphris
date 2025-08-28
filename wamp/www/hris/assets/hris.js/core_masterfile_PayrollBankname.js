$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#modalerrorhandler').modal('hide');
	    	$('#dataloading').modal('hide');

	    }
   	}


   	idbankNamelist();

   	function idbankNamelist() {
   		
   		var idSearchbankName = $('#idSearchbankName').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_PayrollBankname.php',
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

		$('#idNewbankNameModalTitle').html('New Payment Converter');
		$('#mbn_id').html('0');
		$('#mbn_particular').val('');
		$('#mbn_code').val('');
		$('#mbn_status').val('active');
		$('#idNewbankNameModal').modal('show');
	   		
   	});


   	$('#idbankNamelist').on('click','a',function(){

   		var depInfo 		= $(this).attr('id').split('*+*+*');
   		var mdep_Key 		= depInfo[0];
   		var mbn_id 			= depInfo[1];
   		var mbn_particular 	= depInfo[2];
   		var mdep_Count 		= depInfo[3];
   		var mbn_status 		= depInfo[4];
   		var mbn_code 		= depInfo[5];
   		var mbn_format 		= depInfo[6];
   		var mbn_type 		= depInfo[7];

   		if(mdep_Key === "edit"){

   			$('#mbn_id').html(mbn_id);
			$('#idNewbankNameModalTitle').html('Payment Converter : '+mbn_particular);
			$('#mbn_particular').val(mbn_particular);
			$('#mbn_code').val(mbn_code);
			$('#mbn_type').val(mbn_type);
			$('#mbn_status').val(mbn_status);
			$('#mbn_format').val(mbn_format);
			$('#idNewbankNameModal').modal('show');

   		}else if(mdep_Key === "remove"){

   			if(mdep_Count == 0){

   				$('#idNewbankNameModalConfirmationRemoveID').html(mbn_id);
				$('#idNewbankNameModalConfirmationRemoveTitle').html('Payment Converter : '+mbn_particular);
				$('#idNewbankNameModalConfirmationRemove').modal('show');

   			}else{

   				$('#modalerrorhandlermessage').html('Data-Relation : not Allowed to Remove!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewbankNameModalConfirmationRemoveEvent').on('click', function(){

   		var mbn_id = $('#idNewbankNameModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_PayrollBankname.php',
			data: 	{ master_key: "idNewbankNameModalConfirmationRemoveEvent", mbn_id: mbn_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewbankNameModalConfirmationRemove').modal('hide');
		        idbankNamelist();
			}

		});

   	});




   	$('#idNewbankNameModalSave').on('click', function(){

   		var mbn_id 			= $('#mbn_id').html();
		var mbn_particular 	= $('#mbn_particular').val();
		var mbn_status 		= $('#mbn_status').val();
		var mbn_code 		= $('#mbn_code').val();
		var mbn_type 		= $('#mbn_type').val();

		if(mbn_particular === "" || mbn_status === "" || mbn_status == null || mbn_code === "" || mbn_type == null || mbn_type === ""){

			$('#modalerrorhandlermessage').html('Data-Relation : Empty fields not Allowed!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewbankNameModalConfirmationTitle').html('Payment Converter : '+mbn_particular);
			$('#idNewbankNameModalConfirmation').modal('show');

		}

   	});

   	$('#idNewbankNameModalConfirmationEvent').on('click',function(){

   		var mbn_id 			= $('#mbn_id').html();
		var mbn_particular 	= $('#mbn_particular').val();
		var mbn_status 		= $('#mbn_status').val();
		var mbn_code 		= $('#mbn_code').val();
		var mbn_format 		= $('#mbn_format').val();
		var mbn_type 		= $('#mbn_type').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_PayrollBankname.php',
			data: 	{ master_key: "idNewbankNameModalConfirmationEvent", mbn_id:mbn_id, mbn_format:mbn_format, 
					mbn_particular:mbn_particular, mbn_status:mbn_status, mbn_code:mbn_code, mbn_type:mbn_type },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewbankNameModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewbankNameModal').modal('hide');
					idbankNamelist();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : Duplicate not Allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewbankNameModal').modal('hide');
					idbankNamelist();

	        	}

			}

		});
	   		
   	});


   	

});