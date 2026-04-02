<?php
include 'db.php';
mysqli_set_charset($conn, "utf8mb4"); // سطر سحري عشان العربي يشتغل صح

if (isset($_POST['text'])) {
    $msg = trim(mysqli_real_escape_string($conn, $_POST['text']));
    
    // بنجيب كل الأسئلة اللي في القاعدة ونقارنها بسؤال الطالب
    $sql = "SELECT * FROM chatbot";
    $result = mysqli_query($conn, $sql);
    $found = false;

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $keywords_array = explode(',', $row['keywords']);
            foreach ($keywords_array as $keyword) {
                $keyword = trim($keyword);
                // لو الطالب كتب كلمة "زياد" أو "إشراف" في وسط جملة طويلة، الشات هيعرفها
                if (mb_stripos($msg, $keyword) !== false) {
                    echo $row['answer'];
                    $found = true;
                    break 2; 
                }
            }
        }
    }

    if (!$found) {
        echo "عذراً، لم أجد إجابة دقيقة لسؤالك عن ($msg). جرب كلمات مثل: زياد، إشراف، ساعات.";
    }
}
?>