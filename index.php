<?php
declare(strict_types=1);

require_once __DIR__ . '/date_tester.php';

$now = new DateTime();
$defaultInvoiceDate = (clone $now)->modify('-1 month')->format('F j, Y');
$defaultDueDate = (clone $now)->modify('+2 months')->format('F j, Y');

$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$errors = [];
$results = null;

if ($isPost) {
    $invoiceValue = $_POST['invoice_date'] ?? '';
    $dueValue = $_POST['due_date'] ?? '';
    $invoiceInputIsText = is_string($invoiceValue);
    $dueInputIsText = is_string($dueValue);
    $invoiceInput = $invoiceInputIsText ? $invoiceValue : '';
    $dueInput = $dueInputIsText ? $dueValue : '';
} else {
    $invoiceInputIsText = true;
    $dueInputIsText = true;
    $invoiceInput = $defaultInvoiceDate;
    $dueInput = $defaultDueDate;
}

if ($isPost) {
    $invoiceDate = null;
    $dueDate = null;

    if (!$invoiceInputIsText) {
        $errors[] = 'Invoice date must be a text value.';
    } elseif (trim($invoiceInput) === '') {
        $errors[] = 'Invoice date is required.';
    } else {
        try {
            $invoiceDate = parseDateInput($invoiceInput, 'Invoice date');
        } catch (InvalidArgumentException $exception) {
            $errors[] = $exception->getMessage();
        }
    }

    if (!$dueInputIsText) {
        $errors[] = 'Due date must be a text value.';
    } elseif (trim($dueInput) === '') {
        $errors[] = 'Due date is required.';
    } else {
        try {
            $dueDate = parseDateInput($dueInput, 'Due date');
        } catch (InvalidArgumentException $exception) {
            $errors[] = $exception->getMessage();
        }
    }

    if ($invoiceDate !== null && $dueDate !== null) {
        if ($dueDate <= $invoiceDate) {
            $errors[] = 'Due date must be later than invoice date.';
        } else {
            $currentDate = new DateTime();
            $results = [
                'Invoice date' => $invoiceDate->format('F j, Y'),
                'Due date' => $dueDate->format('F j, Y'),
                'Current date' => $currentDate->format('F j, Y'),
                'Current time' => $currentDate->format('g:i:s a'),
                'Due date message' => createDueDateMessage($currentDate, $dueDate),
            ];
        }
    }
}

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Date Tester</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.5;
            margin: 2rem auto;
            max-width: 42rem;
            padding: 0 1rem;
        }
        label {
            display: block;
            font-weight: bold;
            margin-top: 1rem;
        }
        input[type="text"] {
            box-sizing: border-box;
            margin-top: 0.25rem;
            padding: 0.5rem;
            width: 100%;
        }
        button {
            margin-top: 1rem;
            padding: 0.5rem 1rem;
        }
        table {
            border-collapse: collapse;
            margin-top: 1rem;
            width: 100%;
        }
        th, td {
            border: 1px solid #999;
            padding: 0.5rem;
            text-align: left;
        }
        th {
            background: #eee;
        }
        .error {
            background: #fff0f0;
            border: 1px solid #b00020;
            color: #8b0018;
            padding: 0.75rem 1rem;
        }
    </style>
</head>
<body>
    <h1>Date Tester</h1>
    <p>Enter dates in a format PHP can understand, such as <em>July 11, 2014</em> or <em>2014-07-11</em>.</p>

    <?php if ($errors !== []): ?>
        <div class="error" role="alert">
            <strong>Please correct the following:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= escape($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="invoice_date">Invoice date</label>
        <input
            type="text"
            id="invoice_date"
            name="invoice_date"
            value="<?= escape($invoiceInput) ?>"
            required
        >

        <label for="due_date">Due date</label>
        <input
            type="text"
            id="due_date"
            name="due_date"
            value="<?= escape($dueInput) ?>"
            required
        >

        <button type="submit">Submit</button>
    </form>

    <?php if ($results !== null): ?>
        <h2>Results</h2>
        <table>
            <thead>
                <tr>
                    <th scope="col">Label</th>
                    <th scope="col">Value</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $label => $value): ?>
                    <tr>
                        <th scope="row"><?= escape($label) ?></th>
                        <td><?= escape($value) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
