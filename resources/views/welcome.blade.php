<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Webpage</title>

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
            height: 80px;
            background-color: #190a29;
            padding: 25px 35px;
        }

        .content-wrapper {
            display: flex;
            flex: 1;
        }
    
        main {
            flex: 1;
            background-color: #3e205c;
            padding: 25px 35px;
        }

        h1{
            color: #e667ff;
            margin-bottom: 12px;
            font-weight: 600;
        }

        h2{
            color: #e667ff;
            margin-top: 20px;
            margin-bottom: 12px;
            font-weight: 600;
            font-size: 30px;
            
        }

        .subtitle {
            color: #ffffff;
            font-weight: bold;
            font-size: 20px;
            margin-bottom: 15px;
        }

        p {
            margin-bottom: 16px;
            font-size: 18px;
        }

        a {
            color: #ff77e9;
            text-decoration: underline;
        }

        a:hover {
            color: #ffffff;
            text-decoration: none;
        }

        .secret{
            color: #190a29;
            text-decoration: none;
            padding: 3px 8px;
            border-radius: 6px;
            margin-left: 8px;
            cursor: default;
            transition: all 0.3s ease;
        }

        .secret:hover {
            background-color: #e667ff;
            color: #190a29;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 0 12px #e667ff;
        }

        footer {
            background-color: #190a29;
            text-align: center;
            padding: 12px;
            font-size: 0.85rem;
            color: #d8c2ed;
        }

        .profile-img {
            display: block;
            max-width: 100%;
            width: 200px;
            height: 200px;
            margin-top: 5px;
            border-radius: 12px;
            border: 2px solid #e667ff;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.45);
        }

    </style>
</head>
<body>

    <div class="container">

        <header>
            <h1> My Homepage </h1>
        </header>

        <div class="content-wrapper">

            <main>
                <img src="{{ asset('images/P.jpg') }}" alt="รูปโปรไฟล์" class="profile-img">

                <h2>ประวัติ</h2>
                <div class="subtitle">ชื่อ นายปกรณ์กิตติ์ นัยวิรัตน์ 🙏BLESS🙏</div>
                <div class="subtitle">รหัสรหัสนิสิต : 68160125</div>
                <div class="subtitle">คณะ วิทยาการสารสนเทศ สาขา วิศวกรรมซอฟต์แวร์</div>

                <p>ปัจจุบัน อายุ 19 ปี เป็นนักศึกษาชั้นปีที่ 2 ปกติชอบเล่นเกมกับฟังเพลง </p>
                <p>เกมที่ชอบ : 
                    <a href="https://store.steampowered.com/app/1451940/NEEDY_STREAMER_OVERLOAD/" class="a" target="_blank" rel="noopener noreferrer">NSO</a> ,
                    <a href="https://store.steampowered.com/app/1262350/SIGNALIS/" class="a" target="_blank" rel="noopener noreferrer">SIGNALIS</a> ,
                    <a href="https://store.steampowered.com/app/1574820/Until_Then/" class="a" target="_blank" rel="noopener noreferrer">Until Then</a>,
                    <a href="https://store.steampowered.com/app/1422450/Deadlock/" class="a" target="_blank" rel="noopener noreferrer">Deadlock</a>
                </p>

                <div style="display: flex; gap: 100px; flex-wrap: wrap; margin: 20px 0;">
                    <img src="{{ asset('images/cat.gif') }}" alt="👀" width="150" >
                    <img src="{{ asset('images/rem.gif') }}" alt="rem" width="150" >
                </div>

            </main>

        </div>

        <footer>
            Burapha University | Software Engineering | 68160125

            <a href="{{ url('https://drive.google.com/file/d/19697Ms5PIwtiwEHXk4RD-7xPr9dYGgpH/view?usp=sharing') }}" class="secret" target="_blank" rel="noopener noreferrer" >Purin</a>
        </footer>
    </div>

</body>
</html>