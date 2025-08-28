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
            $('#confirmedLock').modal('hide');
        }
    }

    // $('#dataloadingTitle').html("Please Wait!");
    // $('#dataloading').modal('show');
    // idMonthName();
    // idYear();
    idCompany();
    idcashFlowbranchlist();

    function idCompany() {

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "idCompany"},
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idCompany').empty();
                $('#idCompany').append(data);
                
            }

        });

    }

    // function idMonthName() {
    //     var idMonthNumName = $('#idMonthNumName').html();
    //     $.ajax({
    //         type:   'POST',
    //         url:    '../assets/hris.php/core_masterfileQuery.php',
    //         data:   { master_key: "idMonthName"},
    //         success: function(data){
    //             // alert(data);
    //             // console.log(data);
    //             $('#idMonthName').empty();
    //             $('#idMonthName').append(data);
    //             $('#idMonthName').val(idMonthNumName);
                
    //         }

    //     });

    // }

    // function idYear() {

    //     $.ajax({
    //         type:   'POST',
    //         url:    '../assets/hris.php/core_masterfileQuery.php',
    //         data:   { master_key: "idYear"},
    //         success: function(data){
    //             // alert(data);
    //             // console.log(data);
    //             $('#idYear').empty();
    //             $('#idYear').append(data);
    //         }

    //     });

    // }

    $('#idCompany').change(function(){

        // $('#dataloadingTitle').html("Please Wait!");
        // $('#dataloading').modal('show');
        idcashFlowbranchlist();

    });


    $('#ta_periodStart').on('change',function(){

        // $('#dataloadingTitle').html("Please Wait!");
        // $('#dataloading').modal('show');
        idcashFlowbranchlist();

    });

    $('#ta_periodEnd').on('change',function(){

        // $('#dataloadingTitle').html("Please Wait!");
        // $('#dataloading').modal('show');
        idcashFlowbranchlist();

    });


    function idcashFlowbranchlist(){

        var pdTempStart     = new Date($('#ta_periodStart').val());
        var getmonthStart   = pdTempStart.getMonth() + 1;
        var ta_periodStart  = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

        var pdTempEnd       = new Date($('#ta_periodEnd').val());
        var getmonthEnd     = pdTempEnd.getMonth() + 1;
        var ta_periodEnd    = pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

        var idCompany       = $('#idCompany').children(":selected").attr("id");
        var idCompanyName   = $('#idCompany').val();

        if(idCompany != 0){
            $('#dataloadingTitle').html("Please Wait!");
            $('#dataloading').modal('show');
        }

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_reports_cashflowSalesvsDepositRange.php',
            data:   { master_key: "idcashFlowbranchlist", idCompany:idCompany, idCompanyName:idCompanyName, 
                    ta_periodStart:ta_periodStart, ta_periodEnd:ta_periodEnd, },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idcashFlowbranchlist').empty();
                $('#idcashFlowbranchlist').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;

            }

        });

    }


    $('#idcashFlowbranchlist').on('click','a',function(){

        // var pdTempStart              = new Date($('#idPeriodDate').val());
        // var getmonthStart                = pdTempStart.getMonth() + 1;
        // var idPeriodDate                 = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

        // var pdTempStart     = new Date($('#ta_periodStart').val());
        // var getmonthStart   = pdTempStart.getMonth() + 1;
        // var ta_periodStart  = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();

        // var pdTempEnd       = new Date($('#ta_periodEnd').val());
        // var getmonthEnd     = pdTempEnd.getMonth() + 1;
        // var ta_periodEnd    = pdTempEnd.getFullYear()+'-'+getmonthEnd+'-'+pdTempEnd.getDate();

        var RidCompany          = $('#idCompany').children(":selected").attr("id");
        var RidCompanyName      = $('#idCompany').val();
        var svsdInfo            = $(this).attr('id').split('*+*+*');
        var svsd_Key            = svsdInfo[0];
        var Rbranch_id          = svsdInfo[1];
        var Rbranch_name        = svsdInfo[2];
        var Rbranch_FirstDay    = svsdInfo[3];
        var Rbranch_LastDay     = svsdInfo[4];
        
        if(svsd_Key === "viewDetails"){

            $.ajax({
                type:   'POST',
                url:    '../assets/hris.php/core_reports_cashflowSalesvsDepositRange.php',
                data:   { master_key: "idcashFlowbranchlistViewDetails", RidCompany:RidCompany, RidCompanyName:RidCompanyName, 
                        Rbranch_id:Rbranch_id, Rbranch_name:Rbranch_name, Rbranch_FirstDay:Rbranch_FirstDay, 
                        Rbranch_LastDay:Rbranch_LastDay },
                success: function(data){
                    // alert(data);
                    // console.log(data);
                    window.open("reports_cashflowSalesvsDepositDetails.php#" + Rbranch_id, "_blank");
                }
            });

        }
            

            
    });


    $('#confirmedunLockEvent').on('click', function(){

        var svsdse_id = $('#confirmedunLockID').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_reports_cashflowSalesvsDepositRange.php',
            data:   { master_key: "confirmedunLockEvent", svsdse_id: svsdse_id },
            success: function(data){
                
                $('#dataloadingTitle').html(data);
                $('#dataloading').modal('show');
                $('#confirmedunLock').modal('hide');
                idcashFlowbranchlist();
            }

        });

    });






















    

    
    $('#idModalNewCSFSave').on('click', function(){

        var svsd_id         = $('#svsd_id').html();
        var mcfh_id         = $('#mcfh_id').html();
        var svsd_branchID   = $('#svsd_branchID').html();
        var svsd_amount     = $('#svsd_amount').val();
        var idModalNewCSFTitle  = $('#idModalNewCSFTitle').html();


        if(svsd_amount == 0 || svsd_amount === "" || svsd_amount == null || svsd_amount == "0.00"){

            $('#idErrorMessage').html('Data-Relation : Empty fields not Allowed!');
            $('#idErrorModal').modal('show');
            ErrorTimer = 0;

        }else{

            $('#idModalNewCSFConfirmationTitle').html(idModalNewCSFTitle+' with the Amount of '+svsd_amount);
            $('#idModalNewCSFConfirmation').modal('show');

        }

    });

    $('#idModalNewCSFConfirmationEvent').on('click',function(){

        var svsd_id         = $('#svsd_id').html();
        var mcfh_id         = $('#mcfh_id').html();
        var svsd_branchID   = $('#svsd_branchID').html();
        var svsd_amount     = $('#svsd_amount').val();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_reports_cashflowSalesvsDepositRange.php',
            data:   { master_key: "idModalNewCSFConfirmationEvent", svsd_id:svsd_id, mcfh_id:mcfh_id, svsd_branchID:svsd_branchID, 
                    svsd_amount:svsd_amount, },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idModalNewCSFConfirmation').modal('hide');
                if(data === "success"){

                    $('#dataloadingTitle').html('Successfully Transmitted');
                    $('#dataloading').modal('show');
                    $('#idModalNewCSF').modal('hide');
                    idcashFlowbranch();

                }else if(data === "duplicate"){

                    $('#idErrorMessage').html('Data-Relation : Duplicate not Allowed!');
                    $('#idErrorModal').modal('show');
                    ErrorTimer = 0;

                }else if(data === "altered"){

                    $('#dataloadingTitle').html('Successfully Altered');
                    $('#dataloading').modal('show');
                    $('#idModalNewCSF').modal('hide');
                    idcashFlowbranch();

                }

            }

        });
            
    });




























    // function edep_compID(){

    //  $.ajax({
    //         type:    'POST',
    //         url:     '../assets/hris.php/core_masterfileQuery.php',
    //         data:{   master_key:"idCompany", },
    //         success: function(data) {
    //          $('#edep_compID').empty();
    //             $('#edep_compID').append(data);
    //         }
    //     });

    // }

    // $('#edep_compID').on('change',function(){

    //  idcashFlowbranch();

    // });

    // function edep_mdepID(){

    //  $.ajax({
    //         type:    'POST',
    //         url:     '../assets/hris.php/core_masterfileQuery.php',
    //         data:{   master_key:"idDeparment", },
    //         success: function(data) {
    //          $('#edep_mdepID').empty();
    //             $('#edep_mdepID').append(data);
    //         }
    //     });

    // }

    // function edep_mdivID(){

    //  var edep_compID = $('#edep_compID').children(":selected").attr("id");
    //  $.ajax({
    //         type:    'POST',
    //         url:     '../assets/hris.php/core_reports_cashflowSalesvsDepositRange.php',
    //         data:{   master_key:"edep_mdivID", edep_compID:edep_compID },
    //         success: function(data) {
    //          $('#edep_mdivID').empty();
    //             $('#edep_mdivID').append(data);
    //         }
    //     });

    // }

    

    // // $('#idSearchDepartment').on('input',function(){

    // //   idcashFlowbranch();

    // // });

    
    // $('#idNewDepartmentButton').on('click', function(){

    //  var edep_compID = $('#edep_compID').children(":selected").attr("id");

    //  if(edep_compID == 0){

    //      $('#idErrorMessage').html('Data-Relation : Please select Company!');
    //      $('#idErrorModal').modal('show');
    //      ErrorTimer = 0;

    //  }else{

    //      edep_mdivID();
    //      edep_mdepID();
    //      $('#idModalNewCSFTitle').html('New Department');
    //      $('#svsdID').html('0');
    //      $('#edep_mdepID').val('Select Your Department');
    //      $('#edep_status').val('active');
    //      document.getElementById("edep_mdepID").disabled = false;
    //      $('#idModalNewCSF').modal('show');
    //  }
            
            
    // });


    

    // $('#idModalNewCSFConfirmationRemoveEvent').on('click', function(){

    //  var svsdID = $('#idModalNewCSFConfirmationRemoveID').html();

    //  $.ajax({
    //      type:   'POST',
    //      url:    '../assets/hris.php/core_reports_cashflowSalesvsDepositRange.php',
    //      data:   { master_key: "idModalNewCSFConfirmationRemoveEvent", svsdID: svsdID },
    //      success: function(data){
                
    //          $('#dataloadingTitle').html(data);
    //          $('#dataloading').modal('show');
    //          ErrorTimer = 0;
    //          $('#idModalNewCSFConfirmationRemove').modal('hide');
    //          idcashFlowbranch();
    //      }

    //  });

    // });




    

   

    

});