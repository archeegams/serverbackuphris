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

   	var datetoday 		= $('#datetoday').html();
   	var datetodayformat = $('#datetodayformat').html();

   	$('#idSearchEmployee').on('input', function() {

		getEmployee();

	});

   	function getEmployee(){
		
		var idSearchEmployee = $('#idSearchEmployee').val();
		var x = document.getElementById("idSearchEmployeeDiv");
		if(idSearchEmployee === ""){

			$('#getEmployee').empty();
			x.style.display = "none";
			$('#EmpID').html('0');

		}else{

			$.ajax({
		        type: 	'POST',
		        url: 	'../assets/hris.php/core_payroll_compensation.php',
		        data:{ 	master_key:"getEmployee", idSearchEmployee:idSearchEmployee},
		        success: function(data) {
		        	// alert(data);
		        	// console.log(data);
	                if(data == 0){
						$('#getEmployee').empty();
						x.style.display = "none";
						$('#EmpID').html('0');
					}else{
						x.style.display = "block";
						$('#getEmployee').empty();
	                	$('#getEmployee').append(data);
	                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
					}

		        }
		    });
		}

	}

	

	$('#getEmployee').on('click','a',function(){


	    var idEmployeeInfo 	= $(this).attr('id');
	    var idEmployee 		= idEmployeeInfo.split("*+*+*");
	    var idKey 			= idEmployee[0];
	    var idEmpID 		= idEmployee[1];
	    var idEmpName 		= idEmployee[2];
	    var idEmpWorkStatus = idEmployee[3];
	    var imagesource 	= idEmployee[4];
	    var idEmpPosition	= idEmployee[5];
	    var idEmpStatus		= idEmployee[6];
	    var idEmpCompanyID	= idEmployee[7];
	    var EmpAppID		= idEmployee[8];
	    var mes_particular	= idEmployee[9];
	    var me_emprID		= idEmployee[10];
	    var me_birthDate	= idEmployee[11];

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID); 
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-info ms-1"></i></h5>');

	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	    $('#idEmpCompanyID').html(idEmpCompanyID+' • '+me_birthDate);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#idSearchEmployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#me_emprID').html(me_emprID);
	    var x = document.getElementById("idSearchEmployeeDiv");
	    x.style.display = "none";
	    getRecentSalary();
	    getRecentAllowances();

	});

	function getRecentSalary(){
		
		var empr_appID 	= $('#EmpAppID').html();
		var me_emprID 	= $('#me_emprID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_compensation.php',
	        data:{ 	master_key:"getRecentSalary", empr_appID:empr_appID, me_emprID:me_emprID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idRecentSalary').empty();
				$('#idRecentSalary').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");

	        }
	    });

	}

	function getRecentAllowances(){

		var empr_appID 	= $('#EmpAppID').html();
		var me_emprID 	= $('#me_emprID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_compensation.php',
	        data:{ 	master_key:"getRecentAllowances", empr_appID:empr_appID, me_emprID:me_emprID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#idRecentAllowances').empty();
				$('#idRecentAllowances').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");

	        }
	    });

	}

});