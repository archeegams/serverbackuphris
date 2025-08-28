<?php 
    
    session_start();
    include("conn_master.php");
    date_default_timezone_set("Asia/Manila");
    $createdAt          = date('Y/m/d H:i:s');
    $master_key         = $_POST["master_key"];
    $applicant_id       = $_SESSION['applicant_id'];
    // $config_area         = $_SESSION['config_area'];
    $hris_EmpID         = $_SESSION['hris_EmpID'];
    $configCategory     = $_SESSION['config_category'];
    $svsd_createdBy     = $_SESSION['hris_EmpID'];
    $svsd_createdAt     = date('Y/m/d H:i:s');
    $svsd_modifiedBy    = $_SESSION['hris_EmpID'];
    $svsd_modifiedAt    = date('Y/m/d H:i:s');
    $svsd_branchID      = $_SESSION['branch_id'];
    $svsd_periodDate    = date('Y-m-d');
    $svsd_todayDate     = date('Y-m-d');


    if($master_key === 'svsdDetaillist'){

        $RidCompany         = $_SESSION['RidCompany'];
        $RidCompanyName     = $_SESSION['RidCompanyName'];
        $Rbranch_id         = $_SESSION['Rbranch_id'];
        $Rbranch_name       = $_SESSION['Rbranch_name'];
        $Rbranch_FirstDay   = date('Y-m-d', strtotime($_SESSION['Rbranch_FirstDay']));
        $Rbranch_LastDay    = date('Y-m-d', strtotime($_SESSION['Rbranch_LastDay']));
        $Amount_FirstDay    = date('Y-m-d', strtotime($_SESSION['Rbranch_FirstDay']));
        $Amount_LastDay     = date('Y-m-d', strtotime($_SESSION['Rbranch_LastDay']));
        $ArrayCount         = 0;

        echo '
            <thead>
                <tr style="background-color: #eef0f7 !important;">
                    <th class="text-center" width="5%">DATE</th>
                    <th class="text-center">BEG. BAL.</th>';

                    $getcfhBankID       = '';
                    $q_cfhBankHeader    = "SELECT * FROM masterfile_cashflowheader WHERE mcfh_status='active' and mcfh_groupby IN ('bank') 
                                        order by mcfh_groupby asc";
                    $r_cfhBankHeader    = mysqli_query($confinance,$q_cfhBankHeader) or die(mysql_error());
                    $d_cfhBankHeader    = mysqli_num_rows($r_cfhBankHeader);
                    if($d_cfhBankHeader > 0 ){
                        while($d_cfhBankHeader = mysqli_fetch_assoc($r_cfhBankHeader)) {
                            $getcfhBankID = $getcfhBankID.', '.$d_cfhBankHeader['mcfh_id'];
                        }
                    }
                    $getBankID      = substr($getcfhBankID, 1);
                    $bankIDArray    = array_map('intval', explode(',', $getBankID));
                    $bankIDSelected = implode("','", $bankIDArray);


                    $getBankNameID  = '';
                    $q_svsddBank    = "SELECT DISTINCT(svsd_mbnID) as svsdBandkID FROM cashflowheader_svsddetails WHERE svsd_branchID='$Rbranch_id' 
                                    and svsd_mcfhID in ('$bankIDSelected') and 
                                    DATE_FORMAT(svsd_periodDate, '%Y-%m-%d') between '$Rbranch_FirstDay' and '$Rbranch_LastDay' order by svsd_mbnID asc";
                    $r_svsddBank    = mysqli_query($confinance,$q_svsddBank) or die(mysql_error());
                    $d_svsddBank    = mysqli_num_rows($r_svsddBank);
                    if($d_svsddBank > 0 ){
                        while($d_svsddBank = mysqli_fetch_assoc($r_svsddBank)) {

                            $svsd_mbnID     = $d_svsddBank['svsdBandkID'];
                            $getBankNameID  = $getBankNameID.', '.$d_svsddBank['svsdBandkID'];
                            $q_bankName  = "SELECT * FROM masterfile_bankname WHERE mbn_id='$svsd_mbnID'";
                            $r_bankName  = mysqli_query($confinance,$q_bankName) or die(mysql_error());
                            $d_bankName  = mysqli_num_rows($r_bankName);
                            if($d_bankName > 0 ){
                                while($d_bankName = mysqli_fetch_assoc($r_bankName)) {

                                    $mbn_abbreviation   = $d_bankName['mbn_abbreviation'];
                                    $ArrayCount         = $ArrayCount + 1;
                                    echo '
                                        <th class="text-center" width="9%">'.strtoupper($mbn_abbreviation).'</th>
                                    ';

                                }
                            }else{

                                echo '
                                    <th class="text-center" width="9%">UNKNOWN BANK</th>
                                ';
                            }
                                
                        }
                    }

                    $getBankNID         = substr($getBankNameID, 1);
                    $BankNIDArray       = array_map('intval', explode(',', $getBankNID));
                    $BankNIDSelected    = implode("','", $BankNIDArray);

                    $getcfhOtherID      = '';
                    $q_mcashFlowHeader  = "SELECT * FROM masterfile_cashflowheader WHERE mcfh_status='active' and mcfh_groupby NOT IN ('bank') 
                                        order by mcfh_groupby asc";
                    $r_mcashFlowHeader  = mysqli_query($confinance,$q_mcashFlowHeader) or die(mysql_error());
                    $d_mcashFlowHeader  = mysqli_num_rows($r_mcashFlowHeader);
                    if($d_mcashFlowHeader > 0 ){
                        while($d_mcashFlowHeader = mysqli_fetch_assoc($r_mcashFlowHeader)) {

                            $mcfh_id            = $d_mcashFlowHeader['mcfh_id'];
                            $mcfh_particular    = $d_mcashFlowHeader['mcfh_particular'];

                            $q_svsddCount   = "SELECT COUNT(*) FROM cashflowheader_svsddetails WHERE svsd_branchID='$Rbranch_id' and svsd_mcfhID='$mcfh_id' and 
                                            DATE_FORMAT(svsd_periodDate, '%Y-%m-%d') between '$Rbranch_FirstDay' and '$Rbranch_LastDay'"; 
                            $r_svsddCount   = mysqli_query($confinance,$q_svsddCount) or die(mysql_error());
                            $d_svsddCount   = mysqli_fetch_row($r_svsddCount);
                            $svsddTotalCnt  = $d_svsddCount[0];

                            if($svsddTotalCnt != 0){
                                $getcfhOtherID = $getcfhOtherID.', '.$mcfh_id;
                                echo '
                                    <th class="text-center" width="9%">'.strtoupper($mcfh_particular).'</th>
                                ';
                            }
                                
                        }
                    }
                    $getOtherID      = substr($getcfhOtherID, 1);
                    $OtherIDArray    = array_map('intval', explode(',', $getOtherID));
                    $OtherIDSelected = implode("','", $OtherIDArray);

                echo '<th class="text-center">END. BAL.</th>
                </tr>
            </thead>
        ';


        while (strtotime($Rbranch_FirstDay) <= strtotime($Rbranch_LastDay)) {

            $periodDate = date("Y-m-d", strtotime($Rbranch_FirstDay));

            $q_cfhsvsdBegEn = "SELECT * FROM cashflowheader_svsdbeginend WHERE svsdse_branchID='$Rbranch_id' and 
                            DATE_FORMAT(svsdse_periodDate, '%Y-%m-%d')='$periodDate'";
            $r_cfhsvsdBegEn = mysqli_query($confinance,$q_cfhsvsdBegEn) or die(mysql_error());
            $d_cfhsvsdBegEn = mysqli_num_rows($r_cfhsvsdBegEn);
            if($d_cfhsvsdBegEn > 0 ){
                while($d_cfhsvsdBegEn = mysqli_fetch_assoc($r_cfhsvsdBegEn)) {
                    $svsdse_balanceBeginning    = number_format($d_cfhsvsdBegEn['svsdse_balanceBeginning'], 2);
                    $svsdse_balanceEnding       = number_format($d_cfhsvsdBegEn['svsdse_balanceEnding'], 2);
                }
            }else{
                $svsdse_balanceBeginning    = "0.00";
                $svsdse_balanceEnding       = "0.00";
            }

            echo '<tr>';
                echo '<td class="text-center">'.$periodDate.'</td>';
                echo '<td class="text-center" width="9%">'.$svsdse_balanceBeginning.'</td>';

                if($ArrayCount == 1){

                    $q_svsdAmountTotal  = "SELECT SUM(svsd_amount) FROM cashflowheader_svsddetails WHERE svsd_branchID='$Rbranch_id' and 
                                        DATE_FORMAT(svsd_periodDate, '%Y-%m-%d')='$periodDate' and svsd_mbnID='$BankNIDSelected'"; 
                    $r_svsdAmountTotal  = mysqli_query($confinance,$q_svsdAmountTotal) or die(mysql_error());
                    $d_svsdAmountTotal  = mysqli_fetch_row($r_svsdAmountTotal);
                    $svsdAmountTotal    = $d_svsdAmountTotal[0];

                    if($svsdAmountTotal === null || $svsdAmountTotal == 0){

                        echo '
                            <td class="text-center" width="9%"></td>
                        ';

                    }else{

                        echo '
                            <td class="text-center" width="9%">'.number_format($svsdAmountTotal, 2).'</td>
                        ';

                    } 

                }else{

                    $svsd_mbankNameID = explode("','", $BankNIDSelected);

                    for ($i=0; $i < $ArrayCount; $i++) {

                        $svsd_mbnIDSelected = $svsd_mbankNameID[$i];
                        $q_svsdAmountTotal  = "SELECT SUM(svsd_amount) FROM cashflowheader_svsddetails WHERE svsd_branchID='$Rbranch_id' and 
                                            DATE_FORMAT(svsd_periodDate, '%Y-%m-%d')='$periodDate' and svsd_mbnID='$svsd_mbnIDSelected'"; 
                        $r_svsdAmountTotal  = mysqli_query($confinance,$q_svsdAmountTotal) or die(mysql_error());
                        $d_svsdAmountTotal  = mysqli_fetch_row($r_svsdAmountTotal);
                        $svsdAmountTotal    = $d_svsdAmountTotal[0];

                        if($svsdAmountTotal === null || $svsdAmountTotal == 0){

                            echo '
                                <td class="text-center" width="9%"></td>
                            ';

                        }else{

                            echo '
                                <td class="text-center" width="9%">'.number_format($svsdAmountTotal, 2).'</td>
                            ';

                        }

                    }

                }
                        
                $q_mcfhAmount   = "SELECT * FROM masterfile_cashflowheader WHERE mcfh_id IN ('$OtherIDSelected')";
                $r_mcfhAmount   = mysqli_query($confinance,$q_mcfhAmount) or die(mysql_error());
                $d_mcfhAmount   = mysqli_num_rows($r_mcfhAmount);
                if($d_mcfhAmount > 0 ){
                    while($d_mcfhAmount = mysqli_fetch_assoc($r_mcfhAmount)) {

                        $mcfh_id            = $d_mcfhAmount['mcfh_id'];

                        $q_cfhsvsdDetails   = "SELECT * FROM cashflowheader_svsddetails WHERE svsd_branchID='$Rbranch_id' and 
                                            DATE_FORMAT(svsd_periodDate, '%Y-%m-%d')='$periodDate' and svsd_mcfhID='$mcfh_id'";
                        $r_cfhsvsdDetails   = mysqli_query($confinance,$q_cfhsvsdDetails) or die(mysql_error());
                        $d_cfhsvsdDetails   = mysqli_num_rows($r_cfhsvsdDetails);
                        if($d_cfhsvsdDetails > 0 ){
                            while($d_cfhsvsdDetails = mysqli_fetch_assoc($r_cfhsvsdDetails)) {
                                $svsd_amount = number_format($d_cfhsvsdDetails['svsd_amount'],2);
                            }
                        }else{
                            $svsd_amount = '';
                        }

                        echo '
                            <td class="text-center" width="9%">'.$svsd_amount.'</td>
                        ';
                            

                    }
                }

                echo '<td class="text-center" width="9%">'.$svsdse_balanceEnding.'</td>';
            echo '</tr>';

            $Rbranch_FirstDay = date ("Y-m-d", strtotime("+1 day", strtotime($Rbranch_FirstDay)));

        }

        echo '*+*+*';
        $totalBankAmount    = 0;

        if($ArrayCount == 1){

            echo '<tr>';

            $q_bankName  = "SELECT * FROM masterfile_bankname WHERE mbn_id='$BankNIDSelected'";
            $r_bankName  = mysqli_query($confinance,$q_bankName) or die(mysql_error());
            $d_bankName  = mysqli_num_rows($r_bankName);
            if($d_bankName > 0 ){
                while($d_bankName = mysqli_fetch_assoc($r_bankName)) {
                    echo '
                        <td>'.strtoupper($d_bankName['mbn_particular']).'</td>
                    ';
                }
            }else{
                echo '
                    <td>UNKNOWN BANK</td>
                ';
            }

            $q_svsdAmountTotal  = "SELECT SUM(svsd_amount) FROM cashflowheader_svsddetails WHERE svsd_status='confirmed' and svsd_branchID='$Rbranch_id' 
                                and (DATE_FORMAT(svsd_periodDate, '%Y-%m-%d') between '$Amount_FirstDay' and '$Amount_LastDay') and 
                                svsd_mbnID='$BankNIDSelected'"; 
            $r_svsdAmountTotal  = mysqli_query($confinance,$q_svsdAmountTotal) or die(mysql_error());
            $d_svsdAmountTotal  = mysqli_fetch_row($r_svsdAmountTotal);
            $svsdAmountTotal    = $d_svsdAmountTotal[0];
            if($svsdAmountTotal === null || $svsdAmountTotal == 0){
                echo '<td class="text-end">0.00</td>';
            }else{
                echo '
                    <td class="text-end">'.number_format($svsdAmountTotal, 2).'</td>
                ';

                $totalBankAmount = $totalBankAmount + $svsdAmountTotal;
            }

            echo '</tr>';

        }else{

            $svsd_mbankNameID = explode("','", $BankNIDSelected);

            for ($i=0; $i < $ArrayCount; $i++) {

                $svsd_mbnIDSelected = $svsd_mbankNameID[$i];

                echo '<tr>';

                $q_bankName  = "SELECT * FROM masterfile_bankname WHERE mbn_id='$svsd_mbnIDSelected'";
                $r_bankName  = mysqli_query($confinance,$q_bankName) or die(mysql_error());
                $d_bankName  = mysqli_num_rows($r_bankName);
                if($d_bankName > 0 ){
                    while($d_bankName = mysqli_fetch_assoc($r_bankName)) {
                        echo '
                            <td>'.strtoupper($d_bankName['mbn_particular']).'</td>
                        ';
                    }
                }else{
                    echo '
                        <td>UNKNOWN BANK</td>
                    ';
                }

                $q_svsdAmountTotal  = "SELECT SUM(svsd_amount) FROM cashflowheader_svsddetails WHERE svsd_status='confirmed' and svsd_branchID='$Rbranch_id' 
                                    and (DATE_FORMAT(svsd_periodDate, '%Y-%m-%d') between '$Amount_FirstDay' and '$Amount_LastDay') and 
                                    svsd_mbnID='$svsd_mbnIDSelected'"; 
                $r_svsdAmountTotal  = mysqli_query($confinance,$q_svsdAmountTotal) or die(mysql_error());
                $d_svsdAmountTotal  = mysqli_fetch_row($r_svsdAmountTotal);
                $svsdAmountTotal    = $d_svsdAmountTotal[0];
                if($svsdAmountTotal === null || $svsdAmountTotal == 0){
                    echo '<td class="text-end">0.00</td>';
                }else{
                    echo '
                        <td class="text-end">'.number_format($svsdAmountTotal, 2).'</td>
                    ';
                    $totalBankAmount = $totalBankAmount + $svsdAmountTotal;
                }

                echo '</tr>';
            }

        }

        $q_svsdPartialDepo  = "SELECT SUM(svsd_amount) FROM cashflowheader_svsddetails WHERE svsd_mcfhID='8' and svsd_status='confirmed' and 
                            svsd_branchID='$Rbranch_id' and (DATE_FORMAT(svsd_periodDate, '%Y-%m-%d') between '$Amount_FirstDay' and '$Amount_LastDay')"; 
        $r_svsdPartialDepo  = mysqli_query($confinance,$q_svsdPartialDepo) or die(mysql_error());
        $d_svsdPartialDepo  = mysqli_fetch_row($r_svsdPartialDepo);
        $svsdPartialDepo    = $d_svsdPartialDepo[0];
        echo '<tr>';
            echo '<td>Partial Deposit</td>';
            if($svsdPartialDepo === null || $svsdPartialDepo == 0){
                echo '<td class="text-end">0.00</td>';
            }else{
                echo '
                    <td class="text-end">'.number_format($svsdPartialDepo, 2).'</td>
                ';

                $totalBankAmount = $totalBankAmount + $svsdPartialDepo;
            }
        echo '</tr>';

        echo '
            <tr class="border-top border-top-dashed fs-15">
                <th scope="row">Total Amount</th>
                <th class="text-end">'.number_format($totalBankAmount,2).'</th>
            </tr>
            <tr class="border-top border-top-dashed fs-15">
                <th scope="row">Average per Day</th>
                <th class="text-end">'.number_format($totalBankAmount,2).'</th>
            </tr>
        ';

    }


    include("conn_close.php");
    
 ?>w