<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أهداف الإرشاد الأكاديمي</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4a90e2;
            --secondary-color: #f0f7ff;
            --text-dark: #2c3e50;
            --white: #ffffff;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; }
        body { background-color: var(--secondary-color); color: var(--text-dark); padding: 40px 10%; }
        
        .section-title { text-align: center; margin-bottom: 20px; font-size: 2.5rem; color: var(--primary-color); }
        .section-subtitle { text-align: center; margin-bottom: 40px; color: #666; }

        .objectives-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
            gap: 20px; 
            margin-bottom: 40px;
        }
        
        .obj-card {
            background: var(--white); padding: 25px; border-radius: 20px; text-align: center;
            text-decoration: none; color: inherit; transition: 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-bottom: 4px solid transparent; display: flex; flex-direction: column; justify-content: center;
        }
        .obj-card:hover { transform: translateY(-10px); border-bottom-color: var(--primary-color); }

        .gpa-section {
            background: var(--primary-color); color: white; padding: 30px; border-radius: 25px;
            text-align: center; cursor: pointer; box-shadow: 0 10px 20px rgba(74,144,226,0.2);
            text-decoration: none; display: block; margin-top: 20px;
        }

        .back-btn {
            display: inline-block; margin-bottom: 20px; text-decoration: none;
            color: var(--primary-color); font-weight: bold;
        }
    </style>
</head>
<body>

    <a href="index.php" class="back-btn">⬅ العودة للرئيسية</a>

    <h2 class="section-title">🎯 أهداف المنصة</h2>
    <p class="section-subtitle">كل ما يحتاجه طالب تكنولوجيا التعليم في مكان واحد</p>

    <div class="objectives-grid">
        <a href="goal1.php" class="obj-card">
            <h3>الهدف الأول</h3>
            <p>فهم اللوائح الجامعية والساعات المعتمدة وتوجيه الطالب.</p>
            <span style="color:var(--primary-color); font-weight:bold; margin-top:10px;">التفاصيل ➔</span>
        </a>

        <a href="goal2.php" class="obj-card">
            <h3>الهدف الثاني</h3>
            <p>متابعة مستوى التحصيل الدراسي ودعم المتعثرين.</p>
            <span style="color:var(--primary-color); font-weight:bold; margin-top:10px;">التفاصيل ➔</span>
        </a>

        <a href="goal3.php" class="obj-card">
            <h3>الهدف الثالث</h3>
            <p>تنمية مهارات التخطيط الأكاديمي والمهني المستقبلي.</p>
            <span style="color:var(--primary-color); font-weight:bold; margin-top:10px;">التفاصيل ➔</span>
        </a>

        <a href="goal4.php" class="obj-card">
            <h3>الهدف الرابع</h3>
            <p>الدليل الدراسي الشامل لجميع المستويات والشعب.</p>
            <span style="color:#d4a017; font-weight:bold; margin-top:10px;">عرض الخريطة 🗺</span>
        </a>

        <a href="goal5.php" class="obj-card">
            <h3>الهدف الخامس</h3>
            <p>قاموس المصطلحات الأكاديمية واللوائح المنظمة.</p>
            <span style="color:#27ae60; font-weight:bold; margin-top:10px;">عرض القاموس 📖</span>
        </a>

        <a href="goal6.php" class="obj-card">
            <h3>الهدف السادس</h3>
            <p>شرح خطوات تسجيل المقررات فيديو (عملي).</p>
            <span style="color:#e67e22; font-weight:bold; margin-top:10px;">شاهد الآن 🎥</span>
        </a>
    </div>

    <a href="gpa.php" class="gpa-section">
        <h2>🧮 حاسبة المعدل التراكمي GPA</h2>
        <p>اضغط هنا لحساب تقديرك الأكاديمي فوراً</p>
    </a>

</body>
</html>