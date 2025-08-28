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


   	idCompanyInformation();

   	function idCompanyInformation() {
   		
   		var idSearchCompany = $('#idSearchCompany').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_companyInformation.php',
			data: 	{ master_key: "idCompanyInformation" },
			success: function(data){
				// alert(data);
				// console.log(data);
				var compInfo = data.split('*+*+*');
		   		$('#mc_id').html(compInfo[0]);
		   		$('#companyName').html(compInfo[1]);
		   		$('#brancName').html(compInfo[2]);
		   		$('#mc_database').html(compInfo[3]);
		   		$('#companyName').html(compInfo[1]);
		   		$('#brancName').html(compInfo[2]);
		   		$('#mc_database').html(compInfo[3]);
				// $('#idCompanyInformation').empty();
				// $('#idCompanyInformation').append(data);
				// $('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}


   	// $('#edit').on('click', function(){

	// 	$('#idNewCompanyModalTitle').html('Company ALteration');
	// 	var mc_id = $('#mc_id').html();
	// 	$('#idNewCompanyModal').modal('show');
	   		
   	// });


























   	$('#idSearchCompany').on('input',function(){

		idCompanyInformation();

	});

	
	


   	$('#idCompanyInformation').on('click','a',function(){

   		var depInfo 			= $(this).attr('id').split('*+*+*');
   		var mdep_Key 			= depInfo[0];
   		var mgov_id 			= depInfo[1];
   		var mgov_particular 	= depInfo[2];
   		var mdep_Count 			= depInfo[3];
   		var mgov_status 		= depInfo[4];

   		if(mdep_Key === "edit"){

   			$('#mgov_id').html(mgov_id);
			$('#idNewCompanyModalTitle').html('Company : '+mgov_particular);
			$('#mgov_particular').val(mgov_particular);
			$('#mgov_status').val(mgov_status);
			$('#idNewCompanyModal').modal('show');

   		}else if(mdep_Key === "remove"){

   			if(mdep_Count == 0){

   				$('#idNewCompanyModalConfirmationRemoveID').html(mgov_id);
				$('#idNewCompanyModalConfirmationRemoveTitle').html('Company : '+mgov_particular);
				$('#idNewCompanyModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewCompanyModalConfirmationRemoveEvent').on('click', function(){

   		var mgov_id = $('#idNewCompanyModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_companyInformation.php',
			data: 	{ master_key: "idNewCompanyModalConfirmationRemoveEvent", mgov_id: mgov_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewCompanyModalConfirmationRemove').modal('hide');
		        idCompanyInformation();
			}

		});

   	});




   	$('#idNewCompanyModalSave').on('click', function(){

   		var mgov_id 		= $('#mgov_id').html();
		var mgov_particular = $('#mgov_particular').val();
		var mgov_status 	= $('#mgov_status').val();

		if(mgov_particular === "" || mgov_status === "" || mgov_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewCompanyModalConfirmationTitle').html('Company : '+mgov_particular);
			$('#idNewCompanyModalConfirmation').modal('show');

		}

   	});

   	$('#idNewCompanyModalConfirmationEvent').on('click',function(){

   		var mgov_id 		= $('#mgov_id').html();
		var mgov_particular = $('#mgov_particular').val();
		var mgov_status 	= $('#mgov_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_companyInformation.php',
			data: 	{ master_key: "idNewCompanyModalConfirmationEvent", mgov_id:mgov_id, 
					mgov_particular:mgov_particular, mgov_status:mgov_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewCompanyModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewCompanyModal').modal('hide');
					idCompanyInformation();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewCompanyModal').modal('hide');
					idCompanyInformation();

	        	}

			}

		});
	   		
   	});


   	

});