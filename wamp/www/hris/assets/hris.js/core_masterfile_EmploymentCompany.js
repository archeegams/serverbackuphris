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

   	idlistofHrAdministrativeCompany();
   	comp_pafEmpID();

   	function listofmasterfilecompanylink(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfilecompanylink" },
	        success: function(data) {
	        	$('#comp_linkID').empty();
                $('#comp_linkID').append(data);
	        }
	    });

	}

	function listofmasterfilecompanylinkstandalone(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"listofmasterfilecompanylinkstandalone" },
	        success: function(data) {
	        	$('#comp_linkID').empty();
                $('#comp_linkID').append(data);
	        }
	    });

	}

   	function idlistofHrAdministrativeCompany() {
   		
   		var idSearchCompany = $('#idSearchCompany').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentCompany.php',
			data: 	{ master_key: "idlistofHrAdministrativeCompany", idSearchCompany: idSearchCompany },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idlistofHrAdministrativeCompany').empty();
				$('#idlistofHrAdministrativeCompany').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				listofmasterfilecompanylink();
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idSearchCompany').on('input',function(){

		idlistofHrAdministrativeCompany();

	});

	$('#idlistofHrAdministrativeCompany').on('click','a',function(){

   		var arrcompany 		= $(this).attr('id').split('*+*+*');
   		var compKey 		= arrcompany[0];
   		var compID 			= arrcompany[1];
   		var compName 		= arrcompany[2];
   		var compStatus 		= arrcompany[3];
   		var compCount 		= arrcompany[4];
   		var compExecute 	= arrcompany[5];
   		var comp_category 	= arrcompany[6];
   		var comp_linkID 	= arrcompany[7];

   		if(compKey === "edit"){

   			if(comp_category === "affiliates"){
   				listofmasterfilecompanylink();
   			}else{
   				listofmasterfilecompanylinkstandalone();
   			}

   			$('#comp_id').html(compID);
			$('#idNewCompanyModalTitle').html('Company : '+compName);
			$('#comp_name').val(compName);
			$('#comp_status').val(compStatus);
			$('#comp_pafEmpID').val(compExecute);
			$('#comp_category').val(comp_category);
			$('#comp_linkID').val(comp_linkID);
			$('#idNewCompanyModal').modal('show');

   		}else if(compKey === "remove"){

   			if(compCount == 0){

   				$('#idNewCompanyModalConfirmationRemoveID').html(compID);
				$('#idNewCompanyModalConfirmationRemoveTitle').html('Company : '+compName);
				$('#idNewCompanyModalConfirmationRemove').modal('show');

   			}else{

   				$('#modalerrorhandlermessage').html('Data-Relation : not Allowed to Remove!');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

	
	$('#idNewCompanyButton').on('click', function(){

		comp_pafEmpID();
   		$('#comp_id').html('0');
		$('#idNewCompanyModalTitle').html('New Company');
		$('#comp_name').val('');
		$('#comp_status').val('active');
		$('#comp_category').val('standalone');
		listofmasterfilecompanylink();
		$('#idNewCompanyModal').modal('show');
	   		
   	});

   	$('#idNewCompanyModalConfirmationRemoveEvent').on('click', function(){

   		var comp_id = $('#idNewCompanyModalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentCompany.php',
			data: 	{ master_key: "idNewCompanyModalConfirmationRemoveEvent", comp_id: comp_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#idNewCompanyModalConfirmationRemove').modal('hide');
		        idlistofHrAdministrativeCompany();
			}

		});

   	});




   	$('#idNewCompanyModalSave').on('click', function(){

   		var comp_id 		= $('#comp_id').html();
		var comp_name 		= $('#comp_name').val();
		var comp_pafEmpID 	= $('#comp_pafEmpID').children(":selected").attr("id");
		var comp_status 	= $('#comp_status').val();

		var comp_category 	= $('#comp_category').val();
		var comp_linkID 	= $('#comp_linkID').children(":selected").attr("id");

		if(comp_name === "" || comp_status === "" || comp_status == null || comp_pafEmpID == null || comp_pafEmpID == 0 
			|| comp_linkID == null || comp_category == null || comp_category === ""){

			$('#modalerrorhandlermessage').html('Data-Relation : Empty fields not Allowed!');
			$('#modalerrorhandler').modal('show');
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

		var comp_category 	= $('#comp_category').val();
		var comp_linkID 	= $('#comp_linkID').children(":selected").attr("id");

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_EmploymentCompany.php',
			data: 	{ master_key: "idNewCompanyModalConfirmationEvent", comp_id:comp_id, comp_name:comp_name, 
					comp_status:comp_status, comp_pafEmpID:comp_pafEmpID, comp_category:comp_category, comp_linkID:comp_linkID, },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idNewCompanyModalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idNewCompanyModal').modal('hide');
					idlistofHrAdministrativeCompany();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : Duplicate not Allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idNewCompanyModal').modal('hide');
					idlistofHrAdministrativeCompany();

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


   	$('#comp_category').change(function(){

   		var compCategory = $('#comp_category').val();
   		if(compCategory === "standalone" || compCategory === "admin"){
   			listofmasterfilecompanylinkstandalone();
   		}else{
   			listofmasterfilecompanylink();
   		}

	});









   	

});