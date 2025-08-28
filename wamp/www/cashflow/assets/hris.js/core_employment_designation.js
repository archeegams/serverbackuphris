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


   	epos_compID();
   	epos_profID();
   	epos_mpostID();
   	idDesignationlist();

   	function epos_compID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idCompany", },
	        success: function(data) {
	        	$('#epos_compID').empty();
                $('#epos_compID').append(data);
	        }
	    });

	}

	$('#epos_compID').on('change',function(){

		idDesignationlist();

	});
	
   	function idDesignationlist() {
   		
   		var idSearchDesignation = $('#idSearchDesignation').val();
   		var epos_compID			= $('#epos_compID').children(":selected").attr("id");

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_designation.php',
			data: 	{ master_key: "idDesignationlist", idSearchDesignation: idSearchDesignation, epos_compID:epos_compID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idDesignationlist').empty();
				$('#idDesignationlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchDesignation').on('input',function(){

		idDesignationlist();

	});

	
	$('#idNewDesignationButton').on('click', function(){

		var epos_compID	= $('#epos_compID').children(":selected").attr("id");

		if(epos_compID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Company!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewDesignationModalTitle').html('New Designation');
			$('#epos_id').html('0');
			$('#epos_status').val('active');
			$('#epos_mposID').html('0');
			$('#idSearchMainPosition').val('');
			$('#epos_profID').children(":selected").attr("id");
			$('#epos_mpostID').val('SUPPORT GROUP');
			$('#epos_headmposID').html('0');
			$('#idSearchApprovalPosition').val('');
			$('#epos_deputymposID').html('0');
			$('#idSearchDeputyPosition').val('');
			document.getElementById("idSearchMainPosition").disabled = false;
			$('#idNewDesignationModal').modal('show');
		}
			
	   		
   	});


   	$('#idDesignationlist').on('click','a',function(){

   		var empPosition 	= $(this).attr('id').split('*+*+*');
   		var epos_Key 		= empPosition[0];
   		var epos_id 		= empPosition[1];
   		var epos_eposName 	= empPosition[2];
   		var epos_Count 		= empPosition[3];
   		var epos_status 	= empPosition[4];

   		if(epos_Key === "edit"){

			$('#idNewDesignationModalTitle').html('Designation : '+epos_eposName);
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_designation.php',
		        data:{ 	master_key:"idDesignationlistEdit", epos_id:epos_id },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	var idPositionInfo 	= data.split("*+*+*");
		        	$('#epos_id').html(idPositionInfo[0]);
					$('#epos_mposID').html(idPositionInfo[1]);
					$('#idSearchMainPosition').val(idPositionInfo[2]);
					$('#epos_compID').val(idPositionInfo[3]);
					$('#epos_profID').val(idPositionInfo[4]);
					$('#epos_status').val(idPositionInfo[5]);
					$('#epos_headmposID').html(idPositionInfo[6]);
					$('#idSearchApprovalPosition').val(idPositionInfo[7]);
					$('#epos_deputymposID').html(idPositionInfo[8]);
					$('#idSearchDeputyPosition').val(idPositionInfo[9]);
					$('#epos_mpostID').val(idPositionInfo[10]);
					$('#epos_confCategory').val(idPositionInfo[11]);
					document.getElementById("idSearchMainPosition").disabled = true;
		        }
		    });

			// document.getElementById("epos_eposID").disabled = true;
			$('#idNewDesignationModal').modal('show');

   		}else if(epos_Key === "remove"){

   			if(epos_Count == 0){

   				$('#idNewDesignationModalConfirmationRemoveID').html(epos_id);
				$('#idNewDesignationModalConfirmationRemoveTitle').html('Designation : '+epos_eposID);
				$('#idNewDesignationModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewDesignationModalConfirmationRemoveEvent').on('click', function(){

   		var epos_id = $('#idNewDesignationModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_designation.php',
			data: 	{ master_key: "idNewDesignationModalConfirmationRemoveEvent", epos_id: epos_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewDesignationModalConfirmationRemove').modal('hide');
		        idDesignationlist();
			}

		});

   	});


   	$('#idNewDesignationModalSave').on('click', function(){

		var epos_id 			= $('#epos_id').html();
		var epos_compID 		= $('#epos_compID').children(":selected").attr("id");
		var epos_mposID 		= $('#epos_mposID').html();
		var epos_mposName 		= $('#idSearchMainPosition').val();
		var epos_profID 		= $('#epos_profID').children(":selected").attr("id");
		var epos_mpostID 		= $('#epos_mpostID').children(":selected").attr("id");
		var epos_status 		= $('#epos_status').val();
		var epos_headmposID 	= $('#epos_headmposID').html();
		var epos_deputymposID 	= $('#epos_deputymposID').html();
		var epos_confCategory 	= $('#epos_confCategory').val();

		if(epos_mposID == 0 || epos_headmposID == 0 || epos_mpostID == 0 
			|| epos_mpostID == null || epos_profID === null || epos_profID == 0 
				|| epos_compID === null || epos_compID == 0 || epos_status === null 
					|| epos_confCategory == 0 || epos_confCategory === null){

			$('#idErrorMessage').html("Error : Please complete the Details!");
   			$('#idErrorModal').modal('show');
   			ErrorTimer = 0;

   		}else if(epos_mposID == epos_headmposID 
   					|| epos_mposID == epos_deputymposID 
   						|| epos_headmposID == epos_deputymposID){

			$('#idErrorMessage').html("Data-Relation : Designation must not the same!");
   			$('#idErrorModal').modal('show');
   			ErrorTimer = 0;

		}else{

			$('#idNewDesignationModalConfirmationName').html(epos_mposName);
			$('#idNewDesignationModalConfirmation').modal('show');

		}
	});

	$('#idNewDesignationModalConfirmationEvent').on('click', function(){

		var epos_id 			= $('#epos_id').html();
		var epos_compID 		= $('#epos_compID').children(":selected").attr("id");
		var epos_mposID 		= $('#epos_mposID').html();
		var epos_profID 		= $('#epos_profID').children(":selected").attr("id");
		var epos_mpostID 		= $('#epos_mpostID').children(":selected").attr("id");
		var epos_status 		= $('#epos_status').val();
		var epos_headmposID 	= $('#epos_headmposID').html();
		var epos_deputymposID 	= $('#epos_deputymposID').html();
		var epos_confCategory 	= $('#epos_confCategory').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_designation.php',
	        data:{ 	master_key:"idNewDesignationModalConfirmationEvent", epos_id:epos_id, epos_compID:epos_compID, 
	        		epos_mposID:epos_mposID, epos_profID:epos_profID, epos_mpostID:epos_mpostID, epos_status:epos_status, 
	        		epos_headmposID:epos_headmposID, epos_deputymposID:epos_deputymposID, epos_confCategory:epos_confCategory},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idNewDesignationModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDesignationModal').modal('hide');
					idDesignationlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDesignationModal').modal('hide');
					idDesignationlist();

	        	}
	        }
	    });

	});




   	function epos_profID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idProfiling", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#epos_profID').empty();
                $('#epos_profID').append(data);
                
	        }
	    });

	}

	function epos_mpostID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idPositionType", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#epos_mpostID').empty();
                $('#epos_mpostID').append(data);
                
	        }
	    });

	}


	function getMainPosition(){
		
		var idSearchMainPosition = $('#idSearchMainPosition').val();
		var x = document.getElementById("getMainPositionDiv");

		if(idSearchMainPosition === ""){

			$('#getMainPosition').empty();
			x.style.display = "none";
			$('#epos_mposID').html('0');

		}else{

			$('#epos_mposID').html('0');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"getMainPosition", 
		        		idSearchMainPosition:idSearchMainPosition },
		        success: function(data) {
					if(data == 0){
						$('#getMainPosition').empty();
						x.style.display = "none";
						$('#epos_mposID').html('0');
					}else{
						x.style.display = "block";
						$('#getMainPosition').empty();
	                	$('#getMainPosition').append(data);
					}
		        	
		        }
		    });

		}
			
	}

	$('#idSearchMainPosition').on('input', function() {

		getMainPosition();

	});

	$('#getMainPosition').on('click','a',function(){

	    var idPositionInfo 	= $(this).attr('id');
	    var idPosition 		= idPositionInfo.split("*+*+*");
	    var idKey 			= idPosition[0];
	    var idEmpID 		= idPosition[1];
	    var idEmpName 		= idPosition[2];
	    $('#idSearchMainPosition').val(idEmpName);
	    $('#epos_mposID').html(idEmpID);
	    var x = document.getElementById("getMainPositionDiv");
	    x.style.display = "none";
	   
	});






	function getApprovalPosition(){
		
		var idSearchApprovalPosition = $('#idSearchApprovalPosition').val();
		var x = document.getElementById("getApprovalPositionDiv");

		if(idSearchApprovalPosition === ""){

			$('#getApprovalPosition').empty();
			x.style.display = "none";
			$('#epos_headmposID').html('0');

		}else{

			$('#epos_headmposID').html('0');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"getApprovalPosition", 
		        		idSearchApprovalPosition:idSearchApprovalPosition },
		        success: function(data) {
					if(data == 0){
						$('#getApprovalPosition').empty();
						x.style.display = "none";
						$('#epos_headmposID').html('0');
					}else{
						x.style.display = "block";
						$('#getApprovalPosition').empty();
	                	$('#getApprovalPosition').append(data);
					}
		        	
		        }
		    });

		}
			
	}

	$('#idSearchApprovalPosition').on('input', function() {

		getApprovalPosition();

	});

	$('#getApprovalPosition').on('click','a',function(){

	    var idPositionInfo 	= $(this).attr('id');
	    var idPosition 		= idPositionInfo.split("*+*+*");
	    var idKey 			= idPosition[0];
	    var idEmpID 		= idPosition[1];
	    var idEmpName 		= idPosition[2];
	    $('#idSearchApprovalPosition').val(idEmpName);
	    $('#epos_headmposID').html(idEmpID);
	    var x = document.getElementById("getApprovalPositionDiv");
	    x.style.display = "none";
	   
	});

	function getDeputyPosition(){
		
		var idSearchDeputyPosition = $('#idSearchDeputyPosition').val();
		var x = document.getElementById("getDeputyPositionDiv");

		if(idSearchDeputyPosition === ""){

			$('#getDeputyPosition').empty();
			x.style.display = "none";
			$('#epos_deputymposID').html('0');

		}else{

			$('#epos_deputymposID').html('0');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"getDeputyPosition", 
		        		idSearchDeputyPosition:idSearchDeputyPosition },
		        success: function(data) {
					if(data == 0){
						$('#getDeputyPosition').empty();
						x.style.display = "none";
						$('#epos_deputymposID').html('0');
					}else{
						x.style.display = "block";
						$('#getDeputyPosition').empty();
	                	$('#getDeputyPosition').append(data);
					}
		        	
		        }
		    });

		}
			
	}

	$('#idSearchDeputyPosition').on('input', function() {

		getDeputyPosition();

	});

	$('#getDeputyPosition').on('click','a',function(){

	    var idPositionInfo 	= $(this).attr('id');
	    var idPosition 		= idPositionInfo.split("*+*+*");
	    var idKey 			= idPosition[0];
	    var idEmpID 		= idPosition[1];
	    var idEmpName 		= idPosition[2];
	    $('#idSearchDeputyPosition').val(idEmpName);
	    $('#epos_deputymposID').html(idEmpID);
	    var x = document.getElementById("getDeputyPositionDiv");
	    x.style.display = "none";
	   
	});


   	

});