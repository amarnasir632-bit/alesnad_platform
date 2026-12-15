<?php
declare(strict_types=1);

// Temporary demo account for the public demo deployment only.
// render-start.sh runs this solely when RENDER_EXTERNAL_URL names the demo
// service. Delete this file and its render-start.sh hook with the demo.
// shortcut: hostname-scoped seed, replace with an env flag if the demo is renamed.

require_once dirname(__DIR__) . '/app/Support/env.php';
require_once dirname(__DIR__) . '/app/Support/logger.php';
require_once dirname(__DIR__) . '/app/Support/config.php';
require_once dirname(__DIR__) . '/app/Database/connection.php';

load_environment(dirname(__DIR__) . '/.env');

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "This command can only run from the command line.\n");
    exit(1);
}

$pdo = database_connection();
$pdo->beginTransaction();
try {
    $insert = $pdo->prepare(
        'INSERT INTO users (full_name, email, password_hash, is_active)
         VALUES (:full_name, :email, :password_hash, TRUE)
         ON CONFLICT (lower(email)) DO UPDATE
            SET password_hash = EXCLUDED.password_hash, is_active = TRUE
         RETURNING id'
    );
    $insert->execute([
        'full_name' => 'حساب التجربة',
        'email' => 'demo@alesnad.local',
        'password_hash' => password_hash('1234', PASSWORD_DEFAULT),
    ]);
    $userId = (int) $insert->fetchColumn();

    $pdo->prepare(
        'INSERT INTO employees (user_id, job_title) VALUES (:user_id, :job_title)
         ON CONFLICT (user_id) DO NOTHING'
    )->execute(['user_id' => $userId, 'job_title' => 'مدير النظام (تجربة)']);

    $pdo->prepare(
        'INSERT INTO user_roles (user_id, role_id)
         SELECT :user_id, id FROM roles WHERE code = :code
         ON CONFLICT DO NOTHING'
    )->execute(['user_id' => $userId, 'code' => 'admin']);

    $pdo->commit();
    fwrite(STDOUT, "Demo account ready: demo@alesnad.local\n");
} catch (Throwable $error) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    fwrite(STDERR, "Demo seed failed.\n");
    app_log_error('demo_seed_failed', $error);
    exit(1);
}
