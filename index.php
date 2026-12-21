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
        "transactions" => [1,2,3]
    ]
];

function account_exists($accounts, $accountId){
    return isset($accounts[$accountId]);
}

function create_Account($accounts, $accountId, $owner, $initialDeposit) { 
    if (account_exists($accounts, $accountId)) {
        echo "Account $accountId already exists! <br>";
        return $accounts;   
    }

    $accounts[$accountId] = [
        "owner" => $owner,
        "balance" => $initialDeposit,
        "transactions" => ["Deposit: $initialDeposit"]
    ];

    echo "Account $accountId created for $owner <br>";
    return $accounts;
}

function deposit(&$accounts, $accountId, $amount){
    if (account_exists($accounts, $accountId)) {
        $accounts[$accountId]["balance"] += $amount;
        $accounts[$accountId]["transactions"][] = "Deposit: $amount";
        echo "تم إيداع $amount في حساب $accountId الرصيد الجديد: " . $accounts[$accountId]["balance"] . "<br>";
    } else {
        echo "الحساب $accountId مش موجود! <br>";
    }
}

function withdraw(&$accounts, $accountId, $amount){
    if (account_exists($accounts, $accountId)) {
        if ($accounts[$accountId]["balance"] < $amount) {
            echo "رصيد غير كافي! رصيدك الحالي: " . $accounts[$accountId]["balance"] . "<br>";
            return;
        }

        $accounts[$accountId]["balance"] -= $amount;
        $accounts[$accountId]["transactions"][] = "Withdraw: $amount";
        echo "تم سحب $amount من حساب $accountId الرصيد الجديد: " . $accounts[$accountId]["balance"] . "<br>";
    } else {
        echo "الحساب $accountId مش موجود! <br>";
    }
}

function transferMoney(&$accounts, $fromId, $toId, $amount){
    if (!account_exists($accounts, $fromId)) {
        echo "The sender's account is undefined. ==> $fromId <== <br>";
        return;
    }
    if (!account_exists($accounts, $toId)) {
        echo "The recipient's account is undefined. ==> $toId <== <br>";
        return;
    }
    if ($accounts[$fromId]["balance"] < $amount) {
        echo "رصيد غير كافي للتحويل! رصيدك الحالي: " . $accounts[$fromId]["balance"] . "<br>";
        return;
    }

    $accounts[$fromId]["balance"] -= $amount;
    $accounts[$fromId]["transactions"][] = "Transfer Out: -$amount to $toId";

    $accounts[$toId]["balance"] += $amount;
    $accounts[$toId]["transactions"][] = "Transfer In: +$amount from $fromId";

    echo "تم تحويل $amount من $fromId لـ $toId <br>";
}

function getBalance($accounts, $accountId){
    if (account_exists($accounts, $accountId)) {
        echo "رصيد حساب $accountId: " . $accounts[$accountId]["balance"] . "<br>";
    } else {
        echo "the account is not defined ! <br>";
    }
}

function getTransactionHistory($accounts, $accountId){
    if (account_exists($accounts, $accountId)) {
        $transaction_history = $accounts[$accountId]["transactions"];

        if (empty($transaction_history)) {
            echo "لا توجد عمليات حتى الآن <br>";
            return;
        }

        foreach ($transaction_history as $key => $value) {
            echo $key . " <====> " . $value . "<br />";
        }
    } else {
        echo "the account is not defined ! <br>";
    }
}

function calculateTotalBalance($accounts){
    $total_balance = 0;
    foreach ($accounts as $account) {
        $total_balance += $account["balance"];
    }
    return $total_balance;
}

function displayAccounts($accounts){
    foreach ($accounts as $id => $account) {
        $trans = empty($account["transactions"]) ? "لا يوجد" : implode(", ", $account["transactions"]);
        echo "ID: $id | owner ==> " . $account["owner"] . " | balance ==> " . $account["balance"] . " | transactions ==> " . $trans . "<br />";
    }
}

// ===== التجربة =====
$accounts = create_Account($accounts, 1003, "Sherif", 2000);
deposit($accounts, 1001, 500);
withdraw($accounts, 1001, 50000);
transferMoney($accounts, 1001, 1002, 20);
getBalance($accounts, 1001);
getTransactionHistory($accounts, 1001);
echo "إجمالي رصيد البنك: " . calculateTotalBalance($accounts) . "<br>";

echo "___________________________<br/>";
displayAccounts($accounts);

echo "___________________________<br/>";
echo "<pre>";
print_r($accounts);
echo "</pre>";