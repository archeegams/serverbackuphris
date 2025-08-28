$(document).ready(function(){

	// $(document).bind("contextmenu",function(e){
    //     return false;
   	// });

	var ErrorTimer = setInterval(timerIncrement, 1000);
	function timerIncrement(){
     	ErrorTimer++;
     	if(ErrorTimer == 2){
	    	$('#idErrorModal').modal('hide');
	    	$('#idICEErrorModal').modal('hide');
	    	$('#idImageErrorModal').modal('hide');
	    	$('#dataloading').modal('hide');
	    }
   	}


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
		        url: 	'../assets/hris.php/core_masterfileQuery.php',
		        data:{ 	master_key:"getEmployee", searchemployee:idSearchEmployee},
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

	$('#idSearchEmployee').on('input', function() {

		getEmployee();

	});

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
	    var compName		= idEmployee[10];
	    var compID			= idEmployee[12];

	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    $('#idEmpID').html(idEmpID);
	    $('#EmpAppID').html(EmpAppID);
	    $('#idEmpName').html('<h5>'+ idEmpName +'<i class="bi bi-patch-check-fill '+
	    				'align-baseline text-info ms-1"></i></h5>');

	    $('#idEmpPosition').html(idEmpPosition+' • '+idEmpWorkStatus+' • '+idEmpStatus);
	    $('#idEmpCompanyID').html(idEmpCompanyID);
	    $('#idEmploymentWorkStatusParticular').html(idEmpWorkStatus);
	    $('#egovn_posName').html(idEmpPosition);
	    $('#idImagesource').html('<img src="'+imagesource+'" alt="" class="avatar-lg rounded-circle p-1 img-thumbnail">');
	    $('#idSearchEmployee').val(idEmpName);
	    $('#idEmploymentStatusParticular').html(mes_particular);
	    $('#EmpID').html(idEmpID);
	    $('#compName').html(compName);
	    $('#compID').html(compID);
	    var x = document.getElementById("idSearchEmployeeDiv");
	    x.style.display = "none";
	    listofemploymentGovtNumber();

	  	// empd_mdepID();

	});


























   	// $('#dataloadingTitle').html('Please Wait!');
	// $('#dataloading').modal('show');
	// function getEmployee(){
		
	// 	var idSearchEmployee = $('#idSearchEmployee').val();
	// 	$.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_requestforID.php',
	//         data:{ 	master_key:"getEmployee", idSearchEmployee:idSearchEmployee},
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	$('#getEmployee').empty();
    //             $('#getEmployee').append(data);
    //             ErrorTimer = 0;
	//         }
	//     });

	// }

	// $('#idSearchEmployee').on('input', function() {

	// 	getEmployee();

	// });

	// $('#getEmployee').on('click','a',function(){

	//     var idEmployeeInfo  = $(this).attr('id');
	//     $('#idEmployeeInfo').html(idEmployeeInfo);
	//     var idEmployee 		= idEmployeeInfo.split("*+*+*");
	//     var idKey 			= idEmployee[0];
	//     var idEmpID 		= idEmployee[1];
	//     var idFullname 		= idEmployee[2];
	//     var idWorkStatus 	= idEmployee[3];
	//     var idEmployeeImage = idEmployee[4];
	    
	//     $('#idFullname').html(idFullname);
	//     $('#idEmpID').html(idEmpID);
	//     $('#idWorkStatus').html(idWorkStatus);
	//     $('#idBiometric').html('<span class="badge bg-warning-subtle text-warning"'+
	//     				'><i class="bi bi-hand-index align-baseline me-1"></i> '+ idEmpID +'</span>');
	//     $('#idImageDiv').html('<div class="card-body bg-info-subtle text-center learning-widgets'+
	//     					' d-flex align-items-center justify-content-center h-100">'+ 
	//     					'<img src="'+ idEmployeeImage +'" alt="" class="avatar-lg">' + 
	//     					'<img src="'+ idEmployeeImage +'" alt="" class="effect" ></div>');
	//     $.ajax({
	//         type: 	'POST',
	//         url: 	'../assets/hris.php/core_requestforID.php',
	//         data:{ 	master_key:"getIncaseofEmergency", idEmpID:idEmpID },
	//         success: function(data) {
	//         	// alert(data);
	//         	// console.log(data);
	//         	var idIncaseof 			= data.split('*+*+*');
	//         	var idIncaseName 		= idIncaseof[0];
	// 		    var idIncaseNumber 		= idIncaseof[1];
	// 		    var idIncaseAddress 	= idIncaseof[2];
	// 		    var idEmployeeImage 	= idIncaseof[3];
	// 		    var idIncaseID 			= idIncaseof[4];
	// 		    var idICEInformation 	= idIncaseof[5];
	// 		    $('#idIncaseName').html('<i class="bi bi-person-circle align-baseline text-primary me-1"></i> '
	// 		    					+idIncaseName);
	// 		    $('#idIncaseNumber').html('<i class="bi bi-telephone-inbound align-middle text-primary '+
	// 		    					'me-1"></i> +63 '+idIncaseNumber);
	// 		    $('#idIncaseAddress').html('<i class="bi bi-pin-angle align-middle text-primary'+
	// 		    					' me-1"></i> '+idIncaseAddress);
	// 		   	$('#idSignatureDiv').html('<div class="card-body bg-info-subtle text-center learning-widgets'+
	//     					' d-flex align-items-center justify-content-center h-100">'+ 
	//     					'<img src="'+ idEmployeeImage +'" alt="" class="avatar-lg">' + 
	//     					'<img src="'+ idEmployeeImage +'" alt="" class="effect" ></div>');
	// 		   	if(idIncaseName === "Fullname"){
	// 		   		idIncaseName = "";
	// 		   	}

	// 		   	if(idIncaseNumber === "Mobile"){
	// 		   		idIncaseNumber = "";
	// 		   	}

	// 		   	if(idIncaseAddress === "Address"){
	// 		   		idIncaseAddress = "";
	// 		   	}
	// 		   	$('#idIncaseID').html(idIncaseID);
	// 		   	$('#iceFullName').val(idIncaseName);
	// 		   	$('#cleave-phone').val(idIncaseNumber);
	// 		   	$('#iceAddress').val(idIncaseAddress);

	//         }
	//     });

	  
	// });


	 $('#idPrint').on('click', function() {

		var idEmpID 	= $('#idEmpID').html();
		var idIncaseID 	= $('#idIncaseID').html();

		if(idEmpID == 0 || idIncaseID == 0){

			ErrorTimer 	= 0;
			$('#idErrorModal').modal('show');
			
		}else{

			// alert(idEmpID);
			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_requestforID.php',
				data: 	{ master_key: "idPrintInformation", idEmpID:idEmpID, idIncaseID:idIncaseID, },
				success: function(data){
					window.open( "../reports/printemployeeID.php", "_blank");
				}

			});

		}

	});

	$('#idNewICE').on('click', function() {

		var idEmpID 	= $('#idEmpID').html();
		var idIncaseID 	= $('#idIncaseID').html();

		if(idEmpID == 0 || idIncaseID == 0){

			ErrorTimer 	= 0;
			$('#idErrorModal').modal('show');
			
		}else{

			$('#idIncaseofEmergencyForm').modal('show');

		}

	});

	$('#idICESaveUpdate').on('click', function() {

		var ice_id 		= $('#idIncaseID').html();
		var ice_name 	= $('#iceFullName').val();
		var ice_mobile 	= $('#cleave-phone').val();
		var ice_address = $('#iceAddress').val();

		if(ice_id == 0){
			ErrorTimer 	= 0;
			// alert("Data-Relation : Please select Employee & Incase of Emergency!");
			$('#idErrorModal').modal('show');

		}else if(ice_name === "" || ice_mobile === "" || ice_address === ""){

			ErrorTimer 	= 0;
			$('#idICEErrorModal').modal('show');
			
		}else{

			$('#idConfirmation').modal('show');

		}

	});

	$('#idConfirmationIncase').on('click',function(){
		
		// $('#dataloading').modal('show');
		var ice_id 		= $('#idIncaseID').html();
		var ice_name 	= $('#iceFullName').val();
		var ice_mobile 	= $('#cleave-phone').val();
		var ice_address = $('#iceAddress').val();

		$('#idIncaseofEmergencyForm').modal('hide');
		$('#idConfirmation').modal('hide');
		

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_requestforID.php',
	        data:{ 	master_key:"idConfirmationIncase", ice_id:ice_id, ice_name:ice_name, 
	        		ice_mobile:ice_mobile, ice_address:ice_address },
	        success: function(data) {
	        	// alert(data);
                getIncaseofEmergencyParticular();
                
	        }
	    });


	});


	function getIncaseofEmergencyParticular(){

		var idEmployeeInfo  = $('#idEmployeeInfo').html();
	    var idEmployee 		= idEmployeeInfo.split("*+*+*");
	    var idKey 			= idEmployee[0];
	    var idEmpID 		= idEmployee[1];
		// alert(idEmpID);
	    $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_requestforID.php',
	        data:{ 	master_key:"getIncaseofEmergency", idEmpID:idEmpID },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var idIncaseof 		= data.split('*+*+*');
	        	var idIncaseName 	= idIncaseof[0];
			    var idIncaseNumber 	= idIncaseof[1];
			    var idIncaseAddress = idIncaseof[2];
			    var idEmployeeImage = idIncaseof[3];
			    var idIncaseID 		= idIncaseof[4];
			    var idICEInformation = idIncaseof[5];
			    $('#idIncaseName').html('<i class="bi bi-person-circle align-baseline text-primary me-1"></i> '
			    					+idIncaseName);
			    $('#idIncaseNumber').html('<i class="bi bi-telephone-inbound align-middle text-primary '+
			    					'me-1"></i> +63 '+idIncaseNumber);
			    $('#idIncaseAddress').html('<i class="bi bi-pin-angle align-middle text-primary'+
			    					' me-1"></i> '+idIncaseAddress);
			   	$('#idSignatureDiv').html('<div class="card-body bg-info-subtle text-center learning-widgets'+
	    					' d-flex align-items-center justify-content-center h-100">'+ 
	    					'<img src="'+ idEmployeeImage +'" alt="" class="avatar-lg">' + 
	    					'<img src="'+ idEmployeeImage +'" alt="" class="effect" ></div>');
			   	if(idIncaseName === "Fullname"){
			   		idIncaseName = "";
			   	}

			   	if(idIncaseNumber === "Mobile"){
			   		idIncaseNumber = "";
			   	}

			   	if(idIncaseAddress === "Address"){
			   		idIncaseAddress = "";
			   	}
			   	$('#idIncaseID').html(idIncaseID);
			   	$('#iceFullName').val(idIncaseName);
			   	$('#cleave-phone').val(idIncaseNumber);
			   	$('#iceAddress').val(idIncaseAddress);
			   	ErrorTimer = 0;
	        }
	    });
	}


	$('#fileImage').change(function() {

    	var name = document.getElementById("fileImage").files[0].name;
        var form_data = new FormData();
        var ext = name.split('.').pop().toLowerCase();
        if(jQuery.inArray(ext, ['png','jpg','jpeg']) == -1){
          	ErrorTimer 	= 0;
			$('#idImageErrorModal').modal('show');
			$('#fileImage').val('');

        }

    });

    $('#fileSignature').change(function() {

        var name = document.getElementById("fileSignature").files[0].name;
        var form_data = new FormData();
        var ext = name.split('.').pop().toLowerCase();
        if(jQuery.inArray(ext, ['png']) == -1){
            ErrorTimer 	= 0;
			$('#idImageErrorModal').modal('show');
			$('#fileSignature').val('');
        }

    });


    $('#upload_fileImage').on('click', function(){
        
        var idEmpID 	= $('#idEmpID').html();
        var fileImage 	= $('#fileImage').val();

        if(idEmpID == 0 || fileImage == ''){

            ErrorTimer 	= 0;
			$('#idErrorModal').modal('show');

        }else{

            var name = document.getElementById("fileImage").files[0].name;
            var form_data = new FormData();
            var ext = name.split('.').pop().toLowerCase();
            if(jQuery.inArray(ext, ['png','jpg','jpeg']) == -1){

                ErrorTimer 	= 0;
				$('#idErrorModal').modal('show');

            }
            var oFReader = new FileReader();
            oFReader.readAsDataURL(document.getElementById("fileImage").files[0]);
            var f = document.getElementById("fileImage").files[0];
            var fsize = f.size||f.fileSize;
            if(fsize > 5000000){

                $('#idErrorMessage').html("Error : Image File Size is very big");
	   			$('#idErrorModal').modal('show');
	   			ErrorTimer = 0;

            }else{

            	$('#dataloadingTitle').html("Please Wait!");
            	$('#dataloading').modal('show');
                form_data.append("file", document.getElementById('fileImage').files[0]);
                $.ajax({
                    url: 	"../assets/hris.php/core_upload_fileImage.php",
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,   
                    success:function(data){
                        $('#dataloadingTitle').html(data);
                        getEmployeeInformation();
                        $('#fileImage').val('');
                        
                    }
                });
            }
        }
    });

    $('#upload_fileSignature').on('click', function(){

        var idEmpID 		= $('#idEmpID').html();
        var fileSignature 	= $('#fileSignature').val();
        if(idEmpID == 0 || fileSignature === ''){

            ErrorTimer 	= 0;
			$('#idErrorModal').modal('show');

        }else{

            var name = document.getElementById("fileSignature").files[0].name;
            var form_data = new FormData();
            var ext = name.split('.').pop().toLowerCase();
            if(jQuery.inArray(ext, ['png','jpg','jpeg']) == -1){

                ErrorTimer 	= 0;
				$('#idErrorModal').modal('show');

            }
            var oFReader = new FileReader();
            oFReader.readAsDataURL(document.getElementById("fileSignature").files[0]);
            var f = document.getElementById("fileSignature").files[0];
            var fsize = f.size||f.fileSize;
            if(fsize > 5000000){

                $('#idErrorMessage').html("Error : Image File Size is very big");
	   			$('#idErrorModal').modal('show');
	   			ErrorTimer = 0;

            }else{
            	$('#dataloadingTitle').html("Please Wait!");
            	$('#dataloading').modal('show');
                form_data.append("file", document.getElementById('fileSignature').files[0]);
                $.ajax({
                    url: 	"../assets/hris.php/core_upload_fileSignature.php",
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,   
                    success:function(data){
		        		$('#dataloadingTitle').html(data);
                        getIncaseofEmergencyParticular();
						$('#fileSignature').val('');
                    }
                });
            }
        }
    });

    function getEmployeeInformation(){

    	var idEmployeeInfo 	= $('#idEmployeeInfo').html();
	    var idEmployee 		= idEmployeeInfo.split("*+*+*");
	    var idKey 			= idEmployee[0];
	    var idEmpID 		= idEmployee[1];
	    var idFullname 		= idEmployee[2];
	    var idWorkStatus 	= idEmployee[3];
	    var idEmployeeImage = idEmployee[4];
	    $.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_requestforID.php',
	        data:{ 	master_key:"getEmployeeInformation", idEmpID:idEmpID },
	        success: function(data) {
	        	$('#idImageDiv').html('<div class="card-body bg-info-subtle text-center learning-widgets'+
	    						' d-flex align-items-center justify-content-center h-100">'+ 
	    						'<img src="'+ data +'" alt="" class="avatar-lg">' + 
	    						'<img src="'+ data +'" alt="" class="effect" ></div>');
	        	ErrorTimer = 0;
	        }
	    });

    }



});