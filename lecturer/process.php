// Tambahkan di dalam file lecturer/process.php

if ($action === 'add_student_to_course') {
    $course_id = (int)$_POST['course_id'];
    $student_id = (int)$_POST['student_id'];
    $lecturer_id = $_SESSION['user_id'];

    // 1. Validasi: Pastikan dosen memang mengajar mata kuliah tersebut
    $val = $db->prepare("SELECT id FROM courses WHERE id = ? AND lecturer_id = ?");
    $val->bind_param("ii", $course_id, $lecturer_id);
    $val->execute();
    
    if ($val->get_result()->fetch_assoc()) {
        // 2. Validasi: Cek apakah mahasiswa sudah terdaftar (agar tidak duplikat)
        $check = $db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
        $check->bind_param("ii", $student_id, $course_id);
        $check->execute();
        
        if ($check->get_result()->num_rows == 0) {
            // 3. Masukkan ke tabel enrollments
            $ins = $db->prepare("INSERT INTO enrollments (student_id, course_id, enrolled_at) VALUES (?, ?, NOW())");
            $ins->bind_param("ii", $student_id, $course_id);
            $ins->execute();
            header("Location: students.php?course_id=$course_id&msg=success");
        } else {
            header("Location: students.php?course_id=$course_id&msg=already_exists");
        }
    } else {
        header("Location: students.php?msg=error_auth");
    }
    exit;
}