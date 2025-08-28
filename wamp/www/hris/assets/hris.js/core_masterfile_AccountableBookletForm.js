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

   	// $('#dataloading').modal('show');
   	// $('#dataloadingTitle').html('Please Wait!');
   	idBookletFormlist();

   	function idBookletFormlist() {
   		
   		var idSearchBookletForm = $('#idSearchBookletForm').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_AccountableBookletForm.php',
			data: 	{ master_key: "idBookletFormlist", idSearchBookletForm: idSearchBookletForm },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idBookletFormlist').empty();
				$('#idBookletFormlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchBookletForm').on('input',function(){

		idBookletFormlist();

	});

	
	$('#idNewBookletFormButton').on('click', function(){

		$('#idNewBookletFormTitle').html('New Booklet Form');
		$('#ma_id').html('0');
		$('#ma_particular').val('');
		$('#ma_code').val('');
		$('#ma_status').val('active');
		$('#idNewBookletFormModal').modal('show');
	   		
   	});


   	$('#idBookletFormlist').on('click','a',function(){

   		var afInformation 	= $(this).attr('id').split('*+*+*');
   		var maKey 			= afInformation[0];
   		var ma_id 			= afInformation[1];
   		var ma_particular 	= afInformation[2];
   		var bookCount 		= afInformation[3];
   		var ma_status 		= afInformation[4];
   		var ma_code 		= afInformation[5];
   		var ma_category 	= afInformation[6];

   		if(maKey === "edit"){

   			$('#ma_id').html(ma_id);
			$('#idNewBookletFormTitle').html('Booklet Form : '+ma_particular);
			$('#ma_particular').val(ma_particular);
			$('#ma_status').val(ma_status);
			$('#ma_code').val(ma_code);
			$('#ma_category').val(ma_category);
			$('#idNewBookletFormModal').modal('show');

   		}else if(maKey === "remove"){

   			if(bookCount == 0){

   				$('#idNewBookletFormModalConfirmationRemoveID').html(ma_id);
				$('#idNewBookletFormModalConfirmationRemoveTitle').html('Booklet Form : '+ma_particular);
				$('#idNewBookletFormModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewBookletFormModalConfirmationRemoveEvent').on('click', function(){

   		var ma_id = $('#idNewBookletFormModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_AccountableBookletForm.php',
			data: 	{ master_key: "idNewBookletFormModalConfirmationRemoveEvent", ma_id: ma_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewBookletFormModalConfirmationRemove').modal('hide');
		        idBookletFormlist();
			}

		});

   	});




   	$('#idNewBookletFormSave').on('click', function(){

   		var ma_id 			= $('#ma_id').html();
		var ma_particular 	= $('#ma_particular').val();
		var ma_code 		= $('#ma_code').val();
		var ma_status 		= $('#ma_status').val();
		var ma_category 	= $('#ma_category').val();

		if(ma_code === "" || ma_particular === "" || ma_status === "" || ma_status == null || ma_category === "" || ma_category == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewBookletFormModalConfirmationTitle').html('BookletForm : '+ma_particular);
			$('#idNewBookletFormModalConfirmation').modal('show');

		}

   	});

   	$('#idNewBookletFormModalConfirmationEvent').on('click',function(){

   		var ma_id 			= $('#ma_id').html();
		var ma_particular 	= $('#ma_particular').val();
		var ma_code 		= $('#ma_code').val();
		var ma_status 		= $('#ma_status').val();
		var ma_category 	= $('#ma_category').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_AccountableBookletForm.php',
			data: 	{ master_key: "idNewBookletFormModalConfirmationEvent", ma_id:ma_id, ma_code:ma_code, 
					ma_particular:ma_particular, ma_status:ma_status, ma_category:ma_category },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewBookletFormModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewBookletFormModal').modal('hide');
					idBookletFormlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewBookletFormModal').modal('hide');
					idBookletFormlist();

	        	}

			}

		});
	   		
   	});


   	

});