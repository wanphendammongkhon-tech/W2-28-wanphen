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
            
            /* กรอบคู่สีน้ำเงินอ่อนล้อมรอบหน้าฟอร์ม */
            background-color: white;
            border-radius: 20px; 
            border: 6px double #add8e6;
            box-shadow: 0 8px 25px rgba(70, 130, 180, 0.15); 
        }

        h1 {
            font-size: 26px;
            color: #1e90ff;
            margin-bottom: 25px;
        }
        label {
            font-size: 18px;
            font-weight: bold;
            color: #4682b4;
        }

        input[type="number"] {
            width: 80%;
            padding: 12px;
            margin-top: 10px;
            margin-bottom: 20px;
            border: 2px dashed #add8e6;
            border-radius: 10px;
            font-size: 18px;
            color: #1e90ff;
            text-align: center;
            outline: none;
            background-color: #f4f9ff;
        }

        input[type="submit"] {
            background: #add8e6;
            color: #4682b4; 
            border: none;
            font-weight: bold; 
            padding: 12px 35px;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.2s;
        }

        input[type="submit"]:hover { 
            background: #4682b4;
            color: white;
        }
    </style>
</head>
<body>
    
    <h1>แปลงปอนด์เป็นกิโลกรัม</h1>
    <!-- ปอนด์ 89-->
    <!-- กิโลกรัม 0.4536 -->
    <!-- output = input * 0.4536 -->
    <!-- กิโลกรัม =  ปอนด์ * 0.4536 -->
    <!--    กิโลกรัม =  ปอนด์ * 0.4536 -->

    <!-- ส่งข้อมูลไปที่ไหน ส่งแบบไหน -->
    <form action="result.php" method="post">
        <label for="">ปอนด์ (lb)</label> <br>
        <input type="number" name="pound" id="lb"><br>

        <input type="submit" value="คำนวณ">
    </form>

</body>
</html>