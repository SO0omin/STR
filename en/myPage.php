<?php
    session_start();

    if(!isset($_SESSION['username'])) {
        echo "<script>alert('로그인이 필요합니다.'); location.href='login.php';</script>";
        exit;
    }

    if (time() - $_SESSION['login_time'] > 3600) {
        session_unset();  // 세션 데이터 비우기
        session_destroy();  // 세션 파기
        header("Location: login.php?msg=session_expired");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
        #left{
            margin-left: auto; /* 로그인 버튼을 오른쪽 끝으로 밀어내기 */
        }
        .mypage-container {
        margin: 40px auto;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        background-color: #f9f9f9;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .mypage-container h2 {
            margin-bottom: 20px;
            color: #333;
            text-align: center;
        }

        .mypage-info {
            line-height: 1.8;
            color: #555;
        }

        .mypage-info p {
            margin: 10px 0;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .mypage-reservations {
            margin-top: 30px;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: inset 0 0 5px rgba(0,0,0,0.05);
        }

        .mypage-reservations h2 {
            margin-bottom: 15px;
            color: #333;
            text-align: center;
            font-size: 24px;
        }

        .mypage-reservations ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .mypage-reservations ul li {
            margin-bottom: 15px;
            width: 90%;
            height: auto;
            padding: 15px;
            border-left: 4px solid rgb(94, 134, 153);;
            background-color: #f4f7fa;
            border-radius: 6px;
            font-size: 16px;
            color: #333;
        }

        .mypage-reservations ul li strong {
            color: rgb(94, 134, 153);
            font-size: 18px;
        }

        .mypage-reservations ul li span {
            color: #555;
            font-weight: normal;
        }
        button {
            padding: 10px 20px;
            background-color:rgb(94, 134, 153);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            align: center;
        }
        .btn-del {
            width: 150px; height: 57px;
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
    <<nav>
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
    <?php
        $mysqli = new mysqli('localhost', 'root', '', 'train_database');
        if ($mysqli->connect_error) {
            die("Connection failed: " . $mysqli->connect_error);
        }
        
        $mysqli->set_charset('utf8');
        
        $username = $_SESSION['username'];
        
        $stmt = $mysqli->prepare("SELECT user_id, name, birthdate, email, phone FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        
        $stmt->bind_result($user_id, $name, $birthdate, $email, $phone);
        
        if ($stmt->fetch()) {
            // 값이 성공적으로 바인딩된 경우
            echo "<div class='mypage-container'>";
            echo "<h2>{$username}님의 마이페이지</h2>";
            echo "<div class='mypage-info'>";
            echo "<p>이름: {$name}</p>";
            echo "<p>생년월일: {$birthdate}</p>";
            echo "<p>이메일: {$email}</p>";
            echo "<p>전화번호: {$phone}</p>";
            echo "</div>";?>
            <form action="delete.php" method="post">
                <input type="hidden" name="del_username" value=<?=$username?>>
                <button type="submit" style=""> 회원탈퇴 </button>
            </form>
            <?php
            echo "</div>";
        } else {
            echo "<p>사용자 정보를 불러올 수 없습니다.</p>";
        }
        
        $stmt->free_result();

        $stmt2 = $mysqli->prepare("SELECT
                r.*, 
                s1.station_name AS depart_station, 
                s2.station_name AS arrival_station, 
                ts.depart_time, 
                ts.arrival_time
            FROM reservations r
            JOIN train_schedule ts ON r.train_id = ts.train_id
            JOIN stations s1 ON ts.departure_id = s1.station_id
            JOIN stations s2 ON ts.arrival_id = s2.station_id
            WHERE r.user_id = ?
        ");
        $stmt2->bind_param("i", $user_id);
        $stmt2->execute();
        
        $result = $stmt2->get_result();

        echo "<div class='mypage-reservations'>";
        echo "<h2>예약 내역</h2>";
        echo "<ul>";
        $index = 1; // 번호 매기기용
        while ($row = $result->fetch_assoc()) {
            echo "<div style='display:flex;'>";
            $seats = $row['seats'];
            $train_id = $row['train_id'];
            $order_id = $row['order_id'];
            $dp_date = substr($row['depart_time'],0,10);
            $arr_date = substr($row['arrival_time'],0,10);
            $dp_time = substr($row['depart_time'],11,2)."시 ". substr($row['depart_time'],14,2) ."분";
            $arr_time = substr($row['arrival_time'],11,2)."시 ". substr($row['arrival_time'],14,2) ."분";
            echo "<li>";
            echo "<strong>[$index]</strong> 🚆 Train | ";
            echo "출발역: " . $row['depart_station'] . " → ";
            echo "도착역: " . $row['arrival_station'] . " | ";
            echo "출발시간: " . $dp_date . ' '. $dp_time. " ~ ";
            echo "도착시간: " .$arr_date . ' '. $arr_time ." | ";
            echo "좌석: " .$seats;
            echo "</li>";?>
            <form action="delete.php" method="post">
                <input type="hidden" name="total_person" value=<?=$row['total_person']?>>
                <input type="hidden" name="seats" value=<?=$seats?>>
                <input type="hidden" name="train_id" value=<?=$train_id?>>
                <input type="hidden" name="del_order" value=<?=$order_id?>>
                <button type="submit" class="btn-del"> 예약삭제 </button>
            </form>
            <?php
            $index++;
            echo "</div>";
        }
        echo "</ul>";
        echo "</div>";
    ?>
</body>
</html>