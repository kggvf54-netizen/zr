<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الهدف الثاني - المتابعة والدعم</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4a90e2;
            --secondary-color: #f0f7ff;
            --white: #ffffff;
            --accent-color: #2ecc71;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; }

        body { background-color: var(--secondary-color); color: #2c3e50; line-height: 1.8; }

        .container { max-width: 900px; margin: 50px auto; padding: 20px; }

        /* رأس الصفحة */
        .header-box {
            text-align: center;
            background: var(--white);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border-top: 5px solid var(--primary-color);
        }

        h1 { color: var(--primary-color); margin-bottom: 15px; font-size: 2rem; }

        /* كروت المحتوى */
        .content-section { display: grid; grid-template-columns: 1fr; gap: 20px; }

        .card {
            background: var(--white);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: 0.3s;
        }

        .card:hover { transform: scale(1.02); box-shadow: 0 8px 25px rgba(0,0,0,0.06); }

        .icon {
            font-size: 2.5rem;
            background: var(--secondary-color);
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .text-content h3 { color: var(--primary-color); margin-bottom: 5px; }

        /* زر العودة */
        .back-home {
            display: inline-block;
            margin-top: 40px;
            padding: 12px 35px;
            background: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(74, 144, 226, 0.3);
            transition: 0.3s;
        }

        .back-home:hover { background: #357abd; transform: translateY(-3px); }

        @media (max-width: 768px) {
            .card { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-box">
        <h1>الهدف الثاني 🎯</h1>
        <p>متابعة مستوى التحصيل الدراسي وتقديم الدعم الأكاديمي</p>
    </div>

    <div class="content-section">
        <div class="card">
            <div class="icon">📈</div>
            <div class="text-content">
                <h3>المتابعة المستمرة</h3>
                <p>يهدف الإرشاد الأكاديمي إلى متابعة مستوى التحصيل الدراسي للطلاب بشكل مستمر، والعمل على تقديم الدعم والتوجيه اللازم لهم لمساعدتهم على تحقيق أفضل أداء أكاديمي ممكن.</p>
            </div>
        </div>

        <div class="card">
            <div class="icon">🔍</div>
            <div class="text-content">
                <h3>تحليل المستوى الدراسي</h3>
                <p>يساهم الإرشاد في مساعدة الطالب على التعرف على نقاط القوة والضعف في مستواه الدراسي، وتقديم النصائح المناسبة لتحسين مستواه والتغلب على الصعوبات التي قد تواجهه خلال الدراسة.</p>
            </div>
        </div>
<div class="card">
            <div class="icon">🎓</div>
            <div class="text-content">
                <h3>التخطيط للتخرج</h3>
                <p>يساعد الإرشاد الطلاب في اختيار المقررات الدراسية المناسبة وفق الخطة الدراسية وعدد الساعات المعتمدة، بما يضمن لهم التقدم بشكل منظم والوصول إلى التخرج بنجاح.</p>
                </div>
        </div>
    </div>
    <div style="text-align: center;">
    <a href="goals_page.php" class="back-btn">⬅️ العودة لقائمة الأهداف</a>

    </div>
</div>

</body>
</html>