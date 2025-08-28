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
   	selectlistofmasterfileprofiling();
   	selectlistofmasterfilepositiontype();

   	function selectlistofmasterfileprofiling(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfileprofiling", },
	        success: function(data) {
	        	$('#selectlistofmasterfileprofiling').empty();
                $('#selectlistofmasterfileprofiling').append(data);
                
	        }
	    });

	}

	function selectlistofmasterfilepositiontype(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilepositiontype", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#selectlistofmasterfilepositiontype').empty();
                $('#selectlistofmasterfilepositiontype').append(data);
                
	        }
	    });

	}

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
	        	showlistofmasterfiledesignation();
	        	selectlistofmasterfiledepartmentwithcompany();
	        }
	    });

	}


	$('#selectlistofmasterfilecompanyonly').change(function(){

		$('#dataloading').modal('show');
   		$('#datadataloadingTitle').html('Please Wait!');
		var comp_id = $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");
		$('#comp_id').html(comp_id);
		showlistofmasterfiledesignation();
		selectlistofmasterfiledepartmentwithcompany();

	});


	function showlistofmasterfiledesignation() {
   		
   		var comp_id				= $('#comp_id').html();
   		var searchdesignation 	= $('#searchdesignation').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_designation.php',
			data: 	{ master_key: "showlistofmasterfiledesignation", searchdesignation: searchdesignation, comp_id:comp_id },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#showlistofmasterfiledesignation').empty();
				$('#showlistofmasterfiledesignation').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#searchdesignation').on('input',function(){

		showlistofmasterfiledesignation();

	});


   	function selectlistofmasterfiledepartmentwithcompany(){

   		var comp_id	= $('#comp_id').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfiledepartmentwithcompany", comp_id:comp_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#selectlistofmasterfiledepartmentwithcompany').empty();
                $('#selectlistofmasterfiledepartmentwithcompany').append(data);
	        }
	    });

	}





















	
   	

	
	$('#newbtnDesignation').on('click', function(){

		var selectlistofmasterfilecompanyonly	= $('#selectlistofmasterfilecompanyonly').children(":selected").attr("id");

		if(selectlistofmasterfilecompanyonly == 0){

			$('#idErrorMessage').html('Data-Relation : Please select Company!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modallistofmasterfiledesignationTitle').html('New Designation');
			$('#epos_id').html('0');
			$('#epos_status').val('active');
			$('#epos_mposID').html('0');
			$('#searchmaindesignation').val('');
			$('#epos_headmposID').html('0');
			$('#immediatedesignation').val('');
			$('#epos_deputymposID').html('0');
			$('#directgeneraldesignation').val('');
			document.getElementById("searchmaindesignation").disabled = false;
			$('#modallistofmasterfiledesignation').modal('show');
		}
			
	   		
   	});


   	$('#showlistofmasterfiledesignation').on('click','a',function(){

   		var empPosition 	= $(this).attr('id').split('*+*+*');
   		var epos_Key 		= empPosition[0];
   		var epos_id 		= empPosition[1];
   		var epos_eposName 	= empPosition[2];
   		var epos_Count 		= empPosition[3];
   		var epos_status 	= empPosition[4];

   		if(epos_Key === "edit"){

			$('#modallistofmasterfiledesignationTitle').html('Designation : '+epos_eposName);
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_employment_designation.php',
		        data:{ 	master_key:"showlistofmasterfiledesignationEdit", epos_id:epos_id },
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
		        	var idPositionInfo 	= data.split("*+*+*");
		        	$('#epos_id').html(idPositionInfo[0]);
					$('#epos_mposID').html(idPositionInfo[1]);
					$('#searchmaindesignation').val(idPositionInfo[2]);
					$('#selectlistofmasterfilecompanyonly').val(idPositionInfo[3]);
					$('#selectlistofmasterfileprofiling').val(idPositionInfo[4]);
					$('#epos_status').val(idPositionInfo[5]);
					$('#epos_headmposID').html(idPositionInfo[6]);
					$('#immediatedesignation').val(idPositionInfo[7]);
					$('#epos_deputymposID').html(idPositionInfo[8]);
					$('#directgeneraldesignation').val(idPositionInfo[9]);
					$('#selectlistofmasterfilepositiontype').val(idPositionInfo[10]);
					$('#epos_confCategory').val(idPositionInfo[11]);
					$('#selectlistofmasterfiledepartmentwithcompany').val(idPositionInfo[12]);
					document.getElementById("searchmaindesignation").disabled = true;
		        }
		    });

			// document.getElementById("epos_eposID").disabled = true;
			$('#modallistofmasterfiledesignation').modal('show');

   		}else if(epos_Key === "remove"){

   			if(epos_Count == 0){

   				$('#modallistofmasterfiledesignationConfirmationRemoveID').html(epos_id);
				$('#modallistofmasterfiledesignationConfirmationRemoveTitle').html('Designation : '+epos_eposName);
				$('#modallistofmasterfiledesignationConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not allowed to remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#modallistofmasterfiledesignationConfirmationRemoveEvent').on('click', function(){

   		var epos_id = $('#modallistofmasterfiledesignationConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_employment_designation.php',
			data: 	{ master_key: "modallistofmasterfiledesignationConfirmationRemoveEvent", epos_id: epos_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modallistofmasterfiledesignationConfirmationRemove').modal('hide');
		        showlistofmasterfiledesignation();
			}

		});

   	});


   	$('#modallistofmasterfiledesignationSave').on('click', function(){

		var epos_id 			= $('#epos_id').html();
		var comp_id 			= $('#comp_id').html();
		var epos_mposID 		= $('#epos_mposID').html();
		var profilingID 		= $('#selectlistofmasterfileprofiling').children(":selected").attr("id");
		var postypeID 			= $('#selectlistofmasterfilepositiontype').children(":selected").attr("id");
		var departmentID 		= $('#selectlistofmasterfiledepartmentwithcompany').children(":selected").attr("id");
		var epos_status 		= $('#epos_status').val();
		var epos_headmposID 	= $('#epos_headmposID').html();
		var epos_deputymposID 	= $('#epos_deputymposID').html();
		var epos_confCategory 	= $('#epos_confCategory').val();
		var epos_mposName 		= $('#searchmaindesignation').val();

		if(epos_mposID == 0 || epos_headmposID == 0 || postypeID == 0 
			|| postypeID == null || profilingID === null || profilingID == 0 
				|| comp_id === null || comp_id == 0 || epos_status === null 
					|| epos_confCategory == 0 || epos_confCategory === null 
						|| departmentID == 0 || departmentID == null){

			$('#idErrorMessage').html("Error : Please complete the Details!");
   			$('#idErrorModal').modal('show');
   			ErrorTimer = 0;

   		}else if(epos_mposID == epos_headmposID 
   					|| epos_mposID == epos_deputymposID 
   						|| epos_headmposID == epos_deputymposID){

			$('#idErrorMessage').html("Data-Relation : designation must not the same!");
   			$('#idErrorModal').modal('show');
   			ErrorTimer = 0;

		}else{

			$('#modallistofmasterfiledesignationConfirmationName').html(epos_mposName);
			$('#modallistofmasterfiledesignationConfirmation').modal('show');

		}
	});

	$('#modallistofmasterfiledesignationConfirmationEvent').on('click', function(){

		var epos_id 			= $('#epos_id').html();
		var comp_id 			= $('#comp_id').html();
		var epos_mposID 		= $('#epos_mposID').html();
		var profilingID 		= $('#selectlistofmasterfileprofiling').children(":selected").attr("id");
		var postypeID 			= $('#selectlistofmasterfilepositiontype').children(":selected").attr("id");
		var departmentID 		= $('#selectlistofmasterfiledepartmentwithcompany').children(":selected").attr("id");
		var epos_status 		= $('#epos_status').val();
		var epos_headmposID 	= $('#epos_headmposID').html();
		var epos_deputymposID 	= $('#epos_deputymposID').html();
		var epos_confCategory 	= $('#epos_confCategory').val();

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employment_designation.php',
	        data:{ 	master_key:"modallistofmasterfiledesignationConfirmationEvent", epos_id:epos_id, comp_id:comp_id, 
	        		departmentID:departmentID, epos_mposID:epos_mposID, profilingID:profilingID, postypeID:postypeID, epos_status:epos_status, 
	        		epos_headmposID:epos_headmposID, epos_deputymposID:epos_deputymposID, epos_confCategory:epos_confCategory},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modallistofmasterfiledesignationConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#modallistofmasterfiledesignation').modal('hide');
					showlistofmasterfiledesignation();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : duplicate not allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modallistofmasterfiledesignation').modal('hide');
					showlistofmasterfiledesignation();

	        	}
	        }
	    });

	});




   	


	function showlistofmainmasterfiledesignation(){
		
		var searchmaindesignation = $('#searchmaindesignation').val();
		var x = document.getElementById("showlistofmainmasterfiledesignationDiv");

		if(searchmaindesignation === ""){

			$('#showlistofmainmasterfiledesignation').empty();
			x.style.display = "none";
			$('#epos_mposID').html('0');

		}else{

			$('#epos_mposID').html('0');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"showlistofmainmasterfiledesignation", searchmaindesignation:searchmaindesignation },
		        success: function(data) {
					if(data == 0){
						$('#showlistofmainmasterfiledesignation').empty();
						x.style.display = "none";
						$('#epos_mposID').html('0');
					}else{
						x.style.display = "block";
						$('#showlistofmainmasterfiledesignation').empty();
	                	$('#showlistofmainmasterfiledesignation').append(data);
					}
		        	
		        }
		    });

		}
			
	}

	$('#searchmaindesignation').on('input', function() {

		showlistofmainmasterfiledesignation();

	});

	$('#showlistofmainmasterfiledesignation').on('click','a',function(){

	    var idPositionInfo 	= $(this).attr('id');
	    var idPosition 		= idPositionInfo.split("*+*+*");
	    var idKey 			= idPosition[0];
	    var idEmpID 		= idPosition[1];
	    var idEmpName 		= idPosition[2];
	    $('#searchmaindesignation').val(idEmpName);
	    $('#epos_mposID').html(idEmpID);
	    var x = document.getElementById("showlistofmainmasterfiledesignationDiv");
	    x.style.display = "none";
	   
	});






	function showimmediatedesignation(){
		
		var comp_id					= $('#comp_id').html();
		var immediatedesignation 	= $('#immediatedesignation').val();
		var x = document.getElementById("showimmediatedesignationDiv");

		if(immediatedesignation === ""){

			$('#showimmediatedesignation').empty();
			x.style.display = "none";
			$('#epos_headmposID').html('0');

		}else{

			$('#epos_headmposID').html('0');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"showimmediatedesignation", immediatedesignation:immediatedesignation, comp_id:comp_id },
		        success: function(data) {
					if(data == 0){
						$('#showimmediatedesignation').empty();
						x.style.display = "none";
						$('#epos_headmposID').html('0');
					}else{
						x.style.display = "block";
						$('#showimmediatedesignation').empty();
	                	$('#showimmediatedesignation').append(data);
					}
		        	
		        }
		    });

		}
			
	}

	$('#immediatedesignation').on('input', function() {

		showimmediatedesignation();

	});

	$('#showimmediatedesignation').on('click','a',function(){

	    var idPositionInfo 	= $(this).attr('id');
	    var idPosition 		= idPositionInfo.split("*+*+*");
	    var idKey 			= idPosition[0];
	    var idEmpID 		= idPosition[1];
	    var idEmpName 		= idPosition[2];
	    $('#immediatedesignation').val(idEmpName);
	    $('#epos_headmposID').html(idEmpID);
	    var x = document.getElementById("showimmediatedesignationDiv");
	    x.style.display = "none";
	   
	});

	function directgeneraldesignation(){
		
		var comp_id					= $('#comp_id').html();
		var directgeneraldesignation = $('#directgeneraldesignation').val();
		var x = document.getElementById("showdirectgeneraldesignationDiv");

		if(directgeneraldesignation === ""){

			$('#showdirectgeneraldesignation').empty();
			x.style.display = "none";
			$('#epos_deputymposID').html('0');

		}else{

			$('#epos_deputymposID').html('0');
			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"directgeneraldesignation", directgeneraldesignation:directgeneraldesignation, comp_id:comp_id },
		        success: function(data) {
					if(data == 0){
						$('#showdirectgeneraldesignation').empty();
						x.style.display = "none";
						$('#epos_deputymposID').html('0');
					}else{
						x.style.display = "block";
						$('#showdirectgeneraldesignation').empty();
	                	$('#showdirectgeneraldesignation').append(data);
					}
		        	
		        }
		    });

		}
			
	}

	$('#directgeneraldesignation').on('input', function() {

		directgeneraldesignation();

	});

	$('#showdirectgeneraldesignation').on('click','a',function(){

	    var idPositionInfo 	= $(this).attr('id');
	    var idPosition 		= idPositionInfo.split("*+*+*");
	    var idKey 			= idPosition[0];
	    var idEmpID 		= idPosition[1];
	    var idEmpName 		= idPosition[2];
	    $('#directgeneraldesignation').val(idEmpName);
	    $('#epos_deputymposID').html(idEmpID);
	    var x = document.getElementById("showdirectgeneraldesignationDiv");
	    x.style.display = "none";
	   
	});


   	

});