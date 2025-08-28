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

   	listofmasterfilePassbook();
   	listofmasterfilecompany();

   	function listofmasterfilecompany() {
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "listofmasterfilecompany"},
			success: function(data){
				$('#mpb_mcompID').empty();
				$('#mpb_mcompID').append(data);
			}
		});
   	}

   	function listofmasterfilePassbook() {
   		
   		var mpassbooksearch = $('#mpassbooksearch').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankPassbook.php',
			data: 	{ master_key: "listofmasterfilePassbook", mpassbooksearch: mpassbooksearch },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#listofmasterfilePassbook').empty();
				$('#listofmasterfilePassbook').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#mpassbooksearch').on('input',function(){

		listofmasterfilePassbook();

	});

	
	$('#idmpassbookNewbtn').on('click', function(){

		$('#idmasterfilepassbookModalTitle').html('New Bank Passbook');
		$('#mpb_id').html('0');
		$('#mpb_number').val('');
		$('#mpb_particular').val('');
		$('#mpb_balance').val('');
		$('#mpb_status').val('active');
		$('#idmasterfilepassbookModal').modal('show');
	   		
   	});


   	$('#listofmasterfilePassbook').on('click','a',function(){

   		var mpbpassbook 	= $(this).attr('id').split('*+*+*');
   		var mpb_Key 		= mpbpassbook[0];
   		var mpb_id 			= mpbpassbook[1];
   		var mpb_particular 	= mpbpassbook[2];
   		var mpb_historycnt 	= mpbpassbook[3];
   		var mpb_status 		= mpbpassbook[4];
   		var mpb_number 		= mpbpassbook[5];
   		var mpb_balance 	= mpbpassbook[6];
   		var mcomp_particular = mpbpassbook[7];
   		var mpb_periodDate = mpbpassbook[8];

   		if(mpb_Key === "edit"){

   			$('#mpb_id').html(mpb_id);
			$('#idmasterfilepassbookModalTitle').html('PB Account : '+mpb_particular);
   			$('#mpb_number').val(mpb_number);
			$('#mpb_particular').val(mpb_particular);
			$('#mpb_status').val(mpb_status);
			$('#mpb_balance').val(mpb_balance);
			$('#mpb_mcompID').val(mcomp_particular);
			$('#mpb_periodDate').val(mpb_periodDate);
			$('#idmasterfilepassbookModal').modal('show');

   		}else if(mpb_Key === "remove"){

   			if(mpb_historycnt == 0){

   				$('#idmasterfilepassbookModalConfirmationRemoveID').html(mpb_id);
				$('#idmasterfilepassbookModalConfirmationRemoveTitle').html('PB Account : '+mpb_particular);
				$('#idmasterfilepassbookModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idmasterfilepassbookModalConfirmationRemoveEvent').on('click', function(){

   		var mpb_id = $('#idmasterfilepassbookModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankPassbook.php',
			data: 	{ master_key: "idmasterfilepassbookModalConfirmationRemoveEvent", mpb_id: mpb_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idmasterfilepassbookModalConfirmationRemove').modal('hide');
		        listofmasterfilePassbook();
			}

		});

   	});




   	$('#idmasterfilepassbookModalSave').on('click', function(){

   		var mpb_id 			= $('#mpb_id').html();
   		var mpb_number 		= $('#mpb_number').val();
		var mpb_particular 	= $('#mpb_particular').val();
		var mpb_status 		= $('#mpb_status').val();
		var mpb_balance 	= $('#mpb_balance').val();
		var mpb_mcompID 	= $('#mpb_mcompID').children(":selected").attr("id");

		var pdTempStart     = new Date($('#mpb_periodDate').val());
        var getmonthStart   = pdTempStart.getMonth() + 1;
        var mpb_periodDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

		if(mpb_number === ""  || mpb_particular === "" || mpb_status === "" || mpb_status == null 
			|| mpb_balance === "" || mpb_balance == null || mpb_periodDate === null || mpb_periodDate === "" || 
				mpb_mcompID === null || mpb_mcompID == 0){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idmasterfilepassbookModalConfirmationTitle').html('PB Account : '+mpb_particular);
			$('#idmasterfilepassbookModalConfirmation').modal('show');

		}

   	});

   	$('#idmasterfilepassbookModalConfirmationEvent').on('click',function(){

   		var mpb_id 			= $('#mpb_id').html();
   		var mpb_number 		= $('#mpb_number').val();
		var mpb_particular 	= $('#mpb_particular').val();
		var mpb_status 		= $('#mpb_status').val();
		var mpb_balance 	= $('#mpb_balance').val();
		var mpb_mcompID 	= $('#mpb_mcompID').children(":selected").attr("id");

		var pdTempStart     = new Date($('#mpb_periodDate').val());
        var getmonthStart   = pdTempStart.getMonth() + 1;
        var mpb_periodDate 	= pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
		
   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankPassbook.php',
			data: 	{ master_key: "idmasterfilepassbookModalConfirmationEvent", mpb_id:mpb_id, mpb_balance:mpb_balance, 
					mpb_particular:mpb_particular, mpb_status:mpb_status, mpb_number:mpb_number, mpb_periodDate:mpb_periodDate, 
					mpb_mcompID:mpb_mcompID},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idmasterfilepassbookModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idmasterfilepassbookModal').modal('hide');
					listofmasterfilePassbook();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idmasterfilepassbookModal').modal('hide');
					listofmasterfilePassbook();

	        	}

			}

		});
	   		
   	});


   	

});