<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STR</title>
    <style>
        *{
            margin: 0;
            padding: 0;
        }
        nav {
            background-color: rgb(48, 121, 155);
            overflow: hidden;
            display: flex; /* 플렉스를 사용하여 정렬 */
            justify-content: flex-start; /* 왼쪽으로 정렬 */
            align-items: center; /* 세로 방향으로 항목들을 중앙 정렬 */
        }

        nav a, #left{
            display: block;
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }

        nav a:hover {
            background-color: #ddd;
            color: black;
        }
        select {
            width: 200px;
            font-size: 14px;
            border: 1px solid white;
            border-radius: 4px;
            padding: 10px;
        }
        /* 로그인 버튼을 오른쪽으로 밀기 */
        #left {
            margin-left: auto; /* 로그인 버튼을 오른쪽 끝으로 밀어내기 */
        }
        .questioning-container{
            width: 100%;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .questioning-container h2{
            text-align: center;
            font-size: 40px;
        }
        .faq-item{
            padding: 10px 0;
            border-bottom: 1px solid #ccc;
        }
        .faq-q{
            font-size: 18px;
            font-weight: 500;
            cursor: pointer;
            padding: 10px 0;
        }
        .faq-a{
            max-height: 0;
            overflow: hidden;
            transition: max-height 2s ease;
        }
        .faq-a.open{
            max-height: 400px;
        }
        footer{
            position: fixed;
            bottom: 0;
            width: 100%; height: 200px;
            background-color: #222;
            color: white;
        }
        footer a{
            color: white;
            text-decoration: none;
        }
        .information{
            text-align: center;
        }
    </style>
</head>
<body>
    <nav>
        <a href="index.php">Home</a>
        <a href="faq.php">FAQ</a>
        <select id="language" name="language" onchange="changeLanguage(this.value)">
            <option value="ko"> 한국어 </option>
            <option value="en"> English </option>
        </select>
        <?php
        if(!isset($_SESSION['username'])){
            echo "<a href='nonAccountRetrieve.php'>Guest Reservation Search</a>
            <a id='left' href='login.php'>Login</a>
            <a id='mypage-btn' href='myPage.php'>Mypage</a>";
        } else {
        echo "<span id='left'>" . htmlspecialchars($_SESSION['username']) ."님 </span>";
        echo "<a href='logout.php'>Logout</a>
            <a id='mypage-btn' href='myPage.php'>Mypage</a>";
        }
        ?>
    </nav>
    <div class="questioning-container">
        <h2> FAQ </h2>
        <div class="faq-item">
            <div class="faq-q">Q. 횐불은 어떻게 해야하나요? </div>
            <div class="faq-a">A. 회원의 경우 마이페이지에서, 비회원의 경우 조회를 한 뒤 환불버튼을 눌러주시면 환불이 무사히 진행됩니다.</div>
        </div>
        <div class="faq-item">
            <div class="faq-q">Q. 비회원으로 예약한 걸 회원으로 옮길 수 있나요?</div>
            <div class="faq-a">A. 불가능합니다.</div>
        </div>
        <div class="faq-item">
            <div class="faq-q">Q. 추가 예약으로 좌석을 붙여 배정받을 수 있나요?</div>
            <div class="faq-a">A. 불가능합니다. 예약을 취소 후 다시 예약하시면 됩니다.</div>
        </div>
    </div>
    <script>
        document.querySelectorAll('.faq-q').forEach(q => {
            q.addEventListener('click', () =>{
                const answer = q.nextElementSibling;
                answer.classList.toggle('open');
            });
        });
        
        function changeLanguage(lang) {
            if(lang) {
                const currentFile = "<?php echo basename($_SERVER['PHP_SELF']); ?>";
                window.location.href = '/STR/' + lang + '/' + currentFile;
            }
        }
        window.addEventListener('DOMContentLoaded', function () {
            // 현재 URL 경로에서 언어 코드 추출 (/STR/ko/... → ko)
            const pathParts = window.location.pathname.split('/');
            const currentLang = pathParts[2]; // /STR/ko/index.php → 'ko'

            // 셀렉트박스에서 현재 언어에 맞는 옵션 선택
            const languageSelect = document.getElementById('language');
            if (languageSelect && currentLang) {
                languageSelect.value = currentLang;
            }
        });
    </script>
    <footer>
        <br>
        <div class="information">
        Business Name: STR | Registration Number: 202-16-91164 | E-commerce Registration: South Street, Seoul, Korean, 1004<br>
        12345 Street 97, South Street, Seoul, Korean  | Main Phone Number: (+886)-928-971-347 | Email : hopss123@naver.com<br><br>

        ©Soomin STR Corporation,Ltd. ALL RIGHTS RESERVED
        </div>
    </footer>
</body>
</html>
