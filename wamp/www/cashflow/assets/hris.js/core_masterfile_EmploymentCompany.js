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


   	idCompanyList();
   	comp_pafEmpID();

   	function idCompanyList() {
   		
   		var idSearchCompany = $('#idSearchCompany').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentCompany.php',
			data: 	{ master_key: "idCompanyList", idSearchCompany: idSearchCompany },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idCompanyList').empty();
				$('#idCompanyList').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}

   	$('#idSearchCompany').on('input',function(){

		idCompanyList();

	});

	
	$('#idNewCompanyButton').on('click', function(){

		comp_pafEmpID();
   		$('#comp_id').html('0');
		$('#idNewCompanyModalTitle').html('New Company');
		$('#comp_name').val('');
		$('#comp_status').val('active');
		$('#idNewCompanyModal').modal('show');
	   		
   	});


   	$('#idCompanyList').on('click','a',function(){

   		var companyInfo = $(this).attr('id').split('*+*+*');
   		var compKey 	= companyInfo[0];
   		var compID 		= companyInfo[1];
   		var compName 	= companyInfo[2];
   		var compStatus 	= companyInfo[3];
   		var compCount 	= companyInfo[4];
   		var compExecute = companyInfo[5];

   		if(compKey === "edit"){

   			$('#comp_id').html(compID);
			$('#idNewCompanyModalTitle').html('Company : '+compName);
			$('#comp_name').val(compName);
			$('#comp_status').val(compStatus);
			$('#comp_pafEmpID').val(compExecute);
			$('#idNewCompanyModal').modal('show');

   		}else if(compKey === "remove"){

   			if(compCount == 0){

   				$('#idNewCompanyModalConfirmationRemoveID').html(compID);
				$('#idNewCompanyModalConfirmationRemoveTitle').html('Company : '+compName);
				$('#idNewCompanyModalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#idNewCompanyModalConfirmationRemoveEvent').on('click', function(){

   		var comp_id = $('#idNewCompanyModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentCompany.php',
			data: 	{ master_key: "idNewCompanyModalConfirmationRemoveEvent", comp_id: comp_id },
			success: function(data){
				
				$('#loadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewCompanyModalConfirmationRemove').modal('hide');
		        idCompanyList();
			}

		});

   	});




   	$('#idNewCompanyModalSave').on('click', function(){

   		var comp_id 		= $('#comp_id').html();
		var comp_name 		= $('#comp_name').val();
		var comp_pafEmpID 	= $('#comp_pafEmpID').children(":selected").attr("id");
		var comp_status 	= $('#comp_status').val();

		if(comp_name === "" || comp_status === "" || comp_status == null || comp_pafEmpID == null || comp_pafEmpID == 0){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idNewCompanyModalConfirmationTitle').html('Company : '+comp_name);
			$('#idNewCompanyModalConfirmation').modal('show');

		}

   	});

   	$('#idNewCompanyModalConfirmationEvent').on('click',function(){

   		var comp_id 		= $('#comp_id').html();
		var comp_name 		= $('#comp_name').val();
		var comp_pafEmpID 	= $('#comp_pafEmpID').children(":selected").attr("id");
		var comp_status 	= $('#comp_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentCompany.php',
			data: 	{ master_key: "idNewCompanyModalConfirmationEvent", comp_id:comp_id, comp_name:comp_name, 
					comp_status:comp_status, comp_pafEmpID:comp_pafEmpID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewCompanyModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#loadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewCompanyModal').modal('hide');
					idCompanyList();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#loadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					$('#idNewCompanyModal').modal('hide');
					idCompanyList();

	        	}

			}

		});
	   		
   	});


   	function comp_pafEmpID() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idExecutiveDepartment" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#comp_pafEmpID').empty();
				$('#comp_pafEmpID').append(data);
			}

		});

   	}











   	

});