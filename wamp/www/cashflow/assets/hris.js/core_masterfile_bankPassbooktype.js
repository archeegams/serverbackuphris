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

   	listofmasterfilePassbooktype();

   	function listofmasterfilePassbooktype() {
   		
   		var mpbttypesearch = $('#mpbttypesearch').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankPassbooktype.php',
			data: 	{ master_key: "listofmasterfilePassbooktype", mpbttypesearch: mpbttypesearch },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#listofmasterfilePassbooktype').empty();
				$('#listofmasterfilePassbooktype').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#mpbttypesearch').on('input',function(){

		listofmasterfilePassbooktype();

	});

	
	$('#idmpbttypeNewbtn').on('click', function(){

		$('#idmpassbooktypeModalTitle').html('New Bank Passbook Type');
		$('#mpbt_id').html('0');
		$('#mpbt_particular').val('');
		$('#mpbt_status').val('active');
		$('#idmpassbooktypeModal').modal('show');
	   		
   	});


   	$('#listofmasterfilePassbooktype').on('click','a',function(){

   		var mpbtype 		= $(this).attr('id').split('*+*+*');
   		var mpbt_Key 		= mpbtype[0];
   		var mpbt_id 		= mpbtype[1];
   		var mpbt_particular = mpbtype[2];
   		var mpbt_historycnt = mpbtype[3];
   		var mpbt_status 	= mpbtype[4];

   		if(mpbt_Key === "edit"){

   			$('#mpbt_id').html(mpbt_id);
			$('#idmpassbooktypeModalTitle').html('Type : '+mpbt_particular);
			$('#mpbt_particular').val(mpbt_particular);
			$('#mpbt_status').val(mpbt_status);
			$('#idmpassbooktypeModal').modal('show');

   		}else if(mpbt_Key === "remove"){

   			if(mpbt_historycnt == 0){

   				$('#idmpassbooktypeModalConfirmationRemoveID').html(mpbt_id);
				$('#idmpassbooktypeModalConfirmationRemoveTitle').html('Type : '+mpbt_particular);
				$('#idmpassbooktypeModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idmpassbooktypeModalConfirmationRemoveEvent').on('click', function(){

   		var mpbt_id = $('#idmpassbooktypeModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankPassbooktype.php',
			data: 	{ master_key: "idmpassbooktypeModalConfirmationRemoveEvent", mpbt_id: mpbt_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idmpassbooktypeModalConfirmationRemove').modal('hide');
		        listofmasterfilePassbooktype();
			}

		});

   	});




   	$('#idmpassbooktypeModalSave').on('click', function(){

   		var mpbt_id 		= $('#mpbt_id').html();
		var mpbt_particular = $('#mpbt_particular').val();
		var mpbt_status 	= $('#mpbt_status').val();

		if(mpbt_particular === "" || mpbt_status === "" || mpbt_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idmpassbooktypeModalConfirmationTitle').html('Back Name : '+mpbt_particular);
			$('#idmpassbooktypeModalConfirmation').modal('show');

		}

   	});

   	$('#idmpassbooktypeModalConfirmationEvent').on('click',function(){

   		var mpbt_id 		= $('#mpbt_id').html();
		var mpbt_particular = $('#mpbt_particular').val();
		var mpbt_status 	= $('#mpbt_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_bankPassbooktype.php',
			data: 	{ master_key: "idmpassbooktypeModalConfirmationEvent", mpbt_id:mpbt_id, 
					mpbt_particular:mpbt_particular, mpbt_status:mpbt_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idmpassbooktypeModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idmpassbooktypeModal').modal('hide');
					listofmasterfilePassbooktype();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idmpassbooktypeModal').modal('hide');
					listofmasterfilePassbooktype();

	        	}

			}

		});
	   		
   	});


   	

});