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

   	$('#dataloadingTitle').html("Please Wait!");
	$('#dataloading').modal('show');

   	listofmasterfilecompany();

   	function listofmasterfilecompany() {
   		
   		var searchmasterfilecompany = $('#searchmasterfilecompany').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_company.php',
			data: 	{ master_key: "listofmasterfilecompany", searchmasterfilecompany: searchmasterfilecompany },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#listofmasterfilecompany').empty();
				$('#listofmasterfilecompany').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#searchmasterfilecompany').on('input',function(){

		listofmasterfilecompany();

	});

	
	$('#idmcomptypeNewbtn').on('click', function(){

		$('#showmasterfilecompanymodalTitle').html('New Company');
		$('#mcomp_id').html('0');
		$('#mcomp_particular').val('');
		$('#mcomp_status').val('active');
		$('#showmasterfilecompanymodal').modal('show');
	   		
   	});


   	$('#listofmasterfilecompany').on('click','a',function(){

   		var mcompype 			= $(this).attr('id').split('*+*+*');
   		var mcomp_Key 			= mcompype[0];
   		var mcomp_id 			= mcompype[1];
   		var mcomp_particular 	= mcompype[2];
   		var mcomp_historycnt 	= mcompype[3];
   		var mcomp_status 		= mcompype[4];

   		if(mcomp_Key === "edit"){

   			$('#mcomp_id').html(mcomp_id);
			$('#showmasterfilecompanymodalTitle').html('Company : '+mcomp_particular);
			$('#mcomp_particular').val(mcomp_particular);
			$('#mcomp_status').val(mcomp_status);
			$('#showmasterfilecompanymodal').modal('show');

   		}else if(mcomp_Key === "remove"){

   			if(mcomp_historycnt == 0){

   				$('#showmasterfilecompanymodalConfirmationRemoveID').html(mcomp_id);
				$('#showmasterfilecompanymodalConfirmationRemoveTitle').html('Company : '+mcomp_particular);
				$('#showmasterfilecompanymodalConfirmationRemove').modal('show');

   			}else{

   				$('#idErrorMessage').html('Data-Relation : not Allowed to Remove!');
				$('#idErrorModal').modal('show');
				ErrorTimer = 0;

   			}

   		}
	   		
   	});

   	$('#showmasterfilecompanymodalConfirmationRemoveEvent').on('click', function(){

   		var mcomp_id = $('#showmasterfilecompanymodalConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_company.php',
			data: 	{ master_key: "showmasterfilecompanymodalConfirmationRemoveEvent", mcomp_id: mcomp_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#showmasterfilecompanymodalConfirmationRemove').modal('hide');
		        listofmasterfilecompany();
			}

		});

   	});




   	$('#showmasterfilecompanymodalSave').on('click', function(){

   		var mcomp_id 		= $('#mcomp_id').html();
		var mcomp_particular = $('#mcomp_particular').val();
		var mcomp_status 	= $('#mcomp_status').val();

		if(mcomp_particular === "" || mcomp_status === "" || mcomp_status == null){

			$('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

		}else{

			$('#showmasterfilecompanymodalConfirmationTitle').html('Back Name : '+mcomp_particular);
			$('#showmasterfilecompanymodalConfirmation').modal('show');

		}

   	});

   	$('#showmasterfilecompanymodalConfirmationEvent').on('click',function(){

   		var mcomp_id 		= $('#mcomp_id').html();
		var mcomp_particular = $('#mcomp_particular').val();
		var mcomp_status 	= $('#mcomp_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_company.php',
			data: 	{ master_key: "showmasterfilecompanymodalConfirmationEvent", mcomp_id:mcomp_id, 
					mcomp_particular:mcomp_particular, mcomp_status:mcomp_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#showmasterfilecompanymodalConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#showmasterfilecompanymodal').modal('hide');
					listofmasterfilecompany();

	        	}else if(data === "duplicate"){

	        		$('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
					$('#idErrorModal').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#showmasterfilecompanymodal').modal('hide');
					listofmasterfilecompany();

	        	}

			}

		});
	   		
   	});


   	

});