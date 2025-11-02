<?php
    session_start();
    // 데이터베이스 연결
    $mysqli = new mysqli('localhost', 'root', '', 'train_database');
    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }

    $mysqli->set_charset('utf8');

    // 로그인 폼에서 전송된 값이 있는지 확인
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // 해당 ID를 가진 사용자의 비밀번호를 조회
        $stmt = $mysqli->prepare("SELECT user_id,password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            // 사용자 정보가 있으면, 해시된 비밀번호 가져오기
            $row = $result->fetch_assoc();
            $hashedPassword = $row["password"];
            $user_id = $row['user_id'];

            // 비밀번호 비교
            if (password_verify($password, $hashedPassword)) {
                $_SESSION['username'] = $username;  // 로그인 정보 저장
                $_SESSION['user_id'] = $user_id;
                $_SESSION['login_time'] = time(); // 로그인 시간도 저장
                header("Location: myPage.php"); // mypage.php로 이동
                exit();
            } else {
                $error_message = "The username or password is incorrect.";
            }
        } else {
            $error_message = "The username or password is incorrect.";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        * {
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

        #left {
            margin-left: auto; /* 로그인 버튼을 오른쪽 끝으로 밀어내기 */
        }
        select {
            width: 200px;
            font-size: 14px;
            border: 1px solid white;
            border-radius: 4px;
            padding: 10px;
        }
        .login-container {
            text-align: center;
            position: fixed; /* 화면에 고정 */
            top: 40%; left: 50%;
            transform: translate(-50%, -50%); /* 정확히 중앙 맞추기 */
            padding: 30px;
            border-radius: 8px;
            width: 300px;
            background-color: rgb(253, 250, 250);
            border: 1px solid #ccc;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-right: 20px;
        }

        .login-container h2 {
            font-size: 3em;
            margin-bottom: 20px;
        }
        .box {
            padding: 10px;
            margin-bottom: 15px; /* 입력 필드 간의 간격 */
            border-radius: 8px;
            width: 280px;
        }
        .an a {
            color: black;
            text-decoration: none;
        }

        .an a:hover {
            color: gray;
        }
        .login-button {
            font-size: 16px;
            width: 80px;
            height: auto;
            padding: 5px 5px 5px 5px;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: 10px;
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
    <script>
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

    <div class="login-container">
        <h2>Login</h2>
        <form action="login.php" method="POST">
            <input type="text" id="username" name="username" class="box" placeholder="ID" required><br>
            <input type="password" id="password" name="password" class="box" placeholder="Password" required>
            <button type="submit" class="box login-button">Log In</button>
        </form>
        
        <?php
        // 오류 메시지가 있으면 출력
        if (isset($error_message)) {
            echo "<div class='error'>$error_message</div>";
        }
        ?>
        
        <div class="an">
            <!--<a href="findPassword.php">비밀번호 찾기</a>&nbsp|&nbsp-->
            <a href="createAccount.php">Sign Up</a>
        </div>
    </div>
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
