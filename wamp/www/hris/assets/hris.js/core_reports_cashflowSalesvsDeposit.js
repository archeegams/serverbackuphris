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

    $('#dataloadingTitle').html("Please Wait!");
    $('#dataloading').modal('show');
    idMonthName();
    idYear();
    listofmasterfilecompany();
    idcashFlowbranchlist();

    function listofmasterfilecompany() {

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "listofmasterfilecompany"},
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#listofmasterfilecompany').empty();
                $('#listofmasterfilecompany').append(data);
                
            }

        });

    }

    function idMonthName() {
        var idMonthNumName = $('#idMonthNumName').html();
        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "idMonthName"},
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idMonthName').empty();
                $('#idMonthName').append(data);
                $('#idMonthName').val(idMonthNumName);
                
            }

        });

    }

     function idYear() {

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "idYear"},
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idYear').empty();
                $('#idYear').append(data);
            }

        });

    }

    $('#listofmasterfilecompany').change(function(){

        $('#dataloadingTitle').html("Please Wait!");
        $('#dataloading').modal('show');
        idcashFlowbranchlist();

    });


    $('#idMonthName').on('change',function(){

        $('#dataloadingTitle').html("Please Wait!");
        $('#dataloading').modal('show');
        var idMonthName    = $('#idMonthName').children(":selected").attr("id");
        $('#idMonthNum').html(idMonthName);
        idcashFlowbranchlist();

    });

    $('#idYear').on('change',function(){

        $('#dataloadingTitle').html("Please Wait!");
        $('#dataloading').modal('show');
        var idYear   = $('#idYear').val();
        $('#idYearNum').html(idYear);
        idcashFlowbranchlist();

    });


    function idcashFlowbranchlist(){

        // var pdTempStart  = new Date($('#idPeriodDate').val());
        // var getmonthStart    = pdTempStart.getMonth() + 1;
        // var idPeriodDate     = pdTempStart.getFullYear()+'-'+getmonthStart+'-'+pdTempStart.getDate();
        var idPeriodDate    = $('#idPeriodDate').children(":selected").attr("id");
        var listofmasterfilecompany       = $('#listofmasterfilecompany').children(":selected").attr("id");
        var idMonthNum      = $('#idMonthNum').html();
        var idYearNum       = $('#idYearNum').html();
        var listofmasterfilecompanyName   = $('#listofmasterfilecompany').val();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_reports_cashflowSalesvsDeposit.php',
            data:   { master_key: "idcashFlowbranchlist", idPeriodDate: idPeriodDate, listofmasterfilecompany:listofmasterfilecompany, 
                    listofmasterfilecompanyName:listofmasterfilecompanyName, idMonthNum:idMonthNum, idYearNum:idYearNum, },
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
        var Rlistofmasterfilecompany          = $('#listofmasterfilecompany').children(":selected").attr("id");
        var RlistofmasterfilecompanyName      = $('#listofmasterfilecompany').val();
        var svsdInfo            = $(this).attr('id').split('*+*+*');
        var svsd_Key            = svsdInfo[0];
        var Rbranch_id          = svsdInfo[1];
        var Rbranch_name        = svsdInfo[2];
        var Rbranch_FirstDay    = svsdInfo[3];
        var Rbranch_LastDay     = svsdInfo[4];
        
        if(svsd_Key === "viewDetails"){

            $.ajax({
                type:   'POST',
                url:    '../assets/hris.php/core_reports_cashflowSalesvsDeposit.php',
                data:   { master_key: "idcashFlowbranchlistViewDetails", Rlistofmasterfilecompany:Rlistofmasterfilecompany, RlistofmasterfilecompanyName:RlistofmasterfilecompanyName, 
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
            url:    '../assets/hris.php/core_reports_cashflowSalesvsDeposit.php',
            data:   { master_key: "confirmedunLockEvent", svsdse_id: svsdse_id },
            success: function(data){
                
                $('#dataloadingTitle').html(data);
                $('#dataloading').modal('show');
                $('#confirmedunLock').modal('hide');
                idcashFlowbranchlist();
            }

        });

    });



});