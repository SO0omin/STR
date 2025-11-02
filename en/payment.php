<?php
    session_start();
    $mysqli = new mysqli('localhost', 'root', '', 'train_database');
    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }
    //var_dump($_POST);
    $mysqli->set_charset('utf8');

    $dp = $_POST['departure'];
    $arr = $_POST['arrival'];
    $dp_date = $_POST['dp_date'];
    $dp_time = $_POST['dp_time'];
    $train_id = $_POST['train_id'];
    $last_seat = $_POST['last_seat'];
    $rest_seat = $_POST['rest_seat'];
    $person = $_POST['person'];
 
    $total_person = array_sum($person);
    $new_rest_seat = (int)$rest_seat - $total_person;
    $total_price = 0;
    $seat_str = "";

    function generateSeats($rows = [], $cols = 4){
        if(empty($rows)){
            $rows = range('A','Y');
        }
        $seats = [];
        foreach($rows as $row){
            for($i = 1; $i <= $cols; $i++){
                $seats[] = $row . $i;
            }
        }
        return $seats;
    }
    $all_seats = generateSeats();
    
    if($last_seat === "") $start_index = -1;
    else $start_index = array_search($last_seat,$all_seats);

    $selected_seats = array_slice($all_seats, $start_index+1, $total_person);
    $new_last_seat = end($selected_seats);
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
            background-color: rgb(48, 121, 155);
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
        .bookingInform-container , .paymentInform-container{
            width: 100%;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);

        }
        .paymentInform-container {
            text-align: right;
            font-size: 20px;
        }
        h3{
           text-align: center;
           font-size: 24px;
        }
        .choosingPaidMethod-container {
            display:flex;
            gap: 10px;
        }
        .radio-btn {
            display: none;
        }
        .radio-label{
            width: 100%; height: auto;
            padding: 10px;
            text-align: center;
            border: 2px solid rgb(94, 134, 153);
            border-radius: 10px;
            margin-top: 10px;
            font-size: 16px;

        }
        .radio-btn:checked + .radio-label{
            background-color: rgb(94, 134, 153);
            color: white;
        }
        button {
            padding: 10px 20px;
            background-color:rgb(94, 134, 153);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            margin-top: 10px;
            align: center;
        }
        .box {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .inform{
            color: rgb(94, 134, 153);
            font-weight: 500;
            display:inline-block;
        }
        .non-inform{
            color: black;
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
</head>
<body>
    <nav>
        <a href="index.php">Home</a>
        <a href="faq.php">FAQ</a>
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
    <form action='finishPayment.php' method="post">
    <div class="bookingInform-container">
        <h3> 예약정보 </h3>
        <?php
        $order_id = uniqid('ORD_');
        $user_id = null;
        if(isset($_SESSION['username'])){ //회원
            $user_id = $_SESSION['user_id'];
        }
        echo "<div class='inform'>출발역</div><div class='box'>"  .$dp."</div>";
        echo "<div class='inform'>도착역</div><div class='box'>" . $arr . "</div>";
        echo "<div class='inform'>출발일</div><div class='box'>" . $dp_date . "</div>";
        echo "<div class='inform'>출발시간</div><div class='box'>" . $dp_time. "</div>";
        echo "<div class='inform'>좌석</div><div class='box'>";
        for($i = $start_index+1; $i < $total_person+$start_index+1; $i++){
            $seat_str .= $all_seats[$i] . ',';            
        }
        echo rtrim($seat_str, ',');
        echo "</div>";
        ?>
    </div>
    <div class="paymentInform-container">
        <h3> 결제정보 </h3>
        <?php
        $stmt = $mysqli->prepare("SELECT price FROM fare_rules WHERE fare_type = ?");
        echo "<div class='inform'>총인원</div> " . $total_person. "<br>";
        foreach($person as $type => $count){
            $stmt->bind_param("s",$type);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $total_price += (int)$count*$row['price'];
            if($count != 0){
                echo $type . "  " . (int)$count. "x" .$row['price']." = " . (int)$count*$row['price'] ."<br>";
            }
        }
        echo "<hr>";
        echo "<div class='inform'>총금액</div> " . $total_price ;
        ?>
        <div class="choosingPaidMethod-container">
        
        <input type="radio" name="paid_method" class="radio-btn" id="card" value="card" required>
        <label for="card" class="radio-label"> 카드결제 </label>

        
        <input type="radio" name="paid_method" class="radio-btn" id="cash" value="cash">
        <label for="cash" class="radio-label"> 현금결제 </label>
        
        <input type="radio" name="paid_method" class="radio-btn" id="transfer" value="transfer">
        <label for="transfer" class="radio-label"> 무통장입금 </label>
        </div>
    
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
        <input type="hidden" name="train_id" value="<?php echo $train_id; ?>">
        <input type="hidden" name="total_price" value="<?php echo $total_price; ?>">
        <input type="hidden" name="total_person" value="<?php echo $total_person; ?>">
        <input type="hidden" name="seat_str" value="<?php echo rtrim($seat_str, ','); ?>">
        <input type="hidden" name="new_rest_seat" value="<?php echo $new_rest_seat; ?>">
        <input type="hidden" name="new_last_seat" value="<?php echo $new_last_seat; ?>">
        <button type="submit"> 결제하기 </button>
    </div>
    </form>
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