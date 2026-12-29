<?php

// Small functions that many views share

function pictureUrl(?string $picture): string
{
    return $picture ? 'uploads/pictures/' . $picture : 'assets/img/default.svg';
}

// Options of a <select>. The saved value stays selected.
function options(array $values, string $selected): string
{
    $html = '';

    foreach ($values as $value) {
        $html .= '<option value="' . htmlspecialchars($value) . '"' . ($value === $selected ? ' selected' : '') . '>'
            . htmlspecialchars($value) . '</option>';
    }

    return $html;
}

function badge(string $status): string
{
    $class = strtolower(str_replace(' ', '-', $status));
    return '<span class="status-badge ' . htmlspecialchars($class) . '">' . htmlspecialchars($status) . '</span>';
}

function showDate(string $date): string
{
    return date('d M Y', strtotime($date));
}

function showTime(array $row): string
{
    return date('h:i A', strtotime($row['start_time'])) . ' - ' . date('h:i A', strtotime($row['end_time']));
}

function showStars(int $rating): string
{
    $stars = '';

    for ($i = 1; $i <= 5; $i++) {
        $stars .= $i <= $rating ? '★' : '☆';
    }

    return $stars;
}
