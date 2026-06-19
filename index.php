<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แปลงอุณหภูมิ</title>
    <style>
        /* ตั้งค่าพื้นหลังของหน้าเว็บเป็นสีเทาอ่อน */
        body {
            background-color: #e2e2e2;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* ตกแต่งกล่องข้อความสีแดงพาสเทลพร้อมเงาฟุ้ง */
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
            margin-bottom: 20px;
            color: #4a4a4a;
            font-weight: bold;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #333;
        }

        /* ตกแต่งช่องกรอกข้อมูล */
        input[type="text"] {
            width: 80%;
            padding: 10px;
            border: none;
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.4);
            margin-bottom: 20px;
            outline: none;
            text-align: center;
            font-size: 16px;
        }

        /* ตกแต่งปุ่มกด */
        button {
            background-color: rgba(0, 0, 0, 0.1);
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            color: #333;
            transition: 0.2s;
        }

        button:hover {
            background-color: rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>งานที่ 2 หฤทัย วงษ์เย็น BIT.2/5 เลขที่ 28</h1>
    

        <form action="result.php" method="post">
            <label>กรอกอุณหภูมิ (ฟาเรนไฮต์)</label>
            <input type="text" name="Fahrenheit_name" placeholder="ระบุตัวเลขที่นี่...">
            <br>
            <button type="submit">คำนวณ</button>
        </form>
    </div>

</body>
</html>