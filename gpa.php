<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حاسبة المعدل - نسخة المؤتمر</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background: #f0f7ff; padding: 20px; direction: rtl; text-align: center; }
        .box { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .row { display: flex; gap: 10px; margin-bottom: 10px; }
        input, select { flex: 1; padding: 10px; border-radius: 8px; border: 1px solid #ddd; font-family: 'Cairo'; }
        .btn { padding: 12px; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; width: 100%; margin: 5px 0; color: white; font-family: 'Cairo'; }
        .calc-btn { background: #4a90e2; font-size: 1.2rem; }
        .add-btn { background: #2ecc71; }
        #result-box { display: none; margin-top: 20px; padding: 15px; background: #eef5ff; border-radius: 10px; border: 2px solid #4a90e2; }
        
        /* تنسيق الجدول الجديد */
        .gpa-table-container { margin-top: 40px; text-align: right; }
        .table-title { text-align: center; color: #2c3e50; font-size: 1.5rem; margin-bottom: 15px; }
        .gpa-table { width: 100%; border-collapse: collapse; background: white; font-size: 0.9rem; }
        .gpa-table th { background: #4a90e2; color: white; padding: 10px; text-align: center; }
        .gpa-table td { padding: 8px; text-align: center; border: 1px solid #eee; }
        .failed-row { color: #e74c3c; font-weight: bold; }
    </style>
</head>
<body>

<div class="box">
    <h2 style="color: #4a90e2;">🧮 حاسبة المعدل GPA</h2>
    
    <div id="courses-list">
        <div class="row">
            <input type="text" placeholder="المادة">
            <input type="number" placeholder="الساعات" class="hours-val" value="3">
            <select class="grade-val">
                <option value="4">A (امتياز)</option>
                <option value="3.666">A- (امتياز منخفض)</option>
                <option value="3.333">B+ (جيد جداً مرتفع)</option>
                <option value="3">B (جيد جداً)</option>
                <option value="2.666">B- (جيد جداً منخفض)</option>
                <option value="2.333">C+ (جيد مرتفع)</option>
                <option value="2">C (جيد)</option>
                <option value="1.666">C- (جيد منخفض)</option>
                <option value="1.333">D+ (مقبول)</option>
                <option value="1">D (مقبول منخفض)</option>
                <option value="0">F (راسب)</option>
            </select>
        </div>
    </div>

    <button type="button" class="btn add-btn" onclick="addNewRow()">+ مادة إضافية</button>
    <button type="button" class="btn calc-btn" onclick="calculateFinalGPA()">احسب النتيجة الآن</button>

    <div id="result-box">
        <p>معدلك التراكمي هو:</p>
        <h1 id="display-num" style="color:#4a90e2; margin:0; font-size: 3.5rem;">0.00</h1>
    </div>

    <div class="gpa-table-container">
        <h2 class="table-title">📊 جدول التقديرات المرجعي</h2>
        <table class="gpa-table">
            <thead>
                <tr>
                    <th>التقدير</th>
                    <th>الرمز</th>
                    <th>النقاط</th>
                    <th>النسبة</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>امتياز</td><td>A</td><td>4.000</td><td>90% : 100%</td></tr>
                <tr><td>امتياز منخفض</td><td>A-</td><td>3.666</td><td>85% : 90%</td></tr>
                <tr><td>جيد جداً مرتفع</td><td>B+</td><td>3.333</td><td>80% : 85%</td></tr>
                <tr><td>جيد جداً</td><td>B</td><td>3.000</td><td>75% : 80%</td></tr>
                <tr><td>جيد جداً منخفض</td><td>B-</td><td>2.666</td><td>70% : 75%</td></tr>
                <tr><td>جيد مرتفع</td><td>C+</td><td>2.333</td><td>65% : 70%</td></tr>
                <tr><td>جيد</td><td>C</td><td>2.000</td><td>60% : 65%</td></tr>
                <tr><td>جيد منخفض</td><td>C-</td><td>1.666</td><td>56% : 60%</td></tr>
                <tr><td>مقبول</td><td>D+</td><td>1.333</td><td>53% : 56%</td></tr>
                <tr><td>مقبول منخفض</td><td>D</td><td>1.000</td><td>50% : 53%</td></tr>
                <tr class="failed-row"><td>راسب</td><td>F</td><td>0.000</td><td>أقل من 50%</td></tr>
            </tbody>
        </table>
    </div>

    <br><br>
    <a href="goals_page.php" class="back-btn">⬅️ العودة لقائمة الأهداف</a>

    ⬅️ العوده الي القيمة الرئسية
</a>
<script>
    function addNewRow() {
        var list = document.getElementById('courses-list');
        var newDiv = document.createElement('div');
        newDiv.className = 'row';
        newDiv.innerHTML = '<input type="text" placeholder="المادة">' +
                           '<input type="number" placeholder="الساعات" class="hours-val" value="3">' +
                           '<select class="grade-val">' +
                           '<option value="4">A</option><option value="3.666">A-</option>' +
                           '<option value="3.333">B+</option><option value="3">B</option>' +
                           '<option value="2.666">B-</option><option value="2.333">C+</option>' +
                           '<option value="2">C</option><option value="1.666">C-</option>' +
                           '<option value="1.333">D+</option><option value="1">D</option>' +
                           '<option value="0">F</option></select>';
        list.appendChild(newDiv);
    }

    function calculateFinalGPA() {
        var hoursElements = document.getElementsByClassName('hours-val');
        var gradeElements = document.getElementsByClassName('grade-val');
        var totalPoints = 0;
        var totalHours = 0;

        for (var i = 0; i < hoursElements.length; i++) {
            var h = parseFloat(hoursElements[i].value);
            var g = parseFloat(gradeElements[i].value);
            if (h > 0) {
                totalPoints += (h * g);
                totalHours += h;
            }
        }

        if (totalHours > 0) {
            var result = totalPoints / totalHours;
            document.getElementById('display-num').innerHTML = result.toFixed(3);
            document.getElementById('result-box').style.display = 'block';
        } else {
            alert("يرجى إدخال عدد الساعات!");
        }
    }
</script>

</body>
</html>