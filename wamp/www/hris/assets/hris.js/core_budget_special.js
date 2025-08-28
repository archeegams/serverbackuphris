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
    idYear();
    idbudgetsignatory();
    idmonthlybudgetlist();

    function idmonthlybudgetlist(){

        var idYearNum     = $('#idYearNum').html();

        $.ajax({
            type:   'POST',
            url:    '../assets/hris.php/core_budget_special.php',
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
            url:    '../assets/hris.php/core_budget_special.php',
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

                }

            }

        });
            
    });


    $('#idmonthlybudgetlist').on('click','a',function(){

        var mbudgetInfo     = $(this).attr('id').split('*+*+*');
        var mbudgetKey      = mbudgetInfo[0];
        var bsmh_id         = mbudgetInfo[1];
        var bsmh_monthName  = mbudgetInfo[2];
        var bsmh_year       = mbudgetInfo[3];
        var bsmh_branchID   = mbudgetInfo[4];
        var bsmh_compID     = mbudgetInfo[5];
        var bsmh_depID      = mbudgetInfo[6];
        var bsmh_status     = mbudgetInfo[7];
        var bsmh_monthNum   = mbudgetInfo[8];
        var bsmh_createdBy  = mbudgetInfo[9];
        var bsmh_position   = mbudgetInfo[10];
        var bsmh_approvedBy = mbudgetInfo[11];
        var totalallocation = mbudgetInfo[12];
        var budgetcreated   = mbudgetInfo[13];

        if(mbudgetKey === "addDetails"){

            $.ajax({
                type:   'POST',
                url:    '../assets/hris.php/core_budget_special.php',
                data:   { master_key: "idmonthlybudgetlistaddDetails", bsmh_id:bsmh_id, bsmh_monthName:bsmh_monthName, bsmh_year:bsmh_year, 
                        bsmh_branchID:bsmh_branchID, bsmh_compID:bsmh_compID, bsmh_depID:bsmh_depID, bsmh_status:bsmh_status, bsmh_monthNum:bsmh_monthNum, 
                        bsmh_createdBy:bsmh_createdBy, bsmh_position:bsmh_position, bsmh_approvedBy:bsmh_approvedBy },
                success: function(data){
                    // alert(data);
                    // console.log(data);
                    if(data === "newallocation"){
                        window.open("budget_monthlyProposalOverview.php#" + bsmh_monthName + bsmh_year, "_self");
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
                url:    '../assets/hris.php/core_budget_special.php',
                data:   { master_key: "idmonthlybudgetlistprintDetails", bsmh_id:bsmh_id, bsmh_monthName:bsmh_monthName, bsmh_year:bsmh_year, 
                        bsmh_branchID:bsmh_branchID, bsmh_compID:bsmh_compID, bsmh_depID:bsmh_depID, bsmh_status:bsmh_status, bsmh_monthNum:bsmh_monthNum, 
                        bsmh_createdBy:bsmh_createdBy, bsmh_position:bsmh_position, bsmh_approvedBy:bsmh_approvedBy, budgetcreated:budgetcreated },
                success: function(data){
                    // alert(data);
                    // console.log(data);
                    window.open("../reports/printbudgetMonthly.php#" + bsmh_monthName + bsmh_year, "_blank");
                }
            });

        }else if(mbudgetKey === "forapproval"){

            $('#modalforapprovalstatusTitle').html('Data-Relation : Please wait, Budget is for Approval Status');
            $('#modalforapprovalstatus').modal('show');
            ErrorTimer = 0;

        }
            
    });


});