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

	getEmployee();


	function getEmployee(){
		
		var idSearchEmployee = $('#idSearchEmployee').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_upload_pdfdocument.php',
	        data:{ 	master_key:"getEmployee", idSearchEmployee:idSearchEmployee},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#getEmployee').empty();
                $('#getEmployee').append(data);
	        }
	    });

	}

	$('#idSearchEmployee').on('input', function() {

		getEmployee();

	});

	$('#getEmployee').on('click','a',function(){

	    var idEmployeeInfo  = $(this).attr('id');
	    $('#idEmployeeInfo').html(idEmployeeInfo);
	    var idEmployee 		= idEmployeeInfo.split("*+*+*");
	    var idKey 			= idEmployee[0];
	    var idEmpID 		= idEmployee[1];
	    var idFullname 		= idEmployee[2];
	    var idWorkStatus 	= idEmployee[3];
	    var idEmployeeImage = idEmployee[4];

	    $('#idFullname').html(idFullname);
	    $('#idEmpID').html(idEmpID);
	    $('#idWorkStatus').html(idWorkStatus);
	    $('#idBiometric').html('<span class="badge bg-warning-subtle text-warning"'+
	    				'><i class="bi bi-hand-index align-baseline me-1"></i> '+ idEmpID +'</span>');
	    $('#idImageDiv').html('<div class="card-body bg-info-subtle text-center learning-widgets'+
	    					' d-flex align-items-center justify-content-center h-100">'+ 
	    					'<img src="'+ idEmployeeImage +'" alt="" class="avatar-lg">' + 
	    					'<img src="'+ idEmployeeImage +'" alt="" class="effect" ></div>');
	    getDocumentlist();
	  
	});


	function getDocumentlist(){
		
		var idEmpID = $('#idEmpID').html();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_upload_pdfdocument.php',
	        data:{ 	master_key:"getDocumentlist", idEmpID:idEmpID},
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#getDocumentlist').empty();
                $('#getDocumentlist').append(data);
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

	$('#filePdf').change(function() {

    	var name = document.getElementById("filePdf").files[0].name;
        var form_data = new FormData();
        var ext = name.split('.').pop().toLowerCase();
        if(jQuery.inArray(ext, ['pdf']) == -1){
          	ErrorTimer 	= 0;
			$('#idImageErrorModal').modal('show');
			$('#filePdf').val('');

        }

    });


	$('#upload_filePdf').on('click', function(){
        
        var idEmpID 	= $('#idEmpID').html();
        var filePdf 	= $('#filePdf').val();

        if(idEmpID == 0 || filePdf == ''){

            $('#idErrorMessage').html("Data-Relation : Filename is Empty");
			$('#idErrorModal').modal('show');
            ErrorTimer 	= 0;

        }else{

            var name = document.getElementById("filePdf").files[0].name;
            var form_data = new FormData();
            var ext = name.split('.').pop().toLowerCase();
            if(jQuery.inArray(ext, ['pdf']) == -1){

            	$('#idErrorMessage').html("Data-Relation : Not PDF File Extension");
				$('#idErrorModal').modal('show');
                ErrorTimer 	= 0;

            }
            var oFReader = new FileReader();
            oFReader.readAsDataURL(document.getElementById("filePdf").files[0]);
            var f = document.getElementById("filePdf").files[0];
            var fsize = f.size||f.fileSize;
            if(fsize > 5000000){
                alert("Image File Size is very big");
            }else{
                form_data.append("file", document.getElementById('filePdf').files[0]);
                $.ajax({
                    url: 	"../assets/hris.php/core_upload_filePdf.php",
                    method: "POST",
                    data: form_data,
                    contentType: false,
                    cache: false,
                    processData: false,   
                    success:function(data){
                        // alert(data);
                        if(data == 1){

                        	$('#dataloadingTitle').html("Successfully File Uploaded");
                        	$('#dataloading').modal('show');
	                		ErrorTimer = 0;

                        }else{

                        	$('#idErrorMessage').html("Data-Relation : Only PDF File Allowed!");
					    	$('#idErrorModal').modal('show');
					    	ErrorTimer = 0;

                        }
                        // console.log(data);
                        getDocumentlist();
                        $('#filePdf').val('');
                        
                    }
                });
            }
        }
    });



});