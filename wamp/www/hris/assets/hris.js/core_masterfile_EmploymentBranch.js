$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	console.log(ErrorTimer);
     	if(ErrorTimer == 2){
	    	$('#modalerrorhandler').modal('hide');
	    	$('#dataloading').modal('hide');

	    }
   	}


   	idCompanyBranchList();
   	idCompany();
   	branch_baID();

   	function idCompanyBranchList() {
   		
   		var idSearchCompanyBranch = $('#idSearchCompanyBranch').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentBranch.php',
			data: 	{ master_key: "idCompanyBranchList", idSearchCompanyBranch: idSearchCompanyBranch },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idCompanyBranchList').empty();
				$('#idCompanyBranchList').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	function idCompany(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfile_EmploymentBranch.php',
	        data:{ 	master_key:"idCompany", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idCompany').empty();
                $('#idCompany').append(data);
	        }
	    });

	}

	function branch_baID(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfile_EmploymentBranch.php',
	        data:{ 	master_key:"branch_baID", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#branch_baID').empty();
                $('#branch_baID').append(data);
	        }
	    });

	}

   	$('#idSearchCompanyBranch').on('input',function(){

		idCompanyBranchList();

	});

	
	$('#idNewCompanyBranchButton').on('click', function(){

   		$('#branch_id').html('0');
		$('#idNewCompanyBranchModalTitle').html('New Branch');
		$('#branch_name').val('');
		$('#branch_status').val('active');
		// $('#branch_baID').val('Select Your Branch Area');
		// $('#idCompany').val('Select Your Company');
		$('#idNewCompanyBranchModal').modal('show');
	   		
   	});


   	$('#idCompanyBranchList').on('click','a',function(){

   		var companyInfo 	= $(this).attr('id').split('*+*+*');
   		var compKey 		= companyInfo[0];
   		var branch_id 		= companyInfo[1];
   		var compName 		= companyInfo[2];
   		var branchStatus 	= companyInfo[3];
   		var compCount 		= companyInfo[4];
   		var branchName 		= companyInfo[5];
   		var branchArea 		= companyInfo[6];
   		var branch_address 	= companyInfo[7];
   		var branch_category = companyInfo[8];

   		if(compKey === "edit"){

   			$('#branch_id').html(branch_id);
			$('#idNewCompanyBranchModalTitle').html('Branch : '+branchName);
			$('#idCompany').val(compName);
			$('#branch_baID').val(branchArea);
			$('#branch_name').val(branchName);
			$('#branch_status').val(branchStatus);
			$('#branch_address').val(branch_address);
			$('#branch_category').val(branch_category);
			$('#idNewCompanyBranchModal').modal('show');

   		}else if(compKey === "remove"){

   			if(compCount == 0){

   				$('#idNewCompanyBranchModalConfirmationRemoveID').html(branch_id);
				$('#idNewCompanyBranchModalConfirmationRemoveTitle').html('Branch : '+branchName+', '+branchArea);
				$('#idNewCompanyBranchModalConfirmationRemove').modal('show');

   			}else{

   				$('#modalerrorhandlermessage').html('Data-Relation : not Allowed to Remove!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewCompanyBranchModalConfirmationRemoveEvent').on('click', function(){

   		var branch_id = $('#idNewCompanyBranchModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentBranch.php',
			data: 	{ master_key: "idNewCompanyBranchModalConfirmationRemoveEvent", branch_id: branch_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewCompanyBranchModalConfirmationRemove').modal('hide');
		        idCompanyBranchList();
			}

		});

   	});




   	$('#idNewCompanyBranchModalSave').on('click', function(){

   		var branch_id 		= $('#branch_id').html();
		var idCompany 		= $('#idCompany').children(":selected").attr("id");
		var branch_name 	= $('#branch_name').val();
		var branch_baID 	= $('#branch_baID').children(":selected").attr("id");
		var branch_status 	= $('#branch_status').val();
		var branch_category = $('#branch_category').val();

		if(branch_name === "" 
			|| branch_status === "" || branch_status == null 
				|| branch_baID == 0 || branch_baID == null 
					|| idCompany == 0 || idCompany == null 
						|| branch_category === "" || branch_category == null){

			$('#modalerrorhandlermessage').html('Data-Relation : Empty fields & Null are not Allowed!');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewCompanyBranchModalConfirmationTitle').html('Branch : '+branch_name);
			$('#idNewCompanyBranchModalConfirmation').modal('show');

		}

   	});

   	$('#idNewCompanyBranchModalConfirmationEvent').on('click',function(){

   		var branch_id 		= $('#branch_id').html();
		var idCompany 		= $('#idCompany').children(":selected").attr("id");
		var branch_name 	= $('#branch_name').val();
		var branch_baID 	= $('#branch_baID').children(":selected").attr("id");
		var branch_status 	= $('#branch_status').val();
		var branch_category = $('#branch_category').val();
		var branch_address 	= $('#branch_address').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentBranch.php',
			data: 	{ master_key: "idNewCompanyBranchModalConfirmationEvent", branch_id:branch_id, idCompany:idCompany, 
					branch_name:branch_name, branch_baID:branch_baID, branch_status:branch_status, branch_category:branch_category, 
					branch_address:branch_address, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewCompanyBranchModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewCompanyBranchModal').modal('hide');
					idCompanyBranchList();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : Duplicate not Allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewCompanyBranchModal').modal('hide');
					idCompanyBranchList();

	        	}

			}

		});
	   		
   	});














   	

});