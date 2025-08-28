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

   	$('#dataloading').modal('show');
   	$('#datadatadataloadingTitle').html('Please Wait!');
   	selectlistofmasterfilecompanyonlyfirstresult();
   	selectlistofmasterfilecompanyonly();
   	selectlistofmasterfiledivision();

   	function selectlistofmasterfilecompanyonly(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilecompanyonly", },
	        success: function(data) {
	        	$('#selectlistofmasterfilecompanyonly').empty();
                $('#selectlistofmasterfilecompanyonly').append(data);
	        }
	    });

	}

	function selectlistofmasterfilecompanyonlyfirstresult(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilecompanyonlyfirstresult", },
	        success: function(data) {
	        	$('#comp_id').html(data);
	        	showlistofmasterfiledivision();
	        }
	    });

	}

	$('#selectlistofmasterfilecompanyonly').change(function(){

		var comp_id = $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		$('#comp_id').html(comp_id);
		showlistofmasterfiledivision();

	});

	function selectlistofmasterfiledivision(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfiledivisiononly", },
	        success: function(data) {
	        	$('#selectlistofmasterfiledivision').empty();
                $('#selectlistofmasterfiledivision').append(data);
	        }
	    });

	}

	function showlistofmasterfiledivision() {
   		
   		var searchdivision 	= $('#searchdivision').val();
   		var comp_id			= $('#comp_id').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_division.php',
			data: 	{ master_key: "showlistofmasterfiledivision", searchdivision: searchdivision, comp_id:comp_id },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#showlistofmasterfiledivision').empty();
				$('#showlistofmasterfiledivision').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#searchdivision').on('input',function(){

		showlistofmasterfiledivision();

	});


   	$('#btnNewDivision').on('click', function(){

   		selectlistofmasterfiledivision();
		$('#modallistofmasterfiledivisionTitle').html('New Division');
		$('#ediv_id').html('0');
		$('#ediv_status').val('active');
		document.getElementById("selectlistofmasterfiledivision").disabled = false;
		$('#modallistofmasterfiledivision').modal('show');

   	});


   	$('#showlistofmasterfiledivision').on('click','a',function(){

   		var divisioninfo 	= $(this).attr('id').split('*+*+*');
   		var mdiv_Key 		= divisioninfo[0];
   		var ediv_id 		= divisioninfo[1];
   		var mdiv_particular = divisioninfo[2];
   		var mdiv_counter 	= divisioninfo[3];
   		var ediv_status 	= divisioninfo[4];

   		if(mdiv_Key === "edit"){

   			$('#ediv_id').html(ediv_id);
			$('#modallistofmasterfiledivisionTitle').html('Division : '+mdiv_particular);
			$('#selectlistofmasterfiledivision').val(mdiv_particular);
			$('#ediv_status').val(ediv_status);
			document.getElementById("selectlistofmasterfiledivision").disabled = true;
			$('#modallistofmasterfiledivision').modal('show');

   		}else if(mdiv_Key === "remove"){

   			if(mdiv_counter == 0){

   				$('#modallistofmasterfiledivisionConfirmationRemoveID').html(ediv_id);
				$('#modallistofmasterfiledivisionConfirmationRemoveTitle').html('Division : '+mdiv_particular);
				$('#modallistofmasterfiledivisionConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not allowed to remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#modallistofmasterfiledivisionSave').on('click', function(){

   		var ediv_id 	= $('#ediv_id').html();
		var comp_id 	= $('#comp_id').html();
		var divisionID 	= $('#selectlistofmasterfiledivision').children(":selected").attr("id");
		var divisionName = $('#selectlistofmasterfiledivision').val();
		var ediv_status = $('#ediv_status').val();

		if(comp_id == 0 || comp_id === null || ediv_status === "" || ediv_status == null || divisionID == null){

			$('#idErrorMessage').html('Data-Relation : empty fields are not allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modallistofmasterfiledivisionConfirmationTitle').html('Division : '+divisionName);
			$('#modallistofmasterfiledivisionConfirmation').modal('show');

		}

   	});

   	$('#modallistofmasterfiledivisionConfirmationEvent').on('click',function(){

   		var ediv_id 	= $('#ediv_id').html();
		var comp_id 	= $('#comp_id').html();
		var divisionID 	= $('#selectlistofmasterfiledivision').children(":selected").attr("id");
		var ediv_status = $('#ediv_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_division.php',
			data: 	{ master_key: "modallistofmasterfiledivisionConfirmationEvent", ediv_id:ediv_id, 
					divisionID:divisionID, ediv_status:ediv_status, comp_id:comp_id },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#modallistofmasterfiledivisionConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#modallistofmasterfiledivision').modal('hide');
					showlistofmasterfiledivision();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modallistofmasterfiledivision').modal('hide');
					showlistofmasterfiledivision();

	        	}

			}

		});
	   		
   	});

   	$('#modallistofmasterfiledivisionConfirmationRemoveEvent').on('click', function(){

   		var ediv_id = $('#modallistofmasterfiledivisionConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_division.php',
			data: 	{ master_key: "modallistofmasterfiledivisionConfirmationRemoveEvent", ediv_id: ediv_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modallistofmasterfiledivisionConfirmationRemove').modal('hide');
		        showlistofmasterfiledivision();
			}

		});

   	});

});