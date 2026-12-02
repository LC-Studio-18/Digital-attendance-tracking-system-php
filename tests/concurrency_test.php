        if ($action === 'in') {
            $svc   = new IdempotencyService($pdo);
            $model = new AttendanceModel($pdo);
            $r = $svc->createAttendanceWithToken((int) $staffId, $token, $now->format('Y-m-d H:i:s'));
            $code = $r['code'] ?? 'NONE';
            // same mapping as controllers/clock-in.php
            if (($r['ok'] ?? false) !== true && $code === 'REQUEST_FAILED'
                && $model->getActiveSession((int) $staffId) !== null) {
                $code = 'ALREADY_CLOCKED_IN';
            }
            echo $code;
        }

        check('sequential: DB blocks a second open row even if the pre-check is skipped', ($b['ok'] ?? true) === false);