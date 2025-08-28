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

   	selectlistofmasterfilecompanyonlyfirstresult();
   	selectlistofmasterfilecompanyonly();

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

		$('#dataloading').modal('show');
   		$('#datadataloadingTitle').html('Please Wait!');
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilecompanyonlyfirstresult", },
	        success: function(data) {
	        	$('#comp_id').html(data);
	        	showlistofmasterfiledepartment();
	        }
	    });

	}

	$('#selectlistofmasterfilecompanyonly').change(function(){

		$('#dataloading').modal('show');
   		$('#datadataloadingTitle').html('Please Wait!');
		var comp_id = $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		$('#comp_id').html(comp_id);
		selectlistofmasterfiledivision();
		selectlistofmasterfiledepartmentonly();
		showlistofmasterfiledepartment();

	});

	function selectlistofmasterfiledivision(){

		var comp_id 	= $('#comp_id').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfiledivision", comp_id:comp_id },
	        success: function(data) {
	        	$('#selectlistofmasterfiledivision').empty();
                $('#selectlistofmasterfiledivision').append(data);
	        }
	    });

	}

	function selectlistofmasterfiledepartmentonly(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfiledepartmentonly",},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#selectlistofmasterfiledepartmentonly').empty();
                $('#selectlistofmasterfiledepartmentonly').append(data);
                // showlistofmasterfileemployee();
	        }
	    });

	}

	$('#idNewDepartmentButton').on('click', function(){

		// var selectlistofmasterfilecompanyonly	= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		selectlistofmasterfiledivision();
		selectlistofmasterfiledepartmentonly();
		$('#modalmasterfiledepartmentTitle').html('New Department');
		$('#edep_id').html('0');
		$('#selectlistofmasterfiledepartmentonly').val('Select Your Department');
		$('#edep_status').val('active');
		document.getElementById("selectlistofmasterfiledepartmentonly").disabled = false;
		$('#modalmasterfiledepartment').modal('show');
			
	   		
   	});

	$('#searchdepartment').on('input',function(){

		showlistofmasterfiledepartment();

	});

	function showlistofmasterfiledepartment(){
   		
   		var comp_id 			= $('#comp_id').html();
   		var searchdepartment 	= $('#searchdepartment').val();
   		selectlistofmasterfiledivision();
		selectlistofmasterfiledepartmentonly();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_department.php',
			data: 	{ master_key: "showlistofmasterfiledepartment", searchdepartment: searchdepartment, comp_id:comp_id },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#showlistofmasterfiledepartment').empty();
				$('#showlistofmasterfiledepartment').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}


   	$('#showlistofmasterfiledepartment').on('click','a',function(){

   		var departmentinfo 	= $(this).attr('id').split('*+*+*');
   		var departmentKey 	= departmentinfo[0];
   		var edep_id 		= departmentinfo[1];
   		var departmentName 	= departmentinfo[2];
   		var divisionName 	= departmentinfo[3];
   		var departcounter 	= departmentinfo[4];
   		var departstatus 	= departmentinfo[5];

   		if(departmentKey === "edit"){

   			$('#edep_id').html(edep_id);
			$('#modalmasterfiledepartmentTitle').html('Department : '+departmentName);
			$('#selectlistofmasterfiledepartmentonly').val(departmentName);
			$('#selectlistofmasterfiledivision').val(divisionName);
			$('#edep_status').val(departstatus);
			document.getElementById("selectlistofmasterfiledepartmentonly").disabled = true;
			$('#modalmasterfiledepartment').modal('show');

   		}else if(departmentKey === "remove"){

   			if(departcounter == 0){

   				$('#modalmasterfiledepartmentConfirmationRemoveID').html(edep_id);
				$('#modalmasterfiledepartmentConfirmationRemoveTitle').html('Department : '+departmentName);
				$('#modalmasterfiledepartmentConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not allowed to remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});


   	$('#modalmasterfiledepartmentSave').on('click', function(){

   		var edep_id 		= $('#edep_id').html();
		var companyID 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var departmentID 	= $('#selectlistofmasterfiledepartmentonly').children(":selected").attr("id");
		var divisionID 		= $('#selectlistofmasterfiledivision').children(":selected").attr("id");
		var edep_status 	= $('#edep_status').val();
		var departmentName 	= $('#selectlistofmasterfiledepartmentonly').val();

		if(companyID == null || companyID == 0 || departmentID == null || departmentID == 0 || divisionID == null 
			|| divisionID == 0 || edep_status === "" || edep_status == null){

			$('#idErrorMessage').html('Data-Relation : empth fields are not allowed');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalmasterfiledepartmentConfirmationTitle').html('Department : '+departmentName);
			$('#modalmasterfiledepartmentConfirmation').modal('show');

		}

   	});

   	$('#modalmasterfiledepartmentConfirmationEvent').on('click',function(){

   		var edep_id 		= $('#edep_id').html();
		var companyID 		= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		var departmentID 	= $('#selectlistofmasterfiledepartmentonly').children(":selected").attr("id");
		var divisionID 		= $('#selectlistofmasterfiledivision').children(":selected").attr("id");
		var edep_status 	= $('#edep_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_department.php',
			data: 	{ master_key: "modalmasterfiledepartmentConfirmationEvent", edep_id:edep_id, companyID:companyID, departmentID:departmentID, 
					divisionID:divisionID, edep_status:edep_status, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#modalmasterfiledepartmentConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#modalmasterfiledepartment').modal('hide');
					showlistofmasterfiledepartment();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : duplicate not allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modalmasterfiledepartment').modal('hide');
					showlistofmasterfiledepartment();

	        	}

			}

		});
	   		
   	});

   	$('#modalmasterfiledepartmentConfirmationRemoveEvent').on('click', function(){
   		var edep_id = $('#modalmasterfiledepartmentConfirmationRemoveID').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_department.php',
			data: 	{ master_key: "modalmasterfiledepartmentConfirmationRemoveEvent", edep_id: edep_id },
			success: function(data){
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalmasterfiledepartmentConfirmationRemove').modal('hide');
		        showlistofmasterfiledepartment();
			}

		});
   	});




   	

   	

});