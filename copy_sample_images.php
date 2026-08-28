<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdminAuth();

$sourceDir = ROOT_PATH . '/assets/images/';
$targetDir = DOCTOR_UPLOAD_PATH;

$copied = [];
$errors = [];

// Patterns to copy (doc images and profile placeholders)
$patterns = [
    $sourceDir . 'doc*.png',
    $sourceDir . 'doc*.jpg',
    $sourceDir . 'profile_pic.png',
    $sourceDir . 'doc1.png'
];

foreach ($patterns as $pattern) {
    foreach (glob($pattern) as $file) {
        $filename = basename($file);
        $dest = $targetDir . $filename;
        if (file_exists($dest)) {
            continue; // skip existing
        }
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        if (copy($file, $dest)) {
            $copied[] = $filename;
        } else {
            $errors[] = $filename;
        }
    }
}

?>
<div style="padding: 2rem;">
    <h2>Copy Sample Doctor Images</h2>
    <?php if (!empty($copied)): ?>
        <div style="background:#e6ffed;padding:1rem;margin-bottom:1rem;border-radius:6px;">
            <strong>Copied files:</strong>
            <ul>
                <?php foreach ($copied as $c): ?>
                    <li><?php echo htmlspecialchars($c); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div style="background:#ffe6e6;padding:1rem;margin-bottom:1rem;border-radius:6px;">
            <strong>Failed to copy:</strong>
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (empty($copied) && empty($errors)): ?>
        <p>No sample images found to copy or all files already exist.</p>
    <?php endif; ?>

    <p><a href="doctors_list.php">Back to Doctors List</a></p>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
