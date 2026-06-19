<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลลัพธ์การคำนวณ</title>
    <style>
        /* ตั้งค่าพื้นหลังของหน้าเว็บเป็นสีเทาอ่อนเหมือนหน้าแรก */
        body {
            background-color: #e2e2e2;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* กล่องข้อความสีแดงพาสเทลพร้อมเงาฟุ้งสีแดงเรืองแสง */
        .container {
            background-color: #ffb3b3; /* สีแดงพาสเทล */
            padding: 40px;
            border-radius: 30px; /* ขอบมน */
            box-shadow: 0 0 30px rgba(255, 102, 102, 0.6); /* เงาสีแดงฟุ้งๆ */
            text-align: center;
            width: 450px;
        }

        h1 {
            color: #2c3e50;
            font-size: 22px;
            margin-bottom: 25px;
        }

        .tag {
            background-color: rgba(0, 0, 0, 0.1);
            padding: 5px 15px;
            border-radius: 10px;
            font-size: 14px;
            display: inline-block;
            margin-bottom: 25px;
            color: #4a4a4a;
            font-weight: bold;
        }

        /* ตกแต่งส่วนแสดงผลลัพธ์ตัวเลขตัวหนังสือ */
        .result-box {
            background-color: rgba(255, 255, 255, 0.4);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            font-size: 16px;
            color: #333;
            line-height: 1.8;
            text-align: left;
            padding-left: 40px;
        }

        /* ตกแต่งปุ่มลิงก์กลับหน้าแรก */
        .btn-back {
            background-color: rgba(0, 0, 0, 0.1);
            text-decoration: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            color: #333;
            display: inline-block;
            transition: 0.2s;
        }

        .btn-back:hover {
            background-color: rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>งานที่ 2 หฤทัย วงษ์เย็น BIT.2/5 เลขที่ 28</h1>
        
        <div class="tag">Result / ผลลัพธ์</div>

        <div class="result-box">
            <?php
                // 1. รับค่าที่พิมพ์มาจากช่อง Fahrenheit_name ของหน้าแรก
                $fahrenheit = $_POST["Fahrenheit_name"];

                // 2. ใส่สูตรคำนวณเปลี่ยน ฟาเรนไฮต์ เป็น เซลเซียส
                $celsius = (5 / 9) * ($fahrenheit - 32);
            
                // 3. แสดงผลลัพธ์อุณหภูมิ (ใช้ number_format เพื่อปัดเศษทศนิยมให้เหลือ 2 ตำแหน่ง)
                echo "ค่าองศาฟาเรนไฮต์ (F) ที่กรอก : <b>" . $fahrenheit . " °F</b><br>";
                echo "คำนวณเป็นองศาเซลเซียส (C) : <b>" . number_format($celsius, 2) . " °C</b>";
            ?>
        </div>

        <a href="index.php" class="btn-back">กลับหน้าแรก</a>
    </div>

</body>
</html>

</body>
</html>