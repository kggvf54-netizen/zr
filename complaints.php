<?php
// بيانات الاتصال مباشرة لضمان التشغيل
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "zr"; 

$conn = mysqli_connect($host, $user, $pass, $db_name);

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

if(isset($_POST['submit'])){
    // تأمين البيانات قبل الإدخال
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $student_num = mysqli_real_escape_string($conn, $_POST['student_num']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO complaints (student_name, student_id, complaint_text) VALUES ('$name', '$student_num', '$message')";
    
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('تم إرسال شكواك بنجاح وسيتم مراجعتها');</script>";
    } else {
        echo "خطأ في قاعدة البيانات: " . mysqli_error($conn);
    }
}
?>
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f0f4f8; padding: 20px; }
        .complaint-container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); border-top: 5px solid #e74c3c; }
        h2 { color: #e74c3c; text-align: center; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; text-align: right; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; font-family: 'Cairo'; }
        textarea { resize: vertical; }
        button { width: 100%; padding: 15px; background: #e74c3c; color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; font-size: 18px; transition: 0.3s; }
        button:hover { background: #c0392b; transform: translateY(-2px); }
        .back-link { display: block; text-align: center; margin-top: 20px; text-decoration: none; color: #4a90e2; font-weight: bold; }
    </style>
</head>
<body>

<div class="complaint-container">
    <h2>📩 صندوق الشكاوى والاقتراحات</h2>
    <p style="text-align: center; color: #666; margin-bottom: 30px;">نحن هنا للاستماع إليك وتطوير تجربتك الجامعية</p>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>الاسم بالكامل:</label>
            <input type="text" name="name" required placeholder="مثال: زياد محمود">
        </div>
        <div class="form-group">
            <label>الرقم الجامعي (ID):</label>
            <input type="text" name="student_num" required placeholder="ادخل رقمك الجامعي">
        </div>
        <div class="form-group">
            <label>وصف المشكلة أو المقترح:</label>
            <textarea name="message" rows="5" required placeholder="اكتب بالتفصيل ما يواجهك..."></textarea>
        </div>
        <button type="submit" name="submit">إرسال الآن</button>
    </form>
    
    <a href="index.php" class="back-link">⬅️ العودة للصفحة الرئيسية</a>
</div>

</body>
</html>