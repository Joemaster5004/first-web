<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>เพิ่มข้อมูลนักศึกษา</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #f3f6fb;
        }
        .student-form {
            max-width: 680px;
        }
    </style>
</head>
<body>
    <main class="container student-form py-4 py-md-5">
        <h1 class="h2 fw-bold mb-4">เพิ่มข้อมูลนักศึกษา</h1>
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <!-- ตัวอย่างฟอร์มสำหรับการเรียน ยังไม่ส่งหรือบันทึกข้อมูล -->
                <form action="index.php?action=store" method="POST">
                    <div class="mb-3">
                        <label for="stdname" class="form-label">ชื่อนักศึกษา</label>
                        <input type="text" class="form-control" id="stdname" name="stdname" placeholder="กรอกชื่อและนามสกุล" autocomplete="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="major" class="form-label">แผนกวิชา</label>
                        <input type="text" class="form-control" id="major" name="major" placeholder="เช่น เทคโนโลยีสารสนเทศ" required>
                    </div>
                    <div class="mb-4">
                        <label for="tel" class="form-label">เบอร์โทรศัพท์</label>
                        <input type="tel" class="form-control" id="tel" name="tel" placeholder="เช่น 0812345678" autocomplete="tel" required>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <!-- ใช้ type="button" เพื่อให้ปุ่มยังไม่ส่งข้อมูล -->
                        <button type="submit" class="btn btn-primary">บันทึกข้อมูล</button>
                        <button type="reset" class="btn btn-outline-secondary">ล้างข้อมูล</button>
                        <a href="index.php" class="btn btn-outline-secondary">กลับหน้ารายชื่อ</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>