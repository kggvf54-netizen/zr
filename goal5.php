<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الهدف الخامس - قاموس المصطلحات</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-green: #27ae60;
            --bg-light: #f0f7ff;
            --text-dark: #2c3e50;
            --white: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; }

        body { background-color: var(--bg-light); color: var(--text-dark); line-height: 1.6; }

        .container { padding: 40px 10%; }

        /* زر الرجوع */
        .back-nav { margin-bottom: 30px; }
        .back-link { text-decoration: none; color: var(--primary-green); font-weight: bold; display: flex; align-items: center; gap: 8px; transition: 0.3s; }
        .back-link:hover { transform: translateX(5px); color: #1e8449; }

        /* عنوان القسم */
        .section-header { text-align: center; margin-bottom: 50px; }
        .section-header h1 { color: var(--primary-green); font-size: 2.2rem; margin-bottom: 10px; }
        .section-header p { color: #666; font-size: 1.1rem; }

        /* نظام القاموس (الأكورديون) */
        .glossary-wrapper { max-width: 850px; margin: 0 auto; }

        .glossary-item {
            background: var(--white);
            margin-bottom: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-right: 6px solid var(--primary-green);
            overflow: hidden;
            transition: 0.3s ease;
        }

        .glossary-term {
            padding: 20px 25px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: bold;
            font-size: 1.2rem;
            background: var(--white);
        }

        .glossary-term:hover { background: #f9f9f9; }

        .plus-icon { font-size: 1.5rem; color: var(--primary-green); transition: 0.4s; }

        .glossary-definition {
            max-height: 0;
            padding: 0 25px;
            overflow: hidden;
            transition: 0.4s ease-out;
            color: #555;
            background: #fafafa;
            font-size: 1.05rem;
            line-height: 1.8;
        }

        /* الحالة النشطة */
        .glossary-item.active { box-shadow: 0 8px 25px rgba(39, 174, 96, 0.15); border-right-width: 10px; }
        .glossary-item.active .glossary-definition { max-height: 300px; padding: 20px 25px; border-top: 1px solid #eee; }
        .glossary-item.active .plus-icon { transform: rotate(45deg); color: #e67e22; }

        /* دعم الوضع الليلي لزياد */
        body.dark-mode { background-color: #121212 !important; color: #e0e0e0 !important; }
        body.dark-mode .glossary-item, body.dark-mode .glossary-term { background-color: #1e1e1e !important; color: #fff !important; border-color: #333; }
        body.dark-mode .glossary-definition { background-color: #252525 !important; color: #bbb !important; }
        body.dark-mode .section-header p { color: #aaa; }

        @media (max-width: 768px) { .container { padding: 20px 5%; } .section-header h1 { font-size: 1.8rem; } }
    </style>
</head>
<body class="<?php echo isset($_COOKIE['darkMode']) && $_COOKIE['darkMode'] == 'true' ? 'dark-mode' : ''; ?>">

    <div class="container">
        <nav class="back-nav">
    <a href="goals_page.php" class="back-btn">⬅️ العودة لقائمة الأهداف</a>

        </nav>
<header class="section-header">
            <h1>📖 الهدف الخامس: قاموس المصطلحات</h1>
            <p>دليلك الشامل لفهم اللوائح الأكاديمية ونظام الساعات المعتمدة</p>
        </header>
        <div class="glossary-wrapper">
            
            <div class="glossary-item" onclick="toggleItem(this)">
                <div class="glossary-term">
                    <span>📘 الساعات المعتمدة (Credit Hours)</span>
                    <span class="plus-icon">+</span>
                </div>
                <div class="glossary-definition">
                    هي وحدة قياس تحدد وزن كل مقرر دراسي، وترتبط بعدد ساعات المحاضرات الأسبوعية. مجموع هذه الساعات هو ما يحدد عبء الطالب الدراسي وتخرجه.
                </div>
            </div>

            <div class="glossary-item" onclick="toggleItem(this)">
                <div class="glossary-term">
                    <span>📊 المعدل التراكمي (GPA)</span>
                    <span class="plus-icon">+</span>
                </div>
                <div class="glossary-definition">
                    متوسط نقاط الطالب في جميع المقررات التي درسها، ويُحسب من 4.00 نقاط. هو المعيار الأساسي لتقييم المستوى الأكاديمي والتقدير العام.
                </div>
            </div>

            <div class="glossary-item" onclick="toggleItem(this)">
                <div class="glossary-term">
                    <span>🔄 مقرر التحسين (Improvement)</span>
                    <span class="plus-icon">+</span>
                </div>
                <div class="glossary-definition">
                    إمكانية إعادة دراسة مقرر نجحت فيه سابقاً بتقدير منخفض (مثل D أو D+) لرفع معدلك التراكمي، وتُحتسب لك الدرجة الأفضل عادةً طبقاً للائحة.
                </div>
            </div>

            <div class="glossary-item" onclick="toggleItem(this)">
                <div class="glossary-term">
                    <span>⚠️ الإنذار الأكاديمي (Academic Warning)</span>
                    <span class="plus-icon">+</span>
                </div>
                <div class="glossary-definition">
                    تنبيه رسمي يوجه للطالب إذا انخفض معدله التراكمي عن 2.00، ويهدف لتنبيه الطالب بضرورة رفع مستواه لتجنب الفصل أو التعثر.
                </div>
            </div>

            <div class="glossary-item" onclick="toggleItem(this)">
                <div class="glossary-term">
                    <span>👨‍🏫 الإرشاد الأكاديمي</span>
                    <span class="plus-icon">+</span>
                </div>
                <div class="glossary-definition">
                    عملية تهدف لمساعدة الطالب في اختيار المواد، حل المشكلات الدراسية، والتخطيط لمستقبله المهني من خلال عضو هيئة تدريس مخصص.
                </div>
            </div>

        </div>
    </div>

    <script>
        function toggleItem(element) {
            // غلق أي عنصر مفتوح آخر (اختياري لجعل الشكل أرتب)
            const items = document.querySelectorAll('.glossary-item');
            items.forEach(item => {
                if (item !== element) item.classList.remove('active');
            });
            
            // فتح العنصر الحالي
            element.classList.toggle('active');
        }
    </script>
</body>
</html>