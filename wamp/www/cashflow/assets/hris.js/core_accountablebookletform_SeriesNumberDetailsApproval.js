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

   	$('#dataloading').modal('show');
   	shInformation();
   	idNewSeriesNumberList();

   	function shInformation() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberDetailsApproval.php',
			data: 	{ master_key: "shInformation" },
			success: function(data){
				// alert(data);
				// console.log(data);
				var shInformation = data.split('*+*+*');
				$('#sh_serial').html(shInformation[0]);
				$('#sh_periodDate').html(shInformation[1]);
				$('#shInformationCompany').html(shInformation[2]);
				$('#shd_shID').html(shInformation[3]);
				$('#sn_compID').html(shInformation[4]);
				$('#sn_branchID').html(shInformation[5]);
				$('#sn_periodDate').html(shInformation[6]);
				$('#shd_counter').html(shInformation[7]);
				$('#shtmnumber').html(shInformation[8]);
				$('#sn_createdBy').html(shInformation[9]);
			}

		});

   	}

   	function idNewSeriesNumberList() {

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberDetailsApproval.php',
			data: 	{ master_key: "idNewSeriesNumberList", },
			success: function(data){
				// alert(data);
				// console.log(data);
				var idSeriesNumberList = data.split('#*#*#');
				$('#idNewSeriesNumberList').empty();
				$('#idNewSeriesNumberList').append(idSeriesNumberList[0]);
				$('#shd_generated').html(idSeriesNumberList[1]);
				$('[data-bs-toggle="tooltip"]').tooltip("hide");
				ErrorTimer = 0;
			}

		});
	}

	$('#idNewSeriesNumberList').on('click','button',function(){

   		var shdInformation 		= $(this).attr('id').split('*+*+*');
   		var shKey 				= shdInformation[0];
   		var shdID 				= shdInformation[1];
   		var shID 				= shdInformation[2];
   		var shd_maID 			= shdInformation[3];
   		var shd_seriesPrefix 	= shdInformation[4];
   		var shd_seriesStart 	= shdInformation[5];
   		var shd_seriesEnd 		= shdInformation[6];
   		var shd_maParticular 	= shdInformation[7];

   		if(shKey === "confirmation"){

			$('#sn_shdID').html(shdID);
			$('#sn_maID').html(shd_maID);
			$('#sn_seriesPrefix').html(shd_seriesPrefix);
			$('#sn_seriesStart').html(shd_seriesStart);
			$('#sn_seriesEnd').html(shd_seriesEnd);
			$('#idNewSeriesNumberGenerationTitle').html("SERIES NUMBER GENERATION");
			$('#idNewSeriesNumberGenerationForm').html(shd_maParticular);
			$('#idNewSeriesNumberGenerationSeries').html("Series # "+shd_seriesStart+'-'+shd_seriesEnd);
			$('#idNewSeriesNumberGeneration').modal('show');

   		}else if(shKey === "generated"){

			$('#dataloadingTitle').html("Already Generate Series Number");
			$('#dataloading').modal('show');
			ErrorTimer = 0;

   		}
	   		
   	});

   	$('#idNewSeriesNumberGenerationSave').on('click', function(){

   		var shd_shID 		= $('#shd_shID').html();
   		var sn_compID 		= $('#sn_compID').html();
   		var sn_branchID 	= $('#sn_branchID').html();
   		var sn_periodDate 	= $('#sn_periodDate').html();
   		var sn_createdBy 	= $('#sn_createdBy').html();
   		var sn_shdID 		= $('#sn_shdID').html();
   		var sn_maID 		= $('#sn_maID').html();
   		var sn_seriesPrefix = $('#sn_seriesPrefix').html();
   		var sn_seriesStart 	= $('#sn_seriesStart').html();
   		var sn_seriesEnd 	= $('#sn_seriesEnd').html();
   		$('#dataloadingTitle').html("Please Wait!");
   		$('#dataloading').modal('show');

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberDetailsApproval.php',
			data: 	{ master_key: "idNewSeriesNumberGenerationSave", shd_shID:shd_shID, sn_compID:sn_compID, sn_branchID:sn_branchID, 
					sn_periodDate:sn_periodDate, sn_createdBy:sn_createdBy, sn_shdID:sn_shdID, sn_maID:sn_maID, 
					sn_seriesPrefix:sn_seriesPrefix, sn_seriesStart:sn_seriesStart, sn_seriesEnd:sn_seriesEnd, },
			success: function(data){
				// alert(data);
				$('#dataloadingTitle').html(data);
				ErrorTimer = 0;
		        $('#idNewSeriesNumberGeneration').modal('hide');
		        idNewSeriesNumberList();
			}
		});

   	});


	$('#idNewSeriesNumberPostedBtn').on('click', function(){

   		var shd_counter 	= $('#shd_counter').html();
   		var shd_generated 	= $('#shd_generated').html();

   		if(shd_counter != shd_generated){

   			$('#idErrorMessage').html('Data-Relation : Please complete eneration before Posting!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

   		}else{

   			$('#idNewSeriesNumberPostingTitle').html('Series Number Posting is Ready');
			$('#idNewSeriesNumberPosting').modal('show');
   		}
			
   	});

	$('#idNewSeriesNumberPostingSave').on('click', function(){

   		var shd_shID = $('#shd_shID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberDetailsApproval.php',
			data: 	{ master_key: "idNewSeriesNumberPostingSave", shd_shID: shd_shID },
			success: function(data){
				// alert(data);
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewSeriesNumberUnlock').modal('hide');
		        window.open("accountablebookletform_SeriesNumberApproval.php", "_self");
			}
		});

   	});

	$('#idNewSeriesNumberUnlockBtn').on('click', function(){

   		var shtmnumber = $('#shtmnumber').html();

   		if(shd_shID == 0){

   			$('#idErrorMessage').html('Data-Relation : Please complete eneration before Posting!');
			$('#idErrorModal').modal('show');
			ErrorTimer = 0;

   		}else{

   			$('#idNewSeriesNumberUnlockTitle').html('Unlock  is Ready');
   			$('#idNewSeriesNumberUnlockTitle').html('Unlock '+shtmnumber+' is Ready');
			$('#idNewSeriesNumberUnlock').modal('show');
   		}
			
   	});

	$('#idNewSeriesNumberUnlockSave').on('click', function(){

   		var shd_shID = $('#shd_shID').html();

		$.ajax({
			type: 	'POST',
			url: 	'../assets/hris.php/core_accountablebookletform_SeriesNumberDetailsApproval.php',
			data: 	{ master_key: "idNewSeriesNumberUnlockSave", shd_shID: shd_shID },
			success: function(data){
				// alert(data);
				$('#dataloadingTitle').html(data);
				$('#dataloading').modal('show');
				ErrorTimer = 0;
		        $('#idNewSeriesNumberUnlock').modal('hide');
		        window.open("accountablebookletform_SeriesNumberApproval.php", "_self");
			}
		});

   	});


});