<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة الإرشاد الأكاديمي - الرئيسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4a90e2;
            --secondary-color: #f0f7ff;
            --text-dark: #2c3e50;
            --white: #ffffff;
            --success: #27ae60;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; }
        body { background-color: var(--secondary-color); color: var(--text-dark); line-height: 1.6; transition: 0.3s; }

        /* --- شاشة الترحيب وتأثير التوهج --- */
        #welcome-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-color: #dbeafe; display: flex; justify-content: center; align-items: center;
            z-index: 10000; transition: opacity 0.6s ease, visibility 0.6s;
        }
        .welcome-content { text-align: center; }
        .welcome-logo { width: 300px; height: auto; margin-bottom: 20px; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1)); }
        
        /* حركة وتوهج العنوان */
        .welcome-title { 
            color: #1e293b; 
            font-size: 2.5rem; 
            margin-bottom: 30px; 
            font-weight: bold;
            animation: glow-pulse 2s infinite ease-in-out;
        }

        @keyframes glow-pulse {
            0% { text-shadow: 0 0 5px #fff, 0 0 10px #4a90e2; transform: scale(1); }
            50% { text-shadow: 0 0 20px #fff, 0 0 30px #4a90e2, 0 0 40px #4a90e2; transform: scale(1.05); }
            100% { text-shadow: 0 0 5px #fff, 0 0 10px #4a90e2; transform: scale(1); }
        }

        .know-more-btn {
            background-color: var(--primary-color); color: white; padding: 15px 60px;
            border-radius: 50px; font-size: 20px; border: none; cursor: pointer;
            font-weight: bold; transition: 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-decoration: none; display: inline-block;
        }
        .know-more-btn:hover { transform: scale(1.05); background-color: #3b82f6; }
        .hidden-welcome { opacity: 0; visibility: hidden; }

        /* --- الهيدر والتايمر --- */
        .header-top-logos {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px 5%; background: var(--white); border-bottom: 1px solid #eee;
        }
        .header-top-logos img { height: 60px; }
        .countdown-container {
            background: #fff5eb; padding: 8px 15px; border-radius: 50px;
            border: 1px solid #ffd54f; font-weight: bold; display: flex; align-items: center; gap: 10px;
        }
        #countdown-timer { color: #d32f2f; direction: ltr; min-width: 140px; }

        /* --- التنقل --- */
        nav {
            background: var(--white); padding: 1rem 5%; display: flex;
            justify-content: space-between; align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .nav-links { display: flex; list-style: none; gap: 20px; align-items: center; }
        .nav-links a { text-decoration: none; color: var(--text-dark); font-weight: 600; }

        /* --- الأقسام الرئيسية --- */
        .container { padding: 60px 10%; }
        .explore-box {
            background: var(--white); padding: 50px; border-radius: 30px;
            text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 2px solid #e1e8ed;
        }
        .explore-box h2 { color: var(--primary-color); font-size: 2.2rem; margin-bottom: 15px; }

        .profile-section { margin-top: 50px; text-align: center; }
        .profile-card {
            background: var(--white); padding: 30px; border-radius: 30px;
            transition: 0.4s; border: 2px solid transparent; box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            display: inline-block; width: 100%; max-width: 500px; text-decoration: none; color: inherit;
        }
        .profile-card:hover { transform: scale(1.02); border-color: var(--primary-color); }
        .dev-names { font-size: 1.4rem; font-weight: 900; color: var(--primary-color); margin: 10px 0; }

        /* الأنميشن لنتائج البوت */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* الوضع الليلي */
        body.dark-mode { background-color: #121212; color: #e0e0e0; }
        body.dark-mode nav, body.dark-mode footer, body.dark-mode .header-top-logos, body.dark-mode .explore-box { background: #1a1a1a; border-color: #333; }
        body.dark-mode .profile-card { background: #242424; color: white; }

        footer { text-align: center; padding: 40px; background: white; border-top: 1px solid #eee; margin-top: 50px; }
    </style>
</head>
<body>

<div id="welcome-overlay">
    <div class="welcome-content">
        <img src="WhatsApp Image 2026-03-28 at 13.14.31.jpeg" alt="Logo" class="welcome-logo">
        <h1 class="welcome-title">مرحباً بك في منصة الإرشاد الأكاديمي</h1>
        
        <div class="intro-section" style="max-width: 800px; margin: 30px auto; padding: 25px; background: #fff; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.07); border-right: 8px solid #4a90e2;">
            <p style="font-size: 1.15rem; color: #444; line-height: 1.7; font-weight: 500;">
                <span style="color: #4a90e2; font-weight: bold;">الإرشاد الأكاديمي</span> هو رفيقك الذكي للتكيف مع البيئة الجامعية، نساعدك في رسم خطتك الدراسية واختيار مقرراتك بدقة.
            </p>
        </div>
        
        <button onclick="enterSite()" class="know-more-btn">ابدأ الآن</button>
    </div>
</div>

<header class="header-top-logos">
    <img src="WhatsApp Image 2026-03-28 at 13.14.31.jpeg" alt="University Logo">
    <div class="countdown-container">
        <span>⏳ متبقي على التسجيل:</span>
        <div id="countdown-timer"></div>
    </div>
</header>

<nav>
    <div class="nav-right" style="display: flex; align-items: center; gap: 20px;">
        <button onclick="toggleDarkMode()" id="darkModeBtn" style="background:none; border:none; font-size:1.5rem; cursor:pointer;">🌙</button>
    </div>
    <ul class="nav-links">
        <li><a href="index.php">الرئيسية</a></li>
        <li><a href="goals_page.php">الأهداف و GPA</a></li> 
        <li><a href="#profile">فريق العمل</a></li>
    </ul>
</nav>

<div class="container">
    <div class="explore-box">
        <h2>🎯 دليل الطالب الشامل</h2>
        <p style="font-size: 1.1rem; margin-bottom: 30px; color: #555;">
            تعرف على أهداف الإرشاد الأكاديمي، اللوائح الجامعية، واحسب معدلك التراكمي (GPA) بكل سهولة في مكان واحد.
        </p>
        <a href="goals_page.php" class="know-more-btn">انتقل إلى صفحة الأهداف ➔</a>
    </div>

    <div style="margin-top: 30px;">
        <a href="complaints.php" style="text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 20px; padding: 20px; background: #fff5f5; border: 2px dashed #e74c3c; border-radius: 20px;">
            <div style="font-size: 40px;">📩</div>
            <div style="text-align: right;">
                <h3 style="color: #e74c3c; margin: 0;">هل تواجه مشكلة أو لديك مقترح؟</h3>
                <p style="color: #444; margin: 5px 0 0 0;">اضغط هنا للتواصل مباشرة مع وحدة الإرشاد الأكاديمي</p>
            </div>
        </a>
    </div>

    <section id="profile" class="profile-section">
        <h2 style="margin-bottom: 30px; color: var(--primary-color);">فريق العمل</h2>
        <a href="team.php" class="profile-card">
            <div style="font-size: 3.5rem; margin-bottom: 10px;">👨‍🎓 & 👩‍🎓</div>
            <div class="dev-names">زياد ممدوح جبر & أروى محمد صلاح</div>
            <p style="color: #666; font-weight: bold;">🚀 مطوري محتوى الإرشاد الأكاديمي</p>
            <span style="display:inline-block; margin-top:15px; color:var(--primary-color); font-weight:bold; border: 1px solid; padding:5px 20px; border-radius:20px;">عرض السيرة الذاتية ➔</span>
        </a>
    </section>
</div>

<div onclick="openChatBox()" style="position: fixed; bottom: 20px; left: 20px; background: var(--success); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; cursor: pointer; z-index: 10000; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">🤖</div>

<div id="ai-answer-box" style="display: none; position: fixed; bottom: 90px; left: 20px; width: 300px; background: white; border: 2px solid var(--success); border-radius: 20px; z-index: 10000; padding: 20px; direction: rtl; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
    <h4 style="margin-bottom: 10px; color: var(--success);">🤖 مساعد الإرشاد الذكي</h4>
    <select id="my-problem" onchange="getAiSolution()" style="width: 100%; padding: 10px; border-radius: 10px; border: 1px solid #ddd; outline: none;">
        <option value="">اختر مشكلتك من هنا..</option>
        <option value="1">1. لا أعرف أي مقررات أسجلها</option>
        <option value="2">2. عندي عدد ساعات كبير وضغط دراسي</option>
        <option value="3">3. حصلت على تقدير منخفض (GPA ضعيف)</option>
        <option value="4">4. نسيت كلمة المرور الخاصة بالمنصة</option>
        <option value="5">5. أريد التحويل من شعبة إلى أخرى</option>
        <option value="6">6. عندي مشكلة تقنية في رفع التكليفات</option>
        <option value="7">7. متى يبدأ التسجيل المبكر للمواد؟</option>
        <option value="8">8. كيف أتواصل مع المرشد الأكاديمي؟</option>
    </select>
    <div id="ai-text-result" style="margin-top: 15px; font-size: 14px; background: #f0fff4; padding: 10px; border-radius: 10px; display: none; border-right: 4px solid var(--success); animation: fadeIn 0.4s;"></div>
</div>

<footer>
    <p>تحت إشراف الدكتورة / إيمان جمال</p>
    <span style="color:var(--primary-color); font-weight:bold;">Under the supervision of: Dr. Eman Gamal</span>
</footer>

<script>
    function enterSite() { document.getElementById('welcome-overlay').classList.add('hidden-welcome'); }

    var countDownDate = new Date("May 1, 2026 23:59:59").getTime();
    setInterval(function() {
        var now = new Date().getTime();
        var distance = countDownDate - now;
        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);
        document.getElementById("countdown-timer").innerHTML = days + "d " + hours + "h " + minutes + "m " + seconds + "s ";
    }, 1000);

    function toggleDarkMode() {
        const isDark = document.body.classList.toggle('dark-mode');
        document.getElementById("darkModeBtn").innerHTML = isDark ? "☀️" : "🌙";
    }

    function openChatBox() {
        var box = document.getElementById("ai-answer-box");
        box.style.display = (box.style.display === "none" || box.style.display === "") ? "block" : "none";
    }

    function getAiSolution() {
        var select = document.getElementById("my-problem");
        var resultDiv = document.getElementById("ai-text-result");
        var solutions = {
            "1": "💡 راجع <b>'الخطة الدراسية'</b> في صفحة الأهداف (الهدف الرابع). تأكد من إنهاء المتطلبات أولاً.",
            "2": "💡 لا ترهق نفسك! إذا كان معدلك منخفضاً، لا تسجل أكثر من 14 ساعة لتركيز أكبر.",
            "3": "💡 الفرصة قائمة! ركز على مواد اختيارية سهلة لرفع المعدل، واستخدم <b>'حاسبة GPA'</b>.",
            "4": "💡 توجه لوحدة <b>IT الكلية</b> ومعك الكارنيه لإعادة تعيين حسابك فوراً.",
            "5": "💡 التحويل يتطلب استيفاء شروط القسم. راجع مكتب وكيل الكلية لمعرفة المواعيد.",
            "6": "💡 جرب متصفحاً آخر، وتأكد أن الملف PDF. إذا فشلت، أرسل الملف لإيميل الدكتور.",
            "7": "💡 تابع <b>'تايمر العد التنازلي'</b> في الأعلى لمعرفة موعد فتح التسجيل بدقة.",
            "8": "💡 ستجد بيانات التواصل في صفحة <b>'فريق العمل'</b> أو أرسل شكوى وسنوجهك."
        };
        if(select.value) {
            resultDiv.innerHTML = solutions[select.value];
            resultDiv.style.display = "block";
        }
    }
</script>

</body>
</html>