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


   	idDisciplineVerdictlist();

   	function idDisciplineVerdictlist() {
   		
   		var idSearchDisciplineVerdict = $('#idSearchDisciplineVerdict').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_DisciplineVerdict.php',
			data: 	{ master_key: "idDisciplineVerdictlist", idSearchDisciplineVerdict: idSearchDisciplineVerdict },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idDisciplineVerdictlist').empty();
				$('#idDisciplineVerdictlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchDisciplineVerdict').on('input',function(){

		idDisciplineVerdictlist();

	});

	
	$('#idNewDisciplineVerdictButton').on('click', function(){

		$('#idNewDisciplineVerdictModalTitle').html('New Verdict');
		$('#mdv_id').html('0');
		$('#mdv_particular').val('');
		$('#mdv_status').val('active');
		$('#idNewDisciplineVerdictModal').modal('show');
	   		
   	});


   	$('#idDisciplineVerdictlist').on('click','a',function(){

   		var depInfo 		= $(this).attr('id').split('*+*+*');
   		var mdv_Key 		= depInfo[0];
   		var mdv_id 			= depInfo[1];
   		var mdv_particular 	= depInfo[2];
   		var mdv_Count 		= depInfo[3];
   		var mdv_status 		= depInfo[4];

   		if(mdv_Key === "edit"){

   			$('#mdv_id').html(mdv_id);
			$('#idNewDisciplineVerdictModalTitle').html('Verdict : '+mdv_particular);
			$('#mdv_particular').val(mdv_particular);
			$('#mdv_status').val(mdv_status);
			$('#idNewDisciplineVerdictModal').modal('show');

   		}else if(mdv_Key === "remove"){

   			if(mdv_Count == 0){

   				$('#idNewDisciplineVerdictModalConfirmationRemoveID').html(mdv_id);
				$('#idNewDisciplineVerdictModalConfirmationRemoveTitle').html('Verdict : '+mdv_particular);
				$('#idNewDisciplineVerdictModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewDisciplineVerdictModalConfirmationRemoveEvent').on('click', function(){

   		var mdv_id = $('#idNewDisciplineVerdictModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_DisciplineVerdict.php',
			data: 	{ master_key: "idNewDisciplineVerdictModalConfirmationRemoveEvent", mdv_id: mdv_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewDisciplineVerdictModalConfirmationRemove').modal('hide');
		        idDisciplineVerdictlist();
			}

		});

   	});




   	$('#idNewDisciplineVerdictModalSave').on('click', function(){

   		var mdv_id 		= $('#mdv_id').html();
		var mdv_particular = $('#mdv_particular').val();
		var mdv_status 	= $('#mdv_status').val();

		if(mdv_particular === "" || mdv_status === "" || mdv_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewDisciplineVerdictModalConfirmationTitle').html('Verdict : '+mdv_particular);
			$('#idNewDisciplineVerdictModalConfirmation').modal('show');

		}

   	});

   	$('#idNewDisciplineVerdictModalConfirmationEvent').on('click',function(){

   		var mdv_id 			= $('#mdv_id').html();
		var mdv_particular 	= $('#mdv_particular').val();
		var mdv_status 		= $('#mdv_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_DisciplineVerdict.php',
			data: 	{ master_key: "idNewDisciplineVerdictModalConfirmationEvent", mdv_id:mdv_id, 
					mdv_particular:mdv_particular, mdv_status:mdv_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewDisciplineVerdictModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDisciplineVerdictModal').modal('hide');
					idDisciplineVerdictlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDisciplineVerdictModal').modal('hide');
					idDisciplineVerdictlist();

	        	}

			}

		});
	   		
   	});


   	

});