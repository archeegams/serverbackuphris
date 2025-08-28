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
	    	$('#idConfirmationRemove').modal('hide');
	    }
   	}

   	// $('#dataloading').modal('show');

   	getDesignationPosition();
   	epos_compID();
   	epos_profID();

	function getDesignationPosition(){
		
		var idSearchPosition = $('#idSearchPosition').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_designationApproval.php',
	        data:{ 	master_key:"getDesignationPosition", idSearchPosition:idSearchPosition},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#getDesignationPosition').empty();
                $('#getDesignationPosition').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	$('#idSearchPosition').on('input', function() {

		getDesignationPosition();

	});

	$('#getDesignationPosition').on('click','a',function(){

	    var idPositionInfo 	= $(this).attr('id');
	    var idPosition 		= idPositionInfo.split("*+*+*");
	    var idKey 			= idPosition[0];
	    var idPosID 		= idPosition[1];
	    var idPosPArticular = idPosition[2];
	    var idPosType 		= idPosition[3];
	    var idPosCount 		= idPosition[4];
	    var idPosStatus 	= idPosition[5];
	    $('#idDesignationName').html(idPosPArticular+' <a href="#"" class="p-0" '+
	    		'data-bs-toggle="offcanvas" data-bs-target="#idNewDesignation" '+
	    		'aria-controls="idNewDesignation" id="NewEmploymentPosition">'+
	    		'<i class="bi-plus-circle-fill align-baseline text-secondary ms-1"></i></a>');
	    $('#mpos_id').html(idPosID);
	    $('#idDesignationType').html(idPosType);
	    $('#idNewDesignationTitle').html(idPosPArticular);
	    $('#epos_mposID').html(idPosID);
	    $('#tmpos_status').html(idPosStatus);
	    idEmploymentDesignation();
	    // var x = document.getElementById("getApprovalPositionDiv");
	    // x.style.display = "none";
	   
	});


	$('#idDesignationName').on('click', function(){

		$('#epos_id').html('0');
		$('#epos_headmposID').html('0');
		$('#epos_deputymposID').html('0');
		$('#idSearchApprovalPosition').val('');
		$('#idSearchDeputyPosition').val('');
		document.getElementById("epos_compID").disabled = false;
	   
	});

	$('#idNewDesignationSave').on('click', function(){

		var epos_id 				= $('#epos_id').html();
		var epos_mposID 			= $('#epos_mposID').html();
		var idNewDesignationTitle 	= $('#idNewDesignationTitle').html();
		var epos_headmposID 		= $('#epos_headmposID').html();
		var epos_deputymposID 		= $('#epos_deputymposID').html();
		var idSearchApprovalPosition = $('#idSearchApprovalPosition').val();
		var idSearchDeputyPosition 	= $('#idSearchDeputyPosition').val();
		var epos_status 			= $('#epos_status').val();
		var epos_compID 			= $('#epos_compID').children(":selected").attr("id");
		var epos_profID 			= $('#epos_profID').children(":selected").attr("id");

		if(epos_profID === null || epos_profID == 0 
				|| epos_compID === null || epos_compID == 0 
					|| epos_headmposID == 0 
						|| epos_status === null){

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

			$('#idNewDesignationSaveConfirmationName').html(idNewDesignationTitle);
			$('#idNewDesignationSaveConfirmation').modal('show');

		}
	});

	$('#idNewDesignationSaveConfirmationEvent').on('click', function(){

		var epos_id 				= $('#epos_id').html();
		var epos_mposID 			= $('#epos_mposID').html();
		var idNewDesignationTitle 	= $('#idNewDesignationTitle').html();
		var epos_headmposID 		= $('#epos_headmposID').html();
		var epos_deputymposID 		= $('#epos_deputymposID').html();
		var idSearchApprovalPosition = $('#idSearchApprovalPosition').val();
		var idSearchDeputyPosition 	= $('#idSearchDeputyPosition').val();
		var epos_status 			= $('#epos_status').val();
		var epos_compID 			= $('#epos_compID').children(":selected").attr("id");
		var epos_profID 			= $('#epos_profID').children(":selected").attr("id");

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_designationApproval.php',
	        data:{ 	master_key:"idNewDesignationSaveConfirmationEvent", epos_id:epos_id, 
	        		epos_mposID:epos_mposID, epos_headmposID:epos_headmposID, 
	        		epos_deputymposID:epos_deputymposID, epos_compID:epos_compID, 
	        		epos_profID:epos_profID, epos_status:epos_status },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idNewDesignationSaveConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('[data-bs-dismiss="offcanvas"]').click();
					idEmploymentDesignation();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('[data-bs-dismiss="offcanvas"]').click();
					idEmploymentDesignation();

	        	}
	        }
	    });

	});


	function idEmploymentDesignation(){
		var idPosID = $('#mpos_id').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_designationApproval.php',
	        data:{ 	master_key:"idEmploymentDesignation", idPosID:idPosID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idEmploymentDesignation').empty();
                $('#idEmploymentDesignation').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	$('#idEmploymentDesignation').on('click','a',function(){

	    var idPositionInfo 	= $(this).attr('id');
	    var idPosition 		= idPositionInfo.split("*+*+*");
	    var idKey 			= idPosition[0];
	    var idPosID 		= idPosition[1];
	    // var idPosPArticular = idPosition[2];
	    // var idPosType 		= idPosition[3];
	    // var idPosCount 		= idPosition[4];

	    if(idKey === "edit"){

	    	$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_designationApproval.php',
		        data:{ 	master_key:"idEmploymentDesignationEdit", idPosID:idPosID },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	var idPositionInfo 	= data.split("*+*+*");
		        	$('#epos_id').html(idPositionInfo[0]);
					$('#epos_mposID').html(idPositionInfo[1]);
					$('#idNewDesignationTitle').html(idPositionInfo[2]);
					$('#epos_compID').val(idPositionInfo[3]);
					$('#epos_profID').val(idPositionInfo[4]);
					$('#epos_status').val(idPositionInfo[5]);
					$('#epos_headmposID').html(idPositionInfo[6]);
					$('#idSearchApprovalPosition').val(idPositionInfo[7]);
					$('#epos_deputymposID').html(idPositionInfo[8]);
					$('#idSearchDeputyPosition').val(idPositionInfo[9]);
					document.getElementById("epos_compID").disabled = true;
		        }
		    });

	    }else if(idKey === "remove"){



	    }
	   
	});

	


	function epos_compID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_designationApproval.php',
	        data:{ 	master_key:"epos_compID", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#epos_compID').empty();
                $('#epos_compID').append(data);
	        }
	    });

	}

	function epos_profID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_designationApproval.php',
	        data:{ 	master_key:"epos_profID", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#epos_profID').empty();
                $('#epos_profID').append(data);
                $('#mpos_profID').empty();
                $('#mpos_profID').append(data);
                
	        }
	    });

	}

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
		        url: 	'../assets/hris.php/core_employment_designationApproval.php',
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
		        url: 	'../assets/hris.php/core_employment_designationApproval.php',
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