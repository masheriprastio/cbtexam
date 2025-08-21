<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();
if (!isset($_SESSION['flash']))
    $_SESSION['flash'] = [];


function esc($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function flash_add($type, $msg)
{
    $_SESSION['flash'][] = ['t' => $type, 'm' => $msg];
}
function flash_dump()
{
    if (empty($_SESSION['flash']))
        return;
    foreach ($_SESSION['flash'] as $f) {
        $clr = $f['t'] === 'ok' ? '#16a34a' : ($f['t'] === 'warn' ? '#f59e0b' : '#ef4444');
        echo '<div class="panel" style="border-left:4px solid ' . $clr . '">' . esc($f['m']) . '</div>';
    }
    $_SESSION['flash'] = [];
}
?>