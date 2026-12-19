<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop#HTML-FORM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Noto+Sans+Thai:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-image: url("{{ asset('images/Needy.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            font-family: 'Noto Sans Thai', sans-serif;
            color: #f0e6fa;
            line-height: 1.6;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.8);
        }

        header {
            background-color: #190a29;
            padding: 25px 35px;
        }

        h1 {
            color: #e667ff;
            font-family: 'Montserrat', 'Noto Sans Thai', sans-serif;
            font-weight: 700;
            font-size: 28px;
        }

        main {
            flex: 1;
            background-color: #3e205c;
            padding: 30px 35px;
        }

        form table {
            width: 100%;
            border-collapse: collapse;
        }

        form td {
            padding: 10px 8px;
            vertical-align: top;
            font-size: 16px;
        }

        form td:first-child {
            width: 180px;
            color: #ffffff;
            font-weight: 500;
            padding-top: 14px;
        }

        input[type="text"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            max-width: 420px;
            padding: 10px 12px;
            border-radius: 8px;
            border: 2px solid #8a4bbf;
            background-color: #190a29;
            color: #f0e6fa;
            font-family: 'Noto Sans Thai', sans-serif;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        
        input[type="text"]:focus,
        input[type="date"]:focus,
        select:focus,
        textarea:focus {
            border-color: #e667ff;
            box-shadow: 0 0 8px rgba(230, 103, 255, 0.5);
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            cursor: pointer;
        }

        input[type="file"] {
            color: #d8c2ed;
            font-family: 'Noto Sans Thai', sans-serif;
        }

        input[type="file"]::file-selector-button {
            padding: 6px 14px;
            margin-right: 10px;
            border-radius: 6px;
            border: 1px solid #e667ff;
            background-color: #190a29;
            color: #ff77e9;
            font-family: 'Noto Sans Thai', sans-serif;
            cursor: pointer;
            transition: background-color 0.2s, color 0.2s;
        }

        input[type="file"]::file-selector-button:hover {
            background-color: #e667ff;
            color: #190a29;
        }

        input[type="radio"],
        input[type="checkbox"] {
            accent-color: #e667ff;
            margin-right: 6px;
            transform: scale(1.1);
            cursor: pointer;
        }

        .option-group label {
            margin-right: 18px;
            cursor: pointer;
            display: inline-block;
            padding-top: 4px;
        }

        .btn-group {
            padding-top: 16px;
            display: flex;
            gap: 12px;
        }

        input[type="submit"],
        input[type="reset"] {
            padding: 10px 26px;
            border-radius: 8px;
            font-family: 'Montserrat', 'Noto Sans Thai', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.15s, background-color 0.2s, color 0.2s, box-shadow 0.2s;
        }

        input[type="submit"] {
            background-color: #e667ff;
            color: #190a29;
            border: 2px solid #e667ff;
        }

        input[type="submit"]:hover {
            background-color: #ff77e9;
            box-shadow: 0 0 12px rgba(230, 103, 255, 0.7);
            transform: translateY(-1px);
        }

        input[type="reset"] {
            background-color: transparent;
            color: #d8c2ed;
            border: 2px solid #8a4bbf;
        }

        input[type="reset"]:hover {
            border-color: #e667ff;
            color: #ffffff;
        }

        footer {
            background-color: #190a29;
            text-align: center;
            padding: 12px;
            font-size: 0.85rem;
            color: #d8c2ed;
        }
    </style>
</head>

<body>

    <div class="container">
        <header>
            <h1>Workshop#HTML-FORM</h1>
        </header>

        <main>
            <form action="#" method="get">
                <table>
                    <tr>
                        <td>ชื่อ</td>
                        <td><input type="text" name="name"></td>
                    </tr>

                    <tr>
                        <td>สกุล</td>
                        <td><input type="text" name="lastname"></td>
                    </tr>

                    <tr>
                        <td>วัน/เดือน/ปีเกิด</td>
                        <td><input type="date" name="birthdate"></td>
                    </tr>

                    <tr>
                        <td>อายุ</td>
                        <td><input type="text" name="age"></td>
                    </tr>

                    <tr>
                        <td>เพศ</td>
                        <td class="option-group">
                            <label><input type="radio" name="gender" value="ชาย"> ชาย</label>
                            <label><input type="radio" name="gender" value="หญิง"> หญิง</label>
                        </td>
                    </tr>

                    <tr>
                        <td>รูป</td>
                        <td><input type="file" name="file"></td>
                    </tr>

                    <tr>
                        <td>ที่อยู่</td>
                        <td><textarea name="address" rows="5"></textarea></td>
                    </tr>

                    <tr>
                        <td>สีที่ชอบ</td>
                        <td>
                            <select name="favorite_color">
                                <option value="red">แดง</option>
                                <option value="green">เขียว</option>
                                <option value="blue">น้ำเงิน</option>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <td>แนวเพลงที่ชอบ</td>
                        <td class="option-group">
                            <label><input type="radio" name="music_genre" value="1"> เพื่อชีวิต</label>
                            <label><input type="radio" name="music_genre" value="2"> ลูกทุ่ง</label>
                            <label><input type="radio" name="music_genre" value="3"> อื่นๆ</label>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" style="padding-top: 16px;">
                            <label style="cursor: pointer;">
                                <input type="checkbox" name="consent" value="1"> ยินยอมให้เก็บข้อมูลส่วนตัว
                            </label>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <div class="btn-group">
                                <input type="reset" value="Reset">
                                <input type="submit" value="Submit">
                            </div>
                        </td>
                    </tr>
                </table>
            </form>
        </main>

        <footer>
            Burapha University | Software Engineering | 68160125
        </footer>
    </div>

</body>
</html>