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


   	idjoCategorylist();

   	function idjoCategorylist() {
   		
   		var idSearchjoCategory = $('#idSearchjoCategory').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_joborderCategory.php',
			data: 	{ master_key: "idjoCategorylist", idSearchjoCategory: idSearchjoCategory },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idjoCategorylist').empty();
				$('#idjoCategorylist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchjoCategory').on('input',function(){

		idjoCategorylist();

	});

	
	$('#idNewjoCategoryButton').on('click', function(){

		$('#idNewjoCategoryModalTitle').html('New Job Order Category');
		$('#mjc_id').html('0');
		$('#mjc_particular').val('');
		$('#mjc_status').val('active');
		$('#idNewjoCategoryModal').modal('show');
	   		
   	});


   	$('#idjoCategorylist').on('click','a',function(){

   		var mjcInfo 		= $(this).attr('id').split('*+*+*');
   		var mjc_Key 		= mjcInfo[0];
   		var mjc_id 			= mjcInfo[1];
   		var mjc_particular 	= mjcInfo[2];
   		var mjc_Count 		= mjcInfo[3];
   		var mjc_status 		= mjcInfo[4];

   		if(mjc_Key === "edit"){

   			$('#mjc_id').html(mjc_id);
			$('#idNewjoCategoryModalTitle').html('Job Order Category : '+mjc_particular);
			$('#mjc_particular').val(mjc_particular);
			$('#mjc_status').val(mjc_status);
			$('#idNewjoCategoryModal').modal('show');

   		}else if(mjc_Key === "remove"){

   			if(mjc_Count == 0){

   				$('#idNewjoCategoryModalConfirmationRemoveID').html(mjc_id);
				$('#idNewjoCategoryModalConfirmationRemoveTitle').html('Job Order Category : '+mjc_particular);
				$('#idNewjoCategoryModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewjoCategoryModalConfirmationRemoveEvent').on('click', function(){

   		var mjc_id = $('#idNewjoCategoryModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_joborderCategory.php',
			data: 	{ master_key: "idNewjoCategoryModalConfirmationRemoveEvent", mjc_id: mjc_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewjoCategoryModalConfirmationRemove').modal('hide');
		        idjoCategorylist();
			}

		});

   	});




   	$('#idNewjoCategoryModalSave').on('click', function(){

   		var mjc_id 			= $('#mjc_id').html();
		var mjc_particular 	= $('#mjc_particular').val();
		var mjc_status 		= $('#mjc_status').val();

		if(mjc_particular === "" || mjc_status === "" || mjc_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewjoCategoryModalConfirmationTitle').html('Job Order Category : '+mjc_particular);
			$('#idNewjoCategoryModalConfirmation').modal('show');

		}

   	});

   	$('#idNewjoCategoryModalConfirmationEvent').on('click',function(){

   		var mjc_id 			= $('#mjc_id').html();
		var mjc_particular 	= $('#mjc_particular').val();
		var mjc_status 		= $('#mjc_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_joborderCategory.php',
			data: 	{ master_key: "idNewjoCategoryModalConfirmationEvent", mjc_id:mjc_id, 
					mjc_particular:mjc_particular, mjc_status:mjc_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewjoCategoryModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewjoCategoryModal').modal('hide');
					idjoCategorylist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewjoCategoryModal').modal('hide');
					idjoCategorylist();

	        	}

			}

		});
	   		
   	});


   	

});