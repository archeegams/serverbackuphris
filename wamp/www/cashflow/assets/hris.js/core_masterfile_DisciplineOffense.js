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


   	idDisciplineOffenselist();

   	function idDisciplineOffenselist() {
   		
   		var idSearchDisciplineOffense = $('#idSearchDisciplineOffense').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_DisciplineOffense.php',
			data: 	{ master_key: "idDisciplineOffenselist", idSearchDisciplineOffense: idSearchDisciplineOffense },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idDisciplineOffenselist').empty();
				$('#idDisciplineOffenselist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchDisciplineOffense').on('input',function(){

		idDisciplineOffenselist();

	});

	
	$('#idNewDisciplineOffenseButton').on('click', function(){

		$('#idNewDisciplineOffenseModalTitle').html('New Offense');
		$('#mdo_id').html('0');
		$('#mdo_particular').val('');
		$('#mdo_status').val('active');
		$('#idNewDisciplineOffenseModal').modal('show');
	   		
   	});


   	$('#idDisciplineOffenselist').on('click','a',function(){

   		var depInfo 		= $(this).attr('id').split('*+*+*');
   		var mdo_Key 		= depInfo[0];
   		var mdo_id 			= depInfo[1];
   		var mdo_particular 	= depInfo[2];
   		var mdo_Count 		= depInfo[3];
   		var mdo_status 		= depInfo[4];

   		if(mdo_Key === "edit"){

   			$('#mdo_id').html(mdo_id);
			$('#idNewDisciplineOffenseModalTitle').html('Offense : '+mdo_particular);
			$('#mdo_particular').val(mdo_particular);
			$('#mdo_status').val(mdo_status);
			$('#idNewDisciplineOffenseModal').modal('show');

   		}else if(mdo_Key === "remove"){

   			if(mdo_Count == 0){

   				$('#idNewDisciplineOffenseModalConfirmationRemoveID').html(mdo_id);
				$('#idNewDisciplineOffenseModalConfirmationRemoveTitle').html('Offense : '+mdo_particular);
				$('#idNewDisciplineOffenseModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewDisciplineOffenseModalConfirmationRemoveEvent').on('click', function(){

   		var mdo_id = $('#idNewDisciplineOffenseModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_DisciplineOffense.php',
			data: 	{ master_key: "idNewDisciplineOffenseModalConfirmationRemoveEvent", mdo_id: mdo_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewDisciplineOffenseModalConfirmationRemove').modal('hide');
		        idDisciplineOffenselist();
			}

		});

   	});




   	$('#idNewDisciplineOffenseModalSave').on('click', function(){

   		var mdo_id 		= $('#mdo_id').html();
		var mdo_particular = $('#mdo_particular').val();
		var mdo_status 	= $('#mdo_status').val();

		if(mdo_particular === "" || mdo_status === "" || mdo_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewDisciplineOffenseModalConfirmationTitle').html('DisciplineOffense : '+mdo_particular);
			$('#idNewDisciplineOffenseModalConfirmation').modal('show');

		}

   	});

   	$('#idNewDisciplineOffenseModalConfirmationEvent').on('click',function(){

   		var mdo_id 			= $('#mdo_id').html();
		var mdo_particular 	= $('#mdo_particular').val();
		var mdo_status 		= $('#mdo_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_DisciplineOffense.php',
			data: 	{ master_key: "idNewDisciplineOffenseModalConfirmationEvent", mdo_id:mdo_id, 
					mdo_particular:mdo_particular, mdo_status:mdo_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewDisciplineOffenseModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDisciplineOffenseModal').modal('hide');
					idDisciplineOffenselist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDisciplineOffenseModal').modal('hide');
					idDisciplineOffenselist();

	        	}

			}

		});
	   		
   	});


   	

});