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
   	// $('#dataloadingTitle').html("Please Wait!");

   	function idEmployeeCategory(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"idEmployeeCategory", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idEmployeeCategory').empty();
                $('#idEmployeeCategory').append(data);
	        }
	    });

	}

	function idEmployeelist() {

		var idEmpsearch = $('#idEmpsearch').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_upload_ledgersss.php',
			data: 	{ master_key: "idEmployeelist", idEmpsearch:idEmpsearch },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idEmployeelist').empty();
				$('#idEmployeelist').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#idEmpsearch').on('input',function(){

		idEmployeelist();

	});

	$('#idEmployeelist').on('click','a',function(){

	    var idEmployeeTemp 	= $(this).attr('id');
	    var idEmployeeArray = idEmployeeTemp.split("*+*+*");
	    var idEmpKey 		= idEmployeeArray[0];
	    var idEmpmeID		= idEmployeeArray[1];
	    var idEmpID			= idEmployeeArray[2];
	    var idEmpParticular	= idEmployeeArray[3];
	    var idEmpTarget		= idEmployeeArray[4];
	    var idEmpName		= idEmployeeArray[5];
	    var idEmpStatus		= idEmployeeArray[6];

	    if(idEmpKey === "edit"){

	    	var x = document.getElementById("idNewEmployeeDiv");
	    	x.style.display = "none";
	    	$('#idModalEmployeeTitle').html('Employee : '+idEmpName);
	    	$('#me_id').html(idEmpmeID);
	    	$('#me_EmpID').html(idEmpID);
		    $('#me_EmpName').html(idEmpName);
		    $('#me_target').val(idEmpTarget);
		    $('#me_status').val(idEmpStatus);
		    $('#idEmployeeCategory').val(idEmpParticular);
		    $('#idModalEmployee').modal('show');

	    }else if(idEmpKey === "remove"){

	    	$('#idModalEmployeeRemoveID').html(idEmpmeID);
		    $('#idModalEmployeeRemoveTitle').html(idEmpName+' is Ready for Deletion');
		    $('#idModalEmployeeRemove').modal('show');

	    }

	    
	});

	$('#idNewEmployeeBtn').on('click',function(){

		var x = document.getElementById("idNewEmployeeDiv");
	    x.style.display = "block";
	   	$('#idModalEmployeeTitle').html('New Employee');
	   	$('#me_id').html('0');
	    $('#me_EmpID').html('0');
		$('#me_EmpName').html('');
		$('#me_target').val('0');
		$('#idNewEmployeeSearch').val('');
	    $('#idModalEmployee').modal('show');
	   
	});


	$('#idModalEmployeeRemoveSave').on('click', function() {
		
		var me_id = $('#idModalEmployeeRemoveID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_upload_ledgersss.php',
	        data:{ 	master_key:"idModalEmployeeRemoveSave", me_id:me_id  },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
	        	$('#idModalEmployeeRemove').modal('hide');
	        	idEmployeelist();
	        }
	    });
		
	});

	// employee starting search here -------------->
	function idNewEmployeeSearchList(){
		
		var idNewEmployeeSearch = $('#idNewEmployeeSearch').val();
		var x = document.getElementById("idNewEmployeeSearchDiv");

		if(idNewEmployeeSearch === ""){

			$('#idNewEmployeeSearchList').empty();
			x.style.display = "none";
			$('#me_EmpID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_upload_ledgersss.php',
		        data:{ 	master_key:"idNewEmployeeSearchList", idNewEmployeeSearch:idNewEmployeeSearch},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
					if(data == 0){
						$('#idNewEmployeeSearchList').empty();
						x.style.display = "none";
						$('#me_EmpID').html('0');
					}else{
						x.style.display = "block";
						$('#idNewEmployeeSearchList').empty();
	                	$('#idNewEmployeeSearchList').append(data);
					}
		        	
		        }
		    });

		}
			

	}

	$('#idNewEmployeeSearch').on('input', function() {

		idNewEmployeeSearchList();

	});


	$('#idNewEmployeeSearchList').on('click','a',function(){

	    var idEmployeeTemp 	= $(this).attr('id');
	    var idEmployeeArray = idEmployeeTemp.split("*+*+*");
	    var idEmpKey 		= idEmployeeArray[0];
	    var idEmpID 		= idEmployeeArray[1];
	    var idEmpName 		= idEmployeeArray[2];
	    $('#idNewEmployeeSearch').val(idEmpName);
	    $('#me_EmpID').html(idEmpID);
	    $('#me_EmpName').html(idEmpName);
	    var x = document.getElementById("idNewEmployeeSearchDiv");
	    x.style.display = "none";
	   
	});

	// employee ending search here -------------->


	$('#idModalEmployeeSave').on('click',function(){

		var me_id 			= $('#me_id').html();
		var me_EmpID 		= $('#me_EmpID').html();
		var me_EmpName 		= $('#me_EmpName').html();
		var me_mecID 		= $('#idEmployeeCategory').children(":selected").attr("id");
		var me_target 		= $('#me_target').val();
		var me_status 		= $('#me_status').val();
		
		if(me_EmpID == 0 || me_EmpID == null 
			|| me_mecID == 0 || me_mecID == null
				|| me_status === "" || me_status == null){ 

			$('#idErrorMessage').html('Data-Relation : Please complete the Details!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#idModalEmployeeConfirmationTitle').html("Employee is Ready");
			$('#idModalEmployeeConfirmation').modal('show');

		}

	});

	$('#idModalEmployeeConfirmationSave').on('click',function(){

		var me_id 			= $('#me_id').html();
		var me_EmpID 		= $('#me_EmpID').html();
		var me_EmpName 		= $('#me_EmpName').html();
		var me_mecID 		= $('#idEmployeeCategory').children(":selected").attr("id");
		var me_target 		= $('#me_target').val();
		var me_status 		= $('#me_status').val();
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_upload_ledgersss.php',
	        data:{ 	master_key:"idModalEmployeeConfirmationSave", me_id:me_id, me_EmpID:me_EmpID, me_EmpName:me_EmpName, 
	        		me_mecID:me_mecID, me_target:me_target, me_status:me_status, },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idModalEmployeeConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#idModalEmployee').modal('hide');
					idEmployeelist();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#idModalEmployee').modal('hide');
					idEmployeelist();

	        	}

	        }
	    });

	});

});