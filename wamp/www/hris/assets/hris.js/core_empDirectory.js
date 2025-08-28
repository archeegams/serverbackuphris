$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });
   	
   	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	if(ErrorTimer == 2){
	    	$('#dataloading').modal('hide');
	    }
   	}


   	listofmasterfilemployee();

	function listofmasterfilemployee(){
		
		var idSearchEmployee = $('#idSearchEmployee').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_empDirectory.php',
	        data:{ 	master_key:"listofmasterfilemployee", searchemployee:idSearchEmployee},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                if(data == 0){
					$('#listofmasterfilemployee').empty();
					// x.style.display = "none";
					$('#EmpID').html('0');
				}else{
					// x.style.display = "block";
					$('#listofmasterfilemployee').empty();
                	$('#listofmasterfilemployee').append(data);
                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
				}

	        }
	    });

	}

	$('#idSearchEmployee').on('input', function() {

		listofmasterfilemployee();

	});

	$('#listofmasterfilemployee').on('click','a',function(){

	    var arrempDetails 	= $(this).attr('id').split("*+*+*");
	    var idKey 			= arrempDetails[0];
	    var idEmpID 		= arrempDetails[1];
	    var idEmpName 		= arrempDetails[2];
	    var idEmpWorkStatus = arrempDetails[3];
	    var imagesource 	= arrempDetails[4];
	    var idEmpPosition	= arrempDetails[5];
	    var idEmpStatus		= arrempDetails[6];
	    var idEmpCompanyID	= arrempDetails[7];
	    var EmpAppID		= arrempDetails[8];
	    var mes_particular	= arrempDetails[9];
	    var compName		= arrempDetails[10];
	    var compID			= arrempDetails[12];
	    $('#EmpID').html(idEmpID);
	    $('#EmpAppID').html(EmpAppID);
	    $('#idSearchEmployee').val('');

	    // $('#hris_fullname').html(employeeInfo[11]);
		// $('#hris_image').html('<img src="'+employeeInfo[12]+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
		// $('#hris_position').html(employeeInfo[13]);
	    listofmasterfilemployee();
	    showemployeeinformation();
	    showlistofemployeedesignation();
	    showlistofemployeeworkstatus();
	    showlistofemployeestatus();

	});


	function showemployeeinformation() {

   		// var getempstatus_yearend = $('#spanofyears').val();
   		var EmpID 		= $('#EmpID').html();
	    var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_empDirectory.php',
			data: 	{ master_key: "showemployeeinformation", EmpID:EmpID, EmpAppID:EmpAppID,},
			success: function(data){
				// alert(data);
				// console.log(data);
				var employeeInfo = data.split("*+*+*");
				$('#hris_datehired').html(employeeInfo[0]);
				$('#hris_empstatusdesc').html(employeeInfo[1]);
				$('#hris_yearsservice').html(employeeInfo[2]);
				$('#hris_employee_id').html(employeeInfo[3]);
				$('#hris_callsign').html(employeeInfo[4]);
				$('#hris_mobileNum').html(employeeInfo[5]);
				$('#hris_companyName').html(employeeInfo[6]);
				$('#hris_branchName').html(employeeInfo[7]);
				$('#hris_department').html(employeeInfo[8]);
				$('#permanentAddress').html(employeeInfo[9]);
				$('#currentAddress').html(employeeInfo[10]);
				// $('#hris_fullname').html(employeeInfo[11]);
				// $('#hris_image').html('<img src="'+employeeInfo[12]+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
				// $('#hris_position').html(employeeInfo[13]);
				$('#hris_header').html(employeeInfo[11]);
				$('#hris_birthdate').html(employeeInfo[12]);

			}

		});

   	}

   	function showlistofemployeedesignation(){

   		var EmpID 		= $('#EmpID').html();
	    var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_empDirectory.php',
	        data:{ 	master_key:"showlistofemployeedesignation", EmpID:EmpID, EmpAppID:EmpAppID, },
	        success: function(data) {
	        	// alert(data);
				// console.log(data);
	        	$('#showlistofemployeedesignation').empty();
                $('#showlistofemployeedesignation').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function showlistofemployeeworkstatus(){

		var EmpID 		= $('#EmpID').html();
	    var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_empDirectory.php',
	        data:{ 	master_key:"showlistofemployeeworkstatus", EmpID:EmpID, EmpAppID:EmpAppID, },
	        success: function(data) {
	        	$('#showlistofemployeeworkstatus').empty();
                $('#showlistofemployeeworkstatus').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

	function showlistofemployeestatus(){

		var EmpID 		= $('#EmpID').html();
	    var EmpAppID 	= $('#EmpAppID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_empDirectory.php',
	        data:{ 	master_key:"showlistofemployeestatus", EmpID:EmpID, EmpAppID:EmpAppID, },
	        success: function(data) {
	        	$('#showlistofemployeestatus').empty();
                $('#showlistofemployeestatus').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
	        }
	    });

	}

});