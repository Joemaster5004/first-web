<?php
    $studentRows = $students ?? [];
    $escape = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายชื่อนักศึกษา</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background: #f3f6fb;
            color: #24324b;
            font-family: system-ui, sans-serif;
        }
        .student-heading {
            border-left: 4px solid var(--bs-primary);
            padding-left: 1rem;
        }
        .student-card {
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            overflow: hidden;
        }
        .student-table > :not(caption) > * > * {
            padding: 1rem 1.5rem;
        }
        .student-table thead th {
            background: #eef3fb;
            color: #425574;
            white-space: nowrap;
        }
        .student-table tbody tr:last-child td {
            border-bottom: 0;
        }
    </style>
</head>
<body>
    <main class="container py-4 py-md-5">
        <header class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div class="student-heading">
                <h1 class="h2 fw-bold mb-2">รายชื่อนักศึกษา</h1>
                <p class="text-secondary mb-0">ข้อมูลนักศึกษา สาขาวิชา และเบอร์โทรศัพท์</p>
            </div>
            <span class="badge rounded-pill text-primary bg-primary-subtle px-3 py-2 fs-6 align-self-start align-self-sm-center">
                ทั้งหมด <?= count($studentRows) ?> คน
            </span>
        </header>
        <section class="card student-card shadow-sm" aria-label="ตารางรายชื่อนักศึกษา">
            <div class="table-responsive">
                <table class="table table-hover align-middle student-table mb-0">
                    <caption class="visually-hidden">รายชื่อนักศึกษา พร้อมรหัส สาขาวิชา และเบอร์โทรศัพท์</caption>
                    <thead>
                        <tr>
                            <th scope="col">
                                <a href="index.php?action=create"><button class="btn btn-primary btn-sm">+</button></a> 
                                รหัสนักศึกษา</th>
                            <th scope="col">ชื่อ-นามสกุล</th>
                            <th scope="col">สาขาวิชา</th>
                            <th scope="col">เบอร์โทรศัพท์</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($studentRows as $row): ?>
                            <tr>
                                <td class="text-secondary text-nowrap"><?= $escape($row['id'] ?? '') ?></td>
                                <td class="fw-semibold text-nowrap"><?= $escape($row['stdname'] ?? '') ?></td>
                                <td><?= $escape($row['major'] ?? '') ?></td>
                                <td class="text-nowrap"><?= $escape($row['tel'] ?? '') ?></td>
                                <td>
                                    <form action="index.php?action=delete" method="POST"
                                        onsubmit="return confirm('ยืนยันการลบข้อมูลนี้่?')">
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">ลบ</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($studentRows)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <p class="fw-semibold mb-2">ยังไม่มีข้อมูลนักศึกษา</p>
                                    <p class="text-secondary mb-0">รายชื่อนักศึกษาจะแสดงที่นี่เมื่อมีข้อมูลในระบบ</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <p class="d-sm-none text-secondary small mt-3 mb-0">เลื่อนตารางไปทางซ้ายหรือขวาเพื่อดูข้อมูลทั้งหมด</p>
    </main>
</body>
</html>
