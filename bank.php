<?php
include("Account.php");
include("Customer.php");

$accounts = [
    new Account("20489446", "Checking", -20),
    new Account("20148896", "Savings", 380),
    new Account("55100999", "Emergency Fund", 1500),
    new Account("77642022", "Investment", 9200)
];

$customer = new Customer("Jean", "Malit", $accounts);
?>
<!DOCTYPE html>
<html>
<head>
    <title>VEZMONT BANK</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display');

        html, body {
            height: 100%;
            margin: 0;
            background: #0b1d33; 
            color: #d1d5db;
            font-family: 'Roboto', Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .bankbox {
            width: 800px;
            height: 600px;
            background: rgba(255, 255, 255, 0.12);
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        h2 img {
            width: 180px;
            margin-bottom: 20px;
        }

        h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0 0 25px 0;
            color: #e5e7eb;
            text-align: left;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 1.2rem;
        }

        th {
            padding: 12px 10px;
            border-bottom: 2px solid #4b5563;
            color: #a3aab6;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            text-align: left;
        }

        td {
            padding: 14px 10px;
            border-bottom: 1px solid #374151;
            text-align: left;
        }

        .credit {
            color: #89c5e1;
            font-weight: 600;
        }

        .overdrawn {
            color: #fff653;
            font-weight: 600;
        }

        @media (max-width: 850px) {
            .bankbox {
                width: 95%;
                height: auto;
                padding: 30px 20px;
            }

            h3 {
                font-size: 1.4rem;
            }

            table {
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>

<div class="bankbox">

    <h2>
        <img src="img/Vezmont.png" alt="Vezmont Bank Logo">
    </h2>

    <h3>Name: <?php echo $customer->getFullName(); ?></h3>

    <table>
        <tr>
            <th>Account Number</th>
            <th>Account Type</th>
            <th>Balance (₱)</th>
        </tr>

        <?php foreach ($customer->accounts as $account): ?>
            <?php
                $class = ($account->balance >= 0) ? "credit" : "overdrawn";
            ?>
            <tr>
                <td><?php echo $account->number; ?></td>
                <td><?php echo $account->type; ?></td>
                <td class="<?php echo $class; ?>">
                    ₱<?php echo number_format($account->balance, 2); ?>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>

</div>

</body>
</html>
