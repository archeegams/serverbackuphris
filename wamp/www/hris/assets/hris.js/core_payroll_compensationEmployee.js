$(document).ready(function(){

	$(document).bind("contextmenu",function(e){
        return false;
   	});


	showcurrentsalary();

	function showcurrentsalary(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payroll_compensationEmployee.php',
	        data:{ 	master_key:"showcurrentsalary", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#showcurrentsalary').empty();
				$('#showcurrentsalary').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");

	        }
	    });

	}

   	
   	// getEmployee();

   	// function getEmployee(){
		
	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_payroll_compensationEmployee.php',
	//         data:{ 	master_key:"getEmployee" },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	// 		    var idEmployee 		= data.split("*+*+*");
	// 		    var idKey 			= idEmployee[0];
	// 		    var idEmpID 		= idEmployee[1];
	// 		    var idEmpName 		= idEmployee[2];
	// 		    var idEmpWorkStatus = idEmployee[3];
	// 		    var imagesource 	= idEmployee[4];
	// 		    var idEmpPosition	= idEmployee[5];
	// 		    var idEmpStatus		= idEmployee[6];
	// 		    var idEmpCompanyID	= idEmployee[7];
	// 		    var EmpAppID		= idEmployee[8];
	// 		    var mes_particular	= idEmployee[9];
	// 		    var me_emprID		= idEmployee[10];
	// 		    var me_birthDate	= idEmployee[11];

	// 		    $('#me_emprID').html(me_emprID);
	// 		    $('#idEmployeeInfo').html(data);
	// 		    $('#idEmpID').html(idEmpID); 
	// 		    $('#EmpAppID').html(EmpAppID);
	// 		    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	// 		    				'align-baseline text-info ms-1"></i></h5>');

	// 		    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	// 		    $('#idEmpCompanyID').html(idEmpCompanyID+' • '+me_birthDate);
	// 		    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	// 		    $('#idSearchEmployee').val(idEmpName);
	// 		    $('#idEmploymentStatusParticular').html(mes_particular);
	// 		    $('#EmpID').html(idEmpID);
			    
	// 		    showcurrentsalary();
	// 		    getRecentAllowances();

	//         }
	//     });

	// }

	

	// function getRecentAllowances(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_payroll_compensationEmployee.php',
	//         data:{ 	master_key:"getRecentAllowances" },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#idRecentAllowances').empty();
	// 			$('#idRecentAllowances').append(data);
	// 			$('[data-bs-toggle="tooltip"]').tooltip("hide");

	//         }
	//     });

	// }

});