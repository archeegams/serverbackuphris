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


   	idDisciplineCodelist();

   	function idDisciplineCodelist() {
   		
   		var idSearchDisciplineCode = $('#idSearchDisciplineCode').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_DisciplineCode.php',
			data: 	{ master_key: "idDisciplineCodelist", idSearchDisciplineCode: idSearchDisciplineCode },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idDisciplineCodelist').empty();
				$('#idDisciplineCodelist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchDisciplineCode').on('input',function(){

		idDisciplineCodelist();

	});

	
	$('#idNewDisciplineCodeButton').on('click', function(){

		$('#idNewDisciplineCodeModalTitle').html('New CODE');
		$('#mdt_id').html('0');
		$('#mdt_particular').val('');
		$('#mdt_status').val('active');
		$('#idNewDisciplineCodeModal').modal('show');
	   		
   	});


   	$('#idDisciplineCodelist').on('click','a',function(){

   		var depInfo 		= $(this).attr('id').split('*+*+*');
   		var mdt_Key 		= depInfo[0];
   		var mdt_id 			= depInfo[1];
   		var mdt_particular 	= depInfo[2];
   		var mdt_Count 		= depInfo[3];
   		var mdt_status 		= depInfo[4];

   		if(mdt_Key === "edit"){

   			$('#mdt_id').html(mdt_id);
			$('#idNewDisciplineCodeModalTitle').html('CODE : '+mdt_particular);
			$('#mdt_particular').val(mdt_particular);
			$('#mdt_status').val(mdt_status);
			$('#idNewDisciplineCodeModal').modal('show');

   		}else if(mdt_Key === "remove"){

   			if(mdt_Count == 0){

   				$('#idNewDisciplineCodeModalConfirmationRemoveID').html(mdt_id);
				$('#idNewDisciplineCodeModalConfirmationRemoveTitle').html('CODE : '+mdt_particular);
				$('#idNewDisciplineCodeModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewDisciplineCodeModalConfirmationRemoveEvent').on('click', function(){

   		var mdt_id = $('#idNewDisciplineCodeModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_DisciplineCode.php',
			data: 	{ master_key: "idNewDisciplineCodeModalConfirmationRemoveEvent", mdt_id: mdt_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewDisciplineCodeModalConfirmationRemove').modal('hide');
		        idDisciplineCodelist();
			}

		});

   	});




   	$('#idNewDisciplineCodeModalSave').on('click', function(){

   		var mdt_id 		= $('#mdt_id').html();
		var mdt_particular = $('#mdt_particular').val();
		var mdt_status 	= $('#mdt_status').val();

		if(mdt_particular === "" || mdt_status === "" || mdt_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewDisciplineCodeModalConfirmationTitle').html('DisciplineCode : '+mdt_particular);
			$('#idNewDisciplineCodeModalConfirmation').modal('show');

		}

   	});

   	$('#idNewDisciplineCodeModalConfirmationEvent').on('click',function(){

   		var mdt_id 			= $('#mdt_id').html();
		var mdt_particular 	= $('#mdt_particular').val();
		var mdt_status 		= $('#mdt_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_DisciplineCode.php',
			data: 	{ master_key: "idNewDisciplineCodeModalConfirmationEvent", mdt_id:mdt_id, 
					mdt_particular:mdt_particular, mdt_status:mdt_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewDisciplineCodeModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDisciplineCodeModal').modal('hide');
					idDisciplineCodelist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDisciplineCodeModal').modal('hide');
					idDisciplineCodelist();

	        	}

			}

		});
	   		
   	});


   	

});