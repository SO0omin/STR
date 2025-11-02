<?php
    session_start();
    //var_dump($_GET);
    $mysqli = new mysqli('localhost', 'root', '', 'train_database');
        if ($mysqli->connect_error) {
            die("Connection failed: " . $mysqli->connect_error);
        }

    $mysqli->set_charset('utf8');
    $dp_id = $_GET['departure'];
    $arr_id = $_GET['arrival'];
    $dp_date = $_GET['departmentDay'];
    $person = $_GET['person'];

    // $adult = (int)$person['adult']; //form에서 넘길 때 모든 값이 문자열로 처리됨
    // $child = (int)$person['child'];
    // $infant = (int)$person['infant'];
    // $elderly = (int)$person['elderly'];
    $total = array_sum($person);

    $stmt = $mysqli->prepare("SELECT ts.*, s1.station_name AS dp , s2.station_name AS arr
                                FROM train_schedule ts
                                JOIN stations s1 ON ts.departure_id = s1.station_id
                                JOIN stations s2 ON ts.arrival_id = s2.station_id
                                WHERE 1=1
                                AND ts.departure_id = ? 
                                AND ts.arrival_id = ?
                                OR DATE(ts.depart_time) = ?");
    $stmt->bind_param("iis",$dp_id,$arr_id,$dp_date);
    $stmt->execute();
    $result = $stmt->get_result();
    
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

        /* 로그인 버튼을 오른쪽으로 밀기 */
        #left {
            margin-left: auto; /* 로그인 버튼을 오른쪽 끝으로 밀어내기 */
        }
        .trainRetrieve-container,.checking-container{
            width: 90%;
            max-width: 1000px;
            margin: 25px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        
        button{
            padding: 10px 20px;
            background-color:rgb(94, 134, 153);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            margin-top: 10px;
            align: center;
        }
        #none-seat{
            padding: 8px 18px;
            border: 1px solid rgb(94, 134, 153);
            border-radius: 4px;
            margin-top: 10px;
        }
        input, select {
            width: 200px;
            font-size: 14px;
            border: 1px solid white;
            border-radius: 4px;
            padding: 10px;
        }
        th{
            width: 600px;
            padding: 10px 0;
        }
        #close-popup{
            max-width: 100px;
        }
        .popup-container {
            /*position: absolute;*/
            position: fixed; /* 고정 위치로 변경 */
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: #fff;
            border: 1px solid #ccc;
            padding: 40px;
            box-sizing: border-box; 
            z-index: 100;
            overflow: auto; 
        }
        #b{
            display: flex;
            justify-content: center;
            margin-top:-20px;
        }
        #close-popup{
            max-width: 100px;
            height: 40px;
            padding:10px;
            margin-bottom: 5px;
        }
        .trainRetrieve-container table {
            margin: auto;
            width: 100%;
            max-width: 800px;
            text-align: center;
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
        .custom-number {
            display:inline-flex;
            align-items: center;
        }
        .custom-number input[type=number]{
            width: 60px;
            text-align: center;
            font-size: 15px;
        }
        .custom-number button{
            padding: 0;
            width: 30px; height: 30px;
            border: none;
            color:white;
            font-size: 20px;
            cursor: pointer;
        }
        .custom-number button:hover{
            background-color: rgb(48, 121, 155);
        }
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button{
            -webkit-appearance: none;
            margin: 0;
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

    <div class="checking-container">
        <form action="trainRetrieve.php" method="get" onsubmit="return validateForm()">
            <table>
            <tr>
                <th><label for="departure">Departure Station</label>&nbsp &nbsp &nbsp</th>
            <td><select id="departure" name="departure">
                <?php
                $conn = new mysqli('localhost','root','','train_database');
                if($conn->connect_error){
                    die("Connection failed: " . $conn->connect_error);
                }
                $sql_departure = "SELECT station_id, station_name FROM stations";
                $result_departure = $conn->query($sql_departure);

                while($row = $result_departure->fetch_assoc()){
                    $selected = ((int)$dp_id === (int)$row['station_id']) ? 'selected': '';
                    echo '<option value="'.$row['station_id'].'"'.$selected.'>'.$row['station_name'].'</option>';
                }
                ?>
            </select></td>
            <th><label for="arrival">Arrival Station</label>&nbsp &nbsp &nbsp</th>
            <td><select id="arrival" name="arrival">
                <?php
                $sql_arrival = "SELECT station_id, station_name FROM stations";
                $result_arrival = $conn->query($sql_arrival);
                
                while($row = $result_arrival->fetch_assoc()) { //db에서 가져오는 값도 문자열로 가져옴옴
                    $selected = ((int)$arr_id === (int)$row['station_id']) ? 'selected': '';
                    echo '<option value="'.$row['station_id'].'"'.$selected.'>'.$row['station_name'].'</option>';
                }
                
                ?>
            </select></td></tr><br>
            <tr>
                <th><label for="departmentDay">Depature Date</label>&nbsp &nbsp &nbsp</th>
                <td><input type="date" id="departmentDay" name="departmentDay" value="<?=$dp_date?>"></td>

                <th><label for="total" class="open-popup-label">Number of people</label></th><td  class="open-popup-label">Total <span id="total"><?=$total?></span></td> 
                <div class="popup-container" id="popup" style="display: none;">
                    <p style="display: flex; justify-content: space-between; align-items: center;">Select Passengers <button type="button" id="close-popup">Close</button></p><hr>
                    Adult(13 and above)&nbsp&nbsp &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<div class="custom-number">
                        <button type="button" class="btn-decrease">-</button>
                        <input type="number" class="count-input" id="adult" name="person[adult]" value="<?=$person['adult']?>" min="0">
                        <button type="button" class="btn-increase">+</button>
                    </div><br>
                    Child(6 to 12)&nbsp &nbsp &nbsp&nbsp &nbsp &nbsp&nbsp &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp &nbsp &nbsp&nbsp &nbsp &nbsp&nbsp&nbsp<div class="custom-number">
                        <button type="button" class="btn-decrease">-</button>
                        <input type="number" class="count-input" id="child" name="person[child]" value="<?=$person['child']?>" min="0">
                        <button type="button" class="btn-increase">+</button>
                    </div><br>
                    Infant(Under 6 years old)&nbsp &nbsp &nbsp<div class="custom-number">
                        <button type="button" class="btn-decrease">-</button>
                        <input type="number" class="count-input"  id="infant" name="person[infant]" value="<?=$person['infant']?>" min="0">
                        <button type="button" class="btn-increase">+</button>
                    </div><br>
                    Elderly(65 and above)&nbsp &nbsp &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<div class="custom-number">
                        <button type="button" class="btn-decrease">-</button>
                        <input type="number" class="count-input" id="elderly" name="person[elderly]" value="<?=$person['elderly']?>" min="0">
                        <button type="button" class="btn-increase">+</button>
                    </div><br>
                </div>
            </tr>
            </table>
            <br>
            <div id="b">
                <button type="submit">Search Trains</button>
            </div>
        </form>

    </div>
    <script>
        const popup = document.getElementById('popup');
        const openLabels = document.querySelectorAll('.open-popup-label');
        const closeBtn = document.getElementById('close-popup');
        const countInputs = document.querySelectorAll('.count-input');
        const totalCountSpan = document.getElementById('total');
        const totalHiddenInput = document.getElementById('totalHidden');
        
        openLabels.forEach(function(openLabel) {
            openLabel.addEventListener('click', function () {
                popup.style.display = 'block';
            });
        });

        closeBtn.addEventListener('click', () => {
            popup.style.display = 'none';
        });

        countInputs.forEach(input => {
            input.addEventListener('input', () => {
            let total = 0;
            countInputs.forEach(i => total += parseInt(i.value) || 0);
            totalCountSpan.textContent = `${total}`;
            });
        });

        function validateForm() {
            let departure = document.getElementById('departure').value;
            let arrival = document.getElementById('arrival').value;

            if(departure === arrival){
                alert("Departure and arrival stations cannot be the same.");
                return false;
            }
            return true;
        }

        document.querySelectorAll('.custom-number').forEach(group => {
            const input = group.querySelector('.count-input');
            const btnDecrease = group.querySelector('.btn-decrease');
            const btnIncrease = group.querySelector('.btn-increase');

            btnIncrease.addEventListener('click', () => {
                input.value = Number(input.value) + 1;
                input.dispatchEvent(new Event('input'));
            });
            btnDecrease.addEventListener('click', () => {
                if(input.min ==="" || input.value > input.min) input.value = Number(input.value) - 1;
                input.dispatchEvent(new Event('input'));
            });
        });
        function changeLanguage(lang) {
            if (lang) {
                const currentFile = "<?php echo basename($_SERVER['PHP_SELF']); ?>";
                const queryString = window.location.search;
                const newUrl = `/STR/${lang}/${currentFile}${queryString}`;
                window.location.href = newUrl;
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
    <div class="trainRetrieve-container">
        <?php
        echo "<table cellpadding='10px'>
            <tr>
            <th> Departure Station </th>
            <th> Arrival Station </th>
            <th> Date </th>
            <th> Time </th>
            <th> Remaining Seats </th>
            <th>  </th>
            </tr>";
        while($row = $result->fetch_assoc()){
            $rows_dp_date = substr($row['depart_time'],0,10);
            $time = substr($row['depart_time'],11,2).":". substr($row['depart_time'],14,2);
            $train_id = $row['train_id'];
            echo "<tr>";
            echo "<td>" . $row['dp']  . "</td>";
            echo "<td>" . $row['arr'] . "</td>";
            echo "<td>" . $rows_dp_date . "</td>";
            echo "<td>" . $time . "</td>";
            echo "<td>" . $row['rest_seat'] . "</td>";
            if($total <= $row['rest_seat']){
        ?>
            <td>
                <form action="payment.php" method="post">
                    <input type="hidden" name="departure" value="<?php echo $row['dp']; ?>">
                    <input type="hidden" name="arrival" value="<?php echo $row['arr']; ?>">
                    <input type="hidden" name="dp_date" value="<?php echo $rows_dp_date; ?>">
                    <input type="hidden" name="dp_time" value="<?php echo $time; ?>">
                    <input type="hidden" name="last_seat" value="<?php echo $last_seat; ?>">
                    <input type="hidden" name="train_id" value="<?php echo $train_id; ?>">
                    <input type="hidden" name="rest_seat" value="<?php echo $row['rest_seat']; ?>">
                    <?php foreach($person as $type => $count) : ?>
                        <input type="hidden" name="person[<?= $type ?>]" value="<?= $count ?>">
                    <?php endforeach; ?>
                    <button type="submit"> Reseravation </button>
                </form>
            </td>
        <?php
            } else echo "<td><div id='none-seat'>예약불가</div></td>";
            echo "</tr>";
        }
        echo "</table>";
        ?>     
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
