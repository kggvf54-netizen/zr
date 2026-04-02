<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الهدف الرابع - الدليل الدراسي التفصيلي</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root { --main-blue: #4a90e2; --bg-color: #f0f4f8; }
        body { font-family: 'Cairo', sans-serif; background-color: var(--bg-color); padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 40px; border-radius: 30px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        
        .header { text-align: center; margin-bottom: 40px; }
        .header h1 { color: var(--main-blue); font-size: 2.5rem; margin-bottom: 10px; }

        .levels-flex { display: flex; flex-wrap: wrap; gap: 15px; justify-content: center; margin-bottom: 30px; }
        .btn-lvl { 
            padding: 15px 25px; border: none; border-radius: 15px; background: #e1e8f0; 
            color: #444; font-weight: bold; cursor: pointer; transition: 0.3s;
        }
        .btn-lvl:hover, .btn-lvl.active { background: var(--main-blue); color: white; transform: translateY(-3px); }

        .sub-nav { display: none; background: #f9f9f9; padding: 20px; border-radius: 15px; margin-bottom: 20px; text-align: center; border: 1px dashed var(--main-blue); }
        .btn-sub { padding: 10px 20px; margin: 5px; border-radius: 10px; border: 1px solid var(--main-blue); background: white; cursor: pointer; font-family: 'Cairo'; font-weight: bold; }
        .btn-sub:hover { background: #eef5ff; color: var(--main-blue); }

        #display-area { display: none; text-align: center; margin-top: 30px; animation: fadeInUp 0.6s ease; }
        #display-area img { max-width: 100%; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); border: 8px solid white; }
        
        .back-home { display: block; text-align: center; margin-top: 50px; text-decoration: none; color: var(--main-blue); font-weight: 900; }
        
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        
        .term-group { display: inline-block; padding: 10px; border-right: 2px solid #ddd; margin: 5px; }
        .term-group:first-child { border-right: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>🎯 الهدف الرابع</h1>
        <p>استعراض الخطة الدراسية لجميع المستويات والشعب</p>
    </div>

    <div class="levels-flex">
        <button class="btn-lvl" onclick="toggleSub(1)">المستوى الأول ▼</button>
        <button class="btn-lvl" onclick="toggleSub(2)">المستوى الثاني ▼</button>
        <button class="btn-lvl" onclick="toggleSub(3)">المستوى الثالث ▼</button>
        <button class="btn-lvl" onclick="toggleSub(4)">المستوى الرابع ▼</button>
    </div>

    <div id="sub1" class="sub-nav">
        <p style="margin-bottom:10px; font-weight:bold;">المستوى الأول:</p>
        <button class="btn-sub" onclick="showLevel(1, 'WhatsApp Image 2026-03-29 at 18.45.23 (3).jpeg', 'المستوى الأول - الترم الأول')">📑 الترم الأول (الخطة)</button>
      <button class="btn-sub" onclick="showLevel(1, 'term2.jpg', 'المستوى الأول - الترم الثاني')">📊 الترم الثاني (التقديرات)</button>
    </div>

    <div id="sub2" class="sub-nav">
        <p style="margin-bottom:10px; font-weight:bold;">المستوى الثاني:</p>
        <button class="btn-sub" onclick="showLevel(2, 'plan2_t1.jpg', 'المستوى الثاني - الترم الأول')">📑 الترم الأول</button>
        <button class="btn-sub" onclick="showLevel(2, 'plan2.jpg', 'المستوى الثاني - الترم الثاني')">📊 الترم الثاني</button>
    </div>

    <div id="sub3" class="sub-nav">
        <p style="margin-bottom:10px; font-weight:bold;">المستوى الثالث:</p>
        <div class="term-group">
            <span>💻 حاسب آلي:</span><br>
            <button class="btn-sub" onclick="showLevel(3, 'comp3_t1.jpg', 'الثالث حاسب - ترم 1')">ترم 1</button>
            <button class="btn-sub" onclick="showLevel(3, 'plan3_computer.jpg', 'الثالث حاسب - ترم 2')">ترم 2</button>
        </div>
        <div class="term-group">
            <span>⚙️ تكنولوجيا:</span><br>
            <button class="btn-sub" onclick="showLevel(3, 'tech3_t1.jpg', 'الثالث تكنولوجيا - ترم 1')">ترم 1</button>
            <button class="btn-sub" onclick="showLevel(3, 'plan3_tech.jpg', 'الثالث تكنولوجيا - ترم 2')">ترم 2</button>
        </div>
    </div>

    <div id="sub4" class="sub-nav">
        <p style="margin-bottom:10px; font-weight:bold;">المستوى الرابع:</p>
        <div class="term-group">
            <span>💻 حاسب آلي:</span><br>
            <button class="btn-sub" onclick="showLevel(4, 'comp4_t1.jpg', 'الرابع حاسب - ترم 1')">ترم 1</button>
            <button class="btn-sub" onclick="showLevel(4, 'plan4_computer.jpg', 'الرابع حاسب - ترم 2')">ترم 2</button>
        </div>
        <div class="term-group">
            <span>⚙️ تكنولوجيا:</span><br>
            <button class="btn-sub" onclick="showLevel(4, 'tech4_t1.jpg', 'الرابع تكنولوجيا - ترم 1')">ترم 1</button>
            <button class="btn-sub" onclick="showLevel(4, 'plan4_tech.jpg', 'الرابع تكنولوجيا - ترم 2')">ترم 2</button>
        </div>
    </div>

    <div id="display-area">
        <h2 id="plan-title" style="margin-bottom:20px; color:#2c3e50;"></h2>
        <img id="plan-image" src="" alt="الخطة الدراسية">
    </div>

    <a href="goals_page.php" class="back-btn">⬅️ العودة لقائمة الأهداف</a>

</div>

<script>
    function toggleSub(lvl) {
        // إخفاء جميع القوائم المفتوحة
        const navs = document.querySelectorAll('.sub-nav');
        navs.forEach(n => n.style.display = 'none');
        
        // إخفاء منطقة الصورة
        document.getElementById('display-area').style.display = 'none';
        
        // إظهار القائمة المطلوبة
        document.getElementById('sub' + lvl).style.display = 'block';
    }

    function showLevel(lvl, imgSrc, title) {
        document.getElementById('display-area').style.display = 'block';
        document.getElementById('plan-image').src = imgSrc;
        document.getElementById('plan-title').innerText = title;
        
        // تمرير لأسفل برفق
        window.scrollTo({ 
            top: document.getElementById('display-area').offsetTop - 20, 
            behavior: 'smooth' 
        });
    }
</script>

</body>
</html>