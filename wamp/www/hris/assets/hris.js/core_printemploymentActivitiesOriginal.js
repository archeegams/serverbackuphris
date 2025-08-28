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
	    	// $('#idConfirmationRemove').modal('hide');

	    }
   	}

   	// $('#dataloading').modal('show');
   	printableHeader();
   	getEmployeeInformation();
   	getActivitylist();

   	function printableHeader(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_printableHeader.php',
	        data:{ 	master_key:"printableHeader" },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#printableHeader').html('<img src="'+data+'" class="card-logo" alt="logo light" width="100%">');
	        }
	    });

	}

   	function getEmployeeInformation(){

		$('#dataloading').modal('show');
	    $.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_printemploymentActivitiesOriginal.php',
			data: 	{ master_key: "getEmployeeInformation", },
			success: function(data){
				// alert(data);
				// console.log(data);
				// var idEmployeeInfo 	= $(this).attr('id');
			    var idEmployee 		= data.split("*+*+*");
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
			    var comp_name		= idEmployee[10];
			    var branch_name		= idEmployee[11];
			    var getempRate		= idEmployee[12];
			    var me_gender		= idEmployee[13];
			    var getCivilStatus	= idEmployee[14];
			    var getEmpStatusColor	= idEmployee[15];

			    $('#idEmpID').html(idEmpID);
			    $('#EmpAppID').html(EmpAppID);
			    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
			    				'align-baseline text-'+getEmpStatusColor+' ms-1"></i></h5>');

			    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
			    $('#idEmpCompanyID').html(idEmpCompanyID);
			    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
			    $('#idSearchEmployee').val(idEmpName);
			    $('#idEmploymentStatusParticular').html(mes_particular);
			    $('#EmpID').html(idEmpID);
			    $('#me_gender').html(me_gender);
			    $('#getCivilStatus').html(getCivilStatus);
			    $('#idCompanyBranchRate').html(comp_name+' • '+branch_name+' • '+getempRate);
			    var x = document.getElementById("idSearchEmployeeDiv");
			    x.style.display = "none";
			}

		});

	}

	function getActivitylist() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_printemploymentActivitiesOriginal.php',
			data: 	{ master_key: "getActivitylist" },
			success: function(data){
				// alert(data);
				// console.log(data);
				var activities_n = data.split("*+*+*");
				$('#total_activities').html(activities_n[0]);
				$('#current_activities').html(activities_n[1]);
				$('#remaining_activities').html(activities_n[2]);
				$('#current_birthday').html(activities_n[3]);
				$('#current_anniversary').html(activities_n[4]);
				$('#getActivitylist').empty();
				$('#getActivitylist').append(activities_n[5]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}



   	// printsalaryIncreaseMonitoringDetails();
   	// branchEmployeelist();

	// function printsalaryIncreaseMonitoringDetails(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_printemploymentActivitiesOriginal.php',
	//         data:{ 	master_key:"printsalaryIncreaseMonitoringDetails" },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#printsalaryIncreaseMonitoringDetails').empty();
	//         	$('#printsalaryIncreaseMonitoringDetails').append(data);
	//         }
	//     });

	// }

	// function branchEmployeelist(){

	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_printemploymentActivitiesOriginal.php',
	//         data:{ 	master_key:"branchEmployeelist" },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#branchEmployeelist tbody').empty();
	//         	$('#branchEmployeelist tbody').append(data);
	//         	// $('#dataloading').modal('hide');
	//         }
	//     });

	// }

});