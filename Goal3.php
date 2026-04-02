<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الهدف الثالث - التخطيط والمستقبل</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #4a90e2;
            --bg-light: #f4f8fb;
            --white: #ffffff;
            --text-color: #2c3e50;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; }

        body { background-color: var(--bg-light); color: var(--text-color); line-height: 1.8; }

        .container { max-width: 900px; margin: 40px auto; padding: 0 20px; }

        /* رأس الصفحة - نفس ستايل الصورة */
        .header-box {
            text-align: center;
            margin-bottom: 50px;
        }

        .header-box h1 {
            color: var(--primary-blue);
            font-size: 2.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            font-weight: 800;
        }

        .header-box p {
            color: #607d8b;
            font-size: 1.1rem;
            margin-top: 10px;
            font-weight: 600;
        }

        /* حاوية الأقسام */
        .content-wrapper {
            background: var(--white);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }

        /* الأقسام الجانبية */
        .section-item {
            margin-bottom: 40px;
            position: relative;
            padding-right: 20px;
        }

        .section-title {
            color: var(--primary-blue);
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .section-desc {
            color: #546e7a;
            font-size: 1.1rem;
            text-align: justify;
            padding-left: 50px; /* مساحة للأيقونات */
        }

        .icon-box {
            font-size: 2rem;
            min-width: 50px;
        }

        /* زر العودة */
        .footer-nav {
            text-align: center;
            margin-top: 40px;
        }

        .btn-back {
            background: var(--primary-blue);
            color: white;
            padding: 12px 45px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s;
            display: inline-block;
            box-shadow: 0 5px 15px rgba(74, 144, 226, 0.3);
        }

        .btn-back:hover { transform: translateY(-3px); background: #357abd; }

        @media (max-width: 768px) {
            .section-title { flex-direction: row-reverse; }
            .section-desc { padding-left: 0; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-box">
        <h1>
            <span style="font-size: 2.5rem;">🎯</span>
            الهدف الثالث
        </h1>
        <p>تنمية مهارات التخطيط الأكاديمي والمهني المستقبلي</p>
    </div>

    <div class="content-wrapper">
        
        <div class="section-item">
            <div class="section-title">
                <span>تنمية مهارات التخطيط</span>
                <span class="icon-box">🚀</span>
            </div>
            <p class="section-desc">
                يهدف الإرشاد الأكاديمي إلى تنمية مهارات التخطيط الأكاديمي والمهني لدى الطلاب، وذلك من خلال مساعدتهم على وضع أهداف واضحة لمستقبلهم الدراسي والعملي.
            </p>
        </div>
<div class="section-item">
            <div class="section-title">
                <span>التوجيه وبناء المسار</span>
                <span class="icon-box">🛤</span>
            </div>
            <p class="section-desc">
                يعمل المرشد الأكاديمي على توجيه الطلاب لاختيار المقررات والتخصصات المناسبة لقدراتهم واهتماماتهم، بما يساهم في تحقيق التوافق بين ميول الطالب ومتطلبات الدراسة.
            </p>
        </div>

        <div class="section-item">
            <div class="section-title">
                <span>الرؤية المستقبلية</span>
                <span class="icon-box">💡</span>
            </div>
            <p class="section-desc">
                يساعد الإرشاد الأكاديمي الطلاب على اكتساب مهارات التفكير للمستقبل، والتعرف على الفرص التعليمية والمهنية المتاحة بعد التخرج، مما يعزز قدرتهم على اتخاذ قرارات صحيحة تدعم نجاحهم.
            </p>
        </div>

        <div class="section-item" style="margin-bottom: 0;">
            <div class="section-title">
                <span>النجاح والتميز</span>
                <span class="icon-box">✨</span>
            </div>
            <p class="section-desc">
                يعد التخطيط السليم من أهم العوامل التي تساعد الطالب على تنظيم دراسته وتحديد أولوياته، للوصول إلى أهدافه المستقبلية بكل ثقة ونجاح.
            </p>
        </div>

    </div>

    <div class="footer-nav">

    <a href="goals_page.php" class="back-btn">⬅️ العودة لقائمة الأهداف</a>
    </div>
</div>

</body>
</html>