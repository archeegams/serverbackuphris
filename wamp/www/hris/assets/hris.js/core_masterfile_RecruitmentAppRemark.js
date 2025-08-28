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

   	idApplicationRemarklist();

   	function idApplicationRemarklist() {
   		
   		var idSearchApplicationRemark = $('#idSearchApplicationRemark').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_RecruitmentAppRemark.php',
			data: 	{ master_key: "idApplicationRemarklist", idSearchApplicationRemark: idSearchApplicationRemark },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idApplicationRemarklist').empty();
				$('#idApplicationRemarklist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchApplicationRemark').on('input',function(){

		idApplicationRemarklist();

	});

	
	$('#idNewApplicationRemarkButton').on('click', function(){

		$('#idNewApplicationRemarkModalTitle').html('New Remark');
		$('#aremark_id').html('0');
		$('#aremark_particular').val('');
		$('#aremark_status').val('active');
		$('#idNewApplicationRemarkModal').modal('show');
	   		
   	});


   	$('#idApplicationRemarklist').on('click','a',function(){

   		var aremarkInfo 		= $(this).attr('id').split('*+*+*');
   		var aremark_Key 		= aremarkInfo[0];
   		var aremark_id 			= aremarkInfo[1];
   		var aremark_particular 	= aremarkInfo[2];
   		var aremark_Count 		= aremarkInfo[3];
   		var aremark_status 		= aremarkInfo[4];

   		if(aremark_Key === "edit"){

   			$('#aremark_id').html(aremark_id);
			$('#idNewApplicationRemarkModalTitle').html('Remark : '+aremark_particular);
			$('#aremark_particular').val(aremark_particular);
			$('#aremark_status').val(aremark_status);
			$('#idNewApplicationRemarkModal').modal('show');

   		}else if(aremark_Key === "remove"){

   			if(aremark_Count == 0){

   				$('#idNewApplicationRemarkModalConfirmationRemoveID').html(aremark_id);
				$('#idNewApplicationRemarkModalConfirmationRemoveTitle').html('Remark : '+aremark_particular);
				$('#idNewApplicationRemarkModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewApplicationRemarkModalConfirmationRemoveEvent').on('click', function(){

   		var aremark_id = $('#idNewApplicationRemarkModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_RecruitmentAppRemark.php',
			data: 	{ master_key: "idNewApplicationRemarkModalConfirmationRemoveEvent", aremark_id: aremark_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewApplicationRemarkModalConfirmationRemove').modal('hide');
		        idApplicationRemarklist();
			}

		});

   	});




   	$('#idNewApplicationRemarkModalSave').on('click', function(){

   		var aremark_id 		= $('#aremark_id').html();
		var aremark_particular = $('#aremark_particular').val();
		var aremark_status 	= $('#aremark_status').val();

		if(aremark_particular === "" || aremark_status === "" || aremark_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewApplicationRemarkModalConfirmationTitle').html('Remark : '+aremark_particular);
			$('#idNewApplicationRemarkModalConfirmation').modal('show');

		}

   	});

   	$('#idNewApplicationRemarkModalConfirmationEvent').on('click',function(){

   		var aremark_id 			= $('#aremark_id').html();
		var aremark_particular 	= $('#aremark_particular').val();
		var aremark_status 		= $('#aremark_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_RecruitmentAppRemark.php',
			data: 	{ master_key: "idNewApplicationRemarkModalConfirmationEvent", aremark_id:aremark_id, 
					aremark_particular:aremark_particular, aremark_status:aremark_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewApplicationRemarkModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewApplicationRemarkModal').modal('hide');
					idApplicationRemarklist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewApplicationRemarkModal').modal('hide');
					idApplicationRemarklist();

	        	}

			}

		});
	   		
   	});


   	

});