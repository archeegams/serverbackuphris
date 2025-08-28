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

   	// $('#dataloading').modal('show');
   	// $('#dataloadingTitle').html('Please Wait!');
   	sn_maID();
   	sn_compID();
   	idSeriesNumberCount();

   	function sn_maID() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idAccountableForm" },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#sn_maID').empty();
				$('#sn_maID').append(data);
				ErrorTimer = 0;
			}

		});

   	}

   	function sn_compID() {
   	
		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_masterfileQuery.php',
			data: 	{ master_key: "idCompany", },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#sn_compID').empty();
				$('#sn_compID').append(data);
			}

		});

   	}

   	$('#sn_compID').change(function(){

		var comp_id = $(this).children(":selected").attr("id");
		$.ajax({
	        type: 	'POST',
	        url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberMonitoring.php',
	        data:{ 	master_key:"sn_branchID", comp_id:comp_id },
	        success: function(data) {
	        	// alert(data);
	        	// console.log(data);
	        	$('#sn_branchID').empty();
                $('#sn_branchID').append(data);
	        }
	    });
	    idSeriesNumberCount();

	});

	$('#sn_branchID').change(function(){

		idSeriesNumberCount();

	});

	$('#sn_maID').change(function(){

		idSeriesNumberCount();
		
	});

	$('#sn_returnremark').change(function(){

		idSeriesNumberCount();
		
	});

	$('#idSNSearch').on('input',function(){

		idSeriesNumberCount();

	});

	$('#sn_seriesPrefix').on('input',function(){

		idSeriesNumberCount();

	});

	
   	function idSeriesNumberCount() {
   		
   		var sn_seriesPrefix = $('#sn_seriesPrefix').val();
   		var sn_compID 		= $('#sn_compID').children(":selected").attr("id");
   		var sn_branchID 	= $('#sn_branchID').children(":selected").attr("id");
   		var sn_maID 		= $('#sn_maID').children(":selected").attr("id");
   		var sn_returnremark = $('#sn_returnremark').val();
   		var idSNSearch 		= $('#idSNSearch').val();
   		var sn_compName 	= $('#sn_compID').val();
   		var sn_branchName 	= $('#sn_branchID').val();
   		// if(sn_branchID != 0){

   		// 	$('#idCompanyBranchName').html(sn_compName+' '+ sn_branchName);
   		// }else{
   		// 	$('#idCompanyBranchName').html("Company Branch Name");
   		// }

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberMonitoring.php',
			data: 	{ master_key: "idSeriesNumberCount", sn_seriesPrefix:sn_seriesPrefix, sn_compID:sn_compID, 
					sn_branchID:sn_branchID, sn_maID:sn_maID, sn_returnremark:sn_returnremark, idSNSearch:idSNSearch,  },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#idSeriesNumberCount').html(data);
				idSeriesNumberList();
			}

		});

   	}

   	function idSeriesNumberList() {
   		
   		var idSeriesNumberCount = $('#idSeriesNumberCount').html();
   		var sn_seriesPrefix = $('#sn_seriesPrefix').val();
   		var sn_compID 		= $('#sn_compID').children(":selected").attr("id");
   		var sn_branchID 	= $('#sn_branchID').children(":selected").attr("id");
   		var sn_maID 		= $('#sn_maID').children(":selected").attr("id");
   		var sn_returnremark = $('#sn_returnremark').val();
   		var idSNSearch 		= $('#idSNSearch').val();
   		var sn_maName 		= $('#sn_maID').val();

   		if(idSNSearch === ""){

   			$('#idSeriesNumberList').empty();
			$('#idSeriesNumberList').append('<div class="acitivity-timeline acitivity-main" data-simplebar data-simplebar-auto-hide="true" data-simplebar-track="dark">'
	                                            +'<div>'
	                                                +'<div class="card rounded-0 border-bottom border-top border-dashed">'
	                                                    +'<div class="card rounded-0 border-0 shadow-none mb-0">'
	                                                        +'<div class="card-body">'
	                                                            +'<div class="text-center py-5">'
	                                                                +'<div class="spinner-border text-success" role="status">'
	                                                                    +'<span class="visually-hidden">Loading...</span>'
	                                                                +'</div>'
	                                                                +'<div class="mt-4">'
	                                                                    +'<h5 class="mt-2">" Please Wait! "</h5>'
	                                                                    +'<p class="text-muted mb-4"> Data-Relation : Retrieving Data from Server!.</p>'
	                                                                +'</div>'
	                                                            +'</div>'
	                                                        +'</div>'
	                                                    +'</div>'
	                                                +'</div>'
	                                            +'</div>'
	                                        +'</div>');
   		}
	   		

   		if(idSeriesNumberCount > 0){
   			
   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberMonitoring.php',
				data: 	{ master_key: "idSeriesNumberList", sn_seriesPrefix:sn_seriesPrefix, sn_compID:sn_compID, 
						sn_branchID:sn_branchID, sn_maID:sn_maID, sn_returnremark:sn_returnremark, idSNSearch:idSNSearch, 
						idSeriesNumberCount:idSeriesNumberCount, sn_maName:sn_maName },
				success: function(data){
					// alert(data);
					// console.log(data);
					$('#idSeriesNumberList').empty();
					$('#idSeriesNumberList').append(data);
					$('[data-bs-toggle="tooltip"]').tooltip("hide");
					ErrorTimer = 0;
				}
			});

   		}else{

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberMonitoring.php',
				data: 	{ master_key: "idSeriesNumberCountZero", idSeriesNumberCount:idSeriesNumberCount, idSNSearch:idSNSearch },
				success: function(data){
					// alert(data);
					// console.log(data);
					$('#idSeriesNumberList').empty();
					$('#idSeriesNumberList').append(data);
					$('[data-bs-toggle="tooltip"]').tooltip("hide");
					ErrorTimer = 0;
				}
			});
   		}
			
   	}

   	$('#idSeriesNumberList').on('click','a',function(){

   		var snDetials 		= $(this).attr('id').split('*+*+*');
   		var snKey 			= snDetials[0];
   		var snID 			= snDetials[1];
   		var snParticular 	= snDetials[2];

   		if(snKey === "missingcanceldetails"){

   			$('#snID').html(snID);
			$('#idModalmcDetailsTitle').html('Series Number : '+snParticular);
			$('#idModalmcDetails').modal('show');
			listofseriesremark();

   		}
	   		
   	});


   	function listofseriesremark() {

		var snrm_snID 	= $('#snID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberMonitoring.php',
			data: 	{ master_key: "listofseriesremark", snrm_snID:snrm_snID },
			success: function(data){
				// alert(data);
				// console.log(data);
				$('#listofseriesremark').empty();
				$('#listofseriesremark').append(data);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
			}

		});

   	}


   	$('#printMonitoring').on('click',function(){


   		var sn_seriesPrefix = $('#sn_seriesPrefix').val();
   		var sn_compID 		= $('#sn_compID').children(":selected").attr("id");
   		var sn_branchID 	= $('#sn_branchID').children(":selected").attr("id");
   		var sn_maID 		= $('#sn_maID').children(":selected").attr("id");
   		var sn_returnremark = $('#sn_returnremark').val();
   		var idSNSearch 		= $('#idSNSearch').val();
   		var sn_compName 	= $('#sn_compID').val();
   		var sn_branchName 	= $('#sn_branchID').val();


   		if(sn_compID == 0 || sn_compID == null
   			|| sn_branchID == 0 || sn_branchID == null
   				|| sn_maID == 0 || sn_maID == null){

   			$('#idErrorMessage').html('Data-Relation : Please select Company, Branch and Accountable Form!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

   		}else{

   			$.ajax({
				type: 	'POST',
				url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberMonitoring.php',
				data: 	{ master_key: "idSeriesNumberCount", sn_seriesPrefix:sn_seriesPrefix, sn_compID:sn_compID, 
						sn_branchID:sn_branchID, sn_maID:sn_maID, sn_returnremark:sn_returnremark, idSNSearch:idSNSearch },
				success: function(data){
					// alert(data);
					// console.log(data);
					window.open( "../reports/printseriesnumberMonitoring.php", "_blank");
				}

			});

   		}

	});



});