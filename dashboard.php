<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - محطة الوقود</title>
    <style>
        /* body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        } */
        body {
            font-family: Arial, sans-serif;
            background: #e3f2fd;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* هذا مهم  */
        }
        main {
            flex: 1; /* هذا يجعل main يتمدد ويجبر الفوتر ينزل */
            max-width: 900px;
            margin: 30px auto 40px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        header {
            background: #0d47a1;
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 22px;
        }
        .logout-button {
            background-color: #e53935;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
        }
        .logout-button:hover {
            background-color: #c62828;
        }
        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        h2 {
            text-align: center;
            color: #0d47a1;
            margin-bottom: 30px;
        }
        .sections {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }
        .section-box {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 30px 20px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            color: #0d47a1;
            cursor: pointer;
            transition: transform 0.2s, background-color 0.2s;
        }
        .section-box:hover {
            background-color: #e3f2fd;
            transform: translateY(-4px);
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            padding: 30px 20px;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        .modal-content h3 {
            margin-top: 0;
            margin-bottom: 20px;
            text-align: center;
            color: #0d47a1;
        }
        .modal-content a {
            display: block;
            padding: 12px;
            margin-bottom: 10px;
            background: #e3f2fd;
            border-radius: 8px;
            color: #0d47a1;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.2s;
        }
        .modal-content a:hover {
            background: #bbdefb;
        }
        .close-btn {
            float: left;
            cursor: pointer;
            font-size: 20px;
            color: #888;
        }
        /* footer {
            background: #0d47a1;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 40px;
        } */
        footer {
            background: #0d47a1;
            color: white;
            text-align: center;
            padding: 15px 0;
            font-size: 14px;
            margin-top: auto; /* هذا يخليه ينزل نهاية الصفحة */
        }

    </style>
    <script>
        function openModal(id) {
            document.getElementById(id).style.display = 'flex';
            document.getElementById('popup').classList.add('active'); // <-- مضاف
        }
        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
            document.getElementById('popup').classList.remove('active'); // <-- مضاف
        }
    </script>
</head>
<body>
<header>
    لوحة تحكم محطة الوقود
    <a href="logout.php" class="logout-button">تسجيل الخروج</a>
</header>
<div class="container">
    <h2>الأقسام الرئيسية</h2>
    <div class="sections">
        <div class="section-box" onclick="openModal('modalDaily')">العمليات اليومية</div>
        <div class="section-box" onclick="openModal('modalCards')">البطاقات</div>
        <div class="section-box" onclick="openModal('modalReports')">التقارير</div>
    </div>
</div>


<div class="modal" id="modalDaily">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('modalDaily')">✖</span>
        <h3>العمليات اليومية</h3>
        <a href="purchases.php">المشتريات</a>
        <a href="readings.php">قراءات العدادات</a>
        <a href="expense.php">المصاريف</a>
        <a href="revenues.php">الإيرادات الخارجية</a>
        <a href="leakages.php">النضوح</a>
        <a href="internal_usage.php">استخدام الوقود الداخلي</a>
    </div>
</div>

<!-- البطاقات -->
<div class="modal" id="modalCards">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('modalCards')">✖</span>
        <h3>البطاقات</h3>
        <a href="products.php">بطاقة منتوج</a>
        <a href="pumps.php">بطاقة مضخة</a>
        <a href="pump_arms.php">بطاقة ذراع</a>
        <a href="expense_categories.php">بطاقة مصاريف</a>
        <a href="revenue_external_manager.php">بطاقة إيرادات</a>
        <a href="partners.php">بطاقة الشركاء</a>
    </div>
</div>

<!-- التقارير -->
<div class="modal" id="modalReports">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('modalReports')">✖</span>
        <h3>التقارير</h3>
        <a href="sales_report.php">تقرير المبيعات</a>
        <a href="products_quantity_report.php">تقرير المخزن</a>
        <a href="cash_report.php">تقرير الصندوق</a>
        <a href="profit_loss.php">تقرير الأرباح والخسائر</a>
        <a href="partner_payouts.php">تقرير أرباح الشركاء</a>
    </div>
</div>


<footer>
    حقوق الطبع © 2025 محطة الوقود
</footer>
<script>
    // فتح النافذة
    function openModal(id) {
        document.getElementById(id).style.display = 'flex';
    }

    // غلق النافذة
    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }

    // إغلاق عند الضغط خارج محتوى النافذة
    window.addEventListener('click', function(event) {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(function(modal) {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
    });
</script>


</body>

</html>