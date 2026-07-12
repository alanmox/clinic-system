<?php
require_once __DIR__ . '/config/config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Debug Info</title>
</head>
<body>
    <h1>ClinicCare Debug Page</h1>
    <table border="1" cellpadding="10" style="border-collapse:collapse;">
        <tr>
            <th>PHP Version</th>
            <td><?= PHP_VERSION ?></td>
        </tr>
        <tr>
            <th>HTTP_HOST</th>
            <td><?= htmlspecialchars($_SERVER['HTTP_HOST'] ?? 'NOT SET') ?></td>
        </tr>
        <tr>
            <th>DOCUMENT_ROOT</th>
            <td><?= htmlspecialchars($_SERVER['DOCUMENT_ROOT'] ?? 'NOT SET') ?></td>
        </tr>
        <tr>
            <th>__DIR__</th>
            <td><?= htmlspecialchars(__DIR__) ?></td>
        </tr>
        <tr>
            <th>Calculated Project Root</th>
            <td><?= htmlspecialchars(realpath(__DIR__)) ?></td>
        </tr>
        <tr>
            <th>Calculated subDir</th>
            <td>
                <?php
                $documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
                $projectRoot = str_replace('\\', '/', realpath(__DIR__));
                $subDir = '';
                if (!empty($documentRoot) && stripos($projectRoot, $documentRoot) === 0) {
                    $subDir = substr($projectRoot, strlen($documentRoot));
                }
                echo htmlspecialchars($subDir);
                ?>
            </td>
        </tr>
        <tr>
            <th>APP_URL Constant</th>
            <td><?= htmlspecialchars(APP_URL) ?></td>
        </tr>
        <tr>
            <th>Expected CSS Link URL</th>
            <td><?= htmlspecialchars(APP_URL . '/assets/css/style.css') ?></td>
        </tr>
        <tr>
            <th>File exists check (style.css)</th>
            <td><?= file_exists(__DIR__ . '/assets/css/style.css') ? 'YES' : 'NO' ?></td>
        </tr>
    </table>
</body>
</html>
