$(document).ready(function(){

    // $(document).bind("contextmenu",function(e){
    //     return false;
    // });

    var ErrorTimer = setInterval(timerIncrement, 1000);
    function timerIncrement(){
        ErrorTimer++;
        console.log(ErrorTimer);
        if(ErrorTimer == 3){
            $('#modalerrorhandler').modal('hide');
            $('#dataloading').modal('hide');
            $('#confirmedLock').modal('hide');
            $('#modalforapprovalstatus').modal('hide');
        }
    }

    // $('#dataloadingTitle').html("Please Wait!");
    // $('#dataloading').modal('show');
    idbudgetsignatory();
    idYear();
    idmonthlybudgetlist();

    function idmonthlybudgetlist(){

        var idYearNum     = $('#idYearNum').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthly.php',
            data:   { master_key: "idmonthlybudgetlist", idYearNum: idYearNum },
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idmonthlybudgetlist').empty();
                $('#idmonthlybudgetlist').append(data);
                $('[data-bs-toggle="tooltip"]').tooltip("hide");
                ErrorTimer = 0;

            }

        });

    }

    function idbudgetsignatory(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "idbudgetsignatory" },
            success: function(data){
                // alert(data);
                // console.log(data);
                var getData = data.split('*+*+*');
                $('#budgetcutoff').html(getData[3]);
                // $('#idmonthlybudgetlist').append(data);
                // $('[data-bs-toggle="tooltip"]').tooltip("hide");
                // ErrorTimer = 0;

            }
        });

    }

    $('#idYear').on('change',function(){

        var idYear   = $('#idYear').val();
        $('#idYearNum').html(idYear);
        idmonthlybudgetlist();

    });

    function idYear() {

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_masterfileQuery.php',
            data:   { master_key: "idYearBudget"},
            success: function(data){
                // alert(data);
                // console.log(data);
                $('#idYear').empty();
                $('#idYear').append(data);
            }

        });

    }

    $('#idNewBudgetMonth').on('click',function(){

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_monthly.php',
            data:   { master_key: "newmonthlybudget" },
            success: function(data){
                // alert(data);
                var getData = data.split('*+*+*');
                if(getData[0] === "success"){

                    $('#dataloadingTitle').html('Successfully Created<br/>'+getData[1]+' Budget');
                    $('#dataloading').modal('show');
                    idmonthlybudgetlist();

                }else if(getData[0] === "duplicate"){

                    $('#modalerrorhandlermessage').html('Data-Relation : Duplicate is not allowed, '+getData[1]+'!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = 0;

                }else if(getData[0] === "cutoff"){

                    $('#modalerrorhandlermessage').html('Data-Relation : Sorry, Budget Proposal Allocation for '+getData[1]+' is already CUT-OFF!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = -1;

                }else if(getData[0] === "signatorychecker"){

                    $('#modalerrorhandlermessage').html('Data-Relation : Sorry, Please configure your Budget Signatory!');
                    $('#modalerrorhandler').modal('show');
                    ErrorTimer = -1;

                }

            }

        });
            
    });


    $('#idmonthlybudgetlist').on('click','a',function(){

        var mbudgetInfo     = $(this).attr('id').split('*+*+*');
        var mbudgetKey      = mbudgetInfo[0];
        var bmh_id          = mbudgetInfo[1];
        var bmh_monthName   = mbudgetInfo[2];
        var bmh_year        = mbudgetInfo[3];
        var bmh_branchID    = mbudgetInfo[4];
        var bmh_compID      = mbudgetInfo[5];
        var bmh_depID       = mbudgetInfo[6];
        var bmh_status      = mbudgetInfo[7];
        var bmh_monthNum    = mbudgetInfo[8];
        var bmh_createdBy   = mbudgetInfo[9];
        var bmh_position    = mbudgetInfo[10];
        var bmh_approvedBy  = mbudgetInfo[11];
        var totalallocation = mbudgetInfo[12];
        var budgetcreated   = mbudgetInfo[13];

        if(mbudgetKey === "addDetails"){

            $.ajax({
                type:   'POST',
                url:    '../assets/hris.php/core_budget_monthly.php',
                data:   { master_key: "idmonthlybudgetlistaddDetails", bmh_id:bmh_id, bmh_monthName:bmh_monthName, bmh_year:bmh_year, 
                        bmh_branchID:bmh_branchID, bmh_compID:bmh_compID, bmh_depID:bmh_depID, bmh_status:bmh_status, bmh_monthNum:bmh_monthNum, 
                        bmh_createdBy:bmh_createdBy, bmh_position:bmh_position, bmh_approvedBy:bmh_approvedBy },
                success: function(data){
                    // alert(data);
                    // console.log(data);
                    if(data === "newallocation"){
                        window.open("budget_monthlyProposalOverview.php#" + bmh_monthName + bmh_year, "_self");
                    }else{
                        $('#modalerrorhandlermessage').html('Data-Relation : Sorry, Budget Proposal Allocation is already CUT-OFF!');
                        $('#modalerrorhandler').modal('show');
                        ErrorTimer = 0;
                    }
                    
                }
            });

        }else if(mbudgetKey === "printDetails"){

            $.ajax({
                type:   'POST',
                url:    '../assets/hris.php/core_budget_monthly.php',
                data:   { master_key: "idmonthlybudgetlistprintDetails", bmh_id:bmh_id, bmh_monthName:bmh_monthName, bmh_year:bmh_year, 
                        bmh_branchID:bmh_branchID, bmh_compID:bmh_compID, bmh_depID:bmh_depID, bmh_status:bmh_status, bmh_monthNum:bmh_monthNum, 
                        bmh_createdBy:bmh_createdBy, bmh_position:bmh_position, bmh_approvedBy:bmh_approvedBy, budgetcreated:budgetcreated },
                success: function(data){
                    // alert(data);
                    // console.log(data);
                    window.open("../reports/printbudgetMonthly.php#" + bmh_monthName + bmh_year, "_blank");
                }
            });

        }else if(mbudgetKey === "forapproval"){

            $('#modalforapprovalstatusTitle').html('Data-Relation : Please wait, Budget is for Approval Status');
            $('#modalforapprovalstatus').modal('show');
            ErrorTimer = 0;

        }
            
    });


    





});