<?php
declare(strict_types=1);

/**
 * Parse a user-entered date and reject values PHP only partially normalized.
 */
function parseDateInput(string $input, string $label): DateTime
{
    try {
        $date = new DateTime(trim($input));
    } catch (Exception $exception) {
        throw new InvalidArgumentException(
            $label . ' must be a valid date.',
            0,
            $exception
        );
    }

    $parseErrors = DateTime::getLastErrors();
    if (
        $parseErrors !== false
        && ($parseErrors['warning_count'] > 0 || $parseErrors['error_count'] > 0)
    ) {
        throw new InvalidArgumentException($label . ' must be a valid date.');
    }

    return $date;
}

/**
 * Compare the due date to today and report the full calendar difference.
 */
function createDueDateMessage(DateTime $currentDate, DateTime $dueDate): string
{
    $difference = $currentDate->diff($dueDate);
    $duration = sprintf(
        '%d years, %d months, and %d days',
        $difference->y,
        $difference->m,
        $difference->d
    );

    if ($difference->invert === 1) {
        return 'This invoice is ' . $duration . ' overdue.';
    }

    return 'This invoice is due in ' . $duration . '.';
}
