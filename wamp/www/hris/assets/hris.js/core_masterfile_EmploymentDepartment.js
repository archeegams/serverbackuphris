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

   	$('#dataloadingTitle').html("Please Wait");
	$('#dataloading').modal('show');
   	idDeparmentlist();

   	function idDeparmentlist() {
   		
   		var idSearchDepartment = $('#idSearchDepartment').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentDepartment.php',
			data: 	{ master_key: "idDeparmentlist", idSearchDepartment: idSearchDepartment },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idDeparmentlist').empty();
				$('#idDeparmentlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchDepartment').on('input',function(){

		idDeparmentlist();

	});

	
	$('#idNewDepartmentButton').on('click', function(){

		$('#idNewDepartmentModalTitle').html('New Department');
		$('#mdep_id').html('0');
		$('#mdep_particular').val('');
		$('#mdep_status').val('active');
		$('#idNewDepartmentModal').modal('show');
	   		
   	});


   	$('#idDeparmentlist').on('click','a',function(){

   		var depInfo 			= $(this).attr('id').split('*+*+*');
   		var mdep_Key 			= depInfo[0];
   		var mdep_id 			= depInfo[1];
   		var mdep_particular 	= depInfo[2];
   		var mdep_Count 			= depInfo[3];
   		var mdep_status 		= depInfo[4];

   		if(mdep_Key === "edit"){

   			$('#mdep_id').html(mdep_id);
			$('#idNewDepartmentModalTitle').html('Department : '+mdep_particular);
			$('#mdep_particular').val(mdep_particular);
			$('#mdep_status').val(mdep_status);
			$('#idNewDepartmentModal').modal('show');

   		}else if(mdep_Key === "remove"){

   			if(mdep_Count == 0){

   				$('#idNewDepartmentModalConfirmationRemoveID').html(mdep_id);
				$('#idNewDepartmentModalConfirmationRemoveTitle').html('Department : '+mdep_particular);
				$('#idNewDepartmentModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewDepartmentModalConfirmationRemoveEvent').on('click', function(){

   		var mdep_id = $('#idNewDepartmentModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentDepartment.php',
			data: 	{ master_key: "idNewDepartmentModalConfirmationRemoveEvent", mdep_id: mdep_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewDepartmentModalConfirmationRemove').modal('hide');
				ErrorTimer = 0;
		        idDeparmentlist();
			}

		});

   	});




   	$('#idNewDepartmentModalSave').on('click', function(){

   		var mdep_id 		= $('#mdep_id').html();
		var mdep_particular = $('#mdep_particular').val();
		var mdep_status 	= $('#mdep_status').val();

		if(mdep_particular === "" || mdep_status === "" || mdep_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewDepartmentModalConfirmationTitle').html('Department : '+mdep_particular);
			$('#idNewDepartmentModalConfirmation').modal('show');

		}

   	});

   	$('#idNewDepartmentModalConfirmationEvent').on('click',function(){

   		var mdep_id 		= $('#mdep_id').html();
		var mdep_particular = $('#mdep_particular').val();
		var mdep_status 	= $('#mdep_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentDepartment.php',
			data: 	{ master_key: "idNewDepartmentModalConfirmationEvent", mdep_id:mdep_id, 
					mdep_particular:mdep_particular, mdep_status:mdep_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewDepartmentModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDepartmentModal').modal('hide');
					idDeparmentlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDepartmentModal').modal('hide');
					idDeparmentlist();

	        	}

			}

		});
	   		
   	});


   	

});