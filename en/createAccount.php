<?php
    $mysqli = new mysqli('localhost', 'root', '', 'train_database');
    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }
                
    $mysqli->set_charset('utf8');
                
    // 로그인 폼에서 전송된 값이 있는지 확인
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if(isset($_POST["duplication"])){
            $username = $_POST["username"];
            $stmt = $mysqli->prepare("SELECT username FROM users WHERE username = ?");
            $stmt->bind_param("s",$username);
            $stmt->execute();
            $result = $stmt->get_result();

            if($username === ''){
                echo "아이디를 입력하세요.";
            } else echo ($result->num_rows > 0) ? "이미 사용중입니다." : "사용가능합니다.";
            exit;
        }

        if(isset($_POST["register"])) {
            $username = $_POST["username"];
            $password = $_POST["password"];
            $confirm_password = $_POST["confirm_password"];
            $name = $_POST["name"];
            $date = $_POST["date"];
            $email = $_POST["email"];
            $number = $_POST["number"];

            if (empty($username) || empty($password) || empty($confirm_password) || empty($name) || empty($date) || empty($email) || empty($number)) {
                echo "<script>alert('모든 항목을 입력해주세요.');history.back();</script>";
                exit;
            }

            $hashed_password  = password_hash($password, PASSWORD_DEFAULT);

            if ($_POST["isIdValid"] == "1" && $_POST["isPwMatched"] == "1") {
                $stmt = $mysqli->prepare("INSERT INTO users (username, password, name, birthdate, email, phone) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssss", $username, $hashed_password , $name, $date, $email, $number);
                if ($stmt->execute()) {
                    echo "<script>alert('회원가입 완료!');location.href='login.php';</script>";
                } else {
                    echo "<script>alert('회원가입 실패!');history.back();</script>";
                }
            } else {
                echo "<script>alert('아이디 중복 또는 비밀번호 불일치');history.back();</script>";
            }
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
        h3 {
            text-align: center;
            color: #333;
        }
        .creatingAccout-container {
            width: 100%;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .box {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="text"], input[type="password"], input[type="email"], input[type="tel"], input[type="date"] {
            font-size: 16px;
            background-color: #f9f9f9;
        }

        button {
            padding: 10px 20px;
            background-color: rgb(94, 134, 153);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            margin-top: 10px;
        }

        button:hover {
            background-color: rgb(116, 167, 190);

        }

        span {
            display: block;
            margin-top: 10px;
            font-size: 14px;
            color: #d9534f; /* 빨간색 */
        }

        label {
            font-weight: bold;
            color: #333;
            margin-top: 10px;
        }

        /* 추가적인 여백과 정렬 */
        .creatingAccout-container form {
            display: flex;
            flex-direction: column;
        }

        .creatingAccout-container input[type="text"],
        .creatingAccout-container input[type="password"],
        .creatingAccout-container input[type="email"],
        .creatingAccout-container input[type="tel"],
        .creatingAccout-container input[type="date"] {
            margin-bottom: 20px;
        }
        footer{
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
        let isUsernameAvailable = false;

        function checkUsername() {
            const username = document.getElementById("username").value;

            const xhr = new XMLHttpRequest();
            xhr.open("POST","",true);
            xhr.setRequestHeader("Content-type","application/x-www-form-urlencoded");
            xhr.onload = function () {
            if (xhr.status === 200) {
                const result = document.getElementById("result");
                result.innerText = xhr.responseText;

                // 글자색 설정
                if (xhr.responseText.includes("사용가능")) {
                    result.style.color = "green";
                    isUsernameAvailable = true;
                    document.getElementById("isIdValid").value = "1";
                } else {
                    result.style.color = "red";
                    isUsernameAvailable = false;
                }
            }
        };
            xhr.send("duplication=1&username="+encodeURIComponent(username));
        }
        function checkPasswordMatch(){
            const pw = document.getElementById("password").value;
            const pwConfirm = document.getElementById("confirm_password").value;
            const message = document.getElementById("pw-match-message");

            if(pwConfirm === ""){
                message.innerText = "";
                return;
            }

            if(pw !== pwConfirm){
                message.innerText = "비밀번호가 일치하지 않습니다.";
                message.style.color = "red";
            } else {
                message.innerText = "비밀번호가 일치합니다.";
                document.getElementById("isPwMatched").value = "1";
                message.style.color = "green";
            }
        }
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
    <div class="creatingAccout-container">
        <form action="#" method="POST">
            <h3>회원가입</h3>
            <label for="username">아이디</label>
            <input type="text" id="username" name="username" class="box" placeholder="Enter ID" required>
            <button type="button" name="duplication" onclick="checkUsername()">아이디 중복확인하기</button>
            <span id="result"></span><br>

            <label for="user_pw">비밀번호 입력</label>
            <input type="password" id="password" name="password" class="box" placeholder="Password" oninput="checkPasswordMatch()"><br>

            <label for="user_pw_again">비밀번호 재입력</label>
            <input type="password" id="confirm_password" name="confirm_password" class="box" placeholder="Password" oninput="checkPasswordMatch()">
            <span id="pw-match-message"></span><br>

            <label for="name">이름</label>
            <input type="text" id="name" name="name" class="box"><br>

            <label for="date">생년월일</label>
            <input type="date" id="date" name="date" class="box"><br>

            <label for="email">이메일</label>
            <input type="email" id="email" name="email" class="box"><br>

            <label for="number">전화번호</label>
            <input type="tel" id="number" name="number" pattern="^010-\d{4}-\d{4}$" placeholder="010-xxxx-xxxx 형식으로 작성해주세요" class="box"><br>

            <input type="hidden" id="isIdValid" name="isIdValid" value="0">
            <input type="hidden" id="isPwMatched" name="isPwMatched" value="0">
            <input type="hidden" name="register" value="1">
            <button type="submit">회원가입</button>
        </form>
    </div>
    <footer>
        <br>
        <div class="information">
        상호: 수민STR | 사업자등록: 202-16-91164 | 통신판매업신고: 서울 동구 - 1004호<br>
        12345 서울특별시 강동구 아리수로 97길 | 대표전화: (+886)-928-971-347 | 이메일 : hopss123@naver.com<br><br>

        ©Soomin STR Corporation,Ltd. ALL RIGHTS RESERVED
        </div>
    </footer>
</body>
</html>