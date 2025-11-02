<?php
    session_start();
    $mysqli = new mysqli('localhost', 'root', '', 'train_database');
    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }
    //var_dump($_POST);
    $mysqli->set_charset('utf8');

    $user_id = isset($_POST['user_id']) && $_POST['user_id'] !== ''? $_POST['user_id']:NULL;
    $order_id = $_POST['order_id'];
    $train_id = $_POST['train_id'];
    $total_price = $_POST['total_price'];
    $total_person = $_POST['total_person'];
    $paid_method = $_POST['paid_method'];
    $new_last_seat = $_POST['new_last_seat'];
    $new_rest_seat = $_POST['new_rest_seat'];
    $seat_str = $_POST['seat_str'];

    $stmt = $mysqli->prepare("INSERT IGNORE INTO  reservations (user_id, order_id, train_id, res_date, total_person,total_price, paid_method,seats) 
                            VALUES (?,?,?,now(),?,?,?,?)");
    $stmt->bind_param("isiiiss",$user_id,$order_id,$train_id,$total_person,$total_price,$paid_method,$seat_str);
    $stmt->execute();

    $stmt = $mysqli->prepare("UPDATE train_schedule SET rest_seat = ?, last_seat_number = ? WHERE train_id = ?");
    $stmt->bind_param("isi",$new_rest_seat,$new_last_seat,$train_id);
    $stmt->execute();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STR</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }
        nav {
            background-color: rgb(48, 121, 155);;
            overflow: hidden;
            display: flex; /* 플렉스를 사용하여 정렬 */
            justify-content: flex-start; /* 왼쪽으로 정렬 */
            align-items: center; /* 세로 방향으로 항목들을 중앙 정렬 */
        }

        nav a, span{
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
        .finishPayment{
            width: 100%;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);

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
    </nav>
    <div class="finishPayment">
        <h1> 결제완료 </h1><hr>
        <?php
        echo "주문번호 " . $order_id. "<br>";
        echo "총결제금액 " . $total_price. "<br>";
        if(isset($_SESSION['username'])) echo "회원아이디" . $_SESSION['username']. "<br>";
        echo "좌석 " . $seat_str;
        ?>
        <hr>
        <p> 비회원의 경우 예약 내역을 주문 번호를 통해 확인할 수 있습니다.</p>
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