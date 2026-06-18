<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรแกรมคำนวณปอนด์เป็นกิโลกรัม</title>
    <style>
        body { 
            background: #f0f7ff; 
            color: #4682b4; 
            max-width: 600px; 
            margin: 60px auto; 
            padding: 35px; 
            font-family: sans-serif;
            text-align: center;
            
            /* ย้ายกรอบเบิ้ลสีน้ำเงินมาไว้ที่ body ตรงๆ */
            background-color: white;
            border-radius: 20px; 
            border: 6px double #add8e6;
            box-shadow: 0 8px 25px rgba(70, 130, 180, 0.15); 
        }

        body > p:nth-of-type(1), 
        body > p:nth-of-type(2) {
            font-size: 16px;
            color: #b0c4de;
            margin-bottom: 5px;
            font-weight: bold;
        }

        h3 {
            font-size: 24px;
            color: #1e90ff;
            margin-top: 25px;
            margin-bottom: 15px;
        }

        body > p:last-of-type {
            background: #f4f9ff;
            padding: 20px;
            border-radius: 12px;
            border: 2px dashed #add8e6;
            font-size: 22px;
            font-weight: bold;
            color: #1e90ff;
            margin-bottom: 25px;
        }
       
        a { 
            display: inline-block;
            background: #add8e6;
            color: #4682b4; 
            text-decoration: none; 
            font-weight: bold; 
            padding: 10px 25px;
            border-radius: 10px;
            transition: 0.2s;
        }

        a:hover { 
            background: #4682b4;
            color: white;
        }
    </style>
</head>
<body>
    
    <?php
        $pound = $_POST["pound"];

        echo "ปอนด์: " . $pound . "<br>";
        
        // กิโลกรัม = ปอนด์ * 0.4536
        $kilogram = $pound * 0.4536;
        echo "กิโลกรัม : " . $kilogram . "<br>";

        // แสดงคำตอบ
        echo "<h3>ผลลัพธ์:</h3>";
        echo "<p>$pound ปอนด์ เท่ากับ " . number_format($kilogram, 2) . " กิโลกรัม</p>";
    ?>

    <a href="index.php">กลับหน้าหลัก</a>

</body>
</html>