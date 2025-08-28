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

	    }
   	}


   	showlistofmasterfilehmoquotation();
   	selectlistofmasterfilemaxlimit();

   	function selectlistofmasterfilemaxlimit(){

		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfileQuery.php',
	        data:{ 	master_key:"selectlistofmasterfilemaxlimit" },
	        success: function(data) {
	        	$('#hmoq_limID').empty();
                $('#hmoq_limID').append(data);
	        }
	    });

	}

   	function showlistofmasterfilehmoquotation() {
   		
   		var searchquotation = $('#searchquotation').val();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_hmoQuotation.php',
			data: 	{ master_key: "showlistofmasterfilehmoquotation", searchquotation: searchquotation },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#showlistofmasterfilehmoquotation').empty();
				$('#showlistofmasterfilehmoquotation').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});

   	}

   	$('#searchquotation').on('input',function(){

		showlistofmasterfilehmoquotation();

	});

	
	$('#idNewBenefitsHMOButton').on('click', function(){

		$('#modalhmoquotationTitle').html('New Quotation');
		$('#quo_id').html('0');
		$('#quo_withoutfee').val('');
		$('#quo_withvat').val('0');
		$('#quo_monthly').val('0');
		$('#quo_status').val('active');
		$('#modalhmoquotation').modal('show');
	   		
   	});


   	$('#showlistofmasterfilehmoquotation').on('click','a',function(){

   		var arrquotation 	= $(this).attr('id').split('*+*+*');
   		var quo_key 		= arrquotation[0];
   		var quo_id 			= arrquotation[1];
   		var quo_particular 	= arrquotation[2];
   		var quo_roomboard 	= arrquotation[3];
   		var hmoq_limID 		= arrquotation[4];
   		var quo_withoutfee 	= arrquotation[5];
   		var quo_withvat 	= arrquotation[6];
   		var quo_monthly 	= arrquotation[7];
   		var quo_status 		= arrquotation[8];
   		var quo_count 		= arrquotation[9];

   		if(quo_key === "edit"){

			$('#modalhmoquotationTitle').html('Quotation : '+quo_particular+', '+quo_roomboard+', max limit of '+hmoq_limID);
			$('#quo_id').html(quo_id);
			$('#quo_particular').val(quo_particular);
			$('#quo_roomboard').val(quo_roomboard);
			$('#hmoq_limID').val(hmoq_limID);
			$('#quo_withoutfee').val(quo_withoutfee);
			$('#quo_withvat').val(quo_withvat);
			$('#quo_monthly').val(quo_monthly);
			$('#quo_status').val(quo_status);
			$('#modalhmoquotation').modal('show');

   		}else if(quo_key === "remove"){

   			if(quo_count == 0){
   				$('#modalhmoquotationConfirmationRemoveID').html(quo_id);
				$('#modalhmoquotationConfirmationRemoveTitle').html('Quotation : '+quo_particular+', '+quo_roomboard+', <br/>max limit of '+hmoq_limID);
				$('#modalhmoquotationConfirmationRemove').modal('show');
   			}else{
   				$('#modalerrorhandlermessage').html('Data-Relation : I apologize, but you are not permitted to remove');
				$('#modalerrorhandler').modal('show');
				ErrorTimer = 0;
   			}

   		}
	   		
   	});

   	$('#modalhmoquotationConfirmationRemoveEvent').on('click', function(){

   		var quo_id = $('#modalhmoquotationConfirmationRemoveID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_hmoQuotation.php',
			data: 	{ master_key: "modalhmoquotationConfirmationRemoveEvent", quo_id: quo_id },
			success: function(data){
				
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
		        $('#modalhmoquotationConfirmationRemove').modal('hide');
		        showlistofmasterfilehmoquotation();
			}

		});

   	});




   	$('#modalhmoquotationSave').on('click', function(){

   		var quo_id 			= $('#quo_id').html();
		var quo_particular 	= $('#quo_particular').val();
		var quo_roomboard 	= $('#quo_roomboard').val();
		var quo_maxlimit 	= $('#hmoq_limID').children(":selected").attr("id");
		var quo_maxlimitNm 	= $('#hmoq_limID').val();
		var quo_withoutfee 	= $('#quo_withoutfee').val();
		var quo_withvat 	= $('#quo_withvat').val();
		var quo_monthly 	= $('#quo_monthly').val();
		var quo_status 		= $('#quo_status').val();

		if(quo_particular === "" || quo_particular == null || quo_roomboard === "" || quo_roomboard == null 
				|| quo_maxlimit === "" || quo_maxlimit == null || quo_withoutfee === "" || quo_withoutfee == 0
					|| quo_withvat === "" || quo_withvat == 0 || quo_monthly === "" || quo_monthly == 0 
						|| quo_status === "" || quo_status == null ){

			$('#modalerrorhandlermessage').html('Data-Relation : please complete the requirements');
			$('#modalerrorhandler').modal('show');
			ErrorTimer = 0;

		}else{

			$('#modalhmoquotationConfirmationTitle').html('Quotation : '+quo_particular+', '+quo_roomboard+',<br/>max limit of '+quo_maxlimitNm);
			$('#modalhmoquotationConfirmation').modal('show');

		}

   	});

   	$('#modalhmoquotationConfirmationEvent').on('click',function(){

   		var quo_id 			= $('#quo_id').html();
		var quo_particular 	= $('#quo_particular').val();
		var quo_roomboard 	= $('#quo_roomboard').val();
		var quo_maxlimit 	= $('#hmoq_limID').children(":selected").attr("id");
		var quo_withoutfee 	= $('#quo_withoutfee').val();
		var quo_withvat 	= $('#quo_withvat').val();
		var quo_monthly 	= $('#quo_monthly').val();
		var quo_status 		= $('#quo_status').val();

   		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfile_hmoQuotation.php',
			data: 	{ master_key: "modalhmoquotationConfirmationEvent", quo_id:quo_id, quo_particular:quo_particular, 
					quo_roomboard:quo_roomboard, quo_maxlimit:quo_maxlimit, quo_withoutfee:quo_withoutfee, quo_withvat:quo_withvat, 
					quo_monthly:quo_monthly, quo_status:quo_status,},
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#modalhmoquotationConfirmation').modal('hide');
	        	if(data === "success"){

	        		$('#dataloadingTitle').html('Successfully Transmitted');
					$('#dataloading').modal('show');
					$('#modalhmoquotation').modal('hide');
					showlistofmasterfilehmoquotation();

	        	}else if(data === "duplicate"){

	        		$('#modalerrorhandlermessage').html('Data-Relation : duplicate are not allowed');
					$('#modalerrorhandler').modal('show');
					ErrorTimer = 0;

	        	}else if(data === "altered"){

	        		$('#dataloadingTitle').html('Successfully Altered');
					$('#dataloading').modal('show');
					$('#modalhmoquotation').modal('hide');
					showlistofmasterfilehmoquotation();

	        	}

			}

		});
	   		
   	});


   	$('#quo_withoutfee').on('input', function() {
		getmonthlyfee();
	});

   	function getmonthlyfee(){
		var quo_withoutfee 	= $('#quo_withoutfee').val();
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_masterfile_hmoQuotation.php',
	        data:{ 	master_key:"getmonthlyfee", quo_withoutfee:quo_withoutfee },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	var data = data.split('*+*+*');
                $('#quo_withvat').val(data[0])
                $('#quo_monthly').val(data[1])
	        }
	    });
	}
   	

});