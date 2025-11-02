<?php
    $mysqli = new mysqli('localhost','root','','train_database');
    if($mysqli->connect_error){
        die("Connection failed: " . $mysqli->connect_error);
    }
    if(isset($_POST['input_order_id'])){
        $input_order_id = $_POST['input_order_id'];
        $stmt = $mysqli->prepare("SELECT ts.*, r.order_id AS order_id, r.user_id AS user_id,
                                s1.station_name AS depart_station, 
                                s2.station_name AS arrival_station,
                                r.*
                                FROM reservations r
                                JOIN train_schedule ts ON ts.train_id = r.train_id
                                JOIN stations s1 ON ts.departure_id = s1.station_id
                                JOIN stations s2 ON ts.arrival_id = s2.station_id
                                WHERE r.order_id = ?");
        $stmt->bind_param('s',$input_order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if($row = $result->fetch_assoc()){
            if($row['user_id'] === null){
            $seats = $row['seats'];
            $train_id = $row['train_id'];
            $order_id = $row['order_id'];
            $dp_date = substr($row['depart_time'],0,10);
            $arr_date = substr($row['arrival_time'],0,10);
            $dp_time = substr($row['depart_time'],11,2)."시 ". substr($row['depart_time'],14,2) ."분";
            $arr_time = substr($row['arrival_time'],11,2)."시 ". substr($row['arrival_time'],14,2) ."분";
            echo "<hr><br>";
            echo "<div style='display:flex;'>";
            echo "🚆 Train | ";
            echo "출발역: " . $row['depart_station'] . " → ";
            echo "도착역: " . $row['arrival_station'] . " | ";
            echo "출발시간: " . $dp_date . ' '. $dp_time. " ~ ";
            echo "도착시간: " .$arr_date . ' '. $arr_time ." | ";
            echo "좌석: " .$seats;
            ?>
            <form action="delete.php" method="post" style="margin-left: auto;">
                <input type="hidden" name="total_person" value=<?=$row['total_person']?>>
                <input type="hidden" name="seats" value=<?=$seats?>>
                <input type="hidden" name="train_id" value=<?=$train_id?>>
                <input type="hidden" name="del_order" value=<?=$order_id?>>
                <button type="submit" class="btn-del"> 예약삭제 </button>
            </form>
            </div>
            <?php
            exit; //이거 안 써주면 페이지 전체가 로드됨
            } else {
                echo "<hr><br>";
                echo "해당 주문은 로그인 상태에서 조회가 가능합니다. 로그인 후 마이페이지에서 확인해주세요.";
                exit;
            }
        } else {
            echo "<hr><br>";
            echo "해당하는 주문번호가 확인되지 않습니다. 다시 올바른 주문번호로 입력해주세요.";
            exit;
        }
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

        /* 로그인 버튼을 오른쪽으로 밀기 */
        #left {
            margin-left: auto; /* 로그인 버튼을 오른쪽 끝으로 밀어내기 */
        }
        .retrieve-container {
            width: 90%;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);

        }
        input, select{
            width: 200px;
            font-size: 14px;
            border: 1px solid gray;
            border-radius: 4px;
            padding: 10px;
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
        button {
            padding: 10px 20px;
            background-color:rgb(94, 134, 153);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            align: center;
            margin-bottom:10px;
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
    <div class="retrieve-container">
        <h2>비회원조회</h2><br>
        주문번호 &nbsp&nbsp<input type="text" id="input_order_id" name="input_order_id">
        <button id="loadData">조회하기</button>
        <div id="result">
        </div>
    </div>
    <script>
        document.getElementById('loadData').addEventListener('click',function () {
            const xhr = new XMLHttpRequest();
            const inputOrderId = document.getElementById('input_order_id').value;
            xhr.open('POST','',true);
            xhr.setRequestHeader('Content-type','application/x-www-form-urlencoded');
            
            xhr.onload = function () {
                if(xhr.status === 200){
                    document.getElementById('result').innerHTML = xhr.responseText;
                } else {
                    alert('해당하는 주문번호가 확인되지 않습니다. 다시 올바른 주문번호로 입력해주세요.');
                }
            }

            xhr.send('input_order_id='+encodeURIComponent(inputOrderId));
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
        상호: 수민STR | 사업자등록: 202-16-91164 | 통신판매업신고: 서울 동구 - 1004호<br>
        12345 서울특별시 강동구 아리수로 97길 | 대표전화: (+886)-928-971-347 | 이메일 : hopss123@naver.com<br><br>

        ©Soomin STR Corporation,Ltd. ALL RIGHTS RESERVED
        </div>
    </footer>
</body>
</html>