$(document).ready(function(){

	$(document).bind("contextmenu",function(e){
        return false;
   	});

	getEmployeeInformation();
	getDocumentlist();

	function getDocumentlist(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_pdfDocument.php',
	        data:{ 	master_key:"getDocumentlist", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#getDocumentlist').empty();
                $('#getDocumentlist').append(data);
	        }
	    });

	}

	function getEmployeeInformation(){
		
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_employee_pdfDocument.php',
	        data:{ 	master_key:"getEmployeeInformation", },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var idEmployee = data.split('*+*+*');
	        	var idEmpID 		= idEmployee[0];
			    var idFullname 		= idEmployee[1];
			    var idWorkStatus 	= idEmployee[2];
			    var idEmployeeImage = idEmployee[3];
	        	$('#idFullname').html(idFullname);
			    $('#idEmpID').html(idEmpID);
			    $('#idWorkStatus').html(idWorkStatus);
			    $('#idBiometric').html('<span class="badge bg-warning-subtle text-warning"'+
			    				'><i class="bi bi-hand-index align-baseline me-1"></i> '+ idEmpID 
			    				+'</span>');
			    $('#idImageDiv').html('<div class="card-body bg-info-subtle text-center'+
			    				' learning-widgets'+
			    				' d-flex align-items-center justify-content-center h-100">'+ 
			    				'<img src="'+ idEmployeeImage +'" alt="" class="avatar-lg">' + 
			    				'<img src="'+ idEmployeeImage +'" alt="" class="effect" ></div>');
	        	// $('#getDocumentlist').empty();
                // $('#getDocumentlist').append(data);
	        }
	    });

	}


	$('#getDocumentlist').on('click','a',function(){

        var tdocument  	= $(this).attr('id');
        var pdfdocument = tdocument.split('*+*+*');
        var isKey      	= pdfdocument[0];
        var isLink     	= pdfdocument[1];

        if(isKey === "pdfdocument"){

            window.open(isLink, "_blank");
            
        }

    });


});