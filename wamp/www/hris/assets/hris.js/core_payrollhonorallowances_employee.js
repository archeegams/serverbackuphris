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
	    	$('#idConfirmationRemove').modal('hide');
	    }
   	}

   	listofmasterfilemployeehonorarium();
   	listofmasterfilehonorarium();

	function listofmasterfilemployeehonorarium(){
		
		var idSearchEmployee = $('#idSearchEmployee').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payrollhonorallowances_employee.php',
	        data:{ 	master_key:"listofmasterfilemployeehonorarium", searchemployee:idSearchEmployee},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                if(data == 0){
					$('#listofmasterfilemployeehonorarium').empty();
					// x.style.display = "none";
					$('#EmpID').html('0');
				}else{
					// x.style.display = "block";
					$('#listofmasterfilemployeehonorarium').empty();
                	$('#listofmasterfilemployeehonorarium').append(data);
                	$('[data-bs-toggle="tooltip"]').tooltip("hide");
				}

	        }
	    });

	}

	$('#idSearchEmployee').on('input', function() {

		listofmasterfilemployeehonorarium();

	});

	$('#listofmasterfilemployeehonorarium').on('click','a',function(){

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
	    var compName		= idEmployee[10];
	    var compID			= idEmployee[12];
	    var periodDate		= idEmployee[13];
	    // alert(idEmployeeInfo);
	    if(mes_particular === "Active"){
	    	$('#modalhonorariumnewemployeeTitle').html(idEmpName+' <i class="bi bi-patch-check-fill align-baseline text-'+idEmpStatus+' ms-1"></i>');
	    }else{
	    	$('#modalhonorariumnewemployeeTitle').html(idEmpName+', '+mes_particular
		    									+' <i class="bi bi-patch-check-fill align-baseline text-'+idEmpStatus+' ms-1"></i>');
	    }
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
		$('#modalhonorariumnewemployee').modal('show');
	    $('#modalhonorariumnewemployeeEmpID').html(idEmpID);
	    $('#modalhonorariumnewemployeeCompID').html(compID);
	    $('#modalhonorariumnewemployeePeriodDate').html(periodDate);
	    $('#idEmpPosition').html(idEmpPosition);

	});

	$('#modalhonorariumnewemployeeEvent').on('click',function(){

		var EmpID 	= $('#modalhonorariumnewemployeeEmpID').html();
		var PDate 	= $('#modalhonorariumnewemployeePeriodDate').html();
		var compID 	= $('#modalhonorariumnewemployeeCompID').html();
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payrollhonorallowances_employee.php',
	        data:{ 	master_key:"modalhonorariumnewemployeeEvent", EmpID:EmpID, PDate:PDate, compID:compID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalhonorariumnewemployee').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					listofmasterfilehonorarium();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed!');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;
					listofmasterfilehonorarium();

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					listofmasterfilehonorarium();

	        	}

	        }
	    });

	});

	function listofmasterfilehonorarium(){
		
		var listofsearchhonorarium 	= $('#listofsearchhonorarium').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payrollhonorallowances_employee.php',
	        data:{ 	master_key:"listofmasterfilehonorarium", listofsearchhonorarium:listofsearchhonorarium },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
                $('#listofmasterfilehonorarium').empty();
            	$('#listofmasterfilehonorarium').append(data);
            	$('[data-bs-toggle="tooltip"]').tooltip("hide");

	        }
	    });

	}

	$('#listofsearchhonorarium').on('input', function() {

		listofmasterfilehonorarium();

	});


	$('#listofmasterfilehonorarium').on('click','a',function(){

	    var arrhonorarium 	= $(this).attr('id').split("*+*+*");
	    var honorKey 		= arrhonorarium[0];
	    var honorID 		= arrhonorarium[1];
	    var honorName 		= arrhonorarium[2];
	    var honorDate 		= arrhonorarium[3];
	    var honorImage 		= arrhonorarium[4];

	    if(honorKey === "remove"){

	    	$('#modalhonorariuminactiveemployeeTitle').html(honorName+' <i class="bi bi-patch-check-fill align-baseline text-success ms-1"></i>');
		    $('#modalhonorariuminactiveemployeeImage').html('<img src="'+honorImage+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
		    $('#modalhonorariuminactiveemployeemehID').html(honorID);
		    $('#modalhonorariuminactiveemployeePeriodDate').html(honorDate);
		    $('#modalhonorariuminactiveemployeeDate').html(honorDate);
			$('#modalhonorariuminactiveemployee').modal('show');

	    }

	});

	$('#modalhonorariuminactiveemployeeEvent').on('click',function(){

		var meh_id 	= $('#modalhonorariuminactiveemployeemehID').html();
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_payrollhonorallowances_employee.php',
	        data:{ 	master_key:"modalhonorariuminactiveemployeeEvent", meh_id:meh_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#modalhonorariuminactiveemployee').modal('hide');
	        	if(data === "altered"){
	        		$('#dataloadingTitle').html('Successfully Removed');
					$('#dataloading').modal('show');
					ErrorTimer = 0;
					listofmasterfilehonorarium();
	        	}

	        }
	    });

	});
	

});