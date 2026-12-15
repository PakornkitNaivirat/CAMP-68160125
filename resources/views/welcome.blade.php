<html>

<head>
    <link rel="stylesheet" href="{{ asset('css/mycss.css') }}">

    <title>Workshop#HTML-FORM</title>
</head>

<body>
    <form action= "#" method ="get">
        <table>
            <thead>
                <tr>
                    <th colspan="2">
                        <h1>Workshop#HTML-FORM</h1>
                    </th>
                </tr>
                <tr>
                    <td>
                        ชื่อ
                    </td>

                    <td>
                        <input type="text" name="name">
                    </td>
                </tr>

                <tr>
                    <td>
                        สกุล
                    </td>

                    <td>
                        <input type="text" name="lastname">
                    </td>
                </tr>

                <tr>
                    <td>
                        วัน/เดือน/ปีเกิด
                    </td>

                    <td>
                        <input type="date" name="birthdate">
                    </td>
                </tr>

                <tr>
                    <td>
                        อายุ
                    </td>

                    <td>
                        <input type="text" name="age">
                    </td>
                </tr>

                <tr>
                    <td>
                        เพศ
                    </td>

                    <td>
                        <input type="radio" name="name" value="ชาย"> ชาย
                        <input type="radio" name="name" value="หญิง"> หญิง
                    </td>
                </tr>

                <tr>
                    <td>
                        รูป
                    </td>

                    <td>
                        <input type="file" name="file">
                    </td>
                </tr>

                <tr>
                    <td>
                        ทีอยู่
                    </td>

                    <td>
                        <textarea name="address" rows="5" cols="40"></textarea>
                    </td>
                </tr>

                <tr>
                    <td>
                        สี่ที่ชอบ
                    </td>

                    <td>
                        <select name="favorite_color">
                            <option value="red">แดง</option>
                            <option value="green">เขียว</option>
                            <option value="blue">น้ำเงิน</option>
                        </select>
                    </td>

                </tr>

                <tr>
                    <td>
                        แนวเพลงที่ชอบ
                    </td>

                    <td>
                        <input type="radio" name="เพื่อชีวิต" value="1"> เพื่อชีวิต
                        <input type="radio" name="ลูกทุ่ง" value="2"> ลูกทุ่ง
                        <input type="radio" name="อื่นๆ" value="3"> อื่นๆ
                    </td>
                </tr>

                <tr>
                    <td>
                        <br>
                        <input type="checkbox" name="ยินยอมให้เก็บข้อมูลส่วนตัว" value="1">
                        ยินยอมให้เก็บข้อมูลส่วนตัว
                    </td>
                </tr>

                <tr>
                    <td><br><input type="reset" value="Reset"></td>
                    <td><br><input type="submit" value="Submit"></td>
                </tr>

        </table>
    </form>
</body>

</html>
