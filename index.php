<?php

$accounts = [
    1001 => [
        "owner" => "Ahmed Hassan",
        "balance" => 5000,
        "transactions" => []
    ],
    1002 => [
        "owner" => "Mona Ali",
        "balance" => 3000,
        "transactions" => []
    ]
];






function create_Account($accounts, $accountId, $owner, $initialDeposit) { 

    // if account is exists 
    if (isset($accounts[$accountId])) {
        echo "Account $accountId already exists! <br>";
        return $accounts;
    }

    // if account is not exists - create account
    $accounts[$accountId] = [
        "owner" => $owner,
        "balance" => $initialDeposit,
        "transactions" => ["Deposit: $initialDeposit"]
    ];

    echo "Account $accountId created for $owner <br>";

    return $accounts;
}

// $accounts = create_Account($accounts, 1003, "Sherif", 2000);




function deposit(&$accounts, $accountId, $amount){

    if (isset($accounts[$accountId])) {
        
        $accounts[$accountId]["balance"] += $amount;

       
        $accounts[$accountId]["transactions"][] = "Deposit: $amount";

        echo "تم إيداع $amount في حساب $accountId الرصيد الجديد: " . $accounts[$accountId]["balance"] . "<br>";
    } else {
        echo "الحساب $accountId مش موجود! <br>";
    }
}

// deposit($accounts, 1001, 500);


function withdraw(&$accounts, $accountId, $amount){

    if (isset($accounts[$accountId])) {

        if ($accounts[$accountId]["balance"] < $amount) {
            echo "رصيد غير كافي! رصيدك الحالي: " . $accounts[$accountId]["balance"] . "<br>";
            return;
        }

        $accounts[$accountId]["balance"] -= $amount;
        $accounts[$accountId]["transactions"][] = "withdraw: $amount";

        echo "تم سحب $amount من حساب $accountId الرصيد الجديد: " . $accounts[$accountId]["balance"] . "<br>";

    } else {
        echo "الحساب $accountId مش موجود! <br>";
    }
}

// withdraw($accounts, 1001, 50000);


function transferMoney(&$accounts, $fromId, $toId,$amount){

        
    if (!isset($accounts[$fromId])) {
        echo "The sender's account is undefined. ==> $formId <==  <br>";
        return;
    }
    if (!isset($accounts[$toId])) {
        echo "The recipient's account is not undefined. ==> $toId <==  <br>";
        return;
    }

    $accounts[$fromId]["balance"] -= $amount;
    $accounts[$fromId]["transactions"][] = "Transfer Out: -$amount to $toId";

    $accounts[$toId]["balance"] += $amount;
    $accounts[$toId]["transactions"][] = "Transfer In: +$amount from $fromId";

    echo "تم تحويل $amount من $fromId لـ $toId <br>";

    return $accounts;


}

// transferMoney($accounts,1001,1002,20);

function getBalance($accounts, $accountId){

    if (isset($accounts[$accountId])) {
        echo $accounts[$accountId]["balance"];
    } else {
        echo "the account is not defined !";
    }
}

// getBalance($accounts,1001);


function getTransactionHistory($accounts,$accountId){

    if (isset($accounts[$accountId])) {
        echo $accounts[$accountId]["transactions"];
    } else {
        echo "the account is not defined !";
    }

}



echo "___________________________";
echo "<br/>";
echo "<pre>";
print_r($accounts);
echo "</pre>";
