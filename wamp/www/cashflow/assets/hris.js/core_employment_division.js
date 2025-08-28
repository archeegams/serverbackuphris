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


   	ediv_compID();
   	ediv_mdivID();
   	idDeparmentlist();

   	function ediv_compID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idCompany", },
	        success: function(data) {
	        	$('#ediv_compID').empty();
                $('#ediv_compID').append(data);
	        }
	    });

	}

	$('#ediv_compID').on('change',function(){

		idDeparmentlist();

	});

	function ediv_mdivID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idDivision", },
	        success: function(data) {
	        	$('#ediv_mdivID').empty();
                $('#ediv_mdivID').append(data);
	        }
	    });

	}

   	function idDeparmentlist() {
   		
   		var idSearchDivision 	= $('#idSearchDivision').val();
   		var ediv_compID			= $('#ediv_compID').children(":selected").attr("id");

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_division.php',
			data: 	{ master_key: "idDeparmentlist", idSearchDivision: idSearchDivision, ediv_compID:ediv_compID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idDeparmentlist').empty();
				$('#idDeparmentlist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchDivision').on('input',function(){

		idDeparmentlist();

	});

	
	$('#idNewDivisionButton').on('click', function(){

		var ediv_compID	= $('#ediv_compID').children(":selected").attr("id");
		if(ediv_compID == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Company!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewDivisionModalTitle').html('New Division');
			$('#ediv_id').html('0');
			$('#ediv_mdivID').val('Select Your Division');
			$('#ediv_status').val('active');
			document.getElementById("ediv_mdivID").disabled = false;
			$('#idNewDivisionModal').modal('show');

		}
		
	   		
   	});


   	$('#idDeparmentlist').on('click','a',function(){

   		var depInfo 		= $(this).attr('id').split('*+*+*');
   		var mdiv_Key 		= depInfo[0];
   		var ediv_id 		= depInfo[1];
   		var ediv_mdivID 	= depInfo[2];
   		var mdiv_Count 		= depInfo[3];
   		var ediv_status 	= depInfo[4];

   		if(mdiv_Key === "edit"){

   			$('#ediv_id').html(ediv_id);
			$('#idNewDivisionModalTitle').html('Division : '+ediv_mdivID);
			$('#ediv_mdivID').val(ediv_mdivID);
			$('#ediv_status').val(ediv_status);
			document.getElementById("ediv_mdivID").disabled = true;
			$('#idNewDivisionModal').modal('show');

   		}else if(mdiv_Key === "remove"){

   			if(mdiv_Count == 0){

   				$('#idNewDivisionModalConfirmationRemoveID').html(ediv_id);
				$('#idNewDivisionModalConfirmationRemoveTitle').html('Division : '+ediv_mdivID);
				$('#idNewDivisionModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewDivisionModalConfirmationRemoveEvent').on('click', function(){

   		var ediv_id = $('#idNewDivisionModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_division.php',
			data: 	{ master_key: "idNewDivisionModalConfirmationRemoveEvent", ediv_id: ediv_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewDivisionModalConfirmationRemove').modal('hide');
		        idDeparmentlist();
			}

		});

   	});




   	$('#idNewDivisionModalSave').on('click', function(){

   		var ediv_id 		= $('#ediv_id').html();
		var ediv_compID 	= $('#ediv_compID').children(":selected").attr("id");
		var ediv_mdivID 	= $('#ediv_mdivID').children(":selected").attr("id");
		var ediv_mdivIDName = $('#ediv_mdivID').val();
		var ediv_status 	= $('#ediv_status').val();

		if(ediv_mdivID === "" || ediv_status === "" || ediv_status == null || ediv_mdivID == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewDivisionModalConfirmationTitle').html('Division : '+ediv_mdivIDName);
			$('#idNewDivisionModalConfirmation').modal('show');

		}

   	});

   	$('#idNewDivisionModalConfirmationEvent').on('click',function(){

   		var ediv_id 		= $('#ediv_id').html();
		var ediv_compID 	= $('#ediv_compID').children(":selected").attr("id");
		var ediv_mdivID 	= $('#ediv_mdivID').children(":selected").attr("id");
		var ediv_status 	= $('#ediv_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_division.php',
			data: 	{ master_key: "idNewDivisionModalConfirmationEvent", ediv_id:ediv_id, 
					ediv_mdivID:ediv_mdivID, ediv_status:ediv_status, ediv_compID:ediv_compID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewDivisionModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDivisionModal').modal('hide');
					idDeparmentlist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewDivisionModal').modal('hide');
					idDeparmentlist();

	        	}

			}

		});
	   		
   	});


   	

});